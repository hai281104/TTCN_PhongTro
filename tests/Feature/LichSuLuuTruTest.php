<?php

namespace Tests\Feature;

use App\Models\HopDong;
use App\Models\KhachThue;
use App\Models\LichSuCuTru;
use App\Models\NguoiDung;
use App\Models\PhongTro;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class LichSuLuuTruTest extends TestCase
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

    public function test_phan_quyen_va_khong_tai_toan_bo_du_lieu_khi_moi_mo_trang()
    {
        $this->get('/lich-su-luu-tru')->assertRedirect('/dang-nhap');

        $khach = $this->layTaiKhoanKhachThue();
        $this->actingAs($khach)->get('/lich-su-luu-tru')->assertStatus(403);

        $chuTro = $this->layTaiKhoanChuTro();

        // Mở trang không kèm bộ lọc -> KHÔNG tải toàn bộ lịch sử (No Load All)
        $phanHoi = $this->actingAs($chuTro)->get('/lich-su-luu-tru');
        $phanHoi->assertStatus(200)
            ->assertSee('Quản Lý &amp; Tra Cứu Lịch Sử Khách Thuê', false)
            ->assertSee('id="boLocLichSuLuuTru"', false)
            ->assertSee('id="trangThaiChuaTraCuu"', false)
            ->assertDontSee('id="khungBangLichSuLuuTru"', false)
            ->assertDontSee('Đặng Thu Hằng');
    }

    public function test_bo_loc_tim_kiem_gan_dung_cccd_gioi_tinh_do_tuoi_va_xem_chi_tiet_lich_su_nguoi_o_chung()
    {
        $chuTro = $this->layTaiKhoanChuTro();

        $phongA = PhongTro::create([
            'soPhong' => 'PA_' . substr(uniqid(), -4),
            'tang' => 'Tầng 1',
            'soNguoiToiDa' => 4,
            'donGiaMacDinh' => 2800000,
            'trangThaiPhong' => PhongTro::TRANG_THAI_TRONG,
            'dangHoatDong' => 1,
        ]);

        $phongB = PhongTro::create([
            'soPhong' => 'PB_' . substr(uniqid(), -4),
            'tang' => 'Tầng 3',
            'soNguoiToiDa' => 3,
            'donGiaMacDinh' => 3400000,
            'trangThaiPhong' => PhongTro::TRANG_THAI_TRONG,
            'dangHoatDong' => 1,
        ]);

        $daiDienA = KhachThue::create([
            'hoTen' => 'Trần Đại Diện Phòng A',
            'ngaySinh' => '1994-01-10',
            'gioiTinh' => 'NAM',
            'soCCCD' => '079' . rand(100000000, 999999999),
            'soDienThoai' => '0905111222',
            'dangHoatDong' => 1,
        ]);

        $banOChungGiaoThoiGian = KhachThue::create([
            'hoTen' => 'Võ Bạn Cùng Phòng Đợt Một',
            'ngaySinh' => '1997-06-15',
            'gioiTinh' => 'NAM',
            'soCCCD' => '079' . rand(100000000, 999999999),
            'soDienThoai' => '0905333444',
            'dangHoatDong' => 1,
        ]);

        $nguoiKhongGiaoThoiGian = KhachThue::create([
            'hoTen' => 'Phạm Người Vào Sau Không Chung',
            'ngaySinh' => '2001-09-09',
            'gioiTinh' => 'NU',
            'soCCCD' => '079' . rand(100000000, 999999999),
            'soDienThoai' => '0905666777',
            'dangHoatDong' => 1,
        ]);

        $ngaySinh27Tuoi = Carbon::today()->subYears(27)->subDays(10)->toDateString();
        $cccdTraCuu = '052' . rand(100000000, 999999999);
        $khachHanhTrinh = KhachThue::create([
            'hoTen' => 'Lê Minh Nhật Ký Lưu Trú',
            'ngaySinh' => $ngaySinh27Tuoi,
            'gioiTinh' => 'NU',
            'soCCCD' => $cccdTraCuu,
            'soDienThoai' => '0987654321',
            'diaChi' => 'Quy Nhơn, Bình Định',
            'ngheNghiep' => 'Kiến trúc sư nội thất',
            'dangHoatDong' => 1,
        ]);

        $hdA = HopDong::create([
            'maPhong' => $phongA->maPhong,
            'maKhach' => $daiDienA->maKhach,
            'soLuongNguoi' => 0,
            'ngayBatDau' => '2026-01-01',
            'giaThueChot' => 2800000,
            'tienDatCoc' => 2800000,
            'trangThaiHD' => HopDong::TRANG_THAI_HIEU_LUC,
        ]);

        LichSuCuTru::create([
            'maHopDong' => $hdA->maHopDong,
            'maKhach' => $daiDienA->maKhach,
            'ngayVaoO' => '2026-01-01',
            'ngayRoiDi' => null,
            'quanHeVoiNguoiKy' => 'Người đại diện',
        ]);

        // Đợt 1 của khách cần tra cứu: ở Phòng A từ 01/02/2026 đến 30/04/2026
        LichSuCuTru::create([
            'maHopDong' => $hdA->maHopDong,
            'maKhach' => $khachHanhTrinh->maKhach,
            'ngayVaoO' => '2026-02-01',
            'ngayRoiDi' => '2026-04-30',
            'quanHeVoiNguoiKy' => 'Đồng nghiệp',
        ]);

        // Bạn ở chung có thời gian giao nhau (10/02/2026 -> 20/05/2026)
        LichSuCuTru::create([
            'maHopDong' => $hdA->maHopDong,
            'maKhach' => $banOChungGiaoThoiGian->maKhach,
            'ngayVaoO' => '2026-02-10',
            'ngayRoiDi' => '2026-05-20',
            'quanHeVoiNguoiKy' => 'Bạn cùng phòng',
        ]);

        // Người vào ở từ 01/06/2026 -> 01/08/2026 (sau khi khách đã rời Phòng A, không giao thời gian)
        LichSuCuTru::create([
            'maHopDong' => $hdA->maHopDong,
            'maKhach' => $nguoiKhongGiaoThoiGian->maKhach,
            'ngayVaoO' => '2026-06-01',
            'ngayRoiDi' => '2026-08-01',
            'quanHeVoiNguoiKy' => 'Em họ',
        ]);

        // Đợt 2 của khách cần tra cứu: đứng tên thuê chính tại Phòng B từ 01/05/2026 đến hiện tại
        $hdB = HopDong::create([
            'maPhong' => $phongB->maPhong,
            'maKhach' => $khachHanhTrinh->maKhach,
            'soLuongNguoi' => 0,
            'ngayBatDau' => '2026-05-01',
            'giaThueChot' => 3400000,
            'tienDatCoc' => 3400000,
            'trangThaiHD' => HopDong::TRANG_THAI_HIEU_LUC,
        ]);

        LichSuCuTru::create([
            'maHopDong' => $hdB->maHopDong,
            'maKhach' => $khachHanhTrinh->maKhach,
            'ngayVaoO' => '2026-05-01',
            'ngayRoiDi' => null,
            'quanHeVoiNguoiKy' => 'Người đại diện',
        ]);

        // 1. Tìm kiếm gần đúng theo tên + CCCD + giới tính Nữ + độ tuổi 26..28 -> Khớp đúng khách 27 tuổi
        $resTimKiem = $this->actingAs($chuTro)->get('/lich-su-luu-tru?' . http_build_query([
            'hoTen' => 'Nhật Ký',
            'soCCCD' => substr($cccdTraCuu, 0, 8),
            'gioiTinh' => 'NU',
            'tuTuoi' => 26,
            'denTuoi' => 28,
        ]));

        $resTimKiem->assertStatus(200)
            ->assertSee('id="khungBangLichSuLuuTru"', false)
            ->assertSee('Lê Minh Nhật Ký Lưu Trú')
            ->assertSee($cccdTraCuu)
            ->assertSee('27 tuổi')
            ->assertSee('Phòng ' . $phongA->soPhong)
            ->assertSee('Phòng ' . $phongB->soPhong)
            ->assertSee("/lich-su-luu-tru/{$khachHanhTrinh->maKhach}");

        // 2. Kiểm tra bộ lọc độ tuổi ngoài khoảng (35..45 tuổi) loại bỏ chính xác khách 27 tuổi
        $this->actingAs($chuTro)->get('/lich-su-luu-tru?' . http_build_query([
            'hoTen' => 'Nhật Ký',
            'tuTuoi' => 35,
            'denTuoi' => 45,
        ]))->assertStatus(200)
            ->assertDontSee('Lê Minh Nhật Ký Lưu Trú');

        // 3. Từ kết quả tìm kiếm, chọn khách thuê để xem trang chi tiết lịch sử lưu trú đầy đủ
        $resChiTiet = $this->actingAs($chuTro)->get("/lich-su-luu-tru/{$khachHanhTrinh->maKhach}");
        $resChiTiet->assertStatus(200)
            ->assertSee('id="danhSachDotLuuTruChiTiet"', false)
            ->assertSee('Lê Minh Nhật Ký Lưu Trú')
            ->assertSee('Phòng ' . $phongA->soPhong)
            ->assertSee('Phòng ' . $phongB->soPhong)
            ->assertSee('01/02/2026')
            ->assertSee('30/04/2026')
            ->assertSee('01/05/2026')
            ->assertSee('Hiện tại')
            // Hiển thị đúng những người đã ở chung trong cùng khoảng thời gian ở Phòng A
            ->assertSee('Trần Đại Diện Phòng A')
            ->assertSee('Võ Bạn Cùng Phòng Đợt Một')
            ->assertSee('10/02/2026 đến 30/04/2026')
            // Không hiển thị người vào ở sau khi khách đã chuyển đi
            ->assertDontSee('Phạm Người Vào Sau Không Chung');
    }
}
