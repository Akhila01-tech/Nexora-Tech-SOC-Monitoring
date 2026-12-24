<?php
session_start();
include 'db.php';

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$message = '';
$success = false;
$order_id = null;

if (empty($_SESSION['cart'])) {
    $cart_empty = true;
} else {
    $cart_empty = false;
}

/* Get cart products */
$cart_products = [];
$total = 0;

foreach ($_SESSION['cart'] as $id => $quantity) {

    $result = $conn->query(
        "SELECT * FROM products WHERE id='$id' AND released=1"
    );

    if ($result && $result->num_rows > 0) {
        $product = $result->fetch_assoc();

        $product['quantity'] = (int)$quantity;
        $product['subtotal'] = $product['price'] * $quantity;

        $cart_products[] = $product;
        $total += $product['subtotal'];
    }
}

/* Place order */
if (isset($_POST['place_order']) && count($cart_products) > 0) {

    $customer_name = $_POST['customer_name'];
    $email = $_POST['email'];
    $address = $_POST['address'];

    $user_id = isset($_SESSION['user_id'])
        ? $_SESSION['user_id']
        : "NULL";

    // Intentionally simple SQL query for local lab practice
    $sql = "INSERT INTO orders
            (user_id, customer_name, email, address, total, status)
            VALUES
            ('$user_id', '$customer_name', '$email', '$address', '$total', 'Pending')";

    if ($conn->query($sql)) {

        $order_id = $conn->insert_id;

        /* Save individual order items */
        foreach ($cart_products as $product) {

            $product_id = $product['id'];
            $product_name = $product['name'];
            $price = $product['price'];
            $quantity = $product['quantity'];
            $subtotal = $product['subtotal'];

            $conn->query(
                "INSERT INTO order_items
                (order_id, product_id, product_name, price, quantity, subtotal)
                VALUES
                ('$order_id', '$product_id', '$product_name',
                 '$price', '$quantity', '$subtotal')"
            );
        }

        /* Record user activity */
        if (isset($_SESSION['user_id'])) {
            $user_id = $_SESSION['user_id'];

            $conn->query(
                "INSERT INTO activities (user_id, activity)
                 VALUES ('$user_id', 'Placed order #$order_id')"
            );
        }

        $_SESSION['cart'] = [];

        $success = true;
        $cart_empty = true;

    } else {
        $message = "Order failed: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Checkout | NEXORA TECH</title>

<style>
*{margin:0;padding:0;box-sizing:border-box}

body{
    font-family:Arial,sans-serif;
    background:#080f1e;
    color:#f5f7fa;
}

nav{
    padding:22px 8%;
    display:flex;
    justify-content:space-between;
    align-items:center;
    border-bottom:1px solid #263750;
}

.logo{
    font-size:25px;
    font-weight:bold;
    color:#a3ff12;
}

nav a{
    color:#dce4ef;
    text-decoration:none;
    margin-left:22px;
}

nav a:hover{color:#a3ff12}

.container{
    max-width:1150px;
    margin:45px auto;
    padding:0 22px;
}

.heading{margin-bottom:30px}

.heading h1{
    font-size:34px;
    margin-bottom:10px;
}

.heading p{color:#9eacc0}

.checkout-layout{
    display:grid;
    grid-template-columns:1fr 370px;
    gap:25px;
}

.panel{
    background:#111d30;
    border:1px solid #263750;
    border-radius:15px;
    padding:27px;
}

.panel h2{
    font-size:21px;
    margin-bottom:22px;
}

label{
    display:block;
    margin:17px 0 8px;
    color:#dce4ef;
    font-size:14px;
}

input,textarea{
    width:100%;
    padding:14px;
    background:#0a1425;
    border:1px solid #34465f;
    border-radius:8px;
    color:white;
    font-size:15px;
    outline:none;
}

input:focus,textarea:focus{
    border-color:#a3ff12;
}

textarea{
    min-height:110px;
    resize:vertical;
}

.place-btn{
    width:100%;
    padding:15px;
    margin-top:25px;
    background:#a3ff12;
    color:#101827;
    border:0;
    border-radius:8px;
    font-size:16px;
    font-weight:bold;
    cursor:pointer;
    transition:.3s;
}

.place-btn:hover{
    background:#c0ff58;
    transform:translateY(-2px);
}

.item{
    display:flex;
    justify-content:space-between;
    gap:15px;
    padding:15px 0;
    border-bottom:1px solid #263750;
}

.item-name{font-weight:bold}
.item-quantity{color:#9eacc0;font-size:13px;margin-top:7px}
.item-price{color:#a3ff12;font-weight:bold}

.summary-row{
    display:flex;
    justify-content:space-between;
    margin-top:20px;
    color:#b9c5d5;
}

.total{
    border-top:1px solid #34465f;
    padding-top:20px;
    margin-top:20px;
    color:#a3ff12;
    font-size:21px;
    font-weight:bold;
}

.message{
    background:#421f2a;
    color:#ffb5c1;
    padding:14px;
    border-radius:8px;
    margin-bottom:20px;
}

.success-box{
    max-width:650px;
    margin:60px auto;
    padding:45px;
    text-align:center;
    background:#111d30;
    border:1px solid #263750;
    border-radius:16px;
}

.success-icon{
    font-size:55px;
    margin-bottom:20px;
}

.success-box h1{
    color:#a3ff12;
    margin-bottom:15px;
}

.success-box p{
    color:#b9c5d5;
    line-height:1.8;
}

.success-box a,.empty a{
    display:inline-block;
    margin-top:25px;
    padding:13px 23px;
    background:#a3ff12;
    color:#101827;
    border-radius:8px;
    text-decoration:none;
    font-weight:bold;
}

.empty{
    text-align:center;
    background:#111d30;
    padding:55px;
    border-radius:15px;
}

.empty p{color:#9eacc0;margin-top:12px}

footer{
    text-align:center;
    padding:25px;
    color:#78869a;
    margin-top:55px;
    border-top:1px solid #263750;
}

@media(max-width:850px){
    .checkout-layout{grid-template-columns:1fr}
}

@media(max-width:550px){
    nav{padding:18px 5%}
    nav a{margin-left:10px;font-size:13px}
    .heading h1{font-size:27px}
    .panel{padding:20px}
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

        <?php if (isset($_SESSION['user_id'])): ?>
            <a href="profile.php">Profile</a>
        <?php else: ?>
            <a href="login.php">Login</a>
        <?php endif; ?>
    </div>
</nav>

<div class="container">

<?php if ($success): ?>

    <div class="success-box">
        <div class="success-icon">✓</div>

        <h1>Order Placed Successfully!</h1>

        <p>
            Thank you for shopping with NEXORA TECH.
            Your order has been received.
        </p>

        <p style="margin-top:15px">
            Order ID: <strong>#<?php echo $order_id; ?></strong>
        </p>

        <p style="margin-top:10px">
            Total: <strong>₹<?php echo number_format($total, 2); ?></strong>
        </p>

        <a href="dashboard.php">View My Dashboard</a>
        <a href="index.php" style="margin-left:8px">Continue Shopping</a>
    </div>

<?php elseif ($cart_empty || count($cart_products) === 0): ?>

    <div class="empty">
        <h2>Your cart is empty</h2>
        <p>Add products to your cart before checkout.</p>
        <a href="search.php">Explore Products</a>
    </div>

<?php else: ?>

    <div class="heading">
        <h1>Checkout</h1>
        <p>Complete your details to place your order.</p>
    </div>

    <?php if ($message !== ''): ?>
        <div class="message">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php endif; ?>

    <div class="checkout-layout">

        <div class="panel">

            <h2>Delivery Information</h2>

            <form method="POST">

                <label>Full Name</label>
                <input type="text"
                       name="customer_name"
                       placeholder="Enter your full name"
                       value="<?php echo isset($_SESSION['username']) ? htmlspecialchars($_SESSION['username']) : ''; ?>"
                       required>

                <label>Email Address</label>
                <input type="email"
                       name="email"
                       placeholder="Enter your email address"
                       value="<?php echo isset($_SESSION['email']) ? htmlspecialchars($_SESSION['email']) : ''; ?>"
                       required>

                <label>Delivery Address</label>
                <textarea name="address"
                          placeholder="Enter your complete delivery address"
                          required></textarea>

                <button type="submit"
                        name="place_order"
                        class="place-btn">
                    Place Order
                </button>

            </form>

        </div>

        <div class="panel">

            <h2>Order Summary</h2>

            <?php foreach ($cart_products as $product): ?>

                <div class="item">
                    <div>
                        <div class="item-name">
                            <?php echo htmlspecialchars($product['name']); ?>
                        </div>

                        <div class="item-quantity">
                            Quantity: <?php echo $product['quantity']; ?>
                        </div>
                    </div>

                    <div class="item-price">
                        ₹<?php echo number_format($product['subtotal'], 2); ?>
                    </div>
                </div>

            <?php endforeach; ?>

            <div class="summary-row">
                <span>Subtotal</span>
                <span>₹<?php echo number_format($total, 2); ?></span>
            </div>

            <div class="summary-row">
                <span>Shipping</span>
                <span>Free</span>
            </div>

            <div class="summary-row total">
                <span>Total</span>
                <span>₹<?php echo number_format($total, 2); ?></span>
            </div>

        </div>

    </div>

<?php endif; ?>

</div>

<footer>
    © <?php echo date('Y'); ?> NEXORA TECH. All rights reserved.
</footer>

</body>
</html>
