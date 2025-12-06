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

// ✅ ดึงข้อมูลคำสั่งซื้อ
$result = mysqli_query($conn, "SELECT o.id, u.name, o.total, o.status, o.order_date 
                               FROM orders o 
                               JOIN users u ON u.id = o.user_id 
                               ORDER BY o.id DESC");
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - คำสั่งซื้อทั้งหมด</title>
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
            max-width: 900px; /* จำกัดความกว้างให้ดูดีขึ้น */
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

        /* Back Button */
        .nav-link a {
            display: inline-block;
            margin-bottom: 20px;
            padding: 8px 15px;
            background-color: #7F8C8D;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            transition: background-color 0.2s;
        }

        .nav-link a:hover {
            background-color: #616F71;
        }

        /* Table Styling */
        .order-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        .order-table th, .order-table td {
            padding: 12px 15px;
            border-bottom: 1px solid #E0E0E0; /* เส้นบางๆ */
            text-align: left;
        }

        .order-table th {
            background-color: #34495E; /* Dark header */
            color: white;
            font-weight: bold;
            text-transform: uppercase;
        }

        .order-table tr:nth-child(even) {
            background-color: #F8F9FA; /* แถบสีสลับกัน */
        }

        .order-table tr:hover {
            background-color: #EFEFEF;
        }

        /* Status Colors (UX Improvement) */
        .status-badge {
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 0.9em;
            font-weight: bold;
        }
        .status-pending { background-color: #F39C12; color: white; } /* สีเหลือง/ส้ม */
        .status-shipped { background-color: #3498DB; color: white; } /* สีฟ้า */
        .status-completed { background-color: #27AE60; color: white; } /* สีเขียว */
        .status-cancelled { background-color: #E74C3C; color: white; } /* สีแดง */

        /* Link/Action Style */
        .action-link {
            color: #3498DB;
            text-decoration: none;
        }
    </style>
</head>
<body>

<div class="admin-container">
    <h1>คำสั่งซื้อทั้งหมด 📦</h1>

    <div class="nav-link">
        <a href="admin_dashboard.php">⬅️ กลับหน้าหลัก Admin</a>
    </div>

    <table class="order-table">
    <thead>
        <tr>
            <th>ID</th>
            <th>ลูกค้า</th>
            <th>ยอดรวม (บาท)</th>
            <th>สถานะ</th>
            <th>วันที่สั่ง</th>
            
        </tr>
    </thead>
    <tbody>
        <?php while($row = mysqli_fetch_assoc($result)): ?>
        <?php
            // กำหนดคลาส CSS ตามสถานะ
            $statusClass = '';
            switch (strtolower($row['status'])) {
                case 'pending':
                    $statusClass = 'status-pending';
                    break;
                case 'shipped':
                    $statusClass = 'status-shipped';
                    break;
                case 'completed':
                    $statusClass = 'status-completed';
                    break;
                case 'cancelled':
                    $statusClass = 'status-cancelled';
                    break;
                default:
                    $statusClass = '';
            }
        ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= htmlspecialchars($row['name']) ?></td>
            <td><?= number_format($row['total'], 2) ?></td>
            <td>
                <span class="status-badge <?= $statusClass ?>">
                    <?= htmlspecialchars($row['status']) ?>
                </span>
            </td>
            <td><?= $row['order_date'] ?></td>
            <td>
                <a href="order_detail.php?id=<?= $row['id'] ?>" class="action-link"></a>
            </td>
        </tr>
        <?php endwhile; ?>
    </tbody>
    </table>
</div>

<?php include __DIR__ . '/footer.php'; ?>
</body>
</html>