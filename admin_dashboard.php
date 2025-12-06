<?php
require_once __DIR__ . '/config.php';

// ต้องเริ่มต้น session ก่อน
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// ตรวจสอบสิทธิ์ admin
if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
    header("Location: login.php");
    exit;
}

// กำหนดชื่อผู้ใช้สำหรับแสดงผล
$userName = isset($_SESSION['user_name']) ? htmlspecialchars($_SESSION['user_name']) : 'Admin';
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <style>
        /* Global Styles */
        body {
            font-family: 'Arial', sans-serif;
            background-color: #F8F9FA;
            color: #333;
            margin: 0;
            padding: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            min-height: 100vh;
        }
        
        /* Logout Link Container (New) */
        .header-controls {
            display: flex;
            justify-content: flex-end; /* จัดให้อยู่ด้านขวา */
            width: 100%;
            margin-bottom: 20px;
        }

        /* Main Container for the Dashboard */
        .dashboard-container {
            width: 100%;
            max-width: 800px;
            margin: 50px 20px;
            padding: 40px;
            background-color: #FFFFFF;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            position: relative; /* เพื่อรองรับปุ่ม Logout */
        }
        
        /* Logout Button Style (New) */
        .logout-button {
            position: absolute; /* วางปุ่มในตำแหน่งที่แน่นอน */
            top: 15px;
            right: 15px;
            padding: 8px 15px;
            background-color: #E74C3C; /* Red for safety/action */
            color: #FFFFFF;
            border-radius: 6px;
            text-decoration: none;
            font-size: 14px;
            font-weight: bold;
            transition: background-color 0.2s;
        }
        
        .logout-button:hover {
            background-color: #C0392B; /* Darker red on hover */
        }

        /* Header and Greetings */
        h1 {
            color: #2C3E50; /* Dark Blue */
            border-bottom: 3px solid #3498DB;
            padding-bottom: 10px;
            margin-bottom: 5px;
            font-size: 28px;
        }

        p {
            font-size: 16px;
            color: #555;
            margin-bottom: 30px;
        }

        p b {
            color: #3498DB; /* Blue for emphasis */
        }
        
        /* Menu Section */
        h2 {
            color: #2C3E50;
            margin-top: 30px;
            font-size: 24px;
        }

        .menu-grid {
            list-style: none;
            padding: 0;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }

        .menu-grid li {
            margin: 0;
        }

        /* Menu Button Style */
        .menu-button {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            text-decoration: none;
            background-color: #3498DB; /* Primary Button Blue */
            color: #FFFFFF;
            border-radius: 8px;
            font-size: 18px;
            font-weight: bold;
            transition: background-color 0.3s, transform 0.2s, box-shadow 0.3s;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            min-height: 80px;
            text-align: center;
        }

        .menu-button:hover {
            background-color: #2980B9; /* Darker Blue on hover */
            transform: translateY(-3px);
            box-shadow: 0 6px 10px rgba(0, 0, 0, 0.15);
        }

        /* Optional: Specific button color overrides */
        .menu-button[href*="books"] { background-color: #2ECC71; } /* Green for Books */
        .menu-button[href*="books"]:hover { background-color: #27AE60; }
        
        .menu-button[href*="orders"] { background-color: #F39C12; } /* Orange for Orders */
        .menu-button[href*="orders"]:hover { background-color: #E67E22; }
        
        .menu-button[href*="users"] { background-color: #9B59B6; } /* Purple for Users */
        .menu-button[href*="users"]:hover { background-color: #8E44AD; }

    </style>
</head>
<body>

<div class="dashboard-container">
    
    <a href="login.php" class="logout-button">🚪 ออกจากระบบ</a>

    <h1><i class="fas fa-tachometer-alt"></i> Admin Dashboard</h1>
    <p>สวัสดีคุณ <b><?= $userName ?></b> ยินดีต้อนรับสู่หน้าจัดการระบบ</p>

    <h2>เมนูจัดการ</h2>
    <ul class="menu-grid">
        <li><a href="admin_books.php" class="menu-button">📚 จัดการหนังสือ</a></li>
        <li><a href="admin_orders.php" class="menu-button">🛒 ดูคำสั่งซื้อทั้งหมด</a></li>
        <li><a href="admin_users.php" class="menu-button">👥 ดูผู้ใช้งาน</a></li>
    </ul>
</div>

<?php 
// Note: Assuming 'footer.php' contains the closing tags (</body></html>) 
// and potentially some content for the footer.
include __DIR__ . '/footer.php'; 
?>