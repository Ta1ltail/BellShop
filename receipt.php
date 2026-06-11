<?php
session_start();
include('connect.php');

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$userId = $_SESSION['user_id'];

$query = "SELECT product_name, product_price, product_image, purchase_time FROM orders WHERE user_id = ? ORDER BY purchase_time DESC LIMIT 5";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Receipt</title>
    <style>
        body {
            text-align: center;
            font-family: Arial, sans-serif;
        }
        .receipt-container {
            background: #fff;
            padding: 20px;
            border-radius: 10px;
            display: inline-block;
            margin-top: 50px;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.2);
        }
        .receipt-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin: 10px 0;
        }
        .receipt-item img {
            width: 50px;
            height: 50px;
            border-radius: 5px;
            margin-right: 10px;
        }
    </style>
</head>
<body>

    <div class="receipt-container">
        <h2>Receipt</h2>
        <p>Thank you for your purchase!</p>

        <?php
        $total = 0;
        while ($row = $result->fetch_assoc()) {
            $total += $row['product_price'];
            echo "<div class='receipt-item'>";
            echo "<img src='" . $row['product_image'] . "' alt='" . $row['product_name'] . "' />";
            echo "<div><strong>" . $row['product_name'] . "</strong><br>PHP " . number_format($row['product_price'], 2) . "</div>";
            echo "</div>";
        }
        ?>
        <h3>Total: PHP <?php echo number_format($total, 2); ?></h3>
        <a href="profile.php"><button>View Orders</button></a>
    </div>

</body>
</html>
