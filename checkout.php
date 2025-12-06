<?php
require_once __DIR__.'/config.php';
// ต้องเริ่มต้น session ก่อน
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// 1. ตรวจสอบสิทธิ์ (Authorization) - บังคับ Login
if(!isset($_SESSION['user_id'])){ 
    header("Location: login.php"); 
    exit; 
}

$uid = $_SESSION['user_id'];
$c = mysqli_query($conn,"SELECT * FROM carts WHERE user_id=$uid ORDER BY id DESC LIMIT 1");
$cart = mysqli_fetch_assoc($c);

$items = []; 
$total = 0;
$cart_id = null; // กำหนดค่าเริ่มต้น

if($cart){
    $cart_id = $cart['id'];
    // ✅ แก้ไข SQL Query: เพิ่ม FROM และ JOIN เพื่อดึงรายละเอียดหนังสือ
    $res = mysqli_query($conn,"SELECT ci.book_id, b.title, b.price, ci.quantity 
                               FROM cart_items ci 
                               JOIN books b ON b.id=ci.book_id 
                               WHERE ci.cart_id=$cart_id");
    while($row = mysqli_fetch_assoc($res)){
        $items[] = $row;
        $total += $row['price'] * $row['quantity'];
    }
}

// 2. เมื่อกดปุ่มสั่งซื้อ (Order Placement Logic)
if($_SERVER['REQUEST_METHOD']==='POST' && $items){
  // ตรวจสอบและทำความสะอาดข้อมูล
  $pm = isset($_POST['payment_method']) ? mysqli_real_escape_string($conn, $_POST['payment_method']) : 'COD';
  $addr = isset($_POST['shipping_address']) ? mysqli_real_escape_string($conn, $_POST['shipping_address']) : 'ไม่ระบุ';
  
  // ตรวจสอบข้อมูลว่างเปล่าเพิ่มเติม
  if (empty(trim($addr))) {
      $addr = 'โปรดระบุที่อยู่จัดส่ง';
  }

  mysqli_query($conn,"INSERT INTO orders (user_id,total,payment_method,shipping_address) 
                      VALUES ($uid,$total,'$pm','$addr')");
  $oid = mysqli_insert_id($conn);

  // บันทึกรายการสินค้าในคำสั่งซื้อ
  foreach($items as $it){
    $bid = mysqli_real_escape_string($conn, $it['book_id']);
    $q   = $it['quantity'];
    $p   = $it['price'];
    mysqli_query($conn,"INSERT INTO order_items (order_id,book_id,quantity,price) 
                        VALUES ($oid,'$bid',$q,$p)");
  }

  // ล้างตะกร้า (ถ้ามีการสร้าง cart_id)
  if($cart_id){
    mysqli_query($conn,"DELETE FROM cart_items WHERE cart_id=$cart_id");
    mysqli_query($conn,"DELETE FROM carts WHERE id=$cart_id");
  }

  header("Location: orders.php?placed=1"); exit;
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ชำระเงิน - ยืนยันคำสั่งซื้อ</title>
    
    <style>
/* --- 1. การจัดวางและพื้นหลัง (UX/UI Style) --- */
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
    max-width: 900px; 
    margin-top: 20px; 
    padding: 0 20px;
    box-sizing: border-box;
    display: flex;
    gap: 30px; 
    align-items: flex-start; 
}

.checkout-area {
    flex: 1; 
    min-width: 45%;
}

.summary-area {
    flex: 1; 
    min-width: 45%;
}

/* --- 6. Navigation Bar (Navbar) สไตล์ --- */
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

/* --- 7. Checkout Form & Summary Styles --- */
.checkout-card {
    background-color: #FFFFFF;
    padding: 30px;
    border-radius: 8px;
    box-shadow: 0 4px 16px rgba(0, 0, 0, 0.1);
    margin-bottom: 20px;
    width: 100%;
}

h1, h2 {
    color: #3c75ccff;
    border-bottom: 2px solid #EEE;
    padding-bottom: 10px;
    margin-top: 0;
    margin-bottom: 20px;
}

.form-group {
    margin-bottom: 20px;
}

.form-group label {
    display: block;
    margin-bottom: 8px;
    color: #333;
    font-weight: bold;
}

.form-control {
    width: 100%;
    padding: 12px;
    border: 1px solid #DDD;
    border-radius: 4px;
    box-sizing: border-box;
    font-size: 16px;
}

textarea.form-control {
    resize: vertical;
    min-height: 100px;
}

.btn-checkout {
    display: block;
    width: 100%;
    background-color: #4CAF50; 
    color: white;
    padding: 15px 20px;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    font-size: 18px;
    font-weight: bold;
    margin-top: 20px;
    transition: background-color 0.2s;
}

.btn-checkout:hover {
    background-color: #45A049;
}

/* Summary List */
.summary-list {
    list-style: none;
    padding: 0;
    margin: 0 0 20px 0;
}

.summary-list li {
    display: flex;
    justify-content: space-between;
    padding: 10px 0;
    border-bottom: 1px dotted #DDD;
    font-size: 15px;
}

.summary-list li:last-child {
    border-bottom: none;
}

.total-summary {
    display: flex;
    justify-content: space-between;
    padding: 15px 0;
    font-size: 22px;
    font-weight: bold;
    color: #D0011B;
    border-top: 2px solid #333;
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
    
    <div class="checkout-area">
        <div class="checkout-card">
            <h1>ที่อยู่และวิธีการชำระเงิน</h1>
            <?php if(!$items): ?>
                <p>ตะกร้าว่างเปล่า กรุณากลับไปที่ <a href="books.php">รายการหนังสือ</a> เพื่อเพิ่มสินค้า</p>
            <?php else: ?>
                <form method="post">
                    
                    <div class="form-group">
                        <label for="pm-input">วิธีชำระเงิน:</label>
                        <input type="text" id="pm-input" name="payment_method" value="COD (เก็บเงินปลายทาง)" class="form-control" readonly>
                    </div>

                    <div class="form-group">
                        <label for="address-input">ที่อยู่จัดส่ง:</label>
                        <textarea id="address-input" name="shipping_address" class="form-control" placeholder="กรุณากรอกที่อยู่จัดส่งโดยละเอียด" required></textarea>
                    </div>

                    <button type="submit" class="btn-checkout">ยืนยันสั่งซื้อและชำระเงิน (<?=number_format($total, 2)?> บาท)</button>
                </form>
            <?php endif; ?>
        </div>
    </div>
    
    <?php if($items): ?>
    <div class="summary-area">
        <div class="checkout-card">
            <h2>สรุปคำสั่งซื้อ</h2>
            <ul class="summary-list">
                <?php foreach($items as $it): ?>
                    <li>
                        <span><?= htmlspecialchars($it['title']) ?></span> 
                        <span><?= $it['quantity'] ?> x <?= number_format($it['price'], 2) ?> = **<?= number_format($it['price']*$it['quantity'], 2) ?>**</span>
                    </li>
                <?php endforeach; ?>
            </ul>
            
            <div class="total-summary">
                <span>ยอดรวมทั้งหมด:</span>
                <span><?= number_format($total, 2) ?> บาท</span>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>

</body>
</html>