<?php
/* =========================================================
   CONTACT FORM
========================================================= */

$message_sent = false;

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $subject = trim($_POST["subject"] ?? "");
    $message = trim($_POST["message"] ?? "");

    if (
        !empty($name) &&
        !empty($email) &&
        !empty($subject) &&
        !empty($message)
    ) {
        /*
         * Here you can later connect database/email functionality.
         * For now, show successful submission message.
         */
        $message_sent = true;
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>FreshMart - Contact Us</title>

    <!-- Google Font -->
    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap"
        rel="stylesheet">

    <!-- Font Awesome -->
    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: #0b0f14;
            color: #f5f7fa;
            line-height: 1.6;
            overflow-x: hidden;
        }


        /* =====================================================
           NAVBAR
        ===================================================== */

        .navbar {
            width: 100%;
            display: flex;
            justify-content: space-between;
            align-items: center;

            padding: 18px 8%;

            background: rgba(11, 15, 20, 0.96);

            border-bottom: 1px solid rgba(255, 255, 255, 0.08);

            position: sticky;
            top: 0;
            z-index: 1000;

            backdrop-filter: blur(15px);
        }


        .logo {
            display: flex;
            align-items: center;
            gap: 10px;

            font-size: 25px;
            font-weight: 700;

            color: #f5f7fa;
            text-decoration: none;
        }


        .logo-icon {
            width: 42px;
            height: 42px;

            background: linear-gradient(
                135deg,
                #24d6c5,
                #ff7f6a
            );

            border-radius: 12px;

            display: flex;
            align-items: center;
            justify-content: center;

            color: white;
            font-size: 20px;
        }


        .logo span {
            color: #24d6c5;
        }


        .nav-links {
            display: flex;
            align-items: center;
            gap: 28px;

            list-style: none;
        }


        .nav-links a {
            text-decoration: none;
            color: #b8c0cc;

            font-size: 15px;
            font-weight: 500;

            transition: 0.3s;

            position: relative;
        }


        .nav-links a:hover,
        .nav-links a.active {
            color: #24d6c5;
        }


        .nav-links a.active::after {
            content: "";

            position: absolute;

            width: 6px;
            height: 6px;

            background: #ff7f6a;

            border-radius: 50%;

            left: 50%;

            transform: translateX(-50%);

            bottom: -10px;
        }


        .nav-btn {
            text-decoration: none;

            background: #24d6c5;

            color: #071011 !important;

            padding: 10px 20px;

            border-radius: 25px;

            font-weight: 600 !important;

            transition: 0.3s;
        }


        .nav-btn:hover {
            background: #ff7f6a;

            color: white !important;

            transform: translateY(-2px);
        }


        /* =====================================================
           HERO
        ===================================================== */

        .contact-hero {
            min-height: 330px;

            display: flex;
            align-items: center;
            justify-content: center;

            text-align: center;

            padding: 80px 8%;

            background:

                radial-gradient(
                    circle at 15% 20%,
                    rgba(36, 214, 197, 0.16),
                    transparent 28%
                ),

                radial-gradient(
                    circle at 85% 80%,
                    rgba(255, 127, 106, 0.13),
                    transparent 30%
                ),

                #0b0f14;
        }


        .contact-hero-content {
            max-width: 750px;
        }


        .contact-tag {
            display: inline-flex;

            align-items: center;
            gap: 8px;

            padding: 8px 18px;

            border-radius: 30px;

            background: rgba(36, 214, 197, 0.1);

            border: 1px solid rgba(36, 214, 197, 0.25);

            color: #24d6c5;

            font-size: 13px;

            margin-bottom: 20px;
        }


        .contact-hero h1 {
            font-size: clamp(38px, 6vw, 68px);

            line-height: 1.15;

            margin-bottom: 18px;
        }


        .contact-hero h1 span {
            color: #24d6c5;
        }


        .contact-hero p {
            max-width: 650px;

            margin: auto;

            color: #aeb7c2;

            font-size: 16px;
        }


        /* =====================================================
           SUCCESS MESSAGE
        ===================================================== */

        .success-message {
            max-width: 1200px;

            margin: 30px auto 0;

            padding: 16px 22px;

            border-radius: 14px;

            background: rgba(36, 214, 197, 0.1);

            border: 1px solid rgba(36, 214, 197, 0.3);

            color: #24d6c5;

            text-align: center;

            font-size: 14px;

            animation: successFade 0.5s ease;
        }


        @keyframes successFade {

            from {
                opacity: 0;
                transform: translateY(-10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }

        }


        /* =====================================================
           CONTACT SECTION
        ===================================================== */

        .contact-section {
            padding: 70px 8% 100px;
        }


        .contact-wrapper {
            max-width: 1200px;

            margin: auto;

            display: grid;

            grid-template-columns: 0.9fr 1.1fr;

            gap: 35px;
        }


        /* =====================================================
           CONTACT INFORMATION
        ===================================================== */

        .contact-info {

            padding: 42px;

            border-radius: 25px;

            background:

                linear-gradient(
                    145deg,
                    rgba(36, 214, 197, 0.08),
                    rgba(255, 127, 106, 0.04)
                ),

                #10161d;

            border: 1px solid rgba(255, 255, 255, 0.07);

            position: relative;

            overflow: hidden;
        }


        .contact-info::before {

            content: "";

            width: 180px;
            height: 180px;

            position: absolute;

            background: rgba(36, 214, 197, 0.08);

            filter: blur(60px);

            border-radius: 50%;

            top: -60px;
            right: -50px;

            pointer-events: none;
        }


        .contact-info h2 {

            font-size: 30px;

            margin-bottom: 10px;

            position: relative;
        }


        .contact-info > p {

            color: #9da8b4;

            font-size: 14px;

            margin-bottom: 35px;

            position: relative;
        }


        /* =====================================================
           INFO ITEMS
        ===================================================== */

        .info-item {

            display: flex;

            align-items: flex-start;

            gap: 16px;

            margin-bottom: 28px;

            position: relative;
        }


        .info-icon {

            min-width: 48px;
            height: 48px;

            border-radius: 14px;

            display: flex;

            align-items: center;
            justify-content: center;

            background: rgba(36, 214, 197, 0.12);

            color: #24d6c5;

            font-size: 18px;

            transition: 0.3s;
        }


        .info-item:hover .info-icon {

            transform: translateY(-3px);

            background: #24d6c5;

            color: #071011;

            box-shadow: 0 8px 20px rgba(36, 214, 197, 0.18);
        }


        .info-text h4 {

            font-size: 15px;

            margin-bottom: 3px;
        }


        .info-text p {

            color: #aeb7c2;

            font-size: 13px;
        }


        .info-link {

            color: #aeb7c2;

            text-decoration: none;

            transition: 0.3s;
        }


        .info-link:hover {

            color: #24d6c5;
        }


        /* =====================================================
           SOCIAL
        ===================================================== */

        .social-box {

            margin-top: 35px;

            padding-top: 25px;

            border-top: 1px solid rgba(255, 255, 255, 0.08);

            position: relative;
        }


        .social-box h4 {

            margin-bottom: 15px;
        }


        .social-links {

            display: flex;

            gap: 12px;
        }


        .social-links a {

            width: 42px;
            height: 42px;

            display: flex;

            align-items: center;
            justify-content: center;

            text-decoration: none;

            border-radius: 12px;

            background: #171f28;

            color: #c5cdd6;

            transition: 0.3s;
        }


        .social-links a:hover {

            background: #24d6c5;

            color: #071011;

            transform: translateY(-4px);

            box-shadow: 0 8px 20px rgba(36, 214, 197, 0.18);
        }


        /* =====================================================
           CONTACT FORM
        ===================================================== */

        .contact-form {

            padding: 42px;

            background: #10161d;

            border-radius: 25px;

            border: 1px solid rgba(255, 255, 255, 0.07);
        }


        .contact-form h2 {

            font-size: 30px;

            margin-bottom: 8px;
        }


        .form-subtitle {

            color: #9da8b4;

            font-size: 14px;

            margin-bottom: 30px;
        }


        .form-row {

            display: grid;

            grid-template-columns: 1fr 1fr;

            gap: 18px;
        }


        .input-group {

            margin-bottom: 20px;
        }


        .input-group label {

            display: block;

            margin-bottom: 8px;

            font-size: 13px;

            color: #d7dde4;
        }


        .input-group label span {

            color: #ff7f6a;
        }


        .input-group input,
        .input-group select,
        .input-group textarea {

            width: 100%;

            padding: 14px 16px;

            border-radius: 12px;

            border: 1px solid rgba(255, 255, 255, 0.08);

            outline: none;

            background: #0b0f14;

            color: white;

            font-family: 'Poppins', sans-serif;

            font-size: 14px;

            transition: 0.3s;
        }


        .input-group input::placeholder,
        .input-group textarea::placeholder {

            color: #697583;
        }


        .input-group select {

            color: #aeb7c2;

            cursor: pointer;
        }


        .input-group option {

            background: #10161d;

            color: white;
        }


        .input-group input:focus,
        .input-group select:focus,
        .input-group textarea:focus {

            border-color: #24d6c5;

            box-shadow:
                0 0 0 4px rgba(36, 214, 197, 0.08);
        }


        .input-group textarea {

            resize: none;

            height: 140px;
        }


        .send-btn {

            width: 100%;

            border: none;

            outline: none;

            padding: 15px;

            border-radius: 13px;

            background:
                linear-gradient(
                    135deg,
                    #24d6c5,
                    #1fb7aa
                );

            color: #061010;

            font-family: 'Poppins', sans-serif;

            font-size: 15px;

            font-weight: 700;

            cursor: pointer;

            transition: 0.3s;
        }


        .send-btn i {

            margin-left: 8px;
        }


        .send-btn:hover {

            transform: translateY(-3px);

            box-shadow:
                0 12px 25px rgba(36, 214, 197, 0.18);
        }


        /* =====================================================
           QUICK HELP
        ===================================================== */

        .quick-help {

            max-width: 1200px;

            margin: 0 auto;

            padding: 0 8% 90px;
        }


        .help-heading {

            text-align: center;

            margin-bottom: 35px;
        }


        .help-heading h2 {

            font-size: 32px;

            margin-bottom: 8px;
        }


        .help-heading p {

            color: #9da8b4;

            font-size: 14px;
        }


        .help-grid {

            display: grid;

            grid-template-columns: repeat(3, 1fr);

            gap: 20px;
        }


        /* IMPORTANT:
           Entire help card is clickable
        */

        .help-card {

            display: block;

            padding: 28px;

            background: #10161d;

            border: 1px solid rgba(255, 255, 255, 0.07);

            border-radius: 20px;

            text-align: center;

            text-decoration: none;

            color: inherit;

            transition: 0.3s;

            cursor: pointer;

            position: relative;

            overflow: hidden;
        }


        .help-card::before {

            content: "";

            position: absolute;

            width: 100px;
            height: 100px;

            background: rgba(36, 214, 197, 0.07);

            border-radius: 50%;

            filter: blur(35px);

            top: -40px;

            right: -30px;

            transition: 0.3s;
        }


        .help-card:hover {

            transform: translateY(-8px);

            border-color: rgba(36, 214, 197, 0.4);

            box-shadow:
                0 15px 35px rgba(0, 0, 0, 0.25);
        }


        .help-card:hover::before {

            transform: scale(1.5);
        }


        .help-card i {

            width: 55px;
            height: 55px;

            display: inline-flex;

            align-items: center;
            justify-content: center;

            border-radius: 16px;

            background: rgba(36, 214, 197, 0.1);

            color: #24d6c5;

            font-size: 22px;

            margin-bottom: 15px;

            transition: 0.3s;
        }


        .help-card:hover i {

            transform: scale(1.08);

            background: #24d6c5;

            color: #071011;
        }


        .help-card:nth-child(2) i {

            background: rgba(255, 127, 106, 0.1);

            color: #ff7f6a;
        }


        .help-card:nth-child(2):hover i {

            background: #ff7f6a;

            color: white;
        }


        .help-card h3 {

            font-size: 17px;

            margin-bottom: 8px;
        }


        .help-card p {

            color: #98a4b0;

            font-size: 13px;

            margin-bottom: 12px;
        }


        .help-card .card-link {

            color: #24d6c5;

            font-size: 12px;

            font-weight: 600;
        }


        .help-card:nth-child(2) .card-link {

            color: #ff7f6a;
        }


        /* =====================================================
           FOOTER
        ===================================================== */

        footer {

            background: #080b0f;

            border-top: 1px solid rgba(255, 255, 255, 0.06);

            padding: 25px 8%;

            text-align: center;
        }


        footer p {

            color: #7d8793;

            font-size: 13px;
        }


        footer span {

            color: #24d6c5;
        }


        /* =====================================================
           RESPONSIVE
        ===================================================== */

        @media (max-width: 950px) {

            .nav-links {

                gap: 16px;
            }


            .contact-wrapper {

                grid-template-columns: 1fr;
            }


            .help-grid {

                grid-template-columns: 1fr;
            }

        }


        @media (max-width: 700px) {

            .navbar {

                padding: 15px 5%;
            }


            .nav-links {

                display: none;
            }


            .contact-hero {

                padding: 70px 6%;

                min-height: 300px;
            }


            .contact-section {

                padding: 50px 5% 70px;
            }


            .contact-info,
            .contact-form {

                padding: 28px 22px;
            }


            .form-row {

                grid-template-columns: 1fr;

                gap: 0;
            }


            .quick-help {

                padding: 0 5% 70px;
            }

        }

    </style>

</head>


<body>


    <!-- =====================================================
         NAVBAR
    ===================================================== -->

    <nav class="navbar">

        <a href="index.php" class="logo">

            <div class="logo-icon">
                <i class="fa-solid fa-fish"></i>
            </div>

            Fresh<span>Mart</span>

        </a>


        <ul class="nav-links">

            <li>
                <a href="index.php">Home</a>
            </li>

            <li>
                <a href="products.php">Products</a>
            </li>

            <li>
                <a href="recipes.php">Recipes</a>
            </li>

            <li>
                <a href="offers.php">Offers</a>
            </li>

            <li>
                <a href="contact.php" class="active">Contact</a>
            </li>

        </ul>


        <a href="products.php" class="nav-btn">
            Shop Now
        </a>

    </nav>



    <!-- =====================================================
         HERO
    ===================================================== -->

    <section class="contact-hero">

        <div class="contact-hero-content">

            <div class="contact-tag">

                <i class="fa-solid fa-headset"></i>

                We're Here To Help

            </div>


            <h1>

                Let's Get In <span>Touch</span>

            </h1>


            <p>

                Have a question about our fresh products, orders or recipes?
                Our FreshMart team is always happy to hear from you.

            </p>

        </div>

    </section>



    <!-- =====================================================
         SUCCESS MESSAGE
    ===================================================== -->

    <?php if ($message_sent): ?>

        <div class="success-message">

            <i class="fa-solid fa-circle-check"></i>

            &nbsp;

            Thank you, <?php echo htmlspecialchars($name); ?>!
            Your message has been received successfully.

        </div>

    <?php endif; ?>



    <!-- =====================================================
         CONTACT SECTION
    ===================================================== -->

    <section class="contact-section">

        <div class="contact-wrapper">


            <!-- ================= CONTACT INFO ================= -->

            <div class="contact-info">

                <h2>
                    Contact Information
                </h2>


                <p>

                    Reach out to us anytime.
                    We'll get back to you as soon as possible.

                </p>



                <!-- LOCATION -->

                <div class="info-item">

                    <div class="info-icon">

                        <i class="fa-solid fa-location-dot"></i>

                    </div>


                    <div class="info-text">

                        <h4>
                            Our Location
                        </h4>

                        <a
                            href="https://www.google.com/maps/search/?api=1&query=Tamil+Nadu+India"
                            target="_blank"
                            class="info-link">

                            FreshMart Store, Tamil Nadu, India

                        </a>

                    </div>

                </div>



                <!-- PHONE -->

                <div class="info-item">

                    <div class="info-icon">

                        <i class="fa-solid fa-phone"></i>

                    </div>


                    <div class="info-text">

                        <h4>
                            Call Us
                        </h4>

                        <a
                            href="tel:+919876543210"
                            class="info-link">

                            +91 98765 43210

                        </a>

                    </div>

                </div>



                <!-- EMAIL -->

                <div class="info-item">

                    <div class="info-icon">

                        <i class="fa-solid fa-envelope"></i>

                    </div>


                    <div class="info-text">

                        <h4>
                            Email Us
                        </h4>

                        <a
                            href="mailto:support@freshmart.com"
                            class="info-link">

                            support@freshmart.com

                        </a>

                    </div>

                </div>



                <!-- WORKING HOURS -->

                <div class="info-item">

                    <div class="info-icon">

                        <i class="fa-solid fa-clock"></i>

                    </div>


                    <div class="info-text">

                        <h4>
                            Working Hours
                        </h4>

                        <p>
                            Monday - Sunday : 8:00 AM - 9:00 PM
                        </p>

                    </div>

                </div>



                <!-- ================= SOCIAL ================= -->

                <div class="social-box">

                    <h4>
                        Follow FreshMart
                    </h4>


                    <div class="social-links">


                        <a
                            href="https://www.instagram.com/"
                            target="_blank"
                            aria-label="Instagram">

                            <i class="fa-brands fa-instagram"></i>

                        </a>


                        <a
                            href="https://www.facebook.com/"
                            target="_blank"
                            aria-label="Facebook">

                            <i class="fa-brands fa-facebook-f"></i>

                        </a>


                        <a
                            href="https://x.com/"
                            target="_blank"
                            aria-label="X">

                            <i class="fa-brands fa-x-twitter"></i>

                        </a>


                        <a
                            href="https://www.youtube.com/"
                            target="_blank"
                            aria-label="YouTube">

                            <i class="fa-brands fa-youtube"></i>

                        </a>


                    </div>

                </div>

            </div>



            <!-- ================= CONTACT FORM ================= -->

            <div class="contact-form">

                <h2>
                    Send Us a Message
                </h2>


                <p class="form-subtitle">

                    Fill out the form and our team will contact you soon.

                </p>



                <form
                    action="contact.php"
                    method="POST">


                    <!-- NAME + EMAIL -->

                    <div class="form-row">


                        <div class="input-group">

                            <label>
                                Your Name <span>*</span>
                            </label>


                            <input
                                type="text"
                                name="name"
                                placeholder="Enter your name"
                                value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>"
                                required>

                        </div>



                        <div class="input-group">

                            <label>
                                Email Address <span>*</span>
                            </label>


                            <input
                                type="email"
                                name="email"
                                placeholder="Enter your email"
                                value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"
                                required>

                        </div>

                    </div>



                    <!-- PHONE + SUBJECT -->

                    <div class="form-row">


                        <div class="input-group">

                            <label>
                                Phone Number
                            </label>


                            <input
                                type="tel"
                                name="phone"
                                placeholder="Enter phone number"
                                value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>">

                        </div>



                        <div class="input-group">

                            <label>
                                Select Subject <span>*</span>
                            </label>


                            <select
                                name="subject"
                                required>

                                <option value="">
                                    Choose a subject
                                </option>

                                <option value="Product Enquiry">
                                    Product Enquiry
                                </option>

                                <option value="Order Related">
                                    Order Related
                                </option>

                                <option value="Recipe Help">
                                    Recipe Help
                                </option>

                                <option value="Offers & Discounts">
                                    Offers & Discounts
                                </option>

                                <option value="Other">
                                    Other
                                </option>

                            </select>

                        </div>

                    </div>



                    <!-- MESSAGE -->

                    <div class="input-group">

                        <label>
                            Your Message <span>*</span>
                        </label>


                        <textarea
                            name="message"
                            placeholder="Write your message here..."
                            required><?php echo htmlspecialchars($_POST['message'] ?? ''); ?></textarea>

                    </div>



                    <!-- BUTTON -->

                    <button
                        type="submit"
                        class="send-btn">

                        Send Message

                        <i class="fa-solid fa-paper-plane"></i>

                    </button>


                </form>

            </div>


        </div>

    </section>



    <!-- =====================================================
         QUICK HELP
    ===================================================== -->

    <section class="quick-help">


        <div class="help-heading">

            <h2>
                How Can We Help You?
            </h2>


            <p>
                Choose a topic and get the support you need.
            </p>

        </div>



        <div class="help-grid">


            <!-- PRODUCT CARD -->

            <a
                href="products.php"
                class="help-card">

                <i class="fa-solid fa-box"></i>


                <h3>
                    Product Questions
                </h3>


                <p>

                    Need information about our
                    fresh meat, seafood or product quality?

                </p>


                <span class="card-link">
                    View Products
                    <i class="fa-solid fa-arrow-right"></i>
                </span>

            </a>



            <!-- RECIPE CARD -->

            <a
                href="recipes.php"
                class="help-card">

                <i class="fa-solid fa-utensils"></i>


                <h3>
                    Recipe Support
                </h3>


                <p>

                    Explore delicious recipes and
                    learn how to cook your favourite dishes.

                </p>


                <span class="card-link">

                    Explore Recipes
                    <i class="fa-solid fa-arrow-right"></i>

                </span>

            </a>



            <!-- OFFERS CARD -->

            <a
                href="offers.php"
                class="help-card">

                <i class="fa-solid fa-tags"></i>


                <h3>
                    Offers & Orders
                </h3>


                <p>

                    Have questions about discounts,
                    offers or your orders?

                </p>


                <span class="card-link">

                    View Offers
                    <i class="fa-solid fa-arrow-right"></i>

                </span>

            </a>


        </div>

    </section>



    <!-- =====================================================
         FOOTER
    ===================================================== -->

    <footer>

        <p>

            © 2026
            <span>FreshMart</span>
            — Freshness You Can Trust.

        </p>

    </footer>


</body>

</html>