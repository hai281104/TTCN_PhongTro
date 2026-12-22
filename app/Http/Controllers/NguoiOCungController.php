<?php

namespace App\Http\Controllers;

use App\Http\Requests\LuuNguoiOCungRequest;
use App\Models\HopDong;
use App\Models\KhaiBaoNguoiOCung;
use App\Models\KhachThue;
use App\Models\LichSuCuTru;
use App\Models\MoiQuanHeKhach;
use App\Models\PhongTro;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class NguoiOCungController extends Controller
{
    // Mặc định chỉ load danh sách phòng đang thuê; chỉ nạp chi tiết cư dân khi chọn ?maHopDong=...
    public function danhSach(Request $yeuCau)
    {
        $trangThaiHieuLuc = [HopDong::TRANG_THAI_HIEU_LUC, HopDong::TRANG_THAI_SAP_HET_HAN];

        $truyVan = HopDong::with(['phongTro.loaiPhong', 'khachThue'])
            ->withCount([
                'cuTruHienTai',
                'cuTruHienTai as so_khach_o_cung_count' => function ($q) {
                    $q->whereColumn('LichSuCuTru.maKhach', '!=', 'HopDong.maKhach');
                },
                'khaiBaoChoDuyet',
            ])
            ->whereIn('trangThaiHD', $trangThaiHieuLuc);

        if ($yeuCau->filled('maPhong') && is_numeric($yeuCau->input('maPhong'))) {
            $truyVan->where('maPhong', (int) $yeuCau->input('maPhong'));
        }

        if ($yeuCau->filled('tuKhoa')) {
            $tuKhoa = trim($yeuCau->input('tuKhoa'));
            $truyVan->where(function ($sub) use ($tuKhoa) {
                $sub->whereHas('phongTro', fn ($q) => $q->where('soPhong', 'like', "%{$tuKhoa}%"))
                    ->orWhereHas('khachThue', function ($q) use ($tuKhoa) {
                        $q->where('hoTen', 'like', "%{$tuKhoa}%")
                            ->orWhere('soCCCD', 'like', "%{$tuKhoa}%")
                            ->orWhere('soDienThoai', 'like', "%{$tuKhoa}%");
                    })
                    ->orWhereHas('cuTruHienTai.khachThue', function ($q) use ($tuKhoa) {
                        $q->where('hoTen', 'like', "%{$tuKhoa}%")
                            ->orWhere('soCCCD', 'like', "%{$tuKhoa}%")
                            ->orWhere('soDienThoai', 'like', "%{$tuKhoa}%");
                    });
            });
        }

        $danhSachHopDong = $truyVan
            ->orderBy('maPhong', 'asc')
            ->paginate(15)
            ->withQueryString();

        $hopDongDangChon = null;
        if ($yeuCau->filled('maHopDong') && is_numeric($yeuCau->input('maHopDong'))) {
            $hopDongDangChon = HopDong::with([
                'phongTro.loaiPhong',
                'khachThue',
                'cuTruHienTai.khachThue',
                'lichSuCuTru' => function ($q) {
                    $q->with('khachThue')
                        ->whereNotNull('ngayRoiDi')
                        ->orderByDesc('ngayRoiDi')
                        ->orderByDesc('ngayVaoO')
                        ->orderByDesc('maCuTru');
                },
                'khaiBaoChoDuyet' => function ($q) {
                    $q->with('khachGui')->orderByDesc('ngayGui');
                },
            ])
                ->whereIn('trangThaiHD', $trangThaiHieuLuc)
                ->find((int) $yeuCau->input('maHopDong'));
        }

        $danhSachPhong = PhongTro::where('dangHoatDong', 1)
            ->orderBy('soPhong', 'asc')
            ->get(['maPhong', 'soPhong', 'tang']);

        // Danh sách phòng còn chỗ cho modal thêm người ở cùng
        $danhSachHopDongChon = HopDong::with(['phongTro.loaiPhong', 'khachThue', 'cuTruHienTai.khachThue'])
            ->whereIn('trangThaiHD', $trangThaiHieuLuc)
            ->get()
            ->sortBy(fn ($hd) => optional($hd->phongTro)->soPhong)
            ->values();

        $danhSachHopDongConCho = $danhSachHopDongChon
            ->filter(function ($hd) {
                $soNguoiToiDa = optional($hd->phongTro)->soNguoiToiDa ?? 1;
                return $hd->cuTruHienTai->count() < $soNguoiToiDa;
            })
            ->values();

        $duLieuPhongConCho = [];
        foreach ($danhSachHopDongConCho as $hd) {
            $phong = $hd->phongTro;
            $soNguoiHienTai = $hd->cuTruHienTai->count();
            $soNguoiToiDa = optional($phong)->soNguoiToiDa ?? 1;
            $tienNghiMang = $phong && is_array($phong->tienNghi) ? $phong->tienNghi : [];
            $tenTienNghi = array_values(array_map(function ($key) {
                return PhongTro::layTenTienNghi($key);
            }, $tienNghiMang));

            $dienTich = null;
            if ($phong) {
                $dienTich = $phong->dienTich ?: optional($phong->loaiPhong)->dienTich;
            }

            $danhSachDangO = $hd->cuTruHienTai->map(function ($ct) use ($hd) {
                return [
                    'hoTen' => $ct->tenHienThi,
                    'quanHe' => $ct->quanHeVoiNguoiKy ?: ($ct->ghiChu ?: 'Ở cùng'),
                    'laDaiDien' => (int) $ct->maKhach === (int) $hd->maKhach,
                ];
            })->values()->all();

            $duLieuPhongConCho[(string) $hd->maHopDong] = [
                'maHopDong' => (int) $hd->maHopDong,
                'maPhong' => (int) $hd->maPhong,
                'soPhong' => optional($phong)->soPhong,
                'tang' => optional($phong)->tang ?: 'Tầng 1',
                'tenLoaiPhong' => optional(optional($phong)->loaiPhong)->tenLoaiPhong ?: 'Tiêu chuẩn',
                'dienTich' => $dienTich,
                'giaThueChot' => (float) $hd->giaThueChot,
                'donGiaMacDinh' => (float) (optional($phong)->donGiaMacDinh ?? $hd->giaThueChot),
                'trangThaiPhong' => optional($phong)->trangThaiPhong,
                'soNguoiHienTai' => $soNguoiHienTai,
                'soNguoiToiDa' => $soNguoiToiDa,
                'soChoConTrong' => max(0, $soNguoiToiDa - $soNguoiHienTai),
                'ghiChu' => optional($phong)->ghiChu,
                'tienNghi' => $tenTienNghi,
                'nguoiDaiDien' => [
                    'maKhach' => (int) $hd->maKhach,
                    'hoTen' => optional($hd->khachThue)->hoTen,
                    'soDienThoai' => optional($hd->khachThue)->soDienThoai,
                ],
                'danhSachDangO' => $danhSachDangO,
                'urlChiTietPhong' => route('phong-tro.chi-tiet', $hd->maPhong),
                'urlChiTietHopDong' => route('hop-dong.chi-tiet', $hd->maHopDong),
            ];
        }

        $tongNguoiOCung = LichSuCuTru::whereNull('ngayRoiDi')
            ->whereHas('hopDong', function ($q) use ($trangThaiHieuLuc) {
                $q->whereIn('trangThaiHD', $trangThaiHieuLuc)
                    ->whereColumn('LichSuCuTru.maKhach', '!=', 'HopDong.maKhach');
            })
            ->count();
        $soHopDongHieuLuc = HopDong::whereIn('trangThaiHD', $trangThaiHieuLuc)->count();
        $soPhongConCho = $danhSachHopDongConCho->count();
        $soKhaiBaoChoDuyet = KhaiBaoNguoiOCung::where('trangThaiDuyet', KhaiBaoNguoiOCung::TRANG_THAI_CHO_DUYET)->count();
        $danhSachLoaiQuanHe = MoiQuanHeKhach::DANH_SACH_LOAI_QUAN_HE;

        // Không preload toàn bộ KhachThue; dropdown sẽ gọi API lọc theo người thuê chính
        return view('quan-ly-khach-o-cung.danh-sach', compact(
            'danhSachHopDong',
            'hopDongDangChon',
            'danhSachHopDongConCho',
            'duLieuPhongConCho',
            'tongNguoiOCung',
            'soHopDongHieuLuc',
            'soPhongConCho',
            'soKhaiBaoChoDuyet',
            'danhSachPhong',
            'danhSachLoaiQuanHe'
        ));
    }

    public function taoMoi(LuuNguoiOCungRequest $yeuCau)
    {
        return $this->xuLyThemNguoiOCung($yeuCau, false);
    }

    public function themNhieuVaoHopDong(LuuNguoiOCungRequest $yeuCau, $maHopDong)
    {
        return $this->xuLyThemNguoiOCung($yeuCau, true);
    }

    private function xuLyThemNguoiOCung(LuuNguoiOCungRequest $yeuCau, $macDinhVeHopDong = false)
    {
        $maHopDong = (int) $yeuCau->input('maHopDong');
        $danhSachThem = $yeuCau->layDanhSachThemChuanHoa();

        $ketQua = DB::transaction(function () use ($yeuCau, $maHopDong, $danhSachThem) {
            $hopDong = HopDong::with('phongTro')->findOrFail($maHopDong);
            $cacBanMoi = [];

            if (!empty($danhSachThem)) {
                foreach ($danhSachThem as $muc) {
                    $maKhach = (int) $muc['maKhach'];
                    $quanHe = $muc['quanHeVoiNguoiKy'] !== ''
                        ? $muc['quanHeVoiNguoiKy']
                        : ($muc['ghiChu'] !== '' ? $muc['ghiChu'] : 'Bạn cùng phòng');
                    $ghiChu = $muc['ghiChu'] !== '' ? $muc['ghiChu'] : $quanHe;

                    $ban = LichSuCuTru::create([
                        'maHopDong' => $hopDong->maHopDong,
                        'maKhach' => $maKhach,
                        'ngayVaoO' => $muc['ngayVaoO'] ?: now()->toDateString(),
                        'ngayRoiDi' => null,
                        'quanHeVoiNguoiKy' => $quanHe,
                        'ghiChu' => $ghiChu,
                    ]);

                    if ((int) $hopDong->maKhach !== $maKhach) {
                        MoiQuanHeKhach::taoNeuChuaCo($maKhach, $hopDong->maKhach, $quanHe);
                    }

                    $cacBanMoi[] = $ban->load('khachThue');
                }
            } elseif ($yeuCau->filled('hoTen')) {
                $khachMoi = KhachThue::create([
                    'hoTen' => trim($yeuCau->input('hoTen')),
                    'ngaySinh' => $yeuCau->input('ngaySinh', '2000-01-01'),
                    'gioiTinh' => $yeuCau->input('gioiTinh', 'NAM'),
                    'soDienThoai' => $yeuCau->filled('soDienThoai') ? trim($yeuCau->input('soDienThoai')) : null,
                    'soCCCD' => $yeuCau->filled('soCCCD') ? trim($yeuCau->input('soCCCD')) : null,
                    'dangHoatDong' => 1,
                ]);

                $quanHe = $yeuCau->filled('quanHeVoiNguoiKy')
                    ? trim($yeuCau->input('quanHeVoiNguoiKy'))
                    : ($yeuCau->filled('ghiChu') ? trim($yeuCau->input('ghiChu')) : 'Bạn cùng phòng');

                $ban = LichSuCuTru::create([
                    'maHopDong' => $hopDong->maHopDong,
                    'maKhach' => $khachMoi->maKhach,
                    'ngayVaoO' => $yeuCau->input('ngayVaoO') ?: now()->toDateString(),
                    'ngayRoiDi' => null,
                    'quanHeVoiNguoiKy' => $quanHe,
                    'ghiChu' => $yeuCau->filled('ghiChu') ? trim($yeuCau->input('ghiChu')) : $quanHe,
                ]);

                MoiQuanHeKhach::taoNeuChuaCo($khachMoi->maKhach, $hopDong->maKhach, $quanHe);
                $cacBanMoi[] = $ban->load('khachThue');
            }

            return [
                'hopDong' => $hopDong,
                'cacBanMoi' => $cacBanMoi,
            ];
        });

        $soPhong = optional($ketQua['hopDong']->phongTro)->soPhong ?: '';
        $cacTen = array_map(fn ($b) => $b->tenHienThi, $ketQua['cacBanMoi']);
        $soLuong = count($cacTen);

        if ($soLuong > 1) {
            $thongDiep = "Đã thêm {$soLuong} người ở cùng (" . implode(', ', $cacTen) . ") vào phòng {$soPhong}.";
        } else {
            $tenDon = $cacTen[0] ?? 'khách thuê';
            $thongDiep = "Đã thêm {$tenDon} vào ở cùng phòng {$soPhong}.";
        }

        return $this->chuyenHuongSauThaoTac($maHopDong, $thongDiep, $macDinhVeHopDong);
    }

    public function capNhat(Request $yeuCau, $maCuTru)
    {
        $banCuTru = LichSuCuTru::with(['khachThue', 'hopDong.phongTro'])
            ->whereNull('ngayRoiDi')
            ->findOrFail($maCuTru);

        if ($this->laKhachThueChinhCuaHopDong($banCuTru)) {
            return back()->with('thongBaoLoi', 'Không thể thay đổi vai trò của khách thuê chính (người đại diện hợp đồng) tại mục Khách ở cùng.');
        }

        $duLieu = $yeuCau->validate([
            'ngayVaoO' => ['nullable', 'date'],
            'quanHeVoiNguoiKy' => ['nullable', 'string', 'max:100'],
            'ghiChu' => ['nullable', 'string', 'max:255'],
        ], [
            'ngayVaoO.date' => 'Ngày vào ở không đúng định dạng.',
            'quanHeVoiNguoiKy.max' => 'Quan hệ với người đại diện không được vượt quá 100 ký tự.',
        ]);

        $quanHe = !empty($duLieu['quanHeVoiNguoiKy'])
            ? trim($duLieu['quanHeVoiNguoiKy'])
            : (!empty($duLieu['ghiChu']) ? trim($duLieu['ghiChu']) : 'Bạn cùng phòng');

        $banCuTru->update([
            'ngayVaoO' => !empty($duLieu['ngayVaoO']) ? $duLieu['ngayVaoO'] : $banCuTru->ngayVaoO,
            'quanHeVoiNguoiKy' => $quanHe,
            'ghiChu' => !empty($duLieu['ghiChu']) ? trim($duLieu['ghiChu']) : $quanHe,
        ]);

        return $this->chuyenHuongSauThaoTac(
            $banCuTru->maHopDong,
            "Đã cập nhật mối quan hệ cư trú của '{$banCuTru->tenHienThi}'."
        );
    }

    // Chỉ chốt ngayRoiDi để giữ lịch sử cư trú, không xóa cứng
    public function roiPhong(Request $yeuCau, $maCuTru)
    {
        return $this->xuLyGoKhachOCung($yeuCau, $maCuTru);
    }

    public function xoaMoiQuanHe(Request $yeuCau, $maCuTru)
    {
        return $this->xuLyGoKhachOCung($yeuCau, $maCuTru);
    }

    private function xuLyGoKhachOCung(Request $yeuCau, $maCuTru)
    {
        $banCuTru = LichSuCuTru::with('khachThue', 'hopDong.phongTro')
            ->whereNull('ngayRoiDi')
            ->findOrFail($maCuTru);

        if ($this->laKhachThueChinhCuaHopDong($banCuTru)) {
            return back()->with(
                'thongBaoLoi',
                'Không thể gỡ khách thuê chính (người đại diện hợp đồng). Thông tin khách thuê chính được bảo vệ độc lập với khách ở cùng.'
            );
        }

        $duLieu = $yeuCau->validate([
            'ngayRoiDi' => ['nullable', 'date'],
            'ghiChu' => ['nullable', 'string', 'max:255'],
        ], [
            'ngayRoiDi.date' => 'Ngày kết thúc cư trú không đúng định dạng ngày tháng.',
            'ghiChu.max' => 'Ghi chú không được vượt quá 255 ký tự.',
        ]);

        $maHopDong = $banCuTru->maHopDong;
        $tenHienThi = $banCuTru->tenHienThi;
        $soPhong = optional(optional($banCuTru->hopDong)->phongTro)->soPhong ?: '';
        $ngayVaoO = $banCuTru->ngayVaoO ? Carbon::parse($banCuTru->ngayVaoO)->toDateString() : now()->toDateString();

        $coNhapNgayRoiDi = !empty($duLieu['ngayRoiDi']);
        $ngayRoiDi = $coNhapNgayRoiDi
            ? Carbon::parse($duLieu['ngayRoiDi'])->toDateString()
            : now()->toDateString();

        if (Carbon::parse($ngayRoiDi)->lt(Carbon::parse($ngayVaoO))) {
            if ($coNhapNgayRoiDi) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'ngayRoiDi' => 'Ngày rời đi phải lớn hơn hoặc bằng ngày vào ở (' . Carbon::parse($ngayVaoO)->format('d/m/Y') . ').',
                    ]);
            }
            // Tránh lỗi trigger DB nếu gỡ nhanh khi ngày vào ở đang hẹn ở tương lai
            $ngayRoiDi = $ngayVaoO;
        }

        $duLieuCapNhat = ['ngayRoiDi' => $ngayRoiDi];
        if (!empty($duLieu['ghiChu'])) {
            $duLieuCapNhat['ghiChu'] = trim((string) $duLieu['ghiChu']);
        }

        $banCuTru->update($duLieuCapNhat);

        $thongDiep = "Đã gỡ {$tenHienThi} khỏi phòng {$soPhong} và lưu lịch sử cư trú từ ngày "
            . Carbon::parse($ngayVaoO)->format('d/m/Y')
            . ' đến ngày '
            . Carbon::parse($ngayRoiDi)->format('d/m/Y')
            . '. Dữ liệu không bị xóa khỏi hệ thống.';

        return $this->chuyenHuongSauThaoTac($maHopDong, $thongDiep);
    }

    private function laKhachThueChinhCuaHopDong(LichSuCuTru $banCuTru)
    {
        return $banCuTru->hopDong && (int) $banCuTru->maKhach === (int) $banCuTru->hopDong->maKhach;
    }

    private function chuyenHuongSauThaoTac($maHopDong, $thongDiep, $macDinhVeHopDong = false)
    {
        $urlTruoc = (string) url()->previous();
        if (strpos($urlTruoc, '/hop-dong/') !== false) {
            return back()->with('thongBaoThanhCong', $thongDiep);
        }

        if ($macDinhVeHopDong) {
            return redirect()
                ->route('hop-dong.chi-tiet', $maHopDong)
                ->with('thongBaoThanhCong', $thongDiep);
        }

        return redirect()
            ->route('khach-o-cung.danh-sach', ['maHopDong' => $maHopDong])
            ->with('thongBaoThanhCong', $thongDiep);
    }
}
