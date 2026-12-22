<?php

namespace App\Support;

use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class LuuTruAnhHoSo
{
    public const THU_MUC_GOC = 'ho-so-khach';

    // Map slug loại ảnh trên URL sang tên cột trong DB
    public const BAN_DO_LOAI_ANH = [
        'chan-dung' => 'anhChanDung',
        'cccd-mat-truoc' => 'anhCCCDMatTruoc',
        'cccd-mat-sau' => 'anhCCCDMatSau',
    ];

    // Input phụ khi chụp trực tiếp từ camera điện thoại
    public const BAN_DO_TRUONG_CHUP = [
        'anhChanDung' => 'anhChanDungChup',
        'anhCCCDMatTruoc' => 'anhCCCDMatTruocChup',
        'anhCCCDMatSau' => 'anhCCCDMatSauChup',
    ];

    public static function layQuyTacXacThuc()
    {
        $quyTacMotAnh = ['nullable', 'file', 'image', 'mimes:jpeg,jpg,png,webp', 'max:5120'];

        return [
            'anhChanDung' => $quyTacMotAnh,
            'anhChanDungChup' => $quyTacMotAnh,
            'anhCCCDMatTruoc' => $quyTacMotAnh,
            'anhCCCDMatTruocChup' => $quyTacMotAnh,
            'anhCCCDMatSau' => $quyTacMotAnh,
            'anhCCCDMatSauChup' => $quyTacMotAnh,
            'xoaAnhChanDung' => ['nullable', 'boolean'],
            'xoaAnhCCCDMatTruoc' => ['nullable', 'boolean'],
            'xoaAnhCCCDMatSau' => ['nullable', 'boolean'],
        ];
    }

    public static function layThongBaoXacThuc()
    {
        $thongBao = [];
        $tenHienThi = [
            'anhChanDung' => 'Ảnh chân dung',
            'anhChanDungChup' => 'Ảnh chân dung chụp trực tiếp',
            'anhCCCDMatTruoc' => 'Ảnh CCCD mặt trước',
            'anhCCCDMatTruocChup' => 'Ảnh chụp CCCD mặt trước',
            'anhCCCDMatSau' => 'Ảnh CCCD mặt sau',
            'anhCCCDMatSauChup' => 'Ảnh chụp CCCD mặt sau',
        ];

        foreach ($tenHienThi as $truong => $nhan) {
            $thongBao["{$truong}.image"] = "{$nhan} phải là tệp hình ảnh hợp lệ.";
            $thongBao["{$truong}.mimes"] = "{$nhan} chỉ hỗ trợ định dạng JPG, JPEG, PNG hoặc WEBP.";
            $thongBao["{$truong}.max"] = "{$nhan} không được vượt quá 5MB.";
        }

        return $thongBao;
    }

    // Ưu tiên file chụp trực tiếp từ camera nếu người dùng gửi cả hai
    public static function layTepTuYeuCau(Request $yeuCau, $tenCot)
    {
        $truongChup = isset(self::BAN_DO_TRUONG_CHUP[$tenCot]) ? self::BAN_DO_TRUONG_CHUP[$tenCot] : null;
        if ($truongChup && $yeuCau->hasFile($truongChup)) {
            $tepChup = $yeuCau->file($truongChup);
            if ($tepChup && $tepChup->isValid()) {
                return $tepChup;
            }
        }

        if ($yeuCau->hasFile($tenCot)) {
            $tep = $yeuCau->file($tenCot);
            if ($tep && $tep->isValid()) {
                return $tep;
            }
        }

        return null;
    }

    // Lưu vào disk local (không public trực tiếp) để tránh lộ ảnh CCCD
    public static function luuTep(UploadedFile $tep, $nhomThucThe, $maBanGhi, $tienTo)
    {
        $duoiGoc = strtolower((string) ($tep->guessExtension() ?: $tep->getClientOriginalExtension() ?: 'jpg'));
        $duoiChoPhep = in_array($duoiGoc, ['jpg', 'jpeg', 'png', 'webp'], true) ? $duoiGoc : 'jpg';
        $tenTep = $tienTo . '-' . Str::uuid()->toString() . '.' . $duoiChoPhep;
        $thuMuc = self::THU_MUC_GOC . '/' . trim($nhomThucThe, '/') . '/' . (int) $maBanGhi;

        return $tep->storeAs($thuMuc, $tenTep, 'local');
    }

    // Lưu ảnh mới (xóa ảnh cũ nếu thay thế) hoặc xóa ảnh khi người dùng tích cờ xóa
    public static function xuLyCapNhatAnh(Request $yeuCau, $nhomThucThe, $maBanGhi, array $duongDanHienTai = [], $danhSachCot = null)
    {
        $cacCot = $danhSachCot ?: array_values(self::BAN_DO_LOAI_ANH);
        $tienToTheoCot = [
            'anhChanDung' => 'chan-dung',
            'anhCCCDMatTruoc' => 'cccd-truoc',
            'anhCCCDMatSau' => 'cccd-sau',
        ];
        $coXoaTheoCot = [
            'anhChanDung' => 'xoaAnhChanDung',
            'anhCCCDMatTruoc' => 'xoaAnhCCCDMatTruoc',
            'anhCCCDMatSau' => 'xoaAnhCCCDMatSau',
        ];

        $duLieuThayDoi = [];

        foreach ($cacCot as $tenCot) {
            $duongDanCu = isset($duongDanHienTai[$tenCot]) ? $duongDanHienTai[$tenCot] : null;
            $tepMoi = self::layTepTuYeuCau($yeuCau, $tenCot);
            $tenCoXoa = isset($coXoaTheoCot[$tenCot]) ? $coXoaTheoCot[$tenCot] : null;

            if ($tepMoi) {
                $duongDanMoi = self::luuTep($tepMoi, $nhomThucThe, $maBanGhi, $tienToTheoCot[$tenCot]);
                self::xoaTep($duongDanCu);
                $duLieuThayDoi[$tenCot] = $duongDanMoi;
            } elseif ($tenCoXoa && $yeuCau->boolean($tenCoXoa) && $duongDanCu) {
                self::xoaTep($duongDanCu);
                $duLieuThayDoi[$tenCot] = null;
            }
        }

        return $duLieuThayDoi;
    }

    // Copy sang thư mục đích khi duyệt khai báo, tránh mất ảnh nếu bản khai báo bị xóa
    public static function saoChepTep($duongDanNguon, $nhomDich, $maBanGhiDich, $tienTo)
    {
        if (!$duongDanNguon || !self::kiemTraDuongDanAnToan($duongDanNguon)) {
            return null;
        }

        $oDia = Storage::disk('local');
        if (!$oDia->exists($duongDanNguon)) {
            return null;
        }

        $duoi = strtolower((string) pathinfo($duongDanNguon, PATHINFO_EXTENSION));
        $duoiChoPhep = in_array($duoi, ['jpg', 'jpeg', 'png', 'webp'], true) ? $duoi : 'jpg';
        $duongDanDich = self::THU_MUC_GOC . '/' . trim($nhomDich, '/') . '/' . (int) $maBanGhiDich . '/' . $tienTo . '-' . Str::uuid()->toString() . '.' . $duoiChoPhep;

        return $oDia->copy($duongDanNguon, $duongDanDich) ? $duongDanDich : null;
    }

    public static function xoaTep($duongDan)
    {
        if (!$duongDan || !self::kiemTraDuongDanAnToan($duongDan)) {
            return;
        }

        if (Storage::disk('local')->exists($duongDan)) {
            Storage::disk('local')->delete($duongDan);
        }
    }

    // Chặn path traversal, chỉ cho phép đường dẫn bên trong thư mục ho-so-khach/
    public static function kiemTraDuongDanAnToan($duongDan)
    {
        $chuan = str_replace('\\', '/', (string) $duongDan);
        if (strpos($chuan, '..') !== false) {
            return false;
        }

        return strpos($chuan, self::THU_MUC_GOC . '/') === 0;
    }

    public static function layCotTheoLoai($loaiAnh)
    {
        return isset(self::BAN_DO_LOAI_ANH[$loaiAnh]) ? self::BAN_DO_LOAI_ANH[$loaiAnh] : null;
    }
}
