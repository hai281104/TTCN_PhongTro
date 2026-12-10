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

    public function test_tu_dong_ap_dich_vu_co_dinh_tu_danh_muc_va_chinh_sua_thu_cong_phieu_thu_khi_co_khieu_nai()
    {
        $chuTro = $this->layTaiKhoanChuTro();

        $phong = PhongTro::create([
            'soPhong' => 'P_KN_' . substr(uniqid(), -5),
            'soNguoiToiDa' => 2,
            'donGiaMacDinh' => 3000000,
            'trangThaiPhong' => PhongTro::TRANG_THAI_TRONG,
            'dangHoatDong' => 1,
        ]);

        $khach = KhachThue::create([
            'hoTen' => 'Khách Khiếu Nại Phiếu Thu',
            'ngaySinh' => '1998-09-09',
            'gioiTinh' => 'NAM',
            'soCCCD' => '079' . rand(100000000, 999999999),
            'soDienThoai' => '0906111333',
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

        $tongCoDinhDanhMuc = (int) DichVu::where('dangApDung', 1)
            ->where('loaiTinhPhi', DichVu::LOAI_CO_DINH)
            ->sum('donGia');
        $this->assertGreaterThan(0, $tongCoDinhDanhMuc);

        // 1. Lập phiếu thu với tùy chọn fallback dịch vụ cố định khi phòng chưa khai báo đăng ký dịch vụ
        $this->actingAs($chuTro)->post('/phieu-thu/lap-theo-ky', [
            'thang' => 12,
            'nam' => 2026,
            'maHopDong' => $hd->maHopDong,
            'tuDongApDichVuCoDinh' => 1,
        ])->assertRedirect('/phieu-thu?thang=12&nam=2026')
            ->assertSessionHas('thongBaoThanhCong');

        $phieuThu = PhieuThu::where('maHopDong', $hd->maHopDong)->theoKy(12, 2026)->firstOrFail();
        $this->assertEquals(3000000, (int) $phieuThu->tienPhong);
        $this->assertEquals($tongCoDinhDanhMuc, (int) $phieuThu->tongTienDichVu);

        // 2. Bắt buộc nhập lý do khi chỉnh sửa thủ công phiếu thu
        $this->actingAs($chuTro)->put("/phieu-thu/{$phieuThu->maPhieuThu}", [
            'tienPhong' => '2.800.000',
            'tienDieuChinh' => '-50.000',
            'lyDoDieuChinh' => '',
        ])->assertSessionHasErrors(['lyDoDieuChinh']);

        // 3. Chỉnh sửa thủ công thành công khi khách khiếu nại (lưu vào cột riêng tienDieuChinh để bảo toàn tuyệt đối)
        $giamTruDichVu = 80000 - $tongCoDinhDanhMuc;
        $this->actingAs($chuTro)->put("/phieu-thu/{$phieuThu->maPhieuThu}", [
            'tienPhong' => '2.800.000',
            'tienDieuChinh' => (string) $giamTruDichVu,
            'hanThanhToan' => '2027-01-10',
            'trangThai' => PhieuThu::TRANG_THAI_CHUA_THANH_TOAN,
            'lyDoDieuChinh' => 'Khấu trừ 200k sửa điều hòa và giảm phí dịch vụ theo khiếu nại',
        ])->assertRedirect('/phieu-thu?thang=12&nam=2026')
            ->assertSessionHas('thongBaoThanhCong');

        $phieuThu->refresh();
        $this->assertEquals(2800000, (int) $phieuThu->tienPhong);
        $this->assertEquals($tongCoDinhDanhMuc, (int) $phieuThu->tongTienDichVu);
        $this->assertEquals($giamTruDichVu, (int) $phieuThu->tienDieuChinh);
        $this->assertEquals(2880000, (int) $phieuThu->tongTienPhaiTra);
        $this->assertStringContainsString('[Điều chỉnh khiếu nại]:', $phieuThu->ghiChu);

        // 4. Lập lại hàng loạt toàn nhà trọ không làm mất số tiền đã điều chỉnh khiếu nại
        $this->actingAs($chuTro)->post('/phieu-thu/lap-theo-ky', [
            'thang' => 12,
            'nam' => 2026,
            'tuDongApDichVuCoDinh' => 1,
        ])->assertSessionHas('thongBaoThanhCong');

        $phieuThu->refresh();
        $this->assertEquals(2880000, (int) $phieuThu->tongTienPhaiTra);

        // 5. Xác nhận thanh toán vẫn giữ nguyên số tiền sau điều chỉnh khiếu nại và hiển thị rõ trên hóa đơn
        $this->actingAs($chuTro)->patch("/phieu-thu/{$phieuThu->maPhieuThu}/thanh-toan", [
            'phuongThucThanhToan' => 'TIEN_MAT',
            'ngayThanhToan' => '2026-12-28',
            'ghiChu' => 'Thu đủ sau khi giải quyết khiếu nại',
        ])->assertSessionHas('thongBaoThanhCong');

        $phieuThu->refresh();
        $this->assertEquals(PhieuThu::TRANG_THAI_DA_THANH_TOAN, $phieuThu->trangThai);
        $this->assertEquals(2880000, (int) $phieuThu->tongTienPhaiTra);

        $this->actingAs($chuTro)->get("/phieu-thu/{$phieuThu->maPhieuThu}/xuat-phieu?loai=hoa-don")
            ->assertStatus(200)
            ->assertSee('Điều chỉnh thủ công (giải quyết khiếu nại):')
            ->assertSee('2.880.000 đ');
    }

    public function test_phat_sinh_phieu_thu_hang_loat_theo_dich_vu_phong_va_chinh_sua_truc_tiep_khoan_muc_dich_vu()
    {
        $chuTro = $this->layTaiKhoanChuTro();

        $dvDien = DichVu::where('tenDichVu', 'Điện')->firstOrFail();
        $dvWifi = DichVu::where('tenDichVu', 'Wi-Fi')->firstOrFail();
        $dvRac = DichVu::where('tenDichVu', 'Rác')->firstOrFail();
        $dvGiuXe = DichVu::where('tenDichVu', 'Giữ xe máy')->firstOrFail();

        // Phòng 1: Wi-Fi miễn phí theo HĐ, Giữ xe 2 chiếc (200k), KHÔNG dùng Rác
        $phong1 = PhongTro::create([
            'soPhong' => 'P_BATCH1_' . substr(uniqid(), -4),
            'soNguoiToiDa' => 2,
            'donGiaMacDinh' => 3000000,
            'trangThaiPhong' => PhongTro::TRANG_THAI_TRONG,
            'dangHoatDong' => 1,
        ]);
        $khach1 = KhachThue::create([
            'hoTen' => 'Khách Lô Hàng Loạt 1',
            'ngaySinh' => '1996-03-12',
            'gioiTinh' => 'NAM',
            'soCCCD' => '079' . rand(100000000, 999999999),
            'soDienThoai' => '0908121212',
            'dangHoatDong' => 1,
        ]);
        $hd1 = HopDong::create([
            'maPhong' => $phong1->maPhong,
            'maKhach' => $khach1->maKhach,
            'soLuongNguoi' => 0,
            'ngayBatDau' => '2026-09-01',
            'giaThueChot' => 3000000,
            'tienDatCoc' => 3000000,
            'trangThaiHD' => HopDong::TRANG_THAI_HIEU_LUC,
        ]);

        DangKyDichVu::create([
            'maHopDong' => $hd1->maHopDong,
            'maDichVu' => $dvWifi->maDichVu,
            'soLuongDangKy' => 1,
            'laMienPhi' => 1,
            'dangSuDung' => 1,
        ]);
        DangKyDichVu::create([
            'maHopDong' => $hd1->maHopDong,
            'maDichVu' => $dvGiuXe->maDichVu,
            'soLuongDangKy' => 2,
            'laMienPhi' => 0,
            'dangSuDung' => 1,
        ]);

        // Phòng 2: Wi-Fi tính phí (100k) + Rác tính phí (30k), KHÔNG gửi xe máy
        $phong2 = PhongTro::create([
            'soPhong' => 'P_BATCH2_' . substr(uniqid(), -4),
            'soNguoiToiDa' => 2,
            'donGiaMacDinh' => 2700000,
            'trangThaiPhong' => PhongTro::TRANG_THAI_TRONG,
            'dangHoatDong' => 1,
        ]);
        $khach2 = KhachThue::create([
            'hoTen' => 'Khách Lô Hàng Loạt 2',
            'ngaySinh' => '1999-07-21',
            'gioiTinh' => 'NU',
            'soCCCD' => '079' . rand(100000000, 999999999),
            'soDienThoai' => '0908343434',
            'dangHoatDong' => 1,
        ]);
        $hd2 = HopDong::create([
            'maPhong' => $phong2->maPhong,
            'maKhach' => $khach2->maKhach,
            'soLuongNguoi' => 0,
            'ngayBatDau' => '2026-09-01',
            'giaThueChot' => 2700000,
            'tienDatCoc' => 2700000,
            'trangThaiHD' => HopDong::TRANG_THAI_HIEU_LUC,
        ]);

        DangKyDichVu::create([
            'maHopDong' => $hd2->maHopDong,
            'maDichVu' => $dvWifi->maDichVu,
            'soLuongDangKy' => 1,
            'laMienPhi' => 0,
            'dangSuDung' => 1,
        ]);
        DangKyDichVu::create([
            'maHopDong' => $hd2->maHopDong,
            'maDichVu' => $dvRac->maDichVu,
            'soLuongDangKy' => 1,
            'laMienPhi' => 0,
            'dangSuDung' => 1,
        ]);

        // 1. Chạy phát sinh phiếu thu tự động hàng loạt cuối tháng (không truyền maHopDong) cho kỳ 01/2027
        $this->actingAs($chuTro)->post('/phieu-thu/lap-theo-ky', [
            'thang' => 1,
            'nam' => 2027,
        ])->assertRedirect('/phieu-thu?thang=1&nam=2027')
            ->assertSessionHas('thongBaoThanhCong');

        $phieu1 = PhieuThu::where('maHopDong', $hd1->maHopDong)->theoKy(1, 2027)->firstOrFail();
        $phieu2 = PhieuThu::where('maHopDong', $hd2->maHopDong)->theoKy(1, 2027)->firstOrFail();

        // Phòng 1: Giữ xe 2 * 100k = 200k, Wi-Fi miễn phí = 0đ, Rác không đăng ký nên không bị áp nhầm
        $giaGiuXe = (int) $dvGiuXe->donGia;
        $giaWifi = (int) $dvWifi->donGia;
        $giaRac = (int) $dvRac->donGia;

        $this->assertEquals(2 * $giaGiuXe, (int) $phieu1->tongTienDichVu);
        $this->assertDatabaseMissing('SuDungDichVu', [
            'maHopDong' => $hd1->maHopDong,
            'maDichVu' => $dvRac->maDichVu,
            'thang' => 1,
            'nam' => 2027,
        ]);

        // Phòng 2: Wi-Fi + Rác, không bị tính tiền Giữ xe máy
        $this->assertEquals($giaWifi + $giaRac, (int) $phieu2->tongTienDichVu);
        $this->assertDatabaseMissing('SuDungDichVu', [
            'maHopDong' => $hd2->maHopDong,
            'maDichVu' => $dvGiuXe->maDichVu,
            'thang' => 1,
            'nam' => 2027,
        ]);

        // 2. Mở giao diện chỉnh sửa trực tiếp Phiếu thu của Phòng 1 để xử lý khiếu nại:
        //    Khách báo đã ngưng gửi xe trước kỳ chốt -> bỏ dòng Giữ xe máy + đồng bộ ngưng cho tháng sau + giảm trừ 100.000 đ
        $this->actingAs($chuTro)->get("/phieu-thu/{$phieu1->maPhieuThu}/chinh-sua")
            ->assertStatus(200)
            ->assertSee('Chỉnh sửa trực tiếp Phiếu thu', false)
            ->assertSee('id="bieuMauChinhSuaTrucTiepPhieu"', false);

        $this->actingAs($chuTro)->put("/phieu-thu/{$phieu1->maPhieuThu}", [
            'tienPhong' => '3.000.000',
            'tienDieuChinh' => '-100.000',
            'lyDoDieuChinh' => 'Gỡ dịch vụ giữ xe khách đã ngưng trước kỳ chốt và giảm trừ 100k sửa vòi nước',
            'capNhatDangKyPhong' => 1,
            'dichVuPhieu' => [
                $dvWifi->maDichVu => [
                    'apDung' => 1,
                    'soLuong' => 1,
                    'laMienPhi' => 1,
                    'donGiaApDung' => 0,
                ],
                $dvGiuXe->maDichVu => [
                    'apDung' => 0,
                    'soLuong' => 0,
                    'laMienPhi' => 0,
                ],
            ],
        ])->assertRedirect('/phieu-thu?thang=1&nam=2027')
            ->assertSessionHas('thongBaoThanhCong');

        // Dòng Giữ xe đã bị gỡ khỏi phiếu thu kỳ 01/2027 và ngưng luôn trong DangKyDichVu cho các tháng sau
        $this->assertDatabaseMissing('SuDungDichVu', [
            'maHopDong' => $hd1->maHopDong,
            'maDichVu' => $dvGiuXe->maDichVu,
            'thang' => 1,
            'nam' => 2027,
        ]);
        $this->assertDatabaseHas('DangKyDichVu', [
            'maHopDong' => $hd1->maHopDong,
            'maDichVu' => $dvGiuXe->maDichVu,
            'dangSuDung' => 0,
        ]);

        $phieu1->refresh();
        $this->assertEquals(0, (int) $phieu1->tongTienDichVu);
        $this->assertEquals(-100000, (int) $phieu1->tienDieuChinh);
        $this->assertEquals(2900000, (int) $phieu1->tongTienPhaiTra);

        // 3. Kể cả khi chốt thêm chỉ số Điện sau đó, trigger CSDL chỉ cộng tongTienDichVu chứ KHÔNG làm mất khoản giảm trừ khiếu nại (-100k)
        SuDungDichVu::create([
            'maHopDong' => $hd1->maHopDong,
            'maDichVu' => $dvDien->maDichVu,
            'thang' => 1,
            'nam' => 2027,
            'chiSoCu' => 200,
            'chiSoMoi' => 240,
            'soLuong' => 40,
            'donGiaApDung' => 3500,
        ]);

        $phieu1->refresh();
        $this->assertEquals(140000, (int) $phieu1->tongTienDichVu);
        $this->assertEquals(-100000, (int) $phieu1->tienDieuChinh);
        $this->assertEquals(3040000, (int) $phieu1->tongTienPhaiTra);
    }

    public function test_them_sua_xoa_khoan_phat_sinh_ngoai_danh_muc_rieng_cho_tung_phieu_thu()
    {
        $chuTro = $this->layTaiKhoanChuTro();

        $phong = PhongTro::create([
            'soPhong' => 'P_KPS_' . substr(uniqid(), -5),
            'soNguoiToiDa' => 2,
            'donGiaMacDinh' => 3000000,
            'trangThaiPhong' => PhongTro::TRANG_THAI_TRONG,
            'dangHoatDong' => 1,
        ]);
        $khach = KhachThue::create([
            'hoTen' => 'Khách Phát Sinh Lẻ',
            'ngaySinh' => '1997-05-05',
            'gioiTinh' => 'NAM',
            'soCCCD' => '079' . rand(100000000, 999999999),
            'soDienThoai' => '0909887766',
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
            'thang' => 2,
            'nam' => 2027,
            'tienPhong' => 3000000,
            'tongTienDichVu' => 0,
            'trangThai' => PhieuThu::TRANG_THAI_CHUA_THANH_TOAN,
        ]);

        $soDichVuDanhMucTruoc = DichVu::count();

        // 1. Màn hình chỉnh sửa hiển thị khung Khoản phát sinh ngoài danh mục
        $this->actingAs($chuTro)->get("/phieu-thu/{$phieuThu->maPhieuThu}/chinh-sua")
            ->assertStatus(200)
            ->assertSee('id="khungKhoanPhatSinhPhieu"', false)
            ->assertSee('id="nutThemKhoanPhatSinh"', false);

        // 2. Thêm 2 khoản phát sinh lẻ không có trong Danh mục dịch vụ
        $this->actingAs($chuTro)->put("/phieu-thu/{$phieuThu->maPhieuThu}", [
            'tienPhong' => '3000000',
            'tienDieuChinh' => '0',
            'lyDoDieuChinh' => 'Bổ sung chi phí sửa chữa phát sinh tháng 02/2027',
            'coGuiKhoanPhatSinh' => 1,
            'khoanPhatSinh' => [
                [
                    'tenKhoan' => 'Thay ổ khóa cửa chính',
                    'donViTinh' => 'bộ',
                    'soLuong' => 1,
                    'donGia' => 180000,
                    'ghiChu' => 'Khách làm mất chìa khóa',
                ],
                [
                    'tenKhoan' => 'Thay bóng đèn LED',
                    'donViTinh' => 'bóng',
                    'soLuong' => 2,
                    'donGia' => 45000,
                    'ghiChu' => 'Phòng tắm và ban công',
                ],
            ],
        ])->assertRedirect('/phieu-thu?thang=2&nam=2027')
            ->assertSessionHas('thongBaoThanhCong');

        // Không làm tăng số lượng dịch vụ trong Danh mục dịch vụ chung
        $this->assertEquals($soDichVuDanhMucTruoc, DichVu::count());

        $phieuThu->refresh();
        $this->assertEquals(270000, (int) $phieuThu->tongTienPhatSinh);
        $this->assertEquals(3270000, (int) $phieuThu->tongTienPhaiTra);

        // 3. Bảng danh sách phiếu thu chỉ hiện tóm tắt gọn (không nhồi chi tiết từng khoản vào bảng), bấm xem chi tiết mới tải đầy đủ
        $this->actingAs($chuTro)->get('/phieu-thu?thang=2&nam=2027')
            ->assertStatus(200)
            ->assertSee('Phát sinh: +270.000 đ')
            ->assertSee('data-xem-chi-tiet-phieu="' . $phieuThu->maPhieuThu . '"', false)
            ->assertDontSee('Thay ổ khóa cửa chính')
            ->assertDontSee('Thay bóng đèn LED');

        $this->actingAs($chuTro)->getJson("/phieu-thu/{$phieuThu->maPhieuThu}/chi-tiet")
            ->assertStatus(200)
            ->assertJson([
                'thanhCong' => true,
                'duLieu' => [
                    'maPhieuThu' => $phieuThu->maPhieuThu,
                    'tongTienPhatSinh' => 270000,
                    'tongTienPhaiTra' => 3270000,
                ],
            ])
            ->assertJsonFragment(['tenKhoan' => 'Thay ổ khóa cửa chính', 'thanhTien' => 180000])
            ->assertJsonFragment(['tenKhoan' => 'Thay bóng đèn LED', 'thanhTien' => 90000]);

        $this->actingAs($chuTro)->get("/phieu-thu/{$phieuThu->maPhieuThu}/xuat-phieu")
            ->assertStatus(200)
            ->assertSee('Thay ổ khóa cửa chính')
            ->assertSee('Thay bóng đèn LED')
            ->assertSee('Ngoài danh mục')
            ->assertSee('Khoản phát sinh ngoài danh mục:')
            ->assertSee('3.270.000 đ');

        // 4. Chốt thêm dịch vụ danh mục (Điện) không làm mất tổng khoản phát sinh ngoài danh mục
        $dvDien = DichVu::where('tenDichVu', 'Điện')->firstOrFail();
        SuDungDichVu::create([
            'maHopDong' => $hd->maHopDong,
            'maDichVu' => $dvDien->maDichVu,
            'thang' => 2,
            'nam' => 2027,
            'chiSoCu' => 10,
            'chiSoMoi' => 30,
            'soLuong' => 20,
            'donGiaApDung' => 3500,
        ]);

        $phieuThu->refresh();
        $this->assertEquals(70000, (int) $phieuThu->tongTienDichVu);
        $this->assertEquals(270000, (int) $phieuThu->tongTienPhatSinh);
        $this->assertEquals(3340000, (int) $phieuThu->tongTienPhaiTra);

        // 5. Xóa bớt 1 khoản phát sinh trên phiếu thu -> tự cập nhật lại tổng tiền
        $this->actingAs($chuTro)->put("/phieu-thu/{$phieuThu->maPhieuThu}", [
            'tienPhong' => '3000000',
            'tienDieuChinh' => '0',
            'lyDoDieuChinh' => 'Bỏ khoản thay bóng đèn do chủ trọ hỗ trợ',
            'coGuiKhoanPhatSinh' => 1,
            'khoanPhatSinh' => [
                [
                    'tenKhoan' => 'Thay ổ khóa cửa chính',
                    'donViTinh' => 'bộ',
                    'soLuong' => 1,
                    'donGia' => 180000,
                    'ghiChu' => 'Khách làm mất chìa khóa',
                ],
            ],
        ])->assertRedirect('/phieu-thu?thang=2&nam=2027');

        $phieuThu->refresh();
        $this->assertEquals(180000, (int) $phieuThu->tongTienPhatSinh);
        $this->assertEquals(3250000, (int) $phieuThu->tongTienPhaiTra);
    }
}
