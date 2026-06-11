<?php
session_start();
include('connect.php');

if (!isset($_SESSION['user_id'])) {
    echo "You must be logged in.";
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['cart_id'])) {
    $cartId = $_POST['cart_id'];

    $query = "DELETE FROM cart WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $cartId);

    if ($stmt->execute()) {
        echo "Item removed!";
    } else {
        echo "Error removing item: " . $stmt->error;
    }

    $stmt->close();
} else {
    echo "Invalid request!";
}

$conn->close();
?>