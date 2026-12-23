<?php
$host = '127.0.0.1';
$user = 'root';
$password = '';
$database = 'opo_grass_cutter';

mysqli_report(MYSQLI_REPORT_OFF);

// 1. ตรวจสอบการเชื่อมต่อกับ MySQL Server
$adminConn = @new mysqli($host, $user, $password);
if (!$adminConn || $adminConn->connect_error) {
    if (defined('IS_API_CALL')) {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['success' => false, 'message' => 'ไม่สามารถเชื่อมต่อ MySQL Server ได้ (127.0.0.1)']);
        exit;
    }
    die('Database connection failed: MySQL server is not reachable at 127.0.0.1.');
}

// 2. สร้าง Database หากยังไม่มี
$adminConn->query("CREATE DATABASE IF NOT EXISTS `{$database}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
$adminConn->close();

// 3. เชื่อมต่อไปยัง Database
$conn = @new mysqli($host, $user, $password, $database);
if (!$conn || $conn->connect_error) {
    if (defined('IS_API_CALL')) {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['success' => false, 'message' => 'เชื่อมต่อฐานข้อมูล ' . $database . ' ไม่สำเร็จ']);
        exit;
    }
    die('Database connection failed. Please ensure the database exists and MySQL is running.');
}

$conn->set_charset('utf8mb4');

// 4. สร้างตาราง users อัตโนมัติหากยังไม่มี
$createUsersTable = "CREATE TABLE IF NOT EXISTS `users` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `user_id` VARCHAR(50) UNIQUE,
    `name` VARCHAR(150) NOT NULL,
    `email` VARCHAR(150) UNIQUE NOT NULL,
    `phone` VARCHAR(50) NULL,
    `password` VARCHAR(255) NOT NULL,
    `role` VARCHAR(20) NOT NULL DEFAULT 'user',
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";

$conn->query($createUsersTable);

// ตรวจสอบและเพิ่มคอลัมน์ role หากตารางมีอยู่แล้วแต่ยังไม่มีฟิลด์ role
$checkRoleCol = $conn->query("SHOW COLUMNS FROM `users` LIKE 'role'");
if ($checkRoleCol && $checkRoleCol->num_rows === 0) {
    $conn->query("ALTER TABLE `users` ADD COLUMN `role` VARCHAR(20) NOT NULL DEFAULT 'user' AFTER `password`");
}