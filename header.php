<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LA Greenland Whole Foods | Organic & Natural Foods</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="icon" href="https://lagreen.merodomain.com/logo.png" type="image/png">
    <link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/css/style.css">
    
</head>
<body>
    <!-- Top Bar -->
    <div class="top-bar">
        <div class="container">
            <div class="top-bar-left">
                <a href="tel:1234567890"><i class="fas fa-phone"></i> (123) 456-7890</a>
                <a href="mailto:info@lagreenlandwholefoods.com"><i class="fas fa-envelope"></i> info@lagreenlandwholefoods.com</a>
            </div>
            <div class="top-bar-right">
                <a href="#"><i class="fas fa-map-marker-alt"></i> Store Locator</a>
                <a href="#"><i class="fas fa-truck"></i> Track Order</a>
            </div>
        </div>
    </div>

    <!-- Header -->
    <header class="site-header">
        <div class="main-header">
            <div class="container">
                <div class="header-content">
                    <!-- Logo -->
                    <a href="#home" class="site-logo page-link" data-page="home">
                        <div class="logo-img">
                           <img src='https://lagreen.merodomain.com/logo.png' alt="LA Greenland Whole Foods Logo">
                        </div>
                    </a>

                    <!-- Desktop Search -->
                    <div class="header-search">
                        <form>
                            <input type="text" placeholder="Search for organic products..." id="search-input">
                            <button type="submit"><i class="fas fa-search"></i></button>
                        </form>
                    </div>

                    <!-- Mobile Search Toggle -->
                    <button class="mobile-search-toggle">
                        <i class="fas fa-search"></i>
                    </button>

                    <!-- Header Actions -->
                    <div class="header-actions">
                        <a href="#account" class="header-action page-link" data-page="account">
                            <i class="fas fa-user"></i>
                            <span>Account</span>
                        </a>
                        <a href="#wishlist" class="header-action page-link" data-page="wishlist">
                            <i class="fas fa-heart"></i>
                            <span>Wishlist</span>
                        </a>
                        <a href="#cart" class="header-action cart-wrapper page-link" data-page="cart">
                            <i class="fas fa-shopping-cart"></i>
                            <span>Cart</span>
                            <span class="cart-count">3</span>
                        </a>
                    </div>

                    <!-- Mobile Menu Toggle -->
                    <button class="mobile-menu-toggle">
                        <i class="fas fa-bars"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Navigation -->
        <nav class="main-navigation">
            <div class="container nav-container">
                <ul class="primary-menu">
                    <li class="current-menu-item"><a href="#home" class="page-link" data-page="home"><i class="fas fa-home"></i> Home</a></li>
                    <li class="menu-item-has-children">
                        <a href="#products" class="page-link" data-page="products"><i class="fas fa-shopping-bag"></i> Products <i class="fas fa-chevron-down"></i></a>
                        <button class="mobile-dropdown-toggle"><i class="fas fa-chevron-down"></i></button>
                        <ul class="sub-menu">
                            <li><a href="#category" class="page-link" data-page="category" data-category="frozen-meat"><i class="fas fa-snowflake"></i> Frozen Meat</a></li>
                            <li><a href="#category" class="page-link" data-page="category" data-category="canned-food"><i class="fas fa-wine-bottle"></i> Canned Food</a></li>
                            <li><a href="#category" class="page-link" data-page="category" data-category="chocolate"><i class="fas fa-cookie-bite"></i> Chocolate</a></li>
                            <li><a href="#category" class="page-link" data-page="category" data-category="dairy"><i class="fas fa-cow"></i> Milk & Dairy</a></li>
                            <li><a href="#category" class="page-link" data-page="category" data-category="frozen-veg"><i class="fas fa-carrot"></i> Frozen Vegetables</a></li>
                            <li><a href="#category" class="page-link" data-page="category" data-category="drinks"><i class="fas fa-wine-glass-alt"></i> Drinks</a></li>
                            <li><a href="#category" class="page-link" data-page="category" data-category="jambonetta"><i class="fas fa-drumstick-bite"></i> Jambonetta</a></li>
                            <li><a href="#category" class="page-link" data-page="category" data-category="flour"><i class="fas fa-wheat-awn"></i> Flour & Yeast</a></li>
                            <li><a href="#category" class="page-link" data-page="category" data-category="chips"><i class="fas fa-potato"></i> Chips</a></li>
                            <li><a href="#category" class="page-link" data-page="category" data-category="butter"><i class="fas fa-egg"></i> Butter & Margarine</a></li>
                            <li><a href="#category" class="page-link" data-page="category" data-category="baby-food"><i class="fas fa-baby"></i> Baby Food</a></li>
                            <li><a href="#category" class="page-link" data-page="category" data-category="pasta"><i class="fas fa-plate-wheat"></i> Pasta & Spaghetti</a></li>
                            <li><a href="#category" class="page-link" data-page="category" data-category="noodles"><i class="fas fa-bowl-food"></i> Noodles & Bouillon</a></li>
                            <li><a href="#category" class="page-link" data-page="category" data-category="cereals"><i class="fas fa-bowl-rice"></i> Flakes & Cereals</a></li>
                        </ul>
                    </li>
                    <li><a href="#new-arrivals" class="page-link" data-page="new-arrivals"><i class="fas fa-star"></i> New Arrivals</a></li>
                    <li><a href="#deals" class="page-link" data-page="deals"><i class="fas fa-fire"></i> Deals</a></li>
                    <li><a href="#about" class="page-link" data-page="about"><i class="fas fa-info-circle"></i> About Us</a></li>
                    <li><a href="#contact" class="page-link" data-page="contact"><i class="fas fa-address-book"></i> Contact Us</a></li>
                </ul>
            </div>
        </nav>
    </header>