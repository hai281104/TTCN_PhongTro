<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SuDungDichVu extends Model
{
    use HasFactory;

    protected $table = 'SuDungDichVu';

    protected $primaryKey = 'maSuDung';

    public $timestamps = false;

    // Không đưa thanhTien vào fillable (cột GENERATED ALWAYS STORED)
    protected $fillable = [
        'maHopDong',
        'maDichVu',
        'thang',
        'nam',
        'chiSoCu',
        'chiSoMoi',
        'soLuong',
        'laMienPhi',
        'donGiaApDung',
        'ngayGhiNhan',
        'ghiChu',
    ];

    protected $casts = [
        'maHopDong' => 'integer',
        'maDichVu' => 'integer',
        'thang' => 'integer',
        'nam' => 'integer',
        'chiSoCu' => 'decimal:2',
        'chiSoMoi' => 'decimal:2',
        'soLuong' => 'decimal:2',
        'laMienPhi' => 'boolean',
        'donGiaApDung' => 'decimal:0',
        'thanhTien' => 'decimal:0',
        'ngayGhiNhan' => 'datetime',
    ];

    public function hopDong()
    {
        return $this->belongsTo(HopDong::class, 'maHopDong', 'maHopDong');
    }

    public function dichVu()
    {
        return $this->belongsTo(DichVu::class, 'maDichVu', 'maDichVu');
    }

    public function scopeTheoKy($truyVan, $thang, $nam)
    {
        return $truyVan->where('thang', (int) $thang)->where('nam', (int) $nam);
    }
}

