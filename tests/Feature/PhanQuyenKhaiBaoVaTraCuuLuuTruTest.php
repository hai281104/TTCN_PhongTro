<?php

namespace Tests\Feature;

use App\Models\HopDong;
use App\Models\KhaiBaoNguoiOCung;
use App\Models\KhachThue;
use App\Models\LichSuCuTru;
use App\Models\NguoiDung;
use App\Models\PhongTro;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PhanQuyenKhaiBaoVaTraCuuLuuTruTest extends TestCase
{
    use DatabaseTransactions;

    private function layChuTro()
    {
        return NguoiDung::firstOrCreate(
            ['email' => 'chutro@example.com'],
            [
                'matKhau' => Hash::make('123456'),
                'vaiTro' => 'CHU_TRO',
                'dangHoatDong' => 1,
            ]
        );
    }

    private function taoPhongVaDaiDien($sucChua = 4)
    {
        $phong = PhongTro::create([
            'soPhong' => 'P_PQ_' . substr(uniqid(), -5),
            'tang' => 'Tầng 2',
            'soNguoiToiDa' => $sucChua,
            'donGiaMacDinh' => 3500000,
            'trangThaiPhong' => PhongTro::TRANG_THAI_TRONG,
            'dangHoatDong' => 1,
        ]);

        $tkDaiDien = NguoiDung::create([
            'email' => 'daidien_' . substr(uniqid(), -6) . '@example.com',
            'matKhau' => Hash::make('matkhau123'),
            'vaiTro' => 'KHACH_THUE',
            'dangHoatDong' => 1,
        ]);

        $daiDien = KhachThue::create([
            'maNguoiDung' => $tkDaiDien->maNguoiDung,
            'hoTen' => 'Nguyễn Đứng Tên ' . substr(uniqid(), -4),
            'ngaySinh' => '1994-06-15',
            'gioiTinh' => 'NAM',
            'soCCCD' => '079' . rand(100000000, 999999999),
            'soDienThoai' => '090' . rand(1000000, 9999999),
            'choPhepTuKhaiBao' => 1,
            'dangHoatDong' => 1,
        ]);

        $hopDong = HopDong::create([
            'maPhong' => $phong->maPhong,
            'maKhach' => $daiDien->maKhach,
            'soLuongNguoi' => 0,
            'ngayBatDau' => '2026-01-01',
            'giaThueChot' => 3500000,
            'tienDatCoc' => 3500000,
            'trangThaiHD' => HopDong::TRANG_THAI_HIEU_LUC,
        ]);

        LichSuCuTru::create([
            'maHopDong' => $hopDong->maHopDong,
            'maKhach' => $daiDien->maKhach,
            'ngayVaoO' => '2026-01-01',
            'ngayRoiDi' => null,
            'quanHeVoiNguoiKy' => 'Người đại diện',
        ]);

        return compact('phong', 'tkDaiDien', 'daiDien', 'hopDong');
    }

    public function test_nut_them_nhanh_khach_moi_co_mat_tai_tat_ca_man_hinh_chon_nguoi_o_cung()
    {
        $chuTro = $this->layChuTro();
        $bo = $this->taoPhongVaDaiDien(3);
        $hd = $bo['hopDong'];

        $this->actingAs($chuTro)->get('/hop-dong')
            ->assertStatus(200)
            ->assertSee('id="nutMoThemNhanhOCungTaoHD"', false)
            ->assertSee('data-mo-them-nhanh-khach="maKhachOCungTaoHDTam"', false)
            ->assertSee('id="modalThemNhanhKhach"', false);

        $this->actingAs($chuTro)->get("/hop-dong/{$hd->maHopDong}")
            ->assertStatus(200)
            ->assertSee('data-mo-them-nhanh-khach="maKhachOCungCT"', false)
            ->assertSee('id="modalThemNhanhKhach"', false);

        $this->actingAs($chuTro)->get("/hop-dong/{$hd->maHopDong}/chinh-sua")
            ->assertStatus(200)
            ->assertSee('data-mo-them-nhanh-khach="maKhachOCungCT"', false)
            ->assertSee('id="modalThemNhanhKhach"', false);

        $this->actingAs($chuTro)->get('/khach-o-cung')
            ->assertStatus(200)
            ->assertSee('data-mo-them-nhanh-khach="maKhachOCungThem"', false)
            ->assertSee('id="modalThemNhanhKhach"', false);
    }

    public function test_tra_cuu_lich_su_luu_tru_phuc_vu_cong_an_tra_loi_ro_co_khong_va_khoang_thoi_gian()
    {
        $chuTro = $this->layChuTro();
        $bo = $this->taoPhongVaDaiDien(4);
        $phong = $bo['phong'];
        $hd = $bo['hopDong'];

        $cccdDaO = '048' . rand(100000000, 999999999);
        $nguoiDaTungO = KhachThue::create([
            'hoTen' => 'Phạm Kiểm Tra Công An',
            'ngaySinh' => '1996-04-12',
            'gioiTinh' => 'NAM',
            'soCCCD' => $cccdDaO,
            'soDienThoai' => '0911000222',
            'dangHoatDong' => 1,
        ]);

        // 2 đợt ở cách quãng (trống tháng 4) để test lọc theo khoảng ngày
        LichSuCuTru::create([
            'maHopDong' => $hd->maHopDong,
            'maKhach' => $nguoiDaTungO->maKhach,
            'ngayVaoO' => '2026-01-10',
            'ngayRoiDi' => '2026-03-20',
            'quanHeVoiNguoiKy' => 'Bạn cùng phòng',
        ]);
        LichSuCuTru::create([
            'maHopDong' => $hd->maHopDong,
            'maKhach' => $nguoiDaTungO->maKhach,
            'ngayVaoO' => '2026-05-01',
            'ngayRoiDi' => '2026-07-15',
            'quanHeVoiNguoiKy' => 'Bạn cùng phòng',
        ]);

        $cccdChuaO = '049' . rand(100000000, 999999999);
        KhachThue::create([
            'hoTen' => 'Đỗ Chưa Từng Lưu Trú',
            'ngaySinh' => '1998-09-09',
            'gioiTinh' => 'NU',
            'soCCCD' => $cccdChuaO,
            'soDienThoai' => '0911000333',
            'dangHoatDong' => 1,
        ]);

        $this->actingAs($chuTro)->get('/lich-su-luu-tru?soCCCD=' . $cccdDaO)
            ->assertStatus(200)
            ->assertSee('id="ketLuanTraCuuLuuTru"', false)
            ->assertSee('CÓ TỪNG LƯU TRÚ')
            ->assertSee('Phạm Kiểm Tra Công An')
            ->assertSee('10/01/2026 – 20/03/2026')
            ->assertSee('01/05/2026 – 15/07/2026');

        // Tháng 2 giao đợt 1 -> khớp; tháng 4 nằm giữa 2 đợt -> không khớp
        $this->actingAs($chuTro)->get('/lich-su-luu-tru?' . http_build_query([
            'soCCCD' => $cccdDaO,
            'tuNgay' => '2026-02-01',
            'denNgay' => '2026-02-28',
        ]))->assertStatus(200)
            ->assertSee('CÓ TỪNG LƯU TRÚ')
            ->assertSee('Phạm Kiểm Tra Công An');

        $this->actingAs($chuTro)->get('/lich-su-luu-tru?' . http_build_query([
            'soCCCD' => $cccdDaO,
            'tuNgay' => '2026-04-01',
            'denNgay' => '2026-04-25',
        ]))->assertStatus(200)
            ->assertSee('KHÔNG GHI NHẬN LƯU TRÚ')
            ->assertDontSee('Phạm Kiểm Tra Công An');

        // Có hồ sơ nhưng chưa ở phòng nào vẫn phải kết luận chưa từng lưu trú
        $this->actingAs($chuTro)->get('/lich-su-luu-tru?soCCCD=' . $cccdChuaO)
            ->assertStatus(200)
            ->assertSee('KHÔNG GHI NHẬN LƯU TRÚ')
            ->assertSee('Đỗ Chưa Từng Lưu Trú')
            ->assertSee('Chưa từng lưu trú');

        $this->actingAs($chuTro)->get('/lich-su-luu-tru?soCCCD=999999888777')
            ->assertStatus(200)
            ->assertSee('KHÔNG GHI NHẬN LƯU TRÚ');

        $this->actingAs($chuTro)->get("/lich-su-luu-tru/{$nguoiDaTungO->maKhach}")
            ->assertStatus(200)
            ->assertSee('id="ketLuanXacMinhCaNhan"', false)
            ->assertSee('CÓ — Từng / đang ở tại nhà trọ')
            ->assertSee('Phòng ' . $phong->soPhong)
            ->assertSee('10/01/2026')
            ->assertSee('20/03/2026')
            ->assertSee('01/05/2026')
            ->assertSee('15/07/2026');
    }

    public function test_khach_thue_khong_co_quyen_xoa_chi_nguoi_dung_ten_duoc_khai_bao_va_chu_tro_toan_quyen_duyet()
    {
        $chuTro = $this->layChuTro();
        $bo = $this->taoPhongVaDaiDien(4);
        $tkDaiDien = $bo['tkDaiDien'];
        $daiDien = $bo['daiDien'];
        $hd = $bo['hopDong'];

        // Người ở cùng (không đứng tên HĐ)
        $tkOCung = NguoiDung::create([
            'email' => 'ocung_' . substr(uniqid(), -6) . '@example.com',
            'matKhau' => Hash::make('matkhau123'),
            'vaiTro' => 'KHACH_THUE',
            'dangHoatDong' => 1,
        ]);
        $khachOCung = KhachThue::create([
            'maNguoiDung' => $tkOCung->maNguoiDung,
            'hoTen' => 'Lê Bạn Ở Cùng',
            'ngaySinh' => '2000-03-20',
            'gioiTinh' => 'NU',
            'soCCCD' => '079' . rand(100000000, 999999999),
            'soDienThoai' => '090' . rand(1000000, 9999999),
            'choPhepTuKhaiBao' => 1,
            'dangHoatDong' => 1,
        ]);
        $cuTruOCung = LichSuCuTru::create([
            'maHopDong' => $hd->maHopDong,
            'maKhach' => $khachOCung->maKhach,
            'ngayVaoO' => '2026-02-01',
            'ngayRoiDi' => null,
            'quanHeVoiNguoiKy' => 'Bạn cùng phòng',
        ]);

        // Chỉ người đứng tên HĐ mới được gửi khai báo
        $this->actingAs($tkOCung)->postJson('/khach-thue/khai-bao-o-cung', [
            'hoTen' => 'Người Ở Cùng Không Được Gửi',
            'ngaySinh' => '2001-01-01',
            'gioiTinh' => 'NAM',
            'quanHeVoiNguoiKy' => 'Bạn bè',
        ])->assertStatus(403);
        $this->assertDatabaseMissing('KhaiBaoNguoiOCung', ['hoTen' => 'Người Ở Cùng Không Được Gửi']);

        $this->actingAs($tkDaiDien)->post('/khach-thue/khai-bao-o-cung', [
            'hoTen' => 'Trần Khai Báo Chờ Duyệt',
            'ngaySinh' => '2002-07-15',
            'gioiTinh' => 'NAM',
            'quanHeVoiNguoiKy' => 'Em trai',
            'ngayVaoO' => '2026-03-01',
        ])->assertSessionHasNoErrors()
            ->assertSessionHas('thongBaoThanhCong');

        $khaiBao = KhaiBaoNguoiOCung::where('hoTen', 'Trần Khai Báo Chờ Duyệt')->firstOrFail();

        // Khách thuê không có nút hủy/xóa và bị chặn 403 ở mọi route xóa/duyệt
        $this->actingAs($tkDaiDien)->get('/khach-thue/phong-cua-toi')
            ->assertStatus(200)
            ->assertSee('Trần Khai Báo Chờ Duyệt')
            ->assertSee('Chờ duyệt')
            ->assertDontSee("/khach-thue/khai-bao-o-cung/{$khaiBao->maKhaiBao}");

        $this->actingAs($tkDaiDien)->delete("/khach-thue/khai-bao-o-cung/{$khaiBao->maKhaiBao}")
            ->assertStatus(403);
        $this->actingAs($tkDaiDien)->deleteJson("/khach-thue/khai-bao-o-cung/{$khaiBao->maKhaiBao}")
            ->assertStatus(403);
        $this->assertDatabaseHas('KhaiBaoNguoiOCung', ['maKhaiBao' => $khaiBao->maKhaiBao]);

        $this->actingAs($tkDaiDien)->delete("/khach-o-cung/{$cuTruOCung->maCuTru}")->assertStatus(403);
        $this->actingAs($tkDaiDien)->patch("/khach-o-cung/{$cuTruOCung->maCuTru}/roi-phong")->assertStatus(403);
        $this->actingAs($tkDaiDien)->put("/khach-o-cung/{$cuTruOCung->maCuTru}", ['quanHeVoiNguoiKy' => 'Sửa lậu'])->assertStatus(403);
        $this->actingAs($tkDaiDien)->patch("/khai-bao-o-cung/{$khaiBao->maKhaiBao}/duyet")->assertStatus(403);
        $this->actingAs($tkDaiDien)->patch("/khai-bao-o-cung/{$khaiBao->maKhaiBao}/tu-choi")->assertStatus(403);
        $this->actingAs($tkDaiDien)->delete("/khai-bao-o-cung/{$khaiBao->maKhaiBao}")->assertStatus(403);

        $this->actingAs($chuTro)->get("/hop-dong/{$hd->maHopDong}")
            ->assertStatus(200)
            ->assertSee('Xác nhận / Kiểm duyệt');

        $this->actingAs($chuTro)->get('/khai-bao-o-cung')
            ->assertStatus(200)
            ->assertSee('Trần Khai Báo Chờ Duyệt')
            ->assertSee('Xác nhận duyệt')
            ->assertSee('Không xác nhận');

        $this->actingAs($chuTro)->patch("/khai-bao-o-cung/{$khaiBao->maKhaiBao}/duyet")
            ->assertSessionHas('thongBaoThanhCong');

        $this->assertEquals(KhaiBaoNguoiOCung::TRANG_THAI_DA_DUYET, $khaiBao->fresh()->trangThaiDuyet);
        $this->assertEquals(3, $hd->fresh()->soLuongNguoi);

        // Gỡ người ở cùng vẫn chốt ngayRoiDi để giữ lịch sử
        $this->actingAs($chuTro)->patch("/khach-o-cung/{$cuTruOCung->maCuTru}/roi-phong", [
            'ngayRoiDi' => '2026-04-01',
        ])->assertSessionHas('thongBaoThanhCong');

        $this->assertDatabaseHas('LichSuCuTru', [
            'maCuTru' => $cuTruOCung->maCuTru,
            'ngayVaoO' => '2026-02-01',
            'ngayRoiDi' => '2026-04-01',
        ]);
        $this->assertEquals(2, $hd->fresh()->soLuongNguoi);
    }
}
