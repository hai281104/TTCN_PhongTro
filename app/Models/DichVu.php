<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DichVu extends Model
{
    use HasFactory;

    public const LOAI_THEO_CHI_SO = 'THEO_CHI_SO';
    public const LOAI_THEO_SO_LUONG = 'THEO_SO_LUONG';
    public const LOAI_CO_DINH = 'CO_DINH';

    protected $table = 'DichVu';

    protected $primaryKey = 'maDichVu';

    public $timestamps = false;

    protected $fillable = [
        'tenDichVu',
        'donGia',
        'donViTinh',
        'loaiTinhPhi',
        'dangApDung',
    ];

    protected $casts = [
        'donGia' => 'decimal:0',
        'dangApDung' => 'boolean',
    ];

    public static function layDanhSachLoaiTinhPhi()
    {
        return [
            self::LOAI_THEO_CHI_SO => 'Theo chỉ số đồng hồ (điện, nước...)',
            self::LOAI_THEO_SO_LUONG => 'Theo số lượng (xe, đầu người...)',
            self::LOAI_CO_DINH => 'Cố định hàng tháng (Wi-Fi, rác...)',
        ];
    }

    public function suDungDichVu()
    {
        return $this->hasMany(SuDungDichVu::class, 'maDichVu', 'maDichVu');
    }

    public function dangKyDichVu()
    {
        return $this->hasMany(DangKyDichVu::class, 'maDichVu', 'maDichVu');
    }
}
