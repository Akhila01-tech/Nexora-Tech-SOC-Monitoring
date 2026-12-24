<?php
session_start();
include 'db.php';

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$message = '';

/* Add product to cart */
if (isset($_GET['add'])) {
    $id = $_GET['add'];

    $check = $conn->query("SELECT id FROM products WHERE id='$id' AND released=1");

    if ($check && $check->num_rows > 0) {
        if (isset($_SESSION['cart'][$id])) {
            $_SESSION['cart'][$id]++;
        } else {
            $_SESSION['cart'][$id] = 1;
        }

        $message = "Product added to your cart.";
    }
}

/* Update quantities */
if (isset($_POST['update_cart'])) {
    foreach ($_POST['quantity'] as $id => $quantity) {
        $quantity = (int)$quantity;

        if ($quantity <= 0) {
            unset($_SESSION['cart'][$id]);
        } else {
            $_SESSION['cart'][$id] = $quantity;
        }
    }

    $message = "Cart updated successfully.";
}

/* Remove item */
if (isset($_GET['remove'])) {
    $id = $_GET['remove'];
    unset($_SESSION['cart'][$id]);
    $message = "Product removed from cart.";
}

$cart_products = [];
$total = 0;

foreach ($_SESSION['cart'] as $id => $quantity) {
    $result = $conn->query("SELECT * FROM products WHERE id='$id'");

    if ($result && $result->num_rows > 0) {
        $product = $result->fetch_assoc();

        $product['quantity'] = $quantity;
        $product['subtotal'] = $product['price'] * $quantity;

        $cart_products[] = $product;
        $total += $product['subtotal'];
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Shopping Cart | NEXORA TECH</title>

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
.container{max-width:1150px;margin:50px auto;padding:0 22px}
.heading{margin-bottom:30px}
.heading h1{font-size:34px;margin-bottom:10px}
.heading p{color:#9eacc0}
.cart-layout{display:grid;grid-template-columns:1fr 330px;gap:25px}
.cart-box,.summary{
    background:#111d30;border:1px solid #263750;
    border-radius:15px;padding:24px
}
.cart-item{
    display:grid;grid-template-columns:1fr 110px 110px 75px;
    gap:15px;align-items:center;padding:20px 0;
    border-bottom:1px solid #263750
}
.product-name{font-weight:bold;margin-bottom:7px}
.product-category{color:#9eacc0;font-size:13px}
.price{color:#a3ff12;font-weight:bold}
.quantity input{
    width:75px;padding:10px;background:#0a1425;color:white;
    border:1px solid #34465f;border-radius:7px
}
.remove{color:#ff8998;text-decoration:none;font-size:13px}
.update-btn,.checkout-btn{
    display:block;width:100%;text-align:center;padding:13px;
    border:0;border-radius:8px;background:#a3ff12;
    color:#101827;font-weight:bold;text-decoration:none;cursor:pointer
}
.update-btn{margin-top:20px}
.summary h2{font-size:21px;margin-bottom:20px}
.summary-row{
    display:flex;justify-content:space-between;
    margin:17px 0;color:#b9c5d5
}
.summary-total{
    border-top:1px solid #34465f;padding-top:20px;
    font-size:20px;font-weight:bold;color:white
}
.checkout-btn{margin-top:22px}
.continue{
    display:block;text-align:center;margin-top:18px;
    color:#a3ff12;text-decoration:none
}
.message{
    padding:13px;background:#183b2a;color:#b8ffca;
    border-radius:8px;margin-bottom:20px
}
.empty{text-align:center;padding:60px 20px}
.empty h2{margin-bottom:12px}
.empty p{color:#9eacc0;margin-bottom:22px}
.empty a{color:#a3ff12;text-decoration:none}
footer{
    text-align:center;padding:25px;color:#78869a;
    border-top:1px solid #263750;margin-top:50px
}
@media(max-width:800px){
    .cart-layout{grid-template-columns:1fr}
}
@media(max-width:550px){
    nav{padding:18px 5%}
    nav a{margin-left:10px;font-size:13px}
    .cart-item{grid-template-columns:1fr 75px;gap:12px}
    .heading h1{font-size:27px}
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
    </div>
</nav>

<div class="container">

    <div class="heading">
        <h1>Shopping Cart</h1>
        <p>Review your selected products before checkout.</p>
    </div>

    <?php if ($message !== ''): ?>
        <div class="message"><?php echo htmlspecialchars($message); ?></div>
    <?php endif; ?>

    <?php if (count($cart_products) > 0): ?>

    <div class="cart-layout">

        <div class="cart-box">

            <form method="POST">
                <?php foreach ($cart_products as $product): ?>

                <div class="cart-item">

                    <div>
                        <div class="product-name">
                            <?php echo htmlspecialchars($product['name']); ?>
                        </div>
                        <div class="product-category">
                            <?php echo htmlspecialchars($product['category']); ?>
                        </div>
                        <div class="price">
                            ₹<?php echo number_format($product['price'], 2); ?>
                        </div>
                    </div>

                    <div class="quantity">
                        <input type="number"
                               name="quantity[<?php echo $product['id']; ?>]"
                               value="<?php echo $product['quantity']; ?>"
                               min="0">
                    </div>

                    <div class="price">
                        ₹<?php echo number_format($product['subtotal'], 2); ?>
                    </div>

                    <div>
                        <a class="remove"
                           href="cart.php?remove=<?php echo $product['id']; ?>">
                           Remove
                        </a>
                    </div>

                </div>

                <?php endforeach; ?>

                <button type="submit" name="update_cart" class="update-btn">
                    Update Cart
                </button>
            </form>

        </div>

        <div class="summary">
            <h2>Order Summary</h2>

            <div class="summary-row">
                <span>Subtotal</span>
                <span>₹<?php echo number_format($total, 2); ?></span>
            </div>

            <div class="summary-row">
                <span>Shipping</span>
                <span>Free</span>
            </div>

            <div class="summary-row summary-total">
                <span>Total</span>
                <span>₹<?php echo number_format($total, 2); ?></span>
            </div>

            <a href="checkout.php" class="checkout-btn">
                Proceed to Checkout
            </a>

            <a href="index.php" class="continue">
                Continue Shopping
            </a>
        </div>

    </div>

    <?php else: ?>

    <div class="cart-box empty">
        <h2>Your cart is empty</h2>
        <p>Looks like you haven't added any products yet.</p>
        <a href="index.php">Explore Products →</a>
    </div>

    <?php endif; ?>

</div>

<footer>
    © <?php echo date('Y'); ?> NEXORA TECH. All rights reserved.
</footer>

</body>
</html>
