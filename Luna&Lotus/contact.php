<?php
session_start();
$current_page = 'contact';
include "db.php";

$success_message = '';
$error_message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $subject = trim($_POST['subject']);
    $category = trim($_POST['category']);
    $message = trim($_POST['message']);

    if (empty($name) || empty($email) || empty($subject) || empty($category) || empty($message)) {
        $error_message = "请填写所有字段。 Please fill in all fields.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error_message = "无效的邮箱地址。 Invalid email address.";
    } else {
        $stmt = $conn->prepare("INSERT INTO contact_messages (name, email, subject, category, message) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $name, $email, $subject, $category, $message);
        if ($stmt->execute()) {
            $success_message = "✅ 消息已发送！ Message sent successfully!";
        } else {
            $error_message = "❌ 发送失败，请稍后重试。 Something went wrong.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="zh-CN">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Luna & Lotus · 联系 · Contact</title>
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
            max-width: 900px;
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
            font-size: 38px;
            font-weight: 200;
            letter-spacing: 6px;
            color: #ececec;
        }

        .page-hero h1 small {
            display: block;
            font-size: 16px;
            color: #888;
            letter-spacing: 4px;
            margin-top: 6px;
            font-weight: 300;
        }

        .page-hero p {
            color: #999;
            max-width: 700px;
            margin: 12px auto 0;
        }

        .contact-grid {
            display: grid;
            grid-template-columns: 1fr 300px;
            gap: 30px;
            padding: 40px 0;
        }

        .contact-form {
            background: #242424;
            border: 1px solid #333;
            border-radius: 16px;
            padding: 30px;
        }

        .contact-form input,
        .contact-form textarea,
        .contact-form select {
            width: 100%;
            padding: 12px 16px;
            border: 1px solid #444;
            border-radius: 10px;
            background: #1a1a1a;
            color: #d0d0d0;
            font-size: 15px;
            margin-bottom: 15px;
        }

        .contact-form input:focus,
        .contact-form textarea:focus,
        .contact-form select:focus {
            outline: none;
            border-color: #888;
        }

        .contact-form textarea {
            resize: vertical;
            min-height: 120px;
        }

        .contact-form .btn-submit {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 12px;
            background: #666;
            color: #fff;
            font-size: 16px;
            cursor: pointer;
            transition: 0.3s;
        }

        .contact-form .btn-submit:hover {
            background: #888;
        }

        .contact-info {
            background: #242424;
            border: 1px solid #333;
            border-radius: 16px;
            padding: 30px;
            height: fit-content;
        }

        .contact-info h3 {
            color: #e0e0e0;
            font-weight: 300;
            margin-bottom: 15px;
        }

        .contact-info p {
            color: #999;
            font-size: 14px;
            margin-bottom: 12px;
        }

        .contact-info .icon {
            margin-right: 8px;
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
            .contact-grid {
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
        <h1>
            联系 · Contact
            <small>Luna & Lotus · 上海</small>
        </h1>
        <p>有任何问题或建议？我们很乐意倾听。</p>
    </div>

    <div class="container">
        <div class="contact-grid">
            <div class="contact-form">
                <?php if ($success_message): ?>
                    <div class="message message-success"><?php echo $success_message; ?></div>
                <?php endif; ?>
                <?php if ($error_message): ?>
                    <div class="message message-error"><?php echo $error_message; ?></div>
                <?php endif; ?>
                <form method="POST">
                    <input type="text" name="name" placeholder="姓名 · Name" required>
                    <input type="email" name="email" placeholder="邮箱 · Email" required>
                    <input type="text" name="subject" placeholder="主题 · Subject" required>
                    <select name="category" required>
                        <option value="">选择类别 · Select Category</option>
                        <option value="General Inquiry">一般咨询 · General Inquiry</option>
                        <option value="Feedback">反馈 · Feedback</option>
                        <option value="Reservation Issue">预订问题 · Reservation Issue</option>
                        <option value="Other">其他 · Other</option>
                    </select>
                    <textarea name="message" placeholder="消息 · Message" required></textarea>
                    <button type="submit" class="btn-submit">发送 · Send</button>
                </form>
            </div>
            <div class="contact-info">
                <h3>联系信息</h3>
                <p>上海市黄浦区外滩18号</p>
                <p>info@lunalotus.com</p>
                <p>+86 21 1234 5678</p>
                <p>每日 10:00 – 22:00</p>
                <hr style="border-color:#333; margin:15px 0;">
                <p style="font-size:13px; color:#666;">我们会在24小时内回复您。</p>
            </div>
        </div>
    </div>

    <?php include 'includes/footer.php'; ?>
    <?php include 'modals.php'; ?>
</body>

</html>