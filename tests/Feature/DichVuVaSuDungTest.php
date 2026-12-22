<?php

namespace Tests\Feature;

use App\Models\DangKyDichVu;
use App\Models\DichVu;
use App\Models\HopDong;
use App\Models\KhachThue;
use App\Models\NguoiDung;
use App\Models\PhieuThu;
use App\Models\PhongTro;
use App\Models\SuDungDichVu;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class DichVuVaSuDungTest extends TestCase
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

    public function test_chua_dang_nhap_va_khach_thue_khong_the_truy_cap_dich_vu()
    {
        $this->get('/dich-vu')->assertRedirect('/dang-nhap');
        $this->get('/su-dung-dich-vu')->assertRedirect('/dang-nhap');

        $khach = $this->layTaiKhoanKhachThue();
        $this->actingAs($khach)->get('/dich-vu')->assertStatus(403);
        $this->actingAs($khach)->get('/su-dung-dich-vu')->assertStatus(403);
    }

    public function test_chu_tro_xem_va_quan_ly_danh_muc_dich_vu_bao_toan_gia_thang_cu()
    {
        $chuTro = $this->layTaiKhoanChuTro();

        $phanHoi = $this->actingAs($chuTro)->get('/dich-vu');
        $phanHoi->assertStatus(200)
            ->assertSee('id="thanhTabDichVu"', false)
            ->assertSee('1. Danh mục dịch vụ')
            ->assertSee('2. Sử dụng dịch vụ')
            ->assertSee('3. Phiếu thu &amp; Hóa đơn', false)
            ->assertSee('Điện')
            ->assertSee('Nước')
            ->assertSee('Wi-Fi')
            ->assertSee('Rác')
            ->assertSee('Giữ xe máy')
            ->assertSee('Theo chỉ số đồng hồ')
            ->assertSee('Theo số lượng')
            ->assertSee('Cố định hàng tháng');

        $this->actingAs($chuTro)->post('/dich-vu', [
            'tenDichVu' => 'Vệ sinh hành lang',
            'loaiTinhPhi' => DichVu::LOAI_CO_DINH,
            'donViTinh' => 'phòng/tháng',
            'donGia' => '50.000',
            'dangApDung' => '1',
        ])->assertRedirect('/dich-vu')
            ->assertSessionHas('thongBaoThanhCong');

        $dvMoi = DichVu::where('tenDichVu', 'Vệ sinh hành lang')->firstOrFail();
        $this->assertEquals(50000, (int) $dvMoi->donGia);

        // Đổi đơn giá Điện không được làm đổi donGiaApDung của các kỳ đã chốt
        $dvDien = DichVu::where('tenDichVu', 'Điện')->firstOrFail();
        $suDungCu = SuDungDichVu::where('maDichVu', $dvDien->maDichVu)->firstOrFail();
        $donGiaCuSnapshot = (int) $suDungCu->donGiaApDung;

        $this->actingAs($chuTro)->put("/dich-vu/{$dvDien->maDichVu}", [
            'tenDichVu' => $dvDien->tenDichVu,
            'loaiTinhPhi' => $dvDien->loaiTinhPhi,
            'donViTinh' => $dvDien->donViTinh,
            'donGia' => '4.000',
            'dangApDung' => '1',
        ])->assertRedirect('/dich-vu')
            ->assertSessionHas('thongBaoThanhCong');

        $this->assertEquals(4000, (int) $dvDien->fresh()->donGia);
        $this->assertEquals($donGiaCuSnapshot, (int) $suDungCu->fresh()->donGiaApDung);

        // Không cho xóa dịch vụ đã phát sinh sử dụng; dịch vụ mới chưa dùng thì xóa được
        $this->actingAs($chuTro)->delete("/dich-vu/{$dvDien->maDichVu}")
            ->assertSessionHas('thongBaoLoi');
        $this->assertDatabaseHas('DichVu', ['maDichVu' => $dvDien->maDichVu]);

        $this->actingAs($chuTro)->patch("/dich-vu/{$dvMoi->maDichVu}/trang-thai")
            ->assertSessionHas('thongBaoThanhCong');
        $this->assertEquals(0, (int) $dvMoi->fresh()->dangApDung);

        $this->actingAs($chuTro)->delete("/dich-vu/{$dvMoi->maDichVu}")
            ->assertRedirect('/dich-vu')
            ->assertSessionHas('thongBaoThanhCong');
        $this->assertDatabaseMissing('DichVu', ['maDichVu' => $dvMoi->maDichVu]);
    }

    public function test_chu_tro_xem_va_chot_so_su_dung_dich_vu_tu_dong_dong_bo_phieu_thu()
    {
        $chuTro = $this->layTaiKhoanChuTro();

        $this->actingAs($chuTro)->get('/su-dung-dich-vu')
            ->assertStatus(200)
            ->assertSee('id="thanhTabDichVu"', false)
            ->assertSee('Quản Lý Sử Dụng Dịch Vụ');

        $phong = PhongTro::create([
            'soPhong' => 'P_DV_' . substr(uniqid(), -5),
            'soNguoiToiDa' => 2,
            'donGiaMacDinh' => 3000000,
            'trangThaiPhong' => PhongTro::TRANG_THAI_TRONG,
            'dangHoatDong' => 1,
        ]);

        $khach = KhachThue::create([
            'hoTen' => 'Khách Chốt Dịch Vụ',
            'ngaySinh' => '1998-05-05',
            'gioiTinh' => 'NAM',
            'soCCCD' => '079' . rand(100000000, 999999999),
            'soDienThoai' => '0901999777',
            'dangHoatDong' => 1,
        ]);

        $hd = HopDong::create([
            'maPhong' => $phong->maPhong,
            'maKhach' => $khach->maKhach,
            'soLuongNguoi' => 0,
            'ngayBatDau' => '2026-10-01',
            'giaThueChot' => 3000000,
            'tienDatCoc' => 3000000,
            'trangThaiHD' => HopDong::TRANG_THAI_HIEU_LUC,
        ]);

        $phieuThu = PhieuThu::create([
            'maHopDong' => $hd->maHopDong,
            'thang' => 11,
            'nam' => 2026,
            'tienPhong' => 3000000,
            'tongTienDichVu' => 0,
            'trangThai' => PhieuThu::TRANG_THAI_CHUA_THANH_TOAN,
        ]);

        $dvDien = DichVu::where('tenDichVu', 'Điện')->firstOrFail();
        $dvWifi = DichVu::where('tenDichVu', 'Wi-Fi')->firstOrFail();
        $dvGiuXe = DichVu::where('tenDichVu', 'Giữ xe máy')->firstOrFail();

        // Chặn chỉ số mới nhỏ hơn chỉ số cũ
        $this->actingAs($chuTro)->post('/su-dung-dich-vu/chot-so', [
            'maHopDong' => $hd->maHopDong,
            'thang' => 11,
            'nam' => 2026,
            'dichVu' => [
                $dvDien->maDichVu => [
                    'apDung' => 1,
                    'chiSoCu' => 120,
                    'chiSoMoi' => 100,
                ],
            ],
        ])->assertSessionHasErrors(["dichVu.{$dvDien->maDichVu}.chiSoMoi"]);

        $this->actingAs($chuTro)->post('/su-dung-dich-vu/chot-so', [
            'maHopDong' => $hd->maHopDong,
            'thang' => 11,
            'nam' => 2026,
            'dichVu' => [
                $dvDien->maDichVu => [
                    'apDung' => 1,
                    'chiSoCu' => 100,
                    'chiSoMoi' => 180,
                    'donGiaApDung' => 3500,
                ],
                $dvGiuXe->maDichVu => [
                    'apDung' => 1,
                    'soLuong' => 2,
                    'donGiaApDung' => 100000,
                ],
                $dvWifi->maDichVu => [
                    'apDung' => 1,
                    'soLuong' => 1,
                    'donGiaApDung' => 100000,
                ],
            ],
        ])->assertRedirect("/su-dung-dich-vu?thang=11&nam=2026")
            ->assertSessionHas('thongBaoThanhCong');

        $sdDien = SuDungDichVu::where('maHopDong', $hd->maHopDong)
            ->where('maDichVu', $dvDien->maDichVu)
            ->theoKy(11, 2026)
            ->firstOrFail();
        $this->assertEquals(80, (float) $sdDien->soLuong);
        $this->assertEquals(280000, (int) $sdDien->thanhTien);

        $phieuThu->refresh();
        $this->assertEquals(580000, (int) $phieuThu->tongTienDichVu);
        $this->assertEquals(3580000, (int) $phieuThu->tongTienPhaiTra);

        // Phiếu thu đã thanh toán thì khóa không cho chốt lại dịch vụ kỳ đó
        $phieuThu->update(['trangThai' => PhieuThu::TRANG_THAI_DA_THANH_TOAN]);

        $this->actingAs($chuTro)->post('/su-dung-dich-vu/chot-so', [
            'maHopDong' => $hd->maHopDong,
            'thang' => 11,
            'nam' => 2026,
            'dichVu' => [
                $dvDien->maDichVu => [
                    'apDung' => 1,
                    'chiSoCu' => 100,
                    'chiSoMoi' => 200,
                ],
            ],
        ])->assertSessionHas('thongBaoLoi');

        $this->assertEquals(180, (float) $sdDien->fresh()->chiSoMoi);
    }

    public function test_cap_nhat_dich_vu_su_dung_cho_phong_tu_dong_phat_sinh_phieu_thu()
    {
        $chuTro = $this->layTaiKhoanChuTro();

        $phong = PhongTro::create([
            'soPhong' => 'P_AUTO_PT_' . substr(uniqid(), -5),
            'soNguoiToiDa' => 2,
            'donGiaMacDinh' => 2800000,
            'trangThaiPhong' => PhongTro::TRANG_THAI_TRONG,
            'dangHoatDong' => 1,
        ]);

        $khach = KhachThue::create([
            'hoTen' => 'Khách Tự Sinh Phiếu Thu',
            'ngaySinh' => '1999-02-14',
            'gioiTinh' => 'NU',
            'soCCCD' => '079' . rand(100000000, 999999999),
            'soDienThoai' => '0904222888',
            'dangHoatDong' => 1,
        ]);

        $hd = HopDong::create([
            'maPhong' => $phong->maPhong,
            'maKhach' => $khach->maKhach,
            'soLuongNguoi' => 0,
            'ngayBatDau' => '2026-10-01',
            'giaThueChot' => 2800000,
            'tienDatCoc' => 2800000,
            'trangThaiHD' => HopDong::TRANG_THAI_HIEU_LUC,
        ]);

        $this->assertDatabaseMissing('PhieuThu', [
            'maHopDong' => $hd->maHopDong,
            'thang' => 12,
            'nam' => 2026,
        ]);

        $dvDien = DichVu::where('tenDichVu', 'Điện')->firstOrFail();
        $dvWifi = DichVu::where('tenDichVu', 'Wi-Fi')->firstOrFail();

        // Chốt dịch vụ khi chưa có phiếu thu thì phải tự tạo phiếu thu kỳ đó
        $this->actingAs($chuTro)->post('/su-dung-dich-vu/chot-so', [
            'maHopDong' => $hd->maHopDong,
            'thang' => 12,
            'nam' => 2026,
            'dichVu' => [
                $dvDien->maDichVu => [
                    'apDung' => 1,
                    'chiSoCu' => 50,
                    'chiSoMoi' => 90,
                    'donGiaApDung' => 3500,
                ],
                $dvWifi->maDichVu => [
                    'apDung' => 1,
                    'soLuong' => 1,
                    'donGiaApDung' => 100000,
                ],
            ],
        ])->assertRedirect('/su-dung-dich-vu?thang=12&nam=2026')
            ->assertSessionHas('thongBaoThanhCong');

        $phieuThuTuDong = PhieuThu::where('maHopDong', $hd->maHopDong)->theoKy(12, 2026)->first();
        $this->assertNotNull($phieuThuTuDong);
        $this->assertEquals(PhieuThu::TRANG_THAI_CHUA_THANH_TOAN, $phieuThuTuDong->trangThai);
        $this->assertEquals(2800000, (int) $phieuThuTuDong->tienPhong);
        $this->assertEquals(240000, (int) $phieuThuTuDong->tongTienDichVu);
        $this->assertEquals(3040000, (int) $phieuThuTuDong->tongTienPhaiTra);
    }

    public function test_thiet_lap_dich_vu_theo_phong_phan_biet_mien_phi_hop_dong_va_giu_nguyen_qua_cac_thang()
    {
        $chuTro = $this->layTaiKhoanChuTro();

        $phong = PhongTro::create([
            'soPhong' => 'P_DKDV_' . substr(uniqid(), -5),
            'soNguoiToiDa' => 2,
            'donGiaMacDinh' => 3100000,
            'trangThaiPhong' => PhongTro::TRANG_THAI_TRONG,
            'dangHoatDong' => 1,
        ]);

        $khach = KhachThue::create([
            'hoTen' => 'Khách Đăng Ký Dịch Vụ Phòng',
            'ngaySinh' => '1997-11-11',
            'gioiTinh' => 'NAM',
            'soCCCD' => '079' . rand(100000000, 999999999),
            'soDienThoai' => '0907123123',
            'dangHoatDong' => 1,
        ]);

        $hd = HopDong::create([
            'maPhong' => $phong->maPhong,
            'maKhach' => $khach->maKhach,
            'soLuongNguoi' => 0,
            'ngayBatDau' => '2026-10-01',
            'giaThueChot' => 3100000,
            'tienDatCoc' => 3100000,
            'trangThaiHD' => HopDong::TRANG_THAI_HIEU_LUC,
        ]);

        // Trang danh sách chỉ hiển thị bảng phòng, chưa load khung chi tiết
        $this->actingAs($chuTro)->get('/su-dung-dich-vu?thang=10&nam=2026')
            ->assertStatus(200)
            ->assertSee('id="bangDanhSachPhongDichVu"', false)
            ->assertDontSee('id="khungQuanLyDichVuPhong"', false);

        $dvDien = DichVu::where('tenDichVu', 'Điện')->firstOrFail();
        $dvWifi = DichVu::where('tenDichVu', 'Wi-Fi')->firstOrFail();
        $dvGiuXe = DichVu::where('tenDichVu', 'Giữ xe máy')->firstOrFail();
        $dvRac = DichVu::where('tenDichVu', 'Rác')->firstOrFail();

        // Đăng ký dịch vụ định kỳ: Wi-Fi miễn phí, giữ xe 2 chiếc, bỏ rác
        $this->actingAs($chuTro)->post('/su-dung-dich-vu/dang-ky', [
            'maHopDong' => $hd->maHopDong,
            'thang' => 10,
            'nam' => 2026,
            'dangKy' => [
                $dvDien->maDichVu => ['dangSuDung' => 1, 'soLuongDangKy' => 1, 'laMienPhi' => 0],
                $dvWifi->maDichVu => ['dangSuDung' => 1, 'soLuongDangKy' => 1, 'laMienPhi' => 1],
                $dvGiuXe->maDichVu => ['dangSuDung' => 1, 'soLuongDangKy' => 2, 'laMienPhi' => 0],
                $dvRac->maDichVu => ['dangSuDung' => 0, 'soLuongDangKy' => 1, 'laMienPhi' => 0],
            ],
        ])->assertRedirect("/su-dung-dich-vu?thang=10&nam=2026&maHopDong={$hd->maHopDong}")
            ->assertSessionHas('thongBaoThanhCong');

        $this->assertDatabaseHas('DangKyDichVu', [
            'maHopDong' => $hd->maHopDong,
            'maDichVu' => $dvWifi->maDichVu,
            'dangSuDung' => 1,
            'laMienPhi' => 1,
        ]);
        $this->assertDatabaseHas('DangKyDichVu', [
            'maHopDong' => $hd->maHopDong,
            'maDichVu' => $dvGiuXe->maDichVu,
            'dangSuDung' => 1,
            'soLuongDangKy' => 2,
            'laMienPhi' => 0,
        ]);

        // Sang kỳ sau cấu hình đăng ký phải giữ nguyên
        $resThangSau = $this->actingAs($chuTro)->get("/su-dung-dich-vu?thang=11&nam=2026&maHopDong={$hd->maHopDong}");
        $resThangSau->assertStatus(200)
            ->assertSee('id="khungQuanLyDichVuPhong"', false)
            ->assertSee('id="khungDangKyDichVuPhong"', false)
            ->assertSee('Miễn phí theo hợp đồng (0 đ)');

        // Dịch vụ miễn phí theo HĐ phải ép đơn giá và thành tiền về 0 dù request có gửi giá
        $this->actingAs($chuTro)->post('/su-dung-dich-vu/chot-so', [
            'maHopDong' => $hd->maHopDong,
            'thang' => 11,
            'nam' => 2026,
            'giuKhungPhong' => 1,
            'dichVu' => [
                $dvDien->maDichVu => [
                    'apDung' => 1,
                    'chiSoCu' => 10,
                    'chiSoMoi' => 30,
                    'donGiaApDung' => 3500,
                ],
                $dvWifi->maDichVu => [
                    'apDung' => 1,
                    'soLuong' => 1,
                    'laMienPhi' => 1,
                    'donGiaApDung' => 100000,
                ],
                $dvGiuXe->maDichVu => [
                    'apDung' => 1,
                    'soLuong' => 2,
                    'laMienPhi' => 0,
                    'donGiaApDung' => 100000,
                ],
            ],
        ])->assertRedirect("/su-dung-dich-vu?thang=11&nam=2026&maHopDong={$hd->maHopDong}")
            ->assertSessionHas('thongBaoThanhCong');

        $sdWifi = SuDungDichVu::where('maHopDong', $hd->maHopDong)
            ->where('maDichVu', $dvWifi->maDichVu)
            ->theoKy(11, 2026)
            ->firstOrFail();
        $this->assertEquals(1, (int) $sdWifi->laMienPhi);
        $this->assertEquals(0, (int) $sdWifi->donGiaApDung);
        $this->assertEquals(0, (int) $sdWifi->thanhTien);

        // Điện 70k + giữ xe 200k + Wi-Fi 0đ = 270k
        $phieuKy11 = PhieuThu::where('maHopDong', $hd->maHopDong)->theoKy(11, 2026)->firstOrFail();
        $this->assertEquals(270000, (int) $phieuKy11->tongTienDichVu);

        // Ngưng giữ xe ở kỳ sau không làm thay đổi phiếu thu kỳ 11/2026
        $this->actingAs($chuTro)->post('/su-dung-dich-vu/dang-ky', [
            'maHopDong' => $hd->maHopDong,
            'thang' => 12,
            'nam' => 2026,
            'dangKy' => [
                $dvGiuXe->maDichVu => ['dangSuDung' => 0, 'soLuongDangKy' => 2, 'laMienPhi' => 0],
            ],
        ])->assertSessionHas('thongBaoThanhCong');

        $dkGiuXe = DangKyDichVu::where('maHopDong', $hd->maHopDong)
            ->where('maDichVu', $dvGiuXe->maDichVu)
            ->firstOrFail();
        $this->assertEquals(0, (int) $dkGiuXe->dangSuDung);
        $this->assertEquals(270000, (int) $phieuKy11->fresh()->tongTienDichVu);
    }
}

