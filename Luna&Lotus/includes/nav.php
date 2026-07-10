<?php
// Get cart count for the badge
$user_id = $_SESSION['user_id'] ?? null;
$session_id = $_SESSION['session_id'] ?? session_id();
$cart_count = 0;

if (isset($conn)) {
    if (isset($_SESSION['user_id'])) {
        $count_sql = "SELECT SUM(quantity) as total FROM cart WHERE user_id = ?";
        $count_stmt = $conn->prepare($count_sql);
        $count_stmt->bind_param("i", $user_id);
    } else {
        $count_sql = "SELECT SUM(quantity) as total FROM cart WHERE session_id = ?";
        $count_stmt = $conn->prepare($count_sql);
        $count_stmt->bind_param("s", $session_id);
    }
    $count_stmt->execute();
    $count_result = $count_stmt->get_result()->fetch_assoc();
    $cart_count = $count_result['total'] ?? 0;
}
?>
<nav>
    <div class="nav-container">
        <!-- Logo -->
        <div class="logo">
            Luna & Lotus <span>· 上海</span>
        </div>

        <!-- All nav links in one line -->
        <div class="nav-links">
            <a href="index.php" class="<?php echo ($current_page == 'home') ? 'active' : ''; ?>">首页·Home</a>
            <a href="about.php" class="<?php echo ($current_page == 'about') ? 'active' : ''; ?>">关于·About</a>

            <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'member'): ?>
                <a href="recipes.php" class="<?php echo ($current_page == 'recipes') ? 'active' : ''; ?>">食谱·Recipes</a>
                <a href="offers.php" class="<?php echo ($current_page == 'offers') ? 'active' : ''; ?>">优惠·Offers</a>
                <a href="reservations.php" class="<?php echo ($current_page == 'reservations') ? 'active' : ''; ?>">预订·Reservations</a>
                <a href="cart.php" class="cart-link <?php echo ($current_page == 'cart') ? 'active' : ''; ?>">
                    🛒
                    <?php if ($cart_count > 0): ?>
                        <span class="cart-badge"><?php echo $cart_count; ?></span>
                    <?php endif; ?>
                </a>
            <?php endif; ?>

            <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                <div class="dropdown">
                    <a href="#">管理 ▾</a>
                    <div class="dropdown-content">
                        <a href="admin_recipes.php">食谱·Recipes</a>
                        <a href="admin_offers.php">优惠·Offers </a>
                        <a href="admin_reservations.php">预订·Reservations</a>
                        <a href="admin_contact.php">消息·Messages</a>
                        <a href="admin_orders.php">订单·Orders</a>
                    </div>
                </div>
            <?php endif; ?>

            <a href="contact.php" class="<?php echo ($current_page == 'contact') ? 'active' : ''; ?>">联系·Contact</a>


            <!-- User area inline -->
            <?php if (isset($_SESSION['user'])): ?>
                <a href="profile.php" class="user-profile"><?php echo htmlspecialchars($_SESSION['user']); ?></a>
                <?php if ($_SESSION['role'] === 'admin'): ?>
                    <a href="admin_dashboard.php" class="admin-link">仪表盘·Dashboard</a>
                <?php endif; ?>
                <a href="logout.php" class="btn-logout">登出·Logout</a>
            <?php else: ?>
                <button type="button" onclick="showLogin()" class="btn btn-primary">登录·Login</button>
                <button onclick="showRegister()" class="btn btn-join">注册·Join</button>
            <?php endif; ?>
        </div>
    </div>
</nav>

<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    nav {
        background: #262626;
        border-bottom: 1px solid #3d3d3d;
        padding: 0 20px;
        height: 60px;
        display: flex;
        align-items: center;
    }

    .nav-container {
        max-width: 1400px;
        width: 100%;
        margin: 0 auto;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
    }

    .logo {
        font-size: 20px;
        font-weight: 300;
        letter-spacing: 3px;
        color: #ececec;
        white-space: nowrap;
        flex-shrink: 0;
    }

    .logo span {
        color: #888;
        font-weight: 200;
        font-size: 14px;
    }

    .nav-links {
        display: flex;
        align-items: center;
        gap: 4px;
        flex-wrap: nowrap;
        flex: 1;
        justify-content: flex-end;
    }

    .nav-links a,
    .nav-links button {
        color: #b8b8b8;
        font-size: 13px;
        padding: 6px 12px;
        border-radius: 6px;
        transition: all 0.3s;
        text-decoration: none;
        background: none;
        border: none;
        cursor: pointer;
        white-space: nowrap;
        font-family: inherit;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }

    .nav-links a:hover,
    .nav-links button:hover {
        color: #fff;
        background: rgba(255, 255, 255, 0.05);
    }

    .nav-links a.active {
        color: #fff;
        background: rgba(255, 255, 255, 0.08);
    }

    /* Dropdown */
    .dropdown {
        position: relative;
        display: inline-block;
    }

    .dropdown>a {
        cursor: pointer;
    }

    .dropdown-content {
        display: none;
        position: absolute;
        top: 100%;
        left: 0;
        background: #2a2a2a;
        border: 1px solid #444;
        min-width: 160px;
        padding: 6px 0;
        border-radius: 8px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
        z-index: 9999;
    }

    .dropdown-content a {
        display: block;
        padding: 8px 20px;
        color: #b8b8b8;
        font-size: 13px;
        border-radius: 0;
    }

    .dropdown-content a:hover {
        background: rgba(255, 255, 255, 0.05);
        color: #fff;
    }

    .dropdown:hover .dropdown-content {
        display: block;
    }

    /* Cart */
    .cart-link {
        position: relative;
        font-size: 18px !important;
        padding: 6px 10px !important;
    }

    .cart-badge {
        position: absolute;
        top: -4px;
        right: -4px;
        background: #666;
        color: #fff;
        border-radius: 50%;
        font-size: 10px;
        font-weight: 600;
        min-width: 18px;
        height: 18px;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 0 4px;
        border: 2px solid #262626;
    }

    /* User area */
    .user-profile {
        color: #e0e0e0 !important;
        font-weight: 400;
    }

    .admin-link {
        color: #b0a060 !important;
    }

    .admin-link:hover {
        color: #d0c080 !important;
    }

    .btn {
        padding: 6px 16px !important;
        border-radius: 20px !important;
        font-size: 12px !important;
        font-weight: 500;
        cursor: pointer;
        transition: 0.3s;
        border: none;
        font-family: inherit;
    }

    .btn-primary {
        background: #666 !important;
        color: #f0f0f0 !important;
    }

    .btn-primary:hover {
        background: #888 !important;
        color: #fff !important;
    }

    .btn-join {
        background: transparent !important;
        color: #b8b8b8 !important;
        border: 1px solid #444 !important;
    }

    .btn-join:hover {
        border-color: #666 !important;
        color: #fff !important;
        background: rgba(255, 255, 255, 0.05) !important;
    }

    .btn-logout {
        background: transparent !important;
        color: #b8b8b8 !important;
        border: 1px solid #5a2a2a !important;
        padding: 6px 14px !important;
        border-radius: 20px !important;
        font-size: 12px !important;
        cursor: pointer;
        transition: 0.3s;
        font-family: inherit;
    }

    .btn-logout:hover {
        background: #5a2a2a !important;
        color: #fff !important;
    }

    /* Mobile responsive */
    @media (max-width: 1024px) {
        .logo {
            font-size: 17px;
        }

        .logo span {
            font-size: 12px;
        }

        .nav-links a,
        .nav-links button {
            font-size: 12px;
            padding: 5px 8px;
        }

        .nav-links {
            gap: 2px;
        }
    }

    @media (max-width: 820px) {
        nav {
            height: auto;
            padding: 10px 15px;
        }

        .nav-container {
            flex-wrap: wrap;
            gap: 8px;
        }

        .logo {
            font-size: 16px;
        }

        .nav-links {
            flex-wrap: wrap;
            justify-content: center;
            gap: 3px;
        }

        .nav-links a,
        .nav-links button {
            font-size: 11px;
            padding: 4px 8px;
        }

        .dropdown-content {
            min-width: 130px;
        }

        .dropdown-content a {
            font-size: 11px;
            padding: 6px 14px;
        }
    }

    @media (max-width: 480px) {
        .logo {
            font-size: 14px;
            letter-spacing: 1px;
        }

        .logo span {
            font-size: 10px;
        }

        .nav-links a,
        .nav-links button {
            font-size: 10px;
            padding: 3px 6px;
        }

        .cart-link {
            font-size: 14px !important;
            padding: 3px 6px !important;
        }

        .cart-badge {
            font-size: 8px;
            min-width: 14px;
            height: 14px;
            top: -3px;
            right: -3px;
        }

        .btn {
            font-size: 10px !important;
            padding: 3px 10px !important;
        }

        .btn-logout {
            font-size: 10px !important;
            padding: 3px 10px !important;
        }

        .dropdown-content {
            min-width: 100px;
        }

        .dropdown-content a {
            font-size: 10px;
            padding: 4px 10px;
        }
    }
</style>