<?php

namespace App\Http\Controllers;

use App\Models\DangKyDichVu;
use App\Models\DichVu;
use App\Models\HopDong;
use App\Models\PhieuThu;
use App\Models\SuDungDichVu;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SuDungDichVuController extends Controller
{
    /**
     * Màn hình Quản lý Dịch vụ Phòng & Chốt sử dụng theo kỳ:
     * - Danh sách phòng đang thuê được phân trang gọn nhẹ (không tải toàn bộ lịch sử sử dụng của mọi phòng lên cùng lúc).
     * - Khi chọn 1 phòng cụ thể (?maHopDong=...): Hiển thị giao diện thiết lập/cập nhật danh sách dịch vụ phòng đang dùng
     *   (phân biệt rõ dịch vụ miễn phí theo hợp đồng vs dịch vụ tính phí, giữ nguyên qua các tháng) và bảng chốt số kỳ hiện tại.
     */
    public function danhSach(Request $yeuCau)
    {
        $thang = max(1, min(12, (int) $yeuCau->input('thang', now()->month)));
        $nam = max(2020, min(2100, (int) $yeuCau->input('nam', now()->year)));

        $kyTruoc = Carbon::createFromDate($nam, $thang, 1)->subMonthNoOverflow();
        $thangTruoc = (int) $kyTruoc->month;
        $namTruoc = (int) $kyTruoc->year;

        $trangThaiHieuLuc = [HopDong::TRANG_THAI_HIEU_LUC, HopDong::TRANG_THAI_SAP_HET_HAN];

        // Truy vấn gọn danh sách phòng đang thuê (phân trang, chỉ lấy số đếm tóm tắt, không nạp tràn toàn bộ lịch sử)
        $truyVanDanhSach = HopDong::with([
            'phongTro.loaiPhong',
            'khachThue',
            'phieuThu' => function ($q) use ($thang, $nam) {
                $q->where('thang', $thang)->where('nam', $nam);
            },
        ])
            ->withCount([
                'dangKyDichVuHienTai as so_dv_dang_dung_count',
                'dangKyDichVuHienTai as so_dv_mien_phi_count' => function ($q) {
                    $q->where('laMienPhi', 1);
                },
                'suDungDichVu as so_dv_da_chot_ky_count' => function ($q) use ($thang, $nam) {
                    $q->where('thang', $thang)->where('nam', $nam);
                },
            ])
            ->withSum(
                ['suDungDichVu as tong_tien_dv_ky' => function ($q) use ($thang, $nam) {
                    $q->where('thang', $thang)->where('nam', $nam);
                }],
                'thanhTien'
            )
            ->whereIn('trangThaiHD', $trangThaiHieuLuc);

        if ($yeuCau->filled('tuKhoa')) {
            $tuKhoa = trim($yeuCau->input('tuKhoa'));
            $truyVanDanhSach->where(function ($sub) use ($tuKhoa) {
                $sub->whereHas('phongTro', fn ($q) => $q->where('soPhong', 'like', "%{$tuKhoa}%"))
                    ->orWhereHas('khachThue', fn ($q) => $q->where('hoTen', 'like', "%{$tuKhoa}%"));
            });
        }

        $danhSachHopDong = $truyVanDanhSach
            ->orderBy('maPhong', 'asc')
            ->paginate(15)
            ->withQueryString();

        $danhSachDichVu = DichVu::where('dangApDung', 1)
            ->orderBy('maDichVu', 'asc')
            ->get();

        // Chỉ khi người dùng chọn 1 phòng cụ thể (?maHopDong=...) mới nạp chi tiết cấu hình dịch vụ & chốt kỳ của phòng đó
        $hopDongDangChon = null;
        $bangCauHinhDichVuPhong = [];
        $phieuThuPhongChon = null;
        $daKhoaPhieuPhongChon = false;

        if ($yeuCau->filled('maHopDong') && is_numeric($yeuCau->input('maHopDong'))) {
            $maHopDongChon = (int) $yeuCau->input('maHopDong');
            $hopDongDangChon = HopDong::with([
                'phongTro.loaiPhong',
                'khachThue',
                'dangKyDichVu.dichVu',
                'suDungDichVu' => function ($q) use ($thang, $nam) {
                    $q->with('dichVu')->where('thang', $thang)->where('nam', $nam)->orderBy('maDichVu');
                },
                'phieuThu' => function ($q) use ($thang, $nam) {
                    $q->where('thang', $thang)->where('nam', $nam);
                },
            ])->find($maHopDongChon);

            if ($hopDongDangChon) {
                $phieuThuPhongChon = $hopDongDangChon->phieuThu->first();
                $daKhoaPhieuPhongChon = $phieuThuPhongChon
                    && $phieuThuPhongChon->trangThai === PhieuThu::TRANG_THAI_DA_THANH_TOAN;

                $dangKyMap = $hopDongDangChon->dangKyDichVu->keyBy('maDichVu');
                $suDungKyMap = $hopDongDangChon->suDungDichVu->keyBy('maDichVu');

                // Tập hợp danh mục dịch vụ đang áp dụng + dịch vụ đã chốt trong kỳ (nếu dịch vụ đó sau này ngưng áp dụng)
                $cacDichVuXet = $danhSachDichVu->keyBy('maDichVu');
                foreach ($suDungKyMap as $maDv => $sd) {
                    if (!$cacDichVuXet->has($maDv) && $sd->dichVu) {
                        $cacDichVuXet->put($maDv, $sd->dichVu);
                    }
                }

                foreach ($cacDichVuXet as $dv) {
                    $dangKy = $dangKyMap->get($dv->maDichVu);
                    $suDungHienTai = $suDungKyMap->get($dv->maDichVu);

                    // Tra cứu chỉ số mới gần nhất trước kỳ đang chọn của riêng phòng này để gợi ý làm chỉ số cũ
                    $banGanNhatTruocDo = null;
                    if ($dv->loaiTinhPhi === DichVu::LOAI_THEO_CHI_SO && !$suDungHienTai) {
                        $banGanNhatTruocDo = SuDungDichVu::where('maHopDong', $hopDongDangChon->maHopDong)
                            ->where('maDichVu', $dv->maDichVu)
                            ->where(function ($q) use ($nam, $thang) {
                                $q->where('nam', '<', $nam)
                                    ->orWhere(function ($q2) use ($nam, $thang) {
                                        $q2->where('nam', $nam)->where('thang', '<', $thang);
                                    });
                            })
                            ->orderByDesc('nam')
                            ->orderByDesc('thang')
                            ->first();
                    }

                    $dangSuDung = $dangKy ? (bool) $dangKy->dangSuDung : (bool) $suDungHienTai;
                    $laMienPhi = $suDungHienTai
                        ? (bool) $suDungHienTai->laMienPhi
                        : ($dangKy ? (bool) $dangKy->laMienPhi : false);
                    $soLuongDangKy = $dangKy ? (float) $dangKy->soLuongDangKy : 1.0;
                    $donGiaThoaThuan = $dangKy && $dangKy->donGiaThoaThuan !== null ? (float) $dangKy->donGiaThoaThuan : null;

                    $donGiaMacDinhPhong = $laMienPhi
                        ? 0.0
                        : ($donGiaThoaThuan !== null ? $donGiaThoaThuan : (float) $dv->donGia);

                    if ($suDungHienTai) {
                        $chiSoCu = $suDungHienTai->chiSoCu !== null ? (float) $suDungHienTai->chiSoCu : null;
                        $chiSoMoi = $suDungHienTai->chiSoMoi !== null ? (float) $suDungHienTai->chiSoMoi : null;
                        $soLuongKy = (float) $suDungHienTai->soLuong;
                        $donGiaKy = $laMienPhi ? 0.0 : (float) $suDungHienTai->donGiaApDung;
                        $thanhTienKy = (float) $suDungHienTai->thanhTien;
                    } else {
                        if ($dv->loaiTinhPhi === DichVu::LOAI_THEO_CHI_SO) {
                            $chiSoCu = ($banGanNhatTruocDo && $banGanNhatTruocDo->chiSoMoi !== null)
                                ? (float) $banGanNhatTruocDo->chiSoMoi
                                : 0.0;
                            $chiSoMoi = $chiSoCu;
                            $soLuongKy = 0.0;
                        } else {
                            $chiSoCu = null;
                            $chiSoMoi = null;
                            $soLuongKy = $dangSuDung ? $soLuongDangKy : 0.0;
                        }
                        $donGiaKy = $donGiaMacDinhPhong;
                        $thanhTienKy = round($soLuongKy * $donGiaKy);
                    }

                    // Trạng thái tích chọn khi chốt kỳ: CHỈ tích những dịch vụ phòng thực sự đang dùng hoặc đã chốt trong kỳ!
                    $tichChonChotKy = $suDungHienTai ? true : $dangSuDung;

                    $bangCauHinhDichVuPhong[] = [
                        'dichVu' => $dv,
                        'dangKy' => $dangKy,
                        'suDungHienTai' => $suDungHienTai,
                        'dangSuDung' => $dangSuDung,
                        'laMienPhi' => $laMienPhi,
                        'soLuongDangKy' => $soLuongDangKy,
                        'donGiaThoaThuan' => $donGiaThoaThuan,
                        'tichChonChotKy' => $tichChonChotKy,
                        'chiSoCu' => $chiSoCu,
                        'chiSoMoi' => $chiSoMoi,
                        'soLuongKy' => $soLuongKy,
                        'donGiaKy' => $donGiaKy,
                        'thanhTienKy' => $thanhTienKy,
                    ];
                }
            }
        }

        $danhSachHopDongLoc = HopDong::with(['phongTro', 'khachThue'])
            ->whereIn('trangThaiHD', $trangThaiHieuLuc)
            ->orderBy('maPhong', 'asc')
            ->get(['maHopDong', 'maPhong', 'maKhach']);

        $tongSoPhongKy = HopDong::whereIn('trangThaiHD', $trangThaiHieuLuc)->count();
        $soPhongDaChot = HopDong::whereIn('trangThaiHD', $trangThaiHieuLuc)
            ->whereHas('suDungDichVu', fn ($q) => $q->where('thang', $thang)->where('nam', $nam))
            ->count();
        $tongTienDichVuKy = (float) SuDungDichVu::theoKy($thang, $nam)->sum('thanhTien');

        return view('quan-ly-su-dung-dich-vu.danh-sach', compact(
            'thang',
            'nam',
            'thangTruoc',
            'namTruoc',
            'danhSachDichVu',
            'danhSachHopDong',
            'danhSachHopDongLoc',
            'hopDongDangChon',
            'bangCauHinhDichVuPhong',
            'phieuThuPhongChon',
            'daKhoaPhieuPhongChon',
            'tongSoPhongKy',
            'soPhongDaChot',
            'tongTienDichVuKy'
        ));
    }

    /**
     * Thiết lập mới hoặc cập nhật danh sách dịch vụ một phòng cụ thể đang đăng ký sử dụng
     * (giữ nguyên cấu hình qua các tháng tiếp theo, phân biệt rõ dịch vụ miễn phí theo HĐ và tính phí).
     */
    public function luuDangKyTheoPhong(Request $yeuCau)
    {
        $duLieuHopLe = $yeuCau->validate([
            'maHopDong' => ['required', 'integer', 'exists:HopDong,maHopDong'],
            'thang' => ['nullable', 'integer', 'between:1,12'],
            'nam' => ['nullable', 'integer', 'between:2020,2100'],
            'dangKy' => ['required', 'array', 'min:1'],
        ], [
            'maHopDong.required' => 'Vui lòng chọn phòng cần thiết lập dịch vụ.',
            'dangKy.required' => 'Không có dữ liệu cấu hình dịch vụ nào được gửi lên.',
        ]);

        $maHopDong = (int) $duLieuHopLe['maHopDong'];
        $thang = (int) ($duLieuHopLe['thang'] ?? now()->month);
        $nam = (int) ($duLieuHopLe['nam'] ?? now()->year);
        $hopDong = HopDong::with('phongTro')->findOrFail($maHopDong);

        $cacMaDichVu = array_map('intval', array_keys($duLieuHopLe['dangKy']));
        $dichVuMap = DichVu::whereIn('maDichVu', $cacMaDichVu)->get()->keyBy('maDichVu');

        DB::transaction(function () use ($hopDong, $duLieuHopLe, $dichVuMap) {
            foreach ($duLieuHopLe['dangKy'] as $maDv => $dong) {
                $dv = $dichVuMap->get((int) $maDv);
                if (!$dv || !is_array($dong)) {
                    continue;
                }

                $dangSuDung = isset($dong['dangSuDung']) && filter_var($dong['dangSuDung'], FILTER_VALIDATE_BOOLEAN);
                $laMienPhi = isset($dong['laMienPhi']) && filter_var($dong['laMienPhi'], FILTER_VALIDATE_BOOLEAN);

                $soLuong = isset($dong['soLuongDangKy']) && is_numeric($dong['soLuongDangKy'])
                    ? max(0, (float) $dong['soLuongDangKy'])
                    : 1.0;
                if ($dv->loaiTinhPhi === DichVu::LOAI_THEO_CHI_SO || $dv->loaiTinhPhi === DichVu::LOAI_CO_DINH) {
                    $soLuong = $soLuong > 0 ? $soLuong : 1.0;
                }

                $donGiaThoaThuan = null;
                if (!$laMienPhi && isset($dong['donGiaThoaThuan']) && trim((string) $dong['donGiaThoaThuan']) !== '') {
                    $chuoiGia = str_replace(['.', ',', ' '], '', (string) $dong['donGiaThoaThuan']);
                    if (is_numeric($chuoiGia) && (float) $chuoiGia >= 0 && (float) $chuoiGia !== (float) $dv->donGia) {
                        $donGiaThoaThuan = (float) $chuoiGia;
                    }
                }

                $banCu = DangKyDichVu::where('maHopDong', $hopDong->maHopDong)
                    ->where('maDichVu', $dv->maDichVu)
                    ->first();

                // Nếu dịch vụ chưa từng đăng ký và hiện cũng không tích chọn dùng -> bỏ qua không tạo rác DB
                if (!$banCu && !$dangSuDung) {
                    continue;
                }

                DangKyDichVu::updateOrCreate(
                    [
                        'maHopDong' => $hopDong->maHopDong,
                        'maDichVu' => $dv->maDichVu,
                    ],
                    [
                        'soLuongDangKy' => $soLuong,
                        'laMienPhi' => $laMienPhi ? 1 : 0,
                        'donGiaThoaThuan' => $donGiaThoaThuan,
                        'dangSuDung' => $dangSuDung ? 1 : 0,
                        'ngayBatDau' => $banCu && $banCu->ngayBatDau ? $banCu->ngayBatDau : now()->toDateString(),
                        'ngayKetThuc' => $dangSuDung ? null : now()->toDateString(),
                        'ghiChu' => isset($dong['ghiChu']) && trim((string) $dong['ghiChu']) !== '' ? trim((string) $dong['ghiChu']) : null,
                    ]
                );
            }
        });

        $soPhong = optional($hopDong->phongTro)->soPhong ?: '';

        return redirect()
            ->route('su-dung-dich-vu.danh-sach', [
                'thang' => $thang,
                'nam' => $nam,
                'maHopDong' => $maHopDong,
            ])
            ->with(
                'thongBaoThanhCong',
                "Đã lưu danh sách dịch vụ đang sử dụng của Phòng {$soPhong}. Cấu hình này được giữ nguyên tự động cho các tháng tiếp theo."
            );
    }

    /**
     * Chốt chỉ số & số lượng dịch vụ của 1 phòng trong kỳ tháng/năm và tự động phát sinh/đồng bộ Phiếu thu.
     */
    public function luuTheoHopDong(Request $yeuCau)
    {
        $duLieuHopLe = $yeuCau->validate([
            'maHopDong' => ['required', 'integer', 'exists:HopDong,maHopDong'],
            'thang' => ['required', 'integer', 'between:1,12'],
            'nam' => ['required', 'integer', 'between:2020,2100'],
            'dichVu' => ['required', 'array', 'min:1'],
        ], [
            'maHopDong.required' => 'Vui lòng chọn hợp đồng / phòng để chốt dịch vụ.',
            'maHopDong.exists' => 'Hợp đồng được chọn không tồn tại.',
            'thang.between' => 'Tháng phải nằm trong khoảng 1 đến 12.',
            'nam.between' => 'Năm không hợp lệ.',
            'dichVu.required' => 'Không có dữ liệu dịch vụ nào được gửi lên.',
        ]);

        $maHopDong = (int) $duLieuHopLe['maHopDong'];
        $thang = (int) $duLieuHopLe['thang'];
        $nam = (int) $duLieuHopLe['nam'];

        $hopDong = HopDong::with(['phongTro', 'dangKyDichVu'])->findOrFail($maHopDong);

        if ($this->phieuThuKyDaThanhToan($maHopDong, $thang, $nam)) {
            return back()->with(
                'thongBaoLoi',
                "Phiếu thu tháng {$thang}/{$nam} của phòng " . optional($hopDong->phongTro)->soPhong . ' đã thanh toán, không thể chỉnh sửa dữ liệu dịch vụ.'
            );
        }

        $cacMaDichVu = array_keys($duLieuHopLe['dichVu']);
        $dichVuMap = DichVu::whereIn('maDichVu', $cacMaDichVu)->get()->keyBy('maDichVu');
        $dangKyMap = $hopDong->dangKyDichVu->keyBy('maDichVu');

        $loiChiTiet = [];
        $duLieuCanLuu = [];
        $maDichVuCanXoa = [];

        foreach ($duLieuHopLe['dichVu'] as $maDv => $dong) {
            $dv = $dichVuMap->get((int) $maDv);
            if (!$dv || !is_array($dong)) {
                continue;
            }

            $coApDung = !isset($dong['apDung']) || filter_var($dong['apDung'], FILTER_VALIDATE_BOOLEAN);
            if (!$coApDung) {
                $maDichVuCanXoa[] = $dv->maDichVu;
                continue;
            }

            if ($dv->loaiTinhPhi === DichVu::LOAI_THEO_CHI_SO) {
                if (!isset($dong['chiSoCu']) || $dong['chiSoCu'] === '' || !isset($dong['chiSoMoi']) || $dong['chiSoMoi'] === '') {
                    $loiChiTiet["dichVu.{$dv->maDichVu}.chiSoMoi"] = "Dịch vụ {$dv->tenDichVu} yêu cầu nhập đầy đủ chỉ số cũ và chỉ số mới.";
                    continue;
                }
                if (!is_numeric($dong['chiSoCu']) || !is_numeric($dong['chiSoMoi'])) {
                    $loiChiTiet["dichVu.{$dv->maDichVu}.chiSoMoi"] = "Chỉ số của dịch vụ {$dv->tenDichVu} phải là số hợp lệ.";
                    continue;
                }

                $chiSoCu = (float) $dong['chiSoCu'];
                $chiSoMoi = (float) $dong['chiSoMoi'];

                if ($chiSoCu < 0 || $chiSoMoi < 0) {
                    $loiChiTiet["dichVu.{$dv->maDichVu}.chiSoMoi"] = "Chỉ số của dịch vụ {$dv->tenDichVu} không được nhỏ hơn 0.";
                    continue;
                }
                if ($chiSoMoi < $chiSoCu) {
                    $loiChiTiet["dichVu.{$dv->maDichVu}.chiSoMoi"] = "Chỉ số mới của {$dv->tenDichVu} ({$chiSoMoi}) phải lớn hơn hoặc bằng chỉ số cũ ({$chiSoCu}).";
                    continue;
                }

                $soLuong = $chiSoMoi - $chiSoCu;
            } else {
                $chiSoCu = null;
                $chiSoMoi = null;
                $giaTriSoLuong = isset($dong['soLuong']) && $dong['soLuong'] !== '' ? $dong['soLuong'] : 0;

                if (!is_numeric($giaTriSoLuong) || (float) $giaTriSoLuong < 0) {
                    $loiChiTiet["dichVu.{$dv->maDichVu}.soLuong"] = "Số lượng sử dụng của dịch vụ {$dv->tenDichVu} không được âm.";
                    continue;
                }

                $soLuong = (float) $giaTriSoLuong;
            }

            $dangKyDv = $dangKyMap->get($dv->maDichVu);
            $laMienPhi = isset($dong['laMienPhi'])
                ? filter_var($dong['laMienPhi'], FILTER_VALIDATE_BOOLEAN)
                : ($dangKyDv ? (bool) $dangKyDv->laMienPhi : false);

            $donGiaGui = isset($dong['donGiaApDung']) && $dong['donGiaApDung'] !== ''
                ? str_replace(['.', ',', ' '], '', (string) $dong['donGiaApDung'])
                : null;

            if (!$laMienPhi && $donGiaGui !== null && (!is_numeric($donGiaGui) || (float) $donGiaGui < 0)) {
                $loiChiTiet["dichVu.{$dv->maDichVu}.donGiaApDung"] = "Đơn giá áp dụng cho {$dv->tenDichVu} không hợp lệ.";
                continue;
            }

            $duLieuCanLuu[] = [
                'dichVu' => $dv,
                'chiSoCu' => $chiSoCu,
                'chiSoMoi' => $chiSoMoi,
                'soLuong' => $soLuong,
                'laMienPhi' => $laMienPhi,
                'donGiaGui' => $laMienPhi ? 0.0 : ($donGiaGui !== null ? (float) $donGiaGui : null),
                'ghiChu' => isset($dong['ghiChu']) && trim((string) $dong['ghiChu']) !== '' ? trim((string) $dong['ghiChu']) : null,
            ];
        }

        if (!empty($loiChiTiet)) {
            throw ValidationException::withMessages($loiChiTiet);
        }

        $phieuThuKy = null;

        DB::transaction(function () use ($hopDong, $maHopDong, $thang, $nam, $duLieuCanLuu, $maDichVuCanXoa, $dangKyMap, &$phieuThuKy) {
            if (!empty($maDichVuCanXoa)) {
                SuDungDichVu::where('maHopDong', $maHopDong)
                    ->where('thang', $thang)
                    ->where('nam', $nam)
                    ->whereIn('maDichVu', $maDichVuCanXoa)
                    ->delete();
            }

            foreach ($duLieuCanLuu as $muc) {
                $dv = $muc['dichVu'];
                $banCu = SuDungDichVu::where('maHopDong', $maHopDong)
                    ->where('maDichVu', $dv->maDichVu)
                    ->where('thang', $thang)
                    ->where('nam', $nam)
                    ->first();

                $dangKyDv = $dangKyMap->get($dv->maDichVu);
                $donGiaMacDinh = $dangKyDv ? $dangKyDv->layDonGiaThucTe() : (float) $dv->donGia;

                $donGiaApDung = $muc['laMienPhi']
                    ? 0.0
                    : ($muc['donGiaGui'] !== null
                        ? $muc['donGiaGui']
                        : ($banCu ? (float) $banCu->donGiaApDung : $donGiaMacDinh));

                SuDungDichVu::updateOrCreate(
                    [
                        'maHopDong' => $maHopDong,
                        'maDichVu' => $dv->maDichVu,
                        'thang' => $thang,
                        'nam' => $nam,
                    ],
                    [
                        'chiSoCu' => $muc['chiSoCu'],
                        'chiSoMoi' => $muc['chiSoMoi'],
                        'soLuong' => $muc['soLuong'],
                        'laMienPhi' => $muc['laMienPhi'] ? 1 : 0,
                        'donGiaApDung' => $donGiaApDung,
                        'ngayGhiNhan' => now(),
                        'ghiChu' => $muc['ghiChu'],
                    ]
                );

                // Đồng bộ luôn vào DangKyDichVu nếu phòng chưa có đăng ký trước đó để giữ cho các tháng sau
                if (!$dangKyDv) {
                    DangKyDichVu::create([
                        'maHopDong' => $maHopDong,
                        'maDichVu' => $dv->maDichVu,
                        'soLuongDangKy' => $dv->loaiTinhPhi === DichVu::LOAI_THEO_CHI_SO ? 1 : $muc['soLuong'],
                        'laMienPhi' => $muc['laMienPhi'] ? 1 : 0,
                        'dangSuDung' => 1,
                        'ngayBatDau' => now()->toDateString(),
                    ]);
                }
            }

            $phieuThuKy = $this->phatSinhHoacDongBoPhieuThu($hopDong, $thang, $nam);
        });

        $soPhong = optional($hopDong->phongTro)->soPhong ?: '';
        $kyHienThi = str_pad((string) $thang, 2, '0', STR_PAD_LEFT) . "/{$nam}";
        $maPhieuHienThi = $phieuThuKy ? ' (#PT-' . str_pad((string) $phieuThuKy->maPhieuThu, 4, '0', STR_PAD_LEFT) . ')' : '';

        $thamSoRedirect = ['thang' => $thang, 'nam' => $nam];
        if ($yeuCau->boolean('giuKhungPhong')) {
            $thamSoRedirect['maHopDong'] = $maHopDong;
        }

        return redirect()->route('su-dung-dich-vu.danh-sach', $thamSoRedirect)
            ->with('thongBaoThanhCong', "Đã cập nhật dịch vụ kỳ {$kyHienThi} cho Phòng {$soPhong} và tự động đồng bộ Phiếu thu{$maPhieuHienThi}.");
    }

    public function taoMoi(Request $yeuCau)
    {
        if ($yeuCau->has('donGiaApDung') && is_string($yeuCau->input('donGiaApDung'))) {
            $yeuCau->merge([
                'donGiaApDung' => str_replace(['.', ',', ' '], '', $yeuCau->input('donGiaApDung')),
            ]);
        }

        $duLieuHopLe = $yeuCau->validate([
            'maHopDong' => ['required', 'integer', 'exists:HopDong,maHopDong'],
            'maDichVu' => ['required', 'integer', 'exists:DichVu,maDichVu'],
            'thang' => ['required', 'integer', 'between:1,12'],
            'nam' => ['required', 'integer', 'between:2020,2100'],
            'chiSoCu' => ['nullable', 'numeric', 'min:0'],
            'chiSoMoi' => ['nullable', 'numeric', 'min:0'],
            'soLuong' => ['nullable', 'numeric', 'min:0'],
            'laMienPhi' => ['nullable', 'boolean'],
            'donGiaApDung' => ['nullable', 'numeric', 'min:0'],
            'ghiChu' => ['nullable', 'string', 'max:255'],
        ]);

        $maHopDong = (int) $duLieuHopLe['maHopDong'];
        $thang = (int) $duLieuHopLe['thang'];
        $nam = (int) $duLieuHopLe['nam'];
        $hopDong = HopDong::with('phongTro')->findOrFail($maHopDong);
        $dv = DichVu::findOrFail($duLieuHopLe['maDichVu']);
        $laMienPhi = $yeuCau->boolean('laMienPhi');

        if ($this->phieuThuKyDaThanhToan($maHopDong, $thang, $nam)) {
            return back()->with('thongBaoLoi', "Phiếu thu kỳ {$thang}/{$nam} đã thanh toán, không thể chỉnh sửa dịch vụ.");
        }

        $chiSoCu = null;
        $chiSoMoi = null;
        $soLuong = 0;

        if ($dv->loaiTinhPhi === DichVu::LOAI_THEO_CHI_SO) {
            if (!isset($duLieuHopLe['chiSoCu']) || !isset($duLieuHopLe['chiSoMoi'])) {
                throw ValidationException::withMessages([
                    'chiSoMoi' => "Dịch vụ {$dv->tenDichVu} bắt buộc nhập đầy đủ chỉ số cũ và chỉ số mới.",
                ]);
            }
            $chiSoCu = (float) $duLieuHopLe['chiSoCu'];
            $chiSoMoi = (float) $duLieuHopLe['chiSoMoi'];
            if ($chiSoMoi < $chiSoCu) {
                throw ValidationException::withMessages([
                    'chiSoMoi' => "Chỉ số mới của {$dv->tenDichVu} phải lớn hơn hoặc bằng chỉ số cũ.",
                ]);
            }
            $soLuong = $chiSoMoi - $chiSoCu;
        } else {
            $soLuong = isset($duLieuHopLe['soLuong']) ? (float) $duLieuHopLe['soLuong'] : 1;
        }

        DB::transaction(function () use ($hopDong, $maHopDong, $dv, $thang, $nam, $chiSoCu, $chiSoMoi, $soLuong, $laMienPhi, $duLieuHopLe) {
            $banCu = SuDungDichVu::where('maHopDong', $maHopDong)
                ->where('maDichVu', $dv->maDichVu)
                ->where('thang', $thang)
                ->where('nam', $nam)
                ->first();

            $donGiaApDung = $laMienPhi
                ? 0.0
                : (isset($duLieuHopLe['donGiaApDung'])
                    ? (float) $duLieuHopLe['donGiaApDung']
                    : ($banCu ? (float) $banCu->donGiaApDung : (float) $dv->donGia));

            SuDungDichVu::updateOrCreate(
                [
                    'maHopDong' => $maHopDong,
                    'maDichVu' => $dv->maDichVu,
                    'thang' => $thang,
                    'nam' => $nam,
                ],
                [
                    'chiSoCu' => $chiSoCu,
                    'chiSoMoi' => $chiSoMoi,
                    'soLuong' => $soLuong,
                    'laMienPhi' => $laMienPhi ? 1 : 0,
                    'donGiaApDung' => $donGiaApDung,
                    'ngayGhiNhan' => now(),
                    'ghiChu' => $duLieuHopLe['ghiChu'] ?? null,
                ]
            );

            $this->phatSinhHoacDongBoPhieuThu($hopDong, $thang, $nam);
        });

        return redirect()->route('su-dung-dich-vu.danh-sach', ['thang' => $thang, 'nam' => $nam, 'maHopDong' => $maHopDong])
            ->with('thongBaoThanhCong', "Đã lưu dữ liệu sử dụng dịch vụ \"{$dv->tenDichVu}\" và tự động đồng bộ Phiếu thu.");
    }

    public function xoa($maSuDung)
    {
        $suDung = SuDungDichVu::with(['dichVu', 'hopDong.phongTro'])->findOrFail($maSuDung);

        if ($this->phieuThuKyDaThanhToan($suDung->maHopDong, $suDung->thang, $suDung->nam)) {
            return back()->with('thongBaoLoi', 'Phiếu thu kỳ này đã thanh toán, không thể xóa dòng dịch vụ.');
        }

        $tenDv = optional($suDung->dichVu)->tenDichVu ?: 'dịch vụ';
        $soPhong = optional(optional($suDung->hopDong)->phongTro)->soPhong ?: '';
        $suDung->delete();

        return back()->with('thongBaoThanhCong', "Đã xóa mục {$tenDv} của Phòng {$soPhong}.");
    }

    private function phatSinhHoacDongBoPhieuThu(HopDong $hopDong, $thang, $nam)
    {
        $phieuHienTai = PhieuThu::where('maHopDong', $hopDong->maHopDong)
            ->theoKy($thang, $nam)
            ->first();

        $tongTienDichVu = (float) SuDungDichVu::where('maHopDong', $hopDong->maHopDong)
            ->theoKy($thang, $nam)
            ->sum('thanhTien');

        if ($phieuHienTai) {
            return $phieuHienTai->fresh();
        }

        $kyHienThi = str_pad((string) $thang, 2, '0', STR_PAD_LEFT) . "/{$nam}";
        $hanThanhToan = Carbon::createFromDate($nam, $thang, 1)->addMonthNoOverflow()->day(5)->format('Y-m-d');

        return PhieuThu::create([
            'maHopDong' => $hopDong->maHopDong,
            'thang' => $thang,
            'nam' => $nam,
            'ngayLap' => now()->toDateString(),
            'hanThanhToan' => $hanThanhToan,
            'tienPhong' => $hopDong->giaThueChot,
            'tongTienDichVu' => $tongTienDichVu,
            'tienDieuChinh' => 0,
            'trangThai' => PhieuThu::TRANG_THAI_CHUA_THANH_TOAN,
            'ngayThanhToan' => null,
            'phuongThucThanhToan' => null,
            'ghiChu' => "Tự động phát sinh từ dịch vụ sử dụng kỳ {$kyHienThi}",
        ]);
    }

    private function phieuThuKyDaThanhToan($maHopDong, $thang, $nam)
    {
        return PhieuThu::where('maHopDong', (int) $maHopDong)
            ->where('thang', (int) $thang)
            ->where('nam', (int) $nam)
            ->where('trangThai', PhieuThu::TRANG_THAI_DA_THANH_TOAN)
            ->exists();
    }
}
