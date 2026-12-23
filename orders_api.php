<?php
// orders_api.php - ระบบจัดการคำสั่งซื้อและติดตามสถานะการจัดส่งพัสดุ (Order & Live Shipping Tracking API)
if (session_status() === PHP_SESSION_NONE && !headers_sent()) {
    @session_start();
}

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if (isset($_SERVER['REQUEST_METHOD']) && $_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

define('IS_API_CALL', true);

$connPath = __DIR__ . '/conn.php';
if (file_exists($connPath)) {
    require_once $connPath;
} else {
    echo json_encode(['success' => false, 'message' => 'ไม่พบไฟล์ conn.php สำหรับเชื่อมต่อฐานข้อมูล']);
    exit;
}

// -------------------------------------------------------------
// 1. ตรวจสอบและสร้าง/อัปเกรดตาราง `opo_orders` อัตโนมัติ (Auto-Migration)
// -------------------------------------------------------------
function setupOrdersTable($conn) {
    $createSql = "CREATE TABLE IF NOT EXISTS `opo_orders` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `order_code` VARCHAR(50) UNIQUE NOT NULL,
        `user_id` VARCHAR(50) NULL,
        `user_email` VARCHAR(150) NULL,
        `customer_name` VARCHAR(150) NOT NULL,
        `customer_phone` VARCHAR(50) NOT NULL,
        `customer_address` TEXT NOT NULL,
        `payment_method` VARCHAR(50) DEFAULT 'cod',
        `payment_label` VARCHAR(100) NULL,
        `total_amount` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
        `total_items` INT NOT NULL DEFAULT 1,
        `status` VARCHAR(50) DEFAULT 'packing',
        `status_label` VARCHAR(100) DEFAULT 'กำลังเตรียมจัดส่ง',
        `status_badge` VARCHAR(50) DEFAULT 'shipping',
        `courier` VARCHAR(100) DEFAULT 'Flash Express',
        `tracking_number` VARCHAR(100) NULL,
        `current_location` VARCHAR(255) DEFAULT 'ศูนย์กระจายสินค้า OPO Hub (กรุงเทพฯ)',
        `estimated_delivery` VARCHAR(100) NULL,
        `rider_name` VARCHAR(100) NULL,
        `rider_phone` VARCHAR(50) NULL,
        `tracking_history` LONGTEXT NULL,
        `items_json` LONGTEXT NULL,
        `note` TEXT NULL,
        `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
        `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";
    $conn->query($createSql);

    // ตรวจสอบคอลัมน์เพิ่มเติมเผื่อตารางเดิมมีอยู่แล้ว
    $requiredColumns = [
        'user_id' => "VARCHAR(50) NULL AFTER `order_code`",
        'user_email' => "VARCHAR(150) NULL AFTER `user_id`",
        'payment_label' => "VARCHAR(100) NULL AFTER `payment_method`",
        'total_items' => "INT NOT NULL DEFAULT 1 AFTER `total_amount`",
        'status_label' => "VARCHAR(100) DEFAULT 'กำลังเตรียมจัดส่ง' AFTER `status`",
        'status_badge' => "VARCHAR(50) DEFAULT 'shipping' AFTER `status_label`",
        'courier' => "VARCHAR(100) DEFAULT 'Flash Express' AFTER `status_badge`",
        'tracking_number' => "VARCHAR(100) NULL AFTER `courier`",
        'current_location' => "VARCHAR(255) DEFAULT 'ศูนย์กระจายสินค้า OPO Hub (กรุงเทพฯ)' AFTER `tracking_number`",
        'estimated_delivery' => "VARCHAR(100) NULL AFTER `current_location`",
        'rider_name' => "VARCHAR(100) NULL AFTER `estimated_delivery`",
        'rider_phone' => "VARCHAR(50) NULL AFTER `rider_name`",
        'tracking_history' => "LONGTEXT NULL AFTER `rider_phone`",
        'note' => "TEXT NULL AFTER `items_json`",
        'updated_at' => "DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP AFTER `created_at`"
    ];

    foreach ($requiredColumns as $column => $def) {
        $check = $conn->query("SHOW COLUMNS FROM `opo_orders` LIKE '{$column}'");
        if ($check && $check->num_rows === 0) {
            $conn->query("ALTER TABLE `opo_orders` ADD COLUMN `{$column}` {$def}");
        }
    }
}

setupOrdersTable($conn);

// -------------------------------------------------------------
// 2. ฟังก์ชันคำนวณและสร้างไทม์ไลน์ติดตามสถานะพัสดุ (Shipping Stepper & Timeline)
// -------------------------------------------------------------
function buildTrackingDetails($order) {
    $createdAt = !empty($order['created_at']) ? strtotime($order['created_at']) : time();
    $status = strtolower($order['status'] ?? 'packing');
    
    // แปลงสถานะเก่าหรือภาษาไทยให้เป็น Standard Key
    if ($status === 'pending' || $status === 'รอดำเนินการ') {
        $statusKey = 'pending';
    } elseif ($status === 'packing' || $status === 'กำลังจัดเตรียม' || $status === 'เตรียมพัสดุ') {
        $statusKey = 'packing';
    } elseif ($status === 'shipped' || $status === 'processing' || $status === 'จัดส่งแล้ว (กำลังนำส่ง)' || $status === 'กำลังจัดส่ง') {
        $statusKey = 'shipped';
    } elseif ($status === 'out_for_delivery' || $status === 'กำลังนำส่ง' || $status === 'กำลังนำจ่าย') {
        $statusKey = 'out_for_delivery';
    } elseif ($status === 'completed' || $status === 'จัดส่งแล้ว' || $status === 'จัดส่งสำเร็จ') {
        $statusKey = 'completed';
    } elseif ($status === 'cancelled' || $status === 'ยกเลิก') {
        $statusKey = 'cancelled';
    } else {
        $statusKey = 'shipped';
    }

    // กำหนดระดับความคืบหน้า (1 - 5)
    $stepLevels = [
        'pending' => 1,
        'packing' => 2,
        'shipped' => 3,
        'out_for_delivery' => 4,
        'completed' => 5,
        'cancelled' => 0
    ];
    $currentStep = $stepLevels[$statusKey] ?? 2;

    $courier = !empty($order['courier']) ? $order['courier'] : 'Flash Express';
    $trackingNo = !empty($order['tracking_number']) ? $order['tracking_number'] : ('TH' . substr(preg_replace('/[^0-9]/', '', $order['order_code']), 0, 8) . 'FL');
    $currentLocation = !empty($order['current_location']) ? $order['current_location'] : 'ศูนย์คัดแยกพัสดุ OPO Hub (กรุงเทพฯ)';
    $riderName = !empty($order['rider_name']) ? $order['rider_name'] : 'คุณสมศักดิ์ ขยันส่ง';
    $riderPhone = !empty($order['rider_phone']) ? $order['rider_phone'] : '089-123-4567';

    // คำนวณวันและเวลาของแต่ละสเต็ป
    $t1 = $createdAt;
    $t2 = $createdAt + (3600 * 2);      // +2 ชั่วโมง: เตรียมของ
    $t3 = $createdAt + (3600 * 7);      // +7 ชั่วโมง: ขนส่งรับ
    $t4 = $createdAt + (3600 * 20);     // +20 ชั่วโมง: กำลังนำส่ง
    $t5 = $createdAt + (3600 * 24);     // +24 ชั่วโมง: สำเร็จ

    $formatTime = function($timestamp) {
        return date('d/m/Y H:i น.', $timestamp);
    };

    // กำหนด 5 ขั้นตอนหลักของการจัดส่ง
    $steps = [
        [
            'step' => 1,
            'key' => 'pending',
            'title' => 'สั่งซื้อสินค้าสำเร็จ',
            'subtitle' => 'ระบบได้รับคำสั่งซื้อและยืนยันข้อมูลเรียบร้อยแล้ว',
            'location' => 'ระบบคำสั่งซื้อ OPO Online',
            'icon' => 'fa-solid fa-file-invoice-dollar',
            'time' => $formatTime($t1),
            'status' => ($currentStep >= 1) ? 'done' : 'pending'
        ],
        [
            'step' => 2,
            'key' => 'packing',
            'title' => 'กำลังเตรียมพัสดุ & แพ็คสินค้า',
            'subtitle' => 'ร้านค้าตรวจสอบความเรียบร้อยของเครื่องตัดหญ้าและบรรจุลงกล่อง',
            'location' => 'คลังสินค้าหลัก OPO Express Hub',
            'icon' => 'fa-solid fa-box-open',
            'time' => ($currentStep >= 2) ? $formatTime($t2) : 'รอดำเนินการ',
            'status' => ($currentStep > 2) ? 'done' : (($currentStep === 2) ? 'active' : 'pending')
        ],
        [
            'step' => 3,
            'key' => 'shipped',
            'title' => 'บริษัทขนส่งเข้ารับพัสดุแล้ว',
            'subtitle' => 'ส่งมอบพัสดุให้ ' . $courier . ' แล้ว อยู่ระหว่างเดินทางไปยังศูนย์คัดแยก',
            'location' => 'ศูนย์กระจายสินค้าภาคกลาง (บางนา - วังน้อย)',
            'icon' => 'fa-solid fa-truck-moving',
            'time' => ($currentStep >= 3) ? $formatTime($t3) : 'รอดำเนินการ',
            'status' => ($currentStep > 3) ? 'done' : (($currentStep === 3) ? 'active' : 'pending')
        ],
        [
            'step' => 4,
            'key' => 'out_for_delivery',
            'title' => 'พนักงานกำลังนำส่งพัสดุ (Out for Delivery)',
            'subtitle' => 'พัสดุถึงสาขาปลายทางแล้ว พนักงานนำส่งกำลังเดินทางนำส่งให้คุณ กรุณารอรับสายโทรศัพท์',
            'location' => 'สาขาปลายทางในพื้นที่ของคุณ',
            'icon' => 'fa-solid fa-motorcycle',
            'time' => ($currentStep >= 4) ? $formatTime($t4) : 'รอดำเนินการ',
            'status' => ($currentStep > 4) ? 'done' : (($currentStep === 4) ? 'active' : 'pending')
        ],
        [
            'step' => 5,
            'key' => 'completed',
            'title' => 'จัดส่งพัสดุสำเร็จเรียบร้อย',
            'subtitle' => 'ลูกค้าได้รับสินค้าเรียบร้อยแล้ว ขอขอบคุณที่เลือกใช้บริการ OPO',
            'location' => $order['customer_address'] ?? 'ที่อยู่จัดส่งปลายทาง',
            'icon' => 'fa-solid fa-circle-check',
            'time' => ($currentStep >= 5) ? $formatTime($t5) : 'คาดว่าจะได้รับภายใน 1-2 วัน',
            'status' => ($currentStep >= 5) ? 'done' : 'pending'
        ]
    ];

    // คำนวณเปอร์เซ็นต์แถบ Progress Bar
    $percentMap = [1 => 15, 2 => 38, 3 => 65, 4 => 88, 5 => 100];
    $progressPercent = $stepLevels[$statusKey] ? ($percentMap[$currentStep] ?? 50) : 0;

    // ข้อความสถานะปัจจุบันภาษาไทย
    $statusLabelMap = [
        'pending' => 'ได้รับคำสั่งซื้อแล้ว (รอดำเนินการ)',
        'packing' => 'กำลังเตรียมพัสดุและแพ็คสินค้า',
        'shipped' => 'อยู่ระหว่างการจัดส่ง (' . $courier . ')',
        'out_for_delivery' => 'พนักงานกำลังนำจ่ายพัสดุถึงคุณ',
        'completed' => 'จัดส่งสินค้าสำเร็จเรียบร้อยแล้ว',
        'cancelled' => 'คำสั่งซื้อถูกยกเลิก'
    ];
    $currentStatusLabel = $statusLabelMap[$statusKey] ?? 'กำลังจัดส่ง';

    // วันที่คาดว่าจะได้รับสินค้า
    $estTimestamp = $createdAt + (3600 * 24 * 2);
    $estimatedDelivery = date('d M Y', $estTimestamp);

    return [
        'orderCode' => $order['order_code'],
        'statusKey' => $statusKey,
        'currentStep' => $currentStep,
        'totalSteps' => 5,
        'progressPercent' => $progressPercent,
        'statusLabel' => $currentStatusLabel,
        'statusBadge' => ($statusKey === 'completed') ? 'completed' : (($statusKey === 'cancelled') ? 'cancelled' : 'shipping'),
        'courier' => $courier,
        'trackingNumber' => $trackingNo,
        'currentLocation' => $currentLocation,
        'estimatedDelivery' => (!empty($order['estimated_delivery'])) ? $order['estimated_delivery'] : $estimatedDelivery,
        'rider' => [
            'name' => $riderName,
            'phone' => $riderPhone
        ],
        'steps' => $steps,
        'isDelivered' => ($statusKey === 'completed'),
        'isCancelled' => ($statusKey === 'cancelled')
    ];
}

// -------------------------------------------------------------
// 3. จัดการคำสั่ง API (Action Handlers)
// -------------------------------------------------------------
$action = $_GET['action'] ?? ($_POST['action'] ?? 'track');

// รับ input แบบ JSON
$rawInput = file_get_contents('php://input');
$jsonData = json_decode($rawInput, true);
if (is_array($jsonData)) {
    if (isset($jsonData['action'])) $action = $jsonData['action'];
    $_POST = array_merge($_POST, $jsonData);
}

// ==================== 1. TRACK: ค้นหาและติดตามพัสดุ (Live Shipping Tracking) ====================
if ($action === 'track') {
    $query = trim($_GET['query'] ?? ($_POST['query'] ?? ''));

    if (empty($query)) {
        echo json_encode([
            'success' => false,
            'message' => 'กรุณาระบุเลขที่คำสั่งซื้อ (เช่น OPO123456) หรือเลขพัสดุ หรือเบอร์โทรศัพท์'
        ]);
        exit;
    }

    // ล้างอักขระพิเศษสำหรับค้นหา
    $cleanQuery = str_replace(['#', ' '], '', $query);

    $stmt = $conn->prepare("SELECT * FROM `opo_orders` WHERE `order_code` = ? OR `tracking_number` = ? OR `customer_phone` = ? ORDER BY `id` DESC LIMIT 1");
    $stmt->bind_param("sss", $cleanQuery, $cleanQuery, $cleanQuery);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        $tracking = buildTrackingDetails($row);
        $items = json_decode($row['items_json'] ?? '[]', true);

        echo json_encode([
            'success' => true,
            'order' => [
                'id' => (int)$row['id'],
                'orderCode' => $row['order_code'],
                'customerName' => $row['customer_name'],
                'customerPhone' => $row['customer_phone'],
                'customerAddress' => $row['customer_address'],
                'paymentMethod' => $row['payment_method'],
                'paymentLabel' => $row['payment_label'] ?: $row['payment_method'],
                'totalAmount' => (float)$row['total_amount'],
                'totalItems' => (int)$row['total_items'],
                'status' => $row['status'],
                'items' => $items,
                'note' => $row['note'] ?? '',
                'createdAt' => $row['created_at'],
                'tracking' => $tracking
            ]
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => "ไม่พบข้อมูลคำสั่งซื้อหรือพัสดุสำหรับ '{$query}' กรุณาตรวจสอบเลขคำสั่งซื้อหรือเบอร์โทรอีกครั้ง"
        ]);
    }
    $stmt->close();
    exit;
}

// ==================== 2. CREATE: สั่งซื้อสินค้าและบันทึกลงฐานข้อมูล ====================
if ($action === 'create') {
    $name = trim($_POST['name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $paymentMethod = trim($_POST['paymentMethod'] ?? 'cod');
    $paymentLabel = trim($_POST['paymentLabel'] ?? 'เก็บเงินปลายทาง (COD)');
    $total = (float)($_POST['totalPrice'] ?? ($_POST['total'] ?? 0));
    $totalItems = (int)($_POST['totalItems'] ?? 1);
    $userId = trim($_POST['userId'] ?? 'guest');
    $userEmail = trim($_POST['userEmail'] ?? '');
    $note = trim($_POST['note'] ?? '');
    $items = $_POST['items'] ?? [];
    $orderCode = trim($_POST['orderCode'] ?? '');

    if (empty($name) || empty($phone) || empty($address)) {
        echo json_encode(['success' => false, 'message' => 'กรุณากรอกชื่อ เบอร์โทรศัพท์ และที่อยู่จัดส่งให้ครบถ้วน']);
        exit;
    }

    if (empty($orderCode)) {
        $orderCode = 'OPO' . rand(100000, 999999);
    }

    // สร้างเลขพัสดุและบริษัทขนส่งอัตโนมัติ
    $courier = 'Flash Express (OPO Direct)';
    $trackingNumber = 'TH' . rand(100000000, 999999999) . 'FL';
    $currentLocation = 'ศูนย์กระจายสินค้า OPO Hub (กรุงเทพฯ)';
    $status = 'packing'; // เริ่มต้นที่กำลังแพ็คสินค้า
    $statusLabel = 'กำลังจัดเตรียมพัสดุและแพ็คสินค้า';
    $statusBadge = 'shipping';
    $itemsJson = is_string($items) ? $items : json_encode($items, JSON_UNESCAPED_UNICODE);

    $stmt = $conn->prepare("INSERT INTO `opo_orders` 
        (`order_code`, `user_id`, `user_email`, `customer_name`, `customer_phone`, `customer_address`, `payment_method`, `payment_label`, `total_amount`, `total_items`, `status`, `status_label`, `status_badge`, `courier`, `tracking_number`, `current_location`, `items_json`, `note`) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    
    $stmt->bind_param("ssssssssdissssssss", 
        $orderCode, $userId, $userEmail, $name, $phone, $address, $paymentMethod, $paymentLabel, 
        $total, $totalItems, $status, $statusLabel, $statusBadge, $courier, $trackingNumber, 
        $currentLocation, $itemsJson, $note
    );

    $ok = $stmt->execute();
    $insertId = $stmt->insert_id;
    $stmt->close();

    if ($ok) {
        $orderData = [
            'id' => $insertId,
            'order_code' => $orderCode,
            'user_id' => $userId,
            'user_email' => $userEmail,
            'customer_name' => $name,
            'customer_phone' => $phone,
            'customer_address' => $address,
            'payment_method' => $paymentMethod,
            'payment_label' => $paymentLabel,
            'total_amount' => $total,
            'total_items' => $totalItems,
            'status' => $status,
            'status_label' => $statusLabel,
            'courier' => $courier,
            'tracking_number' => $trackingNumber,
            'current_location' => $currentLocation,
            'items_json' => $itemsJson,
            'created_at' => date('Y-m-d H:i:s')
        ];
        $tracking = buildTrackingDetails($orderData);

        echo json_encode([
            'success' => true,
            'message' => 'บันทึกคำสั่งซื้อและออกเลขติดตามพัสดุสำเร็จ',
            'orderId' => $orderCode,
            'trackingNumber' => $trackingNumber,
            'courier' => $courier,
            'order' => $orderData,
            'tracking' => $tracking
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'บันทึกคำสั่งซื้อไม่สำเร็จ: ' . $conn->error
        ]);
    }
    exit;
}

// ==================== 3. USER_ORDERS: ดึงประวัติคำสั่งซื้อของสมาชิก ====================
if ($action === 'user_orders') {
    $userId = trim($_GET['userId'] ?? ($_POST['userId'] ?? ''));
    $userEmail = trim($_GET['userEmail'] ?? ($_POST['userEmail'] ?? ''));

    if (empty($userId) && empty($userEmail)) {
        if (isset($_SESSION['user']['id'])) $userId = $_SESSION['user']['id'];
        if (isset($_SESSION['user']['email'])) $userEmail = $_SESSION['user']['email'];
    }

    if (empty($userId) && empty($userEmail)) {
        echo json_encode(['success' => true, 'orders' => []]);
        exit;
    }

    $stmt = $conn->prepare("SELECT * FROM `opo_orders` WHERE (`user_id` = ? AND `user_id` != '' AND `user_id` != 'guest') OR (`user_email` = ? AND `user_email` != '') ORDER BY `id` DESC");
    $stmt->bind_param("ss", $userId, $userEmail);
    $stmt->execute();
    $result = $stmt->get_result();
    $orders = [];

    while ($row = $result->fetch_assoc()) {
        $tracking = buildTrackingDetails($row);
        $orders[] = [
            'id' => $row['order_code'],
            'dbId' => (int)$row['id'],
            'userId' => $row['user_id'],
            'userEmail' => $row['user_email'],
            'name' => $row['customer_name'],
            'phone' => $row['customer_phone'],
            'address' => $row['customer_address'],
            'paymentMethod' => $row['payment_method'],
            'paymentLabel' => $row['payment_label'] ?: $row['payment_method'],
            'totalPrice' => (float)$row['total_amount'],
            'totalItems' => (int)$row['total_items'],
            'status' => $tracking['statusLabel'],
            'statusKey' => $tracking['statusKey'],
            'statusBadge' => $tracking['statusBadge'],
            'courier' => $tracking['courier'],
            'trackingNumber' => $tracking['trackingNumber'],
            'currentLocation' => $tracking['currentLocation'],
            'items' => json_decode($row['items_json'] ?? '[]', true),
            'date' => date('d M Y H:i น.', strtotime($row['created_at'])),
            'tracking' => $tracking
        ];
    }
    $stmt->close();

    echo json_encode(['success' => true, 'orders' => $orders]);
    exit;
}

// ==================== 4. DEMO_DATA: เพิ่มออเดอร์ตัวอย่างสำหรับทดสอบระบบเช็คสถานะ ====================
if ($action === 'seed_demo_orders') {
    $demoOrders = [
        [
            'code' => 'OPO782190',
            'name' => 'คุณพงษ์ศักดิ์ รัตนวิชัย',
            'phone' => '081-998-7654',
            'address' => '99/4 หมู่ 5 ต.บางแม่นาง อ.บางใหญ่ จ.นนทบุรี 11140',
            'payment' => 'cod',
            'payment_label' => 'เก็บเงินปลายทาง (COD)',
            'amount' => 4590.00,
            'items' => 1,
            'status' => 'out_for_delivery',
            'status_label' => 'พนักงานกำลังนำจ่ายพัสดุถึงคุณ',
            'courier' => 'Flash Express',
            'tracking' => 'TH981248902FL',
            'location' => 'สาขาปลายทางบางใหญ่ พนักงานกำลังเดินทางนำส่ง',
            'rider_name' => 'คุณสมหมาย จัดส่งไว',
            'rider_phone' => '082-345-6789',
            'items_json' => json_encode([
                [
                    'product' => [
                        'name' => 'เครื่องตัดหญ้าไฟฟ้า OPO Eco-Smart 40V (สีเขียว)',
                        'price' => 4590,
                        'image' => 'images/opo_lawn_mower_1_1788367996528.jpg'
                    ],
                    'quantity' => 1
                ]
            ], JSON_UNESCAPED_UNICODE)
        ],
        [
            'code' => 'OPO523910',
            'name' => 'คุณศิริพร บุญเสริม',
            'phone' => '089-876-5432',
            'address' => '12/8 ซอยรามคำแหง 24 แขวงหัวหมาก เขตบางกะปิ จ.กรุงเทพฯ 10240',
            'payment' => 'transfer',
            'payment_label' => 'โอนเงินผ่านธนาคาร / PromptPay',
            'amount' => 7890.00,
            'items' => 1,
            'status' => 'completed',
            'status_label' => 'จัดส่งพัสดุสำเร็จเรียบร้อยแล้ว',
            'courier' => 'Kerry Express',
            'tracking' => 'KEX882109418TH',
            'location' => 'ที่อยู่จัดส่งปลายทาง (ผู้รับได้รับพัสดุแล้ว)',
            'rider_name' => 'คุณอนุสรณ์ บริการดี',
            'rider_phone' => '086-778-9900',
            'items_json' => json_encode([
                [
                    'product' => [
                        'name' => 'เครื่องตัดหญ้าไฟฟ้ารุ่น Pro Brushless 60V (สีเหลืองอำพัน)',
                        'price' => 7890,
                        'image' => 'images/opo_lawn_mower_2_1788368021798.jpg'
                    ],
                    'quantity' => 1
                ]
            ], JSON_UNESCAPED_UNICODE)
        ]
    ];

    foreach ($demoOrders as $d) {
        $stmt = $conn->prepare("INSERT INTO `opo_orders` 
            (`order_code`, `customer_name`, `customer_phone`, `customer_address`, `payment_method`, `payment_label`, `total_amount`, `total_items`, `status`, `status_label`, `courier`, `tracking_number`, `current_location`, `rider_name`, `rider_phone`, `items_json`, `created_at`) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW() - INTERVAL 1 DAY)
            ON DUPLICATE KEY UPDATE `status` = VALUES(`status`), `current_location` = VALUES(`current_location`)");
        $stmt->bind_param("ssssssdissssssss", 
            $d['code'], $d['name'], $d['phone'], $d['address'], $d['payment'], $d['payment_label'], 
            $d['amount'], $d['items'], $d['status'], $d['status_label'], $d['courier'], 
            $d['tracking'], $d['location'], $d['rider_name'], $d['rider_phone'], $d['items_json']
        );
        $stmt->execute();
        $stmt->close();
    }

    echo json_encode([
        'success' => true,
        'message' => 'เพิ่มข้อมูลคำสั่งซื้อตัวอย่างสำหรับทดสอบระบบเช็คสถานะสำเร็จแล้ว',
        'sampleCodes' => ['OPO782190', 'OPO523910']
    ]);
    exit;
}

echo json_encode(['success' => false, 'message' => 'Invalid action']);
