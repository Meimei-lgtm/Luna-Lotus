<?php
session_start();
$current_page = 'checkout';
include "db.php";

// Get session ID
if (!isset($_SESSION['session_id'])) {
    $_SESSION['session_id'] = session_id();
}
$session_id = $_SESSION['session_id'];
$user_id = $_SESSION['user_id'] ?? null;

// Get cart items with prices
if ($user_id) {
    $sql = "SELECT c.*, r.title, r.image, r.price 
            FROM cart c
            JOIN recipes r ON c.recipe_id = r.id
            WHERE c.user_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $user_id);
} else {
    $sql = "SELECT c.*, r.title, r.image, r.price 
            FROM cart c
            JOIN recipes r ON c.recipe_id = r.id
            WHERE c.session_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $session_id);
}
$stmt->execute();
$cart_items = $stmt->get_result();

if ($cart_items->num_rows === 0) {
    header("Location: cart.php");
    exit();
}

$total_items = 0;
$total_price = 0;
while ($item = $cart_items->fetch_assoc()) {
    $total_items += $item['quantity'];
    $total_price += ($item['price'] ?? 0) * $item['quantity'];
}

// Reset pointer
$cart_items->data_seek(0);

// Process checkout
$message = '';
$message_type = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['place_order'])) {
    $first_name = trim($_POST['first_name']);
    $last_name = trim($_POST['last_name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);
    $city = trim($_POST['city']);
    $postal_code = trim($_POST['postal_code']);
    $country = trim($_POST['country']);
    $notes = trim($_POST['notes']);
    $payment_method = trim($_POST['payment_method']);

    $errors = [];
    if (empty($first_name)) $errors[] = "名字不能为空";
    if (empty($last_name)) $errors[] = "姓氏不能为空";
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "请输入有效的邮箱";
    if (empty($phone)) $errors[] = "电话不能为空";
    if (empty($address)) $errors[] = "地址不能为空";
    if (empty($city)) $errors[] = "城市不能为空";

    if (empty($errors)) {
        $order_number = 'LL-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -6));
        $total_amount = $total_price;

        $insert_sql = "INSERT INTO orders (user_id, order_number, first_name, last_name, email, phone, address, city, postal_code, country, notes, total_amount, payment_method, status) 
                       VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending')";
        $insert_stmt = $conn->prepare($insert_sql);
        $insert_stmt->bind_param("issssssssssds", $user_id, $order_number, $first_name, $last_name, $email, $phone, $address, $city, $postal_code, $country, $notes, $total_amount, $payment_method);
        $insert_stmt->execute();
        $order_id = $conn->insert_id;

        // Insert order items with prices
        $cart_items->data_seek(0);
        while ($item = $cart_items->fetch_assoc()) {
            $price = $item['price'] ?? 0;
            $subtotal = $price * $item['quantity'];
            $item_sql = "INSERT INTO order_items (order_id, recipe_id, recipe_title, recipe_image, quantity, price, subtotal) 
                         VALUES (?, ?, ?, ?, ?, ?, ?)";
            $item_stmt = $conn->prepare($item_sql);
            $item_stmt->bind_param("iissidd", $order_id, $item['recipe_id'], $item['title'], $item['image'], $item['quantity'], $price, $subtotal);
            $item_stmt->execute();
        }

        // Clear cart
        if ($user_id) {
            $clear_sql = "DELETE FROM cart WHERE user_id = ?";
            $clear_stmt = $conn->prepare($clear_sql);
            $clear_stmt->bind_param("i", $user_id);
        } else {
            $clear_sql = "DELETE FROM cart WHERE session_id = ?";
            $clear_stmt = $conn->prepare($clear_sql);
            $clear_stmt->bind_param("s", $session_id);
        }
        $clear_stmt->execute();

        header("Location: order_confirmation.php?order_id=" . $order_id);
        exit();
    } else {
        $message = implode(", ", $errors);
        $message_type = 'error';
    }
}
?>
<!DOCTYPE html>
<html lang="zh-CN">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Luna & Lotus · 结算 · Checkout</title>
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
            max-width: 1000px;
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

        .checkout-grid {
            display: grid;
            grid-template-columns: 3fr 2fr;
            gap: 30px;
            margin: 30px 0;
        }

        .checkout-form {
            background: #242424;
            border: 1px solid #333;
            border-radius: 16px;
            padding: 30px;
        }

        .checkout-form h2 {
            font-weight: 300;
            color: #e0e0e0;
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            color: #b0b0b0;
            font-size: 13px;
            margin-bottom: 4px;
        }

        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 10px 14px;
            border: 1px solid #444;
            border-radius: 10px;
            background: #1a1a1a;
            color: #d0d0d0;
            font-size: 15px;
        }

        .form-group input:focus,
        .form-group textarea:focus,
        .form-group select:focus {
            outline: none;
            border-color: #888;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        .order-summary {
            background: #242424;
            border: 1px solid #333;
            border-radius: 16px;
            padding: 30px;
            height: fit-content;
            position: sticky;
            top: 20px;
        }

        .order-summary h2 {
            font-weight: 300;
            color: #e0e0e0;
            margin-bottom: 20px;
        }

        .order-item {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px solid #2a2a2a;
            font-size: 14px;
            color: #aaa;
        }

        .order-item:last-child {
            border-bottom: none;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            color: #aaa;
            font-size: 15px;
        }

        .summary-row.total {
            border-top: 1px solid #333;
            padding-top: 15px;
            font-size: 20px;
            color: #e8e8e8;
            font-weight: 300;
        }

        .btn-place-order {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 12px;
            background: #666;
            color: #fff;
            font-size: 16px;
            cursor: pointer;
            transition: 0.3s;
            margin-top: 15px;
        }

        .btn-place-order:hover {
            background: #888;
        }

        .message {
            padding: 12px 16px;
            border-radius: 10px;
            margin-bottom: 15px;
        }

        .message-error {
            background: #3a1a1a;
            border: 1px solid #5a2a2a;
            color: #d0a0a0;
        }

        @media (max-width: 768px) {
            .checkout-grid {
                grid-template-columns: 1fr;
            }

            .form-row {
                grid-template-columns: 1fr;
            }

            .page-hero h1 {
                font-size: 28px;
            }
        }
    </style>
</head>

<body>

    <?php include 'includes/nav.php'; ?>

    <div class="page-hero">
        <h1>结算 · Checkout</h1>
        <p>填写信息完成订单</p>
    </div>

    <div class="container">
        <div class="checkout-grid">
            <div class="checkout-form">
                <h2>配送信息 · Delivery Information</h2>

                <?php if ($message): ?>
                    <div class="message message-<?php echo $message_type; ?>"><?php echo $message; ?></div>
                <?php endif; ?>

                <form method="POST">
                    <div class="form-row">
                        <div class="form-group">
                            <label>名字 · First Name *</label>
                            <input type="text" name="first_name" required>
                        </div>
                        <div class="form-group">
                            <label>姓氏 · Last Name *</label>
                            <input type="text" name="last_name" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>邮箱 · Email *</label>
                        <input type="email" name="email" required>
                    </div>

                    <div class="form-group">
                        <label>电话 · Phone *</label>
                        <input type="tel" name="phone" required>
                    </div>

                    <div class="form-group">
                        <label>地址 · Address *</label>
                        <input type="text" name="address" placeholder="街道、门牌号" required>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>城市 · City *</label>
                            <input type="text" name="city" required>
                        </div>
                        <div class="form-group">
                            <label>邮编 · Postal Code</label>
                            <input type="text" name="postal_code">
                        </div>
                    </div>

                    <div class="form-group">
                        <label>国家 · Country</label>
                        <input type="text" name="country" value="China">
                    </div>

                    <div class="form-group">
                        <label>备注 · Notes</label>
                        <textarea name="notes" placeholder="任何特殊要求或备注"></textarea>
                    </div>

                    <div class="form-group">
                        <label>支付方式 · Payment Method</label>
                        <select name="payment_method">
                            <option value="cash">现金 · Cash</option>
                            <option value="wechat">微信支付 · WeChat Pay</option>
                            <option value="alipay">支付宝 · Alipay</option>
                            <option value="card">银行卡 · Card</option>
                        </select>
                    </div>

                    <button type="submit" name="place_order" class="btn-place-order">确认订单 · Place Order</button>
                </form>
            </div>

            <div class="order-summary">
                <h2>订单摘要 · Order Summary</h2>

                <?php
                $cart_items->data_seek(0);
                while ($item = $cart_items->fetch_assoc()):
                    $price = $item['price'] ?? 0;
                    $subtotal = $price * $item['quantity'];
                ?>
                    <div class="order-item">
                        <span><?php echo htmlspecialchars($item['title']); ?> × <?php echo $item['quantity']; ?></span>
                        <span>¥<?php echo number_format($subtotal, 2); ?></span>
                    </div>
                <?php endwhile; ?>

                <div class="summary-row">
                    <span>小计 · Subtotal</span>
                    <span>¥<?php echo number_format($total_price, 2); ?></span>
                </div>
                <div class="summary-row">
                    <span>配送费 · Delivery</span>
                    <span>¥0.00</span>
                </div>
                <div class="summary-row total">
                    <span>总计 · Total</span>
                    <span>¥<?php echo number_format($total_price, 2); ?></span>
                </div>
            </div>
        </div>
    </div>

    <?php include 'includes/footer.php'; ?>
</body>

</html>