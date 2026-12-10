<?php

namespace App\Models;

use App\Support\LuuTruAnhHoSo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KhaiBaoNguoiOCung extends Model
{
    use HasFactory;

    public const TRANG_THAI_CHO_DUYET = 'CHO_DUYET';
    public const TRANG_THAI_DA_DUYET = 'DA_DUYET';
    public const TRANG_THAI_TU_CHOI = 'TU_CHOI';

    protected $table = 'KhaiBaoNguoiOCung';
    protected $primaryKey = 'maKhaiBao';
    public $timestamps = false;

    protected $fillable = [
        'maHopDong',
        'maKhachGui',
        'hoTen',
        'ngaySinh',
        'gioiTinh',
        'soCCCD',
        'soDienThoai',
        'diaChi',
        'ngheNghiep',
        'quanHeVoiNguoiKy',
        'ngayVaoO',
        'ghiChu',
        'anhCCCDMatTruoc',
        'anhCCCDMatSau',
        'anhChanDung',
        'trangThaiDuyet',
        'lyDoTuChoi',
        'maNguoiDuyet',
        'ngayGui',
        'ngayDuyet',
        'maKhachDaTao',
        'maCuTruDaTao',
    ];

    protected $casts = [
        'maHopDong' => 'integer',
        'maKhachGui' => 'integer',
        'maNguoiDuyet' => 'integer',
        'maKhachDaTao' => 'integer',
        'maCuTruDaTao' => 'integer',
        'ngaySinh' => 'date',
        'ngayVaoO' => 'date',
        'ngayGui' => 'datetime',
        'ngayDuyet' => 'datetime',
    ];

    public function hopDong()
    {
        return $this->belongsTo(HopDong::class, 'maHopDong', 'maHopDong');
    }

    public function khachGui()
    {
        return $this->belongsTo(KhachThue::class, 'maKhachGui', 'maKhach');
    }

    public function nguoiDuyet()
    {
        return $this->belongsTo(NguoiDung::class, 'maNguoiDuyet', 'maNguoiDung');
    }

    public function khachDaTao()
    {
        return $this->belongsTo(KhachThue::class, 'maKhachDaTao', 'maKhach');
    }

    public function cuTruDaTao()
    {
        return $this->belongsTo(LichSuCuTru::class, 'maCuTruDaTao', 'maCuTru');
    }

    public function dangChoDuyet()
    {
        return $this->trangThaiDuyet === self::TRANG_THAI_CHO_DUYET;
    }

    /**
     * Lấy URL bảo vệ để xem ảnh đính kèm trong bản khai báo.
     *
     * @param string $loaiAnh 'chan-dung' | 'cccd-mat-truoc' | 'cccd-mat-sau'
     * @return string|null
     */
    public function layUrlAnh($loaiAnh)
    {
        $cot = LuuTruAnhHoSo::layCotTheoLoai($loaiAnh);
        if (!$cot || empty($this->{$cot})) {
            return null;
        }

        return route('tep-ho-so.khai-bao', [
            'maKhaiBao' => $this->maKhaiBao,
            'loaiAnh' => $loaiAnh,
            'v' => substr(md5((string) $this->{$cot}), 0, 8),
        ]);
    }
}
