<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DangKyDichVu extends Model
{
    use HasFactory;

    protected $table = 'DangKyDichVu';

    protected $primaryKey = 'maDangKy';

    public $timestamps = false;

    protected $fillable = [
        'maHopDong',
        'maDichVu',
        'soLuongDangKy',
        'laMienPhi',
        'donGiaThoaThuan',
        'dangSuDung',
        'ngayBatDau',
        'ngayKetThuc',
        'ghiChu',
    ];

    protected $casts = [
        'maHopDong' => 'integer',
        'maDichVu' => 'integer',
        'soLuongDangKy' => 'decimal:2',
        'laMienPhi' => 'boolean',
        'donGiaThoaThuan' => 'decimal:0',
        'dangSuDung' => 'boolean',
        'ngayBatDau' => 'date',
        'ngayKetThuc' => 'date',
    ];

    public function hopDong()
    {
        return $this->belongsTo(HopDong::class, 'maHopDong', 'maHopDong');
    }

    public function dichVu()
    {
        return $this->belongsTo(DichVu::class, 'maDichVu', 'maDichVu');
    }

    /**
     * Lấy đơn giá thực tế sẽ áp dụng cho phòng (0đ nếu miễn phí theo hợp đồng, ngược lại ưu tiên giá thỏa thuận hoặc giá danh mục).
     *
     * @return float
     */
    public function layDonGiaThucTe()
    {
        if ($this->laMienPhi) {
            return 0.0;
        }

        if ($this->donGiaThoaThuan !== null) {
            return (float) $this->donGiaThoaThuan;
        }

        return (float) (optional($this->dichVu)->donGia ?? 0);
    }
}
