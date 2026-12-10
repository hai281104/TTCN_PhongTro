<?php

namespace App\Models;

use App\Support\LuuTruAnhHoSo;
use Carbon\Carbon;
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
        'anhCCCDMatTruoc',
        'anhCCCDMatSau',
        'anhChanDung',
        'choPhepTuKhaiBao',
        'lyDoKhoaKhaiBao',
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
        'choPhepTuKhaiBao' => 'boolean',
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
     * Các bản ghi mối quan hệ hướng về khách thuê này (khachNguon có quan hệ loaiQuanHe với $this).
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function moiQuanHeDen()
    {
        return $this->hasMany(MoiQuanHeKhach::class, 'maKhachDich', 'maKhach');
    }

    /**
     * Các bản ghi mối quan hệ xuất phát từ khách thuê này.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function moiQuanHeDi()
    {
        return $this->hasMany(MoiQuanHeKhach::class, 'maKhachNguon', 'maKhach');
    }

    /**
     * Các yêu cầu khai báo người ở cùng do khách thuê này gửi lên.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function khaiBaoDaGui()
    {
        return $this->hasMany(KhaiBaoNguoiOCung::class, 'maKhachGui', 'maKhach');
    }

    /**
     * Lấy danh sách mối quan hệ đã chuẩn hóa với các khách thuê đang hoạt động khác.
     *
     * @return \Illuminate\Support\Collection<int, array<string, mixed>>
     */
    public function layDanhSachMoiQuanHe()
    {
        $banDo = [];

        $cacDongDen = $this->moiQuanHeDen()
            ->with(['khachNguon.hopDongHieuLuc.phongTro', 'khachNguon.cuTruHienTai.hopDong.phongTro'])
            ->get();

        foreach ($cacDongDen as $dong) {
            $lienKet = $dong->khachNguon;
            if (!$lienKet || !$lienKet->dangHoatDong) {
                continue;
            }
            $banDo[$lienKet->maKhach] = [
                'khachThue' => $lienKet,
                'loaiQuanHe' => $dong->loaiQuanHe,
                'ghiChu' => $dong->ghiChu,
            ];
        }

        // Bổ sung chiều ngược nếu dữ liệu cũ chỉ được chèn một chiều trực tiếp trong SQL
        $cacDongDi = $this->moiQuanHeDi()
            ->with(['khachDich.hopDongHieuLuc.phongTro', 'khachDich.cuTruHienTai.hopDong.phongTro'])
            ->get();

        foreach ($cacDongDi as $dong) {
            $lienKet = $dong->khachDich;
            if (!$lienKet || !$lienKet->dangHoatDong || isset($banDo[$lienKet->maKhach])) {
                continue;
            }
            $banDo[$lienKet->maKhach] = [
                'khachThue' => $lienKet,
                'loaiQuanHe' => MoiQuanHeKhach::suyRaQuanHeNguoc($dong->loaiQuanHe, $lienKet->gioiTinh),
                'ghiChu' => $dong->ghiChu,
            ];
        }

        return collect(array_values($banDo))->sortBy(function ($muc) {
            return mb_strtolower((string) $muc['khachThue']->hoTen, 'UTF-8');
        })->values();
    }

    /**
     * Kiểm tra khách thuê có đủ cả SĐT và CCCD hay không.
     *
     * @return bool
     */
    public function coDuThongTinDinhDanh()
    {
        return trim((string) $this->soDienThoai) !== '' && trim((string) $this->soCCCD) !== '';
    }

    /**
     * Người ở cùng không còn bắt buộc CCCD/SĐT (hỗ trợ trẻ nhỏ chưa có giấy tờ định danh).
     *
     * @return bool
     */
    public function coDuThongTinCuTru()
    {
        return true;
    }

    /**
     * Kiểm tra khách thuê đã có đầy đủ SĐT và CCCD để đứng tên ký hợp đồng chưa.
     *
     * @return bool
     */
    public function coDuThongTinKyHopDong()
    {
        return $this->coDuThongTinDinhDanh();
    }

    /**
     * Kiểm tra khách có phải trẻ em dưới 14 tuổi (độ tuổi thường chưa có CCCD).
     *
     * @return bool
     */
    public function laTreNho()
    {
        if (!$this->ngaySinh) {
            return false;
        }

        return Carbon::parse($this->ngaySinh)->age < 14;
    }

    /**
     * Kiểm tra hồ sơ đã đính kèm ít nhất một mặt ảnh CCCD hay chưa.
     *
     * @return bool
     */
    public function coAnhCCCD()
    {
        return !empty($this->anhCCCDMatTruoc) || !empty($this->anhCCCDMatSau);
    }

    /**
     * Lấy URL đã xác thực để hiển thị ảnh hồ sơ khách (kèm tham số chống cache khi thay ảnh mới).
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

        return route('tep-ho-so.khach-thue', [
            'maKhach' => $this->maKhach,
            'loaiAnh' => $loaiAnh,
            'v' => substr(md5((string) $this->{$cot}), 0, 8),
        ]);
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
