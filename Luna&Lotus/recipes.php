<?php
session_start();
$current_page = 'recipes';
include "db.php";

$search = $_GET['search'] ?? "";
$sql = "SELECT r.*, u.first_name, u.last_name 
        FROM recipes r
        LEFT JOIN users u ON r.user_id = u.id
        WHERE r.approval_status = 'approved'
        AND (r.title LIKE ? OR r.cuisine_type LIKE ? OR r.dietary_preference LIKE ? OR r.difficulty LIKE ?)
        ORDER BY r.id DESC";
$stmt = $conn->prepare($sql);
$keyword = "%$search%";
$stmt->bind_param("ssss", $keyword, $keyword, $keyword, $keyword);
$stmt->execute();
$result = $stmt->get_result();

// Define img directory path
$img_dir = __DIR__ . "/img";
?>
<!DOCTYPE html>
<html lang="zh-CN">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Luna & Lotus · 食谱 · Recipes</title>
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
            margin-top: 8px;
        }

        .search-bar {
            display: flex;
            justify-content: center;
            gap: 12px;
            padding: 25px 0;
        }

        .search-bar input {
            padding: 12px 20px;
            width: 400px;
            border: 1px solid #444;
            border-radius: 30px;
            background: #1a1a1a;
            color: #d0d0d0;
            font-size: 15px;
            transition: border-color 0.3s;
        }

        .search-bar input:focus {
            outline: none;
            border-color: #888;
        }

        .search-bar button {
            padding: 12px 28px;
            border: none;
            border-radius: 30px;
            background: #666;
            color: #fff;
            cursor: pointer;
            transition: 0.3s;
        }

        .search-bar button:hover {
            background: #888;
        }

        .recipe-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 25px;
            padding: 20px 0;
        }

        .recipe-card {
            background: #242424;
            border: 1px solid #333;
            border-radius: 16px;
            overflow: hidden;
            transition: 0.3s;
            display: flex;
            flex-direction: column;
        }

        .recipe-card:hover {
            transform: translateY(-6px);
            border-color: #555;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.4);
        }

        .recipe-card .image-container {
            width: 100%;
            height: 200px;
            overflow: hidden;
            background: #2a2a2a;
            position: relative;
        }

        .recipe-card .image-container img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .recipe-card .image-container .no-image {
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #666;
            font-size: 14px;
            background: #2a2a2a;
        }

        .recipe-body {
            padding: 18px;
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .recipe-body .title {
            font-size: 18px;
            font-weight: 300;
            color: #e8e8e8;
            margin-bottom: 4px;
        }

        .recipe-body .author {
            color: #888;
            font-size: 13px;
            margin-bottom: 8px;
        }

        .recipe-body .tags {
            display: flex;
            flex-wrap: wrap;
            gap: 5px;
            margin: 8px 0;
        }

        .recipe-body .tags .tag {
            padding: 3px 12px;
            background: #333;
            border-radius: 20px;
            font-size: 11px;
            color: #aaa;
        }

        .recipe-body .tags .difficulty-easy {
            background: #2a5a3a;
            color: #90d0b0;
        }

        .recipe-body .tags .difficulty-medium {
            background: #5a4a2a;
            color: #d0b060;
        }

        .recipe-body .tags .difficulty-hard {
            background: #5a2a2a;
            color: #d0a0a0;
        }

        .recipe-body .desc {
            color: #999;
            font-size: 14px;
            margin: 8px 0;
            flex: 1;
        }

        .recipe-body .price-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 10px;
            padding-top: 10px;
            border-top: 1px solid #333;
        }

        .recipe-body .price-row .price {
            font-size: 20px;
            color: #e8e8e8;
            font-weight: 300;
        }

        .recipe-body .price-row .price span {
            font-size: 14px;
            color: #888;
        }

        .recipe-body .price-row .add-to-cart-btn {
            background: #444;
            color: #fff;
            border: none;
            padding: 6px 16px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 13px;
            transition: 0.3s;
        }

        .recipe-body .price-row .add-to-cart-btn:hover {
            background: #666;
        }

        .recipe-body .view-link {
            margin-top: 10px;
            padding-top: 10px;
            border-top: 1px solid #333;
            text-align: right;
        }

        .recipe-body .view-link a {
            color: #888;
            font-size: 13px;
            transition: color 0.3s;
        }

        .recipe-body .view-link a:hover {
            color: #fff;
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #666;
            grid-column: 1/-1;
        }

        .empty-state p {
            margin: 4px 0;
        }

        @media (max-width: 768px) {
            .page-hero h1 {
                font-size: 28px;
            }

            .search-bar {
                flex-direction: column;
                align-items: center;
            }

            .search-bar input {
                width: 100%;
            }

            .recipe-grid {
                grid-template-columns: 1fr 1fr;
                gap: 15px;
            }
        }

        @media (max-width: 480px) {
            .recipe-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

    <?php include 'includes/nav.php'; ?>

    <div class="page-hero">
        <h1>
            食谱 · Recipes
            <small>Luna & Lotus · 上海</small>
        </h1>
        <p>探索 Luna & Lotus 的精选食谱，感受上海融合美食的魅力。</p>
    </div>

    <div class="container">
        <form class="search-bar" method="GET">
            <input type="text" name="search" placeholder="搜索食谱 · Search recipes..." value="<?php echo htmlspecialchars($search); ?>">
            <button type="submit">搜索 · Search</button>
        </form>

        <div class="recipe-grid">
            <?php if ($result && $result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <div class="recipe-card">
                        <div class="image-container">
                            <?php if (!empty($row['image']) && file_exists($img_dir . "/" . $row['image'])): ?>
                                <img src="img/<?php echo htmlspecialchars($row['image']); ?>" alt="<?php echo htmlspecialchars($row['title']); ?>" loading="lazy">
                            <?php else: ?>
                                <div class="no-image">No Image Available</div>
                            <?php endif; ?>
                        </div>
                        <div class="recipe-body">
                            <div class="title"><?php echo htmlspecialchars($row['title']); ?></div>
                            <div class="author">
                                <?php
                                $author = (!empty($row['first_name']) && !empty($row['last_name']))
                                    ? $row['first_name'] . ' ' . $row['last_name']
                                    : ($row['posted_by'] ?? 'Luna & Lotus');
                                echo htmlspecialchars($author);
                                ?>
                            </div>
                            <div class="tags">
                                <?php if (!empty($row['cuisine_type'])): ?>
                                    <span class="tag"><?php echo htmlspecialchars($row['cuisine_type']); ?></span>
                                <?php endif; ?>
                                <?php if (!empty($row['dietary_preference'])): ?>
                                    <span class="tag"><?php echo htmlspecialchars($row['dietary_preference']); ?></span>
                                <?php endif; ?>
                                <?php
                                $difficulty = strtolower($row['difficulty'] ?? 'medium');
                                $difficulty_labels = [
                                    'easy' => '简单',
                                    'medium' => '中等',
                                    'hard' => '困难'
                                ];
                                $difficulty_label = $difficulty_labels[$difficulty] ?? '中等';
                                ?>
                                <span class="tag difficulty-<?php echo $difficulty; ?>">
                                    <?php echo htmlspecialchars($difficulty_label); ?>
                                </span>
                            </div>
                            <div class="desc">
                                <?php
                                $description = $row['description'] ?? '';
                                echo htmlspecialchars(substr($description, 0, 120));
                                if (strlen($description) > 120) echo '...';
                                ?>
                            </div>

                            <!-- Price and Add to Cart Row -->
                            <div class="price-row">
                                <div class="price">
                                    ¥<?php echo number_format($row['price'] ?? 0, 2); ?>
                                    <span>/ 份</span>
                                </div>
                                <form method="POST" action="add_to_cart.php">
                                    <input type="hidden" name="recipe_id" value="<?php echo $row['id']; ?>">
                                    <input type="hidden" name="quantity" value="1">
                                    <button type="submit" class="add-to-cart-btn">
                                        🛒 加入购物车
                                    </button>
                                </form>
                            </div>

                            <div class="view-link">
                                <a href="recipe_detail.php?id=<?php echo $row['id']; ?>">查看详情 →</a>
                            </div>

                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="empty-state">
                    <p>暂无食谱 · No recipes found.</p>
                    <p style="font-size:13px; margin-top:8px;">尝试其他关键词 · Try different keywords.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <?php include 'includes/footer.php'; ?>
</body>

</html>