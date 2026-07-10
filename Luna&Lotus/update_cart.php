<?php
session_start();
include "db.php";

$cart_id = isset($_POST['cart_id']) ? (int)$_POST['cart_id'] : 0;
$quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;

if ($cart_id <= 0 || $quantity < 1) {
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

// Update quantity
$update_sql = "UPDATE cart SET quantity = ? WHERE id = ?";
$update_stmt = $conn->prepare($update_sql);
$update_stmt->bind_param("ii", $quantity, $cart_id);
$update_stmt->execute();

header("Location: cart.php?updated=1");
exit();
