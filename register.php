<?php
require_once __DIR__ . '/config.php';
// ต้องเริ่มต้น session ก่อนใช้งาน $_SESSION (แม้ว่าหน้าสมัครสมาชิกจะยังไม่จำเป็น แต่ก็ควรใส่ไว้)
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

$errors = []; 
$name = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $password2 = $_POST['password2'];

    // การตรวจสอบความถูกต้องเบื้องต้น
    if ($name === '') $errors[] = "กรุณากรอกชื่อ";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "อีเมลไม่ถูกต้อง";
    if (strlen($password) < 6) $errors[] = "รหัสผ่านต้องมีอย่างน้อย 6 ตัวอักษร";
    if ($password !== $password2) $errors[] = "รหัสผ่านไม่ตรงกัน";
    
    if (!$errors) {
        // 🔹 เช็คอีเมลซ้ำในตาราง users
        $check = mysqli_query($conn, "SELECT id FROM users WHERE email='" . mysqli_real_escape_string($conn, $email) . "' LIMIT 1");
        if (mysqli_fetch_assoc($check)) $errors[] = "อีเมลนี้ถูกใช้แล้ว";
    }

    if (!$errors) {
        // 🔹 สมัครสมาชิกสำเร็จ
        $hash = password_hash($password, PASSWORD_BCRYPT);
        // ใช้ mysqli_real_escape_string เพื่อป้องกัน SQL Injection
        $clean_name = mysqli_real_escape_string($conn, $name);
        $clean_email = mysqli_real_escape_string($conn, $email);
        
        mysqli_query($conn, "INSERT INTO users (name, email, password) VALUES ('$clean_name', '$clean_email', '$hash')");
        
        // พาไปหน้า login พร้อมแจ้งเตือน
        header("Location: login.php?registered=1"); 
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>สมัครสมาชิก</title>
    
    <style>
/* ------------------------------------------- */
/* 💎 CSS ที่คัดลอกและปรับมาจากหน้า Login */
/* ------------------------------------------- */

/* --- 1. การจัดวางและพื้นหลัง --- */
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
    max-width: 400px;
    /* ปรับตำแหน่งตรงกลางหน้าจอตามหน้า Login */
    margin-top: 100px; 
    margin-bottom: 50px;
}

/* --- 2. Login Card (กล่องฟอร์ม) --- */
.login-card {
    background-color: #FFFFFF;
    padding: 35px 30px;
    border-radius: 8px;
    box-shadow: 0 4px 16px rgba(0, 0, 0, 0.1);
    box-sizing: border-box;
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

.login-title {
    color: #421111ff;
    text-align: center;
    margin-bottom: 30px;
    font-size: 26px;
    font-weight: bold;
}

/* --- 3. การแสดงข้อความแจ้งเตือน (Error) --- */
.message-error-list {
    list-style: none;
    padding: 10px 15px;
    background-color: #FFF2F2;
    border: 1px solid #D0011B;
    color: #D0011B;
    border-radius: 4px;
    margin-bottom: 20px;
    font-size: 14px;
}
.message-error-list li {
    margin: 5px 0;
}

/* --- 4. ฟอร์มและ Input --- */
.form-group {
    margin-bottom: 20px;
}

.form-group label {
    display: block;
    margin-bottom: 8px;
    color: #333;
    font-size: 14px;
    font-weight: 500;
}

.form-control {
    width: 100%;
    padding: 12px 15px;
    border: 1px solid #DDD;
    border-radius: 4px;
    box-sizing: border-box;
    font-size: 16px;
    transition: border-color 0.3s, box-shadow 0.3s;
}

.form-control:focus {
    border-color: #0053DE;
    outline: none;
    box-shadow: 0 0 0 1px #0053DE;
}

/* --- 5. ปุ่ม (Button) --- */
.btn-block {
    display: block;
    width: 100%;
}
/* เปลี่ยนสีปุ่มสมัครสมาชิกเป็นสีเขียว เพื่อแยกจากปุ่ม Login */
.btn-primary { 
    background-color: #4CAF50; /* ใช้สีเขียว */
    color: white;
    padding: 12px 20px;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    font-size: 16px;
    font-weight: bold;
    margin-top: 10px; 
    transition: background-color 0.2s;
}

.btn-primary:hover {
    background-color: #45A049; /* สีเขียวเข้มกว่า */
}

/* 🆕 สไตล์สำหรับลิงก์เข้าสู่ระบบด้านล่างฟอร์มสมัคร */
.alternate-action {
    text-align: center;
    margin-top: 25px;
    font-size: 14px;
}

.alternate-action a {
    color: #0053DE;
    text-decoration: none;
    font-weight: bold;
}

.alternate-action a:hover {
    text-decoration: underline;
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
            // Logic Navbar เหมือนหน้า Login/Books
            if (isset($_SESSION['user_id'])): 
            ?>
                <li>
                    <span>Logged in as <?= htmlspecialchars(isset($_SESSION['user_name']) ? $_SESSION['user_name'] : 'user') ?></span>
                </li>
                <li><a href="logout.php">Logout</a></li>
            <?php else: ?>
                <li><a href="login.php">เข้าสู่ระบบ</a></li>
                <li style="border-bottom: 2px solid #FFBB00;"><a href="register.php">สมัครสมาชิก</a></li>
            <?php endif; ?>
        </ul>
    </div>
</header>
<div class="page-container">
    <div class="login-card"> 
        <h1 class="login-title">สมัครสมาชิก</h1> 
        
        <?php if ($errors): ?>
        <ul class="message-error-list">
            <?php foreach ($errors as $e): ?>
                <li><?= htmlspecialchars($e) ?></li>
            <?php endforeach; ?>
        </ul>
        <?php endif; ?>

        <form method="post" class="login-form">
            <div class="form-group">
                <label for="name-input">ชื่อ:</label>
                <input type="text" id="name-input" name="name" value="<?= htmlspecialchars($name) ?>" placeholder="กรอกชื่อของคุณ" class="form-control" required>
            </div>
            
            <div class="form-group">
                <label for="email-input">อีเมล:</label>
                <input type="email" id="email-input" name="email" value="<?= htmlspecialchars($email) ?>" placeholder="ตัวอย่าง: user@example.com" class="form-control" required>
            </div>
            
            <div class="form-group">
                <label for="password-input">รหัสผ่าน (อย่างน้อย 6 ตัว):</label>
                <input type="password" id="password-input" name="password" placeholder="กรอกรหัสผ่าน" class="form-control" required>
            </div>
            
            <div class="form-group">
                <label for="password2-input">ยืนยันรหัสผ่าน:</label>
                <input type="password" id="password2-input" name="password2" placeholder="ยืนยันรหัสผ่านอีกครั้ง" class="form-control" required>
            </div>
            
            <button type="submit" class="btn btn-primary btn-block">สมัครสมาชิก</button>
        </form>
        
        <div class="alternate-action">
            มีบัญชีอยู่แล้ว? <a href="login.php">เข้าสู่ระบบ</a>
        </div>
        
    </div>
</div>

</body>
</html>