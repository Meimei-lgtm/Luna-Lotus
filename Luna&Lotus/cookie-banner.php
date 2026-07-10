<?php
session_start();

$show_cookie_banner = false;
if (isset($_SESSION['show_cookie_banner']) && $_SESSION['show_cookie_banner']) {
    $show_cookie_banner = true;
    unset($_SESSION['show_cookie_banner']);
}
?>

<?php if ($show_cookie_banner): ?>
    <div id="cookieBanner">
        <div class="cookie-box">
            <div class="cookie-text">
                <h3>我们使用 Cookie</h3>
                <p>
                    Luna & Lotus 使用 cookie 来提升您的体验，保持登录状态，并了解您如何使用我们的平台。
                    You can accept or decline non-essential cookies anytime.
                    <a href="privacy-policy.php">了解更多 · Learn more</a>
                </p>
            </div>
            <div class="cookie-buttons">
                <form method="POST" action="cookie-consent.php">
                    <input type="hidden" name="accept_cookies" value="1">
                    <button class="accept">接受 · Accept All</button>
                </form>
                <form method="POST" action="cookie-consent.php">
                    <input type="hidden" name="decline_cookies" value="1">
                    <button class="decline">拒绝 · Decline</button>
                </form>
            </div>
        </div>
    </div>

    <style>
        #cookieBanner {
            position: fixed;
            bottom: 20px;
            left: 20px;
            right: 20px;
            z-index: 9999;
            display: flex;
            justify-content: center;
        }
        .cookie-box {
            max-width: 900px;
            background: #2a2a2a;
            border: 1px solid #444;
            border-radius: 18px;
            padding: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 10px 25px rgba(0,0,0,0.5);
            flex-wrap: wrap;
            gap: 15px;
        }
        .cookie-text h3 {
            margin: 0;
            color: #e0e0e0;
        }
        .cookie-text p {
            margin: 5px 0 0;
            color: #aaa;
            font-size: 14px;
            line-height: 1.5;
        }
        .cookie-text a {
            color: #888;
            text-decoration: none;
        }
        .cookie-text a:hover { color: #fff; }
        .cookie-buttons {
            display: flex;
            gap: 10px;
        }
        .cookie-buttons button {
            border: none;
            padding: 10px 16px;
            border-radius: 20px;
            cursor: pointer;
            font-weight: 500;
        }
        .accept {
            background: #666;
            color: #fff;
        }
        .accept:hover { background: #888; }
        .decline {
            background: #333;
            color: #aaa;
        }
        .decline:hover { background: #444; }
    </style>
<?php endif; ?>