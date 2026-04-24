-- Создание базы данных
CREATE DATABASE IF NOT EXISTS tech_store;
USE tech_store;

-- Таблица товаров
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    stock INT NOT NULL DEFAULT 0,
    image_url VARCHAR(500) DEFAULT 'https://via.placeholder.com/200x200?text=No+Image'
);

-- Вставка товаров (5-10 штук)
INSERT INTO products (name, price, stock, image_url) VALUES
('Ноутбук Apple MacBook Air 13"', 89900.00, 15, 'https://via.placeholder.com/200x200?text=MacBook+Air'),
('Смартфон Samsung Galaxy S23', 64990.00, 8, 'https://via.placeholder.com/200x200?text=Samsung+S23'),
('Наушники Sony WH-1000XM5', 29990.00, 12, 'https://via.placeholder.com/200x200?text=Sony+Headphones'),
('Планшет iPad Air 10.9"', 58900.00, 5, 'https://via.placeholder.com/200x200?text=iPad+Air'),
('Игровая мышь Logitech G502', 5490.00, 20, 'https://via.placeholder.com/200x200?text=Logitech+Mouse'),
('Клавиатура механическая Keychron K2', 8990.00, 7, 'https://via.placeholder.com/200x200?text=Keychron+K2'),
('Монитор Dell 27" 4K', 34990.00, 4, 'https://via.placeholder.com/200x200?text=Dell+Monitor'),
('Смарт-часы Apple Watch Series 9', 41990.00, 6, 'https://via.placeholder.com/200x200?text=Apple+Watch'),
('Внешний SSD 1TB Samsung', 11990.00, 10, 'https://via.placeholder.com/200x200?text=Samsung+SSD'),
('Роутер TP-Link Wi-Fi 6', 4990.00, 3, 'https://via.placeholder.com/200x200?text=TP-Link+Router');

-- ДЛЯ АДМИНИСТРАТОРА (PhpMyAdmin):
-- ============================================
-- Комментарий: Чтобы изменить остатки товаров на складе, выполните следующие UPDATE запросы в PhpMyAdmin:
--
-- Пример 1: Уменьшить остаток ноутбука до 2 штук
-- UPDATE products SET stock = 2 WHERE id = 1;
--
-- Пример 2: Увеличить остаток наушников до 25 штук
-- UPDATE products SET stock = 25 WHERE id = 3;
--
-- Пример 3: Установить остаток планшета в 0 (нет в наличии)
-- UPDATE products SET stock = 0 WHERE id = 4;
--
-- Вы можете изменить остатки любых товаров, используя их ID (1-10)
-- После обновления просто обновите страницу каталога — новые остатки отобразятся автоматически
-- ============================================