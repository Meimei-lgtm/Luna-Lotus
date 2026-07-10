<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: index.php");
    exit();
}
$current_page = 'profile';
include "db.php";

$user_id = $_SESSION['user_id'];
$role = $_SESSION['role'];

$user_sql = "SELECT * FROM users WHERE id = ?";
$user_stmt = $conn->prepare($user_sql);
$user_stmt->bind_param("i", $user_id);
$user_stmt->execute();
$user_data = $user_stmt->get_result()->fetch_assoc();

// Update profile
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_profile'])) {
    $first_name = trim($_POST['first_name']);
    $last_name = trim($_POST['last_name']);
    $email = trim($_POST['email']);
    $bio = trim($_POST['bio']);
    $profile_pic = $user_data['profile_pic'];

    if (!empty($_FILES['profile_pic']['name'])) {
        $filename = time() . "_" . basename($_FILES["profile_pic"]["name"]);
        if (move_uploaded_file($_FILES["profile_pic"]["tmp_name"], "img/" . $filename)) {
            $profile_pic = $filename;
        }
    }

    $update_sql = "UPDATE users SET first_name=?, last_name=?, email=?, bio=?, profile_pic=? WHERE id=?";
    $update_stmt = $conn->prepare($update_sql);
    $update_stmt->bind_param("sssssi", $first_name, $last_name, $email, $bio, $profile_pic, $user_id);
    if ($update_stmt->execute()) {
        $_SESSION['user'] = $first_name;
        $success_message = "✅ 资料已更新！ Profile updated!";
        $user_stmt->execute();
        $user_data = $user_stmt->get_result()->fetch_assoc();
    } else {
        $error_message = "❌ 更新失败。 Update failed.";
    }
}

// Get user's recipes
$user_recipes = [];
if ($role === 'member') {
    $recipe_sql = "SELECT * FROM recipes WHERE user_id = ? ORDER BY created_at DESC";
    $recipe_stmt = $conn->prepare($recipe_sql);
    $recipe_stmt->bind_param("i", $user_id);
    $recipe_stmt->execute();
    $user_recipes = $recipe_stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}

// Get user's reservations
$user_reservations = [];
if ($role === 'member') {
    $res_sql = "SELECT * FROM reservations WHERE user_id = ? OR email = ? ORDER BY reservation_date DESC";
    $res_stmt = $conn->prepare($res_sql);
    $res_stmt->bind_param("is", $user_id, $user_data['email']);
    $res_stmt->execute();
    $user_reservations = $res_stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="zh-CN">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Luna & Lotus · 个人资料 · Profile</title>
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
            max-width: 1000px;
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
            font-size: 32px;
            font-weight: 200;
            letter-spacing: 4px;
            color: #ececec;
        }

        .profile-card {
            background: #242424;
            border: 1px solid #333;
            border-radius: 16px;
            padding: 30px;
            margin: 25px 0;
        }

        .profile-header {
            display: flex;
            align-items: center;
            gap: 25px;
            margin-bottom: 25px;
            flex-wrap: wrap;
        }

        .avatar {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: #333;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 40px;
            color: #888;
            overflow: hidden;
            border: 2px solid #555;
            flex-shrink: 0;
        }

        .avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .profile-info h2 {
            font-weight: 300;
            color: #e0e0e0;
        }

        .profile-info .role {
            color: #888;
            font-size: 14px;
        }

        .profile-info .bio {
            color: #999;
            margin-top: 5px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            color: #aaa;
            font-size: 13px;
            margin-bottom: 4px;
        }

        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 10px 14px;
            border: 1px solid #444;
            border-radius: 10px;
            background: #1a1a1a;
            color: #d0d0d0;
            font-size: 15px;
        }

        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #888;
        }

        .form-group textarea {
            resize: vertical;
            min-height: 80px;
        }

        .btn {
            padding: 10px 25px;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            transition: 0.3s;
            color: #fff;
        }

        .btn-primary {
            background: #666;
        }

        .btn-primary:hover {
            background: #888;
        }

        .tabs {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }

        .tab-btn {
            padding: 8px 20px;
            border: 1px solid #444;
            border-radius: 30px;
            background: transparent;
            color: #aaa;
            cursor: pointer;
            transition: 0.3s;
        }

        .tab-btn:hover {
            border-color: #888;
            color: #fff;
        }

        .tab-btn.active {
            background: #444;
            color: #fff;
            border-color: #666;
        }

        .tab-content {
            display: none;
        }

        .tab-content.active {
            display: block;
        }

        .recipe-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
        }

        .recipe-item {
            background: #1a1a1a;
            border: 1px solid #333;
            border-radius: 12px;
            padding: 15px;
            text-align: center;
        }

        .recipe-item img {
            width: 100%;
            height: 120px;
            object-fit: cover;
            border-radius: 8px;
            background: #2a2a2a;
        }

        .recipe-item .title {
            margin-top: 8px;
            color: #d0d0d0;
            font-size: 14px;
        }

        .recipe-item .status {
            font-size: 11px;
            padding: 2px 10px;
            border-radius: 20px;
            display: inline-block;
            margin-top: 4px;
        }

        .status-pending {
            background: #5a4a2a;
            color: #d0b060;
        }

        .status-approved {
            background: #2a5a3a;
            color: #90d0b0;
        }

        .status-rejected {
            background: #5a2a2a;
            color: #d0a0a0;
        }

        .reservation-item {
            background: #1a1a1a;
            border: 1px solid #333;
            border-radius: 12px;
            padding: 15px;
            margin-bottom: 10px;
        }

        .reservation-item .date {
            color: #888;
            font-size: 13px;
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

        @media (max-width: 768px) {
            .profile-header {
                flex-direction: column;
                text-align: center;
            }
        }
    </style>
</head>

<body>

    <?php include 'includes/nav.php'; ?>

    <div class="page-hero">
        <h1>个人资料 · Profile</h1>
        <p><?php echo htmlspecialchars($user_data['first_name'] . ' ' . $user_data['last_name']); ?></p>
    </div>

    <div class="container">
        <div class="profile-card">
            <div class="profile-header">
                <div class="avatar">
                    <?php if (!empty($user_data['profile_pic'])): ?>
                        <img src="img/<?php echo htmlspecialchars($user_data['profile_pic']); ?>">
                    <?php else: ?>
                        <?php echo strtoupper(substr($user_data['first_name'], 0, 1)); ?>
                    <?php endif; ?>
                </div>
                <div class="profile-info">
                    <h2><?php echo htmlspecialchars($user_data['first_name'] . ' ' . $user_data['last_name']); ?></h2>
                    <div class="role"><?php echo ucfirst($user_data['role']); ?> · 成员</div>
                    <div class="bio"><?php echo $user_data['bio'] ?? '分享你的美食故事 · Share your food story'; ?></div>
                </div>
            </div>

            <div class="tabs">
                <button class="tab-btn active" data-tab="edit">编辑 · Edit</button>
            </div>

            <!-- Edit Tab -->
            <div id="tab-edit" class="tab-content active">
                <?php if (isset($success_message)): ?>
                    <div class="message message-success"><?php echo $success_message; ?></div>
                <?php endif; ?>
                <?php if (isset($error_message)): ?>
                    <div class="message message-error"><?php echo $error_message; ?></div>
                <?php endif; ?>
                <form method="POST" enctype="multipart/form-data">
                    <div style="display:grid; grid-template-columns:1fr 1fr; gap:15px;">
                        <div class="form-group">
                            <label>名字 · First Name</label>
                            <input type="text" name="first_name" value="<?php echo htmlspecialchars($user_data['first_name']); ?>" required>
                        </div>
                        <div class="form-group">
                            <label>姓氏 · Last Name</label>
                            <input type="text" name="last_name" value="<?php echo htmlspecialchars($user_data['last_name']); ?>" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>邮箱 · Email</label>
                        <input type="email" name="email" value="<?php echo htmlspecialchars($user_data['email']); ?>" required>
                    </div>
                    <div class="form-group">
                        <label>简介 · Bio</label>
                        <textarea name="bio"><?php echo htmlspecialchars($user_data['bio'] ?? ''); ?></textarea>
                    </div>
                    <div class="form-group">
                        <label>头像 · Profile Picture</label>
                        <input type="file" name="profile_pic" accept="image/*">
                    </div>
                    <button type="submit" name="update_profile" class="btn btn-primary">更新资料 · Update</button>
                </form>
            </div>

            <!-- Recipes Tab -->
            <div id="tab-recipes" class="tab-content">
                <?php if (empty($user_recipes)): ?>
                    <div class="empty-state">你还没有发布食谱 · No recipes yet. <a href="add_recipe.php" style="color:#888;">发布一个 →</a></div>
                <?php else: ?>
                    <div class="recipe-grid">
                        <?php foreach ($user_recipes as $recipe): ?>
                            <div class="recipe-item">
                                <?php if (!empty($recipe['image'])): ?>
                                    <img src="img/<?php echo htmlspecialchars($recipe['image']); ?>" alt="<?php echo htmlspecialchars($recipe['title']); ?>">
                                <?php else: ?>
                                    <img src="img/default-recipe.jpg" alt="Recipe">
                                <?php endif; ?>
                                <div class="title"><?php echo htmlspecialchars($recipe['title']); ?></div>
                                <span class="status status-<?php echo $recipe['approval_status']; ?>">
                                    <?php
                                    $status_map = ['pending' => '审核中', 'approved' => '已批准', 'rejected' => '已拒绝'];
                                    echo $status_map[$recipe['approval_status']] ?? $recipe['approval_status'];
                                    ?>
                                </span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Reservations Tab -->
            <div id="tab-reservations" class="tab-content">
                <?php if (empty($user_reservations)): ?>
                    <div class="empty-state">暂无预订 · No reservations. <a href="reservations.php" style="color:#888;">立即预订 →</a></div>
                <?php else: ?>
                    <?php foreach ($user_reservations as $res): ?>
                        <div class="reservation-item">
                            <strong><?php echo date('Y-m-d', strtotime($res['reservation_date'])); ?></strong>
                            <span style="color:#888;"> at </span>
                            <strong><?php echo htmlspecialchars($res['reservation_time']); ?></strong>
                            <span style="color:#888;"> · <?php echo $res['guests']; ?> 人</span>
                            <span class="status-badge" style="float:right;">
                                <?php
                                $status_map = ['pending' => '待确认', 'confirmed' => '已确认', 'cancelled' => '已取消'];
                                echo $status_map[$res['status']] ?? $res['status'];
                                ?>
                            </span>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script>
        document.querySelectorAll('.tab-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
                document.querySelectorAll('.tab-content').forEach(t => t.classList.remove('active'));
                this.classList.add('active');
                document.getElementById('tab-' + this.dataset.tab).classList.add('active');
            });
        });
    </script>

    <?php include 'includes/footer.php'; ?>
</body>

</html>