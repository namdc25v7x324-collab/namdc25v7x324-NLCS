-- Chỉ đọc dữ liệu.
USE vali_store_ct271;

SELECT 'users' AS ten_bang, COUNT(*) AS so_dong FROM users
UNION ALL SELECT 'categories', COUNT(*) FROM categories
UNION ALL SELECT 'products', COUNT(*) FROM products
UNION ALL SELECT 'orders', COUNT(*) FROM orders
UNION ALL SELECT 'order_details', COUNT(*) FROM order_details
UNION ALL SELECT 'banners', COUNT(*) FROM banners
UNION ALL SELECT 'faqs', COUNT(*) FROM faqs
UNION ALL SELECT 'content_pages', COUNT(*) FROM content_pages
UNION ALL SELECT 'contact_messages', COUNT(*) FROM contact_messages
UNION ALL SELECT 'subscribers', COUNT(*) FROM subscribers
UNION ALL SELECT 'settings', COUNT(*) FROM settings;

-- Nếu tất cả đơn đều có chi tiết và tổng đúng thì kết quả rỗng.
SELECT o.id, o.total, SUM(d.price * d.quantity) AS tong_chi_tiet
FROM orders o LEFT JOIN order_details d ON d.order_id = o.id
GROUP BY o.id, o.total
HAVING COUNT(d.id) = 0 OR o.total <> SUM(d.price * d.quantity);

SELECT status, payment_status, COUNT(*) AS so_don, SUM(total) AS tong_tien
FROM orders GROUP BY status, payment_status;

SELECT SUM(total) AS doanh_thu_da_giao FROM orders WHERE status='delivered';

-- Doanh thu theo danh mục lưu tại thời điểm mua, chỉ tính các đơn đã giao.
SELECT COALESCE(NULLIF(TRIM(d.product_category), ''), 'Chưa phân nhóm') AS danh_muc,
       SUM(d.quantity) AS so_chiec, SUM(d.price * d.quantity) AS doanh_thu
FROM order_details d JOIN orders o ON o.id=d.order_id
WHERE o.status='delivered'
GROUP BY COALESCE(NULLIF(TRIM(d.product_category), ''), 'Chưa phân nhóm')
ORDER BY doanh_thu DESC, danh_muc;
