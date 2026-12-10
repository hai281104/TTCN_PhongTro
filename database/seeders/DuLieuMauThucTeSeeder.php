<?php

namespace Database\Seeders;

use App\Models\DangKyDichVu;
use App\Models\DichVu;
use App\Models\HopDong;
use App\Models\KhachThue;
use App\Models\LichSuCuTru;
use App\Models\LoaiPhong;
use App\Models\NguoiDung;
use App\Models\PhieuThu;
use App\Models\PhongTro;
use App\Models\SuDungDichVu;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DuLieuMauThucTeSeeder extends Seeder
{
    /**
     * Chạy Seeder dọn sạch dữ liệu cũ và tạo bộ dữ liệu mẫu thực tế theo schema mới.
     *
     * @return void
     */
    public function run()
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        if (DB::getSchemaBuilder()->hasTable('KhoanPhatSinhPhieuThu')) {
            DB::table('KhoanPhatSinhPhieuThu')->truncate();
        }
        DB::table('PhieuThu')->truncate();
        DB::table('SuDungDichVu')->truncate();
        if (DB::getSchemaBuilder()->hasTable('DangKyDichVu')) {
            DB::table('DangKyDichVu')->truncate();
        }
        DB::table('DichVu')->truncate();
        DB::table('LichSuCuTru')->truncate();
        DB::table('HopDong')->truncate();
        DB::table('KhachThue')->truncate();
        DB::table('PhongTro')->truncate();

        NguoiDung::where('vaiTro', 'KHACH_THUE')->delete();

        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // 1. TÀI KHOẢN CHỦ TRỌ VÀ TÀI KHOẢN TEST HỆ THỐNG
        NguoiDung::updateOrCreate(
            ['email' => 'chutro@example.com'],
            [
                'matKhau' => Hash::make('123456'),
                'vaiTro' => 'CHU_TRO',
                'dangHoatDong' => 1,
            ]
        );

        NguoiDung::updateOrCreate(
            ['email' => 'taikhoankhoa@example.com'],
            [
                'matKhau' => Hash::make('123456'),
                'vaiTro' => 'KHACH_THUE',
                'dangHoatDong' => 0,
            ]
        );

        // Đảm bảo có danh mục Loại phòng chuẩn
        $loaiPhongMacDinh = [
            ['maLoaiPhong' => 1, 'tenLoaiPhong' => 'Phòng đơn tiêu chuẩn', 'soNguoiToiDa' => 1, 'dienTich' => 15.00, 'donGiaGoiY' => 2000000, 'moTa' => 'Phòng khép kín dành cho 1 người ở, đầy đủ tiện nghi cơ bản'],
            ['maLoaiPhong' => 2, 'tenLoaiPhong' => 'Phòng đôi có gác lửng', 'soNguoiToiDa' => 2, 'dienTich' => 22.00, 'donGiaGoiY' => 2500000, 'moTa' => 'Phòng có gác lửng đúc kiên cố, ban công thoáng mát'],
            ['maLoaiPhong' => 3, 'tenLoaiPhong' => 'Phòng gia đình / nhóm', 'soNguoiToiDa' => 4, 'dienTich' => 32.00, 'donGiaGoiY' => 3500000, 'moTa' => 'Phòng diện tích lớn, sức chứa tối đa 4 người ở thoải mái'],
            ['maLoaiPhong' => 4, 'tenLoaiPhong' => 'Căn hộ Studio mini', 'soNguoiToiDa' => 3, 'dienTich' => 28.00, 'donGiaGoiY' => 4000000, 'moTa' => 'Căn hộ dịch vụ mini full nội thất: máy lạnh, tủ lạnh, giường nệm'],
        ];
        foreach ($loaiPhongMacDinh as $lp) {
            LoaiPhong::updateOrCreate(
                ['maLoaiPhong' => $lp['maLoaiPhong']],
                array_merge($lp, ['dangHoatDong' => 1])
            );
        }

        // 2. DANH MỤC 5 DỊCH VỤ ĐẦY ĐỦ 3 LOẠI TÍNH PHÍ
        $dichVuDien = DichVu::create([
            'tenDichVu' => 'Điện',
            'donGia' => 3500,
            'donViTinh' => 'kWh',
            'loaiTinhPhi' => DichVu::LOAI_THEO_CHI_SO,
            'dangApDung' => 1,
        ]);
        $dichVuNuoc = DichVu::create([
            'tenDichVu' => 'Nước',
            'donGia' => 15000,
            'donViTinh' => 'm3',
            'loaiTinhPhi' => DichVu::LOAI_THEO_CHI_SO,
            'dangApDung' => 1,
        ]);
        $dichVuWifi = DichVu::create([
            'tenDichVu' => 'Wi-Fi',
            'donGia' => 100000,
            'donViTinh' => 'phòng/tháng',
            'loaiTinhPhi' => DichVu::LOAI_CO_DINH,
            'dangApDung' => 1,
        ]);
        $dichVuRac = DichVu::create([
            'tenDichVu' => 'Rác',
            'donGia' => 30000,
            'donViTinh' => 'phòng/tháng',
            'loaiTinhPhi' => DichVu::LOAI_CO_DINH,
            'dangApDung' => 1,
        ]);
        $dichVuGiuXe = DichVu::create([
            'tenDichVu' => 'Giữ xe máy',
            'donGia' => 100000,
            'donViTinh' => 'chiếc/tháng',
            'loaiTinhPhi' => DichVu::LOAI_THEO_SO_LUONG,
            'dangApDung' => 1,
        ]);

        // 3. TẠO 11 PHÒNG TRỌ THỰC TẾ (khởi tạo TRONG để trigger hợp đồng tự chuyển sang DANG_THUE / SAP_TRA)
        $danhSachPhongData = [
            [
                'soPhong' => 'P101',
                'maLoaiPhong' => 4,
                'tang' => 'Tầng 1',
                'dienTich' => 28.00,
                'soNguoiToiDa' => 3,
                'donGiaMacDinh' => 4200000,
                'tienCocMacDinh' => 4200000,
                'tienNghi' => ['dieu_hoa', 'nong_lanh', 'tu_lanh', 'may_giat', 'ke_bep', 'giuong_nem', 'ban_ghe'],
                'trangThaiPhong' => PhongTro::TRANG_THAI_TRONG,
                'ghiChu' => 'Căn góc tầng trệt thoáng mát, view sân vườn nhỏ phía trước.',
            ],
            [
                'soPhong' => 'P102',
                'maLoaiPhong' => 2,
                'tang' => 'Tầng 1',
                'dienTich' => 22.00,
                'soNguoiToiDa' => 2,
                'donGiaMacDinh' => 3200000,
                'tienCocMacDinh' => 3200000,
                'tienNghi' => ['dieu_hoa', 'nong_lanh', 'gac_lung', 'ke_bep', 'giuong_nem'],
                'trangThaiPhong' => PhongTro::TRANG_THAI_TRONG,
                'ghiChu' => 'Gác lửng đúc bê tông cao 2.1m đứng thẳng người, cầu thang ốp gỗ.',
            ],
            [
                'soPhong' => 'P103',
                'maLoaiPhong' => 1,
                'tang' => 'Tầng 1',
                'dienTich' => 16.00,
                'soNguoiToiDa' => 1,
                'donGiaMacDinh' => 2200000,
                'tienCocMacDinh' => 2200000,
                'tienNghi' => ['nong_lanh', 'giuong_nem', 'tu_quan_ao'],
                'trangThaiPhong' => PhongTro::TRANG_THAI_TRONG,
                'ghiChu' => 'Phòng nhỏ gọn cạnh nhà để xe, đi lại nhanh chóng tiện lợi.',
            ],
            [
                'soPhong' => 'P104',
                'maLoaiPhong' => 3,
                'tang' => 'Tầng 1',
                'dienTich' => 36.00,
                'soNguoiToiDa' => 4,
                'donGiaMacDinh' => 5200000,
                'tienCocMacDinh' => 5200000,
                'tienNghi' => ['dieu_hoa', 'nong_lanh', 'tu_lanh', 'ke_bep', 'ban_ghe', 'giuong_nem', 'tu_quan_ao'],
                'trangThaiPhong' => PhongTro::TRANG_THAI_TRONG,
                'ghiChu' => 'Căn hộ 2 gian rộng rãi, thích hợp gia đình nhỏ có con.',
            ],
            [
                'soPhong' => 'P201',
                'maLoaiPhong' => 4,
                'tang' => 'Tầng 2',
                'dienTich' => 26.00,
                'soNguoiToiDa' => 2,
                'donGiaMacDinh' => 3900000,
                'tienCocMacDinh' => 3900000,
                'tienNghi' => ['dieu_hoa', 'nong_lanh', 'tu_lanh', 'ke_bep', 'giuong_nem', 'ban_cong'],
                'trangThaiPhong' => PhongTro::TRANG_THAI_TRONG,
                'ghiChu' => 'Ban công hướng Đông đón gió và ánh nắng sớm, phơi đồ riêng.',
            ],
            [
                'soPhong' => 'P202',
                'maLoaiPhong' => 2,
                'tang' => 'Tầng 2',
                'dienTich' => 24.00,
                'soNguoiToiDa' => 2,
                'donGiaMacDinh' => 3300000,
                'tienCocMacDinh' => 3300000,
                'tienNghi' => ['dieu_hoa', 'nong_lanh', 'gac_lung', 'ke_bep'],
                'trangThaiPhong' => PhongTro::TRANG_THAI_TRONG,
                'ghiChu' => 'Vừa sơn mới màu trắng kem, vệ sinh công nghiệp sẵn đón khách.',
            ],
            [
                'soPhong' => 'P203',
                'maLoaiPhong' => 1,
                'tang' => 'Tầng 2',
                'dienTich' => 18.00,
                'soNguoiToiDa' => 2,
                'donGiaMacDinh' => 2500000,
                'tienCocMacDinh' => 2500000,
                'tienNghi' => ['dieu_hoa', 'nong_lanh', 'giuong_nem'],
                'trangThaiPhong' => PhongTro::TRANG_THAI_TRONG,
                'ghiChu' => 'Phòng yên tĩnh, cửa sổ cách âm tốt, hợp người làm việc online.',
            ],
            [
                'soPhong' => 'P204',
                'maLoaiPhong' => 1,
                'tang' => 'Tầng 2',
                'dienTich' => 17.00,
                'soNguoiToiDa' => 2,
                'donGiaMacDinh' => 2300000,
                'tienCocMacDinh' => 2300000,
                'tienNghi' => ['nong_lanh', 'ke_bep'],
                'trangThaiPhong' => PhongTro::TRANG_THAI_DANG_SUA_CHUA,
                'ghiChu' => 'Đang thay gạch men nhà tắm và vòi nước, dự kiến xong ngày 15.',
            ],
            [
                'soPhong' => 'P301',
                'maLoaiPhong' => 4,
                'tang' => 'Tầng 3',
                'dienTich' => 30.00,
                'soNguoiToiDa' => 2,
                'donGiaMacDinh' => 4500000,
                'tienCocMacDinh' => 4500000,
                'tienNghi' => ['dieu_hoa', 'nong_lanh', 'may_giat', 'tu_lanh', 'ke_bep', 'giuong_nem', 'ban_ghe'],
                'trangThaiPhong' => PhongTro::TRANG_THAI_TRONG,
                'ghiChu' => 'Căn áp mái view sân thượng lộng gió, trang bị máy giặt riêng.',
            ],
            [
                'soPhong' => 'P302',
                'maLoaiPhong' => 2,
                'tang' => 'Tầng 3',
                'dienTich' => 25.00,
                'soNguoiToiDa' => 3,
                'donGiaMacDinh' => 3100000,
                'tienCocMacDinh' => 3100000,
                'tienNghi' => ['dieu_hoa', 'nong_lanh', 'gac_lung', 'ke_bep', 'giuong_nem'],
                'trangThaiPhong' => PhongTro::TRANG_THAI_TRONG,
                'ghiChu' => 'Cửa thông ra sân phơi chung rộng rãi trên tầng thượng.',
            ],
            [
                'soPhong' => 'P303',
                'maLoaiPhong' => 1,
                'tang' => 'Tầng 3',
                'dienTich' => 16.00,
                'soNguoiToiDa' => 1,
                'donGiaMacDinh' => 2300000,
                'tienCocMacDinh' => 2300000,
                'tienNghi' => ['dieu_hoa', 'nong_lanh', 'giuong_nem'],
                'trangThaiPhong' => PhongTro::TRANG_THAI_TRONG,
                'ghiChu' => 'Phòng nhỏ gọn, giá rẻ phù hợp với sinh viên độc thân.',
            ],
        ];

        $phongMap = [];
        foreach ($danhSachPhongData as $pData) {
            $phong = PhongTro::create(array_merge($pData, ['dangHoatDong' => 1]));
            $phongMap[$pData['soPhong']] = $phong;
        }

        // 4. TẠO 14 KHÁCH THUÊ THỰC TẾ (bao gồm cả khách thiếu CCCD/SĐT để test nghiệp vụ)
        $danhSachKhachData = [
            [
                'email' => 'nguyenvana@example.com',
                'hoTen' => 'Nguyễn Văn A',
                'ngaySinh' => '1998-05-15',
                'gioiTinh' => 'NAM',
                'soCCCD' => '001098012345',
                'ngayCapCCCD' => '2021-08-10',
                'noiCapCCCD' => 'Cục CSQLHC về TTXH',
                'soDienThoai' => '0912345678',
                'diaChi' => 'Phường Dịch Vọng Hậu, Quận Cầu Giấy, Hà Nội',
                'ngheNghiep' => 'Kỹ sư phần mềm (FPT)',
                'bienSoXe' => '29-X1 888.88',
                'nguoiLienHeKhanCap' => 'Nguyễn Văn Hùng (Bố)',
                'sdtKhanCap' => '0912111222',
                'quanHeKhanCap' => 'Bố ruột',
                'daDangKyTamTru' => 1,
            ],
            [
                'email' => null,
                'hoTen' => 'Lê Quốc Bảo',
                'ngaySinh' => '1999-08-20',
                'gioiTinh' => 'NAM',
                'soCCCD' => '001099023456',
                'ngayCapCCCD' => '2021-10-15',
                'noiCapCCCD' => 'Cục CSQLHC về TTXH',
                'soDienThoai' => '0913456789',
                'diaChi' => 'Phường Ô Chợ Dừa, Quận Đống Đa, Hà Nội',
                'ngheNghiep' => 'Thiết kế đồ họa (Designer)',
                'bienSoXe' => '29-E1 678.90',
                'nguoiLienHeKhanCap' => 'Lê Hoàng Minh (Anh)',
                'sdtKhanCap' => '0913222333',
                'quanHeKhanCap' => 'Anh trai',
                'daDangKyTamTru' => 1,
            ],
            [
                'email' => 'tranthimai@gmail.com',
                'hoTen' => 'Trần Thị Mai',
                'ngaySinh' => '2001-11-03',
                'gioiTinh' => 'NU',
                'soCCCD' => '036201011223',
                'ngayCapCCCD' => '2022-03-20',
                'noiCapCCCD' => 'Cục CSQLHC về TTXH',
                'soDienThoai' => '0987654321',
                'diaChi' => 'Phường Lộc Vượng, TP. Nam Định',
                'ngheNghiep' => 'Chuyên viên Marketing',
                'bienSoXe' => '18-B2 543.21',
                'nguoiLienHeKhanCap' => 'Trần Văn Đức (Bố)',
                'sdtKhanCap' => '0987111333',
                'quanHeKhanCap' => 'Bố ruột',
                'daDangKyTamTru' => 1,
            ],
            [
                'email' => 'lehoangnam@gmail.com',
                'hoTen' => 'Lê Hoàng Nam',
                'ngaySinh' => '1992-03-25',
                'gioiTinh' => 'NAM',
                'soCCCD' => '079092004567',
                'ngayCapCCCD' => '2021-05-12',
                'noiCapCCCD' => 'Cục CSQLHC về TTXH',
                'soDienThoai' => '0908112233',
                'diaChi' => 'Phường 7, Quận 3, TP. Hồ Chí Minh',
                'ngheNghiep' => 'Trưởng phòng kinh doanh',
                'bienSoXe' => '59-P1 999.66',
                'nguoiLienHeKhanCap' => 'Lê Quang Liêm (Bố)',
                'sdtKhanCap' => '0908777888',
                'quanHeKhanCap' => 'Bố',
                'daDangKyTamTru' => 1,
            ],
            [
                'email' => null,
                'hoTen' => 'Phạm Thúy Nga',
                'ngaySinh' => '1995-09-12',
                'gioiTinh' => 'NU',
                'soCCCD' => '079095006789',
                'ngayCapCCCD' => '2021-06-18',
                'noiCapCCCD' => 'Cục CSQLHC về TTXH',
                'soDienThoai' => '0909445566',
                'diaChi' => 'Phường 2, Quận Tân Bình, TP. Hồ Chí Minh',
                'ngheNghiep' => 'Kế toán tổng hợp',
                'bienSoXe' => '59-V2 123.88',
                'nguoiLienHeKhanCap' => 'Lê Hoàng Nam (Chồng)',
                'sdtKhanCap' => '0908112233',
                'quanHeKhanCap' => 'Chồng',
                'daDangKyTamTru' => 1,
            ],
            [
                'email' => 'vuthihuong@gmail.com',
                'hoTen' => 'Vũ Thị Hương',
                'ngaySinh' => '2000-07-18',
                'gioiTinh' => 'NU',
                'soCCCD' => '031200008899',
                'ngayCapCCCD' => '2022-01-10',
                'noiCapCCCD' => 'Cục CSQLHC về TTXH',
                'soDienThoai' => '0936123456',
                'diaChi' => 'Phường Cầu Đất, Quận Ngô Quyền, Hải Phòng',
                'ngheNghiep' => 'Nhân viên tuyển dụng HR',
                'bienSoXe' => '15-B1 789.12',
                'nguoiLienHeKhanCap' => 'Vũ Đình Toàn (Bố)',
                'sdtKhanCap' => '0936444555',
                'quanHeKhanCap' => 'Bố ruột',
                'daDangKyTamTru' => 1,
            ],
            [
                'email' => null,
                'hoTen' => 'Hoàng Diệu Linh',
                'ngaySinh' => '2002-04-10',
                'gioiTinh' => 'NU',
                'soCCCD' => '031202007788',
                'ngayCapCCCD' => '2022-09-05',
                'noiCapCCCD' => 'Cục CSQLHC về TTXH',
                'soDienThoai' => '0936789012',
                'diaChi' => 'Phường An Dương, Quận Lê Chân, Hải Phòng',
                'ngheNghiep' => 'Sinh viên năm cuối ĐH Ngoại Thương',
                'bienSoXe' => '15-H1 234.56',
                'nguoiLienHeKhanCap' => 'Hoàng Văn Thắng (Bố)',
                'sdtKhanCap' => '0936555666',
                'quanHeKhanCap' => 'Bố ruột',
                'daDangKyTamTru' => 1,
            ],
            [
                'email' => 'dominhtuan@gmail.com',
                'hoTen' => 'Đỗ Minh Tuấn',
                'ngaySinh' => '1997-12-08',
                'gioiTinh' => 'NAM',
                'soCCCD' => '024097003456',
                'ngayCapCCCD' => '2021-09-14',
                'noiCapCCCD' => 'Cục CSQLHC về TTXH',
                'soDienThoai' => '0978998877',
                'diaChi' => 'Thị trấn Bích Động, Thị xã Việt Yên, Bắc Giang',
                'ngheNghiep' => 'Kỹ thuật viên Viettel Telecom',
                'bienSoXe' => '98-K1 456.78',
                'nguoiLienHeKhanCap' => 'Đỗ Văn Cường (Anh)',
                'sdtKhanCap' => '0978111222',
                'quanHeKhanCap' => 'Anh ruột',
                'daDangKyTamTru' => 1,
            ],
            [
                'email' => 'buianhkhoa@gmail.com',
                'hoTen' => 'Bùi Anh Khoa',
                'ngaySinh' => '1996-01-22',
                'gioiTinh' => 'NAM',
                'soCCCD' => '040096001234',
                'ngayCapCCCD' => '2021-11-20',
                'noiCapCCCD' => 'Cục CSQLHC về TTXH',
                'soDienThoai' => '0945678123',
                'diaChi' => 'Phường Hưng Dũng, TP. Vinh, Nghệ An',
                'ngheNghiep' => 'Bác sĩ nội trú Bệnh viện Đại học Y',
                'bienSoXe' => '37-B2 678.99',
                'nguoiLienHeKhanCap' => 'Bùi Trọng Nghĩa (Bố)',
                'sdtKhanCap' => '0945333444',
                'quanHeKhanCap' => 'Bố ruột',
                'daDangKyTamTru' => 1,
            ],
            [
                'email' => 'nguyenvanquang@gmail.com',
                'hoTen' => 'Nguyễn Văn Quang',
                'ngaySinh' => '2003-06-30',
                'gioiTinh' => 'NAM',
                'soCCCD' => '019203005544',
                'ngayCapCCCD' => '2023-02-15',
                'noiCapCCCD' => 'Cục CSQLHC về TTXH',
                'soDienThoai' => '0961234888',
                'diaChi' => 'Phường Ba Hàng, TP. Phổ Yên, Thái Nguyên',
                'ngheNghiep' => 'Sinh viên K66 ĐH Bách Khoa',
                'bienSoXe' => '20-B1 567.89',
                'nguoiLienHeKhanCap' => 'Nguyễn Văn Tuấn (Bố)',
                'sdtKhanCap' => '0961999000',
                'quanHeKhanCap' => 'Bố',
                'daDangKyTamTru' => 0,
            ],
            [
                'email' => null,
                'hoTen' => 'Đặng Thu Hằng',
                'ngaySinh' => '2001-08-14',
                'gioiTinh' => 'NU',
                'soCCCD' => '038201004433',
                'ngayCapCCCD' => '2022-07-12',
                'noiCapCCCD' => 'Cục CSQLHC về TTXH',
                'soDienThoai' => '0915678999',
                'diaChi' => 'Phường Ba Đình, TP. Thanh Hóa',
                'ngheNghiep' => 'Dược sĩ Nhà thuốc Long Châu',
                'bienSoXe' => '36-B3 890.12',
                'nguoiLienHeKhanCap' => 'Đặng Xuân Hòa (Bố)',
                'sdtKhanCap' => '0915111222',
                'quanHeKhanCap' => 'Bố ruột',
                'daDangKyTamTru' => 0,
            ],
            [
                'email' => null,
                'hoTen' => 'Phan Văn Hậu',
                'ngaySinh' => '1994-10-05',
                'gioiTinh' => 'NAM',
                'soCCCD' => '044094008877',
                'ngayCapCCCD' => '2020-12-05',
                'noiCapCCCD' => 'Cục CSQLHC về TTXH',
                'soDienThoai' => '0981223344',
                'diaChi' => 'Phường Đồng Phú, TP. Đồng Hới, Quảng Bình',
                'ngheNghiep' => 'Kiến trúc sư nội thất',
                'bienSoXe' => '73-F1 112.23',
                'nguoiLienHeKhanCap' => 'Phan Văn Hải (Anh)',
                'sdtKhanCap' => '0981888999',
                'quanHeKhanCap' => 'Anh trai',
                'daDangKyTamTru' => 1,
            ],
            // Khách chưa có cả CCCD và SĐT (hợp lệ theo schema mới khi thêm nhanh/ở cùng)
            [
                'email' => null,
                'hoTen' => 'Trần Minh Tâm',
                'ngaySinh' => '2004-04-12',
                'gioiTinh' => 'NAM',
                'soCCCD' => null,
                'ngayCapCCCD' => null,
                'noiCapCCCD' => 'Cục CSQLHC về TTXH',
                'soDienThoai' => null,
                'diaChi' => null,
                'ngheNghiep' => 'Sinh viên năm 2',
                'bienSoXe' => null,
                'nguoiLienHeKhanCap' => null,
                'sdtKhanCap' => null,
                'quanHeKhanCap' => null,
                'daDangKyTamTru' => 0,
            ],
            // Khách có SĐT nhưng thiếu CCCD (test cảnh báo bổ sung khi ký hợp đồng)
            [
                'email' => null,
                'hoTen' => 'Phạm Thị Hoa',
                'ngaySinh' => '2002-09-18',
                'gioiTinh' => 'NU',
                'soCCCD' => null,
                'ngayCapCCCD' => null,
                'noiCapCCCD' => 'Cục CSQLHC về TTXH',
                'soDienThoai' => '0909123000',
                'diaChi' => 'TP. Biên Hòa, Đồng Nai',
                'ngheNghiep' => 'Nhân viên bán hàng',
                'bienSoXe' => null,
                'nguoiLienHeKhanCap' => null,
                'sdtKhanCap' => null,
                'quanHeKhanCap' => null,
                'daDangKyTamTru' => 0,
            ],
            // --- NHÓM DỮ LIỆU KHÁCH THUÊ TRÙNG TÊN (PHỤC VỤ TEST TÌM KIẾM & LỌC THEO CCCD, GIỚI TÍNH, ĐỘ TUỔI) ---
            // Trùng tên "Nguyễn Văn A" (nhưng khác năm sinh, CCCD, SĐT, quê quán)
            [
                'maKhoa' => 'nguyen_van_a_2003',
                'email' => null,
                'hoTen' => 'Nguyễn Văn A',
                'ngaySinh' => '2003-04-10',
                'gioiTinh' => 'NAM',
                'soCCCD' => '034203009111',
                'ngayCapCCCD' => '2022-05-10',
                'noiCapCCCD' => 'Cục CSQLHC về TTXH',
                'soDienThoai' => '0911222334',
                'diaChi' => 'Phường Trần Lãm, TP. Thái Bình',
                'ngheNghiep' => 'Sinh viên ĐH Bách Khoa',
                'bienSoXe' => '17-B1 223.45',
                'nguoiLienHeKhanCap' => 'Nguyễn Văn Bình (Bố)',
                'sdtKhanCap' => '0911000111',
                'quanHeKhanCap' => 'Bố ruột',
                'daDangKyTamTru' => 1,
            ],
            [
                'maKhoa' => 'nguyen_van_a_1990',
                'email' => null,
                'hoTen' => 'Nguyễn Văn A',
                'ngaySinh' => '1990-11-25',
                'gioiTinh' => 'NAM',
                'soCCCD' => '079090007222',
                'ngayCapCCCD' => '2021-03-18',
                'noiCapCCCD' => 'Cục CSQLHC về TTXH',
                'soDienThoai' => '0903888991',
                'diaChi' => 'Quận Ninh Kiều, TP. Cần Thơ',
                'ngheNghiep' => 'Kỹ sư xây dựng',
                'bienSoXe' => '65-B1 991.22',
                'nguoiLienHeKhanCap' => 'Nguyễn Thị Lan (Vợ)',
                'sdtKhanCap' => '0903777882',
                'quanHeKhanCap' => 'Vợ',
                'daDangKyTamTru' => 1,
            ],
            // 3 người trùng tên "Trần Minh Anh" (khác giới tính Nam/Nữ, khác độ tuổi, khác CCCD)
            [
                'maKhoa' => 'tran_minh_anh_nu_2001',
                'email' => null,
                'hoTen' => 'Trần Minh Anh',
                'ngaySinh' => '2001-02-14',
                'gioiTinh' => 'NU',
                'soCCCD' => '036301004555',
                'ngayCapCCCD' => '2022-04-20',
                'noiCapCCCD' => 'Cục CSQLHC về TTXH',
                'soDienThoai' => '0972111445',
                'diaChi' => 'Phường Vị Xuyên, TP. Nam Định',
                'ngheNghiep' => 'Nhân viên ngân hàng',
                'bienSoXe' => '18-B2 445.67',
                'nguoiLienHeKhanCap' => 'Trần Văn Sơn (Bố)',
                'sdtKhanCap' => '0972000112',
                'quanHeKhanCap' => 'Bố ruột',
                'daDangKyTamTru' => 1,
            ],
            [
                'maKhoa' => 'tran_minh_anh_nam_2002',
                'email' => null,
                'hoTen' => 'Trần Minh Anh',
                'ngaySinh' => '2002-09-20',
                'gioiTinh' => 'NAM',
                'soCCCD' => '001202006777',
                'ngayCapCCCD' => '2022-08-12',
                'noiCapCCCD' => 'Cục CSQLHC về TTXH',
                'soDienThoai' => '0968222556',
                'diaChi' => 'Quận Thanh Xuân, Hà Nội',
                'ngheNghiep' => 'Lập trình viên Backend',
                'bienSoXe' => '29-G1 556.78',
                'nguoiLienHeKhanCap' => 'Trần Minh Quang (Anh)',
                'sdtKhanCap' => '0968111223',
                'quanHeKhanCap' => 'Anh trai',
                'daDangKyTamTru' => 1,
            ],
            [
                'maKhoa' => 'tran_minh_anh_nu_1995',
                'email' => null,
                'hoTen' => 'Trần Minh Anh',
                'ngaySinh' => '1995-07-08',
                'gioiTinh' => 'NU',
                'soCCCD' => '048195008999',
                'ngayCapCCCD' => '2021-09-01',
                'noiCapCCCD' => 'Cục CSQLHC về TTXH',
                'soDienThoai' => '0905333667',
                'diaChi' => 'Quận Hải Châu, TP. Đà Nẵng',
                'ngheNghiep' => 'Giáo viên tiếng Anh',
                'bienSoXe' => '43-D1 667.89',
                'nguoiLienHeKhanCap' => 'Trần Thị Hoa (Mẹ)',
                'sdtKhanCap' => '0905222334',
                'quanHeKhanCap' => 'Mẹ ruột',
                'daDangKyTamTru' => 1,
            ],
            // Trùng tên "Trần Thị Mai" (khác tuổi, CCCD và phòng đã ở so với Trần Thị Mai đang thuê P102)
            [
                'maKhoa' => 'tran_thi_mai_1993',
                'email' => null,
                'hoTen' => 'Trần Thị Mai',
                'ngaySinh' => '1993-05-19',
                'gioiTinh' => 'NU',
                'soCCCD' => '040193005666',
                'ngayCapCCCD' => '2021-06-15',
                'noiCapCCCD' => 'Cục CSQLHC về TTXH',
                'soDienThoai' => '0944555667',
                'diaChi' => 'TP. Vinh, Nghệ An',
                'ngheNghiep' => 'Kế toán trưởng',
                'bienSoXe' => '37-B2 778.90',
                'nguoiLienHeKhanCap' => 'Trần Văn Long (Chồng)',
                'sdtKhanCap' => '0944111223',
                'quanHeKhanCap' => 'Chồng',
                'daDangKyTamTru' => 1,
            ],
        ];

        $khachMap = [];
        foreach ($danhSachKhachData as $kData) {
            $maKhoa = $kData['maKhoa'] ?? null;
            unset($kData['maKhoa']);

            $maNguoiDung = null;
            if (!empty($kData['email'])) {
                $user = NguoiDung::create([
                    'email' => $kData['email'],
                    'matKhau' => Hash::make('123456'),
                    'vaiTro' => 'KHACH_THUE',
                    'dangHoatDong' => 1,
                ]);
                $maNguoiDung = $user->maNguoiDung;
            }

            unset($kData['email']);
            $kData['maNguoiDung'] = $maNguoiDung;
            $kData['dangHoatDong'] = 1;

            $khach = KhachThue::create($kData);
            if ($maKhoa !== null) {
                $khachMap[$maKhoa] = $khach;
            } elseif (!isset($khachMap[$khach->hoTen])) {
                $khachMap[$khach->hoTen] = $khach;
            }
        }

        // 5. TẠO CÁC HỢP ĐỒNG + LỊCH SỬ CƯ TRÚ
        $ngayCuoiThangNay = Carbon::now()->endOfMonth()->format('Y-m-d');
        $danhSachHopDongData = [
            // HĐ 1: P101 - HIEU_LUC (có lịch sử 1 người đã rời đi trước đó)
            [
                'soPhong' => 'P101',
                'tenKhach' => 'Nguyễn Văn A',
                'ngayBatDau' => '2026-01-01',
                'ngayKetThuc' => '2026-12-31',
                'giaThueChot' => 4200000,
                'tienDatCoc' => 4200000,
                'tienHoanCoc' => null,
                'trangThaiHD' => HopDong::TRANG_THAI_HIEU_LUC,
                'ghiChu' => 'Hợp đồng thuê 1 năm, đóng tiền ngày mùng 5 hàng tháng.',
                'soXe' => 2,
                'cuTru' => [
                    ['tenKhach' => 'Nguyễn Văn A', 'ngayVaoO' => '2026-01-01', 'ngayRoiDi' => null, 'quanHe' => 'Người đại diện', 'ghiChu' => 'Người đứng tên hợp đồng'],
                    ['tenKhach' => 'Đặng Thu Hằng', 'ngayVaoO' => '2026-01-15', 'ngayRoiDi' => '2026-06-30', 'quanHe' => 'Bạn cùng phòng', 'ghiChu' => 'Đã chuyển công tác đi nơi khác'],
                    ['tenKhach' => 'Lê Quốc Bảo', 'ngayVaoO' => '2026-07-01', 'ngayRoiDi' => null, 'quanHe' => 'Bạn cùng phòng / Đồng nghiệp', 'ghiChu' => 'Vào ở thay chỗ Đặng Thu Hằng'],
                ],
            ],
            // HĐ 2: P102 - HIEU_LUC
            [
                'soPhong' => 'P102',
                'tenKhach' => 'Trần Thị Mai',
                'ngayBatDau' => '2026-02-15',
                'ngayKetThuc' => '2027-02-14',
                'giaThueChot' => 3200000,
                'tienDatCoc' => 3200000,
                'tienHoanCoc' => null,
                'trangThaiHD' => HopDong::TRANG_THAI_HIEU_LUC,
                'ghiChu' => 'Khách nữ ở 1 mình, giữ gìn phòng rất sạch sẽ.',
                'soXe' => 1,
                'cuTru' => [
                    ['tenKhach' => 'Trần Thị Mai', 'ngayVaoO' => '2026-02-15', 'ngayRoiDi' => null, 'quanHe' => 'Người đại diện', 'ghiChu' => null],
                ],
            ],
            // HĐ 3: P104 - HIEU_LUC (Gia đình)
            [
                'soPhong' => 'P104',
                'tenKhach' => 'Lê Hoàng Nam',
                'ngayBatDau' => '2025-10-01',
                'ngayKetThuc' => '2027-10-01',
                'giaThueChot' => 5200000,
                'tienDatCoc' => 5200000,
                'tienHoanCoc' => null,
                'trangThaiHD' => HopDong::TRANG_THAI_HIEU_LUC,
                'ghiChu' => 'Hộ gia đình thuê dài hạn.',
                'soXe' => 2,
                'cuTru' => [
                    ['tenKhach' => 'Lê Hoàng Nam', 'ngayVaoO' => '2025-10-01', 'ngayRoiDi' => null, 'quanHe' => 'Người đại diện', 'ghiChu' => null],
                    ['tenKhach' => 'Phạm Thúy Nga', 'ngayVaoO' => '2025-10-01', 'ngayRoiDi' => null, 'quanHe' => 'Vợ của người đại diện', 'ghiChu' => null],
                ],
            ],
            // HĐ 4: P201 - HIEU_LUC
            [
                'soPhong' => 'P201',
                'tenKhach' => 'Vũ Thị Hương',
                'ngayBatDau' => '2026-03-01',
                'ngayKetThuc' => '2027-02-28',
                'giaThueChot' => 3900000,
                'tienDatCoc' => 3900000,
                'tienHoanCoc' => null,
                'trangThaiHD' => HopDong::TRANG_THAI_HIEU_LUC,
                'ghiChu' => 'Khách thuê 2 chị em, có xe máy gửi dưới hầm.',
                'soXe' => 2,
                'cuTru' => [
                    ['tenKhach' => 'Vũ Thị Hương', 'ngayVaoO' => '2026-03-01', 'ngayRoiDi' => null, 'quanHe' => 'Người đại diện', 'ghiChu' => null],
                    ['tenKhach' => 'Hoàng Diệu Linh', 'ngayVaoO' => '2026-03-01', 'ngayRoiDi' => null, 'quanHe' => 'Em họ ở cùng học đại học', 'ghiChu' => null],
                ],
            ],
            // HĐ 5: P203 - SAP_HET_HAN -> trigger tự chuyển P203 sang SAP_TRA
            [
                'soPhong' => 'P203',
                'tenKhach' => 'Đỗ Minh Tuấn',
                'ngayBatDau' => '2026-04-01',
                'ngayKetThuc' => $ngayCuoiThangNay,
                'giaThueChot' => 2500000,
                'tienDatCoc' => 2500000,
                'tienHoanCoc' => null,
                'trangThaiHD' => HopDong::TRANG_THAI_SAP_HET_HAN,
                'ghiChu' => 'Khách đã báo trả phòng vào cuối tháng này.',
                'soXe' => 1,
                'cuTru' => [
                    ['tenKhach' => 'Đỗ Minh Tuấn', 'ngayVaoO' => '2026-04-01', 'ngayRoiDi' => null, 'quanHe' => 'Người đại diện', 'ghiChu' => null],
                ],
            ],
            // HĐ 6: P301 - HIEU_LUC
            [
                'soPhong' => 'P301',
                'tenKhach' => 'Bùi Anh Khoa',
                'ngayBatDau' => '2026-05-01',
                'ngayKetThuc' => '2027-04-30',
                'giaThueChot' => 4500000,
                'tienDatCoc' => 4500000,
                'tienHoanCoc' => null,
                'trangThaiHD' => HopDong::TRANG_THAI_HIEU_LUC,
                'ghiChu' => 'Bác sĩ trực viện thường xuyên, phòng dùng nghỉ ngơi.',
                'soXe' => 1,
                'cuTru' => [
                    ['tenKhach' => 'Bùi Anh Khoa', 'ngayVaoO' => '2026-05-01', 'ngayRoiDi' => null, 'quanHe' => 'Người đại diện', 'ghiChu' => null],
                ],
            ],
            // HĐ 7: P202 - Hợp đồng cũ DA_THANH_LY
            [
                'soPhong' => 'P202',
                'tenKhach' => 'Phan Văn Hậu',
                'ngayBatDau' => '2025-01-01',
                'ngayKetThuc' => '2025-12-31',
                'giaThueChot' => 3300000,
                'tienDatCoc' => 3300000,
                'tienHoanCoc' => 3300000,
                'trangThaiHD' => HopDong::TRANG_THAI_DA_THANH_LY,
                'ghiChu' => 'Đã hết hạn hợp đồng, bàn giao phòng nguyên vẹn và hoàn cọc đầy đủ.',
                'soXe' => 0,
                'cuTru' => [
                    ['tenKhach' => 'Phan Văn Hậu', 'ngayVaoO' => '2025-01-01', 'ngayRoiDi' => '2025-12-31', 'quanHe' => 'Người đại diện', 'ghiChu' => 'Đã trả phòng đúng hạn'],
                    ['tenKhach' => 'Trần Minh Tâm', 'ngayVaoO' => '2025-02-01', 'ngayRoiDi' => '2025-10-15', 'quanHe' => 'Em họ', 'ghiChu' => 'Chuyển ký túc xá'],
                    ['tenKhach' => 'tran_minh_anh_nu_1995', 'ngayVaoO' => '2025-03-01', 'ngayRoiDi' => '2025-08-31', 'quanHe' => 'Bạn cùng phòng', 'ghiChu' => 'Chuyển công tác về Đà Nẵng'],
                ],
            ],
            // HĐ 8: P302 - Hợp đồng cũ DA_THANH_LY (có các khách trùng tên Nguyễn Văn A, Trần Minh Anh, Trần Thị Mai ở chung)
            [
                'soPhong' => 'P302',
                'tenKhach' => 'nguyen_van_a_2003',
                'ngayBatDau' => '2025-03-01',
                'ngayKetThuc' => '2025-12-31',
                'giaThueChot' => 3100000,
                'tienDatCoc' => 3100000,
                'tienHoanCoc' => 3100000,
                'trangThaiHD' => HopDong::TRANG_THAI_DA_THANH_LY,
                'ghiChu' => 'Hợp đồng cũ đã thanh lý, đủ điều kiện test lọc khách trùng tên.',
                'soXe' => 0,
                'cuTru' => [
                    ['tenKhach' => 'nguyen_van_a_2003', 'ngayVaoO' => '2025-03-01', 'ngayRoiDi' => '2025-12-31', 'quanHe' => 'Người đại diện', 'ghiChu' => 'Đã tốt nghiệp và trả phòng'],
                    ['tenKhach' => 'tran_minh_anh_nam_2002', 'ngayVaoO' => '2025-03-01', 'ngayRoiDi' => '2025-10-31', 'quanHe' => 'Bạn đại học', 'ghiChu' => 'Chuyển gần công ty mới'],
                    ['tenKhach' => 'tran_thi_mai_1993', 'ngayVaoO' => '2025-06-01', 'ngayRoiDi' => '2025-12-31', 'quanHe' => 'Chị họ', 'ghiChu' => 'Ở cùng trong thời gian công tác'],
                ],
            ],
            // HĐ 9: P103 - Hợp đồng cũ DA_THANH_LY của Nguyễn Văn A (sinh 1990)
            [
                'soPhong' => 'P103',
                'tenKhach' => 'nguyen_van_a_1990',
                'ngayBatDau' => '2024-01-01',
                'ngayKetThuc' => '2024-12-31',
                'giaThueChot' => 2200000,
                'tienDatCoc' => 2200000,
                'tienHoanCoc' => 2200000,
                'trangThaiHD' => HopDong::TRANG_THAI_DA_THANH_LY,
                'ghiChu' => 'Đã kết thúc hợp đồng năm 2024.',
                'soXe' => 0,
                'cuTru' => [
                    ['tenKhach' => 'nguyen_van_a_1990', 'ngayVaoO' => '2024-01-01', 'ngayRoiDi' => '2024-12-31', 'quanHe' => 'Người đại diện', 'ghiChu' => 'Ở một mình'],
                ],
            ],
            // HĐ 10: P303 - Hợp đồng cũ DA_THANH_LY của Trần Minh Anh (Nữ, sinh 2001)
            [
                'soPhong' => 'P303',
                'tenKhach' => 'tran_minh_anh_nu_2001',
                'ngayBatDau' => '2025-06-01',
                'ngayKetThuc' => '2026-03-31',
                'giaThueChot' => 2300000,
                'tienDatCoc' => 2300000,
                'tienHoanCoc' => 2300000,
                'trangThaiHD' => HopDong::TRANG_THAI_DA_THANH_LY,
                'ghiChu' => 'Đã thanh lý hợp đồng đúng hạn.',
                'soXe' => 0,
                'cuTru' => [
                    ['tenKhach' => 'tran_minh_anh_nu_2001', 'ngayVaoO' => '2025-06-01', 'ngayRoiDi' => '2026-03-31', 'quanHe' => 'Người đại diện', 'ghiChu' => 'Ở một mình'],
                ],
            ],
        ];

        $kyTruoc = Carbon::now()->subMonthNoOverflow();
        $kyHienTai = Carbon::now();

        foreach ($danhSachHopDongData as $hdData) {
            $phong = $phongMap[$hdData['soPhong']] ?? null;
            $khach = $khachMap[$hdData['tenKhach']] ?? null;

            if (!$phong || !$khach) {
                continue;
            }

            $hopDong = HopDong::create([
                'maPhong' => $phong->maPhong,
                'maKhach' => $khach->maKhach,
                'soLuongNguoi' => 0,
                'ngayBatDau' => $hdData['ngayBatDau'],
                'ngayKetThuc' => $hdData['ngayKetThuc'],
                'giaThueChot' => $hdData['giaThueChot'],
                'tienDatCoc' => $hdData['tienDatCoc'],
                'tienHoanCoc' => $hdData['tienHoanCoc'],
                'trangThaiHD' => $hdData['trangThaiHD'],
                'ghiChu' => $hdData['ghiChu'],
            ]);

            // Ghi nhận toàn bộ lịch sử cư trú
            foreach ($hdData['cuTru'] as $ct) {
                $khachCuTru = $khachMap[$ct['tenKhach']] ?? null;
                if ($khachCuTru) {
                    LichSuCuTru::create([
                        'maHopDong' => $hopDong->maHopDong,
                        'maKhach' => $khachCuTru->maKhach,
                        'ngayVaoO' => $ct['ngayVaoO'],
                        'ngayRoiDi' => $ct['ngayRoiDi'],
                        'quanHeVoiNguoiKy' => $ct['quanHe'],
                        'ghiChu' => $ct['ghiChu'],
                    ]);
                }
            }

            // Tạo dữ liệu DangKyDichVu, SuDungDichVu & PhieuThu cho 2 kỳ gần nhất đối với HĐ còn hiệu lực/sắp hết hạn
            if (in_array($hdData['trangThaiHD'], [HopDong::TRANG_THAI_HIEU_LUC, HopDong::TRANG_THAI_SAP_HET_HAN], true)) {
                $soXe = $hdData['soXe'];
                $mienPhiWifi = ($hdData['soPhong'] === 'P301');

                DangKyDichVu::create([
                    'maHopDong' => $hopDong->maHopDong,
                    'maDichVu' => $dichVuDien->maDichVu,
                    'soLuongDangKy' => 1,
                    'laMienPhi' => 0,
                    'dangSuDung' => 1,
                    'ngayBatDau' => $hdData['ngayBatDau'],
                ]);
                DangKyDichVu::create([
                    'maHopDong' => $hopDong->maHopDong,
                    'maDichVu' => $dichVuNuoc->maDichVu,
                    'soLuongDangKy' => 1,
                    'laMienPhi' => 0,
                    'dangSuDung' => 1,
                    'ngayBatDau' => $hdData['ngayBatDau'],
                ]);
                DangKyDichVu::create([
                    'maHopDong' => $hopDong->maHopDong,
                    'maDichVu' => $dichVuWifi->maDichVu,
                    'soLuongDangKy' => 1,
                    'laMienPhi' => $mienPhiWifi ? 1 : 0,
                    'dangSuDung' => 1,
                    'ngayBatDau' => $hdData['ngayBatDau'],
                    'ghiChu' => $mienPhiWifi ? 'Miễn phí Wi-Fi theo ưu đãi hợp đồng dài hạn' : null,
                ]);
                DangKyDichVu::create([
                    'maHopDong' => $hopDong->maHopDong,
                    'maDichVu' => $dichVuRac->maDichVu,
                    'soLuongDangKy' => 1,
                    'laMienPhi' => 0,
                    'dangSuDung' => 1,
                    'ngayBatDau' => $hdData['ngayBatDau'],
                ]);
                if ($soXe > 0) {
                    DangKyDichVu::create([
                        'maHopDong' => $hopDong->maHopDong,
                        'maDichVu' => $dichVuGiuXe->maDichVu,
                        'soLuongDangKy' => $soXe,
                        'laMienPhi' => 0,
                        'dangSuDung' => 1,
                        'ngayBatDau' => $hdData['ngayBatDau'],
                    ]);
                }

                $dienCuKy1 = rand(100, 250);
                $dienMoiKy1 = $dienCuKy1 + rand(60, 140);
                $nuocCuKy1 = rand(20, 40);
                $nuocMoiKy1 = $nuocCuKy1 + rand(5, 12);

                $tongDvKy1 = $this->taoSuDungDichVuKy(
                    $hopDong->maHopDong,
                    (int) $kyTruoc->month,
                    (int) $kyTruoc->year,
                    $dichVuDien,
                    $dichVuNuoc,
                    $dichVuWifi,
                    $dichVuRac,
                    $dichVuGiuXe,
                    $dienCuKy1,
                    $dienMoiKy1,
                    $nuocCuKy1,
                    $nuocMoiKy1,
                    $soXe
                );

                PhieuThu::create([
                    'maHopDong' => $hopDong->maHopDong,
                    'thang' => (int) $kyTruoc->month,
                    'nam' => (int) $kyTruoc->year,
                    'ngayLap' => $kyTruoc->copy()->endOfMonth()->format('Y-m-d'),
                    'hanThanhToan' => $kyHienTai->copy()->startOfMonth()->addDays(4)->format('Y-m-d'),
                    'tienPhong' => $hdData['giaThueChot'],
                    'tongTienDichVu' => $tongDvKy1,
                    'trangThai' => PhieuThu::TRANG_THAI_DA_THANH_TOAN,
                    'ngayThanhToan' => $kyHienTai->copy()->startOfMonth()->addDays(2)->format('Y-m-d'),
                    'phuongThucThanhToan' => 'CHUYEN_KHOAN',
                    'ghiChu' => 'Đã thanh toán đầy đủ kỳ ' . $kyTruoc->format('m/Y'),
                ]);

                // Kỳ hiện tại: chỉ số cũ nối tiếp chỉ số mới của kỳ trước
                $dienMoiKy2 = $dienMoiKy1 + rand(70, 160);
                $nuocMoiKy2 = $nuocMoiKy1 + rand(6, 14);

                $tongDvKy2 = $this->taoSuDungDichVuKy(
                    $hopDong->maHopDong,
                    (int) $kyHienTai->month,
                    (int) $kyHienTai->year,
                    $dichVuDien,
                    $dichVuNuoc,
                    $dichVuWifi,
                    $dichVuRac,
                    $dichVuGiuXe,
                    $dienMoiKy1,
                    $dienMoiKy2,
                    $nuocMoiKy1,
                    $nuocMoiKy2,
                    $soXe
                );

                $daThanhToan = in_array($hdData['soPhong'], ['P101', 'P102', 'P104', 'P201'], true);
                PhieuThu::create([
                    'maHopDong' => $hopDong->maHopDong,
                    'thang' => (int) $kyHienTai->month,
                    'nam' => (int) $kyHienTai->year,
                    'ngayLap' => $kyHienTai->copy()->startOfMonth()->addDays(4)->format('Y-m-d'),
                    'hanThanhToan' => $kyHienTai->copy()->startOfMonth()->addDays(10)->format('Y-m-d'),
                    'tienPhong' => $hdData['giaThueChot'],
                    'tongTienDichVu' => $tongDvKy2,
                    'trangThai' => $daThanhToan ? PhieuThu::TRANG_THAI_DA_THANH_TOAN : PhieuThu::TRANG_THAI_CHUA_THANH_TOAN,
                    'ngayThanhToan' => $daThanhToan ? $kyHienTai->copy()->startOfMonth()->addDays(6)->format('Y-m-d') : null,
                    'phuongThucThanhToan' => $daThanhToan ? 'CHUYEN_KHOAN' : null,
                    'ghiChu' => 'Tiền phòng và dịch vụ tháng ' . $kyHienTai->format('m/Y'),
                ]);
            }
        }
    }

    /**
     * Ghi nhận 5 dịch vụ cho 1 hợp đồng trong 1 kỳ và trả về tổng tiền dịch vụ.
     */
    private function taoSuDungDichVuKy(
        int $maHopDong,
        int $thang,
        int $nam,
        DichVu $dien,
        DichVu $nuoc,
        DichVu $wifi,
        DichVu $rac,
        DichVu $giuXe,
        int $dienCu,
        int $dienMoi,
        int $nuocCu,
        int $nuocMoi,
        int $soXe
    ) {
        SuDungDichVu::create([
            'maHopDong' => $maHopDong,
            'maDichVu' => $dien->maDichVu,
            'thang' => $thang,
            'nam' => $nam,
            'chiSoCu' => $dienCu,
            'chiSoMoi' => $dienMoi,
            'soLuong' => $dienMoi - $dienCu,
            'donGiaApDung' => $dien->donGia,
        ]);

        SuDungDichVu::create([
            'maHopDong' => $maHopDong,
            'maDichVu' => $nuoc->maDichVu,
            'thang' => $thang,
            'nam' => $nam,
            'chiSoCu' => $nuocCu,
            'chiSoMoi' => $nuocMoi,
            'soLuong' => $nuocMoi - $nuocCu,
            'donGiaApDung' => $nuoc->donGia,
        ]);

        SuDungDichVu::create([
            'maHopDong' => $maHopDong,
            'maDichVu' => $wifi->maDichVu,
            'thang' => $thang,
            'nam' => $nam,
            'soLuong' => 1,
            'donGiaApDung' => $wifi->donGia,
        ]);

        SuDungDichVu::create([
            'maHopDong' => $maHopDong,
            'maDichVu' => $rac->maDichVu,
            'thang' => $thang,
            'nam' => $nam,
            'soLuong' => 1,
            'donGiaApDung' => $rac->donGia,
        ]);

        if ($soXe > 0) {
            SuDungDichVu::create([
                'maHopDong' => $maHopDong,
                'maDichVu' => $giuXe->maDichVu,
                'thang' => $thang,
                'nam' => $nam,
                'soLuong' => $soXe,
                'donGiaApDung' => $giuXe->donGia,
            ]);
        }

        return (($dienMoi - $dienCu) * (int) $dien->donGia)
            + (($nuocMoi - $nuocCu) * (int) $nuoc->donGia)
            + (int) $wifi->donGia
            + (int) $rac->donGia
            + ($soXe * (int) $giuXe->donGia);
    }
}
