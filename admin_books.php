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

// ✅ เพิ่มหนังสือใหม่
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add'])) {
    $id     = mysqli_real_escape_string($conn, $_POST['id']);
    $title  = mysqli_real_escape_string($conn, $_POST['title']);
    $author = mysqli_real_escape_string($conn, $_POST['author']);
    $price  = floatval($_POST['price']);
    $desc   = mysqli_real_escape_string($conn, $_POST['description']);

    $imagePath = null;
    if (!empty($_FILES['image']['name'])) {
        $targetDir = "uploads/";
        if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);
        $fileName   = time() . "_" . basename($_FILES['image']['name']);
        $targetFile = $targetDir . $fileName;
        if (move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)) {
            $imagePath = $targetFile;
        }
    }

    mysqli_query($conn, "INSERT INTO books (id, title, author, price, description, image) 
                          VALUES ('$id', '$title', '$author', $price, '$desc', '$imagePath')");
    header("Location: admin_books.php");
    exit;
}

// ✅ อัปเดตหนังสือ
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update'])) {
    $id     = mysqli_real_escape_string($conn, $_POST['id']);
    $title  = mysqli_real_escape_string($conn, $_POST['title']);
    $author = mysqli_real_escape_string($conn, $_POST['author']);
    $price  = floatval($_POST['price']);
    $desc   = mysqli_real_escape_string($conn, $_POST['description']);

    $updateQuery = "UPDATE books SET title='$title', author='$author', price=$price, description='$desc'";

    if (!empty($_FILES['image']['name'])) {
        $targetDir = "uploads/";
        if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);
        $fileName   = time() . "_" . basename($_FILES['image']['name']);
        $targetFile = $targetDir . $fileName;
        if (move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)) {
            $updateQuery .= ", image='$targetFile'";
        }
    }

    $updateQuery .= " WHERE id='$id'";
    mysqli_query($conn, $updateQuery);

    header("Location: admin_books.php");
    exit;
}

// ✅ ลบหนังสือ
if (isset($_GET['delete'])) {
    $id = mysqli_real_escape_string($conn, $_GET['delete']);
    mysqli_query($conn, "DELETE FROM books WHERE id='$id'");
    header("Location: admin_books.php");
    exit;
}

// ✅ กำหนดโหมดแก้ไข
$editBook = null;
if (isset($_GET['edit'])) {
    $editId = mysqli_real_escape_string($conn, $_GET['edit']);
    $res = mysqli_query($conn, "SELECT * FROM books WHERE id='$editId'");
    $editBook = mysqli_fetch_assoc($res);
}

// ✅ ดึงรายการหนังสือ
$result = mysqli_query($conn, "SELECT * FROM books ORDER BY id ASC");


?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - จัดการหนังสือ</title>
    <style>
        /* Base Styling */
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
            max-width: 1100px; 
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
        
        /* *** STYLES FOR THE BACK BUTTON ***
        */
        .nav-links a {
            display: inline-block;
            background-color: #7F8C8D; /* Grey for secondary button */
            color: white;
            padding: 10px 15px;
            text-decoration: none;
            border-radius: 5px;
            margin-bottom: 20px;
            transition: background-color 0.2s;
        }

        .nav-links a:hover {
            background-color: #616F71;
        }
        /*
        *** END OF BACK BUTTON STYLES ***
        */

        /* Form Styling (Add/Edit) */
        .form-card {
            background-color: #ECF0F1; /* Light grey background for forms */
            padding: 25px;
            border-radius: 8px;
            margin-bottom: 30px;
            border-left: 5px solid #3498DB;
        }

        .form-card h2 {
            color: #3498DB;
            margin-top: 0;
            margin-bottom: 20px;
            border-bottom: 1px dotted #BDC3C7;
            padding-bottom: 8px;
        }

        .form-card label {
            display: block;
            margin-bottom: 15px;
            font-weight: bold;
        }

        .form-card input[type="text"], 
        .form-card input[type="number"], 
        .form-card textarea {
            width: calc(100% - 10px);
            padding: 10px;
            margin-top: 5px;
            border: 1px solid #BDC3C7;
            border-radius: 4px;
            box-sizing: border-box;
        }

        .form-card textarea {
            resize: vertical;
            min-height: 100px;
        }

        .form-card button[type="submit"] {
            background-color: #27AE60; /* Green submit button */
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
            margin-right: 10px;
            transition: background-color 0.2s;
        }

        .form-card button[type="submit"]:hover {
            background-color: #2ECC71;
        }

        .form-card a {
            color: #D35400; /* Orange for cancel link */
            text-decoration: none;
            font-weight: bold;
        }

        /* Table Styling (Book List) */
        .book-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        .book-table th, .book-table td {
            padding: 12px 15px;
            border: 1px solid #ECF0F1;
            text-align: left;
        }

        .book-table th {
            background-color: #34495E; /* Dark header */
            color: white;
            font-weight: bold;
            text-transform: uppercase;
        }

        .book-table tr:nth-child(even) {
            background-color: #F8F9FA; /* Light stripe effect */
        }

        .book-table tr:hover {
            background-color: #EFEFEF;
        }

        .book-table img {
            border-radius: 4px;
            border: 1px solid #BDC3C7;
        }
        
        /* Action Links */
        .action-link-edit {
            color: #3498DB;
            text-decoration: none;
            margin-right: 5px;
        }

        .action-link-delete {
            color: #E74C3C;
            text-decoration: none;
        }
        
    </style>
</head>
<body>

<div class="admin-container">
    <h1>📚 จัดการหนังสือ</h1>
    
    <div class="nav-links">
        <a href="admin_dashboard.php">⬅️ กลับหน้าหลัก Admin</a>
    </div>

    <hr>
    
    <?php if ($editBook): ?>
    <div class="form-card">
        <h2>แก้ไขหนังสือ: **<?= htmlspecialchars($editBook['title']) ?>**</h2>
        <form method="post" enctype="multipart/form-data">
            <input type="hidden" name="update" value="1">
            <input type="hidden" name="id" value="<?= htmlspecialchars($editBook['id']) ?>">
            <p>รหัสหนังสือ: **<?= htmlspecialchars($editBook['id']) ?>**</p>
            
            <label>ชื่อเรื่อง: 
                <input type="text" name="title" value="<?= htmlspecialchars($editBook['title']) ?>" required>
            </label>
            
            <label>ผู้เขียน: 
                <input type="text" name="author" value="<?= htmlspecialchars($editBook['author']) ?>">
            </label>
            
            <label>ราคา: 
                <input type="number" step="0.01" name="price" value="<?= $editBook['price'] ?>" required>
            </label>
            
            <label>รายละเอียด:<br>
                <textarea name="description"><?= htmlspecialchars($editBook['description']) ?></textarea>
            </label>
            
            <label>รูปภาพ (เลือกใหม่เพื่อแทนที่): 
                <input type="file" name="image">
            </label>
            
            <?php if ($editBook['image']): ?>
                <p>รูปภาพปัจจุบัน: <br><img src="<?= htmlspecialchars($editBook['image']) ?>" width="100"></p>
            <?php endif; ?>
            
            <button type="submit">บันทึกการแก้ไข</button>
            <a href="admin_books.php">ยกเลิก</a>
        </form>
    </div>

    <?php else: ?>
    <div class="form-card">
        <h2>➕ เพิ่มหนังสือใหม่</h2>
        <form method="post" enctype="multipart/form-data">
            <input type="hidden" name="add" value="1">
            
            <label>รหัสหนังสือ: 
                <input type="text" name="id" required placeholder="เช่น B101">
            </label>
            
            <label>ชื่อเรื่อง: 
                <input type="text" name="title" required>
            </label>
            
            <label>ผู้เขียน: 
                <input type="text" name="author">
            </label>
            
            <label>ราคา: 
                <input type="number" step="0.01" name="price" required>
            </label>
            
            <label>รายละเอียด:<br>
                <textarea name="description"></textarea>
            </label>
            
            <label>รูปภาพ: 
                <input type="file" name="image">
            </label>
            
            <button type="submit">เพิ่มหนังสือ</button>
        </form>
    </div>
    <?php endif; ?>

    <hr>

    <h2>📖 รายการหนังสือทั้งหมด</h2>
    <table class="book-table">
    <thead>
        <tr>
            <th>รหัส</th>
            <th>ชื่อเรื่อง</th>
            <th>ผู้เขียน</th>
            <th>ราคา</th>
            <th>รายละเอียด</th>
            <th>รูปภาพ</th>
            <th>การจัดการ</th>
        </tr>
    </thead>
    <tbody>
        <?php while ($row = mysqli_fetch_assoc($result)): ?>
        <tr>
            <td><?= htmlspecialchars($row['id']) ?></td>
            <td><?= htmlspecialchars($row['title']) ?></td>
            <td><?= htmlspecialchars($row['author']) ?></td>
            <td><?= number_format($row['price'], 2) ?></td>
            <td><?= htmlspecialchars(substr($row['description'], 0, 50)) . (strlen($row['description']) > 50 ? '...' : '') ?></td>
            <td>
                <?php if ($row['image']): ?>
                    <img src="<?= htmlspecialchars($row['image']) ?>" width="80" alt="รูปภาพหนังสือ">
                <?php else: ?>
                    <span style="color:#7F8C8D;">ไม่มีรูป</span>
                <?php endif; ?>
            </td>
            <td>
                <a href="admin_books.php?edit=<?= urlencode($row['id']) ?>" class="action-link-edit">✏️ แก้ไข</a> | 
                <a href="admin_books.php?delete=<?= urlencode($row['id']) ?>" class="action-link-delete" onclick="return confirm('คุณแน่ใจหรือไม่ที่จะลบหนังสือเล่มนี้?')">🗑️ ลบ</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </tbody>
    </table>
</div>

<?php include __DIR__ . '/footer.php'; ?>