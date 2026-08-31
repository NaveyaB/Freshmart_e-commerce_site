<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>FreshMart | Offers</title>

    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/footer.css">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">


<style>

/* =====================================================
   FRESHMART OFFERS PAGE
   DARK BLACK + AQUA TEAL + SOFT CORAL THEME
===================================================== */

* {
    box-sizing: border-box;
}

html {
    scroll-behavior: smooth;
}

body {
    margin: 0;
    font-family: "Poppins", Arial, sans-serif;

    background: #050b0d;
    color: #f2f7f7;
}


/* =====================================================
   NAVBAR
===================================================== */

.navbar {
    width: 100%;
    min-height: 78px;

    padding: 12px 6%;

    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 25px;

    background: rgba(5, 11, 13, 0.97);

    border-bottom: 1px solid rgba(46, 211, 202, 0.16);

    position: sticky;
    top: 0;
    z-index: 1000;

    box-shadow: 0 3px 25px rgba(0, 0, 0, 0.35);

    backdrop-filter: blur(12px);
}


/* =====================================================
   LOGO
===================================================== */

.logo {
    display: flex;
    align-items: center;
    gap: 10px;

    flex-shrink: 0;
}

.logo-icon {
    width: 46px;
    height: 46px;

    border-radius: 14px;

    display: flex;
    align-items: center;
    justify-content: center;

    background: rgba(46, 211, 202, 0.10);

    border: 1px solid rgba(46, 211, 202, 0.18);

    font-size: 25px;

    box-shadow:
        0 5px 18px rgba(46, 211, 202, 0.08);
}

.logo-text h1 {
    margin: 0;

    font-size: 25px;
    font-weight: 800;
    line-height: 1;

    color: #f4fafa;
}

.logo-text h1 span {
    color: #2ed3ca;
}

.logo-text p {
    margin: 5px 0 0;

    font-size: 8px;
    font-weight: 600;
    letter-spacing: 1.3px;

    color: #789093;
}


/* =====================================================
   NAVIGATION
===================================================== */

.navbar nav {
    display: flex;
    align-items: center;
    gap: 8px;
}

.navbar nav a {
    text-decoration: none;

    color: #b7c6c8;

    font-size: 14px;
    font-weight: 600;

    padding: 10px 14px;

    border-radius: 10px;

    transition: 0.3s ease;
}

.navbar nav a:hover,
.navbar nav a.active {

    color: #2ed3ca;

    background: rgba(46, 211, 202, 0.10);

    box-shadow:
        inset 0 0 0 1px rgba(46, 211, 202, 0.08);
}


/* =====================================================
   NAV BUTTONS
===================================================== */

.nav-buttons {
    display: flex;
    align-items: center;
    gap: 9px;
}

.login-btn,
.cart-btn {

    text-decoration: none;

    padding: 10px 15px;

    border-radius: 10px;

    font-size: 13px;
    font-weight: 600;

    transition: 0.3s ease;
}

.login-btn {

    color: #2ed3ca;

    background: rgba(46, 211, 202, 0.10);

    border: 1px solid rgba(46, 211, 202, 0.15);
}

.cart-btn {

    color: #ffffff;

    background: #f1845b;

    position: relative;

    box-shadow:
        0 6px 20px rgba(241, 132, 91, 0.20);
}

.login-btn:hover {

    background: rgba(46, 211, 202, 0.18);

    transform: translateY(-2px);
}

.cart-btn:hover {

    background: #e86f45;

    transform: translateY(-2px);
}

#cartCount {

    display: inline-flex;

    align-items: center;
    justify-content: center;

    min-width: 20px;
    height: 20px;

    margin-left: 4px;
    padding: 0 5px;

    border-radius: 50px;

    background: #2ed3ca;

    color: #041012;

    font-size: 11px;
    font-weight: 800;
}


/* =====================================================
   HERO
===================================================== */

.offers-hero {

    min-height: 450px;

    position: relative;

    display: flex;
    align-items: center;

    overflow: hidden;

    background:
        linear-gradient(
            90deg,
            rgba(2, 8, 10, 0.94),
            rgba(4, 15, 17, 0.78),
            rgba(4, 15, 17, 0.28)
        ),
        url("../images/mixed_seafood.jpg");

    background-size: cover;
    background-position: center;
}

.offers-overlay {

    position: absolute;

    inset: 0;

    background:
        linear-gradient(
            90deg,
            rgba(46, 211, 202, 0.08),
            transparent 60%
        );
}

.offers-hero-content {

    position: relative;
    z-index: 2;

    width: min(1180px, 90%);

    margin: auto;

    padding: 55px 0;
}


/* =====================================================
   HERO BADGE
===================================================== */

.offers-badge {

    display: inline-block;

    padding: 8px 15px;

    border-radius: 50px;

    background: rgba(46, 211, 202, 0.12);

    border: 1px solid rgba(46, 211, 202, 0.35);

    color: #66e4dd;

    font-size: 11px;
    font-weight: 700;

    letter-spacing: 1px;
}


/* =====================================================
   HERO TITLE
===================================================== */

.offers-hero-content h2 {

    max-width: 700px;

    margin: 20px 0 14px;

    color: #ffffff;

    font-size: clamp(38px, 5vw, 64px);

    line-height: 1.08;

    font-weight: 800;
}

.offers-hero-content h2 span {

    color: #f1845b;
}

.offers-hero-content p {

    max-width: 600px;

    margin: 0 0 28px;

    color: rgba(238, 248, 248, 0.80);

    font-size: 15px;

    line-height: 1.8;
}


/* =====================================================
   HERO BUTTON
===================================================== */

.offers-main-btn {

    display: inline-block;

    padding: 13px 22px;

    border-radius: 12px;

    background: #f1845b;

    color: #ffffff;

    text-decoration: none;

    font-size: 14px;
    font-weight: 700;

    box-shadow:
        0 8px 25px rgba(241, 132, 91, 0.25);

    transition: 0.3s ease;
}

.offers-main-btn:hover {

    transform: translateY(-2px);

    background: #e86f45;

    box-shadow:
        0 12px 28px rgba(241, 132, 91, 0.30);
}


/* =====================================================
   OFFERS SECTION
===================================================== */

.offers-section {

    width: min(1200px, 90%);

    margin: auto;

    padding: 75px 0 80px;
}


/* =====================================================
   SECTION HEADING
===================================================== */

.offers-heading {

    text-align: center;

    margin-bottom: 45px;
}

.offers-heading > span {

    color: #2ed3ca;

    font-size: 11px;
    font-weight: 800;

    letter-spacing: 2px;
}

.offers-heading h2 {

    margin: 10px 0;

    color: #f4fafa;

    font-size: 38px;

    font-weight: 700;
}

.offers-heading h2 strong {

    color: #f1845b;
}

.offers-heading p {

    margin: 0;

    color: #829497;

    font-size: 14px;
}


/* =====================================================
   OFFER GRID
===================================================== */

.offers-grid {

    display: grid;

    grid-template-columns: repeat(4, 1fr);

    gap: 24px;
}


/* =====================================================
   OFFER CARD
===================================================== */

.offer-card {

    overflow: hidden;

    background:
        linear-gradient(
            145deg,
            #101a1d,
            #0b1315
        );

    border: 1px solid rgba(46, 211, 202, 0.13);

    border-radius: 18px;

    box-shadow:
        0 10px 30px rgba(0, 0, 0, 0.30);

    transition: 0.3s ease;
}

.offer-card:hover {

    transform: translateY(-7px);

    border-color:
        rgba(46, 211, 202, 0.38);

    box-shadow:
        0 18px 40px rgba(0, 0, 0, 0.45),
        0 0 25px rgba(46, 211, 202, 0.06);
}


/* =====================================================
   OFFER IMAGE
===================================================== */

.offer-image {

    height: 210px;

    position: relative;

    overflow: hidden;

    background: #091214;
}

.offer-image img {

    width: 100%;
    height: 100%;

    display: block;

    object-fit: cover;

    transition: 0.4s ease;
}

.offer-card:hover .offer-image img {

    transform: scale(1.06);
}


/* =====================================================
   DISCOUNT
===================================================== */

.discount {

    position: absolute;

    top: 13px;
    right: 13px;

    padding: 7px 11px;

    border-radius: 50px;

    background: #f1845b;

    color: white;

    font-size: 11px;
    font-weight: 800;

    box-shadow:
        0 5px 15px rgba(0, 0, 0, 0.30);
}


/* =====================================================
   OFFER CONTENT
===================================================== */

.offer-content {

    padding: 20px;
}

.offer-category {

    color: #2ed3ca;

    font-size: 10px;
    font-weight: 800;

    letter-spacing: 0.8px;
}

.offer-content h3 {

    margin: 8px 0 7px;

    color: #f2f8f8;

    font-size: 20px;
    font-weight: 700;
}

.offer-content p {

    min-height: 66px;

    margin: 0;

    color: #89999c;

    font-size: 12px;

    line-height: 1.7;
}


/* =====================================================
   PRICE ROW
===================================================== */

.offer-price-row {

    margin-top: 18px;

    padding-top: 15px;

    border-top:
        1px solid rgba(255, 255, 255, 0.07);

    display: flex;

    align-items: center;

    justify-content: space-between;

    gap: 10px;
}

.offer-new-price {

    color: #f1845b;

    font-size: 23px;

    font-weight: 800;
}

.offer-old-price {

    margin-left: 5px;

    color: #657477;

    font-size: 12px;

    text-decoration: line-through;
}

.offer-price-row small {

    color: #718286;

    font-size: 10px;
}


/* =====================================================
   ADD BUTTON
===================================================== */

.offer-price-row button {

    border: none;

    padding: 10px 14px;

    border-radius: 10px;

    background: #2ed3ca;

    color: #061012;

    font-family: inherit;

    font-size: 12px;
    font-weight: 800;

    cursor: pointer;

    transition: 0.3s ease;
}

.offer-price-row button:hover {

    background: #58e3dc;

    transform: translateY(-2px);

    box-shadow:
        0 6px 18px rgba(46, 211, 202, 0.20);
}


/* =====================================================
   FREE DELIVERY BANNER
===================================================== */

.free-delivery-banner {

    margin-top: 65px;

    padding: 28px 32px;

    display: flex;

    align-items: center;

    gap: 22px;

    border-radius: 20px;

    background:
        linear-gradient(
            135deg,
            #102426,
            #0b1719
        );

    border:
        1px solid rgba(46, 211, 202, 0.20);

    box-shadow:
        0 10px 30px rgba(0, 0, 0, 0.25);
}

.free-delivery-icon {

    width: 65px;
    height: 65px;

    flex-shrink: 0;

    display: flex;

    align-items: center;
    justify-content: center;

    border-radius: 17px;

    background:
        rgba(46, 211, 202, 0.10);

    border:
        1px solid rgba(46, 211, 202, 0.18);

    font-size: 30px;
}

.free-delivery-text {

    flex: 1;
}

.free-delivery-text span {

    color: #2ed3ca;

    font-size: 10px;
    font-weight: 800;

    letter-spacing: 1.5px;
}

.free-delivery-text h2 {

    margin: 4px 0 5px;

    color: #f1f8f8;

    font-size: 22px;
}

.free-delivery-text p {

    margin: 0;

    color: #829396;

    font-size: 12px;
}

.free-delivery-btn {

    flex-shrink: 0;

    padding: 12px 18px;

    border-radius: 11px;

    background: #f1845b;

    color: white;

    text-decoration: none;

    font-size: 12px;
    font-weight: 700;

    transition: 0.3s ease;
}

.free-delivery-btn:hover {

    background: #e86f45;

    transform: translateY(-2px);
}


/* =====================================================
   BENEFITS
===================================================== */

.offer-benefits {

    margin-top: 65px;

    display: grid;

    grid-template-columns: repeat(4, 1fr);

    gap: 20px;
}

.offer-benefit {

    padding: 28px 22px;

    text-align: center;

    border-radius: 17px;

    background:
        linear-gradient(
            145deg,
            #101a1d,
            #0b1315
        );

    border:
        1px solid rgba(46, 211, 202, 0.12);

    transition: 0.3s ease;
}

.offer-benefit:hover {

    transform: translateY(-5px);

    border-color:
        rgba(46, 211, 202, 0.30);

    box-shadow:
        0 12px 30px rgba(0, 0, 0, 0.30);
}

.offer-benefit > div {

    width: 55px;
    height: 55px;

    margin: auto;

    display: flex;

    align-items: center;
    justify-content: center;

    border-radius: 15px;

    background:
        rgba(46, 211, 202, 0.10);

    border:
        1px solid rgba(46, 211, 202, 0.14);

    font-size: 25px;
}

.offer-benefit h3 {

    margin: 15px 0 7px;

    color: #eaf5f5;

    font-size: 16px;
}

.offer-benefit p {

    margin: 0;

    color: #7f9093;

    font-size: 11px;

    line-height: 1.7;
}


/* =====================================================
   CART NOTIFICATION
===================================================== */

.cart-notification {

    position: fixed;

    right: 25px;
    bottom: 25px;

    z-index: 9999;

    min-width: 270px;

    padding: 17px 19px;

    display: flex;

    flex-direction: column;

    gap: 4px;

    background: #101a1d;

    border-left:
        4px solid #2ed3ca;

    border-radius: 13px;

    box-shadow:
        0 12px 35px rgba(0, 0, 0, 0.50);

    transform: translateY(130px);

    opacity: 0;

    transition: 0.3s ease;
}

.cart-notification.show {

    transform: translateY(0);

    opacity: 1;
}

.cart-notification strong {

    color: #2ed3ca;

    font-size: 13px;
}

.cart-notification span {

    color: #c2d0d2;

    font-size: 12px;
}

.cart-notification a {

    margin-top: 5px;

    color: #f1845b;

    text-decoration: none;

    font-size: 11px;
    font-weight: 700;
}


/* =====================================================
   RESPONSIVE - 1100px
===================================================== */

@media (max-width: 1100px) {

    .navbar {
        padding: 12px 3%;
    }

    .navbar nav a {

        padding: 9px 8px;

        font-size: 12px;
    }

    .offers-grid {

        grid-template-columns:
            repeat(3, 1fr);
    }

    .offer-benefits {

        grid-template-columns:
            repeat(2, 1fr);
    }
}


/* =====================================================
   RESPONSIVE - 800px
===================================================== */

@media (max-width: 800px) {

    .navbar {

        flex-wrap: wrap;

        justify-content: center;
    }

    .logo {

        width: 100%;

        justify-content: center;
    }

    .navbar nav {

        order: 3;

        width: 100%;

        justify-content: center;

        flex-wrap: wrap;
    }

    .nav-buttons {

        position: absolute;

        right: 20px;
        top: 18px;
    }

    .offers-grid {

        grid-template-columns:
            repeat(2, 1fr);
    }

    .free-delivery-banner {

        flex-wrap: wrap;
    }

    .free-delivery-text {

        min-width: 70%;
    }
}


/* =====================================================
   RESPONSIVE - 550px
===================================================== */

@media (max-width: 550px) {

    .offers-hero {

        min-height: 400px;
    }

    .offers-hero-content h2 {

        font-size: 38px;
    }

    .offers-hero-content p {

        font-size: 13px;
    }

    .offers-section {

        width: 92%;

        padding-top: 50px;
    }

    .offers-heading h2 {

        font-size: 29px;
    }

    .offers-grid {

        grid-template-columns: 1fr;
    }

    .offer-image {

        height: 230px;
    }

    .offer-benefits {

        grid-template-columns: 1fr;
    }

    .free-delivery-banner {

        padding: 23px;

        text-align: center;

        justify-content: center;
    }

    .free-delivery-text {

        width: 100%;
    }

    .free-delivery-btn {

        width: 100%;

        text-align: center;
    }

    .nav-buttons {

        position: static;
    }
}

</style>

</head>


<body>


<!-- =====================================================
     NAVBAR
===================================================== -->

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

        <a href="index.php">
            🏠 Home
        </a>

        <a href="products.php">
            Products
        </a>

        <a href="recipes.php">
            Recipes
        </a>

        <a href="offers.php" class="active">
            Offers
        </a>

        <a href="contact.php">
            Contact
        </a>

    </nav>


    <div class="nav-buttons">

        <?php if(isset($_SESSION["user_id"])): ?>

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



<!-- =====================================================
     OFFERS HERO
===================================================== -->

<section class="offers-hero">

    <div class="offers-overlay"></div>

    <div class="offers-hero-content">

        <span class="offers-badge">
            ✦ FRESH DEALS • BETTER VALUE
        </span>

        <h2>

            Freshness Meets
            <span>Great Offers</span>

        </h2>

        <p>

            Enjoy premium seafood and farm-fresh meat
            at special prices. Grab our latest FreshMart
            deals before they're gone.

        </p>

        <a href="#offers" class="offers-main-btn">

            🛍️ Explore Offers

        </a>

    </div>

</section>



<!-- =====================================================
     OFFER SECTION
===================================================== -->

<section class="offers-section" id="offers">

    <div class="offers-heading">

        <span>
            SPECIAL DEALS
        </span>

        <h2>

            Today's
            <strong>Best Offers</strong>

        </h2>

        <p>

            Premium quality. Freshly packed.
            Special prices for you.

        </p>

    </div>



    <div class="offers-grid">


        <!-- =================================================
             OFFER 1
        ================================================== -->

        <div class="offer-card">

            <div class="offer-image">

                <img
                    src="images/fresh_chicken.jpg"
                    alt="Fresh Chicken"
                >

                <span class="discount">
                    15% OFF
                </span>

            </div>


            <div class="offer-content">

                <span class="offer-category">
                    🍗 CHICKEN DEAL
                </span>

                <h3>
                    Fresh Chicken
                </h3>

                <p>
                    500g hygienically cut fresh chicken
                    for your everyday cooking.
                </p>


                <div class="offer-price-row">

                    <div>

                        <span class="offer-new-price">
                            ₹187
                        </span>

                        <span class="offer-old-price">
                            ₹220
                        </span>

                        <small>
                            / 500g
                        </small>

                    </div>


                    <button
                        type="button"
                        onclick="addToCart(
                            'Fresh Chicken',
                            187,
                            'images/fresh_chicken.jpg'
                        )">

                        + Add

                    </button>

                </div>

            </div>

        </div>



        <!-- =================================================
             OFFER 2
        ================================================== -->

        <div class="offer-card">

            <div class="offer-image">

                <img
                    src="images/chicken_breast.jpg"
                    alt="Chicken Breast"
                >

                <span class="discount">
                    20% OFF
                </span>

            </div>


            <div class="offer-content">

                <span class="offer-category">
                    🍗 PREMIUM DEAL
                </span>

                <h3>
                    Chicken Breast
                </h3>

                <p>
                    Boneless chicken breast, freshly
                    prepared and hygienically packed.
                </p>


                <div class="offer-price-row">

                    <div>

                        <span class="offer-new-price">
                            ₹208
                        </span>

                        <span class="offer-old-price">
                            ₹260
                        </span>

                        <small>
                            / 500g
                        </small>

                    </div>


                    <button
                        type="button"
                        onclick="addToCart(
                            'Chicken Breast',
                            208,
                            'images/chicken_breast.jpg'
                        )">

                        + Add

                    </button>

                </div>

            </div>

        </div>



        <!-- =================================================
             OFFER 3
        ================================================== -->

        <div class="offer-card">

            <div class="offer-image">

                <img
                    src="images/premium_mutton.jpg"
                    alt="Premium Mutton"
                >

                <span class="discount">
                    15% OFF
                </span>

            </div>


            <div class="offer-content">

                <span class="offer-category">
                    🥩 MUTTON SPECIAL
                </span>

                <h3>
                    Premium Mutton
                </h3>

                <p>
                    Tender premium mutton pieces,
                    freshly packed for your family meal.
                </p>


                <div class="offer-price-row">

                    <div>

                        <span class="offer-new-price">
                            ₹408
                        </span>

                        <span class="offer-old-price">
                            ₹480
                        </span>

                        <small>
                            / 500g
                        </small>

                    </div>


                    <button
                        type="button"
                        onclick="addToCart(
                            'Premium Mutton',
                            408,
                            'images/premium_mutton.jpg'
                        )">

                        + Add

                    </button>

                </div>

            </div>

        </div>



        <!-- =================================================
             OFFER 4
        ================================================== -->

        <div class="offer-card">

            <div class="offer-image">

                <img
                    src="images/mutton_curry_cut.jpg"
                    alt="Mutton Curry Cut"
                >

                <span class="discount">
                    20% OFF
                </span>

            </div>


            <div class="offer-content">

                <span class="offer-category">
                    🥩 POPULAR DEAL
                </span>

                <h3>
                    Mutton Curry Cut
                </h3>

                <p>
                    Ready-to-cook fresh curry cut
                    mutton for delicious meals.
                </p>


                <div class="offer-price-row">

                    <div>

                        <span class="offer-new-price">
                            ₹416
                        </span>

                        <span class="offer-old-price">
                            ₹520
                        </span>

                        <small>
                            / 500g
                        </small>

                    </div>


                    <button
                        type="button"
                        onclick="addToCart(
                            'Mutton Curry Cut',
                            416,
                            'images/mutton_curry_cut.jpg'
                        )">

                        + Add

                    </button>

                </div>

            </div>

        </div>



        <!-- =================================================
             OFFER 5
        ================================================== -->

        <div class="offer-card">

            <div class="offer-image">

                <img
                    src="images/sea_fish.jpg"
                    alt="Sea Fish"
                >

                <span class="discount">
                    20% OFF
                </span>

            </div>


            <div class="offer-content">

                <span class="offer-category">
                    🐟 FRESH CATCH
                </span>

                <h3>
                    Sea Fish
                </h3>

                <p>
                    Freshly cleaned sea fish,
                    selected from trusted local sources.
                </p>


                <div class="offer-price-row">

                    <div>

                        <span class="offer-new-price">
                            ₹256
                        </span>

                        <span class="offer-old-price">
                            ₹320
                        </span>

                        <small>
                            / 500g
                        </small>

                    </div>


                    <button
                        type="button"
                        onclick="addToCart(
                            'Sea Fish',
                            256,
                            'images/sea_fish.jpg'
                        )">

                        + Add

                    </button>

                </div>

            </div>

        </div>



        <!-- =================================================
             OFFER 6
        ================================================== -->

        <div class="offer-card">

            <div class="offer-image">

                <img
                    src="images/fish_fillet.jpg"
                    alt="Fish Fillet"
                >

                <span class="discount">
                    15% OFF
                </span>

            </div>


            <div class="offer-content">

                <span class="offer-category">
                    🐟 READY TO COOK
                </span>

                <h3>
                    Fish Fillet
                </h3>

                <p>
                    Boneless fresh fish fillet,
                    ready for quick and easy cooking.
                </p>


                <div class="offer-price-row">

                    <div>

                        <span class="offer-new-price">
                            ₹306
                        </span>

                        <span class="offer-old-price">
                            ₹360
                        </span>

                        <small>
                            / 500g
                        </small>

                    </div>


                    <button
                        type="button"
                        onclick="addToCart(
                            'Fish Fillet',
                            306,
                            'images/fish_fillet.jpg'
                        )">

                        + Add

                    </button>

                </div>

            </div>

        </div>



        <!-- =================================================
             OFFER 7
        ================================================== -->

        <div class="offer-card">

            <div class="offer-image">

                <img
                    src="images/fresh_prawns.jpg"
                    alt="Fresh Prawns"
                >

                <span class="discount">
                    10% OFF
                </span>

            </div>


            <div class="offer-content">

                <span class="offer-category">
                    🦐 SEAFOOD DEAL
                </span>

                <h3>
                    Fresh Prawns
                </h3>

                <p>
                    Cleaned medium prawns,
                    freshly packed for your favourite recipes.
                </p>


                <div class="offer-price-row">

                    <div>

                        <span class="offer-new-price">
                            ₹504
                        </span>

                        <span class="offer-old-price">
                            ₹560
                        </span>

                        <small>
                            / 500g
                        </small>

                    </div>


                    <button
                        type="button"
                        onclick="addToCart(
                            'Fresh Prawns',
                            504,
                            'images/fresh_prawns.jpg'
                        )">

                        + Add

                    </button>

                </div>

            </div>

        </div>



        <!-- =================================================
             OFFER 8
        ================================================== -->

        <div class="offer-card">

            <div class="offer-image">

                <img
                    src="images/mixed_seafood.jpg"
                    alt="Mixed Seafood"
                >

                <span class="discount">
                    20% OFF
                </span>

            </div>


            <div class="offer-content">

                <span class="offer-category">
                    🦐 CHEF'S CHOICE
                </span>

                <h3>
                    Mixed Seafood
                </h3>

                <p>
                    Ready-to-cook seafood mix,
                    perfect for special family meals.
                </p>


                <div class="offer-price-row">

                    <div>

                        <span class="offer-new-price">
                            ₹496
                        </span>

                        <span class="offer-old-price">
                            ₹620
                        </span>

                        <small>
                            / 500g
                        </small>

                    </div>


                    <button
                        type="button"
                        onclick="addToCart(
                            'Mixed Seafood',
                            496,
                            'images/mixed_seafood.jpg'
                        )">

                        + Add

                    </button>

                </div>

            </div>

        </div>

    </div>



    <!-- =====================================================
         FREE DELIVERY BANNER
    ===================================================== -->

    <div class="free-delivery-banner">

        <div class="free-delivery-icon">
            🚚
        </div>

        <div class="free-delivery-text">

            <span>
                SPECIAL FRESHMART BENEFIT
            </span>

            <h2>
                Free Delivery on Orders Above ₹999
            </h2>

            <p>
                Add more fresh products to your cart
                and enjoy delivery at no extra cost.
            </p>

        </div>


        <a
            href="products.php"
            class="free-delivery-btn">

            Shop Products →

        </a>

    </div>



    <!-- =====================================================
         OFFER BENEFITS
    ===================================================== -->

    <div class="offer-benefits">


        <div class="offer-benefit">

            <div>
                🐟
            </div>

            <h3>
                Fresh Products
            </h3>

            <p>
                Carefully selected meat and
                seafood from trusted sources.
            </p>

        </div>



        <div class="offer-benefit">

            <div>
                🧊
            </div>

            <h3>
                Hygienic Packing
            </h3>

            <p>
                Products are packed carefully
                before local fulfilment.
            </p>

        </div>



        <div class="offer-benefit">

            <div>
                🏪
            </div>

            <h3>
                Local Partner Network
            </h3>

            <p>
                Orders can be routed through
                nearby partner shops.
            </p>

        </div>



        <div class="offer-benefit">

            <div>
                🛵
            </div>

            <h3>
                Local Delivery
            </h3>

            <p>
                Faster fulfilment through
                nearby delivery partners.
            </p>

        </div>

    </div>

</section>



<!-- =====================================================
     FOOTER
===================================================== -->

<footer class="footer">

    <div class="footer-content">


        <div class="footer-brand">

            <h2>
                <span>Fresh</span>Mart
            </h2>

            <p>
                Freshness you can trust,
                quality you can taste.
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
     JAVASCRIPT
===================================================== -->

<script>


/* =====================================================
   ADD TO CART
===================================================== */

function addToCart(
    productName,
    productPrice,
    productImage
){

    let cart =
        JSON.parse(
            localStorage.getItem("freshmartCart")
        ) || [];


    let existingProduct =
        cart.find(
            item =>
            item.name === productName
        );


    if(existingProduct){

        existingProduct.quantity++;

    }

    else{

        cart.push({

            name: productName,

            price: productPrice,

            image: productImage,

            quantity: 1

        });

    }


    localStorage.setItem(
        "freshmartCart",
        JSON.stringify(cart)
    );


    updateCartCount();

    showCartMessage(productName);

}



/* =====================================================
   CART COUNT
===================================================== */

function updateCartCount(){

    let cart =
        JSON.parse(
            localStorage.getItem("freshmartCart")
        ) || [];


    let count = 0;


    cart.forEach(
        item => {

            count += item.quantity;

        }
    );


    const cartCount =
        document.getElementById(
            "cartCount"
        );


    if(cartCount){

        cartCount.textContent =
            count;

    }

}


updateCartCount();



/* =====================================================
   CART NOTIFICATION
===================================================== */

function showCartMessage(productName){

    let oldMessage =
        document.querySelector(
            ".cart-notification"
        );


    if(oldMessage){

        oldMessage.remove();

    }


    const message =
        document.createElement(
            "div"
        );


    message.className =
        "cart-notification";


    message.innerHTML = `

        <strong>
            ✓ Added to Cart
        </strong>

        <span>
            ${productName}
        </span>

        <a href="cart.php">
            View Cart →
        </a>

    `;


    document.body.appendChild(
        message
    );


    setTimeout(
        () => {

            message.classList.add(
                "show"
            );

        },
        50
    );


    setTimeout(
        () => {

            message.classList.remove(
                "show"
            );


            setTimeout(
                () => {

                    message.remove();

                },
                300
            );

        },
        3000
    );

}

</script>


</body>
</html>