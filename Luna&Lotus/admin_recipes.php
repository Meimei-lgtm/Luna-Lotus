<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit();
}
$current_page = 'admin';
include "db.php";

// Create img directory if it doesn't exist
$img_dir = __DIR__ . "/img";
if (!is_dir($img_dir)) {
    mkdir($img_dir, 0755, true);
}

$success_message = '';
$error_message = '';

if (isset($_POST['add'])) {
    $title = trim($_POST['title']);
    $cuisine = trim($_POST['cuisine_type']);
    $dietary = trim($_POST['dietary_preference']);
    $difficulty = trim($_POST['difficulty']);
    $description = trim($_POST['description']);
    $ingredients = trim($_POST['ingredients']);
    $instructions = trim($_POST['instructions']);
    $price = floatval($_POST['price']);
    $posted_by = $_SESSION['user'] ?? 'Admin';

    $imageName = '';
    $upload_error = false;

    // Handle image upload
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

            if (!move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
                $error_message = "Image upload failed.";
                $upload_error = true;
            }
        }
    }

    if (!$upload_error) {
        $sql = "INSERT INTO recipes 
        (title, cuisine_type, dietary_preference, difficulty, description, ingredients, instructions, image, price, approval_status, posted_by) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'approved', ?)";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param(
            "ssssssssds",
            $title,
            $cuisine,
            $dietary,
            $difficulty,
            $description,
            $ingredients,
            $instructions,
            $imageName,
            $price,
            $posted_by
        );

        if ($stmt->execute()) {
            $success_message = "食谱添加成功！ Recipe added successfully!";
        } else {
            $error_message = "添加失败： " . $conn->error;
        }
    }
}

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $conn->prepare("SELECT image FROM recipes WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($row = $result->fetch_assoc()) {
        if (!empty($row['image']) && file_exists($img_dir . "/" . $row['image'])) {
            unlink($img_dir . "/" . $row['image']);
        }
    }

    $stmt = $conn->prepare("DELETE FROM recipes WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    header("Location: admin_recipes.php");
    exit();
}

$recipes = $conn->query("
    SELECT r.*, u.first_name, u.last_name, u.email 
    FROM recipes r 
    LEFT JOIN users u ON r.user_id = u.id 
    ORDER BY r.id DESC
");
?>
<!DOCTYPE html>
<html lang="zh-CN">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Luna & Lotus · 管理食谱 · Admin Recipes</title>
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
            font-size: 32px;
            font-weight: 200;
            letter-spacing: 4px;
            color: #ececec;
        }

        .page-hero p {
            color: #999;
            margin-top: 8px;
        }

        .admin-card {
            background: #242424;
            border: 1px solid #333;
            border-radius: 16px;
            padding: 25px;
            margin: 25px 0;
        }

        .admin-card h2 {
            font-weight: 300;
            color: #e0e0e0;
            margin-bottom: 15px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        .form-group {
            margin-bottom: 15px;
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
            font-size: 14px;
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

        .btn {
            padding: 10px 25px;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            transition: 0.3s;
            color: #fff;
            font-size: 14px;
            display: inline-block;
        }

        .btn-primary {
            background: #666;
        }

        .btn-primary:hover {
            background: #888;
        }

        .btn-danger {
            background: #5a2a2a;
        }

        .btn-danger:hover {
            background: #7a3a3a;
        }

        .btn-warning {
            background: #5a4a2a;
        }

        .btn-warning:hover {
            background: #7a6a3a;
        }

        .btn-sm {
            padding: 4px 12px;
            font-size: 12px;
        }

        .recipe-table {
            width: 100%;
            border-collapse: collapse;
        }

        .recipe-table th,
        .recipe-table td {
            padding: 10px 12px;
            text-align: left;
            border-bottom: 1px solid #333;
            font-size: 14px;
        }

        .recipe-table th {
            color: #888;
            font-weight: 300;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .recipe-table img {
            width: 50px;
            height: 50px;
            object-fit: cover;
            border-radius: 8px;
            background: #2a2a2a;
        }

        .recipe-table .no-image {
            width: 50px;
            height: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #2a2a2a;
            border-radius: 8px;
            color: #666;
            font-size: 10px;
            text-align: center;
        }

        .actions {
            display: flex;
            gap: 5px;
            flex-wrap: wrap;
        }

        .empty-state {
            text-align: center;
            padding: 30px;
            color: #666;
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

        .price-input {
            position: relative;
        }

        .price-input .currency {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #888;
            font-size: 14px;
        }

        .price-input input {
            padding-left: 30px !important;
        }

        @media (max-width: 768px) {
            .form-grid {
                grid-template-columns: 1fr;
            }

            .recipe-table {
                font-size: 12px;
            }

            .recipe-table th,
            .recipe-table td {
                padding: 6px 8px;
            }

            .actions {
                flex-direction: column;
                gap: 3px;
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
        <h1>管理食谱 · Manage Recipes</h1>
        <p>添加、编辑、审核或删除食谱</p>
    </div>

    <div class="container">
        <!-- Add Recipe Form -->
        <div class="admin-card">
            <h2>添加新食谱 · Add New Recipe</h2>

            <?php if (!empty($success_message)): ?>
                <div class="message message-success"><?php echo htmlspecialchars($success_message); ?></div>
            <?php endif; ?>

            <?php if (!empty($error_message)): ?>
                <div class="message message-error"><?php echo htmlspecialchars($error_message); ?></div>
            <?php endif; ?>

            <form method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <input type="text" name="title" placeholder="食谱标题 · Recipe Title" required>
                </div>

                <div class="form-grid">
                    <div class="form-group">
                        <input type="text" name="cuisine_type" placeholder="菜系 · Cuisine (e.g., 上海)" required>
                    </div>
                    <div class="form-group">
                        <select name="dietary_preference">
                            <option value="">饮食偏好 · Dietary</option>
                            <option value="Vegetarian">Vegetarian · 素食</option>
                            <option value="Vegan">Vegan · 纯素</option>
                            <option value="Halal">Halal · 清真</option>
                            <option value="Gluten-Free">Gluten-Free · 无麸质</option>
                            <option value="Keto">Keto · 生酮</option>
                        </select>
                    </div>
                </div>

                <div class="form-grid">
                    <div class="form-group">
                        <select name="difficulty">
                            <option value="Easy">Easy · 简单</option>
                            <option value="Medium" selected>Medium · 中等</option>
                            <option value="Hard">Hard · 困难</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <input type="file" name="image" accept="image/*">
                        <span class="file-hint">支持格式: JPG, PNG, GIF, WEBP (最大 5MB)</span>
                    </div>
                </div>

                <div class="form-group">
                    <input type="number" name="price" placeholder="价格 · Price (e.g., 88.00)" step="0.01" min="0" required>
                    <span class="file-hint">¥ 人民币 · CNY</span>
                </div>

                <div class="form-group">
                    <textarea name="description" placeholder="简介 · Description" rows="2" required></textarea>
                </div>
                <div class="form-group">
                    <textarea name="ingredients" placeholder="食材 · Ingredients (每行一个)" rows="3" required></textarea>
                </div>
                <div class="form-group">
                    <textarea name="instructions" placeholder="步骤 · Instructions (每步一行)" rows="4" required></textarea>
                </div>

                <button type="submit" name="add" class="btn btn-primary">添加食谱 · Add Recipe</button>
            </form>
        </div>

        <!-- Recipe List -->
        <div class="admin-card">
            <h2>所有食谱 · All Recipes</h2>

            <?php if ($recipes && $recipes->num_rows > 0): ?>
                <table class="recipe-table">
                    <thead>
                        <tr>
                            <th>Image</th>
                            <th>Title</th>
                            <th>Cuisine</th>
                            <th>Price</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $recipes->fetch_assoc()): ?>
                            <tr>
                                <td>
                                    <?php if (!empty($row['image']) && file_exists($img_dir . "/" . $row['image'])): ?>
                                        <img src="img/<?php echo htmlspecialchars($row['image']); ?>" alt="<?php echo htmlspecialchars($row['title']); ?>">
                                    <?php else: ?>
                                        <div class="no-image">No Image</div>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo htmlspecialchars($row['title']); ?></td>
                                <td><?php echo htmlspecialchars($row['cuisine_type']); ?></td>
                                <td>¥<?php echo number_format($row['price'] ?? 0, 2); ?></td>
                                <td>
                                    <div class="actions">
                                        <a href="edit_recipe.php?id=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                                        <a href="?delete=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this recipe?');">Delete</a>
                                    </div>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div class="empty-state">
                    <p>暂无食谱 · No recipes found.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <?php include 'includes/footer.php'; ?>
</body>

</html>