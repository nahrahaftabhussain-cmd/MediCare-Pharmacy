<?php
include 'db.php';

$result = mysqli_query($conn, "SELECT * FROM medicines");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Online Medical Store</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="main-header">

    <div class="logo-area">
        <div class="logo-icon">✚</div>

        <div class="logo-text">
            <h1>MediCare Pharmacy</h1>
            <p>Your Health, Our Priority</p>
        </div>
    </div>

    <nav class="main-nav">
        <a href="index.php">⌂ Home</a>
        <a href="#medicines">💊 Medicines</a>
        <a href="#cart">🛒 My Cart</a>
        <a href="#about">About Us</a>
        <a href="#contact">Contact</a>
        <a href="login.php" class="login-link">Admin Login</a>
    </nav>

</header>


<section class="hero">

    <div class="hero-content">
        <h2>Your Health, Our Priority!</h2>

        <p>
            Welcome to MediCare Pharmacy.
            Find your required medicines easily,
            quickly and safely.
        </p>

        <div class="hero-search">
            <span>🔍</span>
            <input
                type="text"
                id="search"
                placeholder="Search your medicines here..."
                onkeyup="searchMedicine()"
            >
        </div>

        <p class="hero-note">
            💊 Quality Medicines | ❤️ Better Healthcare
        </p>
    </div>

</section>
<section id="medicines">
    <h2>Available Medicines</h2>

    <div class="medicine-container">

        <?php while ($medicine = mysqli_fetch_assoc($result)) { ?>

            <div class="medicine-card">

                <?php
                $images = [
                    "Panadol" => "panadol.jpg",
                    "Vitamin C" => "vitaminc.jpg",
                    "ORS" => "ors.jpg",
                    "Brufen" => "brufen.jpg",
                    "Augmentin" => "augmentin.jpg",
                    "Calpol" => "calpol.jpg"
                ];
                ?>

                <img
                    src="images/<?php echo $images[$medicine['name']] ?? 'panadol.jpg'; ?>"
                    class="medicine-img"
                    alt="Medicine"
                >

                <h3><?php echo htmlspecialchars($medicine['name']); ?></h3>

                <p>Price: Rs. <?php echo $medicine['price']; ?></p>

                <p>Stock: <?php echo $medicine['stock']; ?></p>

                <button onclick="addToCart(
                    '<?php echo htmlspecialchars($medicine['name'], ENT_QUOTES); ?>',
                    <?php echo $medicine['price']; ?>
                )">Add to Cart</button>

            </div>

        <?php } ?>

    </div>
</section>


<section id="cart">
    <h2>Shopping Cart</h2>
    <div id="cart-items">
        <p>Your cart is empty.</p>
    </div>
    <h3 id="total">Total: Rs. 0</h3>
    <h2>Customer Checkout</h2>

<form id="checkout-form">
    <input
        type="text"
        id="customer-name"
        placeholder="Enter Your Name"
        required
    >

    <br><br>

    <input
        type="tel"
        id="customer-phone"
        placeholder="Enter Phone Number"
        required
    >

    <br><br>

    <button type="submit">Place Order</button>
</form>

<p id="checkout-message"></p>
</section>

<section id="about" class="about-section">

    <div class="about-content">
        <h2>About MediCare Pharmacy</h2>

        <p>
            Welcome to MediCare Pharmacy, your trusted online
            medical store. Our goal is to make medicine shopping
            simple, convenient and easy for everyone.
        </p>

        <p>
            Customers can explore available medicines, check prices,
            add products to their cart and place orders online.
        </p>

        <div class="about-features">
            <div class="about-card">
                <span>💊</span>
                <h3>Easy Shopping</h3>
                <p>Find medicines easily.</p>
            </div>

            <div class="about-card">
                <span>🛒</span>
                <h3>Online Orders</h3>
                <p>Place orders conveniently.</p>
            </div>

            <div class="about-card">
                <span>❤️</span>
                <h3>Customer Care</h3>
                <p>Your convenience matters.</p>
            </div>
        </div>
    </div>

</section>

<section id="contact" class="contact-section">

    <h2>Contact MediCare Pharmacy</h2>

    <p class="contact-intro">
        Have questions? Feel free to contact us.
        We are here to help you.
    </p>

    <div class="contact-container">

        <div class="contact-card">
            <span>📧</span>
            <h3>Email</h3>
            <p>medicare@example.com</p>
        </div>

        <div class="contact-card">
            <span>📞</span>
            <h3>Phone</h3>
            <p>Contact number coming soon</p>
        </div>

        <div class="contact-card">
            <span>📍</span>
            <h3>Address</h3>
            <p>Pakistan</p>
        </div>

    </div>

</section>

<footer class="main-footer">

    <div class="footer-content">

        <div class="footer-about">
            <h2>💊 MediCare Pharmacy</h2>
            <p>Your Health, Our Priority</p>
            <p>Making medicine shopping simple and convenient.</p>
        </div>

        <div class="footer-links">
            <h3>Quick Links</h3>
            <a href="index.php">Home</a>
            <a href="#medicines">Medicines</a>
            <a href="#about">About Us</a>
            <a href="#contact">Contact</a>
        </div>

    </div>

    <div class="footer-bottom">
        <p>© 2026 MediCare Pharmacy. All Rights Reserved.</p>
    </div>

</footer>

<script src="script.js"></script>
</body>
</html>
