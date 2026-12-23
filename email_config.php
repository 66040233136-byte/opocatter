<?php
// Config for SMTP Server
// คุณสามารถแก้ไขการตั้งค่า SMTP เช่น Gmail, Brevo (Sendinblue), Mailtrap หรือ Hostinger ได้ที่นี่
return [
    // หากต้องการใช้ Gmail SMTP:
    // host: 'smtp.gmail.com', port: 587, encryption: 'tls'
    // username: 'your_email@gmail.com'
    // password: 'xxxx xxxx xxxx xxxx' (สร้าง App Password จาก Google Account Security)
    'host' => 'smtp.gmail.com',
    'port' => 587,
    'encryption' => 'tls',
    'username' => '', // ใส่อีเมลของคุณ เช่น opomower.service@gmail.com
    'password' => '', // ใส่ App Password 16 หลักจาก Google Account
    'from_email' => 'support@opo-mower.com',
    'from_name' => 'OPO Electric Lawn Mower',
    
    // อีเมลปลายทางแอดมินสำหรับรับข้อความจากฟอร์มติดต่อ
    'admin_email' => 'admin@opo-mower.com'
];
