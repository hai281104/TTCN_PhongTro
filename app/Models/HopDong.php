<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HopDong extends Model
{
    use HasFactory;

    public const TRANG_THAI_CHO_HIEU_LUC = 'CHO_HIEU_LUC';
    public const TRANG_THAI_HIEU_LUC = 'HIEU_LUC';
    public const TRANG_THAI_SAP_HET_HAN = 'SAP_HET_HAN';
    public const TRANG_THAI_DA_THANH_LY = 'DA_THANH_LY';

    protected $table = 'HopDong';

    protected $primaryKey = 'maHopDong';

    public $timestamps = false;

    // Không đưa phongDangThue, phongChoThue vào fillable (cột GENERATED ALWAYS STORED)
    protected $fillable = [
        'maPhong',
        'maKhach',
        'soLuongNguoi',
        'ngayBatDau',
        'ngayKetThuc',
        'giaThueChot',
        'tienDatCoc',
        'tienHoanCoc',
        'trangThaiHD',
        'ghiChu',
    ];

    protected $casts = [
        'soLuongNguoi' => 'integer',
        'ngayBatDau' => 'date',
        'ngayKetThuc' => 'date',
        'giaThueChot' => 'decimal:0',
        'tienDatCoc' => 'decimal:0',
        'tienHoanCoc' => 'decimal:0',
    ];

    public function phongTro()
    {
        return $this->belongsTo(PhongTro::class, 'maPhong', 'maPhong');
    }

    public function khachThue()
    {
        return $this->belongsTo(KhachThue::class, 'maKhach', 'maKhach');
    }

    public function lichSuCuTru()
    {
        return $this->hasMany(LichSuCuTru::class, 'maHopDong', 'maHopDong');
    }

    public function cuTruHienTai()
    {
        return $this->hasMany(LichSuCuTru::class, 'maHopDong', 'maHopDong')->whereNull('ngayRoiDi');
    }

    public function dangKyDichVu()
    {
        return $this->hasMany(DangKyDichVu::class, 'maHopDong', 'maHopDong');
    }

    public function dangKyDichVuHienTai()
    {
        return $this->hasMany(DangKyDichVu::class, 'maHopDong', 'maHopDong')->where('dangSuDung', 1);
    }

    public function suDungDichVu()
    {
        return $this->hasMany(SuDungDichVu::class, 'maHopDong', 'maHopDong');
    }

    public function phieuThu()
    {
        return $this->hasMany(PhieuThu::class, 'maHopDong', 'maHopDong');
    }

    public function khaiBaoNguoiOCung()
    {
        return $this->hasMany(KhaiBaoNguoiOCung::class, 'maHopDong', 'maHopDong');
    }

    public function khaiBaoChoDuyet()
    {
        return $this->hasMany(KhaiBaoNguoiOCung::class, 'maHopDong', 'maHopDong')
            ->where('trangThaiDuyet', KhaiBaoNguoiOCung::TRANG_THAI_CHO_DUYET);
    }

    public function dangHieuLuc()
    {
        return in_array($this->trangThaiHD, [self::TRANG_THAI_HIEU_LUC, self::TRANG_THAI_SAP_HET_HAN], true);
    }

    public function layTongSoNguoiHienTai()
    {
        return $this->cuTruHienTai()->count();
    }

    public function conChoTrong()
    {
        $sucChua = $this->phongTro ? $this->phongTro->soNguoiToiDa : 1;
        return $this->layTongSoNguoiHienTai() < $sucChua;
    }
}
