-- ============================================================
-- Hệ thống quản lý phòng thực hành và thiết bị (Nhóm 4)
-- Chạy được trên MySQL 5.7+/MariaDB 10.4+ (XAMPP)
-- Cách chạy: xem README.md, mục "Cơ sở dữ liệu"
-- ============================================================
DROP DATABASE IF EXISTS quan_ly_phong_thuc_hanh;
CREATE DATABASE quan_ly_phong_thuc_hanh
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE quan_ly_phong_thuc_hanh;

-- 1. Người dùng (sinh viên, giảng viên, quản trị)
CREATE TABLE nguoi_dung (
    id             INT UNSIGNED NOT NULL AUTO_INCREMENT,
    ten_dang_nhap  VARCHAR(30)  NOT NULL,
    mat_khau_hash  VARCHAR(255) NOT NULL,
    ho_ten         VARCHAR(50)  NOT NULL,
    email          VARCHAR(100) NOT NULL,
    ma_so          VARCHAR(12)  NULL,
    vai_tro        ENUM('sinh_vien','giang_vien','quan_tri') NOT NULL DEFAULT 'sinh_vien',
    ngay_tao       DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_nguoi_dung_ten_dang_nhap (ten_dang_nhap),
    UNIQUE KEY uq_nguoi_dung_email (email),
    UNIQUE KEY uq_nguoi_dung_ma_so (ma_so)
) ENGINE=InnoDB;

-- 2. Phòng thực hành
CREATE TABLE phong (
    id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
    ma_phong    VARCHAR(10)  NOT NULL,
    ten_phong   VARCHAR(50)  NOT NULL,
    suc_chua    SMALLINT UNSIGNED NOT NULL,
    mo_ta       VARCHAR(200) NULL,
    trang_thai  ENUM('trong','dang_su_dung','bao_tri') NOT NULL DEFAULT 'trong',
    PRIMARY KEY (id),
    UNIQUE KEY uq_phong_ma_phong (ma_phong),
    CONSTRAINT ck_phong_suc_chua CHECK (suc_chua > 0)
) ENGINE=InnoDB;

-- 3. Loại thiết bị (máy tính, máy chiếu, ...)
CREATE TABLE loai_thiet_bi (
    id         INT UNSIGNED NOT NULL AUTO_INCREMENT,
    ten_loai   VARCHAR(50)  NOT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_loai_thiet_bi_ten_loai (ten_loai)
) ENGINE=InnoDB;

-- 4. Thiết bị (mỗi thiết bị thuộc một loại và đặt trong một phòng)
CREATE TABLE thiet_bi (
    id            INT UNSIGNED NOT NULL AUTO_INCREMENT,
    ma_thiet_bi   VARCHAR(20)  NOT NULL,
    ten_thiet_bi  VARCHAR(100) NOT NULL,
    loai_id       INT UNSIGNED NOT NULL,
    phong_id      INT UNSIGNED NOT NULL,
    tinh_trang    ENUM('tot','dang_sua','hong') NOT NULL DEFAULT 'tot',
    PRIMARY KEY (id),
    UNIQUE KEY uq_thiet_bi_ma_thiet_bi (ma_thiet_bi),
    KEY idx_thiet_bi_phong (phong_id),
    CONSTRAINT fk_thiet_bi_loai  FOREIGN KEY (loai_id)  REFERENCES loai_thiet_bi (id),
    CONSTRAINT fk_thiet_bi_phong FOREIGN KEY (phong_id) REFERENCES phong (id)
) ENGINE=InnoDB;
-- 6. Báo hỏng thiết bị (khớp với form bao-hong.php)
CREATE TABLE bao_hong (
    id            INT UNSIGNED NOT NULL AUTO_INCREMENT,
    thiet_bi_id   INT UNSIGNED NOT NULL,
    nguoi_bao_id  INT UNSIGNED NOT NULL,
    muc_do        ENUM('nhe','trung_binh','nghiem_trong') NOT NULL,
    mo_ta         VARCHAR(500) NOT NULL,
    trang_thai    ENUM('moi','dang_xu_ly','da_xong') NOT NULL DEFAULT 'moi',
    ngay_bao      DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    ngay_xong     DATETIME     NULL,
    PRIMARY KEY (id),
    KEY idx_bao_hong_thiet_bi (thiet_bi_id),
    KEY idx_bao_hong_nguoi_bao (nguoi_bao_id),
    CONSTRAINT fk_bao_hong_thiet_bi  FOREIGN KEY (thiet_bi_id)  REFERENCES thiet_bi (id),
    CONSTRAINT fk_bao_hong_nguoi_bao FOREIGN KEY (nguoi_bao_id) REFERENCES nguoi_dung (id)
) ENGINE=InnoDB;
