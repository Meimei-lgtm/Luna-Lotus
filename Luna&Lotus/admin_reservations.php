<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit();
}
$current_page = 'admin';
include "db.php";

if (isset($_GET['update_status'])) {
    $id = (int)$_GET['update_status'];
    $status = $_GET['status'] ?? 'confirmed';
    $allowed = ['pending', 'confirmed', 'cancelled'];
    if (in_array($status, $allowed)) {
        $stmt = $conn->prepare("UPDATE reservations SET status = ? WHERE id = ?");
        $stmt->bind_param("si", $status, $id);
        $stmt->execute();
    }
    header("Location: admin_reservations.php");
    exit();
}

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM reservations WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    header("Location: admin_reservations.php");
    exit();
}

$reservations = $conn->query("SELECT * FROM reservations ORDER BY reservation_date DESC, reservation_time DESC");
?>
<!DOCTYPE html>
<html lang="zh-CN">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Luna & Lotus · 管理预订 · Admin Reservations</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', 'PingFang SC', Roboto, sans-serif;
            background: #1a1a1a;
            color: #d0d0d0;
            line-height: 1.7;
        }

        a {
            color: #b0b0b0;
            text-decoration: none;
        }

        a:hover {
            color: #fff;
        }

        .container {
            max-width: 1100px;
            margin: 0 auto;
            padding: 0 25px;
        }

        .page-hero {
            background: linear-gradient(135deg, #1a1a1a, #2a2a2a);
            padding: 40px 30px;
            text-align: center;
            border-bottom: 1px solid #333;
        }

        .page-hero h1 {
            font-size: 32px;
            font-weight: 200;
            letter-spacing: 4px;
            color: #ececec;
        }

        .page-hero p {
            color: #999;
            margin-top: 8px;
        }

        .admin-card {
            background: #242424;
            border: 1px solid #333;
            border-radius: 16px;
            padding: 25px;
            margin: 25px 0;
        }

        .admin-card h2 {
            font-weight: 300;
            color: #e0e0e0;
            margin-bottom: 15px;
        }

        .reservation-table {
            width: 100%;
            border-collapse: collapse;
        }

        .reservation-table th,
        .reservation-table td {
            padding: 10px 12px;
            text-align: left;
            border-bottom: 1px solid #333;
            font-size: 14px;
        }

        .reservation-table th {
            color: #888;
            font-weight: 300;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .status-badge {
            padding: 3px 12px;
            border-radius: 20px;
            font-size: 12px;
        }

        .status-pending {
            background: #5a4a2a;
            color: #d0b060;
        }

        .status-confirmed {
            background: #2a5a3a;
            color: #90d0b0;
        }

        .status-cancelled {
            background: #5a2a2a;
            color: #d0a0a0;
        }

        .actions {
            display: flex;
            gap: 5px;
            flex-wrap: wrap;
        }

        .btn {
            padding: 4px 12px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            transition: 0.3s;
            font-size: 12px;
            color: #fff;
            display: inline-block;
        }

        .btn-confirm {
            background: #2a5a3a;
        }

        .btn-confirm:hover {
            background: #3a7a4a;
        }

        .btn-cancel {
            background: #5a2a2a;
        }

        .btn-cancel:hover {
            background: #7a3a3a;
        }

        .btn-pending {
            background: #5a4a2a;
        }

        .btn-pending:hover {
            background: #7a6a3a;
        }

        .btn-danger {
            background: #5a2a2a;
        }

        .btn-danger:hover {
            background: #7a3a3a;
        }

        .empty-state {
            text-align: center;
            padding: 30px;
            color: #666;
        }

        @media (max-width: 768px) {
            .reservation-table {
                font-size: 12px;
            }

            .reservation-table th,
            .reservation-table td {
                padding: 6px 8px;
            }

            .actions {
                flex-direction: column;
                gap: 3px;
            }
        }
    </style>
</head>

<body>

    <?php include 'includes/nav.php'; ?>

    <div class="page-hero">
        <h1>管理预订 · Manage Reservations</h1>
        <p>查看和管理所有餐厅预订</p>
    </div>

    <div class="container">
        <div class="admin-card">
            <h2>所有预订 · All Reservations</h2>
            <?php if ($reservations && $reservations->num_rows > 0): ?>
                <table class="reservation-table">
                    <thead>
                        <tr>
                            <th>客人 · Guest</th>
                            <th>日期 · Date</th>
                            <th>时间 · Time</th>
                            <th>人数 · Guests</th>
                            <th>状态 · Status</th>
                            <th>操作 · Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($r = $reservations->fetch_assoc()): ?>
                            <tr>
                                <td>
                                    <?php echo htmlspecialchars($r['name']); ?>
                                    <br><small style="color:#666;"><?php echo htmlspecialchars($r['email']); ?></small>
                                </td>
                                <td><?php echo date('Y-m-d', strtotime($r['reservation_date'])); ?></td>
                                <td><?php echo htmlspecialchars($r['reservation_time']); ?></td>
                                <td><?php echo $r['guests']; ?></td>
                                <td>
                                    <span class="status-badge status-<?php echo $r['status']; ?>">
                                        <?php
                                        $status_map = ['pending' => '待确认', 'confirmed' => '已确认', 'cancelled' => '已取消'];
                                        echo $status_map[$r['status']] ?? $r['status'];
                                        ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="actions">
                                        <?php if ($r['status'] === 'pending'): ?>
                                            <a href="?update_status=<?php echo $r['id']; ?>&status=confirmed" class="btn btn-confirm">确认</a>
                                            <a href="?update_status=<?php echo $r['id']; ?>&status=cancelled" class="btn btn-cancel">取消</a>
                                        <?php elseif ($r['status'] === 'confirmed'): ?>
                                            <a href="?update_status=<?php echo $r['id']; ?>&status=cancelled" class="btn btn-cancel">取消</a>
                                        <?php elseif ($r['status'] === 'cancelled'): ?>
                                            <a href="?update_status=<?php echo $r['id']; ?>&status=pending" class="btn btn-pending">恢复</a>
                                        <?php endif; ?>
                                        <a href="?delete=<?php echo $r['id']; ?>" class="btn btn-danger" onclick="return confirm('删除此预订？Delete?')">删除</a>
                                    </div>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div class="empty-state">
                    <p>暂无预订 · No reservations yet.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <?php include 'includes/footer.php'; ?>
</body>

</html>