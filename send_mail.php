<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Method Not Allowed']);
    exit;
}

require_once __DIR__ . '/smtp_mailer.php';
$config = require __DIR__ . '/email_config.php';

$rawInput = file_get_contents('php://input');
$data = json_decode($rawInput, true);

if (!$data) {
    $data = $_POST;
}

$action = $data['action'] ?? 'contact';

try {
    $mail = new SimpleSMTP(
        $config['host'],
        (int)$config['port'],
        $config['username'],
        $config['password'],
        $config['encryption']
    );

    if ($action === 'newsletter') {
        $email = filter_var(trim($data['email'] ?? ''), FILTER_VALIDATE_EMAIL);
        if (!$email) {
            throw new Exception('กรุณากรอกอีเมลที่ถูกต้อง');
        }

        $subject = "ยินดีต้อนรับสู่ OPO VIP Club! โค้ดส่วนลด 10% ของคุณ";
        $body = "
        <div style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto; background: #ffffff; border-radius: 12px; overflow: hidden; border: 1px solid #e2e8f0; box-shadow: 0 4px 12px rgba(0,0,0,0.05);'>
            <div style='background: linear-gradient(135deg, #15803d, #166534); padding: 30px; text-align: center; color: #ffffff;'>
                <h1 style='margin: 0; font-size: 24px;'>🌿 OPO Electric Lawn Mower</h1>
                <p style='margin: 8px 0 0; font-size: 14px; opacity: 0.9;'>ยินดีต้อนรับสู่ครอบครัว OPO VIP Club</p>
            </div>
            <div style='padding: 30px; color: #334155; line-height: 1.6;'>
                <h2 style='color: #15803d; margin-top: 0;'>ขอบคุณที่สมัครรับข่าวสารและสิทธิพิเศษ!</h2>
                <p>เรามอบโค้ดส่วนลดพิเศษ 10% สำหรับการสั่งซื้อเครื่องตัดหญ้าไฟฟ้าทุกรุ่นผ่านระบบออนไลน์:</p>
                
                <div style='background: #f0fdf4; border: 2px dashed #22c55e; border-radius: 8px; padding: 20px; text-align: center; margin: 25px 0;'>
                    <span style='font-size: 14px; color: #166534; font-weight: bold;'>โค้ดส่วนลด 10%:</span><br>
                    <strong style='font-size: 28px; color: #15803d; letter-spacing: 2px;'>OPONEW10</strong>
                    <p style='font-size: 12px; color: #64748b; margin: 6px 0 0;'>* ใช้ได้กับสินค้าทุกชิ้นในร้าน รับประกันศูนย์ 2 ปีเต็ม</p>
                </div>
                
                <p>คุณจะได้รับข่าวสาร นวัตกรรมล่าสุด และข้อเสนอพิเศษจากเราเป็นประจำ</p>
                <hr style='border: none; border-top: 1px solid #e2e8f0; margin: 25px 0;'>
                <p style='font-size: 12px; color: #94a3b8; text-align: center;'>ศูนย์บริการลูกค้า OPO โทร: 02-999-8888 | support@opo-mower.com</p>
            </div>
        </div>";

        // Check if SMTP credentials provided
        if (empty($config['username']) || empty($config['password'])) {
            // Save to local file as simulation / record
            $subscriberFile = __DIR__ . '/subscribers.json';
            $subscribers = file_exists($subscriberFile) ? json_decode(file_get_contents($subscriberFile), true) : [];
            $subscribers[] = ['email' => $email, 'date' => date('Y-m-d H:i:s')];
            file_put_contents($subscriberFile, json_encode($subscribers, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

            echo json_encode([
                'success' => true,
                'mode' => 'local_logged',
                'message' => 'บันทึกการสมัครรับข่าวสารเรียบร้อย (หากต้องการให้ส่งอีเมลจริงเข้า Inbox สามารถใส่รหัส SMTP ใน email_config.php ได้ครับ)'
            ]);
            exit;
        }

        $mail->send(
            $config['from_email'] ?: $config['username'],
            $config['from_name'],
            $email,
            $subject,
            $body
        );

        echo json_encode([
            'success' => true,
            'mode' => 'smtp_sent',
            'message' => 'ส่งข้อความและโค้ดส่วนลดไปยัง ' . htmlspecialchars($email) . ' สำเร็จเรียบร้อยแล้ว!'
        ]);
        exit;

    } elseif ($action === 'contact') {
        $name = trim($data['name'] ?? '');
        $phone = trim($data['phone'] ?? '');
        $subject = trim($data['subject'] ?? 'สอบถามข้อมูลเครื่องตัดหญ้า OPO');
        $message = trim($data['message'] ?? '');
        $userEmail = trim($data['email'] ?? '');

        if (empty($name) || empty($message)) {
            throw new Exception('กรุณากรอกชื่อและข้อความ');
        }

        $recipientEmail = !empty($data['recipient_email']) ? trim($data['recipient_email']) : ($config['admin_email'] ?: 'support@opo-mower.com');

        $body = "
        <div style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto; background: #ffffff; border-radius: 12px; overflow: hidden; border: 1px solid #e2e8f0; box-shadow: 0 4px 12px rgba(0,0,0,0.05);'>
            <div style='background: #15803d; padding: 25px; color: #ffffff;'>
                <h2 style='margin: 0; font-size: 20px;'>📩 มีข้อความติดต่อใหม่จากลูกค้า OPO Store</h2>
                <p style='margin: 5px 0 0; font-size: 13px; opacity: 0.9;'>ได้รับข้อความเมื่อ: " . date('d/m/Y H:i:s') . "</p>
            </div>
            <div style='padding: 25px; color: #334155; line-height: 1.6;'>
                <table style='width: 100%; border-collapse: collapse; margin-bottom: 20px;'>
                    <tr>
                        <td style='padding: 8px 0; font-weight: bold; width: 140px; color: #64748b;'>ชื่อผู้ติดต่อ:</td>
                        <td style='padding: 8px 0; font-weight: bold; color: #0f172a;'>" . htmlspecialchars($name) . "</td>
                    </tr>
                    <tr>
                        <td style='padding: 8px 0; font-weight: bold; color: #64748b;'>เบอร์โทรศัพท์:</td>
                        <td style='padding: 8px 0;'>" . htmlspecialchars($phone ?: '-') . "</td>
                    </tr>
                    <tr>
                        <td style='padding: 8px 0; font-weight: bold; color: #64748b;'>อีเมลผู้ส่ง:</td>
                        <td style='padding: 8px 0;'>" . htmlspecialchars($userEmail ?: '-') . "</td>
                    </tr>
                    <tr>
                        <td style='padding: 8px 0; font-weight: bold; color: #64748b;'>หัวข้อติดต่อ:</td>
                        <td style='padding: 8px 0; color: #15803d; font-weight: bold;'>" . htmlspecialchars($subject) . "</td>
                    </tr>
                </table>

                <div style='background: #f8fafc; border-left: 4px solid #15803d; padding: 15px; border-radius: 4px; margin-top: 15px;'>
                    <strong style='display: block; margin-bottom: 8px; color: #0f172a;'>ข้อความรายละเอียด:</strong>
                    <p style='margin: 0; white-space: pre-wrap; color: #334155;'>" . nl2br(htmlspecialchars($message)) . "</p>
                </div>
            </div>
        </div>";

        // Check if SMTP credentials provided
        if (empty($config['username']) || empty($config['password'])) {
            $msgFile = __DIR__ . '/contact_messages.json';
            $messages = file_exists($msgFile) ? json_decode(file_get_contents($msgFile), true) : [];
            $messages[] = [
                'name' => $name,
                'phone' => $phone,
                'email' => $userEmail,
                'subject' => $subject,
                'message' => $message,
                'date' => date('Y-m-d H:i:s')
            ];
            file_put_contents($msgFile, json_encode($messages, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

            echo json_encode([
                'success' => true,
                'mode' => 'local_logged',
                'message' => 'บันทึกข้อความเรียบร้อย (หากต้องการให้ส่งอีเมลจริงเข้า Inbox สามารถใส่รหัส SMTP ใน email_config.php ได้ครับ)'
            ]);
            exit;
        }

        $mail->send(
            $config['from_email'] ?: $config['username'],
            $name . ' via OPO Store',
            $recipientEmail,
            "[OPO Contact] " . $subject,
            $body
        );

        echo json_encode([
            'success' => true,
            'mode' => 'smtp_sent',
            'message' => 'ส่งข้อความไปยังอีเมล ' . htmlspecialchars($recipientEmail) . ' สำเร็จเรียบร้อยแล้ว!'
        ]);
        exit;
    } else {
        throw new Exception('Invalid action specified');
    }

} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
