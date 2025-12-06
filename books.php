<?php
require_once __DIR__ . '/config.php';
// ต้องเริ่มต้น session ก่อน
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// ดึงข้อมูลหนังสือ
$result = mysqli_query($conn,"SELECT * FROM books ORDER BY id ASC");
$books=[]; 
while($row=mysqli_fetch_assoc($result)){ 
    $books[]=$row; 
}

// เลือก 3-5 เล่มแรก สำหรับโปรโมท (Slider)
$promo_books = array_slice($books, 1, 7);
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>รายการหนังสือ</title>
    
    <style>
/* ------------------------------------------- */
/* ✅ 1. CSS ANIMATION CLASSES (Slowest Motion: 2.0s Duration, 0.6s Delay) */
/* ------------------------------------------- */

/* สถานะเริ่มต้น: ซ่อนและเลื่อนลงไป 30px */
.fade-in-section {
    opacity: 0;
    transform: translateY(30px);
    
    /* ➡️ ปรับเวลาเคลื่อนที่เพิ่มเป็น 2.0s เพื่อให้ช้าที่สุด */
    transition: opacity 2.0s ease-out var(--delay, 0s), transform 2.0s ease-out var(--delay, 0s); 
    
    will-change: opacity, transform; 
}

/* สถานะเมื่อ Animation เสร็จสมบูรณ์ (ถูกเพิ่มโดย JavaScript) */
.fade-in-section.is-visible {
    opacity: 1;
    transform: translateY(0);
}

/* ------------------------------------------- */
/* 🆕 2. PROMOTION SLIDER STYLES (NEW) */
/* ------------------------------------------- */

.promotion-container {
    margin-bottom: 40px;
    width: 100%;
    overflow: hidden; /* ซ่อนส่วนที่ล้นออกไป */
}

.promotion-slider {
    display: flex;
    overflow-x: scroll;
    scroll-snap-type: x mandatory; /* บังคับให้หยุดตรง Card พอดี */
    -webkit-overflow-scrolling: touch;
    gap: 20px;
    padding-bottom: 10px;
}

.promo-card {
    flex: 0 0 auto; /* ไม่ย่อ ไม่ขยาย ให้คงขนาดเดิม */
    width: 100%; /* ให้ Card กว้างเต็มพื้นที่หน้าจอ */
    max-width: 100%;
    scroll-snap-align: start;
    
    background-color: #FFFFFF;
    border-radius: 12px;
    box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15);
    display: flex;
    align-items: center;
    padding: 30px;
    height: 350px; /* กำหนดความสูงของ Slider */
}

.promo-image {
    width: 200px;
    height: 300px;
    object-fit: cover;
    border-radius: 8px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    margin-right: 30px;
}

.promo-content {
    max-width: 60%;
}

.promo-title {
    font-size: 32px;
    font-weight: bold;
    color: #D0011B; /* สีแดงโดดเด่น */
    margin-bottom: 10px;
}

.promo-author {
    font-size: 18px;
    color: #555;
    margin-bottom: 20px;
}

.promo-desc {
    font-size: 16px;
    color: #333;
    line-height: 1.6;
}

/* --- 1. การจัดวางและพื้นหลัง (เหมือนเดิม) --- */
body {
    background-color: #F4F4F9;
    font-family: 'Arial', sans-serif;
    display: flex;
    flex-direction: column; 
    justify-content: flex-start; 
    align-items: center; 
    padding-top: 65px; /* เผื่อพื้นที่ให้ Navbar */
    margin: 0;
    min-height: 100vh;
}

.page-container {
    width: 100%;
    max-width: 1200px; /* พื้นที่กว้างขึ้นสำหรับ Card Layout */
    margin-top: 20px; 
    padding: 0 20px;
    box-sizing: border-box;
}

/* --- 6. Navigation Bar (Navbar) สไตล์ (เหมือนเดิม) --- */
.main-navbar {
    width: 100%;
    background-color: #3c75ccff; 
    padding: 20px 0; 
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
    position: fixed; 
    top: 0;
    left: 0;
    z-index: 1000;
}

.nav-container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 20px;
    display: flex;
    justify-content: flex-end; 
    align-items: center;
}

.nav-links {
    list-style: none;
    padding: 0;
    margin: 0;
    display: flex;
}

.nav-links li {
    margin-left: 25px;
}

.nav-links a, .nav-links span {
    color: #FFFFFF;
    text-decoration: none;
    font-size: 15px;
    padding: 5px 0;
    display: block;
    font-weight: bold;
    transition: color 0.2s;
}

.nav-links a:hover {
    color: #FFBB00;
}

/* --- 7. Book List/Card Layout Styles (เหมือนเดิม) --- */
.book-list {
    display: grid;
    /* สร้าง layout แบบ grid ให้อัตโนมัติ (responsive) */
    grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); 
    gap: 30px;
    padding: 20px 0;
}

.book-card {
    background-color: #FFFFFF;
    border-radius: 8px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    overflow: hidden;
    transition: transform 0.2s, box-shadow 0.2s;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}

.book-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
}

.book-image {
    width: 100%;
    height: 300px; /* จำกัดความสูงของรูปภาพ */
    object-fit: cover;
    background-color: #EEE; /* สีพื้นหลังในกรณีที่ไม่มีรูปภาพ */
    display: block;
}

.card-content {
    padding: 15px;
    display: flex;
    flex-direction: column;
    flex-grow: 1;
}

.card-title {
    font-size: 18px;
    font-weight: bold;
    color: #3c75ccff;
    margin-bottom: 5px;
}

.card-author {
    font-size: 14px;
    color: #777;
    margin-bottom: 10px;
}

.card-price {
    font-size: 20px;
    font-weight: bold;
    color: #D0011B;
    margin-top: auto; /* ผลักไปอยู่ด้านล่างสุดของ content */
    margin-bottom: 10px;
}

.card-actions {
    padding: 15px;
    border-top: 1px solid #EEE;
    background-color: #FAFAFA;
}

.add-to-cart-form {
    display: flex;
    gap: 10px;
    align-items: center;
}

.add-to-cart-form input[type="number"] {
    width: 60px;
    padding: 8px;
    border: 1px solid #DDD;
    border-radius: 4px;
    text-align: center;
}

.add-to-cart-form button {
    flex-grow: 1;
    background-color: #4CAF50;
    color: white;
    padding: 10px;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    font-weight: bold;
    transition: background-color 0.2s;
}

.add-to-cart-form button:hover {
    background-color: #45A049;
}

.login-link {
    display: block;
    text-align: center;
    padding: 10px;
    background-color: #F0F0F0;
    color: #333;
    text-decoration: none;
    border-radius: 4px;
    transition: background-color 0.2s;
}

.login-link:hover {
    background-color: #E0E0E0;
}

h1 {
    text-align: center;
    color: #333;
    margin-bottom: 10px;
}

/* ปรับให้ Card โปรโมท แสดงผลได้ดีขึ้นบนมือถือ */
@media (max-width: 768px) {
    .promo-card {
        flex-direction: column;
        height: auto;
        padding: 20px;
        text-align: center;
    }
    .promo-image {
        width: 150px;
        height: 225px;
        margin: 0 auto 15px auto;
    }
    .promo-content {
        max-width: 100%;
    }
    .promo-title {
        font-size: 24px;
    }
}
    </style>
</head>
<body>

<header class="main-navbar">
    <div class="nav-container">
        <ul class="nav-links">
            <li><a href="books.php">Books</a></li>
            <li><a href="cart.php">Cart</a></li>
            <li><a href="orders.php">My Orders</a></li>
            
            <?php 
            if (isset($_SESSION['user_id'])): 
            ?>
                <li>
                    <span>Logged in as <?= htmlspecialchars(isset($_SESSION['user_name']) ? $_SESSION['user_name'] : 'user') ?></span>
                </li>
                <li><a href="logout.php">Logout</a></li>
            <?php else: ?>
                <li><a href="login.php">เข้าสู่ระบบ</a></li>
                <li><a href="register.php">สมัครสมาชิก</a></li>
            <?php endif; ?>
        </ul>
    </div>
</header>
<div class="page-container">
    
    <?php if (!empty($promo_books)): ?>
    <div class="promotion-container">
        <h2 style="color: #3c75ccff; margin-bottom: 15px; text-align: center;">🔥 หนังสือแนะนำประจำสัปดาห์ 🔥</h2>
        <div class="promotion-slider" id="promotion-slider">
            <?php foreach($promo_books as $p_b): ?>
            <div class="promo-card">
                <?php if ($p_b['image']): ?>
                    <img src="<?= htmlspecialchars($p_b['image']) ?>" alt="<?= htmlspecialchars($p_b['title']) ?>" class="promo-image">
                <?php else: ?>
                    <div class="promo-image" style="display: flex; align-items: center; justify-content: center; color: #777; background-color: #EEE;">
                        ไม่มีรูปภาพ
                    </div>
                <?php endif; ?>

                <div class="promo-content">
                    <div class="promo-title"><?=htmlspecialchars($p_b['title'])?></div>
                    <div class="promo-author">โดย: <?=htmlspecialchars($p_b['author'])?></div>
                    <p class="promo-desc">
                        <?=mb_substr(htmlspecialchars($p_b['description']), 0, 250, 'UTF-8') . (mb_strlen($p_b['description'], 'UTF-8') > 250 ? '...' : '')?>
                    </p>
                    
                    </a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>
    <h1>รายการหนังสือทั้งหมด</h1>
    <p style="text-align: center; color: #555; margin-bottom: 30px;">
        มีหนังสือทั้งหมด **<?= count($books) ?>** รายการในระบบ
    </p>

    <div class="book-list">
        <?php foreach($books as $b): ?>
        <div class="book-card fade-in-section">
            <?php if ($b['image']): ?>
                <img src="<?= htmlspecialchars($b['image']) ?>" alt="<?= htmlspecialchars($b['title']) ?>" class="book-image">
            <?php else: ?>
                <div class="book-image" style="display: flex; align-items: center; justify-content: center; color: #777;">
                    ไม่มีรูปภาพ
                </div>
            <?php endif; ?>

            <div class="card-content">
                <div class="card-title"><?=htmlspecialchars($b['title'])?></div>
                <div class="card-author">โดย: <?=htmlspecialchars($b['author'])?></div>
                <p style="font-size: 13px; color: #666; margin-bottom: 15px;"><?=mb_substr(htmlspecialchars($b['description']), 0, 100, 'UTF-8') . (mb_strlen($b['description'], 'UTF-8') > 100 ? '...' : '')?></p>
                <div class="card-price"><?=number_format($b['price'], 2)?> บาท</div>
            </div>

            <div class="card-actions">
                <?php if(isset($_SESSION['user_id'])): ?>
                    <form method="post" action="add_to_cart.php" class="add-to-cart-form">
                        <input type="hidden" name="book_id" value="<?=$b['id']?>">
                        <label for="qty-<?=$b['id']?>">จำนวน:</label>
                        <input type="number" id="qty-<?=$b['id']?>" name="quantity" value="1" min="1">
                        <button type="submit">เพิ่มลงตะกร้า</button>
                    </form>
                <?php else: ?>
                    <a href="login.php" class="login-link">เข้าสู่ระบบเพื่อเพิ่มลงตะกร้า</a>
                <?php endif; ?>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<script>
    // 1. จัดการ Fade-in Animation (Slowest Motion)
    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-visible');
                observer.unobserve(entry.target); 
            }
        });
    }, {
        threshold: 0.1 
    });

    const cards = document.querySelectorAll('.book-card');
    cards.forEach((card, index) => {
        // 0.6s คือค่าความหน่วงระหว่าง Card แต่ละใบ เพื่อให้ปรากฏห่างกันและดูช้า
        const delay = index * 0.6; 
        card.style.setProperty('--delay', `${delay}s`);
        observer.observe(card);
    });
    
    // -------------------------------------------
    // 🆕 2. จัดการ Promotion Slider (Auto-Scroll)
    // -------------------------------------------
    const slider = document.getElementById('promotion-slider');
    if(slider){
        let currentScroll = 0;
        const cardWidth = slider.clientWidth + 20; // ความกว้าง Card + gap (20px)
        const totalCards = slider.querySelectorAll('.promo-card').length;
        
        setInterval(() => {
            // คำนวณตำแหน่ง Scroll ถัดไป
            currentScroll++;
            if (currentScroll >= totalCards) {
                currentScroll = 0; // วนกลับไป Card แรก
                slider.scrollTo({
                    left: 0,
                    behavior: 'smooth' // เลื่อนอย่างนุ่มนวล
                });
            } else {
                slider.scrollTo({
                    left: currentScroll * cardWidth,
                    behavior: 'smooth'
                });
            }
        }, 5000); // ➡️ เลื่อนทุก 5 วินาที (ปรับค่านี้ได้ตามต้องการ)
    }

</script>

</body>
</html>