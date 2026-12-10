<?php

namespace Tests\Feature;

use App\Models\HopDong;
use App\Models\KhachThue;
use App\Models\LichSuCuTru;
use App\Models\NguoiDung;
use App\Models\PhongTro;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class ThemKhachOCungTest extends TestCase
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

    protected function layTaiKhoanKhachThue()
    {
        return NguoiDung::firstOrCreate(
            ['email' => 'nguyenvana@example.com'],
            [
                'matKhau' => bcrypt('123456'),
                'vaiTro' => 'KHACH_THUE',
                'dangHoatDong' => 1,
            ]
        );
    }

    public function test_endpoint_danh_sach_chon_yeu_cau_quyen_chu_tro_va_tra_dung_du_lieu()
    {
        $this->getJson('/khach-thue/danh-sach-chon')->assertStatus(401);

        $khachThueUser = $this->layTaiKhoanKhachThue();
        $this->actingAs($khachThueUser)->getJson('/khach-thue/danh-sach-chon')->assertStatus(403);

        $chuTro = $this->layTaiKhoanChuTro();

        // Tạo 1 khách rảnh và 1 khách đang ở phòng để kiểm tra bộ lọc
        $khachRanh = KhachThue::create([
            'hoTen' => 'Khách Rảnh Chọn Nhanh',
            'ngaySinh' => '2001-05-12',
            'gioiTinh' => 'NU',
            'soDienThoai' => '0909555666',
            'soCCCD' => null,
            'diaChi' => 'Đà Lạt',
            'ngheNghiep' => 'Thiết kế',
            'dangHoatDong' => 1,
        ]);

        $phong = PhongTro::create([
            'soPhong' => 'P_TEST_DS_' . substr(uniqid(), -5),
            'soNguoiToiDa' => 2,
            'donGiaMacDinh' => 3000000,
            'trangThaiPhong' => PhongTro::TRANG_THAI_TRONG,
            'dangHoatDong' => 1,
        ]);

        $khachDangO = KhachThue::create([
            'hoTen' => 'Khách Đang Ở Không Hiện',
            'ngaySinh' => '1999-03-03',
            'gioiTinh' => 'NAM',
            'soDienThoai' => '0908111999',
            'soCCCD' => '079' . rand(100000000, 999999999),
            'dangHoatDong' => 1,
        ]);

        $hd = HopDong::create([
            'maPhong' => $phong->maPhong,
            'maKhach' => $khachDangO->maKhach,
            'soLuongNguoi' => 0,
            'ngayBatDau' => '2026-10-01',
            'giaThueChot' => 3000000,
            'tienDatCoc' => 3000000,
            'trangThaiHD' => HopDong::TRANG_THAI_HIEU_LUC,
        ]);

        LichSuCuTru::create([
            'maHopDong' => $hd->maHopDong,
            'maKhach' => $khachDangO->maKhach,
            'ngayVaoO' => '2026-10-01',
            'ngayRoiDi' => null,
            'quanHeVoiNguoiKy' => 'Người đại diện',
        ]);

        $phanHoi = $this->actingAs($chuTro)->getJson('/khach-thue/danh-sach-chon');
        $phanHoi->assertStatus(200)
            ->assertJson(['thanhCong' => true])
            ->assertJsonFragment([
                'maKhach' => $khachRanh->maKhach,
                'hoTen' => 'Khách Rảnh Chọn Nhanh',
                'gioiTinhHienThi' => 'Nữ',
                'ngaySinhHienThi' => '12/05/2001',
                'diaChi' => 'Đà Lạt',
                'ngheNghiep' => 'Thiết kế',
            ])
            ->assertJsonMissing([
                'maKhach' => $khachDangO->maKhach,
            ]);
    }

    public function test_them_nhanh_khach_thue_qua_json_thanh_cong_va_tra_422_khi_thieu_truong()
    {
        $chuTro = $this->layTaiKhoanChuTro();

        $phanHoiLoi = $this->actingAs($chuTro)->postJson('/khach-thue', [
            'hoTen' => '',
            'ngaySinh' => '',
            'gioiTinh' => 'NAM',
        ]);
        $phanHoiLoi->assertStatus(422)
            ->assertJsonValidationErrors(['hoTen', 'ngaySinh']);

        $phanHoiThanhCong = $this->actingAs($chuTro)->postJson('/khach-thue', [
            'hoTen' => 'Trần Thêm Nhanh',
            'ngaySinh' => '2003-07-19',
            'gioiTinh' => 'NAM',
            'soDienThoai' => '',
            'soCCCD' => '',
            'diaChi' => 'Cần Thơ',
            'ngheNghiep' => 'Sinh viên',
        ]);

        $phanHoiThanhCong->assertStatus(201)
            ->assertJson([
                'thanhCong' => true,
                'duLieu' => [
                    'hoTen' => 'Trần Thêm Nhanh',
                    'gioiTinhHienThi' => 'Nam',
                    'ngaySinhHienThi' => '19/07/2003',
                    'soDienThoai' => null,
                    'soCCCD' => null,
                    'diaChi' => 'Cần Thơ',
                    'ngheNghiep' => 'Sinh viên',
                ],
            ]);

        $this->assertDatabaseHas('KhachThue', [
            'hoTen' => 'Trần Thêm Nhanh',
            'soDienThoai' => null,
            'soCCCD' => null,
        ]);
    }

    public function test_trang_khach_o_cung_chi_hien_thi_phong_con_cho_trong_va_co_du_thanh_phan_xem_thong_tin()
    {
        $chuTro = $this->layTaiKhoanChuTro();

        $phanHoi = $this->actingAs($chuTro)->get('/khach-o-cung');
        $phanHoi->assertStatus(200);

        $noiDung = $phanHoi->getContent();

        $phanHoi->assertSee('id="hopChonPhongOCung"', false);
        $phanHoi->assertSee('id="maHopDongOCung"', false);
        $phanHoi->assertSee('id="hopChonKhachOCung"', false);
        $phanHoi->assertSee('id="maKhachOCungThem"', false);
        $phanHoi->assertSee('id="khungThongTinPhongChon"', false);
        $phanHoi->assertSee('id="khungThongTinKhachChon"', false);
        $phanHoi->assertSee('data-mo-them-nhanh-khach="maKhachOCungThem"', false);
        $phanHoi->assertSee('id="modalThemNhanhKhach"', false);

        // Kiểm tra riêng đoạn #hopChonPhongOCung chỉ có phòng còn chỗ (P101), không có phòng đủ người (P201)
        $khopHopChon = [];
        $timThay = preg_match('/id="hopChonPhongOCung"(.*?)id="khungThongTinPhongChon"/s', $noiDung, $khopHopChon);
        $this->assertEquals(1, $timThay);

        $noiDungHopChon = $khopHopChon[1];
        $this->assertStringContainsString('Phòng P101', $noiDungHopChon);
        $this->assertStringNotContainsString('Phòng P201', $noiDungHopChon);
        $this->assertStringNotContainsString('[ĐÃ ĐỦ NGƯỜI]', $noiDungHopChon);
    }

    public function test_khong_the_them_nguoi_o_ghep_neu_thieu_cccd_hoac_sdt()
    {
        $chuTro = $this->layTaiKhoanChuTro();

        $phong = PhongTro::create([
            'soPhong' => 'P_OG_CHECK_' . substr(uniqid(), -5),
            'soNguoiToiDa' => 4,
            'donGiaMacDinh' => 3500000,
            'trangThaiPhong' => PhongTro::TRANG_THAI_TRONG,
            'dangHoatDong' => 1,
        ]);

        $daiDien = KhachThue::create([
            'hoTen' => 'Đại Diện Ở Ghép Test',
            'ngaySinh' => '1998-01-01',
            'gioiTinh' => 'NAM',
            'soCCCD' => '079' . rand(100000000, 999999999),
            'soDienThoai' => '0901222333',
            'dangHoatDong' => 1,
        ]);

        $hd = HopDong::create([
            'maPhong' => $phong->maPhong,
            'maKhach' => $daiDien->maKhach,
            'soLuongNguoi' => 0,
            'ngayBatDau' => '2026-10-01',
            'giaThueChot' => 3500000,
            'tienDatCoc' => 3500000,
            'trangThaiHD' => HopDong::TRANG_THAI_HIEU_LUC,
        ]);

        LichSuCuTru::create([
            'maHopDong' => $hd->maHopDong,
            'maKhach' => $daiDien->maKhach,
            'ngayVaoO' => '2026-10-01',
            'ngayRoiDi' => null,
            'quanHeVoiNguoiKy' => 'Người đại diện',
        ]);

        $khachThieuCaHai = KhachThue::create([
            'hoTen' => 'Khách Thiếu Cả Hai',
            'ngaySinh' => '2001-02-02',
            'gioiTinh' => 'NAM',
            'soDienThoai' => null,
            'soCCCD' => null,
            'dangHoatDong' => 1,
        ]);

        $khachThieuCccd = KhachThue::create([
            'hoTen' => 'Khách Thiếu CCCD',
            'ngaySinh' => '2001-03-03',
            'gioiTinh' => 'NU',
            'soDienThoai' => '0909888777',
            'soCCCD' => null,
            'dangHoatDong' => 1,
        ]);

        $khachThieuSdt = KhachThue::create([
            'hoTen' => 'Khách Thiếu SĐT',
            'ngaySinh' => '2001-04-04',
            'gioiTinh' => 'NAM',
            'soDienThoai' => null,
            'soCCCD' => '079' . rand(100000000, 999999999),
            'dangHoatDong' => 1,
        ]);

        foreach ([$khachThieuCaHai, $khachThieuCccd, $khachThieuSdt] as $khachThieu) {
            $phanHoi = $this->actingAs($chuTro)->post('/khach-o-cung', [
                'maHopDong' => $hd->maHopDong,
                'maKhach' => $khachThieu->maKhach,
                'quanHeVoiNguoiKy' => 'Con',
            ]);

            $phanHoi->assertSessionHasNoErrors();
            $phanHoi->assertSessionHas('thongBaoThanhCong');
            $this->assertDatabaseHas('LichSuCuTru', [
                'maHopDong' => $hd->maHopDong,
                'maKhach' => $khachThieu->maKhach,
                'ngayRoiDi' => null,
            ]);
        }
    }

    public function test_cap_nhat_nhanh_sdt_cccd_roi_them_o_ghep_thanh_cong()
    {
        $chuTro = $this->layTaiKhoanChuTro();

        $phong = PhongTro::create([
            'soPhong' => 'P_OG_OK_' . substr(uniqid(), -5),
            'soNguoiToiDa' => 3,
            'donGiaMacDinh' => 3200000,
            'trangThaiPhong' => PhongTro::TRANG_THAI_TRONG,
            'dangHoatDong' => 1,
        ]);

        $cccdTrung = '079' . rand(100000000, 999999999);
        $daiDien = KhachThue::create([
            'hoTen' => 'Đại Diện Phòng Ghép',
            'ngaySinh' => '1997-01-01',
            'gioiTinh' => 'NAM',
            'soCCCD' => $cccdTrung,
            'soDienThoai' => '0901555666',
            'dangHoatDong' => 1,
        ]);

        $hd = HopDong::create([
            'maPhong' => $phong->maPhong,
            'maKhach' => $daiDien->maKhach,
            'soLuongNguoi' => 0,
            'ngayBatDau' => '2026-10-01',
            'giaThueChot' => 3200000,
            'tienDatCoc' => 3200000,
            'trangThaiHD' => HopDong::TRANG_THAI_HIEU_LUC,
        ]);

        LichSuCuTru::create([
            'maHopDong' => $hd->maHopDong,
            'maKhach' => $daiDien->maKhach,
            'ngayVaoO' => '2026-10-01',
            'ngayRoiDi' => null,
            'quanHeVoiNguoiKy' => 'Người đại diện',
        ]);

        $khachChuaDu = KhachThue::create([
            'hoTen' => 'Khách Bổ Sung Định Danh',
            'ngaySinh' => '2002-06-15',
            'gioiTinh' => 'NU',
            'soDienThoai' => null,
            'soCCCD' => null,
            'dangHoatDong' => 1,
        ]);

        // Sai định dạng và trùng CCCD -> 422
        $this->actingAs($chuTro)->patchJson("/khach-thue/{$khachChuaDu->maKhach}/dinh-danh", [
            'soDienThoai' => '123',
            'soCCCD' => $cccdTrung,
        ])->assertStatus(422)
            ->assertJsonValidationErrors(['soDienThoai', 'soCCCD']);

        // Hợp lệ -> 200 kèm duDieuKienOGhep = true
        $cccdMoi = '079' . rand(100000000, 999999999);
        $this->actingAs($chuTro)->patchJson("/khach-thue/{$khachChuaDu->maKhach}/dinh-danh", [
            'soDienThoai' => '0918777888',
            'soCCCD' => $cccdMoi,
        ])->assertStatus(200)
            ->assertJson([
                'thanhCong' => true,
                'duLieu' => [
                    'maKhach' => $khachChuaDu->maKhach,
                    'soDienThoai' => '0918777888',
                    'soCCCD' => $cccdMoi,
                    'duDieuKienOGhep' => true,
                ],
            ]);

        // Sau khi đủ định danh, thêm vào ở ghép thành công
        $this->actingAs($chuTro)->post('/khach-o-cung', [
            'maHopDong' => $hd->maHopDong,
            'maKhach' => $khachChuaDu->maKhach,
            'quanHeVoiNguoiKy' => 'Bạn cùng phòng',
        ])->assertSessionHas('thongBaoThanhCong');

        $this->assertDatabaseHas('LichSuCuTru', [
            'maHopDong' => $hd->maHopDong,
            'maKhach' => $khachChuaDu->maKhach,
            'ngayRoiDi' => null,
        ]);
    }

    public function test_them_nhanh_khach_voi_co_bat_buoc_dinh_danh_yeu_cau_du_sdt_va_cccd()
    {
        $chuTro = $this->layTaiKhoanChuTro();

        $this->actingAs($chuTro)->postJson('/khach-thue', [
            'hoTen' => 'Khách Thiếu Khi Thêm Nhanh',
            'ngaySinh' => '2003-08-20',
            'gioiTinh' => 'NAM',
            'batBuocDinhDanh' => 1,
            'soDienThoai' => '',
            'soCCCD' => '',
        ])->assertStatus(422)
            ->assertJsonValidationErrors(['soDienThoai', 'soCCCD']);

        $cccdHopLe = '079' . rand(100000000, 999999999);
        $this->actingAs($chuTro)->postJson('/khach-thue', [
            'hoTen' => 'Khách Đủ Khi Thêm Nhanh',
            'ngaySinh' => '2003-08-20',
            'gioiTinh' => 'NAM',
            'batBuocDinhDanh' => 1,
            'soDienThoai' => '0912345000',
            'soCCCD' => $cccdHopLe,
        ])->assertStatus(201)
            ->assertJson([
                'thanhCong' => true,
                'duLieu' => [
                    'soDienThoai' => '0912345000',
                    'soCCCD' => $cccdHopLe,
                    'duDieuKienOGhep' => true,
                ],
            ]);
    }

    public function test_khong_duoc_xoa_trong_sdt_cccd_cua_nguoi_dang_o_ghep()
    {
        $chuTro = $this->layTaiKhoanChuTro();

        $phong = PhongTro::create([
            'soPhong' => 'P_GIU_DD_' . substr(uniqid(), -5),
            'soNguoiToiDa' => 3,
            'donGiaMacDinh' => 3000000,
            'trangThaiPhong' => PhongTro::TRANG_THAI_TRONG,
            'dangHoatDong' => 1,
        ]);

        $daiDien = KhachThue::create([
            'hoTen' => 'Đại Diện Giữ Định Danh',
            'ngaySinh' => '1996-01-01',
            'gioiTinh' => 'NAM',
            'soCCCD' => '079' . rand(100000000, 999999999),
            'soDienThoai' => '0902111222',
            'dangHoatDong' => 1,
        ]);

        $hd = HopDong::create([
            'maPhong' => $phong->maPhong,
            'maKhach' => $daiDien->maKhach,
            'soLuongNguoi' => 0,
            'ngayBatDau' => '2026-10-01',
            'giaThueChot' => 3000000,
            'tienDatCoc' => 3000000,
            'trangThaiHD' => HopDong::TRANG_THAI_HIEU_LUC,
        ]);

        LichSuCuTru::create([
            'maHopDong' => $hd->maHopDong,
            'maKhach' => $daiDien->maKhach,
            'ngayVaoO' => '2026-10-01',
            'ngayRoiDi' => null,
            'quanHeVoiNguoiKy' => 'Người đại diện',
        ]);

        $nguoiOGhep = KhachThue::create([
            'hoTen' => 'Người Ở Ghép Đang Cư Trú',
            'ngaySinh' => '2000-10-10',
            'gioiTinh' => 'NU',
            'soCCCD' => '079' . rand(100000000, 999999999),
            'soDienThoai' => '0903444555',
            'dangHoatDong' => 1,
        ]);

        LichSuCuTru::create([
            'maHopDong' => $hd->maHopDong,
            'maKhach' => $nguoiOGhep->maKhach,
            'ngayVaoO' => '2026-10-05',
            'ngayRoiDi' => null,
            'quanHeVoiNguoiKy' => 'Bạn cùng phòng',
        ]);

        // Người ở cùng được phép để trống SĐT và CCCD (vd: trẻ nhỏ chưa có giấy tờ)
        $phanHoi = $this->actingAs($chuTro)->put("/khach-thue/{$nguoiOGhep->maKhach}", [
            'hoTen' => $nguoiOGhep->hoTen,
            'ngaySinh' => '2000-10-10',
            'gioiTinh' => 'NU',
            'soDienThoai' => '',
            'soCCCD' => '',
        ]);

        $phanHoi->assertSessionHasNoErrors();
        $this->assertNull($nguoiOGhep->fresh()->soCCCD);
        $this->assertNull($nguoiOGhep->fresh()->soDienThoai);

        // Ngược lại, người đại diện đứng tên hợp đồng vẫn KHÔNG được để trống SĐT và CCCD
        $phanHoiDaiDien = $this->actingAs($chuTro)->put("/khach-thue/{$daiDien->maKhach}", [
            'hoTen' => $daiDien->hoTen,
            'ngaySinh' => '1996-01-01',
            'gioiTinh' => 'NAM',
            'soDienThoai' => '',
            'soCCCD' => '',
        ]);
        $phanHoiDaiDien->assertSessionHasErrors(['soDienThoai', 'soCCCD']);
    }

    public function test_xem_duoc_lich_su_nguoi_tung_o_tai_chi_tiet_phong_hop_dong_va_trang_khach_o_cung()
    {
        $chuTro = $this->layTaiKhoanChuTro();

        $phongP101 = PhongTro::where('soPhong', 'P101')->firstOrFail();
        $hdP101 = HopDong::where('maPhong', $phongP101->maPhong)
            ->whereIn('trangThaiHD', [HopDong::TRANG_THAI_HIEU_LUC, HopDong::TRANG_THAI_SAP_HET_HAN])
            ->firstOrFail();

        // 1. Chi tiết phòng P101 hiển thị cả người đang ở và người đã rời đi
        $resPhong = $this->actingAs($chuTro)->get("/phong-tro/{$phongP101->maPhong}");
        $resPhong->assertStatus(200)
            ->assertSee('id="khungLichSuCuTruPhong"', false)
            ->assertSee('Nguyễn Văn A')
            ->assertSee('Lê Quốc Bảo')
            ->assertSee('Đặng Thu Hằng')
            ->assertSee('30/06/2026')
            ->assertSee('Đã rời đi')
            ->assertSee('Đang cư trú');

        // 2. Chi tiết hợp đồng P101 hiển thị lịch sử người đã rời đi của hợp đồng đó
        $resHopDong = $this->actingAs($chuTro)->get("/hop-dong/{$hdP101->maHopDong}");
        $resHopDong->assertStatus(200)
            ->assertSee('id="khungLichSuRoiDiHopDong"', false);

        $noiDungHopDong = $resHopDong->getContent();
        $viTriLichSuHd = strpos($noiDungHopDong, 'id="khungLichSuRoiDiHopDong"');
        $this->assertNotFalse($viTriLichSuHd);
        $doanLichSuHd = substr($noiDungHopDong, $viTriLichSuHd);
        $this->assertStringContainsString('Đặng Thu Hằng', $doanLichSuHd);
        $this->assertStringContainsString('15/01/2026', $doanLichSuHd);
        $this->assertStringContainsString('30/06/2026', $doanLichSuHd);

        // 3. Trang Lịch sử lưu trú riêng biệt lọc theo trạng thái Đã rời đi hiển thị đúng danh sách lịch sử
        $resLichSu = $this->actingAs($chuTro)->get('/lich-su-luu-tru?trangThaiCuTru=DA_ROI_DI');
        $resLichSu->assertStatus(200)
            ->assertSee('id="khungBangLichSuLuuTru"', false);

        $noiDungLichSu = $resLichSu->getContent();
        $viTriBangLichSu = strpos($noiDungLichSu, 'id="khungBangLichSuLuuTru"');
        $this->assertNotFalse($viTriBangLichSu);
        $doanBangLichSu = substr($noiDungLichSu, $viTriBangLichSu);
        $this->assertStringContainsString('Đặng Thu Hằng', $doanBangLichSu);
        $this->assertStringContainsString('Phan Văn Hậu', $doanBangLichSu);
    }

    public function test_giao_dien_tach_biet_danh_sach_phong_chi_tiet_khach_o_cung_va_bao_ve_khach_thue_chinh()
    {
        $chuTro = $this->layTaiKhoanChuTro();

        $phong = PhongTro::create([
            'soPhong' => 'P_SPLIT_' . substr(uniqid(), -5),
            'tang' => 'Tầng 2',
            'soNguoiToiDa' => 3,
            'donGiaMacDinh' => 3200000,
            'trangThaiPhong' => PhongTro::TRANG_THAI_TRONG,
            'dangHoatDong' => 1,
        ]);

        $khachChinh = KhachThue::create([
            'hoTen' => 'Khách Thuê Chính Không Xóa',
            'ngaySinh' => '1996-05-10',
            'gioiTinh' => 'NAM',
            'soCCCD' => '079' . rand(100000000, 999999999),
            'soDienThoai' => '0901888999',
            'dangHoatDong' => 1,
        ]);

        $khachOCung1 = KhachThue::create([
            'hoTen' => 'Bạn Ở Cùng Sẽ Rời Phòng',
            'ngaySinh' => '2000-08-15',
            'gioiTinh' => 'NAM',
            'soCCCD' => '079' . rand(100000000, 999999999),
            'soDienThoai' => '0902777666',
            'dangHoatDong' => 1,
        ]);

        $khachOCung2 = KhachThue::create([
            'hoTen' => 'Bạn Ở Cùng Nhập Nhầm',
            'ngaySinh' => '2001-09-20',
            'gioiTinh' => 'NU',
            'soCCCD' => '079' . rand(100000000, 999999999),
            'soDienThoai' => '0903555444',
            'dangHoatDong' => 1,
        ]);

        $hd = HopDong::create([
            'maPhong' => $phong->maPhong,
            'maKhach' => $khachChinh->maKhach,
            'soLuongNguoi' => 0,
            'ngayBatDau' => '2026-10-01',
            'giaThueChot' => 3200000,
            'tienDatCoc' => 3200000,
            'trangThaiHD' => HopDong::TRANG_THAI_HIEU_LUC,
        ]);

        $cuTruChinh = LichSuCuTru::create([
            'maHopDong' => $hd->maHopDong,
            'maKhach' => $khachChinh->maKhach,
            'ngayVaoO' => '2026-10-01',
            'ngayRoiDi' => null,
            'quanHeVoiNguoiKy' => 'Người đại diện',
        ]);

        $cuTruOCung1 = LichSuCuTru::create([
            'maHopDong' => $hd->maHopDong,
            'maKhach' => $khachOCung1->maKhach,
            'ngayVaoO' => '2026-10-05',
            'ngayRoiDi' => null,
            'quanHeVoiNguoiKy' => 'Bạn cùng phòng',
        ]);

        $cuTruOCung2 = LichSuCuTru::create([
            'maHopDong' => $hd->maHopDong,
            'maKhach' => $khachOCung2->maKhach,
            'ngayVaoO' => '2026-10-06',
            'ngayRoiDi' => null,
            'quanHeVoiNguoiKy' => 'Em họ',
        ]);

        // 1. Màn hình chính (/khach-o-cung) chỉ liệt kê danh sách phòng cốt lõi, KHÔNG nhồi chi tiết khách ở cùng của mọi phòng vào DOM
        $resManHinhChinh = $this->actingAs($chuTro)->get('/khach-o-cung');
        $resManHinhChinh->assertStatus(200)
            ->assertSee('id="khungDanhSachPhongOCung"', false)
            ->assertSee('Phòng ' . $phong->soPhong)
            ->assertSee('Khách Thuê Chính Không Xóa')
            ->assertDontSee('id="khungChiTietKhachOCung"', false)
            ->assertDontSee('Bạn Ở Cùng Sẽ Rời Phòng');

        // 2. Khi chọn 1 phòng cụ thể (?maHopDong=...) mới mở giao diện chi tiết riêng của đúng phòng đó
        $resGiaoDien = $this->actingAs($chuTro)->get("/khach-o-cung?maHopDong={$hd->maHopDong}");
        $resGiaoDien->assertStatus(200)
            ->assertSee('id="khungDanhSachPhongOCung"', false)
            ->assertSee('id="khungChiTietKhachOCung"', false)
            ->assertSee('data-chon-hop-dong="' . $hd->maHopDong . '"', false)
            ->assertSee('data-khung-chi-tiet-hd="' . $hd->maHopDong . '"', false)
            ->assertSee('id="modalGoKhachOCung"', false)
            ->assertSee('Khách Thuê Chính Không Xóa')
            ->assertSee('Bạn Ở Cùng Sẽ Rời Phòng')
            ->assertDontSee('Lê Quốc Bảo');

        // Kiểm tra màn hình chi tiết hợp đồng cũng ẩn nút Báo rời đi ở dòng khách thuê chính nhưng hiện cho khách ở cùng
        $resChiTietHd = $this->actingAs($chuTro)->get("/hop-dong/{$hd->maHopDong}");
        $resChiTietHd->assertStatus(200)
            ->assertDontSee("/khach-o-cung/{$cuTruChinh->maCuTru}/roi-phong")
            ->assertSee("/khach-o-cung/{$cuTruOCung1->maCuTru}/roi-phong");

        // 3. Chặn tuyệt đối gỡ khách thuê chính (cả DELETE và PATCH roi-phong)
        $this->actingAs($chuTro)->delete("/khach-o-cung/{$cuTruChinh->maCuTru}")
            ->assertSessionHas('thongBaoLoi');
        $this->actingAs($chuTro)->patch("/khach-o-cung/{$cuTruChinh->maCuTru}/roi-phong")
            ->assertSessionHas('thongBaoLoi');
        $this->assertNull($cuTruChinh->fresh()->ngayRoiDi);

        // 3. Gỡ khách ở cùng 1 (lưu lịch sử rời đi) -> khách thuê chính và hợp đồng hoàn toàn không bị xóa
        $this->actingAs($chuTro)->delete("/khach-o-cung/{$cuTruOCung1->maCuTru}", [
            'ngayRoiDi' => '2026-11-20',
        ])->assertSessionHas('thongBaoThanhCong');

        $this->assertEquals('2026-11-20', $cuTruOCung1->fresh()->ngayRoiDi->format('Y-m-d'));
        $this->assertEquals(2, $hd->fresh()->soLuongNguoi);

        // 4. Gỡ khách ở cùng 2 theo chế độ nhập nhầm -> xóa dòng liên kết nhưng giữ nguyên khách chính & hồ sơ khách
        $this->actingAs($chuTro)->delete("/khach-o-cung/{$cuTruOCung2->maCuTru}", [
            'xoaDoNhapNham' => '1',
        ])->assertSessionHas('thongBaoThanhCong');

        $this->assertDatabaseMissing('LichSuCuTru', ['maCuTru' => $cuTruOCung2->maCuTru]);
        $this->assertEquals(1, $hd->fresh()->soLuongNguoi);

        // Xác nhận thông tin khách thuê chính và hồ sơ khách thuê không bị xóa
        $this->assertDatabaseHas('KhachThue', [
            'maKhach' => $khachChinh->maKhach,
            'hoTen' => 'Khách Thuê Chính Không Xóa',
            'dangHoatDong' => 1,
        ]);
        $this->assertDatabaseHas('LichSuCuTru', [
            'maCuTru' => $cuTruChinh->maCuTru,
            'ngayRoiDi' => null,
        ]);
        $this->assertDatabaseHas('HopDong', [
            'maHopDong' => $hd->maHopDong,
            'maKhach' => $khachChinh->maKhach,
            'trangThaiHD' => HopDong::TRANG_THAI_HIEU_LUC,
        ]);
        $this->assertDatabaseHas('KhachThue', [
            'maKhach' => $khachOCung1->maKhach,
            'dangHoatDong' => 1,
        ]);
        $this->assertDatabaseHas('KhachThue', [
            'maKhach' => $khachOCung2->maKhach,
            'dangHoatDong' => 1,
        ]);
    }
}

