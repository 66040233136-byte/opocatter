<?php
// admin/api.php - Backend API สำหรับระบบจัดการหลังบ้าน (Admin Dashboard)
header('Content-Type: application/json; charset=utf-8');
define('IS_API_CALL', true);
session_start();

$connPath = dirname(__DIR__) . '/conn.php';
if (file_exists($connPath)) {
    require_once $connPath;
} else {
    echo json_encode(['success' => false, 'message' => 'ไม่พบไฟล์ conn.php สำหรับเชื่อมต่อฐานข้อมูล MySQL']);
    exit;
}

// ตรวจสอบความพร้อมของฐานข้อมูลและสร้างตาราง orders / products เพิ่มเติมถ้ายังไม่มี
$createOrdersTable = "CREATE TABLE IF NOT EXISTS `opo_orders` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `order_code` VARCHAR(50) UNIQUE NOT NULL,
    `customer_name` VARCHAR(150) NOT NULL,
    `customer_phone` VARCHAR(50) NOT NULL,
    `customer_address` TEXT NOT NULL,
    `payment_method` VARCHAR(50) DEFAULT 'cod',
    `total_amount` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    `status` VARCHAR(50) DEFAULT 'pending',
    `items_json` LONGTEXT NULL,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";
$conn->query($createOrdersTable);

// ตรวจสอบตารางสินค้า opo_products
$checkProductsTable = "CREATE TABLE IF NOT EXISTS `opo_products` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(255) NOT NULL,
    `category` VARCHAR(50) NOT NULL DEFAULT 'push',
    `category_name` VARCHAR(100) NOT NULL DEFAULT 'เครื่องตัดหญ้าแบบเข็น',
    `color_name` VARCHAR(100) NULL,
    `color_hex` VARCHAR(20) DEFAULT '#10b981',
    `price` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    `original_price` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    `badge` VARCHAR(50) NULL,
    `badge_color` VARCHAR(20) DEFAULT '#10b981',
    `image` VARCHAR(255) NOT NULL,
    `filter_class` VARCHAR(50) NULL,
    `power` VARCHAR(100) NULL,
    `deck_width` VARCHAR(100) NULL,
    `description` TEXT NULL,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";
$conn->query($checkProductsTable);

// รับ Input ข้อมูล
$action = $_GET['action'] ?? ($_POST['action'] ?? '');
$rawInput = file_get_contents('php://input');
$jsonData = json_decode($rawInput, true);
if (is_array($jsonData)) {
    if (isset($jsonData['action'])) $action = $jsonData['action'];
    $_POST = array_merge($_POST, $jsonData);
}

// ตรวจสอบสิทธิ์ Admin (ถ้ายังไม่ได้ล็อกอิน ให้ตรวจสอบกรณี login ก่อน)
function checkAdminAuth() {
    if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
        echo json_encode(['success' => false, 'message' => 'กรุณาเข้าสู่ระบบผู้ดูแลระบบ (Admin) ก่อนดำเนินการ']);
        exit;
    }
}

// ==================== 1. ADMIN LOGIN ====================
if ($action === 'login') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if (empty($username) || empty($password)) {
        echo json_encode(['success' => false, 'message' => 'กรุณากรอกชื่อผู้ใช้และรหัสผ่าน']);
        exit;
    }

    // ตรวจสอบรหัสผ่านเริ่มต้นของระบบ admin หรือค้นหาจากตาราง users
    $isAdmin = false;
    $adminData = null;

    // ตรวจสอบ Default Master Account (admin / admin1234 หรือ admin / 123456)
    if (($username === 'admin' && ($password === 'admin1234' || $password === '123456' || $password === 'admin')) ||
        ($username === 'opo_admin' && $password === 'opo2026')) {
        $isAdmin = true;
        $adminData = [
            'id' => 1,
            'name' => 'ผู้ดูแลระบบสูงสุด (Super Admin)',
            'username' => 'admin',
            'role' => 'admin',
            'email' => 'admin@opo.com'
        ];
    } else {
        // ค้นหาจากฐานข้อมูล users ที่มี role = 'admin'
        $stmt = $conn->prepare("SELECT id, user_id, name, email, password, role FROM users WHERE (email = ? OR user_id = ? OR name = ?) AND role = 'admin' LIMIT 1");
        $stmt->bind_param("sss", $username, $username, $username);
        $stmt->execute();
        $res = $stmt->get_result();
        if ($row = $res->fetch_assoc()) {
            if (password_verify($password, $row['password']) || $password === $row['password']) {
                $isAdmin = true;
                $adminData = [
                    'id' => $row['id'],
                    'name' => $row['name'],
                    'username' => $row['email'],
                    'role' => 'admin',
                    'email' => $row['email']
                ];
            }
        }
        $stmt->close();
    }

    if ($isAdmin) {
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_user'] = $adminData;
        echo json_encode([
            'success' => true,
            'message' => 'เข้าสู่ระบบผู้ดูแลระบบสำเร็จ',
            'admin' => $adminData
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'ชื่อผู้ใช้หรือรหัสผ่านผู้ดูแลระบบไม่ถูกต้อง (บัญชีเริ่มต้น: admin / admin1234)'
        ]);
    }
    exit;
}

// ==================== 2. ADMIN LOGOUT ====================
if ($action === 'logout') {
    unset($_SESSION['admin_logged_in']);
    unset($_SESSION['admin_user']);
    echo json_encode(['success' => true, 'message' => 'ออกจากระบบเรียบร้อยแล้ว']);
    exit;
}

// ==================== 3. CHECK ADMIN STATUS ====================
if ($action === 'check_auth' || $action === 'me') {
    if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
        echo json_encode([
            'success' => true,
            'isLoggedIn' => true,
            'admin' => $_SESSION['admin_user'] ?? ['name' => 'Admin', 'role' => 'admin']
        ]);
    } else {
        echo json_encode([
            'success' => true,
            'isLoggedIn' => false
        ]);
    }
    exit;
}

// สำหรับคำสั่งด้านล่าง ต้องเข้าสู่ระบบ Admin ก่อน
checkAdminAuth();

// ==================== 4. STATS (สถิติภาพรวม Dashboard) ====================
if ($action === 'stats') {
    // จำนวนสินค้าทั้งหมด
    $prodRes = $conn->query("SELECT COUNT(*) AS total_products FROM `opo_products`");
    $prodCount = $prodRes ? (int)$prodRes->fetch_assoc()['total_products'] : 0;

    // จำนวนผู้ใช้งาน
    $userRes = $conn->query("SELECT COUNT(*) AS total_users FROM `users`");
    $userCount = $userRes ? (int)$userRes->fetch_assoc()['total_users'] : 0;

    // จำนวนคำสั่งซื้อ และยอดขาย
    $orderRes = $conn->query("SELECT COUNT(*) AS total_orders, IFNULL(SUM(total_amount), 0) AS total_revenue FROM `opo_orders`");
    $orderData = $orderRes ? $orderRes->fetch_assoc() : ['total_orders' => 0, 'total_revenue' => 0];

    // คำสั่งซื้อที่รอดำเนินการ
    $pendingRes = $conn->query("SELECT COUNT(*) AS pending_orders FROM `opo_orders` WHERE `status` = 'pending'");
    $pendingCount = $pendingRes ? (int)$pendingRes->fetch_assoc()['pending_orders'] : 0;

    // จำนวนสมาชิกจดหมายข่าว (Newsletter Subscribers) จาก JSON
    $subCount = 0;
    $subFile = dirname(__DIR__) . '/subscribers.json';
    if (file_exists($subFile)) {
        $subs = json_decode(file_get_contents($subFile), true);
        if (is_array($subs)) $subCount = count($subs);
    }

    echo json_encode([
        'success' => true,
        'stats' => [
            'products' => $prodCount,
            'users' => $userCount,
            'orders' => (int)$orderData['total_orders'],
            'revenue' => (float)$orderData['total_revenue'],
            'pendingOrders' => $pendingCount,
            'subscribers' => $subCount
        ]
    ]);
    exit;
}

// ==================== 5. PRODUCTS CRUD ====================
if ($action === 'products_list') {
    $res = $conn->query("SELECT * FROM `opo_products` ORDER BY `id` DESC");
    $products = [];
    if ($res) {
        while ($row = $res->fetch_assoc()) {
            $products[] = [
                'id' => (int)$row['id'],
                'name' => $row['name'],
                'category' => $row['category'],
                'categoryName' => $row['category_name'],
                'colorName' => $row['color_name'],
                'colorHex' => $row['color_hex'],
                'price' => (float)$row['price'],
                'originalPrice' => (float)$row['original_price'],
                'badge' => $row['badge'],
                'badgeColor' => $row['badge_color'],
                'image' => $row['image'],
                'filterClass' => $row['filter_class'],
                'power' => $row['power'],
                'deckWidth' => $row['deck_width'],
                'description' => $row['description'],
                'createdAt' => $row['created_at'] ?? ''
            ];
        }
    }
    echo json_encode(['success' => true, 'products' => $products]);
    exit;
}

if ($action === 'product_save') {
    $id = (int)($_POST['id'] ?? 0);
    $name = trim($_POST['name'] ?? '');
    $category = trim($_POST['category'] ?? 'push');
    $categoryName = trim($_POST['categoryName'] ?? 'เครื่องตัดหญ้า');
    $colorName = trim($_POST['colorName'] ?? 'สีมาตรฐาน');
    $colorHex = trim($_POST['colorHex'] ?? '#10b981');
    $price = (float)($_POST['price'] ?? 0);
    $originalPrice = (float)($_POST['originalPrice'] ?? ($price * 1.2));
    $badge = trim($_POST['badge'] ?? '');
    $badgeColor = trim($_POST['badgeColor'] ?? '#10b981');
    $image = trim($_POST['image'] ?? 'images/opo_lawn_mower_1_1788367996528.jpg');
    $filterClass = trim($_POST['filterClass'] ?? 'prod-color-green');
    $power = trim($_POST['power'] ?? '');
    $deckWidth = trim($_POST['deckWidth'] ?? '');
    $description = trim($_POST['description'] ?? '');

    if (empty($name) || $price <= 0) {
        echo json_encode(['success' => false, 'message' => 'กรุณากรอกชื่อสินค้าและราคาให้ถูกต้อง']);
        exit;
    }

    if ($id > 0) {
        // UPDATE
        $stmt = $conn->prepare("UPDATE `opo_products` SET 
            `name` = ?, `category` = ?, `category_name` = ?, `color_name` = ?, `color_hex` = ?, 
            `price` = ?, `original_price` = ?, `badge` = ?, `badge_color` = ?, `image` = ?, 
            `filter_class` = ?, `power` = ?, `deck_width` = ?, `description` = ? 
            WHERE `id` = ?");
        $stmt->bind_param("sssssddsssssssi", 
            $name, $category, $categoryName, $colorName, $colorHex, 
            $price, $originalPrice, $badge, $badgeColor, $image, 
            $filterClass, $power, $deckWidth, $description, $id
        );
        $ok = $stmt->execute();
        $stmt->close();
        echo json_encode([
            'success' => $ok, 
            'message' => $ok ? 'บันทึกการแก้ไขสินค้าสำเร็จ' : 'เกิดข้อผิดพลาด: ' . $conn->error
        ]);
    } else {
        // INSERT
        $stmt = $conn->prepare("INSERT INTO `opo_products` 
            (`name`, `category`, `category_name`, `color_name`, `color_hex`, `price`, `original_price`, `badge`, `badge_color`, `image`, `filter_class`, `power`, `deck_width`, `description`) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssssddsssssss", 
            $name, $category, $categoryName, $colorName, $colorHex, 
            $price, $originalPrice, $badge, $badgeColor, $image, 
            $filterClass, $power, $deckWidth, $description
        );
        $ok = $stmt->execute();
        $newId = $stmt->insert_id;
        $stmt->close();
        echo json_encode([
            'success' => $ok, 
            'message' => $ok ? 'เพิ่มสินค้าใหม่ลงระบบสำเร็จ' : 'เกิดข้อผิดพลาด: ' . $conn->error,
            'id' => $newId
        ]);
    }
    exit;
}

if ($action === 'product_delete') {
    $id = (int)($_POST['id'] ?? 0);
    if ($id <= 0) {
        echo json_encode(['success' => false, 'message' => 'ไม่พบรหัสสินค้าที่ต้องการลบ']);
        exit;
    }
    $stmt = $conn->prepare("DELETE FROM `opo_products` WHERE `id` = ?");
    $stmt->bind_param("i", $id);
    $ok = $stmt->execute();
    $stmt->close();
    echo json_encode([
        'success' => $ok,
        'message' => $ok ? 'ลบรายการสินค้าเรียบร้อยแล้ว' : 'เกิดข้อผิดพลาด: ' . $conn->error
    ]);
    exit;
}

// ==================== 6. USERS MANAGEMENT ====================
if ($action === 'users_list') {
    $res = $conn->query("SELECT id, user_id, name, email, phone, role, created_at FROM `users` ORDER BY `id` DESC");
    $users = [];
    if ($res) {
        while ($row = $res->fetch_assoc()) {
            $users[] = [
                'id' => (int)$row['id'],
                'user_id' => $row['user_id'],
                'name' => $row['name'],
                'email' => $row['email'],
                'phone' => $row['phone'],
                'role' => $row['role'] ?? 'user',
                'createdAt' => $row['created_at']
            ];
        }
    }
    echo json_encode(['success' => true, 'users' => $users]);
    exit;
}

if ($action === 'user_update_role') {
    $id = (int)($_POST['id'] ?? 0);
    $role = trim($_POST['role'] ?? 'user');
    if ($id <= 0 || !in_array($role, ['user', 'admin'])) {
        echo json_encode(['success' => false, 'message' => 'ข้อมูลไม่ถูกต้อง']);
        exit;
    }
    $stmt = $conn->prepare("UPDATE `users` SET `role` = ? WHERE `id` = ?");
    $stmt->bind_param("si", $role, $id);
    $ok = $stmt->execute();
    $stmt->close();
    echo json_encode([
        'success' => $ok,
        'message' => $ok ? 'อัปเดตสิทธิ์ผู้ใช้งานสำเร็จ' : 'เกิดข้อผิดพลาด: ' . $conn->error
    ]);
    exit;
}

if ($action === 'user_delete') {
    $id = (int)($_POST['id'] ?? 0);
    if ($id <= 0) {
        echo json_encode(['success' => false, 'message' => 'ไม่พบผู้ใช้']);
        exit;
    }
    $stmt = $conn->prepare("DELETE FROM `users` WHERE `id` = ?");
    $stmt->bind_param("i", $id);
    $ok = $stmt->execute();
    $stmt->close();
    echo json_encode([
        'success' => $ok,
        'message' => $ok ? 'ลบบัญชีผู้ใช้งานเรียบร้อย' : 'เกิดข้อผิดพลาด: ' . $conn->error
    ]);
    exit;
}

// ==================== 7. ORDERS MANAGEMENT ====================
if ($action === 'orders_list') {
    $res = $conn->query("SELECT * FROM `opo_orders` ORDER BY `id` DESC");
    $orders = [];
    if ($res) {
        while ($row = $res->fetch_assoc()) {
            $orders[] = [
                'id' => (int)$row['id'],
                'orderCode' => $row['order_code'],
                'customerName' => $row['customer_name'],
                'customerPhone' => $row['customer_phone'],
                'customerAddress' => $row['customer_address'],
                'paymentMethod' => $row['payment_method'],
                'paymentLabel' => $row['payment_label'] ?? $row['payment_method'],
                'totalAmount' => (float)$row['total_amount'],
                'status' => $row['status'],
                'statusLabel' => $row['status_label'] ?? $row['status'],
                'courier' => $row['courier'] ?? 'Flash Express',
                'trackingNumber' => $row['tracking_number'] ?? '',
                'currentLocation' => $row['current_location'] ?? 'ศูนย์กระจายสินค้า OPO Hub (กรุงเทพฯ)',
                'items' => json_decode($row['items_json'] ?? '[]', true),
                'createdAt' => $row['created_at']
            ];
        }
    }
    echo json_encode(['success' => true, 'orders' => $orders]);
    exit;
}

if ($action === 'order_update_status') {
    $id = (int)($_POST['id'] ?? 0);
    $status = trim($_POST['status'] ?? 'pending');
    $courier = trim($_POST['courier'] ?? '');
    $trackingNumber = trim($_POST['trackingNumber'] ?? '');
    $currentLocation = trim($_POST['currentLocation'] ?? '');

    if ($id <= 0) {
        echo json_encode(['success' => false, 'message' => 'ไม่พบคำสั่งซื้อ']);
        exit;
    }

    $statusLabels = [
        'pending' => 'ได้รับคำสั่งซื้อแล้ว (รอดำเนินการ)',
        'packing' => 'กำลังเตรียมพัสดุ & แพ็คสินค้า',
        'shipped' => 'บริษัทขนส่งเข้ารับพัสดุแล้ว',
        'out_for_delivery' => 'พนักงานกำลังนำส่งพัสดุถึงคุณ',
        'completed' => 'จัดส่งพัสดุสำเร็จเรียบร้อย',
        'cancelled' => 'ยกเลิกคำสั่งซื้อ'
    ];
    $statusLabel = $statusLabels[$status] ?? 'กำลังจัดส่ง';

    if (!empty($courier) || !empty($trackingNumber) || !empty($currentLocation)) {
        $stmt = $conn->prepare("UPDATE `opo_orders` SET `status` = ?, `status_label` = ?, `courier` = IF(? != '', ?, `courier`), `tracking_number` = IF(? != '', ?, `tracking_number`), `current_location` = IF(? != '', ?, `current_location`) WHERE `id` = ?");
        $stmt->bind_param("sssssssi", $status, $statusLabel, $courier, $courier, $trackingNumber, $trackingNumber, $currentLocation, $currentLocation, $id);
    } else {
        $stmt = $conn->prepare("UPDATE `opo_orders` SET `status` = ?, `status_label` = ? WHERE `id` = ?");
        $stmt->bind_param("ssi", $status, $statusLabel, $id);
    }

    $ok = $stmt->execute();
    $stmt->close();
    echo json_encode([
        'success' => $ok,
        'message' => $ok ? 'อัปเดตสถานะและข้อมูลจัดส่งคำสั่งซื้อเรียบร้อยแล้ว' : 'เกิดข้อผิดพลาด: ' . $conn->error
    ]);
    exit;
}

// ==================== 8. SEED DATABASE ACTION (ปุ่มกดรีเซ็ตหรือใส่ข้อมูลสินค้าเริ่มต้น) ====================
if ($action === 'seed_default_products') {
    $seedScript = dirname(__DIR__) . '/seed_products.php';
    if (file_exists($seedScript)) {
        ob_start();
        include $seedScript;
        ob_end_clean();
        echo json_encode(['success' => true, 'message' => 'รีเซ็ตและสร้างสินค้ามาตรฐาน 6 รายการเรียบร้อยแล้ว!']);
    } else {
        echo json_encode(['success' => false, 'message' => 'ไม่พบไฟล์ seed_products.php']);
    }
    exit;
}

echo json_encode(['success' => false, 'message' => 'ไม่พบคำสั่ง API ที่ระบุ']);
