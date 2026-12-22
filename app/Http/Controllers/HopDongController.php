<?php

namespace App\Http\Controllers;

use App\Http\Requests\CapNhatHopDongRequest;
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
    public function danhSach(Request $yeuCau)
    {
        $truyVan = HopDong::with(['phongTro.loaiPhong', 'khachThue']);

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

        $cacTrangThaiHopLe = [
            HopDong::TRANG_THAI_CHO_HIEU_LUC,
            HopDong::TRANG_THAI_HIEU_LUC,
            HopDong::TRANG_THAI_SAP_HET_HAN,
            HopDong::TRANG_THAI_DA_THANH_LY,
        ];
        if ($yeuCau->filled('trangThaiHD') && in_array($yeuCau->input('trangThaiHD'), $cacTrangThaiHopLe, true)) {
            $truyVan->where('trangThaiHD', $yeuCau->input('trangThaiHD'));
        }

        // Đưa hợp đồng đang hoạt động lên đầu, đã thanh lý xuống cuối
        $danhSachHopDong = $truyVan->orderByRaw("FIELD(trangThaiHD, 'HIEU_LUC', 'SAP_HET_HAN', 'CHO_HIEU_LUC', 'DA_THANH_LY')")
            ->orderBy('maHopDong', 'desc')
            ->paginate(15)
            ->withQueryString();

        $tongHopDong = HopDong::count();
        $soHopDongHieuLuc = HopDong::whereIn('trangThaiHD', [HopDong::TRANG_THAI_HIEU_LUC, HopDong::TRANG_THAI_SAP_HET_HAN])->count();
        $soHopDongDaKetThuc = HopDong::where('trangThaiHD', HopDong::TRANG_THAI_DA_THANH_LY)->count();
        $tongTienCocDangGiu = HopDong::whereIn('trangThaiHD', [
            HopDong::TRANG_THAI_HIEU_LUC,
            HopDong::TRANG_THAI_SAP_HET_HAN,
            HopDong::TRANG_THAI_CHO_HIEU_LUC,
        ])->sum('tienDatCoc');

        // Chỉ lấy phòng trống và chưa có hợp đồng đặt trước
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

        $danhSachKhachThue = KhachThue::chuaDangO()
            ->orderBy('hoTen', 'asc')
            ->get(['maKhach', 'hoTen', 'soCCCD', 'soDienThoai']);

        $danhSachLoaiQuanHe = MoiQuanHeKhach::DANH_SACH_LOAI_QUAN_HE;

        return view('quan-ly-hop-dong.danh-sach', compact(
            'danhSachHopDong',
            'tongHopDong',
            'soHopDongHieuLuc',
            'soHopDongDaKetThuc',
            'tongTienCocDangGiu',
            'danhSachPhongTrong',
            'duLieuPhongTrong',
            'danhSachKhachThue',
            'danhSachLoaiQuanHe'
        ));
    }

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

            // Ghi nhận luôn người ở cùng nếu được chọn lúc lập hợp đồng
            $soNguoiOCungBanDau = 0;
            $danhSachOCung = $yeuCau->input('danhSachNguoiOCung', []);
            if ($trangThaiMoi === HopDong::TRANG_THAI_HIEU_LUC && is_array($danhSachOCung) && !empty($danhSachOCung)) {
                $daThemMaKhach = [];
                foreach ($danhSachOCung as $dong) {
                    $maKhachOCung = isset($dong['maKhach']) ? (int) $dong['maKhach'] : 0;
                    if ($maKhachOCung <= 0 || $maKhachOCung === (int) $hopDong->maKhach || isset($daThemMaKhach[$maKhachOCung])) {
                        continue;
                    }
                    $daThemMaKhach[$maKhachOCung] = true;

                    $quanHe = !empty($dong['quanHeVoiNguoiKy'])
                        ? trim((string) $dong['quanHeVoiNguoiKy'])
                        : 'Bạn cùng phòng';
                    $ghiChuOCung = !empty($dong['ghiChu'])
                        ? trim((string) $dong['ghiChu'])
                        : $quanHe;

                    LichSuCuTru::create([
                        'maHopDong' => $hopDong->maHopDong,
                        'maKhach' => $maKhachOCung,
                        'ngayVaoO' => !empty($dong['ngayVaoO']) ? $dong['ngayVaoO'] : $yeuCau->input('ngayBatDau'),
                        'ngayRoiDi' => null,
                        'quanHeVoiNguoiKy' => $quanHe,
                        'ghiChu' => $ghiChuOCung,
                    ]);

                    MoiQuanHeKhach::taoNeuChuaCo($maKhachOCung, $hopDong->maKhach, $quanHe);
                    $soNguoiOCungBanDau++;
                }
            }

            DB::commit();

            if ($laPhongSapTra) {
                $thongDiep = 'Đã lập hợp đồng đặt trước (chờ hiệu lực) cho phòng sắp trả.';
            } elseif ($soNguoiOCungBanDau > 0) {
                $thongDiep = "Lập hợp đồng thuê phòng thành công kèm {$soNguoiOCungBanDau} người ở cùng ban đầu. Bạn vẫn có thể thêm hoặc gỡ người ở cùng bất kỳ lúc nào.";
            } else {
                $thongDiep = 'Lập hợp đồng thuê phòng thành công. Bạn có thể bổ sung người ở cùng bất kỳ lúc nào ngay tại trang chi tiết hoặc chỉnh sửa hợp đồng.';
            }

            return redirect()->route('hop-dong.chi-tiet', $hopDong->maHopDong)
                ->with('thongBaoThanhCong', $thongDiep);
        } catch (\Throwable $loi) {
            DB::rollBack();
            return redirect()->back()
                ->withInput()
                ->with('thongBaoLoi', 'Không thể tạo hợp đồng: ' . $loi->getMessage());
        }
    }

    public function chiTiet($maHopDong)
    {
        $duLieu = $this->layDuLieuHopDongVaNguoiOCung($maHopDong);

        return view('quan-ly-hop-dong.chi-tiet', $duLieu);
    }

    public function hienThiChinhSua($maHopDong)
    {
        $duLieu = $this->layDuLieuHopDongVaNguoiOCung($maHopDong);
        $hopDong = $duLieu['hopDong'];

        if ($hopDong->trangThaiHD === HopDong::TRANG_THAI_DA_THANH_LY) {
            return redirect()->route('hop-dong.chi-tiet', $hopDong->maHopDong)
                ->with('thongBaoLoi', 'Hợp đồng đã thanh lý chỉ có thể xem chi tiết và tra cứu lịch sử, không thể chỉnh sửa.');
        }

        return view('quan-ly-hop-dong.chinh-sua', $duLieu);
    }

    public function capNhat(CapNhatHopDongRequest $yeuCau, $maHopDong)
    {
        $hopDong = HopDong::findOrFail($maHopDong);

        if ($hopDong->trangThaiHD === HopDong::TRANG_THAI_DA_THANH_LY) {
            return redirect()->route('hop-dong.chi-tiet', $hopDong->maHopDong)
                ->with('thongBaoLoi', 'Hợp đồng đã thanh lý không thể chỉnh sửa.');
        }

        $duLieuCapNhat = [
            'ngayKetThuc' => $yeuCau->input('ngayKetThuc'),
            'giaThueChot' => $yeuCau->input('giaThueChot'),
            'tienDatCoc' => $yeuCau->input('tienDatCoc'),
            'ghiChu' => $yeuCau->filled('ghiChu') ? trim((string) $yeuCau->input('ghiChu')) : null,
        ];

        if ($hopDong->trangThaiHD === HopDong::TRANG_THAI_CHO_HIEU_LUC) {
            if ($yeuCau->filled('ngayBatDau')) {
                $duLieuCapNhat['ngayBatDau'] = $yeuCau->input('ngayBatDau');
            }
        } elseif ($yeuCau->filled('trangThaiHD')) {
            $duLieuCapNhat['trangThaiHD'] = $yeuCau->input('trangThaiHD');
        }

        $hopDong->update($duLieuCapNhat);

        return redirect()->route('hop-dong.chinh-sua', $hopDong->maHopDong)
            ->with('thongBaoThanhCong', 'Đã cập nhật thông tin hợp đồng #HD-' . str_pad($hopDong->maHopDong, 4, '0', STR_PAD_LEFT) . ' thành công.');
    }

    private function layDuLieuHopDongVaNguoiOCung($maHopDong)
    {
        $hopDong = HopDong::with([
            'phongTro.loaiPhong',
            'khachThue.nguoiDung',
            'cuTruHienTai.khachThue',
            'khaiBaoChoDuyet' => function ($truyVan) {
                $truyVan->with('khachGui:maKhach,hoTen')->orderByDesc('ngayGui');
            },
            'lichSuCuTru' => function ($truyVan) {
                $truyVan->with('khachThue')
                    ->orderByRaw('ngayRoiDi IS NULL DESC')
                    ->orderByDesc('ngayRoiDi')
                    ->orderByDesc('ngayVaoO')
                    ->orderByDesc('maCuTru');
            },
            'phieuThu' => function ($truyVan) {
                $truyVan->orderByDesc('nam')->orderByDesc('thang');
            },
        ])->findOrFail($maHopDong);

        // Chỉ preload khách có quan hệ với người thuê chính, người ngoài tìm qua API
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

        return compact(
            'hopDong',
            'danhSachKhachLienKet',
            'banDoQuanHe',
            'danhSachLoaiQuanHe'
        );
    }

    public function ketThuc(KetThucHopDongRequest $yeuCau, $maHopDong)
    {
        $hopDong = HopDong::findOrFail($maHopDong);

        if ($hopDong->trangThaiHD === HopDong::TRANG_THAI_DA_THANH_LY) {
            return redirect()->back()->with('thongBaoLoi', 'Hợp đồng này đã được thanh lý trước đó.');
        }

        $ngayKetThuc = $yeuCau->input('ngayKetThuc');

        DB::transaction(function () use ($hopDong, $yeuCau, $ngayKetThuc) {
            // Chốt ngày rời đi cho toàn bộ cư dân đang ở trước khi thanh lý hợp đồng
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
