# Kịch bản kiểm thử ValiStore

## Kiểm tra quản lý danh mục

1. Dùng tài khoản quản trị mở /admin/categories. Kiểm tra số sản phẩm ban đầu của Balo (10), Túi du lịch (9), Vali kéo (11) và Vali vải (10). Thử thêm tên trống và tên trùng.
2. Khi tạo sản phẩm, nhập tên và chọn ảnh. Bấm “+ Thêm danh mục”, nhập “Phụ kiện” rồi bấm “Thêm và chọn”. Kiểm tra tên và ảnh đã nhập còn nguyên, danh mục mới được chọn sẵn.
3. Lưu sản phẩm rồi sửa tên danh mục thành “Phụ kiện du lịch”. Kiểm tra danh sách, chi tiết và bộ lọc cửa hàng. Nút xóa danh mục bị khóa ngay cả khi ẩn sản phẩm.
4. Chuyển sản phẩm sang danh mục khác. Xóa danh mục vừa tạo rồi xóa sản phẩm thử. Kiểm tra thành viên thường không truy cập được /admin/categories.

## Kiểm tra mua hàng

Bắt đầu từ dữ liệu mẫu mới trên máy thử. Các thao tác đặt hàng sẽ ghi vào MySQL. Kết quả ban đầu có 40 sản phẩm, 30 đơn, 60 dòng chi tiết, 13 tài khoản. Doanh thu của các đơn đã giao là 43.170.000 đồng.

1. Đăng nhập thành viên, mở /products/1. Thêm 2 chiếc Vali Kéo Travel King 20 inch. Kiểm tra giỏ có một dòng và 2.400.000 đồng. Chưa trừ kho.
2. Điền người nhận, điện thoại và địa chỉ. Để trống ghi chú, xác nhận đơn. Trên bản mới, mã đơn là 31. Kiểm tra /orders và tồn từ 25 còn 23.
3. Ở phiên quản trị, mở /admin/orders/31. Chuyển sang đã xác nhận rồi hủy. Tồn trở về 25. Cập nhật lại trạng thái hủy giữ nguyên 25.
4. Thêm lại 2 chiếc, nhập đúng “thất bại” vào ghi chú rồi đặt. Đơn tiếp theo có trạng thái cancelled và thanh toán failed. Tồn vẫn 25, giỏ còn 2.
5. Mở /admin. Bốn nhóm hàng có doanh thu lần lượt 30.540.000 đồng, 6.580.000 đồng, 4.800.000 đồng và 1.250.000 đồng. Chỉ đơn đã giao được cộng.
6. Thử mở /admin/orders bằng phiên thành viên để kiểm tra HTTP 403. Mở /checkout/result/31 ở một trình duyệt khác để kiểm tra HTTP 404.

Chạy php artisan shop:verify. Kết quả hợp lệ có 0 sai lệch. Dùng php artisan shop:check để xem số dòng hiện tại. Xem thêm database/check.sql để kiểm tra trực tiếp.

## Kiểm tra bộ lọc, quyền mua và quản lý ảnh

- Khách chưa đăng nhập vẫn xem được danh mục. Tại chi tiết sản phẩm chọn Đăng nhập để mua. Sau khi đăng nhập, trang mở lại mẫu đã chọn.
- Tại Bộ sưu tập, gõ Travel King, chọn Vali kéo và nhập 1200000 vào cả hai mốc giá. Mẫu mã 1 phải xuất hiện. Kiểm tra nút Đặt lại và thử chỉ nhập một mốc giá.
- Mã 1 ban đầu có 25 chiếc. Thử thêm 26 chiếc, thử thêm 2 rồi thêm tiếp 24 và thử sửa số lượng thành 26. Cả ba trường hợp đều báo lỗi. Số lượng cũ trong giỏ vẫn được giữ.
- Tại Quản trị → Sản phẩm, thêm mẫu thử, chọn một tệp ảnh, mở Xem trước rồi Lưu sản phẩm. Dùng Xem trước ở danh sách để kiểm tra ảnh đã lưu. Sửa giá hoặc ẩn mẫu rồi xem lại. Xóa mẫu thử chưa phát sinh đơn.
- Với sản phẩm đã có lịch sử bán, dùng Sửa và tắt Hiển thị trong cửa hàng. Khóa ngoại bảo vệ các dòng đơn cũ khi có yêu cầu xóa.
