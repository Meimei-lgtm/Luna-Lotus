<?php
session_start();
$current_page = 'about';
include "db.php";
?>
<!DOCTYPE html>
<html lang="zh-CN">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Luna & Lotus · 关于 · About</title>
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
            padding: 50px 30px;
            text-align: center;
            border-bottom: 1px solid #333;
        }

        .page-hero h1 {
            font-size: 42px;
            font-weight: 200;
            letter-spacing: 6px;
            color: #ececec;
        }

        .page-hero h1 small {
            display: block;
            font-size: 18px;
            color: #888;
            letter-spacing: 4px;
            margin-top: 8px;
            font-weight: 300;
        }

        .page-hero p {
            color: #999;
            max-width: 700px;
            margin: 15px auto 0;
            font-size: 16px;
        }

        section {
            padding: 50px 0;
            border-bottom: 1px solid #2a2a2a;
        }

        section:last-child {
            border-bottom: none;
        }

        section h2 {
            font-size: 28px;
            font-weight: 200;
            letter-spacing: 3px;
            color: #e0e0e0;
            margin-bottom: 20px;
            text-align: center;
        }

        section p {
            color: #aaa;
            font-size: 16px;
            max-width: 800px;
            margin: 0 auto;
            text-align: center;
        }

        section p+p {
            margin-top: 12px;
        }

        .grid-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
        }

        .value-card {
            background: #242424;
            border: 1px solid #333;
            border-radius: 16px;
            padding: 25px;
            transition: 0.3s;
        }

        .value-card:hover {
            border-color: #555;
            transform: translateY(-4px);
        }

        .value-card h3 {
            color: #e0e0e0;
            font-weight: 300;
            font-size: 18px;
            margin-bottom: 10px;
        }

        .value-card p {
            color: #999;
            font-size: 14px;
        }

        .team-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 30px;
            margin-top: 40px;
        }

        .team-card {
            background: #242424;
            border: 1px solid #333;
            border-radius: 16px;
            overflow: hidden;
            transition: 0.3s;
            text-align: center;
        }

        .team-card:hover {
            transform: translateY(-6px);
            border-color: #666;
            box-shadow: 0 12px 30px rgba(0, 0, 0, .45);
        }

        .team-card img {
            width: 100%;
            height: 300px;
            object-fit: cover;
            display: block;
        }

        .team-content {
            padding: 22px;
        }

        .team-content h4 {
            color: #f0f0f0;
            font-size: 22px;
            font-weight: 300;
            margin-bottom: 8px;
        }

        .team-content p {
            color: #999;
            margin-bottom: 15px;
            font-size: 14px;
        }

        .team-content em {
            color: #cfcfcf;
            font-style: italic;
            font-size: 15px;
            line-height: 1.6;
        }

        @media (max-width: 768px) {
            .grid-2 {
                grid-template-columns: 1fr;
            }

            .page-hero h1 {
                font-size: 30px;
            }
        }
    </style>
</head>

<body>

    <?php include 'includes/nav.php'; ?>

    <div class="page-hero">
        <h1>
            关于 Luna & Lotus
            <small>About — 上海 · 融合餐饮文化</small>
        </h1>
        <p>
            以美食为媒介，连接传统与创新，打造上海精致的融合餐饮体验。<br>
            Connecting tradition and innovation through cuisine — crafting Shanghai's refined fusion dining experience.
        </p>
    </div>

    <div class="container">

        <section>
            <div class="section-intro">
                <h2>我们的故事 <span>· Our Story</span></h2>
                <p>
                    Luna & Lotus 诞生于上海这座充满活力的国际都市。我们相信，美食不仅是味蕾的享受，更是文化的表达。
                    从传统的上海风味到现代的融合创意，每一道菜都承载着我们对食材的尊重和对烹饪艺术的追求。
                </p>
                <p>
                    Luna & Lotus was born in the vibrant international city of Shanghai. We believe that food is not just a pleasure for the palate, but an expression of culture. From traditional Shanghai flavors to modern fusion creativity, every dish reflects our respect for ingredients and our pursuit of culinary artistry.
                </p>
            </div>
        </section>

        <section>
            <h2>我们的理念 <span>· Our Philosophy</span></h2>
            <div class="grid-2">
                <div class="value-card">
                    <h3>传统 · Tradition</h3>
                    <p>尊重上海本土烹饪文化，传承经典技法与风味。</p>
                </div>
                <div class="value-card">
                    <h3>创新 · Innovation</h3>
                    <p>融合国际元素，创造令人惊喜的现代美食体验。</p>
                </div>
                <div class="value-card">
                    <h3>社区 · Community</h3>
                    <p>通过美食连接人们，打造温暖的用餐社群。</p>
                </div>
                <div class="value-card">
                    <h3>可持续 · Sustainability</h3>
                    <p>精选本地食材，践行负责任的餐饮理念。</p>
                </div>
            </div>
        </section>

        <section>
            <h2>我们的团队 <span>· Meet the Team</span></h2>

            <div class="team-grid">

                <div class="team-card">
                    <img src="img/luna.jpg" alt="Luna Chen">
                    <div class="team-content">
                        <h4>Luna Chen</h4>
                        <p>创始人 & 主厨 · Founder & Head Chef</p>
                        <em>"用心烹饪，用爱服务。"</em>
                    </div>
                </div>

                <div class="team-card">
                    <img src="img/wei.jpg" alt="Wei Zhang">
                    <div class="team-content">
                        <h4>Wei Zhang</h4>
                        <p>行政总厨 · Executive Chef</p>
                        <em>"味道是记忆的钥匙。"</em>
                    </div>
                </div>

                <div class="team-card">
                    <img src="img/mei.jpg" alt="Mei Li">
                    <div class="team-content">
                        <h4>Mei Li</h4>
                        <p>餐厅经理 · Restaurant Manager</p>
                        <em>"让每一次用餐都成为美好回忆。"</em>
                    </div>
                </div>

            </div>
        </section>

    </div>

    <?php include 'includes/footer.php'; ?>
    <?php include 'modals.php'; ?>
</body>

</html>