<?php
// ... PHP Logic เดิม
include __DIR__ . '/header.php';
?>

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

<?php include __DIR__ . '/footer.php'; ?>