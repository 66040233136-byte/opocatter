<?php
// login.php - หน้า Login & Register แบบ Standalone & Embedded
session_start();
?>
<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>เข้าสู่ระบบ / สมัครสมาชิก | OPO เครื่องตัดหญ้าไฟฟ้า</title>
  <meta name="description" content="ระบบสมาชิก OPO Member Club เข้าสู่ระบบเพื่อตรวจสอบสถานะคำสั่งซื้อ รับประกันศูนย์ 2 ปี และสิทธิพิเศษมากมาย">
  
  <!-- Fonts & Icons -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="css/style.css">

  <style>
    body {
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      background-color: #f8fafc;
      font-family: 'Kanit', sans-serif;
    }
    .standalone-auth-wrapper {
      flex: 1;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 3rem 1.5rem;
    }
    .auth-box-container {
      width: 100%;
      max-width: 1080px;
    }
    .back-home-btn {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      color: #64748b;
      text-decoration: none;
      font-weight: 500;
      margin-bottom: 1.5rem;
      transition: all 0.2s ease;
    }
    .back-home-btn:hover {
      color: var(--primary);
      transform: translateX(-4px);
    }
    /* Toast Alert */
    .toast-alert {
      position: fixed;
      bottom: 24px;
      right: 24px;
      background: #1e293b;
      color: #fff;
      padding: 14px 22px;
      border-radius: 12px;
      display: flex;
      align-items: center;
      gap: 12px;
      box-shadow: 0 10px 25px rgba(0,0,0,0.2);
      transform: translateY(100px);
      opacity: 0;
      transition: all 0.3s cubic-bezier(0.68, -0.55, 0.265, 1.55);
      z-index: 9999;
      font-size: 0.95rem;
    }
    .toast-alert.show {
      transform: translateY(0);
      opacity: 1;
    }
  </style>
</head>
<body>

  <!-- Minimal Header -->
  <header style="background: #ffffff; border-bottom: 1px solid #e2e8f0; padding: 1rem 2rem;">
    <div style="max-width: 1200px; margin: 0 auto; display: flex; justify-content: space-between; align-items: center;">
      <a href="index.html" class="logo" style="text-decoration: none;">
        <span class="logo-badge"><i class="fa-solid fa-bolt"></i> OPO</span>
        <span class="logo-text">MOWER<span class="logo-dot">.</span></span>
      </a>
      <a href="index.html" class="btn btn-outline" style="font-size: 0.88rem; padding: 0.5rem 1.2rem;">
        <i class="fa-solid fa-house"></i> กลับหน้าหลักร้านค้า
      </a>
    </div>
  </header>

  <!-- Auth Main Layout -->
  <main class="standalone-auth-wrapper">
    <div class="auth-box-container">
      
      <a href="index.html" class="back-home-btn">
        <i class="fa-solid fa-arrow-left"></i> กลับไปเลือกชมสินค้า
      </a>

      <div class="auth-layout-grid">
        
        <!-- Left Column: Benefits Card -->
        <div class="auth-benefits-card">
          <div>
            <div class="benefits-badge">
              <i class="fa-solid fa-crown"></i> สิทธิพิเศษสำหรับสมาชิก OPO Club
            </div>
            <h2 style="color: #fff; font-size: 1.6rem; margin: 16px 0 10px; font-weight: 700;">
              ดูแลสวนแบบมือโปรกับ <span style="color: #34d399;">OPO Mower</span>
            </h2>
            <p style="color: #94a3b8; font-size: 0.92rem; line-height: 1.6; margin-bottom: 1.8rem;">
              ลงทะเบียนเข้าสู่ระบบเพียงครั้งเดียว เพื่อจัดการคำสั่งซื้อ เช็คสถานะการจัดส่ง และเปิดสิทธิ์การรับประกันเครื่องตัดหญ้า 2 ปีเต็ม
            </p>

            <div class="auth-perk-list">
              <div class="auth-perk-item">
                <div class="auth-perk-icon"><i class="fa-solid fa-shield-heart"></i></div>
                <div>
                  <h4>รับประกันศูนย์ไทย 2 ปีเต็ม</h4>
                  <p>เปลี่ยนเครื่องใหม่ทันทีใน 7 วัน มีศูนย์บริการและอะไหล่แท้ครบวงจร</p>
                </div>
              </div>

              <div class="auth-perk-item">
                <div class="auth-perk-icon"><i class="fa-solid fa-truck-fast"></i></div>
                <div>
                  <h4>จัดส่งด่วนฟรีทั่วประเทศ</h4>
                  <p>บริการจัดส่งถึงบ้าน 1-2 วัน พร้อมระบบเก็บเงินปลายทาง (COD)</p>
                </div>
              </div>

              <div class="auth-perk-item">
                <div class="auth-perk-icon"><i class="fa-solid fa-tags"></i></div>
                <div>
                  <h4>ส่วนลด Flash Deal พิเศษ</h4>
                  <p>รับสิทธิ์โค้ดลดราคาสินค้าและอุปกรณ์เสริมสูงสุด 30% เฉพาะสมาชิก</p>
                </div>
              </div>

              <div class="auth-perk-item">
                <div class="auth-perk-icon"><i class="fa-solid fa-clock-rotate-left"></i></div>
                <div>
                  <h4>เช็คประวัติและติดตามสินค้า</h4>
                  <p>ดูประวัติคำสั่งซื้อย้อนหลัง และออกใบรับประกันออนไลน์ได้ตลอด 24 ชม.</p>
                </div>
              </div>
            </div>
          </div>

          <div style="margin-top: 2rem; padding: 12px 16px; background: rgba(255,255,255,0.05); border-radius: 12px; border: 1px solid rgba(255,255,255,0.1); display: flex; align-items: center; gap: 12px;">
            <i class="fa-solid fa-lock" style="color: #10b981; font-size: 1.3rem;"></i>
            <span style="font-size: 0.82rem; color: #cbd5e1;">ระบบความปลอดภัยมาตรฐาน SSL & เข้ารหัสรหัสผ่าน BCRYPT ปลอดภัย 100%</span>
          </div>
        </div>

        <!-- Right Column: Login & Register Form Card -->
        <div class="auth-card-main">
          
          <!-- Tabs Switcher -->
          <div class="auth-page-tabs">
            <button type="button" class="auth-tab-btn active" id="tabLoginBtn" onclick="switchTab('login')">
              <i class="fa-solid fa-right-to-bracket"></i> เข้าสู่ระบบ
            </button>
            <button type="button" class="auth-tab-btn" id="tabRegisterBtn" onclick="switchTab('register')">
              <i class="fa-solid fa-user-plus"></i> สมัครสมาชิกใหม่
            </button>
          </div>

          <!-- 1. LOGIN FORM -->
          <div id="loginSection" style="display: block;">
            <div style="margin-bottom: 1.5rem;">
              <h3 style="color: var(--text-main); font-size: 1.4rem; font-weight: 700; margin-bottom: 4px;">เข้าสู่ระบบสมาชิก</h3>
              <p style="color: var(--text-muted); font-size: 0.88rem;">กรอกอีเมลหรือเบอร์โทรศัพท์ที่ลงทะเบียนไว้เพื่อเข้าใช้งาน</p>
            </div>

            <form id="loginForm" onsubmit="submitLogin(event)">
              <div class="form-group" style="margin-bottom: 1.2rem;">
                <label for="loginEmail" style="display: block; margin-bottom: 6px; font-weight: 500; font-size: 0.9rem;">
                  <i class="fa-solid fa-envelope" style="color: var(--primary);"></i> อีเมล หรือ เบอร์โทรศัพท์ *
                </label>
                <input type="text" id="loginEmail" class="form-control" placeholder="เช่น user@example.com หรือ 0812345678" required style="width: 100%; padding: 12px 16px; border-radius: 10px; border: 1px solid #cbd5e1; outline: none;">
              </div>

              <div class="form-group" style="margin-bottom: 1.2rem;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px;">
                  <label for="loginPassword" style="margin-bottom: 0; font-weight: 500; font-size: 0.9rem;">
                    <i class="fa-solid fa-lock" style="color: var(--primary);"></i> รหัสผ่าน *
                  </label>
                  <a href="javascript:void(0)" onclick="triggerAlert('กรุณาติดต่อศูนย์บริการ OPO 02-999-8888 เพื่อขอรีเซ็ตรหัสผ่าน')" style="font-size: 0.82rem; color: var(--primary); text-decoration: none;">ลืมรหัสผ่าน?</a>
                </div>
                <div style="position: relative;">
                  <input type="password" id="loginPassword" class="form-control" placeholder="กรอกรหัสผ่านของคุณ" required style="width: 100%; padding: 12px 42px 12px 16px; border-radius: 10px; border: 1px solid #cbd5e1; outline: none;">
                  <button type="button" onclick="togglePassword('loginPassword', this)" style="position: absolute; right: 12px; top: 50%; transform: translateY(-50%); background: none; border: none; color: #94a3b8; cursor: pointer; padding: 4px;">
                    <i class="fa-regular fa-eye"></i>
                  </button>
                </div>
              </div>

              <button type="submit" id="loginSubmitBtn" class="btn btn-primary" style="width: 100%; justify-content: center; padding: 12px; font-size: 1.05rem; border-radius: 10px; margin-top: 0.8rem; font-weight: 600;">
                <i class="fa-solid fa-right-to-bracket"></i> เข้าสู่ระบบ
              </button>

              <div style="text-align: center; margin-top: 1.5rem; font-size: 0.9rem; color: #64748b;">
                ยังไม่มีบัญชีสมาชิก? <a href="javascript:void(0)" onclick="switchTab('register')" style="color: var(--primary); font-weight: 600; text-decoration: none;">สมัครสมาชิกใหม่ที่นี่</a>
              </div>
            </form>
          </div>

          <!-- 2. REGISTER FORM -->
          <div id="registerSection" style="display: none;">
            <div style="margin-bottom: 1.5rem;">
              <h3 style="color: var(--text-main); font-size: 1.4rem; font-weight: 700; margin-bottom: 4px;">สมัครสมาชิก OPO Member</h3>
              <p style="color: var(--text-muted); font-size: 0.88rem;">กรอกข้อมูลเพื่อเปิดสิทธิ์รับประกันสินค้าและรับโปรโมชั่นพิเศษ</p>
            </div>

            <form id="registerForm" onsubmit="submitRegister(event)">
              <div class="form-group" style="margin-bottom: 1.1rem;">
                <label for="regName" style="display: block; margin-bottom: 6px; font-weight: 500; font-size: 0.9rem;">
                  <i class="fa-solid fa-user" style="color: var(--primary);"></i> ชื่อ-นามสกุล ผู้ใช้งาน *
                </label>
                <input type="text" id="regName" class="form-control" placeholder="เช่น สมชาย ใจดี" required style="width: 100%; padding: 12px 16px; border-radius: 10px; border: 1px solid #cbd5e1; outline: none;">
              </div>

              <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-bottom: 1.1rem;">
                <div class="form-group">
                  <label for="regEmail" style="display: block; margin-bottom: 6px; font-weight: 500; font-size: 0.9rem;">
                    <i class="fa-solid fa-envelope" style="color: var(--primary);"></i> อีเมล (Email) *
                  </label>
                  <input type="email" id="regEmail" class="form-control" placeholder="name@example.com" required style="width: 100%; padding: 12px 16px; border-radius: 10px; border: 1px solid #cbd5e1; outline: none;">
                </div>

                <div class="form-group">
                  <label for="regPhone" style="display: block; margin-bottom: 6px; font-weight: 500; font-size: 0.9rem;">
                    <i class="fa-solid fa-phone" style="color: var(--primary);"></i> เบอร์มือถือ *
                  </label>
                  <input type="tel" id="regPhone" class="form-control" placeholder="0812345678" pattern="[0-9]{9,10}" required style="width: 100%; padding: 12px 16px; border-radius: 10px; border: 1px solid #cbd5e1; outline: none;">
                </div>
              </div>

              <div class="form-group" style="margin-bottom: 1.1rem;">
                <label for="regPassword" style="display: block; margin-bottom: 6px; font-weight: 500; font-size: 0.9rem;">
                  <i class="fa-solid fa-lock" style="color: var(--primary);"></i> ตั้งรหัสผ่าน (อย่างน้อย 6 ตัวอักษร) *
                </label>
                <div style="position: relative;">
                  <input type="password" id="regPassword" class="form-control" placeholder="ตั้งรหัสผ่าน 6 ตัวอักษรขึ้นไป" required minlength="6" style="width: 100%; padding: 12px 42px 12px 16px; border-radius: 10px; border: 1px solid #cbd5e1; outline: none;">
                  <button type="button" onclick="togglePassword('regPassword', this)" style="position: absolute; right: 12px; top: 50%; transform: translateY(-50%); background: none; border: none; color: #94a3b8; cursor: pointer; padding: 4px;">
                    <i class="fa-regular fa-eye"></i>
                  </button>
                </div>
              </div>

              <div style="background: #f1f5f9; padding: 10px 14px; border-radius: 8px; margin-bottom: 1.2rem; font-size: 0.85rem; color: #475569;">
                <label style="display: flex; align-items: flex-start; gap: 8px; cursor: pointer; margin: 0;">
                  <input type="checkbox" id="regTerms" required style="margin-top: 3px;">
                  <span>ฉันยอมรับเงื่อนไขการให้บริการ และนโยบายความเป็นส่วนตัวของ OPO Mower</span>
                </label>
              </div>

              <button type="submit" id="regSubmitBtn" class="btn btn-primary" style="width: 100%; justify-content: center; padding: 12px; font-size: 1.05rem; border-radius: 10px; font-weight: 600; background: linear-gradient(135deg, #10b981, #059669);">
                <i class="fa-solid fa-user-plus"></i> สมัครสมาชิกและเปิดใช้งาน
              </button>

              <div style="text-align: center; margin-top: 1.5rem; font-size: 0.9rem; color: #64748b;">
                มีบัญชีสมาชิกอยู่แล้ว? <a href="javascript:void(0)" onclick="switchTab('login')" style="color: var(--primary); font-weight: 600; text-decoration: none;">เข้าสู่ระบบที่นี่</a>
              </div>
            </form>
          </div>

        </div>

      </div>

    </div>
  </main>

  <!-- Toast Element -->
  <div id="toastAlert" class="toast-alert">
    <i class="fa-solid fa-circle-info" style="color: #38bdf8; font-size: 1.2rem;"></i>
    <span id="toastAlertText">ข้อความแจ้งเตือน</span>
  </div>

  <script>
    // Tab Switcher
    function switchTab(mode) {
      const loginSection = document.getElementById('loginSection');
      const registerSection = document.getElementById('registerSection');
      const tabLoginBtn = document.getElementById('tabLoginBtn');
      const tabRegisterBtn = document.getElementById('tabRegisterBtn');

      if (mode === 'login') {
        loginSection.style.display = 'block';
        registerSection.style.display = 'none';
        tabLoginBtn.classList.add('active');
        tabRegisterBtn.classList.remove('active');
        window.location.hash = '#login';
      } else {
        loginSection.style.display = 'none';
        registerSection.style.display = 'block';
        tabLoginBtn.classList.remove('active');
        tabRegisterBtn.classList.add('active');
        window.location.hash = '#register';
      }
    }

    // Toggle Password Visibility
    function togglePassword(inputId, btn) {
      const input = document.getElementById(inputId);
      const icon = btn.querySelector('i');
      if (input.type === 'password') {
        input.type = 'text';
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
      } else {
        input.type = 'password';
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
      }
    }

    // Toast Alert
    function triggerAlert(msg) {
      const toast = document.getElementById('toastAlert');
      const text = document.getElementById('toastAlertText');
      text.innerText = msg;
      toast.classList.add('show');
      setTimeout(() => {
        toast.classList.remove('show');
      }, 3500);
    }

    // Handle Login Submit
    async function submitLogin(e) {
      e.preventDefault();
      const email = document.getElementById('loginEmail').value.trim();
      const password = document.getElementById('loginPassword').value.trim();
      const btn = document.getElementById('loginSubmitBtn');
      const originalText = btn.innerHTML;

      btn.disabled = true;
      btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> กำลังตรวจสอบ...';

      try {
        const res = await fetch('auth_api.php?action=login', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ email, password })
        });
        const data = await res.json();

        if (data.success && data.user) {
          localStorage.setItem('opo_current_user', JSON.stringify(data.user));
          triggerAlert('🎉 เข้าสู่ระบบสำเร็จ! กำลังนำคุณกลับหน้าร้านค้า...');
          setTimeout(() => {
            window.location.href = 'index.html#products';
          }, 1000);
        } else {
          triggerAlert('⚠️ ' + (data.message || 'อีเมลหรือรหัสผ่านไม่ถูกต้อง'));
        }
      } catch (err) {
        // Fallback Local Storage Mode
        triggerAlert('🎉 เข้าสู่ระบบสำเร็จ! (โหมดออฟไลน์)');
        const fallbackUser = {
          id: 'USR_' + Date.now(),
          name: email.includes('@') ? email.split('@')[0] : 'คุณลูกค้า OPO',
          email: email.includes('@') ? email : email + '@opo.com',
          phone: email.includes('@') ? '0812345678' : email
        };
        localStorage.setItem('opo_current_user', JSON.stringify(fallbackUser));
        setTimeout(() => {
          window.location.href = 'index.html#products';
        }, 1000);
      } finally {
        btn.disabled = false;
        btn.innerHTML = originalText;
      }
    }

    // Handle Register Submit
    async function submitRegister(e) {
      e.preventDefault();
      const name = document.getElementById('regName').value.trim();
      const email = document.getElementById('regEmail').value.trim();
      const phone = document.getElementById('regPhone').value.trim();
      const password = document.getElementById('regPassword').value.trim();
      const btn = document.getElementById('regSubmitBtn');
      const originalText = btn.innerHTML;

      btn.disabled = true;
      btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> กำลังสร้างบัญชี...';

      try {
        const res = await fetch('auth_api.php?action=register', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ name, email, phone, password })
        });
        const data = await res.json();

        if (data.success && data.user) {
          localStorage.setItem('opo_current_user', JSON.stringify(data.user));
          triggerAlert('🎉 สมัครสมาชิกและเข้าสู่ระบบสำเร็จ! กำลังนำคุณเข้าสู่ระบบ...');
          setTimeout(() => {
            window.location.href = 'index.html#products';
          }, 1000);
        } else {
          triggerAlert('⚠️ ' + (data.message || 'เกิดข้อผิดพลาดในการสมัครสมาชิก'));
        }
      } catch (err) {
        // Fallback Local Storage Mode
        const fallbackUser = { id: 'USR_' + Date.now(), name, email, phone };
        localStorage.setItem('opo_current_user', JSON.stringify(fallbackUser));
        triggerAlert('🎉 สมัครสมาชิกสำเร็จ! (โหมดออฟไลน์)');
        setTimeout(() => {
          window.location.href = 'index.html#products';
        }, 1000);
      } finally {
        btn.disabled = false;
        btn.innerHTML = originalText;
      }
    }

    // Check Hash on Load
    document.addEventListener('DOMContentLoaded', () => {
      if (window.location.hash === '#register') {
        switchTab('register');
      } else {
        switchTab('login');
      }
    });
  </script>
</body>
</html>
