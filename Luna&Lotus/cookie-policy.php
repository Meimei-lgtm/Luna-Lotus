<?php session_start(); ?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Luna & Lotus · Cookie 政策</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', 'PingFang SC', Roboto, sans-serif;
            background: #1a1a1a;
            color: #d0d0d0;
            line-height: 1.8;
        }
        .container {
            max-width: 900px;
            margin: 0 auto;
            padding: 40px 25px;
        }
        h1 {
            font-size: 34px;
            font-weight: 200;
            letter-spacing: 4px;
            color: #ececec;
            text-align: center;
            margin-bottom: 8px;
        }
        .updated { text-align: center; color: #666; font-size: 14px; margin-bottom: 30px; }
        section {
            background: #242424;
            border: 1px solid #333;
            border-radius: 16px;
            padding: 25px 30px;
            margin-bottom: 20px;
        }
        section h2 { font-weight: 300; color: #e0e0e0; margin-bottom: 12px; }
        section p { color: #999; font-size: 15px; margin-bottom: 10px; }
        a { color: #888; }
        a:hover { color: #fff; }
        .footer-note { text-align: center; color: #666; font-size: 13px; padding-top: 20px; border-top: 1px solid #2a2a2a; }
    </style>
</head>
<body>

    <?php include 'nav.php'; ?>

    <div class="container">
        <h1>Cookie 政策 · Cookie Policy</h1>
        <p class="updated">最后更新 · Last updated: <?php echo date('Y年m月d日'); ?></p>

        <section>
            <h2>1. 什么是 Cookie · What Are Cookies</h2>
            <p>Cookie 是您访问网站时存储在设备上的小文本文件，用于改善用户体验和记住您的偏好。</p>
            <p>Cookies are small text files stored on your device when you visit a website. They help improve user experience and remember your preferences.</p>
        </section>

        <section>
            <h2>2. 我们如何使用 Cookie · How We Use Cookies</h2>
            <p>Luna & Lotus 使用 Cookie 来保持您的登录状态、记住您的偏好，并分析网站使用情况。</p>
            <p>Luna & Lotus uses cookies to keep you logged in, remember your preferences, and analyze website usage.</p>
        </section>

        <section>
            <h2>3. 管理 Cookie · Managing Cookies</h2>
            <p>您可以在浏览器设置中管理或禁用 Cookie，但某些功能可能无法正常工作。</p>
            <p>You can manage or disable cookies in your browser settings, but some features may not work properly.</p>
        </section>

        <section>
            <h2>4. 第三方 Cookie · Third-Party Cookies</h2>
            <p>我们可能使用第三方服务（如分析工具），这些服务可能会在您的设备上放置 Cookie。</p>
            <p>We may use third-party services that may place cookies on your device.</p>
        </section>
    </div>

    <?php include 'includes/footer.php'; ?>
</body>
</html>