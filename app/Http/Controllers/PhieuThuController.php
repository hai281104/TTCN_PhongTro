<?php

namespace App\Http\Controllers;

use App\Models\DangKyDichVu;
use App\Models\DichVu;
use App\Models\HopDong;
use App\Models\KhoanPhatSinhPhieuThu;
use App\Models\PhieuThu;
use App\Models\SuDungDichVu;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PhieuThuController extends Controller
{
    public const TIEN_TO_KHI_DIEU_CHINH = '[Điều chỉnh khiếu nại]: ';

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
            ->paginate(15)
            ->withQueryString();

        $trangThaiHieuLuc = [HopDong::TRANG_THAI_HIEU_LUC, HopDong::TRANG_THAI_SAP_HET_HAN];
        $danhSachHopDongHieuLuc = HopDong::with(['phongTro.loaiPhong', 'khachThue'])
            ->whereIn('trangThaiHD', $trangThaiHieuLuc)
            ->orderBy('maPhong', 'asc')
            ->get();

        $phieuThuToanKy = PhieuThu::theoKy($thang, $nam)->get();
        $phieuThuTheoHopDongMap = $phieuThuToanKy->keyBy('maHopDong');
        $tongDichVuTheoHopDong = SuDungDichVu::theoKy($thang, $nam)
            ->get()
            ->groupBy('maHopDong')
            ->map(fn ($items) => $items->sum('thanhTien'));

        $soHopDongChuaLapPhieu = $danhSachHopDongHieuLuc
            ->filter(fn ($hd) => !$phieuThuTheoHopDongMap->has($hd->maHopDong))
            ->count();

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

    /**
     * Phát sinh phiếu thu tự động hàng loạt vào cuối tháng cho tất cả các phòng dựa trực tiếp trên
     * danh sách dịch vụ mà từng phòng đang đăng ký sử dụng (DangKyDichVu.dangSuDung = 1),
     * bao gồm cả dịch vụ theo số lượng (Giữ xe...) và phân biệt rõ dịch vụ miễn phí theo hợp đồng.
     */
    public function lapPhieuThuKy(Request $yeuCau)
    {
        $duLieuHopLe = $yeuCau->validate([
            'thang' => ['required', 'integer', 'between:1,12'],
            'nam' => ['required', 'integer', 'between:2020,2100'],
            'maHopDong' => ['nullable', 'integer', 'exists:HopDong,maHopDong'],
            'hanThanhToan' => ['nullable', 'date'],
            'ghiChu' => ['nullable', 'string', 'max:255'],
            'tuDongApDichVuCoDinh' => ['nullable', 'boolean'],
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
        $tuDongApFallbackCoDinh = $yeuCau->boolean('tuDongApDichVuCoDinh');

        if ($maHopDong) {
            $danhSachHopDong = HopDong::with(['phongTro', 'dangKyDichVuHienTai.dichVu'])
                ->where('maHopDong', $maHopDong)
                ->get();
        } else {
            $danhSachHopDong = HopDong::with(['phongTro', 'dangKyDichVuHienTai.dichVu'])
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

        $dichVuCoDinhFallback = $tuDongApFallbackCoDinh
            ? DichVu::where('dangApDung', 1)->where('loaiTinhPhi', DichVu::LOAI_CO_DINH)->get()
            : collect();

        $soTaoMoi = 0;
        $soCapNhat = 0;
        $soBoQua = 0;

        DB::transaction(function () use (
            $danhSachHopDong,
            $dichVuCoDinhFallback,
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

                $cacDangKyPhong = $hd->dangKyDichVuHienTai;

                // 1. Tự động kết chuyển từ danh sách dịch vụ phòng đang đăng ký sử dụng (DangKyDichVu) sang SuDungDichVu kỳ này
                if ($cacDangKyPhong->isNotEmpty()) {
                    foreach ($cacDangKyPhong as $dk) {
                        $dv = $dk->dichVu;
                        if (!$dv) {
                            continue;
                        }

                        // Dịch vụ CO_DINH và THEO_SO_LUONG (như Giữ xe máy) tự động lấy đúng số lượng & trạng thái miễn phí phòng đã đăng ký
                        if (in_array($dv->loaiTinhPhi, [DichVu::LOAI_CO_DINH, DichVu::LOAI_THEO_SO_LUONG], true)) {
                            $daCoSuDung = SuDungDichVu::where('maHopDong', $hd->maHopDong)
                                ->where('maDichVu', $dv->maDichVu)
                                ->theoKy($thang, $nam)
                                ->exists();

                            if (!$daCoSuDung) {
                                SuDungDichVu::create([
                                    'maHopDong' => $hd->maHopDong,
                                    'maDichVu' => $dv->maDichVu,
                                    'thang' => $thang,
                                    'nam' => $nam,
                                    'chiSoCu' => null,
                                    'chiSoMoi' => null,
                                    'soLuong' => (float) $dk->soLuongDangKy,
                                    'laMienPhi' => $dk->laMienPhi ? 1 : 0,
                                    'donGiaApDung' => $dk->layDonGiaThucTe(),
                                    'ngayGhiNhan' => now(),
                                    'ghiChu' => $dk->laMienPhi
                                        ? 'Miễn phí theo hợp đồng'
                                        : 'Tự động kết chuyển từ dịch vụ phòng đang sử dụng',
                                ]);
                            }
                        }
                    }
                } elseif ($dichVuCoDinhFallback->isNotEmpty()) {
                    // Fallback chỉ khi phòng chưa khai báo bảng DangKyDichVu lần nào và chưa có bản ghi kỳ này
                    $chuaCoDichVuKy = SuDungDichVu::where('maHopDong', $hd->maHopDong)
                        ->theoKy($thang, $nam)
                        ->doesntExist();
                    if ($chuaCoDichVuKy) {
                        foreach ($dichVuCoDinhFallback as $dvCoDinh) {
                            SuDungDichVu::create([
                                'maHopDong' => $hd->maHopDong,
                                'maDichVu' => $dvCoDinh->maDichVu,
                                'thang' => $thang,
                                'nam' => $nam,
                                'soLuong' => 1,
                                'laMienPhi' => 0,
                                'donGiaApDung' => (float) $dvCoDinh->donGia,
                                'ngayGhiNhan' => now(),
                                'ghiChu' => 'Tự động áp dụng dịch vụ cố định',
                            ]);
                        }
                    }
                }

                $tongTienDichVu = (float) SuDungDichVu::where('maHopDong', $hd->maHopDong)
                    ->theoKy($thang, $nam)
                    ->sum('thanhTien');

                if ($phieuCu) {
                    $daSuaThuCong = strpos((string) $phieuCu->ghiChu, self::TIEN_TO_KHI_DIEU_CHINH) === 0
                        || (int) $phieuCu->tienDieuChinh !== 0;

                    $phieuCu->update([
                        // Nếu đã sửa tay tiền phòng theo khiếu nại thì giữ nguyên tienPhong và tienDieuChinh của phiếu đó
                        'tienPhong' => $daSuaThuCong ? $phieuCu->tienPhong : $hd->giaThueChot,
                        'tongTienDichVu' => $tongTienDichVu,
                        'hanThanhToan' => $hanThanhToan ?: $phieuCu->hanThanhToan,
                        'ghiChu' => $daSuaThuCong ? $phieuCu->ghiChu : ($ghiChuChung ?: $phieuCu->ghiChu),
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
                        'tienDieuChinh' => 0,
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
            $phanThongBao[] = "đồng bộ {$soCapNhat} phiếu chưa thanh toán";
        }
        if ($soBoQua > 0) {
            $phanThongBao[] = "giữ nguyên {$soBoQua} phiếu đã thanh toán";
        }

        $thongDiep = empty($phanThongBao)
            ? "Không có thay đổi phiếu thu nào trong kỳ {$kyHienThi}."
            : "Đã phát sinh phiếu thu kỳ {$kyHienThi}: " . implode(', ', $phanThongBao) . '.';

        return redirect()->route('phieu-thu.danh-sach', ['thang' => $thang, 'nam' => $nam])
            ->with('thongBaoThanhCong', $thongDiep);
    }

    /**
     * Trả về chi tiết đầy đủ của 1 phiếu thu (dịch vụ danh mục + khoản phát sinh ngoài danh mục) theo dạng JSON
     * khi người dùng bấm xem chi tiết từ bảng danh sách.
     */
    public function chiTietJson($maPhieuThu)
    {
        $phieuThu = PhieuThu::with(['hopDong.phongTro.loaiPhong', 'hopDong.khachThue', 'khoanPhatSinh'])
            ->findOrFail($maPhieuThu);

        $hd = $phieuThu->hopDong;
        $phong = optional($hd)->phongTro;
        $khach = optional($hd)->khachThue;
        $chiTietDichVu = $phieuThu->layChiTietDichVu();

        return response()->json([
            'thanhCong' => true,
            'duLieu' => [
                'maPhieuThu' => (int) $phieuThu->maPhieuThu,
                'maPhieuHienThi' => '#PT-' . str_pad((string) $phieuThu->maPhieuThu, 4, '0', STR_PAD_LEFT),
                'kyHienThi' => str_pad((string) $phieuThu->thang, 2, '0', STR_PAD_LEFT) . '/' . $phieuThu->nam,
                'soPhong' => optional($phong)->soPhong ?: '-',
                'tang' => optional($phong)->tang ?: 'Tầng 1',
                'maHopDongHienThi' => $hd ? '#HD-' . str_pad((string) $hd->maHopDong, 4, '0', STR_PAD_LEFT) : '-',
                'tenKhach' => optional($khach)->hoTen ?: '-',
                'soDienThoai' => optional($khach)->soDienThoai ?: '-',
                'ngayLap' => $phieuThu->ngayLap ? Carbon::parse($phieuThu->ngayLap)->format('d/m/Y') : '-',
                'hanThanhToan' => $phieuThu->hanThanhToan ? Carbon::parse($phieuThu->hanThanhToan)->format('d/m/Y') : '-',
                'trangThai' => $phieuThu->trangThai,
                'ngayThanhToan' => $phieuThu->ngayThanhToan ? Carbon::parse($phieuThu->ngayThanhToan)->format('d/m/Y') : null,
                'phuongThucThanhToan' => $phieuThu->phuongThucThanhToan,
                'tienPhong' => (int) $phieuThu->tienPhong,
                'tongTienDichVu' => (int) $phieuThu->tongTienDichVu,
                'tongTienPhatSinh' => (int) ($phieuThu->tongTienPhatSinh ?? 0),
                'tienDieuChinh' => (int) ($phieuThu->tienDieuChinh ?? 0),
                'tongTienPhaiTra' => (int) $phieuThu->tongTienPhaiTra,
                'ghiChu' => $phieuThu->ghiChu,
                'urlChinhSua' => route('phieu-thu.chinh-sua', $phieuThu->maPhieuThu),
                'urlXuatPhieu' => route('phieu-thu.xuat-phieu', $phieuThu->trangThai === PhieuThu::TRANG_THAI_DA_THANH_TOAN
                    ? ['maPhieuThu' => $phieuThu->maPhieuThu, 'loai' => 'hoa-don']
                    : ['maPhieuThu' => $phieuThu->maPhieuThu]),
                'dichVu' => $chiTietDichVu->map(function ($sd) {
                    $dv = $sd->dichVu;
                    return [
                        'tenDichVu' => optional($dv)->tenDichVu ?: 'Dịch vụ',
                        'donViTinh' => optional($dv)->donViTinh ?: '',
                        'chiSoCu' => $sd->chiSoCu !== null ? (float) $sd->chiSoCu : null,
                        'chiSoMoi' => $sd->chiSoMoi !== null ? (float) $sd->chiSoMoi : null,
                        'soLuong' => (float) $sd->soLuong,
                        'laMienPhi' => (bool) $sd->laMienPhi,
                        'donGiaApDung' => (int) $sd->donGiaApDung,
                        'thanhTien' => (int) $sd->thanhTien,
                    ];
                })->values()->all(),
                'khoanPhatSinh' => $phieuThu->khoanPhatSinh->map(function ($kps) {
                    return [
                        'tenKhoan' => $kps->tenKhoan,
                        'donViTinh' => $kps->donViTinh ?: 'lần',
                        'soLuong' => (float) $kps->soLuong,
                        'donGia' => (int) $kps->donGia,
                        'thanhTien' => (int) $kps->thanhTien,
                        'ghiChu' => $kps->ghiChu,
                    ];
                })->values()->all(),
            ],
        ]);
    }

    /**
     * Hiển thị màn hình chỉnh sửa trực tiếp một Phiếu thu đã phát sinh (bao gồm sửa/bỏ từng dòng dịch vụ và khoản điều chỉnh khiếu nại).
     */
    public function hienThiChinhSua($maPhieuThu)
    {
        $phieuThu = PhieuThu::with(['hopDong.phongTro.loaiPhong', 'hopDong.khachThue', 'hopDong.dangKyDichVu', 'khoanPhatSinh'])
            ->findOrFail($maPhieuThu);

        $chiTietDichVuMap = $phieuThu->layChiTietDichVu()->keyBy('maDichVu');
        $danhSachDichVu = DichVu::where('dangApDung', 1)->orderBy('maDichVu', 'asc')->get()->keyBy('maDichVu');

        foreach ($chiTietDichVuMap as $maDv => $sd) {
            if (!$danhSachDichVu->has($maDv) && $sd->dichVu) {
                $danhSachDichVu->put($maDv, $sd->dichVu);
            }
        }

        $lyDoHienTai = strpos((string) $phieuThu->ghiChu, self::TIEN_TO_KHI_DIEU_CHINH) === 0
            ? trim(substr((string) $phieuThu->ghiChu, strlen(self::TIEN_TO_KHI_DIEU_CHINH)))
            : '';

        return view('quan-ly-phieu-thu.chinh-sua', compact(
            'phieuThu',
            'chiTietDichVuMap',
            'danhSachDichVu',
            'lyDoHienTai'
        ));
    }

    /**
     * Chỉnh sửa thủ công trực tiếp trên Phiếu thu khi xử lý sai sót hoặc khiếu nại từ khách thuê:
     * - Hỗ trợ thêm/sửa/bỏ trực tiếp từng dòng dịch vụ của kỳ đó (ví dụ: bỏ dịch vụ khách đã ngưng dùng trước kỳ chốt)
     *   và đồng bộ ngược về cấu hình dịch vụ phòng (DangKyDichVu) nếu được chọn.
     * - Lưu khoản giảm trừ/phụ thu khiếu nại vào cột riêng `tienDieuChinh` để không bao giờ bị trigger CSDL ghi đè mất.
     */
    public function capNhatThuCong(Request $yeuCau, $maPhieuThu)
    {
        $phieuThu = PhieuThu::with('hopDong.phongTro')->findOrFail($maPhieuThu);

        $duLieuGop = [];
        if ($yeuCau->has('tienPhong') && is_string($yeuCau->input('tienPhong'))) {
            $duLieuGop['tienPhong'] = str_replace(['.', ',', ' '], '', $yeuCau->input('tienPhong'));
        }
        if ($yeuCau->has('tongTienDichVu') && is_string($yeuCau->input('tongTienDichVu'))) {
            $duLieuGop['tongTienDichVu'] = str_replace(['.', ',', ' '], '', $yeuCau->input('tongTienDichVu'));
        }
        if ($yeuCau->has('tienDieuChinh') && is_string($yeuCau->input('tienDieuChinh'))) {
            $chuoiDc = trim($yeuCau->input('tienDieuChinh'));
            $laAm = strpos($chuoiDc, '-') === 0;
            $soSach = preg_replace('/\D/', '', $chuoiDc);
            $duLieuGop['tienDieuChinh'] = $soSach !== '' ? ($laAm ? '-' . $soSach : $soSach) : '0';
        }
        if (!empty($duLieuGop)) {
            $yeuCau->merge($duLieuGop);
        }

        $duLieuHopLe = $yeuCau->validate([
            'tienPhong' => ['required', 'numeric', 'min:0'],
            'tongTienDichVu' => ['nullable', 'numeric', 'min:0'],
            'tienDieuChinh' => ['nullable', 'numeric'],
            'hanThanhToan' => ['nullable', 'date'],
            'trangThai' => ['nullable', 'in:CHUA_THANH_TOAN,DA_THANH_TOAN'],
            'lyDoDieuChinh' => ['required', 'string', 'max:200'],
            'dichVuPhieu' => ['nullable', 'array'],
            'khoanPhatSinh' => ['nullable', 'array'],
            'khoanPhatSinh.*.tenKhoan' => ['nullable', 'string', 'max:150'],
            'khoanPhatSinh.*.donViTinh' => ['nullable', 'string', 'max:50'],
            'khoanPhatSinh.*.soLuong' => ['nullable', 'numeric', 'min:0'],
            'khoanPhatSinh.*.donGia' => ['nullable'],
            'khoanPhatSinh.*.ghiChu' => ['nullable', 'string', 'max:255'],
            'capNhatDangKyPhong' => ['nullable', 'boolean'],
        ], [
            'tienPhong.required' => 'Vui lòng nhập số tiền phòng.',
            'tienPhong.numeric' => 'Tiền phòng phải là số hợp lệ.',
            'tienPhong.min' => 'Tiền phòng không được âm.',
            'lyDoDieuChinh.required' => 'Vui lòng nhập nội dung khiếu nại / lý do chỉnh sửa phiếu thu.',
            'lyDoDieuChinh.max' => 'Lý do chỉnh sửa không được vượt quá 200 ký tự.',
        ]);

        $capNhatDangKyPhong = $yeuCau->boolean('capNhatDangKyPhong');
        $trangThaiMoi = !empty($duLieuHopLe['trangThai']) ? $duLieuHopLe['trangThai'] : $phieuThu->trangThai;

        DB::transaction(function () use ($phieuThu, $yeuCau, $duLieuHopLe, $capNhatDangKyPhong, $trangThaiMoi) {
            // Nếu phiếu trước đó đã thanh toán nhưng cần sửa dòng dịch vụ -> tạm mở khóa CHUA_THANH_TOAN trước để sửa SuDungDichVu
            if ($phieuThu->trangThai === PhieuThu::TRANG_THAI_DA_THANH_TOAN && !empty($duLieuHopLe['dichVuPhieu'])) {
                $phieuThu->update([
                    'trangThai' => PhieuThu::TRANG_THAI_CHUA_THANH_TOAN,
                    'ngayThanhToan' => null,
                    'phuongThucThanhToan' => null,
                ]);
            }

            // 1. Nếu form gửi chi tiết từng dòng dịch vụ trên phiếu thu -> cập nhật / gỡ bỏ trực tiếp các dòng đó
            if (!empty($duLieuHopLe['dichVuPhieu']) && is_array($duLieuHopLe['dichVuPhieu'])) {
                $dichVuMap = DichVu::whereIn('maDichVu', array_keys($duLieuHopLe['dichVuPhieu']))->get()->keyBy('maDichVu');

                foreach ($duLieuHopLe['dichVuPhieu'] as $maDv => $dong) {
                    $dv = $dichVuMap->get((int) $maDv);
                    if (!$dv || !is_array($dong)) {
                        continue;
                    }

                    $apDung = isset($dong['apDung']) && filter_var($dong['apDung'], FILTER_VALIDATE_BOOLEAN);
                    $laMienPhi = isset($dong['laMienPhi']) && filter_var($dong['laMienPhi'], FILTER_VALIDATE_BOOLEAN);

                    if (!$apDung) {
                        // Bỏ dịch vụ khỏi kỳ chốt hiện tại của phiếu thu
                        SuDungDichVu::where('maHopDong', $phieuThu->maHopDong)
                            ->where('maDichVu', $dv->maDichVu)
                            ->theoKy($phieuThu->thang, $phieuThu->nam)
                            ->delete();

                        if ($capNhatDangKyPhong) {
                            DangKyDichVu::where('maHopDong', $phieuThu->maHopDong)
                                ->where('maDichVu', $dv->maDichVu)
                                ->update(['dangSuDung' => 0, 'ngayKetThuc' => now()->toDateString()]);
                        }
                        continue;
                    }

                    if ($dv->loaiTinhPhi === DichVu::LOAI_THEO_CHI_SO) {
                        $chiSoCu = isset($dong['chiSoCu']) && is_numeric($dong['chiSoCu']) ? max(0, (float) $dong['chiSoCu']) : 0;
                        $chiSoMoi = isset($dong['chiSoMoi']) && is_numeric($dong['chiSoMoi']) ? max($chiSoCu, (float) $dong['chiSoMoi']) : $chiSoCu;
                        $soLuong = $chiSoMoi - $chiSoCu;
                    } else {
                        $chiSoCu = null;
                        $chiSoMoi = null;
                        $soLuong = isset($dong['soLuong']) && is_numeric($dong['soLuong']) ? max(0, (float) $dong['soLuong']) : 1;
                    }

                    $donGia = $laMienPhi
                        ? 0.0
                        : (isset($dong['donGiaApDung']) && $dong['donGiaApDung'] !== ''
                            ? max(0, (float) str_replace(['.', ',', ' '], '', (string) $dong['donGiaApDung']))
                            : (float) $dv->donGia);

                    SuDungDichVu::updateOrCreate(
                        [
                            'maHopDong' => $phieuThu->maHopDong,
                            'maDichVu' => $dv->maDichVu,
                            'thang' => $phieuThu->thang,
                            'nam' => $phieuThu->nam,
                        ],
                        [
                            'chiSoCu' => $chiSoCu,
                            'chiSoMoi' => $chiSoMoi,
                            'soLuong' => $soLuong,
                            'laMienPhi' => $laMienPhi ? 1 : 0,
                            'donGiaApDung' => $donGia,
                            'ngayGhiNhan' => now(),
                            'ghiChu' => 'Điều chỉnh trực tiếp trên phiếu thu',
                        ]
                    );

                    if ($capNhatDangKyPhong) {
                        DangKyDichVu::updateOrCreate(
                            [
                                'maHopDong' => $phieuThu->maHopDong,
                                'maDichVu' => $dv->maDichVu,
                            ],
                            [
                                'soLuongDangKy' => $dv->loaiTinhPhi === DichVu::LOAI_THEO_CHI_SO ? 1 : $soLuong,
                                'laMienPhi' => $laMienPhi ? 1 : 0,
                                'dangSuDung' => 1,
                                'ngayKetThuc' => null,
                            ]
                        );
                    }
                }
            }

            $tongDichVuThucTe = (float) SuDungDichVu::where('maHopDong', $phieuThu->maHopDong)
                ->theoKy($phieuThu->thang, $phieuThu->nam)
                ->sum('thanhTien');

            // 1b. Cập nhật các khoản phát sinh / dịch vụ ngoài danh mục riêng của phiếu thu này
            if ($yeuCau->boolean('coGuiKhoanPhatSinh') || $yeuCau->has('khoanPhatSinh')) {
                KhoanPhatSinhPhieuThu::where('maPhieuThu', $phieuThu->maPhieuThu)->delete();

                $danhSachPhatSinh = $duLieuHopLe['khoanPhatSinh'] ?? [];
                if (is_array($danhSachPhatSinh)) {
                    foreach ($danhSachPhatSinh as $dongPs) {
                        if (!is_array($dongPs)) {
                            continue;
                        }
                        $tenKhoan = isset($dongPs['tenKhoan']) ? trim((string) $dongPs['tenKhoan']) : '';
                        if ($tenKhoan === '') {
                            continue;
                        }
                        $donViTinh = isset($dongPs['donViTinh']) && trim((string) $dongPs['donViTinh']) !== ''
                            ? trim((string) $dongPs['donViTinh'])
                            : 'lần';
                        $soLuongPs = isset($dongPs['soLuong']) && is_numeric($dongPs['soLuong'])
                            ? max(0, (float) $dongPs['soLuong'])
                            : 1.0;
                        $chuoiDonGiaPs = isset($dongPs['donGia'])
                            ? str_replace(['.', ',', ' '], '', (string) $dongPs['donGia'])
                            : '0';
                        $donGiaPs = is_numeric($chuoiDonGiaPs) ? max(0, (float) $chuoiDonGiaPs) : 0.0;
                        $ghiChuPs = isset($dongPs['ghiChu']) && trim((string) $dongPs['ghiChu']) !== ''
                            ? trim((string) $dongPs['ghiChu'])
                            : null;

                        KhoanPhatSinhPhieuThu::create([
                            'maPhieuThu' => $phieuThu->maPhieuThu,
                            'tenKhoan' => mb_substr($tenKhoan, 0, 150, 'UTF-8'),
                            'donViTinh' => mb_substr($donViTinh, 0, 50, 'UTF-8'),
                            'soLuong' => $soLuongPs,
                            'donGia' => $donGiaPs,
                            'ghiChu' => $ghiChuPs ? mb_substr($ghiChuPs, 0, 255, 'UTF-8') : null,
                        ]);
                    }
                }
            }

            $tongPhatSinhThucTe = (float) KhoanPhatSinhPhieuThu::where('maPhieuThu', $phieuThu->maPhieuThu)
                ->sum('thanhTien');

            // 2. Tính toán khoản điều chỉnh khiếu nại an toàn vào cột riêng `tienDieuChinh`
            if ($yeuCau->filled('tienDieuChinh')) {
                $tienDieuChinh = (float) $duLieuHopLe['tienDieuChinh'];
            } elseif (isset($duLieuHopLe['tongTienDichVu']) && empty($duLieuHopLe['dichVuPhieu'])) {
                // Tương thích với trường hợp chỉnh nhanh tổng tiền dịch vụ: quy chênh lệch sang `tienDieuChinh` để bảo toàn vĩnh viễn!
                $tienDieuChinh = (float) $duLieuHopLe['tongTienDichVu'] - $tongDichVuThucTe;
            } else {
                $tienDieuChinh = 0.0;
            }

            $tienPhongMoi = (float) $duLieuHopLe['tienPhong'];
            if (($tienPhongMoi + $tongDichVuThucTe + $tongPhatSinhThucTe + $tienDieuChinh) < 0) {
                $tienDieuChinh = -($tienPhongMoi + $tongDichVuThucTe + $tongPhatSinhThucTe);
            }

            $lyDo = trim($duLieuHopLe['lyDoDieuChinh']);
            $ghiChuMoi = strpos($lyDo, self::TIEN_TO_KHI_DIEU_CHINH) === 0
                ? mb_substr($lyDo, 0, 255, 'UTF-8')
                : mb_substr(self::TIEN_TO_KHI_DIEU_CHINH . $lyDo, 0, 255, 'UTF-8');

            $mangCapNhat = [
                'tienPhong' => $tienPhongMoi,
                'tongTienDichVu' => $tongDichVuThucTe,
                'tongTienPhatSinh' => $tongPhatSinhThucTe,
                'tienDieuChinh' => $tienDieuChinh,
                'hanThanhToan' => !empty($duLieuHopLe['hanThanhToan']) ? $duLieuHopLe['hanThanhToan'] : $phieuThu->hanThanhToan,
                'trangThai' => $trangThaiMoi,
                'ghiChu' => $ghiChuMoi,
            ];

            if ($trangThaiMoi === PhieuThu::TRANG_THAI_CHUA_THANH_TOAN) {
                $mangCapNhat['ngayThanhToan'] = null;
                $mangCapNhat['phuongThucThanhToan'] = null;
            }

            $phieuThu->update($mangCapNhat);
        });

        $phieuThu->refresh();
        $soPhong = optional(optional($phieuThu->hopDong)->phongTro)->soPhong ?: '';
        $kyHienThi = str_pad((string) $phieuThu->thang, 2, '0', STR_PAD_LEFT) . "/{$phieuThu->nam}";
        $tongSauDieuChinh = number_format((float) $phieuThu->tongTienPhaiTra, 0, ',', '.') . ' đ';

        return redirect()->route('phieu-thu.danh-sach', ['thang' => $phieuThu->thang, 'nam' => $phieuThu->nam])
            ->with(
                'thongBaoThanhCong',
                "Đã cập nhật phiếu thu kỳ {$kyHienThi} của Phòng {$soPhong} thành công (Tổng phải trả mới: {$tongSauDieuChinh})."
            );
    }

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

        $ghiChuCu = (string) $phieuThu->ghiChu;
        $ghiChuNhap = isset($duLieuHopLe['ghiChu']) ? trim((string) $duLieuHopLe['ghiChu']) : '';
        $ghiChuLuu = $ghiChuCu;

        if ($ghiChuNhap !== '' && $ghiChuNhap !== $ghiChuCu) {
            if (strpos($ghiChuCu, self::TIEN_TO_KHI_DIEU_CHINH) === 0 && strpos($ghiChuNhap, self::TIEN_TO_KHI_DIEU_CHINH) !== 0) {
                $ghiChuLuu = mb_substr($ghiChuCu . ' | TT: ' . $ghiChuNhap, 0, 255, 'UTF-8');
            } else {
                $ghiChuLuu = $ghiChuNhap;
            }
        }

        $tongTienDichVuMoiNhat = (float) SuDungDichVu::where('maHopDong', $phieuThu->maHopDong)
            ->theoKy($phieuThu->thang, $phieuThu->nam)
            ->sum('thanhTien');

        // Nếu phiếu từng có chênh lệch trên tongTienDichVu cũ (chưa qua tienDieuChinh), giữ nguyên; còn lại cập nhật tongTienDichVu và bảo toàn 100% tienDieuChinh!
        $phieuThu->update([
            'tongTienDichVu' => $tongTienDichVuMoiNhat > 0 ? $tongTienDichVuMoiNhat : $phieuThu->tongTienDichVu,
            'trangThai' => PhieuThu::TRANG_THAI_DA_THANH_TOAN,
            'phuongThucThanhToan' => $duLieuHopLe['phuongThucThanhToan'],
            'ngayThanhToan' => !empty($duLieuHopLe['ngayThanhToan']) ? $duLieuHopLe['ngayThanhToan'] : now()->toDateString(),
            'ghiChu' => $ghiChuLuu,
        ]);

        $soPhong = optional(optional($phieuThu->hopDong)->phongTro)->soPhong ?: '';
        $kyHienThi = str_pad((string) $phieuThu->thang, 2, '0', STR_PAD_LEFT) . "/{$phieuThu->nam}";

        return redirect()->route('phieu-thu.danh-sach', ['thang' => $phieuThu->thang, 'nam' => $phieuThu->nam])
            ->with('thongBaoThanhCong', "Đã xác nhận thanh toán phiếu thu kỳ {$kyHienThi} của Phòng {$soPhong}.");
    }

    public function xuatPhieu(Request $yeuCau, $maPhieuThu)
    {
        $phieuThu = PhieuThu::with(['hopDong.phongTro.loaiPhong', 'hopDong.khachThue', 'khoanPhatSinh'])
            ->findOrFail($maPhieuThu);

        $chiTietDichVu = $phieuThu->layChiTietDichVu();
        $danhSachPhatSinh = $phieuThu->khoanPhatSinh;
        $laHoaDon = $phieuThu->trangThai === PhieuThu::TRANG_THAI_DA_THANH_TOAN;

        return view('quan-ly-phieu-thu.xuat-phieu', compact('phieuThu', 'chiTietDichVu', 'danhSachPhatSinh', 'laHoaDon'));
    }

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
