<?php
session_start(); 
include('connect.php');

if (!isset($_SESSION['user_id'])) {
    echo "Please login to add items to your cart.";
    exit;
} else {
    echo "User ID: " . $_SESSION['user_id'];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $userId = $_SESSION['user_id'];
    $productName = $_POST['product_name'];
    $productPrice = $_POST['product_price'];
    $productImage = $_POST['product_image'];

    $stmt = $conn->prepare("INSERT INTO cart (user_id, product_name, product_price, product_image) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("isss", $userId, $productName, $productPrice, $productImage);

    if ($stmt->execute()) {
        echo "Item added to cart!";
    } else {
        echo "Error adding item to cart: " . $stmt->error;
    }

    $stmt->close();
}

$conn->close();
?>