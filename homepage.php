<?php
session_start();
include("connect.php");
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
            background-image: url("image-from-rawpixel-id-3284475-jpeg.jpg");
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            height: 100vh;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            flex-direction: column;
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

        .section {
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: absolute;
            width: 100%;
            transition: opacity 0.6s ease-out, transform 1s ease-out;
            padding: 0 50px;
            opacity: 0;
        }

        .active {
            opacity: 1;
            transform: translateY(0);
        }

        .section-up {
            transform: translateY(-100vh);
        }

        .section-down {
            transform: translateY(100vh);
        }

        .product-container {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 150px;
            width: 80%;
            max-width: 1200px;
        }

        .product-container img {
            width: 450px;
            border-radius: 10px;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.2);
        }

        .product-details {
            flex: 1;
            max-width: 400px;
        }

        .product-details h2 {
            font-size: 32px;
            font-weight: 600;
            color: white;
            background-color: rgba(0, 0, 0, 0.5); 
            padding: 15px 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            text-transform: uppercase;
            letter-spacing: 1px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
            transition: all 0.3s ease-in-out;
        }

        .product-details p {
            font-size: 16px;
            color: white;
            background-color: rgba(0, 0, 0, 0.5);
            padding: 15px 20px;
            border-radius: 10px;
            margin-bottom: 30px;
            line-height: 1.5;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2); 
            transition: all 0.3s ease-in-out;
        }

        .product-details button {
            padding: 12px 25px;
            background-color: #333;
            color: white;
            font-size: 16px;
            font-weight: 600;
            border: none;
            border-radius: 50px;
            cursor: pointer;
            transition: all 0.3s ease-in-out;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
        }

        .product-details h2:hover, .product-details p:hover {
            background-color: rgba(0, 0, 0, 0.7); 
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.3);
        }
        .scroll-indicator {
            position: fixed;
            top: 50%;
            right: 20px;
            transform: translateY(-50%);
            display: flex;
            flex-direction: column;
            gap: 15px;
            z-index: 1000;
        }

        .product-details button:hover {
            background-color: #555;
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.3);
        }

        .product-details h2, .product-details p {
            text-shadow: 2px 2px 8px rgba(0, 0, 0, 0.5);
        }
        
        .scroll-dot {
            width: 12px;
            height: 12px;
            background-color: #ccc;
            border: 2px solid #333;
            border-radius: 50%;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .scroll-dot.active {
            background-color: #333;
        }

        .footer {
            position: fixed;
            bottom: 0;
            width: 100%;
            text-align: center;
            background: #222;
            color: white;
            padding: 10px;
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

    <div class="scroll-indicator" id="scrollIndicator">
    </div>

    <div id="section-1" class="section active">
        <div class="product-container">
            <img src="Bellslone certified loverboys.png" alt="T-shirt">
            <div class="product-details">
                <h2>Certified Loverboy T-Shirt</h2>
                <p>Get the iconic Certified Loverboy T-Shirt, crafted for ultimate comfort and style.</p>
                <button onclick="addToCart('Certified Loverboy T-Shirt', 1990, 'Bellslone certified loverboys.png')">Buy Now</button>
            </div>
        </div>
    </div>

    <div id="section-2" class="section">
        <div class="product-container">
            <img src="Bellslone dog.png" alt="T-shirt">
            <div class="product-details">
                <h2>Bellslone Dog T-Shirt</h2>
                <p>Show off your love for dogs with this unique design.</p>
                <button onclick="addToCart('Bellslone Dog T-Shirt', 1990, 'Bellslone dog.png')">Buy Now</button>
            </div>
        </div>
    </div>

    <div id="section-3" class="section">
        <div class="product-container">
            <img src="Bellslone staff editions.png" alt="T-shirt">
            <div class="product-details">
                <h2>Staff Editions T-Shirt</h2>
                <p>Exclusive Staff Edition T-shirt for the true fans.</p>
                <button onclick="addToCart('Staff Editions T-Shirt', 1990, 'Bellslone staff editions.png')">Buy Now</button>
            </div>
        </div>
    </div>

    <div id="section-4" class="section">
        <div class="product-container">
            <img src="Bellslone x sean.png" alt="T-shirt">
            <div class="product-details">
                <h2>Bellslone x Sean T-Shirt</h2>
                <p>A collaboration that celebrates style and creativity.</p>
                <button onclick="addToCart('Bellslone x Sean T-Shirt', 1990, 'Bellslone x sean.png')">Buy Now</button>
            </div>
        </div>
    </div>

    <div class="footer">Contact Me</div>

    <script>
        function addToCart(productName, productPrice, productImage) {
            const userId = <?php echo isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 'null'; ?>;
            console.log(userId);
            if (userId) {
                const postData = `product_name=${productName}&product_price=${productPrice}&product_image=${productImage}&user_id=${userId}`;
                const xhttp = new XMLHttpRequest();
                xhttp.open("POST", "add_to_cart.php", true);
                xhttp.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
                xhttp.send(postData);
                xhttp.onload = function () {
                    if (xhttp.status == 200) {
                        alert("Item added to cart!");
                    } else {
                        alert("Error adding item to cart.");
                    }
                };
            } else {
                alert("Please login to add items to your cart!");
            }
        }
    </script>
    <script>
        
        const sections = document.querySelectorAll('.section');
        const scrollIndicator = document.getElementById('scrollIndicator');
        let currentSection = 0;

        sections.forEach((_, index) => {
            const dot = document.createElement('div');
            dot.classList.add('scroll-dot');
            if (index === 0) dot.classList.add('active');
            dot.addEventListener('click', () => scrollToSection(index));
            scrollIndicator.appendChild(dot);
        });

        const dots = document.querySelectorAll('.scroll-dot');

        function scrollToSection(index) {
            sections.forEach((section, i) => {
                section.classList.remove('active', 'section-up', 'section-down');
                section.style.transform = `translateY(${(i - index) * 100}vh)`;
            });
            sections[index].classList.add('active');
            dots.forEach(dot => dot.classList.remove('active'));
            dots[index].classList.add('active');
            currentSection = index;
        }

        window.addEventListener('wheel', event => {
            if (event.deltaY > 0 && currentSection < sections.length - 1) {
                scrollToSection(currentSection + 1);
            } else if (event.deltaY < 0 && currentSection > 0) {
                scrollToSection(currentSection - 1);
            }
        });

        
    </script>
</body>
</html>
