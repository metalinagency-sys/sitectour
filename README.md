# Sitec Trang Chủ

Plugin WordPress cho trang chủ sitec.edu.vn. Kho này là nơi web lấy bản cập nhật.

- `ban-moi.json`: số phiên bản mới nhất và mã sha256 của gói cài. WordPress đọc file này để báo có bản mới.
- `sitec-trang-chu-<phiên bản>.zip`: gói cài.
- `ma-nguon/`: mã nguồn plugin và script đóng gói.

Phát bản mới: sửa trong `ma-nguon/sitec-trang-chu`, chạy `cd ma-nguon && python3 dong-goi.py 1.2.0 ..`, rồi đẩy lên nhánh `main`.
Sau đó vào wp-admin > Trang quản trị > Cập nhật và bấm cập nhật.

Kho công khai: không để mật khẩu, khoá API hay dữ liệu học viên vào đây.
