// Product Data (Dynamic from MySQL Database)
let products = [
  {
    id: 1,
    name: "OPO PowerMow Pro 40V",
    category: "push",
    categoryName: "เครื่องตัดหญ้าแบบเข็นไร้สาย",
    colorName: "Emerald Green (เขียวมรกต)",
    colorHex: "#10b981",
    price: 8900,
    originalPrice: 10500,
    badge: "ขายดีที่สุด",
    badgeColor: "#10b981",
    image: "images/opo_lawn_mower_1_1788367996528.jpg",
    filterClass: "prod-color-green",
    power: "40V Lithium-Ion",
    deckWidth: "18 นิ้ว",
    description: "สีเขียวมรกต พลังตัดสูง น้ำหนักเบา ปรับระดับความสูงการตัดได้ 5 ระดับ เหมาะกับสวนขนาดใหญ่"
  },
  {
    id: 2,
    name: "OPO GrassTrimmer 20V",
    category: "trimmer",
    categoryName: "เครื่องตัดหญ้าแบบสะพาย/ตัดขอบ",
    colorName: "Lime Green (เขียวมะนาว)",
    colorHex: "#84cc16",
    price: 3200,
    originalPrice: 3900,
    badge: "ใช้งานง่าย",
    badgeColor: "#84cc16",
    image: "images/opo_lawn_mower_2_1788368012502.jpg",
    filterClass: "prod-color-lime",
    power: "20V Lithium-Ion",
    deckWidth: "12 นิ้ว",
    description: "สีเขียวสดใส ออกแบบตามหลักสรีรศาสตร์ ตัดขอบสนามและพื้นที่แคบได้อย่างเรียบเนียน"
  },
  {
    id: 3,
    name: "OPO RoboMow Smart X5",
    category: "robot",
    categoryName: "หุ่นยนต์ตัดหญ้าอัตโนมัติ",
    colorName: "Cyber Orange & Forest (ส้ม-เขียวเข้ม)",
    colorHex: "#f97316",
    price: 24900,
    originalPrice: 28900,
    badge: "นวัตกรรมล่าสุด",
    badgeColor: "#f97316",
    image: "images/opo_lawn_mower_3_1788368032531.jpg",
    filterClass: "prod-color-forest-orange",
    power: "ระบบชาร์จอัตโนมัติ",
    deckWidth: "ระบบ Smart Sensor",
    description: "ตัวเครื่องโทนเข้มตัดไฮไลต์สีส้มพรีเมียม ควบคุมผ่านมือถือ เดินตัดอัตโนมัติ เงียบ ไร้ฝุ่นควัน"
  },
  {
    id: 4,
    name: "OPO UltraClean 58V Heavy-Duty",
    category: "push",
    categoryName: "เครื่องตัดหญ้าแบบเข็นพลังงานสูง",
    colorName: "Ruby Red & Onyx (แดงทับทิม-ดำด้าน)",
    colorHex: "#ef4444",
    price: 13500,
    originalPrice: 15900,
    badge: "ทนทานพิเศษ",
    badgeColor: "#ef4444",
    image: "images/opo_lawn_mower_4_1788368047861.jpg",
    filterClass: "prod-color-red",
    power: "58V Brushless Motor",
    deckWidth: "21 นิ้ว",
    description: "สีแดงสปอร์ตทรงพลัง มอเตอร์ Brushless มาพร้อมถุงเก็บหญ้าจุ 60 ลิตร ตัดหญ้ารกได้อย่างสบาย"
  },
  {
    id: 5,
    name: "OPO CompactLite 18V YelloTrim",
    category: "trimmer",
    categoryName: "เครื่องตัดหญ้าด้ามยาวไร้สาย",
    colorName: "Solar Yellow (เหลืองโซลาร์)",
    colorHex: "#eab308",
    price: 2690,
    originalPrice: 3100,
    badge: "น้ำหนักเบา",
    badgeColor: "#eab308",
    image: "images/opo_lawn_mower_2_1788368012502.jpg",
    filterClass: "prod-color-yellow",
    power: "18V Battery",
    deckWidth: "10 นิ้ว",
    description: "สีเหลืองสว่างสดใส หนักเพียง 2.1 กก. ผู้สูงอายุและผู้หญิงใช้งานได้อย่างสบาย ถอดเก็บง่าย"
  },
  {
    id: 6,
    name: "OPO RoboMow Lite CyberBlue",
    category: "robot",
    categoryName: "หุ่นยนต์ตัดหญ้าสำหรับบ้านพักอาศัย",
    colorName: "Electric Cyan Blue (ฟ้าไซเบอร์)",
    colorHex: "#06b6d4",
    price: 16900,
    originalPrice: 19500,
    badge: "คุ้มค่า",
    badgeColor: "#06b6d4",
    image: "images/opo_lawn_mower_3_1788368032531.jpg",
    filterClass: "prod-color-blue",
    power: "ระบบแท่นชาร์จ",
    deckWidth: "พื้นที่สูงสุด 300 ตร.ม.",
    description: "สีฟ้าเมทัลลิกสุดล้ำสมัย รุ่นเริ่มต้นสำหรับสวนขนาดเล็ก เดินตัดอัตโนมัติ หลบสิ่งกีดขวางแม่นยำ"
  }
];

// Cart State: Array of { product: productObj, quantity: number }
let cart = [];
let currentUser = null;

// Initialize Page
document.addEventListener("DOMContentLoaded", () => {
  fetchProductsFromDB();
  loadCartFromStorage();
  checkLoggedInUser();
  startPromoCountdown();
  
  // Handle initial page routing from URL Hash (e.g. #products, #login, #quiz)
  handleHashNavigation();
  window.addEventListener("hashchange", handleHashNavigation);

  logEmulator("SYSTEM", "Initialized OPO Multi-Page Web App.");
});

// ดึงรายการสินค้าจาก MySQL Database ผ่าน products_api.php
async function fetchProductsFromDB() {
  try {
    const res = await fetch("products_api.php?action=list");
    const data = await res.json();
    if (data.success && Array.isArray(data.products) && data.products.length > 0) {
      products = data.products;
      logEmulator("DB_PRODUCTS", `Loaded ${products.length} products from MySQL.`);
    }
  } catch (err) {
    console.warn("Using offline products cache:", err);
  }
  renderProducts(products);
}

// Multi-Page Navigation Router
function navigateToPage(pageId) {
  const pages = document.querySelectorAll(".page-view");
  pages.forEach(p => p.classList.remove("active"));

  const targetPage = document.getElementById(`page-${pageId}`);
  if (targetPage) {
    targetPage.classList.add("active");
  } else {
    // Fallback to home page
    const homePage = document.getElementById("page-home");
    if (homePage) homePage.classList.add("active");
    pageId = "home";
  }

  // Update navbar active state
  const navLinks = document.querySelectorAll(".nav-links a");
  navLinks.forEach(link => {
    const pageAttr = link.getAttribute("data-page");
    if (pageAttr === pageId) {
      link.classList.add("active");
    } else {
      link.classList.remove("active");
    }
  });

  // Scroll to top
  window.scrollTo({ top: 0, behavior: "smooth" });

  // Update hash without jump
  if (window.location.hash !== `#${pageId}`) {
    history.pushState(null, null, `#${pageId}`);
  }

  logEmulator("NAVIGATE", `Navigated to page: [${pageId}]`);
}

function handleHashNavigation() {
  const hash = window.location.hash.replace("#", "").trim();
  if (hash) {
    navigateToPage(hash);
  } else {
    navigateToPage("home");
  }
}

// Switch between Login and Register on the dedicated Auth page
function switchAuthPageTab(mode) {
  const loginForm = document.getElementById("pageLoginForm");
  const registerForm = document.getElementById("pageRegisterForm");
  const tabBtns = document.querySelectorAll(".auth-tab-btn");

  if (mode === 'login') {
    if (loginForm) loginForm.style.display = "block";
    if (registerForm) registerForm.style.display = "none";
    if (tabBtns[0]) tabBtns[0].classList.add("active");
    if (tabBtns[1]) tabBtns[1].classList.remove("active");
  } else {
    if (loginForm) loginForm.style.display = "none";
    if (registerForm) registerForm.style.display = "block";
    if (tabBtns[0]) tabBtns[0].classList.remove("active");
    if (tabBtns[1]) tabBtns[1].classList.add("active");
  }
}

// Video Controls: เปิด-ปิด / เล่น-หยุด วิดีโอจริง
let isPromoVideoPlaying = true;
let isPromoVideoVisible = true;
const defaultPromoGifSrc = "video/opo_promo_video.gif";

// ฟังก์ชัน Freeze Frame จาก GIF โดยใช้ HTML5 Canvas
function togglePromoVideoPlayback() {
  const videoImg = document.getElementById("opoPromoVideoMedia");
  const canvas = document.getElementById("opoPromoVideoCanvas");
  const playIcon = document.getElementById("toggleVideoPlayIcon");
  const playText = document.getElementById("toggleVideoPlayText");
  const centerPlayOverlay = document.getElementById("videoCenterPlayOverlay");

  if (!videoImg || !canvas) return;

  if (isPromoVideoPlaying) {
    // 1. กดหยุด (Pause): แคปภาพจาก image ปัจจุบันลง Canvas
    const rect = videoImg.getBoundingClientRect();
    const width = videoImg.naturalWidth || rect.width || 600;
    const height = videoImg.naturalHeight || rect.height || 600;

    canvas.width = width;
    canvas.height = height;

    const ctx = canvas.getContext("2d");
    try {
      ctx.drawImage(videoImg, 0, 0, width, height);
      videoImg.style.display = "none";
      canvas.style.display = "block";
    } catch (err) {
      console.warn("Canvas capture fallback:", err);
      videoImg.style.filter = "grayscale(30%)";
    }

    isPromoVideoPlaying = false;
    if (playIcon) playIcon.className = "fa-solid fa-play";
    if (playText) playText.innerText = "เล่นวิดีโอ";
    if (centerPlayOverlay) centerPlayOverlay.style.display = "flex";
  } else {
    // 2. กดเล่นต่อ (Resume Play): สลับกลับมาแสดง GIF เคลื่อนไหว
    canvas.style.display = "none";
    videoImg.style.display = "block";
    videoImg.style.filter = "none";
    // รีเซ็ต source เพื่อให้ GIF ทำงานต่ออย่างราบรื่น
    videoImg.src = defaultPromoGifSrc + "?play=" + Date.now();

    isPromoVideoPlaying = true;
    if (playIcon) playIcon.className = "fa-solid fa-pause";
    if (playText) playText.innerText = "หยุดชั่วคราว";
    if (centerPlayOverlay) centerPlayOverlay.style.display = "none";
  }
}

// ฟังก์ชัน เปิด/ปิด (ซ่อน/แสดง) หน้าต่างวิดีโอ
function togglePromoVideoVisibility() {
  const videoWrapper = document.getElementById("videoDisplayWrapper");
  const videoOffPlaceholder = document.getElementById("videoOffPlaceholder");
  const eyeIcon = document.getElementById("toggleVideoEyeIcon");
  const eyeText = document.getElementById("toggleVideoEyeText");

  if (!videoWrapper || !videoOffPlaceholder) return;

  isPromoVideoVisible = !isPromoVideoVisible;

  if (isPromoVideoVisible) {
    videoWrapper.style.display = "block";
    videoOffPlaceholder.style.display = "none";
    if (eyeIcon) eyeIcon.className = "fa-solid fa-video-slash";
    if (eyeText) eyeText.innerText = "ปิดวิดีโอ";
  } else {
    videoWrapper.style.display = "none";
    videoOffPlaceholder.style.display = "flex";
    if (eyeIcon) eyeIcon.className = "fa-solid fa-video";
    if (eyeText) eyeText.innerText = "เปิดวิดีโอ";
  }
}

// สลับการมองเห็นรหัสผ่าน (Show / Hide Password)
function togglePasswordVisibility(inputId, btn) {
  const input = document.getElementById(inputId);
  if (!input) return;
  const icon = btn.querySelector("i");
  if (input.type === "password") {
    input.type = "text";
    if (icon) icon.className = "fa-regular fa-eye-slash";
  } else {
    input.type = "password";
    if (icon) icon.className = "fa-regular fa-eye";
  }
}

// Modal เพิ่มสินค้า
function openAddProductModal() {
  const modal = document.getElementById("addProductModal");
  if (modal) modal.classList.add("active");
}

function closeAddProductModal() {
  const modal = document.getElementById("addProductModal");
  if (modal) modal.classList.remove("active");
}

function handleCategoryChange(cat) {
  const colorInput = document.getElementById("newProdColorName");
  const powerInput = document.getElementById("newProdPower");
  const deckInput = document.getElementById("newProdDeckWidth");
  const imgSelect = document.getElementById("newProdImage");

  if (cat === "push") {
    if (colorInput) colorInput.value = "Emerald Green (เขียวมรกต)";
    if (powerInput) powerInput.value = "40V Lithium-Ion";
    if (deckInput) deckInput.value = "18 นิ้ว";
    if (imgSelect) imgSelect.value = "images/opo_lawn_mower_1_1788367996528.jpg";
  } else if (cat === "trimmer") {
    if (colorInput) colorInput.value = "Lime Green (เขียวมะนาว)";
    if (powerInput) powerInput.value = "20V Lithium-Ion";
    if (deckInput) deckInput.value = "12 นิ้ว";
    if (imgSelect) imgSelect.value = "images/opo_lawn_mower_2_1788368012502.jpg";
  } else if (cat === "robot") {
    if (colorInput) colorInput.value = "Cyber Orange & Forest (ส้ม-เขียวเข้ม)";
    if (powerInput) powerInput.value = "ระบบชาร์จอัตโนมัติ";
    if (deckInput) deckInput.value = "ระบบ Smart Sensor";
    if (imgSelect) imgSelect.value = "images/opo_lawn_mower_3_1788368032531.jpg";
  }
}

// ฟังก์ชันบันทึกการเพิ่มสินค้าใหม่
async function handleAddProductSubmit(e) {
  e.preventDefault();
  const name = document.getElementById("newProdName").value.trim();
  const category = document.getElementById("newProdCategory").value;
  const categoryNames = { push: "เครื่องตัดหญ้าแบบเข็นไร้สาย", trimmer: "เครื่องตัดหญ้าแบบสะพาย/ตัดขอบ", robot: "หุ่นยนต์ตัดหญ้าอัตโนมัติ" };
  const categoryName = categoryNames[category] || "เครื่องตัดหญ้า";
  const colorName = document.getElementById("newProdColorName").value.trim();
  const price = parseFloat(document.getElementById("newProdPrice").value) || 0;
  const originalPrice = parseFloat(document.getElementById("newProdOriginalPrice").value) || Math.round(price * 1.2);
  const power = document.getElementById("newProdPower").value.trim();
  const deckWidth = document.getElementById("newProdDeckWidth").value.trim();
  const image = document.getElementById("newProdImage").value;
  const description = document.getElementById("newProdDesc").value.trim() || `${name} พลังตัดสูง ทนทาน ใช้งานง่าย`;

  const payload = {
    name,
    category,
    categoryName,
    colorName,
    colorHex: category === "robot" ? "#f97316" : (category === "trimmer" ? "#84cc16" : "#10b981"),
    price,
    originalPrice,
    badge: "สินค้าใหม่",
    badgeColor: "#10b981",
    image,
    filterClass: category === "robot" ? "prod-color-forest-orange" : (category === "trimmer" ? "prod-color-lime" : "prod-color-green"),
    power,
    deckWidth,
    description
  };

  try {
    const res = await fetch("products_api.php?action=add", {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify(payload)
    });
    const result = await res.json();
    if (result.success && result.product) {
      products.unshift(result.product);
      renderProducts(products);
      closeAddProductModal();
      showToast(`เพิ่มสินค้า "${name}" สำเร็จเรียบร้อย!`);
      e.target.reset();
      return;
    } else {
      showToast(result.message || "เกิดข้อผิดพลาดในการเพิ่มสินค้า");
    }
  } catch (err) {
    const localProd = { id: Date.now(), ...payload };
    products.unshift(localProd);
    renderProducts(products);
    closeAddProductModal();
    showToast(`เพิ่มสินค้า "${name}" สำเร็จ!`);
    e.target.reset();
  }
}

// ฟังก์ชันลบสินค้า
async function deleteProductFromDB(productId, productName) {
  if (!confirm(`คุณต้องการลบสินค้า "${productName}" ออกจากระบบใช่หรือไม่?`)) {
    return;
  }

  try {
    const res = await fetch("products_api.php?action=delete", {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify({ id: productId })
    });
    const result = await res.json();
    if (result.success) {
      products = products.filter(p => p.id !== productId);
      renderProducts(products);
      showToast(`ลบสินค้า "${productName}" สำเร็จเรียบร้อย`);
      logEmulator("DB_DELETE", `Deleted product id: ${productId}`);
      return;
    } else {
      showToast(result.message || "ไม่สามารถลบสินค้าได้");
    }
  } catch (err) {
    products = products.filter(p => p.id !== productId);
    renderProducts(products);
    showToast(`ลบสินค้า "${productName}" สำเร็จ`);
  }
}

// Render Product Cards
function renderProducts(items) {
  const container = document.getElementById("productsGrid");
  if (!container) return;
  container.innerHTML = "";

  if (items.length === 0) {
    container.innerHTML = `
      <div style="grid-column: 1 / -1; text-align: center; padding: 3rem 1rem; color: var(--text-muted);">
        <i class="fa-solid fa-box-open" style="font-size: 3rem; margin-bottom: 1rem; color: #334155;"></i>
        <h4>ไม่พบสินค้าในระบบ</h4>
        <p style="font-size: 0.9rem; margin-top: 5px;">คุณสามารถกดปุ่ม "+ เพิ่มสินค้าใหม่" เพื่อเพิ่มสินค้าลงฐานข้อมูลได้ทันที</p>
      </div>
    `;
    return;
  }

  items.forEach(product => {
    const card = document.createElement("div");
    card.className = "product-card";
    card.innerHTML = `
      <div class="product-badge" style="background: ${product.badgeColor || '#f59e0b'}; color: white;">${product.badge}</div>
      <div class="product-img-wrapper">
        <img src="${product.image}" alt="${product.name}" class="product-img ${product.filterClass || ''}">
        <div class="product-card-actions">
          <button class="quick-view-btn" onclick="openQuickView(${product.id})">
            <i class="fa-regular fa-eye"></i> ดูรายละเอียด
          </button>
          <button class="quick-view-btn" onclick="deleteProductFromDB(${product.id}, '${product.name.replace(/'/g, "\\'")}')" style="background: rgba(239, 68, 68, 0.9); color: #fff;" title="ลบสินค้านี้">
            <i class="fa-solid fa-trash-can"></i> ลบสินค้า
          </button>
        </div>
      </div>
      <div class="product-details">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 4px;">
          <span class="product-cat">${product.categoryName}</span>
          <span class="product-color-tag">
            <span class="color-dot" style="background: ${product.colorHex};"></span>
            ${(product.colorName || 'มาตรฐาน').split(' ')[0]}
          </span>
        </div>
        <h3 class="product-title">${product.name}</h3>
        
        <div class="product-rating">
          <i class="fa-solid fa-star"></i>
          <i class="fa-solid fa-star"></i>
          <i class="fa-solid fa-star"></i>
          <i class="fa-solid fa-star"></i>
          <i class="fa-solid fa-star"></i>
          <span>(5.0) • ขายแล้ว 120+ ชิ้น</span>
        </div>

        <p style="font-size: 0.85rem; color: var(--text-muted); margin-bottom: 0.8rem;">${product.description || ''}</p>
        
        <div class="product-specs">
          <div class="product-spec-item"><i class="fa-solid fa-bolt" style="color: var(--primary);"></i> ${product.power || '-'}</div>
          <div class="product-spec-item"><i class="fa-solid fa-ruler-horizontal" style="color: var(--primary);"></i> ${product.deckWidth || '-'}</div>
        </div>
        <div class="product-footer">
          <div class="product-price">
            ฿${Number(product.price).toLocaleString()}
            <small>฿${Number(product.originalPrice).toLocaleString()}</small>
          </div>
          <div style="display: flex; gap: 6px;">
            <button class="btn btn-outline" onclick="deleteProductFromDB(${product.id}, '${product.name.replace(/'/g, "\\'")}')" style="padding: 0.5rem 0.7rem; border-color: #ef4444; color: #ef4444;" title="ลบสินค้า">
              <i class="fa-solid fa-trash"></i>
            </button>
            <button class="btn btn-primary" onclick="addToCart(${product.id})" style="padding: 0.5rem 1rem; font-size: 0.85rem;">
              <i class="fa-solid fa-cart-plus"></i> สั่งซื้อ
            </button>
          </div>
        </div>
      </div>
    `;
    container.appendChild(card);
  });
}

// Search Filter
function handleSearch(query) {
  const term = query.toLowerCase().trim();
  const filtered = products.filter(p => 
    p.name.toLowerCase().includes(term) || 
    p.categoryName.toLowerCase().includes(term) ||
    (p.colorName && p.colorName.toLowerCase().includes(term)) ||
    p.description.toLowerCase().includes(term)
  );
  renderProducts(filtered);
}

// Filter Products
function filterProducts(category) {
  const buttons = document.querySelectorAll(".filter-btn");
  buttons.forEach(btn => btn.classList.remove("active"));
  if (event && event.target) {
    const btnTarget = event.target.closest(".filter-btn") || event.target;
    btnTarget.classList.add("active");
  }

  // Clear search bar if active
  const searchInput = document.getElementById("searchInput");
  if (searchInput) searchInput.value = "";

  if (category === "all") {
    renderProducts(products);
  } else {
    const filtered = products.filter(p => p.category === category);
    renderProducts(filtered);
  }
  logEmulator("FILTER", `Filtered products by category: [${category}]`);
}

// Flash Deal Countdown Timer
function startPromoCountdown() {
  let totalSeconds = 12 * 3600 + 45 * 60 + 20;
  const timerElem = document.getElementById("dealTimer");
  if (!timerElem) return;

  setInterval(() => {
    if (totalSeconds <= 0) totalSeconds = 24 * 3600;
    totalSeconds--;
    const h = Math.floor(totalSeconds / 3600).toString().padStart(2, '0');
    const m = Math.floor((totalSeconds % 3600) / 60).toString().padStart(2, '0');
    const s = Math.floor(totalSeconds % 60).toString().padStart(2, '0');
    timerElem.innerText = `${h}:${m}:${s}`;
  }, 1000);
}

// Quick View Modal
function openQuickView(productId) {
  const product = products.find(p => p.id === productId);
  if (!product) return;

  const content = document.getElementById("quickViewContent");
  if (!content) return;

  content.innerHTML = `
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; align-items: center;">
      <div style="background: #f1f5f9; border-radius: 14px; overflow: hidden; border: 1px solid var(--border-color); position: relative;">
        <img src="${product.image}" alt="${product.name}" class="${product.filterClass || ''}" style="width: 100%; height: auto; display: block;">
      </div>
      <div>
        <div style="display: flex; gap: 8px; align-items: center; margin-bottom: 10px;">
          <div class="product-badge" style="position: static; display: inline-block; background: ${product.badgeColor || 'var(--primary)'}; color: white;">${product.badge}</div>
          <span class="product-color-tag" style="background: #f8fafc; border: 1px solid var(--border-color); padding: 4px 10px; border-radius: 20px; font-size: 0.8rem; display: inline-flex; align-items: center; gap: 6px;">
            <span class="color-dot" style="background: ${product.colorHex};"></span>
            ${product.colorName}
          </span>
        </div>
        <div class="product-cat">${product.categoryName}</div>
        <h2 style="font-size: 1.5rem; font-weight: 700; margin: 4px 0 10px; color: var(--text-main);">${product.name}</h2>
        
        <div class="product-rating" style="font-size: 0.9rem; margin-bottom: 12px;">
          <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
          <span style="color: var(--text-muted); font-size: 0.85rem;">(5.0) • มีสินค้าพร้อมส่งจากศูนย์ไทย</span>
        </div>

        <p style="color: var(--text-muted); font-size: 0.92rem; line-height: 1.6; margin-bottom: 1.2rem;">${product.description}</p>
        
        <div style="background: #f8fafc; padding: 12px; border-radius: 10px; border: 1px solid var(--border-color); margin-bottom: 1.2rem;">
          <div style="display: flex; gap: 15px; font-size: 0.85rem; color: var(--text-main); margin-bottom: 6px;">
            <span><i class="fa-solid fa-bolt" style="color: var(--primary);"></i> กำลังไฟฟ้า: <strong>${product.power}</strong></span>
            <span><i class="fa-solid fa-ruler-horizontal" style="color: var(--primary);"></i> หน้ากว้างใบมีด: <strong>${product.deckWidth}</strong></span>
          </div>
          <div style="font-size: 0.82rem; color: var(--primary-dark); font-weight: 500;">
            <i class="fa-solid fa-truck-fast"></i> จัดส่งฟรีทั่วประเทศ • รับประกันศูนย์ 2 ปีเต็ม
          </div>
        </div>

        <div style="display: flex; align-items: center; justify-content: space-between; margin-top: 1.5rem;">
          <div class="product-price" style="font-size: 1.6rem; color: var(--text-main);">
            ฿${product.price.toLocaleString()}
            <small style="color: #94a3b8;">฿${product.originalPrice.toLocaleString()}</small>
          </div>
          <button class="btn btn-primary" onclick="addToCart(${product.id}); closeQuickViewModal();" style="padding: 0.7rem 1.4rem;">
            <i class="fa-solid fa-cart-plus"></i> เพิ่มลงในตะกร้า
          </button>
        </div>
      </div>
    </div>
  `;

  document.getElementById("quickViewModal").classList.add("active");
  logEmulator("QUICKVIEW", `Opened quick view modal for ${product.name}`);
}

function closeQuickViewModal() {
  const modal = document.getElementById("quickViewModal");
  if (modal) modal.classList.remove("active");
}

// ======================== PRODUCT DECISION HELPER (QUIZ) ========================
const quizAnswers = {
  area: null,        // 'small', 'medium', 'large'
  preference: null,  // 'auto', 'neat', 'lightweight'
  budget: null       // 'budget', 'standard', 'premium'
};

let currentQuizStep = 1;

function selectQuizOption(category, value, elem) {
  quizAnswers[category] = value;
  
  // Highlight active card in the current group
  const parent = elem.closest(".quiz-options-grid");
  if (parent) {
    parent.querySelectorAll(".quiz-option-card").forEach(card => card.classList.remove("selected"));
  }
  elem.classList.add("selected");

  // Enable Next button
  const nextBtn = document.getElementById("quizNextBtn");
  if (nextBtn) {
    nextBtn.removeAttribute("disabled");
  }

  logEmulator("QUIZ", `Selected [${category}] = "${value}"`);
}

function nextQuizStep() {
  if (currentQuizStep < 3) {
    // Hide current step
    document.getElementById(`quizStep${currentQuizStep}`).style.display = "none";
    document.getElementById(`stepIndicator${currentQuizStep}`).classList.remove("active");
    document.getElementById(`stepIndicator${currentQuizStep}`).classList.add("completed");

    currentQuizStep++;

    // Show next step
    document.getElementById(`quizStep${currentQuizStep}`).style.display = "block";
    document.getElementById(`stepIndicator${currentQuizStep}`).classList.add("active");

    // Show Prev Button
    document.getElementById("quizPrevBtn").style.display = "inline-flex";

    // Check if next step already has a selection
    const nextKey = currentQuizStep === 2 ? 'preference' : 'budget';
    const nextBtn = document.getElementById("quizNextBtn");
    if (!quizAnswers[nextKey]) {
      nextBtn.setAttribute("disabled", "true");
    } else {
      nextBtn.removeAttribute("disabled");
    }

    if (currentQuizStep === 3) {
      nextBtn.innerHTML = `ดูผลลัพธ์แนะนำ <i class="fa-solid fa-wand-magic-sparkles"></i>`;
    }
  } else if (currentQuizStep === 3) {
    // Calculate and show recommendation
    showQuizRecommendation();
  }
}

function prevQuizStep() {
  if (currentQuizStep > 1) {
    document.getElementById(`quizStep${currentQuizStep}`).style.display = "none";
    document.getElementById(`stepIndicator${currentQuizStep}`).classList.remove("active");

    currentQuizStep--;

    document.getElementById(`quizStep${currentQuizStep}`).style.display = "block";
    document.getElementById(`stepIndicator${currentQuizStep}`).classList.remove("completed");
    document.getElementById(`stepIndicator${currentQuizStep}`).classList.add("active");

    const nextBtn = document.getElementById("quizNextBtn");
    nextBtn.removeAttribute("disabled");
    nextBtn.innerHTML = `ถัดไป <i class="fa-solid fa-arrow-right"></i>`;

    if (currentQuizStep === 1) {
      document.getElementById("quizPrevBtn").style.display = "none";
    }
  }
}

function showQuizRecommendation() {
  const { area, preference, budget } = quizAnswers;
  let recommendedId = 1; // Default fallback
  let reason = "";

  // Intelligent matching rules based on user inputs
  if (preference === 'auto') {
    if (area === 'small' || budget === 'budget' || budget === 'standard') {
      recommendedId = 6; // OPO RoboMow Lite Mini (16,900)
      reason = "เหมาะมากสำหรับท่านที่ต้องการหุ่นยนต์ดูแลสวนอัตโนมัติ ในราคาคุ้มค่า สำหรับพื้นที่ขนาดเริ่มต้น";
    } else {
      recommendedId = 3; // OPO RoboMow Smart X5 (24,900)
      reason = "ตอบโจทย์สูงสุดสำหรับความสะดวกสบายแบบพรีเมียม สั่งการผ่านแอปพลิเคชันและมีเซนเซอร์อัจฉริยะ";
    }
  } else if (preference === 'lightweight') {
    if (budget === 'budget' || area === 'small') {
      recommendedId = 5; // OPO CompactLite 18V (2,690)
      reason = "น้ำหนักเบาเพียง 2.1 กก. ใช้งานสะดวก ซอกซอนตามมุมสนามและขอบทางเดินได้ยอดเยี่ยม คุ้มค่าที่สุด";
    } else {
      recommendedId = 2; // OPO GrassTrimmer 20V (3,200)
      reason = "ด้ามจับกระชับมือ ตัดแต่งขอบสนามเรียบกริบ มอเตอร์ 20V ทรงพลังแต่ยังคงความเบาสบายในการใช้งาน";
    }
  } else { // preference === 'neat' or push mower
    if (area === 'large' || budget === 'premium') {
      recommendedId = 4; // OPO UltraClean 58V Heavy-Duty (13,500)
      reason = "แรงตัดระดับ Heavy-Duty 58V มอเตอร์ไร้แปรงถ่าน พร้อมถังเก็บหญ้าจุ 60 ลิตร เหมาะสำหรับพื้นที่กว้าง";
    } else {
      recommendedId = 1; // OPO PowerMow Pro 40V (8,900)
      reason = "รุ่นยอดนิยมอันดับ 1 ตอบโจทย์สนามหญ้าบ้านทั่วไปได้อย่างสมบูรณ์แบบ ตัดเนียนเรียบ แบตเตอรี่อึด";
    }
  }

  const product = products.find(p => p.id === recommendedId) || products[0];

  // Hide steps & nav actions
  document.getElementById("quizStep3").style.display = "none";
  document.getElementById("stepIndicator3").classList.remove("active");
  document.getElementById("stepIndicator3").classList.add("completed");
  document.querySelector(".quiz-nav-actions").style.display = "none";

  // Show Result View
  const resultView = document.getElementById("quizResultView");
  const titleElem = document.getElementById("recommendationTitle");
  const reasonElem = document.getElementById("recommendationReason");
  const cardElem = document.getElementById("quizResultCard");

  if (titleElem) titleElem.innerText = `ขอแนะนำ: ${product.name}`;
  if (reasonElem) reasonElem.innerText = reason;

  if (cardElem) {
    cardElem.innerHTML = `
      <div class="rec-card-body">
        <div class="rec-card-img-wrap">
          <span class="product-badge" style="top: 10px; left: 10px;">${product.badge}</span>
          <img src="${product.image}" alt="${product.name}" class="rec-card-img">
        </div>
        <div class="rec-card-info">
          <span class="product-cat">${product.categoryName}</span>
          <h3 style="font-size: 1.25rem; font-weight: 700; margin: 4px 0 8px;">${product.name}</h3>
          <p style="font-size: 0.88rem; color: var(--text-muted); margin-bottom: 1rem;">${product.description}</p>
          
          <div class="product-specs" style="margin-bottom: 1rem;">
            <div class="product-spec-item"><i class="fa-solid fa-bolt" style="color: var(--primary);"></i> ${product.power}</div>
            <div class="product-spec-item"><i class="fa-solid fa-ruler-horizontal" style="color: var(--primary);"></i> ${product.deckWidth}</div>
          </div>

          <div style="margin-top: auto; display: flex; justify-content: space-between; align-items: center; padding-top: 10px; border-top: 1px solid var(--border-color);">
            <div class="product-price" style="font-size: 1.4rem;">
              ฿${product.price.toLocaleString()}
              <small>฿${product.originalPrice.toLocaleString()}</small>
            </div>
            <button class="btn btn-primary" onclick="addToCart(${product.id})" style="padding: 0.6rem 1.2rem;">
              <i class="fa-solid fa-cart-plus"></i> เพิ่มรุ่นนี้ลงตะกร้า
            </button>
          </div>
        </div>
      </div>
    `;
  }

  resultView.style.display = "block";
  logEmulator("RECOMMEND", `Quiz result: Recommended Product #${product.id} (${product.name}) based on user choices: [${area}, ${preference}, ${budget}]`);
}

function resetQuiz() {
  quizAnswers.area = null;
  quizAnswers.preference = null;
  quizAnswers.budget = null;
  currentQuizStep = 1;

  document.querySelectorAll(".quiz-option-card").forEach(c => c.classList.remove("selected"));
  document.getElementById("quizResultView").style.display = "none";
  document.querySelector(".quiz-nav-actions").style.display = "flex";

  // Reset steps
  [1, 2, 3].forEach(step => {
    const el = document.getElementById(`quizStep${step}`);
    const ind = document.getElementById(`stepIndicator${step}`);
    if (el) el.style.display = step === 1 ? "block" : "none";
    if (ind) {
      ind.classList.remove("active", "completed");
      if (step === 1) ind.classList.add("active");
    }
  });

  const prevBtn = document.getElementById("quizPrevBtn");
  const nextBtn = document.getElementById("quizNextBtn");
  if (prevBtn) prevBtn.style.display = "none";
  if (nextBtn) {
    nextBtn.innerHTML = `ถัดไป <i class="fa-solid fa-arrow-right"></i>`;
    nextBtn.setAttribute("disabled", "true");
  }

  logEmulator("QUIZ", "Reset quiz wizard.");
}


// ======================== CART LOGIC ========================

function saveCartToStorage() {
  localStorage.setItem("opo_cart", JSON.stringify(cart));
}

function loadCartFromStorage() {
  const saved = localStorage.getItem("opo_cart");
  if (saved) {
    try {
      cart = JSON.parse(saved);
    } catch(e) {
      cart = [];
    }
  }
  updateCartBadge();
}

function updateCartBadge() {
  const totalCount = cart.reduce((sum, item) => sum + item.quantity, 0);
  const badge = document.getElementById("cartCount");
  if (badge) {
    badge.innerText = totalCount;
  }
}

function addToCart(productId) {
  const product = products.find(p => p.id === productId);
  if (!product) return;

  const existingIndex = cart.findIndex(item => item.product.id === productId);
  if (existingIndex > -1) {
    cart[existingIndex].quantity += 1;
  } else {
    cart.push({ product: product, quantity: 1 });
  }

  saveCartToStorage();
  updateCartBadge();
  showToast(`เพิ่ม "${product.name}" ลงในตะกร้าแล้ว`);
  
  const totalCount = cart.reduce((sum, item) => sum + item.quantity, 0);
  logEmulator("CART", `Added product #${productId} (${product.name}). Total items in cart: ${totalCount}`);
}

function openCartModal() {
  renderCartModal();
  const modal = document.getElementById("cartModal");
  if (modal) {
    modal.classList.add("active");
  }
}

function closeCartModal() {
  const modal = document.getElementById("cartModal");
  if (modal) {
    modal.classList.remove("active");
  }
}

function renderCartModal() {
  const listContainer = document.getElementById("cartItemsList");
  const summaryContainer = document.getElementById("cartSummaryContainer");
  const subtitle = document.getElementById("cartItemsSubtitle");
  if (!listContainer) return;

  if (cart.length === 0) {
    listContainer.innerHTML = `
      <div class="cart-empty-state">
        <i class="fa-solid fa-cart-shopping"></i>
        <h4>ยังไม่มีสินค้าในตะกร้า</h4>
        <p style="font-size: 0.88rem; margin-top: 5px;">คุณสามารถเลือกดูเครื่องตัดหญ้าและกดเพิ่มสินค้าได้ทันที</p>
      </div>
    `;
    if (summaryContainer) summaryContainer.style.display = "none";
    if (subtitle) subtitle.innerText = "ยังไม่มีสินค้าที่เลือกไว้";
    return;
  }

  if (summaryContainer) summaryContainer.style.display = "block";
  const totalItems = cart.reduce((sum, item) => sum + item.quantity, 0);
  const totalPrice = cart.reduce((sum, item) => sum + (item.product.price * item.quantity), 0);

  if (subtitle) subtitle.innerText = `คุณมีสินค้าในตะกร้าทั้งหมด ${totalItems} ชิ้น`;

  listContainer.innerHTML = "";
  cart.forEach(item => {
    const row = document.createElement("div");
    row.className = "cart-item-row";
    row.innerHTML = `
      <img src="${item.product.image}" alt="${item.product.name}" class="cart-item-thumb">
      <div class="cart-item-info">
        <div class="cart-item-name">${item.product.name}</div>
        <div class="cart-item-price">฿${(item.product.price * item.quantity).toLocaleString()} <span style="font-size: 0.75rem; color: var(--text-muted);">(฿${item.product.price.toLocaleString()}/ชิ้น)</span></div>
      </div>
      <div class="cart-qty-control">
        <button class="cart-qty-btn" onclick="updateItemQuantity(${item.product.id}, -1)">-</button>
        <span class="cart-qty-num">${item.quantity}</span>
        <button class="cart-qty-btn" onclick="updateItemQuantity(${item.product.id}, 1)">+</button>
      </div>
      <button class="cart-item-remove" onclick="removeItemFromCart(${item.product.id})" title="ลบสินค้านี้">
        <i class="fa-solid fa-trash-can"></i>
      </button>
    `;
    listContainer.appendChild(row);
  });

  const countElem = document.getElementById("cartSummaryCount");
  const totalElem = document.getElementById("cartSummaryTotal");
  if (countElem) countElem.innerText = `${totalItems} ชิ้น`;
  if (totalElem) totalElem.innerText = `฿${totalPrice.toLocaleString()}`;
}

function updateItemQuantity(productId, change) {
  const itemIndex = cart.findIndex(i => i.product.id === productId);
  if (itemIndex > -1) {
    cart[itemIndex].quantity += change;
    if (cart[itemIndex].quantity <= 0) {
      cart.splice(itemIndex, 1);
    }
    saveCartToStorage();
    updateCartBadge();
    renderCartModal();
    logEmulator("CART", `Updated quantity for product #${productId}.`);
  }
}

function removeItemFromCart(productId) {
  const item = cart.find(i => i.product.id === productId);
  cart = cart.filter(i => i.product.id !== productId);
  saveCartToStorage();
  updateCartBadge();
  renderCartModal();
  if (item) {
    showToast(`ลบ "${item.product.name}" ออกจากตะกร้าแล้ว`);
    logEmulator("CART", `Removed product #${productId} from cart.`);
  }
}

function clearCart() {
  if (cart.length === 0) return;
  cart = [];
  saveCartToStorage();
  updateCartBadge();
  renderCartModal();
  showToast("ล้างตะกร้าสินค้าเรียบร้อยแล้ว");
  logEmulator("CART", "Cleared all items from cart.");
}

function proceedToShipping() {
  if (cart.length === 0) return;
  
  // Check if user is logged in
  if (!currentUser) {
    closeCartModal();
    openModal('register');
    showToast("⚠️ กรุณาสมัครสมาชิกหรือเข้าสู่ระบบก่อนทำการสั่งซื้อสินค้า");
    logEmulator("AUTH_CHECK", "Blocked checkout: User must register/login first.");
    return;
  }

  closeCartModal();
  openShippingModal();
}

function openShippingModal() {
  const modal = document.getElementById("shippingModal");
  if (!modal) return;
  
  // Calculate total
  const totalPrice = cart.reduce((sum, item) => sum + (item.product.price * item.quantity), 0);
  const totalCount = cart.reduce((sum, item) => sum + item.quantity, 0);
  const shipTotalElem = document.getElementById("shipOrderTotal");
  if (shipTotalElem) {
    shipTotalElem.innerText = `฿${totalPrice.toLocaleString()} (${totalCount} ชิ้น)`;
  }

  // Pre-fill user profile if logged in
  if (currentUser) {
    const nameInput = document.getElementById("shipName");
    const phoneInput = document.getElementById("shipPhone");
    if (nameInput && !nameInput.value) nameInput.value = currentUser.name || "";
    if (phoneInput && !phoneInput.value) phoneInput.value = currentUser.phone || "";
  }

  // Pre-fill previously saved address if available
  const savedAddress = localStorage.getItem("opo_saved_address");
  if (savedAddress) {
    try {
      const addr = JSON.parse(savedAddress);
      if (addr.name && !document.getElementById("shipName").value) document.getElementById("shipName").value = addr.name;
      if (addr.phone && !document.getElementById("shipPhone").value) document.getElementById("shipPhone").value = addr.phone;
      if (addr.address) document.getElementById("shipAddress").value = addr.address;
      if (addr.subdistrict) document.getElementById("shipSubdistrict").value = addr.subdistrict;
      if (addr.district) document.getElementById("shipDistrict").value = addr.district;
      if (addr.province) document.getElementById("shipProvince").value = addr.province;
      if (addr.zipcode) document.getElementById("shipZipcode").value = addr.zipcode;
    } catch(e) {}
  }

  modal.classList.add("active");
}

function closeShippingModal() {
  const modal = document.getElementById("shippingModal");
  if (modal) modal.classList.remove("active");
}

function backToCart() {
  closeShippingModal();
  openCartModal();
}

function handleShippingSubmit(e) {
  e.preventDefault();
  if (cart.length === 0) {
    showToast("ไม่มีสินค้าในตะกร้า");
    closeShippingModal();
    return;
  }

  const name = document.getElementById("shipName").value.trim();
  const phone = document.getElementById("shipPhone").value.trim();
  const address = document.getElementById("shipAddress").value.trim();
  const subdistrict = document.getElementById("shipSubdistrict").value.trim();
  const district = document.getElementById("shipDistrict").value.trim();
  const province = document.getElementById("shipProvince").value.trim();
  const zipcode = document.getElementById("shipZipcode").value.trim();
  const paymentMethod = document.getElementById("shipPayment").value;
  const note = document.getElementById("shipNote").value.trim();

  // Save address for next time
  const shippingInfo = { name, phone, address, subdistrict, district, province, zipcode };
  localStorage.setItem("opo_saved_address", JSON.stringify(shippingInfo));

  const total = cart.reduce((sum, item) => sum + (item.product.price * item.quantity), 0);
  const totalItems = cart.reduce((sum, item) => sum + item.quantity, 0);

  const paymentLabels = {
    cod: "เก็บเงินปลายทาง (COD)",
    transfer: "โอนเงินผ่านธนาคาร / PromptPay",
    credit: "บัตรเครดิต / เดบิต"
  };

  const orderId = "OPO" + Math.floor(100000 + Math.random() * 900000);
  const fullAddress = `${address} ต./แขวง ${subdistrict} อ./เขต ${district} จ.${province} ${zipcode}`;
  const now = new Date();
  const orderDateStr = now.toLocaleDateString('th-TH', { year: 'numeric', month: 'short', day: 'numeric', hour: '2-digit', minute: '2-digit' });

  // Generate tracking info
  const courier = "Flash Express (จัดส่งด่วน OPO Direct)";
  const trackingNumber = "TH" + Math.floor(100000000 + Math.random() * 900000000) + "FL";
  const currentLocation = "ศูนย์กระจายสินค้า OPO Express Hub (กรุงเทพฯ)";

  // Create full order record
  const orderRecord = {
    id: orderId,
    userId: currentUser ? currentUser.id : 'guest',
    userEmail: currentUser ? currentUser.email : '',
    items: JSON.parse(JSON.stringify(cart)),
    totalItems: totalItems,
    totalPrice: total,
    name: name,
    phone: phone,
    address: fullAddress,
    paymentMethod: paymentMethod,
    paymentLabel: paymentLabels[paymentMethod] || paymentMethod,
    note: note,
    date: orderDateStr,
    status: "กำลังเตรียมจัดส่ง (กำลังแพ็คสินค้า)",
    statusKey: "packing",
    statusBadge: "shipping",
    courier: courier,
    trackingNumber: trackingNumber,
    currentLocation: currentLocation
  };

  // Save to orders database in localStorage
  saveOrderToHistory(orderRecord);

  // Sync to MySQL Database via orders_api.php
  fetch('orders_api.php?action=create', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({
      orderCode: orderId,
      name: name,
      phone: phone,
      address: fullAddress,
      paymentMethod: paymentMethod,
      paymentLabel: paymentLabels[paymentMethod] || paymentMethod,
      totalPrice: total,
      totalItems: totalItems,
      userId: currentUser ? currentUser.id : 'guest',
      userEmail: currentUser ? currentUser.email : '',
      note: note,
      items: cart
    })
  }).then(res => res.json()).then(data => {
    if (data.success) {
      logEmulator("DB_ORDER_SYNC", `Order #${orderId} saved to MySQL database with tracking ${trackingNumber}`);
    }
  }).catch(err => {
    console.warn("orders_api.php sync warning (using localStorage cache):", err);
  });

  logEmulator("ORDER", `Order #${orderId} saved. Tracking: ${trackingNumber}. User: ${currentUser ? currentUser.name : name}. Total: ฿${total.toLocaleString()}`);

  showToast(`สั่งซื้อสำเร็จ! รหัส #${orderId} (ขนส่ง: Flash Express)`);
  clearCart();
  closeShippingModal();

  // Show friendly notification and offer instant live tracking
  setTimeout(() => {
    const wantTrack = confirm(
      `🎉 สั่งซื้อสินค้าและยืนยันคำสั่งซื้อสำเร็จ!\n\n` +
      `📋 เลขที่คำสั่งซื้อ: #${orderId}\n` +
      `🚚 บริษัทขนส่ง: Flash Express\n` +
      `📦 เลขพัสดุ: ${trackingNumber}\n` +
      `📍 ตำแหน่งเริ่มต้น: คลังสินค้า OPO Hub (กรุงเทพฯ)\n` +
      `💰 ยอดชำระ: ฿${total.toLocaleString()} (${paymentLabels[paymentMethod] || paymentMethod})\n\n` +
      `คุณต้องการเปิดดูหน้า 'ติดตามสถานะพัสดุแบบสด (ส่งถึงไหนแล้ว)' ทันทีเลยหรือไม่?`
    );
    if (wantTrack) {
      openOrderTrackingModal(orderId);
    }
  }, 400);
}

// ======================== ORDER HISTORY LOGIC ========================

function getOrdersDB() {
  return JSON.parse(localStorage.getItem("opo_orders") || "[]");
}

function saveOrderToHistory(order) {
  const orders = getOrdersDB();
  orders.unshift(order); // Add newest order first
  localStorage.setItem("opo_orders", JSON.stringify(orders));
}

async function openOrderHistoryModal() {
  if (!currentUser) {
    showToast("กรุณาเข้าสู่ระบบเพื่อดูประวัติการสั่งซื้อ");
    openModal('login');
    return;
  }

  // Pre-render from localStorage
  renderOrderHistory();
  const modal = document.getElementById("orderHistoryModal");
  if (modal) modal.classList.add("active");
  logEmulator("ORDER_HISTORY", `Opened order history for user ${currentUser.name}`);

  // Fetch updated orders from MySQL API to sync tracking status
  try {
    const res = await fetch(`orders_api.php?action=user_orders&userId=${encodeURIComponent(currentUser.id)}&userEmail=${encodeURIComponent(currentUser.email)}`);
    const data = await res.json();
    if (data.success && Array.isArray(data.orders) && data.orders.length > 0) {
      // Merge with localStorage orders
      const localOrders = getOrdersDB();
      const orderMap = new Map();
      localOrders.forEach(o => orderMap.set(o.id, o));
      data.orders.forEach(srvOrder => {
        const existing = orderMap.get(srvOrder.id) || {};
        orderMap.set(srvOrder.id, {
          ...existing,
          id: srvOrder.id,
          date: existing.date || srvOrder.date,
          status: srvOrder.status,
          statusKey: srvOrder.statusKey,
          statusBadge: srvOrder.statusBadge,
          courier: srvOrder.courier,
          trackingNumber: srvOrder.trackingNumber,
          currentLocation: srvOrder.currentLocation,
          totalPrice: srvOrder.totalPrice || existing.totalPrice,
          totalItems: srvOrder.totalItems || existing.totalItems,
          items: srvOrder.items && srvOrder.items.length > 0 ? srvOrder.items : (existing.items || []),
          address: srvOrder.address || existing.address,
          paymentLabel: srvOrder.paymentLabel || existing.paymentLabel,
          userId: srvOrder.userId || existing.userId,
          userEmail: srvOrder.userEmail || existing.userEmail
        });
      });
      localStorage.setItem("opo_orders", JSON.stringify(Array.from(orderMap.values())));
      renderOrderHistory();
    }
  } catch (err) {
    console.warn("Could not sync orders from server, using local storage:", err);
  }
}

function closeOrderHistoryModal() {
  const modal = document.getElementById("orderHistoryModal");
  if (modal) modal.classList.remove("active");
}

function renderOrderHistory() {
  const container = document.getElementById("orderHistoryList");
  const subtitle = document.getElementById("orderHistorySubtitle");
  const clearAllBtn = document.getElementById("clearAllOrdersBtn");
  if (!container) return;

  const orders = getOrdersDB();
  // Filter orders for current user
  const userOrders = orders.filter(o => o.userId === currentUser.id || o.userEmail === currentUser.email);

  if (subtitle) {
    subtitle.innerText = userOrders.length > 0
      ? `คุณมีประวัติการสั่งซื้อทั้งหมด ${userOrders.length} รายการ`
      : "ยังไม่มีประวัติการสั่งซื้อสำหรับบัญชีนี้";
  }

  if (clearAllBtn) {
    clearAllBtn.style.display = userOrders.length > 0 ? "inline-flex" : "none";
  }

  if (userOrders.length === 0) {
    container.innerHTML = `
      <div class="order-empty-state">
        <i class="fa-solid fa-receipt" style="font-size: 3rem; color: #cbd5e1; margin-bottom: 1rem;"></i>
        <h4>ยังไม่มีประวัติคำสั่งซื้อ</h4>
        <p style="font-size: 0.88rem; color: var(--text-muted); margin-top: 6px;">เมื่อคุณทำการสั่งซื้อเครื่องตัดหญ้า OPO รายการจะแสดงขึ้นที่นี่ พร้อมระบบติดตามพัสดุแบบสด</p>
        <button class="btn btn-primary" onclick="closeOrderHistoryModal(); navigateToPage('products');" style="margin-top: 1.2rem;">
          <i class="fa-solid fa-bag-shopping"></i> เริ่มเลือกซื้อสินค้า
        </button>
      </div>
    `;
    return;
  }

  container.innerHTML = "";
  userOrders.forEach(order => {
    const card = document.createElement("div");
    card.className = "order-history-card";

    let itemsHtml = "";
    (order.items || []).forEach(it => {
      const prod = it.product || it;
      const img = prod.image || 'images/opo_lawn_mower_1_1788367996528.jpg';
      const name = prod.name || 'เครื่องตัดหญ้าไฟฟ้า OPO';
      const price = prod.price || 0;
      const qty = it.quantity || 1;

      itemsHtml += `
        <div class="order-item-mini">
          <img src="${img}" alt="${name}" class="order-item-img">
          <div class="order-item-info">
            <div class="order-item-title">${name}</div>
            <div class="order-item-meta">จำนวน: ${qty} ชิ้น • ฿${(price * qty).toLocaleString()}</div>
          </div>
        </div>
      `;
    });

    // Calculate step level for mini-stepper (1 to 5)
    let stepNum = 2;
    const s = String(order.statusKey || order.status || '').toLowerCase();
    if (s.includes('pending') || s.includes('รอดำเนินการ')) stepNum = 1;
    else if (s.includes('pack') || s.includes('แพ็ค') || s.includes('เตรียม')) stepNum = 2;
    else if (s.includes('ship') || s.includes('processing') || s.includes('ขนส่ง')) stepNum = 3;
    else if (s.includes('out') || s.includes('delivery') || s.includes('นำส่ง') || s.includes('นำจ่าย')) stepNum = 4;
    else if (s.includes('complete') || s.includes('สำเร็จ')) stepNum = 5;

    const fillPercent = ((stepNum - 1) / 4) * 100;
    const trackingNo = order.trackingNumber || ("TH" + String(order.id).replace(/\D/g, '') + "FL");
    const courierName = order.courier || "Flash Express";
    const curLoc = order.currentLocation || "กำลังจัดส่งไปยังสาขาปลายทาง";

    card.innerHTML = `
      <div class="order-card-header">
        <div>
          <span class="order-id">คำสั่งซื้อ #${order.id}</span>
          <span class="order-date"><i class="fa-regular fa-calendar"></i> ${order.date}</span>
        </div>
        <div style="display: flex; align-items: center; gap: 8px;">
          <span class="order-status-badge ${order.statusBadge || 'shipping'}">
            <i class="fa-solid fa-truck-fast"></i> ${order.status || 'กำลังจัดส่ง'}
          </span>
          <button class="order-delete-single-btn" onclick="deleteOrder('${order.id}')" title="ลบรายการนี้">
            <i class="fa-solid fa-trash-can"></i>
          </button>
        </div>
      </div>

      <!-- Mini 5-Step Shipping Progress -->
      <div class="order-mini-stepper">
        <div class="mini-stepper-title">
          <span><i class="fa-solid fa-route" style="color:var(--primary);"></i> สถานะการจัดส่ง (ขั้นที่ ${stepNum}/5)</span>
          <span style="color:var(--primary); font-size:0.76rem;">📍 ${curLoc}</span>
        </div>
        <div class="mini-stepper-track">
          <div class="mini-stepper-fill" style="width: ${fillPercent}%;"></div>
          <div class="mini-step-dot ${stepNum >= 1 ? (stepNum === 1 ? 'active' : 'done') : ''}" title="สั่งซื้อสำเร็จ">
            <i class="fa-solid fa-check"></i>
          </div>
          <div class="mini-step-dot ${stepNum >= 2 ? (stepNum === 2 ? 'active' : 'done') : ''}" title="เตรียมพัสดุ">
            <i class="fa-solid fa-box"></i>
          </div>
          <div class="mini-step-dot ${stepNum >= 3 ? (stepNum === 3 ? 'active' : 'done') : ''}" title="ส่งมอบขนส่ง">
            <i class="fa-solid fa-truck-moving"></i>
          </div>
          <div class="mini-step-dot ${stepNum >= 4 ? (stepNum === 4 ? 'active' : 'done') : ''}" title="กำลังนำจ่าย">
            <i class="fa-solid fa-motorcycle"></i>
          </div>
          <div class="mini-step-dot ${stepNum >= 5 ? 'done' : ''}" title="ส่งสำเร็จ">
            <i class="fa-solid fa-house-chimney"></i>
          </div>
        </div>
      </div>

      <!-- Shipping Info Bar -->
      <div class="order-shipping-meta-box">
        <div>
          <strong><i class="fa-solid fa-truck-fast"></i> ${courierName}</strong>
          <span style="margin: 0 6px; color: #94a3b8;">|</span>
          เลขพัสดุ: <code style="font-weight:700;">${trackingNo}</code>
          <button type="button" class="tracking-copy-btn" onclick="copyTrackingNumber('${trackingNo}')" style="margin-left: 6px;" title="คัดลอกเลขพัสดุ">
            <i class="fa-regular fa-copy"></i> คัดลอก
          </button>
        </div>
        <button type="button" class="order-track-btn-sm" onclick="trackSpecificOrder('${order.id}')">
          <i class="fa-solid fa-location-crosshairs"></i> ดูสถานะจัดส่งสด
        </button>
      </div>

      <div class="order-card-items">
        ${itemsHtml}
      </div>

      <div class="order-card-footer">
        <div class="order-delivery-info">
          <div><i class="fa-solid fa-location-dot" style="color: var(--primary);"></i> <strong>ที่อยู่จัดส่ง:</strong> ${order.address}</div>
          <div><i class="fa-solid fa-wallet" style="color: var(--primary);"></i> <strong>ชำระเงิน:</strong> ${order.paymentLabel || 'เก็บเงินปลายทาง'}</div>
        </div>
        <div class="order-total-block">
          <span class="order-total-label">ยอดชำระสุทธิ (${order.totalItems || 1} ชิ้น):</span>
          <span class="order-total-amount">฿${Number(order.totalPrice || 0).toLocaleString()}</span>
        </div>
      </div>
    `;
    container.appendChild(card);
  });
}

// Delete single order
function deleteOrder(orderId) {
  if (!confirm(`คุณต้องการลบประวัติคำสั่งซื้อ #${orderId} ใช่หรือไม่?`)) return;

  let orders = getOrdersDB();
  orders = orders.filter(o => o.id !== orderId);
  localStorage.setItem("opo_orders", JSON.stringify(orders));

  renderOrderHistory();
  showToast(`ลบประวัติคำสั่งซื้อ #${orderId} แล้ว`);
  logEmulator("ORDER_DELETE", `Deleted order #${orderId}`);
}

// Clear all orders for current user
function clearOrderHistory() {
  if (!currentUser) return;
  if (!confirm("คุณต้องการลบประวัติการสั่งซื้อทั้งหมดของคุณใช่หรือไม่?")) return;

  let orders = getOrdersDB();
  orders = orders.filter(o => o.userId !== currentUser.id && o.userEmail !== currentUser.email);
  localStorage.setItem("opo_orders", JSON.stringify(orders));

  renderOrderHistory();
  showToast("ลบประวัติการสั่งซื้อทั้งหมดเรียบร้อยแล้ว");
  logEmulator("ORDER_CLEAR", `Cleared all orders for user ${currentUser.name}`);
}

// =========================================================
// LIVE SHIPPING TRACKING LOGIC (ระบบติดตามสถานะการจัดส่งพัสดุ)
// =========================================================

function openOrderTrackingModal(prefillCode = '') {
  const modal = document.getElementById("orderTrackingModal");
  if (!modal) return;
  modal.classList.add("active");

  // Populate recent order chips from localStorage if available
  const chipsContainer = document.getElementById("userRecentOrderChips");
  if (chipsContainer) {
    const orders = getOrdersDB();
    if (orders.length > 0) {
      const recent = orders.slice(0, 2);
      chipsContainer.innerHTML = recent.map(o => `
        <button type="button" class="quick-chip" onclick="quickTrackCode('${o.id}')" style="background:#f0fdf4; border-color:#86efac; color:#166534;">
          <i class="fa-solid fa-bag-shopping"></i> #${o.id} (คำสั่งซื้อของคุณ)
        </button>
      `).join('');
    } else {
      chipsContainer.innerHTML = '';
    }
  }

  const input = document.getElementById("trackingSearchInput");
  if (prefillCode && input) {
    input.value = prefillCode.trim();
    const clearBtn = document.getElementById("trackingClearBtn");
    if (clearBtn) clearBtn.style.display = "block";
    executeTrackOrder();
  } else if (input) {
    input.focus();
  }
}

function closeOrderTrackingModal() {
  const modal = document.getElementById("orderTrackingModal");
  if (modal) modal.classList.remove("active");
}

function trackFromHome() {
  const homeInput = document.getElementById("homeTrackInput");
  const val = homeInput ? homeInput.value.trim() : '';
  if (!val) {
    showToast("กรุณากรอกเลขคำสั่งซื้อ เช่น OPO782190");
    openOrderTrackingModal();
    return;
  }
  openOrderTrackingModal(val);
}

function quickTrackCode(code) {
  const input = document.getElementById("trackingSearchInput");
  if (input) {
    input.value = code;
    const clearBtn = document.getElementById("trackingClearBtn");
    if (clearBtn) clearBtn.style.display = "block";
    executeTrackOrder();
  }
}

function trackSpecificOrder(orderId) {
  closeOrderHistoryModal();
  openOrderTrackingModal(orderId);
}

function clearTrackingSearch() {
  const input = document.getElementById("trackingSearchInput");
  const clearBtn = document.getElementById("trackingClearBtn");
  if (input) input.value = '';
  if (clearBtn) clearBtn.style.display = "none";
  const resultArea = document.getElementById("trackingResultArea");
  if (resultArea) {
    resultArea.innerHTML = `
      <div class="tracking-welcome-state">
        <div class="tracking-radar-anim">
          <i class="fa-solid fa-truck-moving"></i>
        </div>
        <h4>พร้อมตรวจสอบสถานะการจัดส่งทุกขั้นตอน</h4>
        <p>ระบบติดตามพัสดุเชื่อมต่อกับ Flash Express, Kerry Express และทีมจัดส่ง OPO Direct<br>กรุณากรอกเลขคำสั่งซื้อหรือเบอร์โทรศัพท์ของคุณ หรือคลิกตัวอย่างด้านบนเพื่อดูตัวอย่างเส้นทางพัสดุสด</p>
      </div>
    `;
  }
}

async function executeTrackOrder() {
  const input = document.getElementById("trackingSearchInput");
  const query = input ? input.value.trim() : '';
  const clearBtn = document.getElementById("trackingClearBtn");
  if (clearBtn) clearBtn.style.display = query ? "block" : "none";

  if (!query) {
    showToast("กรุณาระบุเลขคำสั่งซื้อ หรือเลขพัสดุ หรือเบอร์โทรศัพท์");
    return;
  }

  const resultArea = document.getElementById("trackingResultArea");
  if (!resultArea) return;

  resultArea.innerHTML = `
    <div style="text-align: center; padding: 3rem 1rem;">
      <i class="fa-solid fa-spinner fa-spin" style="font-size: 2.2rem; color: var(--primary); margin-bottom: 12px;"></i>
      <div style="font-size: 1rem; font-weight: 600; color: var(--text-main);">กำลังเชื่อมต่อข้อมูลสถานะพัสดุสด...</div>
      <div style="font-size: 0.85rem; color: var(--text-muted); margin-top: 4px;">ค้นหาข้อมูลสำหรับ "${query}" จากระบบคลาวด์และขนส่ง</div>
    </div>
  `;

  try {
    const res = await fetch(`orders_api.php?action=track&query=${encodeURIComponent(query)}`);
    const data = await res.json();

    if (data.success && data.order && data.tracking) {
      renderTrackingResult(data.order, data.tracking);
      logEmulator("TRACKING_FOUND", `Found tracking for query: ${query} (Status: ${data.tracking.statusLabel})`);
      return;
    }
  } catch (err) {
    console.warn("orders_api.php track fetch error, checking local storage cache:", err);
  }

  // Fallback: Check local storage
  const cleanQ = query.replace(/[#\s]/g, '').toLowerCase();
  const localOrders = getOrdersDB();
  const matched = localOrders.find(o => 
    String(o.id).toLowerCase() === cleanQ ||
    String(o.phone || '').replace(/\D/g, '') === cleanQ.replace(/\D/g, '') ||
    String(o.trackingNumber || '').toLowerCase() === cleanQ
  );

  if (matched) {
    // Generate simulated tracking payload
    const s = String(matched.statusKey || matched.status || 'shipped').toLowerCase();
    let currentStep = 3;
    let statusKey = 'shipped';
    let statusLabel = 'อยู่ระหว่างการจัดส่ง (Flash Express)';
    if (s.includes('pending') || s.includes('รอ')) { currentStep = 1; statusKey = 'pending'; statusLabel = 'สั่งซื้อสำเร็จ (รอดำเนินการ)'; }
    else if (s.includes('pack') || s.includes('เตรียม')) { currentStep = 2; statusKey = 'packing'; statusLabel = 'กำลังจัดเตรียมพัสดุและแพ็คสินค้า'; }
    else if (s.includes('out') || s.includes('นำส่ง') || s.includes('นำจ่าย')) { currentStep = 4; statusKey = 'out_for_delivery'; statusLabel = 'พนักงานกำลังนำจ่ายพัสดุถึงคุณ'; }
    else if (s.includes('complete') || s.includes('สำเร็จ')) { currentStep = 5; statusKey = 'completed'; statusLabel = 'จัดส่งพัสดุสำเร็จเรียบร้อย'; }

    const fakeTracking = {
      orderCode: matched.id,
      statusKey: statusKey,
      currentStep: currentStep,
      totalSteps: 5,
      progressPercent: [0, 15, 38, 65, 88, 100][currentStep] || 65,
      statusLabel: statusLabel,
      statusBadge: (currentStep === 5) ? 'completed' : 'shipping',
      courier: matched.courier || 'Flash Express (OPO Direct)',
      trackingNumber: matched.trackingNumber || ('TH' + String(matched.id).replace(/\D/g, '') + 'FL'),
      currentLocation: matched.currentLocation || 'ศูนย์คัดแยกสินค้าภาคกลาง (บางนา-วังน้อย)',
      estimatedDelivery: '1-2 วันทำการ',
      rider: { name: 'คุณสมหมาย จัดส่งไว', phone: '082-345-6789' },
      steps: [
        { step: 1, key: 'pending', title: 'สั่งซื้อสินค้าสำเร็จ', subtitle: 'ระบบได้รับคำสั่งซื้อและยืนยันข้อมูลเรียบร้อยแล้ว', location: 'ระบบคำสั่งซื้อ OPO Online', icon: 'fa-solid fa-file-invoice-dollar', time: matched.date || 'วันนี้', status: currentStep >= 1 ? 'done' : 'pending' },
        { step: 2, key: 'packing', title: 'กำลังเตรียมพัสดุ & แพ็คสินค้า', subtitle: 'ร้านค้าตรวจสอบความเรียบร้อยของเครื่องตัดหญ้าและบรรจุลงกล่อง', location: 'คลังสินค้าหลัก OPO Express Hub', icon: 'fa-solid fa-box-open', time: currentStep >= 2 ? 'เสร็จสิ้น' : 'รอดำเนินการ', status: currentStep > 2 ? 'done' : (currentStep === 2 ? 'active' : 'pending') },
        { step: 3, key: 'shipped', title: 'บริษัทขนส่งเข้ารับพัสดุแล้ว', subtitle: 'ส่งมอบพัสดุให้ Flash Express แล้ว อยู่ระหว่างเดินทาง', location: 'ศูนย์กระจายสินค้าภาคกลาง (บางนา - วังน้อย)', icon: 'fa-solid fa-truck-moving', time: currentStep >= 3 ? 'เสร็จสิ้น' : 'รอดำเนินการ', status: currentStep > 3 ? 'done' : (currentStep === 3 ? 'active' : 'pending') },
        { step: 4, key: 'out_for_delivery', title: 'พนักงานกำลังนำส่งพัสดุ (Out for Delivery)', subtitle: 'พัสดุถึงสาขาปลายทางแล้ว พนักงานนำส่งกำลังเดินทาง กรุณารอรับสายโทรศัพท์', location: 'สาขาปลายทางในพื้นที่ของคุณ', icon: 'fa-solid fa-motorcycle', time: currentStep >= 4 ? 'วันนี้' : 'รอดำเนินการ', status: currentStep > 4 ? 'done' : (currentStep === 4 ? 'active' : 'pending') },
        { step: 5, key: 'completed', title: 'จัดส่งพัสดุสำเร็จเรียบร้อย', subtitle: 'ลูกค้าได้รับสินค้าเรียบร้อยแล้ว ขอขอบคุณที่เลือกใช้บริการ OPO', location: matched.address, icon: 'fa-solid fa-circle-check', time: currentStep >= 5 ? 'เสร็จสิ้น' : 'คาดว่าจะได้รับใน 1-2 วัน', status: currentStep >= 5 ? 'done' : 'pending' }
      ]
    };

    renderTrackingResult(matched, fakeTracking);
    return;
  }

  // Not found
  resultArea.innerHTML = `
    <div style="text-align: center; padding: 2.5rem 1rem; background: #fff1f2; border-radius: 16px; border: 1.5px solid #fecdd3;">
      <i class="fa-solid fa-circle-exclamation" style="font-size: 2.5rem; color: #e11d48; margin-bottom: 10px;"></i>
      <h4 style="color: #9f1239; margin-bottom: 6px;">ไม่พบข้อมูลพัสดุสำหรับ "${query}"</h4>
      <p style="color: #4c0519; font-size: 0.88rem; max-width: 480px; margin: 0 auto 1.2rem auto; line-height: 1.6;">
        กรุณาตรวจสอบความถูกต้องของเลขที่คำสั่งซื้อ (เช่น OPO782190) หรือเบอร์โทรศัพท์ที่ใช้สั่งซื้อ หรือคลิกตัวอย่างคำสั่งซื้อด้านบนเพื่อทดสอบ
      </p>
      <div style="display: flex; gap: 10px; justify-content: center; flex-wrap: wrap;">
        <button type="button" class="btn btn-outline" onclick="quickTrackCode('OPO782190')">
          <i class="fa-solid fa-lightbulb" style="color: #f59e0b;"></i> ลองดูตัวอย่าง #OPO782190
        </button>
        <button type="button" class="btn btn-primary" onclick="clearTrackingSearch()">
          <i class="fa-solid fa-rotate-left"></i> ค้นหาใหม่
        </button>
      </div>
    </div>
  `;
}

function renderTrackingResult(order, tracking) {
  const resultArea = document.getElementById("trackingResultArea");
  if (!resultArea) return;

  const stepsHtml = (tracking.steps || []).map((s, idx) => {
    let stateClass = s.status || 'pending';
    let iconClass = s.icon || 'fa-solid fa-circle-dot';
    if (stateClass === 'done') iconClass = 'fa-solid fa-check';

    return `
      <div class="stepper-node ${stateClass}">
        <div class="stepper-node-circle">
          <i class="${iconClass}"></i>
        </div>
        <div class="stepper-node-title">${s.title}</div>
        <div class="stepper-node-time">${s.time}</div>
      </div>
    `;
  }).join('');

  // Items list in shipment
  let itemsHtml = "";
  const items = order.items || [];
  if (items.length > 0) {
    itemsHtml = items.map(it => {
      const prod = it.product || it;
      const img = prod.image || 'images/opo_lawn_mower_1_1788367996528.jpg';
      const name = prod.name || 'เครื่องตัดหญ้าไฟฟ้า OPO';
      const qty = it.quantity || 1;
      const price = prod.price || order.totalAmount || 0;
      return `
        <div class="order-item-mini" style="background:#ffffff; border:1px solid #e2e8f0;">
          <img src="${img}" alt="${name}" class="order-item-img" style="width:44px; height:44px;">
          <div class="order-item-info">
            <div class="order-item-title" style="font-size:0.86rem;">${name}</div>
            <div class="order-item-meta">จำนวน: ${qty} ชิ้น • ฿${(price * qty).toLocaleString()}</div>
          </div>
        </div>
      `;
    }).join('');
  } else {
    itemsHtml = `<div style="font-size:0.85rem; color:#64748b;">เครื่องตัดหญ้าไฟฟ้า OPO พร้อมชุดอุปกรณ์ครบเซ็ต</div>`;
  }

  const orderCode = order.orderCode || order.id || tracking.orderCode;
  const trackingNumber = tracking.trackingNumber || order.trackingNumber || 'TH889124019FL';
  const courier = tracking.courier || order.courier || 'Flash Express';
  const customerName = order.customerName || order.name || 'ลูกค้า OPO';
  const customerPhone = order.customerPhone || order.phone || '-';
  const customerAddress = order.customerAddress || order.address || 'ที่อยู่จัดส่ง';

  resultArea.innerHTML = `
    <div class="tracking-result-card">
      
      <!-- Top Overview Banner -->
      <div class="tracking-overview-banner">
        <div class="tracking-banner-top">
          <div>
            <div class="tracking-order-title">
              <i class="fa-solid fa-box"></i> คำสั่งซื้อ #${orderCode}
              <button type="button" class="tracking-copy-btn" onclick="copyTrackingNumber('${orderCode}')" title="คัดลอกเลขคำสั่งซื้อ">
                <i class="fa-regular fa-copy"></i> คัดลอก
              </button>
            </div>
            <div style="font-size: 0.82rem; color: #cbd5e1; margin-top: 4px;">
              <i class="fa-solid fa-truck"></i> บริษัทขนส่ง: <strong>${courier}</strong>
            </div>
          </div>
          <div class="tracking-status-pill ${tracking.statusBadge}">
            <span class="beacon-dot"></span>
            <span>${tracking.statusLabel}</span>
          </div>
        </div>

        <div class="tracking-banner-meta">
          <div class="tracking-meta-item">
            <span class="tracking-meta-label">เลขพัสดุ (Tracking No.)</span>
            <div class="tracking-meta-val">
              <code style="font-family:monospace; color:#38bdf8;">${trackingNumber}</code>
              <button type="button" class="tracking-copy-btn" onclick="copyTrackingNumber('${trackingNumber}')" title="คัดลอกเลขพัสดุ">
                <i class="fa-regular fa-copy"></i>
              </button>
            </div>
          </div>
          <div class="tracking-meta-item">
            <span class="tracking-meta-label">ประมาณการส่งมอบ</span>
            <div class="tracking-meta-val">
              <i class="fa-regular fa-calendar-check" style="color:#4ade80;"></i> ${tracking.estimatedDelivery || '1-2 วันทำการ'}
            </div>
          </div>
          <div class="tracking-meta-item">
            <span class="tracking-meta-label">ผู้รับพัสดุ</span>
            <div class="tracking-meta-val">
              <i class="fa-regular fa-user" style="color:#facc15;"></i> ${customerName} (${customerPhone})
            </div>
          </div>
        </div>
      </div>

      <!-- 5-Step Stepper Progress Card -->
      <div class="tracking-stepper-card">
        <div class="stepper-header">
          <h4>
            <i class="fa-solid fa-route" style="color: var(--primary);"></i> เส้นทางการจัดส่งพัสดุ
          </h4>
          <span class="stepper-progress-text">ขั้นตอนที่ ${tracking.currentStep} จาก 5 (ความคืบหน้า ${tracking.progressPercent}%)</span>
        </div>

        <div class="stepper-timeline" style="--prog-height: ${tracking.progressPercent}%;">
          <div class="stepper-timeline-progress" style="width: ${tracking.progressPercent}%;"></div>
          ${stepsHtml}
        </div>
      </div>

      <!-- Live Location & Rider Checkpoint Card -->
      <div class="tracking-location-card">
        <div class="location-info-block">
          <div class="location-pin-icon">
            <i class="fa-solid fa-location-dot"></i>
          </div>
          <div>
            <h5>ตำแหน่งล่าสุดของพัสดุ</h5>
            <p><strong>📍 ${tracking.currentLocation || 'ศูนย์กระจายสินค้า OPO Express Hub'}</strong></p>
            <div style="font-size: 0.78rem; color: #64748b; margin-top: 2px;">
              <i class="fa-regular fa-clock"></i> อัปเดตล่าสุด: ${new Date().toLocaleTimeString('th-TH', { hour: '2-digit', minute: '2-digit' })} น. (สถานะสด)
            </div>
          </div>
        </div>

        ${tracking.rider && tracking.currentStep >= 3 ? `
          <div class="rider-info-pill">
            <div class="rider-avatar">
              <i class="fa-solid fa-helmet-safety"></i>
            </div>
            <div class="rider-text">
              <strong>${tracking.rider.name}</strong>
              <a href="tel:${tracking.rider.phone}" class="rider-call-link">
                <i class="fa-solid fa-phone"></i> ${tracking.rider.phone}
              </a>
            </div>
          </div>
        ` : ''}
      </div>

      <!-- Shipment Details Card -->
      <div class="tracking-details-card">
        <h5><i class="fa-solid fa-map-location-dot" style="color:var(--primary);"></i> ที่อยู่จัดส่งปลายทาง</h5>
        <div class="tracking-dest-address">
          <strong>${customerName}</strong> (${customerPhone})<br>
          ${customerAddress}
        </div>

        <h5><i class="fa-solid fa-boxes-stacked" style="color:var(--primary);"></i> สินค้าในพัสดุนี้</h5>
        <div class="tracking-items-mini-list">
          ${itemsHtml}
        </div>
      </div>

      <!-- Action Buttons -->
      <div class="tracking-actions-bar">
        <button type="button" class="btn btn-outline" onclick="executeTrackOrder()" style="padding: 9px 18px; font-size: 0.88rem;">
          <i class="fa-solid fa-arrows-rotate"></i> อัปเดตสถานะสด (Refresh)
        </button>
        <button type="button" class="btn btn-primary" onclick="closeOrderTrackingModal(); openOrderHistoryModal();" style="padding: 9px 18px; font-size: 0.88rem; background: linear-gradient(135deg, var(--primary), #16a34a); border: none;">
          <i class="fa-solid fa-clock-rotate-left"></i> ดูประวัติคำสั่งซื้อทั้งหมด
        </button>
      </div>

    </div>
  `;
}

function copyTrackingNumber(text) {
  if (!text) return;
  navigator.clipboard.writeText(text).then(() => {
    showToast(`📋 คัดลอก "${text}" เรียบร้อยแล้ว`);
  }).catch(() => {
    // Fallback
    const t = document.createElement("textarea");
    t.value = text;
    document.body.appendChild(t);
    t.select();
    document.execCommand("copy");
    document.body.removeChild(t);
    showToast(`📋 คัดลอก "${text}" เรียบร้อยแล้ว`);
  });
}

// ======================== AUTH MODAL LOGIC ========================

function openModal(view = 'register') {
  const modal = document.getElementById("authModal");
  modal.classList.add("active");
  switchModalView(view);
}

function closeModal() {
  const modal = document.getElementById("authModal");
  modal.classList.remove("active");
}

function switchModalView(view) {
  if (view === 'register') {
    document.getElementById("registerFormView").style.display = "block";
    document.getElementById("loginFormView").style.display = "none";
  } else {
    document.getElementById("registerFormView").style.display = "none";
    document.getElementById("loginFormView").style.display = "block";
  }
}

// Auth & Emulator Logic using LocalStorage
function getUsersDB() {
  return JSON.parse(localStorage.getItem("opo_users") || "[]");
}

function saveUsersDB(users) {
  localStorage.setItem("opo_users", JSON.stringify(users));
}

// Terms and Conditions Modal Logic
function openTermsModal() {
  const modal = document.getElementById("termsModal");
  if (modal) modal.classList.add("active");
}

function closeTermsModal() {
  const modal = document.getElementById("termsModal");
  if (modal) modal.classList.remove("active");
}

function acceptTermsAndClose() {
  const checkbox = document.getElementById("regTerms");
  if (checkbox) checkbox.checked = true;
  closeTermsModal();
  showToast("ยินยอมรับข้อกำหนดและเงื่อนไขแล้ว");
}

async function handleRegister(e) {
  e.preventDefault();
  const name = (document.getElementById("pageRegName")?.value || document.getElementById("regName")?.value || "").trim();
  const email = (document.getElementById("pageRegEmail")?.value || document.getElementById("regEmail")?.value || "").toLowerCase().trim();
  const phone = (document.getElementById("pageRegPhone")?.value || document.getElementById("regPhone")?.value || "").trim();
  const password = document.getElementById("pageRegPassword")?.value || document.getElementById("regPassword")?.value || "";
  const termsCheckbox = document.getElementById("pageRegTerms") || document.getElementById("regTerms");
  const termsAccepted = termsCheckbox ? termsCheckbox.checked : true;

  if (!termsAccepted) {
    showToast("กรุณายินยอมรับข้อกำหนดและเงื่อนไขก่อนสมัครสมาชิก");
    return;
  }

  if (!name || !email || !password) {
    showToast("กรุณากรอกข้อมูลให้ครบถ้วน");
    return;
  }

  try {
    const res = await fetch("auth_api.php?action=register", {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify({ name, email, phone, password })
    });
    const result = await res.json();

    if (result.success) {
      currentUser = result.user;
      localStorage.setItem("opo_current_user", JSON.stringify(currentUser));
      updateAuthUI();
      closeModal();
      showToast(`สมัครสมาชิกสำเร็จ! ยินดีต้อนรับคุณ ${currentUser.name}`);
      if (e.target) e.target.reset();
      logEmulator("DB_REGISTER", `Registered user in MySQL database: ${currentUser.email}`);
      navigateToPage('products');
      if (cart.length > 0) openShippingModal();
      return;
    } else {
      showToast(result.message || "เกิดข้อผิดพลาดในการสมัครสมาชิก");
      return;
    }
  } catch (err) {
    console.warn("Backend auth_api.php not reachable, using offline DB mode:", err);
  }

  // Fallback กรณีไม่ได้รันผ่าน PHP Web Server
  const users = getUsersDB();
  const existingUser = users.find(u => (email && u.email === email) || (phone && u.phone === phone));
  if (existingUser) {
    showToast("อีเมลหรือเบอร์โทรศัพท์นี้ถูกใช้งานในระบบแล้ว");
    return;
  }

  const newUser = {
    id: "USR_" + Date.now(),
    name: name || "สมาชิก OPO",
    email: email || `${phone}@opo.com`,
    phone: phone || "0800000000",
    password,
    termsAccepted: true,
    createdAt: new Date().toISOString()
  };

  users.push(newUser);
  saveUsersDB(users);
  currentUser = { id: newUser.id, name: newUser.name, email: newUser.email, phone: newUser.phone };
  localStorage.setItem("opo_current_user", JSON.stringify(currentUser));
  updateAuthUI();
  closeModal();
  showToast(`สมัครสมาชิกสำเร็จ! ยินดีต้อนรับคุณ ${newUser.name}`);
  if (e.target) e.target.reset();
  navigateToPage('products');
  if (cart.length > 0) openShippingModal();
}

async function handleLogin(e) {
  e.preventDefault();
  const input = (document.getElementById("pageLoginEmail")?.value || document.getElementById("loginEmail")?.value || "").toLowerCase().trim();
  const password = document.getElementById("pageLoginPassword")?.value || document.getElementById("loginPassword")?.value || "";

  if (!input || !password) {
    showToast("กรุณากรอกอีเมล/เบอร์โทรศัพท์และรหัสผ่าน");
    return;
  }

  try {
    const res = await fetch("auth_api.php?action=login", {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify({ email: input, password })
    });
    const result = await res.json();

    if (result.success) {
      currentUser = result.user;
      localStorage.setItem("opo_current_user", JSON.stringify(currentUser));
      updateAuthUI();
      closeModal();
      showToast(`เข้าสู่ระบบสำเร็จ! ยินดีต้อนรับคุณ ${currentUser.name}`);
      logEmulator("DB_LOGIN", `Logged in user from MySQL Database: ${currentUser.email}`);
      navigateToPage('products');
      if (cart.length > 0) openShippingModal();
      return;
    } else {
      showToast(result.message || "อีเมลหรือรหัสผ่านไม่ถูกต้อง");
      return;
    }
  } catch (err) {
    console.warn("Backend auth_api.php not reachable, using offline DB mode:", err);
  }

  // Fallback กรณีเปิดไฟล์ HTML ตรงๆ โดยไม่ผ่าน PHP Web Server
  const users = getUsersDB();
  let user = users.find(u => (u.email === input || u.phone === input) && u.password === password);

  if (!user) {
    const userByLogin = users.find(u => u.email === input || u.phone === input);
    if (userByLogin && userByLogin.password !== password) {
      showToast("รหัสผ่านไม่ถูกต้อง กรุณาลองใหม่อีกครั้ง");
      return;
    }

    const autoName = input.includes("@") ? input.split("@")[0] : "คุณลูกค้า OPO";
    const newUser = {
      id: "USR_" + Date.now(),
      name: autoName,
      email: input.includes("@") ? input : `${input}@opo-mower.com`,
      phone: input.includes("@") ? "0812345678" : input,
      password: password,
      termsAccepted: true,
      createdAt: new Date().toISOString()
    };
    users.push(newUser);
    saveUsersDB(users);
    user = newUser;
  }

  currentUser = { id: user.id, name: user.name, email: user.email, phone: user.phone };
  localStorage.setItem("opo_current_user", JSON.stringify(currentUser));
  updateAuthUI();
  closeModal();
  showToast(`ยินดีต้อนรับคุณ ${user.name}`);
  navigateToPage('products');
  if (cart.length > 0) openShippingModal();
}

async function checkLoggedInUser() {
  try {
    const res = await fetch("auth_api.php?action=me");
    const data = await res.json();
    if (data.success && data.loggedIn && data.user) {
      currentUser = data.user;
      localStorage.setItem("opo_current_user", JSON.stringify(currentUser));
      updateAuthUI();
      return;
    }
  } catch (e) {
    // offline fallback
  }

  const saved = localStorage.getItem("opo_current_user");
  if (saved) {
    currentUser = JSON.parse(saved);
    updateAuthUI();
  }
}

async function logout() {
  try {
    await fetch("auth_api.php?action=logout");
  } catch (e) {
    // ignore
  }
  logEmulator("AUTH_LOGOUT", `User logged out: ${currentUser ? currentUser.name : 'Guest'}`);
  currentUser = null;
  localStorage.removeItem("opo_current_user");
  updateAuthUI();
  showToast("ออกจากระบบเรียบร้อยแล้ว");
}

function updateAuthUI() {
  const authButtons = document.getElementById("authButtons");
  const userProfile = document.getElementById("userProfile");
  const userNameDisplay = document.getElementById("userNameDisplay");

  if (currentUser) {
    authButtons.style.display = "none";
    userProfile.style.display = "flex";
    userNameDisplay.innerText = currentUser.name;
  } else {
    authButtons.style.display = "flex";
    userProfile.style.display = "none";
  }
}

// Emulator Terminal Logging helper
function logEmulator(tag, message) {
  const logsContainer = document.getElementById("emulatorLogs");
  if (!logsContainer) return;
  const timeStr = new Date().toLocaleTimeString('th-TH');
  const logDiv = document.createElement("div");
  logDiv.className = "emulator-log";
  logDiv.innerHTML = `<span class="time">[${timeStr}] [${tag}]</span> ${message}`;
  logsContainer.appendChild(logDiv);
  logsContainer.scrollTop = logsContainer.scrollHeight;
}

// Toast Function
function showToast(message) {
  const toast = document.getElementById("toast");
  if (!toast) return;
  document.getElementById("toastMessage").innerText = message;
  toast.classList.add("show");
  setTimeout(() => {
    toast.classList.remove("show");
  }, 3500);
}

// Newsletter Subscription Handler
async function handleNewsletterSubmit(event, inputId) {
  event.preventDefault();
  const inputEl = document.getElementById(inputId);
  if (!inputEl) return;
  const email = inputEl.value.trim();

  if (!email || !email.includes('@')) {
    showToast('กรุณากรอกอีเมลให้ถูกต้อง');
    return;
  }

  const submitBtn = event.target.querySelector('button[type="submit"]');
  const originalBtnContent = submitBtn ? submitBtn.innerHTML : '';
  if (submitBtn) {
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> กำลังส่ง...';
  }

  try {
    const res = await fetch('send_mail.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ action: 'newsletter', email: email })
    });
    const result = await res.json();

    if (result.success) {
      const savedSubscribers = JSON.parse(localStorage.getItem('opo_subscribers') || '[]');
      if (!savedSubscribers.includes(email)) {
        savedSubscribers.push(email);
        localStorage.setItem('opo_subscribers', JSON.stringify(savedSubscribers));
      }
      logEmulator('NEWSLETTER', `New Subscriber Email: ${email} -> Coupon OPONEW10 [${result.mode}]`);
      showToast(result.message || '🎉 สมัครรับข่าวสารสำเร็จ! โค้ดส่วนลด 10% คือ "OPONEW10"');
      inputEl.value = '';
    } else {
      showToast('⚠️ เกิดข้อผิดพลาด: ' + (result.message || 'ไม่สามารถดำเนินการได้'));
    }
  } catch (err) {
    // Fallback locally if not running on PHP server
    const savedSubscribers = JSON.parse(localStorage.getItem('opo_subscribers') || '[]');
    if (!savedSubscribers.includes(email)) {
      savedSubscribers.push(email);
      localStorage.setItem('opo_subscribers', JSON.stringify(savedSubscribers));
    }
    logEmulator('NEWSLETTER', `Local Subscriber Email: ${email} -> Coupon OPONEW10`);
    showToast('🎉 สมัครรับข่าวสารสำเร็จ! โค้ดส่วนลด 10% คือ "OPONEW10"');
    inputEl.value = '';
  } finally {
    if (submitBtn) {
      submitBtn.disabled = false;
      submitBtn.innerHTML = originalBtnContent;
    }
  }
}

// Contact Form Handler with Real Email Sending
async function handleContactSubmit(event) {
  event.preventDefault();
  const name = document.getElementById('contactName')?.value.trim();
  const phone = document.getElementById('contactPhone')?.value.trim();
  const email = document.getElementById('contactEmail')?.value.trim();
  const recipientEmail = document.getElementById('contactRecipient')?.value.trim();
  const subject = document.getElementById('contactSubject')?.value.trim();
  const message = document.getElementById('contactMessage')?.value.trim();

  const submitBtn = document.getElementById('contactSubmitBtn');
  const originalBtnContent = submitBtn ? submitBtn.innerHTML : '';

  if (submitBtn) {
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> กำลังส่งข้อความ...';
  }

  try {
    const res = await fetch('send_mail.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({
        action: 'contact',
        name: name,
        phone: phone,
        email: email,
        recipient_email: recipientEmail,
        subject: subject,
        message: message
      })
    });
    const result = await res.json();

    if (result.success) {
      logEmulator('EMAIL_SENT', `To: ${recipientEmail || 'support@opo-mower.com'}, From: ${email}, Subject: "${subject}" [${result.mode}]`);
      showToast(result.message || '✅ ส่งข้อความไปยังอีเมลเรียบร้อยแล้ว!');
      document.getElementById('contactForm')?.reset();
    } else {
      showToast('⚠️ เกิดข้อผิดพลาด: ' + (result.message || 'ไม่สามารถส่งข้อความได้'));
    }
  } catch (err) {
    // Fallback if accessed as static HTML file
    logEmulator('EMAIL_LOCAL', `To: ${recipientEmail || 'support@opo-mower.com'}, From: ${name} (${email})`);
    showToast('✅ ส่งข้อความเรียบร้อยแล้ว (บันทึกในระบบจำลอง)');
    document.getElementById('contactForm')?.reset();
  } finally {
    if (submitBtn) {
      submitBtn.disabled = false;
      submitBtn.innerHTML = originalBtnContent;
    }
  }
}


