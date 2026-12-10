<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SuDungDichVu extends Model
{
    use HasFactory;

    /**
     * Bảng cơ sở dữ liệu tương ứng.
     *
     * @var string
     */
    protected $table = 'SuDungDichVu';

    /**
     * Khóa chính của bảng.
     *
     * @var string
     */
    protected $primaryKey = 'maSuDung';

    /**
     * Không sử dụng created_at và updated_at mặc định của Laravel.
     *
     * @var bool
     */
    public $timestamps = false;

    /**
     * Các trường được phép gán giá trị hàng loạt.
     * LƯU Ý: Cột 'thanhTien' là cột GENERATED ALWAYS AS (ROUND(soLuong * donGiaApDung, 0)) STORED,
     * tuyệt đối KHÔNG đưa vào $fillable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'maHopDong',
        'maDichVu',
        'thang',
        'nam',
        'chiSoCu',
        'chiSoMoi',
        'soLuong',
        'laMienPhi',
        'donGiaApDung',
        'ngayGhiNhan',
        'ghiChu',
    ];

    /**
     * Ép kiểu dữ liệu cho các trường.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'maHopDong' => 'integer',
        'maDichVu' => 'integer',
        'thang' => 'integer',
        'nam' => 'integer',
        'chiSoCu' => 'decimal:2',
        'chiSoMoi' => 'decimal:2',
        'soLuong' => 'decimal:2',
        'laMienPhi' => 'boolean',
        'donGiaApDung' => 'decimal:0',
        'thanhTien' => 'decimal:0',
        'ngayGhiNhan' => 'datetime',
    ];

    /**
     * Hợp đồng sử dụng dịch vụ này.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function hopDong()
    {
        return $this->belongsTo(HopDong::class, 'maHopDong', 'maHopDong');
    }

    /**
     * Danh mục dịch vụ tương ứng.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function dichVu()
    {
        return $this->belongsTo(DichVu::class, 'maDichVu', 'maDichVu');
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
}

