<?php
// products_api.php - จัดการ CRUD สินค้า (ดึงข้อมูล, เพิ่มสินค้า, ลบสินค้า) ผ่าน MySQL
header('Content-Type: application/json; charset=utf-8');
define('IS_API_CALL', true);

if (file_exists(__DIR__ . '/conn.php')) {
    require_once __DIR__ . '/conn.php';
} elseif (file_exists(__DIR__ . '/วีดีโอ/conn.php')) {
    require_once __DIR__ . '/วีดีโอ/conn.php';
} else {
    echo json_encode(['success' => false, 'message' => 'ไม่พบไฟล์ conn.php']);
    exit;
}

$action = $_GET['action'] ?? ($_POST['action'] ?? 'list');

$rawInput = file_get_contents('php://input');
$jsonData = json_decode($rawInput, true);
if (is_array($jsonData)) {
    if (isset($jsonData['action'])) $action = $jsonData['action'];
    $_POST = array_merge($_POST, $jsonData);
}

// ---------------------- 1. LIST (ดึงรายการสินค้าทั้งหมด) ----------------------
if ($action === 'list') {
    $sql = "SELECT * FROM `opo_products` ORDER BY `id` ASC";
    $result = $conn->query($sql);
    $products = [];

    if ($result) {
        while ($row = $result->fetch_assoc()) {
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
                'description' => $row['description']
            ];
        }
    }

    echo json_encode(['success' => true, 'products' => $products]);
    exit;
}

// ---------------------- 2. ADD (เพิ่มสินค้าใหม่) ----------------------
if ($action === 'add') {
    $name = trim($_POST['name'] ?? '');
    $category = trim($_POST['category'] ?? 'push');
    $categoryName = trim($_POST['categoryName'] ?? 'เครื่องตัดหญ้า');
    $colorName = trim($_POST['colorName'] ?? 'สีมาตรฐาน');
    $colorHex = trim($_POST['colorHex'] ?? '#10b981');
    $price = (float)($_POST['price'] ?? 0);
    $originalPrice = (float)($_POST['originalPrice'] ?? ($price * 1.2));
    $badge = trim($_POST['badge'] ?? 'สินค้าใหม่');
    $badgeColor = trim($_POST['badgeColor'] ?? '#10b981');
    $image = trim($_POST['image'] ?? 'images/opo_lawn_mower_1_1788367996528.jpg');
    $filterClass = trim($_POST['filterClass'] ?? 'prod-color-green');
    $power = trim($_POST['power'] ?? '40V Lithium-Ion');
    $deckWidth = trim($_POST['deckWidth'] ?? '18 นิ้ว');
    $description = trim($_POST['description'] ?? '');

    if (empty($name) || $price <= 0) {
        echo json_encode(['success' => false, 'message' => 'กรุณากรอกชื่อสินค้าและราคาให้ถูกต้อง']);
        exit;
    }

    $stmt = $conn->prepare("INSERT INTO `opo_products` 
        (`name`, `category`, `category_name`, `color_name`, `color_hex`, `price`, `original_price`, `badge`, `badge_color`, `image`, `filter_class`, `power`, `deck_width`, `description`) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    
    $stmt->bind_param("sssssddsssssss", 
        $name, $category, $categoryName, $colorName, $colorHex, 
        $price, $originalPrice, $badge, $badgeColor, $image, 
        $filterClass, $power, $deckWidth, $description
    );

    if ($stmt->execute()) {
        $newId = $stmt->insert_id;
        echo json_encode([
            'success' => true, 
            'message' => 'เพิ่มสินค้าสำเร็จเรียบร้อย',
            'product' => [
                'id' => $newId,
                'name' => $name,
                'category' => $category,
                'categoryName' => $categoryName,
                'colorName' => $colorName,
                'colorHex' => $colorHex,
                'price' => $price,
                'originalPrice' => $originalPrice,
                'badge' => $badge,
                'badgeColor' => $badgeColor,
                'image' => $image,
                'filterClass' => $filterClass,
                'power' => $power,
                'deckWidth' => $deckWidth,
                'description' => $description
            ]
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'เพิ่มสินค้าไม่สำเร็จ: ' . $conn->error]);
    }
    $stmt->close();
    exit;
}

// ---------------------- 3. UPDATE / EDIT (แก้ไขสินค้า) ----------------------
if ($action === 'update' || $action === 'edit') {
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

    if ($id <= 0 || empty($name) || $price <= 0) {
        echo json_encode(['success' => false, 'message' => 'ข้อมูลไม่ครบถ้วน หรือรหัสสินค้าไม่ถูกต้อง']);
        exit;
    }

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

    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'บันทึกการแก้ไขสินค้าสำเร็จ']);
    } else {
        echo json_encode(['success' => false, 'message' => 'เกิดข้อผิดพลาดในการบันทึก: ' . $conn->error]);
    }
    $stmt->close();
    exit;
}

// ---------------------- 4. DELETE (ลบสินค้า) ----------------------
if ($action === 'delete') {
    $id = (int)($_POST['id'] ?? ($_GET['id'] ?? 0));

    if ($id <= 0) {
        echo json_encode(['success' => false, 'message' => 'ไม่พบรหัสสินค้าที่ต้องการลบ']);
        exit;
    }

    $stmt = $conn->prepare("DELETE FROM `opo_products` WHERE `id` = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        if ($stmt->affected_rows > 0) {
            echo json_encode(['success' => true, 'message' => 'ลบสินค้าสำเร็จเรียบร้อย']);
        } else {
            echo json_encode(['success' => false, 'message' => 'ไม่พบสินค้าหรือสินค้าถูกลบไปแล้ว']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'เกิดข้อผิดพลาดในการลบสินค้า: ' . $conn->error]);
    }
    $stmt->close();
    exit;
}

echo json_encode(['success' => false, 'message' => 'Invalid action']);

