<?php

namespace Tests\Feature;

use App\Models\DichVu;
use App\Models\HopDong;
use App\Models\KhachThue;
use App\Models\LichSuCuTru;
use App\Models\NguoiDung;
use App\Models\PhieuThu;
use App\Models\PhongTro;
use App\Models\SuDungDichVu;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class CoSoDuLieuGiaiDoan1Test extends TestCase
{
    use DatabaseTransactions;

    protected function layTaiKhoanChuTro()
    {
        return NguoiDung::firstOrCreate(
            ['email' => 'chutro@example.com'],
            [
                'matKhau' => bcrypt('123456'),
                'vaiTro' => 'CHU_TRO',
                'dangHoatDong' => 1,
            ]
        );
    }

    protected function taoPhongMau($soNguoiToiDa = 2)
    {
        return PhongTro::create([
            'soPhong' => 'P_GD1_' . substr(uniqid(), -6),
            'soNguoiToiDa' => $soNguoiToiDa,
            'donGiaMacDinh' => 3000000,
            'trangThaiPhong' => PhongTro::TRANG_THAI_TRONG,
            'dangHoatDong' => 1,
        ]);
    }

    public function test_khach_thue_cho_phep_nhieu_ban_ghi_null_cccd_va_sdt_nhung_chan_trung_cccd()
    {
        $k1 = KhachThue::create([
            'hoTen' => 'Khách Null 1',
            'ngaySinh' => '2001-01-01',
            'gioiTinh' => 'NAM',
            'soCCCD' => null,
            'soDienThoai' => null,
            'dangHoatDong' => 1,
        ]);
        $k2 = KhachThue::create([
            'hoTen' => 'Khách Null 2',
            'ngaySinh' => '2002-02-02',
            'gioiTinh' => 'NU',
            'soCCCD' => null,
            'soDienThoai' => null,
            'dangHoatDong' => 1,
        ]);

        $this->assertNotNull($k1->maKhach);
        $this->assertNotNull($k2->maKhach);

        $cccd = '079' . rand(100000000, 999999999);
        KhachThue::create([
            'hoTen' => 'Khách Có CCCD 1',
            'ngaySinh' => '1999-03-03',
            'gioiTinh' => 'NAM',
            'soCCCD' => $cccd,
            'soDienThoai' => '0901112223',
            'dangHoatDong' => 1,
        ]);

        $this->expectException(QueryException::class);
        KhachThue::create([
            'hoTen' => 'Khách Trùng CCCD',
            'ngaySinh' => '1999-04-04',
            'gioiTinh' => 'NU',
            'soCCCD' => $cccd,
            'soDienThoai' => '0904445556',
            'dangHoatDong' => 1,
        ]);
    }

    public function test_trigger_chan_lap_hop_dong_khi_dai_dien_thieu_sdt_hoac_cccd()
    {
        $phong = $this->taoPhongMau(2);
        $khachThieuCCCD = KhachThue::create([
            'hoTen' => 'Khách Thiếu CCCD',
            'ngaySinh' => '2000-05-05',
            'gioiTinh' => 'NU',
            'soCCCD' => null,
            'soDienThoai' => '0909888777',
            'dangHoatDong' => 1,
        ]);

        $this->expectException(QueryException::class);
        HopDong::create([
            'maPhong' => $phong->maPhong,
            'maKhach' => $khachThieuCCCD->maKhach,
            'soLuongNguoi' => 0,
            'ngayBatDau' => '2026-11-01',
            'giaThueChot' => 3000000,
            'tienDatCoc' => 3000000,
            'trangThaiHD' => HopDong::TRANG_THAI_HIEU_LUC,
        ]);
    }

    public function test_chong_chong_cheo_hop_dong_phong_sap_tra_va_chuyen_trang_thai_sap_thue_khi_thanh_ly()
    {
        $chuTro = $this->layTaiKhoanChuTro();
        $phong = $this->taoPhongMau(2);

        $khachCu = KhachThue::create([
            'hoTen' => 'Khách Sắp Trả',
            'ngaySinh' => '1998-06-06',
            'gioiTinh' => 'NAM',
            'soCCCD' => '079' . rand(100000000, 999999999),
            'soDienThoai' => '0901222333',
            'dangHoatDong' => 1,
        ]);
        $khachMoi = KhachThue::create([
            'hoTen' => 'Khách Đặt Nối Tiếp',
            'ngaySinh' => '1999-07-07',
            'gioiTinh' => 'NU',
            'soCCCD' => '079' . rand(100000000, 999999999),
            'soDienThoai' => '0904555666',
            'dangHoatDong' => 1,
        ]);

        $hdCu = HopDong::create([
            'maPhong' => $phong->maPhong,
            'maKhach' => $khachCu->maKhach,
            'soLuongNguoi' => 0,
            'ngayBatDau' => '2026-10-01',
            'ngayKetThuc' => '2026-11-30',
            'giaThueChot' => 3000000,
            'tienDatCoc' => 3000000,
            'trangThaiHD' => HopDong::TRANG_THAI_SAP_HET_HAN,
        ]);
        $this->assertEquals(PhongTro::TRANG_THAI_SAP_TRA, $phong->fresh()->trangThaiPhong);

        // Chặn ký nối tiếp nếu ngayBatDau <= ngayKetThucCu
        $phanHoiSai = $this->actingAs($chuTro)->post('/hop-dong', [
            'maPhong' => $phong->maPhong,
            'maKhach' => $khachMoi->maKhach,
            'ngayBatDau' => '2026-11-30',
            'giaThueChot' => 3000000,
            'tienDatCoc' => 3000000,
        ]);
        $phanHoiSai->assertSessionHasErrors(['ngayBatDau']);

        // Trigger CSDL cũng phải chặn nếu tạo trực tiếp với ngày chồng chéo
        try {
            HopDong::create([
                'maPhong' => $phong->maPhong,
                'maKhach' => $khachMoi->maKhach,
                'soLuongNguoi' => 0,
                'ngayBatDau' => '2026-11-29',
                'giaThueChot' => 3000000,
                'tienDatCoc' => 3000000,
                'trangThaiHD' => HopDong::TRANG_THAI_CHO_HIEU_LUC,
            ]);
            $this->fail('Trigger đáng lẽ phải chặn hợp đồng chờ hiệu lực có ngày bắt đầu chồng chéo.');
        } catch (QueryException $e) {
            $this->assertStringContainsString('chồng chéo', $e->getMessage());
        }

        // Ký nối tiếp hợp lệ khi ngayBatDau > ngayKetThucCu
        $phanHoiDung = $this->actingAs($chuTro)->post('/hop-dong', [
            'maPhong' => $phong->maPhong,
            'maKhach' => $khachMoi->maKhach,
            'ngayBatDau' => '2026-12-01',
            'giaThueChot' => 3100000,
            'tienDatCoc' => 3100000,
        ]);
        $phanHoiDung->assertSessionHasNoErrors();

        $this->assertDatabaseHas('HopDong', [
            'maPhong' => $phong->maPhong,
            'maKhach' => $khachMoi->maKhach,
            'trangThaiHD' => HopDong::TRANG_THAI_CHO_HIEU_LUC,
        ]);

        // Thanh lý hợp đồng cũ -> vì có HĐ chờ hiệu lực nên phòng chuyển SAP_THUE (không về TRONG)
        $hdCu->update(['trangThaiHD' => HopDong::TRANG_THAI_DA_THANH_LY]);
        $this->assertEquals(PhongTro::TRANG_THAI_SAP_THUE, $phong->fresh()->trangThaiPhong);
    }

    public function test_lich_su_cu_tru_dong_bo_so_nguoi_chan_o_hai_noi_va_cho_phep_vao_lai_sau_khi_roi_di()
    {
        $phong1 = $this->taoPhongMau(2);
        $phong2 = $this->taoPhongMau(2);

        $daiDien1 = KhachThue::create([
            'hoTen' => 'Đại Diện P1',
            'ngaySinh' => '1997-01-01',
            'gioiTinh' => 'NAM',
            'soCCCD' => '079' . rand(100000000, 999999999),
            'soDienThoai' => '0901000111',
            'dangHoatDong' => 1,
        ]);
        $daiDien2 = KhachThue::create([
            'hoTen' => 'Đại Diện P2',
            'ngaySinh' => '1997-02-02',
            'gioiTinh' => 'NAM',
            'soCCCD' => '079' . rand(100000000, 999999999),
            'soDienThoai' => '0901000222',
            'dangHoatDong' => 1,
        ]);
        $khachChuyenPhong = KhachThue::create([
            'hoTen' => 'Khách Chuyển Phòng',
            'ngaySinh' => '2001-08-08',
            'gioiTinh' => 'NU',
            'soCCCD' => '079' . rand(100000000, 999999999),
            'soDienThoai' => '0901000333',
            'dangHoatDong' => 1,
        ]);

        $hd1 = HopDong::create([
            'maPhong' => $phong1->maPhong,
            'maKhach' => $daiDien1->maKhach,
            'soLuongNguoi' => 0,
            'ngayBatDau' => '2026-09-01',
            'giaThueChot' => 3000000,
            'tienDatCoc' => 3000000,
            'trangThaiHD' => HopDong::TRANG_THAI_HIEU_LUC,
        ]);
        $hd2 = HopDong::create([
            'maPhong' => $phong2->maPhong,
            'maKhach' => $daiDien2->maKhach,
            'soLuongNguoi' => 0,
            'ngayBatDau' => '2026-09-01',
            'giaThueChot' => 3000000,
            'tienDatCoc' => 3000000,
            'trangThaiHD' => HopDong::TRANG_THAI_HIEU_LUC,
        ]);

        LichSuCuTru::create([
            'maHopDong' => $hd1->maHopDong,
            'maKhach' => $daiDien1->maKhach,
            'ngayVaoO' => '2026-09-01',
            'ngayRoiDi' => null,
            'quanHeVoiNguoiKy' => 'Người đại diện',
        ]);
        $cuTru1 = LichSuCuTru::create([
            'maHopDong' => $hd1->maHopDong,
            'maKhach' => $khachChuyenPhong->maKhach,
            'ngayVaoO' => '2026-09-05',
            'ngayRoiDi' => null,
            'quanHeVoiNguoiKy' => 'Bạn cùng phòng',
        ]);

        $this->assertEquals(2, $hd1->fresh()->soLuongNguoi);

        // Khách đang ở HĐ 1 -> unique key uq_mot_khach_dang_o chặn thêm vào HĐ 2
        try {
            LichSuCuTru::create([
                'maHopDong' => $hd2->maHopDong,
                'maKhach' => $khachChuyenPhong->maKhach,
                'ngayVaoO' => '2026-10-01',
                'ngayRoiDi' => null,
                'quanHeVoiNguoiKy' => 'Bạn cùng phòng',
            ]);
            $this->fail('Không được phép để 1 khách đang ở 2 phòng cùng lúc.');
        } catch (QueryException $e) {
            $this->assertStringContainsString('uq_mot_khach_dang_o', $e->getMessage());
        }

        // Báo rời đi ở HĐ 1 -> soLuongNguoi tự giảm về 1, và khách có thể vào ở HĐ 2
        $cuTru1->update(['ngayRoiDi' => '2026-09-30']);
        $this->assertEquals(1, $hd1->fresh()->soLuongNguoi);

        $cuTru2 = LichSuCuTru::create([
            'maHopDong' => $hd2->maHopDong,
            'maKhach' => $khachChuyenPhong->maKhach,
            'ngayVaoO' => '2026-10-01',
            'ngayRoiDi' => null,
            'quanHeVoiNguoiKy' => 'Em họ',
        ]);
        $this->assertNotNull($cuTru2->maCuTru);
        $this->assertEquals(1, $hd2->fresh()->soLuongNguoi);

        // Xác nhận còn đủ lịch sử cả 2 đợt
        $this->assertEquals(2, $khachChuyenPhong->lichSuCuTru()->count());
    }

    public function test_trigger_chan_cu_tru_dang_o_khi_khach_thieu_sdt_hoac_cccd()
    {
        $phong = $this->taoPhongMau(3);

        $daiDien = KhachThue::create([
            'hoTen' => 'Đại Diện Hợp Lệ Trigger',
            'ngaySinh' => '1997-04-04',
            'gioiTinh' => 'NAM',
            'soCCCD' => '079' . rand(100000000, 999999999),
            'soDienThoai' => '0901999888',
            'dangHoatDong' => 1,
        ]);

        $hd = HopDong::create([
            'maPhong' => $phong->maPhong,
            'maKhach' => $daiDien->maKhach,
            'soLuongNguoi' => 0,
            'ngayBatDau' => '2026-09-01',
            'giaThueChot' => 3000000,
            'tienDatCoc' => 3000000,
            'trangThaiHD' => HopDong::TRANG_THAI_HIEU_LUC,
        ]);

        $khachThieuCCCD = KhachThue::create([
            'hoTen' => 'Khách Thiếu CCCD Trigger',
            'ngaySinh' => '2002-05-05',
            'gioiTinh' => 'NU',
            'soCCCD' => null,
            'soDienThoai' => '0908777666',
            'dangHoatDong' => 1,
        ]);

        // Bản ghi lịch sử cũ đã rời đi vẫn được phép ghi
        $cuTruCu = LichSuCuTru::create([
            'maHopDong' => $hd->maHopDong,
            'maKhach' => $khachThieuCCCD->maKhach,
            'ngayVaoO' => '2026-09-02',
            'ngayRoiDi' => '2026-09-10',
            'quanHeVoiNguoiKy' => 'Ở ghép cũ',
        ]);
        $this->assertNotNull($cuTruCu->maCuTru);

        // Bản ghi đang ở (ngayRoiDi NULL) phải bị trigger trg_cutru_truoc_them chặn
        try {
            LichSuCuTru::create([
                'maHopDong' => $hd->maHopDong,
                'maKhach' => $khachThieuCCCD->maKhach,
                'ngayVaoO' => '2026-10-01',
                'ngayRoiDi' => null,
                'quanHeVoiNguoiKy' => 'Bạn cùng phòng',
            ]);
            $this->fail('Trigger trg_cutru_truoc_them đáng lẽ phải chặn khách thiếu CCCD vào ở.');
        } catch (QueryException $e) {
            $this->assertStringContainsString('CCCD', $e->getMessage());
        }
    }

    public function test_dich_vu_su_dung_va_phieu_thu_tu_dong_tinh_tien_va_khoa_khi_da_thanh_toan()
    {
        $phong = $this->taoPhongMau(2);
        $khach = KhachThue::create([
            'hoTen' => 'Khách Dịch Vụ',
            'ngaySinh' => '1995-09-09',
            'gioiTinh' => 'NAM',
            'soCCCD' => '079' . rand(100000000, 999999999),
            'soDienThoai' => '0909333444',
            'dangHoatDong' => 1,
        ]);

        $hopDong = HopDong::create([
            'maPhong' => $phong->maPhong,
            'maKhach' => $khach->maKhach,
            'soLuongNguoi' => 0,
            'ngayBatDau' => '2026-10-01',
            'giaThueChot' => 3000000,
            'tienDatCoc' => 3000000,
            'trangThaiHD' => HopDong::TRANG_THAI_HIEU_LUC,
        ]);

        $dvDien = DichVu::where('loaiTinhPhi', DichVu::LOAI_THEO_CHI_SO)->firstOrFail();
        $dvCoDinh = DichVu::where('loaiTinhPhi', DichVu::LOAI_CO_DINH)->firstOrFail();

        // Chỉ số mới < chỉ số cũ phải bị chặn
        try {
            SuDungDichVu::create([
                'maHopDong' => $hopDong->maHopDong,
                'maDichVu' => $dvDien->maDichVu,
                'thang' => 11,
                'nam' => 2026,
                'chiSoCu' => 200,
                'chiSoMoi' => 180,
                'soLuong' => 0,
                'donGiaApDung' => $dvDien->donGia,
            ]);
            $this->fail('Trigger phải chặn khi chỉ số mới nhỏ hơn chỉ số cũ.');
        } catch (QueryException $e) {
            $this->assertStringContainsString('Chỉ số mới', $e->getMessage());
        }

        // Tạo phiếu thu trước với tổng dịch vụ = 0
        $phieuThu = PhieuThu::create([
            'maHopDong' => $hopDong->maHopDong,
            'thang' => 11,
            'nam' => 2026,
            'tienPhong' => 3000000,
            'tongTienDichVu' => 0,
            'trangThai' => PhieuThu::TRANG_THAI_CHUA_THANH_TOAN,
        ]);

        // Thêm sử dụng điện: truyền soLuong = 0 -> trigger tự tính = 150 - 100 = 50
        $sdDien = SuDungDichVu::create([
            'maHopDong' => $hopDong->maHopDong,
            'maDichVu' => $dvDien->maDichVu,
            'thang' => 11,
            'nam' => 2026,
            'chiSoCu' => 100,
            'chiSoMoi' => 150,
            'soLuong' => 0,
            'donGiaApDung' => 3500,
        ]);

        $sdDien->refresh();
        $this->assertEquals(50, (float) $sdDien->soLuong);
        $this->assertEquals(175000, (int) $sdDien->thanhTien);

        // Kiểm tra trigger tự đồng bộ PhieuThu.tongTienDichVu và tongTienPhaiTra
        $phieuThu->refresh();
        $this->assertEquals(175000, (int) $phieuThu->tongTienDichVu);
        $this->assertEquals(3175000, (int) $phieuThu->tongTienPhaiTra);

        // Thêm thêm dịch vụ cố định -> PhieuThu cập nhật tiếp
        SuDungDichVu::create([
            'maHopDong' => $hopDong->maHopDong,
            'maDichVu' => $dvCoDinh->maDichVu,
            'thang' => 11,
            'nam' => 2026,
            'soLuong' => 1,
            'donGiaApDung' => 100000,
        ]);
        $phieuThu->refresh();
        $this->assertEquals(275000, (int) $phieuThu->tongTienDichVu);
        $this->assertEquals(3275000, (int) $phieuThu->tongTienPhaiTra);

        // Thanh toán phiếu thu -> tự điền ngayThanhToan và khóa sửa SuDungDichVu
        $phieuThu->update(['trangThai' => PhieuThu::TRANG_THAI_DA_THANH_TOAN]);
        $this->assertNotNull($phieuThu->fresh()->ngayThanhToan);

        $this->expectException(QueryException::class);
        $sdDien->update(['chiSoMoi' => 160]);
    }
}

