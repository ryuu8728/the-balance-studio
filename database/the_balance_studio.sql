CREATE DATABASE IF NOT EXISTS the_balance_studio
CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE the_balance_studio;

CREATE TABLE IF NOT EXISTS booking_slots (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    booking_date DATE NOT NULL,
    booking_time TIME NOT NULL,
    room_name VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_room_slot (booking_date, booking_time, room_name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS bookings (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    booking_code VARCHAR(40) NOT NULL UNIQUE,
    customer_name VARCHAR(120) NOT NULL,
    customer_email VARCHAR(190) NOT NULL,
    class_id VARCHAR(30) NOT NULL,
    class_name VARCHAR(100) NOT NULL,
    room_name VARCHAR(100) NOT NULL,
    booking_date DATE NOT NULL,
    booking_time TIME NOT NULL,
    instructor VARCHAR(100) NOT NULL,
    price INT UNSIGNED NOT NULL,
    status VARCHAR(30) NOT NULL DEFAULT 'Terkonfirmasi',
    slot_id BIGINT UNSIGNED NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_customer_email (customer_email),
    INDEX idx_booking_slot (slot_id),
    INDEX idx_instructor_schedule (booking_date, booking_time, instructor, status),
    CONSTRAINT fk_booking_slot FOREIGN KEY (slot_id) REFERENCES booking_slots(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
