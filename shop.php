<?php
session_start();
include('connect.php');

if (!isset($_SESSION['user_id'])) {
    echo "<p>Please log in to view your cart.</p>";
    exit();
}

$userId = $_SESSION['user_id'];

$query = "SELECT id, product_name, product_price, product_image FROM cart WHERE user_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();


if ($result->num_rows > 0) {
    echo "<div class='cart-items'>";
    while ($row = $result->fetch_assoc()) {
        echo "<div class='cart-item'>";
        echo "<img src='" . $row['product_image'] . "' alt='" . $row['product_name'] . "' />";
        echo "<div class='cart-item-details'>";
        echo "<h4>" . $row['product_name'] . "</h4>";
        echo "<p>PHP " . number_format($row['product_price'], 2) . "</p>";
        echo "</div>";
        echo "<button class='remove-btn' onclick='removeFromCart(" . $row['id'] . ")'>Remove</button>";
        echo "</div>";
    }
    echo "</div>";

    echo "<button class='purchase-btn' onclick='purchaseAll()'>Purchase All</button>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bells Clothing Shop</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: "Poppins", sans-serif;
        }
        body {
            background-image: url("Pngtree—clothing men's clothing store shopping_1485281.jpg");
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-color: #f9f9f9;
            padding-top: 150px; 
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

        .cart-items {
            background-color: rgba(0, 0, 0, 0.8);
            box-shadow: 0px 4px 8px rgba(41, 41, 41, 0.1);
            overflow-y: auto;
            max-height: 275px;
            width: 50%;
            display: flex;
            flex-direction: column;
            gap: 10px;
            align-items: center;
            justify-content: center;
            padding-top: 20px; 
            margin: 0 auto; 
        }

        .cart-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 10px;
            background-color: rgba(255, 255, 255, 0.73); 
            border-radius: 8px;
            box-shadow: 0px 2px 8px rgba(0, 0, 0, 0.1);
            margin-bottom: 10px;
            max-width: 600px;
            width: 100%;
            transition: background-color 0.3s ease;
        }

        .cart-item img {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 5px;
        }

        .cart-item-details {
            flex-grow: 1;
            margin-left: 15px;
        }

        .remove-btn {
            background-color: #ff4444;
            color: white;
            padding: 5px 10px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .remove-btn:hover {
            background-color: #cc0000;
        }

        .purchase-btn {
            background-color: #333;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            margin-top: 10px;
            width: 200px;
            margin-left: auto;
            margin-right: auto;
            display: block;
        }

        .purchase-btn:hover {
            background-color: #555;
        }
        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-top: 50px
        }
        .product {
            background-color:rgba(0, 0, 0, 0.78);
            padding: 15px;
            border-radius: 10px;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
            text-align: center;
        }
        .product img {
            width: 100%;
            max-width: 200px;
            border-radius: 10px;
        }
        .product h3 {
            color: white;
            margin: 10px 0;
            font-size: 18px;
        }
        .product p {
            color: gray;
            font-size: 14px;
        }
        .product button {
            background: #333;
            color: white;
            padding: 8px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: 0.3s;
        }
        .product button:hover {
            background: #555;
        }
        .footer {
        width: 100%;
        text-align: center;
        background: #222;
        color: white;
        padding: 10px;
        margin-top: 20px;
        }
        h2 {
            text-align: center;
            color:rgb(0, 47, 255);
            font-size: 30px;
            margin-top: 125px;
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


        <h2>People Also Bought</h2>
        <div class="product-grid">
            <div class="product">
                <img src="nexson tee special edition new.png" alt="Nexson Tee Special Edition">
                <h3>Nexson Tee Special Edition</h3>
                <p>PHP 2,200.00</p>
                <button onclick="addToCart('Nexson Tee Special Edition', 2200, 'nexson tee special edition.png')">Add to Cart</button>
            </div>
            <div class="product">
                <img src="Bellslone x jnot.png" alt="Bellslone x Jnot">
                <h3>Bellslone x Jnot</h3>
                <p>PHP 1,500.00</p>
                <button onclick="addToCart('Bellslone x Jnot', 1500, 'Bellslone x jnot.png')">Add to Cart</button>
            </div>
            <div class="product">
                <img src="Bellslone used marlboro.png" alt="Popular New Arrival">
                <h3>Popular New Arrival</h3>
                <p>PHP 990.00</p>
                <button onclick="addToCart('Popular New Arrival', 990, 'Bellslone used marlboro.png')">Add to Cart</button>
            </div>
            <div class="product">
                <img src="Bellslone x khent premium.png" alt="Khent Premium">
                <h3>Khent Premium</h3>
                <p>PHP 590.00</p>
                <button onclick="addToCart('Khent Premium', 590, 'Bellslone x khent premium.png')">Add to Cart</button>
            </div>
        </div>
    </div>

    <div class="footer">Contact Me</div>

    <script>
        function removeFromCart(cartId) {
            const xhttp = new XMLHttpRequest();
            xhttp.open("POST", "remove_from_cart.php", true);
            xhttp.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
            xhttp.send(`cart_id=${cartId}`);
            xhttp.onload = function () {
                if (xhttp.status == 200) {
                    alert("Item removed!");
                    location.reload();
                } else {
                    alert("Error removing item.");
                }
            };
        }

        function addToCart(productName, productPrice, productImage) {
            const userId = <?php echo isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 'null'; ?>;
            if (userId) {
                const postData = `product_name=${productName}&product_price=${productPrice}&product_image=${productImage}&user_id=${userId}`;
                const xhttp = new XMLHttpRequest();
                xhttp.open("POST", "add_to_cart.php", true);
                xhttp.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
                xhttp.send(postData);
                xhttp.onload = function () {
                    if (xhttp.status == 200) {
                        alert("Item added to cart!");
                        location.reload();
                    } else {
                        alert("Error adding item to cart.");
                    }
                };
            } else {
                alert("Please login to add items to your cart!");
            }
        }

        function purchaseAll() {
            if (confirm("Are you sure you want to purchase all items?")) {
                window.location.href = "purchase.php";
            }
        }
    </script>
</body>
</html>
