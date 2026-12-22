<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PhieuThu extends Model
{
    use HasFactory;

    public const TRANG_THAI_CHUA_THANH_TOAN = 'CHUA_THANH_TOAN';
    public const TRANG_THAI_DA_THANH_TOAN = 'DA_THANH_TOAN';

    protected $table = 'PhieuThu';

    protected $primaryKey = 'maPhieuThu';

    public $timestamps = false;

    // Không đưa tongTienPhaiTra vào fillable (cột GENERATED ALWAYS STORED)
    protected $fillable = [
        'maHopDong',
        'thang',
        'nam',
        'ngayLap',
        'hanThanhToan',
        'tienPhong',
        'tongTienDichVu',
        'tongTienPhatSinh',
        'tienDieuChinh',
        'trangThai',
        'ngayThanhToan',
        'phuongThucThanhToan',
        'ghiChu',
    ];

    protected $casts = [
        'maHopDong' => 'integer',
        'thang' => 'integer',
        'nam' => 'integer',
        'ngayLap' => 'date',
        'hanThanhToan' => 'date',
        'tienPhong' => 'decimal:0',
        'tongTienDichVu' => 'decimal:0',
        'tongTienPhatSinh' => 'decimal:0',
        'tienDieuChinh' => 'decimal:0',
        'tongTienPhaiTra' => 'decimal:0',
        'ngayThanhToan' => 'date',
    ];

    public function hopDong()
    {
        return $this->belongsTo(HopDong::class, 'maHopDong', 'maHopDong');
    }

    public function khoanPhatSinh()
    {
        return $this->hasMany(KhoanPhatSinhPhieuThu::class, 'maPhieuThu', 'maPhieuThu')
            ->orderBy('maKhoan', 'asc');
    }

    public function layChiTietDichVu()
    {
        return SuDungDichVu::with('dichVu')
            ->where('maHopDong', $this->maHopDong)
            ->where('thang', $this->thang)
            ->where('nam', $this->nam)
            ->orderBy('maDichVu', 'asc')
            ->get();
    }

    public function scopeTheoKy($truyVan, $thang, $nam)
    {
        return $truyVan->where('thang', (int) $thang)->where('nam', (int) $nam);
    }

    public function scopeChuaThanhToan($truyVan)
    {
        return $truyVan->where('trangThai', self::TRANG_THAI_CHUA_THANH_TOAN);
    }

    public function scopeDaThanhToan($truyVan)
    {
        return $truyVan->where('trangThai', self::TRANG_THAI_DA_THANH_TOAN);
    }
}

