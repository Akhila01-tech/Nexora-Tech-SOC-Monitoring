<?php
session_start();
include 'db.php';

$id = $_GET['id'] ?? '';

$product = null;

if ($id !== '') {
    // Intentionally vulnerable SQL query for local IDOR / SQL injection lab practice
    $sql = "SELECT * FROM products WHERE id='$id'";
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        $product = $result->fetch_assoc();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>
<?php echo $product ? htmlspecialchars($product['name']) : 'Product Not Found'; ?>
 | NEXORA TECH
</title>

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
.container{max-width:1150px;margin:55px auto;padding:0 22px}
.product-layout{
    display:grid;grid-template-columns:1fr 1fr;gap:55px;
    align-items:center;background:#111d30;border:1px solid #263750;
    padding:35px;border-radius:18px
}
.product-image{
    width:100%;height:440px;object-fit:cover;
    border-radius:13px;background:#17253a
}
.brand{color:#a3ff12;font-size:14px;margin-bottom:15px}
h1{font-size:35px;margin-bottom:15px}
.category{color:#a3ff12;font-size:13px;margin-bottom:20px}
.description{color:#aab6c7;line-height:1.8;margin-bottom:25px}
.price{font-size:30px;color:#a3ff12;font-weight:bold;margin-bottom:25px}
.add-btn{
    display:inline-block;padding:15px 30px;
    background:#a3ff12;color:#101827;text-decoration:none;
    border-radius:8px;font-weight:bold;transition:.3s
}
.add-btn:hover{background:#c0ff58;transform:translateY(-3px)}
.back{display:inline-block;margin-top:25px;color:#a3ff12;text-decoration:none}
.not-found{
    text-align:center;background:#111d30;padding:65px;
    border-radius:15px;border:1px solid #263750
}
.not-found h1{font-size:28px}
.not-found a{color:#a3ff12;text-decoration:none}
footer{text-align:center;padding:25px;color:#78869a;margin-top:65px;border-top:1px solid #263750}
@media(max-width:750px){
    .product-layout{grid-template-columns:1fr;gap:25px;padding:20px}
    .product-image{height:300px}
    h1{font-size:28px}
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

<?php if ($product): ?>

    <?php
    $image = !empty($product['image_url'])
        ? $product['image_url']
        : 'https://images.unsplash.com/photo-1496181133206-80ce9b88a853?w=700';

    $brand = !empty($product['brand'])
        ? $product['brand']
        : 'NEXORA TECH';
    ?>

    <div class="product-layout">

        <div>
            <img class="product-image"
                 src="<?php echo htmlspecialchars($image); ?>"
                 alt="<?php echo htmlspecialchars($product['name']); ?>">
        </div>

        <div>
            <div class="brand">
                <?php echo htmlspecialchars($brand); ?>
            </div>

            <h1><?php echo htmlspecialchars($product['name']); ?></h1>

            <div class="category">
                <?php echo htmlspecialchars($product['category']); ?>
            </div>

            <p class="description">
                <?php echo htmlspecialchars($product['description']); ?>
            </p>

            <div class="price">
                ₹<?php echo number_format($product['price'], 2); ?>
            </div>

            <a class="add-btn"
               href="cart.php?add=<?php echo $product['id']; ?>">
                Add to Cart
            </a>

            <br>

            <a class="back" href="search.php">
                ← Back to Products
            </a>
        </div>

    </div>

<?php else: ?>

    <div class="not-found">
        <h1>Product Not Found</h1>
        <p style="color:#9eacc0;margin:15px 0 25px">
            Sorry, this product is not available.
        </p>
        <a href="search.php">Explore Products →</a>
    </div>

<?php endif; ?>

</div>

<footer>
    © <?php echo date('Y'); ?> NEXORA TECH. All rights reserved.
</footer>

</body>
</html>
