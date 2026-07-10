<?php
session_start();
$current_page = 'reservations';
include "db.php";

$message = '';
$message_type = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['make_reservation'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $reservation_date = $_POST['reservation_date'];
    $reservation_time = $_POST['reservation_time'];
    $guests = (int)$_POST['guests'];
    $special_requests = trim($_POST['special_requests'] ?? '');
    $user_id = $_SESSION['user_id'] ?? null;

    if (empty($name) || empty($email) || empty($phone) || empty($reservation_date) || empty($reservation_time) || $guests < 1) {
        $message = "请填写所有必填字段。 Please fill in all required fields.";
        $message_type = 'error';
    } else {
        $sql = "INSERT INTO reservations (user_id, name, email, phone, reservation_date, reservation_time, guests, special_requests) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("isssssis", $user_id, $name, $email, $phone, $reservation_date, $reservation_time, $guests, $special_requests);

        if ($stmt->execute()) {
            $message = "预订成功！We'll see you soon!";
            $message_type = 'success';
        } else {
            $message = "预订失败，请稍后重试。 Please try again.";
            $message_type = 'error';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="zh-CN">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Luna & Lotus · 预订 · Reservations</title>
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

        .reservation-card {
            background: #242424;
            border: 1px solid #333;
            border-radius: 16px;
            padding: 35px;
            margin: 40px 0;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-group label {
            display: block;
            color: #b0b0b0;
            font-size: 14px;
            margin-bottom: 5px;
        }

        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 12px 16px;
            border: 1px solid #444;
            border-radius: 10px;
            background: #1a1a1a;
            color: #d0d0d0;
            font-size: 15px;
            transition: 0.3s;
        }

        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #888;
            box-shadow: 0 0 10px rgba(136, 136, 136, 0.15);
        }

        .form-group textarea {
            resize: vertical;
            min-height: 80px;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        .btn-submit {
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

        .btn-submit:hover {
            background: #888;
        }

        .message {
            padding: 15px 20px;
            border-radius: 12px;
            margin-bottom: 20px;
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

        .info-text {
            color: #888;
            font-size: 14px;
            text-align: center;
            margin-top: 10px;
        }

        @media (max-width: 768px) {
            .page-hero h1 {
                font-size: 28px;
            }

            .form-row {
                grid-template-columns: 1fr;
            }

            .reservation-card {
                padding: 20px;
            }
        }
    </style>
</head>

<body>

    <?php include 'includes/nav.php'; ?>

    <div class="page-hero">
        <h1>
            预订 · Reservations
            <small>Luna & Lotus · 上海</small>
        </h1>
        <p>预订您的用餐体验，我们期待您的光临。</p>
    </div>

    <div class="container">
        <div class="reservation-card">
            <?php if ($message): ?>
                <div class="message message-<?php echo $message_type; ?>">
                    <?php echo $message; ?>
                </div>
            <?php endif; ?>

            <form method="POST">
                <div class="form-row">
                    <div class="form-group">
                        <label>姓名 · Name *</label>
                        <input type="text" name="name" required value="<?php echo $_SESSION['user'] ?? ''; ?>">
                    </div>
                    <div class="form-group">
                        <label>邮箱 · Email *</label>
                        <input type="email" name="email" required>
                    </div>
                </div>
                <div class="form-group">
                    <label>电话 · Phone *</label>
                    <input type="tel" name="phone" required placeholder="+86 138 0000 0000">
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>日期 · Date *</label>
                        <input type="date" name="reservation_date" required>
                    </div>
                    <div class="form-group">
                        <label>时间 · Time *</label>
                        <input type="time" name="reservation_time" required>
                    </div>
                </div>
                <div class="form-group">
                    <label>人数 · Guests *</label>
                    <input type="number" name="guests" min="1" max="20" value="2" required>
                </div>
                <div class="form-group">
                    <label>特殊要求 · Special Requests</label>
                    <textarea name="special_requests" placeholder="任何特殊要求，如过敏、偏好座位等 ..."></textarea>
                </div>
                <button type="submit" name="make_reservation" class="btn-submit">
                    确认预订 · Confirm Reservation
                </button>
            </form>
            <p class="info-text">
                上海市黄浦区外滩18号 · 18 The Bund, Shanghai
                <br>每日 10:00 – 22:00
            </p>
        </div>
    </div>

    <?php include 'includes/footer.php'; ?>
</body>

</html>