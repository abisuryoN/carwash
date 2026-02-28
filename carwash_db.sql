-- ============================================================
-- CARWASH DATABASE - Cuci Motor & Mobil
-- ============================================================

CREATE DATABASE IF NOT EXISTS `carwash_db` CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `carwash_db`;

-- ============================================================
-- USERS TABLE (admin, kasir, customer)
-- ============================================================
DROP TABLE IF EXISTS `payments`;
DROP TABLE IF EXISTS `bookings`;
DROP TABLE IF EXISTS `packages`;
DROP TABLE IF EXISTS `users`;

CREATE TABLE `users` (
    `id` VARCHAR(36) NOT NULL,
    `name` VARCHAR(100) NOT NULL,
    `email` VARCHAR(100) NOT NULL UNIQUE,
    `phone` VARCHAR(20) DEFAULT NULL,
    `password` VARCHAR(255) NOT NULL,
    `role` ENUM('admin','kasir','customer') NOT NULL DEFAULT 'customer',
    `is_active` TINYINT(1) NOT NULL DEFAULT 1,
    `last_login` DATETIME DEFAULT NULL,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    `deleted_at` DATETIME DEFAULT NULL,
    PRIMARY KEY (`id`),
    INDEX `idx_email` (`email`),
    INDEX `idx_role` (`role`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- PACKAGES TABLE (paket layanan)
-- ============================================================
CREATE TABLE `packages` (
    `id` INT AUTO_INCREMENT,
    `vehicle_type` ENUM('motor','mobil') NOT NULL,
    `name` VARCHAR(100) NOT NULL,
    `price` DECIMAL(10,0) NOT NULL DEFAULT 0,
    `description` TEXT DEFAULT NULL,
    `photo` VARCHAR(255) DEFAULT NULL,
    `is_active` TINYINT(1) NOT NULL DEFAULT 1,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    `deleted_at` DATETIME DEFAULT NULL,
    PRIMARY KEY (`id`),
    INDEX `idx_vehicle` (`vehicle_type`),
    INDEX `idx_active` (`is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- BOOKINGS TABLE
-- ============================================================
CREATE TABLE `bookings` (
    `id` INT AUTO_INCREMENT,
    `booking_code` VARCHAR(20) NOT NULL UNIQUE,
    `customer_id` VARCHAR(36) DEFAULT NULL,
    `customer_name` VARCHAR(100) NOT NULL,
    `customer_phone` VARCHAR(20) NOT NULL,
    `plate_number` VARCHAR(15) NOT NULL,
    `vehicle_type` ENUM('motor','mobil') NOT NULL,
    `package_id` INT NOT NULL,
    `booking_date` DATE NOT NULL,
    `booking_time` TIME NOT NULL,
    `status` ENUM('menunggu','diproses','selesai','dibatalkan') NOT NULL DEFAULT 'menunggu',
    `payment_method` ENUM('cash','transfer') NOT NULL DEFAULT 'cash',
    `total_price` DECIMAL(10,0) NOT NULL DEFAULT 0,
    `notes` TEXT DEFAULT NULL,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    INDEX `idx_code` (`booking_code`),
    INDEX `idx_customer` (`customer_id`),
    INDEX `idx_date` (`booking_date`),
    INDEX `idx_status` (`status`),
    FOREIGN KEY (`customer_id`) REFERENCES `users`(`id`) ON DELETE SET NULL,
    FOREIGN KEY (`package_id`) REFERENCES `packages`(`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- PAYMENTS TABLE
-- ============================================================
CREATE TABLE `payments` (
    `id` INT AUTO_INCREMENT,
    `booking_id` INT NOT NULL,
    `amount` DECIMAL(10,0) NOT NULL DEFAULT 0,
    `payment_method` ENUM('cash','transfer') NOT NULL DEFAULT 'cash',
    `status` ENUM('pending','confirmed','cancelled') NOT NULL DEFAULT 'pending',
    `confirmed_by` VARCHAR(36) DEFAULT NULL,
    `confirmed_at` DATETIME DEFAULT NULL,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    INDEX `idx_booking` (`booking_id`),
    INDEX `idx_status` (`status`),
    FOREIGN KEY (`booking_id`) REFERENCES `bookings`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`confirmed_by`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- SEED DATA
-- ============================================================

-- Admin default (password: admin123)
INSERT INTO `users` (`id`, `name`, `email`, `phone`, `password`, `role`) VALUES
('a1b2c3d4-e5f6-7890-abcd-ef1234567890', 'Administrator', 'admin@carwash.com', '081234567890', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'),
('b2c3d4e5-f6a7-8901-bcde-f12345678901', 'Kasir Utama', 'kasir@carwash.com', '081234567891', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'kasir');

-- Paket Cuci Mobil
INSERT INTO `packages` (`vehicle_type`, `name`, `price`, `description`) VALUES
('mobil', 'Cuci Reguler', 35000, 'Cuci luar dengan steam tekanan tinggi, shampoo premium, bilas bersih, dan lap kering.'),
('mobil', 'Cuci + Vacuum', 50000, 'Paket reguler plus vacuum interior menyeluruh, pembersihan dashboard dan kaca dalam.'),
('mobil', 'Cuci + Wax', 75000, 'Paket reguler plus wax coating untuk perlindungan cat dan kilap ekstra tahan lama.'),
('mobil', 'Detailing Interior', 150000, 'Full interior detailing: vacuum mendalam, cuci jok, dashboard polish, pembersih kaca, pewangi premium.');

-- Paket Cuci Motor
INSERT INTO `packages` (`vehicle_type`, `name`, `price`, `description`) VALUES
('motor', 'Cuci Reguler', 15000, 'Cuci bersih dengan steam tekanan tinggi, shampoo khusus motor, bilas dan keringkan.'),
('motor', 'Cuci + Semir Ban', 25000, 'Paket reguler plus semir ban hitam mengkilap dan poles body ringan.'),
('motor', 'Detailing Motor', 50000, 'Full detailing: cuci mendalam, poles body, semir ban, pembersih velg, coating ringan.');
