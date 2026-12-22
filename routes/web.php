<?php

use App\Http\Controllers\DangNhapController;
use App\Http\Controllers\DichVuController;
use App\Http\Controllers\HopDongController;
use App\Http\Controllers\KhaiBaoNguoiOCungController;
use App\Http\Controllers\KhachThueController;
use App\Http\Controllers\LichSuCuTruController;
use App\Http\Controllers\NguoiOCungController;
use App\Http\Controllers\PhieuThuController;
use App\Http\Controllers\PhongTroController;
use App\Http\Controllers\SuDungDichVuController;
use App\Http\Controllers\TaiKhoanKhachController;
use App\Http\Controllers\TepHoSoController;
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
    Route::post('/tai-khoan/doi-mat-khau', [TaiKhoanKhachController::class, 'doiMatKhau'])->name('tai-khoan.doi-mat-khau');

    Route::get('/tep-ho-so/khach-thue/{maKhach}/{loaiAnh}', [TepHoSoController::class, 'anhKhachThue'])
        ->where(['maKhach' => '[0-9]+', 'loaiAnh' => 'chan-dung|cccd-mat-truoc|cccd-mat-sau'])
        ->name('tep-ho-so.khach-thue');
    Route::get('/tep-ho-so/khai-bao/{maKhaiBao}/{loaiAnh}', [TepHoSoController::class, 'anhKhaiBao'])
        ->where(['maKhaiBao' => '[0-9]+', 'loaiAnh' => 'chan-dung|cccd-mat-truoc|cccd-mat-sau'])
        ->name('tep-ho-so.khai-bao');

    Route::middleware('vaiTro:KHACH_THUE')->group(function () {
        Route::get('/khach-thue/phong-cua-toi', [TongQuanController::class, 'phongCuaToi'])->name('khach-thue.phong-cua-toi');
        Route::post('/khach-thue/hinh-anh-ca-nhan', [TaiKhoanKhachController::class, 'capNhatAnhCaNhan'])->name('khach-thue.cap-nhat-anh-ca-nhan');
        Route::post('/khach-thue/khai-bao-o-cung', [TaiKhoanKhachController::class, 'taoKhaiBaoNguoiOCung'])->name('khach-thue.khai-bao-o-cung.tao-moi');
        Route::delete('/khach-thue/khai-bao-o-cung/{maKhaiBao}', [TaiKhoanKhachController::class, 'huyKhaiBaoNguoiOCung'])
            ->where(['maKhaiBao' => '[0-9]+'])
            ->name('khach-thue.khai-bao-o-cung.huy');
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
            Route::post('/{maKhach}/hinh-anh', [KhachThueController::class, 'capNhatAnh'])->name('cap-nhat-anh');
            Route::patch('/{maKhach}/dinh-danh', [KhachThueController::class, 'capNhatDinhDanh'])->name('cap-nhat-dinh-danh');
            Route::patch('/{maKhach}/tam-tru', [KhachThueController::class, 'doiTrangThaiTamTru'])->name('doi-trang-thai-tam-tru');
            Route::patch('/{maKhach}/quyen-khai-bao', [KhachThueController::class, 'doiQuyenTuKhaiBao'])->name('doi-quyen-khai-bao');
            Route::post('/{maKhach}/moi-quan-he', [KhachThueController::class, 'luuMoiQuanHe'])->name('moi-quan-he.luu');
            Route::delete('/{maKhach}/moi-quan-he/{maKhachLienKet}', [KhachThueController::class, 'xoaMoiQuanHe'])
                ->where(['maKhachLienKet' => '[0-9]+'])
                ->name('moi-quan-he.xoa');
            Route::post('/{maKhach}/cap-tai-khoan', [KhachThueController::class, 'capTaiKhoan'])->name('cap-tai-khoan');
            Route::delete('/{maKhach}', [KhachThueController::class, 'xoaMem'])->name('xoa-mem');
            Route::patch('/{maKhach}/khoi-phuc', [KhachThueController::class, 'khoiPhuc'])->name('khoi-phuc');
        });

        Route::prefix('hop-dong')->name('hop-dong.')->where(['maHopDong' => '[0-9]+'])->group(function () {
            Route::get('/', [HopDongController::class, 'danhSach'])->name('danh-sach');
            Route::post('/', [HopDongController::class, 'taoMoi'])->name('tao-moi');
            Route::get('/{maHopDong}', [HopDongController::class, 'chiTiet'])->name('chi-tiet');
            Route::get('/{maHopDong}/chinh-sua', [HopDongController::class, 'hienThiChinhSua'])->name('chinh-sua');
            Route::put('/{maHopDong}', [HopDongController::class, 'capNhat'])->name('cap-nhat');
            Route::post('/{maHopDong}/nguoi-o-cung', [NguoiOCungController::class, 'themNhieuVaoHopDong'])->name('nguoi-o-cung.them-nhieu');
            Route::patch('/{maHopDong}/ket-thuc', [HopDongController::class, 'ketThuc'])->name('ket-thuc');
        });

        Route::prefix('khach-o-cung')->name('khach-o-cung.')->where(['maNguoiOCung' => '[0-9]+'])->group(function () {
            Route::get('/', [NguoiOCungController::class, 'danhSach'])->name('danh-sach');
            Route::post('/', [NguoiOCungController::class, 'taoMoi'])->name('tao-moi');
            Route::put('/{maNguoiOCung}', [NguoiOCungController::class, 'capNhat'])->name('cap-nhat');
            Route::patch('/{maNguoiOCung}/roi-phong', [NguoiOCungController::class, 'roiPhong'])->name('roi-phong');
            Route::delete('/{maNguoiOCung}', [NguoiOCungController::class, 'xoaMoiQuanHe'])->name('xoa');
        });

        Route::prefix('khai-bao-o-cung')->name('khai-bao-o-cung.')->where(['maKhaiBao' => '[0-9]+'])->group(function () {
            Route::get('/', [KhaiBaoNguoiOCungController::class, 'danhSach'])->name('danh-sach');
            Route::put('/{maKhaiBao}', [KhaiBaoNguoiOCungController::class, 'capNhat'])->name('cap-nhat');
            Route::patch('/{maKhaiBao}/duyet', [KhaiBaoNguoiOCungController::class, 'duyet'])->name('duyet');
            Route::patch('/{maKhaiBao}/tu-choi', [KhaiBaoNguoiOCungController::class, 'tuChoi'])->name('tu-choi');
            Route::delete('/{maKhaiBao}', [KhaiBaoNguoiOCungController::class, 'xoa'])->name('xoa');
        });

        Route::prefix('lich-su-luu-tru')->name('lich-su-luu-tru.')->where(['maKhach' => '[0-9]+'])->group(function () {
            Route::get('/', [LichSuCuTruController::class, 'danhSach'])->name('danh-sach');
            Route::get('/{maKhach}', [LichSuCuTruController::class, 'chiTietKhach'])->name('chi-tiet');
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
            Route::post('/dang-ky', [SuDungDichVuController::class, 'luuDangKyTheoPhong'])->name('luu-dang-ky');
            Route::post('/chot-so', [SuDungDichVuController::class, 'luuTheoHopDong'])->name('chot-so');
            Route::post('/', [SuDungDichVuController::class, 'taoMoi'])->name('tao-moi');
            Route::delete('/{maSuDung}', [SuDungDichVuController::class, 'xoa'])->name('xoa');
        });

        Route::prefix('phieu-thu')->name('phieu-thu.')->where(['maPhieuThu' => '[0-9]+'])->group(function () {
            Route::get('/', [PhieuThuController::class, 'danhSach'])->name('danh-sach');
            Route::post('/lap-theo-ky', [PhieuThuController::class, 'lapPhieuThuKy'])->name('lap-theo-ky');
            Route::get('/{maPhieuThu}/chi-tiet', [PhieuThuController::class, 'chiTietJson'])->name('chi-tiet');
            Route::get('/{maPhieuThu}/chinh-sua', [PhieuThuController::class, 'hienThiChinhSua'])->name('chinh-sua');
            Route::put('/{maPhieuThu}', [PhieuThuController::class, 'capNhatThuCong'])->name('cap-nhat');
            Route::patch('/{maPhieuThu}/thanh-toan', [PhieuThuController::class, 'xacNhanThanhToan'])->name('thanh-toan');
            Route::get('/{maPhieuThu}/xuat-phieu', [PhieuThuController::class, 'xuatPhieu'])->name('xuat-phieu');
            Route::delete('/{maPhieuThu}', [PhieuThuController::class, 'xoa'])->name('xoa');
        });
    });
});
