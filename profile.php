<?php 
session_start();
include 'connect.php';

if (!isset($_SESSION['email'])) {
    header("Location: index.php");
    exit();
}

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$userId = $_SESSION['user_id']; 

$userQuery = "SELECT Id, firstName, lastName, email FROM users WHERE Id = ?";
$userStmt = $conn->prepare($userQuery);
$userStmt->bind_param("i", $userId);
$userStmt->execute();
$userResult = $userStmt->get_result();

if ($userResult->num_rows > 0) {
    $user = $userResult->fetch_assoc();
} else {
    echo "User not found!";
    exit();
}

$orderQuery = "SELECT product_name, product_price, product_image, purchase_time FROM orders WHERE user_id = ? ORDER BY purchase_time DESC";
$orderStmt = $conn->prepare($orderQuery);
$orderStmt->bind_param("i", $userId);
$orderStmt->execute();
$orderResult = $orderStmt->get_result();

if (isset($_POST['logout'])) {
    session_destroy();
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Profile</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: "Poppins", sans-serif;
        }
        body {
            background-image: url("Pngtree—children's clothing store shopping mall_1485289.jpg");
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            color: white;
            display: flex;
            flex-direction: column;
            align-items: center;
            height: 100vh;
        }
        .navbar {
            display: flex;
            justify-content: center;
            align-items: center;
            background: #333;
            padding: 15px 50px;
            color: white;
            position: fixed;
            width: 100%;
            top: 0;
            left: 50%;
            transform: translateX(-50%);
            z-index: 1000;
            height: 70px;  
        }

        .navbar .logo {
            font-size: 20px;
            font-weight: bold;
            display: flex;
            align-items: center;
        }
        .navbar .icons {
            position: absolute;
            right: 50px; 
            display: flex;
        }
        .navbar .icons img {
            width: 30px;
            height: 30px;
            margin-right: 20px;
            cursor: pointer;
        }
        .navbar .logo a {
            text-decoration: none;
            display: flex;
            align-items: center;
            color: white;
            font-size: 30px; 
            font-weight: bold;
            font-family: 'Poppins', sans-serif; 
            transition: color 0.3s ease, transform 0.3s ease;
        }

        .navbar .logo a:hover {
            color: #ffcc00;
            transform: scale(1.05); 
        }

        .navbar .logo .logo-icon {
            width: 200px; 
            height: 200px; 
            object-fit: contain;
            margin-right: 10px;
        }
        .profile-container {
            background: #1E1E1E;
            padding: 30px;
            border-radius: 12px;
            text-align: center;
            max-width: 400px;
            width: 100%;
            margin-top: 120px;
        }
        .profile-img {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            border: 3px solid #ffcc00;
            margin-bottom: 15px;
            object-fit: cover;
        }
        h2 {
            font-size: 24px;
            margin-bottom: 5px;
        }
        p {
            font-size: 14px;
            color: #aaa;
        }
        button {
            background: #ffcc00;
            color: #000;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
            transition: 0.3s;
        }
        button:hover {
            background: #e6b800;
        }
        .order-history {
            background: rgba(0, 0, 0, 0.86);
            padding: 20px;
            border-radius: 10px;
            margin-top: 50px;
            margin-bottom: 75px; 
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.2);
            width: 100%;
            max-width: 600px;
        }
        .order-item {
            display: grid;
            grid-template-columns: auto 1fr auto;
            align-items: center;
            gap: 10px;
            padding: 10px 0;
            border-bottom: 1px solid #444;
        }
        .order-item img {
            width: 50px;
            height: 50px;
            border-radius: 5px;
            margin-right: 50px; 
            object-fit: cover;
        }
        .order-item .details {
            flex: 1;
            text-align: center;
        }

        .order-item .details strong {
            font-size: 16px;
            display: block;
            margin-bottom: 5px;
        }
        .order-item div {
            display: flex;
            flex-direction: column;
        }

        .order-item div small {
            color: #aaa; /* Lighter color for date to distinguish it */
            font-size: 12px;
        }      
        
        .order-item .price {
            font-size: 14px;
            font-weight: bold;
            color: #fff;
            text-align: right;
        }
        .footer {
            bottom: 0;
            width: 100%;
            text-align: center;
            background: #222;
            color: white;
            padding: 10px;
            margin-top: 10px;
        }
    </style>  
</head>
<body>
    <div class="navbar">
        <div class="logo">
            <a href="homepage.php">
                <img src="Bells-removebg-preview.png" alt="Logo" class="logo-icon">
            </a>
        </div>
        <div class="icons">
            <a href="profile.php"><img src="profile.png" alt="Profile"></a>
            <a href="homepage.php"><img src="heart.png" alt="Wishlist"></a>
            <a href="shop.php"><img src="shopping-cart.png" alt="Cart"></a>
        </div>
    </div>    
    <div class="profile-container">
        <img src="<?php echo !empty($user['profile_img']) ? $user['profile_img'] : 'profile.png'; ?>" alt="User" class="profile-img">
        <h2><?php echo htmlspecialchars($user['firstName'] . " " . $user['lastName']); ?></h2>
        <p>@<?php echo htmlspecialchars($user['email']); ?></p>
        <form method="post">
            <button type="submit" name="logout">Logout</button>
        </form>
    </div>
    
    <div class="order-history">
        <h2>Order History</h2>
        <?php
        if ($orderResult->num_rows > 0) {
            while ($row = $orderResult->fetch_assoc()) {
                echo "<div class='order-item'>";
                echo "<img src='" . $row['product_image'] . "' alt='" . $row['product_name'] . "' />";
                echo "<div><strong>" . $row['product_name'] . "</strong><br>PHP " . number_format($row['product_price'], 2) . "<br><small>" . $row['purchase_time'] . "</small></div>";
                echo "</div>";
            }
        } else {
            echo "<p>No orders yet.</p>";
        }
        ?>
    </div>

    <div class="footer">Contact Me</div>
</body>
</html>