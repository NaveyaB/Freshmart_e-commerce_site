<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>FreshMart | Premium Fresh Products</title>

    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/footer.css">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">

</head>

<body>

<!-- =====================================================
     NAVBAR
===================================================== -->

<header class="navbar">

    <div class="logo">

        <div class="logo-icon">🐟</div>

        <div class="logo-text">
            <h1><span>Fresh</span>Mart</h1>
            <p>FRESHNESS YOU CAN TRUST</p>
        </div>

    </div>


    <nav>

        <a href="index.php">🏠 Home</a>

        <a href="products.php" class="active">Products</a>

        <a href="recipes.php">Recipes</a>

        <a href="offers.php">Offers</a>

        <a href="contact.php">Contact</a>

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

            <span id="cartCount">0</span>

        </a>

    </div>

</header>


<!-- =====================================================
     PREMIUM PRODUCTS HERO
===================================================== -->

<section class="products-banner">

    <div class="banner-overlay"></div>

    <div class="banner-content">

        <span class="premium-badge">
            ✦ PREMIUM FRESHNESS
        </span>

        <h2>
            Fresh Products,<br>
            <span>Delivered Better.</span>
        </h2>

        <p>
            Carefully selected meat & seafood from trusted local sources,
            packed hygienically and delivered fresh.
        </p>

    </div>

</section>


<!-- =====================================================
     DELIVERY AVAILABILITY
===================================================== -->

<section class="delivery-check-section">

    <div class="delivery-check-container">

        <div class="delivery-check-content">

            <span class="section-mini-title">
                📍 DELIVERY AVAILABILITY
            </span>

            <h2>
                Check FreshMart Delivery
                <span>Availability</span>
            </h2>

            <p>
                Enter your district to check whether FreshMart delivery
                is currently available in your area.
            </p>

        </div>


        <div class="district-checker">

            <div class="district-input">

                <span>📍</span>

                <select id="districtSelect">

                    <option value="">
                        Select your district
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


            <button
                type="button"
                class="check-btn"
                onclick="checkDelivery()">

                Check Availability →

            </button>

        </div>


        <div
            id="deliveryResult"
            class="delivery-result">

        </div>

    </div>

</section>


<!-- =====================================================
     PRODUCT SEARCH
===================================================== -->

<section class="product-search-section">

    <div class="product-search-container">

        <div>

            <span class="section-mini-title">
                FRESH COLLECTION
            </span>

            <h2>
                Choose Your
                <span>Favourite</span>
            </h2>

        </div>


        <div class="search-box">

            <span>🔎</span>

            <input
                type="text"
                id="productSearch"
                placeholder="Search chicken, fish, mutton..."
                onkeyup="searchProducts()">

        </div>

    </div>

</section>


<!-- =====================================================
     CATEGORY FILTER
===================================================== -->

<section class="product-filter">

    <button
        type="button"
        class="filter-btn active"
        data-filter="all">

        ✦ All Products

    </button>


    <button
        type="button"
        class="filter-btn"
        data-filter="chicken">

        🍗 Chicken

    </button>


    <button
        type="button"
        class="filter-btn"
        data-filter="mutton">

        🥩 Mutton

    </button>


    <button
        type="button"
        class="filter-btn"
        data-filter="fish">

        🐟 Fish

    </button>


    <button
        type="button"
        class="filter-btn"
        data-filter="seafood">

        🦐 Seafood

    </button>

</section>


<!-- =====================================================
     PRODUCTS
===================================================== -->

<section class="products-section">

    <div class="products-grid">


        <!-- =================================================
             CHICKEN
        ================================================== -->

        <div
            class="product-card chicken"
            data-name="fresh chicken">

            <div class="product-image-wrapper">

                <span class="product-badge">
                    BEST SELLER
                </span>

                <img
                    src="images/fresh_chicken.jpg"
                    alt="Fresh Chicken">

            </div>


            <div class="product-info">

                <div class="fresh-status">
                    <span>●</span> Available Today
                </div>

                <h3>Fresh Chicken</h3>

                <p>
                    500g hygienically cut chicken
                </p>


                <div class="product-meta">

                    <span>🧊 Hygienically packed</span>

                    <span>⚡ Same-day</span>

                </div>


                <div class="price-row">

                    <div>

                        <span class="price">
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
                            220,
                            'images/fresh_chicken.jpg'
                        )">

                        + Add

                    </button>

                </div>

            </div>

        </div>



        <!-- =================================================
             CHICKEN BREAST
        ================================================== -->

        <div
            class="product-card chicken"
            data-name="chicken breast">

            <div class="product-image-wrapper">

                <span class="product-badge premium">
                    PREMIUM
                </span>

                <img
                    src="images/chicken_breast.jpg"
                    alt="Chicken Breast">

            </div>


            <div class="product-info">

                <div class="fresh-status">
                    <span>●</span> Available Today
                </div>

                <h3>Chicken Breast</h3>

                <p>
                    Boneless chicken breast 500g
                </p>


                <div class="product-meta">

                    <span>🥩 Boneless</span>

                    <span>⚡ Fresh</span>

                </div>


                <div class="price-row">

                    <div>

                        <span class="price">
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
                            260,
                            'images/chicken_breast.jpg'
                        )">

                        + Add

                    </button>

                </div>

            </div>

        </div>



        <!-- =================================================
             MUTTON
        ================================================== -->

        <div
            class="product-card mutton"
            data-name="premium mutton">

            <div class="product-image-wrapper">

                <span class="product-badge premium">
                    PREMIUM CUT
                </span>

                <img
                    src="images/premium_mutton.jpg"
                    alt="Premium Mutton">

            </div>


            <div class="product-info">

                <div class="fresh-status">
                    <span>●</span> Available Today
                </div>

                <h3>Premium Mutton</h3>

                <p>
                    500g tender mutton pieces
                </p>


                <div class="product-meta">

                    <span>🥩 Tender cuts</span>

                    <span>🧊 Fresh packed</span>

                </div>


                <div class="price-row">

                    <div>

                        <span class="price">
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
                            480,
                            'images/premium_mutton.jpg'
                        )">

                        + Add

                    </button>

                </div>

            </div>

        </div>



        <!-- =================================================
             MUTTON CURRY CUT
        ================================================== -->

        <div
            class="product-card mutton"
            data-name="mutton curry cut">

            <div class="product-image-wrapper">

                <span class="product-badge">
                    POPULAR
                </span>

                <img
                    src="images/mutton_curry_cut.jpg"
                    alt="Mutton Curry Cut">

            </div>


            <div class="product-info">

                <div class="fresh-status">
                    <span>●</span> Available Today
                </div>

                <h3>Mutton Curry Cut</h3>

                <p>
                    Fresh curry cut 500g
                </p>


                <div class="product-meta">

                    <span>🔪 Ready cut</span>

                    <span>⚡ Fresh</span>

                </div>


                <div class="price-row">

                    <div>

                        <span class="price">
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
                            520,
                            'images/mutton_curry_cut.jpg'
                        )">

                        + Add

                    </button>

                </div>

            </div>

        </div>



        <!-- =================================================
             FISH
        ================================================== -->

        <div
            class="product-card fish"
            data-name="sea fish">

            <div class="product-image-wrapper">

                <span class="product-badge">
                    FRESH CATCH
                </span>

                <img
                    src="images/sea_fish.jpg"
                    alt="Sea Fish">

            </div>


            <div class="product-info">

                <div class="fresh-status">
                    <span>●</span> Fresh Catch
                </div>

                <h3>Sea Fish</h3>

                <p>
                    Freshly cleaned sea fish
                </p>


                <div class="product-meta">

                    <span>🌊 Sea fresh</span>

                    <span>🧊 Cleaned</span>

                </div>


                <div class="price-row">

                    <div>

                        <span class="price">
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
                            320,
                            'images/sea_fish.jpg'
                        )">

                        + Add

                    </button>

                </div>

            </div>

        </div>



        <!-- =================================================
             FISH FILLET
        ================================================== -->

        <div
            class="product-card fish"
            data-name="fish fillet">

            <div class="product-image-wrapper">

                <span class="product-badge premium">
                    READY TO COOK
                </span>

                <img
                    src="images/fish_fillet.jpg"
                    alt="Fish Fillet">

            </div>


            <div class="product-info">

                <div class="fresh-status">
                    <span>●</span> Available Today
                </div>

                <h3>Fish Fillet</h3>

                <p>
                    Boneless fresh fish fillet
                </p>


                <div class="product-meta">

                    <span>🐟 Boneless</span>

                    <span>⚡ Ready-to-cook</span>

                </div>


                <div class="price-row">

                    <div>

                        <span class="price">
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
                            360,
                            'images/fish_fillet.jpg'
                        )">

                        + Add

                    </button>

                </div>

            </div>

        </div>



        <!-- =================================================
             PRAWNS
        ================================================== -->

        <div
            class="product-card seafood"
            data-name="fresh prawns">

            <div class="product-image-wrapper">

                <span class="product-badge">
                    BEST SELLER
                </span>

                <img
                    src="images/fresh_prawns.jpg"
                    alt="Fresh Prawns">

            </div>


            <div class="product-info">

                <div class="fresh-status">
                    <span>●</span> Fresh Today
                </div>

                <h3>Fresh Prawns</h3>

                <p>
                    Cleaned medium prawns 500g
                </p>


                <div class="product-meta">

                    <span>🦐 Cleaned</span>

                    <span>🧊 Fresh packed</span>

                </div>


                <div class="price-row">

                    <div>

                        <span class="price">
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
                            560,
                            'images/fresh_prawns.jpg'
                        )">

                        + Add

                    </button>

                </div>

            </div>

        </div>



        <!-- =================================================
             MIXED SEAFOOD
        ================================================== -->

        <div
            class="product-card seafood"
            data-name="mixed seafood">

            <div class="product-image-wrapper">

                <span class="product-badge premium">
                    CHEF'S CHOICE
                </span>

                <img
                    src="images/mixed_seafood.jpg"
                    alt="Mixed Seafood">

            </div>


            <div class="product-info">

                <div class="fresh-status">
                    <span>●</span> Available Today
                </div>

                <h3>Mixed Seafood</h3>

                <p>
                    Ready-to-cook seafood mix
                </p>


                <div class="product-meta">

                    <span>🦐 Mixed seafood</span>

                    <span>👨‍🍳 Chef choice</span>

                </div>


                <div class="price-row">

                    <div>

                        <span class="price">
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
                            620,
                            'images/mixed_seafood.jpg'
                        )">

                        + Add

                    </button>

                </div>

            </div>

        </div>


    </div>


    <!-- NO SEARCH RESULT -->

    <div
        id="noProducts"
        class="no-products">

        <div>
            🔎
        </div>

        <h3>
            No products found
        </h3>

        <p>
            Try searching for chicken, fish, mutton or seafood.
        </p>

    </div>

</section>


<!-- =====================================================
     FRESHMART SERVICE PROMISE
===================================================== -->

<section class="product-promise">

    <div class="promise-heading">

        <span class="section-mini-title">
            THE FRESHMART DIFFERENCE
        </span>

        <h2>
            Freshness You Can
            <span>Feel Confident About</span>
        </h2>

    </div>


    <div class="promise-grid">


        <div class="promise-card">

            <div class="promise-icon">
                🧊
            </div>

            <h3>
                Cold-Chain Care
            </h3>

            <p>
                Products are handled carefully to maintain
                freshness from partner shop to delivery.
            </p>

        </div>


        <div class="promise-card">

            <div class="promise-icon">
                🏪
            </div>

            <h3>
                Local Partner Network
            </h3>

            <p>
                Orders can be routed to a nearby partner
                shop for faster local fulfilment.
            </p>

        </div>


        <div class="promise-card">

            <div class="promise-icon">
                🛵
            </div>

            <h3>
                Smart Local Delivery
            </h3>

            <p>
                Your order can be assigned to the nearest
                available delivery partner.
            </p>

        </div>


        <div class="promise-card">

            <div class="promise-icon">
                🛡️
            </div>

            <h3>
                Hygiene First
            </h3>

            <p>
                Clean handling and secure packaging are
                part of the FreshMart experience.
            </p>

        </div>

    </div>

</section>


<!-- =====================================================
     PARTNER NETWORK BANNER
===================================================== -->

<section class="partner-banner">

    <div class="partner-content">

        <span class="section-mini-title">
            📍 FUTURE-READY DELIVERY NETWORK
        </span>

        <h2>
            From Your Nearest
            <span>Partner Shop</span>
            to Your Doorstep
        </h2>

        <p>
            FreshMart is designed to connect customers with
            trusted local meat and seafood shops, helping
            reduce long-distance transportation and improve
            delivery freshness.
        </p>

        <div class="partner-stats">

            <div>
                <strong>38</strong>
                <span>Districts</span>
            </div>

            <div>
                <strong>1</strong>
                <span>Platform</span>
            </div>

            <div>
                <strong>Local</strong>
                <span>Fulfilment</span>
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


    showCartMessage(
        productName
    );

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
        <strong>✓ Added to Cart</strong>
        <span>${productName}</span>
        <a href="cart.php">View Cart →</a>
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



/* =====================================================
   CATEGORY FILTER
===================================================== */

const filterButtons =
    document.querySelectorAll(
        ".filter-btn"
    );


const products =
    document.querySelectorAll(
        ".product-card"
    );


filterButtons.forEach(
    button => {

        button.addEventListener(
            "click",
            function(){

                filterButtons.forEach(
                    btn =>
                    btn.classList.remove(
                        "active"
                    )
                );


                this.classList.add(
                    "active"
                );


                const filter =
                    this.getAttribute(
                        "data-filter"
                    );


                let visibleCount = 0;


                products.forEach(
                    product => {

                        const matches =
                            filter === "all" ||
                            product.classList.contains(
                                filter
                            );


                        if(matches){

                            product.style.display =
                                "block";

                            visibleCount++;

                        }

                        else{

                            product.style.display =
                                "none";

                        }

                    }
                );


                document.getElementById(
                    "noProducts"
                ).style.display =
                    visibleCount === 0
                    ? "block"
                    : "none";

            }
        );

    }
);



/* =====================================================
   SEARCH PRODUCTS
===================================================== */

function searchProducts(){

    const search =
        document.getElementById(
            "productSearch"
        )
        .value
        .toLowerCase()
        .trim();


    let visibleCount = 0;


    products.forEach(
        product => {

            const name =
                product
                .getAttribute(
                    "data-name"
                )
                .toLowerCase();


            if(
                name.includes(search)
            ){

                product.style.display =
                    "block";

                visibleCount++;

            }

            else{

                product.style.display =
                    "none";

            }

        }
    );


    document.getElementById(
        "noProducts"
    ).style.display =
        visibleCount === 0
        ? "block"
        : "none";



    /* Reset category buttons */

    filterButtons.forEach(
        btn =>
        btn.classList.remove(
            "active"
        )
    );


    if(search === ""){

        filterButtons[0]
            .classList.add(
                "active"
            );

    }

}



/* =====================================================
   DELIVERY CHECKER
===================================================== */

function checkDelivery(){

    const district =
        document.getElementById(
            "districtSelect"
        ).value;


    const result =
        document.getElementById(
            "deliveryResult"
        );


    if(district === ""){

        result.innerHTML = `
            <div class="result-error">
                ⚠️ Please select your district first.
            </div>
        `;

        result.classList.add(
            "show"
        );

        return;

    }


    result.innerHTML = `

        <div class="result-success">

            <div class="result-icon">
                ✓
            </div>

            <div>

                <strong>
                    Delivery network available
                </strong>

                <p>
                    FreshMart can serve
                    <b>${district}</b>
                    through its local fulfilment
                    network.
                </p>

            </div>

        </div>

    `;


    result.classList.add(
        "show"
    );

}


</script>


</body>
</html>