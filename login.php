<?php
require_once __DIR__ . '/config.php';
// ต้องเริ่มต้น session ก่อนใช้งาน $_SESSION
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

$errors = []; 
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // การตรวจสอบความถูกต้องเบื้องต้น
    if ($email === '') $errors[] = "กรุณากรอกอีเมลหรือชื่อผู้ใช้";
    if ($password === '') $errors[] = "กรุณากรอกรหัสผ่าน";

    if (!$errors) {
        // 🔹 เช็กในตาราง users
        $result = mysqli_query($conn, "SELECT * FROM users WHERE email='" . mysqli_real_escape_string($conn, $email) . "' LIMIT 1");
        $user = mysqli_fetch_assoc($result);

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            header("Location: books.php");
            exit;
        }

        // 🔹 ถ้าไม่ใช่ user → เช็กในตาราง admins
        $result = mysqli_query($conn, "SELECT * FROM admins WHERE username='" . mysqli_real_escape_string($conn, $email) . "' LIMIT 1");
        $admin = mysqli_fetch_assoc($result);

        if ($admin && password_verify($password, $admin['password'])) {
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['is_admin'] = true;
            $_SESSION['user_name'] = $admin['username'];
            header("Location: admin_dashboard.php");
            exit;
        }

        // ถ้าไม่เจอทั้งสอง
        $errors[] = "อีเมล/ชื่อผู้ใช้ หรือรหัสผ่านไม่ถูกต้อง";
    }
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>เข้าสู่ระบบ</title>
    
    <style>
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

/* --- 3. การแสดงข้อความแจ้งเตือน (Success & Error) --- */
.message-success {
    color: #008000;
    background-color: #E6F7E6;
    padding: 10px;
    border: 1px solid #008000;
    border-radius: 4px;
    text-align: center;
    margin-bottom: 20px;
}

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

.btn-primary {
    background-color: #0053DE;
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
    background-color: #0040A5;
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
    <div class="login-card">
        <h1 class="login-title">เข้าสู่ระบบ</h1>

        <?php if (isset($_GET['registered'])): ?>
        <p class="message-success">สมัครสมาชิกสำเร็จ กรุณาเข้าสู่ระบบ</p>
        <?php endif; ?>

        <?php if ($errors): ?>
        <ul class="message-error-list">
            <?php foreach ($errors as $e): ?>
                <li><?= htmlspecialchars($e) ?></li>
            <?php endforeach; ?>
        </ul>
        <?php endif; ?>

        <form method="post" class="login-form">
            <div class="form-group">
                <label for="email-input">อีเมลหรือชื่อผู้ใช้ (admin ใช้ username):</label>
                <input type="text" id="email-input" name="email" value="<?= htmlspecialchars($email) ?>" placeholder="ตัวอย่าง: user@example.com หรือ admin_user" class="form-control">
            </div>

            <div class="form-group">
                <label for="password-input">รหัสผ่าน:</label>
                <input type="password" id="password-input" name="password" placeholder="กรอกรหัสผ่านของคุณ" class="form-control">
            </div>

            <button type="submit" class="btn btn-primary btn-block">เข้าสู่ระบบ</button>
        </form>

    </div>
</div>
</body>
</html>