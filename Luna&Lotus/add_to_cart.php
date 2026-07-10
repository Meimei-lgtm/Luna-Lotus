<?php
session_start();
include "db.php";

// Get session ID
if (!isset($_SESSION['session_id'])) {
    $_SESSION['session_id'] = session_id();
}
$session_id = $_SESSION['session_id'];
$user_id = $_SESSION['user_id'] ?? null;

// Get recipe ID
$recipe_id = isset($_POST['recipe_id']) ? (int)$_POST['recipe_id'] : (isset($_GET['id']) ? (int)$_GET['id'] : 0);
$quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;

if ($recipe_id <= 0) {
    header("Location: recipes.php?error=invalid_recipe");
    exit();
}

// Check if recipe exists and is approved
$check_sql = "SELECT id, title, image, price FROM recipes WHERE id = ? AND approval_status = 'approved'";
$check_stmt = $conn->prepare($check_sql);
$check_stmt->bind_param("i", $recipe_id);
$check_stmt->execute();
$recipe = $check_stmt->get_result()->fetch_assoc();

if (!$recipe) {
    header("Location: recipes.php?error=recipe_not_found");
    exit();
}

// Check if item already in cart
if ($user_id) {
    $sql = "SELECT id, quantity FROM cart WHERE user_id = ? AND recipe_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $user_id, $recipe_id);
} else {
    $sql = "SELECT id, quantity FROM cart WHERE session_id = ? AND recipe_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("si", $session_id, $recipe_id);
}
$stmt->execute();
$existing = $stmt->get_result()->fetch_assoc();

if ($existing) {
    $new_quantity = $existing['quantity'] + $quantity;
    $update_sql = "UPDATE cart SET quantity = ? WHERE id = ?";
    $update_stmt = $conn->prepare($update_sql);
    $update_stmt->bind_param("ii", $new_quantity, $existing['id']);
    $update_stmt->execute();
} else {
    if ($user_id) {
        $insert_sql = "INSERT INTO cart (user_id, session_id, recipe_id, quantity) VALUES (?, ?, ?, ?)";
        $insert_stmt = $conn->prepare($insert_sql);
        $insert_stmt->bind_param("isii", $user_id, $session_id, $recipe_id, $quantity);
    } else {
        $insert_sql = "INSERT INTO cart (user_id, session_id, recipe_id, quantity) VALUES (NULL, ?, ?, ?)";
        $insert_stmt = $conn->prepare($insert_sql);
        $insert_stmt->bind_param("sii", $session_id, $recipe_id, $quantity);
    }
    $insert_stmt->execute();
}

$redirect = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : "recipes.php";
header("Location: $redirect?added=1");
exit();
