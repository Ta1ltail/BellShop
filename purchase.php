<?php
session_start();
include('connect.php');

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$userId = $_SESSION['user_id'];

$query = "SELECT product_name, product_price, product_image FROM cart WHERE user_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $insertOrder = "INSERT INTO orders (user_id, product_name, product_price, product_image) VALUES (?, ?, ?, ?)";
        $orderStmt = $conn->prepare($insertOrder);
        $orderStmt->bind_param("isds", $userId, $row['product_name'], $row['product_price'], $row['product_image']);
        $orderStmt->execute();
    }

    $deleteCart = "DELETE FROM cart WHERE user_id = ?";
    $deleteStmt = $conn->prepare($deleteCart);
    $deleteStmt->bind_param("i", $userId);
    $deleteStmt->execute();

    echo "<script>alert('Purchase successful!'); window.location.href = 'profile.php';</script>";
} else {
    echo "<script>alert('Your cart is empty.'); window.location.href = 'shop.php';</script>";
}
?>
