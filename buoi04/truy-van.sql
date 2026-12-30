USE quan_ly_phong_thuc_hanh;
SET NAMES utf8mb4;

-- Câu 1 (JOIN): danh sách báo hỏng kèm tên thiết bị, phòng và người báo
SELECT bh.id, td.ho_ten AS nguoi_bao, tb.ten_thiet_bi, p.ten_phong, bh.muc_do, bh.trang_thai
FROM bao_hong bh
JOIN thiet_bi  tb ON tb.id = bh.thiet_bi_id
JOIN phong     p  ON p.id  = tb.phong_id
JOIN nguoi_dung td ON td.id = bh.nguoi_bao_id
ORDER BY bh.ngay_bao DESC;

-- Câu 2 (WHERE): báo hỏng mức nghiêm trọng, chưa xử lý xong
SELECT bh.id, tb.ten_thiet_bi, bh.mo_ta, bh.ngay_bao
FROM bao_hong bh
JOIN thiet_bi tb ON tb.id = bh.thiet_bi_id
WHERE bh.muc_do = 'nghiem_trong' AND bh.trang_thai <> 'da_xong';

-- Câu 3 (JOIN + GROUP BY): số lần báo hỏng theo từng phòng
SELECT p.ten_phong, COUNT(bh.id) AS so_lan_bao_hong
FROM phong p
LEFT JOIN thiet_bi tb ON tb.phong_id = p.id
LEFT JOIN bao_hong bh ON bh.thiet_bi_id = tb.id
GROUP BY p.id, p.ten_phong
ORDER BY so_lan_bao_hong DESC;

-- Câu 4 (WHERE + LIKE, dữ liệu tiếng Việt): báo hỏng liên quan đến "Máy tính"
SELECT bh.id, tb.ten_thiet_bi, bh.mo_ta
FROM bao_hong bh
JOIN thiet_bi tb ON tb.id = bh.thiet_bi_id
WHERE tb.ten_thiet_bi LIKE '%Máy tính%';

-- Câu 5 (JOIN nhiều bảng): người báo hỏng nhiều nhất
SELECT nd.ho_ten, COUNT(*) AS so_bao_cao
FROM bao_hong bh
JOIN nguoi_dung nd ON nd.id = bh.nguoi_bao_id
GROUP BY nd.id, nd.ho_ten
HAVING COUNT(*) >= 1
ORDER BY so_bao_cao DESC, nd.ho_ten;
