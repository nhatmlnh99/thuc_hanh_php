# Buổi 4: Thiết kế cơ sở dữ liệu (phần cá nhân)

Chức năng phụ trách: **Báo hỏng thiết bị** (form `bao-hong.php`).

## ERD cá nhân
![ERD](erd.png)

Gồm 5 bảng: `nguoi_dung`, `phong`, `loai_thiet_bi`, `thiet_bi`, `bao_hong`. Bảng chính là `bao_hong`, nối đến `thiet_bi` (thiết bị nào hỏng) và `nguoi_dung` (ai báo).

## Cách chạy
1. Bật **Apache** và **MySQL** trong XAMPP, mở http://localhost/phpmyadmin
2. Tab **Import**: lần lượt nhập `schema.sql`, `seed.sql`, rồi `truy-van.sql`.

Hoặc dùng dòng lệnh:
```
C:\xampp\mysql\bin\mysql.exe -u root --default-character-set=utf8mb4 < schema.sql
C:\xampp\mysql\bin\mysql.exe -u root --default-character-set=utf8mb4 < seed.sql
C:\xampp\mysql\bin\mysql.exe -u root --default-character-set=utf8mb4 -t < truy-van.sql
```

## Các câu SELECT (`truy-van.sql`)
| Câu | Kỹ thuật | Mục đích |
|---|---|---|
| 1 | JOIN 4 bảng | Danh sách báo hỏng kèm thiết bị, phòng, người báo |
| 2 | JOIN + WHERE | Báo hỏng nghiêm trọng chưa xử lý xong |
| 3 | LEFT JOIN + GROUP BY | Số lần báo hỏng theo phòng |
| 4 | JOIN + WHERE + LIKE | Tìm theo tên thiết bị tiếng Việt ("Máy tính") |
| 5 | JOIN + GROUP BY + HAVING | Người báo hỏng nhiều nhất |

## Chạy thử với dữ liệu tiếng Việt
Dữ liệu mẫu có dấu ("Đới Nhật Minh", "Máy đo dao động ký"...). Kết quả hiển thị đúng dấu khi dùng `utf8mb4`. Câu 4 tìm đúng 2 báo cáo về "Máy tính số 01".

Phần **kết quả chạy thử** (ảnh chụp màn hình phpMyAdmin) sẽ được bổ sung vào thư mục này.
