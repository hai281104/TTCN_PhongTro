<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KhoanPhatSinhPhieuThu extends Model
{
    use HasFactory;

    protected $table = 'KhoanPhatSinhPhieuThu';

    protected $primaryKey = 'maKhoan';

    public $timestamps = false;

    /**
     * Cột 'thanhTien' là GENERATED ALWAYS AS (ROUND(soLuong * donGia, 0)) STORED,
     * tuyệt đối KHÔNG đưa vào $fillable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'maPhieuThu',
        'tenKhoan',
        'donViTinh',
        'soLuong',
        'donGia',
        'ghiChu',
        'ngayTao',
    ];

    protected $casts = [
        'maPhieuThu' => 'integer',
        'soLuong' => 'decimal:2',
        'donGia' => 'decimal:0',
        'thanhTien' => 'decimal:0',
        'ngayTao' => 'datetime',
    ];

    public function phieuThu()
    {
        return $this->belongsTo(PhieuThu::class, 'maPhieuThu', 'maPhieuThu');
    }
}
