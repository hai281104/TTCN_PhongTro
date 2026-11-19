<?php

namespace App\Http\Controllers;

use App\Http\Requests\LuuNguoiOCungRequest;
use App\Models\HopDong;
use App\Models\KhachThue;
use App\Models\LichSuCuTru;
use App\Models\PhongTro;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class NguoiOCungController extends Controller
{
    // Danh sách người đang cư trú, nhóm theo hợp đồng hiệu lực.
    public function danhSach(Request $yeuCau)
    {
        $trangThaiHieuLuc = [HopDong::TRANG_THAI_HIEU_LUC, HopDong::TRANG_THAI_SAP_HET_HAN];

        $truyVan = HopDong::with([
            'phongTro.loaiPhong',
            'khachThue',
            'cuTruHienTai.khachThue',
        ])->whereIn('trangThaiHD', $trangThaiHieuLuc);

        if ($yeuCau->filled('maPhong') && is_numeric($yeuCau->input('maPhong'))) {
            $truyVan->where('maPhong', (int) $yeuCau->input('maPhong'));
        }

        if ($yeuCau->filled('tuKhoa')) {
            $tuKhoa = trim($yeuCau->input('tuKhoa'));
            $truyVan->where(function ($sub) use ($tuKhoa) {
                $sub->whereHas('phongTro', fn ($q) => $q->where('soPhong', 'like', "%{$tuKhoa}%"))
                    ->orWhereHas('khachThue', fn ($q) => $q->where('hoTen', 'like', "%{$tuKhoa}%"))
                    ->orWhereHas('cuTruHienTai.khachThue', function ($q) use ($tuKhoa) {
                        $q->where('hoTen', 'like', "%{$tuKhoa}%")
                            ->orWhere('soCCCD', 'like', "%{$tuKhoa}%")
                            ->orWhere('soDienThoai', 'like', "%{$tuKhoa}%");
                    });
            });
        }

        $danhSachHopDong = $truyVan->orderBy('maHopDong', 'desc')->paginate(15)->withQueryString();

        // Danh sách lịch sử cư trú toàn hệ thống (đang ở + đã rời đi) phục vụ tra cứu tạm trú theo phòng / CCCD
        $truyVanLichSu = LichSuCuTru::with(['khachThue', 'hopDong.phongTro', 'hopDong.khachThue']);

        if ($yeuCau->filled('maPhong') && is_numeric($yeuCau->input('maPhong'))) {
            $maPhongLoc = (int) $yeuCau->input('maPhong');
            $truyVanLichSu->whereHas('hopDong', fn ($q) => $q->where('maPhong', $maPhongLoc));
        }

        if ($yeuCau->filled('tuKhoa')) {
            $tuKhoa = trim($yeuCau->input('tuKhoa'));
            $truyVanLichSu->where(function ($sub) use ($tuKhoa) {
                $sub->whereHas('hopDong.phongTro', fn ($q) => $q->where('soPhong', 'like', "%{$tuKhoa}%"))
                    ->orWhereHas('hopDong.khachThue', fn ($q) => $q->where('hoTen', 'like', "%{$tuKhoa}%"))
                    ->orWhereHas('khachThue', function ($q) use ($tuKhoa) {
                        $q->where('hoTen', 'like', "%{$tuKhoa}%")
                            ->orWhere('soCCCD', 'like', "%{$tuKhoa}%")
                            ->orWhere('soDienThoai', 'like', "%{$tuKhoa}%");
                    });
            });
        }

        if ($yeuCau->filled('trangThaiCuTru')) {
            $trangThaiCuTru = $yeuCau->input('trangThaiCuTru');
            if ($trangThaiCuTru === 'DANG_O') {
                $truyVanLichSu->whereNull('ngayRoiDi');
            } elseif ($trangThaiCuTru === 'DA_ROI_DI') {
                $truyVanLichSu->whereNotNull('ngayRoiDi');
            }
        }

        $danhSachLichSuCuTru = $truyVanLichSu
            ->orderByRaw('ngayRoiDi IS NULL DESC')
            ->orderByDesc('ngayVaoO')
            ->orderByDesc('maCuTru')
            ->paginate(15, ['*'], 'trang_lich_su')
            ->withQueryString();

        $danhSachPhong = PhongTro::where('dangHoatDong', 1)
            ->orderBy('soPhong', 'asc')
            ->get(['maPhong', 'soPhong', 'tang']);
        $tongLuotDaRoiDi = LichSuCuTru::whereNotNull('ngayRoiDi')->count();
        $danhSachHopDongChon = HopDong::with(['phongTro.loaiPhong', 'khachThue', 'cuTruHienTai.khachThue'])
            ->whereIn('trangThaiHD', $trangThaiHieuLuc)
            ->get()
            ->sortBy(fn ($hd) => optional($hd->phongTro)->soPhong)
            ->values();

        // Chỉ giữ các hợp đồng còn chỗ trống để chọn khi thêm người ở cùng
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

        $danhSachKhachCoTheThem = KhachThue::chuaDangO()
            ->orderBy('hoTen', 'asc')
            ->get(['maKhach', 'hoTen', 'gioiTinh', 'ngaySinh', 'soCCCD', 'soDienThoai', 'diaChi', 'ngheNghiep']);

        $duLieuKhachCoTheThem = [];
        foreach ($danhSachKhachCoTheThem as $khach) {
            $duLieuKhachCoTheThem[(string) $khach->maKhach] = KhachThueController::chuanHoaDuLieuKhachChon($khach);
        }

        return view('quan-ly-khach-o-cung.danh-sach', compact(
            'danhSachHopDong',
            'danhSachHopDongChon',
            'danhSachHopDongConCho',
            'duLieuPhongConCho',
            'danhSachKhachCoTheThem',
            'duLieuKhachCoTheThem',
            'tongNguoiOCung',
            'soHopDongHieuLuc',
            'soPhongConCho',
            'danhSachLichSuCuTru',
            'danhSachPhong',
            'tongLuotDaRoiDi'
        ));
    }

    // Thêm một khách thuê vào lịch sử cư trú của hợp đồng đang hiệu lực.
    public function taoMoi(LuuNguoiOCungRequest $yeuCau)
    {
        $banCuTru = DB::transaction(function () use ($yeuCau) {
            $maKhach = $yeuCau->input('maKhach');

            // Hỗ trợ fallback nếu form gửi họ tên chưa tạo hồ sơ trước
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

            return $ban->load('khachThue', 'hopDong.phongTro');
        });

        $thongDiep = "Đã thêm {$banCuTru->tenHienThi} vào ở cùng phòng " . optional($banCuTru->hopDong->phongTro)->soPhong . '.';

        return back()->with('thongBaoThanhCong', $thongDiep);
    }

    // Cập nhật thông tin lịch sử cư trú (quan hệ, ghi chú, ngày vào ở).
    public function capNhat(Request $yeuCau, $maCuTru)
    {
        $banCuTru = LichSuCuTru::with(['khachThue', 'hopDong.phongTro'])
            ->whereNull('ngayRoiDi')
            ->findOrFail($maCuTru);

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

        return back()->with('thongBaoThanhCong', "Đã cập nhật thông tin cư trú của '{$banCuTru->tenHienThi}'.");
    }

    // Báo rời đi cho cư dân (cập nhật ngayRoiDi chứ không xóa bản ghi lịch sử).
    public function roiPhong(Request $yeuCau, $maCuTru)
    {
        $banCuTru = LichSuCuTru::with('khachThue', 'hopDong.phongTro')
            ->whereNull('ngayRoiDi')
            ->findOrFail($maCuTru);

        $tenHienThi = $banCuTru->tenHienThi;
        $ngayRoiDi = $yeuCau->filled('ngayRoiDi') ? $yeuCau->input('ngayRoiDi') : now()->toDateString();

        $banCuTru->update([
            'ngayRoiDi' => $ngayRoiDi,
        ]);

        $thongDiep = "{$tenHienThi} đã rời phòng " . optional($banCuTru->hopDong->phongTro)->soPhong . '.';

        return back()->with('thongBaoThanhCong', $thongDiep);
    }
}
