-- Chạy một lần trên bản ValiStore đang có 10 bảng. Không nạp lại dữ liệu mẫu.
USE vali_store_ct271;
SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS categories (
  id int NOT NULL AUTO_INCREMENT,
  name varchar(100) NOT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_categories_name (name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO categories (name)
SELECT DISTINCT TRIM(category) FROM products
WHERE TRIM(category) <> '' AND NOT EXISTS (
    SELECT 1 FROM categories WHERE categories.name = TRIM(products.category)
) ORDER BY TRIM(category);

-- Giữ sản phẩm cũ chưa có danh mục. Lần chỉnh sửa kế tiếp yêu cầu chọn danh mục.
UPDATE products SET category = NULL WHERE id > 0 AND TRIM(category) = '';
UPDATE products p JOIN categories c ON c.name = TRIM(p.category)
SET p.category = c.name WHERE p.id > 0;

ALTER TABLE products ADD CONSTRAINT fk_products_category
FOREIGN KEY (category) REFERENCES categories (name)
ON UPDATE CASCADE ON DELETE RESTRICT;
