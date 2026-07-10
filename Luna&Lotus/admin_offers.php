<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit();
}
$current_page = 'admin';
include "db.php";

// Add offer
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_offer'])) {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $discount = trim($_POST['discount']);
    $valid_from = $_POST['valid_from'] ?? null;
    $valid_to = $_POST['valid_to'] ?? null;
    $is_active = isset($_POST['is_active']) ? 1 : 0;

    $imageName = '';
    if (!empty($_FILES['image']['name'])) {
        $imageName = time() . '_' . basename($_FILES['image']['name']);
        move_uploaded_file($_FILES['image']['tmp_name'], 'img/' . $imageName);
    }

    $sql = "INSERT INTO offers (title, description, discount, valid_from, valid_to, image, is_active) 
            VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssssi", $title, $description, $discount, $valid_from, $valid_to, $imageName, $is_active);
    $stmt->execute();
    header("Location: admin_offers.php?success=1");
    exit();
}

// Delete offer
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM offers WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    header("Location: admin_offers.php");
    exit();
}

// Toggle active status
if (isset($_GET['toggle'])) {
    $id = (int)$_GET['toggle'];
    $stmt = $conn->prepare("UPDATE offers SET is_active = NOT is_active WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    header("Location: admin_offers.php");
    exit();
}

$offers = $conn->query("SELECT * FROM offers ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="zh-CN">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Luna & Lotus · 管理优惠 · Admin Offers</title>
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

        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 10px 14px;
            border: 1px solid #444;
            border-radius: 10px;
            background: #1a1a1a;
            color: #d0d0d0;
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

        .btn-danger {
            background: #5a2a2a;
        }

        .btn-danger:hover {
            background: #7a3a3a;
        }

        .btn-success {
            background: #2a5a3a;
        }

        .btn-success:hover {
            background: #3a7a4a;
        }

        .offer-table {
            width: 100%;
            border-collapse: collapse;
        }

        .offer-table th,
        .offer-table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #333;
        }

        .offer-table th {
            color: #888;
            font-weight: 300;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .status-badge {
            padding: 3px 12px;
            border-radius: 20px;
            font-size: 12px;
        }

        .status-active {
            background: #2a5a3a;
            color: #90d0b0;
        }

        .status-inactive {
            background: #5a2a2a;
            color: #d0a0a0;
        }

        .actions {
            display: flex;
            gap: 8px;
        }

        .actions .btn {
            padding: 5px 14px;
            font-size: 12px;
        }

        @media (max-width: 768px) {
            .form-grid {
                grid-template-columns: 1fr;
            }

            .offer-table {
                font-size: 13px;
            }

            .offer-table th,
            .offer-table td {
                padding: 8px;
            }
        }
    </style>
</head>

<body>

    <?php include 'includes/nav.php'; ?>

    <div class="page-hero">
        <h1>管理优惠 · Manage Offers</h1>
        <p>添加、编辑或删除餐厅优惠活动</p>
    </div>

    <div class="container">
        <!-- Add Offer Form -->
        <div class="admin-card">
            <h2>添加新优惠 · Add New Offer</h2>
            <form method="POST" enctype="multipart/form-data">
                <div class="form-grid">
                    <div class="form-group">
                        <input type="text" name="title" placeholder="标题 · Title" required>
                    </div>
                    <div class="form-group">
                        <input type="text" name="discount" placeholder="折扣 · Discount (e.g., 20% OFF)" required>
                    </div>
                </div>
                <div class="form-group">
                    <textarea name="description" placeholder="描述 · Description" required></textarea>
                </div>
                <div class="form-grid">
                    <div class="form-group">
                        <input type="date" name="valid_from" placeholder="开始日期 · Valid From">
                    </div>
                    <div class="form-group">
                        <input type="date" name="valid_to" placeholder="结束日期 · Valid To">
                    </div>
                </div>
                <div class="form-group">
                    <input type="file" name="image" accept="image/*">
                </div>
                <div class="form-group" style="display:flex; gap:10px; align-items:center;">
                    <label style="color:#aaa; font-size:14px;">
                        <input type="checkbox" name="is_active" checked> 激活 · Active
                    </label>
                </div>
                <button type="submit" name="add_offer" class="btn btn-primary">添加优惠 · Add Offer</button>
            </form>
        </div>

        <!-- Offers List -->
        <div class="admin-card">
            <h2>现有优惠 · Current Offers</h2>
            <?php if ($offers && $offers->num_rows > 0): ?>
                <table class="offer-table">
                    <thead>
                        <tr>
                            <th>标题 · Title</th>
                            <th>折扣 · Discount</th>
                            <th>状态 · Status</th>
                            <th>有效期 · Valid</th>
                            <th>操作 · Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($offer = $offers->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($offer['title']); ?></td>
                                <td><?php echo htmlspecialchars($offer['discount']); ?></td>
                                <td>
                                    <span class="status-badge <?php echo $offer['is_active'] ? 'status-active' : 'status-inactive'; ?>">
                                        <?php echo $offer['is_active'] ? '活跃 · Active' : '已停用 · Inactive'; ?>
                                    </span>
                                </td>
                                <td style="font-size:13px; color:#888;">
                                    <?php
                                    $from = $offer['valid_from'] ? date('Y-m-d', strtotime($offer['valid_from'])) : '—';
                                    $to = $offer['valid_to'] ? date('Y-m-d', strtotime($offer['valid_to'])) : '—';
                                    echo $from . ' → ' . $to;
                                    ?>
                                </td>
                                <td>
                                    <div class="actions">
                                        <a href="?toggle=<?php echo $offer['id']; ?>" class="btn <?php echo $offer['is_active'] ? 'btn-danger' : 'btn-success'; ?>">
                                            <?php echo $offer['is_active'] ? '停用' : '激活'; ?>
                                        </a>
                                        <a href="?delete=<?php echo $offer['id']; ?>" class="btn btn-danger" onclick="return confirm('删除此优惠？Delete this offer?')">删除</a>
                                    </div>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p style="color:#666; text-align:center; padding:20px;">暂无优惠 · No offers yet.</p>
            <?php endif; ?>
        </div>
    </div>

    <?php include 'includes/footer.php'; ?>
</body>

</html>