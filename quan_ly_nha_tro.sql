-- =====================================================================
-- CƠ SỞ DỮ LIỆU: HỆ THỐNG QUẢN LÝ NHÀ TRỌ
-- Hệ quản trị: MySQL 5.7 / MySQL 8.0+
-- Bảng mã: utf8mb4 (hỗ trợ đầy đủ tiếng Việt có dấu)
-- =====================================================================

DROP DATABASE IF EXISTS quan_ly_nha_tro;
CREATE DATABASE quan_ly_nha_tro
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;
USE quan_ly_nha_tro;
SET NAMES utf8mb4;
SET CHARACTER SET utf8mb4;

-- =====================================================================
-- 1. NGƯỜI DÙNG (đăng nhập + phân quyền)
-- =====================================================================
CREATE TABLE NguoiDung (
    maNguoiDung   INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    email         VARCHAR(150) NOT NULL UNIQUE COMMENT 'Dùng làm tên đăng nhập',
    matKhau       VARCHAR(255) NOT NULL COMMENT 'Lưu mã băm (bcrypt/argon2), KHÔNG lưu mật khẩu thô',
    vaiTro        ENUM('CHU_TRO','KHACH_THUE') NOT NULL DEFAULT 'KHACH_THUE',
    dangHoatDong  TINYINT(1) NOT NULL DEFAULT 1,
    ngayTao       DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB COMMENT='Tài khoản đăng nhập: chủ trọ hoặc khách thuê';

-- =====================================================================
-- 2. THỂ LOẠI PHÒNG TRỌ (phân loại phòng)
-- =====================================================================
CREATE TABLE LoaiPhong (
    maLoaiPhong   INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    tenLoaiPhong  VARCHAR(100) NOT NULL UNIQUE COMMENT 'Tên thể loại phòng, vd: Phòng đơn, Gác lửng, Studio',
    soNguoiToiDa  TINYINT UNSIGNED NOT NULL DEFAULT 2 COMMENT 'Sức chứa tối đa (số người) theo thể loại phòng',
    dienTich      DECIMAL(6,2) NULL COMMENT 'Diện tích trung bình (m2)',
    donGiaGoiY    DECIMAL(12,0) NOT NULL DEFAULT 0 COMMENT 'Đơn giá tham khảo',
    moTa          VARCHAR(255) NULL,
    dangHoatDong  TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB COMMENT='Danh mục thể loại phòng trọ';

-- =====================================================================
-- 3. PHÒNG TRỌ
-- =====================================================================
CREATE TABLE PhongTro (
    maPhong        INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    soPhong        VARCHAR(20) NOT NULL UNIQUE,
    maLoaiPhong    INT UNSIGNED NULL DEFAULT NULL COMMENT 'Thể loại phòng',
    tang           VARCHAR(20) NOT NULL DEFAULT 'Tầng 1' COMMENT 'Vị trí tầng (Trệt, Tầng 1, Tầng 2...)',
    dienTich       DECIMAL(6,2) NULL COMMENT 'Diện tích thực tế của phòng (m2)',
    tienCocMacDinh DECIMAL(12,0) NOT NULL DEFAULT 0 COMMENT 'Tiền cọc gợi ý mặc định',
    tienNghi       TEXT NULL COMMENT 'JSON lưu danh sách tiện nghi nội thất có sẵn trong phòng',
    soNguoiToiDa   TINYINT UNSIGNED NOT NULL DEFAULT 2 COMMENT 'Số người tối đa được phép ở phòng này',
    donGiaMacDinh  DECIMAL(12,0) NOT NULL CHECK (donGiaMacDinh >= 0),
    trangThaiPhong ENUM('TRONG','DANG_THUE','SAP_TRA','SAP_THUE','DANG_SUA_CHUA') NOT NULL DEFAULT 'TRONG',
    ghiChu         VARCHAR(255) NULL,
    dangHoatDong   TINYINT(1) NOT NULL DEFAULT 1 COMMENT '0 = đã xóa mềm (ẩn)',
    CONSTRAINT fk_phong_loaiphong FOREIGN KEY (maLoaiPhong) REFERENCES LoaiPhong(maLoaiPhong)
) ENGINE=InnoDB COMMENT='Danh sách phòng trọ';

-- =====================================================================
-- 4. KHÁCH THUÊ
-- =====================================================================
CREATE TABLE KhachThue (
    maKhach            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    maNguoiDung        INT UNSIGNED NULL UNIQUE COMMENT 'NULL nếu khách chưa có tài khoản',
    hoTen              VARCHAR(100) NOT NULL,
    ngaySinh           DATE NOT NULL COMMENT 'Ngày sinh của khách thuê',
    gioiTinh           ENUM('NAM','NU','KHAC') NOT NULL DEFAULT 'NAM' COMMENT 'Giới tính',
    soCCCD             VARCHAR(12) NULL UNIQUE COMMENT 'Cho phép NULL; bắt buộc bổ sung khi đứng tên ký hợp đồng',
    ngayCapCCCD        DATE NULL COMMENT 'Ngày cấp thẻ CCCD',
    noiCapCCCD         VARCHAR(150) NULL DEFAULT 'Cục CSQLHC về TTXH' COMMENT 'Nơi cấp thẻ CCCD',
    soDienThoai        VARCHAR(15) NULL COMMENT 'Cho phép NULL; bắt buộc bổ sung khi đứng tên ký hợp đồng',
    diaChi             VARCHAR(255) NULL COMMENT 'Địa chỉ thường trú / quê quán',
    ngheNghiep         VARCHAR(100) NULL COMMENT 'Nghề nghiệp / Trường học / Cơ quan',
    bienSoXe           VARCHAR(30) NULL COMMENT 'Biển số xe máy quản lý nhà xe',
    nguoiLienHeKhanCap VARCHAR(100) NULL COMMENT 'Họ tên người liên hệ khi có sự cố khẩn cấp',
    sdtKhanCap         VARCHAR(15) NULL COMMENT 'Số điện thoại người liên hệ khẩn cấp',
    quanHeKhanCap      VARCHAR(50) NULL COMMENT 'Quan hệ với người liên hệ khẩn cấp (Bố/Mẹ/Anh/Chị/Bạn...)',
    daDangKyTamTru     TINYINT(1) NOT NULL DEFAULT 0 COMMENT '0 = Chưa đăng ký, 1 = Đã đăng ký tạm trú',
    anhCCCDMatTruoc    VARCHAR(255) NULL COMMENT 'Đường dẫn ảnh chụp/photo CCCD mặt trước',
    anhCCCDMatSau      VARCHAR(255) NULL COMMENT 'Đường dẫn ảnh chụp/photo CCCD mặt sau',
    anhChanDung        VARCHAR(255) NULL COMMENT 'Đường dẫn ảnh chân dung mới nhất của khách',
    choPhepTuKhaiBao   TINYINT(1) NOT NULL DEFAULT 1 COMMENT '1 = Cho phép khách tự khai báo người ở cùng, 0 = Chủ trọ đã khóa',
    lyDoKhoaKhaiBao    VARCHAR(255) NULL COMMENT 'Lý do chủ trọ khóa quyền tự khai báo',
    dangHoatDong       TINYINT(1) NOT NULL DEFAULT 1,
    CONSTRAINT fk_khach_nguoidung FOREIGN KEY (maNguoiDung)
        REFERENCES NguoiDung(maNguoiDung) ON DELETE SET NULL
) ENGINE=InnoDB COMMENT='Hồ sơ khách thuê (người đại diện hợp đồng và cư dân)';

-- =====================================================================
-- 4B. MỐI QUAN HỆ GIỮA CÁC KHÁCH THUÊ (quan hệ nhiều - nhiều)
-- =====================================================================
CREATE TABLE MoiQuanHeKhach (
    maMoiQuanHe  INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    maKhachNguon INT UNSIGNED NOT NULL COMMENT 'Mã khách thuê chủ thể A',
    maKhachDich  INT UNSIGNED NOT NULL COMMENT 'Mã khách thuê liên kết B',
    loaiQuanHe   VARCHAR(50) NOT NULL COMMENT 'Quan hệ của khách A đối với khách B (Cha, Mẹ, Con, Vợ, Chồng, Bạn bè...)',
    ghiChu       VARCHAR(255) NULL,
    ngayTao      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uq_moi_quan_he_cap (maKhachNguon, maKhachDich),
    CONSTRAINT fk_mqh_khach_nguon FOREIGN KEY (maKhachNguon) REFERENCES KhachThue(maKhach) ON DELETE CASCADE,
    CONSTRAINT fk_mqh_khach_dich  FOREIGN KEY (maKhachDich)  REFERENCES KhachThue(maKhach) ON DELETE CASCADE,
    CONSTRAINT chk_mqh_khac_nhau  CHECK (maKhachNguon <> maKhachDich)
) ENGINE=InnoDB COMMENT='Liên kết mối quan hệ nhiều-nhiều giữa các khách thuê trong hệ thống';

-- =====================================================================
-- 5. HỢP ĐỒNG THUÊ PHÒNG
-- =====================================================================
CREATE TABLE HopDong (
    maHopDong     INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    maPhong       INT UNSIGNED NOT NULL,
    maKhach       INT UNSIGNED NOT NULL COMMENT 'Người đại diện duy nhất ký hợp đồng',
    soLuongNguoi  TINYINT UNSIGNED NOT NULL DEFAULT 0 COMMENT 'Số người đang cư trú thực tế (đồng bộ từ LichSuCuTru)',
    ngayBatDau    DATE NOT NULL,
    ngayKetThuc   DATE NULL COMMENT 'Ngày khách dự kiến dọn đi / ngày kết thúc thực tế',
    giaThueChot   DECIMAL(12,0) NOT NULL CHECK (giaThueChot >= 0),
    tienDatCoc    DECIMAL(12,0) NOT NULL DEFAULT 0 CHECK (tienDatCoc >= 0),
    tienHoanCoc   DECIMAL(12,0) NULL COMMENT 'Số tiền cọc đã hoàn khi thanh lý hợp đồng',
    trangThaiHD   ENUM('CHO_HIEU_LUC','HIEU_LUC','SAP_HET_HAN','DA_THANH_LY') NOT NULL DEFAULT 'HIEU_LUC',
    ghiChu        VARCHAR(255) NULL,
    -- Đảm bảo mỗi phòng chỉ có tối đa 1 hợp đồng đang hiệu lực/sắp hết hạn và 1 hợp đồng chờ hiệu lực kế tiếp
    phongDangThue INT UNSIGNED GENERATED ALWAYS AS
        (IF(trangThaiHD IN ('HIEU_LUC','SAP_HET_HAN'), maPhong, NULL)) STORED,
    phongChoThue  INT UNSIGNED GENERATED ALWAYS AS
        (IF(trangThaiHD = 'CHO_HIEU_LUC', maPhong, NULL)) STORED,
    UNIQUE KEY uq_mot_hopdong_hieuluc (phongDangThue),
    UNIQUE KEY uq_mot_hopdong_chohieuluc (phongChoThue),
    CONSTRAINT fk_hopdong_phong FOREIGN KEY (maPhong) REFERENCES PhongTro(maPhong),
    CONSTRAINT fk_hopdong_khach FOREIGN KEY (maKhach) REFERENCES KhachThue(maKhach)
) ENGINE=InnoDB COMMENT='Hợp đồng gắn khách thuê đại diện với phòng';

-- =====================================================================
-- 5B. LỊCH SỬ CƯ TRÚ (Thay cho bảng NguoiOCung tĩnh)
-- =====================================================================
CREATE TABLE LichSuCuTru (
    maCuTru          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    maHopDong        INT UNSIGNED NOT NULL COMMENT 'Hợp đồng phòng cư trú',
    maKhach          INT UNSIGNED NOT NULL COMMENT 'Khách thuê đang hoặc từng cư trú',
    ngayVaoO         DATE NOT NULL COMMENT 'Ngày bắt đầu vào ở',
    ngayRoiDi        DATE NULL COMMENT 'NULL = đang ở hiện tại; có giá trị = đã rời đi',
    quanHeVoiNguoiKy VARCHAR(100) NULL COMMENT 'Ví dụ: Người đại diện, Vợ/Chồng, Bạn cùng phòng...',
    ghiChu           VARCHAR(255) NULL,
    -- Đảm bảo 1 khách chỉ đang cư trú (ngayRoiDi IS NULL) ở tối đa 1 hợp đồng tại một thời điểm
    khachDangO       INT UNSIGNED GENERATED ALWAYS AS
        (IF(ngayRoiDi IS NULL, maKhach, NULL)) STORED,
    UNIQUE KEY uq_mot_khach_dang_o (khachDangO),
    CONSTRAINT fk_cutru_hopdong FOREIGN KEY (maHopDong) REFERENCES HopDong(maHopDong) ON DELETE CASCADE,
    CONSTRAINT fk_cutru_khach FOREIGN KEY (maKhach) REFERENCES KhachThue(maKhach) ON DELETE RESTRICT
) ENGINE=InnoDB COMMENT='Lịch sử cư trú của khách thuê theo từng hợp đồng';

-- =====================================================================
-- 5C. KHAI BÁO NGƯỜI Ở CÙNG CHỜ CHỦ TRỌ KIỂM DUYỆT
-- =====================================================================
CREATE TABLE KhaiBaoNguoiOCung (
    maKhaiBao         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    maHopDong         INT UNSIGNED NOT NULL COMMENT 'Hợp đồng phòng xin bổ sung người ở cùng',
    maKhachGui        INT UNSIGNED NOT NULL COMMENT 'Khách thuê gửi yêu cầu khai báo',
    hoTen             VARCHAR(100) NOT NULL,
    ngaySinh          DATE NOT NULL,
    gioiTinh          ENUM('NAM','NU','KHAC') NOT NULL DEFAULT 'NAM',
    soCCCD            VARCHAR(12) NULL COMMENT 'Cho phép NULL đối với trẻ nhỏ hoặc người chưa có CCCD',
    soDienThoai       VARCHAR(15) NULL COMMENT 'Cho phép NULL',
    diaChi            VARCHAR(255) NULL,
    ngheNghiep        VARCHAR(100) NULL,
    quanHeVoiNguoiKy  VARCHAR(50) NOT NULL DEFAULT 'Bạn cùng phòng' COMMENT 'Quan hệ của người khai báo đối với người đứng tên hợp đồng',
    ngayVaoO          DATE NOT NULL COMMENT 'Ngày bắt đầu vào ở dự kiến / thực tế',
    ghiChu            VARCHAR(255) NULL,
    anhCCCDMatTruoc   VARCHAR(255) NULL COMMENT 'Đường dẫn ảnh chụp/photo CCCD mặt trước',
    anhCCCDMatSau     VARCHAR(255) NULL COMMENT 'Đường dẫn ảnh chụp/photo CCCD mặt sau',
    anhChanDung       VARCHAR(255) NULL COMMENT 'Đường dẫn ảnh chân dung',
    trangThaiDuyet    ENUM('CHO_DUYET','DA_DUYET','TU_CHOI') NOT NULL DEFAULT 'CHO_DUYET',
    lyDoTuChoi        VARCHAR(255) NULL,
    maNguoiDuyet      INT UNSIGNED NULL COMMENT 'Tài khoản chủ trọ đã duyệt hoặc từ chối',
    ngayGui           DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    ngayDuyet         DATETIME NULL,
    maKhachDaTao      INT UNSIGNED NULL COMMENT 'Hồ sơ KhachThue chính thức được tạo/gắn sau khi duyệt',
    maCuTruDaTao      INT UNSIGNED NULL COMMENT 'Bản ghi LichSuCuTru chính thức được tạo sau khi duyệt',
    CONSTRAINT fk_kb_hopdong    FOREIGN KEY (maHopDong)    REFERENCES HopDong(maHopDong)     ON DELETE CASCADE,
    CONSTRAINT fk_kb_khachgui   FOREIGN KEY (maKhachGui)   REFERENCES KhachThue(maKhach)     ON DELETE CASCADE,
    CONSTRAINT fk_kb_nguoiduyet FOREIGN KEY (maNguoiDuyet) REFERENCES NguoiDung(maNguoiDung) ON DELETE SET NULL,
    CONSTRAINT fk_kb_khachdatao FOREIGN KEY (maKhachDaTao) REFERENCES KhachThue(maKhach)     ON DELETE SET NULL,
    CONSTRAINT fk_kb_cutrudatao FOREIGN KEY (maCuTruDaTao) REFERENCES LichSuCuTru(maCuTru)   ON DELETE SET NULL
) ENGINE=InnoDB COMMENT='Danh sách khai báo người ở cùng do khách thuê gửi chờ chủ trọ xác nhận';

-- =====================================================================
-- 6. DỊCH VỤ (Danh mục dịch vụ & đơn giá hiện hành)
-- =====================================================================
CREATE TABLE DichVu (
    maDichVu    INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    tenDichVu   VARCHAR(100) NOT NULL UNIQUE,
    donGia      DECIMAL(12,0) NOT NULL CHECK (donGia >= 0),
    donViTinh   VARCHAR(30) NOT NULL COMMENT 'kWh, m3, phòng/tháng, chiếc/tháng, người/tháng...',
    loaiTinhPhi ENUM('THEO_CHI_SO','THEO_SO_LUONG','CO_DINH') NOT NULL COMMENT 'Cách tính tiền dịch vụ',
    dangApDung  TINYINT(1) NOT NULL DEFAULT 1 COMMENT '1 = đang áp dụng, 0 = ngưng sử dụng (xóa mềm)'
) ENGINE=InnoDB COMMENT='Danh mục dịch vụ và đơn giá hiện hành';

-- =====================================================================
-- 6B. ĐĂNG KÝ DỊCH VỤ THEO PHÒNG / HỢP ĐỒNG (Giữ nguyên qua các tháng)
-- =====================================================================
CREATE TABLE DangKyDichVu (
    maDangKy        INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    maHopDong       INT UNSIGNED NOT NULL COMMENT 'Hợp đồng của phòng đăng ký sử dụng dịch vụ',
    maDichVu        INT UNSIGNED NOT NULL COMMENT 'Dịch vụ trong danh mục',
    soLuongDangKy   DECIMAL(10,2) NOT NULL DEFAULT 1 COMMENT 'Định mức sử dụng hàng tháng (vd: 2 xe máy, 1 gói Wi-Fi)',
    laMienPhi       TINYINT(1) NOT NULL DEFAULT 0 COMMENT '1 = Miễn phí theo hợp đồng (0đ), 0 = Dịch vụ tính phí',
    donGiaThoaThuan DECIMAL(12,0) NULL COMMENT 'Đơn giá thỏa thuận riêng nếu khác danh mục (NULL = lấy giá danh mục)',
    dangSuDung      TINYINT(1) NOT NULL DEFAULT 1 COMMENT '1 = Đang sử dụng định kỳ, 0 = Đã ngưng sử dụng',
    ngayBatDau      DATE NULL COMMENT 'Ngày bắt đầu đăng ký dịch vụ',
    ngayKetThuc     DATE NULL COMMENT 'Ngày ngưng sử dụng dịch vụ',
    ghiChu          VARCHAR(255) NULL,
    UNIQUE KEY uq_dangky_hopdong_dv (maHopDong, maDichVu),
    CONSTRAINT fk_dangky_hopdong FOREIGN KEY (maHopDong) REFERENCES HopDong(maHopDong) ON DELETE CASCADE,
    CONSTRAINT fk_dangky_dichvu FOREIGN KEY (maDichVu) REFERENCES DichVu(maDichVu) ON DELETE RESTRICT
) ENGINE=InnoDB COMMENT='Danh sách dịch vụ phòng đang đăng ký sử dụng xuyên suốt các tháng';

-- =====================================================================
-- 7. SỬ DỤNG DỊCH VỤ (Ghi nhận theo hợp đồng và từng kỳ tháng/năm)
-- =====================================================================
CREATE TABLE SuDungDichVu (
    maSuDung     INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    maHopDong    INT UNSIGNED NOT NULL,
    maDichVu     INT UNSIGNED NOT NULL,
    thang        TINYINT UNSIGNED NOT NULL COMMENT 'Tháng sử dụng (1..12)',
    nam          SMALLINT UNSIGNED NOT NULL COMMENT 'Năm sử dụng (vd: 2026)',
    chiSoCu      DECIMAL(10,2) NULL COMMENT 'Chỉ số đầu kỳ (dành cho THEO_CHI_SO)',
    chiSoMoi     DECIMAL(10,2) NULL COMMENT 'Chỉ số cuối kỳ (dành cho THEO_CHI_SO)',
    soLuong      DECIMAL(10,2) NOT NULL DEFAULT 0 COMMENT 'Tự tính chiSoMoi - chiSoCu nếu THEO_CHI_SO, hoặc nhập tay',
    laMienPhi    TINYINT(1) NOT NULL DEFAULT 0 COMMENT '1 = Miễn phí theo hợp đồng (thành tiền 0đ)',
    donGiaApDung DECIMAL(12,0) NOT NULL COMMENT 'Snapshot đơn giá tại thời điểm chốt kỳ',
    thanhTien    DECIMAL(14,0) GENERATED ALWAYS AS (ROUND(soLuong * donGiaApDung, 0)) STORED,
    ngayGhiNhan  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    ghiChu       VARCHAR(255) NULL,
    UNIQUE KEY uq_sudung_hopdong_dv_ky (maHopDong, maDichVu, thang, nam),
    CONSTRAINT fk_sudung_hopdong FOREIGN KEY (maHopDong) REFERENCES HopDong(maHopDong) ON DELETE CASCADE,
    CONSTRAINT fk_sudung_dichvu FOREIGN KEY (maDichVu) REFERENCES DichVu(maDichVu) ON DELETE RESTRICT
) ENGINE=InnoDB COMMENT='Ghi nhận sử dụng dịch vụ theo hợp đồng và tháng/năm';

-- =====================================================================
-- 8. PHIẾU THU TIỀN PHÒNG & DỊCH VỤ HÀNG THÁNG
-- =====================================================================
CREATE TABLE PhieuThu (
    maPhieuThu          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    maHopDong           INT UNSIGNED NOT NULL,
    thang               TINYINT UNSIGNED NOT NULL COMMENT 'Tháng thu tiền (1..12)',
    nam                 SMALLINT UNSIGNED NOT NULL COMMENT 'Năm thu tiền (vd: 2026)',
    ngayLap             DATE NULL,
    hanThanhToan        DATE NULL,
    tienPhong           DECIMAL(12,0) NOT NULL DEFAULT 0,
    tongTienDichVu      DECIMAL(14,0) NOT NULL DEFAULT 0,
    tongTienPhatSinh    DECIMAL(14,0) NOT NULL DEFAULT 0 COMMENT 'Tổng tiền các khoản phát sinh / dịch vụ ngoài danh mục của riêng phiếu thu',
    tienDieuChinh       DECIMAL(14,0) NOT NULL DEFAULT 0 COMMENT 'Khoản cộng/trừ thủ công khi xử lý khiếu nại (âm = giảm trừ)',
    tongTienPhaiTra     DECIMAL(14,0) GENERATED ALWAYS AS (GREATEST(0, tienPhong + tongTienDichVu + tongTienPhatSinh + tienDieuChinh)) STORED,
    trangThai           ENUM('CHUA_THANH_TOAN','DA_THANH_TOAN') NOT NULL DEFAULT 'CHUA_THANH_TOAN',
    ngayThanhToan       DATE NULL,
    phuongThucThanhToan ENUM('TIEN_MAT','CHUYEN_KHOAN') NULL,
    ghiChu              VARCHAR(255) NULL,
    UNIQUE KEY uq_phieuthu_hopdong_ky (maHopDong, thang, nam),
    CONSTRAINT fk_phieuthu_hopdong FOREIGN KEY (maHopDong) REFERENCES HopDong(maHopDong) ON DELETE RESTRICT
) ENGINE=InnoDB COMMENT='Phiếu thu tổng hợp tiền phòng và dịch vụ hàng tháng';

-- =====================================================================
-- 9. KHOẢN PHÁT SINH / DỊCH VỤ NGOÀI DANH MỤC CỦA RIÊNG TỪNG PHIẾU THU
-- =====================================================================
CREATE TABLE KhoanPhatSinhPhieuThu (
    maKhoan     INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    maPhieuThu  INT UNSIGNED NOT NULL,
    tenKhoan    VARCHAR(150) NOT NULL COMMENT 'Tên dịch vụ / khoản phát sinh lẻ (vd: Thay ổ khóa, Sửa vòi nước...)',
    donViTinh   VARCHAR(50) NULL DEFAULT 'lần',
    soLuong     DECIMAL(10,2) NOT NULL DEFAULT 1,
    donGia      DECIMAL(12,0) NOT NULL DEFAULT 0,
    thanhTien   DECIMAL(14,0) GENERATED ALWAYS AS (ROUND(soLuong * donGia, 0)) STORED,
    ghiChu      VARCHAR(255) NULL,
    ngayTao     DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_kps_phieuthu FOREIGN KEY (maPhieuThu) REFERENCES PhieuThu(maPhieuThu) ON DELETE CASCADE
) ENGINE=InnoDB COMMENT='Các khoản thu/dịch vụ ngoài danh mục gắn riêng cho từng phiếu thu';

-- =====================================================================
-- CHỈ MỤC HỖ TRỢ TRUY VẤN
-- =====================================================================
CREATE INDEX idx_hopdong_khach      ON HopDong(maKhach);
CREATE INDEX idx_mqh_dich           ON MoiQuanHeKhach(maKhachDich);
CREATE INDEX idx_kb_trangthai       ON KhaiBaoNguoiOCung(trangThaiDuyet, ngayGui);
CREATE INDEX idx_kb_hopdong         ON KhaiBaoNguoiOCung(maHopDong, trangThaiDuyet);
CREATE INDEX idx_hopdong_trangthai  ON HopDong(trangThaiHD, maPhong);
CREATE INDEX idx_phong_trangthai    ON PhongTro(trangThaiPhong);
CREATE INDEX idx_phong_loaiphong    ON PhongTro(maLoaiPhong);
CREATE INDEX idx_cutru_khach        ON LichSuCuTru(maKhach, ngayRoiDi);
CREATE INDEX idx_cutru_hopdong      ON LichSuCuTru(maHopDong, ngayRoiDi);
CREATE INDEX idx_sudung_ky          ON SuDungDichVu(nam, thang, maHopDong);
CREATE INDEX idx_phieuthu_trangthai ON PhieuThu(trangThai, nam, thang);
CREATE INDEX idx_kps_phieuthu       ON KhoanPhatSinhPhieuThu(maPhieuThu);

-- =====================================================================
-- TRIGGER NGHIỆP VỤ & RÀNG BUỘC CSDL (Tương thích MySQL 5.7+)
-- =====================================================================
DELIMITER $$

-- 1. Kiểm tra điều kiện lập hợp đồng trước khi INSERT
CREATE TRIGGER trg_hopdong_truoc_them
BEFORE INSERT ON HopDong
FOR EACH ROW
BEGIN
    DECLARE v_trangthai        VARCHAR(20);
    DECLARE v_hoatdong         TINYINT;
    DECLARE v_succhua          TINYINT UNSIGNED;
    DECLARE v_sdt              VARCHAR(15);
    DECLARE v_cccd             VARCHAR(12);
    DECLARE v_hdCuMa           INT UNSIGNED;
    DECLARE v_hdCuKetThuc      DATE;

    SELECT trangThaiPhong, dangHoatDong, soNguoiToiDa
    INTO v_trangthai, v_hoatdong, v_succhua
    FROM PhongTro
    WHERE maPhong = NEW.maPhong;

    IF v_hoatdong IS NULL OR v_hoatdong = 0 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Phòng này không tồn tại hoặc đã ngưng hoạt động, không thể lập hợp đồng';
    END IF;

    IF v_trangthai = 'DANG_SUA_CHUA' THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Phòng đang sửa chữa, không thể lập hợp đồng';
    END IF;

    IF NEW.ngayKetThuc IS NOT NULL AND NEW.ngayKetThuc < NEW.ngayBatDau THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Ngày kết thúc hợp đồng phải lớn hơn hoặc bằng ngày bắt đầu';
    END IF;

    IF NEW.soLuongNguoi > v_succhua THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Số lượng người ở vượt quá sức chứa tối đa của phòng';
    END IF;

    SELECT soDienThoai, soCCCD
    INTO v_sdt, v_cccd
    FROM KhachThue
    WHERE maKhach = NEW.maKhach;

    IF v_sdt IS NULL OR TRIM(v_sdt) = '' OR v_cccd IS NULL OR TRIM(v_cccd) = '' THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Người đại diện ký hợp đồng phải có đầy đủ Số điện thoại và CCCD';
    END IF;

    IF NEW.trangThaiHD = 'SAP_HET_HAN' AND NEW.ngayKetThuc IS NULL THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Hợp đồng sắp hết hạn bắt buộc phải có ngày kết thúc dự kiến';
    END IF;

    IF NEW.trangThaiHD IN ('HIEU_LUC', 'SAP_HET_HAN') AND v_trangthai NOT IN ('TRONG', 'SAP_THUE') THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Phòng đang có hợp đồng thuê hiện tại, không thể tạo thêm hợp đồng hiệu lực ngay';
    END IF;

    IF NEW.trangThaiHD = 'CHO_HIEU_LUC' THEN
        IF v_trangthai NOT IN ('TRONG', 'SAP_TRA') THEN
            SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Chỉ được lập hợp đồng chờ hiệu lực cho phòng Trống hoặc Sắp trả';
        END IF;

        SET v_hdCuMa = NULL;
        SET v_hdCuKetThuc = NULL;
        SELECT maHopDong, ngayKetThuc
        INTO v_hdCuMa, v_hdCuKetThuc
        FROM HopDong
        WHERE maPhong = NEW.maPhong
          AND trangThaiHD IN ('HIEU_LUC', 'SAP_HET_HAN')
        LIMIT 1;

        IF v_hdCuMa IS NOT NULL THEN
            IF v_hdCuKetThuc IS NULL OR NEW.ngayBatDau <= v_hdCuKetThuc THEN
                SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Ngày bắt đầu hợp đồng mới phải lớn hơn ngày kết thúc của hợp đồng hiện tại (chống chồng chéo)';
            END IF;
        END IF;
    END IF;
END$$

-- 2. Đồng bộ trạng thái phòng sau khi INSERT hợp đồng
CREATE TRIGGER trg_hopdong_sau_them
AFTER INSERT ON HopDong
FOR EACH ROW
BEGIN
    IF NEW.trangThaiHD = 'HIEU_LUC' THEN
        UPDATE PhongTro SET trangThaiPhong = 'DANG_THUE' WHERE maPhong = NEW.maPhong;
    ELSEIF NEW.trangThaiHD = 'SAP_HET_HAN' THEN
        UPDATE PhongTro SET trangThaiPhong = 'SAP_TRA' WHERE maPhong = NEW.maPhong;
    ELSEIF NEW.trangThaiHD = 'CHO_HIEU_LUC' THEN
        UPDATE PhongTro
        SET trangThaiPhong = 'SAP_THUE'
        WHERE maPhong = NEW.maPhong AND trangThaiPhong = 'TRONG';
    END IF;
END$$

-- 3. Kiểm tra dữ liệu trước khi UPDATE hợp đồng
CREATE TRIGGER trg_hopdong_truoc_sua
BEFORE UPDATE ON HopDong
FOR EACH ROW
BEGIN
    IF NEW.ngayKetThuc IS NOT NULL AND NEW.ngayKetThuc < NEW.ngayBatDau THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Ngày kết thúc hợp đồng phải lớn hơn hoặc bằng ngày bắt đầu';
    END IF;

    IF NEW.trangThaiHD = 'SAP_HET_HAN' AND NEW.ngayKetThuc IS NULL THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Hợp đồng sắp hết hạn bắt buộc phải có ngày kết thúc dự kiến';
    END IF;

    IF NEW.trangThaiHD = 'DA_THANH_LY'
       AND OLD.trangThaiHD IN ('HIEU_LUC', 'SAP_HET_HAN')
       AND NEW.ngayKetThuc IS NULL THEN
        SET NEW.ngayKetThuc = CURRENT_DATE;
    END IF;
END$$

-- 4. Đồng bộ trạng thái phòng sau khi UPDATE trạng thái hợp đồng
CREATE TRIGGER trg_hopdong_sau_sua
AFTER UPDATE ON HopDong
FOR EACH ROW
BEGIN
    DECLARE v_coCho     INT DEFAULT 0;
    DECLARE v_coHieuLuc INT DEFAULT 0;

    IF NEW.trangThaiHD <> OLD.trangThaiHD THEN
        IF NEW.trangThaiHD = 'SAP_HET_HAN' THEN
            UPDATE PhongTro SET trangThaiPhong = 'SAP_TRA' WHERE maPhong = NEW.maPhong;
        ELSEIF NEW.trangThaiHD = 'HIEU_LUC' THEN
            UPDATE PhongTro SET trangThaiPhong = 'DANG_THUE' WHERE maPhong = NEW.maPhong;
        ELSEIF NEW.trangThaiHD = 'DA_THANH_LY' THEN
            SELECT COUNT(*) INTO v_coCho
            FROM HopDong
            WHERE maPhong = NEW.maPhong AND trangThaiHD = 'CHO_HIEU_LUC';

            SELECT COUNT(*) INTO v_coHieuLuc
            FROM HopDong
            WHERE maPhong = NEW.maPhong AND trangThaiHD IN ('HIEU_LUC', 'SAP_HET_HAN');

            IF v_coHieuLuc = 0 THEN
                IF v_coCho > 0 THEN
                    UPDATE PhongTro SET trangThaiPhong = 'SAP_THUE' WHERE maPhong = NEW.maPhong;
                ELSE
                    UPDATE PhongTro SET trangThaiPhong = 'TRONG' WHERE maPhong = NEW.maPhong;
                END IF;
            END IF;
        END IF;
    END IF;
END$$

-- 5. Kiểm tra hợp lệ lịch sử cư trú trước khi INSERT
CREATE TRIGGER trg_cutru_truoc_them
BEFORE INSERT ON LichSuCuTru
FOR EACH ROW
BEGIN
    DECLARE v_trangThaiHD      VARCHAR(20);
    DECLARE v_succhua          TINYINT UNSIGNED;
    DECLARE v_maKhachDaiDien   INT UNSIGNED;
    DECLARE v_dangO            INT DEFAULT 0;
    DECLARE v_sdt              VARCHAR(15);
    DECLARE v_cccd             VARCHAR(20);

    IF NEW.ngayRoiDi IS NOT NULL AND NEW.ngayRoiDi < NEW.ngayVaoO THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Ngày rời đi phải lớn hơn hoặc bằng ngày vào ở';
    END IF;

    SELECT hd.trangThaiHD, p.soNguoiToiDa, hd.maKhach
    INTO v_trangThaiHD, v_succhua, v_maKhachDaiDien
    FROM HopDong hd
    JOIN PhongTro p ON p.maPhong = hd.maPhong
    WHERE hd.maHopDong = NEW.maHopDong;

    IF NEW.ngayRoiDi IS NULL THEN
        IF v_trangThaiHD = 'DA_THANH_LY' THEN
            SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Hợp đồng đã thanh lý, không thể thêm người đang ở';
        END IF;

        -- Chỉ bắt buộc SĐT và CCCD với người đại diện ký hợp đồng; người ở cùng (vd: trẻ nhỏ) được phép để trống
        IF NEW.maKhach = v_maKhachDaiDien THEN
            SELECT soDienThoai, soCCCD
            INTO v_sdt, v_cccd
            FROM KhachThue
            WHERE maKhach = NEW.maKhach;

            IF v_sdt IS NULL OR TRIM(v_sdt) = '' OR v_cccd IS NULL OR TRIM(v_cccd) = '' THEN
                SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Người đại diện hợp đồng phải có đầy đủ Số điện thoại và CCCD';
            END IF;
        END IF;

        SELECT COUNT(*) INTO v_dangO
        FROM LichSuCuTru
        WHERE maHopDong = NEW.maHopDong AND ngayRoiDi IS NULL;

        IF (v_dangO + 1) > v_succhua THEN
            SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Phòng đã đạt sức chứa tối đa, không thể thêm người cư trú';
        END IF;
    END IF;
END$$

-- 6. Kiểm tra hợp lệ lịch sử cư trú trước khi UPDATE
CREATE TRIGGER trg_cutru_truoc_sua
BEFORE UPDATE ON LichSuCuTru
FOR EACH ROW
BEGIN
    DECLARE v_trangThaiHD      VARCHAR(20);
    DECLARE v_succhua          TINYINT UNSIGNED;
    DECLARE v_maKhachDaiDien   INT UNSIGNED;
    DECLARE v_dangO            INT DEFAULT 0;
    DECLARE v_sdt              VARCHAR(15);
    DECLARE v_cccd             VARCHAR(20);

    IF NEW.ngayRoiDi IS NOT NULL AND NEW.ngayRoiDi < NEW.ngayVaoO THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Ngày rời đi phải lớn hơn hoặc bằng ngày vào ở';
    END IF;

    IF NEW.ngayRoiDi IS NULL AND (OLD.ngayRoiDi IS NOT NULL OR NEW.maHopDong <> OLD.maHopDong OR NEW.maKhach <> OLD.maKhach) THEN
        SELECT hd.trangThaiHD, p.soNguoiToiDa, hd.maKhach
        INTO v_trangThaiHD, v_succhua, v_maKhachDaiDien
        FROM HopDong hd
        JOIN PhongTro p ON p.maPhong = hd.maPhong
        WHERE hd.maHopDong = NEW.maHopDong;

        IF v_trangThaiHD = 'DA_THANH_LY' THEN
            SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Hợp đồng đã thanh lý, không thể gán trạng thái đang ở';
        END IF;

        -- Chỉ bắt buộc SĐT và CCCD với người đại diện ký hợp đồng; người ở cùng được phép không có CCCD/SĐT
        IF NEW.maKhach = v_maKhachDaiDien THEN
            SELECT soDienThoai, soCCCD
            INTO v_sdt, v_cccd
            FROM KhachThue
            WHERE maKhach = NEW.maKhach;

            IF v_sdt IS NULL OR TRIM(v_sdt) = '' OR v_cccd IS NULL OR TRIM(v_cccd) = '' THEN
                SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Người đại diện hợp đồng phải có đầy đủ Số điện thoại và CCCD';
            END IF;
        END IF;

        SELECT COUNT(*) INTO v_dangO
        FROM LichSuCuTru
        WHERE maHopDong = NEW.maHopDong AND ngayRoiDi IS NULL AND maCuTru <> NEW.maCuTru;

        IF (v_dangO + 1) > v_succhua THEN
            SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Phòng đã đạt sức chứa tối đa';
        END IF;
    END IF;
END$$

-- 7. Đồng bộ soLuongNguoi trên HopDong khi LichSuCuTru thay đổi
CREATE TRIGGER trg_cutru_sau_them
AFTER INSERT ON LichSuCuTru
FOR EACH ROW
BEGIN
    UPDATE HopDong
    SET soLuongNguoi = (
        SELECT COUNT(*) FROM LichSuCuTru WHERE maHopDong = NEW.maHopDong AND ngayRoiDi IS NULL
    )
    WHERE maHopDong = NEW.maHopDong;
END$$

CREATE TRIGGER trg_cutru_sau_sua
AFTER UPDATE ON LichSuCuTru
FOR EACH ROW
BEGIN
    UPDATE HopDong
    SET soLuongNguoi = (
        SELECT COUNT(*) FROM LichSuCuTru WHERE maHopDong = NEW.maHopDong AND ngayRoiDi IS NULL
    )
    WHERE maHopDong = NEW.maHopDong;

    IF OLD.maHopDong <> NEW.maHopDong THEN
        UPDATE HopDong
        SET soLuongNguoi = (
            SELECT COUNT(*) FROM LichSuCuTru WHERE maHopDong = OLD.maHopDong AND ngayRoiDi IS NULL
        )
        WHERE maHopDong = OLD.maHopDong;
    END IF;
END$$

CREATE TRIGGER trg_cutru_sau_xoa
AFTER DELETE ON LichSuCuTru
FOR EACH ROW
BEGIN
    UPDATE HopDong
    SET soLuongNguoi = (
        SELECT COUNT(*) FROM LichSuCuTru WHERE maHopDong = OLD.maHopDong AND ngayRoiDi IS NULL
    )
    WHERE maHopDong = OLD.maHopDong;
END$$

-- 8. Kiểm tra & tự tính số lượng cho SuDungDichVu (BEFORE INSERT / UPDATE / DELETE)
CREATE TRIGGER trg_sudung_truoc_them
BEFORE INSERT ON SuDungDichVu
FOR EACH ROW
BEGIN
    DECLARE v_loaiTinhPhi VARCHAR(20);
    DECLARE v_daThanhToan INT DEFAULT 0;

    IF NEW.thang < 1 OR NEW.thang > 12 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Tháng sử dụng dịch vụ phải nằm trong khoảng 1 đến 12';
    END IF;

    IF NEW.laMienPhi = 1 THEN
        SET NEW.donGiaApDung = 0;
    END IF;

    IF NEW.donGiaApDung < 0 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Đơn giá áp dụng không được nhỏ hơn 0';
    END IF;

    SELECT COUNT(*) INTO v_daThanhToan
    FROM PhieuThu
    WHERE maHopDong = NEW.maHopDong
      AND thang = NEW.thang
      AND nam = NEW.nam
      AND trangThai = 'DA_THANH_TOAN';

    IF v_daThanhToan > 0 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Phiếu thu kỳ này đã thanh toán, không thể thêm sử dụng dịch vụ';
    END IF;

    SELECT loaiTinhPhi INTO v_loaiTinhPhi
    FROM DichVu
    WHERE maDichVu = NEW.maDichVu;

    IF v_loaiTinhPhi = 'THEO_CHI_SO' THEN
        IF NEW.chiSoCu IS NULL OR NEW.chiSoMoi IS NULL THEN
            SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Dịch vụ tính theo chỉ số bắt buộc nhập cả chỉ số cũ và chỉ số mới';
        END IF;
        IF NEW.chiSoMoi < NEW.chiSoCu THEN
            SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Chỉ số mới phải lớn hơn hoặc bằng chỉ số cũ';
        END IF;
        SET NEW.soLuong = NEW.chiSoMoi - NEW.chiSoCu;
    ELSE
        IF NEW.soLuong < 0 THEN
            SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Số lượng sử dụng dịch vụ không được âm';
        END IF;
    END IF;
END$$

CREATE TRIGGER trg_sudung_truoc_sua
BEFORE UPDATE ON SuDungDichVu
FOR EACH ROW
BEGIN
    DECLARE v_loaiTinhPhi VARCHAR(20);
    DECLARE v_daThanhToan INT DEFAULT 0;

    IF NEW.thang < 1 OR NEW.thang > 12 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Tháng sử dụng dịch vụ phải nằm trong khoảng 1 đến 12';
    END IF;

    IF NEW.laMienPhi = 1 THEN
        SET NEW.donGiaApDung = 0;
    END IF;

    IF NEW.donGiaApDung < 0 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Đơn giá áp dụng không được nhỏ hơn 0';
    END IF;

    SELECT COUNT(*) INTO v_daThanhToan
    FROM PhieuThu
    WHERE maHopDong = NEW.maHopDong
      AND thang = NEW.thang
      AND nam = NEW.nam
      AND trangThai = 'DA_THANH_TOAN';

    IF v_daThanhToan > 0 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Phiếu thu kỳ này đã thanh toán, không thể chỉnh sửa dữ liệu dịch vụ';
    END IF;

    SELECT loaiTinhPhi INTO v_loaiTinhPhi
    FROM DichVu
    WHERE maDichVu = NEW.maDichVu;

    IF v_loaiTinhPhi = 'THEO_CHI_SO' THEN
        IF NEW.chiSoCu IS NULL OR NEW.chiSoMoi IS NULL THEN
            SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Dịch vụ tính theo chỉ số bắt buộc nhập cả chỉ số cũ và chỉ số mới';
        END IF;
        IF NEW.chiSoMoi < NEW.chiSoCu THEN
            SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Chỉ số mới phải lớn hơn hoặc bằng chỉ số cũ';
        END IF;
        SET NEW.soLuong = NEW.chiSoMoi - NEW.chiSoCu;
    ELSE
        IF NEW.soLuong < 0 THEN
            SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Số lượng sử dụng dịch vụ không được âm';
        END IF;
    END IF;
END$$

CREATE TRIGGER trg_sudung_truoc_xoa
BEFORE DELETE ON SuDungDichVu
FOR EACH ROW
BEGIN
    DECLARE v_daThanhToan INT DEFAULT 0;

    SELECT COUNT(*) INTO v_daThanhToan
    FROM PhieuThu
    WHERE maHopDong = OLD.maHopDong
      AND thang = OLD.thang
      AND nam = OLD.nam
      AND trangThai = 'DA_THANH_TOAN';

    IF v_daThanhToan > 0 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Phiếu thu kỳ này đã thanh toán, không thể xóa dữ liệu dịch vụ';
    END IF;
END$$

-- 9. Tự động đồng bộ tổng tiền dịch vụ sang PhieuThu chưa thanh toán
CREATE TRIGGER trg_sudung_sau_them
AFTER INSERT ON SuDungDichVu
FOR EACH ROW
BEGIN
    UPDATE PhieuThu
    SET tongTienDichVu = (
        SELECT COALESCE(SUM(thanhTien), 0)
        FROM SuDungDichVu
        WHERE maHopDong = NEW.maHopDong AND thang = NEW.thang AND nam = NEW.nam
    )
    WHERE maHopDong = NEW.maHopDong
      AND thang = NEW.thang
      AND nam = NEW.nam
      AND trangThai = 'CHUA_THANH_TOAN';
END$$

CREATE TRIGGER trg_sudung_sau_sua
AFTER UPDATE ON SuDungDichVu
FOR EACH ROW
BEGIN
    UPDATE PhieuThu
    SET tongTienDichVu = (
        SELECT COALESCE(SUM(thanhTien), 0)
        FROM SuDungDichVu
        WHERE maHopDong = NEW.maHopDong AND thang = NEW.thang AND nam = NEW.nam
    )
    WHERE maHopDong = NEW.maHopDong
      AND thang = NEW.thang
      AND nam = NEW.nam
      AND trangThai = 'CHUA_THANH_TOAN';

    IF OLD.maHopDong <> NEW.maHopDong OR OLD.thang <> NEW.thang OR OLD.nam <> NEW.nam THEN
        UPDATE PhieuThu
        SET tongTienDichVu = (
            SELECT COALESCE(SUM(thanhTien), 0)
            FROM SuDungDichVu
            WHERE maHopDong = OLD.maHopDong AND thang = OLD.thang AND nam = OLD.nam
        )
        WHERE maHopDong = OLD.maHopDong
          AND thang = OLD.thang
          AND nam = OLD.nam
          AND trangThai = 'CHUA_THANH_TOAN';
    END IF;
END$$

CREATE TRIGGER trg_sudung_sau_xoa
AFTER DELETE ON SuDungDichVu
FOR EACH ROW
BEGIN
    UPDATE PhieuThu
    SET tongTienDichVu = (
        SELECT COALESCE(SUM(thanhTien), 0)
        FROM SuDungDichVu
        WHERE maHopDong = OLD.maHopDong AND thang = OLD.thang AND nam = OLD.nam
    )
    WHERE maHopDong = OLD.maHopDong
      AND thang = OLD.thang
      AND nam = OLD.nam
      AND trangThai = 'CHUA_THANH_TOAN';
END$$

-- 9b. Tự động đồng bộ tổng tiền khoản phát sinh ngoài danh mục sang PhieuThu
CREATE TRIGGER trg_kps_sau_them
AFTER INSERT ON KhoanPhatSinhPhieuThu
FOR EACH ROW
BEGIN
    UPDATE PhieuThu
    SET tongTienPhatSinh = (
        SELECT COALESCE(SUM(thanhTien), 0)
        FROM KhoanPhatSinhPhieuThu
        WHERE maPhieuThu = NEW.maPhieuThu
    )
    WHERE maPhieuThu = NEW.maPhieuThu;
END$$

CREATE TRIGGER trg_kps_sau_sua
AFTER UPDATE ON KhoanPhatSinhPhieuThu
FOR EACH ROW
BEGIN
    UPDATE PhieuThu
    SET tongTienPhatSinh = (
        SELECT COALESCE(SUM(thanhTien), 0)
        FROM KhoanPhatSinhPhieuThu
        WHERE maPhieuThu = NEW.maPhieuThu
    )
    WHERE maPhieuThu = NEW.maPhieuThu;
END$$

CREATE TRIGGER trg_kps_sau_xoa
AFTER DELETE ON KhoanPhatSinhPhieuThu
FOR EACH ROW
BEGIN
    UPDATE PhieuThu
    SET tongTienPhatSinh = (
        SELECT COALESCE(SUM(thanhTien), 0)
        FROM KhoanPhatSinhPhieuThu
        WHERE maPhieuThu = OLD.maPhieuThu
    )
    WHERE maPhieuThu = OLD.maPhieuThu;
END$$

-- 10. Tự động gán ngày lập & ngày thanh toán cho PhieuThu
CREATE TRIGGER trg_phieuthu_truoc_them
BEFORE INSERT ON PhieuThu
FOR EACH ROW
BEGIN
    IF NEW.thang < 1 OR NEW.thang > 12 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Tháng phiếu thu phải nằm trong khoảng 1 đến 12';
    END IF;

    IF NEW.tienPhong < 0 OR NEW.tongTienDichVu < 0 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Tiền phòng và tiền dịch vụ không được âm';
    END IF;

    IF (NEW.tienPhong + NEW.tongTienDichVu + NEW.tienDieuChinh) < 0 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Khoản giảm trừ điều chỉnh không được vượt quá tổng tiền phòng và dịch vụ';
    END IF;

    IF NEW.ngayLap IS NULL THEN
        SET NEW.ngayLap = CURRENT_DATE;
    END IF;

    IF NEW.trangThai = 'DA_THANH_TOAN' AND NEW.ngayThanhToan IS NULL THEN
        SET NEW.ngayThanhToan = CURRENT_DATE;
    END IF;
END$$

CREATE TRIGGER trg_phieuthu_truoc_sua
BEFORE UPDATE ON PhieuThu
FOR EACH ROW
BEGIN
    IF NEW.thang < 1 OR NEW.thang > 12 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Tháng phiếu thu phải nằm trong khoảng 1 đến 12';
    END IF;

    IF NEW.tienPhong < 0 OR NEW.tongTienDichVu < 0 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Tiền phòng và tiền dịch vụ không được âm';
    END IF;

    IF (NEW.tienPhong + NEW.tongTienDichVu + NEW.tienDieuChinh) < 0 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Khoản giảm trừ điều chỉnh không được vượt quá tổng tiền phòng và dịch vụ';
    END IF;

    IF NEW.trangThai = 'DA_THANH_TOAN'
       AND OLD.trangThai = 'CHUA_THANH_TOAN'
       AND NEW.ngayThanhToan IS NULL THEN
        SET NEW.ngayThanhToan = CURRENT_DATE;
    END IF;
END$$

DELIMITER ;

-- =====================================================================
-- VIEW PHỤC VỤ THỐNG KÊ, TRA CỨU & BÁO CÁO
-- =====================================================================

-- Danh sách phòng trống kèm thể loại phòng
CREATE VIEW v_PhongTrong AS
SELECT p.maPhong, p.soPhong, p.tang, p.dienTich, lp.tenLoaiPhong, p.soNguoiToiDa, p.donGiaMacDinh, p.tienCocMacDinh
FROM PhongTro p
LEFT JOIN LoaiPhong lp ON lp.maLoaiPhong = p.maLoaiPhong
WHERE p.trangThaiPhong = 'TRONG' AND p.dangHoatDong = 1;

-- Danh sách phòng có thể ký hợp đồng (Trống hoặc Sắp trả và chưa có hợp đồng chờ hiệu lực)
CREATE VIEW v_PhongSanSang AS
SELECT p.maPhong, p.soPhong, p.tang, p.dienTich, lp.tenLoaiPhong, p.soNguoiToiDa,
       p.donGiaMacDinh, p.tienCocMacDinh, p.trangThaiPhong, hd.ngayKetThuc AS ngayKetThucHienTai
FROM PhongTro p
LEFT JOIN LoaiPhong lp ON lp.maLoaiPhong = p.maLoaiPhong
LEFT JOIN HopDong hd ON hd.maPhong = p.maPhong AND hd.trangThaiHD IN ('HIEU_LUC', 'SAP_HET_HAN')
WHERE p.trangThaiPhong IN ('TRONG', 'SAP_TRA')
  AND p.dangHoatDong = 1
  AND NOT EXISTS (
      SELECT 1 FROM HopDong hdCho
      WHERE hdCho.maPhong = p.maPhong AND hdCho.trangThaiHD = 'CHO_HIEU_LUC'
  );

-- Doanh thu theo từng tháng/năm
CREATE VIEW v_DoanhThuThang AS
SELECT
    CONCAT(nam, '-', LPAD(thang, 2, '0')) AS thangNam,
    SUM(tongTienPhaiTra) AS tongDaLap,
    SUM(CASE WHEN trangThai = 'DA_THANH_TOAN' THEN tongTienPhaiTra ELSE 0 END) AS tongDaThu,
    SUM(CASE WHEN trangThai = 'CHUA_THANH_TOAN' THEN tongTienPhaiTra ELSE 0 END) AS tongConNo
FROM PhieuThu
GROUP BY nam, thang;

-- Các phòng đang có phiếu thu chưa thanh toán
CREATE VIEW v_PhongChuaThanhToan AS
SELECT
    p.soPhong,
    k.hoTen,
    k.soDienThoai,
    COUNT(pt.maPhieuThu) AS soPhieuChuaThu,
    SUM(pt.tongTienPhaiTra) AS tongTienPhaiThu
FROM PhieuThu pt
JOIN HopDong hd ON hd.maHopDong = pt.maHopDong
JOIN PhongTro p ON p.maPhong = hd.maPhong
JOIN KhachThue k ON k.maKhach = hd.maKhach
WHERE pt.trangThai = 'CHUA_THANH_TOAN'
GROUP BY p.soPhong, k.hoTen, k.soDienThoai;

-- Tra cứu lịch sử cư trú theo CCCD / khách thuê / phòng
CREATE VIEW v_TraCuuLichSuCuTru AS
SELECT
    ct.maCuTru,
    k.maKhach,
    k.hoTen,
    k.soCCCD,
    k.soDienThoai,
    p.maPhong,
    p.soPhong,
    hd.maHopDong,
    hd.trangThaiHD,
    ct.ngayVaoO,
    ct.ngayRoiDi,
    ct.quanHeVoiNguoiKy,
    ct.ghiChu
FROM LichSuCuTru ct
JOIN KhachThue k ON k.maKhach = ct.maKhach
JOIN HopDong hd ON hd.maHopDong = ct.maHopDong
JOIN PhongTro p ON p.maPhong = hd.maPhong;

-- =====================================================================
-- DỮ LIỆU MẪU BAN ĐẦU
-- =====================================================================
INSERT INTO NguoiDung (email, matKhau, vaiTro) VALUES
('chutro@example.com',     '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'CHU_TRO'),
('nguyenvana@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'KHACH_THUE');

-- 1. Thể loại phòng trọ
INSERT INTO LoaiPhong (maLoaiPhong, tenLoaiPhong, soNguoiToiDa, dienTich, donGiaGoiY, moTa) VALUES
(1, 'Phòng đơn tiêu chuẩn',  1, 15.00, 2000000, 'Phòng khép kín dành cho 1 người ở, đầy đủ tiện nghi cơ bản'),
(2, 'Phòng đôi có gác lửng', 2, 22.00, 2500000, 'Phòng có gác lửng đúc kiên cố, ban công thoáng mát'),
(3, 'Phòng gia đình / nhóm', 4, 32.00, 3500000, 'Phòng diện tích lớn, sức chứa tối đa 4 người ở thoải mái'),
(4, 'Căn hộ Studio mini',    3, 28.00, 4000000, 'Căn hộ dịch vụ mini full nội thất: máy lạnh, tủ lạnh, giường nệm');

-- 2. Phòng trọ
INSERT INTO PhongTro (soPhong, maLoaiPhong, tang, dienTich, tienCocMacDinh, tienNghi, soNguoiToiDa, donGiaMacDinh, trangThaiPhong, ghiChu) VALUES
('P101', 2, 'Tầng 1', 22.00, 2500000, '["dieu_hoa","nong_lanh","gac_lung","ke_bep"]', 2, 2500000, 'TRONG', 'Phòng gần cửa ra vào, có gác lửng cao'),
('P102', 1, 'Tầng 1', 16.00, 2000000, '["dieu_hoa","nong_lanh","giuong_nem"]', 1, 2000000, 'TRONG', 'Phòng yên tĩnh, thoáng mát'),
('P201', 3, 'Tầng 2', 32.00, 3500000, '["dieu_hoa","nong_lanh","tu_lanh","giuong_nem","tu_quan_ao","ban_cong"]', 4, 3500000, 'TRONG', 'Phòng ban công hướng Đông, đón gió mát'),
('P202', 4, 'Tầng 2', 28.00, 4000000, '["dieu_hoa","nong_lanh","tu_lanh","giuong_nem","tu_quan_ao","ke_bep","may_giat"]', 3, 4000000, 'DANG_SUA_CHUA', 'Đang sơn lại tường và kiểm tra đường nước');

-- 3. Dịch vụ
INSERT INTO DichVu (tenDichVu, donGia, donViTinh, loaiTinhPhi) VALUES
('Điện',       3500,   'kWh',         'THEO_CHI_SO'),
('Nước',       15000,  'm3',          'THEO_CHI_SO'),
('Wi-Fi',      100000, 'phòng/tháng', 'CO_DINH'),
('Rác',        30000,  'phòng/tháng', 'CO_DINH'),
('Giữ xe máy', 100000, 'chiếc/tháng', 'THEO_SO_LUONG');

-- 4. Khách thuê
INSERT INTO KhachThue (maNguoiDung, hoTen, ngaySinh, gioiTinh, soCCCD, ngayCapCCCD, noiCapCCCD, soDienThoai, diaChi, ngheNghiep, bienSoXe, nguoiLienHeKhanCap, sdtKhanCap, quanHeKhanCap, daDangKyTamTru) VALUES
(2,    'Nguyễn Văn A', '2001-08-15', 'NAM', '079012345678', '2021-05-10', 'Cục CSQLHC về TTXH', '0901234567', 'Quận 7, TP. Hồ Chí Minh', 'Lập trình viên phần mềm', '59-X1 123.45', 'Nguyễn Văn Ba (Bố)', '0912345678', 'Bố', 1),
(NULL, 'Lê Thị Thảo',  '2002-11-20', 'NU',  '079198765432', '2022-03-15', 'Cục CSQLHC về TTXH', '0988776655', 'Bình Định', 'Kế toán viên', '77-F1 888.99', 'Lê Thị Mai', '0977112233', 'Mẹ', 1),
(NULL, 'Trần Minh Tâm','2003-04-10', 'NAM', NULL,           NULL,         'Cục CSQLHC về TTXH', NULL,         'Tiền Giang', 'Sinh viên', NULL, NULL, NULL, NULL, 0);

-- 5. Lập hợp đồng P101 -> trigger tự chuyển P101 sang DANG_THUE
INSERT INTO HopDong (maPhong, maKhach, soLuongNguoi, ngayBatDau, giaThueChot, tienDatCoc)
VALUES (1, 1, 0, '2026-09-01', 2500000, 2500000);

-- 5B. Lịch sử cư trú (người đại diện + người ở cùng) -> trigger tự đồng bộ soLuongNguoi = 2
INSERT INTO LichSuCuTru (maHopDong, maKhach, ngayVaoO, ngayRoiDi, quanHeVoiNguoiKy, ghiChu) VALUES
(1, 1, '2026-09-01', NULL, 'Người đại diện', 'Người đứng tên ký hợp đồng'),
(1, 2, '2026-09-01', NULL, 'Bạn cùng phòng', 'Bạn cùng phòng với Nguyễn Văn A');

-- 5C. Mối quan hệ mẫu ban đầu (hai chiều)
INSERT INTO MoiQuanHeKhach (maKhachNguon, maKhachDich, loaiQuanHe) VALUES
(2, 1, 'Bạn cùng phòng'),
(1, 2, 'Bạn cùng phòng');

-- 6. Sử dụng dịch vụ tháng 10/2026 của hợp đồng 1
INSERT INTO SuDungDichVu (maHopDong, maDichVu, thang, nam, chiSoCu, chiSoMoi, soLuong, donGiaApDung) VALUES
(1, 1, 10, 2026, 100, 160, 60, 3500),
(1, 2, 10, 2026, 20,  28,  8,  15000),
(1, 3, 10, 2026, NULL, NULL, 1, 100000),
(1, 4, 10, 2026, NULL, NULL, 1, 30000),
(1, 5, 10, 2026, NULL, NULL, 2, 100000);

-- 7. Phiếu thu tháng 10/2026 của hợp đồng 1
INSERT INTO PhieuThu (maHopDong, thang, nam, ngayLap, hanThanhToan, tienPhong, tongTienDichVu, trangThai)
VALUES (1, 10, 2026, '2026-11-01', '2026-11-05', 2500000, 660000, 'CHUA_THANH_TOAN');
