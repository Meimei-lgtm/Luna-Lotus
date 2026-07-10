<?php
session_start();
include "db.php";

$email = trim($_POST['email']);
$password = $_POST['password'];

$sql = "SELECT * FROM users WHERE email = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows !== 1) {
    $_SESSION['login_error'] = true;
    $_SESSION['login_message'] = "邮箱未找到。 Email not found.";
    header("Location: index.php?login=1");
    exit();
}

$user = $result->fetch_assoc();

// Check lock
if ($user['failed_attempts'] >= 3) {
    $lock_sql = "SELECT TIMESTAMPDIFF(SECOND, last_failed_login, NOW()) AS diff FROM users WHERE id = ?";
    $lock_stmt = $conn->prepare($lock_sql);
    $lock_stmt->bind_param("i", $user['id']);
    $lock_stmt->execute();
    $lock_result = $lock_stmt->get_result()->fetch_assoc();
    $seconds_passed = (int)($lock_result['diff'] ?? 0);

    if ($seconds_passed < 180) {
        $_SESSION['login_error'] = true;
        $_SESSION['login_message'] = "账户已锁定，请等待 " . (180 - $seconds_passed) . " 秒。";
        header("Location: index.php?login=1");
        exit();
    } else {
        $reset = "UPDATE users SET failed_attempts = 0, last_failed_login = NULL WHERE id = ?";
        $rstmt = $conn->prepare($reset);
        $rstmt->bind_param("i", $user['id']);
        $rstmt->execute();
        $user['failed_attempts'] = 0;
    }
}

if (password_verify($password, $user['password'])) {
    $reset = "UPDATE users SET failed_attempts = 0, last_failed_login = NULL WHERE id = ?";
    $rstmt = $conn->prepare($reset);
    $rstmt->bind_param("i", $user['id']);
    $rstmt->execute();

    $_SESSION['user'] = $user['first_name'];
    $_SESSION['role'] = $user['role'];
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['show_cookie_banner'] = true;
    setcookie("cookie_consent", "", time() - 3600, "/");

    header("Location: index.php");
    exit();
}

$new_attempts = $user['failed_attempts'] + 1;
$update = "UPDATE users SET failed_attempts = ?, last_failed_login = NOW() WHERE id = ?";
$ustmt = $conn->prepare($update);
$ustmt->bind_param("ii", $new_attempts, $user['id']);
$ustmt->execute();

$_SESSION['login_error'] = true;
$_SESSION['login_message'] = $new_attempts >= 3 ? "账户已锁定，请等待3分钟。 Account locked." : "邮箱或密码错误。 Invalid email or password.";
header("Location: index.php?login=1");
exit();
