<?php
session_start();
include 'db.php';
$q = $_GET['q'] ?? '';

if ($q !== '') {
    // Intentionally vulnerable SQL query for local SQL injection practice
    $sql = "SELECT * FROM products
            WHERE (name LIKE '%$q%'
            OR category LIKE '%$q%'
            OR brand LIKE '%$q%')
            AND released = 1";
} else {
    $sql = "SELECT * FROM products WHERE released = 1";
}

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Products | NEXORA TECH</title>

<style>
*{margin:0;padding:0;box-sizing:border-box}
body{font-family:Arial,sans-serif;background:#080f1e;color:#f5f7fa}
nav{
    padding:22px 8%;display:flex;justify-content:space-between;
    align-items:center;border-bottom:1px solid #263750
}
.logo{font-size:25px;font-weight:bold;color:#a3ff12}
nav a{color:#dce4ef;text-decoration:none;margin-left:22px}
nav a:hover{color:#a3ff12}
.container{max-width:1200px;margin:45px auto;padding:0 22px}
.heading{margin-bottom:30px}
.heading h1{font-size:34px;margin-bottom:10px}
.heading p{color:#9eacc0}
.search-form{display:flex;gap:10px;margin:25px 0}
.search-form input{
    flex:1;padding:15px;border-radius:8px;
    background:#111d30;border:1px solid #34465f;color:white
}
.search-form button{
    padding:0 25px;background:#a3ff12;border:0;
    border-radius:8px;font-weight:bold;cursor:pointer
}
.categories{display:flex;gap:12px;flex-wrap:wrap;margin-bottom:30px}
.categories a{
    text-decoration:none;color:#dce4ef;background:#17253a;
    padding:11px 19px;border-radius:25px;border:1px solid #34465f;
    transition:.3s
}
.categories a:hover{background:#a3ff12;color:#101827}
.grid{
    display:grid;grid-template-columns:repeat(3,1fr);
    gap:23px
}
.card{
    background:#111d30;border:1px solid #263750;
    border-radius:14px;overflow:hidden;transition:.3s
}
.card:hover{transform:translateY(-7px);border-color:#a3ff12}
.card img{width:100%;height:220px;object-fit:cover;background:#17253a}
.card-content{padding:20px}
.brand{color:#a3ff12;font-size:13px;margin-bottom:9px}
.card h3{font-size:19px;margin-bottom:9px}
.description{color:#9eacc0;font-size:14px;line-height:1.5;min-height:42px}
.category{color:#a3ff12;font-size:12px;margin:12px 0}
.price{font-size:21px;font-weight:bold;margin:15px 0}
.actions{display:flex;gap:10px}
.actions a{
    flex:1;text-align:center;text-decoration:none;padding:12px 8px;
    border-radius:7px;font-size:13px;font-weight:bold
}
.view{background:#203149;color:white}
.add{background:#a3ff12;color:#101827}
.empty{
    grid-column:1/-1;text-align:center;background:#111d30;
    padding:55px;border-radius:13px;color:#aab6c7
}
footer{text-align:center;padding:25px;color:#78869a;margin-top:60px;border-top:1px solid #263750}
@media(max-width:850px){.grid{grid-template-columns:repeat(2,1fr)}}
@media(max-width:550px){
    .grid{grid-template-columns:1fr}
    nav{padding:18px 5%}
    nav a{margin-left:10px;font-size:13px}
    .heading h1{font-size:27px}
    .search-form button{padding:0 15px}
}
</style>
</head>

<body>

<nav>
    <div class="logo">NEXORA TECH</div>
    <div>
        <a href="index.php">Home</a>
        <a href="search.php">Products</a>
        <a href="cart.php">Cart</a>
        <?php if(isset($_SESSION['user_id'])): ?>
            <a href="profile.php">Profile</a>
        <?php else: ?>
            <a href="login.php">Login</a>
        <?php endif; ?>
    </div>
</nav>

<div class="container">

    <div class="heading">
        <h1>Explore Products</h1>
        <p>Find the perfect technology for your everyday needs.</p>
    </div>

    <form class="search-form" method="GET">
        <input type="text" name="q"
               placeholder="Search laptops, keyboards, brands..."
               value="<?php echo htmlspecialchars($q); ?>">
        <button type="submit">Search</button>
    </form>

    <div class="categories">
        <a href="search.php">All Products</a>
        <a href="search.php?q=Laptop">Laptops</a>
        <a href="search.php?q=Keyboard">Keyboards</a>
        <a href="search.php?q=Mouse">Computer Mice</a>
    </div>

    <div class="grid">

    <?php if ($result && $result->num_rows > 0): ?>

        <?php while($product = $result->fetch_assoc()): ?>

            <?php
            $image = !empty($product['image_url'])
                ? $product['image_url']
                : 'https://images.unsplash.com/photo-1496181133206-80ce9b88a853?w=700';

            $brand = !empty($product['brand'])
                ? $product['brand']
                : 'NEXORA TECH';
            ?>

            <div class="card">
                <img src="<?php echo htmlspecialchars($image); ?>"
                     alt="<?php echo htmlspecialchars($product['name']); ?>">

                <div class="card-content">

                    <div class="brand">
                        <?php echo htmlspecialchars($brand); ?>
                    </div>

                    <h3><?php echo htmlspecialchars($product['name']); ?></h3>

                    <p class="description">
                        <?php echo htmlspecialchars($product['description']); ?>
                    </p>

                    <div class="category">
                        <?php echo htmlspecialchars($product['category']); ?>
                    </div>

                    <div class="price">
                        ₹<?php echo number_format($product['price'], 2); ?>
                    </div>

                    <div class="actions">
                        <a class="view"
                           href="product.php?id=<?php echo $product['id']; ?>">
                           View Details
                        </a>

                        <a class="add"
                           href="cart.php?add=<?php echo $product['id']; ?>">
                           Add to Cart
                        </a>
                    </div>

                </div>
            </div>

        <?php endwhile; ?>

    <?php else: ?>

        <div class="empty">
            <h2>No products found</h2>
            <p>Try searching with another product name or category.</p>
        </div>

    <?php endif; ?>

    </div>
</div>

<footer>
    © <?php echo date('Y'); ?> NEXORA TECH. All rights reserved.
</footer>

</body>
</html>
