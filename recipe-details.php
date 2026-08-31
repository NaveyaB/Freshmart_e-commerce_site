<?php

$recipeName = isset($_GET['recipe'])
    ? urldecode($_GET['recipe'])
    : 'Recipe';


/* =====================================================
   RECIPE DATA
===================================================== */

$recipes = [

    'Chicken Pepper Fry' => [
        'image' => 'images/chicken_pepper_fry.jpg',
        'time' => '40 Minutes',
        'servings' => '3 Servings',

        'ingredients' => [
            '500g chicken',
            '2 onions, sliced',
            '2 tomatoes, chopped',
            '2 tbsp black pepper',
            '1 tbsp ginger garlic paste',
            '1 tsp turmeric powder',
            '1 tsp chilli powder',
            '1 tsp garam masala',
            'Curry leaves',
            'Salt to taste',
            '2 tbsp cooking oil'
        ],

        'instructions' => [
            'Clean the chicken and marinate it with turmeric, chilli powder and salt.',
            'Heat oil in a pan and sauté onions until golden.',
            'Add ginger garlic paste and cook until the raw smell disappears.',
            'Add tomatoes and cook until soft.',
            'Add the marinated chicken and mix everything well.',
            'Cover and cook until the chicken becomes tender.',
            'Add freshly crushed black pepper and garam masala.',
            'Cook for a few more minutes until the chicken becomes slightly dry.',
            'Add curry leaves and serve hot.'
        ]
    ],


    'Chicken Biryani' => [
        'image' => 'images/chicken-biryani.jpg',
        'time' => '60 Minutes',
        'servings' => '4 Servings',

        'ingredients' => [
            '500g chicken',
            '2 cups basmati rice',
            '2 onions, sliced',
            '2 tomatoes, chopped',
            '1/2 cup curd',
            '2 tbsp ginger garlic paste',
            '2 green chillies',
            '1 tsp turmeric powder',
            '1 tsp chilli powder',
            '1 tsp garam masala',
            'Biryani masala',
            'Mint leaves',
            'Coriander leaves',
            'Whole spices',
            'Salt to taste',
            '3 tbsp cooking oil'
        ],

        'instructions' => [
            'Wash and soak the basmati rice for about 20 minutes.',
            'Marinate the chicken with curd, turmeric, chilli powder and salt.',
            'Heat oil and fry the whole spices and onions.',
            'Add ginger garlic paste and green chillies.',
            'Add tomatoes and cook until soft.',
            'Add the marinated chicken and cook until almost done.',
            'Add water and bring it to a boil.',
            'Add soaked rice and cook until the rice is almost done.',
            'Cover the vessel and cook on low flame until completely cooked.',
            'Garnish with mint and coriander leaves and serve hot.'
        ]
    ],


    'Mutton Biryani' => [
        'image' => 'images/mutton-biryani.jpg',
        'time' => '90 Minutes',
        'servings' => '4 Servings',

        'ingredients' => [
            '500g mutton',
            '2 cups basmati rice',
            '2 onions',
            '2 tomatoes',
            '1/2 cup curd',
            '2 tbsp ginger garlic paste',
            '2 green chillies',
            '1 tsp turmeric powder',
            '1 tsp chilli powder',
            '1 tsp garam masala',
            'Mint leaves',
            'Coriander leaves',
            'Whole spices',
            'Salt to taste',
            '3 tbsp cooking oil'
        ],

        'instructions' => [
            'Wash the mutton and marinate it with curd, turmeric and salt.',
            'Heat oil and fry the whole spices and onions.',
            'Add ginger garlic paste and green chillies.',
            'Add tomatoes and cook until soft.',
            'Add the marinated mutton.',
            'Cook the mutton until tender.',
            'Add water and bring it to a boil.',
            'Add soaked basmati rice.',
            'Cover and cook on low flame until the rice is fully cooked.',
            'Garnish with mint and coriander leaves and serve hot.'
        ]
    ],


    'Fish Fry' => [
        'image' => 'images/fish-fry.jpg',
        'time' => '30 Minutes',
        'servings' => '3 Servings',

        'ingredients' => [
            '500g fish pieces',
            '1 tbsp chilli powder',
            '1/2 tsp turmeric powder',
            '1 tbsp ginger garlic paste',
            '1 tbsp lemon juice',
            '1 tsp pepper powder',
            'Salt to taste',
            '2 tbsp cooking oil'
        ],

        'instructions' => [
            'Clean the fish pieces thoroughly.',
            'Mix chilli powder, turmeric, pepper, ginger garlic paste and salt.',
            'Add lemon juice and make a thick marinade.',
            'Coat the fish pieces evenly with the marinade.',
            'Allow the fish to rest for 20 minutes.',
            'Heat oil in a pan.',
            'Place the fish pieces carefully in the pan.',
            'Fry both sides until golden and cooked.',
            'Serve hot with lemon slices and onion.'
        ]
    ],


    'Chicken 65' => [
        'image' => 'images/chicken-65.jpg',
        'time' => '35 Minutes',
        'servings' => '3 Servings',

        'ingredients' => [
            '500g boneless chicken',
            '2 tbsp corn flour',
            '1 tbsp rice flour',
            '1 tbsp chilli powder',
            '1/2 tsp turmeric powder',
            '1 tbsp ginger garlic paste',
            '1 egg',
            '1 tsp garam masala',
            'Curry leaves',
            'Salt to taste',
            'Oil for frying'
        ],

        'instructions' => [
            'Cut the chicken into small pieces.',
            'Add chilli powder, turmeric, garam masala and salt.',
            'Add ginger garlic paste and egg.',
            'Add corn flour and rice flour and mix well.',
            'Marinate the chicken for at least 20 minutes.',
            'Heat oil in a deep pan.',
            'Fry the chicken pieces until crispy and cooked.',
            'Fry curry leaves separately and add them to the chicken.',
            'Serve hot.'
        ]
    ]

];


/* =====================================================
   CHECK RECIPE
===================================================== */

if (isset($recipes[$recipeName])) {

    $recipe = $recipes[$recipeName];

} else {

    $recipe = $recipes['Chicken Pepper Fry'];
    $recipeName = 'Chicken Pepper Fry';
}

?>

<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>
        FreshMart | <?php echo htmlspecialchars($recipeName); ?>
    </title>


    <!-- GOOGLE FONT -->

    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap"
        rel="stylesheet"
    >


    <style>

        /* =================================================
           RESET
        ================================================= */

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }


        html {
            scroll-behavior: smooth;
        }


        body {

            font-family: "Poppins", sans-serif;

            background: #080f10;

            color: #ffffff;

        }


        /* =================================================
           MAIN PAGE
        ================================================= */

        .recipe-page {

            position: relative;

            min-height: 100vh;

            overflow: hidden;

            isolation: isolate;

            padding-bottom: 80px;

        }


        /* =================================================
           FOOD IMAGE
           
           Soft / faded background
        ================================================= */

        .recipe-page::before {

            content: "";

            position: fixed;

            inset: -25px;

            z-index: -3;

            background-image:
                url('<?php echo htmlspecialchars($recipe["image"]); ?>');

            background-size: cover;

            background-position: center;

            background-repeat: no-repeat;

            filter:
                blur(3px)
                brightness(0.72)
                saturate(0.85);

            transform: scale(1.04);

        }


        /* =================================================
           SOFT OVERLAY
           
           NOT A BLACK BOX
        ================================================= */

        .recipe-page::after {

            content: "";

            position: fixed;

            inset: 0;

            z-index: -2;

            pointer-events: none;

            background:
                linear-gradient(
                    to bottom,
                    rgba(0, 0, 0, 0.18) 0%,
                    rgba(0, 0, 0, 0.08) 35%,
                    rgba(0, 0, 0, 0.38) 100%
                );

        }


        /* =================================================
           CONTENT
        ================================================= */

        .recipe-page > * {

            position: relative;

            z-index: 1;

        }


        /* =================================================
           BACK BUTTON
        ================================================= */

        .back-button {

            display: inline-flex;

            align-items: center;

            gap: 8px;

            margin:

                28px 0 0 5%;

            padding:

                9px 17px;

            border-radius: 50px;

            text-decoration: none;

            color: #ffffff;

            background:

                rgba(0, 0, 0, 0.28);

            border:

                1px solid
                rgba(255, 184, 77, 0.65);

            font-size: 13px;

            font-weight: 600;

            transition: 0.3s ease;

        }


        .back-button:hover {

            background:

                linear-gradient(
                    90deg,
                    #ffd84d,
                    #ff9d2e
                );

            color: #111;

            border-color: transparent;

            transform: translateY(-2px);

            box-shadow:

                0 7px 20px
                rgba(255, 166, 55, 0.28);

        }


        /* =================================================
           HERO
        ================================================= */

        .recipe-hero {

            min-height: 440px;

            display: flex;

            flex-direction: column;

            align-items: center;

            justify-content: center;

            text-align: center;

            padding:

                55px 20px 40px;

        }


        /* =================================================
           SMALL LABEL
        ================================================= */

        .recipe-hero::before {

            content: "FRESHMART RECIPE";

            display: block;

            margin-bottom: 18px;

            font-size: 13px;

            font-weight: 700;

            letter-spacing: 4px;

            color: #ffd34e;

            text-shadow:

                0 2px 10px
                rgba(0,0,0,0.8);

        }


        /* =================================================
           TITLE
           
           YELLOW → ORANGE
        ================================================= */

        .recipe-title {

            max-width: 1100px;

            font-size:

                clamp(
                    45px,
                    7vw,
                    82px
                );

            line-height: 1.04;

            font-weight: 800;

            margin-bottom: 25px;

            background:

                linear-gradient(
                    90deg,
                    #fff06a 0%,
                    #ffd33d 38%,
                    #ffad32 72%,
                    #ff8b22 100%
                );

            -webkit-background-clip: text;

            background-clip: text;

            -webkit-text-fill-color: transparent;

            text-shadow:

                0 5px 22px
                rgba(0,0,0,0.65);

        }


        /* =================================================
           META INFORMATION
        ================================================= */

        .recipe-info {

            display: flex;

            align-items: center;

            justify-content: center;

            flex-wrap: wrap;

            gap: 22px;

        }


        .info-box {

            display: flex;

            align-items: center;

            gap: 8px;

            color: #ffffff;

            font-size: 14px;

            font-weight: 600;

            text-shadow:

                0 2px 8px
                rgba(0,0,0,0.9);

        }


        .info-box .icon {

            color: #ffd044;

            font-size: 18px;

        }


        /* =================================================
           CONTENT AREA
           
           NO CARDS
        ================================================= */

        .recipe-content {

            width: 90%;

            max-width: 1250px;

            margin: 0 auto;

            display: grid;

            grid-template-columns:
                minmax(0, 0.85fr)
                minmax(0, 1.15fr);

            gap: 80px;

            align-items: start;

        }


        /* =================================================
           REMOVE CARD LOOK
        ================================================= */

        .recipe-card {

            background: transparent;

            border: none;

            border-radius: 0;

            padding: 0;

            box-shadow: none;

            backdrop-filter: none;

        }


        .recipe-card:hover {

            transform: none;

            background: transparent;

            border: none;

        }


        /* =================================================
           SECTION TITLES
           
           YELLOW / ORANGE
        ================================================= */

        .recipe-card h2 {

            display: flex;

            align-items: center;

            gap: 10px;

            margin-bottom: 25px;

            font-size: 27px;

            font-weight: 800;

            color: #ffffff;

            text-shadow:

                0 3px 12px
                rgba(0,0,0,0.95);

        }


        .recipe-card h2 span {

            font-size: 24px;

            background:

                linear-gradient(
                    135deg,
                    #ffe45b,
                    #ff9228
                );

            -webkit-background-clip: text;

            background-clip: text;

            -webkit-text-fill-color: transparent;

        }


        /* =================================================
           INGREDIENTS
        ================================================= */

        .ingredients-list {

            list-style: none;

            display: grid;

            grid-template-columns: 1fr 1fr;

            column-gap: 35px;

        }


        .ingredients-list li {

            position: relative;

            padding:

                8px 0 8px 20px;

            color: #ffffff;

            font-size: 14px;

            font-weight: 500;

            line-height: 1.5;

            text-shadow:

                0 2px 7px
                rgba(0,0,0,1);

        }


        .ingredients-list li::before {

            content: "";

            position: absolute;

            left: 0;

            top: 16px;

            width: 7px;

            height: 7px;

            border-radius: 50%;

            background:

                linear-gradient(
                    135deg,
                    #ffe45b,
                    #ff8c25
                );

            box-shadow:

                0 0 8px
                rgba(255,180,50,0.65);

        }


        /* =================================================
           STEPS
        ================================================= */

        .steps-list {

            list-style: none;

            counter-reset: recipe-step;

        }


        .steps-list li {

            counter-increment: recipe-step;

            position: relative;

            padding:

                2px 0 15px 50px;

            margin-bottom: 10px;

            color: #ffffff;

            font-size: 14px;

            font-weight: 500;

            line-height: 1.65;

            text-shadow:

                0 2px 7px
                rgba(0,0,0,1);

        }


        /* =================================================
           STEP NUMBER
        ================================================= */

        .steps-list li::before {

            content:

                counter(recipe-step);

            position: absolute;

            left: 0;

            top: 0;

            width: 32px;

            height: 32px;

            display: flex;

            align-items: center;

            justify-content: center;

            border-radius: 50%;

            background:

                linear-gradient(
                    135deg,
                    #ffe45b,
                    #ff9427
                );

            color: #171717;

            font-size: 12px;

            font-weight: 800;

            box-shadow:

                0 4px 12px
                rgba(255,166,40,0.30);

        }


        /* =================================================
           DESKTOP LARGE SCREEN
        ================================================= */

        @media (min-width: 1200px) {

            .recipe-content {

                gap: 100px;

            }

        }


        /* =================================================
           TABLET
        ================================================= */

        @media (max-width: 900px) {

            .recipe-content {

                grid-template-columns: 1fr;

                gap: 55px;

                width: 88%;

            }


            .recipe-hero {

                min-height: 390px;

            }


            .recipe-title {

                font-size: 54px;

            }

        }


        /* =================================================
           MOBILE
        ================================================= */

        @media (max-width: 600px) {

            .recipe-page::before {

                background-position: center;

                filter:

                    blur(4px)
                    brightness(0.65)
                    saturate(0.80);

            }


            .back-button {

                margin:

                    18px 18px 0;

                padding:

                    8px 14px;

                font-size: 12px;

            }


            .recipe-hero {

                min-height: 350px;

                padding:

                    40px 18px 30px;

            }


            .recipe-hero::before {

                font-size: 10px;

                letter-spacing: 3px;

                margin-bottom: 14px;

            }


            .recipe-title {

                font-size: 39px;

                line-height: 1.08;

                margin-bottom: 20px;

            }


            .recipe-info {

                gap: 15px;

            }


            .info-box {

                font-size: 12px;

            }


            .recipe-content {

                width: 88%;

                gap: 48px;

            }


            .recipe-card h2 {

                font-size: 22px;

                margin-bottom: 18px;

            }


            .ingredients-list {

                grid-template-columns: 1fr;

            }


            .ingredients-list li {

                font-size: 13px;

                padding:

                    7px 0 7px 18px;

            }


            .steps-list li {

                font-size: 13px;

                padding-left: 45px;

                line-height: 1.6;

            }


            .steps-list li::before {

                width: 29px;

                height: 29px;

                font-size: 11px;

            }

        }


    </style>

</head>


<body>


<div class="recipe-page">


    <!-- =================================================
         BACK BUTTON
    ================================================= -->

    <a
        href="recipes.php"
        class="back-button"
    >

        ← Back to Recipes

    </a>


    <!-- =================================================
         HERO
    ================================================= -->

    <section class="recipe-hero">


        <h1 class="recipe-title">

            <?php echo htmlspecialchars($recipeName); ?>

        </h1>


        <div class="recipe-info">


            <div class="info-box">

                <span class="icon">⏱</span>

                <span>
                    <?php echo htmlspecialchars($recipe['time']); ?>
                </span>

            </div>


            <div class="info-box">

                <span class="icon">🍽</span>

                <span>
                    <?php echo htmlspecialchars($recipe['servings']); ?>
                </span>

            </div>


        </div>


    </section>


    <!-- =================================================
         RECIPE CONTENT
    ================================================= -->

    <section class="recipe-content">


        <!-- =================================================
             INGREDIENTS
        ================================================= -->

        <div class="recipe-card">


            <h2>

                <span>✦</span>

                Ingredients

            </h2>


            <ul class="ingredients-list">


                <?php foreach ($recipe['ingredients'] as $ingredient): ?>

                    <li>

                        <?php
                        echo htmlspecialchars($ingredient);
                        ?>

                    </li>

                <?php endforeach; ?>


            </ul>


        </div>


        <!-- =================================================
             HOW TO COOK
        ================================================= -->

        <div class="recipe-card">


            <h2>

                <span>✦</span>

                How to Cook

            </h2>


            <ol class="steps-list">


                <?php foreach ($recipe['instructions'] as $step): ?>

                    <li>

                        <?php
                        echo htmlspecialchars($step);
                        ?>

                    </li>

                <?php endforeach; ?>


            </ol>


        </div>


    </section>


</div>


</body>

</html>