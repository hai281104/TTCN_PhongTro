<?php

namespace App\Http\Controllers;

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
    // Hiển thị bảng theo dõi và chốt chỉ số/số lượng sử dụng dịch vụ theo kỳ tháng/năm.
    public function danhSach(Request $yeuCau)
    {
        $thang = max(1, min(12, (int) $yeuCau->input('thang', now()->month)));
        $nam = max(2020, min(2100, (int) $yeuCau->input('nam', now()->year)));

        $kyTruoc = Carbon::createFromDate($nam, $thang, 1)->subMonthNoOverflow();
        $thangTruoc = (int) $kyTruoc->month;
        $namTruoc = (int) $kyTruoc->year;

        $danhSachDichVu = DichVu::where('dangApDung', 1)
            ->orderBy('maDichVu', 'asc')
            ->get();

        $trangThaiHieuLuc = [HopDong::TRANG_THAI_HIEU_LUC, HopDong::TRANG_THAI_SAP_HET_HAN];

        $truyVanHopDong = HopDong::with([
            'phongTro.loaiPhong',
            'khachThue',
            'suDungDichVu' => function ($q) use ($thang, $nam) {
                $q->with('dichVu')->where('thang', $thang)->where('nam', $nam)->orderBy('maDichVu');
            },
            'phieuThu' => function ($q) use ($thang, $nam) {
                $q->where('thang', $thang)->where('nam', $nam);
            },
        ])->where(function ($q) use ($trangThaiHieuLuc, $thang, $nam) {
            $q->whereIn('trangThaiHD', $trangThaiHieuLuc)
                ->orWhereHas('suDungDichVu', function ($sub) use ($thang, $nam) {
                    $sub->where('thang', $thang)->where('nam', $nam);
                });
        });

        if ($yeuCau->filled('maHopDong') && is_numeric($yeuCau->input('maHopDong'))) {
            $truyVanHopDong->where('maHopDong', (int) $yeuCau->input('maHopDong'));
        }

        if ($yeuCau->filled('tuKhoa')) {
            $tuKhoa = trim($yeuCau->input('tuKhoa'));
            $truyVanHopDong->where(function ($sub) use ($tuKhoa) {
                $sub->whereHas('phongTro', fn ($q) => $q->where('soPhong', 'like', "%{$tuKhoa}%"))
                    ->orWhereHas('khachThue', fn ($q) => $q->where('hoTen', 'like', "%{$tuKhoa}%"));
            });
        }

        $danhSachHopDong = $truyVanHopDong->get()
            ->sortBy(fn ($hd) => optional($hd->phongTro)->soPhong)
            ->values();

        // Lấy chỉ số / số lượng kỳ liền trước để gợi ý nhập nhanh cho kỳ đang chọn
        $maHopDongList = $danhSachHopDong->pluck('maHopDong')->all();
        $duLieuKyTruoc = collect();
        if (!empty($maHopDongList)) {
            $duLieuKyTruoc = SuDungDichVu::theoKy($thangTruoc, $namTruoc)
                ->whereIn('maHopDong', $maHopDongList)
                ->get()
                ->groupBy('maHopDong');
        }

        $duLieuChotSoTheoHopDong = [];
        foreach ($danhSachHopDong as $hd) {
            $suDungHienTaiMap = $hd->suDungDichVu->keyBy('maDichVu');
            $suDungTruocMap = ($duLieuKyTruoc->get($hd->maHopDong) ?? collect())->keyBy('maDichVu');
            $phieuThuKy = $hd->phieuThu->first();
            $daThanhToan = $phieuThuKy && $phieuThuKy->trangThai === PhieuThu::TRANG_THAI_DA_THANH_TOAN;

            // Kết hợp danh mục đang áp dụng + các dịch vụ đã chốt trong kỳ (nếu sau này dịch vụ đó ngưng áp dụng)
            $cacDichVuHienThi = $danhSachDichVu->keyBy('maDichVu');
            foreach ($suDungHienTaiMap as $maDv => $sd) {
                if (!$cacDichVuHienThi->has($maDv) && $sd->dichVu) {
                    $cacDichVuHienThi->put($maDv, $sd->dichVu);
                }
            }

            $danhSachMucDv = [];
            foreach ($cacDichVuHienThi as $dv) {
                $banHienTai = $suDungHienTaiMap->get($dv->maDichVu);
                $banKyTruoc = $suDungTruocMap->get($dv->maDichVu);

                $chiSoCuGoiY = null;
                $chiSoMoiGoiY = null;
                $soLuongGoiY = 0;

                if ($banHienTai) {
                    $chiSoCuGoiY = $banHienTai->chiSoCu !== null ? (float) $banHienTai->chiSoCu : null;
                    $chiSoMoiGoiY = $banHienTai->chiSoMoi !== null ? (float) $banHienTai->chiSoMoi : null;
                    $soLuongGoiY = (float) $banHienTai->soLuong;
                } else {
                    if ($dv->loaiTinhPhi === DichVu::LOAI_THEO_CHI_SO) {
                        $chiSoCuGoiY = $banKyTruoc && $banKyTruoc->chiSoMoi !== null ? (float) $banKyTruoc->chiSoMoi : 0;
                        $chiSoMoiGoiY = $chiSoCuGoiY;
                        $soLuongGoiY = 0;
                    } elseif ($dv->loaiTinhPhi === DichVu::LOAI_THEO_SO_LUONG) {
                        $soLuongGoiY = $banKyTruoc ? (float) $banKyTruoc->soLuong : 0;
                    } else {
                        $soLuongGoiY = 1;
                    }
                }

                $donGiaApDung = $banHienTai ? (float) $banHienTai->donGiaApDung : (float) $dv->donGia;

                $danhSachMucDv[] = [
                    'maDichVu' => (int) $dv->maDichVu,
                    'tenDichVu' => $dv->tenDichVu,
                    'donViTinh' => $dv->donViTinh,
                    'loaiTinhPhi' => $dv->loaiTinhPhi,
                    'donGiaHienHanh' => (float) $dv->donGia,
                    'donGiaApDung' => $donGiaApDung,
                    'chiSoCu' => $chiSoCuGoiY,
                    'chiSoMoi' => $chiSoMoiGoiY,
                    'soLuong' => $soLuongGoiY,
                    'thanhTien' => $banHienTai ? (float) $banHienTai->thanhTien : round($soLuongGoiY * $donGiaApDung),
                    'ghiChu' => $banHienTai ? ($banHienTai->ghiChu ?: '') : '',
                    'daChot' => (bool) $banHienTai,
                ];
            }

            $duLieuChotSoTheoHopDong[(string) $hd->maHopDong] = [
                'maHopDong' => (int) $hd->maHopDong,
                'soPhong' => optional($hd->phongTro)->soPhong ?: '—',
                'tenKhachDaiDien' => optional($hd->khachThue)->hoTen ?: '—',
                'daThanhToan' => $daThanhToan,
                'thang' => $thang,
                'nam' => $nam,
                'cacDichVu' => $danhSachMucDv,
            ];
        }

        // Bộ lọc danh sách hợp đồng ở thanh tìm kiếm
        $danhSachHopDongLoc = HopDong::with(['phongTro', 'khachThue'])
            ->whereIn('trangThaiHD', $trangThaiHieuLuc)
            ->get()
            ->sortBy(fn ($hd) => optional($hd->phongTro)->soPhong)
            ->values();

        // Thống kê KPI cho kỳ đang chọn
        $tongSoPhongKy = $danhSachHopDong->count();
        $soPhongDaChot = $danhSachHopDong->filter(fn ($hd) => $hd->suDungDichVu->isNotEmpty())->count();

        $tatCaSuDungKy = SuDungDichVu::with('dichVu')->theoKy($thang, $nam)->get();
        $tongTienDichVuKy = $tatCaSuDungKy->sum('thanhTien');

        $tongDienTieuThu = $tatCaSuDungKy
            ->filter(function ($sd) {
                $dv = $sd->dichVu;
                return $dv
                    && $dv->loaiTinhPhi === DichVu::LOAI_THEO_CHI_SO
                    && (mb_strtolower($dv->donViTinh, 'UTF-8') === 'kwh' || mb_stripos($dv->tenDichVu, 'điện', 0, 'UTF-8') !== false);
            })
            ->sum('soLuong');

        $tongNuocTieuThu = $tatCaSuDungKy
            ->filter(function ($sd) {
                $dv = $sd->dichVu;
                if (!$dv || $dv->loaiTinhPhi !== DichVu::LOAI_THEO_CHI_SO) {
                    return false;
                }
                $donVi = mb_strtolower($dv->donViTinh, 'UTF-8');
                return $donVi === 'm3' || $donVi === 'm³' || mb_stripos($dv->tenDichVu, 'nước', 0, 'UTF-8') !== false;
            })
            ->sum('soLuong');

        return view('quan-ly-su-dung-dich-vu.danh-sach', compact(
            'thang',
            'nam',
            'thangTruoc',
            'namTruoc',
            'danhSachDichVu',
            'danhSachHopDong',
            'danhSachHopDongLoc',
            'duLieuChotSoTheoHopDong',
            'tongSoPhongKy',
            'soPhongDaChot',
            'tongTienDichVuKy',
            'tongDienTieuThu',
            'tongNuocTieuThu'
        ));
    }

    // Chốt chỉ số & số lượng nhiều dịch vụ cùng lúc cho 1 hợp đồng trong 1 kỳ tháng/năm.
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

        $hopDong = HopDong::with('phongTro')->findOrFail($maHopDong);

        if ($this->phieuThuKyDaThanhToan($maHopDong, $thang, $nam)) {
            return back()->with(
                'thongBaoLoi',
                "Phiếu thu tháng {$thang}/{$nam} của phòng " . optional($hopDong->phongTro)->soPhong . ' đã thanh toán, không thể chỉnh sửa dữ liệu dịch vụ.'
            );
        }

        $cacMaDichVu = array_keys($duLieuHopLe['dichVu']);
        $dichVuMap = DichVu::whereIn('maDichVu', $cacMaDichVu)->get()->keyBy('maDichVu');

        // Kiểm tra tính hợp lệ của từng dòng trước khi ghi xuống CSDL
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

            $donGiaGui = isset($dong['donGiaApDung']) && $dong['donGiaApDung'] !== ''
                ? str_replace(['.', ',', ' '], '', (string) $dong['donGiaApDung'])
                : null;

            if ($donGiaGui !== null && (!is_numeric($donGiaGui) || (float) $donGiaGui < 0)) {
                $loiChiTiet["dichVu.{$dv->maDichVu}.donGiaApDung"] = "Đơn giá áp dụng cho {$dv->tenDichVu} không hợp lệ.";
                continue;
            }

            $duLieuCanLuu[] = [
                'dichVu' => $dv,
                'chiSoCu' => $chiSoCu,
                'chiSoMoi' => $chiSoMoi,
                'soLuong' => $soLuong,
                'donGiaGui' => $donGiaGui !== null ? (float) $donGiaGui : null,
                'ghiChu' => isset($dong['ghiChu']) && trim((string) $dong['ghiChu']) !== '' ? trim((string) $dong['ghiChu']) : null,
            ];
        }

        if (!empty($loiChiTiet)) {
            throw ValidationException::withMessages($loiChiTiet);
        }

        DB::transaction(function () use ($maHopDong, $thang, $nam, $duLieuCanLuu, $maDichVuCanXoa) {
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

                $donGiaApDung = $muc['donGiaGui'] !== null
                    ? $muc['donGiaGui']
                    : ($banCu ? (float) $banCu->donGiaApDung : (float) $dv->donGia);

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
                        'donGiaApDung' => $donGiaApDung,
                        'ngayGhiNhan' => now(),
                        'ghiChu' => $muc['ghiChu'],
                    ]
                );
            }
        });

        $soPhong = optional($hopDong->phongTro)->soPhong ?: '';
        $kyHienThi = str_pad((string) $thang, 2, '0', STR_PAD_LEFT) . "/{$nam}";

        return redirect()->route('su-dung-dich-vu.danh-sach', ['thang' => $thang, 'nam' => $nam])
            ->with('thongBaoThanhCong', "Đã chốt sử dụng dịch vụ kỳ {$kyHienThi} cho Phòng {$soPhong} thành công.");
    }

    // Ghi nhận hoặc cập nhật 1 dòng sử dụng dịch vụ đơn lẻ.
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
            'donGiaApDung' => ['nullable', 'numeric', 'min:0'],
            'ghiChu' => ['nullable', 'string', 'max:255'],
        ]);

        $maHopDong = (int) $duLieuHopLe['maHopDong'];
        $thang = (int) $duLieuHopLe['thang'];
        $nam = (int) $duLieuHopLe['nam'];
        $dv = DichVu::findOrFail($duLieuHopLe['maDichVu']);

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

        $banCu = SuDungDichVu::where('maHopDong', $maHopDong)
            ->where('maDichVu', $dv->maDichVu)
            ->where('thang', $thang)
            ->where('nam', $nam)
            ->first();

        $donGiaApDung = isset($duLieuHopLe['donGiaApDung'])
            ? (float) $duLieuHopLe['donGiaApDung']
            : ($banCu ? (float) $banCu->donGiaApDung : (float) $dv->donGia);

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
                'donGiaApDung' => $donGiaApDung,
                'ngayGhiNhan' => now(),
                'ghiChu' => $duLieuHopLe['ghiChu'] ?? null,
            ]
        );

        return redirect()->route('su-dung-dich-vu.danh-sach', ['thang' => $thang, 'nam' => $nam])
            ->with('thongBaoThanhCong', "Đã lưu dữ liệu sử dụng dịch vụ \"{$dv->tenDichVu}\".");
    }

    // Xóa một dòng sử dụng dịch vụ trong kỳ (chỉ khi phiếu thu kỳ đó chưa thanh toán).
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

    // Kiểm tra xem kỳ sử dụng dịch vụ đã bị khóa do Phiếu thu đã thanh toán hay chưa.
    private function phieuThuKyDaThanhToan($maHopDong, $thang, $nam)
    {
        return PhieuThu::where('maHopDong', (int) $maHopDong)
            ->where('thang', (int) $thang)
            ->where('nam', (int) $nam)
            ->where('trangThai', PhieuThu::TRANG_THAI_DA_THANH_TOAN)
            ->exists();
    }
}

