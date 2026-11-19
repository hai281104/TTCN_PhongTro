<?php

namespace App\Http\Controllers;

use App\Models\HopDong;
use App\Models\PhieuThu;
use App\Models\SuDungDichVu;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PhieuThuController extends Controller
{
    // Hiển thị danh sách phiếu thu tiền phòng & dịch vụ theo kỳ tháng/năm.
    public function danhSach(Request $yeuCau)
    {
        $thang = max(1, min(12, (int) $yeuCau->input('thang', now()->month)));
        $nam = max(2020, min(2100, (int) $yeuCau->input('nam', now()->year)));

        $truyVan = PhieuThu::with(['hopDong.phongTro.loaiPhong', 'hopDong.khachThue'])
            ->theoKy($thang, $nam);

        $cacTrangThaiHopLe = [
            PhieuThu::TRANG_THAI_CHUA_THANH_TOAN,
            PhieuThu::TRANG_THAI_DA_THANH_TOAN,
        ];
        if ($yeuCau->filled('trangThai') && in_array($yeuCau->input('trangThai'), $cacTrangThaiHopLe, true)) {
            $truyVan->where('trangThai', $yeuCau->input('trangThai'));
        }

        if ($yeuCau->filled('maHopDong') && is_numeric($yeuCau->input('maHopDong'))) {
            $truyVan->where('maHopDong', (int) $yeuCau->input('maHopDong'));
        }

        if ($yeuCau->filled('tuKhoa')) {
            $tuKhoa = trim($yeuCau->input('tuKhoa'));
            $truyVan->whereHas('hopDong', function ($sub) use ($tuKhoa) {
                $sub->whereHas('phongTro', fn ($q) => $q->where('soPhong', 'like', "%{$tuKhoa}%"))
                    ->orWhereHas('khachThue', function ($q) use ($tuKhoa) {
                        $q->where('hoTen', 'like', "%{$tuKhoa}%")
                            ->orWhere('soDienThoai', 'like', "%{$tuKhoa}%");
                    });
            });
        }

        $danhSachPhieuThu = $truyVan
            ->orderByRaw("FIELD(trangThai, 'CHUA_THANH_TOAN', 'DA_THANH_TOAN')")
            ->orderByDesc('maPhieuThu')
            ->get();

        // Nạp chi tiết sử dụng dịch vụ cho từng phiếu thu trong kỳ (tránh N+1 query)
        $maHopDongPhieuList = $danhSachPhieuThu->pluck('maHopDong')->unique()->values()->all();
        $chiTietTheoHopDong = collect();
        if (!empty($maHopDongPhieuList)) {
            $chiTietTheoHopDong = SuDungDichVu::with('dichVu')
                ->theoKy($thang, $nam)
                ->whereIn('maHopDong', $maHopDongPhieuList)
                ->orderBy('maDichVu', 'asc')
                ->get()
                ->groupBy('maHopDong');
        }

        $danhSachPhieuThu->each(function ($pt) use ($chiTietTheoHopDong) {
            $pt->setRelation('chiTietDichVu', $chiTietTheoHopDong->get($pt->maHopDong) ?? collect());
        });

        // Danh sách hợp đồng đang hiệu lực để lập phiếu thu kỳ & bộ lọc
        $trangThaiHieuLuc = [HopDong::TRANG_THAI_HIEU_LUC, HopDong::TRANG_THAI_SAP_HET_HAN];
        $danhSachHopDongHieuLuc = HopDong::with(['phongTro.loaiPhong', 'khachThue'])
            ->whereIn('trangThaiHD', $trangThaiHieuLuc)
            ->get()
            ->sortBy(fn ($hd) => optional($hd->phongTro)->soPhong)
            ->values();

        $phieuThuToanKy = PhieuThu::theoKy($thang, $nam)->get();
        $phieuThuTheoHopDongMap = $phieuThuToanKy->keyBy('maHopDong');
        $tongDichVuTheoHopDong = SuDungDichVu::theoKy($thang, $nam)
            ->get()
            ->groupBy('maHopDong')
            ->map(fn ($items) => $items->sum('thanhTien'));

        $soHopDongChuaLapPhieu = $danhSachHopDongHieuLuc
            ->filter(fn ($hd) => !$phieuThuTheoHopDongMap->has($hd->maHopDong))
            ->count();

        // Thống kê KPI toàn kỳ đang chọn
        $tongSoPhieuKy = $phieuThuToanKy->count();
        $soPhieuDaThanhToanKy = $phieuThuToanKy->where('trangThai', PhieuThu::TRANG_THAI_DA_THANH_TOAN)->count();
        $soPhieuChuaThanhToanKy = $phieuThuToanKy->where('trangThai', PhieuThu::TRANG_THAI_CHUA_THANH_TOAN)->count();
        $tongTienPhaiThuKy = $phieuThuToanKy->sum('tongTienPhaiTra');
        $tongTienDaThuKy = $phieuThuToanKy->where('trangThai', PhieuThu::TRANG_THAI_DA_THANH_TOAN)->sum('tongTienPhaiTra');
        $tongCongNoKy = $phieuThuToanKy->where('trangThai', PhieuThu::TRANG_THAI_CHUA_THANH_TOAN)->sum('tongTienPhaiTra');

        $hanThanhToanMacDinh = Carbon::createFromDate($nam, $thang, 1)->addMonthNoOverflow()->day(5)->format('Y-m-d');

        return view('quan-ly-phieu-thu.danh-sach', compact(
            'thang',
            'nam',
            'danhSachPhieuThu',
            'danhSachHopDongHieuLuc',
            'phieuThuTheoHopDongMap',
            'tongDichVuTheoHopDong',
            'soHopDongChuaLapPhieu',
            'tongSoPhieuKy',
            'soPhieuDaThanhToanKy',
            'soPhieuChuaThanhToanKy',
            'tongTienPhaiThuKy',
            'tongTienDaThuKy',
            'tongCongNoKy',
            'hanThanhToanMacDinh'
        ));
    }

    // Lập (hoặc cập nhật) phiếu thu tự động từ giá thuê hợp đồng + tổng tiền sử dụng dịch vụ kỳ X.
    public function lapPhieuThuKy(Request $yeuCau)
    {
        $duLieuHopLe = $yeuCau->validate([
            'thang' => ['required', 'integer', 'between:1,12'],
            'nam' => ['required', 'integer', 'between:2020,2100'],
            'maHopDong' => ['nullable', 'integer', 'exists:HopDong,maHopDong'],
            'hanThanhToan' => ['nullable', 'date'],
            'ghiChu' => ['nullable', 'string', 'max:255'],
        ], [
            'thang.required' => 'Vui lòng chọn tháng lập phiếu thu.',
            'thang.between' => 'Tháng phải từ 1 đến 12.',
            'nam.required' => 'Vui lòng chọn năm lập phiếu thu.',
            'maHopDong.exists' => 'Hợp đồng được chọn không tồn tại.',
            'hanThanhToan.date' => 'Hạn thanh toán không đúng định dạng.',
        ]);

        $thang = (int) $duLieuHopLe['thang'];
        $nam = (int) $duLieuHopLe['nam'];
        $maHopDong = !empty($duLieuHopLe['maHopDong']) ? (int) $duLieuHopLe['maHopDong'] : null;

        if ($maHopDong) {
            $danhSachHopDong = HopDong::with('phongTro')->where('maHopDong', $maHopDong)->get();
        } else {
            $danhSachHopDong = HopDong::with('phongTro')
                ->whereIn('trangThaiHD', [HopDong::TRANG_THAI_HIEU_LUC, HopDong::TRANG_THAI_SAP_HET_HAN])
                ->get();
        }

        if ($danhSachHopDong->isEmpty()) {
            return back()->with('thongBaoLoi', 'Không có hợp đồng hiệu lực nào để lập phiếu thu.');
        }

        if ($maHopDong) {
            $daThuTruocDo = PhieuThu::where('maHopDong', $maHopDong)
                ->theoKy($thang, $nam)
                ->where('trangThai', PhieuThu::TRANG_THAI_DA_THANH_TOAN)
                ->exists();
            if ($daThuTruocDo) {
                $soPhong = optional($danhSachHopDong->first()->phongTro)->soPhong ?: '';
                return back()->with('thongBaoLoi', "Phiếu thu tháng {$thang}/{$nam} của Phòng {$soPhong} đã thanh toán, không thể lập lại.");
            }
        }

        $hanThanhToan = !empty($duLieuHopLe['hanThanhToan'])
            ? $duLieuHopLe['hanThanhToan']
            : Carbon::createFromDate($nam, $thang, 1)->addMonthNoOverflow()->day(5)->format('Y-m-d');
        $ghiChuChung = isset($duLieuHopLe['ghiChu']) && trim((string) $duLieuHopLe['ghiChu']) !== ''
            ? trim((string) $duLieuHopLe['ghiChu'])
            : 'Tiền phòng và dịch vụ tháng ' . str_pad((string) $thang, 2, '0', STR_PAD_LEFT) . "/{$nam}";

        $soTaoMoi = 0;
        $soCapNhat = 0;
        $soBoQua = 0;

        DB::transaction(function () use (
            $danhSachHopDong,
            $thang,
            $nam,
            $hanThanhToan,
            $ghiChuChung,
            &$soTaoMoi,
            &$soCapNhat,
            &$soBoQua
        ) {
            foreach ($danhSachHopDong as $hd) {
                $phieuCu = PhieuThu::where('maHopDong', $hd->maHopDong)
                    ->theoKy($thang, $nam)
                    ->first();

                if ($phieuCu && $phieuCu->trangThai === PhieuThu::TRANG_THAI_DA_THANH_TOAN) {
                    $soBoQua += 1;
                    continue;
                }

                $tongTienDichVu = (float) SuDungDichVu::where('maHopDong', $hd->maHopDong)
                    ->theoKy($thang, $nam)
                    ->sum('thanhTien');

                if ($phieuCu) {
                    $phieuCu->update([
                        'tienPhong' => $hd->giaThueChot,
                        'tongTienDichVu' => $tongTienDichVu,
                        'hanThanhToan' => $hanThanhToan ?: $phieuCu->hanThanhToan,
                        'ghiChu' => $ghiChuChung ?: $phieuCu->ghiChu,
                    ]);
                    $soCapNhat += 1;
                } else {
                    PhieuThu::create([
                        'maHopDong' => $hd->maHopDong,
                        'thang' => $thang,
                        'nam' => $nam,
                        'ngayLap' => now()->toDateString(),
                        'hanThanhToan' => $hanThanhToan,
                        'tienPhong' => $hd->giaThueChot,
                        'tongTienDichVu' => $tongTienDichVu,
                        'trangThai' => PhieuThu::TRANG_THAI_CHUA_THANH_TOAN,
                        'ngayThanhToan' => null,
                        'phuongThucThanhToan' => null,
                        'ghiChu' => $ghiChuChung,
                    ]);
                    $soTaoMoi += 1;
                }
            }
        });

        $kyHienThi = str_pad((string) $thang, 2, '0', STR_PAD_LEFT) . "/{$nam}";
        $phanThongBao = [];
        if ($soTaoMoi > 0) {
            $phanThongBao[] = "tạo mới {$soTaoMoi} phiếu";
        }
        if ($soCapNhat > 0) {
            $phanThongBao[] = "cập nhật số liệu {$soCapNhat} phiếu chưa thanh toán";
        }
        if ($soBoQua > 0) {
            $phanThongBao[] = "giữ nguyên {$soBoQua} phiếu đã thanh toán";
        }

        $thongDiep = empty($phanThongBao)
            ? "Không có thay đổi phiếu thu nào trong kỳ {$kyHienThi}."
            : "Đã lập phiếu thu kỳ {$kyHienThi}: " . implode(', ', $phanThongBao) . '.';

        return redirect()->route('phieu-thu.danh-sach', ['thang' => $thang, 'nam' => $nam])
            ->with('thongBaoThanhCong', $thongDiep);
    }

    // Xác nhận khách đã trả tiền -> chuyển trạng thái DA_THANH_TOAN và ghi nhận ngày thanh toán.
    public function xacNhanThanhToan(Request $yeuCau, $maPhieuThu)
    {
        $phieuThu = PhieuThu::with('hopDong.phongTro')->findOrFail($maPhieuThu);

        if ($phieuThu->trangThai === PhieuThu::TRANG_THAI_DA_THANH_TOAN) {
            return back()->with('thongBaoLoi', 'Phiếu thu này đã được xác nhận thanh toán trước đó.');
        }

        $duLieuHopLe = $yeuCau->validate([
            'phuongThucThanhToan' => ['required', 'in:TIEN_MAT,CHUYEN_KHOAN'],
            'ngayThanhToan' => ['nullable', 'date'],
            'ghiChu' => ['nullable', 'string', 'max:255'],
        ], [
            'phuongThucThanhToan.required' => 'Vui lòng chọn phương thức thanh toán.',
            'phuongThucThanhToan.in' => 'Phương thức thanh toán không hợp lệ.',
            'ngayThanhToan.date' => 'Ngày thanh toán không đúng định dạng.',
        ]);

        // Đồng bộ lại tổng tiền dịch vụ lần cuối trước khi chốt thanh toán
        $tongTienDichVuMoiNhat = (float) SuDungDichVu::where('maHopDong', $phieuThu->maHopDong)
            ->theoKy($phieuThu->thang, $phieuThu->nam)
            ->sum('thanhTien');

        $phieuThu->update([
            'tongTienDichVu' => $tongTienDichVuMoiNhat,
            'trangThai' => PhieuThu::TRANG_THAI_DA_THANH_TOAN,
            'phuongThucThanhToan' => $duLieuHopLe['phuongThucThanhToan'],
            'ngayThanhToan' => !empty($duLieuHopLe['ngayThanhToan']) ? $duLieuHopLe['ngayThanhToan'] : now()->toDateString(),
            'ghiChu' => isset($duLieuHopLe['ghiChu']) && trim((string) $duLieuHopLe['ghiChu']) !== ''
                ? trim((string) $duLieuHopLe['ghiChu'])
                : $phieuThu->ghiChu,
        ]);

        $soPhong = optional(optional($phieuThu->hopDong)->phongTro)->soPhong ?: '';
        $kyHienThi = str_pad((string) $phieuThu->thang, 2, '0', STR_PAD_LEFT) . "/{$phieuThu->nam}";

        return redirect()->route('phieu-thu.danh-sach', ['thang' => $phieuThu->thang, 'nam' => $phieuThu->nam])
            ->with('thongBaoThanhCong', "Đã xác nhận thanh toán phiếu thu kỳ {$kyHienThi} của Phòng {$soPhong}.");
    }

    // Xuất Phiếu thông báo tiền trọ (khi chưa thanh toán) hoặc Hóa đơn (khi đã thanh toán và khách yêu cầu).
    public function xuatPhieu(Request $yeuCau, $maPhieuThu)
    {
        $phieuThu = PhieuThu::with(['hopDong.phongTro.loaiPhong', 'hopDong.khachThue'])
            ->findOrFail($maPhieuThu);

        $chiTietDichVu = $phieuThu->layChiTietDichVu();
        $laHoaDon = $phieuThu->trangThai === PhieuThu::TRANG_THAI_DA_THANH_TOAN;

        return view('quan-ly-phieu-thu.xuat-phieu', compact('phieuThu', 'chiTietDichVu', 'laHoaDon'));
    }

    // Xóa phiếu thu chưa thanh toán (chặn xóa phiếu thu đã thanh toán để bảo toàn sổ sách).
    public function xoa($maPhieuThu)
    {
        $phieuThu = PhieuThu::with('hopDong.phongTro')->findOrFail($maPhieuThu);

        if ($phieuThu->trangThai === PhieuThu::TRANG_THAI_DA_THANH_TOAN) {
            return back()->with('thongBaoLoi', 'Phiếu thu đã thanh toán không được phép xóa để bảo toàn lịch sử thu tiền.');
        }

        $thang = $phieuThu->thang;
        $nam = $phieuThu->nam;
        $soPhong = optional(optional($phieuThu->hopDong)->phongTro)->soPhong ?: '';
        $phieuThu->delete();

        return redirect()->route('phieu-thu.danh-sach', ['thang' => $thang, 'nam' => $nam])
            ->with('thongBaoThanhCong', "Đã xóa phiếu thu chưa thanh toán kỳ {$thang}/{$nam} của Phòng {$soPhong}.");
    }
}

