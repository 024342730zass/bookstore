<?php
require_once __DIR__.'/config.php';
// 1. ต้องเริ่มต้น session ก่อน
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// 2. ตรวจสอบสิทธิ์: ถ้าไม่มี user_id และไม่มี admin_id ให้ Redirect ไปหน้า login
if (!isset($_SESSION['user_id']) && !isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

// 3. ดึงข้อมูล (เฉพาะ User)
// โค้ดนี้จะอนุญาตให้ Admin เข้าหน้าได้ แต่จะพยายามดึงข้อมูลด้วย user_id เท่านั้น
$uid = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;

$orders = [];
if ($uid) {
    $res=mysqli_query($conn,"SELECT * FROM orders WHERE user_id=$uid ORDER BY id DESC");
    while($row=mysqli_fetch_assoc($res)){ 
        $orders[]=$row; 
    }
}

// -----------------------------------------------------------
// 4. โครงสร้าง HTML/CSS/Navbar สำหรับ orders.php (แทน header.php/footer.php)
// **คุณต้องคัดลอกส่วน CSS/HTML Navbar จาก login.php มาใส่ใน orders.php นี้ด้วย**
// -----------------------------------------------------------
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>คำสั่งซื้อของฉัน</title>
    
    <style>
/* คัดลอก CSS ทั้งหมดจาก login.php มาวางที่นี่ */
body {
    background-color: #F4F4F9;
    font-family: 'Arial', sans-serif;
    display: flex;
    flex-direction: column; 
    justify-content: flex-start; 
    align-items: center; 
    padding-top: 65px; 
    margin: 0;
    min-height: 100vh;
}
.page-container {
    width: 100%;
    max-width: 1000px; /* ขยายขนาด container เพื่อให้แสดง orders ได้กว้างขึ้น */
    margin-top: 20px; 
    padding: 0 20px;
    box-sizing: border-box;
}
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
.message-success {
    color: #008000;
    background-color: #E6F7E6;
    padding: 10px;
    border: 1px solid #008000;
    border-radius: 4px;
    text-align: center;
    margin-bottom: 20px;
}
.order-card {
    background-color: #FFFFFF;
    padding: 20px;
    margin-bottom: 20px;
    border-radius: 6px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
}
.order-card h3 {
    color: #3c75ccff;
    margin-top: 0;
    border-bottom: 1px solid #EEE;
    padding-bottom: 5px;
}
.order-card ul {
    list-style: disc;
    padding-left: 20px;
    margin-top: 10px;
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
<h1>คำสั่งซื้อของฉัน</h1>

<?php if(isset($_GET['placed'])): ?><p class="message-success">ทำรายการสั่งซื้อเรียบร้อย</p><?php endif; ?>

<?php if(!$orders): ?><p>ยังไม่มีคำสั่งซื้อ</p><?php else: foreach($orders as $o): ?>
<div class="order-card">
    <h3>Order #<?=$o['id']?></h3>
    <p>สถานะ: **<?=$o['status']?>**</p>
    <p>ยอดรวม: **<?=number_format($o['total'], 2)?>** บาท</p>
    <p>วันที่สั่ง: <?=$o['order_date']?></p>
    <?php 
    $it = mysqli_query($conn,"SELECT oi.quantity, oi.price, b.id as book_code, b.title 
                             FROM order_items oi 
                             JOIN books b ON b.id=oi.book_id 
                             WHERE oi.order_id=".$o['id']);
    ?>
    <ul><?php while($row=mysqli_fetch_assoc($it)): ?>
        <li><?=htmlspecialchars($row['title'])?> x <?=$row['quantity']?> = <?=number_format($row['price']*$row['quantity'], 2)?></li>
    <?php endwhile;?></ul>
</div>
<?php endforeach; endif; ?>

</div>
</body>
</html>