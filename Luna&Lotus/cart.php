<?php
session_start();
$current_page = 'cart';
include "db.php";

// Get session ID
if (!isset($_SESSION['session_id'])) {
    $_SESSION['session_id'] = session_id();
}
$session_id = $_SESSION['session_id'];
$user_id = $_SESSION['user_id'] ?? null;

// Get cart items with price
if ($user_id) {
    $sql = "SELECT c.*, r.title, r.image, r.description, r.price 
            FROM cart c
            JOIN recipes r ON c.recipe_id = r.id
            WHERE c.user_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $user_id);
} else {
    $sql = "SELECT c.*, r.title, r.image, r.description, r.price 
            FROM cart c
            JOIN recipes r ON c.recipe_id = r.id
            WHERE c.session_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $session_id);
}
$stmt->execute();
$cart_items = $stmt->get_result();

$total_items = 0;
$total_price = 0;
?>
<!DOCTYPE html>
<html lang="zh-CN">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Luna & Lotus · 购物车 · Cart</title>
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
            font-size: 38px;
            font-weight: 200;
            letter-spacing: 6px;
            color: #ececec;
        }

        .page-hero p {
            color: #999;
            margin-top: 8px;
        }

        .cart-container {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 30px;
            margin: 30px 0;
        }

        .cart-items {
            background: #242424;
            border: 1px solid #333;
            border-radius: 16px;
            padding: 25px;
        }

        .cart-items h2 {
            font-weight: 300;
            color: #e0e0e0;
            margin-bottom: 20px;
        }

        .cart-item {
            display: flex;
            gap: 20px;
            padding: 15px 0;
            border-bottom: 1px solid #333;
            align-items: center;
        }

        .cart-item:last-child {
            border-bottom: none;
        }

        .cart-item img {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 10px;
            background: #2a2a2a;
        }

        .cart-item .item-info {
            flex: 1;
        }

        .cart-item .item-info h3 {
            font-weight: 300;
            color: #e8e8e8;
            font-size: 18px;
        }

        .cart-item .item-info .price {
            color: #aaa;
            font-size: 15px;
        }

        .cart-item .item-info .price .original {
            color: #666;
            text-decoration: line-through;
            font-size: 13px;
        }

        .cart-item .item-actions {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .cart-item .item-actions input[type="number"] {
            width: 60px;
            padding: 6px 10px;
            border: 1px solid #444;
            border-radius: 8px;
            background: #1a1a1a;
            color: #d0d0d0;
            text-align: center;
        }

        .cart-item .item-actions .btn-remove {
            background: #5a2a2a;
            color: #fff;
            border: none;
            padding: 6px 14px;
            border-radius: 8px;
            cursor: pointer;
            transition: 0.3s;
        }

        .cart-item .item-actions .btn-remove:hover {
            background: #7a3a3a;
        }

        .cart-item .item-actions .btn-update {
            background: #444;
            color: #fff;
            border: none;
            padding: 6px 14px;
            border-radius: 8px;
            cursor: pointer;
            transition: 0.3s;
        }

        .cart-item .item-actions .btn-update:hover {
            background: #666;
        }

        .cart-item .item-subtotal {
            font-size: 16px;
            color: #e0e0e0;
            min-width: 80px;
            text-align: right;
        }

        .cart-summary {
            background: #242424;
            border: 1px solid #333;
            border-radius: 16px;
            padding: 25px;
            height: fit-content;
            position: sticky;
            top: 20px;
        }

        .cart-summary h2 {
            font-weight: 300;
            color: #e0e0e0;
            margin-bottom: 20px;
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
            font-size: 22px;
            color: #e8e8e8;
            font-weight: 300;
        }

        .btn-checkout {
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
            text-align: center;
            display: block;
        }

        .btn-checkout:hover {
            background: #888;
        }

        .btn-checkout:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        .btn-continue {
            width: 100%;
            padding: 14px;
            border: 1px solid #444;
            border-radius: 12px;
            background: transparent;
            color: #aaa;
            font-size: 15px;
            cursor: pointer;
            transition: 0.3s;
            margin-top: 10px;
            text-align: center;
            display: block;
        }

        .btn-continue:hover {
            border-color: #666;
            color: #fff;
        }

        .empty-cart {
            text-align: center;
            padding: 60px 20px;
            color: #666;
        }

        .empty-cart .icon {
            font-size: 64px;
            margin-bottom: 15px;
        }

        .empty-cart h3 {
            color: #888;
            font-weight: 300;
            margin-bottom: 8px;
        }

        .message {
            padding: 12px 16px;
            border-radius: 10px;
            margin-bottom: 15px;
        }

        .message-success {
            background: #1a3a2a;
            border: 1px solid #2a5a3a;
            color: #90d0b0;
        }

        .message-error {
            background: #3a1a1a;
            border: 1px solid #5a2a2a;
            color: #d0a0a0;
        }

        @media (max-width: 768px) {
            .cart-container {
                grid-template-columns: 1fr;
            }

            .page-hero h1 {
                font-size: 28px;
            }

            .cart-item {
                flex-wrap: wrap;
            }

            .cart-item .item-actions {
                width: 100%;
                justify-content: flex-start;
            }

            .cart-item .item-subtotal {
                text-align: left;
                width: 100%;
            }
        }
    </style>
</head>

<body>

    <?php include 'includes/nav.php'; ?>

    <div class="page-hero">
        <h1>购物车 · Cart</h1>
        <p>查看和管理您的购物车</p>
    </div>

    <div class="container">
        <?php if (isset($_GET['added'])): ?>
            <div class="message message-success">已添加到购物车！ Added to cart!</div>
        <?php endif; ?>

        <?php if (isset($_GET['updated'])): ?>
            <div class="message message-success">购物车已更新！ Cart updated!</div>
        <?php endif; ?>

        <?php if (isset($_GET['removed'])): ?>
            <div class="message message-success">已移除！ Removed from cart!</div>
        <?php endif; ?>

        <div class="cart-container">
            <div class="cart-items">
                <h2>您的选择 · Your Selection</h2>

                <?php if ($cart_items && $cart_items->num_rows > 0): ?>
                    <?php while ($item = $cart_items->fetch_assoc()): ?>
                        <?php
                        $price = $item['price'] ?? 0;
                        $subtotal = $price * $item['quantity'];
                        $total_items += $item['quantity'];
                        $total_price += $subtotal;
                        ?>
                        <div class="cart-item">
                            <?php if (!empty($item['image']) && file_exists("img/" . $item['image'])): ?>
                                <img src="img/<?php echo htmlspecialchars($item['image']); ?>" alt="<?php echo htmlspecialchars($item['title']); ?>">
                            <?php else: ?>
                                <img src="img/default-recipe.jpg" alt="Recipe">
                            <?php endif; ?>

                            <div class="item-info">
                                <h3><?php echo htmlspecialchars($item['title']); ?></h3>
                                <p class="price">¥<?php echo number_format($price, 2); ?></p>
                            </div>

                            <div class="item-actions">
                                <form method="POST" action="update_cart.php" style="display:flex; gap:8px; align-items:center;">
                                    <input type="hidden" name="cart_id" value="<?php echo $item['id']; ?>">
                                    <input type="number" name="quantity" value="<?php echo $item['quantity']; ?>" min="1" max="99">
                                    <button type="submit" class="btn-update">更新</button>
                                </form>
                                <a href="remove_from_cart.php?id=<?php echo $item['id']; ?>" class="btn-remove" onclick="return confirm('移除此项？ Remove this item?')">✕</a>
                            </div>

                            <div class="item-subtotal">
                                ¥<?php echo number_format($subtotal, 2); ?>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="empty-cart">
                        <div class="icon">🛒</div>
                        <h3>购物车是空的</h3>
                        <p>浏览我们的食谱并添加到购物车！</p>
                        <a href="recipes.php" style="display:inline-block; margin-top:15px; padding:10px 30px; background:#444; border-radius:10px; color:#fff;">浏览食谱</a>
                    </div>
                <?php endif; ?>
            </div>

            <div class="cart-summary">
                <h2>订单摘要 · Summary</h2>
                <div class="summary-row">
                    <span>商品数量 · Items</span>
                    <span><?php echo $total_items; ?></span>
                </div>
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

                <?php if ($cart_items && $cart_items->num_rows > 0): ?>
                    <a href="checkout.php" class="btn-checkout">结算 · Checkout</a>
                <?php else: ?>
                    <button class="btn-checkout" disabled>结算 · Checkout</button>
                <?php endif; ?>

                <a href="recipes.php" class="btn-continue">继续购物 · Continue Shopping</a>
            </div>
        </div>
    </div>

    <?php include 'includes/footer.php'; ?>
</body>

</html>