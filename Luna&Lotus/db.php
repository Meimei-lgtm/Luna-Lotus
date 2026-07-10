<?php

$conn = new mysqli("localhost", "root", "", "luna_lotus_db");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");

