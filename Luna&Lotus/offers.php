<?php
session_start();
$current_page = 'offers';
include "db.php";

$offers_sql = "SELECT * FROM offers WHERE is_active = 1 AND (valid_to >= CURDATE() OR valid_to IS NULL) ORDER BY created_at DESC";
$offers_result = $conn->query($offers_sql);
?>
<!DOCTYPE html>
<html lang="zh-CN">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Luna & Lotus · 优惠 · Offers</title>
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

        .offer-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 25px;
            padding: 40px 0;
        }

        .offer-card {
            background: #242424;
            border: 1px solid #333;
            border-radius: 16px;
            overflow: hidden;
            transition: 0.3s;
        }

        .offer-card:hover {
            transform: translateY(-6px);
            border-color: #555;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.4);
        }

        .offer-card img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            background: #2a2a2a;
        }

        .offer-body {
            padding: 20px;
        }

        .offer-body .discount {
            display: inline-block;
            padding: 4px 16px;
            background: #444;
            border-radius: 20px;
            font-size: 14px;
            color: #e0e0e0;
            margin-bottom: 10px;
        }

        .offer-body .discount.highlight {
            background: #555;
            color: #fff;
        }

        .offer-body h3 {
            color: #e8e8e8;
            font-weight: 300;
            font-size: 20px;
            margin-bottom: 8px;
        }

        .offer-body p {
            color: #999;
            font-size: 14px;
        }

        .offer-body .valid {
            color: #666;
            font-size: 12px;
            margin-top: 10px;
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #666;
            grid-column: 1/-1;
        }

        @media (max-width: 768px) {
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
            限时优惠
            <small>Special Offers · 上海</small>
        </h1>
        <p>发现 Luna & Lotus 为您准备的美食特惠与专属体验。</p>
    </div>

    <div class="container">
        <div class="offer-grid">
            <?php if ($offers_result && $offers_result->num_rows > 0): ?>
                <?php while ($offer = $offers_result->fetch_assoc()): ?>
                    <div class="offer-card">
                        <?php if (!empty($offer['image'])): ?>
                            <img src="img/<?php echo htmlspecialchars($offer['image']); ?>" alt="<?php echo htmlspecialchars($offer['title']); ?>">
                        <?php else: ?>
                            <img src="img/default-offer.jpg" alt="Offer">
                        <?php endif; ?>
                        <div class="offer-body">
                            <span class="discount highlight"><?php echo htmlspecialchars($offer['discount'] ?? '特惠'); ?></span>
                            <h3><?php echo htmlspecialchars($offer['title']); ?></h3>
                            <p><?php echo htmlspecialchars($offer['description']); ?></p>
                            <?php if (!empty($offer['valid_to'])): ?>
                                <p class="valid">📅 有效期至 · Valid until: <?php echo date('Y-m-d', strtotime($offer['valid_to'])); ?></p>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="empty-state">
                    <p>暂无可用优惠 · No offers available at this time.</p>
                    <p style="font-size: 13px; margin-top: 8px;">请稍后再来查看！Check back soon!</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <?php include 'includes/footer.php'; ?>
</body>

</html>