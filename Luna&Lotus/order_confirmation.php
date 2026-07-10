<?php
session_start();
$current_page = 'checkout';
include "db.php";

$order_id = isset($_GET['order_id']) ? (int)$_GET['order_id'] : 0;

if ($order_id <= 0) {
    header("Location: index.php");
    exit();
}

$order_sql = "SELECT * FROM orders WHERE id = ?";
$order_stmt = $conn->prepare($order_sql);
$order_stmt->bind_param("i", $order_id);
$order_stmt->execute();
$order = $order_stmt->get_result()->fetch_assoc();

if (!$order) {
    header("Location: index.php");
    exit();
}

$items_sql = "SELECT * FROM order_items WHERE order_id = ?";
$items_stmt = $conn->prepare($items_sql);
$items_stmt->bind_param("i", $order_id);
$items_stmt->execute();
$order_items = $items_stmt->get_result();
?>
<!DOCTYPE html>
<html lang="zh-CN">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Luna & Lotus · 订单确认 · Order Confirmation</title>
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
            max-width: 800px;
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
            font-size: 38px;
            font-weight: 200;
            letter-spacing: 6px;
            color: #ececec;
        }

        .page-hero p {
            color: #999;
            margin-top: 8px;
        }

        .confirmation-card {
            background: #242424;
            border: 1px solid #333;
            border-radius: 16px;
            padding: 35px;
            margin: 30px 0;
            text-align: center;
        }

        .confirmation-card .icon {
            font-size: 64px;
            margin-bottom: 15px;
        }

        .confirmation-card h2 {
            font-weight: 300;
            color: #e0e0e0;
            margin-bottom: 8px;
        }

        .confirmation-card .order-number {
            color: #888;
            font-size: 18px;
            margin-bottom: 20px;
        }

        .order-details {
            background: #1a1a1a;
            border-radius: 12px;
            padding: 20px;
            text-align: left;
            margin: 15px 0;
        }

        .order-details .detail-row {
            display: flex;
            justify-content: space-between;
            padding: 6px 0;
            border-bottom: 1px solid #2a2a2a;
            font-size: 14px;
        }

        .order-details .detail-row:last-child {
            border-bottom: none;
        }

        .order-details .label {
            color: #666;
        }

        .order-details .value {
            color: #d0d0d0;
        }

        .btn-group {
            display: flex;
            gap: 15px;
            justify-content: center;
            margin-top: 20px;
            flex-wrap: wrap;
        }

        .btn {
            padding: 12px 30px;
            border: none;
            border-radius: 12px;
            cursor: pointer;
            transition: 0.3s;
            color: #fff;
            font-size: 15px;
            display: inline-block;
        }

        .btn-primary {
            background: #666;
        }

        .btn-primary:hover {
            background: #888;
        }

        .btn-secondary {
            background: #333;
        }

        .btn-secondary:hover {
            background: #444;
        }

        @media (max-width: 768px) {
            .page-hero h1 {
                font-size: 28px;
            }

            .confirmation-card {
                padding: 20px;
            }

            .btn-group {
                flex-direction: column;
            }

            .btn-group .btn {
                width: 100%;
                text-align: center;
            }
        }
    </style>
</head>

<body>

    <?php include 'includes/nav.php'; ?>

    <div class="page-hero">
        <h1>订单确认</h1>
        <p>感谢您的订单！</p>
    </div>

    <div class="container">
        <div class="confirmation-card">
            <h2>订单已成功提交！</h2>
            <p class="order-number">订单号 · Order #: <?php echo htmlspecialchars($order['order_number']); ?></p>

            <div class="order-details">
                <div class="detail-row">
                    <span class="label">状态 · Status</span>
                    <span class="value"><?php echo ucfirst($order['status']); ?></span>
                </div>
                <div class="detail-row">
                    <span class="label">日期 · Date</span>
                    <span class="value"><?php echo date('Y-m-d H:i', strtotime($order['created_at'])); ?></span>
                </div>
                <div class="detail-row">
                    <span class="label">客户 · Customer</span>
                    <span class="value"><?php echo htmlspecialchars($order['first_name'] . ' ' . $order['last_name']); ?></span>
                </div>
                <div class="detail-row">
                    <span class="label">支付方式 · Payment</span>
                    <span class="value"><?php echo ucfirst($order['payment_method']); ?></span>
                </div>
            </div>

            <h3 style="font-weight:300; color:#888; margin:15px 0 10px;">订单商品 · Items</h3>
            <div class="order-details">
                <?php while ($item = $order_items->fetch_assoc()): ?>
                    <div class="detail-row">
                        <span class="value"><?php echo htmlspecialchars($item['recipe_title']); ?> × <?php echo $item['quantity']; ?></span>
                        <span class="value">¥<?php echo number_format($item['subtotal'], 2); ?></span>
                    </div>
                <?php endwhile; ?>
                <div class="detail-row" style="border-top:1px solid #333; padding-top:10px; font-weight:bold;">
                    <span class="label">总计 · Total</span>
                    <span class="value">¥<?php echo number_format($order['total_amount'], 2); ?></span>
                </div>
            </div>

            <div class="btn-group">
                <a href="index.php" class="btn btn-primary">返回首页 · Home</a>
                <a href="recipes.php" class="btn btn-secondary">继续购物 · Shop</a>
                <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                    <a href="admin_orders.php" class="btn btn-secondary">管理订单 · Manage Orders</a>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <?php include 'includes/footer.php'; ?>
</body>

</html>