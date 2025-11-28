<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $product_id = $_POST['product_id'] ?? null;

    if ($product_id) {
        echo "Product met ID $product_id is besteld!";
    } else {
        echo "Geen product geselecteerd.";
    }
}
?>