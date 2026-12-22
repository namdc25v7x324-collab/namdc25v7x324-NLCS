# ValiStore · CT271

Võ Bé Năm · DC25V7X324

PHP Laravel 13 · Blade · Bootstrap 5.3 · MySQL 8.4

Cửa hàng hành lý lưu số lượng theo mã sản phẩm. Khi bán, tên, giá và danh mục được chốt trên từng dòng đơn. Báo cáo nhóm hàng dựa vào các đơn đã giao.

## Chạy trên Windows

1. Giải nén toàn bộ gói demo vào thư mục có quyền ghi. Cài PHP CLI 8.3 trở lên, bật GD hỗ trợ WebP, mbstring, fileinfo, openssl và pdo_mysql. Kiểm tra bằng php -v và php -m trong Terminal. Gói ZIP đã có thư viện PHP, Bootstrap và ảnh cục bộ.
2. Khởi động MySQL Server 8.4 tại 127.0.0.1 cổng 3306. Trên máy mới, trong gói demo đã giải nén, chạy cai-dat-mysql.cmd một lần và nhập mật khẩu root của MySQL. Cũng có thể dùng Workbench để chạy CAI_DAT_MYSQL.sql thay cho tệp lệnh. Với thư mục dự án, tệp này nằm trong ban-giao. Nếu chỉ có mã nguồn, xem database/README.md.
3. Nếu vali_store_ct271 đã có dữ liệu, bỏ qua bước nhập. Kiểm tra cấu hình trong .env. Tài khoản MySQL cục bộ là valistore_ct271. Thông số demo trong .env.example dành riêng cho máy thử nghiệm.
4. Chạy demo.cmd từ thư mục chứa artisan. Lần đầu, lệnh tạo .env nếu thiếu, sinh APP_KEY riêng và đọc số dòng từng bảng. Với bản mã nguồn thiếu vendor, cài Composer 2 và kết nối Internet để cài thư viện theo composer.lock.
5. Mở http://127.0.0.1:8000. Giữ cửa sổ lệnh đang chạy. Nhấn Ctrl+C để dừng. Trên máy dùng cổng MySQL khác, sửa DB_PORT trong .env trước khi khởi động.
6. Dùng user1 / user123 ở phiên thường và admin / admin123 ở phiên riêng tư. Các tài khoản user2 đến user12 dùng cùng mật khẩu với user1. Chỉ dùng tài khoản mẫu trên máy cục bộ.

## Danh mục sản phẩm

Nếu nâng cấp từ bản chưa có bảng categories, sao lưu cơ sở dữ liệu và chạy riêng database/upgrade-categories.sql một lần bằng MySQL Workbench. Bản cài mới đã có sẵn bốn danh mục.

Mở Quản trị → Danh mục để thêm, đổi tên hoặc xóa danh mục trống. Chọn số sản phẩm để xem các mẫu thuộc nhóm đó. Khi tạo hoặc sửa sản phẩm, chọn danh mục trong danh sách. Nút “+ Thêm danh mục” cho phép tạo và chọn ngay mà vẫn giữ thông tin đã nhập.

## Dữ liệu và kiểm tra

40 sản phẩm, 30 đơn, 60 dòng chi tiết, 13 tài khoản. Doanh thu của các đơn đã giao là 43.170.000 đồng.

Chạy php artisan shop:check và php artisan shop:verify tại thư mục chứa artisan. Có thể chạy thủ công bằng php artisan serve --host=127.0.0.1 --port=8000 sau khi đã có .env và APP_KEY. Khi đổi php.ini cần khởi động lại PHP. Mở [hướng dẫn đọc mã](HUONG_DAN_HIEU_DU_AN.md), [kiến trúc](KIEN_TRUC.md), [kiểm thử](KIEM_THU.md) hoặc [dữ liệu](database/README.md).

Thanh toán và giao hàng được mô phỏng. Ảnh minh họa có thể dùng lại cho các sản phẩm cùng nhóm.
