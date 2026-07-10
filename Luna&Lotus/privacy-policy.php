<?php session_start(); ?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Luna & Lotus · 隐私政策</title>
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
            font-size: 36px;
            font-weight: 200;
            letter-spacing: 4px;
            color: #ececec;
            text-align: center;
            margin-bottom: 8px;
        }
        .updated {
            text-align: center;
            color: #666;
            font-size: 14px;
            margin-bottom: 30px;
        }
        section {
            background: #242424;
            border: 1px solid #333;
            border-radius: 16px;
            padding: 25px 30px;
            margin-bottom: 20px;
        }
        section h2 {
            font-weight: 300;
            color: #e0e0e0;
            margin-bottom: 12px;
        }
        section p {
            color: #999;
            font-size: 15px;
            margin-bottom: 10px;
        }
        section ul {
            color: #999;
            padding-left: 20px;
        }
        section ul li { margin-bottom: 6px; }
        a { color: #888; }
        a:hover { color: #fff; }
        .footer-note {
            text-align: center;
            color: #666;
            font-size: 13px;
            padding-top: 20px;
            border-top: 1px solid #2a2a2a;
        }
    </style>
</head>
<body>

    <?php include 'nav.php'; ?>

    <div class="container">
        <h1>隐私政策 · Privacy Policy</h1>
        <p class="updated">最后更新 · Last updated: <?php echo date('Y年m月d日'); ?></p>

        <section>
            <h2>1. 信息收集 · Information We Collect</h2>
            <p>Luna & Lotus 收集您注册时提供的基本信息，包括姓名、邮箱和密码。我们还可能收集您在平台上创建的食谱、评论和预订信息。</p>
            <p>We collect basic information such as your name, email, and password when you register. We may also collect recipes, comments, and reservations you create on our platform.</p>
        </section>

        <section>
            <h2>2. 信息使用 · How We Use Your Information</h2>
            <p>我们使用您的信息来提供和改进服务，管理您的账户，处理预订，以及向您发送重要通知。</p>
            <p>We use your information to provide and improve our services, manage your account, process reservations, and send you important notifications.</p>
        </section>

        <section>
            <h2>3. 数据保护 · Data Security</h2>
            <p>我们采用行业标准的安全措施保护您的数据，包括密码加密和安全服务器配置。</p>
            <p>We implement industry-standard security measures to protect your data, including password hashing and secure server configurations.</p>
        </section>

        <section>
            <h2>4. 您的权利 · Your Rights</h2>
            <p>您可以随时查看、更新或删除您的个人数据。如有需要，请联系我们。</p>
            <p>You can view, update, or delete your personal data at any time. Contact us if you need assistance.</p>
        </section>

        <section>
            <h2>5. 联系我们 · Contact Us</h2>
            <p>如有任何隐私相关问题，请通过以下方式联系我们：</p>
            <p>For any privacy-related questions, please contact us:</p>
            <p><a href="mailto:privacy@lunalotus.com">privacy@lunalotus.com</a></p>
        </section>
    </div>

    <?php include 'includes/footer.php'; ?>
</body>
</html>