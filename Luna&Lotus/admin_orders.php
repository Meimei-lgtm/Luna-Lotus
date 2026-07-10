<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit();
}
$current_page = 'admin';
include "db.php";

// Update order status
if (isset($_GET['update_status'])) {
    $id = (int)$_GET['update_status'];
    $status = $_GET['status'] ?? 'pending';
    $allowed = ['pending', 'confirmed', 'preparing', 'ready', 'completed', 'cancelled'];
    if (in_array($status, $allowed)) {
        $stmt = $conn->prepare("UPDATE orders SET status = ? WHERE id = ?");
        $stmt->bind_param("si", $status, $id);
        $stmt->execute();
    }
    header("Location: admin_orders.php");
    exit();
}

// Delete order
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM orders WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    header("Location: admin_orders.php");
    exit();
}

// Get orders
$orders_sql = "SELECT o.*, 
               (SELECT COUNT(*) FROM order_items WHERE order_id = o.id) as item_count
               FROM orders o 
               ORDER BY o.created_at DESC";
$orders = $conn->query($orders_sql);

// Stats
$total_orders = $conn->query("SELECT COUNT(*) as count FROM orders")->fetch_assoc()['count'];
$pending_orders = $conn->query("SELECT COUNT(*) as count FROM orders WHERE status = 'pending'")->fetch_assoc()['count'];
$completed_orders = $conn->query("SELECT COUNT(*) as count FROM orders WHERE status = 'completed'")->fetch_assoc()['count'];
$total_revenue = $conn->query("SELECT SUM(total_amount) as total FROM orders WHERE status != 'cancelled'")->fetch_assoc()['total'] ?? 0;
?>
<!DOCTYPE html>
<html lang="zh-CN">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Luna & Lotus · 管理订单 · Admin Orders</title>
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
            padding: 0 25px 40px;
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

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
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

        .order-table {
            width: 100%;
            border-collapse: collapse;
        }

        .order-table th,
        .order-table td {
            padding: 10px 12px;
            text-align: left;
            border-bottom: 1px solid #333;
            font-size: 14px;
        }

        .order-table th {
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

        .status-preparing {
            background: #4a4a2a;
            color: #d0d060;
        }

        .status-ready {
            background: #2a4a4a;
            color: #60d0d0;
        }

        .status-completed {
            background: #1a3a2a;
            color: #60d090;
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

        .btn-sm {
            padding: 4px 10px;
            font-size: 11px;
        }

        .btn-danger {
            background: #5a2a2a;
        }

        .btn-danger:hover {
            background: #7a3a3a;
        }

        .btn-view {
            background: #444;
        }

        .btn-view:hover {
            background: #666;
        }

        .empty-state {
            text-align: center;
            padding: 30px;
            color: #666;
        }

        @media (max-width: 768px) {
            .stats-grid {
                grid-template-columns: 1fr 1fr;
            }

            .order-table {
                font-size: 12px;
            }

            .order-table th,
            .order-table td {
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
        <h1>管理订单 · Manage Orders</h1>
        <p>查看和管理所有订单</p>
    </div>

    <div class="container">
        <div class="stats-grid">
            <div class="stat-card">
                <div class="number"><?php echo $total_orders; ?></div>
                <div class="label">总订单 · Total Orders</div>
            </div>
            <div class="stat-card" style="border-color: <?php echo $pending_orders > 0 ? '#5a4a2a' : '#333'; ?>">
                <div class="number"><?php echo $pending_orders; ?></div>
                <div class="label">待处理 · Pending</div>
            </div>
            <div class="stat-card">
                <div class="number"><?php echo $completed_orders; ?></div>
                <div class="label">已完成 · Completed</div>
            </div>
            <div class="stat-card">
                <div class="number">¥<?php echo number_format($total_revenue, 0); ?></div>
                <div class="label">总收入 · Revenue</div>
            </div>
        </div>

        <div class="admin-card">
            <h2>所有订单 · All Orders</h2>
            <?php if ($orders && $orders->num_rows > 0): ?>
                <table class="order-table">
                    <thead>
                        <tr>
                            <th>订单号 · Order</th>
                            <th>客户 · Customer</th>
                            <th>商品 · Items</th>
                            <th>总计 · Total</th>
                            <th>状态 · Status</th>
                            <th>操作 · Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($order = $orders->fetch_assoc()): ?>
                            <tr>
                                <td>
                                    <?php echo htmlspecialchars($order['order_number']); ?>
                                    <br><small style="color:#666;"><?php echo date('Y-m-d', strtotime($order['created_at'])); ?></small>
                                </td>
                                <td>
                                    <?php echo htmlspecialchars($order['first_name'] . ' ' . $order['last_name']); ?>
                                    <br><small style="color:#666;"><?php echo htmlspecialchars($order['email']); ?></small>
                                </td>
                                <td><?php echo $order['item_count']; ?></td>
                                <td>¥<?php echo number_format($order['total_amount'], 2); ?></td>
                                <td>
                                    <span class="status-badge status-<?php echo $order['status']; ?>">
                                        <?php
                                        $status_map = [
                                            'pending' => '待处理',
                                            'confirmed' => '已确认',
                                            'preparing' => '准备中',
                                            'ready' => '待取餐',
                                            'completed' => '已完成',
                                            'cancelled' => '已取消'
                                        ];
                                        echo $status_map[$order['status']] ?? $order['status'];
                                        ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="actions">
                                        <?php
                                        $status_actions = [
                                            'pending' => ['confirmed' => '确认', 'cancelled' => '取消'],
                                            'confirmed' => ['preparing' => '准备', 'cancelled' => '取消'],
                                            'preparing' => ['ready' => '待取餐'],
                                            'ready' => ['completed' => '完成'],
                                        ];
                                        ?>
                                        <?php if (isset($status_actions[$order['status']])): ?>
                                            <?php foreach ($status_actions[$order['status']] as $key => $label): ?>
                                                <a href="?update_status=<?php echo $order['id']; ?>&status=<?php echo $key; ?>" class="btn btn-view btn-sm">
                                                    <?php echo $label; ?>
                                                </a>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                        <a href="?delete=<?php echo $order['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('删除此订单？')">删除</a>
                                    </div>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div class="empty-state">
                    <p>暂无订单 · No orders yet.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <?php include 'includes/footer.php'; ?>
</body>

</html>