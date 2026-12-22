<?php

namespace Tests\Feature;

use App\Models\HopDong;
use App\Models\KhachThue;
use App\Models\LichSuCuTru;
use App\Models\NguoiDung;
use App\Models\PhongTro;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class ChinhSuaHopDongVaNguoiOCungTest extends TestCase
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

    protected function taoPhongMau($soNguoiToiDa = 4)
    {
        return PhongTro::create([
            'soPhong' => 'P_HD_' . substr(uniqid(), -5),
            'tang' => 'Tầng 2',
            'soNguoiToiDa' => $soNguoiToiDa,
            'donGiaMacDinh' => 3500000,
            'tienCocMacDinh' => 3500000,
            'trangThaiPhong' => PhongTro::TRANG_THAI_TRONG,
            'dangHoatDong' => 1,
        ]);
    }

    protected function taoKhachMau($ten, $duDinhDanh = true)
    {
        return KhachThue::create([
            'hoTen' => $ten,
            'ngaySinh' => '1999-05-15',
            'gioiTinh' => 'NAM',
            'soCCCD' => $duDinhDanh ? '079' . rand(100000000, 999999999) : null,
            'soDienThoai' => $duDinhDanh ? '09' . rand(10000000, 99999999) : null,
            'dangHoatDong' => 1,
        ]);
    }

    public function test_tao_hop_dong_kem_nguoi_o_cung_ban_dau_va_chinh_sua_them_go_luu_lich_su()
    {
        $chuTro = $this->layTaiKhoanChuTro();
        $phong = $this->taoPhongMau(4);
        $daiDien = $this->taoKhachMau('Nguyễn Đại Diện A0');
        $nguoiA1 = $this->taoKhachMau('Trần Ở Cùng A1');
        $nguoiA2 = $this->taoKhachMau('Lê Ở Cùng A2', false);
        $nguoiA3 = $this->taoKhachMau('Phạm Ở Cùng A3');
        $nguoiA4 = $this->taoKhachMau('Võ Ở Cùng A4');

        $resTao = $this->actingAs($chuTro)->post('/hop-dong', [
            'maPhong' => $phong->maPhong,
            'maKhach' => $daiDien->maKhach,
            'ngayBatDau' => '2026-01-01',
            'ngayKetThuc' => '2026-12-31',
            'giaThueChot' => '3.500.000',
            'tienDatCoc' => '3.500.000',
            'daiDienVaoO' => '1',
            'danhSachNguoiOCung' => [
                [
                    'maKhach' => $nguoiA1->maKhach,
                    'quanHeVoiNguoiKy' => 'Bạn cùng phòng',
                ],
            ],
        ]);

        $hopDong = HopDong::where('maPhong', $phong->maPhong)->firstOrFail();
        $resTao->assertRedirect("/hop-dong/{$hopDong->maHopDong}");
        $this->assertEquals(2, $hopDong->fresh()->soLuongNguoi);

        $resChinhSua = $this->actingAs($chuTro)->get("/hop-dong/{$hopDong->maHopDong}/chinh-sua");
        $resChinhSua->assertStatus(200)
            ->assertSee('Chỉnh Sửa Hợp Đồng #HD-')
            ->assertSee('id="formThemNguoiOCungHD"', false)
            ->assertSee('id="modalRoiPhongHD"', false)
            ->assertSee('Nguyễn Đại Diện A0')
            ->assertSee('Trần Ở Cùng A1');

        $this->actingAs($chuTro)->put("/hop-dong/{$hopDong->maHopDong}", [
            'ngayKetThuc' => '2027-06-30',
            'giaThueChot' => '3.800.000',
            'tienDatCoc' => '3.800.000',
            'trangThaiHD' => HopDong::TRANG_THAI_HIEU_LUC,
            'ghiChu' => 'Đã điều chỉnh gia hạn thêm 6 tháng',
        ])->assertRedirect("/hop-dong/{$hopDong->maHopDong}/chinh-sua")
            ->assertSessionHas('thongBaoThanhCong');

        $hopDong->refresh();
        $this->assertEquals(3800000, (int) $hopDong->giaThueChot);
        $this->assertEquals('2027-06-30', $hopDong->ngayKetThuc->format('Y-m-d'));

        $this->actingAs($chuTro)
            ->from("/hop-dong/{$hopDong->maHopDong}/chinh-sua")
            ->post("/hop-dong/{$hopDong->maHopDong}/nguoi-o-cung", [
                'danhSachNguoiOCung' => [
                    [
                        'maKhach' => $nguoiA2->maKhach,
                        'ngayVaoO' => '2026-03-01',
                        'quanHeVoiNguoiKy' => 'Em họ',
                        'ghiChu' => 'Vào ở đợt 2',
                    ],
                    [
                        'maKhach' => $nguoiA3->maKhach,
                        'ngayVaoO' => '2026-03-05',
                        'quanHeVoiNguoiKy' => 'Đồng nghiệp',
                        'ghiChu' => 'Vào ở đợt 2',
                    ],
                ],
            ])
            ->assertRedirect("/hop-dong/{$hopDong->maHopDong}/chinh-sua")
            ->assertSessionHasNoErrors()
            ->assertSessionHas('thongBaoThanhCong');

        $this->assertEquals(4, $hopDong->fresh()->soLuongNguoi);
        $this->assertDatabaseHas('LichSuCuTru', [
            'maHopDong' => $hopDong->maHopDong,
            'maKhach' => $nguoiA2->maKhach,
            'ngayVaoO' => '2026-03-01',
            'ngayRoiDi' => null,
        ]);
        $this->assertDatabaseHas('LichSuCuTru', [
            'maHopDong' => $hopDong->maHopDong,
            'maKhach' => $nguoiA3->maKhach,
            'ngayVaoO' => '2026-03-05',
            'ngayRoiDi' => null,
        ]);

        // Phòng đã đủ 4/4 nên thêm tiếp A4 phải báo lỗi
        $this->actingAs($chuTro)
            ->post("/hop-dong/{$hopDong->maHopDong}/nguoi-o-cung", [
                'maKhach' => $nguoiA4->maKhach,
                'ngayVaoO' => '2026-04-01',
                'quanHeVoiNguoiKy' => 'Bạn cùng phòng',
            ])
            ->assertSessionHasErrors(['maHopDong']);

        // Ngày rời đi nhỏ hơn ngày vào ở thì không cho lưu
        $cuTruA1 = LichSuCuTru::where('maHopDong', $hopDong->maHopDong)
            ->where('maKhach', $nguoiA1->maKhach)
            ->whereNull('ngayRoiDi')
            ->firstOrFail();

        $this->actingAs($chuTro)
            ->from("/hop-dong/{$hopDong->maHopDong}/chinh-sua")
            ->patch("/khach-o-cung/{$cuTruA1->maCuTru}/roi-phong", [
                'ngayRoiDi' => '2025-12-20',
            ])
            ->assertSessionHasErrors(['ngayRoiDi']);

        // Gỡ A1 chỉ chốt ngayRoiDi để giữ lịch sử, không xóa bản ghi
        $this->actingAs($chuTro)
            ->from("/hop-dong/{$hopDong->maHopDong}/chinh-sua")
            ->patch("/khach-o-cung/{$cuTruA1->maCuTru}/roi-phong", [
                'ngayRoiDi' => '2026-05-15',
                'ghiChu' => 'Chuyển công tác sang quận khác',
            ])
            ->assertRedirect("/hop-dong/{$hopDong->maHopDong}/chinh-sua")
            ->assertSessionHas('thongBaoThanhCong');

        $this->assertDatabaseHas('LichSuCuTru', [
            'maCuTru' => $cuTruA1->maCuTru,
            'maHopDong' => $hopDong->maHopDong,
            'maKhach' => $nguoiA1->maKhach,
            'ngayVaoO' => '2026-01-01',
            'ngayRoiDi' => '2026-05-15',
            'ghiChu' => 'Chuyển công tác sang quận khác',
        ]);
        $this->assertEquals(3, $hopDong->fresh()->soLuongNguoi);

        // Còn trống 1 chỗ sau khi A1 đi, thêm tiếp A4
        $this->actingAs($chuTro)
            ->from("/hop-dong/{$hopDong->maHopDong}")
            ->post("/hop-dong/{$hopDong->maHopDong}/nguoi-o-cung", [
                'maKhach' => $nguoiA4->maKhach,
                'ngayVaoO' => '2026-06-01',
                'quanHeVoiNguoiKy' => 'Bạn đại học',
            ])
            ->assertRedirect("/hop-dong/{$hopDong->maHopDong}")
            ->assertSessionHas('thongBaoThanhCong');

        $this->assertEquals(4, $hopDong->fresh()->soLuongNguoi);

        $resChiTiet = $this->actingAs($chuTro)->get("/hop-dong/{$hopDong->maHopDong}");
        $resChiTiet->assertStatus(200)
            ->assertSee('Trần Ở Cùng A1')
            ->assertSee('01/01/2026')
            ->assertSee('15/05/2026')
            ->assertSee('Chuyển công tác sang quận khác')
            ->assertSee('Võ Ở Cùng A4');

        $resLichSuA1 = $this->actingAs($chuTro)->get("/lich-su-luu-tru/{$nguoiA1->maKhach}");
        $resLichSuA1->assertStatus(200)
            ->assertSee('Phòng ' . $phong->soPhong)
            ->assertSee('01/01/2026')
            ->assertSee('15/05/2026');
    }

    public function test_xoa_nguoi_o_cung_bang_delete_luon_chuyen_sang_xoa_mem_luu_lich_su_khong_xoa_du_lieu()
    {
        $chuTro = $this->layTaiKhoanChuTro();
        $phong = $this->taoPhongMau(3);
        $daiDien = $this->taoKhachMau('Đại Diện Lưu Vết');
        $nguoiOCung = $this->taoKhachMau('Người Ở Cùng Sẽ Rời');

        $hopDong = HopDong::create([
            'maPhong' => $phong->maPhong,
            'maKhach' => $daiDien->maKhach,
            'soLuongNguoi' => 0,
            'ngayBatDau' => '2026-02-01',
            'giaThueChot' => 3500000,
            'tienDatCoc' => 3500000,
            'trangThaiHD' => HopDong::TRANG_THAI_HIEU_LUC,
        ]);

        LichSuCuTru::create([
            'maHopDong' => $hopDong->maHopDong,
            'maKhach' => $daiDien->maKhach,
            'ngayVaoO' => '2026-02-01',
            'ngayRoiDi' => null,
            'quanHeVoiNguoiKy' => 'Người đại diện',
        ]);

        $cuTruOCung = LichSuCuTru::create([
            'maHopDong' => $hopDong->maHopDong,
            'maKhach' => $nguoiOCung->maKhach,
            'ngayVaoO' => '2026-02-10',
            'ngayRoiDi' => null,
            'quanHeVoiNguoiKy' => 'Bạn cùng phòng',
        ]);

        // Gửi DELETE (kể cả kèm cờ cũ xoaDoNhapNham=1) vẫn chỉ cập nhật ngayRoiDi, không xóa dòng
        $this->actingAs($chuTro)->delete("/khach-o-cung/{$cuTruOCung->maCuTru}", [
            'xoaDoNhapNham' => '1',
            'ngayRoiDi' => '2026-04-20',
            'ghiChu' => 'Về quê sinh sống',
        ])->assertSessionHas('thongBaoThanhCong');

        $this->assertDatabaseHas('LichSuCuTru', [
            'maCuTru' => $cuTruOCung->maCuTru,
            'maHopDong' => $hopDong->maHopDong,
            'maKhach' => $nguoiOCung->maKhach,
            'ngayVaoO' => '2026-02-10',
            'ngayRoiDi' => '2026-04-20',
            'ghiChu' => 'Về quê sinh sống',
        ]);
        $this->assertEquals(1, $hopDong->fresh()->soLuongNguoi);

        // Cho phép khách quay lại ở đợt mới mà vẫn giữ nguyên bản ghi đợt cũ
        $this->actingAs($chuTro)->post("/hop-dong/{$hopDong->maHopDong}/nguoi-o-cung", [
            'maKhach' => $nguoiOCung->maKhach,
            'ngayVaoO' => '2026-08-01',
            'quanHeVoiNguoiKy' => 'Bạn cùng phòng',
        ])->assertSessionHas('thongBaoThanhCong');

        $soBanGhi = LichSuCuTru::where('maHopDong', $hopDong->maHopDong)
            ->where('maKhach', $nguoiOCung->maKhach)
            ->count();
        $this->assertEquals(2, $soBanGhi);
        $this->assertEquals(2, $hopDong->fresh()->soLuongNguoi);

        $this->actingAs($chuTro)->get("/khach-o-cung?maHopDong={$hopDong->maHopDong}")
            ->assertStatus(200)
            ->assertSee('id="khungLichSuRoiDiPhongOCung"', false)
            ->assertSee('10/02/2026')
            ->assertSee('20/04/2026')
            ->assertDontSee('id="xoaDoNhapNhamOCung"', false);
    }

    public function test_khong_the_chinh_sua_hop_dong_da_thanh_ly_va_chuyen_sap_het_han_yeu_cau_ngay_ket_thuc()
    {
        $chuTro = $this->layTaiKhoanChuTro();
        $phong = $this->taoPhongMau(2);
        $daiDien = $this->taoKhachMau('Đại Diện Trạng Thái');

        $hopDong = HopDong::create([
            'maPhong' => $phong->maPhong,
            'maKhach' => $daiDien->maKhach,
            'soLuongNguoi' => 0,
            'ngayBatDau' => '2026-01-01',
            'giaThueChot' => 3500000,
            'tienDatCoc' => 3500000,
            'trangThaiHD' => HopDong::TRANG_THAI_HIEU_LUC,
        ]);

        $this->actingAs($chuTro)->put("/hop-dong/{$hopDong->maHopDong}", [
            'ngayKetThuc' => '',
            'giaThueChot' => 3500000,
            'tienDatCoc' => 3500000,
            'trangThaiHD' => HopDong::TRANG_THAI_SAP_HET_HAN,
        ])->assertSessionHasErrors(['ngayKetThuc']);

        // Có ngày kết thúc hợp lệ thì trigger tự đổi phòng sang SAP_TRA
        $this->actingAs($chuTro)->put("/hop-dong/{$hopDong->maHopDong}", [
            'ngayKetThuc' => '2026-12-31',
            'giaThueChot' => 3500000,
            'tienDatCoc' => 3500000,
            'trangThaiHD' => HopDong::TRANG_THAI_SAP_HET_HAN,
        ])->assertSessionHasNoErrors()
            ->assertSessionHas('thongBaoThanhCong');

        $this->assertEquals(PhongTro::TRANG_THAI_SAP_TRA, $phong->fresh()->trangThaiPhong);

        $hopDong->update(['trangThaiHD' => HopDong::TRANG_THAI_DA_THANH_LY]);
        $this->actingAs($chuTro)->get("/hop-dong/{$hopDong->maHopDong}/chinh-sua")
            ->assertRedirect("/hop-dong/{$hopDong->maHopDong}")
            ->assertSessionHas('thongBaoLoi');
    }
}
