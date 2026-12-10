<?php

namespace Tests\Feature;

use App\Models\HopDong;
use App\Models\KhaiBaoNguoiOCung;
use App\Models\KhachThue;
use App\Models\LichSuCuTru;
use App\Models\MoiQuanHeKhach;
use App\Models\NguoiDung;
use App\Models\PhongTro;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class NangCapKhachThueVaKhaiBaoTest extends TestCase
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

    private function taoBoPhongVaDaiDien($sucChua = 4, $taoTaiKhoan = false)
    {
        $phong = PhongTro::create([
            'soPhong' => 'P_NC_' . substr(uniqid(), -5),
            'tang' => 'Tầng 2',
            'soNguoiToiDa' => $sucChua,
            'donGiaMacDinh' => 3500000,
            'trangThaiPhong' => PhongTro::TRANG_THAI_TRONG,
            'dangHoatDong' => 1,
        ]);

        $taiKhoan = null;
        if ($taoTaiKhoan) {
            $taiKhoan = NguoiDung::create([
                'email' => 'khach_' . substr(uniqid(), -6) . '@example.com',
                'matKhau' => Hash::make('matkhau123'),
                'vaiTro' => 'KHACH_THUE',
                'dangHoatDong' => 1,
            ]);
        }

        $daiDien = KhachThue::create([
            'maNguoiDung' => $taiKhoan ? $taiKhoan->maNguoiDung : null,
            'hoTen' => 'Nguyễn Đại Diện ' . substr(uniqid(), -4),
            'ngaySinh' => '1990-05-15',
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
            'ngayBatDau' => '2026-10-01',
            'giaThueChot' => 3500000,
            'tienDatCoc' => 3500000,
            'trangThaiHD' => HopDong::TRANG_THAI_HIEU_LUC,
        ]);

        LichSuCuTru::create([
            'maHopDong' => $hopDong->maHopDong,
            'maKhach' => $daiDien->maKhach,
            'ngayVaoO' => '2026-10-01',
            'ngayRoiDi' => null,
            'quanHeVoiNguoiKy' => 'Người đại diện',
        ]);

        return compact('phong', 'taiKhoan', 'daiDien', 'hopDong');
    }

    public function test_them_tre_nho_khong_cccd_va_quan_he_nhieu_nhieu_hai_chieu()
    {
        $chuTro = $this->layChuTro();
        $bo = $this->taoBoPhongVaDaiDien(4);
        $cha = $bo['daiDien'];

        $me = KhachThue::create([
            'hoTen' => 'Trần Thị Mẹ Test',
            'ngaySinh' => '1992-08-20',
            'gioiTinh' => 'NU',
            'soCCCD' => null,
            'soDienThoai' => '0912000111',
            'dangHoatDong' => 1,
        ]);

        // Tạo hồ sơ trẻ nhỏ không có CCCD/SĐT, liên kết đồng thời với cả cha và mẹ (nhiều-nhiều)
        $resTao = $this->actingAs($chuTro)->post('/khach-thue', [
            'hoTen' => 'Bé Nguyễn Minh Khôi',
            'ngaySinh' => '2020-04-10',
            'gioiTinh' => 'NAM',
            'soCCCD' => '',
            'soDienThoai' => '',
            'moiQuanHe' => [
                ['maKhachLienKet' => $cha->maKhach, 'loaiQuanHe' => 'Con'],
                ['maKhachLienKet' => $me->maKhach, 'loaiQuanHe' => 'Con'],
            ],
        ]);
        $resTao->assertRedirect('/khach-thue');

        $treNho = KhachThue::where('hoTen', 'Bé Nguyễn Minh Khôi')->firstOrFail();
        $this->assertNull($treNho->soCCCD);
        $this->assertNull($treNho->soDienThoai);
        $this->assertTrue($treNho->laTreNho());

        // Kiểm tra lưu đúng cả hai chiều và suy luận Cha / Mẹ theo giới tính
        $this->assertDatabaseHas('MoiQuanHeKhach', [
            'maKhachNguon' => $treNho->maKhach,
            'maKhachDich' => $cha->maKhach,
            'loaiQuanHe' => 'Con',
        ]);
        $this->assertDatabaseHas('MoiQuanHeKhach', [
            'maKhachNguon' => $cha->maKhach,
            'maKhachDich' => $treNho->maKhach,
            'loaiQuanHe' => 'Cha',
        ]);
        $this->assertDatabaseHas('MoiQuanHeKhach', [
            'maKhachNguon' => $me->maKhach,
            'maKhachDich' => $treNho->maKhach,
            'loaiQuanHe' => 'Mẹ',
        ]);

        // Lọc theo trạng thái chưa có CCCD và mở trang chi tiết hồ sơ khách
        $this->actingAs($chuTro)->get('/khach-thue?trangThaiCCCD=CHUA_CO_CCCD&tuKhoa=Minh+Khôi')
            ->assertStatus(200)
            ->assertSee('Bé Nguyễn Minh Khôi');
        $this->actingAs($chuTro)->get("/khach-thue/{$treNho->maKhach}")
            ->assertStatus(200)
            ->assertSee('Mối quan hệ liên kết (2)')
            ->assertSee($cha->hoTen)
            ->assertSee($me->hoTen);
        $this->actingAs($chuTro)->getJson("/khach-thue/{$treNho->maKhach}")
            ->assertStatus(200)
            ->assertJson(['thanhCong' => true])
            ->assertJsonFragment(['loaiQuanHe' => 'Cha']);

        // Xóa mối quan hệ hai chiều với mẹ
        $this->actingAs($chuTro)->delete("/khach-thue/{$treNho->maKhach}/moi-quan-he/{$me->maKhach}")
            ->assertSessionHas('thongBaoThanhCong');
        $this->assertDatabaseMissing('MoiQuanHeKhach', [
            'maKhachNguon' => $treNho->maKhach,
            'maKhachDich' => $me->maKhach,
        ]);

        // Thêm trực tiếp trẻ nhỏ chưa có CCCD vào hợp đồng
        $this->actingAs($chuTro)->post('/khach-o-cung', [
            'maHopDong' => $bo['hopDong']->maHopDong,
            'hoTen' => 'Bé Em Chưa Có CCCD',
            'ngaySinh' => '2022-09-01',
            'gioiTinh' => 'NU',
            'quanHeVoiNguoiKy' => 'Con',
        ])->assertSessionHas('thongBaoThanhCong');

        $this->assertEquals(2, $bo['hopDong']->fresh()->soLuongNguoi);
    }

    public function test_dropdown_nguoi_o_cung_chi_loc_nguoi_co_quan_he_va_ho_tro_tim_nguoi_ngoai()
    {
        $chuTro = $this->layChuTro();
        $bo = $this->taoBoPhongVaDaiDien(3);
        $daiDien = $bo['daiDien'];
        $hopDong = $bo['hopDong'];

        $nguoiThan = KhachThue::create([
            'hoTen' => 'Lê Người Thân Liên Kết',
            'ngaySinh' => '1994-03-08',
            'gioiTinh' => 'NU',
            'soCCCD' => null,
            'soDienThoai' => null,
            'dangHoatDong' => 1,
        ]);
        $nguoiNgoai = KhachThue::create([
            'hoTen' => 'Phạm Người Ngoài Không Quan Hệ',
            'ngaySinh' => '1999-11-11',
            'gioiTinh' => 'NAM',
            'soCCCD' => '079' . rand(100000000, 999999999),
            'soDienThoai' => '0988111999',
            'dangHoatDong' => 1,
        ]);

        MoiQuanHeKhach::luuHaiChieu($nguoiThan->maKhach, $daiDien->maKhach, 'Vợ');

        // API mặc định theo maHopDong chỉ trả về người có mối quan hệ
        $this->actingAs($chuTro)
            ->getJson("/khach-thue/danh-sach-chon?maHopDong={$hopDong->maHopDong}&phamVi=lien_ket")
            ->assertStatus(200)
            ->assertJson([
                'thanhCong' => true,
                'phamVi' => 'lien_ket',
                'tongLienKet' => 1,
            ])
            ->assertJsonFragment([
                'maKhach' => $nguoiThan->maKhach,
                'hoTen' => 'Lê Người Thân Liên Kết',
                'quanHeVoiNguoiChinh' => 'Vợ',
            ])
            ->assertJsonMissing([
                'maKhach' => $nguoiNgoai->maKhach,
            ]);

        // Tìm người ngoài theo từ khóa vẫn chọn được bình thường
        $truyVanTim = http_build_query([
            'maHopDong' => $hopDong->maHopDong,
            'phamVi' => 'nguoi_ngoai',
            'tuKhoa' => 'Phạm Người Ngoài',
        ]);
        $this->actingAs($chuTro)
            ->getJson('/khach-thue/danh-sach-chon?' . $truyVanTim)
            ->assertStatus(200)
            ->assertJsonFragment([
                'maKhach' => $nguoiNgoai->maKhach,
                'hoTen' => 'Phạm Người Ngoài Không Quan Hệ',
            ])
            ->assertJsonMissing([
                'maKhach' => $nguoiThan->maKhach,
            ]);

        // Trang /khach-o-cung không nhồi danh sách toàn bộ khách rảnh vào DOM
        $this->actingAs($chuTro)->get('/khach-o-cung')
            ->assertStatus(200)
            ->assertDontSee('Phạm Người Ngoài Không Quan Hệ')
            ->assertDontSee('Lê Người Thân Liên Kết');

        // Trang chi tiết hợp đồng chỉ đổ người có quan hệ sẵn vào dropdown select
        $this->actingAs($chuTro)->get("/hop-dong/{$hopDong->maHopDong}")
            ->assertStatus(200)
            ->assertSee('Lê Người Thân Liên Kết')
            ->assertDontSee('Phạm Người Ngoài Không Quan Hệ');
    }

    public function test_khach_thue_doi_mat_khau_thanh_cong_va_kiem_tra_mat_khau_cu()
    {
        $bo = $this->taoBoPhongVaDaiDien(2, true);
        $taiKhoan = $bo['taiKhoan'];

        // Sai mật khẩu hiện tại
        $this->actingAs($taiKhoan)->post('/tai-khoan/doi-mat-khau', [
            'matKhauHienTai' => 'sai-mat-khau',
            'matKhauMoi' => 'moi123456',
            'matKhauMoi_confirmation' => 'moi123456',
        ])->assertSessionHasErrors(['matKhauHienTai']);

        // Xác nhận không khớp
        $this->actingAs($taiKhoan)->post('/tai-khoan/doi-mat-khau', [
            'matKhauHienTai' => 'matkhau123',
            'matKhauMoi' => 'moi123456',
            'matKhauMoi_confirmation' => 'khac123456',
        ])->assertSessionHasErrors(['matKhauMoi']);

        // Đổi hợp lệ
        $this->actingAs($taiKhoan)->post('/tai-khoan/doi-mat-khau', [
            'matKhauHienTai' => 'matkhau123',
            'matKhauMoi' => 'matkhaumoi789',
            'matKhauMoi_confirmation' => 'matkhaumoi789',
        ])->assertSessionHas('thongBaoThanhCong');

        $this->assertTrue(Hash::check('matkhaumoi789', $taiKhoan->fresh()->matKhau));
        $this->assertFalse(Hash::check('matkhau123', $taiKhoan->fresh()->matKhau));
    }

    public function test_luong_khach_tu_khai_bao_sua_duyet_tu_choi_xoa_va_khoa_quyen()
    {
        Storage::fake('local');

        $chuTro = $this->layChuTro();
        $bo = $this->taoBoPhongVaDaiDien(4, true);
        $taiKhoan = $bo['taiKhoan'];
        $daiDien = $bo['daiDien'];
        $hopDong = $bo['hopDong'];

        // 1. Khách tự khai báo trẻ nhỏ chưa có CCCD kèm ảnh chân dung & CCCD
        $resGui = $this->actingAs($taiKhoan)->post('/khach-thue/khai-bao-o-cung', [
            'hoTen' => 'Nguyễn Bé Bo',
            'ngaySinh' => '2021-06-01',
            'gioiTinh' => 'NAM',
            'soCCCD' => '',
            'soDienThoai' => '',
            'quanHeVoiNguoiKy' => 'Con',
            'ngayVaoO' => '2026-10-15',
            'anhChanDungChup' => UploadedFile::fake()->image('chan-dung.jpg', 300, 300),
            'anhCCCDMatTruoc' => UploadedFile::fake()->image('cccd-truoc.png', 400, 250),
        ]);
        $resGui->assertSessionHasNoErrors()->assertSessionHas('thongBaoThanhCong');

        // Chưa duyệt -> KHÔNG tồn tại trong bảng chính thức KhachThue / LichSuCuTru
        $this->assertDatabaseMissing('KhachThue', ['hoTen' => 'Nguyễn Bé Bo']);
        $this->assertEquals(1, $hopDong->fresh()->soLuongNguoi);

        $khaiBao = KhaiBaoNguoiOCung::where('hoTen', 'Nguyễn Bé Bo')->firstOrFail();
        $this->assertEquals(KhaiBaoNguoiOCung::TRANG_THAI_CHO_DUYET, $khaiBao->trangThaiDuyet);
        Storage::disk('local')->assertExists($khaiBao->anhChanDung);
        Storage::disk('local')->assertExists($khaiBao->anhCCCDMatTruoc);

        // Trang duyệt khai báo hiển thị được cho chủ trọ, chặn khách thuê (403)
        $this->actingAs($taiKhoan)->get('/khai-bao-o-cung')->assertStatus(403);
        $this->actingAs($chuTro)->get('/khai-bao-o-cung')->assertStatus(200)->assertSee('Nguyễn Bé Bo');

        // 2. Chủ trọ sửa chính tả trước khi duyệt
        $this->actingAs($chuTro)->put("/khai-bao-o-cung/{$khaiBao->maKhaiBao}", [
            'hoTen' => 'Nguyễn Minh Bo',
            'ngaySinh' => '2021-06-01',
            'gioiTinh' => 'NAM',
            'soCCCD' => '',
            'soDienThoai' => '',
            'quanHeVoiNguoiKy' => 'Con',
            'ngayVaoO' => '2026-10-15',
        ])->assertSessionHas('thongBaoThanhCong');

        // 3. Chủ trọ xác nhận duyệt -> lưu vào KhachThue, LichSuCuTru, MoiQuanHeKhach và sao chép ảnh độc lập
        $this->actingAs($chuTro)->patch("/khai-bao-o-cung/{$khaiBao->maKhaiBao}/duyet")
            ->assertSessionHas('thongBaoThanhCong');

        $khaiBao->refresh();
        $this->assertEquals(KhaiBaoNguoiOCung::TRANG_THAI_DA_DUYET, $khaiBao->trangThaiDuyet);
        $this->assertNotNull($khaiBao->maKhachDaTao);
        $this->assertEquals(2, $hopDong->fresh()->soLuongNguoi);

        $khachChinhThuc = KhachThue::findOrFail($khaiBao->maKhachDaTao);
        $this->assertEquals('Nguyễn Minh Bo', $khachChinhThuc->hoTen);
        $this->assertNotEquals($khaiBao->anhChanDung, $khachChinhThuc->anhChanDung);
        Storage::disk('local')->assertExists($khachChinhThuc->anhChanDung);

        $this->assertDatabaseHas('MoiQuanHeKhach', [
            'maKhachNguon' => $khachChinhThuc->maKhach,
            'maKhachDich' => $daiDien->maKhach,
            'loaiQuanHe' => 'Con',
        ]);

        // Xóa bản ghi log khai báo không ảnh hưởng ảnh và hồ sơ chính thức
        $anhGocKhaiBao = $khaiBao->anhChanDung;
        $this->actingAs($chuTro)->delete("/khai-bao-o-cung/{$khaiBao->maKhaiBao}")
            ->assertSessionHas('thongBaoThanhCong');
        Storage::disk('local')->assertMissing($anhGocKhaiBao);
        Storage::disk('local')->assertExists($khachChinhThuc->anhChanDung);

        // 4. Luồng từ chối khai báo
        $this->actingAs($taiKhoan)->post('/khach-thue/khai-bao-o-cung', [
            'hoTen' => 'Người Khai Báo Sai',
            'ngaySinh' => '2000-01-01',
            'gioiTinh' => 'NAM',
            'quanHeVoiNguoiKy' => 'Bạn bè',
        ])->assertSessionHas('thongBaoThanhCong');
        $kbTuChoi = KhaiBaoNguoiOCung::where('hoTen', 'Người Khai Báo Sai')->firstOrFail();

        $this->actingAs($chuTro)->patch("/khai-bao-o-cung/{$kbTuChoi->maKhaiBao}/tu-choi", [
            'lyDoTuChoi' => 'Thông tin không trung thực',
        ])->assertSessionHas('thongBaoThanhCong');
        $this->assertEquals(KhaiBaoNguoiOCung::TRANG_THAI_TU_CHOI, $kbTuChoi->fresh()->trangThaiDuyet);
        $this->assertDatabaseMissing('KhachThue', ['hoTen' => 'Người Khai Báo Sai']);

        // 5. Khóa quyền tự khai báo của khách -> bị chặn khi gửi tiếp (403 JSON)
        $this->actingAs($chuTro)->patch("/khach-thue/{$daiDien->maKhach}/quyen-khai-bao", [
            'choPhepTuKhaiBao' => 0,
            'lyDoKhoaKhaiBao' => 'Khai báo sai nhiều lần',
        ])->assertSessionHas('thongBaoThanhCong');
        $this->assertFalse($daiDien->fresh()->choPhepTuKhaiBao);

        $this->actingAs($taiKhoan)->postJson('/khach-thue/khai-bao-o-cung', [
            'hoTen' => 'Không Được Phép Gửi',
            'ngaySinh' => '2001-02-02',
            'gioiTinh' => 'NU',
            'quanHeVoiNguoiKy' => 'Bạn bè',
        ])->assertStatus(403);
        $this->assertDatabaseMissing('KhaiBaoNguoiOCung', ['hoTen' => 'Không Được Phép Gửi']);

        // Mở khóa lại quyền khai báo
        $this->actingAs($chuTro)->patch("/khach-thue/{$daiDien->maKhach}/quyen-khai-bao", [
            'choPhepTuKhaiBao' => 1,
        ])->assertSessionHas('thongBaoThanhCong');
        $this->assertTrue($daiDien->fresh()->choPhepTuKhaiBao);
    }

    public function test_phan_quyen_truy_cap_anh_cccd_va_chan_dung_ho_so()
    {
        Storage::fake('local');

        $chuTro = $this->layChuTro();
        $bo1 = $this->taoBoPhongVaDaiDien(2, true);
        $bo2 = $this->taoBoPhongVaDaiDien(2, true);

        // Khách 1 chụp ảnh chân dung và tải CCCD cá nhân
        $this->actingAs($bo1['taiKhoan'])->post('/khach-thue/hinh-anh-ca-nhan', [
            'anhChanDungChup' => UploadedFile::fake()->image('selfie.jpg', 240, 240),
            'anhCCCDMatTruoc' => UploadedFile::fake()->image('front.jpg', 400, 260),
            'anhCCCDMatSauChup' => UploadedFile::fake()->image('back.webp', 400, 260),
        ])->assertSessionHas('thongBaoThanhCong');

        $khach1 = $bo1['daiDien']->fresh();
        $urlTruoc = route('tep-ho-so.khach-thue', [$khach1->maKhach, 'cccd-mat-truoc']);

        // Khách chưa đăng nhập -> redirect đăng nhập
        $this->app['auth']->guard()->logout();
        $this->get($urlTruoc)->assertRedirect('/dang-nhap');
        // Chủ trọ -> 200
        $this->actingAs($chuTro)->get($urlTruoc)->assertStatus(200);
        // Chính khách 1 -> 200
        $this->actingAs($bo1['taiKhoan'])->get($urlTruoc)->assertStatus(200);
        // Khách phòng khác -> 403
        $this->actingAs($bo2['taiKhoan'])->get($urlTruoc)->assertStatus(403);
    }
}
