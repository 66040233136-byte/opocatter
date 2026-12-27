<?php
// admin/index.php - หน้าจัดการผู้ดูแลระบบ (Admin Panel & Dashboard)
session_start();
?>
<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>ระบบผู้ดูแลระบบ (Admin Dashboard) | OPO เครื่องตัดหญ้า</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  
  <style>
    :root {
      --primary: #10b981;
      --primary-dark: #059669;
      --primary-light: #d1fae5;
      --secondary: #0ea5e9;
      --dark: #0f172a;
      --dark-card: #1e293b;
      --dark-border: #334155;
      --text-main: #f8fafc;
      --text-muted: #94a3b8;
      --danger: #ef4444;
      --warning: #f59e0b;
      --success: #10b981;
      --sidebar-width: 260px;
    }

    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
      font-family: 'Kanit', sans-serif;
    }

    body {
      background: #0b1120;
      color: var(--text-main);
      min-height: 100vh;
      display: flex;
    }

    /* Scrollbar */
    ::-webkit-scrollbar { width: 8px; height: 8px; }
    ::-webkit-scrollbar-track { background: #0b1120; }
    ::-webkit-scrollbar-thumb { background: #334155; border-radius: 4px; }
    ::-webkit-scrollbar-thumb:hover { background: #475569; }

    /* Login Overlay Modal */
    #loginModal {
      position: fixed;
      inset: 0;
      background: rgba(11, 17, 32, 0.95);
      backdrop-filter: blur(8px);
      z-index: 9999;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 20px;
    }

    .login-box {
      width: 100%;
      max-width: 440px;
      background: var(--dark-card);
      border: 1px solid var(--dark-border);
      border-radius: 20px;
      padding: 2.5rem 2rem;
      box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
      text-align: center;
    }

    .login-logo {
      display: inline-flex;
      align-items: center;
      gap: 10px;
      font-size: 1.6rem;
      font-weight: 700;
      color: #fff;
      margin-bottom: 0.5rem;
    }

    .badge-icon {
      background: linear-gradient(135deg, var(--primary), var(--secondary));
      color: #fff;
      padding: 8px 14px;
      border-radius: 12px;
      font-size: 1.1rem;
    }

    /* Form Controls */
    .form-group {
      text-align: left;
      margin-bottom: 1.2rem;
    }

    .form-group label {
      display: block;
      margin-bottom: 6px;
      font-size: 0.88rem;
      color: var(--text-muted);
    }

    .form-control {
      width: 100%;
      padding: 12px 14px;
      background: #0f172a;
      border: 1px solid var(--dark-border);
      border-radius: 10px;
      color: #fff;
      font-size: 0.95rem;
      outline: none;
      transition: all 0.2s;
    }

    .form-control:focus {
      border-color: var(--primary);
      box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.2);
    }

    .btn {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      padding: 10px 18px;
      border-radius: 10px;
      font-size: 0.95rem;
      font-weight: 500;
      cursor: pointer;
      border: none;
      transition: all 0.2s;
    }

    .btn-primary {
      background: linear-gradient(135deg, var(--primary), var(--primary-dark));
      color: #fff;
    }
    .btn-primary:hover {
      box-shadow: 0 4px 15px rgba(16, 185, 129, 0.4);
      transform: translateY(-1px);
    }

    .btn-danger {
      background: #dc2626;
      color: #fff;
    }
    .btn-danger:hover { background: #b91c1c; }

    .btn-outline {
      background: transparent;
      border: 1px solid var(--dark-border);
      color: var(--text-muted);
    }
    .btn-outline:hover {
      color: #fff;
      border-color: var(--text-muted);
    }

    /* Sidebar */
    .sidebar {
      width: var(--sidebar-width);
      background: var(--dark-card);
      border-right: 1px solid var(--dark-border);
      display: flex;
      flex-direction: column;
      position: fixed;
      top: 0;
      bottom: 0;
      left: 0;
      z-index: 100;
      transition: all 0.3s;
    }

    .sidebar-header {
      padding: 1.5rem;
      border-bottom: 1px solid var(--dark-border);
      display: flex;
      align-items: center;
      gap: 12px;
    }

    .sidebar-nav {
      flex: 1;
      padding: 1.5rem 1rem;
      list-style: none;
      display: flex;
      flex-direction: column;
      gap: 6px;
    }

    .nav-item a {
      display: flex;
      align-items: center;
      gap: 14px;
      padding: 12px 16px;
      color: var(--text-muted);
      text-decoration: none;
      border-radius: 12px;
      font-weight: 500;
      transition: all 0.2s;
    }

    .nav-item a:hover,
    .nav-item.active a {
      background: rgba(16, 185, 129, 0.15);
      color: var(--primary);
    }

    .nav-item.active a {
      font-weight: 600;
      border-left: 4px solid var(--primary);
    }

    .sidebar-footer {
      padding: 1.2rem;
      border-top: 1px solid var(--dark-border);
      display: flex;
      align-items: center;
      justify-content: space-between;
    }

    /* Main Content Area */
    .main-wrapper {
      margin-left: var(--sidebar-width);
      flex: 1;
      display: flex;
      flex-direction: column;
      min-height: 100vh;
    }

    .top-header {
      height: 70px;
      background: rgba(30, 41, 59, 0.8);
      backdrop-filter: blur(8px);
      border-bottom: 1px solid var(--dark-border);
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 0 2rem;
      position: sticky;
      top: 0;
      z-index: 90;
    }

    .content-body {
      padding: 2rem;
      flex: 1;
    }

    /* Stats Grid */
    .stats-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
      gap: 1.2rem;
      margin-bottom: 2rem;
    }

    .stat-card {
      background: var(--dark-card);
      border: 1px solid var(--dark-border);
      border-radius: 16px;
      padding: 1.5rem;
      display: flex;
      align-items: center;
      gap: 18px;
    }

    .stat-icon {
      width: 52px;
      height: 52px;
      border-radius: 14px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.5rem;
    }

    .stat-icon.green { background: rgba(16, 185, 129, 0.15); color: var(--primary); }
    .stat-icon.blue { background: rgba(14, 165, 233, 0.15); color: var(--secondary); }
    .stat-icon.amber { background: rgba(245, 158, 11, 0.15); color: var(--warning); }
    .stat-icon.rose { background: rgba(239, 68, 68, 0.15); color: var(--danger); }

    .stat-info h3 {
      font-size: 1.6rem;
      font-weight: 700;
      color: #fff;
      line-height: 1.2;
    }

    .stat-info p {
      font-size: 0.85rem;
      color: var(--text-muted);
    }

    /* Data Table Card */
    .table-card {
      background: var(--dark-card);
      border: 1px solid var(--dark-border);
      border-radius: 18px;
      padding: 1.5rem;
      margin-bottom: 2rem;
    }

    .card-header-bar {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 1.2rem;
      flex-wrap: wrap;
      gap: 12px;
    }

    .card-title {
      font-size: 1.2rem;
      font-weight: 600;
      color: #fff;
      display: flex;
      align-items: center;
      gap: 10px;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      text-align: left;
    }

    th {
      padding: 14px 16px;
      font-size: 0.85rem;
      font-weight: 600;
      color: var(--text-muted);
      border-bottom: 1px solid var(--dark-border);
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }

    td {
      padding: 14px 16px;
      font-size: 0.92rem;
      border-bottom: 1px solid rgba(51, 65, 85, 0.5);
      vertical-align: middle;
    }

    tr:hover td {
      background: rgba(255, 255, 255, 0.02);
    }

    .badge-status {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      padding: 4px 10px;
      border-radius: 20px;
      font-size: 0.8rem;
      font-weight: 500;
    }

    .badge-success { background: rgba(16, 185, 129, 0.2); color: #34d399; }
    .badge-pending { background: rgba(245, 158, 11, 0.2); color: #fbbf24; }
    .badge-admin { background: rgba(14, 165, 233, 0.2); color: #38bdf8; }

    /* Modal Form */
    .modal-backdrop {
      position: fixed;
      inset: 0;
      background: rgba(0, 0, 0, 0.7);
      backdrop-filter: blur(4px);
      z-index: 1000;
      display: none;
      align-items: center;
      justify-content: center;
      padding: 20px;
    }

    .modal-container {
      background: var(--dark-card);
      border: 1px solid var(--dark-border);
      border-radius: 20px;
      width: 100%;
      max-width: 600px;
      max-height: 90vh;
      overflow-y: auto;
      padding: 2rem;
      position: relative;
    }

    .modal-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 1.5rem;
      border-bottom: 1px solid var(--dark-border);
      padding-bottom: 1rem;
    }

    .close-btn {
      background: none;
      border: none;
      color: var(--text-muted);
      font-size: 1.4rem;
      cursor: pointer;
    }
    .close-btn:hover { color: #fff; }

    /* Toast Notification */
    .toast-container {
      position: fixed;
      bottom: 24px;
      right: 24px;
      z-index: 99999;
      display: flex;
      flex-direction: column;
      gap: 10px;
    }

    .toast-item {
      background: #1e293b;
      color: #fff;
      padding: 12px 20px;
      border-radius: 12px;
      border-left: 4px solid var(--primary);
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.4);
      display: flex;
      align-items: center;
      gap: 10px;
      animation: slideIn 0.3s ease;
    }

    @keyframes slideIn {
      from { transform: translateX(100%); opacity: 0; }
      to { transform: translateX(0); opacity: 1; }
    }

    /* Responsive */
    @media (max-width: 900px) {
      .sidebar { transform: translateX(-100%); }
      .sidebar.open { transform: translateX(0); }
      .main-wrapper { margin-left: 0; }
    }
  </style>
</head>
<body>

  <!-- ==================== 1. MODAL LOGIN ==================== -->
  <div id="loginModal">
    <div class="login-box">
      <div class="login-logo">
        <span class="badge-icon"><i class="fa-solid fa-shield-halved"></i></span>
        <span>OPO ADMIN</span>
      </div>
      <p style="color: var(--text-muted); font-size: 0.9rem; margin-bottom: 1.8rem;">
        ระบบเข้าสู่ระบบสำหรับผู้ดูแลร้านค้า (เชื่อมต่อ XAMPP MySQL)
      </p>

      <form id="adminLoginForm" onsubmit="handleAdminLogin(event)">
        <div class="form-group">
          <label><i class="fa-solid fa-user"></i> ชื่อผู้ใช้ (Username / Email)</label>
          <input type="text" id="adminUser" class="form-control" placeholder="admin" value="admin" required>
        </div>
        <div class="form-group">
          <label><i class="fa-solid fa-lock"></i> รหัสผ่าน (Password)</label>
          <input type="password" id="adminPass" class="form-control" placeholder="admin1234" value="admin1234" required>
        </div>
        <button type="submit" class="btn btn-primary" style="width: 100%; padding: 12px; margin-top: 10px;">
          <i class="fa-solid fa-right-to-bracket"></i> เข้าสู่ระบบแอดมิน
        </button>
      </form>

      <div style="margin-top: 1.5rem; padding: 12px; background: rgba(255,255,255,0.03); border-radius: 10px; font-size: 0.8rem; color: #64748b; text-align: left;">
        <div><strong>🔑 รหัสผ่านเริ่มต้น:</strong></div>
        <div>User: <span style="color: var(--primary);">admin</span> / Pass: <span style="color: var(--primary);">admin1234</span></div>
      </div>

      <div style="margin-top: 1.2rem;">
        <a href="../index.html" style="color: var(--text-muted); text-decoration: none; font-size: 0.88rem;">
          <i class="fa-solid fa-arrow-left"></i> กลับไปหน้าร้านค้าหลัก
        </a>
      </div>
    </div>
  </div>

  <!-- ==================== 2. SIDEBAR ==================== -->
  <aside class="sidebar" id="sidebar">
    <div class="sidebar-header">
      <div class="badge-icon"><i class="fa-solid fa-bolt"></i></div>
      <div>
        <h4 style="font-weight: 700; line-height: 1.2;">OPO Mower</h4>
        <span style="font-size: 0.75rem; color: var(--primary);">Admin Management</span>
      </div>
    </div>

    <ul class="sidebar-nav">
      <li class="nav-item active" id="nav-dashboard">
        <a href="javascript:void(0)" onclick="switchTab('dashboard')">
          <i class="fa-solid fa-chart-pie"></i> แดชบอร์ดภาพรวม
        </a>
      </li>
      <li class="nav-item" id="nav-products">
        <a href="javascript:void(0)" onclick="switchTab('products')">
          <i class="fa-solid fa-boxes-stacked"></i> จัดการสินค้า
        </a>
      </li>
      <li class="nav-item" id="nav-orders">
        <a href="javascript:void(0)" onclick="switchTab('orders')">
          <i class="fa-solid fa-cart-flatbed"></i> รายการสั่งซื้อ
        </a>
      </li>
      <li class="nav-item" id="nav-users">
        <a href="javascript:void(0)" onclick="switchTab('users')">
          <i class="fa-solid fa-users-gear"></i> สมาชิก & บัญชีผู้ใช้
        </a>
      </li>
      <li class="nav-item">
        <a href="../index.html" target="_blank">
          <i class="fa-solid fa-store"></i> ดูหน้าร้านค้า (เปิดแท็บใหม่)
        </a>
      </li>
    </ul>

    <div class="sidebar-footer">
      <div style="display: flex; align-items: center; gap: 10px;">
        <i class="fa-solid fa-user-shield" style="color: var(--primary); font-size: 1.3rem;"></i>
        <div>
          <div id="adminNameDisplay" style="font-size: 0.85rem; font-weight: 600;">Admin</div>
          <span style="font-size: 0.75rem; color: #10b981;">Online (XAMPP)</span>
        </div>
      </div>
      <button onclick="handleAdminLogout()" class="btn btn-outline" style="padding: 6px 10px;" title="ออกจากระบบ">
        <i class="fa-solid fa-right-from-bracket" style="color: var(--danger);"></i>
      </button>
    </div>
  </aside>

  <!-- ==================== 3. MAIN CONTENT ==================== -->
  <div class="main-wrapper">
    <!-- Top Header -->
    <header class="top-header">
      <div style="display: flex; align-items: center; gap: 15px;">
        <h2 id="sectionTitle" style="font-size: 1.3rem; font-weight: 600;">แดชบอร์ดภาพรวม</h2>
      </div>

      <div style="display: flex; align-items: center; gap: 12px;">
        <button class="btn btn-outline" onclick="seedDefaultProducts()" title="รีเซ็ตและใส่สินค้ามาตรฐาน 6 รายการ">
          <i class="fa-solid fa-database" style="color: var(--secondary);"></i> นำเข้าสินค้าเริ่มต้น
        </button>
        <button class="btn btn-primary" onclick="openAddProductModal()">
          <i class="fa-solid fa-plus"></i> เพิ่มสินค้าใหม่
        </button>
      </div>
    </header>

    <!-- Content Body -->
    <main class="content-body">

      <!-- ================= TAB: DASHBOARD ================= -->
      <section id="tab-dashboard" class="content-section">
        <!-- Stats Cards -->
        <div class="stats-grid">
          <div class="stat-card">
            <div class="stat-icon green"><i class="fa-solid fa-box-open"></i></div>
            <div class="stat-info">
              <h3 id="statProducts">0</h3>
              <p>สินค้าในระบบ</p>
            </div>
          </div>
          <div class="stat-card">
            <div class="stat-icon blue"><i class="fa-solid fa-cart-shopping"></i></div>
            <div class="stat-info">
              <h3 id="statOrders">0</h3>
              <p>คำสั่งซื้อทั้งหมด</p>
            </div>
          </div>
          <div class="stat-card">
            <div class="stat-icon amber"><i class="fa-solid fa-clock"></i></div>
            <div class="stat-info">
              <h3 id="statPendingOrders">0</h3>
              <p>รอดำเนินการจัดส่ง</p>
            </div>
          </div>
          <div class="stat-card">
            <div class="stat-icon rose"><i class="fa-solid fa-users"></i></div>
            <div class="stat-info">
              <h3 id="statUsers">0</h3>
              <p>สมาชิกในระบบ</p>
            </div>
          </div>
        </div>

        <!-- Quick Info Bar -->
        <div class="table-card">
          <div class="card-header-bar">
            <div class="card-title"><i class="fa-solid fa-server" style="color: var(--primary);"></i> สถานะระบบ & การเชื่อมต่อ XAMPP</div>
            <span class="badge-status badge-success"><i class="fa-solid fa-circle-check"></i> XAMPP MySQL เชื่อมต่อปกติ</span>
          </div>
          <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; color: var(--text-muted); font-size: 0.9rem;">
            <div><strong>Host:</strong> 127.0.0.1</div>
            <div><strong>Database:</strong> opo_grass_cutter</div>
            <div><strong>Backend API:</strong> admin/api.php & conn.php</div>
            <div><strong>Server Time:</strong> <?php echo date('Y-m-d H:i'); ?></div>
          </div>
        </div>
      </section>

      <!-- ================= TAB: PRODUCTS ================= -->
      <section id="tab-products" class="content-section" style="display: none;">
        <div class="table-card">
          <div class="card-header-bar">
            <div class="card-title">
              <i class="fa-solid fa-boxes-stacked" style="color: var(--primary);"></i> รายการสินค้าทั้งหมด
            </div>
            <div style="display: flex; gap: 10px;">
              <input type="text" id="productSearchInput" class="form-control" placeholder="ค้นหาชื่อสินค้า..." onkeyup="filterProductsTable()" style="width: 220px; padding: 8px 12px;">
              <button class="btn btn-primary" onclick="openAddProductModal()">
                <i class="fa-solid fa-plus"></i> เพิ่มสินค้า
              </button>
            </div>
          </div>

          <div style="overflow-x: auto;">
            <table id="productsTable">
              <thead>
                <tr>
                  <th style="width: 60px;">รูปภาพ</th>
                  <th>ชื่อสินค้า / หมวดหมู่</th>
                  <th>ราคาปกติ / ขายจริง</th>
                  <th>สี / ป้ายสถานะ</th>
                  <th>กำลังไฟฟ้า / ใบตัด</th>
                  <th style="text-align: right;">จัดการ</th>
                </tr>
              </thead>
              <tbody id="productsTableBody">
                <tr><td colspan="6" style="text-align: center; color: var(--text-muted);">กำลังโหลดข้อมูลสินค้า...</td></tr>
              </tbody>
            </table>
          </div>
        </div>
      </section>

      <!-- ================= TAB: ORDERS ================= -->
      <section id="tab-orders" class="content-section" style="display: none;">
        <div class="table-card">
          <div class="card-header-bar">
            <div class="card-title">
              <i class="fa-solid fa-cart-flatbed" style="color: var(--secondary);"></i> รายการคำสั่งซื้อจากลูกค้า
            </div>
          </div>

          <div style="overflow-x: auto;">
            <table>
              <thead>
                <tr>
                  <th>เลขที่คำสั่งซื้อ</th>
                  <th>ข้อมูลพัสดุ & ขนส่ง</th>
                  <th>ลูกค้า / เบอร์โทร</th>
                  <th>ที่อยู่จัดส่ง</th>
                  <th>ยอดเงิน</th>
                  <th>สถานะจัดส่ง</th>
                  <th style="text-align: right;">การจัดการ</th>
                </tr>
              </thead>
              <tbody id="ordersTableBody">
                <tr><td colspan="7" style="text-align: center; color: var(--text-muted);">ไม่มีรายการคำสั่งซื้อในขณะนี้</td></tr>
              </tbody>
            </table>
          </div>
        </div>
      </section>

      <!-- ================= TAB: USERS ================= -->
      <section id="tab-users" class="content-section" style="display: none;">
        <div class="table-card">
          <div class="card-header-bar">
            <div class="card-title">
              <i class="fa-solid fa-users-gear" style="color: var(--warning);"></i> รายชื่อสมาชิกและผู้ดูแลระบบ
            </div>
          </div>

          <div style="overflow-x: auto;">
            <table>
              <thead>
                <tr>
                  <th>รหัสผู้ใช้</th>
                  <th>ชื่อ-นามสกุล</th>
                  <th>อีเมล</th>
                  <th>เบอร์โทรศัพท์</th>
                  <th>ระดับสิทธิ์ (Role)</th>
                  <th style="text-align: right;">จัดการสิทธิ์</th>
                </tr>
              </thead>
              <tbody id="usersTableBody">
                <tr><td colspan="6" style="text-align: center; color: var(--text-muted);">กำลังโหลดรายชื่อผู้ใช้...</td></tr>
              </tbody>
            </table>
          </div>
        </div>
      </section>

    </main>
  </div>

  <!-- ==================== 4. MODAL เพิ่ม / แก้ไขสินค้า ==================== -->
  <div class="modal-backdrop" id="productModal">
    <div class="modal-container">
      <div class="modal-header">
        <h3 id="modalProductTitle" style="color: #fff; font-size: 1.2rem;">เพิ่มสินค้าใหม่</h3>
        <button class="close-btn" onclick="closeProductModal()">&times;</button>
      </div>

      <form id="productForm" onsubmit="saveProduct(event)">
        <input type="hidden" id="prodId" value="0">

        <div class="form-group">
          <label>ชื่อสินค้า *</label>
          <input type="text" id="prodName" class="form-control" required placeholder="เช่น OPO PowerMow Pro 40V">
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
          <div class="form-group">
            <label>หมวดหมู่ (Category Key) *</label>
            <select id="prodCategory" class="form-control">
              <option value="push">push (แบบเข็น)</option>
              <option value="trimmer">trimmer (แบบสะพาย/ด้ามยาว)</option>
              <option value="robot">robot (หุ่นยนต์ตัดหญ้า)</option>
            </select>
          </div>
          <div class="form-group">
            <label>ชื่อหมวดภาษาไทย</label>
            <input type="text" id="prodCategoryName" class="form-control" placeholder="เช่น เครื่องตัดหญ้าแบบเข็นไร้สาย">
          </div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
          <div class="form-group">
            <label>ราคาขายจริง (บาท) *</label>
            <input type="number" id="prodPrice" class="form-control" required min="1" step="0.01" placeholder="8900">
          </div>
          <div class="form-group">
            <label>ราคาป้าย / ราคาเดิม (บาท)</label>
            <input type="number" id="prodOriginalPrice" class="form-control" min="0" step="0.01" placeholder="10500">
          </div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
          <div class="form-group">
            <label>ชื่อโทนสี</label>
            <input type="text" id="prodColorName" class="form-control" placeholder="เช่น Emerald Green (เขียวมรกต)">
          </div>
          <div class="form-group">
            <label>โค้ดสี HEX</label>
            <input type="text" id="prodColorHex" class="form-control" placeholder="#10b981" value="#10b981">
          </div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
          <div class="form-group">
            <label>ป้ายไฮไลท์ (Badge)</label>
            <input type="text" id="prodBadge" class="form-control" placeholder="เช่น ขายดีที่สุด, นวัตกรรมใหม่">
          </div>
          <div class="form-group">
            <label>ที่อยู่ไฟล์รูปภาพ (Path)</label>
            <input type="text" id="prodImage" class="form-control" placeholder="images/opo_lawn_mower_1_1788367996528.jpg" value="images/opo_lawn_mower_1_1788367996528.jpg">
          </div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
          <div class="form-group">
            <label>กำลังไฟฟ้า / แบตเตอรี่</label>
            <input type="text" id="prodPower" class="form-control" placeholder="เช่น 40V Lithium-Ion">
          </div>
          <div class="form-group">
            <label>ความกว้างใบมีด / หน้าตัด</label>
            <input type="text" id="prodDeckWidth" class="form-control" placeholder="เช่น 18 นิ้ว">
          </div>
        </div>

        <div class="form-group">
          <label>รายละเอียดสินค้า</label>
          <textarea id="prodDescription" class="form-control" rows="3" placeholder="ระบุคุณสมบัติเด่นของสินค้า..."></textarea>
        </div>

        <div style="display: flex; justify-content: flex-end; gap: 10px; margin-top: 1.5rem;">
          <button type="button" class="btn btn-outline" onclick="closeProductModal()">ยกเลิก</button>
          <button type="submit" class="btn btn-primary" id="saveProductBtn">
            <i class="fa-solid fa-floppy-disk"></i> บันทึกข้อมูล
          </button>
        </div>
      </form>
    </div>
  </div>

  <!-- Shipping & Tracking Edit Modal for Admin -->
  <div class="modal-overlay" id="shippingEditModal" style="display: none;">
    <div class="modal-card" style="max-width: 560px;">
      <div class="modal-header">
        <h3 class="modal-title">
          <i class="fa-solid fa-truck-fast" style="color: var(--primary);"></i> อัปเดตข้อมูลจัดส่ง & เลขพัสดุ (ส่งถึงไหนแล้ว)
        </h3>
        <button class="modal-close-btn" onclick="closeShippingEditModal()">&times;</button>
      </div>

      <form id="shippingEditForm" onsubmit="handleShippingEditSubmit(event)">
        <input type="hidden" id="shipEditId">

        <div class="form-group">
          <label>เลขที่คำสั่งซื้อ</label>
          <input type="text" id="shipEditOrderCode" class="form-control" readonly style="background:#f1f5f9; font-weight:700; color:var(--secondary);">
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
          <div class="form-group">
            <label>สถานะขั้นตอนจัดส่ง</label>
            <select id="shipEditStatus" class="form-control" required>
              <option value="pending">1. สั่งซื้อสำเร็จ (รอดำเนินการ)</option>
              <option value="packing">2. กำลังเตรียมพัสดุ & แพ็คสินค้า</option>
              <option value="shipped">3. บริษัทขนส่งเข้ารับพัสดุแล้ว</option>
              <option value="out_for_delivery">4. พนักงานกำลังนำจ่ายพัสดุ</option>
              <option value="completed">5. จัดส่งพัสดุสำเร็จเรียบร้อย</option>
              <option value="cancelled">ยกเลิกคำสั่งซื้อ</option>
            </select>
          </div>
          <div class="form-group">
            <label>บริษัทขนส่ง (Courier)</label>
            <select id="shipEditCourier" class="form-control">
              <option value="Flash Express">Flash Express</option>
              <option value="Kerry Express">Kerry Express</option>
              <option value="J&T Express">J&T Express</option>
              <option value="ไปรษณีย์ไทย EMS">ไปรษณีย์ไทย EMS</option>
              <option value="OPO Direct Delivery">OPO Direct Delivery</option>
            </select>
          </div>
        </div>

        <div class="form-group">
          <label>เลขพัสดุ (Tracking Number)</label>
          <input type="text" id="shipEditTrackingNumber" class="form-control" placeholder="เช่น TH981248902FL">
        </div>

        <div class="form-group">
          <label>ตำแหน่งล่าสุด / จุดตรวจเช็คของพัสดุ (ส่งถึงไหนแล้ว)</label>
          <input type="text" id="shipEditLocation" class="form-control" placeholder="เช่น ศูนย์กระจายสินค้าบางนา หรือ สาขาปลายทางบางใหญ่ กำลังนำจ่าย">
        </div>

        <div style="display: flex; justify-content: flex-end; gap: 10px; margin-top: 1.5rem;">
          <button type="button" class="btn btn-outline" onclick="closeShippingEditModal()">ยกเลิก</button>
          <button type="submit" class="btn btn-primary" id="saveShippingBtn">
            <i class="fa-solid fa-floppy-disk"></i> บันทึกข้อมูลจัดส่ง
          </button>
        </div>
      </form>
    </div>
  </div>

  <!-- Toast Container -->
  <div class="toast-container" id="toastContainer"></div>

  <!-- ==================== JAVASCRIPT ==================== -->
  <script>
    let globalProducts = [];
    let globalUsers = [];

    // Toast Alert
    function showToast(message, isError = false) {
      const container = document.getElementById('toastContainer');
      const item = document.createElement('div');
      item.className = 'toast-item';
      if (isError) item.style.borderLeftColor = 'var(--danger)';
      item.innerHTML = `<i class="fa-solid ${isError ? 'fa-triangle-exclamation' : 'fa-circle-check'}" style="color:${isError ? 'var(--danger)' : 'var(--primary)'};"></i> <span>${message}</span>`;
      container.appendChild(item);
      setTimeout(() => {
        item.style.opacity = '0';
        item.style.transform = 'translateY(10px)';
        setTimeout(() => item.remove(), 300);
      }, 3500);
    }

    // Tab Switcher
    function switchTab(tabId) {
      document.querySelectorAll('.content-section').forEach(sec => sec.style.display = 'none');
      document.querySelectorAll('.nav-item').forEach(nav => nav.classList.remove('active'));

      const target = document.getElementById('tab-' + tabId);
      const navTarget = document.getElementById('nav-' + tabId);
      if (target) target.style.display = 'block';
      if (navTarget) navTarget.classList.add('active');

      const titles = {
        'dashboard': 'แดชบอร์ดภาพรวม',
        'products': 'จัดการรายการสินค้า',
        'orders': 'รายการคำสั่งซื้อจากลูกค้า',
        'users': 'จัดการสมาชิกและสิทธิ์ระบบ'
      };
      document.getElementById('sectionTitle').innerText = titles[tabId] || 'ผู้ดูแลระบบ OPO';

      if (tabId === 'dashboard') loadStats();
      if (tabId === 'products') loadProducts();
      if (tabId === 'orders') loadOrders();
      if (tabId === 'users') loadUsers();
    }

    // Check Auth on Page Load
    async function checkAuth() {
      try {
        const res = await fetch('api.php?action=check_auth');
        const data = await res.json();
        if (data.success && data.isLoggedIn) {
          document.getElementById('loginModal').style.display = 'none';
          document.getElementById('adminNameDisplay').innerText = data.admin.name || 'Admin';
          loadStats();
          loadProducts();
        } else {
          document.getElementById('loginModal').style.display = 'flex';
        }
      } catch (err) {
        document.getElementById('loginModal').style.display = 'flex';
      }
    }

    // Handle Admin Login
    async function handleAdminLogin(e) {
      e.preventDefault();
      const username = document.getElementById('adminUser').value.trim();
      const password = document.getElementById('adminPass').value.trim();

      try {
        const res = await fetch('api.php?action=login', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ username, password })
        });
        const data = await res.json();

        if (data.success) {
          showToast('เข้าสู่ระบบผู้ดูแลระบบสำเร็จ!');
          document.getElementById('loginModal').style.display = 'none';
          document.getElementById('adminNameDisplay').innerText = data.admin.name || 'Admin';
          loadStats();
          loadProducts();
        } else {
          showToast(data.message || 'รหัสผ่านไม่ถูกต้อง', true);
        }
      } catch (err) {
        showToast('เกิดข้อผิดพลาดในการเชื่อมต่อเซิร์ฟเวอร์ XAMPP', true);
      }
    }

    // Handle Admin Logout
    async function handleAdminLogout() {
      if (!confirm('คุณต้องการออกจากระบบ Admin หรือไม่?')) return;
      try {
        await fetch('api.php?action=logout');
      } catch (err) {}
      window.location.reload();
    }

    // Load Stats
    async function loadStats() {
      try {
        const res = await fetch('api.php?action=stats');
        const data = await res.json();
        if (data.success && data.stats) {
          document.getElementById('statProducts').innerText = data.stats.products || 0;
          document.getElementById('statOrders').innerText = data.stats.orders || 0;
          document.getElementById('statPendingOrders').innerText = data.stats.pendingOrders || 0;
          document.getElementById('statUsers').innerText = data.stats.users || 0;
        }
      } catch (err) {
        console.error(err);
      }
    }

    // Load Products
    async function loadProducts() {
      const tbody = document.getElementById('productsTableBody');
      try {
        const res = await fetch('api.php?action=products_list');
        const data = await res.json();
        if (data.success && Array.isArray(data.products)) {
          globalProducts = data.products;
          renderProducts(globalProducts);
        } else {
          tbody.innerHTML = `<tr><td colspan="6" style="text-align:center; color:var(--text-muted); padding:30px;">ยังไม่มีสินค้าในฐานข้อมูล กด "นำเข้าสินค้าเริ่มต้น" ด้านบนเพื่อเริ่มใช้งาน</td></tr>`;
        }
      } catch (err) {
        tbody.innerHTML = `<tr><td colspan="6" style="text-align:center; color:var(--danger); padding:30px;">ไม่สามารถดึงข้อมูลสินค้าได้ กรุณาตรวจสอบ MySQL ใน XAMPP</td></tr>`;
      }
    }

    // Render Products Table
    function renderProducts(products) {
      const tbody = document.getElementById('productsTableBody');
      if (products.length === 0) {
        tbody.innerHTML = `<tr><td colspan="6" style="text-align:center; color:var(--text-muted); padding:30px;">ยังไม่มีสินค้าในระบบ</td></tr>`;
        return;
      }

      tbody.innerHTML = products.map(p => {
        const imgPath = p.image.startsWith('http') || p.image.startsWith('../') ? p.image : ('../' + p.image);
        return `
          <tr>
            <td>
              <img src="${imgPath}" alt="${p.name}" style="width: 44px; height: 44px; object-fit: cover; border-radius: 8px; border: 1px solid var(--dark-border);">
            </td>
            <td>
              <strong style="color: #fff; font-size: 0.95rem;">${p.name}</strong>
              <div style="font-size: 0.8rem; color: var(--text-muted);">${p.categoryName || p.category}</div>
            </td>
            <td>
              <div style="color: var(--primary); font-weight: 600;">฿${Number(p.price).toLocaleString()}</div>
              ${p.originalPrice > p.price ? `<div style="font-size: 0.78rem; text-decoration: line-through; color: var(--text-muted);">฿${Number(p.originalPrice).toLocaleString()}</div>` : ''}
            </td>
            <td>
              <div style="display: flex; align-items: center; gap: 6px;">
                <span style="display:inline-block; width:12px; height:12px; border-radius:50%; background-color:${p.colorHex || '#10b981'};"></span>
                <span style="font-size: 0.82rem;">${p.colorName || '-'}</span>
              </div>
              ${p.badge ? `<span class="badge-status badge-success" style="margin-top:4px; font-size:0.75rem;">${p.badge}</span>` : ''}
            </td>
            <td>
              <div style="font-size: 0.85rem;">⚡ ${p.power || '-'}</div>
              <div style="font-size: 0.8rem; color: var(--text-muted);">✂️ ${p.deckWidth || '-'}</div>
            </td>
            <td style="text-align: right;">
              <button class="btn btn-outline" style="padding: 6px 12px; font-size: 0.85rem;" onclick="openEditProductModal(${p.id})">
                <i class="fa-solid fa-pen-to-square"></i> แก้ไข
              </button>
              <button class="btn btn-danger" style="padding: 6px 12px; font-size: 0.85rem; margin-left: 6px;" onclick="deleteProduct(${p.id}, '${p.name}')">
                <i class="fa-solid fa-trash-can"></i>
              </button>
            </td>
          </tr>
        `;
      }).join('');
    }

    // Filter Products
    function filterProductsTable() {
      const q = document.getElementById('productSearchInput').value.toLowerCase();
      const filtered = globalProducts.filter(p => p.name.toLowerCase().includes(q) || (p.categoryName && p.categoryName.toLowerCase().includes(q)));
      renderProducts(filtered);
    }

    // Product Modal Handlers
    function openAddProductModal() {
      document.getElementById('modalProductTitle').innerText = 'เพิ่มสินค้าใหม่';
      document.getElementById('prodId').value = '0';
      document.getElementById('prodName').value = '';
      document.getElementById('prodCategory').value = 'push';
      document.getElementById('prodCategoryName').value = 'เครื่องตัดหญ้าแบบเข็นไร้สาย';
      document.getElementById('prodPrice').value = '';
      document.getElementById('prodOriginalPrice').value = '';
      document.getElementById('prodColorName').value = 'Emerald Green (เขียวมรกต)';
      document.getElementById('prodColorHex').value = '#10b981';
      document.getElementById('prodBadge').value = 'สินค้าใหม่';
      document.getElementById('prodImage').value = 'images/opo_lawn_mower_1_1788367996528.jpg';
      document.getElementById('prodPower').value = '40V Lithium-Ion';
      document.getElementById('prodDeckWidth').value = '18 นิ้ว';
      document.getElementById('prodDescription').value = '';
      document.getElementById('productModal').style.display = 'flex';
    }

    function openEditProductModal(id) {
      const p = globalProducts.find(item => item.id === id);
      if (!p) return;
      document.getElementById('modalProductTitle').innerText = 'แก้ไขสินค้า: ' + p.name;
      document.getElementById('prodId').value = p.id;
      document.getElementById('prodName').value = p.name;
      document.getElementById('prodCategory').value = p.category || 'push';
      document.getElementById('prodCategoryName').value = p.categoryName || '';
      document.getElementById('prodPrice').value = p.price;
      document.getElementById('prodOriginalPrice').value = p.originalPrice || '';
      document.getElementById('prodColorName').value = p.colorName || '';
      document.getElementById('prodColorHex').value = p.colorHex || '#10b981';
      document.getElementById('prodBadge').value = p.badge || '';
      document.getElementById('prodImage').value = p.image || '';
      document.getElementById('prodPower').value = p.power || '';
      document.getElementById('prodDeckWidth').value = p.deckWidth || '';
      document.getElementById('prodDescription').value = p.description || '';
      document.getElementById('productModal').style.display = 'flex';
    }

    function closeProductModal() {
      document.getElementById('productModal').style.display = 'none';
    }

    // Save Product
    async function saveProduct(e) {
      e.preventDefault();
      const payload = {
        id: parseInt(document.getElementById('prodId').value) || 0,
        name: document.getElementById('prodName').value.trim(),
        category: document.getElementById('prodCategory').value,
        categoryName: document.getElementById('prodCategoryName').value.trim(),
        price: parseFloat(document.getElementById('prodPrice').value),
        originalPrice: parseFloat(document.getElementById('prodOriginalPrice').value) || 0,
        colorName: document.getElementById('prodColorName').value.trim(),
        colorHex: document.getElementById('prodColorHex').value.trim(),
        badge: document.getElementById('prodBadge').value.trim(),
        image: document.getElementById('prodImage').value.trim(),
        power: document.getElementById('prodPower').value.trim(),
        deckWidth: document.getElementById('prodDeckWidth').value.trim(),
        description: document.getElementById('prodDescription').value.trim()
      };

      try {
        const res = await fetch('api.php?action=product_save', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify(payload)
        });
        const data = await res.json();
        if (data.success) {
          showToast(data.message || 'บันทึกข้อมูลเรียบร้อยแล้ว');
          closeProductModal();
          loadProducts();
          loadStats();
        } else {
          showToast(data.message || 'เกิดข้อผิดพลาดในการบันทึก', true);
        }
      } catch (err) {
        showToast('ไม่สามารถส่งคำขอไปยังเซิร์ฟเวอร์ได้', true);
      }
    }

    // Delete Product
    async function deleteProduct(id, name) {
      if (!confirm(`คุณต้องการลบสินค้า "${name}" ออกจากระบบหรือไม่?`)) return;
      try {
        const res = await fetch('api.php?action=product_delete', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ id })
        });
        const data = await res.json();
        if (data.success) {
          showToast('ลบสินค้าเรียบร้อย');
          loadProducts();
          loadStats();
        } else {
          showToast(data.message || 'เกิดข้อผิดพลาด', true);
        }
      } catch (err) {
        showToast('เกิดข้อผิดพลาดในการลบสินค้า', true);
      }
    }

    // Seed Default Products
    async function seedDefaultProducts() {
      if (!confirm('คุณต้องการนำเข้า/รีเซ็ตสินค้าตัวอย่างเริ่มต้น 6 รายการลงสู่ฐานข้อมูล MySQL ใช่หรือไม่?')) return;
      try {
        const res = await fetch('api.php?action=seed_default_products');
        const data = await res.json();
        if (data.success) {
          showToast('🎉 ' + data.message);
          loadProducts();
          loadStats();
        } else {
          showToast(data.message || 'ล้มเหลว', true);
        }
      } catch (err) {
        showToast('เกิดข้อผิดพลาดในการนำเข้าสินค้า', true);
      }
    }

    let globalOrders = [];

    // Load Orders with Full Shipping & Tracking Info
    async function loadOrders() {
      const tbody = document.getElementById('ordersTableBody');
      try {
        const res = await fetch('api.php?action=orders_list');
        const data = await res.json();
        if (data.success && data.orders && data.orders.length > 0) {
          globalOrders = data.orders;
          tbody.innerHTML = data.orders.map(o => {
            const statusBadges = {
              pending: { class: 'badge-pending', label: '1. รอดำเนินการ' },
              packing: { class: 'badge-pending', label: '2. กำลังแพ็คพัสดุ' },
              shipped: { class: 'badge-pending', label: '3. ส่งมอบขนส่ง' },
              processing: { class: 'badge-pending', label: '3. กำลังจัดส่ง' },
              out_for_delivery: { class: 'badge-pending', label: '4. กำลังนำจ่าย' },
              completed: { class: 'badge-success', label: '5. จัดส่งสำเร็จ' },
              cancelled: { class: 'badge-danger', label: 'ยกเลิก' }
            };
            const sInfo = statusBadges[o.status] || { class: 'badge-pending', label: o.statusLabel || o.status };

            return `
              <tr>
                <td>
                  <strong style="color:var(--secondary); font-size:0.95rem;">${o.orderCode}</strong>
                  <div style="font-size:0.75rem; color:var(--text-muted);"><i class="fa-regular fa-clock"></i> ${o.createdAt}</div>
                </td>
                <td>
                  <div style="display:flex; align-items:center; gap:6px; font-weight:600; font-size:0.84rem; color:#0f172a;">
                    <i class="fa-solid fa-truck-fast" style="color:var(--primary);"></i> ${o.courier || 'Flash Express'}
                  </div>
                  <div style="font-size:0.82rem; font-family:monospace; color:#2563eb; margin:2px 0;">
                    ${o.trackingNumber ? `<code>${o.trackingNumber}</code>` : '<span style="color:#94a3b8; font-size:0.75rem;">(รอเลขพัสดุ)</span>'}
                  </div>
                  <div style="font-size:0.75rem; color:#64748b; max-width:210px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;" title="${o.currentLocation}">
                    <i class="fa-solid fa-location-dot" style="color:#ef4444;"></i> ${o.currentLocation || 'OPO Express Hub'}
                  </div>
                </td>
                <td>
                  <strong>${o.customerName}</strong>
                  <div style="font-size:0.8rem; color:var(--text-muted);"><i class="fa-solid fa-phone"></i> ${o.customerPhone}</div>
                </td>
                <td style="max-width:200px; font-size:0.82rem; line-height:1.4;">${o.customerAddress}</td>
                <td>
                  <strong style="color:var(--primary);">฿${Number(o.totalAmount).toLocaleString()}</strong>
                  <div style="font-size:0.72rem; color:var(--text-muted);">${o.paymentLabel || o.paymentMethod}</div>
                </td>
                <td><span class="badge-status ${sInfo.class}">${sInfo.label}</span></td>
                <td style="text-align:right;">
                  <div style="display:inline-flex; align-items:center; gap:6px;">
                    <select onchange="updateOrderStatus(${o.id}, this.value)" class="form-control" style="width:auto; display:inline-block; padding:4px 6px; font-size:0.8rem;">
                      <option value="pending" ${o.status === 'pending' ? 'selected' : ''}>1. รอดำเนินการ</option>
                      <option value="packing" ${o.status === 'packing' ? 'selected' : ''}>2. กำลังแพ็ค</option>
                      <option value="shipped" ${o.status === 'shipped' || o.status === 'processing' ? 'selected' : ''}>3. ขนส่งรับแล้ว</option>
                      <option value="out_for_delivery" ${o.status === 'out_for_delivery' ? 'selected' : ''}>4. กำลังนำส่ง</option>
                      <option value="completed" ${o.status === 'completed' ? 'selected' : ''}>5. ส่งสำเร็จ</option>
                      <option value="cancelled" ${o.status === 'cancelled' ? 'selected' : ''}>ยกเลิก</option>
                    </select>
                    <button class="btn btn-sm btn-outline" onclick="openShippingEditModal(${o.id})" title="แก้ไขขนส่ง/เลขพัสดุ/จุดส่งถึงไหนแล้ว" style="padding: 4px 8px; font-size: 0.8rem;">
                      <i class="fa-solid fa-pen-to-square"></i>
                    </button>
                  </div>
                </td>
              </tr>
            `;
          }).join('');
        } else {
          tbody.innerHTML = `<tr><td colspan="7" style="text-align:center; color:var(--text-muted); padding:30px;">ยังไม่มีคำสั่งซื้อเข้ามาในระบบ</td></tr>`;
        }
      } catch (err) {
        tbody.innerHTML = `<tr><td colspan="7" style="text-align:center; color:var(--text-muted); padding:30px;">ไม่มีข้อมูลคำสั่งซื้อ</td></tr>`;
      }
    }

    async function updateOrderStatus(id, status) {
      try {
        const res = await fetch('api.php?action=order_update_status', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ id, status })
        });
        const data = await res.json();
        if (data.success) {
          showToast('อัปเดตสถานะคำสั่งซื้อเรียบร้อย');
          loadOrders();
          loadStats();
        } else {
          showToast(data.message || 'เกิดข้อผิดพลาด', true);
        }
      } catch (err) {
        showToast('ไม่สามารถอัปเดตสถานะได้', true);
      }
    }

    // Shipping & Tracking Edit Modal Handlers
    function openShippingEditModal(orderId) {
      const order = globalOrders.find(o => o.id === orderId);
      if (!order) return;

      document.getElementById('shipEditId').value = order.id;
      document.getElementById('shipEditOrderCode').value = `#${order.orderCode} - ${order.customerName}`;
      document.getElementById('shipEditStatus').value = order.status || 'pending';
      document.getElementById('shipEditCourier').value = order.courier || 'Flash Express';
      document.getElementById('shipEditTrackingNumber').value = order.trackingNumber || '';
      document.getElementById('shipEditLocation').value = order.currentLocation || 'ศูนย์กระจายสินค้า OPO Express Hub';

      document.getElementById('shippingEditModal').style.display = 'flex';
    }

    function closeShippingEditModal() {
      document.getElementById('shippingEditModal').style.display = 'none';
    }

    async function handleShippingEditSubmit(event) {
      event.preventDefault();
      const id = parseInt(document.getElementById('shipEditId').value);
      const status = document.getElementById('shipEditStatus').value;
      const courier = document.getElementById('shipEditCourier').value.trim();
      const trackingNumber = document.getElementById('shipEditTrackingNumber').value.trim();
      const currentLocation = document.getElementById('shipEditLocation').value.trim();

      const btn = document.getElementById('saveShippingBtn');
      const originalText = btn.innerHTML;
      btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> กำลังบันทึก...';
      btn.disabled = true;

      try {
        const res = await fetch('api.php?action=order_update_status', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ id, status, courier, trackingNumber, currentLocation })
        });
        const data = await res.json();
        if (data.success) {
          showToast('บันทึกข้อมูลการจัดส่งและพิกัดพัสดุเรียบร้อยแล้ว');
          closeShippingEditModal();
          loadOrders();
          loadStats();
        } else {
          showToast(data.message || 'บันทึกไม่สำเร็จ', true);
        }
      } catch (err) {
        showToast('เกิดข้อผิดพลาดในการเชื่อมต่อเซิร์ฟเวอร์', true);
      } finally {
        btn.innerHTML = originalText;
        btn.disabled = false;
      }
    }

    // Load Users
    async function loadUsers() {
      const tbody = document.getElementById('usersTableBody');
      try {
        const res = await fetch('api.php?action=users_list');
        const data = await res.json();
        if (data.success && data.users && data.users.length > 0) {
          globalUsers = data.users;
          tbody.innerHTML = data.users.map(u => `
            <tr>
              <td><code>${u.user_id || u.id}</code></td>
              <td><strong>${u.name}</strong></td>
              <td>${u.email}</td>
              <td>${u.phone || '-'}</td>
              <td>
                <span class="badge-status ${u.role === 'admin' ? 'badge-admin' : 'badge-success'}">
                  <i class="fa-solid ${u.role === 'admin' ? 'fa-shield-halved' : 'fa-user'}"></i> ${u.role.toUpperCase()}
                </span>
              </td>
              <td style="text-align:right;">
                <button class="btn btn-outline" style="padding:4px 8px; font-size:0.8rem;" onclick="toggleUserRole(${u.id}, '${u.role === 'admin' ? 'user' : 'admin'}')">
                  ${u.role === 'admin' ? 'ลดเป็น User' : 'ตั้งเป็น Admin'}
                </button>
              </td>
            </tr>
          `).join('');
        } else {
          tbody.innerHTML = `<tr><td colspan="6" style="text-align:center; color:var(--text-muted); padding:30px;">ยังไม่มีสมาชิกในตาราง users</td></tr>`;
        }
      } catch (err) {
        tbody.innerHTML = `<tr><td colspan="6" style="text-align:center; color:var(--text-muted); padding:30px;">ไม่สามารถดึงข้อมูลสมาชิกได้</td></tr>`;
      }
    }

    async function toggleUserRole(id, newRole) {
      try {
        const res = await fetch('api.php?action=user_update_role', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ id, role: newRole })
        });
        const data = await res.json();
        if (data.success) {
          showToast('ปรับปรุงสิทธิ์เรียบร้อย');
          loadUsers();
        }
      } catch (err) {
        showToast('เกิดข้อผิดพลาดในการปรับสิทธิ์', true);
      }
    }

    // Init
    document.addEventListener('DOMContentLoaded', () => {
      checkAuth();
    });
  </script>
</body>
</html>
