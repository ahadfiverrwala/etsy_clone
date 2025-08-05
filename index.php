<?php
// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

try {
    require_once 'config/database.php';
    require_once 'includes/functions.php';
} catch (Exception $e) {
    die("Database connection error: " . $e->getMessage());
}

// Get featured products
$featured_products = getFeaturedProducts($conn, 8);
$trending_products = getTrendingProducts($conn, 6);
$deals_products = getDealsProducts($conn, 8);
$categories = getCategories($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EtsyClone - Handmade, Vintage & Digital Products</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="header-container">
            <div class="header-left">
                <div class="logo">
                    <a href="index.php">
                        <img src="assets/images/logo.svg" alt="EtsyClone" class="logo-img">
                    </a>
                </div>
                <div class="categories-menu">
                    <button class="categories-btn">
                        <i class="fas fa-bars"></i>
                        Categories
                    </button>
                    <div class="categories-dropdown">
                        <?php foreach($categories as $category): ?>
                        <a href="category.php?id=<?= $category['id'] ?>"><?= $category['name'] ?></a>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
            
            <div class="search-container">
                <div class="search-box">
                    <input type="text" placeholder="Search for anything" id="searchInput">
                    <button class="search-btn">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
            </div>
            
            <div class="header-right">
                <div class="user-actions">
                    <?php if(isset($_SESSION['user_id'])): ?>
                        <a href="profile.php" class="user-link">Profile</a>
                        <a href="logout.php" class="user-link">Logout</a>
                    <?php else: ?>
                        <a href="login.php" class="user-link">Sign in</a>
                    <?php endif; ?>
                    <a href="wishlist.php" class="icon-link">
                        <i class="fas fa-heart"></i>
                    </a>
                    <a href="cart.php" class="icon-link cart-icon">
                        <i class="fas fa-shopping-bag"></i>
                        <span class="cart-count" id="cartCount">0</span>
                    </a>
                </div>
                <div class="quick-links">
                    <a href="gifts.php">Gifts</a>
                    <a href="kids.php">Kids & Baby Favourites</a>
                    <a href="home.php">Home Favourites</a>
                    <a href="fashion.php">Fashion Finds</a>
                    <a href="registry.php">Registry</a>
                </div>
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="hero-content">
            <div class="hero-text">
                <h1>Refresh your home</h1>
                <p>Shop our favourite lamps, rugs, and more.</p>
                <button class="cta-btn">Get started</button>
            </div>
            <div class="hero-image">
                <div class="featured-card">
                    <img src="assets/images/bedside-table.jpg" alt="Bedside Tables">
                    <div class="card-overlay">
                        <h3>Bedside Tables</h3>
                        <button class="shop-btn">Shop now</button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Interests -->
    <section class="featured-interests">
        <h2>Jump into featured interests</h2>
        <div class="interests-grid">
            <div class="interest-card">
                <img src="assets/images/fairy-tale.jpg" alt="Fairy Tale Romance">
                <div class="interest-content">
                    <h3>Fairy Tale Romance</h3>
                    <p>Fairy tale fashion</p>
                </div>
            </div>
            <div class="interest-card">
                <img src="assets/images/cherry.jpg" alt="Cherry Picked">
                <div class="interest-content">
                    <h3>Cherry Picked</h3>
                    <p>Cherry-themed delights</p>
                </div>
            </div>
            <div class="interest-card">
                <img src="assets/images/tutti-fruiti.jpg" alt="Tutti Fruiti">
                <div class="interest-content">
                    <h3>Tutti Fruiti</h3>
                    <p>Tropical fruit paradise</p>
                </div>
            </div>
            <div class="interest-card">
                <img src="assets/images/swimming.jpg" alt="Swimming">
                <div class="interest-content">
                    <h3>Swimming</h3>
                    <p>Swim in style</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Summer 2025 Section -->
    <section class="summer-section">
        <h2>Discover our best of summer 2025</h2>
        <div class="summer-grid">
            <div class="summer-card">
                <img src="assets/images/new-arrivals.jpg" alt="New Arrivals">
                <h3>New Arrivals</h3>
            </div>
            <div class="summer-card">
                <img src="assets/images/summer-bestsellers.jpg" alt="Top 100 Summer Bestsellers">
                <h3>Top 100 Summer Bestsellers</h3>
            </div>
            <div class="summer-card">
                <img src="assets/images/linen-finds.jpg" alt="Top 100 Linen Finds">
                <h3>Top 100 Linen Finds</h3>
            </div>
            <div class="summer-card">
                <img src="assets/images/hosting-essentials.jpg" alt="Top 100 Hosting Essentials">
                <h3>Top 100 Hosting Essentials</h3>
            </div>
            <div class="summer-card">
                <img src="assets/images/back-to-school.jpg" alt="Top 100 Back to School Essentials">
                <h3>Top 100 Back to School Essentials</h3>
            </div>
        </div>
    </section>

    <!-- Birthday Gifts Section -->
    <section class="birthday-gifts">
        <div class="gifts-hero">
            <img src="assets/images/custom-labels.jpg" alt="Custom Labels">
            <div class="gifts-content">
                <h2>Etsy-special gifts for birthdays</h2>
            </div>
        </div>
        <div class="gifts-grid">
            <div class="gift-card">
                <img src="assets/images/special-gifts.jpg" alt="Gifts as special as they are">
                <h3>Gifts as special as they are</h3>
            </div>
            <div class="gift-card">
                <img src="assets/images/wedding-gifts.jpg" alt="Wedding Gifts">
                <h3>Wedding Gifts</h3>
            </div>
            <div class="gift-card">
                <img src="assets/images/preppy-gifts.jpg" alt="Preppy Gifts">
                <h3>Preppy Gifts</h3>
            </div>
            <div class="gift-card">
                <img src="assets/images/book-lover-gifts.jpg" alt="Book Lover Gifts">
                <h3>Book Lover Gifts</h3>
            </div>
            <div class="gift-card">
                <img src="assets/images/coloring-pages.jpg" alt="Printable Colouring Pages">
                <h3>Printable Colouring Pages</h3>
            </div>
            <div class="gift-card">
                <img src="assets/images/host-gifts.jpg" alt="Host Gifts">
                <h3>Host Gifts</h3>
            </div>
        </div>
    </section>

    <!-- Most Loved Categories -->
    <section class="loved-categories">
        <h2>Shop our most-loved categories</h2>
        <div class="categories-grid">
            <?php foreach($categories as $category): ?>
            <div class="category-card">
                <img src="assets/images/categories/<?= $category['image'] ?>" alt="<?= $category['name'] ?>">
                <h3><?= $category['name'] ?></h3>
            </div>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- Today's Big Deals -->
    <section class="deals-section">
        <div class="deals-header">
            <h2>Today's big deals</h2>
            <div class="deals-timer">
                <span>Fresh deals in</span>
                <div class="timer" id="dealsTimer">04:58:18</div>
            </div>
        </div>
        <div class="deals-container">
            <button class="deals-nav prev" id="dealsPrev">
                <i class="fas fa-chevron-left"></i>
            </button>
            <div class="deals-scroll" id="dealsScroll">
                                 <?php foreach($deals_products as $product): ?>
                 <div class="deal-card">
                     <a href="product.php?id=<?= $product['id'] ?>" style="text-decoration: none; color: inherit;">
                         <div class="deal-image">
                             <img src="assets/images/products/<?= $product['image'] ?>" alt="<?= $product['name'] ?>">
                             <div class="deal-badge"><?= $product['discount'] ?>% off</div>
                         </div>
                         <div class="deal-info">
                             <h4><?= $product['name'] ?></h4>
                             <div class="deal-rating">
                                 <i class="fas fa-star"></i>
                                 <span><?= $product['rating'] ?></span>
                             </div>
                             <div class="deal-price">
                                 <span class="current-price">$<?= number_format($product['discount'] > 0 ? 
                                     $product['price'] * (1 - $product['discount'] / 100) : $product['price'], 2) ?></span>
                                 <span class="original-price">$<?= number_format($product['price'], 2) ?></span>
                             </div>
                             <div class="deal-note">Biggest sale in 60+ days</div>
                         </div>
                     </a>
                 </div>
                 <?php endforeach; ?>
            </div>
            <button class="deals-nav next" id="dealsNext">
                <i class="fas fa-chevron-right"></i>
            </button>
        </div>
    </section>

    <!-- Back to School Section -->
    <section class="back-to-school">
        <div class="school-header">
            <h2>Editors' Picks: Back to School</h2>
            <p>From special staples to first-day outfits, Etsy is every student's stop for school essentials.</p>
            <button class="shop-btn">Shop these unique finds</button>
        </div>
        <div class="school-grid">
            <div class="school-card">
                <img src="assets/images/backpacks.jpg" alt="Backpacks">
            </div>
            <div class="school-card">
                <img src="assets/images/first-day-sign.jpg" alt="First Day Sign">
            </div>
            <div class="school-card">
                <img src="assets/images/embroidered-shirt.jpg" alt="Embroidered Shirt">
            </div>
            <div class="school-card">
                <img src="assets/images/embroidered-sweatshirt.jpg" alt="Embroidered Sweatshirt">
            </div>
            <div class="school-card">
                <img src="assets/images/apple-stickers.jpg" alt="Apple Stickers">
            </div>
            <div class="school-card">
                <img src="assets/images/personalized-pencils.jpg" alt="Personalized Pencils">
            </div>
        </div>
    </section>

    <!-- Save Now Section -->
    <section class="save-now">
        <h2>Save now on standout styles</h2>
        <div class="save-grid">
            <div class="save-card">
                <img src="assets/images/birthday-gifts.jpg" alt="Birthday Gifts">
                <div class="save-content">
                    <h3>Birthday Gifts</h3>
                    <p>up to 20% off</p>
                </div>
            </div>
            <div class="save-card">
                <img src="assets/images/linen-style.jpg" alt="Linen Style">
                <div class="save-content">
                    <h3>Linen Style</h3>
                    <p>up to 20% off</p>
                </div>
            </div>
            <div class="save-card">
                <img src="assets/images/pet-gifts.jpg" alt="Pet Gifts">
                <div class="save-content">
                    <h3>Pet Gifts</h3>
                    <p>up to 20% off</p>
                </div>
            </div>
            <div class="save-card">
                <img src="assets/images/vintage-finds.jpg" alt="Vintage Finds">
                <div class="save-content">
                    <h3>Vintage Finds</h3>
                    <p>up to 20% off</p>
                </div>
            </div>
            <div class="save-card">
                <img src="assets/images/travel-accessories.jpg" alt="Travel Accessories">
                <div class="save-content">
                    <h3>Travel Accessories</h3>
                    <p>up to 30% off</p>
                </div>
            </div>
        </div>
    </section>

    <!-- What is Etsy Section -->
    <section class="what-is-etsy">
        <div class="etsy-info">
            <div class="info-column">
                <h3>A community doing good</h3>
                <p>Etsy is a global online marketplace, where people come together to make, sell, buy, and collect unique items. We're also a community passionate about connecting small-scale entrepreneurs around the world with millions of buyers looking for something special.</p>
            </div>
            <div class="info-column">
                <h3>Support independent creators</h3>
                <p>There's no Etsy warehouse – just millions of people selling the things they love. We make the whole process easy, helping you connect directly with makers to find something extraordinary.</p>
            </div>
            <div class="info-column">
                <h3>Peace of mind</h3>
                <p>Your privacy is the highest priority of our dedicated team. And if you ever need assistance, we're always here to help.</p>
            </div>
        </div>
        <button class="help-btn">Go to Help Centre</button>
    </section>

    <!-- Email Subscription -->
    <section class="email-subscription">
        <div class="subscription-content">
            <p>Yes! Send me exclusive offers, unique gift ideas, and personalised tips for shopping and selling on Etsy.</p>
            <div class="subscription-form">
                <input type="email" placeholder="Enter your email" id="emailInput">
                <button class="subscribe-btn">Subscribe</button>
            </div>
            <p class="renewable">Etsy is powered by 100% renewable electricity.</p>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-content">
            <div class="footer-app">
                <img src="assets/images/logo.png" alt="EtsyClone" class="footer-logo">
                <button class="download-btn">Download the Etsy App</button>
            </div>
            
            <div class="footer-links">
                <div class="footer-column">
                    <h4>Shop</h4>
                    <a href="#">Gift cards</a>
                    <a href="#">Etsy Registry</a>
                    <a href="#">Sitemap</a>
                    <a href="#">Etsy Blog</a>
                    <a href="#">Etsy United Kingdom</a>
                    <a href="#">Etsy Germany</a>
                    <a href="#">Etsy Canada</a>
                </div>
                <div class="footer-column">
                    <h4>Sell</h4>
                    <a href="sell.php">Sell on Etsy</a>
                    <a href="#">Teams</a>
                    <a href="#">Forums</a>
                    <a href="#">Affiliates & Creators</a>
                </div>
                <div class="footer-column">
                    <h4>About</h4>
                    <a href="#">Etsy, Inc.</a>
                    <a href="#">Policies</a>
                    <a href="#">Investors</a>
                    <a href="#">Careers</a>
                    <a href="#">Press</a>
                    <a href="#">Impact</a>
                    <a href="#">Legal Imprint</a>
                </div>
                <div class="footer-column">
                    <h4>Help</h4>
                    <a href="#">Help Centre</a>
                    <a href="#">Privacy settings</a>
                </div>
            </div>
            
            <div class="footer-social">
                <a href="#"><i class="fab fa-instagram"></i></a>
                <a href="#"><i class="fab fa-facebook"></i></a>
                <a href="#"><i class="fab fa-pinterest"></i></a>
                <a href="#"><i class="fab fa-youtube"></i></a>
            </div>
        </div>
        
        <div class="footer-bottom">
            <div class="footer-legal">
                <span>&copy; 2025 EtsyClone, Inc.</span>
                <a href="#">Terms of Use</a>
                <a href="#">Privacy</a>
                <a href="#">Interest-based ads</a>
                <a href="#">Local Shops</a>
                <a href="#">Regions</a>
            </div>
            <div class="footer-region">
                <span>Pakistan | English (UK) | $ (USD)</span>
            </div>
        </div>
    </footer>

    <script src="assets/js/main.js"></script>
    <script src="assets/js/cart.js"></script>
</body>
</html> 