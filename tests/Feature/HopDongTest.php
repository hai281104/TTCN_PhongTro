<?php

namespace Tests\Feature;

use App\Models\HopDong;
use App\Models\KhachThue;
use App\Models\LichSuCuTru;
use App\Models\LoaiPhong;
use App\Models\NguoiDung;
use App\Models\PhongTro;
use Tests\TestCase;

class HopDongTest extends TestCase
{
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

    protected function taoKhachThueMau()
    {
        return KhachThue::create([
            'hoTen' => 'Khách Test Hợp Đồng ' . rand(1000, 9999),
            'ngaySinh' => '1999-05-15',
            'gioiTinh' => 'NAM',
            'soCCCD' => '079' . rand(100000000, 999999999),
            'soDienThoai' => '09' . rand(10000000, 99999999),
            'diaChi' => 'TP. Hồ Chí Minh',
            'dangHoatDong' => 1,
        ]);
    }

    protected function taoPhongTroTrongMau($soNguoiToiDa = 2)
    {
        return PhongTro::create([
            'soPhong' => 'P' . rand(1000, 9999) . '_' . substr(uniqid(), -4),
            'donGiaMacDinh' => 3000000,
            'soNguoiToiDa' => $soNguoiToiDa,
            'trangThaiPhong' => 'TRONG',
            'dangHoatDong' => 1,
        ]);
    }

    public function test_chua_dang_nhap_khong_the_truy_cap_danh_sach_hop_dong()
    {
        $phanHoi = $this->get('/hop-dong');
        $phanHoi->assertRedirect('/dang-nhap');
    }

    public function test_khach_thue_khong_the_truy_cap_danh_sach_hop_dong()
    {
        $khachThue = $this->layTaiKhoanKhachThue();
        $phanHoi = $this->actingAs($khachThue)->get('/hop-dong');
        $phanHoi->assertStatus(403);
    }

    public function test_chu_tro_xem_duoc_danh_sach_hop_dong()
    {
        $chuTro = $this->layTaiKhoanChuTro();
        $phanHoi = $this->actingAs($chuTro)->get('/hop-dong');

        $phanHoi->assertStatus(200);
        $phanHoi->assertSee('Quản Lý Hợp Đồng Thuê Phòng');
        $phanHoi->assertSee('Lập hợp đồng mới');
        $phanHoi->assertSee('Tổng số hợp đồng');
    }

    public function test_chu_tro_lap_hop_dong_moi_thanh_cong_va_phong_chuyen_sang_dang_thue()
    {
        $chuTro = $this->layTaiKhoanChuTro();
        $phong = $this->taoPhongTroTrongMau(3);
        $khach = $this->taoKhachThueMau();

        $phanHoi = $this->actingAs($chuTro)->post('/hop-dong', [
            'maPhong' => $phong->maPhong,
            'maKhach' => $khach->maKhach,
            'ngayBatDau' => '2026-11-01',
            'ngayKetThuc' => '2027-11-01',
            'giaThueChot' => 3000000,
            'tienDatCoc' => 3000000,
            'ghiChu' => 'Hợp đồng 1 đại diện ký',
        ]);

        $this->assertDatabaseHas('HopDong', [
            'maPhong' => $phong->maPhong,
            'maKhach' => $khach->maKhach,
            'soLuongNguoi' => 1,
            'trangThaiHD' => 'HIEU_LUC',
        ]);

        $hopDongMoi = HopDong::where('maPhong', $phong->maPhong)->first();
        $phanHoi->assertRedirect("/hop-dong/{$hopDongMoi->maHopDong}");

        // Kiểm tra tự động ghi nhận người đại diện vào LichSuCuTru
        $this->assertDatabaseHas('LichSuCuTru', [
            'maHopDong' => $hopDongMoi->maHopDong,
            'maKhach' => $khach->maKhach,
            'ngayRoiDi' => null,
        ]);

        // Kiểm tra trigger CSDL tự động chuyển trạng thái phòng sang DANG_THUE
        $phongCapNhat = $phong->fresh();
        $this->assertEquals('DANG_THUE', $phongCapNhat->trangThaiPhong);
    }

    public function test_lap_hop_dong_voi_gia_thue_va_tien_coc_dinh_dang_tien_te_thanh_cong()
    {
        $chuTro = $this->layTaiKhoanChuTro();
        $phong = $this->taoPhongTroTrongMau(2);
        $khach = $this->taoKhachThueMau();

        $phanHoi = $this->actingAs($chuTro)->post('/hop-dong', [
            'maPhong' => $phong->maPhong,
            'maKhach' => $khach->maKhach,
            'soLuongNguoi' => 1,
            'ngayBatDau' => '2026-11-01',
            'ngayKetThuc' => '2027-11-01',
            'giaThueChot' => '3.200.000',
            'tienDatCoc' => '3.200.000',
        ]);

        $this->assertDatabaseHas('HopDong', [
            'maPhong' => $phong->maPhong,
            'maKhach' => $khach->maKhach,
            'soLuongNguoi' => 1,
            'giaThueChot' => 3200000,
            'tienDatCoc' => 3200000,
            'trangThaiHD' => 'HIEU_LUC',
        ]);

        $hopDongMoi = HopDong::where('maPhong', $phong->maPhong)->first();
        $phanHoi->assertRedirect("/hop-dong/{$hopDongMoi->maHopDong}");
    }

    public function test_lap_hop_dong_that_bai_khi_thieu_truong_bat_buoc()
    {
        $chuTro = $this->layTaiKhoanChuTro();

        $phanHoi = $this->actingAs($chuTro)->post('/hop-dong', [
            'maPhong' => '',
            'maKhach' => '',
            'ngayBatDau' => '',
            'giaThueChot' => '',
            'tienDatCoc' => '',
        ]);

        $phanHoi->assertSessionHasErrors(['maPhong', 'maKhach', 'ngayBatDau', 'giaThueChot', 'tienDatCoc']);
    }

    public function test_lap_hop_dong_that_bai_khi_khach_dang_o_phong_khac()
    {
        $chuTro = $this->layTaiKhoanChuTro();
        $phong1 = $this->taoPhongTroTrongMau(2);
        $phong2 = $this->taoPhongTroTrongMau(2);
        $khach = $this->taoKhachThueMau();

        HopDong::create([
            'maPhong' => $phong1->maPhong,
            'maKhach' => $khach->maKhach,
            'soLuongNguoi' => 1,
            'ngayBatDau' => '2026-11-01',
            'giaThueChot' => 3000000,
            'tienDatCoc' => 3000000,
            'trangThaiHD' => 'HIEU_LUC',
        ]);

        $phanHoi = $this->actingAs($chuTro)->post('/hop-dong', [
            'maPhong' => $phong2->maPhong,
            'maKhach' => $khach->maKhach,
            'ngayBatDau' => '2026-11-01',
            'giaThueChot' => 3000000,
            'tienDatCoc' => 3000000,
        ]);

        $phanHoi->assertSessionHasErrors(['maKhach']);
    }

    public function test_lap_hop_dong_that_bai_khi_phong_dang_co_nguoi_thue()
    {
        $chuTro = $this->layTaiKhoanChuTro();
        $phongDangThue = PhongTro::where('trangThaiPhong', 'DANG_THUE')->first();

        if ($phongDangThue) {
            $khach = $this->taoKhachThueMau();

            $phanHoi = $this->actingAs($chuTro)->post('/hop-dong', [
                'maPhong' => $phongDangThue->maPhong,
                'maKhach' => $khach->maKhach,
                'soLuongNguoi' => 1,
                'ngayBatDau' => '2026-11-01',
                'giaThueChot' => 2500000,
                'tienDatCoc' => 2500000,
            ]);

            $phanHoi->assertSessionHasErrors(['maPhong']);
        }
    }

    public function test_chu_tro_xem_duoc_chi_tiet_hop_dong()
    {
        $chuTro = $this->layTaiKhoanChuTro();
        $hopDong = HopDong::first();

        if ($hopDong) {
            $phanHoi = $this->actingAs($chuTro)->get("/hop-dong/{$hopDong->maHopDong}");

            $phanHoi->assertStatus(200);
            $phanHoi->assertSee('Hợp Đồng #HD-');
            $phanHoi->assertSee('Khách thuê đại diện');
        }
    }

    public function test_chu_tro_thanh_ly_hop_dong_thanh_cong_va_phong_tu_dong_chuyen_ve_trong()
    {
        $chuTro = $this->layTaiKhoanChuTro();
        $phong = $this->taoPhongTroTrongMau(2);
        $khach = $this->taoKhachThueMau();

        $hopDong = HopDong::create([
            'maPhong' => $phong->maPhong,
            'maKhach' => $khach->maKhach,
            'soLuongNguoi' => 0,
            'ngayBatDau' => '2026-11-01',
            'giaThueChot' => 3000000,
            'tienDatCoc' => 3000000,
            'trangThaiHD' => 'HIEU_LUC',
        ]);

        LichSuCuTru::create([
            'maHopDong' => $hopDong->maHopDong,
            'maKhach' => $khach->maKhach,
            'ngayVaoO' => '2026-11-01',
            'ngayRoiDi' => null,
            'quanHeVoiNguoiKy' => 'Người đại diện',
        ]);

        $this->assertEquals('DANG_THUE', $phong->fresh()->trangThaiPhong);

        $phanHoi = $this->actingAs($chuTro)->patch("/hop-dong/{$hopDong->maHopDong}/ket-thuc", [
            'ngayKetThuc' => '2026-11-30',
            'tienHoanCoc' => 3000000,
        ]);

        $phanHoi->assertRedirect("/hop-dong/{$hopDong->maHopDong}");
        $this->assertDatabaseHas('HopDong', [
            'maHopDong' => $hopDong->maHopDong,
            'trangThaiHD' => 'DA_THANH_LY',
            'tienHoanCoc' => 3000000,
        ]);
        $this->assertDatabaseHas('LichSuCuTru', [
            'maHopDong' => $hopDong->maHopDong,
            'maKhach' => $khach->maKhach,
            'ngayRoiDi' => '2026-11-30',
        ]);

        // Kiểm tra trigger CSDL tự động chuyển trạng thái phòng về TRONG
        $this->assertEquals('TRONG', $phong->fresh()->trangThaiPhong);
    }

    public function test_modal_lap_hop_dong_chi_hien_thi_phong_trong_va_co_du_lieu_chi_tiet_phong()
    {
        $chuTro = $this->layTaiKhoanChuTro();

        $phongTrong = PhongTro::create([
            'soPhong' => 'PTEST_' . substr(uniqid(), -5),
            'tang' => 'Tầng 2',
            'dienTich' => 28,
            'tienCocMacDinh' => 3200000,
            'tienNghi' => ['dieu_hoa', 'nong_lanh'],
            'soNguoiToiDa' => 3,
            'donGiaMacDinh' => 3200000,
            'trangThaiPhong' => PhongTro::TRANG_THAI_TRONG,
            'ghiChu' => 'Phòng góc thoáng mát',
            'dangHoatDong' => 1,
        ]);

        $phongSapTra = PhongTro::create([
            'soPhong' => 'PSTRA_' . substr(uniqid(), -5),
            'tang' => 'Tầng 3',
            'dienTich' => 24,
            'soNguoiToiDa' => 2,
            'donGiaMacDinh' => 2500000,
            'trangThaiPhong' => PhongTro::TRANG_THAI_SAP_TRA,
            'dangHoatDong' => 1,
        ]);

        try {
            $phanHoi = $this->actingAs($chuTro)->get('/hop-dong');
            $phanHoi->assertStatus(200);

            $phanHoi->assertViewHas('danhSachPhongTrong', function ($danhSach) use ($phongTrong, $phongSapTra) {
                $chuaPhongTrong = $danhSach->contains('maPhong', $phongTrong->maPhong);
                $chuaPhongSapTra = $danhSach->contains('maPhong', $phongSapTra->maPhong);
                $tatCaLaTrong = $danhSach->every(function ($p) {
                    return $p->trangThaiPhong === PhongTro::TRANG_THAI_TRONG;
                });

                return $chuaPhongTrong && !$chuaPhongSapTra && $tatCaLaTrong;
            });

            $phanHoi->assertViewHas('duLieuPhongTrong', function ($duLieu) use ($phongTrong, $phongSapTra) {
                $khoaTrong = (string) $phongTrong->maPhong;
                $khoaSapTra = (string) $phongSapTra->maPhong;

                if (!isset($duLieu[$khoaTrong]) || isset($duLieu[$khoaSapTra])) {
                    return false;
                }

                $chiTiet = $duLieu[$khoaTrong];
                return $chiTiet['urlChiTietPhong'] === route('phong-tro.chi-tiet', $phongTrong->maPhong)
                    && (float) $chiTiet['dienTich'] === 28.0
                    && in_array('Điều hòa', $chiTiet['tienNghi'], true)
                    && in_array('Bình nóng lạnh', $chiTiet['tienNghi'], true);
            });

            $noiDung = $phanHoi->getContent();
            $phanHoi->assertSee('id="khungThongTinPhongHopDong"', false);

            // Kiểm tra riêng vùng #hopChonPhong chỉ chứa phòng trống, không chứa phòng sắp trả
            $khopHopChon = [];
            $timThay = preg_match('/id="hopChonPhong"(.*?)id="hopChonKhach"/s', $noiDung, $khopHopChon);
            $this->assertEquals(1, $timThay);
            $noiDungHopChon = $khopHopChon[1];

            $this->assertStringContainsString('Phòng ' . $phongTrong->soPhong, $noiDungHopChon);
            $this->assertStringNotContainsString('Phòng ' . $phongSapTra->soPhong, $noiDungHopChon);
            $this->assertStringNotContainsString('Sắp trả', $noiDungHopChon);

            // Kiểm tra thuộc tính JSON data-du-lieu-phong trên HTML chứa đủ dữ liệu xem chi tiết phòng
            $khopJson = [];
            $coJson = preg_match("/id=\"chonMaPhong\"[^>]*data-du-lieu-phong='([^']*)'/", $noiDung, $khopJson);
            $this->assertEquals(1, $coJson);
            $duLieuHtml = json_decode($khopJson[1], true);
            $khoaTrong = (string) $phongTrong->maPhong;
            $this->assertArrayHasKey($khoaTrong, $duLieuHtml);
            $this->assertEquals(route('phong-tro.chi-tiet', $phongTrong->maPhong), $duLieuHtml[$khoaTrong]['urlChiTietPhong']);
            $this->assertContains('Điều hòa', $duLieuHtml[$khoaTrong]['tienNghi']);
        } finally {
            $phongTrong->delete();
            $phongSapTra->delete();
        }
    }
}
