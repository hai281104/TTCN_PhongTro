<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LichSuCuTru extends Model
{
    use HasFactory;

    /**
     * Bảng cơ sở dữ liệu tương ứng.
     *
     * @var string
     */
    protected $table = 'LichSuCuTru';

    /**
     * Khóa chính của bảng.
     *
     * @var string
     */
    protected $primaryKey = 'maCuTru';

    /**
     * Không sử dụng created_at và updated_at mặc định của Laravel.
     *
     * @var bool
     */
    public $timestamps = false;

    /**
     * Các trường được phép gán giá trị hàng loạt.
     * LƯU Ý: Cột 'khachDangO' là cột GENERATED ALWAYS AS (IF(ngayRoiDi IS NULL, maKhach, NULL)) STORED,
     * tuyệt đối KHÔNG đưa vào $fillable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'maHopDong',
        'maKhach',
        'ngayVaoO',
        'ngayRoiDi',
        'quanHeVoiNguoiKy',
        'ghiChu',
    ];

    /**
     * Ép kiểu dữ liệu cho các trường.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'maHopDong' => 'integer',
        'maKhach' => 'integer',
        'ngayVaoO' => 'date',
        'ngayRoiDi' => 'date',
    ];

    /**
     * Hợp đồng thuê phòng của bản ghi cư trú này.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function hopDong()
    {
        return $this->belongsTo(HopDong::class, 'maHopDong', 'maHopDong');
    }

    /**
     * Thông tin hồ sơ khách thuê cư trú.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function khachThue()
    {
        return $this->belongsTo(KhachThue::class, 'maKhach', 'maKhach');
    }

    /**
     * Phạm vi truy vấn: chỉ lấy những người đang ở hiện tại (chưa rời đi).
     *
     * @param \Illuminate\Database\Eloquent\Builder $truyVan
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeDangO($truyVan)
    {
        return $truyVan->whereNull('ngayRoiDi');
    }

    /**
     * Phạm vi truy vấn: chỉ lấy những người đã rời đi.
     *
     * @param \Illuminate\Database\Eloquent\Builder $truyVan
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeDaRoiDi($truyVan)
    {
        return $truyVan->whereNotNull('ngayRoiDi');
    }

    /**
     * Kiểm tra khách có đang cư trú hiện tại hay không.
     *
     * @return bool
     */
    public function dangO()
    {
        return $this->ngayRoiDi === null;
    }

    /**
     * Lấy họ tên hiển thị của cư dân.
     *
     * @return string
     */
    public function getTenHienThiAttribute()
    {
        return optional($this->khachThue)->hoTen ?: 'Khách thuê';
    }

    /**
     * Lấy số điện thoại hiển thị của cư dân.
     *
     * @return string|null
     */
    public function getSdtHienThiAttribute()
    {
        return optional($this->khachThue)->soDienThoai;
    }

    /**
     * Lấy số CCCD hiển thị của cư dân.
     *
     * @return string|null
     */
    public function getCccdHienThiAttribute()
    {
        return optional($this->khachThue)->soCCCD;
    }
}

