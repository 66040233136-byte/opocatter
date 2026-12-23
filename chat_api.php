<?php
// chat_api.php - ปิดการใช้งาน
header('Content-Type: application/json; charset=utf-8');
echo json_encode(['success' => false, 'message' => 'Service disabled']);
