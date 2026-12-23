<?php
require_once __DIR__ . '/conn.php';
$conn->query("DROP TABLE IF EXISTS `opo_products`");

$createProductsTable = "CREATE TABLE IF NOT EXISTS `opo_products` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(255) NOT NULL,
    `category` VARCHAR(50) NOT NULL,
    `category_name` VARCHAR(100) NOT NULL,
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
$conn->query($createProductsTable);

$products = [
    [
        'name' => 'OPO PowerMow Pro 40V',
        'category' => 'push',
        'category_name' => 'เครื่องตัดหญ้าแบบเข็นไร้สาย',
        'color_name' => 'Emerald Green (เขียวมรกต)',
        'color_hex' => '#10b981',
        'price' => 8900,
        'original_price' => 10500,
        'badge' => 'ขายดีที่สุด',
        'badge_color' => '#10b981',
        'image' => 'images/opo_lawn_mower_1_1788367996528.jpg',
        'filter_class' => 'prod-color-green',
        'power' => '40V Lithium-Ion',
        'deck_width' => '18 นิ้ว',
        'description' => 'สีเขียวมรกต พลังตัดสูง น้ำหนักเบา ปรับระดับความสูงการตัดได้ 5 ระดับ เหมาะกับสวนขนาดใหญ่'
    ],
    [
        'name' => 'OPO GrassTrimmer 20V',
        'category' => 'trimmer',
        'category_name' => 'เครื่องตัดหญ้าแบบสะพาย/ตัดขอบ',
        'color_name' => 'Lime Green (เขียวมะนาว)',
        'color_hex' => '#84cc16',
        'price' => 3200,
        'original_price' => 3900,
        'badge' => 'ใช้งานง่าย',
        'badge_color' => '#84cc16',
        'image' => 'images/opo_lawn_mower_2_1788368012502.jpg',
        'filter_class' => 'prod-color-lime',
        'power' => '20V Lithium-Ion',
        'deck_width' => '12 นิ้ว',
        'description' => 'สีเขียวสดใส ออกแบบตามหลักสรีรศาสตร์ ตัดขอบสนามและพื้นที่แคบได้อย่างเรียบเนียน'
    ],
    [
        'name' => 'OPO RoboMow Smart X5',
        'category' => 'robot',
        'category_name' => 'หุ่นยนต์ตัดหญ้าอัตโนมัติ',
        'color_name' => 'Cyber Orange & Forest (ส้ม-เขียวเข้ม)',
        'color_hex' => '#f97316',
        'price' => 24900,
        'original_price' => 28900,
        'badge' => 'นวัตกรรมล่าสุด',
        'badge_color' => '#f97316',
        'image' => 'images/opo_lawn_mower_3_1788368032531.jpg',
        'filter_class' => 'prod-color-forest-orange',
        'power' => 'ระบบชาร์จอัตโนมัติ',
        'deck_width' => 'ระบบ Smart Sensor',
        'description' => 'ตัวเครื่องโทนเข้มตัดไฮไลต์สีส้มพรีเมียม ควบคุมผ่านมือถือ เดินตัดอัตโนมัติ เงียบ ไร้ฝุ่นควัน'
    ],
    [
        'name' => 'OPO UltraClean 58V Heavy-Duty',
        'category' => 'push',
        'category_name' => 'เครื่องตัดหญ้าแบบเข็นพลังงานสูง',
        'color_name' => 'Ruby Red & Onyx (แดงทับทิม-ดำด้าน)',
        'color_hex' => '#ef4444',
        'price' => 13500,
        'original_price' => 15900,
        'badge' => 'ทนทานพิเศษ',
        'badge_color' => '#ef4444',
        'image' => 'images/opo_lawn_mower_4_1788368047861.jpg',
        'filter_class' => 'prod-color-red',
        'power' => '58V Brushless Motor',
        'deck_width' => '21 นิ้ว',
        'description' => 'สีแดงสปอร์ตทรงพลัง มอเตอร์ Brushless มาพร้อมถุงเก็บหญ้าจุ 60 ลิตร ตัดหญ้ารกได้อย่างสบาย'
    ],
    [
        'name' => 'OPO CompactLite 18V YelloTrim',
        'category' => 'trimmer',
        'category_name' => 'เครื่องตัดหญ้าด้ามยาวไร้สาย',
        'color_name' => 'Solar Yellow (เหลืองโซลาร์)',
        'color_hex' => '#eab308',
        'price' => 2690,
        'original_price' => 3100,
        'badge' => 'น้ำหนักเบา',
        'badge_color' => '#eab308',
        'image' => 'images/opo_lawn_mower_2_1788368012502.jpg',
        'filter_class' => 'prod-color-yellow',
        'power' => '18V Battery',
        'deck_width' => '10 นิ้ว',
        'description' => 'สีเหลืองสว่างสดใส หนักเพียง 2.1 กก. ผู้สูงอายุและผู้หญิงใช้งานได้อย่างสบาย ถอดเก็บง่าย'
    ],
    [
        'name' => 'OPO RoboMow Lite CyberBlue',
        'category' => 'robot',
        'category_name' => 'หุ่นยนต์ตัดหญ้าสำหรับบ้านพักอาศัย',
        'color_name' => 'Electric Cyan Blue (ฟ้าไซเบอร์)',
        'color_hex' => '#06b6d4',
        'price' => 16900,
        'original_price' => 19500,
        'badge' => 'คุ้มค่า',
        'badge_color' => '#06b6d4',
        'image' => 'images/opo_lawn_mower_3_1788368032531.jpg',
        'filter_class' => 'prod-color-blue',
        'power' => '24V Smart Battery',
        'deck_width' => '8.5 นิ้ว',
        'description' => 'หุ่นยนต์ตัดหญ้ารุ่นเริ่มต้น ตัวถังฟ้าพรีเมียม ตั้งเวลาตัดล่วงหน้าได้ผ่านสมาร์ตโฟน'
    ]
];

$stmt = $conn->prepare("INSERT INTO `opo_products` 
    (`name`, `category`, `category_name`, `color_name`, `color_hex`, `price`, `original_price`, `badge`, `badge_color`, `image`, `filter_class`, `power`, `deck_width`, `description`) 
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

foreach ($products as $p) {
    $stmt->bind_param("sssssddsssssss", 
        $p['name'], $p['category'], $p['category_name'], $p['color_name'], $p['color_hex'], 
        $p['price'], $p['original_price'], $p['badge'], $p['badge_color'], $p['image'], 
        $p['filter_class'], $p['power'], $p['deck_width'], $p['description']
    );
    $stmt->execute();
}
$stmt->close();
echo "SUCCESS_SEEDED_6_PRODUCTS";
