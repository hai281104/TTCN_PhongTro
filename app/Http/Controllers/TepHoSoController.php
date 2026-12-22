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

    // Khách chỉ xem được ảnh của mình và người đang ở cùng hợp đồng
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

    // Serve ảnh từ disk local (private) kèm header chống cache công khai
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
