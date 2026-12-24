
<?php
session_start();
include 'db.php';

$products = $conn->query(
    "SELECT * FROM products WHERE released = 1 ORDER BY id ASC"
);

function getProductImage($product) {
    if (!empty($product['image_url'])) {
        return $product['image_url'];
    }

    $name = strtolower($product['name']);

    if (strpos($name, 'laptop') !== false) {
        return 'https://images.unsplash.com/photo-1496181133206-80ce9b88a853?w=800';
    }

    if (strpos($name, 'keyboard') !== false) {
        return 'https://images.unsplash.com/photo-1587829741301-dc798b83add3?w=800';
    }

    if (strpos($name, 'mouse') !== false) {
        return 'https://images.unsplash.com/photo-1527814050087-3793815479db?w=800';
    }

    return 'https://images.unsplash.com/photo-1498049794561-7780e7231661?w=800';
}

function getProductCategory($product) {
    $category = strtolower($product['category'] ?? '');

    if (strpos($category, 'laptop') !== false) return 'Laptops';
    if (strpos($category, 'keyboard') !== false) return 'Keyboards';
    if (strpos($category, 'mouse') !== false) return 'Computer Mice';

    return 'Technology';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>NEXORA TECH | Premium Technology Store</title>

<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
:root {
    --bg:#080e19;
    --surface:#101a2a;
    --surface2:#142237;
    --green:#b7f34a;
    --white:#f5f7fa;
    --muted:#98a7b9;
    --border:rgba(255,255,255,.09);
}

* {
    margin:0;
    padding:0;
    box-sizing:border-box;
}

html { scroll-behavior:smooth; }

body {
    background:var(--bg);
    color:var(--white);
    font-family:'DM Sans',sans-serif;
    overflow-x:hidden;
}

a { text-decoration:none; color:inherit; }

/* NAVBAR */

header {
    min-height:80px;
    padding:15px 7%;
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:20px;
    background:rgba(8,14,25,.92);
    backdrop-filter:blur(18px);
    border-bottom:1px solid var(--border);
    position:sticky;
    top:0;
    z-index:100;
}

.logo {
    font:700 25px 'Space Grotesk';
    letter-spacing:-1px;
    white-space:nowrap;
}

.logo span { color:var(--green); }

.nav-links {
    display:flex;
    align-items:center;
    gap:28px;
}

.nav-links a {
    color:#c1cbd8;
    font-size:14px;
    transition:.3s;
}

.nav-links a:hover { color:var(--green); }

.nav-actions {
    display:flex;
    align-items:center;
    gap:10px;
}

.login-btn,.register-btn,.cart-btn {
    padding:11px 16px;
    border-radius:7px;
    font-size:13px;
    font-weight:700;
    transition:.3s;
}

.login-btn {
    border:1px solid var(--border);
}

.register-btn,.cart-btn {
    background:var(--green);
    color:#101a0b;
}

.login-btn:hover,.register-btn:hover,.cart-btn:hover {
    transform:translateY(-3px);
}

/* HERO */

.hero {
    min-height:580px;
    padding:75px 8%;
    display:grid;
    grid-template-columns:1fr 1fr;
    align-items:center;
    gap:55px;
    position:relative;
    overflow:hidden;
    background:
        radial-gradient(ellipse at 80% 40%,#18344b 0%,transparent 45%),
        linear-gradient(120deg,#0b1525,#101e31);
}

.hero::before {
    content:"";
    position:absolute;
    width:420px;
    height:420px;
    border-radius:50%;
    border:1px solid #b7f34a20;
    right:8%;
    top:12%;
    animation:rotateCircle 25s linear infinite;
}

.hero-content {
    position:relative;
    z-index:2;
    animation:heroEnter 1s ease both;
}

.eyebrow {
    color:var(--green);
    font-size:12px;
    letter-spacing:4px;
    font-weight:800;
}

.hero h1 {
    font:700 clamp(43px,5.4vw,72px)/1.08 'Space Grotesk';
    letter-spacing:-3px;
    margin:24px 0;
}

.hero h1 span { color:var(--green); }

.hero-content p {
    color:#a7b5c6;
    font-size:16px;
    line-height:1.9;
    max-width:490px;
}

.hero-buttons {
    display:flex;
    gap:15px;
    margin-top:35px;
    flex-wrap:wrap;
}

.primary-btn,.secondary-btn {
    padding:15px 25px;
    border-radius:7px;
    font-weight:800;
    transition:.3s;
}

.primary-btn {
    background:var(--green);
    color:#101a0b;
}

.secondary-btn {
    border:1px solid #526176;
}

.primary-btn:hover {
    transform:translateY(-5px);
    box-shadow:0 12px 30px #b7f34a35;
}

.secondary-btn:hover {
    border-color:var(--green);
    color:var(--green);
}

.hero-visual {
    position:relative;
    z-index:2;
    animation:visualEnter 1.2s ease both;
}

.hero-visual img {
    width:100%;
    height:370px;
    object-fit:cover;
    border-radius:20px;
    box-shadow:0 30px 80px #0008;
    animation:floating 5s ease-in-out infinite;
}

.floating-card {
    position:absolute;
    bottom:22px;
    left:-25px;
    padding:17px 22px;
    background:#101e30ed;
    border:1px solid #ffffff20;
    backdrop-filter:blur(15px);
    border-radius:10px;
    animation:floating 4s ease-in-out infinite;
}

.floating-card strong {
    color:var(--green);
    font-size:18px;
}

.floating-card p {
    font-size:12px;
    color:var(--muted);
    margin-top:4px;
}

/* TRUST */

.trust-strip {
    display:grid;
    grid-template-columns:repeat(3,1fr);
    padding:25px 8%;
    background:#0d1828;
    border-top:1px solid var(--border);
    border-bottom:1px solid var(--border);
    text-align:center;
}

.trust-item {
    color:#bdc8d5;
    font-size:14px;
}

.trust-item span {
    color:var(--green);
    margin-right:8px;
}

/* SECTION */

.section { padding:80px 8%; }

.section-heading { margin-bottom:35px; }

.section-heading small {
    color:var(--green);
    letter-spacing:3px;
    font-weight:800;
    font-size:11px;
}

.section-heading h2 {
    font:700 36px 'Space Grotesk';
    margin-top:12px;
}

.section-heading p {
    color:var(--muted);
    margin-top:10px;
    font-size:14px;
}

/* CATEGORIES */

.category-grid {
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:22px;
}

.category-card {
    height:255px;
    position:relative;
    overflow:hidden;
    border-radius:14px;
    border:1px solid var(--border);
    background:var(--surface);
}

.category-card img {
    width:100%;
    height:100%;
    object-fit:cover;
    transition:transform .7s ease;
}

.category-card:hover img { transform:scale(1.12); }

.category-overlay {
    position:absolute;
    inset:0;
    background:linear-gradient(transparent 10%,rgba(3,8,16,.95));
    display:flex;
    flex-direction:column;
    justify-content:flex-end;
    padding:25px;
}

.category-overlay h3 {
    font:700 24px 'Space Grotesk';
}

.category-overlay span {
    color:var(--green);
    font-size:13px;
    margin-top:7px;
}

/* PRODUCTS */

.product-grid {
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(240px,1fr));
    gap:24px;
}

.product-card {
    background:var(--surface);
    border:1px solid var(--border);
    border-radius:14px;
    overflow:hidden;
    transition:.35s;
}

.product-card:hover {
    transform:translateY(-9px);
    border-color:#b7f34a70;
    box-shadow:0 20px 45px #0005;
}

.product-image {
    height:215px;
    overflow:hidden;
    background:var(--surface2);
}

.product-image img {
    width:100%;
    height:100%;
    object-fit:cover;
    transition:transform .65s ease;
}

.product-card:hover .product-image img {
    transform:scale(1.09);
}

.product-info { padding:21px; }

.product-category {
    font-size:11px;
    text-transform:uppercase;
    letter-spacing:2px;
    color:var(--green);
    font-weight:800;
}

.product-brand {
    font-size:12px;
    color:var(--muted);
    margin-top:7px;
}

.product-info h3 {
    font:600 19px 'Space Grotesk';
    margin:10px 0;
}

.product-info p {
    color:var(--muted);
    font-size:13px;
    line-height:1.6;
    min-height:42px;
}

.product-price {
    font-size:22px;
    font-weight:800;
    margin:17px 0;
}

.product-buttons {
    display:flex;
    gap:9px;
}

.product-buttons a {
    flex:1;
    text-align:center;
    padding:12px 8px;
    border-radius:6px;
    font-size:12px;
    font-weight:800;
    transition:.3s;
}

.details-btn {
    background:var(--green);
    color:#101a0b;
}

.add-btn {
    border:1px solid #53647a;
    color:white;
}

.product-buttons a:hover { transform:translateY(-3px); }

/* PROMO */

.promo {
    margin:0 8% 80px;
    padding:55px;
    border-radius:17px;
    background:linear-gradient(110deg,#b7f34a,#a4dc45);
    color:#101a0b;
    display:flex;
    justify-content:space-between;
    align-items:center;
    gap:25px;
}

.promo h2 { font:700 34px 'Space Grotesk'; }
.promo p { margin-top:12px; }

.promo a {
    background:#101a0b;
    color:white;
    padding:15px 25px;
    border-radius:7px;
    font-weight:800;
    transition:.3s;
    white-space:nowrap;
}

.promo a:hover { transform:scale(1.05); }

/* FOOTER */

footer {
    background:#0b1422;
    border-top:1px solid var(--border);
    padding:50px 8% 25px;
}

.footer-main {
    display:grid;
    grid-template-columns:2fr 1fr 1fr;
    gap:35px;
    padding-bottom:35px;
}

.footer-brand {
    font:700 25px 'Space Grotesk';
    color:var(--green);
}

.footer-main p {
    color:var(--muted);
    font-size:13px;
    line-height:1.8;
    margin-top:13px;
    max-width:320px;
}

.footer-main h4 { margin-bottom:17px; }

.footer-main a {
    display:block;
    color:var(--muted);
    font-size:13px;
    margin:12px 0;
    transition:.3s;
}

.footer-main a:hover { color:var(--green); }

.footer-bottom {
    border-top:1px solid var(--border);
    padding-top:22px;
    color:#8190a3;
    font-size:12px;
    display:flex;
    justify-content:space-between;
    flex-wrap:wrap;
    gap:12px;
}

/* MOTIONS */

.reveal {
    opacity:0;
    transform:translateY(35px);
    transition:opacity .8s ease,transform .8s ease;
}

.reveal.show {
    opacity:1;
    transform:translateY(0);
}

@keyframes heroEnter {
    from {opacity:0;transform:translateX(-35px)}
    to {opacity:1;transform:translateX(0)}
}

@keyframes visualEnter {
    from {opacity:0;transform:translateX(35px)}
    to {opacity:1;transform:translateX(0)}
}

@keyframes floating {
    0%,100% {transform:translateY(0)}
    50% {transform:translateY(-13px)}
}

@keyframes rotateCircle {
    from {transform:rotate(0deg)}
    to {transform:rotate(360deg)}
}

/* MOBILE */

@media(max-width:900px) {
    header {padding:15px 4%}
    .nav-links {gap:14px}
    .hero {padding:65px 6%;gap:30px}
    .section {padding:65px 6%}
    .promo {margin-left:6%;margin-right:6%}
}

@media(max-width:650px) {
    header {
        height:auto;
        flex-wrap:wrap;
        gap:15px;
    }

    .nav-links {
        order:3;
        width:100%;
        justify-content:space-between;
        gap:8px;
    }

    .nav-links a {font-size:12px}
    .nav-actions {gap:6px}
    .nav-actions a {font-size:11px;padding:9px}

    .hero {
        grid-template-columns:1fr;
        padding:55px 6%;
    }

    .hero h1 {letter-spacing:-2px}
    .hero-visual img {height:260px}
    .floating-card {left:10px}

    .trust-strip {
        grid-template-columns:1fr;
        gap:17px;
    }

    .section {padding:55px 6%}
    .section-heading h2 {font-size:29px}
    .category-grid {grid-template-columns:1fr}
    .category-card {height:220px}

    .promo {
        margin:0 6% 55px;
        padding:32px 25px;
        flex-direction:column;
        align-items:flex-start;
    }

    .promo h2 {font-size:27px}
    .footer-main {grid-template-columns:1fr}
}

@media(prefers-reduced-motion:reduce) {
    *,*::before,*::after {
        animation-duration:.01ms !important;
        transition-duration:.01ms !important;
        scroll-behavior:auto !important;
    }
}

/* PROFILE DROPDOWN - added without changing the original theme */

.profile-menu {
    position: relative;
}

.profile-btn {
    display: flex;
    align-items: center;
    gap: 9px;
    padding: 11px 14px;
    border: 1px solid var(--border);
    border-radius: 7px;
    background: var(--surface);
    color: var(--white);
    font-family: inherit;
    font-size: 13px;
    font-weight: 700;
    cursor: pointer;
    transition: .3s;
}

.profile-btn:hover {
    border-color: var(--green);
    color: var(--green);
}

.profile-icon {
    width: 27px;
    height: 27px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    background: var(--green);
    color: #101a0b;
}

.profile-dropdown {
    display: none;
    position: absolute;
    right: 0;
    top: calc(100% + 10px);
    width: 190px;
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: 9px;
    overflow: hidden;
    z-index: 999;
    box-shadow: 0 15px 35px #0008;
}

.profile-dropdown.show {
    display: block;
    animation: profileDrop .18s ease;
}

@keyframes profileDrop {
    from { opacity: 0; transform: translateY(-7px); }
    to { opacity: 1; transform: translateY(0); }
}

.profile-dropdown a {
    display: block;
    padding: 13px 16px;
    color: var(--white);
    font-size: 13px;
    transition: .2s;
}

.profile-dropdown a:hover {
    background: var(--surface2);
    color: var(--green);
}

.profile-dropdown .logout-link {
    color: #ff7777;
    border-top: 1px solid var(--border);
}

@media(max-width:650px) {
    .profile-btn {
        padding: 8px;
        gap: 5px;
        font-size: 11px;
    }

    .profile-icon {
        width: 24px;
        height: 24px;
    }
}

</style>
</head>

<body>

<header>
    <a href="index.php" class="logo">NEXORA <span>TECH.</span></a>

    <nav class="nav-links">
        <a href="index.php">Home</a>
        <a href="#categories">Categories</a>
        <a href="#products">Products</a>
        <a href="search.php">Explore</a>
    </nav>

    <div class="nav-actions">

        <?php if (isset($_SESSION['user_id'])): ?>

            <div class="profile-menu">
                <button type="button" class="profile-btn" onclick="toggleProfileMenu(event)">
                    <span class="profile-icon">👤</span>
                    <span><?php echo htmlspecialchars($_SESSION['username'] ?? 'Account'); ?></span>
                    <span class="profile-arrow">⌄</span>
                </button>

                <div class="profile-dropdown" id="profileDropdown">
                    <a href="profile.php">My Profile</a>
                    <a href="dashboard.php">Dashboard</a>

                    <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                        <a href="admin.php">Admin Panel</a>
                    <?php endif; ?>

                    <a href="logout.php" class="logout-link">Logout</a>
                </div>
            </div>

        <?php else: ?>

            <a href="login.php" class="login-btn">Login</a>
            <a href="register.php" class="register-btn">Register</a>

        <?php endif; ?>

        <a href="cart.php" class="cart-btn">Cart 🛒</a>
    </div>
</header>

<section class="hero">

    <div class="hero-content">
        <div class="eyebrow">WELCOME TO NEXORA TECH</div>

        <h1>
            Discover the<br>
            Future of <span>Technology.</span>
        </h1>

        <p>
            Explore premium laptops, keyboards, computer accessories
            and modern technology designed to elevate your everyday life.
        </p>

        <div class="hero-buttons">
            <a href="#products" class="primary-btn">Explore Collection →</a>
            <a href="#categories" class="secondary-btn">Discover More</a>
        </div>
    </div>

    <div class="hero-visual">
        <img
            src="https://images.unsplash.com/photo-1498049794561-7780e7231661?w=1200"
            alt="Technology collection"
        >

        <div class="floating-card">
            <strong>Next Generation</strong>
            <p>Technology for everyday life</p>
        </div>
    </div>

</section>

<section class="trust-strip">
    <div class="trust-item"><span>✦</span> Modern Technology</div>
    <div class="trust-item"><span>✦</span> Premium Collection</div>
    <div class="trust-item"><span>✦</span> Smart Shopping</div>
</section>

<section class="section reveal" id="categories">

    <div class="section-heading">
        <small>SHOP BY CATEGORY</small>
        <h2>Explore Our Collection</h2>
        <p>Choose your category and discover products from different brands.</p>
    </div>

    <div class="category-grid">

        <a href="search.php?q=Laptop" class="category-card">
            <img src="https://images.unsplash.com/photo-1496181133206-80ce9b88a853?w=800" alt="Laptop collection">
            <div class="category-overlay">
                <h3>Laptops</h3>
                <span>Explore laptops →</span>
            </div>
        </a>

        <a href="search.php?q=Keyboard" class="category-card">
            <img src="https://images.unsplash.com/photo-1587829741301-dc798b83add3?w=800" alt="Keyboard collection">
            <div class="category-overlay">
                <h3>Keyboards</h3>
                <span>Explore keyboards →</span>
            </div>
        </a>

        <a href="search.php?q=Mouse" class="category-card">
            <img src="https://images.unsplash.com/photo-1527814050087-3793815479db?w=800" alt="Computer mouse collection">
            <div class="category-overlay">
                <h3>Computer Mice</h3>
                <span>Explore mice →</span>
            </div>
        </a>

    </div>

</section>

<section class="section reveal" id="products">

    <div class="section-heading">
        <small>OUR PRODUCTS</small>
        <h2>Featured Collection</h2>
        <p>Explore products from different technology brands.</p>
    </div>

    <div class="product-grid">

        <?php if ($products && $products->num_rows > 0): ?>

            <?php while($product = $products->fetch_assoc()): ?>

                <?php
                $image = getProductImage($product);
                $category = getProductCategory($product);
                ?>

                <article class="product-card">

                    <a href="product.php?id=<?php echo $product['id']; ?>">
                        <div class="product-image">
                            <img
                                src="<?php echo htmlspecialchars($image); ?>"
                                alt="<?php echo htmlspecialchars($product['name']); ?>"
                                loading="lazy"
                            >
                        </div>
                    </a>

                    <div class="product-info">

                        <div class="product-category">
                            <?php echo htmlspecialchars($category); ?>
                        </div>

                        <div class="product-brand">
                            Brand: <?php echo htmlspecialchars($product['brand'] ?? 'NEXORA'); ?>
                        </div>

                        <h3><?php echo htmlspecialchars($product['name']); ?></h3>

                        <p>
                            <?php
                            echo htmlspecialchars(
                                substr($product['description'] ?? 'Explore this product at NEXORA TECH.', 0, 90)
                            );
                            ?>
                        </p>

                        <div class="product-price">
                            ₹<?php echo number_format((float)$product['price'], 2); ?>
                        </div>

                        <div class="product-buttons">

                            <a
                                href="product.php?id=<?php echo $product['id']; ?>"
                                class="details-btn"
                            >
                                View Details
                            </a>

                            <a
                                href="cart.php?add=<?php echo $product['id']; ?>"
                                class="add-btn"
                            >
                                Add to Cart
                            </a>

                        </div>

                    </div>

                </article>

            <?php endwhile; ?>

        <?php else: ?>

            <p>No products available at the moment.</p>

        <?php endif; ?>

    </div>

</section>

<section class="promo reveal">

    <div>
        <h2>Upgrade Your Digital World.</h2>
        <p>Discover technology that makes every day smarter.</p>
    </div>

    <a href="#products">Shop Collection →</a>

</section>

<footer>

    <div class="footer-main">

        <div>
            <div class="footer-brand">NEXORA TECH.</div>
            <p>
                Technology for a Smarter Tomorrow.
                Discover modern devices and accessories
                for your digital lifestyle.
            </p>
        </div>

        <div>
            <h4>Explore</h4>
            <a href="index.php">Home</a>
            <a href="#categories">Categories</a>
            <a href="#products">Products</a>
            <a href="search.php">Search</a>
        </div>

        <div>
            <h4>My Account</h4>
            <a href="login.php">Login</a>
            <a href="register.php">Register</a>
            <a href="cart.php">Shopping Cart</a>
        </div>

    </div>

    <div class="footer-bottom">
        <span>© <?php echo date('Y'); ?> NEXORA TECH. All rights reserved.</span>
        <span>Designed for a smarter digital experience.</span>
    </div>

</footer>

<script>

function toggleProfileMenu(event) {
    event.stopPropagation();
    const dropdown = document.getElementById('profileDropdown');
    if (dropdown) {
        dropdown.classList.toggle('show');
    }
}

document.addEventListener('click', function(event) {
    const menu = document.querySelector('.profile-menu');
    const dropdown = document.getElementById('profileDropdown');

    if (menu && dropdown && !menu.contains(event.target)) {
        dropdown.classList.remove('show');
    }
});

const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.classList.add('show');
            observer.unobserve(entry.target);
        }
    });
}, { threshold: 0.12 });

document.querySelectorAll('.reveal').forEach(element => {
    observer.observe(element);
});
</script>

</body>
</html>

