<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>FreshMart | Recipes</title>

    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/footer.css">
    <link rel="stylesheet" href="css/recipe.css">

    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
<link rel="stylesheet" href="css/style.css">
    <style>

        /* =====================================================
           VIEW RECIPE BUTTON
           Same style as the All filter button
        ===================================================== */

        .recipe-view-btn {

            display: inline-flex !important;

            align-items: center;

            justify-content: center;

            padding: 11px 24px !important;

            margin-top: 15px;

            border-radius: 30px !important;

            border: 1px solid rgba(0, 210, 200, 0.45) !important;

            background: linear-gradient(
                135deg,
                #38c9bd,
                #f0a58f
            ) !important;

            color: #ffffff !important;

            text-decoration: none !important;

            font-family: 'Poppins', sans-serif;

            font-size: 14px;

            font-weight: 600;

            line-height: normal;

            box-shadow:
                0 8px 25px rgba(0, 190, 180, 0.18);

            transition: all 0.3s ease;

        }


        .recipe-view-btn:hover {

            transform: translateY(-3px);

            box-shadow:
                0 10px 30px rgba(0, 200, 190, 0.35);

            filter: brightness(1.08);

        }


        /* Make sure card content has enough space */

        .recipe-card .product-info {

            padding-bottom: 22px;

        }


        /* =====================================================
           RECIPE IMAGE
        ===================================================== */

        .recipe-card img {

            width: 100%;

            height: 230px;

            object-fit: cover;

            display: block;

        }


        /* =====================================================
           SMALL ARROW IN BUTTON
        ===================================================== */

        .recipe-view-btn::after {

            content: " →";

            margin-left: 5px;

            font-size: 16px;

            transition: 0.3s;

        }


        .recipe-view-btn:hover::after {

            margin-left: 9px;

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

            <a href="recipes.php" class="active">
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

            <a href="login.php" class="login-btn">
                👤 Login
            </a>

            <a href="cart.php" class="cart-btn">
                🛒 Cart
                <span>0</span>
            </a>

        </div>

    </header>



    <!-- =====================================================
         RECIPE BANNER
    ===================================================== -->

    <section class="products-banner">

        <div class="banner-overlay"></div>

        <div class="banner-content">

            <h2>
                Delicious Fresh Recipes
            </h2>

            <p>
                Cook restaurant-style dishes at home with FreshMart ingredients.
            </p>

        </div>

    </section>



    <!-- =====================================================
         SEARCH
    ===================================================== -->

    <section class="recipe-search">

        <input
            type="text"
            id="recipeSearch"
            placeholder="Search recipes...">

    </section>



    <!-- =====================================================
         FILTER BUTTONS
    ===================================================== -->

    <section class="product-filter">

        <button
            class="filter-btn active"
            data-filter="all">

            All

        </button>


        <button
            class="filter-btn"
            data-filter="chicken">

            Chicken

        </button>


        <button
            class="filter-btn"
            data-filter="mutton">

            Mutton

        </button>


        <button
            class="filter-btn"
            data-filter="fish">

            Fish

        </button>


        <button
            class="filter-btn"
            data-filter="seafood">

            Seafood

        </button>

    </section>



    <!-- =====================================================
         RECIPES GRID
    ===================================================== -->

    <section class="products-section">

        <div class="products-grid">


            <!-- =================================================
                 1. CHICKEN PEPPER FRY
            ================================================= -->

            <div class="product-card recipe-card chicken">

                <img
                    src="images/chicken_pepper_fry.jpg"
                    alt="Chicken Pepper Fry">

                <div class="product-info">

                    <h3>
                        Chicken Pepper Fry
                    </h3>

                    <p>
                        Spicy South Indian chicken fry with black pepper.
                    </p>

                    <a
                        href="recipe-details.php?recipe=Chicken%20Pepper%20Fry"
                        class="recipe-view-btn">

                        View Recipe

                    </a>

                </div>

            </div>



            <!-- =================================================
                 2. CHICKEN BIRYANI
            ================================================= -->

            <div class="product-card recipe-card chicken">

                <img
                    src="images/chicken_biryani.jpg"
                    alt="Chicken Biryani">

                <div class="product-info">

                    <h3>
                        Chicken Biryani
                    </h3>

                    <p>
                        Fragrant homemade chicken biryani recipe.
                    </p>

                    <a
                        href="recipe-details.php?recipe=Chicken%20Biryani"
                        class="recipe-view-btn">

                        View Recipe

                    </a>

                </div>

            </div>



            <!-- =================================================
                 3. MUTTON CURRY
            ================================================= -->

            <div class="product-card recipe-card mutton">

                <img
                    src="images/mutton_curry.jpg"
                    alt="Mutton Curry">

                <div class="product-info">

                    <h3>
                        Mutton Curry
                    </h3>

                    <p>
                        Rich and flavorful traditional mutton curry.
                    </p>

                    <a
                        href="recipe-details.php?recipe=Mutton%20Curry"
                        class="recipe-view-btn">

                        View Recipe

                    </a>

                </div>

            </div>



            <!-- =================================================
                 4. MUTTON CHUKKA
            ================================================= -->

            <div class="product-card recipe-card mutton">

                <img
                    src="images/mutton_chukka.jpg"
                    alt="Mutton Chukka">

                <div class="product-info">

                    <h3>
                        Mutton Chukka
                    </h3>

                    <p>
                        Dry roasted spicy mutton chukka recipe.
                    </p>

                    <a
                        href="recipe-details.php?recipe=Mutton%20Chukka"
                        class="recipe-view-btn">

                        View Recipe

                    </a>

                </div>

            </div>



            <!-- =================================================
                 5. FISH FRY
            ================================================= -->

            <div class="product-card recipe-card fish">

                <img
                    src="images/fish_fry.jpg"
                    alt="Fish Fry">

                <div class="product-info">

                    <h3>
                        Fish Fry
                    </h3>

                    <p>
                        Crispy masala fish fry in South Indian style.
                    </p>

                    <a
                        href="recipe-details.php?recipe=Fish%20Fry"
                        class="recipe-view-btn">

                        View Recipe

                    </a>

                </div>

            </div>



            <!-- =================================================
                 6. FISH CURRY
            ================================================= -->

            <div class="product-card recipe-card fish">

                <img
                    src="images/fish_curry.jpg"
                    alt="Fish Curry">

                <div class="product-info">

                    <h3>
                        Fish Curry
                    </h3>

                    <p>
                        Tangy and spicy fish curry with coconut flavor.
                    </p>

                    <a
                        href="recipe-details.php?recipe=Fish%20Curry"
                        class="recipe-view-btn">

                        View Recipe

                    </a>

                </div>

            </div>



            <!-- =================================================
                 7. PRAWN MASALA
            ================================================= -->

            <div class="product-card recipe-card seafood">

                <img
                    src="images/prawn_masala.jpg"
                    alt="Prawn Masala">

                <div class="product-info">

                    <h3>
                        Prawn Masala
                    </h3>

                    <p>
                        Quick and tasty prawn masala recipe.
                    </p>

                    <a
                        href="recipe-details.php?recipe=Prawn%20Masala"
                        class="recipe-view-btn">

                        View Recipe

                    </a>

                </div>

            </div>



            <!-- =================================================
                 8. SEAFOOD SOUP
            ================================================= -->

            <div class="product-card recipe-card seafood">

                <img
                    src="images/seafood_soup.jpg"
                    alt="Seafood Soup">

                <div class="product-info">

                    <h3>
                        Seafood Soup
                    </h3>

                    <p>
                        Healthy mixed seafood soup recipe.
                    </p>

                    <a
                        href="recipe-details.php?recipe=Seafood%20Soup"
                        class="recipe-view-btn">

                        View Recipe

                    </a>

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
         JAVASCRIPT
    ===================================================== -->

    <script src="js/recipe.js"></script>


</body>

</html>