<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>FreshMart | Checkout</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">
        <link rel="stylesheet" href="css/style.css">

    <style>

        /* =====================================================
           RESET
        ===================================================== */

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: "Poppins", sans-serif;
            background: #0b0f14;
            color: #f5f7fa;
            overflow-x: hidden;
        }


        /* =====================================================
           NAVBAR
        ===================================================== */

        .navbar {
            width: 100%;
            padding: 18px 50px;

            display: flex;
            align-items: center;
            justify-content: space-between;

            background: rgba(10, 14, 20, 0.96);

            border-bottom: 1px solid rgba(46, 211, 202, 0.15);

            position: sticky;
            top: 0;
            z-index: 1000;

            backdrop-filter: blur(15px);
        }


        /* LOGO */

        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .logo-icon {
            font-size: 35px;
        }

        .logo-text h1 {
            font-size: 30px;
            font-weight: 700;
            line-height: 1;
        }

        .logo-text h1 span {
            color: #2ed3ca;
        }

        .logo-text p {
            font-size: 10px;
            color: #82919e;
            letter-spacing: 2px;
            margin-top: 5px;
        }


        /* NAV LINKS */

        .navbar nav {
            display: flex;
            align-items: center;
            gap: 25px;
        }

        .navbar nav a {
            position: relative;

            text-decoration: none;
            color: #dce4e8;

            font-size: 14px;
            font-weight: 500;

            transition: 0.3s ease;
        }

        .navbar nav a:hover,
        .navbar nav a.active {
            color: #2ed3ca;
        }

        .navbar nav a::after {
            content: "";

            position: absolute;
            left: 0;
            bottom: -7px;

            width: 0;
            height: 2px;

            background: #2ed3ca;

            transition: 0.3s ease;
        }

        .navbar nav a:hover::after,
        .navbar nav a.active::after {
            width: 100%;
        }


        /* NAV BUTTONS */

        .nav-buttons {
            display: flex;
            gap: 10px;
        }

        .login-btn,
        .cart-btn {
            text-decoration: none;

            padding: 10px 17px;

            border-radius: 25px;

            font-size: 13px;
            font-weight: 600;

            transition: 0.3s ease;
        }

        .login-btn {
            color: #fff;
            border: 1px solid rgba(255,255,255,0.2);
        }

        .login-btn:hover {
            background: #182029;
            transform: translateY(-2px);
        }

        .cart-btn {
            color: white;

            background: linear-gradient(
                135deg,
                #2ed3ca,
                #ff8f7a
            );
        }

        .cart-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(46,211,202,0.25);
        }

        .cart-btn span {
            background: white;
            color: #111;

            padding: 2px 7px;

            border-radius: 50%;

            margin-left: 5px;

            font-size: 11px;
        }


        /* =====================================================
           CHECKOUT PAGE
        ===================================================== */

        .checkout-page {

            min-height: 85vh;

            padding: 55px 7% 80px;

            background:

                radial-gradient(
                    circle at 10% 10%,
                    rgba(46,211,202,0.07),
                    transparent 35%
                ),

                radial-gradient(
                    circle at 90% 80%,
                    rgba(255,143,122,0.05),
                    transparent 30%
                ),

                #0b0f14;
        }


        /* HEADING */

        .checkout-heading {
            text-align: center;

            margin-bottom: 45px;
        }

        .checkout-heading span {
            display: inline-block;

            color: #2ed3ca;

            font-size: 12px;
            font-weight: 600;

            letter-spacing: 2px;

            margin-bottom: 8px;
        }

        .checkout-heading h2 {
            font-size: 36px;
            font-weight: 700;

            color: #ffffff;

            margin-bottom: 8px;
        }

        .checkout-heading h2 b {
            color: #2ed3ca;
        }

        .checkout-heading p {
            color: #8997a3;
            font-size: 14px;
        }


        /* =====================================================
           MAIN CHECKOUT LAYOUT
        ===================================================== */

        .checkout-container {

            max-width: 1150px;

            margin: auto;

            display: grid;

            grid-template-columns: 1.5fr 0.8fr;

            gap: 30px;

            align-items: start;
        }


        /* =====================================================
           CHECKOUT BOX
        ===================================================== */

        .checkout-box {

            background: linear-gradient(
                145deg,
                #111820,
                #0d1319
            );

            border: 1px solid rgba(255,255,255,0.07);

            border-radius: 20px;

            padding: 30px;

            box-shadow:
                0 12px 35px rgba(0,0,0,0.4);
        }

        .checkout-box h3 {

            font-size: 21px;

            color: #ffffff;

            margin-bottom: 25px;
        }


        /* =====================================================
           FORM
        ===================================================== */

        .form-row {

            display: grid;

            grid-template-columns: 1fr 1fr;

            gap: 18px;

            margin-bottom: 18px;
        }

        .form-group {

            display: flex;

            flex-direction: column;

            gap: 7px;
        }

        .form-group.full {
            margin-bottom: 18px;
        }

        .form-group label {

            color: #cbd5db;

            font-size: 13px;

            font-weight: 500;
        }

        .form-group input,
        .form-group textarea,
        .form-group select {

            width: 100%;

            padding: 13px 15px;

            border-radius: 10px;

            border: 1px solid rgba(255,255,255,0.09);

            background: #0a0f14;

            color: #ffffff;

            font-family: "Poppins", sans-serif;

            font-size: 13px;

            outline: none;

            transition: 0.3s ease;
        }

        .form-group input:focus,
        .form-group textarea:focus,
        .form-group select:focus {

            border-color: #2ed3ca;

            box-shadow:
                0 0 0 3px rgba(46,211,202,0.08);
        }

        .form-group textarea {

            min-height: 90px;

            resize: vertical;
        }

        .form-group select option {

            background: #111820;

            color: white;
        }


        /* =====================================================
           PAYMENT METHODS
        ===================================================== */

        .payment-title {

            margin-top: 25px;

            margin-bottom: 15px;

            color: #ffffff;

            font-size: 16px;

            font-weight: 600;
        }

        .payment-options {

            display: grid;

            grid-template-columns: repeat(3, 1fr);

            gap: 12px;
        }

        .payment-option {

            position: relative;
        }

        .payment-option input {

            position: absolute;

            opacity: 0;
        }

        .payment-option label {

            display: flex;

            align-items: center;

            justify-content: center;

            gap: 7px;

            min-height: 55px;

            padding: 10px;

            border-radius: 12px;

            border: 1px solid rgba(255,255,255,0.08);

            background: #0a0f14;

            color: #cbd5db;

            font-size: 12px;

            cursor: pointer;

            transition: 0.3s ease;

            text-align: center;
        }

        .payment-option label:hover {

            border-color: rgba(46,211,202,0.35);

            color: #2ed3ca;
        }

        .payment-option input:checked + label {

            border-color: #2ed3ca;

            background: rgba(46,211,202,0.08);

            color: #2ed3ca;

            box-shadow:
                0 0 15px rgba(46,211,202,0.08);
        }


        /* =====================================================
           PLACE ORDER BUTTON
        ===================================================== */

        .place-order-btn {

            width: 100%;

            margin-top: 28px;

            padding: 15px;

            border: none;

            border-radius: 12px;

            background: linear-gradient(
                135deg,
                #2ed3ca,
                #ff8f7a
            );

            color: #ffffff;

            font-family: "Poppins", sans-serif;

            font-size: 15px;

            font-weight: 600;

            cursor: pointer;

            transition: 0.3s ease;
        }

        .place-order-btn:hover {

            transform: translateY(-3px);

            box-shadow:
                0 12px 30px rgba(46,211,202,0.22);
        }


        /* =====================================================
           ORDER SUMMARY
        ===================================================== */

        .order-summary {

            background: linear-gradient(
                145deg,
                #111820,
                #0d1319
            );

            border: 1px solid rgba(46,211,202,0.12);

            border-radius: 20px;

            padding: 28px;

            box-shadow:
                0 12px 35px rgba(0,0,0,0.4);

            position: sticky;

            top: 100px;
        }

        .order-summary h3 {

            color: #ffffff;

            font-size: 21px;

            margin-bottom: 20px;
        }


        /* ORDER PRODUCTS */

        .order-products {

            max-height: 310px;

            overflow-y: auto;

            margin-bottom: 18px;

            padding-right: 5px;
        }

        .order-products::-webkit-scrollbar {

            width: 4px;
        }

        .order-products::-webkit-scrollbar-thumb {

            background: #2ed3ca;

            border-radius: 10px;
        }

        .summary-product {

            display: flex;

            align-items: center;

            gap: 12px;

            padding: 12px 0;

            border-bottom: 1px solid rgba(255,255,255,0.06);
        }

        .summary-product img {

            width: 55px;
            height: 55px;

            object-fit: cover;

            border-radius: 10px;

            border: 1px solid rgba(255,255,255,0.08);
        }

        .summary-product-info {

            flex: 1;
        }

        .summary-product-info h4 {

            color: #ffffff;

            font-size: 13px;

            font-weight: 500;

            margin-bottom: 3px;
        }

        .summary-product-info p {

            color: #8997a3;

            font-size: 11px;
        }

        .summary-product-price {

            color: #2ed3ca;

            font-size: 13px;

            font-weight: 600;
        }


        /* SUMMARY ROWS */

        .summary-row {

            display: flex;

            justify-content: space-between;

            align-items: center;

            padding: 9px 0;

            color: #8997a3;

            font-size: 13px;
        }

        .summary-row span:last-child {

            color: #dce4e8;

            font-weight: 500;
        }

        .summary-line {

            height: 1px;

            background: rgba(255,255,255,0.08);

            margin: 10px 0;
        }

        .total-row {

            color: #ffffff;

            font-size: 17px;

            font-weight: 700;

            padding-top: 15px;
        }

        .total-row span:last-child {

            color: #2ed3ca;

            font-size: 22px;
        }


        /* EMPTY CART */

        .empty-checkout {

            display: none;

            text-align: center;

            max-width: 650px;

            margin: 40px auto;

            padding: 60px 30px;

            background: #111820;

            border: 1px solid rgba(255,255,255,0.07);

            border-radius: 20px;
        }

        .empty-checkout .icon {

            font-size: 60px;

            margin-bottom: 15px;
        }

        .empty-checkout h3 {

            font-size: 24px;

            margin-bottom: 8px;
        }

        .empty-checkout p {

            color: #8997a3;

            margin-bottom: 25px;
        }

        .shop-btn {

            display: inline-block;

            padding: 12px 22px;

            border-radius: 10px;

            background: linear-gradient(
                135deg,
                #2ed3ca,
                #ff8f7a
            );

            color: white;

            text-decoration: none;

            font-size: 13px;

            font-weight: 600;
        }


        /* =====================================================
           SUCCESS MESSAGE
        ===================================================== */

        .success-message {

            display: none;

            text-align: center;

            padding: 35px 20px;

            margin-top: 20px;

            background: rgba(46,211,202,0.07);

            border: 1px solid rgba(46,211,202,0.2);

            border-radius: 15px;
        }

        .success-icon {

            width: 60px;

            height: 60px;

            margin: 0 auto 15px;

            display: flex;

            align-items: center;

            justify-content: center;

            border-radius: 50%;

            background: #2ed3ca;

            color: #071014;

            font-size: 28px;

            font-weight: 700;
        }

        .success-message h3 {

            color: #ffffff;

            margin-bottom: 7px;
        }

        .success-message p {

            color: #8997a3;

            font-size: 13px;
        }


        /* =====================================================
           FOOTER
        ===================================================== */

        .footer {

            background: #080c11;

            border-top: 1px solid rgba(46,211,202,0.12);

            padding-top: 45px;
        }

        .footer-content {

            max-width: 1150px;

            margin: auto;

            padding: 0 30px 35px;

            display: grid;

            grid-template-columns: 1fr 1fr 1fr;

            gap: 40px;
        }

        .footer-brand h2 {

            font-size: 25px;

            margin-bottom: 8px;
        }

        .footer-brand h2 span {

            color: #2ed3ca;
        }

        .footer-brand p {

            color: #8997a3;

            font-size: 13px;
        }

        .footer-links {

            display: flex;

            flex-direction: column;

            gap: 9px;
        }

        .footer-links a {

            color: #8997a3;

            text-decoration: none;

            font-size: 13px;

            transition: 0.3s ease;
        }

        .footer-links a:hover {

            color: #2ed3ca;
        }

        .footer-contact {

            display: flex;

            flex-direction: column;

            gap: 9px;
        }

        .footer-contact p {

            color: #8997a3;

            font-size: 13px;
        }

        .footer-bottom {

            text-align: center;

            padding: 18px;

            border-top: 1px solid rgba(255,255,255,0.05);
        }

        .footer-bottom p {

            color: #66737d;

            font-size: 12px;
        }

        .footer-bottom span {

            color: #2ed3ca;
        }


        /* =====================================================
           RESPONSIVE
        ===================================================== */

        @media(max-width: 900px) {

            .navbar {

                padding: 16px 25px;

                flex-wrap: wrap;

                gap: 15px;
            }

            .navbar nav {

                order: 3;

                width: 100%;

                justify-content: center;

                flex-wrap: wrap;

                gap: 15px;
            }

            .checkout-container {

                grid-template-columns: 1fr;
            }

            .order-summary {

                position: static;
            }

            .footer-content {

                grid-template-columns: 1fr;
            }

        }


        @media(max-width: 600px) {

            .navbar {

                padding: 15px;
            }

            .logo-text h1 {

                font-size: 25px;
            }

            .logo-icon {

                font-size: 28px;
            }

            .nav-buttons {

                width: 100%;

                justify-content: center;
            }

            .checkout-page {

                padding: 40px 15px 60px;
            }

            .checkout-heading h2 {

                font-size: 28px;
            }

            .checkout-box,
            .order-summary {

                padding: 22px;
            }

            .form-row {

                grid-template-columns: 1fr;
            }

            .payment-options {

                grid-template-columns: 1fr;
            }

            .footer-content {

                padding: 0 20px 30px;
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

        <a href="offers.php">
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
     CHECKOUT
===================================================== -->

<section class="checkout-page">


    <div class="checkout-heading">

        <span>
            SECURE CHECKOUT
        </span>

        <h2>
            Complete Your <b>Order</b>
        </h2>

        <p>
            Enter your delivery details and choose your payment method.
        </p>

    </div>



    <!-- EMPTY CART -->

    <div
        id="emptyCheckout"
        class="empty-checkout">

        <div class="icon">
            🛒
        </div>

        <h3>
            Your cart is empty
        </h3>

        <p>
            Add some fresh products before proceeding to checkout.
        </p>

        <a
            href="products.php"
            class="shop-btn">

            🛍️ Shop Products

        </a>

    </div>



    <!-- CHECKOUT CONTAINER -->

    <div
        id="checkoutContainer"
        class="checkout-container">


        <!-- =================================================
             CUSTOMER DETAILS
        ================================================== -->

        <div class="checkout-box">

            <h3>
                📦 Delivery Details
            </h3>


            <form id="checkoutForm">


                <div class="form-row">

                    <div class="form-group">

                        <label>
                            Full Name
                        </label>

                        <input
                            type="text"
                            id="fullName"
                            placeholder="Enter your full name"
                            required>

                    </div>


                    <div class="form-group">

                        <label>
                            Mobile Number
                        </label>

                        <input
                            type="tel"
                            id="phone"
                            placeholder="Enter mobile number"
                            maxlength="10"
                            required>

                    </div>

                </div>



                <div class="form-group full">

                    <label>
                        Email Address
                    </label>

                    <input
                        type="email"
                        id="email"
                        placeholder="Enter your email address"
                        required>

                </div>



                <div class="form-group full">

                    <label>
                        Delivery Address
                    </label>

                    <textarea
                        id="address"
                        placeholder="Enter your complete delivery address"
                        required></textarea>

                </div>



                <div class="form-row">

                    <div class="form-group">

                        <label>
                            District
                        </label>

                        <select
                            id="district"
                            required>

                            <option value="">
                                Select District
                            </option>

                            <option>Ariyalur</option>
                            <option>Chengalpattu</option>
                            <option>Chennai</option>
                            <option>Coimbatore</option>
                            <option>Cuddalore</option>
                            <option>Dharmapuri</option>
                            <option>Dindigul</option>
                            <option>Erode</option>
                            <option>Kallakurichi</option>
                            <option>Kancheepuram</option>
                            <option>Karur</option>
                            <option>Krishnagiri</option>
                            <option>Madurai</option>
                            <option>Mayiladuthurai</option>
                            <option>Nagapattinam</option>
                            <option>Kanniyakumari</option>
                            <option>Namakkal</option>
                            <option>Perambalur</option>
                            <option>Pudukkottai</option>
                            <option>Ramanathapuram</option>
                            <option>Ranipet</option>
                            <option>Salem</option>
                            <option>Sivaganga</option>
                            <option>Tenkasi</option>
                            <option>Thanjavur</option>
                            <option>Theni</option>
                            <option>Thoothukudi</option>
                            <option>Tiruchirappalli</option>
                            <option>Tirunelveli</option>
                            <option>Tirupathur</option>
                            <option>Tiruppur</option>
                            <option>Tiruvallur</option>
                            <option>Tiruvannamalai</option>
                            <option>Tiruvarur</option>
                            <option>Vellore</option>
                            <option>Viluppuram</option>
                            <option>Virudhunagar</option>
                            <option>The Nilgiris</option>

                        </select>

                    </div>


                    <div class="form-group">

                        <label>
                            Pincode
                        </label>

                        <input
                            type="text"
                            id="pincode"
                            placeholder="Enter pincode"
                            maxlength="6"
                            required>

                    </div>

                </div>



                <!-- PAYMENT -->

                <div class="payment-title">
                    💳 Payment Method
                </div>


                <div class="payment-options">


                    <div class="payment-option">

                        <input
                            type="radio"
                            name="payment"
                            id="cod"
                            value="Cash on Delivery"
                            checked>

                        <label for="cod">
                            💵 Cash on Delivery
                        </label>

                    </div>


                    <div class="payment-option">

                        <input
                            type="radio"
                            name="payment"
                            id="upi"
                            value="UPI Payment">

                        <label for="upi">
                            📱 UPI Payment
                        </label>

                    </div>


                    <div class="payment-option">

                        <input
                            type="radio"
                            name="payment"
                            id="card"
                            value="Card Payment">

                        <label for="card">
                            💳 Card Payment
                        </label>

                    </div>


                </div>



                <button
                    type="submit"
                    class="place-order-btn">

                    Place Order →
                    
                </button>


            </form>


            <!-- SUCCESS -->

            <div
                id="successMessage"
                class="success-message">

                <div class="success-icon">
                    ✓
                </div>

                <h3>
                    Order Placed Successfully!
                </h3>

                <p>
                    Thank you for shopping with FreshMart.
                    Your fresh products will be delivered soon.
                </p>

            </div>


        </div>



        <!-- =================================================
             ORDER SUMMARY
        ================================================== -->

        <div class="order-summary">

            <h3>
                🛒 Order Summary
            </h3>


            <div
                id="orderProducts"
                class="order-products">

            </div>


            <div class="summary-row">

                <span>
                    Subtotal
                </span>

                <span id="checkoutSubtotal">
                    ₹0
                </span>

            </div>


            <div class="summary-row">

                <span>
                    Delivery
                </span>

                <span id="checkoutDelivery">
                    ₹40
                </span>

            </div>


            <div class="summary-line"></div>


            <div class="summary-row total-row">

                <span>
                    Total
                </span>

                <span id="checkoutTotal">
                    ₹0
                </span>

            </div>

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
   LOAD CART
===================================================== */

function loadCheckoutCart() {

    let cart =
        JSON.parse(
            localStorage.getItem("freshmartCart")
        ) || [];


    const cartCount =
        document.getElementById("cartCount");

    const checkoutContainer =
        document.getElementById("checkoutContainer");

    const emptyCheckout =
        document.getElementById("emptyCheckout");

    const orderProducts =
        document.getElementById("orderProducts");


    /* CART COUNT */

    let totalQuantity = 0;

    cart.forEach(item => {

        totalQuantity += item.quantity;

    });

    cartCount.textContent = totalQuantity;


    /* EMPTY CART */

    if (cart.length === 0) {

        checkoutContainer.style.display = "none";

        emptyCheckout.style.display = "block";

        return;

    }


    checkoutContainer.style.display = "grid";

    emptyCheckout.style.display = "none";


    /* PRODUCTS */

    orderProducts.innerHTML = "";


    let subtotal = 0;


    cart.forEach(item => {

        const itemTotal =
            item.price * item.quantity;


        subtotal += itemTotal;


        const product =
            document.createElement("div");

        product.className =
            "summary-product";


        product.innerHTML = `

            <img
                src="${item.image}"
                alt="${item.name}"
            >

            <div class="summary-product-info">

                <h4>
                    ${item.name}
                </h4>

                <p>
                    ₹${item.price} × ${item.quantity}
                </p>

            </div>

            <div class="summary-product-price">

                ₹${itemTotal}

            </div>

        `;


        orderProducts.appendChild(product);

    });


    /* SUMMARY */

    const delivery =
        subtotal > 0 ? 40 : 0;


    const total =
        subtotal + delivery;


    document.getElementById(
        "checkoutSubtotal"
    ).textContent =
        "₹" + subtotal;


    document.getElementById(
        "checkoutDelivery"
    ).textContent =
        "₹" + delivery;


    document.getElementById(
        "checkoutTotal"
    ).textContent =
        "₹" + total;

}



/* =====================================================
   PLACE ORDER
===================================================== */

document
    .getElementById("checkoutForm")
    .addEventListener(
        "submit",
        function(event) {

            event.preventDefault();


            let cart =
                JSON.parse(
                    localStorage.getItem("freshmartCart")
                ) || [];


            if (cart.length === 0) {

                alert(
                    "Your cart is empty!"
                );

                return;

            }


            /* PHONE VALIDATION */

            const phone =
                document.getElementById(
                    "phone"
                ).value.trim();


            if (
                !/^[6-9][0-9]{9}$/.test(phone)
            ) {

                alert(
                    "Please enter a valid 10-digit mobile number."
                );

                return;

            }


            /* PINCODE VALIDATION */

            const pincode =
                document.getElementById(
                    "pincode"
                ).value.trim();


            if (
                !/^[0-9]{6}$/.test(pincode)
            ) {

                alert(
                    "Please enter a valid 6-digit pincode."
                );

                return;

            }


            /* PAYMENT */

            const payment =
                document.querySelector(
                    'input[name="payment"]:checked'
                ).value;


            /* CUSTOMER */

            const customerName =
                document.getElementById(
                    "fullName"
                ).value.trim();


            const district =
                document.getElementById(
                    "district"
                ).value;


            /* SUCCESS */

            document.getElementById(
                "checkoutForm"
            ).style.display = "none";


            document.getElementById(
                "successMessage"
            ).style.display = "block";


            /* CLEAR CART */

            localStorage.removeItem(
                "freshmartCart"
            );


            document.getElementById(
                "cartCount"
            ).textContent = "0";


            /* SUCCESS ALERT */

            setTimeout(
                function() {

                    alert(
                        "Thank you " +
                        customerName +
                        "! Your FreshMart order for " +
                        district +
                        " has been placed successfully.\n\n" +
                        "Payment: " +
                        payment
                    );

                },
                300
            );

        }
    );



/* =====================================================
   LOAD PAGE
===================================================== */

loadCheckoutCart();


</script>


</body>
</html>