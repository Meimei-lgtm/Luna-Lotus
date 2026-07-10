<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit();
}
$current_page = 'admin';
include "db.php";

// Stats
$total_users = $conn->query("SELECT COUNT(*) as count FROM users")->fetch_assoc()['count'];
$total_recipes = $conn->query("SELECT COUNT(*) as count FROM recipes")->fetch_assoc()['count'];
$total_offers = $conn->query("SELECT COUNT(*) as count FROM offers")->fetch_assoc()['count'];
$total_reservations = $conn->query("SELECT COUNT(*) as count FROM reservations")->fetch_assoc()['count'];
$pending_reservations = $conn->query("SELECT COUNT(*) as count FROM reservations WHERE status = 'pending'")->fetch_assoc()['count'];

// Recent reservations
$recent_reservations = $conn->query("SELECT * FROM reservations ORDER BY created_at DESC LIMIT 5");

// Pending recipes
$pending_recipes = $conn->query("SELECT r.*, u.first_name, u.last_name FROM recipes r LEFT JOIN users u ON r.user_id = u.id WHERE r.approval_status = 'pending' ORDER BY r.created_at DESC LIMIT 5");
?>
<!DOCTYPE html>
<html lang="zh-CN">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Luna & Lotus · 管理仪表盘</title>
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

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 15px;
            padding: 30px 0;
        }

        .stat-card {
            background: #242424;
            border: 1px solid #333;
            border-radius: 12px;
            padding: 20px;
            text-align: center;
        }

        .stat-card .number {
            font-size: 32px;
            font-weight: 300;
            color: #e0e0e0;
        }

        .stat-card .label {
            color: #888;
            font-size: 13px;
            margin-top: 4px;
        }

        .admin-card {
            background: #242424;
            border: 1px solid #333;
            border-radius: 16px;
            padding: 25px;
            margin: 20px 0;
        }

        .admin-card h2 {
            font-weight: 300;
            color: #e0e0e0;
            margin-bottom: 15px;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
        }

        .table th,
        .table td {
            padding: 10px 12px;
            text-align: left;
            border-bottom: 1px solid #333;
            font-size: 14px;
        }

        .table th {
            color: #888;
            font-weight: 300;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        @media (max-width: 768px) {
            .stats-grid {
                grid-template-columns: 1fr 1fr;
            }

            .table {
                font-size: 12px;
            }
        }
    </style>
</head>

<body>

    <?php include 'includes/nav.php'; ?>

    <div class="page-hero">
        <h1>管理仪表盘 · Admin Dashboard</h1>
        <p>Luna & Lotus 管理概览</p>
    </div>

    <div class="container">
        <div class="stats-grid">
            <div class="stat-card">
                <div class="number"><?php echo $total_users; ?></div>
                <div class="label">用户 · Users</div>
            </div>
            <div class="stat-card">
                <div class="number"><?php echo $total_recipes; ?></div>
                <div class="label">食谱 · Recipes</div>
            </div>
            <div class="stat-card">
                <div class="number"><?php echo $total_offers; ?></div>
                <div class="label">优惠 · Offers</div>
            </div>
            <div class="stat-card">
                <div class="number"><?php echo $total_reservations; ?></div>
                <div class="label">预订 · Reservations</div>
            </div>
        </div>

        <!-- Recent Reservations -->
        <div class="admin-card">
            <h2>最近预订 · Recent Reservations</h2>
            <?php if ($recent_reservations && $recent_reservations->num_rows > 0): ?>
                <table class="table">
                    <thead>
                        <tr>
                            <th>客人 · Guest</th>
                            <th>日期 · Date</th>
                            <th>时间 · Time</th>
                            <th>状态 · Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($r = $recent_reservations->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($r['name']); ?></td>
                                <td><?php echo date('Y-m-d', strtotime($r['reservation_date'])); ?></td>
                                <td><?php echo htmlspecialchars($r['reservation_time']); ?></td>
                                <td>
                                    <span class="status-badge status-<?php echo $r['status']; ?>">
                                        <?php echo $r['status']; ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div class="empty-state">暂无预订 · No recent reservations</div>
            <?php endif; ?>
        </div>
    </div>

    <?php include 'includes/footer.php'; ?>
</body>

</html>