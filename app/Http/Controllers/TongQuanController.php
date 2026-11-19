<?php

namespace App\Http\Controllers;

use App\Models\DichVu;
use App\Models\HopDong;
use App\Models\KhachThue;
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

        // Thống kê phiếu thu và công nợ chưa thanh toán
        $tongTienNo = PhieuThu::where('trangThai', PhieuThu::TRANG_THAI_CHUA_THANH_TOAN)->sum('tongTienPhaiTra');
        $soPhieuThuChuaThanhToan = PhieuThu::where('trangThai', PhieuThu::TRANG_THAI_CHUA_THANH_TOAN)->count();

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
        $danhSachPhieuThu = collect();
        $suDungDienNuocMoiNhat = collect();
        $kyMoiNhat = null;
        $phieuThuChuaThanhToan = null;

        if ($khachThue) {
            $thongTinPhong = $khachThue->layThongTinPhongHienTai();
            if ($thongTinPhong && isset($thongTinPhong['hopDong'])) {
                $hopDong = HopDong::with([
                    'phongTro.loaiPhong',
                    'phieuThu' => function ($truyVan) {
                        $truyVan->orderByDesc('nam')->orderByDesc('thang');
                    },
                ])->find($thongTinPhong['hopDong']->maHopDong);
            }

            if ($hopDong) {
                $phongTro = $hopDong->phongTro;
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
            'danhSachPhieuThu',
            'suDungDienNuocMoiNhat',
            'kyMoiNhat',
            'phieuThuChuaThanhToan'
        ));
    }
}
