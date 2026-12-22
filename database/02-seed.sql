USE vali_store_ct271;
SET NAMES utf8mb4;

START TRANSACTION;

INSERT INTO settings (setting_key, setting_value) VALUES
    ('about_eyebrow', 'CÂU CHUYỆN CỦA CHÚNG TÔI'),
    ('about_headline', 'Đi cùng bạn.\nĐến những nơi mới.'),
    ('about_intro', 'Hành trang vừa vặn để mỗi chuyến đi bắt đầu nhẹ nhàng hơn.'),
    ('about_image', 'assets/images/hero-travel.webp'),
    ('about_story_label', 'TỪ HÀNH TRANG ĐẾN HÀNH TRÌNH'),
    ('about_story_title', 'Chuyến đi của bạn.\nCảm hứng của chúng tôi.'),
    ('about_values_title', 'Chọn hành trang. An tâm lên đường.'),
    ('about_value_1_title', 'Phù hợp với chuyến đi'),
    ('about_value_1_body', 'Vali, balo và túi du lịch cho những chuyến đi ngắn ngày hay hành trình dài hơn.'),
    ('about_value_2_title', 'Thông tin rõ ràng'),
    ('about_value_2_body', 'Xem mô tả, giá và số lượng còn hàng để cân nhắc trước khi đặt mua.'),
    ('about_value_3_title', 'Kết nối trực tiếp'),
    ('about_value_3_body', 'Gửi lời nhắn để được tư vấn. Cửa hàng liên hệ xác nhận đơn và thông tin giao hàng.'),
    ('about_cta_title', 'Chuyến đi tiếp theo,\nbắt đầu từ đây.'),
    ('about_cta_body', 'Khám phá hành trang dành cho bạn hoặc trò chuyện cùng cửa hàng để chọn sản phẩm phù hợp.'),
    ('about_cta_button', 'Khám phá bộ sưu tập'),
    ('about_contact_button', 'Liên hệ với chúng tôi'),
    ('site_name', 'ValiStore'),
    ('announcement', 'Hành trang sẵn sàng. Chuyến đi đang chờ bạn.'),
    ('tagline', 'Đi cùng bạn, trên mọi hành trình.'),
    ('phone', '0123 456 789'),
    ('email', 'hello@valistore.example'),
    ('address', 'Khu II, Đường 3/2, Ninh Kiều, Cần Thơ'),
    ('hours', 'Thứ 2 – Chủ nhật · 08:00 – 20:00'),
    ('footer_description', 'Vali, balo và túi du lịch. Chọn hành trang phù hợp cho chuyến đi tiếp theo.'),
    ('new_title', 'Hành trang mới đến'),
    ('new_subtitle', 'Những lựa chọn mới cho hành trình tiếp theo.'),
    ('featured_title', 'Được chọn cho bạn'),
    ('cta_eyebrow', 'SẴN SÀNG CHO CHUYẾN ĐI TIẾP THEO?'),
    ('cta_title', 'Một chiếc vali.\nNhiều hành trình.'),
    ('cta_body', 'Chọn hành trang vừa vặn với cách bạn khám phá thế giới.'),
    ('cta_button', 'Tìm chiếc vali của bạn'),
    ('cta_url', '/catalog'),
    ('newsletter_title', 'Một chút cảm hứng cho chuyến đi'),
    ('newsletter_body', 'Đăng ký để cửa hàng lưu email nhận thông tin sản phẩm và bộ sưu tập mới.'),
    ('catalog_intro', 'Từ chuyến đi cuối tuần đến những hành trình dài. Tìm hành trang dành cho bạn.'),
    ('per_page', '12'),
    ('collections_title', 'Hành trang theo cách của bạn.'),
    ('service_stock', 'Xem tồn kho trước khi đặt'),
    ('service_shipping', 'Xác nhận giao hàng trực tiếp'),
    ('service_support', 'Luôn sẵn sàng hỗ trợ'),
    ('faq_title', 'Giải đáp trước chuyến đi.'),
    ('faq_intro', 'Tìm câu trả lời về lựa chọn sản phẩm, đặt hàng và giao nhận.'),
    ('contact_title', 'Cùng chuẩn bị cho chuyến đi.'),
    ('contact_intro', 'Cần tư vấn sản phẩm hoặc hỗ trợ đơn hàng? Hãy để lại lời nhắn.');

INSERT INTO users (id, username, password, fullname, email, phone, address, role) VALUES
    (1, 'admin', '$2a$10$hewc33Bu8serc1Kgf1ZvduIWNh4ad/W5EgsNhLbMQSOEl4y1RG94.', 'Quản trị ValiStore', 'admin@example.com', '0900000000', '10 Nguyễn Văn Cừ, Cần Thơ', 'admin'),
    (2, 'user1', '$2a$10$i4uAy/Zr5xJHufUDwW7XDuCQER7NTxk0wu4y0l7sAW9iFyqcYmJdy', 'Nguyễn Minh Anh', 'user1@example.com', '0900000001', '11 Cách Mạng Tháng Tám, TP. Hồ Chí Minh', 'user'),
    (3, 'user2', '$2a$10$UBVZ1XSfcKDHVXT9cT4o0O26tpo3rjSUDXP1h8Vacm.C6prfikMFe', 'Trần Khánh Linh', 'user2@example.com', '0900000002', '12 Lê Lợi, Đà Nẵng', 'user'),
    (4, 'user3', '$2a$10$2MOuxh.v/yt7E1Yq34OylOlTmci4naSiuY7OIoX1WA24I.zywXsOC', 'Lê Quốc Bảo', 'user3@example.com', '0900000003', '13 Trần Phú, Nha Trang', 'user'),
    (5, 'user4', '$2a$10$SYNkOP4hrZVoI/osUFWH0eEfHvBta3MiD6JzLfRMTi4dARiJVYgMS', 'Võ Hà My', 'user4@example.com', '0900000004', '14 Kim Mã, Hà Nội', 'user'),
    (6, 'user5', '$2a$10$UUFYjY1JxaB40BAGUWW4POaLTlU8uvur.2LYTKXkb5Aw3u.7Ii0uG', 'Phạm Gia Huy', 'user5@example.com', '0900000005', '15 Nguyễn Văn Cừ, Cần Thơ', 'user'),
    (7, 'user6', '$2a$10$svz5qZEF26ZG.Roog1H07ub6cYsUNhrm2QQWOvtuzs25ut0KniZRS', 'Đặng Minh Châu', 'user6@example.com', '0900000006', '16 Cách Mạng Tháng Tám, TP. Hồ Chí Minh', 'user'),
    (8, 'user7', '$2a$10$qP5Hm5Quy0y/VmQPlB09ouA7fGEgeiq8HNIFm8V//RJ/2DGLNaAP2', 'Trương Hoàng Nam', 'user7@example.com', '0900000007', '17 Lê Lợi, Đà Nẵng', 'user'),
    (9, 'user8', '$2a$10$A8MJW62V0OnvsSz0bYGAsOXX5LertdWqINx3sKbIOsqihXg.gyhbG', 'Hồ Ngọc Lan', 'user8@example.com', '0900000008', '18 Trần Phú, Nha Trang', 'user'),
    (10, 'user9', '$2a$10$yeQQenqcmcLCvAqdy9f/EOJURIyCDq/dGrSp88JFsnEoMhFSlhuai', 'Ngô Thanh Bình', 'user9@example.com', '0900000009', '19 Kim Mã, Hà Nội', 'user'),
    (11, 'user10', '$2a$10$A9UkWkyYBfHygej3zRbwuuSgsgry84ieD4/msbN7zaq4w8VTMpAEy', 'Lý Bích Ngọc', 'user10@example.com', '0900000010', '20 Nguyễn Văn Cừ, Cần Thơ', 'user'),
    (12, 'user11', '$2a$10$U5tJXHBebfKjoOro3103/uhNO3yzIdKDhbZjeK4q2Lmuf8J/GhHoC', 'Đỗ Anh Khoa', 'user11@example.com', '0900000011', '21 Cách Mạng Tháng Tám, TP. Hồ Chí Minh', 'user'),
    (13, 'user12', '$2a$10$kYvVKcRaVbyigGHuTUAtKe560NP0X.LXkwUkdMTDZRJVoAGXBoh3.', 'Huỳnh Mai Chi', 'user12@example.com', '0900000012', '22 Lê Lợi, Đà Nẵng', 'user');

INSERT INTO categories (name) VALUES ('Balo'), ('Túi du lịch'), ('Vali kéo'), ('Vali vải');

INSERT INTO products (id, name, description, price, image, category, stock, is_active, is_new, is_featured, created_at) VALUES
    (1, 'Vali Kéo Travel King 20 inch', 'Vali kéo cao cấp, chất liệu PC chống xước, khóa TSA, 4 bánh xoay 360 độ. Kích thước 20 inch phù hợp xách tay lên máy bay.', 1200000, 'assets/images/demo-reference-1.jpg', 'Vali kéo', 25, 1, 1, 1, '2026-08-27 09:00:00'),
    (2, 'Vali Kéo Samsonite 24 inch', 'Vali kéo Samsonite chính hãng, chất liệu ABS siêu bền, khóa mật mã, tay kéo hợp kim nhôm. Kích thước 24 inch ký gửi.', 3500000, 'assets/images/demo-reference-2.jpg', 'Vali kéo', 15, 1, 1, 1, '2026-08-27 09:00:00'),
    (3, 'Vali Kéo Rimowa 28 inch', 'Vali cao cấp Rimowa, chất liệu polycarbonate, hệ thống bánh xe Multiwheel, khóa TSA tích hợp. Kích thước 28 inch cho chuyến đi dài.', 8500000, 'assets/images/demo-reference-3.jpg', 'Vali kéo', 8, 1, 1, 0, '2026-08-27 09:00:00'),
    (4, 'Vali Vải Oxford 20 inch', 'Vali vải Oxford chống thấm nước, nhẹ, có ngăn mở rộng. Phù hợp cho chuyến công tác ngắn ngày.', 650000, 'assets/images/demo-reference-4.png', 'Vali vải', 30, 1, 1, 0, '2026-08-27 09:00:00'),
    (5, 'Vali Vải Heys 24 inch', 'Vali vải cao cấp Heys, thiết kế thời trang, nhiều ngăn tiện dụng, khóa mật mã.', 1800000, 'assets/images/demo-reference-5.jpg', 'Vali vải', 20, 1, 1, 0, '2026-08-27 09:00:00'),
    (6, 'Balo Du Lịch 40L', 'Balo du lịch dung tích 40L, chất liệu nylon chống thấm, có ngăn laptop 15.6 inch, đai lưng hỗ trợ.', 450000, 'assets/images/demo-reference-6.jpg', 'Balo', 40, 1, 1, 1, '2026-08-27 09:00:00'),
    (7, 'Balo Leo Núi 50L', 'Balo leo núi chuyên dụng 50L, khung nhôm hỗ trợ lưng, chống thấm, nhiều ngăn chứa đồ.', 890000, 'assets/images/demo-reference-7.jpg', 'Balo', 18, 1, 1, 0, '2026-08-27 09:00:00'),
    (8, 'Túi Du Lịch Xách Tay', 'Túi du lịch xách tay thời trang, chất liệu canvas bền đẹp, dung tích 30L, có dây đeo chéo.', 320000, 'assets/images/demo-reference-8.jpg', 'Túi du lịch', 50, 1, 1, 1, '2026-08-27 09:00:00'),
    (9, 'Vali kéo Mây 20 inch', 'Vali kéo Mây 20 inch. Thân cứng, tay kéo nhiều nấc, bốn bánh xoay và hai khoang có dây giữ hành lý.', 990000, 'assets/images/demo-reference-1.jpg', 'Vali kéo', 32, 1, 0, 0, '2026-08-17 09:00:00'),
    (10, 'Vali kéo Horizon 24 inch', 'Vali kéo Horizon 24 inch. Thân cứng, tay kéo nhiều nấc, bốn bánh xoay và hai khoang có dây giữ hành lý.', 1590000, 'assets/images/demo-reference-2.jpg', 'Vali kéo', 39, 1, 1, 0, '2026-08-16 09:00:00'),
    (11, 'Vali kéo City 28 inch', 'Vali kéo City 28 inch. Thân cứng, tay kéo nhiều nấc, bốn bánh xoay và hai khoang có dây giữ hành lý.', 2190000, 'assets/images/demo-reference-3.jpg', 'Vali kéo', 46, 1, 0, 0, '2026-08-15 09:00:00'),
    (12, 'Vali kéo Osaka 20 inch', 'Vali kéo Osaka 20 inch. Thân cứng, tay kéo nhiều nấc, bốn bánh xoay và hai khoang có dây giữ hành lý.', 1190000, 'assets/images/demo-reference-1.jpg', 'Vali kéo', 12, 1, 0, 1, '2026-08-14 09:00:00'),
    (13, 'Vali kéo Nord 24 inch', 'Vali kéo Nord 24 inch. Thân cứng, tay kéo nhiều nấc, bốn bánh xoay và hai khoang có dây giữ hành lý.', 1690000, 'assets/images/demo-reference-2.jpg', 'Vali kéo', 19, 1, 0, 0, '2026-08-13 09:00:00'),
    (14, 'Vali kéo Aero 28 inch', 'Vali kéo Aero 28 inch. Thân cứng, tay kéo nhiều nấc, bốn bánh xoay và hai khoang có dây giữ hành lý.', 2290000, 'assets/images/demo-reference-3.jpg', 'Vali kéo', 26, 1, 0, 0, '2026-08-12 09:00:00'),
    (15, 'Vali kéo Mekong 20 inch', 'Vali kéo Mekong 20 inch. Thân cứng, tay kéo nhiều nấc, bốn bánh xoay và hai khoang có dây giữ hành lý.', 1390000, 'assets/images/demo-reference-1.jpg', 'Vali kéo', 0, 1, 1, 0, '2026-08-11 09:00:00'),
    (16, 'Vali kéo Urban 24 inch', 'Vali kéo Urban 24 inch. Thân cứng, tay kéo nhiều nấc, bốn bánh xoay và hai khoang có dây giữ hành lý.', 1890000, 'assets/images/demo-reference-2.jpg', 'Vali kéo', 40, 1, 0, 0, '2026-08-10 09:00:00'),
    (17, 'Vali vải Linen 20 inch', 'Vali vải Linen 20 inch. Vải dệt nhẹ, ngăn ngoài tiện lấy giấy tờ và khóa kéo mở rộng khoang chính.', 740000, 'assets/images/demo-reference-4.png', 'Vali vải', 47, 1, 0, 0, '2026-08-09 09:00:00'),
    (18, 'Vali vải Metro 24 inch', 'Vali vải Metro 24 inch. Vải dệt nhẹ, ngăn ngoài tiện lấy giấy tờ và khóa kéo mở rộng khoang chính.', 940000, 'assets/images/demo-reference-5.jpg', 'Vali vải', 13, 1, 0, 0, '2026-08-08 09:00:00'),
    (19, 'Vali vải Coral 26 inch', 'Vali vải Coral 26 inch. Vải dệt nhẹ, ngăn ngoài tiện lấy giấy tờ và khóa kéo mở rộng khoang chính.', 1150000, 'assets/images/demo-reference-4.png', 'Vali vải', 20, 1, 0, 0, '2026-08-07 09:00:00'),
    (20, 'Vali vải Vento 20 inch', 'Vali vải Vento 20 inch. Vải dệt nhẹ, ngăn ngoài tiện lấy giấy tờ và khóa kéo mở rộng khoang chính.', 860000, 'assets/images/demo-reference-5.jpg', 'Vali vải', 27, 1, 1, 0, '2026-08-06 09:00:00'),
    (21, 'Vali vải Coast 24 inch', 'Vali vải Coast 24 inch. Vải dệt nhẹ, ngăn ngoài tiện lấy giấy tờ và khóa kéo mở rộng khoang chính.', 1050000, 'assets/images/demo-reference-4.png', 'Vali vải', 34, 1, 0, 1, '2026-08-05 09:00:00'),
    (22, 'Vali vải Transit 26 inch', 'Vali vải Transit 26 inch. Vải dệt nhẹ, ngăn ngoài tiện lấy giấy tờ và khóa kéo mở rộng khoang chính.', 1380000, 'assets/images/demo-reference-5.jpg', 'Vali vải', 41, 1, 0, 0, '2026-08-04 09:00:00'),
    (23, 'Vali vải Sora 20 inch', 'Vali vải Sora 20 inch. Vải dệt nhẹ, ngăn ngoài tiện lấy giấy tờ và khóa kéo mở rộng khoang chính.', 880000, 'assets/images/demo-reference-4.png', 'Vali vải', 48, 1, 0, 0, '2026-08-03 09:00:00'),
    (24, 'Vali vải Vista 24 inch', 'Vali vải Vista 24 inch. Vải dệt nhẹ, ngăn ngoài tiện lấy giấy tờ và khóa kéo mở rộng khoang chính.', 1350000, 'assets/images/demo-reference-5.jpg', 'Vali vải', 14, 1, 0, 0, '2026-08-02 09:00:00'),
    (25, 'Balo Campus 18L', 'Balo Campus 18L. Quai đeo có đệm, lưng thoáng khí, túi bên đựng bình nước và ngăn phụ có khóa.', 350000, 'assets/images/demo-reference-6.jpg', 'Balo', 21, 1, 1, 0, '2026-08-26 09:00:00'),
    (26, 'Balo Đỉnh Mây 45L', 'Balo Đỉnh Mây 45L. Quai đeo có đệm, lưng thoáng khí, túi bên đựng bình nước và ngăn phụ có khóa.', 760000, 'assets/images/demo-reference-7.jpg', 'Balo', 28, 1, 0, 0, '2026-08-25 09:00:00'),
    (27, 'Balo Daily 22L', 'Balo Daily 22L. Quai đeo có đệm, lưng thoáng khí, túi bên đựng bình nước và ngăn phụ có khóa.', 420000, 'assets/images/demo-reference-6.jpg', 'Balo', 0, 1, 0, 0, '2026-08-24 09:00:00'),
    (28, 'Balo Highland 55L', 'Balo Highland 55L. Quai đeo có đệm, lưng thoáng khí, túi bên đựng bình nước và ngăn phụ có khóa.', 980000, 'assets/images/demo-reference-7.jpg', 'Balo', 42, 1, 0, 0, '2026-08-23 09:00:00'),
    (29, 'Balo Laptop 15 inch', 'Balo Laptop 15 inch. Quai đeo có đệm, lưng thoáng khí, túi bên đựng bình nước và ngăn phụ có khóa.', 540000, 'assets/images/demo-reference-6.jpg', 'Balo', 49, 1, 0, 0, '2026-08-22 09:00:00'),
    (30, 'Balo Forest 38L', 'Balo Forest 38L. Quai đeo có đệm, lưng thoáng khí, túi bên đựng bình nước và ngăn phụ có khóa.', 820000, 'assets/images/demo-reference-7.jpg', 'Balo', 15, 1, 1, 1, '2026-08-21 09:00:00'),
    (31, 'Balo City 16L', 'Balo City 16L. Quai đeo có đệm, lưng thoáng khí, túi bên đựng bình nước và ngăn phụ có khóa.', 290000, 'assets/images/demo-reference-6.jpg', 'Balo', 22, 1, 0, 0, '2026-08-20 09:00:00'),
    (32, 'Balo Summit 48L', 'Balo Summit 48L. Quai đeo có đệm, lưng thoáng khí, túi bên đựng bình nước và ngăn phụ có khóa.', 950000, 'assets/images/demo-reference-7.jpg', 'Balo', 29, 1, 0, 0, '2026-08-19 09:00:00'),
    (33, 'Túi du lịch Weekend 30L', 'Túi du lịch Weekend 30L. Hai quai xách, dây đeo điều chỉnh được và túi khóa kéo riêng cho đồ dùng nhỏ.', 280000, 'assets/images/demo-reference-8.jpg', 'Túi du lịch', 36, 1, 0, 0, '2026-08-18 09:00:00'),
    (34, 'Túi du lịch Sport 25L', 'Túi du lịch Sport 25L. Hai quai xách, dây đeo điều chỉnh được và túi khóa kéo riêng cho đồ dùng nhỏ.', 350000, 'assets/images/demo-reference-8.jpg', 'Túi du lịch', 0, 1, 0, 0, '2026-08-17 09:00:00'),
    (35, 'Túi du lịch Cabin 32L', 'Túi du lịch Cabin 32L. Hai quai xách, dây đeo điều chỉnh được và túi khóa kéo riêng cho đồ dùng nhỏ.', 390000, 'assets/images/demo-reference-8.jpg', 'Túi du lịch', 50, 1, 1, 0, '2026-08-16 09:00:00'),
    (36, 'Túi du lịch Canvas 40L', 'Túi du lịch Canvas 40L. Hai quai xách, dây đeo điều chỉnh được và túi khóa kéo riêng cho đồ dùng nhỏ.', 420000, 'assets/images/demo-reference-8.jpg', 'Túi du lịch', 16, 1, 0, 0, '2026-08-15 09:00:00'),
    (37, 'Túi du lịch Mini 18L', 'Túi du lịch Mini 18L. Hai quai xách, dây đeo điều chỉnh được và túi khóa kéo riêng cho đồ dùng nhỏ.', 230000, 'assets/images/demo-reference-8.jpg', 'Túi du lịch', 23, 1, 0, 0, '2026-08-14 09:00:00'),
    (38, 'Túi du lịch Saigon 35L', 'Túi du lịch Saigon 35L. Hai quai xách, dây đeo điều chỉnh được và túi khóa kéo riêng cho đồ dùng nhỏ.', 460000, 'assets/images/demo-reference-8.jpg', 'Túi du lịch', 30, 1, 0, 0, '2026-08-13 09:00:00'),
    (39, 'Túi du lịch Voyage 45L', 'Túi du lịch Voyage 45L. Hai quai xách, dây đeo điều chỉnh được và túi khóa kéo riêng cho đồ dùng nhỏ.', 520000, 'assets/images/demo-reference-8.jpg', 'Túi du lịch', 37, 1, 0, 1, '2026-08-12 09:00:00'),
    (40, 'Túi du lịch Hạ Long 28L', 'Túi du lịch Hạ Long 28L. Hai quai xách, dây đeo điều chỉnh được và túi khóa kéo riêng cho đồ dùng nhỏ.', 310000, 'assets/images/demo-reference-8.jpg', 'Túi du lịch', 44, 1, 1, 0, '2026-08-11 09:00:00');

-- Tồn kho ở trên là số lượng còn lại sau các giao dịch mẫu.

INSERT INTO orders (id, user_id, fullname, phone, address, total, status, created_at, payment_status, note) VALUES
    (1, 2, 'Nguyễn Minh Anh', '0900000001', '11 Cách Mạng Tháng Tám, TP. Hồ Chí Minh', 1370000, 'confirmed', '2026-09-01 09:13:00', 'success', 'Giao vào buổi chiều.'),
    (2, 3, 'Trần Khánh Linh', '0900000002', '12 Lê Lợi, Đà Nẵng', 3570000, 'delivered', '2026-09-02 10:26:00', 'success', ''),
    (3, 4, 'Lê Quốc Bảo', '0900000003', '13 Trần Phú, Nha Trang', 1380000, 'delivered', '2026-09-03 11:39:00', 'success', 'Nhận hàng tại lễ tân.'),
    (4, 5, 'Võ Hà My', '0900000004', '14 Kim Mã, Hà Nội', 7540000, 'cancelled', '2026-09-04 12:52:00', 'failed', 'thất bại'),
    (5, 6, 'Phạm Gia Huy', '0900000005', '15 Nguyễn Văn Cừ, Cần Thơ', 3210000, 'pending', '2026-09-05 13:05:00', 'success', 'Giao vào buổi chiều.'),
    (6, 7, 'Đặng Minh Châu', '0900000006', '16 Cách Mạng Tháng Tám, TP. Hồ Chí Minh', 8500000, 'confirmed', '2026-09-06 14:18:00', 'success', ''),
    (7, NULL, 'Trương Hoàng Nam', '0900000007', '17 Lê Lợi, Đà Nẵng', 2470000, 'delivered', '2026-09-07 15:31:00', 'success', 'Nhận hàng tại lễ tân.'),
    (8, 9, 'Hồ Ngọc Lan', '0900000008', '18 Trần Phú, Nha Trang', 18560000, 'delivered', '2026-09-08 16:44:00', 'success', 'Gọi trước khi giao hàng.'),
    (9, 10, 'Ngô Thanh Bình', '0900000009', '19 Kim Mã, Hà Nội', 1350000, 'cancelled', '2026-09-09 08:57:00', 'success', 'Giao vào buổi chiều.'),
    (10, 11, 'Lý Bích Ngọc', '0900000010', '20 Nguyễn Văn Cừ, Cần Thơ', 1230000, 'pending', '2026-09-10 09:10:00', 'success', ''),
    (11, 12, 'Đỗ Anh Khoa', '0900000011', '21 Cách Mạng Tháng Tám, TP. Hồ Chí Minh', 4000000, 'confirmed', '2026-09-11 10:23:00', 'success', 'Nhận hàng tại lễ tân.'),
    (12, 13, 'Huỳnh Mai Chi', '0900000012', '22 Lê Lợi, Đà Nẵng', 1800000, 'delivered', '2026-09-12 11:36:00', 'success', 'Gọi trước khi giao hàng.'),
    (13, 2, 'Nguyễn Minh Anh', '0900000001', '11 Cách Mạng Tháng Tám, TP. Hồ Chí Minh', 1540000, 'delivered', '2026-09-13 12:49:00', 'success', 'Giao vào buổi chiều.'),
    (14, NULL, 'Trần Khánh Linh', '0900000002', '12 Lê Lợi, Đà Nẵng', 4850000, 'cancelled', '2026-09-14 13:02:00', 'failed', 'thất bại'),
    (15, 4, 'Lê Quốc Bảo', '0900000003', '13 Trần Phú, Nha Trang', 1520000, 'pending', '2026-09-15 14:15:00', 'success', 'Nhận hàng tại lễ tân.'),
    (16, 5, 'Võ Hà My', '0900000004', '14 Kim Mã, Hà Nội', 730000, 'confirmed', '2026-09-16 15:28:00', 'success', 'Gọi trước khi giao hàng.'),
    (17, 6, 'Phạm Gia Huy', '0900000005', '15 Nguyễn Văn Cừ, Cần Thơ', 2760000, 'delivered', '2026-09-17 16:41:00', 'success', 'Giao vào buổi chiều.'),
    (18, 7, 'Đặng Minh Châu', '0900000006', '16 Cách Mạng Tháng Tám, TP. Hồ Chí Minh', 890000, 'delivered', '2026-09-18 08:54:00', 'success', ''),
    (19, 8, 'Trương Hoàng Nam', '0900000007', '17 Lê Lợi, Đà Nẵng', 3130000, 'cancelled', '2026-09-19 09:07:00', 'success', 'Nhận hàng tại lễ tân.'),
    (20, 9, 'Hồ Ngọc Lan', '0900000008', '18 Trần Phú, Nha Trang', 3340000, 'pending', '2026-09-20 10:20:00', 'success', 'Gọi trước khi giao hàng.'),
    (21, NULL, 'Ngô Thanh Bình', '0900000009', '19 Kim Mã, Hà Nội', 980000, 'confirmed', '2026-09-21 11:33:00', 'success', 'Giao vào buổi chiều.'),
    (22, 11, 'Lý Bích Ngọc', '0900000010', '20 Nguyễn Văn Cừ, Cần Thơ', 710000, 'delivered', '2026-09-22 12:46:00', 'success', ''),
    (23, 12, 'Đỗ Anh Khoa', '0900000011', '21 Cách Mạng Tháng Tám, TP. Hồ Chí Minh', 6850000, 'delivered', '2026-09-23 13:59:00', 'success', 'Nhận hàng tại lễ tân.'),
    (24, 13, 'Huỳnh Mai Chi', '0900000012', '22 Lê Lợi, Đà Nẵng', 990000, 'cancelled', '2026-09-24 14:12:00', 'failed', 'thất bại'),
    (25, 2, 'Nguyễn Minh Anh', '0900000001', '11 Cách Mạng Tháng Tám, TP. Hồ Chí Minh', 4320000, 'pending', '2026-09-25 15:25:00', 'success', 'Giao vào buổi chiều.'),
    (26, 3, 'Trần Khánh Linh', '0900000002', '12 Lê Lợi, Đà Nẵng', 2290000, 'confirmed', '2026-09-26 16:38:00', 'success', ''),
    (27, 4, 'Lê Quốc Bảo', '0900000003', '13 Trần Phú, Nha Trang', 820000, 'delivered', '2026-09-27 08:51:00', 'success', 'Nhận hàng tại lễ tân.'),
    (28, NULL, 'Võ Hà My', '0900000004', '14 Kim Mã, Hà Nội', 1820000, 'delivered', '2026-09-28 09:04:00', 'success', 'Gọi trước khi giao hàng.'),
    (29, 6, 'Phạm Gia Huy', '0900000005', '15 Nguyễn Văn Cừ, Cần Thơ', 2950000, 'cancelled', '2026-09-29 10:17:00', 'success', 'Giao vào buổi chiều.'),
    (30, 7, 'Đặng Minh Châu', '0900000006', '16 Cách Mạng Tháng Tám, TP. Hồ Chí Minh', 4380000, 'pending', '2026-09-30 11:30:00', 'success', '');

INSERT INTO order_details (order_id, product_id, quantity, price, product_name, product_category) VALUES
    (1, 8, 1, 320000, 'Túi Du Lịch Xách Tay', 'Túi du lịch'),
    (1, 21, 1, 1050000, 'Vali vải Coast 24 inch', 'Vali vải'),
    (2, 15, 1, 1390000, 'Vali kéo Mekong 20 inch', 'Vali kéo'),
    (2, 28, 1, 980000, 'Balo Highland 55L', 'Balo'),
    (2, 1, 1, 1200000, 'Vali Kéo Travel King 20 inch', 'Vali kéo'),
    (3, 22, 1, 1380000, 'Vali vải Transit 26 inch', 'Vali vải'),
    (4, 29, 1, 540000, 'Balo Laptop 15 inch', 'Balo'),
    (4, 2, 2, 3500000, 'Vali Kéo Samsonite 24 inch', 'Vali kéo'),
    (5, 36, 2, 420000, 'Túi du lịch Canvas 40L', 'Túi du lịch'),
    (5, 9, 1, 990000, 'Vali kéo Mây 20 inch', 'Vali kéo'),
    (5, 22, 1, 1380000, 'Vali vải Transit 26 inch', 'Vali vải'),
    (6, 3, 1, 8500000, 'Vali Kéo Rimowa 28 inch', 'Vali kéo'),
    (7, 10, 1, 1590000, 'Vali kéo Horizon 24 inch', 'Vali kéo'),
    (7, 23, 1, 880000, 'Vali vải Sora 20 inch', 'Vali vải'),
    (8, 17, 1, 740000, 'Vali vải Linen 20 inch', 'Vali vải'),
    (8, 30, 1, 820000, 'Balo Forest 38L', 'Balo'),
    (8, 3, 2, 8500000, 'Vali Kéo Rimowa 28 inch', 'Vali kéo'),
    (9, 24, 1, 1350000, 'Vali vải Vista 24 inch', 'Vali vải'),
    (10, 31, 2, 290000, 'Balo City 16L', 'Balo'),
    (10, 4, 1, 650000, 'Vali Vải Oxford 20 inch', 'Vali vải'),
    (11, 38, 1, 460000, 'Túi du lịch Saigon 35L', 'Túi du lịch'),
    (11, 11, 1, 2190000, 'Vali kéo City 28 inch', 'Vali kéo'),
    (11, 24, 1, 1350000, 'Vali vải Vista 24 inch', 'Vali vải'),
    (12, 5, 1, 1800000, 'Vali Vải Heys 24 inch', 'Vali vải'),
    (13, 12, 1, 1190000, 'Vali kéo Osaka 20 inch', 'Vali kéo'),
    (13, 25, 1, 350000, 'Balo Campus 18L', 'Balo'),
    (14, 19, 1, 1150000, 'Vali vải Coral 26 inch', 'Vali vải'),
    (14, 32, 2, 950000, 'Balo Summit 48L', 'Balo'),
    (14, 5, 1, 1800000, 'Vali Vải Heys 24 inch', 'Vali vải'),
    (15, 26, 2, 760000, 'Balo Đỉnh Mây 45L', 'Balo'),
    (16, 33, 1, 280000, 'Túi du lịch Weekend 30L', 'Túi du lịch'),
    (16, 6, 1, 450000, 'Balo Du Lịch 40L', 'Balo'),
    (17, 40, 1, 310000, 'Túi du lịch Hạ Long 28L', 'Túi du lịch'),
    (17, 13, 1, 1690000, 'Vali kéo Nord 24 inch', 'Vali kéo'),
    (17, 26, 1, 760000, 'Balo Đỉnh Mây 45L', 'Balo'),
    (18, 7, 1, 890000, 'Balo Leo Núi 50L', 'Balo'),
    (19, 14, 1, 2290000, 'Vali kéo Aero 28 inch', 'Vali kéo'),
    (19, 27, 2, 420000, 'Balo Daily 22L', 'Balo'),
    (20, 21, 2, 1050000, 'Vali vải Coast 24 inch', 'Vali vải'),
    (20, 34, 1, 350000, 'Túi du lịch Sport 25L', 'Túi du lịch'),
    (20, 7, 1, 890000, 'Balo Leo Núi 50L', 'Balo'),
    (21, 28, 1, 980000, 'Balo Highland 55L', 'Balo'),
    (22, 35, 1, 390000, 'Túi du lịch Cabin 32L', 'Túi du lịch'),
    (22, 8, 1, 320000, 'Túi Du Lịch Xách Tay', 'Túi du lịch'),
    (23, 2, 1, 3500000, 'Vali Kéo Samsonite 24 inch', 'Vali kéo'),
    (23, 15, 1, 1390000, 'Vali kéo Mekong 20 inch', 'Vali kéo'),
    (23, 28, 2, 980000, 'Balo Highland 55L', 'Balo'),
    (24, 9, 1, 990000, 'Vali kéo Mây 20 inch', 'Vali kéo'),
    (25, 16, 2, 1890000, 'Vali kéo Urban 24 inch', 'Vali kéo'),
    (25, 29, 1, 540000, 'Balo Laptop 15 inch', 'Balo'),
    (26, 23, 1, 880000, 'Vali vải Sora 20 inch', 'Vali vải'),
    (26, 36, 1, 420000, 'Túi du lịch Canvas 40L', 'Túi du lịch'),
    (26, 9, 1, 990000, 'Vali kéo Mây 20 inch', 'Vali kéo'),
    (27, 30, 1, 820000, 'Balo Forest 38L', 'Balo'),
    (28, 37, 1, 230000, 'Túi du lịch Mini 18L', 'Túi du lịch'),
    (28, 10, 1, 1590000, 'Vali kéo Horizon 24 inch', 'Vali kéo'),
    (29, 4, 1, 650000, 'Vali Vải Oxford 20 inch', 'Vali vải'),
    (29, 17, 2, 740000, 'Vali vải Linen 20 inch', 'Vali vải'),
    (29, 30, 1, 820000, 'Balo Forest 38L', 'Balo'),
    (30, 11, 2, 2190000, 'Vali kéo City 28 inch', 'Vali kéo');

INSERT INTO banners (eyebrow,title,body,image,button_text,button_url) VALUES ('HÀNH TRÌNH MỚI, HÀNH TRANG MỚI','Đi xa hơn.
Mang theo ít lo hơn.','Tìm chiếc vali dành cho những chuyến đi của bạn.','assets/images/hero-travel.webp','Khám phá bộ sưu tập','/catalog');

INSERT INTO content_pages (slug,title,body,sort_order) VALUES ('about','Về ValiStore','Hành trang cho mỗi chuyến đi

ValiStore mang đến một danh mục vali, balo và túi du lịch để bạn chọn hành trang phù hợp, từ chuyến công tác ngắn ngày đến hành trình khám phá dài hơn.

Bạn có thể xem kích thước, mô tả và số lượng còn hàng trước khi đặt. Đội ngũ cửa hàng tiếp nhận đơn và liên hệ xác nhận thông tin giao hàng.

Mua sắm theo cách của bạn

Tìm sản phẩm, thêm vào giỏ và gửi đơn trực tiếp trên website. Tạo tài khoản để quản lý thông tin và xem lại lịch sử mua hàng.',0);

INSERT INTO content_pages (slug,title,body,sort_order) VALUES ('shipping','Chính sách giao hàng','Phạm vi giao hàng

Cửa hàng tiếp nhận đơn trong nước. Khu vực giao, phí vận chuyển và thời gian dự kiến sẽ được xác nhận khi cửa hàng liên hệ với bạn. Tổng tiền trên website là giá sản phẩm, chưa bao gồm phí vận chuyển.

Xác nhận và thanh toán

Sau khi đặt, đơn ở trạng thái chờ xử lý. Nhân viên xác nhận sản phẩm, địa chỉ và chi phí trước khi giao. Website chỉ mô phỏng thanh toán, không thu tiền thật. Kết quả mặc định thành công; ghi đúng “thất bại” hoặc “that bai” trong ghi chú để thử thất bại.

Kiểm tra khi nhận

Vui lòng đối chiếu sản phẩm, số lượng và tình trạng bao bì. Nếu có sai lệch, hãy liên hệ cửa hàng để được hướng dẫn.',1);

INSERT INTO content_pages (slug,title,body,sort_order) VALUES ('returns','Đổi trả & bảo hành','Điều kiện tiếp nhận

Nếu sản phẩm giao sai, thiếu hoặc có lỗi, vui lòng liên hệ cửa hàng kèm mã đơn và hình ảnh tình trạng sản phẩm để được kiểm tra.

Quy trình đổi trả

Cửa hàng xác nhận yêu cầu, hướng dẫn gửi lại sản phẩm và thống nhất phương án xử lý. Thời hạn, phí gửi và tình trạng hàng được tiếp nhận cần được xác nhận với nhân viên trước khi gửi.

Bảo hành

Điều kiện bảo hành phụ thuộc sản phẩm và nhà cung cấp. Vui lòng hỏi cửa hàng về điều kiện cụ thể trước khi mua.',2);

INSERT INTO content_pages (slug,title,body,sort_order) VALUES ('privacy','Chính sách bảo mật','Thông tin được thu thập

Website lưu thông tin tài khoản, thông tin liên hệ và giao hàng bạn cung cấp, cùng lịch sử đơn hàng.

Mục đích sử dụng

Thông tin được dùng để vận hành tài khoản, xác nhận đơn, giao hàng và phản hồi yêu cầu hỗ trợ. Đăng ký nhận tin lưu địa chỉ email bạn tự nguyện cung cấp.

Quản lý thông tin

Bạn có thể cập nhật hồ sơ ở mục Tài khoản. Để yêu cầu kiểm tra hoặc xóa thông tin, hãy gửi yêu cầu qua trang Liên hệ.

Cookie phiên

Website dùng cookie phiên để duy trì đăng nhập và giỏ hàng.',3);

INSERT INTO content_pages (slug,title,body,sort_order) VALUES ('terms','Điều khoản mua hàng','Thông tin sản phẩm

Vui lòng đọc mô tả và kiểm tra thông tin trước khi đặt. Hình minh họa được ghi nhãn; hình ảnh thực tế sẽ được cập nhật theo từng sản phẩm.

Đặt hàng

Gửi đơn là yêu cầu mua hàng. Cửa hàng kiểm tra tồn kho, liên hệ xác nhận giá, phí vận chuyển và thời gian giao trước khi thực hiện.

Tài khoản

Bạn chịu trách nhiệm giữ kín mật khẩu và cung cấp thông tin liên hệ chính xác.',4);

INSERT INTO faqs(question,answer,sort_order) VALUES ('Chọn vali 20, 24 hay 28 inch như thế nào?','Vali 20 inch phù hợp chuyến đi ngắn; 24–28 inch phù hợp hành lý nhiều hơn. Quy định xách tay tùy hãng bay, hãy kiểm tra kích thước và trọng lượng trước chuyến đi.',0);

INSERT INTO faqs(question,answer,sort_order) VALUES ('Tôi có cần tài khoản để đặt hàng không?','Bạn cần đăng nhập để thêm sản phẩm vào giỏ và đặt hàng. Nếu chưa có tài khoản, hãy đăng ký trước.',1);

INSERT INTO faqs(question,answer,sort_order) VALUES ('Tôi thanh toán bằng cách nào?','Website dùng thanh toán giả lập, không thu tiền thật. Để trống ghi chú để đơn thành công; ghi đúng “thất bại” hoặc “that bai” để thử đơn thất bại.',2);

INSERT INTO faqs(question,answer,sort_order) VALUES ('Tôi có thể đổi thông tin sau khi đặt không?','Hãy gửi yêu cầu qua trang Liên hệ kèm mã đơn để cửa hàng kiểm tra trước khi giao.',3);

INSERT INTO faqs(question,answer,sort_order) VALUES ('Làm sao theo dõi đơn hàng?','Đăng nhập và mở Đơn hàng của tôi để xem chi tiết và trạng thái từng đơn.',4);

INSERT INTO banners (eyebrow, title, body, image, button_text, button_url, sort_order) VALUES
    ('BALO DU LỊCH', 'Sẵn sàng lên đường', 'Từ dạo phố đến cắm trại, chọn dung tích phù hợp với hành trình.', 'assets/images/demo-reference-6.jpg', 'Xem balo', '/catalog?category=Balo', 1),
    ('HÀNH LÝ GỌN NHẸ', 'Chuyến đi cuối tuần', 'Túi xách tay với ngăn phụ tiện dụng.', 'assets/images/demo-reference-8.jpg', 'Xem túi du lịch', '/catalog?category=T%C3%BAi%20du%20l%E1%BB%8Bch', 2);

INSERT INTO contact_messages (fullname, email, subject, message, is_read) VALUES
    ('Nguyễn Minh Anh', 'user1@example.com', 'Kích thước cabin', 'Mẫu nào phù hợp với chuyến công tác hai ngày?', 0),
    ('Trần Khánh Linh', 'user2@example.com', 'Thay bánh xe', 'Cửa hàng có dịch vụ thay bánh xe vali không?', 1),
    ('Lê Quốc Bảo', 'user3@example.com', 'Giao hàng', 'Có thể giao hàng vào thứ Bảy không?', 0),
    ('Võ Hà My', 'user4@example.com', 'Bảo hành', 'Cần giữ lại giấy tờ gì khi mua hàng?', 1),
    ('Phạm Gia Huy', 'user5@example.com', 'Balo laptop', 'Có mẫu nào đựng vừa máy 16 inch không?', 0),
    ('Đặng Minh Châu', 'user6@example.com', 'Đổi màu', 'Có thể đổi màu trước khi đơn được gửi đi không?', 1),
    ('Trương Hoàng Nam', 'user7@example.com', 'Kích thước cabin', 'Mẫu nào phù hợp với chuyến công tác hai ngày?', 0),
    ('Hồ Ngọc Lan', 'user8@example.com', 'Thay bánh xe', 'Cửa hàng có dịch vụ thay bánh xe vali không?', 1),
    ('Ngô Thanh Bình', 'user9@example.com', 'Giao hàng', 'Có thể giao hàng vào thứ Bảy không?', 0),
    ('Lý Bích Ngọc', 'user10@example.com', 'Bảo hành', 'Cần giữ lại giấy tờ gì khi mua hàng?', 1),
    ('Đỗ Anh Khoa', 'user11@example.com', 'Balo laptop', 'Có mẫu nào đựng vừa máy 16 inch không?', 0),
    ('Huỳnh Mai Chi', 'user12@example.com', 'Đổi màu', 'Có thể đổi màu trước khi đơn được gửi đi không?', 1);

INSERT INTO subscribers (email) VALUES
    ('user1@example.com'),
    ('user2@example.com'),
    ('user3@example.com'),
    ('user4@example.com'),
    ('user5@example.com'),
    ('user6@example.com'),
    ('user7@example.com'),
    ('user8@example.com'),
    ('user9@example.com'),
    ('user10@example.com'),
    ('user11@example.com'),
    ('user12@example.com');

COMMIT;
