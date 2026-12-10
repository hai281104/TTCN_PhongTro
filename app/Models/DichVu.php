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

    /**
     * Bảng cơ sở dữ liệu tương ứng.
     *
     * @var string
     */
    protected $table = 'DichVu';

    /**
     * Khóa chính của bảng.
     *
     * @var string
     */
    protected $primaryKey = 'maDichVu';

    /**
     * Không sử dụng created_at và updated_at mặc định của Laravel.
     *
     * @var bool
     */
    public $timestamps = false;

    /**
     * Các trường được phép gán giá trị hàng loạt.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'tenDichVu',
        'donGia',
        'donViTinh',
        'loaiTinhPhi',
        'dangApDung',
    ];

    /**
     * Ép kiểu dữ liệu cho các trường.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'donGia' => 'decimal:0',
        'dangApDung' => 'boolean',
    ];

    /**
     * Danh sách loại tính phí được hỗ trợ.
     *
     * @return array<string, string>
     */
    public static function layDanhSachLoaiTinhPhi()
    {
        return [
            self::LOAI_THEO_CHI_SO => 'Theo chỉ số đồng hồ (điện, nước...)',
            self::LOAI_THEO_SO_LUONG => 'Theo số lượng (xe, đầu người...)',
            self::LOAI_CO_DINH => 'Cố định hàng tháng (Wi-Fi, rác...)',
        ];
    }

    /**
     * Danh sách các kỳ sử dụng dịch vụ này.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function suDungDichVu()
    {
        return $this->hasMany(SuDungDichVu::class, 'maDichVu', 'maDichVu');
    }

    public function dangKyDichVu()
    {
        return $this->hasMany(DangKyDichVu::class, 'maDichVu', 'maDichVu');
    }
}
