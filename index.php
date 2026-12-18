<?php
require __DIR__ . '/db.php';

$users = [];
if ($pdo !== null) {
    try {
        $stmt = $pdo->query('SELECT id, name FROM `user` ORDER BY id ASC');
        $users = $stmt->fetchAll();
    } catch (PDOException $e) {
        $dbError = $e->getMessage();
    }
}

$msg = $_GET['msg'] ?? '';
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý Users - Đề 04 (Repo de03)</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="card">
        <h1>Danh sách Users (PHP + MySQL)</h1>
        <div class="meta">Sinh viên: Võ Chí Khang | MSSV: DH52300815 | Lớp: D23_TH07</div>
        <div>
            <span class="badge">PHP <?php echo htmlspecialchars(PHP_VERSION, ENT_QUOTES, 'UTF-8'); ?></span>
            <span class="badge">Host: <?php echo htmlspecialchars(gethostname() ?: 'local', ENT_QUOTES, 'UTF-8'); ?></span>
            <span class="badge">v1.1.0 - Feature Add Users</span>
        </div>

        <?php if ($msg === 'ok'): ?>
            <div class="alert alert-ok">Đã thêm user mới vào cơ sở dữ liệu thành công!</div>
        <?php elseif ($msg === 'empty'): ?>
            <div class="alert alert-err">Tên user không được để trống.</div>
        <?php elseif ($msg === 'dberr'): ?>
            <div class="alert alert-err">Không thể thêm user do lỗi kết nối cơ sở dữ liệu.</div>
        <?php endif; ?>

        <?php if ($dbError !== null): ?>
            <div class="alert alert-warn">
                <strong>Chưa kết nối được MySQL (<?php echo htmlspecialchars($host, ENT_QUOTES, 'UTF-8'); ?>).</strong><br>
                Nếu bạn đang chạy image đơn lẻ từ Docker Hub, hãy chạy bằng <code>docker compose up -d</code> để tự khởi động kèm MySQL và named volume <code>de03_mysql_data</code>.<br>
                <small>Chi tiết: <?php echo htmlspecialchars($dbError, ENT_QUOTES, 'UTF-8'); ?></small>
            </div>
        <?php endif; ?>

        <form class="add-form" method="post" action="add_user.php">
            <input type="text" name="name" maxlength="100" placeholder="Nhập tên user mới..." required>
            <button type="submit">Thêm User</button>
        </form>

        <table>
            <thead>
                <tr>
                    <th style="width: 90px;">ID</th>
                    <th>Name</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($users)): ?>
                    <tr><td colspan="2">Chưa có dữ liệu user.</td></tr>
                <?php else: ?>
                    <?php foreach ($users as $u): ?>
                        <tr>
                            <td><?php echo (int)$u['id']; ?></td>
                            <td><?php echo htmlspecialchars($u['name'], ENT_QUOTES, 'UTF-8'); ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>