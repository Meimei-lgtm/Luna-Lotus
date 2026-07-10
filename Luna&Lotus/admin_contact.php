<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    die("Access denied.");
}
$current_page = 'admin';
include "db.php";

// Mark as read
if (isset($_GET['mark_read'])) {
    $id = (int)$_GET['mark_read'];
    $stmt = $conn->prepare("UPDATE contact_messages SET is_read = 1 WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    header("Location: admin_contact.php");
    exit();
}

// Delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM contact_messages WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    header("Location: admin_contact.php");
    exit();
}

$messages = $conn->query("SELECT * FROM contact_messages ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="zh-CN">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Luna & Lotus · 管理消息</title>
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

        .admin-card {
            background: #242424;
            border: 1px solid #333;
            border-radius: 16px;
            padding: 25px;
            margin: 25px 0;
        }

        .message-item {
            border-bottom: 1px solid #333;
            padding: 15px 0;
        }

        .message-item:last-child {
            border-bottom: none;
        }

        .message-item.unread {
            border-left: 3px solid #888;
            padding-left: 15px;
        }

        .message-item .meta {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 6px;
        }

        .message-item .meta .name {
            font-weight: 300;
            color: #e0e0e0;
        }

        .message-item .meta .email {
            color: #888;
            font-size: 14px;
        }

        .message-item .meta .date {
            color: #666;
            font-size: 13px;
        }

        .message-item .subject {
            font-size: 16px;
            color: #d0d0d0;
            margin-bottom: 4px;
        }

        .message-item .body {
            color: #999;
            font-size: 14px;
            line-height: 1.6;
            max-height: 80px;
            overflow: hidden;
        }

        .message-item .body.expanded {
            max-height: none;
        }

        .message-item .actions {
            display: flex;
            gap: 10px;
            margin-top: 10px;
        }

        .btn {
            padding: 5px 14px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 12px;
            color: #fff;
        }

        .btn-read {
            background: #2a5a3a;
        }

        .btn-read:hover {
            background: #3a7a4a;
        }

        .btn-delete {
            background: #5a2a2a;
        }

        .btn-delete:hover {
            background: #7a3a3a;
        }

        .btn-reply {
            background: #444;
        }

        .btn-reply:hover {
            background: #555;
        }

        .empty-state {
            text-align: center;
            padding: 30px;
            color: #666;
        }

        .status-badge {
            padding: 2px 10px;
            border-radius: 20px;
            font-size: 11px;
        }

        .status-read {
            background: #2a5a3a;
            color: #90d0b0;
        }

        .status-unread {
            background: #5a4a2a;
            color: #d0b060;
        }
    </style>
</head>

<body>

    <?php include 'includes/nav.php'; ?>

    <div class="page-hero">
        <h1>管理消息 · Contact Messages</h1>
        <p>查看和管理所有联系消息</p>
    </div>

    <div class="container">
        <div class="admin-card">
            <?php if ($messages && $messages->num_rows > 0): ?>
                <?php while ($msg = $messages->fetch_assoc()): ?>
                    <div class="message-item <?php echo $msg['is_read'] ? 'read' : 'unread'; ?>">
                        <div class="meta">
                            <span>
                                <span class="name"><?php echo htmlspecialchars($msg['name']); ?></span>
                                <span class="email"><?php echo htmlspecialchars($msg['email']); ?></span>
                                <span class="status-badge <?php echo $msg['is_read'] ? 'status-read' : 'status-unread'; ?>">
                                    <?php echo $msg['is_read'] ? '已读' : '未读'; ?>
                                </span>
                            </span>
                            <span class="date"><?php echo date('Y-m-d H:i', strtotime($msg['created_at'])); ?></span>
                        </div>
                        <div class="subject"><?php echo htmlspecialchars($msg['subject']); ?></div>
                        <div class="body" id="body-<?php echo $msg['id']; ?>">
                            <?php echo nl2br(htmlspecialchars($msg['message'])); ?>
                        </div>
                        <div class="actions">
                            <?php if (!$msg['is_read']): ?>
                                <a href="?mark_read=<?php echo $msg['id']; ?>" class="btn btn-read">标记已读</a>
                            <?php endif; ?>
                            <a href="mailto:<?php echo htmlspecialchars($msg['email']); ?>?subject=Re: <?php echo urlencode($msg['subject']); ?>" class="btn btn-reply">回复</a>
                            <a href="?delete=<?php echo $msg['id']; ?>" class="btn btn-delete" onclick="return confirm('删除此消息？')">删除</a>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="empty-state">暂无消息 · No messages</div>
            <?php endif; ?>
        </div>
    </div>

    <?php include 'includes/footer.php'; ?>
</body>

</html>