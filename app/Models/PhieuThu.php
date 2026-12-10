<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PhieuThu extends Model
{
    use HasFactory;

    public const TRANG_THAI_CHUA_THANH_TOAN = 'CHUA_THANH_TOAN';
    public const TRANG_THAI_DA_THANH_TOAN = 'DA_THANH_TOAN';

    /**
     * Bảng cơ sở dữ liệu tương ứng.
     *
     * @var string
     */
    protected $table = 'PhieuThu';

    /**
     * Khóa chính của bảng.
     *
     * @var string
     */
    protected $primaryKey = 'maPhieuThu';

    /**
     * Không sử dụng created_at và updated_at mặc định của Laravel.
     *
     * @var bool
     */
    public $timestamps = false;

    /**
     * Các trường được phép gán giá trị hàng loạt.
     * LƯU Ý: Cột 'tongTienPhaiTra' là cột GENERATED ALWAYS AS (tienPhong + tongTienDichVu) STORED,
     * tuyệt đối KHÔNG đưa vào $fillable.
     *
     * @var array<int, string>
     */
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

    /**
     * Ép kiểu dữ liệu cho các trường.
     *
     * @var array<string, string>
     */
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

    /**
     * Hợp đồng thuê phòng liên quan đến phiếu thu này.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function hopDong()
    {
        return $this->belongsTo(HopDong::class, 'maHopDong', 'maHopDong');
    }

    /**
     * Các khoản phát sinh / dịch vụ ngoài danh mục gắn riêng cho phiếu thu này.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function khoanPhatSinh()
    {
        return $this->hasMany(KhoanPhatSinhPhieuThu::class, 'maPhieuThu', 'maPhieuThu')
            ->orderBy('maKhoan', 'asc');
    }

    /**
     * Lấy danh sách chi tiết sử dụng dịch vụ thuộc đúng hợp đồng và kỳ tháng/năm của phiếu thu.
     *
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function layChiTietDichVu()
    {
        return SuDungDichVu::with('dichVu')
            ->where('maHopDong', $this->maHopDong)
            ->where('thang', $this->thang)
            ->where('nam', $this->nam)
            ->orderBy('maDichVu', 'asc')
            ->get();
    }

    /**
     * Phạm vi lọc theo kỳ tháng/năm.
     *
     * @param \Illuminate\Database\Eloquent\Builder $truyVan
     * @param int $thang
     * @param int $nam
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeTheoKy($truyVan, $thang, $nam)
    {
        return $truyVan->where('thang', (int) $thang)->where('nam', (int) $nam);
    }

    /**
     * Phạm vi lọc các phiếu thu chưa thanh toán.
     *
     * @param \Illuminate\Database\Eloquent\Builder $truyVan
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeChuaThanhToan($truyVan)
    {
        return $truyVan->where('trangThai', self::TRANG_THAI_CHUA_THANH_TOAN);
    }

    /**
     * Phạm vi lọc các phiếu thu đã thanh toán.
     *
     * @param \Illuminate\Database\Eloquent\Builder $truyVan
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeDaThanhToan($truyVan)
    {
        return $truyVan->where('trangThai', self::TRANG_THAI_DA_THANH_TOAN);
    }
}

