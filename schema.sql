CREATE DATABASE IF NOT EXISTS euxcos_lipstick_shop
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;
USE euxcos_lipstick_shop;

CREATE TABLE IF NOT EXISTS users (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    username VARCHAR(50) NOT NULL,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    password VARCHAR(255) NOT NULL,
    address VARCHAR(255) NULL,
    age TINYINT UNSIGNED NOT NULL,
    phone VARCHAR(30) NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_users_username (username),
    UNIQUE KEY uq_users_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS products (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    product_name VARCHAR(120) NOT NULL,
    shade VARCHAR(80) NOT NULL,
    finish ENUM('Matte', 'Satin', 'Gloss', 'Cream') NOT NULL,
    price DECIMAL(8,2) NOT NULL,
    stock INT UNSIGNED NOT NULL DEFAULT 0,
    description VARCHAR(2000) NULL,
    added_by INT UNSIGNED NULL,
    last_updated_by INT UNSIGNED NULL,
    deleted_by INT UNSIGNED NULL,
    deleted_at TIMESTAMP NULL DEFAULT NULL,
    date_added TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    last_updated TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_products_name_shade (product_name, shade),
    KEY idx_products_deleted_at (deleted_at),
    CONSTRAINT fk_products_added_by FOREIGN KEY (added_by) REFERENCES users (id),
    CONSTRAINT fk_products_updated_by FOREIGN KEY (last_updated_by) REFERENCES users (id),
    CONSTRAINT fk_products_deleted_by FOREIGN KEY (deleted_by) REFERENCES users (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS orders (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    product_id INT UNSIGNED NOT NULL,
    customer_name VARCHAR(120) NOT NULL,
    customer_email VARCHAR(100) NOT NULL,
    quantity INT UNSIGNED NOT NULL,
    order_date DATE NOT NULL,
    status ENUM('Pending', 'Paid', 'Fulfilled', 'Cancelled') NOT NULL DEFAULT 'Pending',
    added_by INT UNSIGNED NULL,
    last_updated_by INT UNSIGNED NULL,
    deleted_by INT UNSIGNED NULL,
    deleted_at TIMESTAMP NULL DEFAULT NULL,
    date_added TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    last_updated TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_orders_product_id (product_id),
    KEY idx_orders_deleted_at (deleted_at),
    CONSTRAINT fk_orders_product FOREIGN KEY (product_id) REFERENCES products (id),
    CONSTRAINT fk_orders_added_by FOREIGN KEY (added_by) REFERENCES users (id),
    CONSTRAINT fk_orders_updated_by FOREIGN KEY (last_updated_by) REFERENCES users (id),
    CONSTRAINT fk_orders_deleted_by FOREIGN KEY (deleted_by) REFERENCES users (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
