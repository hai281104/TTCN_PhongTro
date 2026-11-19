<?php

use App\Http\Controllers\DangNhapController;
use App\Http\Controllers\DichVuController;
use App\Http\Controllers\HopDongController;
use App\Http\Controllers\KhachThueController;
use App\Http\Controllers\NguoiOCungController;
use App\Http\Controllers\PhieuThuController;
use App\Http\Controllers\PhongTroController;
use App\Http\Controllers\SuDungDichVuController;
use App\Http\Controllers\TongQuanController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('dang-nhap.hien-thi');
});

Route::middleware('guest')->group(function () {
    Route::get('/dang-nhap', [DangNhapController::class, 'hienThiForm'])->name('dang-nhap.hien-thi');
    Route::post('/dang-nhap', [DangNhapController::class, 'xuLyDangNhap'])->name('dang-nhap.xu-ly');
    Route::get('/login', fn() => redirect()->route('dang-nhap.hien-thi'))->name('login');
});

Route::middleware('auth')->group(function () {
    Route::post('/dang-xuat', [DangNhapController::class, 'dangXuat'])->name('dang-xuat');

    Route::middleware('vaiTro:KHACH_THUE')->group(function () {
        Route::get('/khach-thue/phong-cua-toi', [TongQuanController::class, 'phongCuaToi'])->name('khach-thue.phong-cua-toi');
    });

    Route::middleware('vaiTro:CHU_TRO')->group(function () {
        Route::get('/tong-quan', [TongQuanController::class, 'tongQuanChuTro'])->name('tong-quan.chu-tro');

        Route::prefix('phong-tro')->name('phong-tro.')->where(['maPhong' => '[0-9]+', 'maLoaiPhong' => '[0-9]+'])->group(function () {
            Route::get('/', [PhongTroController::class, 'danhSach'])->name('danh-sach');
            Route::post('/', [PhongTroController::class, 'taoMoi'])->name('tao-moi');
            Route::post('/loai-phong', [PhongTroController::class, 'taoLoaiPhong'])->name('loai-phong.tao-moi');
            Route::put('/loai-phong/{maLoaiPhong}', [PhongTroController::class, 'capNhatLoaiPhong'])->name('loai-phong.cap-nhat');
            Route::delete('/loai-phong/{maLoaiPhong}', [PhongTroController::class, 'xoaLoaiPhong'])->name('loai-phong.xoa');
            Route::get('/{maPhong}', [PhongTroController::class, 'chiTiet'])->name('chi-tiet');
            Route::put('/{maPhong}', [PhongTroController::class, 'capNhat'])->name('cap-nhat');
            Route::patch('/{maPhong}/trang-thai', [PhongTroController::class, 'doiTrangThai'])->name('doi-trang-thai');
            Route::delete('/{maPhong}', [PhongTroController::class, 'xoaMem'])->name('xoa-mem');
            Route::patch('/{maPhong}/khoi-phuc', [PhongTroController::class, 'khoiPhuc'])->name('khoi-phuc');
        });

        Route::prefix('khach-thue')->name('khach-thue.')->where(['maKhach' => '[0-9]+'])->group(function () {
            Route::get('/', [KhachThueController::class, 'danhSach'])->name('danh-sach');
            Route::post('/', [KhachThueController::class, 'taoMoi'])->name('tao-moi');
            Route::get('/danh-sach-chon', [KhachThueController::class, 'danhSachChon'])->name('danh-sach-chon');
            Route::get('/{maKhach}', [KhachThueController::class, 'chiTiet'])->name('chi-tiet');
            Route::put('/{maKhach}', [KhachThueController::class, 'capNhat'])->name('cap-nhat');
            Route::patch('/{maKhach}/dinh-danh', [KhachThueController::class, 'capNhatDinhDanh'])->name('cap-nhat-dinh-danh');
            Route::patch('/{maKhach}/tam-tru', [KhachThueController::class, 'doiTrangThaiTamTru'])->name('doi-trang-thai-tam-tru');
            Route::post('/{maKhach}/cap-tai-khoan', [KhachThueController::class, 'capTaiKhoan'])->name('cap-tai-khoan');
            Route::delete('/{maKhach}', [KhachThueController::class, 'xoaMem'])->name('xoa-mem');
            Route::patch('/{maKhach}/khoi-phuc', [KhachThueController::class, 'khoiPhuc'])->name('khoi-phuc');
        });

        Route::prefix('hop-dong')->name('hop-dong.')->where(['maHopDong' => '[0-9]+'])->group(function () {
            Route::get('/', [HopDongController::class, 'danhSach'])->name('danh-sach');
            Route::post('/', [HopDongController::class, 'taoMoi'])->name('tao-moi');
            Route::get('/{maHopDong}', [HopDongController::class, 'chiTiet'])->name('chi-tiet');
            Route::patch('/{maHopDong}/ket-thuc', [HopDongController::class, 'ketThuc'])->name('ket-thuc');
        });

        Route::prefix('khach-o-cung')->name('khach-o-cung.')->where(['maNguoiOCung' => '[0-9]+'])->group(function () {
            Route::get('/', [NguoiOCungController::class, 'danhSach'])->name('danh-sach');
            Route::post('/', [NguoiOCungController::class, 'taoMoi'])->name('tao-moi');
            Route::put('/{maNguoiOCung}', [NguoiOCungController::class, 'capNhat'])->name('cap-nhat');
            Route::patch('/{maNguoiOCung}/roi-phong', [NguoiOCungController::class, 'roiPhong'])->name('roi-phong');
        });

        Route::prefix('dich-vu')->name('dich-vu.')->where(['maDichVu' => '[0-9]+'])->group(function () {
            Route::get('/', [DichVuController::class, 'danhSach'])->name('danh-sach');
            Route::post('/', [DichVuController::class, 'taoMoi'])->name('tao-moi');
            Route::put('/{maDichVu}', [DichVuController::class, 'capNhat'])->name('cap-nhat');
            Route::patch('/{maDichVu}/trang-thai', [DichVuController::class, 'doiTrangThai'])->name('doi-trang-thai');
            Route::delete('/{maDichVu}', [DichVuController::class, 'xoa'])->name('xoa');
        });

        Route::prefix('su-dung-dich-vu')->name('su-dung-dich-vu.')->where(['maSuDung' => '[0-9]+'])->group(function () {
            Route::get('/', [SuDungDichVuController::class, 'danhSach'])->name('danh-sach');
            Route::post('/chot-so', [SuDungDichVuController::class, 'luuTheoHopDong'])->name('chot-so');
            Route::post('/', [SuDungDichVuController::class, 'taoMoi'])->name('tao-moi');
            Route::delete('/{maSuDung}', [SuDungDichVuController::class, 'xoa'])->name('xoa');
        });

        Route::prefix('phieu-thu')->name('phieu-thu.')->where(['maPhieuThu' => '[0-9]+'])->group(function () {
            Route::get('/', [PhieuThuController::class, 'danhSach'])->name('danh-sach');
            Route::post('/lap-theo-ky', [PhieuThuController::class, 'lapPhieuThuKy'])->name('lap-theo-ky');
            Route::patch('/{maPhieuThu}/thanh-toan', [PhieuThuController::class, 'xacNhanThanhToan'])->name('thanh-toan');
            Route::get('/{maPhieuThu}/xuat-phieu', [PhieuThuController::class, 'xuatPhieu'])->name('xuat-phieu');
            Route::delete('/{maPhieuThu}', [PhieuThuController::class, 'xoa'])->name('xoa');
        });
    });
});
