-- Database schema for the educational Product API.

DROP TABLE IF EXISTS products;

CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO products (name) VALUES
('Producto 1'),
('Producto 2'),
('Producto 3'),
('Producto 4'),
('Producto 5'),
('Producto 6'),
('Producto 7'),
('Producto 8'),
('Producto 9'),
('Producto 10');


