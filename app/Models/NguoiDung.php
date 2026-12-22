<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class NguoiDung extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'NguoiDung';

    protected $primaryKey = 'maNguoiDung';

    public $timestamps = false;

    protected $fillable = [
        'email',
        'matKhau',
        'vaiTro',
        'dangHoatDong',
        'ngayTao',
    ];

    protected $hidden = [
        'matKhau',
        'remember_token',
    ];

    protected $casts = [
        'dangHoatDong' => 'boolean',
        'ngayTao' => 'datetime',
    ];

    public function getAuthPassword()
    {
        return $this->matKhau;
    }

    public function getRememberTokenName()
    {
        return '';
    }

    public function setRememberToken($value)
    {
    }

    public function laChuTro(): bool
    {
        return $this->vaiTro === 'CHU_TRO';
    }

    public function laKhachThue(): bool
    {
        return $this->vaiTro === 'KHACH_THUE';
    }

    public function khachThue()
    {
        return $this->hasOne(KhachThue::class, 'maNguoiDung', 'maNguoiDung');
    }
}
