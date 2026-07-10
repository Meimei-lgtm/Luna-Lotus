<?php
session_start();

if (isset($_POST['accept_cookies'])) {
    setcookie("cookie_consent", "accepted", time() + (86400 * 365), "/");
    header("Location: " . $_SERVER['HTTP_REFERER']);
    exit();
}

if (isset($_POST['decline_cookies'])) {
    setcookie("cookie_consent", "declined", time() + (86400 * 30), "/");
    header("Location: " . $_SERVER['HTTP_REFERER']);
    exit();
}
