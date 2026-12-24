<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

$message = '';

/* Update order status */
if (isset($_POST['update_status'])) {
    $order_id = $_POST['order_id'];
    $status = $_POST['status'];

    $conn->query("UPDATE orders SET status='$status' WHERE id='$order_id'");
    $message = "Order status updated successfully.";
}

/* Delete product */
if (isset($_GET['delete_product'])) {
    $id = $_GET['delete_product'];

    $conn->query("DELETE FROM products WHERE id='$id'");
    $message = "Product deleted successfully.";
}

/* Dashboard counts */
$product_count = $conn->query("SELECT COUNT(*) AS total FROM products")->fetch_assoc()['total'];
$user_count = $conn->query("SELECT COUNT(*) AS total FROM users")->fetch_assoc()['total'];
$order_count = $conn->query("SELECT COUNT(*) AS total FROM orders")->fetch_assoc()['total'];

$revenue = $conn->query(
    "SELECT SUM(total) AS revenue FROM orders WHERE status='Completed'"
)->fetch_assoc()['revenue'];

$products = $conn->query("SELECT * FROM products ORDER BY id DESC");
$orders = $conn->query("SELECT * FROM orders ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard | NEXORA TECH</title>

<style>
*{margin:0;padding:0;box-sizing:border-box}
body{font-family:Arial,sans-serif;background:#080f1e;color:#f5f7fa}
.sidebar{
    position:fixed;left:0;top:0;width:245px;height:100vh;
    background:#101c2e;padding:30px 20px;border-right:1px solid #263750
}
.logo{font-size:23px;font-weight:bold;color:#a3ff12;margin-bottom:40px}
.sidebar a{
    display:block;color:#c4cede;text-decoration:none;padding:14px;
    margin:8px 0;border-radius:8px
}
.sidebar a:hover{background:#203149;color:#a3ff12}
.main{margin-left:245px;padding:35px}
.topbar{display:flex;justify-content:space-between;align-items:center;margin-bottom:30px}
.topbar h1{font-size:29px}
.topbar p{color:#9eacc0;margin-top:8px}
.topbar a{color:#a3ff12;text-decoration:none}
.stats{display:grid;grid-template-columns:repeat(4,1fr);gap:18px;margin-bottom:30px}
.stat{
    background:#111d30;border:1px solid #263750;border-radius:13px;
    padding:23px;transition:.3s
}
.stat:hover{transform:translateY(-5px);border-color:#a3ff12}
.stat p{color:#9eacc0;font-size:14px}
.stat h2{font-size:28px;margin-top:12px;color:#a3ff12}
.panel{
    background:#111d30;border:1px solid #263750;
    border-radius:14px;padding:23px;margin-bottom:28px
}
.panel h2{font-size:21px;margin-bottom:20px}
table{width:100%;border-collapse:collapse;min-width:650px}
th,td{text-align:left;padding:15px;border-bottom:1px solid #263750;font-size:14px}
th{color:#a3ff12;background:#17253a}
td{color:#dce4ef}
.table-wrap{overflow-x:auto}
select{
    background:#0a1425;color:white;border:1px solid #34465f;
    padding:8px;border-radius:6px
}
button{
    background:#a3ff12;color:#101827;border:0;padding:9px 13px;
    border-radius:6px;font-weight:bold;cursor:pointer
}
.delete{color:#ff8c9a;text-decoration:none}
.message{background:#183b2a;color:#b8ffca;padding:13px;border-radius:8px;margin-bottom:20px}
.status{display:flex;gap:7px;align-items:center}
.logout{color:#ff9aa9!important}
@media(max-width:900px){
    .sidebar{width:190px}
    .main{margin-left:190px;padding:25px}
    .stats{grid-template-columns:repeat(2,1fr)}
}
@media(max-width:600px){
    .sidebar{position:relative;width:100%;height:auto;padding:15px}
    .sidebar a{display:inline-block;padding:9px}
    .logo{margin-bottom:10px}
    .main{margin:0;padding:18px}
    .stats{grid-template-columns:1fr 1fr}
    .topbar h1{font-size:23px}
}
</style>
</head>

<body>

<div class="sidebar">
    <div class="logo">NEXORA TECH</div>
    <a href="admin.php">Dashboard</a>
    <a href="#products">Products</a>
    <a href="#orders">Orders</a>
    <a href="index.php">View Website</a>
    <a href="logout.php" class="logout">Logout</a>
</div>

<div class="main">

    <div class="topbar">
        <div>
            <h1>Admin Dashboard</h1>
            <p>Welcome back, <?php echo htmlspecialchars($_SESSION['username']); ?>.</p>
        </div>
        <a href="profile.php">My Profile</a>
    </div>

    <?php if ($message !== ''): ?>
        <div class="message"><?php echo htmlspecialchars($message); ?></div>
    <?php endif; ?>

    <div class="stats">
        <div class="stat">
            <p>Total Products</p>
            <h2><?php echo $product_count; ?></h2>
        </div>
        <div class="stat">
            <p>Total Users</p>
            <h2><?php echo $user_count; ?></h2>
        </div>
        <div class="stat">
            <p>Total Orders</p>
            <h2><?php echo $order_count; ?></h2>
        </div>
        <div class="stat">
            <p>Completed Revenue</p>
            <h2>₹<?php echo number_format((float)$revenue, 2); ?></h2>
        </div>
    </div>

    <div class="panel" id="products">
        <h2>Product Management</h2>
        <div class="table-wrap">
        <table>
            <tr>
                <th>ID</th>
                <th>Product</th>
                <th>Category</th>
                <th>Price</th>
                <th>Availability</th>
                <th>Action</th>
            </tr>

            <?php while ($product = $products->fetch_assoc()): ?>
            <tr>
                <td>#<?php echo $product['id']; ?></td>
                <td><?php echo htmlspecialchars($product['name']); ?></td>
                <td><?php echo htmlspecialchars($product['category']); ?></td>
                <td>₹<?php echo number_format($product['price'], 2); ?></td>
                <td><?php echo $product['released'] ? 'Available' : 'Hidden'; ?></td>
                <td>
                    <a class="delete"
                       href="admin.php?delete_product=<?php echo $product['id']; ?>"
                       onclick="return confirm('Delete this product?')">
                       Delete
                    </a>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>
        </div>
    </div>

    <div class="panel" id="orders">
        <h2>Recent Orders</h2>
        <div class="table-wrap">
        <table>
            <tr>
                <th>Order ID</th>
                <th>Customer</th>
                <th>Email</th>
                <th>Total</th>
                <th>Status</th>
                <th>Update</th>
            </tr>

            <?php while ($order = $orders->fetch_assoc()): ?>
            <tr>
                <td>#<?php echo $order['id']; ?></td>
                <td><?php echo htmlspecialchars($order['customer_name']); ?></td>
                <td><?php echo htmlspecialchars($order['email']); ?></td>
                <td>₹<?php echo number_format($order['total'], 2); ?></td>
                <td><?php echo htmlspecialchars($order['status']); ?></td>
                <td>
                    <form method="POST" class="status">
                        <input type="hidden" name="order_id"
                               value="<?php echo $order['id']; ?>">

                        <select name="status">
                            <option value="Pending">Pending</option>
                            <option value="Processing">Processing</option>
                            <option value="Shipped">Shipped</option>
                            <option value="Completed">Completed</option>
                            <option value="Cancelled">Cancelled</option>
                        </select>

                        <button type="submit" name="update_status">Save</button>
                    </form>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>
        </div>
    </div>

</div>
</body>
</html>
