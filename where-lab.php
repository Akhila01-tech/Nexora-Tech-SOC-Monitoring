
<?php
session_start();

// Restrict this practice page to logged-in admins
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: dashboard.php");
    exit;
}

include 'db.php';

$category = $_GET['category'] ?? 'Gifts';

// INTENTIONALLY VULNERABLE SQL QUERY
// Keep this query vulnerable for isolated SQL injection practice.
$sql = "SELECT * FROM products
        WHERE category='$category'
        AND released=1";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Nexora Tech - Private SQL Injection Lab</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            background: #07111f;
            color: #e5f0ff;
            font-family: Arial, sans-serif;
            padding: 30px;
            margin: 0;
        }

        .container {
            max-width: 900px;
            margin: auto;
        }

        h1 {
            color: #19d69b;
        }

        .warning {
            background: #2a2114;
            border: 1px solid #d69b19;
            color: #ffd98a;
            padding: 15px;
            border-radius: 8px;
            margin: 20px 0;
            line-height: 1.6;
        }

        .product {
            background: #101f33;
            border: 1px solid #1caa82;
            padding: 18px;
            margin: 15px 0;
            border-radius: 8px;
        }

        input {
            padding: 12px;
            width: 65%;
            background: #101f33;
            color: white;
            border: 1px solid #19d69b;
            border-radius: 5px;
        }

        button {
            padding: 12px 20px;
            background: #19d69b;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
        }

        .error {
            color: #ff7777;
        }

        .back-link {
            display: inline-block;
            color: #19d69b;
            margin-top: 25px;
            text-decoration: none;
        }

        @media(max-width: 600px) {
            input {
                width: 100%;
                margin-bottom: 10px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <h1>NEXORA TECH - Private SQL Injection Lab</h1>

    <p>WHERE Clause SQL Injection Practice</p>

    <div class="warning">
        <strong>Private Training Environment</strong><br>
        This page intentionally contains a vulnerable SQL query
        for authorized security testing in your isolated lab.
        Do not expose this page to the public internet.
    </div>

    <p>
        Logged in as:
        <strong>
            <?php echo htmlspecialchars($_SESSION['username'], ENT_QUOTES, 'UTF-8'); ?>
        </strong>
    </p>

    <form method="GET" action="where-lab.php">

        <input
            type="text"
            name="category"
            placeholder="Enter product category"
            value="<?php echo htmlspecialchars($category, ENT_QUOTES, 'UTF-8'); ?>"
        >

        <button type="submit">Search</button>

    </form>

    <h2>Products</h2>

    <?php if ($result && $result->num_rows > 0) { ?>

        <?php while ($row = $result->fetch_assoc()) { ?>

            <div class="product">

                <h3>
                    <?php echo htmlspecialchars($row['name'], ENT_QUOTES, 'UTF-8'); ?>
                </h3>

                <p>
                    <?php echo htmlspecialchars($row['description'], ENT_QUOTES, 'UTF-8'); ?>
                </p>

                <p>
                    Price: ₹<?php echo htmlspecialchars($row['price'], ENT_QUOTES, 'UTF-8'); ?>
                </p>

            </div>

        <?php } ?>

    <?php } elseif (!$result) { ?>

        <p class="error">
            SQL query failed. Check the query and your test input.
        </p>

    <?php } else { ?>

        <p>No products found.</p>

    <?php } ?>

    <a class="back-link" href="dashboard.php">
        ← Back to Dashboard
    </a>

</div>

</body>
</html>

<?php
$conn->close();
?>

