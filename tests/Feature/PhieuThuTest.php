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

class PhieuThuTest extends TestCase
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

    public function test_chua_dang_nhap_va_khach_thue_khong_the_truy_cap_phieu_thu()
    {
        $this->get('/phieu-thu')->assertRedirect('/dang-nhap');

        $khach = $this->layTaiKhoanKhachThue();
        $this->actingAs($khach)->get('/phieu-thu')->assertStatus(403);
    }

    public function test_chu_tro_lap_phieu_thu_xuat_phieu_bao_xac_nhan_thanh_toan_va_xuat_hoa_don()
    {
        $chuTro = $this->layTaiKhoanChuTro();

        // 1. Xem danh sách phiếu thu mặc định kèm thanh chuyển tab cụm Dịch vụ
        $this->actingAs($chuTro)->get('/phieu-thu')
            ->assertStatus(200)
            ->assertSee('id="thanhTabDichVu"', false)
            ->assertSee('Quản Lý Phiếu Thu');

        // 2. Tạo phòng + khách + hợp đồng hiệu lực
        $phong = PhongTro::create([
            'soPhong' => 'P_PT_' . substr(uniqid(), -5),
            'soNguoiToiDa' => 2,
            'donGiaMacDinh' => 3500000,
            'trangThaiPhong' => PhongTro::TRANG_THAI_TRONG,
            'dangHoatDong' => 1,
        ]);

        $khach = KhachThue::create([
            'hoTen' => 'Khách Phiếu Thu Test',
            'ngaySinh' => '1997-04-04',
            'gioiTinh' => 'NAM',
            'soCCCD' => '079' . rand(100000000, 999999999),
            'soDienThoai' => '0908333444',
            'dangHoatDong' => 1,
        ]);

        $hd = HopDong::create([
            'maPhong' => $phong->maPhong,
            'maKhach' => $khach->maKhach,
            'soLuongNguoi' => 0,
            'ngayBatDau' => '2026-10-01',
            'giaThueChot' => 3500000,
            'tienDatCoc' => 3500000,
            'trangThaiHD' => HopDong::TRANG_THAI_HIEU_LUC,
        ]);

        $dvDien = DichVu::where('tenDichVu', 'Điện')->firstOrFail();
        $dvWifi = DichVu::where('tenDichVu', 'Wi-Fi')->firstOrFail();

        // Ghi nhận sử dụng dịch vụ cho kỳ 12/2026: 50 kWh x 3500 = 175.000 + Wi-Fi 100.000 = 275.000
        SuDungDichVu::create([
            'maHopDong' => $hd->maHopDong,
            'maDichVu' => $dvDien->maDichVu,
            'thang' => 12,
            'nam' => 2026,
            'chiSoCu' => 100,
            'chiSoMoi' => 150,
            'soLuong' => 50,
            'donGiaApDung' => 3500,
        ]);
        SuDungDichVu::create([
            'maHopDong' => $hd->maHopDong,
            'maDichVu' => $dvWifi->maDichVu,
            'thang' => 12,
            'nam' => 2026,
            'soLuong' => 1,
            'donGiaApDung' => 100000,
        ]);

        // 3. Lập phiếu thu kỳ 12/2026 -> tự gom Tiền phòng + Dịch vụ ở trạng thái CHUA_THANH_TOAN
        $this->actingAs($chuTro)->post('/phieu-thu/lap-theo-ky', [
            'thang' => 12,
            'nam' => 2026,
            'maHopDong' => $hd->maHopDong,
            'hanThanhToan' => '2027-01-05',
        ])->assertRedirect('/phieu-thu?thang=12&nam=2026')
            ->assertSessionHas('thongBaoThanhCong');

        $phieuThu = PhieuThu::where('maHopDong', $hd->maHopDong)->theoKy(12, 2026)->firstOrFail();
        $this->assertEquals(PhieuThu::TRANG_THAI_CHUA_THANH_TOAN, $phieuThu->trangThai);
        $this->assertEquals(3500000, (int) $phieuThu->tienPhong);
        $this->assertEquals(275000, (int) $phieuThu->tongTienDichVu);
        $this->assertEquals(3775000, (int) $phieuThu->tongTienPhaiTra);

        // 4. Khi chưa thanh toán -> xuất dưới dạng Phiếu thông báo tiền trọ
        $this->actingAs($chuTro)->get("/phieu-thu/{$phieuThu->maPhieuThu}/xuat-phieu")
            ->assertStatus(200)
            ->assertSee('PHIẾU THÔNG BÁO TIỀN TRỌ HÀNG THÁNG')
            ->assertSee('CHƯA THANH TOÁN')
            ->assertDontSee('HÓA ĐƠN THU TIỀN PHÒNG &amp; DỊCH VỤ', false);

        // 5. Khách trả tiền -> xác nhận chuyển DA_THANH_TOAN và ghi nhận ngayThanhToan
        $this->actingAs($chuTro)->patch("/phieu-thu/{$phieuThu->maPhieuThu}/thanh-toan", [
            'phuongThucThanhToan' => 'CHUYEN_KHOAN',
            'ngayThanhToan' => '2026-12-05',
            'ghiChu' => 'Khách đã chuyển khoản VCB',
        ])->assertRedirect('/phieu-thu?thang=12&nam=2026')
            ->assertSessionHas('thongBaoThanhCong');

        $phieuThu->refresh();
        $this->assertEquals(PhieuThu::TRANG_THAI_DA_THANH_TOAN, $phieuThu->trangThai);
        $this->assertEquals('CHUYEN_KHOAN', $phieuThu->phuongThucThanhToan);
        $this->assertEquals('2026-12-05', $phieuThu->ngayThanhToan->format('Y-m-d'));

        // 6. Sau khi đã thanh toán -> xuất Hóa đơn từ phiếu thu
        $this->actingAs($chuTro)->get("/phieu-thu/{$phieuThu->maPhieuThu}/xuat-phieu?loai=hoa-don")
            ->assertStatus(200)
            ->assertSee('HÓA ĐƠN THU TIỀN PHÒNG &amp; DỊCH VỤ', false)
            ->assertSee('ĐÃ THANH TOÁN');

        // 7. Chặn xóa phiếu thu đã thanh toán
        $this->actingAs($chuTro)->delete("/phieu-thu/{$phieuThu->maPhieuThu}")
            ->assertSessionHas('thongBaoLoi');
        $this->assertDatabaseHas('PhieuThu', ['maPhieuThu' => $phieuThu->maPhieuThu]);

        // 8. Cho phép xóa phiếu thu chưa thanh toán
        $phieuChuaThu = PhieuThu::create([
            'maHopDong' => $hd->maHopDong,
            'thang' => 11,
            'nam' => 2026,
            'tienPhong' => 3500000,
            'tongTienDichVu' => 0,
            'trangThai' => PhieuThu::TRANG_THAI_CHUA_THANH_TOAN,
        ]);

        $this->actingAs($chuTro)->delete("/phieu-thu/{$phieuChuaThu->maPhieuThu}")
            ->assertRedirect('/phieu-thu?thang=11&nam=2026')
            ->assertSessionHas('thongBaoThanhCong');
        $this->assertDatabaseMissing('PhieuThu', ['maPhieuThu' => $phieuChuaThu->maPhieuThu]);
    }
}

