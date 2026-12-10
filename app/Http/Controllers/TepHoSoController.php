<?php

namespace App\Http\Controllers;

use App\Models\KhaiBaoNguoiOCung;
use App\Models\KhachThue;
use App\Models\LichSuCuTru;
use App\Support\LuuTruAnhHoSo;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class TepHoSoController extends Controller
{
    /**
     * Trả về ảnh hồ sơ của khách thuê (chân dung, CCCD mặt trước/sau) sau khi kiểm tra phân quyền.
     */
    public function anhKhachThue($maKhach, $loaiAnh)
    {
        $cot = LuuTruAnhHoSo::layCotTheoLoai($loaiAnh);
        if (!$cot) {
            abort(404);
        }

        $khachDich = KhachThue::findOrFail($maKhach);
        $nguoiDung = Auth::user();

        if (!$nguoiDung->laChuTro()) {
            $khachDangNhap = KhachThue::where('maNguoiDung', $nguoiDung->maNguoiDung)->first();
            if (!$khachDangNhap || !$this->coQuyenXemKhach($khachDangNhap, $khachDich)) {
                abort(403, 'Bạn không có quyền truy cập hình ảnh hồ sơ này.');
            }
        }

        return $this->phanHoiTepAnh($khachDich->{$cot});
    }

    /**
     * Trả về ảnh đính kèm trong yêu cầu khai báo người ở cùng sau khi kiểm tra phân quyền.
     */
    public function anhKhaiBao($maKhaiBao, $loaiAnh)
    {
        $cot = LuuTruAnhHoSo::layCotTheoLoai($loaiAnh);
        if (!$cot) {
            abort(404);
        }

        $khaiBao = KhaiBaoNguoiOCung::findOrFail($maKhaiBao);
        $nguoiDung = Auth::user();

        if (!$nguoiDung->laChuTro()) {
            $khachDangNhap = KhachThue::where('maNguoiDung', $nguoiDung->maNguoiDung)->first();
            $thongTinPhong = $khachDangNhap ? $khachDangNhap->layThongTinPhongHienTai() : null;
            $maHopDongHienTai = ($thongTinPhong && isset($thongTinPhong['maHopDong'])) ? (int) $thongTinPhong['maHopDong'] : 0;

            $laNguoiGui = $khachDangNhap && (int) $khachDangNhap->maKhach === (int) $khaiBao->maKhachGui;
            $cungHopDong = $maHopDongHienTai > 0 && $maHopDongHienTai === (int) $khaiBao->maHopDong;

            if (!$laNguoiGui && !$cungHopDong) {
                abort(403, 'Bạn không có quyền truy cập hình ảnh khai báo này.');
            }
        }

        return $this->phanHoiTepAnh($khaiBao->{$cot});
    }

    /**
     * Khách thuê chỉ được xem ảnh của chính mình hoặc cư dân đang ở cùng hợp đồng hiệu lực.
     */
    private function coQuyenXemKhach(KhachThue $khachDangNhap, KhachThue $khachDich)
    {
        if ((int) $khachDangNhap->maKhach === (int) $khachDich->maKhach) {
            return true;
        }

        $thongTinPhong = $khachDangNhap->layThongTinPhongHienTai();
        if (!$thongTinPhong || empty($thongTinPhong['maHopDong'])) {
            return false;
        }

        $maHopDong = (int) $thongTinPhong['maHopDong'];
        if (isset($thongTinPhong['hopDong']) && (int) $thongTinPhong['hopDong']->maKhach === (int) $khachDich->maKhach) {
            return true;
        }

        return LichSuCuTru::where('maHopDong', $maHopDong)
            ->where('maKhach', $khachDich->maKhach)
            ->whereNull('ngayRoiDi')
            ->exists();
    }

    /**
     * Đọc tệp từ disk local và trả response kèm header hạn chế cache công khai.
     */
    private function phanHoiTepAnh($duongDan)
    {
        if (!$duongDan || !LuuTruAnhHoSo::kiemTraDuongDanAnToan($duongDan)) {
            abort(404);
        }

        $oDia = Storage::disk('local');
        if (!$oDia->exists($duongDan)) {
            abort(404);
        }

        return response()->file($oDia->path($duongDan), [
            'Cache-Control' => 'private, max-age=3600',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
