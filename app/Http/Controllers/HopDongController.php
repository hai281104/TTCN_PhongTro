<?php

namespace App\Http\Controllers;

use App\Http\Requests\KetThucHopDongRequest;
use App\Http\Requests\LuuHopDongRequest;
use App\Models\HopDong;
use App\Models\KhachThue;
use App\Models\LichSuCuTru;
use App\Models\MoiQuanHeKhach;
use App\Models\PhongTro;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HopDongController extends Controller
{
    // Hiển thị danh sách các hợp đồng thuê phòng kèm bộ lọc và các thẻ thống kê.
    public function danhSach(Request $yeuCau)
    {
        $truyVan = HopDong::with(['phongTro.loaiPhong', 'khachThue']);

        // Tìm kiếm theo từ khóa: số phòng, họ tên khách, CCCD hoặc số điện thoại
        if ($yeuCau->filled('tuKhoa')) {
            $tuKhoa = trim($yeuCau->input('tuKhoa'));
            $truyVan->where(function ($sub) use ($tuKhoa) {
                $sub->whereHas('phongTro', function ($qPhong) use ($tuKhoa) {
                    $qPhong->where('soPhong', 'like', "%{$tuKhoa}%");
                })->orWhereHas('khachThue', function ($qKhach) use ($tuKhoa) {
                    $qKhach->where('hoTen', 'like', "%{$tuKhoa}%")
                        ->orWhere('soCCCD', 'like', "%{$tuKhoa}%")
                        ->orWhere('soDienThoai', 'like', "%{$tuKhoa}%");
                });
            });
        }

        // Lọc theo trạng thái hợp đồng
        $cacTrangThaiHopLe = [
            HopDong::TRANG_THAI_CHO_HIEU_LUC,
            HopDong::TRANG_THAI_HIEU_LUC,
            HopDong::TRANG_THAI_SAP_HET_HAN,
            HopDong::TRANG_THAI_DA_THANH_LY,
        ];
        if ($yeuCau->filled('trangThaiHD') && in_array($yeuCau->input('trangThaiHD'), $cacTrangThaiHopLe, true)) {
            $truyVan->where('trangThaiHD', $yeuCau->input('trangThaiHD'));
        }

        // Sắp xếp mặc định: hợp đồng đang hiệu lực / sắp hết hạn / chờ hiệu lực lên trước
        $danhSachHopDong = $truyVan->orderByRaw("FIELD(trangThaiHD, 'HIEU_LUC', 'SAP_HET_HAN', 'CHO_HIEU_LUC', 'DA_THANH_LY')")
            ->orderBy('maHopDong', 'desc')
            ->paginate(15)
            ->withQueryString();

        // Thống kê số liệu KPI
        $tongHopDong = HopDong::count();
        $soHopDongHieuLuc = HopDong::whereIn('trangThaiHD', [HopDong::TRANG_THAI_HIEU_LUC, HopDong::TRANG_THAI_SAP_HET_HAN])->count();
        $soHopDongDaKetThuc = HopDong::where('trangThaiHD', HopDong::TRANG_THAI_DA_THANH_LY)->count();
        $tongTienCocDangGiu = HopDong::whereIn('trangThaiHD', [
            HopDong::TRANG_THAI_HIEU_LUC,
            HopDong::TRANG_THAI_SAP_HET_HAN,
            HopDong::TRANG_THAI_CHO_HIEU_LUC,
        ])->sum('tienDatCoc');

        // Chỉ lấy các phòng đang thực sự trống và chưa có hợp đồng chờ hiệu lực
        $danhSachPhongTrong = PhongTro::with(['loaiPhong'])
            ->where('dangHoatDong', 1)
            ->where('trangThaiPhong', PhongTro::TRANG_THAI_TRONG)
            ->whereDoesntHave('hopDongChoHieuLuc')
            ->orderBy('soPhong', 'asc')
            ->get();

        $duLieuPhongTrong = [];
        foreach ($danhSachPhongTrong as $p) {
            $tienNghiMang = is_array($p->tienNghi) ? $p->tienNghi : [];
            $tenTienNghi = array_values(array_map(function ($key) {
                return PhongTro::layTenTienNghi($key);
            }, $tienNghiMang));

            $duLieuPhongTrong[(string) $p->maPhong] = [
                'maPhong' => (int) $p->maPhong,
                'soPhong' => $p->soPhong,
                'tang' => $p->tang ?: 'Tầng 1',
                'tenLoaiPhong' => optional($p->loaiPhong)->tenLoaiPhong ?: 'Tiêu chuẩn',
                'dienTich' => $p->dienTich ?: optional($p->loaiPhong)->dienTich,
                'donGiaMacDinh' => (float) $p->donGiaMacDinh,
                'tienCocMacDinh' => ($p->tienCocMacDinh ?? 0) > 0 ? (float) $p->tienCocMacDinh : (float) $p->donGiaMacDinh,
                'soNguoiToiDa' => (int) $p->soNguoiToiDa,
                'tienNghi' => $tenTienNghi,
                'ghiChu' => $p->ghiChu,
                'urlChiTietPhong' => route('phong-tro.chi-tiet', $p->maPhong),
            ];
        }

        // Danh sách khách khả dụng (chưa ở phòng nào) để làm người đại diện hợp đồng
        $danhSachKhachThue = KhachThue::chuaDangO()
            ->orderBy('hoTen', 'asc')
            ->get(['maKhach', 'hoTen', 'soCCCD', 'soDienThoai']);

        return view('quan-ly-hop-dong.danh-sach', compact(
            'danhSachHopDong',
            'tongHopDong',
            'soHopDongHieuLuc',
            'soHopDongDaKetThuc',
            'tongTienCocDangGiu',
            'danhSachPhongTrong',
            'duLieuPhongTrong',
            'danhSachKhachThue'
        ));
    }

    // Tạo và lưu hợp đồng thuê phòng mới, đồng thời đồng bộ người đại diện vào LichSuCuTru.
    public function taoMoi(LuuHopDongRequest $yeuCau)
    {
        DB::beginTransaction();
        try {
            $phong = PhongTro::findOrFail($yeuCau->input('maPhong'));
            $laPhongSapTra = $phong->trangThaiPhong === PhongTro::TRANG_THAI_SAP_TRA;
            $trangThaiMoi = $laPhongSapTra ? HopDong::TRANG_THAI_CHO_HIEU_LUC : HopDong::TRANG_THAI_HIEU_LUC;

            $hopDong = HopDong::create([
                'maPhong' => $phong->maPhong,
                'maKhach' => $yeuCau->input('maKhach'),
                'soLuongNguoi' => 0,
                'ngayBatDau' => $yeuCau->input('ngayBatDau'),
                'ngayKetThuc' => $yeuCau->input('ngayKetThuc'),
                'giaThueChot' => $yeuCau->input('giaThueChot'),
                'tienDatCoc' => $yeuCau->input('tienDatCoc'),
                'trangThaiHD' => $trangThaiMoi,
                'ghiChu' => $yeuCau->input('ghiChu'),
            ]);

            $daiDienVaoO = $yeuCau->has('daiDienVaoO') ? $yeuCau->boolean('daiDienVaoO') : true;
            if ($trangThaiMoi === HopDong::TRANG_THAI_HIEU_LUC && $daiDienVaoO) {
                LichSuCuTru::create([
                    'maHopDong' => $hopDong->maHopDong,
                    'maKhach' => $hopDong->maKhach,
                    'ngayVaoO' => $yeuCau->input('ngayBatDau'),
                    'ngayRoiDi' => null,
                    'quanHeVoiNguoiKy' => 'Người đại diện',
                    'ghiChu' => 'Tự động ghi nhận khi lập hợp đồng',
                ]);
            }

            DB::commit();

            $thongDiep = $laPhongSapTra
                ? 'Đã lập hợp đồng đặt trước (chờ hiệu lực) cho phòng sắp trả.'
                : 'Lập hợp đồng thuê phòng thành công. Bạn có thể bổ sung người ở cùng tại mục "Khách ở cùng".';

            return redirect()->route('hop-dong.chi-tiet', $hopDong->maHopDong)
                ->with('thongBaoThanhCong', $thongDiep);
        } catch (\Throwable $loi) {
            DB::rollBack();
            return redirect()->back()
                ->withInput()
                ->with('thongBaoLoi', 'Không thể tạo hợp đồng: ' . $loi->getMessage());
        }
    }

    // Hiển thị chi tiết hợp đồng, người đại diện, lịch sử cư trú và phiếu thu.
    public function chiTiet($maHopDong)
    {
        $hopDong = HopDong::with([
            'phongTro.loaiPhong',
            'khachThue.nguoiDung',
            'cuTruHienTai.khachThue',
            'lichSuCuTru' => function ($truyVan) {
                $truyVan->with('khachThue')
                    ->orderByRaw('ngayRoiDi IS NULL DESC')
                    ->orderByDesc('ngayVaoO');
            },
            'phieuThu' => function ($truyVan) {
                $truyVan->orderByDesc('nam')->orderByDesc('thang');
            },
        ])->findOrFail($maHopDong);

        // Chỉ nạp sẵn những khách rảnh có mối quan hệ liên kết với người thuê chính (người ngoài tìm qua API).
        $banDoQuanHe = $hopDong->dangHieuLuc()
            ? KhachThueController::layBanDoQuanHeCuaKhach($hopDong->maKhach)
            : [];
        $cacMaLienKet = array_keys($banDoQuanHe);

        $danhSachKhachLienKet = ($hopDong->dangHieuLuc() && !empty($cacMaLienKet))
            ? KhachThue::chuaDangO()
                ->whereIn('maKhach', $cacMaLienKet)
                ->orderBy('hoTen')
                ->get(['maKhach', 'hoTen', 'gioiTinh', 'ngaySinh', 'soCCCD', 'soDienThoai', 'anhChanDung'])
            : collect();

        $danhSachLoaiQuanHe = MoiQuanHeKhach::DANH_SACH_LOAI_QUAN_HE;

        return view('quan-ly-hop-dong.chi-tiet', compact(
            'hopDong',
            'danhSachKhachLienKet',
            'banDoQuanHe',
            'danhSachLoaiQuanHe'
        ));
    }

    // Thanh lý / kết thúc hợp đồng thuê phòng và chốt ngày rời đi cho toàn bộ cư dân đang ở.
    public function ketThuc(KetThucHopDongRequest $yeuCau, $maHopDong)
    {
        $hopDong = HopDong::findOrFail($maHopDong);

        if ($hopDong->trangThaiHD === HopDong::TRANG_THAI_DA_THANH_LY) {
            return redirect()->back()->with('thongBaoLoi', 'Hợp đồng này đã được thanh lý trước đó.');
        }

        $ngayKetThuc = $yeuCau->input('ngayKetThuc');

        DB::transaction(function () use ($hopDong, $yeuCau, $ngayKetThuc) {
            LichSuCuTru::where('maHopDong', $hopDong->maHopDong)
                ->whereNull('ngayRoiDi')
                ->update(['ngayRoiDi' => $ngayKetThuc]);

            $hopDong->update([
                'trangThaiHD' => HopDong::TRANG_THAI_DA_THANH_LY,
                'ngayKetThuc' => $ngayKetThuc,
                'tienHoanCoc' => $yeuCau->input('tienHoanCoc', 0),
            ]);
        });

        return redirect()->route('hop-dong.chi-tiet', $maHopDong)
            ->with('thongBaoThanhCong', 'Đã thanh lý hợp đồng thành công và cập nhật trạng thái phòng.');
    }
}
