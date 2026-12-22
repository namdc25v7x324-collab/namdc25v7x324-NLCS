# ValiStore · Kiến trúc Laravel

Cửa hàng hành lý lưu số lượng theo mã sản phẩm. Khi bán, tên, giá và danh mục được chốt trên từng dòng đơn. Báo cáo nhóm hàng dựa vào các đơn đã giao.

## Quản lý danh mục

AdminCategoryController quản lý bảng categories tại /admin/categories. Tên danh mục là duy nhất. Cột products.category tham chiếu categories.name. MySQL cập nhật sản phẩm khi đổi tên (ON UPDATE CASCADE) và chặn xóa khi còn sản phẩm (ON DELETE RESTRICT). Cột order_details.product_category lưu tên tại thời điểm mua nên không thay đổi theo danh mục hiện tại.

AdminProductController đọc danh mục cho biểu mẫu Blade và kiểm tra lại lựa chọn trước khi lưu. Khi cần thêm nhanh, store.js gửi biểu mẫu đến POST /api/admin/categories rồi chọn tên vừa tạo.

## Truy vết từ trang danh mục

- GET /catalog vào StoreController::products. Tên, nhóm và giá được chuyển thành điều kiện truy vấn. Mỗi sản phẩm đi qua partials/product-card.blade.php.
- POST /cart vào CartController::add. Khóa của mảng giỏ là mã vali. refresh đồng bộ giá, giới hạn số lượng và cập nhật cart_quote khi giỏ đổi.
- POST /checkout vào OrderController::checkout. Trong DB::transaction, các sản phẩm được khóa theo mã. Tên, danh mục và giá bán được ghi tại order_details. Thanh toán thành công mới trừ kho.
- AdminOrderController::update kiểm tra TRANSITIONS. Khi chuyển hợp lệ sang cancelled, số lượng của các dòng được cộng lại đúng một lần.
- app/Support/OrderData.php tính tiền từng nhóm bằng SUM(quantity * price) sau khi nối với các đơn đã giao. Điểm vào giao diện là /admin, kết quả JSON tương ứng ở /api/admin/sales/categories.

## Tệp cần mở

routes/web.php điều phối Blade. routes/api.php cung cấp thêm các đường dẫn JSON. app/Support/CatalogData.php đọc thiết lập và nội dung, StoreDisplay.php định dạng hiển thị. public/css/store.css đặt màu và bố cục cửa hàng. public/js/store.js xác nhận thao tác cần thận trọng.

## Nền tảng chung

public/index.php khởi động Laravel qua bootstrap/app.php. Các bộ điều khiển ở app/Http/Controllers. Mẫu Blade ở resources/views nhận biến từ view(). Middleware auth và AdminOnly bảo vệ khu quản trị. User dùng Eloquent để đăng nhập. Các bảng còn lại dùng Query Builder. Ảnh tải lên được Intervention Image đọc bằng GD và lưu trong storage/app/public/uploads.
