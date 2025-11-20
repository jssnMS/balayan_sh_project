<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title : 'BSH Sports'; ?></title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            overflow-x: hidden;
        }

        /* Main Header - Optimized for 125% scale */
        .main-header {
            background: linear-gradient(135deg, #6ba932 0%, #5a9028 100%);
            box-shadow: 0 3px 15px rgba(0,0,0,0.15);
            position: sticky;
            top: 0;
            z-index: 1000;
            transition: all 0.3s ease;
        }

        .main-header.scrolled {
            box-shadow: 0 4px 20px rgba(0,0,0,0.25);
        }

        .social-link {
            color: white;
            font-size: 13px;
            transition: all 0.3s ease;
        }

        .social-link:hover {
            color: #333;
            transform: scale(1.2);
        }

        /* Main Navigation - Reduced padding */
        .header-container {
            display: flex;
            align-items: center;
            justify-content: space-between;
            max-width: 1400px;
            margin: 0 auto;
            padding: 10px 24px;
        }

        /* Logo - Slightly smaller */
        .logo-container {
            flex-shrink: 0;
            transition: transform 0.3s ease;
        }

        .logo-container:hover {
            transform: scale(1.05);
        }

        .logo-container img {
            height: 50px;
            width: auto;
            filter: drop-shadow(0 2px 6px rgba(0,0,0,0.3));
        }

        /* Navigation Menu - Reduced gaps */
        .nav-menu {
            display: flex;
            list-style: none;
            gap: 8px;
            margin: 0;
            padding: 0;
        }

        .nav-menu li {
            position: relative;
        }

        .nav-menu a {
            color: white;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            letter-spacing: 0.6px;
            padding: 10px 16px;
            display: block;
            position: relative;
            transition: all 0.3s ease;
            border-radius: 8px;
            text-transform: uppercase;
        }

        .nav-menu a::before {
            content: '';
            position: absolute;
            bottom: 6px;
            left: 50%;
            width: 0;
            height: 2px;
            background: white;
            transition: all 0.3s ease;
            transform: translateX(-50%);
        }

        .nav-menu a:hover {
            background: rgba(255, 255, 255, 0.15);
            transform: translateY(-2px);
        }

        .nav-menu a:hover::before,
        .nav-menu a.active::before {
            width: 60%;
        }

        .nav-menu a.active {
            background: rgba(255, 255, 255, 0.2);
            font-weight: 700;
        }

        /* Header Actions - Reduced spacing */
        .header-actions {
            display: flex;
            gap: 6px;
            align-items: center;
        }

        .action-btn {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            color: white;
            padding: 8px 14px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            gap: 6px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 13px;
            font-weight: 600;
            position: relative;
            overflow: hidden;
        }

        .action-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.2);
            transition: left 0.3s ease;
        }

        .action-btn:hover::before {
            left: 100%;
        }

        .action-btn:hover {
            background: rgba(255, 255, 255, 0.25);
            border-color: rgba(255, 255, 255, 0.5);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.2);
        }

        .action-btn i {
            font-size: 15px;
        }

        .cart-badge {
            background: #ff4444;
            color: white;
            border-radius: 50%;
            padding: 2px 5px;
            font-size: 10px;
            font-weight: 700;
            margin-left: 4px;
        }

        /* Mobile Toggle */
        .mobile-toggle {
            display: none;
            background: rgba(255, 255, 255, 0.15);
            border: 1px solid rgba(255, 255, 255, 0.3);
            color: white;
            padding: 8px;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .mobile-toggle:hover {
            background: rgba(255, 255, 255, 0.25);
        }

        .mobile-toggle i {
            font-size: 18px;
        }

        /* Search Bar */
        .search-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.9);
            z-index: 9999;
            display: none;
            align-items: center;
            justify-content: center;
            animation: fadeIn 0.3s ease;
        }

        .search-overlay.active {
            display: flex;
        }

        .search-box {
            width: 90%;
            max-width: 600px;
            position: relative;
        }

        .search-box input {
            width: 100%;
            padding: 16px 50px 16px 20px;
            font-size: 1.1rem;
            border: none;
            border-radius: 50px;
            outline: none;
        }

        .search-box button {
            position: absolute;
            right: 8px;
            top: 50%;
            transform: translateY(-50%);
            background: #6ba932;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 50px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .search-box button:hover {
            background: #5a9028;
        }

        .close-search {
            position: absolute;
            top: 24px;
            right: 24px;
            background: transparent;
            border: 2px solid white;
            color: white;
            width: 45px;
            height: 45px;
            border-radius: 50%;
            cursor: pointer;
            font-size: 22px;
            transition: all 0.3s ease;
        }

        .close-search:hover {
            background: white;
            color: #333;
            transform: rotate(90deg);
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        /* Responsive */
        @media (max-width: 992px) {
            .top-bar {
                display: none;
            }

            .header-container {
                padding: 10px 16px;
            }

            .logo-container img {
                height: 42px;
            }

            .nav-menu {
                display: none;
                position: absolute;
                top: 100%;
                left: 0;
                right: 0;
                background: linear-gradient(135deg, #6ba932 0%, #5a9028 100%);
                flex-direction: column;
                gap: 0;
                padding: 16px 0;
                box-shadow: 0 8px 24px rgba(0,0,0,0.3);
            }

            .nav-menu.active {
                display: flex;
            }

            .nav-menu li {
                width: 100%;
            }

            .nav-menu a {
                padding: 12px 24px;
                border-radius: 0;
            }

            .mobile-toggle {
                display: block;
            }

            .action-btn span {
                display: none;
            }

            .action-btn {
                padding: 8px 10px;
            }
        }

        @media (max-width: 576px) {
            .header-actions {
                gap: 4px;
            }

            .action-btn {
                padding: 7px 9px;
            }

            .action-btn i {
                font-size: 13px;
            }

            .logo-container img {
                height: 38px;
            }
        }
    </style>
</head>
<body>

<!-- Search Overlay -->
<div class="search-overlay" id="searchOverlay">
    <button class="close-search" onclick="closeSearch()">
        <i class="fas fa-times"></i>
    </button>
    <div class="search-box">
        <input type="text" placeholder="Search for products, brands, and more...">
        <button><i class="fas fa-search"></i></button>
    </div>
</div>

<header class="main-header">
    <!-- Main Navigation -->
    <div class="header-container">
        <!-- Logo -->
        <div class="logo-container">
            <a href="/balayan_sh/index.php">
                <img src="/balayan_sh/images/bsh_logo-removebg.png" alt="BSH Sports Logo">
            </a>
        </div>

        <!-- Navigation Menu -->
        <nav>
            <ul class="nav-menu" id="navMenu">
                <li><a href="/balayan_sh/index.php" class="<?php echo ($current_page == 'home') ? 'active' : ''; ?>">Home</a></li>
                <li><a href="/balayan_sh/shop.php" class="<?php echo ($current_page == 'shop') ? 'active' : ''; ?>">Shop</a></li>
                <li><a href="/balayan_sh/pages/about.php" class="<?php echo ($current_page == 'about') ? 'active' : ''; ?>">About Us</a></li>
                <li><a href="/balayan_sh/pages/contact.php" class="<?php echo ($current_page == 'contact') ? 'active' : ''; ?>">Contact</a></li>
            </ul>
        </nav>

        <!-- Header Actions -->
        <div class="header-actions">
            <button class="action-btn" onclick="openSearch()">
                <i class="fas fa-search"></i>
                <span>Search</span>
            </button>
            <button class="action-btn" onclick="location.href='/balayan_sh/login.php'">
                <i class="fas fa-user"></i>
                <span>Account</span>
            </button>
            <button class="action-btn" onclick="location.href='/balayan_sh/cart.php'">
                <i class="fas fa-shopping-cart"></i>
                <span>Cart</span>
                <span class="cart-badge">0</span>
            </button>
            
            <!-- Mobile Toggle -->
            <button class="mobile-toggle" onclick="toggleMenu()">
                <i class="fas fa-bars"></i>
            </button>
        </div>
    </div>
</header>

<script>
    // Toggle mobile menu
    function toggleMenu() {
        const navMenu = document.getElementById('navMenu');
        navMenu.classList.toggle('active');
    }

    // Open search overlay
    function openSearch() {
        document.getElementById('searchOverlay').classList.add('active');
        document.body.style.overflow = 'hidden';
    }

    // Close search overlay
    function closeSearch() {
        document.getElementById('searchOverlay').classList.remove('active');
        document.body.style.overflow = 'auto';
    }

    // Close search on ESC key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeSearch();
        }
    });

    // Close mobile menu when clicking outside
    document.addEventListener('click', function(event) {
        const navMenu = document.getElementById('navMenu');
        const mobileToggle = document.querySelector('.mobile-toggle');
        
        if (!event.target.closest('.nav-menu') && !event.target.closest('.mobile-toggle')) {
            navMenu.classList.remove('active');
        }
    });

    // Add scrolled class to header
    window.addEventListener('scroll', function() {
        const header = document.querySelector('.main-header');
        if (window.scrollY > 50) {
            header.classList.add('scrolled');
        } else {
            header.classList.remove('scrolled');
        }
    });
</script>