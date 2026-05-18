<?php
session_start();

$conn = new mysqli('localhost', 'root', '', 'expense_tracker');
if ($conn->connect_error) die("DB Error: " . $conn->connect_error);

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}
?>