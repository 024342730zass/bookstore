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

// ดึงข้อมูลผู้ใช้ทั้งหมด
$result = mysqli_query($conn, "SELECT id, name, email, phone, created_at FROM users ORDER BY id ASC");


?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - รายชื่อผู้ใช้งาน</title>
    <style>
        /* Base Styling & Layout */
        body {
            font-family: 'Arial', sans-serif;
            background-color: #F8F9FA;
            color: #333;
            margin: 0;
            padding: 20px 0;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .admin-container {
            width: 100%;
            max-width: 1000px; /* จำกัดความกว้าง */
            padding: 30px;
            background-color: #FFFFFF;
            border-radius: 10px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        }

        /* Header & Navigation */
        h1 {
            color: #2C3E50;
            border-bottom: 2px solid #3498DB;
            padding-bottom: 10px;
            margin-bottom: 20px;
            font-size: 28px;
        }

        /* Back Button Style */
        .nav-link a {
            display: inline-block;
            margin-bottom: 20px;
            padding: 8px 15px;
            background-color: #7F8C8D; /* สีเทาเข้ม */
            color: white;
            text-decoration: none;
            border-radius: 5px;
            transition: background-color 0.2s;
            font-weight: bold;
        }

        .nav-link a:hover {
            background-color: #616F71;
        }

        /* Table Styling */
        .user-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        .user-table th, .user-table td {
            padding: 12px 15px;
            border-bottom: 1px solid #E0E0E0;
            text-align: left;
        }

        .user-table th {
            background-color: #34495E; /* Dark header */
            color: white;
            font-weight: bold;
            text-transform: uppercase;
        }

        .user-table tr:nth-child(even) {
            background-color: #F8F9FA; /* แถบสีสลับกัน */
        }

        .user-table tr:hover {
            background-color: #EFEFEF;
        }
        
        /* Highlight ID column */
        .user-table td:first-child {
            font-weight: bold;
            color: #3498DB;
        }
    </style>
</head>
<body>

<div class="admin-container">
    <h1>รายชื่อผู้ใช้งาน 👤</h1>

    <div class="nav-link">
        <a href="admin_dashboard.php">⬅️ กลับหน้าหลัก Admin</a>
    </div>

    <table class="user-table">
    <thead>
        <tr>
            <th>ID</th>
            <th>ชื่อ</th>
            <th>อีเมล</th>
            <th>เบอร์โทร</th>
            <th>วันที่สมัคร</th>
        </tr>
    </thead>
    <tbody>
        <?php while ($row = mysqli_fetch_assoc($result)): ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= htmlspecialchars($row['name']) ?></td>
            <td><?= htmlspecialchars($row['email']) ?></td>
            <td><?= htmlspecialchars($row['phone']) ?></td>
            <td><?= date('Y-m-d H:i', strtotime($row['created_at'])) ?></td>
        </tr>
        <?php endwhile; ?>
    </tbody>
    </table>
</div>

<?php include __DIR__ . '/footer.php'; ?>
</body>
</html>