-- Dữ liệu mẫu (tiếng Việt). Chạy sau schema.sql
SET NAMES utf8mb4;
USE quan_ly_phong_thuc_hanh;

-- Mật khẩu mẫu của mọi tài khoản: Matkhau@123 (đã băm bằng bcrypt)
INSERT INTO nguoi_dung (ten_dang_nhap, mat_khau_hash, ho_ten, email, ma_so, vai_tro) VALUES
('admin',     '$2y$10$vCOZC/DsPoAkCiRaVoc.P.ptwZpk04Ga8i.pvJxxvYnzmaNIPTXk6', 'Quản Trị Viên',        'admin@truong.edu.vn',    NULL,     'quan_tri'),
('gv_hung',   '$2y$10$vCOZC/DsPoAkCiRaVoc.P.ptwZpk04Ga8i.pvJxxvYnzmaNIPTXk6', 'Trần Quốc Hùng',       'hung.tq@truong.edu.vn',  'GV0001', 'giang_vien'),
('duc_anh',   '$2y$10$vCOZC/DsPoAkCiRaVoc.P.ptwZpk04Ga8i.pvJxxvYnzmaNIPTXk6', 'Đặng Đức Anh',         'ducanh@sv.truong.edu.vn','SV000001','sinh_vien'),
('ha_khanh',  '$2y$10$vCOZC/DsPoAkCiRaVoc.P.ptwZpk04Ga8i.pvJxxvYnzmaNIPTXk6', 'Nguyễn Hà Khanh',      'hakhanh@sv.truong.edu.vn','SV000002','sinh_vien'),
('thu_phuong','$2y$10$vCOZC/DsPoAkCiRaVoc.P.ptwZpk04Ga8i.pvJxxvYnzmaNIPTXk6', 'Nguyễn Vũ Thu Phương', 'thuphuong@sv.truong.edu.vn','SV000003','sinh_vien'),
('nhat_minh', '$2y$10$vCOZC/DsPoAkCiRaVoc.P.ptwZpk04Ga8i.pvJxxvYnzmaNIPTXk6', 'Đới Nhật Minh',        'nhatminh@sv.truong.edu.vn','SV000004','sinh_vien'),
('anh_duc',   '$2y$10$vCOZC/DsPoAkCiRaVoc.P.ptwZpk04Ga8i.pvJxxvYnzmaNIPTXk6', 'Phạm Bùi Anh Đức',     'anhduc@sv.truong.edu.vn','SV000005','sinh_vien'),
('gia_bao',   '$2y$10$vCOZC/DsPoAkCiRaVoc.P.ptwZpk04Ga8i.pvJxxvYnzmaNIPTXk6', 'Đỗ Gia Bảo',           'giabao@sv.truong.edu.vn','SV000006','sinh_vien');

INSERT INTO phong (ma_phong, ten_phong, suc_chua, mo_ta, trang_thai) VALUES
('A101', 'Phòng A101', 40, 'Phòng máy lập trình',       'trong'),
('A102', 'Phòng A102', 35, 'Phòng máy cơ sở dữ liệu',   'dang_su_dung'),
('B201', 'Phòng B201', 30, 'Phòng mạng máy tính',       'trong'),
('B202', 'Phòng B202', 30, 'Phòng điện tử',             'bao_tri');

INSERT INTO loai_thiet_bi (ten_loai) VALUES
('Máy tính'), ('Máy chiếu'), ('Thiết bị mạng'), ('Thiết bị đo');

INSERT INTO thiet_bi (ma_thiet_bi, ten_thiet_bi, loai_id, phong_id, tinh_trang) VALUES
('TB01', 'Máy chiếu Epson',        2, 1, 'tot'),
('TB02', 'Máy tính số 01',         1, 1, 'dang_sua'),
('TB03', 'Máy tính số 02',         1, 1, 'tot'),
('TB04', 'Switch Cisco 24 cổng',   3, 3, 'tot'),
('TB05', 'Máy đo dao động ký',     4, 4, 'hong'),
('TB06', 'Máy chiếu Sony',         2, 2, 'tot'),
('TB07', 'Máy tính số 03',         1, 2, 'tot'),
('TB08', 'Router TP-Link',         3, 3, 'dang_sua');
INSERT INTO bao_hong (thiet_bi_id, nguoi_bao_id, muc_do, mo_ta, trang_thai, ngay_bao, ngay_xong) VALUES
(2, 6, 'trung_binh',  'Máy tính số 01 không lên nguồn',          'dang_xu_ly', '2026-12-20 09:15:00', NULL),
(5, 4, 'nghiem_trong','Máy đo dao động ký bị cháy màn hình',     'moi',        '2026-12-21 14:30:00', NULL),
(8, 7, 'nhe',         'Router chập chờn, hay mất kết nối mạng',  'dang_xu_ly', '2026-12-22 08:00:00', NULL),
(1, 3, 'nhe',         'Máy chiếu bị mờ hình',                    'da_xong',    '2026-12-18 10:00:00', '2026-12-19 16:00:00'),
(2, 5, 'nghiem_trong','Máy tính số 01 phát ra mùi khét',         'moi',        '2026-12-23 11:20:00', NULL);
