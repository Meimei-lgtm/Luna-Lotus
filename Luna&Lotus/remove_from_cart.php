<?php
session_start();
include "db.php";

$cart_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($cart_id <= 0) {
    header("Location: cart.php");
    exit();
}

// Verify ownership
$user_id = $_SESSION['user_id'] ?? null;
$session_id = $_SESSION['session_id'] ?? session_id();

if ($user_id) {
    $verify_sql = "SELECT id FROM cart WHERE id = ? AND user_id = ?";
    $verify_stmt = $conn->prepare($verify_sql);
    $verify_stmt->bind_param("ii", $cart_id, $user_id);
} else {
    $verify_sql = "SELECT id FROM cart WHERE id = ? AND session_id = ?";
    $verify_stmt = $conn->prepare($verify_sql);
    $verify_stmt->bind_param("is", $cart_id, $session_id);
}
$verify_stmt->execute();
if ($verify_stmt->get_result()->num_rows === 0) {
    header("Location: cart.php");
    exit();
}

// Delete
$delete_sql = "DELETE FROM cart WHERE id = ?";
$delete_stmt = $conn->prepare($delete_sql);
$delete_stmt->bind_param("i", $cart_id);
$delete_stmt->execute();

header("Location: cart.php?removed=1");
exit();
