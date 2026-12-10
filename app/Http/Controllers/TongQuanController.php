<?php

namespace App\Http\Controllers;

use App\Models\DichVu;
use App\Models\HopDong;
use App\Models\KhaiBaoNguoiOCung;
use App\Models\KhachThue;
use App\Models\MoiQuanHeKhach;
use App\Models\PhieuThu;
use App\Models\PhongTro;
use App\Models\SuDungDichVu;
use Illuminate\Support\Facades\Auth;

class TongQuanController extends Controller
{
    // Hiển thị bảng điều khiển tổng quan dành cho chủ trọ.
    public function tongQuanChuTro()
    {
        $tongSoPhong = PhongTro::where('dangHoatDong', 1)->count();
        $phongDangThue = PhongTro::where('dangHoatDong', 1)
            ->whereIn('trangThaiPhong', [PhongTro::TRANG_THAI_DANG_THUE, PhongTro::TRANG_THAI_SAP_TRA])
            ->count();
        $phongTrong = PhongTro::where('dangHoatDong', 1)->where('trangThaiPhong', PhongTro::TRANG_THAI_TRONG)->count();
        $phongSuaChua = PhongTro::where('dangHoatDong', 1)->where('trangThaiPhong', PhongTro::TRANG_THAI_DANG_SUA_CHUA)->count();
        $tongKhachThue = KhachThue::where('dangHoatDong', 1)->count();

        // Thống kê phiếu thu, công nợ chưa thanh toán và yêu cầu khai báo chờ duyệt
        $tongTienNo = PhieuThu::where('trangThai', PhieuThu::TRANG_THAI_CHUA_THANH_TOAN)->sum('tongTienPhaiTra');
        $soPhieuThuChuaThanhToan = PhieuThu::where('trangThai', PhieuThu::TRANG_THAI_CHUA_THANH_TOAN)->count();
        $soKhaiBaoChoDuyet = KhaiBaoNguoiOCung::where('trangThaiDuyet', KhaiBaoNguoiOCung::TRANG_THAI_CHO_DUYET)->count();

        $danhSachPhongGanDay = PhongTro::where('dangHoatDong', 1)
            ->with(['loaiPhong', 'hopDongHieuLuc.khachThue'])
            ->orderBy('soPhong')
            ->limit(8)
            ->get();

        return view('tong-quan-chu-tro', compact(
            'tongSoPhong',
            'phongDangThue',
            'phongTrong',
            'phongSuaChua',
            'tongKhachThue',
            'tongTienNo',
            'soPhieuThuChuaThanhToan',
            'soKhaiBaoChoDuyet',
            'danhSachPhongGanDay'
        ));
    }

    // Hiển thị thông tin phòng, hợp đồng và phiếu thu của khách thuê đang đăng nhập.
    public function phongCuaToi()
    {
        $nguoiDung = Auth::user();
        $khachThue = KhachThue::where('maNguoiDung', $nguoiDung->maNguoiDung)->first();

        $hopDong = null;
        $phongTro = null;
        $thongTinPhong = null;
        $danhSachPhieuThu = collect();
        $danhSachCuDan = collect();
        $danhSachKhaiBao = collect();
        $suDungDienNuocMoiNhat = collect();
        $kyMoiNhat = null;
        $phieuThuChuaThanhToan = null;
        $conChoTrong = false;
        $danhSachLoaiQuanHe = MoiQuanHeKhach::DANH_SACH_LOAI_QUAN_HE;

        if ($khachThue) {
            $thongTinPhong = $khachThue->layThongTinPhongHienTai();
            if ($thongTinPhong && isset($thongTinPhong['hopDong'])) {
                $hopDong = HopDong::with([
                    'phongTro.loaiPhong',
                    'khachThue',
                    'cuTruHienTai.khachThue',
                    'phieuThu' => function ($truyVan) {
                        $truyVan->orderByDesc('nam')->orderByDesc('thang');
                    },
                ])->find($thongTinPhong['hopDong']->maHopDong);
            }

            if ($hopDong) {
                $phongTro = $hopDong->phongTro;
                $danhSachCuDan = $hopDong->cuTruHienTai
                    ->sortByDesc(function ($ct) use ($hopDong) {
                        return (int) $ct->maKhach === (int) $hopDong->maKhach ? 1 : 0;
                    })
                    ->values();
                $conChoTrong = $hopDong->conChoTrong();
                $danhSachKhaiBao = KhaiBaoNguoiOCung::with('khachGui:maKhach,hoTen')
                    ->where('maHopDong', $hopDong->maHopDong)
                    ->orderByDesc('ngayGui')
                    ->get();
                $danhSachPhieuThu = $hopDong->phieuThu->map(function ($pt) {
                    $pt->setRelation('chiTietDichVu', $pt->layChiTietDichVu());
                    return $pt;
                });

                $phieuThuChuaThanhToan = $danhSachPhieuThu
                    ->where('trangThai', PhieuThu::TRANG_THAI_CHUA_THANH_TOAN)
                    ->first();

                $banGhiMoiNhat = SuDungDichVu::with('dichVu')
                    ->where('maHopDong', $hopDong->maHopDong)
                    ->whereHas('dichVu', function ($q) {
                        $q->where('loaiTinhPhi', DichVu::LOAI_THEO_CHI_SO);
                    })
                    ->orderByDesc('nam')
                    ->orderByDesc('thang')
                    ->first();

                if ($banGhiMoiNhat) {
                    $kyMoiNhat = [
                        'thang' => $banGhiMoiNhat->thang,
                        'nam' => $banGhiMoiNhat->nam,
                        'ngayGhiNhan' => $banGhiMoiNhat->ngayGhiNhan,
                    ];
                    $suDungDienNuocMoiNhat = SuDungDichVu::with('dichVu')
                        ->where('maHopDong', $hopDong->maHopDong)
                        ->where('thang', $banGhiMoiNhat->thang)
                        ->where('nam', $banGhiMoiNhat->nam)
                        ->whereHas('dichVu', function ($q) {
                            $q->where('loaiTinhPhi', DichVu::LOAI_THEO_CHI_SO);
                        })
                        ->orderBy('maDichVu')
                        ->get();
                }
            }
        }

        return view('tong-quan-khach-thue', compact(
            'khachThue',
            'hopDong',
            'phongTro',
            'thongTinPhong',
            'danhSachPhieuThu',
            'danhSachCuDan',
            'danhSachKhaiBao',
            'suDungDienNuocMoiNhat',
            'kyMoiNhat',
            'phieuThuChuaThanhToan',
            'conChoTrong',
            'danhSachLoaiQuanHe'
        ));
    }
}
