<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class MoiQuanHeKhach extends Model
{
    use HasFactory;

    /**
     * Danh sách loại mối quan hệ gợi ý chuẩn trong hệ thống.
     *
     * @var array<int, string>
     */
    public const DANH_SACH_LOAI_QUAN_HE = [
        'Con',
        'Cha',
        'Mẹ',
        'Vợ',
        'Chồng',
        'Anh/Chị',
        'Em',
        'Anh/Chị/Em',
        'Ông/Bà',
        'Cháu',
        'Họ hàng',
        'Người yêu',
        'Bạn bè',
        'Bạn cùng phòng',
        'Đồng nghiệp',
        'Khác',
    ];

    protected $table = 'MoiQuanHeKhach';
    protected $primaryKey = 'maMoiQuanHe';
    public $timestamps = false;

    protected $fillable = [
        'maKhachNguon',
        'maKhachDich',
        'loaiQuanHe',
        'ghiChu',
        'ngayTao',
    ];

    protected $casts = [
        'maKhachNguon' => 'integer',
        'maKhachDich' => 'integer',
        'ngayTao' => 'datetime',
    ];

    public function khachNguon()
    {
        return $this->belongsTo(KhachThue::class, 'maKhachNguon', 'maKhach');
    }

    public function khachDich()
    {
        return $this->belongsTo(KhachThue::class, 'maKhachDich', 'maKhach');
    }

    /**
     * Suy luận tên mối quan hệ chiều ngược lại của khách B đối với khách A.
     * Ví dụ: A là "Con" của B (giới tính NAM) -> B là "Cha" của A.
     *
     * @param string $loaiQuanHe
     * @param string|null $gioiTinhKhachDich
     * @return string
     */
    public static function suyRaQuanHeNguoc($loaiQuanHe, $gioiTinhKhachDich = null)
    {
        $chuan = mb_strtolower(trim((string) $loaiQuanHe), 'UTF-8');

        if ($chuan === 'con') {
            if ($gioiTinhKhachDich === 'NAM') {
                return 'Cha';
            }
            if ($gioiTinhKhachDich === 'NU') {
                return 'Mẹ';
            }
            return 'Cha/Mẹ';
        }

        if (in_array($chuan, ['cha', 'mẹ', 'me', 'bố', 'bo', 'cha/mẹ'], true)) {
            return 'Con';
        }

        if ($chuan === 'vợ' || $chuan === 'vo') {
            return 'Chồng';
        }

        if ($chuan === 'chồng' || $chuan === 'chong') {
            return 'Vợ';
        }

        if (in_array($chuan, ['anh/chị', 'anh', 'chị', 'chi'], true)) {
            return 'Em';
        }

        if ($chuan === 'em') {
            return 'Anh/Chị';
        }

        if (in_array($chuan, ['ông/bà', 'ông', 'ong', 'bà', 'ba'], true)) {
            return 'Cháu';
        }

        if ($chuan === 'cháu' || $chuan === 'chau') {
            return 'Ông/Bà';
        }

        return mb_substr(trim((string) $loaiQuanHe) ?: 'Khác', 0, 50, 'UTF-8');
    }

    /**
     * Lưu hoặc cập nhật đồng thời hai chiều mối quan hệ giữa khách nguồn A và khách đích B.
     *
     * @param int $maKhachNguon
     * @param int $maKhachDich
     * @param string $loaiQuanHe Quan hệ của A đối với B
     * @param string|null $ghiChu
     * @return void
     */
    public static function luuHaiChieu($maKhachNguon, $maKhachDich, $loaiQuanHe, $ghiChu = null)
    {
        $maA = (int) $maKhachNguon;
        $maB = (int) $maKhachDich;
        $quanHeSach = mb_substr(trim((string) $loaiQuanHe), 0, 50, 'UTF-8');

        if ($maA <= 0 || $maB <= 0 || $maA === $maB || $quanHeSach === '') {
            return;
        }

        $khachB = KhachThue::find($maB, ['maKhach', 'gioiTinh']);
        $quanHeNguoc = self::suyRaQuanHeNguoc($quanHeSach, $khachB ? $khachB->gioiTinh : null);
        $ghiChuSach = $ghiChu !== null && trim((string) $ghiChu) !== ''
            ? mb_substr(trim((string) $ghiChu), 0, 255, 'UTF-8')
            : null;

        DB::transaction(function () use ($maA, $maB, $quanHeSach, $quanHeNguoc, $ghiChuSach) {
            self::updateOrCreate(
                ['maKhachNguon' => $maA, 'maKhachDich' => $maB],
                ['loaiQuanHe' => $quanHeSach, 'ghiChu' => $ghiChuSach]
            );

            self::updateOrCreate(
                ['maKhachNguon' => $maB, 'maKhachDich' => $maA],
                ['loaiQuanHe' => $quanHeNguoc, 'ghiChu' => $ghiChuSach]
            );
        });
    }

    /**
     * Chỉ tạo mối quan hệ hai chiều nếu cặp khách chưa có liên kết trước đó.
     *
     * @param int $maKhachNguon
     * @param int $maKhachDich
     * @param string $loaiQuanHe
     * @param string|null $ghiChu
     * @return void
     */
    public static function taoNeuChuaCo($maKhachNguon, $maKhachDich, $loaiQuanHe, $ghiChu = null)
    {
        $maA = (int) $maKhachNguon;
        $maB = (int) $maKhachDich;
        if ($maA <= 0 || $maB <= 0 || $maA === $maB) {
            return;
        }

        $daCo = self::where('maKhachNguon', $maA)
            ->where('maKhachDich', $maB)
            ->exists();

        if (!$daCo) {
            self::luuHaiChieu($maA, $maB, $loaiQuanHe, $ghiChu);
        }
    }

    /**
     * Xóa cả hai chiều mối quan hệ giữa hai khách thuê.
     *
     * @param int $maKhachA
     * @param int $maKhachB
     * @return void
     */
    public static function xoaHaiChieu($maKhachA, $maKhachB)
    {
        $a = (int) $maKhachA;
        $b = (int) $maKhachB;

        self::where(function ($q) use ($a, $b) {
            $q->where('maKhachNguon', $a)->where('maKhachDich', $b);
        })->orWhere(function ($q) use ($a, $b) {
            $q->where('maKhachNguon', $b)->where('maKhachDich', $a);
        })->delete();
    }
}
