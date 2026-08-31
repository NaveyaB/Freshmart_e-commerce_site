<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>FreshMart | Cart</title>

    <link rel="stylesheet" href="css/card.css">
    <link rel="stylesheet" href="css/footer.css">

    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">
        <link rel="stylesheet" href="css/style.css">

</head>

<body>


<!-- =====================================================
     NAVBAR
===================================================== -->

<header class="navbar">

    <div class="logo">

        <div class="logo-icon">🐟</div>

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


        <a href="cart.php" class="cart-btn active">

            🛒 Cart

            <span id="cartCount">
                0
            </span>

        </a>

    </div>

</header>



<!-- =====================================================
     CART PAGE
===================================================== -->

<section class="cart-page">


    <h2>
        Your <span>Shopping Cart</span> 🛒
    </h2>


    <div class="cart-container">


        <!-- =================================================
             CART ITEMS
        ================================================== -->

        <div
            id="cartItems"
            class="cart-items">

            <!-- Products will be loaded using JavaScript -->

        </div>



        <!-- =================================================
             EMPTY CART
        ================================================== -->

        <div
            id="emptyCart"
            class="empty-cart"
            style="display:none;">

            <div class="empty-icon">
                🛒
            </div>

            <h3>
                Your cart is empty
            </h3>

            <p>
                Looks like you haven't added any fresh products yet.
            </p>

            <a
                href="products.php"
                class="checkout-btn"
                style="display:inline-block;width:auto;padding:12px 25px;">

                🛍️ Shop Products

            </a>

        </div>



        <!-- =================================================
             DELIVERY DETAILS
        ================================================== -->

        <div
            id="deliverySection"
            class="delivery-section"
            style="display:none;">

            <div class="delivery-heading">

                <h3>
                    📍 Delivery <span>Details</span>
                </h3>

                <p>
                    Enter your details to check FreshMart delivery
                    availability in your district.
                </p>

            </div>


            <div class="delivery-form">


                <!-- NAME -->

                <div class="delivery-field">

                    <label>
                        Full Name
                    </label>

                    <input
                        type="text"
                        id="customerName"
                        placeholder="Enter your name">

                </div>



                <!-- PHONE -->

                <div class="delivery-field">

                    <label>
                        Phone Number
                    </label>

                    <input
                        type="tel"
                        id="customerPhone"
                        placeholder="Enter phone number"
                        maxlength="10">

                </div>



                <!-- DISTRICT -->

                <div class="delivery-field">

                    <label>
                        Select District
                    </label>

                    <select id="districtSelect">

                        <option value="">
                            Select your district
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

                        <option value="Tiruvannamalai">
                            Tiruvannamalai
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

                        <option value="The Nilgiris">
                            The Nilgiris
                        </option>

                    </select>

                </div>



                <!-- PINCODE -->

                <div class="delivery-field">

                    <label>
                        Pincode
                    </label>

                    <input
                        type="text"
                        id="customerPincode"
                        placeholder="Enter 6 digit pincode"
                        maxlength="6">

                </div>



                <!-- ADDRESS -->

                <div class="delivery-field full">

                    <label>
                        Delivery Address
                    </label>

                    <input
                        type="text"
                        id="customerAddress"
                        placeholder="House No, Street, Area, Landmark">

                </div>


            </div>


            <!-- DELIVERY STATUS -->

            <div
                id="deliveryStatus"
                class="delivery-status">

            </div>


            <div class="delivery-note">

                🚚 FreshMart currently supports delivery
                across all 38 districts of Tamil Nadu.

            </div>

        </div>



        <!-- =================================================
             ORDER SUMMARY
        ================================================== -->

        <div
            id="cartSummary"
            class="cart-summary"
            style="display:none;">

            <h3>
                Order Summary
            </h3>


            <div class="summary-row">

                <span>
                    Subtotal
                </span>

                <span id="subtotal">
                    ₹0
                </span>

            </div>


            <div class="summary-row">

                <span>
                    Delivery
                </span>

                <span id="delivery">
                    ₹0
                </span>

            </div>


            <div class="summary-row">

                <span>
                    District
                </span>

                <span id="summaryDistrict">
                    Not selected
                </span>

            </div>


            <div class="summary-row total">

                <span>
                    Total
                </span>

                <span id="total">
                    ₹0
                </span>

            </div>


            <button
                type="button"
                class="checkout-btn"
                onclick="checkout()">

                Proceed to Checkout →

            </button>


            <a
                href="products.php"
                class="continue-shopping">

                ← Continue Shopping

            </a>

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
                📍 Tamil Nadu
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

function loadCart(){

    let cart =
        JSON.parse(
            localStorage.getItem("freshmartCart")
        ) || [];


    const cartItems =
        document.getElementById("cartItems");

    const emptyCart =
        document.getElementById("emptyCart");

    const cartSummary =
        document.getElementById("cartSummary");

    const deliverySection =
        document.getElementById("deliverySection");

    const cartCount =
        document.getElementById("cartCount");


    /* ===============================
       CART COUNT
    =============================== */

    let totalQuantity = 0;


    cart.forEach(item => {

        totalQuantity +=
            Number(item.quantity);

    });


    cartCount.textContent =
        totalQuantity;



    /* ===============================
       EMPTY CART
    =============================== */

    if(cart.length === 0){

        cartItems.innerHTML = "";

        emptyCart.style.display =
            "block";

        cartSummary.style.display =
            "none";

        deliverySection.style.display =
            "none";

        return;

    }


    emptyCart.style.display =
        "none";

    cartSummary.style.display =
        "block";

    deliverySection.style.display =
        "block";



    /* ===============================
       DISPLAY CART PRODUCTS
    =============================== */

    cartItems.innerHTML = "";


    cart.forEach(
        (item,index) => {


            const itemTotal =
                Number(item.price) *
                Number(item.quantity);


            const cartItem =
                document.createElement("div");


            cartItem.className =
                "cart-item";


            cartItem.innerHTML = `

                <img
                    src="${item.image}"
                    alt="${item.name}"
                >


                <div class="cart-item-details">

                    <h3>
                        ${item.name}
                    </h3>

                    <p>
                        ₹${item.price} each
                    </p>


                    <div class="cart-price">

                        ₹${itemTotal}

                    </div>


                    <div class="quantity-box">

                        <button
                            type="button"
                            onclick="decreaseQuantity(${index})">

                            −

                        </button>


                        <span>
                            ${item.quantity}
                        </span>


                        <button
                            type="button"
                            onclick="increaseQuantity(${index})">

                            +

                        </button>

                    </div>


                    <button
                        type="button"
                        class="remove-btn"
                        onclick="removeItem(${index})">

                        🗑️ Remove

                    </button>

                </div>

            `;


            cartItems.appendChild(
                cartItem
            );

        }
    );


    updateSummary(cart);

}



/* =====================================================
   INCREASE QUANTITY
===================================================== */

function increaseQuantity(index){

    let cart =
        JSON.parse(
            localStorage.getItem("freshmartCart")
        ) || [];


    cart[index].quantity =
        Number(cart[index].quantity) + 1;


    localStorage.setItem(
        "freshmartCart",
        JSON.stringify(cart)
    );


    loadCart();

}



/* =====================================================
   DECREASE QUANTITY
===================================================== */

function decreaseQuantity(index){

    let cart =
        JSON.parse(
            localStorage.getItem("freshmartCart")
        ) || [];


    if(
        Number(cart[index].quantity) > 1
    ){

        cart[index].quantity--;

    }

    else{

        cart.splice(
            index,
            1
        );

    }


    localStorage.setItem(
        "freshmartCart",
        JSON.stringify(cart)
    );


    loadCart();

}



/* =====================================================
   REMOVE ITEM
===================================================== */

function removeItem(index){

    let cart =
        JSON.parse(
            localStorage.getItem("freshmartCart")
        ) || [];


    cart.splice(
        index,
        1
    );


    localStorage.setItem(
        "freshmartCart",
        JSON.stringify(cart)
    );


    loadCart();

}



/* =====================================================
   DELIVERY FEE
===================================================== */

function getDeliveryFee(){

    let cart =
        JSON.parse(
            localStorage.getItem("freshmartCart")
        ) || [];


    let subtotal = 0;


    cart.forEach(item => {

        subtotal +=
            Number(item.price) *
            Number(item.quantity);

    });


    /*
       FREE DELIVERY ABOVE ₹999
       OTHERWISE ₹40
    */

    if(subtotal >= 999){

        return 0;

    }


    return 40;

}



/* =====================================================
   UPDATE SUMMARY
===================================================== */

function updateSummary(cart){

    let subtotal = 0;


    cart.forEach(item => {

        subtotal +=
            Number(item.price) *
            Number(item.quantity);

    });


    let delivery =
        subtotal >= 999
        ? 0
        : 40;


    let total =
        subtotal + delivery;


    document.getElementById(
        "subtotal"
    ).textContent =
        "₹" + subtotal;


    document.getElementById(
        "delivery"
    ).textContent =
        delivery === 0
        ? "FREE"
        : "₹" + delivery;


    document.getElementById(
        "total"
    ).textContent =
        "₹" + total;

}



/* =====================================================
   DISTRICT CHANGE
===================================================== */

document
.getElementById("districtSelect")
.addEventListener(
    "change",
    function(){

        const district =
            this.value;


        const status =
            document.getElementById(
                "deliveryStatus"
            );


        const summaryDistrict =
            document.getElementById(
                "summaryDistrict"
            );


        if(district === ""){

            status.classList.remove(
                "show"
            );

            summaryDistrict.textContent =
                "Not selected";

            return;

        }


        summaryDistrict.textContent =
            district;


        status.innerHTML = `

            <strong>
                ✓ Delivery Available
            </strong>

            <p>
                FreshMart delivery is available
                in <b>${district}</b>.
                Your fresh products can be
                delivered to your doorstep.
            </p>

        `;


        status.classList.add(
            "show"
        );

    }
);



/* =====================================================
   CHECKOUT
===================================================== */

function checkout(){

    let cart =
        JSON.parse(
            localStorage.getItem("freshmartCart")
        ) || [];


    if(cart.length === 0){

        alert(
            "Your cart is empty!"
        );

        return;

    }


    const name =
        document.getElementById(
            "customerName"
        ).value.trim();


    const phone =
        document.getElementById(
            "customerPhone"
        ).value.trim();


    const district =
        document.getElementById(
            "districtSelect"
        ).value;


    const pincode =
        document.getElementById(
            "customerPincode"
        ).value.trim();


    const address =
        document.getElementById(
            "customerAddress"
        ).value.trim();



    /* ===============================
       VALIDATION
    =============================== */

    if(name === ""){

        alert(
            "Please enter your name."
        );

        document
        .getElementById(
            "customerName"
        )
        .focus();

        return;

    }


    if(phone === ""){

        alert(
            "Please enter your phone number."
        );

        document
        .getElementById(
            "customerPhone"
        )
        .focus();

        return;

    }


    if(
        !/^[0-9]{10}$/.test(phone)
    ){

        alert(
            "Please enter a valid 10 digit phone number."
        );

        document
        .getElementById(
            "customerPhone"
        )
        .focus();

        return;

    }


    if(district === ""){

        alert(
            "Please select your district."
        );

        document
        .getElementById(
            "districtSelect"
        )
        .focus();

        return;

    }


    if(pincode === ""){

        alert(
            "Please enter your pincode."
        );

        document
        .getElementById(
            "customerPincode"
        )
        .focus();

        return;

    }


    if(
        !/^[0-9]{6}$/.test(pincode)
    ){

        alert(
            "Please enter a valid 6 digit pincode."
        );

        document
        .getElementById(
            "customerPincode"
        )
        .focus();

        return;

    }


    if(address === ""){

        alert(
            "Please enter your delivery address."
        );

        document
        .getElementById(
            "customerAddress"
        )
        .focus();

        return;

    }



    /* ===============================
       ORDER TOTAL
    =============================== */

    let subtotal = 0;


    cart.forEach(item => {

        subtotal +=
            Number(item.price) *
            Number(item.quantity);

    });


    const delivery =
        subtotal >= 999
        ? 0
        : 40;


    const total =
        subtotal + delivery;



    /* ===============================
       SAVE ORDER DETAILS
    =============================== */

    const orderDetails = {

        customerName:
            name,

        phone:
            phone,

        district:
            district,

        pincode:
            pincode,

        address:
            address,

        products:
            cart,

        subtotal:
            subtotal,

        delivery:
            delivery,

        total:
            total,

        orderDate:
            new Date().toLocaleString()

    };


    localStorage.setItem(
        "freshmartOrder",
        JSON.stringify(
            orderDetails
        )
    );



    /* ===============================
       SUCCESS
    =============================== */

    alert(

        "Order placed successfully! 🎉\n\n" +

        "Customer: " +
        name +
        "\n" +

        "District: " +
        district +
        "\n" +

        "Total: ₹" +
        total

    );


    /*
       Cart clear after successful order
    */

    localStorage.removeItem(
        "freshmartCart"
    );


    loadCart();

}



/* =====================================================
   LOAD CART WHEN PAGE OPENS
===================================================== */

loadCart();

</script>


</body>
</html>