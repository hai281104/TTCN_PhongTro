<?php

namespace App\Models;

use App\Support\LuuTruAnhHoSo;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KhachThue extends Model
{
    use HasFactory;

    protected $table = 'KhachThue';

    protected $primaryKey = 'maKhach';

    public $timestamps = false;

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

    protected $casts = [
        'ngaySinh' => 'date',
        'ngayCapCCCD' => 'date',
        'daDangKyTamTru' => 'boolean',
        'choPhepTuKhaiBao' => 'boolean',
        'dangHoatDong' => 'boolean',
    ];

    public function nguoiDung()
    {
        return $this->belongsTo(NguoiDung::class, 'maNguoiDung', 'maNguoiDung');
    }

    public function hopDong()
    {
        return $this->hasMany(HopDong::class, 'maKhach', 'maKhach');
    }

    public function hopDongHieuLuc()
    {
        return $this->hasOne(HopDong::class, 'maKhach', 'maKhach')
            ->whereIn('trangThaiHD', [HopDong::TRANG_THAI_HIEU_LUC, HopDong::TRANG_THAI_SAP_HET_HAN]);
    }

    public function lichSuCuTru()
    {
        return $this->hasMany(LichSuCuTru::class, 'maKhach', 'maKhach');
    }

    public function cuTruHienTai()
    {
        return $this->hasOne(LichSuCuTru::class, 'maKhach', 'maKhach')->whereNull('ngayRoiDi');
    }

    public function moiQuanHeDen()
    {
        return $this->hasMany(MoiQuanHeKhach::class, 'maKhachDich', 'maKhach');
    }

    public function moiQuanHeDi()
    {
        return $this->hasMany(MoiQuanHeKhach::class, 'maKhachNguon', 'maKhach');
    }

    public function khaiBaoDaGui()
    {
        return $this->hasMany(KhaiBaoNguoiOCung::class, 'maKhachGui', 'maKhach');
    }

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

        // Bổ sung chiều ngược phòng trường hợp dữ liệu cũ chỉ insert 1 chiều trong SQL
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

    public function coDuThongTinDinhDanh()
    {
        return trim((string) $this->soDienThoai) !== '' && trim((string) $this->soCCCD) !== '';
    }

    // Người ở cùng không bắt buộc CCCD/SĐT (hỗ trợ trẻ nhỏ chưa có giấy tờ)
    public function coDuThongTinCuTru()
    {
        return true;
    }

    public function coDuThongTinKyHopDong()
    {
        return $this->coDuThongTinDinhDanh();
    }

    // Dưới 14 tuổi thường chưa có CCCD
    public function laTreNho()
    {
        if (!$this->ngaySinh) {
            return false;
        }

        return Carbon::parse($this->ngaySinh)->age < 14;
    }

    public function coAnhCCCD()
    {
        return !empty($this->anhCCCDMatTruoc) || !empty($this->anhCCCDMatSau);
    }

    // Trả về route bảo vệ kèm hash ngắn để tránh cache trình duyệt khi đổi ảnh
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

    public function scopeChuaDangO($truyVan)
    {
        return $truyVan->where('dangHoatDong', 1)
            ->whereDoesntHave('cuTruHienTai');
    }

    // Alias giữ tương thích cũ
    public function scopeChuaOPhongNao($truyVan)
    {
        return $this->scopeChuaDangO($truyVan);
    }

    public function dangOPhong()
    {
        return $this->cuTruHienTai()->exists()
            || $this->hopDongHieuLuc()->exists();
    }

    // Ưu tiên bản ghi đang cư trú; fallback sang hợp đồng hiệu lực nếu khách đứng tên thuê hộ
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
