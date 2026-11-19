<?php

namespace Tests\Feature;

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

        // 1. Xem trang danh mục dịch vụ có đầy đủ các nhóm mẫu và thanh 3 tab quy trình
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

        // 2. Thêm mới một dịch vụ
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

        // 3. Tăng đơn giá Điện nhưng bản ghi SuDungDichVu cũ vẫn giữ nguyên donGiaApDung cũ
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

        // 4. Chặn xóa dịch vụ đã có dữ liệu sử dụng, nhưng cho phép xóa dịch vụ mới chưa dùng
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

        // 1. Xem trang sử dụng dịch vụ có thanh chuyển tab cụm Dịch vụ
        $this->actingAs($chuTro)->get('/su-dung-dich-vu')
            ->assertStatus(200)
            ->assertSee('id="thanhTabDichVu"', false)
            ->assertSee('Quản Lý Sử Dụng Dịch Vụ');

        // 2. Tạo phòng + hợp đồng + phiếu thu chưa thanh toán để test chốt sổ kỳ 11/2026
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

        // 3. Chặn khi chỉ số mới < chỉ số cũ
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

        // 4. Chốt sổ hợp lệ cho cả 3 loại tính phí cùng lúc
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

        // 5. Khi phiếu thu đã thanh toán -> chặn chỉnh sửa dịch vụ kỳ đó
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
}

