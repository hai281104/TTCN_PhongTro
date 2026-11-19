<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PhongTro extends Model
{
    use HasFactory;

    public const TRANG_THAI_TRONG = 'TRONG';
    public const TRANG_THAI_DANG_THUE = 'DANG_THUE';
    public const TRANG_THAI_SAP_TRA = 'SAP_TRA';
    public const TRANG_THAI_SAP_THUE = 'SAP_THUE';
    public const TRANG_THAI_DANG_SUA_CHUA = 'DANG_SUA_CHUA';

    /**
     * Bảng cơ sở dữ liệu tương ứng.
     *
     * @var string
     */
    protected $table = 'PhongTro';

    /**
     * Khóa chính của bảng.
     *
     * @var string
     */
    protected $primaryKey = 'maPhong';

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
        'soPhong',
        'maLoaiPhong',
        'tang',
        'dienTich',
        'tienCocMacDinh',
        'tienNghi',
        'soNguoiToiDa',
        'donGiaMacDinh',
        'trangThaiPhong',
        'ghiChu',
        'dangHoatDong',
    ];

    /**
     * Ép kiểu dữ liệu cho các trường.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'maLoaiPhong' => 'integer',
        'dienTich' => 'decimal:2',
        'tienCocMacDinh' => 'decimal:0',
        'tienNghi' => 'array',
        'soNguoiToiDa' => 'integer',
        'donGiaMacDinh' => 'decimal:0',
        'dangHoatDong' => 'boolean',
    ];

    /**
     * Danh mục tiện nghi nội thất hệ thống hỗ trợ.
     *
     * @return array<string, array<string, string>>
     */
    public static function layDanhSachTienNghiHeThong()
    {
        return [
            'dieu_hoa' => ['ten' => 'Điều hòa', 'bieuTuong' => ''],
            'nong_lanh' => ['ten' => 'Bình nóng lạnh', 'bieuTuong' => ''],
            'tu_lanh' => ['ten' => 'Tủ lạnh', 'bieuTuong' => ''],
            'giuong_nem' => ['ten' => 'Giường nệm', 'bieuTuong' => ''],
            'tu_quan_ao' => ['ten' => 'Tủ quần áo', 'bieuTuong' => ''],
            'ke_bep' => ['ten' => 'Kệ bếp', 'bieuTuong' => ''],
            'gac_lung' => ['ten' => 'Gác lửng', 'bieuTuong' => ''],
            'ban_cong' => ['ten' => 'Ban công', 'bieuTuong' => ''],
            'may_giat' => ['ten' => 'Máy giặt', 'bieuTuong' => ''],
            'khoa_van_tay' => ['ten' => 'Khóa vân tay', 'bieuTuong' => ''],
        ];
    }

    /**
     * Lấy tên hiển thị của tiện nghi từ mã key.
     *
     * @param string $key
     * @return string
     */
    public static function layTenTienNghi($key)
    {
        $danhSach = self::layDanhSachTienNghiHeThong();
        if (isset($danhSach[$key])) {
            return $danhSach[$key]['ten'];
        }
        if ($key === 'binh_nong_lanh') {
            return 'Bình nóng lạnh';
        }
        if ($key === 'ban_ghe') {
            return 'Bàn ghế làm việc';
        }
        return ucfirst(str_replace('_', ' ', $key));
    }

    /**
     * Thể loại của phòng trọ.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function loaiPhong()
    {
        return $this->belongsTo(LoaiPhong::class, 'maLoaiPhong', 'maLoaiPhong');
    }

    /**
     * Danh sách hợp đồng thuê của phòng trọ.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function hopDong()
    {
        return $this->hasMany(HopDong::class, 'maPhong', 'maPhong');
    }

    /**
     * Hợp đồng đang có hiệu lực hoặc sắp hết hạn hiện tại của phòng trọ.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function hopDongHieuLuc()
    {
        return $this->hasOne(HopDong::class, 'maPhong', 'maPhong')
            ->whereIn('trangThaiHD', [HopDong::TRANG_THAI_HIEU_LUC, HopDong::TRANG_THAI_SAP_HET_HAN]);
    }

    /**
     * Hợp đồng đang chờ hiệu lực kế tiếp của phòng trọ (ký nối tiếp phòng sắp trả).
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function hopDongChoHieuLuc()
    {
        return $this->hasOne(HopDong::class, 'maPhong', 'maPhong')
            ->where('trangThaiHD', HopDong::TRANG_THAI_CHO_HIEU_LUC);
    }

    /**
     * Toàn bộ lịch sử cư trú tại phòng trọ thông qua các hợp đồng.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasManyThrough
     */
    public function lichSuCuTru()
    {
        return $this->hasManyThrough(
            LichSuCuTru::class,
            HopDong::class,
            'maPhong',
            'maHopDong',
            'maPhong',
            'maHopDong'
        );
    }

    /**
     * Lịch sử sử dụng dịch vụ của phòng thông qua các hợp đồng.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasManyThrough
     */
    public function suDungDichVu()
    {
        return $this->hasManyThrough(
            SuDungDichVu::class,
            HopDong::class,
            'maPhong',
            'maHopDong',
            'maPhong',
            'maHopDong'
        );
    }

    /**
     * Phạm vi truy vấn: các phòng sẵn sàng lập hợp đồng (Trống hoặc Sắp trả và chưa có hợp đồng chờ hiệu lực).
     *
     * @param \Illuminate\Database\Eloquent\Builder $truyVan
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeSanSangLapHopDong($truyVan)
    {
        return $truyVan->where('dangHoatDong', 1)
            ->whereIn('trangThaiPhong', [self::TRANG_THAI_TRONG, self::TRANG_THAI_SAP_TRA])
            ->whereDoesntHave('hopDongChoHieuLuc');
    }
}
