# MySQL của ValiStore

| Tệp | Công dụng |
|---|---|
| 00-local.sql | Tạo schema vali_store_ct271 và tài khoản valistore_ct271 chỉ có quyền dữ liệu trên schema này |
| 01-schema.sql | Tạo 11 bảng, 72 cột và 4 khóa ngoại bằng InnoDB |
| 02-seed.sql | Nạp dữ liệu mẫu trong giao dịch |
| check.sql | Đếm dữ liệu, đối chiếu tổng đơn và thống kê nghiệp vụ |

Trên máy mới, chạy bốn tệp trên theo thứ tự bằng Workbench hoặc chạy bản gộp CAI_DAT_MYSQL.sql.

Với bản cũ chưa có bảng categories, sao lưu cơ sở dữ liệu và chạy riêng upgrade-categories.sql một lần bằng tài khoản quản trị MySQL. Tệp này lấy danh mục từ các sản phẩm hiện tại và giữ nguyên lịch sử đơn hàng. Không chạy lại tệp cài mới. Nếu đã có bảng categories, chỉ chạy check.sql để kiểm tra.

Sau lần cài đầu có 40 sản phẩm, 30 đơn, 60 dòng chi tiết, 13 tài khoản. Doanh thu của các đơn đã giao là 43.170.000 đồng.
