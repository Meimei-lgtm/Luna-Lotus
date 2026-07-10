<?php
session_start();
$current_page = 'recipes';
include "db.php";

$recipe_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($recipe_id <= 0) {
    header("Location: recipes.php");
    exit();
}

// Get recipe details
$sql = "SELECT r.*, u.first_name, u.last_name 
        FROM recipes r
        LEFT JOIN users u ON r.user_id = u.id
        WHERE r.id = ? AND r.approval_status = 'approved'";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $recipe_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    header("Location: recipes.php");
    exit();
}

$recipe = $result->fetch_assoc();
$img_dir = __DIR__ . "/img";
?>
<!DOCTYPE html>
<html lang="zh-CN">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Luna & Lotus · <?php echo htmlspecialchars($recipe['title']); ?></title>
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
            line-height: 1.8;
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
            letter-spacing: 4px;
            color: #ececec;
        }

        .recipe-detail {
            background: #242424;
            border: 1px solid #333;
            border-radius: 16px;
            padding: 35px;
            margin: 30px 0;
        }

        .recipe-detail .image-container {
            width: 100%;
            max-height: 400px;
            overflow: hidden;
            border-radius: 12px;
            margin-bottom: 25px;
            background: #2a2a2a;
        }

        .recipe-detail .image-container img {
            width: 100%;
            height: 100%;
            max-height: 400px;
            object-fit: cover;
        }

        .recipe-detail .image-container .no-image {
            padding: 60px;
            text-align: center;
            color: #666;
        }

        .recipe-detail .meta {
            display: flex;
            flex-wrap: wrap;
            gap: 10px 20px;
            margin-bottom: 20px;
            color: #888;
            font-size: 14px;
            border-bottom: 1px solid #333;
            padding-bottom: 15px;
        }

        .recipe-detail .meta .tag {
            padding: 3px 14px;
            background: #333;
            border-radius: 20px;
            font-size: 12px;
            color: #aaa;
        }

        .recipe-detail .meta .difficulty-easy {
            background: #2a5a3a;
            color: #90d0b0;
        }

        .recipe-detail .meta .difficulty-medium {
            background: #5a4a2a;
            color: #d0b060;
        }

        .recipe-detail .meta .difficulty-hard {
            background: #5a2a2a;
            color: #d0a0a0;
        }

        .recipe-detail .price-section {
            background: #1a1a1a;
            padding: 15px 20px;
            border-radius: 12px;
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border: 1px solid #333;
        }

        .recipe-detail .price-section .price {
            font-size: 28px;
            color: #e8e8e8;
            font-weight: 300;
        }

        .recipe-detail .price-section .price span {
            font-size: 16px;
            color: #888;
        }

        .recipe-detail .add-to-cart form {
            display: flex;
            gap: 12px;
            align-items: center;
        }

        .recipe-detail .add-to-cart input[type="number"] {
            width: 70px;
            padding: 10px;
            border: 1px solid #444;
            border-radius: 10px;
            background: #1a1a1a;
            color: #d0d0d0;
            font-size: 16px;
            text-align: center;
        }

        .recipe-detail .add-to-cart button {
            padding: 10px 30px;
            border: none;
            border-radius: 10px;
            background: #666;
            color: #fff;
            font-size: 16px;
            cursor: pointer;
            transition: 0.3s;
        }

        .recipe-detail .add-to-cart button:hover {
            background: #888;
        }

        .recipe-detail h2 {
            font-weight: 300;
            color: #e0e0e0;
            margin: 25px 0 10px;
            font-size: 22px;
        }

        .recipe-detail .description {
            color: #aaa;
            font-size: 16px;
            margin-bottom: 20px;
        }

        .recipe-detail .ingredients,
        .recipe-detail .instructions {
            background: #1a1a1a;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 15px;
            border: 1px solid #2a2a2a;
        }

        .recipe-detail .ingredients li,
        .recipe-detail .instructions li {
            list-style: none;
            padding: 5px 0;
            border-bottom: 1px solid #2a2a2a;
            color: #bbb;
        }

        .recipe-detail .ingredients li:last-child,
        .recipe-detail .instructions li:last-child {
            border-bottom: none;
        }

        .recipe-detail .ingredients li::before {
            content: "• ";
            color: #666;
        }

        .recipe-detail .instructions li::before {
            content: "→ ";
            color: #666;
        }

        .btn-back {
            display: inline-block;
            padding: 10px 25px;
            background: #333;
            color: #fff;
            border-radius: 10px;
            transition: 0.3s;
            margin-top: 20px;
        }

        .btn-back:hover {
            background: #444;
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

        @media (max-width: 768px) {
            .page-hero h1 {
                font-size: 28px;
            }

            .recipe-detail {
                padding: 20px;
            }

            .recipe-detail .price-section {
                flex-direction: column;
                gap: 10px;
            }
        }
    </style>
</head>

<body>

    <?php include 'includes/nav.php'; ?>

    <div class="page-hero">
        <h1><?php echo htmlspecialchars($recipe['title']); ?></h1>
    </div>

    <div class="container">
        <?php if (isset($_GET['added'])): ?>
            <div class="message message-success">已添加到购物车！ Added to cart!</div>
        <?php endif; ?>

        <div class="recipe-detail">
            <div class="image-container">
                <?php if (!empty($recipe['image']) && file_exists($img_dir . "/" . $recipe['image'])): ?>
                    <img src="img/<?php echo htmlspecialchars($recipe['image']); ?>" alt="<?php echo htmlspecialchars($recipe['title']); ?>">
                <?php else: ?>
                    <div class="no-image">No Image Available</div>
                <?php endif; ?>
            </div>

            <div class="meta">
                <span><?php echo htmlspecialchars($recipe['cuisine_type'] ?? 'General'); ?></span>
                <?php if (!empty($recipe['dietary_preference'])): ?>
                    <span class="tag"><?php echo htmlspecialchars($recipe['dietary_preference']); ?></span>
                <?php endif; ?>
                <?php
                $difficulty = strtolower($recipe['difficulty'] ?? 'medium');
                $difficulty_labels = ['easy' => '简单', 'medium' => '中等', 'hard' => '困难'];
                ?>
                <span class="tag difficulty-<?php echo $difficulty; ?>">
                    <?php echo $difficulty_labels[$difficulty] ?? '中等'; ?>
                </span>
                <span>
                    <?php
                    $author = (!empty($recipe['first_name']) && !empty($recipe['last_name']))
                        ? $recipe['first_name'] . ' ' . $recipe['last_name']
                        : ($recipe['posted_by'] ?? 'Luna & Lotus');
                    echo htmlspecialchars($author);
                    ?>
                </span>
            </div>

            <!-- Price Section -->
            <div class="price-section">
                <div class="price">
                    ¥<?php echo number_format($recipe['price'] ?? 0, 2); ?>
                    <span>/ 份 · per serving</span>
                </div>
                <div class="add-to-cart">
                    <form method="POST" action="add_to_cart.php">
                        <input type="hidden" name="recipe_id" value="<?php echo $recipe['id']; ?>">
                        <input type="number" name="quantity" value="1" min="1" max="10">
                        <button type="submit">🛒 加入购物车 · Add to Cart</button>
                    </form>
                </div>
            </div>

            <h2>简介 · Description</h2>
            <div class="description">
                <?php echo nl2br(htmlspecialchars($recipe['description'])); ?>
            </div>

            <h2>食材 · Ingredients</h2>
            <div class="ingredients">
                <?php
                $ingredients = explode("\n", $recipe['ingredients']);
                foreach ($ingredients as $item):
                    if (trim($item)):
                ?>
                        <li><?php echo htmlspecialchars(trim($item)); ?></li>
                <?php
                    endif;
                endforeach;
                ?>
            </div>

            <h2>步骤 · Instructions</h2>
            <div class="instructions">
                <?php
                $instructions = explode("\n", $recipe['instructions']);
                $step = 1;
                foreach ($instructions as $item):
                    if (trim($item)):
                ?>
                        <li>步骤 <?php echo $step++; ?>: <?php echo htmlspecialchars(trim($item)); ?></li>
                <?php
                    endif;
                endforeach;
                ?>
            </div>

            <a href="recipes.php" class="btn-back">← 返回食谱 · Back to Recipes</a>
        </div>
    </div>

    <?php include 'includes/footer.php'; ?>
</body>

</html>