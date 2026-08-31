```php
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FreshMart | Products</title>

    <link rel="stylesheet" href="css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>

<!-- ================= NAVBAR ================= -->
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
        <a href="login.php" class="login-btn">👤 Login</a>
        <a href="cart.php" class="cart-btn">🛒 Cart <span>0</span></a>
    </div>

</header>

<!-- ================= PAGE BANNER ================= -->
<section class="products-banner">

    <div class="banner-overlay"></div>

    <div class="banner-content">
        <h2>Our Fresh Products</h2>
        <p>Premium quality meat & seafood delivered fresh to your doorstep.</p>
    </div>

</section>

<!-- ================= FILTER ================= -->
<section class="product-filter">

    <button class="filter-btn active" data-filter="all">All</button>
    <button class="filter-btn" data-filter="chicken">Chicken</button>
    <button class="filter-btn" data-filter="mutton">Mutton</button>
    <button class="filter-btn" data-filter="fish">Fish</button>
    <button class="filter-btn" data-filter="seafood">Seafood</button>

</section>

<!-- ================= PRODUCTS GRID ================= -->
<section class="products-section">

    <div class="products-grid">

        <!-- Fresh Chicken -->
        <div class="product-card chicken">
            <img src="images/fresh_chicken.jpg" alt="Fresh Chicken">
            <div class="product-info">
                <h3>Fresh Chicken</h3>
                <p>500g hygienically cut chicken</p>
                <div class="price-row">
                    <span class="price">₹220</span>
                    <button type="button" onclick="addToCart('Fresh Chicken')">Add to Cart</button>
                </div>
            </div>
        </div>

        <!-- Chicken Breast -->
        <div class="product-card chicken">
            <img src="images/chicken_breast.jpg" alt="Chicken Breast">
            <div class="product-info">
                <h3>Chicken Breast</h3>
                <p>Boneless chicken breast 500g</p>
                <div class="price-row">
                    <span class="price">₹260</span>
                    <button type="button" onclick="addToCart('Chicken Breast')">Add to Cart</button>
                </div>
            </div>
        </div>

        <!-- Premium Mutton -->
        <div class="product-card mutton">
            <img src="images/premium_mutton.jpg" alt="Premium Mutton">
            <div class="product-info">
                <h3>Premium Mutton</h3>
                <p>500g tender mutton pieces</p>
                <div class="price-row">
                    <span class="price">₹480</span>
                    <button type="button" onclick="addToCart('Premium Mutton')">Add to Cart</button>
                </div>
            </div>
        </div>

        <!-- Mutton Curry Cut -->
        <div class="product-card mutton">
            <img src="images/mutton_curry_cut.jpg" alt="Mutton Curry Cut">
            <div class="product-info">
                <h3>Mutton Curry Cut</h3>
                <p>Fresh curry cut 500g</p>
                <div class="price-row">
                    <span class="price">₹520</span>
                    <button type="button" onclick="addToCart('Mutton Curry Cut')">Add to Cart</button>
                </div>
            </div>
        </div>

        <!-- Sea Fish -->
        <div class="product-card fish">
            <img src="images/sea_fish.jpg" alt="Sea Fish">
            <div class="product-info">
                <h3>Sea Fish</h3>
                <p>Freshly cleaned sea fish</p>
                <div class="price-row">
                    <span class="price">₹320</span>
                    <button type="button" onclick="addToCart('Sea Fish')">Add to Cart</button>
                </div>
            </div>
        </div>

        <!-- Fish Fillet -->
        <div class="product-card fish">
            <img src="images/fish_fillet.jpg" alt="Fish Fillet">
            <div class="product-info">
                <h3>Fish Fillet</h3>
                <p>Boneless fresh fish fillet</p>
                <div class="price-row">
                    <span class="price">₹360</span>
                    <button type="button" onclick="addToCart('Fish Fillet')">Add to Cart</button>
                </div>
            </div>
        </div>

        <!-- Fresh Prawns -->
        <div class="product-card seafood">
            <img src="images/fresh_prawns.jpg" alt="Fresh Prawns">
            <div class="product-info">
                <h3>Fresh Prawns</h3>
                <p>Cleaned medium prawns 500g</p>
                <div class="price-row">
                    <span class="price">₹560</span>
                    <button type="button" onclick="addToCart('Fresh Prawns')">Add to Cart</button>
                </div>
            </div>
        </div>

        <!-- Mixed Seafood -->
        <div class="product-card seafood">
            <img src="images/mixed_seafood.jpg" alt="Mixed Seafood">
            <div class="product-info">
                <h3>Mixed Seafood</h3>
                <p>Ready-to-cook seafood mix</p>
                <div class="price-row">
                    <span class="price">₹620</span>
                    <button type="button" onclick="addToCart('Mixed Seafood')">Add to Cart</button>
                </div>
            </div>
        </div>

    </div>

</section>

<!-- ================= SCRIPT ================= -->
<script>
// Add to Cart Alert
function addToCart(productName){
    alert(productName + ' added to cart successfully!');
}

// Product Filter
const filterButtons = document.querySelectorAll('.filter-btn');
const products = document.querySelectorAll('.product-card');

filterButtons.forEach(button => {

    button.addEventListener('click', () => {

        // active button style
        filterButtons.forEach(btn => btn.classList.remove('active'));
        button.classList.add('active');

        const filter = button.getAttribute('data-filter');

        products.forEach(product => {

            if(filter === 'all'){
                product.style.display = 'block';
            }else if(product.classList.contains(filter)){
                product.style.display = 'block';
            }else{
                product.style.display = 'none';
            }

        });

    });

});
</script>

<!-- ================= FOOTER ================= -->
<footer>
    <p>© 2026 FreshMart • Premium Freshness Delivered</p>
</footer>

</body>
</html>
```
