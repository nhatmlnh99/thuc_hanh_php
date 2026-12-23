# Buổi 3: Form liên hệ an toàn

Form **Báo hỏng thiết bị** (liên quan đến đề tài "Hệ thống quản lý phòng thực hành và thiết bị").

## Cách chạy
Chép thư mục `buoi03` vào `C:\xampp\htdocs\`, bật Apache, mở http://localhost/buoi03/form.php

## Đã thực hiện
- Kiểm tra dữ liệu phía server cho 7 trường (`validation.php`)
- Bắt buộc, định dạng, độ dài, danh sách giá trị cho phép (phòng, mức độ)
- Hiện lỗi ngay dưới từng trường
- Giữ lại dữ liệu đã nhập khi form có lỗi
- Chuẩn hóa dữ liệu: bỏ ký tự điều khiển, cắt và gộp khoảng trắng, đổi chữ hoa/thường
- Mã hóa đầu ra bằng `htmlspecialchars` (chống XSS)
- Mã CSRF trong form
- Chưa lưu CSDL

## Kịch bản kiểm thử
| # | Dữ liệu nhập | Kết quả mong đợi |
|---|---|---|
| 1 | Điền đủ, đúng | Báo đã ghi nhận, form được làm trống |
| 2 | Để trống tất cả | 7 thông báo lỗi "Vui lòng..." |
| 3 | MSSV `@@`, email `abc`, mô tả `ngắn` | Báo lỗi định dạng và độ dài, dữ liệu còn nguyên |
| 4 | Thiết bị `<script>alert(1)</script>` | Hiện thành chữ, không chạy script |
| 5 | Gửi POST không có mã CSRF | Lỗi 403 |
