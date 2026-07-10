<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit();
}
include "db.php";

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    header("Location: admin_recipes.php?error=invalid_id");
    exit();
}

$sql = "SELECT title, image FROM recipes WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$recipe = $stmt->get_result()->fetch_assoc();

if (!$recipe) {
    header("Location: admin_recipes.php?error=not_found");
    exit();
}

if (!empty($recipe['image']) && file_exists("img/" . $recipe['image'])) {
    unlink("img/" . $recipe['image']);
}

$sql = "DELETE FROM recipes WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    // 删除成功
    header("Location: admin_recipes.php?deleted=1");
    exit();
} else {
    // 删除失败
    header("Location: admin_recipes.php?error=delete_failed");
    exit();
}
