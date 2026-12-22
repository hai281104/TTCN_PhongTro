<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LichSuCuTru extends Model
{
    use HasFactory;

    protected $table = 'LichSuCuTru';

    protected $primaryKey = 'maCuTru';

    public $timestamps = false;

    // Không đưa khachDangO vào fillable (cột GENERATED ALWAYS STORED)
    protected $fillable = [
        'maHopDong',
        'maKhach',
        'ngayVaoO',
        'ngayRoiDi',
        'quanHeVoiNguoiKy',
        'ghiChu',
    ];

    protected $casts = [
        'maHopDong' => 'integer',
        'maKhach' => 'integer',
        'ngayVaoO' => 'date',
        'ngayRoiDi' => 'date',
    ];

    public function hopDong()
    {
        return $this->belongsTo(HopDong::class, 'maHopDong', 'maHopDong');
    }

    public function khachThue()
    {
        return $this->belongsTo(KhachThue::class, 'maKhach', 'maKhach');
    }

    public function scopeDangO($truyVan)
    {
        return $truyVan->whereNull('ngayRoiDi');
    }

    public function scopeDaRoiDi($truyVan)
    {
        return $truyVan->whereNotNull('ngayRoiDi');
    }

    public function dangO()
    {
        return $this->ngayRoiDi === null;
    }

    public function getTenHienThiAttribute()
    {
        return optional($this->khachThue)->hoTen ?: 'Khách thuê';
    }

    public function getSdtHienThiAttribute()
    {
        return optional($this->khachThue)->soDienThoai;
    }

    public function getCccdHienThiAttribute()
    {
        return optional($this->khachThue)->soCCCD;
    }
}

