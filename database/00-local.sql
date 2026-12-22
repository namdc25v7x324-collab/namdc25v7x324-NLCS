-- Chạy một lần bằng tài khoản quản trị trên MySQL Server của máy demo.
-- Nếu schema đã có dữ liệu, giữ nguyên và bỏ qua bước cài đặt.
CREATE DATABASE vali_store_ct271
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- Laravel kết nối qua TCP trên chính máy này, không dùng tài khoản root.
CREATE USER IF NOT EXISTS 'valistore_ct271'@'127.0.0.1' IDENTIFIED BY 'ValiDemo@2026';
GRANT SELECT, INSERT, UPDATE, DELETE ON `vali\_store\_ct271`.*
    TO 'valistore_ct271'@'127.0.0.1';

USE vali_store_ct271;
