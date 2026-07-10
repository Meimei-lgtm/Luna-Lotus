<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit();
}
include "db.php";

$img_dir = __DIR__ . "/img";
if (!is_dir($img_dir)) {
    mkdir($img_dir, 0755, true);
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    header("Location: admin_recipes.php");
    exit();
}

$sql = "SELECT * FROM recipes WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$recipe = $stmt->get_result()->fetch_assoc();

if (!$recipe) {
    die("食谱未找到。 Recipe not found.");
}

$success_message = '';
$error_message = '';

if (isset($_POST['update'])) {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $cuisine = trim($_POST['cuisine_type']);
    $dietary = trim($_POST['dietary_preference']);
    $difficulty = trim($_POST['difficulty']);
    $ingredients = trim($_POST['ingredients']);
    $instructions = trim($_POST['instructions']);
    $price = floatval($_POST['price']);

    $imageName = $recipe['image'];
    $upload_error = false;

    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK && $_FILES['image']['size'] > 0) {
        $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $file_type = finfo_file($finfo, $_FILES['image']['tmp_name']);
        finfo_close($finfo);

        if (!in_array($file_type, $allowed_types)) {
            $error_message = "只允许上传图片文件 (JPEG, PNG, GIF, WEBP)";
            $upload_error = true;
        } elseif ($_FILES['image']['size'] > 5 * 1024 * 1024) {
            $error_message = "文件太大，最大允许 5MB";
            $upload_error = true;
        } else {
            $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
            $imageName = time() . "_" . uniqid() . "." . $ext;
            $target = $img_dir . DIRECTORY_SEPARATOR . $imageName;

            if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
                if (!empty($recipe['image']) && file_exists($img_dir . "/" . $recipe['image'])) {
                    unlink($img_dir . "/" . $recipe['image']);
                }
            } else {
                $error_message = "图片上传失败！";
                $upload_error = true;
                $imageName = $recipe['image'];
            }
        }
    }

    if (!$upload_error) {
        $sql = "UPDATE recipes SET 
                title = ?,
                cuisine_type = ?,
                dietary_preference = ?,
                difficulty = ?,
                description = ?,
                ingredients = ?,
                instructions = ?,
                image = ?,
                price = ?
                WHERE id = ?";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param(
            "ssssssssdi",
            $title,
            $cuisine,
            $dietary,
            $difficulty,
            $description,
            $ingredients,
            $instructions,
            $imageName,
            $price,
            $id
        );

        if ($stmt->execute()) {
            header("Location: admin_recipes.php");
            exit();
        } else {
            $error_message = "更新失败： " . $conn->error;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="zh-CN">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Luna & Lotus · 编辑食谱 · Edit Recipe</title>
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
            max-width: 700px;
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
            font-size: 32px;
            font-weight: 200;
            letter-spacing: 4px;
            color: #ececec;
        }

        .page-hero p {
            color: #999;
            margin-top: 6px;
        }

        .form-card {
            background: #242424;
            border: 1px solid #333;
            border-radius: 16px;
            padding: 30px;
            margin: 25px 0;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            color: #aaa;
            font-size: 13px;
            margin-bottom: 4px;
            font-weight: 300;
        }

        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 10px 14px;
            border: 1px solid #444;
            border-radius: 10px;
            background: #1a1a1a;
            color: #d0d0d0;
            font-size: 15px;
            transition: border-color 0.3s;
        }

        .form-group input:focus,
        .form-group textarea:focus,
        .form-group select:focus {
            outline: none;
            border-color: #888;
        }

        .form-group textarea {
            resize: vertical;
            min-height: 80px;
        }

        .form-group .file-hint {
            display: block;
            color: #666;
            font-size: 12px;
            margin-top: 4px;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        .current-image {
            text-align: center;
            margin: 15px 0;
            padding: 15px;
            background: #1a1a1a;
            border-radius: 12px;
            border: 1px solid #333;
        }

        .current-image img {
            max-width: 200px;
            max-height: 200px;
            object-fit: cover;
            border-radius: 12px;
            border: 1px solid #444;
        }

        .current-image .image-label {
            display: block;
            color: #888;
            font-size: 13px;
            margin-bottom: 8px;
        }

        .btn {
            padding: 10px 25px;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            transition: 0.3s;
            color: #fff;
            font-size: 15px;
            display: inline-block;
            text-align: center;
        }

        .btn-primary {
            background: #666;
        }

        .btn-primary:hover {
            background: #888;
        }

        .btn-secondary {
            background: #333;
        }

        .btn-secondary:hover {
            background: #444;
        }

        .btn-danger {
            background: #5a2a2a;
        }

        .btn-danger:hover {
            background: #7a3a3a;
        }

        .btn-group {
            display: flex;
            gap: 15px;
            margin-top: 10px;
            flex-wrap: wrap;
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
            .form-row {
                grid-template-columns: 1fr;
            }

            .btn-group {
                flex-direction: column;
            }

            .btn-group .btn {
                width: 100%;
            }

            .page-hero h1 {
                font-size: 26px;
            }
        }
    </style>
</head>

<body>

    <?php include 'includes/nav.php'; ?>

    <div class="page-hero">
        <h1>编辑食谱 · Edit Recipe</h1>
        <p><?php echo htmlspecialchars($recipe['title']); ?></p>
    </div>

    <div class="container">
        <div class="form-card">

            <?php if (!empty($success_message)): ?>
                <div class="message message-success"><?php echo htmlspecialchars($success_message); ?></div>
            <?php endif; ?>

            <?php if (!empty($error_message)): ?>
                <div class="message message-error"><?php echo htmlspecialchars($error_message); ?></div>
            <?php endif; ?>

            <form method="POST" enctype="multipart/form-data">

                <div class="form-group">
                    <label>标题 · Title</label>
                    <input type="text" name="title" value="<?php echo htmlspecialchars($recipe['title']); ?>" required>
                </div>

                <div class="form-group">
                    <label>简介 · Description</label>
                    <textarea name="description" rows="2" required><?php echo htmlspecialchars($recipe['description']); ?></textarea>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>菜系 · Cuisine</label>
                        <input type="text" name="cuisine_type" value="<?php echo htmlspecialchars($recipe['cuisine_type'] ?? ''); ?>">
                    </div>
                    <div class="form-group">
                        <label>饮食偏好 · Dietary</label>
                        <select name="dietary_preference">
                            <option value="">请选择</option>
                            <option value="Vegetarian" <?php echo ($recipe['dietary_preference'] == 'Vegetarian') ? 'selected' : ''; ?>>Vegetarian</option>
                            <option value="Vegan" <?php echo ($recipe['dietary_preference'] == 'Vegan') ? 'selected' : ''; ?>>Vegan</option>
                            <option value="Halal" <?php echo ($recipe['dietary_preference'] == 'Halal') ? 'selected' : ''; ?>>Halal</option>
                            <option value="Gluten-Free" <?php echo ($recipe['dietary_preference'] == 'Gluten-Free') ? 'selected' : ''; ?>>Gluten-Free</option>
                            <option value="Keto" <?php echo ($recipe['dietary_preference'] == 'Keto') ? 'selected' : ''; ?>>Keto</option>
                        </select>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>难度 · Difficulty</label>
                        <select name="difficulty">
                            <option value="Easy" <?php echo ($recipe['difficulty'] == 'Easy') ? 'selected' : ''; ?>>Easy · 简单</option>
                            <option value="Medium" <?php echo ($recipe['difficulty'] == 'Medium') ? 'selected' : ''; ?>>Medium · 中等</option>
                            <option value="Hard" <?php echo ($recipe['difficulty'] == 'Hard') ? 'selected' : ''; ?>>Hard · 困难</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>价格 · Price (¥)</label>
                        <input type="number" name="price" value="<?php echo $recipe['price'] ?? 0; ?>" step="0.01" min="0" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>换图片 · Change Image</label>
                        <input type="file" name="image" accept="image/*">
                        <span class="file-hint">支持格式: JPG, PNG, GIF, WEBP (最大 5MB)</span>
                    </div>
                </div>

                <div class="form-group">
                    <label>食材 · Ingredients</label>
                    <textarea name="ingredients" rows="4" required><?php echo htmlspecialchars($recipe['ingredients']); ?></textarea>
                </div>

                <div class="form-group">
                    <label>步骤 · Instructions</label>
                    <textarea name="instructions" rows="5" required><?php echo htmlspecialchars($recipe['instructions']); ?></textarea>
                </div>

                <?php if (!empty($recipe['image']) && file_exists($img_dir . "/" . $recipe['image'])): ?>
                    <div class="current-image">
                        <span class="image-label">当前图片 · Current Image</span>
                        <img src="img/<?php echo htmlspecialchars($recipe['image']); ?>" alt="<?php echo htmlspecialchars($recipe['title']); ?>">
                    </div>
                <?php endif; ?>

                <div class="btn-group">
                    <button type="submit" name="update" class="btn btn-primary">更新 · Update</button>
                    <a href="admin_recipes.php" class="btn btn-secondary">取消 · Cancel</a>
                    <a href="admin_recipes.php?delete=<?php echo $recipe['id']; ?>" class="btn btn-danger" onclick="return confirm('删除此食谱？Delete this recipe?')">删除 · Delete</a>
                </div>

            </form>
        </div>
    </div>

    <?php include 'includes/footer.php'; ?>
</body>

</html>