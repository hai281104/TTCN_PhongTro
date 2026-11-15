# GEMINI.md — Bản đồ dự án Quản Lý Nhà Trọ

> Mục tiêu: Cung cấp ngữ cảnh nhanh cho mọi model để không phải quét lại toàn bộ codebase. Chỉ đọc `RULES.md` hoặc `quan_ly_nha_tro.sql` khi cần tra chi tiết quy tắc UI/Git hoặc schema cột CSDL.

## 1. Tech Stack & Môi trường
- **Backend:** Laravel 8 (`PHP ^7.3`), MySQL (`quan_ly_nha_tro`, schema tại `quan_ly_nha_tro.sql`).
- **Frontend:** Blade Templates (`resources/views/`), Laravel Mix 5 (`webpack.mix.js`), CSS/JS tách riêng tại `public/css/` và `public/js/`.
- **Test:** PHPUnit 9 (`php artisan test` hoặc `vendor/bin/phpunit`).
- **Build assets:** `npm run dev` / `npm run watch` / `npm run prod`.

## 2. Cấu trúc mã nguồn hiện có
- **Models (`app/Models/`):**
  - `NguoiDung`, `PhongTro`, `LoaiPhong`, `KhachThue`, `HopDong`, `NguoiOCung`, `DichVu`, `ChiSoDienNuoc`, `HoaDon`, `ChiTietHoaDon`.
- **Controllers (`app/Http/Controllers/`):**
  - `DangNhapController` (xác thực), `TongQuanController` (dashboard chủ trọ & phòng của khách thuê), `PhongTroController` (phòng + loại phòng), `KhachThueController`, `HopDongController`, `NguoiOCungController`.
- **Middleware (`app/Http/Middleware/`):**
  - `KiemTraVaiTro` (alias `vaiTro`: `CHU_TRO`, `KHACH_THUE`).
- **Routes (`routes/web.php`):**
  - Guest: `/dang-nhap`, `/login`
  - `vaiTro:KHACH_THUE`: `/khach-thue/phong-cua-toi`
  - `vaiTro:CHU_TRO`: `/tong-quan`, `/phong-tro/*`, `/khach-thue/*`, `/hop-dong/*`, `/khach-o-cung/*`
- **Views (`resources/views/`):**
  - `xac-thuc/`, `partials/`, `quan-ly-phong/`, `quan-ly-khach-thue/`, `quan-ly-hop-dong/`, `quan-ly-khach-o-cung/`, `tong-quan-chu-tro.blade.php`, `tong-quan-khach-thue.blade.php`.

## 3. Quy tắc cốt lõi (tóm tắt từ `RULES.md`)
- **Đặt tên 100% tiếng Việt không dấu:**
  - Biến & hàm `camelCase` (`layDanhSachPhong()`, `$maPhong`, `$dangHoatDong`); không trộn Anh–Việt.
  - Model/Controller `PascalCase`; Route/View/CSS/JS `kebab-case`.
  - Enum `UPPER_SNAKE_CASE`: `CHU_TRO`, `KHACH_THUE`, `TRONG`, `DANG_THUE`, `DANG_SUA_CHUA`, `HIEU_LUC`, `DA_KET_THUC`, `CON_NO`, `DA_THANH_TOAN`.
- **CSDL & Nghiệp vụ:**
  - Xóa mềm bằng `dangHoatDong = 0` (không xóa cứng `PhongTro`, `KhachThue`, `NguoiDung`).
  - Không đưa cột `GENERATED ALWAYS` vào `$fillable`: `HopDong.phongDangThue`, `ChiSoDienNuoc.soDienTieuThu`, `ChiSoDienNuoc.soNuocTieuThu`, `ChiTietHoaDon.thanhTien`.
- **Frontend:**
  - Giao diện monochrome trắng/xám (`bg-zinc-50`, `bg-white`, `border-zinc-200`).
  - Không viết `<style>` hoặc `<script>` inline trong Blade; tách ra `public/css/<ten-man-hinh>.css` và `public/js/<ten-man-hinh>.js`.

