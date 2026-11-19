<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KhachThue extends Model
{
    use HasFactory;

    /**
     * Bảng cơ sở dữ liệu tương ứng.
     *
     * @var string
     */
    protected $table = 'KhachThue';

    /**
     * Khóa chính của bảng.
     *
     * @var string
     */
    protected $primaryKey = 'maKhach';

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
        'maNguoiDung',
        'hoTen',
        'ngaySinh',
        'gioiTinh',
        'soCCCD',
        'ngayCapCCCD',
        'noiCapCCCD',
        'soDienThoai',
        'diaChi',
        'ngheNghiep',
        'bienSoXe',
        'nguoiLienHeKhanCap',
        'sdtKhanCap',
        'quanHeKhanCap',
        'daDangKyTamTru',
        'dangHoatDong',
    ];

    /**
     * Ép kiểu dữ liệu cho các trường.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'ngaySinh' => 'date',
        'ngayCapCCCD' => 'date',
        'daDangKyTamTru' => 'boolean',
        'dangHoatDong' => 'boolean',
    ];

    /**
     * Tài khoản người dùng liên kết (nếu có).
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function nguoiDung()
    {
        return $this->belongsTo(NguoiDung::class, 'maNguoiDung', 'maNguoiDung');
    }

    /**
     * Danh sách hợp đồng mà khách thuê đứng tên đại diện ký.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function hopDong()
    {
        return $this->hasMany(HopDong::class, 'maKhach', 'maKhach');
    }

    /**
     * Hợp đồng đang có hiệu lực hoặc sắp hết hạn hiện tại của khách thuê (với tư cách người đại diện).
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function hopDongHieuLuc()
    {
        return $this->hasOne(HopDong::class, 'maKhach', 'maKhach')
            ->whereIn('trangThaiHD', [HopDong::TRANG_THAI_HIEU_LUC, HopDong::TRANG_THAI_SAP_HET_HAN]);
    }

    /**
     * Toàn bộ lịch sử cư trú của khách thuê (cả vai trò đại diện và ở cùng).
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function lichSuCuTru()
    {
        return $this->hasMany(LichSuCuTru::class, 'maKhach', 'maKhach');
    }

    /**
     * Bản ghi cư trú hiện tại của khách thuê (ngayRoiDi IS NULL).
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function cuTruHienTai()
    {
        return $this->hasOne(LichSuCuTru::class, 'maKhach', 'maKhach')->whereNull('ngayRoiDi');
    }

    /**
     * Kiểm tra khách thuê đã có đầy đủ SĐT và CCCD để cư trú / ở ghép trong phòng chưa.
     *
     * @return bool
     */
    public function coDuThongTinCuTru()
    {
        return trim((string) $this->soDienThoai) !== '' && trim((string) $this->soCCCD) !== '';
    }

    /**
     * Kiểm tra khách thuê đã có đầy đủ SĐT và CCCD để đứng tên ký hợp đồng chưa.
     *
     * @return bool
     */
    public function coDuThongTinKyHopDong()
    {
        return $this->coDuThongTinCuTru();
    }

    /**
     * Phạm vi truy vấn: khách đang hoạt động và hiện chưa cư trú ở phòng nào.
     *
     * @param \Illuminate\Database\Eloquent\Builder $truyVan
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeChuaDangO($truyVan)
    {
        return $truyVan->where('dangHoatDong', 1)
            ->whereDoesntHave('cuTruHienTai');
    }

    /**
     * Alias giữ tương thích cho phạm vi truy vấn khách chưa ở phòng nào.
     *
     * @param \Illuminate\Database\Eloquent\Builder $truyVan
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeChuaOPhongNao($truyVan)
    {
        return $this->scopeChuaDangO($truyVan);
    }

    /**
     * Kiểm tra khách hiện có đang ở phòng nào không (cư trú hiện tại hoặc đang đứng tên hợp đồng hiệu lực).
     *
     * @return bool
     */
    public function dangOPhong()
    {
        return $this->cuTruHienTai()->exists()
            || $this->hopDongHieuLuc()->exists();
    }

    /**
     * Lấy thông tin phòng trọ và hợp đồng đang ở hiện tại của khách (kể cả đại diện hoặc ở cùng).
     *
     * @return array|null
     */
    public function layThongTinPhongHienTai()
    {
        $cuTru = $this->cuTruHienTai;
        if ($cuTru && $cuTru->hopDong && $cuTru->hopDong->dangHieuLuc() && $cuTru->hopDong->phongTro) {
            $hd = $cuTru->hopDong;
            $laDaiDien = (int) $hd->maKhach === (int) $this->maKhach;

            return [
                'laDaiDien' => $laDaiDien,
                'vaiTro' => $laDaiDien ? 'Đại diện' : 'Ở cùng',
                'phong' => $hd->phongTro,
                'phongTro' => $hd->phongTro,
                'hopDong' => $hd,
                'maHopDong' => $hd->maHopDong,
                'quanHe' => $cuTru->quanHeVoiNguoiKy ?: ($laDaiDien ? 'Người đại diện hợp đồng' : 'Bạn cùng phòng'),
                'nguoiDaiDien' => $laDaiDien ? $this : $hd->khachThue,
                'cuTru' => $cuTru,
            ];
        }

        if ($this->hopDongHieuLuc && $this->hopDongHieuLuc->phongTro) {
            return [
                'laDaiDien' => true,
                'vaiTro' => 'Đại diện',
                'phong' => $this->hopDongHieuLuc->phongTro,
                'phongTro' => $this->hopDongHieuLuc->phongTro,
                'hopDong' => $this->hopDongHieuLuc,
                'maHopDong' => $this->hopDongHieuLuc->maHopDong,
                'quanHe' => 'Người đại diện hợp đồng (thuê hộ)',
                'nguoiDaiDien' => $this,
                'cuTru' => null,
            ];
        }

        return null;
    }
}
