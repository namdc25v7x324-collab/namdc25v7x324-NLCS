# Học qua ValiStore

Cửa hàng hành lý lưu số lượng theo mã sản phẩm. Khi bán, tên, giá và danh mục được chốt trên từng dòng đơn. Báo cáo nhóm hàng dựa vào các đơn đã giao.

1. Mở routes/web.php và tìm /products/{id}. Đọc hàm product trong StoreController. Đối chiếu dữ liệu với resources/views/store/product.blade.php.
2. Tìm biểu mẫu thêm hàng và đọc CartController::add. Ghi lại mã, số lượng, khóa của từng dòng giỏ. Xem giỏ ngay sau khi thêm và so với tồn trong MySQL.
3. Đọc OrderController từ biểu mẫu đến kết quả. Tìm DB::transaction, lockForUpdate và order_details. Kiểm tra cách lưu giá tại thời điểm mua.
4. Theo dõi việc hủy qua AdminOrderController. Dùng hai cửa sổ để thử vai trò thành viên và quản trị.
5. Mở KIEN_TRUC.md và thực hiện từng bước trong KIEM_THU.md. Tại mỗi bước ghi lại dự đoán trước khi xem kết quả.

1. Đăng nhập thành viên, mở /products/1. Thêm 2 chiếc Vali Kéo Travel King 20 inch. Kiểm tra giỏ có một dòng và 2.400.000 đồng. Chưa trừ kho.
2. Điền người nhận, điện thoại và địa chỉ. Để trống ghi chú, xác nhận đơn. Trên bản mới, mã đơn là 31. Kiểm tra /orders và tồn từ 25 còn 23.
3. Ở phiên quản trị, mở /admin/orders/31. Chuyển sang đã xác nhận rồi hủy. Tồn trở về 25. Cập nhật lại trạng thái hủy giữ nguyên 25.
4. Thêm lại 2 chiếc, nhập đúng “thất bại” vào ghi chú rồi đặt. Đơn tiếp theo có trạng thái cancelled và thanh toán failed. Tồn vẫn 25, giỏ còn 2.
5. Mở /admin. Bốn nhóm hàng có doanh thu lần lượt 30.540.000 đồng, 6.580.000 đồng, 4.800.000 đồng và 1.250.000 đồng. Chỉ đơn đã giao được cộng.
6. Thử mở /admin/orders bằng phiên thành viên để kiểm tra HTTP 403. Mở /checkout/result/31 ở một trình duyệt khác để kiểm tra HTTP 404.


## Tìm các chức năng khi thuyết trình

- StoreController::products kết hợp search, category, min_price, max_price và sort trong cùng truy vấn. Các khoảng giá bao gồm cả hai đầu mút.
- Middleware auth trong routes/web.php và routes/api.php yêu cầu đăng nhập trước khi ghi giỏ hoặc đặt hàng. AccountController lưu đường dẫn quay lại trang sản phẩm sau khi đăng nhập.
- CartController::add cộng cả số đã có trong giỏ. Khi lưu số lượng, refresh kiểm tra lại trước khi ghi phiên. OrderController::checkout khóa dòng sản phẩm trong MySQL và đọc lại số lượng ngay khi lập đơn.
- AdminProductController::preview đọc cả sản phẩm ẩn cho quản trị viên. public/js/store.js xem thử tệp và bản nháp trên trình duyệt. Khi lưu, UploadedImage kiểm tra tệp và tạo ảnh WebP trong storage/app/public/uploads.
