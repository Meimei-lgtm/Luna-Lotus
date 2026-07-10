<?php
session_start();
$current_page = 'home';
include "db.php";

// Get featured recipes (approved)
$featured_sql = "SELECT r.*, u.first_name, u.last_name 
                 FROM recipes r
                 LEFT JOIN users u ON r.user_id = u.id
                 WHERE r.approval_status = 'approved'
                 ORDER BY r.created_at DESC LIMIT 3";
$featured_result = $conn->query($featured_sql);

// Get active offers
$offers_sql = "SELECT * FROM offers WHERE is_active = 1 AND (valid_to >= CURDATE() OR valid_to IS NULL) ORDER BY created_at DESC LIMIT 3";
$offers_result = $conn->query($offers_sql);
?>
<!DOCTYPE html>
<html lang="zh-CN">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Luna & Lotus · 上海 · 首页</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html,
        body {
            height: 100%;
            font-family: 'Segoe UI', 'PingFang SC', Roboto, sans-serif;
            background: #1a1a1a;
            color: #d0d0d0;
            line-height: 1.7;
        }

        a {
            color: #b0b0b0;
            text-decoration: none;
            transition: 0.3s;
        }

        a:hover {
            color: #ffffff;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 25px;
        }

        /* HERO */
        .hero {
            background: linear-gradient(135deg, #1a1a1a 0%, #2a2a2a 100%);
            padding: 60px 30px;
            text-align: center;
            border-bottom: 1px solid #3a3a3a;
        }

        .hero h1 {
            font-size: 52px;
            font-weight: 200;
            letter-spacing: 8px;
            color: #f0f0f0;
        }

        .hero h1 small {
            display: block;
            font-size: 20px;
            font-weight: 300;
            color: #888;
            letter-spacing: 6px;
            margin-top: 12px;
        }

        .hero p {
            max-width: 700px;
            margin: 20px auto 0;
            color: #aaa;
            font-size: 17px;
            line-height: 1.8;
        }

        .hero .btn-group {
            margin-top: 30px;
            display: flex;
            gap: 15px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .hero .btn-group .btn {
            padding: 12px 36px;
            border-radius: 40px;
            border: none;
            font-size: 16px;
            cursor: pointer;
            transition: 0.3s;
            background: #3a3a3a;
            color: #ddd;
        }

        .hero .btn-group .btn-primary {
            background: #666;
            color: #fff;
        }

        .hero .btn-group .btn-primary:hover {
            background: #888;
        }

        .hero .btn-group .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.4);
        }

        /* REVIEW CARDS */

        .review-card img {
            width: 100%;
            height: 220px;
            object-fit: cover;
            background: #2a2a2a;
        }


        .review-card .card-body {
            text-align: center;
        }


        .review-card h3 {
            margin-bottom: 10px;
        }


        .rating {
            font-size: 18px;
            margin-bottom: 12px;
        }


        .review-card p {
            font-style: italic;
            color: #aaa;
            min-height: 60px;
        }


        .review-card small {
            display: block;
            margin-top: 15px;
            color: #666;
            font-size: 12px;
        }

        /* SECTIONS */
        section {
            padding: 50px 0;
        }

        section h2 {
            font-size: 32px;
            font-weight: 200;
            letter-spacing: 4px;
            color: #e8e8e8;
            text-align: center;
            margin-bottom: 30px;
        }

        section h2 span {
            color: #888;
            font-weight: 300;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 25px;
        }

        /* FEATURE CARDS */

        .feature-card {
            text-align: center;
            padding-top: 25px;
            background: #242424;
            border: 1px solid #333;
            transition: 0.3s ease;
        }

        .feature-card:hover {
            transform: translateY(-8px);
            border-color: #777;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.5);
        }

        .feature-icon {
            width: 70px;
            height: 70px;
            margin: 0 auto 15px;

            display: flex;
            justify-content: center;
            align-items: center;

            font-size: 35px;

            background: #333;
            border-radius: 50%;

            border: 1px solid #555;
        }


        .feature-card h3 {
            color: #eee;
            font-weight: 300;
            letter-spacing: 1px;
        }


        .feature-card p {
            color: #999;
            margin-top: 10px;
            min-height: 70px;
        }


        .feature-card .btn-link {
            margin-top: 15px;
        }
    </style>
</head>

<body>

    <?php include 'includes/nav.php'; ?>

    <!-- HERO -->
    <div class="hero">
        <h1>
            Luna & Lotus
            <small>上海 · 融合餐饮文化</small>
        </h1>
        <p>
            探索上海精致餐饮文化，融合传统与创新的美食之旅。<br>
            Explore Shanghai's refined dining culture — where tradition meets innovation.
        </p>
        <div class="btn-group">
            <a href="recipes.php" class="btn btn-primary">探索食谱 · Explore Recipes</a>
            <a href="reservations.php" class="btn">预订 · Book a Table</a>
            <a href="offers.php" class="btn">查看优惠 · View Offers</a>
        </div>
    </div>

    <div class="container">

        <!-- REVIEWS -->
        <section>
            <h2>
                客户评价 <span>· Customer Reviews</span>
            </h2>

            <div class="grid">

                <?php
                $review_sql = "
        SELECT reviews.*, users.first_name, users.last_name, users.profile_image
        FROM reviews
        JOIN users ON reviews.user_id = users.id
        ORDER BY created_at DESC
        LIMIT 3
        ";

                $reviews = $conn->query($review_sql);

                if ($reviews && $reviews->num_rows > 0):

                    while ($review = $reviews->fetch_assoc()):
                ?>

                        <div class="card review-card">

                            <?php if (!empty($review['profile_image'])): ?>

                                <img
                                    src="img/<?php echo htmlspecialchars($review['profile_image']); ?>"
                                    alt="Customer">

                            <?php else: ?>

                                <img
                                    src="img/default-user.jpg"
                                    alt="Customer">

                            <?php endif; ?>


                            <div class="card-body">

                                <h3>
                                    <?php
                                    echo htmlspecialchars(
                                        $review['first_name'] . " " . $review['last_name']
                                    );
                                    ?>
                                </h3>


                                <div class="rating">
                                    <?php
                                    echo str_repeat("⭐", $review['rating']);
                                    ?>
                                </div>


                                <p>
                                    "<?php echo htmlspecialchars($review['comment']); ?>"
                                </p>


                                <small>
                                    <?php
                                    echo date(
                                        "Y-m-d",
                                        strtotime($review['created_at'])
                                    );
                                    ?>
                                </small>

                            </div>

                        </div>


                    <?php
                    endwhile;

                else:
                    ?>

                    <p style="color:#666; text-align:center; grid-column:1/-1;">
                        暂无评价 · No reviews yet
                    </p>

                <?php endif; ?>

            </div>

        </section>

        <!-- RESTAURANT FEATURES -->
        <section>
            <h2>
                特色服务 <span>· Our Features</span>
            </h2>

            <div class="grid">

                <div class="card feature-card">
                    <div class="feature-icon">
                        🍽️
                    </div>
                    <div class="card-body">
                        <h3>精致料理 · Fine Dining</h3>
                        <p>
                            Experience Shanghai fusion cuisine where traditional flavors meet modern creativity.
                        </p>
                        <a href="recipes.php" class="btn-link">
                            Explore Menu →
                        </a>
                    </div>
                </div>


                <div class="card feature-card">
                    <div class="feature-icon">
                        🥢
                    </div>
                    <div class="card-body">
                        <h3>传统与创新 · Tradition & Innovation</h3>
                        <p>
                            Discover unique recipes inspired by Shanghai culture and modern cooking techniques.
                        </p>
                        <a href="about.php" class="btn-link">
                            Learn More →
                        </a>
                    </div>
                </div>


                <div class="card feature-card">
                    <div class="feature-icon">
                        🍵
                    </div>
                    <div class="card-body">
                        <h3>私人体验 · Personal Experience</h3>
                        <p>
                            Enjoy personalized dining experiences with our reservation service.
                        </p>
                        <a href="reservations.php" class="btn-link">
                            Book Now →
                        </a>
                    </div>
                </div>


            </div>
        </section>

        <!-- LOCATION -->
        <section>
            <h2>我们的位置 <span>· Our Location</span></h2>
            <div style="background: #242424; border-radius: 16px; overflow: hidden; border: 1px solid #333;">
                <iframe
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3411.890742436754!2d121.4820703920759!3d31.144827860805393!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x35b27ba257079947%3A0x8d09a2c43f91181!2sSanlinzhen%2C%20Pudong%2C%20Shanghai%2C%20China%2C%20200124!5e0!3m2!1sen!2smm!4v1783270169996!5m2!1sen!2smm"
                    width="100%"
                    height="350"
                    style="border:0; display:block;"
                    allowfullscreen=""
                    loading="lazy">
                </iframe>
                <div style="padding: 20px; text-align: center; color: #888;">
                    <p>上海市黄浦区外滩18号 · 18 The Bund, Shanghai</p>
                    <p style="font-size: 13px; margin-top: 4px;">每日 10:00 – 22:00 · Daily</p>
                </div>
            </div>
        </section>

    </div>

    <?php include 'cookie-banner.php'; ?>
    <?php include 'includes/footer.php'; ?>
    <?php include 'modals.php'; ?>
</body>

</html>