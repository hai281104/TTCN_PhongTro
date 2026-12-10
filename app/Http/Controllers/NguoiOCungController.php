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
    /**
     * Màn hình Quản lý khách ở cùng:
     * - Mặc định: Chỉ liệt kê danh sách phòng đang thuê với các cột cốt lõi (có phân trang, không tải chi tiết cư dân mọi phòng).
     * - Khi chọn 1 phòng cụ thể (?maHopDong=...): Mở giao diện chi tiết riêng của đúng phòng đó để xem/thêm/gỡ khách ở cùng.
     */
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

        // Chỉ nạp chi tiết khách ở cùng khi người dùng bấm chọn 1 phòng cụ thể (?maHopDong=...)
        $hopDongDangChon = null;
        if ($yeuCau->filled('maHopDong') && is_numeric($yeuCau->input('maHopDong'))) {
            $hopDongDangChon = HopDong::with([
                'phongTro.loaiPhong',
                'khachThue',
                'cuTruHienTai.khachThue',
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

        // Phục vụ hộp chọn trong modal Thêm khách ở cùng (chỉ lấy phòng đang thuê còn chỗ trống)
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

        // Không tải trước toàn bộ bảng KhachThue vào DOM; JS gọi /khach-thue/danh-sach-chon lọc theo người thuê chính khi chọn phòng.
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

    /**
     * Thêm mối quan hệ khách ở cùng vào hợp đồng đang hiệu lực.
     */
    public function taoMoi(LuuNguoiOCungRequest $yeuCau)
    {
        $banCuTru = DB::transaction(function () use ($yeuCau) {
            $maKhach = $yeuCau->input('maKhach');

            if (!$maKhach && $yeuCau->filled('hoTen')) {
                $khachMoi = KhachThue::create([
                    'hoTen' => trim($yeuCau->input('hoTen')),
                    'ngaySinh' => $yeuCau->input('ngaySinh', '2000-01-01'),
                    'gioiTinh' => $yeuCau->input('gioiTinh', 'NAM'),
                    'soDienThoai' => $yeuCau->filled('soDienThoai') ? trim($yeuCau->input('soDienThoai')) : null,
                    'soCCCD' => $yeuCau->filled('soCCCD') ? trim($yeuCau->input('soCCCD')) : null,
                    'dangHoatDong' => 1,
                ]);
                $maKhach = $khachMoi->maKhach;
            }

            $quanHe = $yeuCau->filled('quanHeVoiNguoiKy')
                ? trim($yeuCau->input('quanHeVoiNguoiKy'))
                : ($yeuCau->filled('ghiChu') ? trim($yeuCau->input('ghiChu')) : 'Bạn cùng phòng');

            $ban = LichSuCuTru::create([
                'maHopDong' => $yeuCau->input('maHopDong'),
                'maKhach' => $maKhach,
                'ngayVaoO' => $yeuCau->input('ngayVaoO') ?: now()->toDateString(),
                'ngayRoiDi' => null,
                'quanHeVoiNguoiKy' => $quanHe,
                'ghiChu' => $yeuCau->filled('ghiChu') ? trim($yeuCau->input('ghiChu')) : $quanHe,
            ]);

            $hopDong = HopDong::find($yeuCau->input('maHopDong'), ['maHopDong', 'maKhach']);
            if ($hopDong && (int) $hopDong->maKhach !== (int) $maKhach) {
                MoiQuanHeKhach::taoNeuChuaCo($maKhach, $hopDong->maKhach, $quanHe);
            }

            return $ban->load('khachThue', 'hopDong.phongTro');
        });

        $thongDiep = "Đã thêm {$banCuTru->tenHienThi} vào ở cùng phòng " . optional($banCuTru->hopDong->phongTro)->soPhong . '.';

        return $this->chuyenHuongSauThaoTac($banCuTru->maHopDong, $thongDiep);
    }

    /**
     * Cập nhật mối quan hệ với khách thuê chính và ngày vào ở của khách ở cùng.
     */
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

    /**
     * Kết thúc cư trú / báo rời phòng cho khách ở cùng (chỉ cập nhật ngayRoiDi, giữ nguyên hồ sơ khách thuê gốc).
     */
    public function roiPhong(Request $yeuCau, $maCuTru)
    {
        return $this->xuLyGoKhachOCung($yeuCau, $maCuTru, false);
    }

    /**
     * Gỡ / xóa mối quan hệ khách ở cùng khỏi phòng (tuyệt đối không hard-delete bảng KhachThue).
     */
    public function xoaMoiQuanHe(Request $yeuCau, $maCuTru)
    {
        $xoaDoNhapNham = $yeuCau->boolean('xoaDoNhapNham');
        return $this->xuLyGoKhachOCung($yeuCau, $maCuTru, $xoaDoNhapNham);
    }

    private function xuLyGoKhachOCung(Request $yeuCau, $maCuTru, $xoaDoNhapNham)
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

        $maHopDong = $banCuTru->maHopDong;
        $tenHienThi = $banCuTru->tenHienThi;
        $soPhong = optional(optional($banCuTru->hopDong)->phongTro)->soPhong ?: '';

        if ($xoaDoNhapNham) {
            // Chỉ xóa dòng liên kết ở cùng nhập nhầm trong bảng trung gian LichSuCuTru, không đụng tới bảng KhachThue
            $banCuTru->delete();
            $thongDiep = "Đã xóa mối quan hệ ở cùng (nhập nhầm) của {$tenHienThi} khỏi phòng {$soPhong}. Hồ sơ khách thuê gốc được giữ nguyên.";
            return $this->chuyenHuongSauThaoTac($maHopDong, $thongDiep);
        }

        $ngayRoiDi = $yeuCau->filled('ngayRoiDi') ? $yeuCau->input('ngayRoiDi') : now()->toDateString();
        $ngayVaoO = $banCuTru->ngayVaoO ? Carbon::parse($banCuTru->ngayVaoO)->toDateString() : $ngayRoiDi;

        if (Carbon::parse($ngayRoiDi)->lt(Carbon::parse($ngayVaoO))) {
            $ngayRoiDi = $ngayVaoO;
        }

        $duLieuCapNhat = ['ngayRoiDi' => $ngayRoiDi];
        if ($yeuCau->filled('ghiChu')) {
            $duLieuCapNhat['ghiChu'] = trim((string) $yeuCau->input('ghiChu'));
        }

        $banCuTru->update($duLieuCapNhat);

        $thongDiep = "Đã gỡ mối quan hệ ở cùng của {$tenHienThi} khỏi phòng {$soPhong} (lưu lịch sử rời đi ngày "
            . Carbon::parse($ngayRoiDi)->format('d/m/Y')
            . '). Hồ sơ khách thuê được giữ nguyên.';

        return $this->chuyenHuongSauThaoTac($maHopDong, $thongDiep);
    }

    private function laKhachThueChinhCuaHopDong(LichSuCuTru $banCuTru)
    {
        return $banCuTru->hopDong && (int) $banCuTru->maKhach === (int) $banCuTru->hopDong->maKhach;
    }

    private function chuyenHuongSauThaoTac($maHopDong, $thongDiep)
    {
        $urlTruoc = (string) url()->previous();
        if (strpos($urlTruoc, '/hop-dong/') !== false) {
            return back()->with('thongBaoThanhCong', $thongDiep);
        }

        return redirect()
            ->route('khach-o-cung.danh-sach', ['maHopDong' => $maHopDong])
            ->with('thongBaoThanhCong', $thongDiep);
    }
}
