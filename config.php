<?php
session_start();

// Connect to database
$conn = new mysqli("localhost", "root", "", "research_journal");

// Check login
function checkLogin() {
    if (!isset($_SESSION['user_id'])) {
        header('Location: index.php');
        exit();
    }
}
?>