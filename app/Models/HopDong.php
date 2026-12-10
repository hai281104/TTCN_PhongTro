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

    /**
     * Bảng cơ sở dữ liệu tương ứng.
     *
     * @var string
     */
    protected $table = 'HopDong';

    /**
     * Khóa chính của bảng.
     *
     * @var string
     */
    protected $primaryKey = 'maHopDong';

    /**
     * Không sử dụng created_at và updated_at mặc định của Laravel.
     *
     * @var bool
     */
    public $timestamps = false;

    /**
     * Các trường được phép gán giá trị hàng loạt.
     * LƯU Ý: Cột 'phongDangThue' và 'phongChoThue' là cột GENERATED ALWAYS STORED,
     * tuyệt đối KHÔNG đưa vào $fillable.
     *
     * @var array<int, string>
     */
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

    /**
     * Ép kiểu dữ liệu cho các trường.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'soLuongNguoi' => 'integer',
        'ngayBatDau' => 'date',
        'ngayKetThuc' => 'date',
        'giaThueChot' => 'decimal:0',
        'tienDatCoc' => 'decimal:0',
        'tienHoanCoc' => 'decimal:0',
    ];

    /**
     * Thông tin phòng trọ được thuê.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function phongTro()
    {
        return $this->belongsTo(PhongTro::class, 'maPhong', 'maPhong');
    }

    /**
     * Thông tin khách thuê đại diện ký hợp đồng (1 người đại diện duy nhất).
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function khachThue()
    {
        return $this->belongsTo(KhachThue::class, 'maKhach', 'maKhach');
    }

    /**
     * Toàn bộ lịch sử cư trú gắn với hợp đồng này.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function lichSuCuTru()
    {
        return $this->hasMany(LichSuCuTru::class, 'maHopDong', 'maHopDong');
    }

    /**
     * Danh sách cư dân đang cư trú hiện tại trong hợp đồng (ngayRoiDi IS NULL).
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function cuTruHienTai()
    {
        return $this->hasMany(LichSuCuTru::class, 'maHopDong', 'maHopDong')->whereNull('ngayRoiDi');
    }

    /**
     * Danh sách cấu hình đăng ký dịch vụ của phòng theo hợp đồng này.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function dangKyDichVu()
    {
        return $this->hasMany(DangKyDichVu::class, 'maHopDong', 'maHopDong');
    }

    /**
     * Danh sách dịch vụ phòng hiện đang đăng ký sử dụng xuyên suốt các tháng.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function dangKyDichVuHienTai()
    {
        return $this->hasMany(DangKyDichVu::class, 'maHopDong', 'maHopDong')->where('dangSuDung', 1);
    }

    /**
     * Danh sách sử dụng dịch vụ theo kỳ của hợp đồng này.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function suDungDichVu()
    {
        return $this->hasMany(SuDungDichVu::class, 'maHopDong', 'maHopDong');
    }

    /**
     * Danh sách phiếu thu tiền phòng và dịch vụ của hợp đồng này.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function phieuThu()
    {
        return $this->hasMany(PhieuThu::class, 'maHopDong', 'maHopDong');
    }

    /**
     * Danh sách yêu cầu khai báo người ở cùng gắn với hợp đồng này.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function khaiBaoNguoiOCung()
    {
        return $this->hasMany(KhaiBaoNguoiOCung::class, 'maHopDong', 'maHopDong');
    }

    /**
     * Danh sách yêu cầu khai báo người ở cùng đang chờ chủ trọ duyệt.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function khaiBaoChoDuyet()
    {
        return $this->hasMany(KhaiBaoNguoiOCung::class, 'maHopDong', 'maHopDong')
            ->where('trangThaiDuyet', KhaiBaoNguoiOCung::TRANG_THAI_CHO_DUYET);
    }

    /**
     * Kiểm tra hợp đồng có đang trong thời gian hiệu lực (kể cả sắp hết hạn) không.
     *
     * @return bool
     */
    public function dangHieuLuc()
    {
        return in_array($this->trangThaiHD, [self::TRANG_THAI_HIEU_LUC, self::TRANG_THAI_SAP_HET_HAN], true);
    }

    /**
     * Tính tổng số người thực tế đang cư trú trong phòng (dựa theo LichSuCuTru chưa rời đi).
     *
     * @return int
     */
    public function layTongSoNguoiHienTai()
    {
        return $this->cuTruHienTai()->count();
    }

    /**
     * Kiểm tra phòng trong hợp đồng còn chỗ trống không.
     *
     * @return bool
     */
    public function conChoTrong()
    {
        $sucChua = $this->phongTro ? $this->phongTro->soNguoiToiDa : 1;
        return $this->layTongSoNguoiHienTai() < $sucChua;
    }
}
