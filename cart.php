<?php
require_once __DIR__.'/config.php';
// ต้องเริ่มต้น session ก่อน
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// 1. ตรวจสอบสิทธิ์ (Authorization) - บังคับ Login ก่อนเข้าถึงหน้า Cart
if(!isset($_SESSION['user_id'])){ 
    header("Location: login.php"); 
    exit; 
}

$uid=$_SESSION['user_id'];

// 2. ดึง Cart ID หรือสร้าง Cart ใหม่
$c=mysqli_query($conn,"SELECT * FROM carts WHERE user_id=$uid ORDER BY id DESC LIMIT 1");
$cart=mysqli_fetch_assoc($c);

if(!$cart){ 
    // หากไม่มีตะกร้า ให้สร้างตะกร้าใหม่
    mysqli_query($conn,"INSERT INTO carts (user_id) VALUES ($uid)"); 
    $cart_id=mysqli_insert_id($conn);
} else {
    $cart_id=$cart['id'];
}

// 3. ดึงรายการสินค้าในตะกร้า
$sql = "SELECT ci.id as cart_item_id, b.id as book_code, b.title, b.price, ci.quantity 
        FROM cart_items ci 
        JOIN books b ON b.id=ci.book_id 
        WHERE ci.cart_id=$cart_id";
$res=mysqli_query($conn,$sql);

$items=[]; 
$total=0; 
while($row=mysqli_fetch_assoc($res)){ 
    $items[]=$row; 
    $total+=$row['price']*$row['quantity']; 
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ตะกร้าสินค้า</title>
    
    <style>
/* --- 1. การจัดวางและพื้นหลัง (เหมือน login.php) --- */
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
    max-width: 1000px; /* พื้นที่กว้างขึ้นสำหรับตาราง */
    margin-top: 20px; 
    padding: 0 20px;
    box-sizing: border-box;
}

/* --- 6. Navigation Bar (Navbar) สไตล์ (เหมือน login.php) --- */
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

/* --- 7. Cart Styles (ตารางสินค้า) --- */
.cart-title {
    color: #333;
    margin-bottom: 20px;
}

.empty-message {
    padding: 20px;
    background-color: #FFF;
    border: 1px solid #DDD;
    border-radius: 6px;
    text-align: center;
    color: #555;
}

.cart-table {
    width: 100%;
    border-collapse: collapse;
    background-color: #FFFFFF;
    box-shadow: 0 4px 16px rgba(0, 0, 0, 0.05);
    border-radius: 8px;
    overflow: hidden;
    margin-bottom: 20px;
}

.cart-table th, .cart-table td {
    padding: 15px;
    text-align: left;
    border-bottom: 1px solid #EEE;
}

.cart-table th {
    background-color: #F8F8F8;
    color: #333;
    font-weight: bold;
    text-transform: uppercase;
    font-size: 14px;
}

.cart-table tr:last-child td {
    border-bottom: none;
}

/* --- 8. Input และปุ่มอัพเดต --- */
.cart-table input[type="number"] {
    width: 60px;
    padding: 8px;
    border: 1px solid #DDD;
    border-radius: 4px;
    text-align: center;
}

.cart-table button {
    background-color: #0053DE;
    color: white;
    padding: 8px 12px;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    font-size: 14px;
    transition: background-color 0.2s;
}

.cart-table button:hover {
    background-color: #0040A5;
}

/* --- 9. สรุปยอดรวมและปุ่มชำระเงิน --- */
.cart-summary {
    background-color: #FFFFFF;
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0 4px 16px rgba(0, 0, 0, 0.05);
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.cart-summary p {
    font-size: 20px;
    font-weight: bold;
    color: #333;
    margin: 0;
}

.checkout-button {
    background-color: #4CAF50; /* สีเขียว */
    color: white;
    padding: 12px 25px;
    text-decoration: none;
    border-radius: 4px;
    font-size: 18px;
    font-weight: bold;
    transition: background-color 0.2s;
}

.checkout-button:hover {
    background-color: #45A049;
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
            // แสดงสถานะ Login หรือปุ่ม Login/Register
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
    <h1 class="cart-title">ตะกร้าสินค้า</h1>

    <?php if(!$items): ?>
        <p class="empty-message">ตะกร้าว่างเปล่า</p>
    <?php else: ?>
        <table class="cart-table">
            <thead>
                <tr>
                    <th>ชื่อเรื่อง</th>
                    <th>ราคา/เล่ม</th>
                    <th>จำนวน</th>
                    <th>ราคารวม</th>
                    <th>ปรับปรุง</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($items as $it): ?>
                <tr>
                    <td><?=htmlspecialchars($it['title'])?></td>
                    <td><?=number_format($it['price'], 2)?></td>
                    <td><?=$it['quantity']?></td>
                    <td><?=number_format($it['price']*$it['quantity'], 2)?></td>
                    <td>
                        <form method="post" action="update_cart.php" style="display: flex; gap: 5px;">
                            <input type="hidden" name="cart_item_id" value="<?=$it['cart_item_id']?>">
                            <input type="number" name="quantity" value="<?=$it['quantity']?>" min="0">
                            <button type="submit">อัพเดต</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        
        <div class="cart-summary">
            <p>ยอดรวม: <span style="color: #D0011B;"><?=number_format($total, 2)?></span> บาท</p>
            <a href="checkout.php" class="checkout-button">ไปชำระเงิน</a>
        </div>
    <?php endif; ?>

</div>
</body>
</html>