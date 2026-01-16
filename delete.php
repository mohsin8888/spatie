<?php
require_once 'config/database.php';

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$id = $_GET['id'];

try {
    $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
    $stmt->execute([$id]);
    
    header("Location: index.php?success=User deleted successfully");
    exit();
} catch(PDOException $e) {
    header("Location: index.php?error=Error deleting user");
    exit();
}
?> 