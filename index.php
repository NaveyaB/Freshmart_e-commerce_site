<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>FreshMart | Premium Seafood & Meat</title>

    <link rel="stylesheet" href="css/style1.css">
    <link rel="stylesheet" href="css/footer.css">
    <link rel="stylesheet" href="css/testimonial.css">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
</head>

<body>


<!-- ================= NAVBAR ================= -->

<header class="navbar">

    <div class="logo">

        <div class="logo-icon">
            🐟
        </div>

        <div class="logo-text">

            <h1>
                <span>Fresh</span>Mart
            </h1>

            <p>
                FRESHNESS YOU CAN TRUST
            </p>

        </div>

    </div>


    <nav>

        <a href="index.php" class="active">
            🏠 Home
        </a>

        <a href="products.php">
            Products
        </a>

        <a href="recipes.php">
            Recipes
        </a>

        <a href="offers.php">
            Offers
        </a>

        <a href="contact.php">
            Contact
        </a>

    </nav>


    <div class="nav-buttons">

        <?php if (isset($_SESSION["user_id"])): ?>

            <a href="logout.php" class="login-btn">
                🚪 Logout
            </a>

        <?php else: ?>

            <a href="login.php" class="login-btn">
                👤 Login
            </a>

        <?php endif; ?>


        <a href="cart.php" class="cart-btn">

            🛒 Cart

            <span id="cartCount">
                0
            </span>

        </a>

    </div>

</header>



<!-- ================= HERO SECTION ================= -->

<section class="hero">

    <div class="overlay"></div>


    <div class="hero-content">

        <p class="tag">
            PREMIUM FRESHNESS
        </p>


        <h2>
            Fresh From
            <span>Ocean</span>
            &
            <span>Farm</span>
        </h2>


        <p class="sub">

            Premium seafood, chicken, mutton and fresh fish
            delivered with hygienic handling and same-day freshness.

        </p>


        <a href="products.php" class="btn">

            🛍️ Shop Fresh Today

        </a>

    </div>

</section>



<!-- =====================================================
     SMART DELIVERY NETWORK
===================================================== -->

<section class="delivery-network">


    <div class="delivery-heading">

        <p class="delivery-tag">
            FRESHMART DELIVERY NETWORK
        </p>


        <h2>
            Freshness,
            <span>Delivered Near You</span>
        </h2>


        <p>
            Choose your district and check delivery availability
            from a verified FreshMart partner near you.
        </p>

    </div>



    <!-- ================= DELIVERY BOX ================= -->

    <div class="delivery-box">


        <div class="delivery-content">

            <div class="delivery-icon">
                📍
            </div>


            <div>

                <h3>
                    Check Delivery Availability
                </h3>

                <p>
                    Find the nearest FreshMart partner
                    for faster and fresher delivery.
                </p>

            </div>

        </div>



        <!-- ================= DELIVERY FORM ================= -->

        <div class="delivery-form">


            <div class="delivery-input">

                <label>
                    Select District
                </label>


                <select id="districtSelect">

                    <option value="">
                        Choose your district
                    </option>

                    <option value="Ariyalur">
                        Ariyalur
                    </option>

                    <option value="Chengalpattu">
                        Chengalpattu
                    </option>

                    <option value="Chennai">
                        Chennai
                    </option>

                    <option value="Coimbatore">
                        Coimbatore
                    </option>

                    <option value="Cuddalore">
                        Cuddalore
                    </option>

                    <option value="Dharmapuri">
                        Dharmapuri
                    </option>

                    <option value="Dindigul">
                        Dindigul
                    </option>

                    <option value="Erode">
                        Erode
                    </option>

                    <option value="Kallakurichi">
                        Kallakurichi
                    </option>

                    <option value="Kancheepuram">
                        Kancheepuram
                    </option>

                    <option value="Karur">
                        Karur
                    </option>

                    <option value="Krishnagiri">
                        Krishnagiri
                    </option>

                    <option value="Madurai">
                        Madurai
                    </option>

                    <option value="Mayiladuthurai">
                        Mayiladuthurai
                    </option>

                    <option value="Nagapattinam">
                        Nagapattinam
                    </option>

                    <option value="Kanniyakumari">
                        Kanniyakumari
                    </option>

                    <option value="Namakkal">
                        Namakkal
                    </option>

                    <option value="Perambalur">
                        Perambalur
                    </option>

                    <option value="Pudukkottai">
                        Pudukkottai
                    </option>

                    <option value="Ramanathapuram">
                        Ramanathapuram
                    </option>

                    <option value="Ranipet">
                        Ranipet
                    </option>

                    <option value="Salem">
                        Salem
                    </option>

                    <option value="Sivaganga">
                        Sivaganga
                    </option>

                    <option value="Tenkasi">
                        Tenkasi
                    </option>

                    <option value="Thanjavur">
                        Thanjavur
                    </option>

                    <option value="Theni">
                        Theni
                    </option>

                    <option value="Thoothukudi">
                        Thoothukudi
                    </option>

                    <option value="Tiruchirappalli">
                        Tiruchirappalli
                    </option>

                    <option value="Tirunelveli">
                        Tirunelveli
                    </option>

                    <option value="Tirupathur">
                        Tirupathur
                    </option>

                    <option value="Tiruppur">
                        Tiruppur
                    </option>

                    <option value="Tiruvallur">
                        Tiruvallur
                    </option>

                    <option value="Tiruvarur">
                        Tiruvarur
                    </option>

                    <option value="Vellore">
                        Vellore
                    </option>

                    <option value="Viluppuram">
                        Viluppuram
                    </option>

                    <option value="Virudhunagar">
                        Virudhunagar
                    </option>

                </select>

            </div>



            <div class="delivery-input">

                <label>
                    Enter Pincode
                </label>


                <input
                    type="text"
                    id="pincodeInput"
                    placeholder="6-digit pincode"
                    maxlength="6"
                    inputmode="numeric"
                >

            </div>



            <button
                type="button"
                class="delivery-check-btn"
                onclick="checkDelivery()">

                Check Availability →

            </button>

        </div>



        <!-- ================= DELIVERY RESULT ================= -->

        <div
            id="deliveryResult"
            class="delivery-result">

        </div>

    </div>



    <!-- ================= DELIVERY BENEFITS ================= -->

    <div class="delivery-benefits">


        <div class="delivery-benefit">

            <span>
                🏪
            </span>

            <div>

                <h4>
                    Verified Local Partners
                </h4>

                <p>
                    Orders are routed to trusted nearby shops.
                </p>

            </div>

        </div>



        <div class="delivery-benefit">

            <span>
                ⚡
            </span>

            <div>

                <h4>
                    Faster Local Delivery
                </h4>

                <p>
                    Reduced travel distance for quicker delivery.
                </p>

            </div>

        </div>



        <div class="delivery-benefit">

            <span>
                🥩
            </span>

            <div>

                <h4>
                    Better Freshness
                </h4>

                <p>
                    Products are prepared closer to your location.
                </p>

            </div>

        </div>


    </div>

</section>



<!-- ================= FEATURES ================= -->

<section class="features-strip">


    <div class="feature">

        <div class="icon">
            🐟
        </div>

        <h3>
            100% Fresh
        </h3>

        <p>
            Fresh from ocean & farm every day
        </p>

    </div>



    <div class="feature">

        <div class="icon">
            🛵
        </div>

        <h3>
            Same Day Delivery
        </h3>

        <p>
            Fast & hygienic doorstep delivery
        </p>

    </div>



    <div class="feature">

        <div class="icon">
            🛡️
        </div>

        <h3>
            Hygienic & Safe
        </h3>

        <p>
            Processed with strict hygiene standards
        </p>

    </div>



    <div class="feature">

        <div class="icon">
            💎
        </div>

        <h3>
            Premium Quality
        </h3>

        <p>
            Carefully selected for your family
        </p>

    </div>


</section>



<!-- ================= CATEGORIES ================= -->

<section class="categories">


    <h2>
        Shop by Category
    </h2>


    <div class="cards">


        <div class="card">

            <img
                src="images/chicken.jpg"
                alt="Chicken"
            >

            <h3>
                Chicken
            </h3>

            <p>
                Freshly cut chicken products
            </p>

            <a
                href="products.php"
                class="shop-btn">

                Shop Now

            </a>

        </div>



        <div class="card">

            <img
                src="images/mutton.jpg"
                alt="Mutton"
            >

            <h3>
                Mutton
            </h3>

            <p>
                Premium quality mutton cuts
            </p>

            <a
                href="products.php"
                class="shop-btn">

                Shop Now

            </a>

        </div>



        <div class="card">

            <img
                src="images/fish.jpg"
                alt="Fish"
            >

            <h3>
                Fish
            </h3>

            <p>
                Fresh sea and river fish
            </p>

            <a
                href="products.php"
                class="shop-btn">

                Shop Now

            </a>

        </div>



        <div class="card">

            <img
                src="images/seafood.jpg"
                alt="Seafood"
            >

            <h3>
                Seafood
            </h3>

            <p>
                Cleaned and ready-to-cook seafood
            </p>

            <a
                href="products.php"
                class="shop-btn">

                Shop Now

            </a>

        </div>


    </div>

</section>



<!-- ================= WHY SECTION ================= -->

<section class="why">


    <h2>

        Why Choose
        <span>FreshMart</span>?

    </h2>


    <div class="why-grid">


        <div class="why-card">

            <div class="why-icon">
                ✔
            </div>

            <h3>
                Hygienic Processing
            </h3>

            <p>
                Clean and hygienic processing every time
            </p>

        </div>



        <div class="why-card">

            <div class="why-icon">
                📦
            </div>

            <h3>
                Freshly Packed
            </h3>

            <p>
                Packed with care to retain maximum freshness
            </p>

        </div>



        <div class="why-card">

            <div class="why-icon">
                🚚
            </div>

            <h3>
                Same Day Delivery
            </h3>

            <p>
                Fast delivery right to your doorstep
            </p>

        </div>



        <div class="why-card">

            <div class="why-icon">
                💎
            </div>

            <h3>
                Premium Quality
            </h3>

            <p>
                Top quality products for your family
            </p>

        </div>


    </div>

</section>



<!-- ================= TESTIMONIALS ================= -->

<section class="testimonials">


    <div class="testimonial-heading">

        <p class="small-title">
            CUSTOMER LOVE
        </p>

        <h2>
            What Our
            <span>Customers Say</span>
        </h2>

        <p class="testimonial-sub">
            Freshness, quality and service that keep our
            customers coming back.
        </p>

    </div>



    <div class="testimonial-grid">


        <div class="testimonial-card">

            <div class="customer-top">

                <div class="customer-avatar">
                    👩🏻
                </div>

                <div>

                    <h3>
                        Priya
                    </h3>

                    <p>
                        Thoothukudi
                    </p>

                </div>

            </div>


            <div class="stars">
                ★★★★★
            </div>


            <p class="review">

                "The chicken was very fresh and the quality
                was excellent. Delivery was quick and the
                packing was really hygienic."

            </p>

        </div>



        <div class="testimonial-card">

            <div class="customer-top">

                <div class="customer-avatar">
                    👨🏻
                </div>

                <div>

                    <h3>
                        Arun
                    </h3>

                    <p>
                        Tirunelveli
                    </p>

                </div>

            </div>


            <div class="stars">
                ★★★★★
            </div>


            <p class="review">

                "I ordered fresh fish and prawns from
                FreshMart. Everything arrived clean, fresh
                and properly packed."

            </p>

        </div>



        <div class="testimonial-card">

            <div class="customer-top">

                <div class="customer-avatar">
                    👩🏻‍🍳
                </div>

                <div>

                    <h3>
                        Meena
                    </h3>

                    <p>
                        Thoothukudi
                    </p>

                </div>

            </div>


            <div class="stars">
                ★★★★★
            </div>


            <p class="review">

                "Loved the quality of the mutton.
                The website is simple to use and ordering
                was very convenient."

            </p>

        </div>



        <div class="testimonial-card">

            <div class="customer-top">

                <div class="customer-avatar">
                    👨🏻‍💼
                </div>

                <div>

                    <h3>
                        Vijay
                    </h3>

                    <p>
                        Madurai
                    </p>

                </div>

            </div>


            <div class="stars">
                ★★★★★
            </div>


            <p class="review">

                "Fresh products, good prices and fast delivery.
                FreshMart has become my go-to place for seafood."

            </p>

        </div>


    </div>

</section>



<!-- ================= CONTACT SECTION ================= -->

<section class="contact-section">


    <div class="contact-container">


        <div class="contact-info">

            <h2>
                Contact Us
            </h2>

            <p>

                Have questions about fresh meat, seafood
                or delivery? We are happy to help you anytime.

            </p>


            <div class="contact-item">

                <span>
                    📍
                </span>

                <p>
                    FreshMart, Thoothukudi, Tamil Nadu
                </p>

            </div>


            <div class="contact-item">

                <span>
                    📞
                </span>

                <p>
                    +91 98765 43210
                </p>

            </div>


            <div class="contact-item">

                <span>
                    ✉️
                </span>

                <p>
                    support@freshmart.com
                </p>

            </div>

        </div>



        <form class="contact-form">

            <input
                type="text"
                placeholder="Your Name"
                required
            >

            <input
                type="email"
                placeholder="Your Email"
                required
            >

            <textarea
                rows="5"
                placeholder="Your Message"
                required
            ></textarea>

            <button
                type="submit"
                class="btn">

                Send Message

            </button>

        </form>


    </div>

</section>



<!-- ================= FOOTER ================= -->

<footer class="footer">


    <div class="footer-content">


        <div class="footer-brand">

            <h2>
                <span>Fresh</span>Mart
            </h2>

            <p>
                Freshness you can trust, quality you can taste.
            </p>

        </div>



        <div class="footer-links">

            <a href="index.php">
                Home
            </a>

            <a href="products.php">
                Products
            </a>

            <a href="recipes.php">
                Recipes
            </a>

            <a href="offers.php">
                Offers
            </a>

            <a href="contact.php">
                Contact
            </a>

        </div>



        <div class="footer-contact">

            <p>
                📍 Thoothukudi, Tamil Nadu
            </p>

            <p>
                📞 +91 98765 43210
            </p>

            <p>
                ✉️ support@freshmart.com
            </p>

        </div>


    </div>



    <div class="footer-bottom">

        <p>
            © 2026
            <span>FreshMart</span>
            • Premium Freshness Delivered
        </p>

    </div>


</footer>



<!-- =====================================================
     SMART DELIVERY JAVASCRIPT
===================================================== -->

<script>

/* ================= CART COUNT ================= */

function updateCartCount(){

    let cart =
        JSON.parse(
            localStorage.getItem("freshmartCart")
        ) || [];


    let totalQuantity = 0;


    cart.forEach(function(item){

        totalQuantity += Number(item.quantity) || 0;

    });


    const cartCount =
        document.getElementById("cartCount");


    if(cartCount){

        cartCount.textContent =
            totalQuantity;

    }

}


/* ================= DELIVERY CHECK ================= */

function checkDelivery(){

    const district =
        document.getElementById("districtSelect").value;


    const pincode =
        document.getElementById("pincodeInput")
        .value
        .trim();


    const result =
        document.getElementById("deliveryResult");


    /* NO DISTRICT */

    if(district === ""){

        result.className =
            "delivery-result show";


        result.innerHTML = `

            <h4>
                ⚠️ Select Your District
            </h4>

            <p>
                Please choose your district to check
                FreshMart delivery availability.
            </p>

        `;

        return;

    }


    /* INVALID PINCODE */

    if(
        pincode === "" ||
        !/^[0-9]{6}$/.test(pincode)
    ){

        result.className =
            "delivery-result show";


        result.innerHTML = `

            <h4>
                ⚠️ Enter a Valid Pincode
            </h4>

            <p>
                Please enter your 6-digit delivery pincode.
            </p>

        `;

        return;

    }


    /* DELIVERY RESULT */

    result.className =
        "delivery-result show";


    result.innerHTML = `

        <h4>
            ✓ Delivery Available
        </h4>

        <p>

            Great! FreshMart delivers to
            <strong>${district}</strong>
            - <strong>${pincode}</strong>.

        </p>


        <p>

            🏪 Verified Local Partner
            &nbsp; • &nbsp;

            ⚡ Same-Day Delivery
            &nbsp; • &nbsp;

            🥩 Freshly Prepared

        </p>


        <p>

            Your order will be routed to
            the nearest available FreshMart partner
            serving your location.

        </p>

    `;

}


/* ================= PINCODE INPUT ================= */

document
    .getElementById("pincodeInput")
    .addEventListener(
        "input",
        function(){

            this.value =
                this.value
                .replace(/[^0-9]/g,"")
                .slice(0,6);

        }
    );


/* ================= LOAD CART ================= */

updateCartCount();


/* ================= UPDATE CART WHEN STORAGE CHANGES ================= */

window.addEventListener(
    "storage",
    updateCartCount
);

</script>


</body>

</html>