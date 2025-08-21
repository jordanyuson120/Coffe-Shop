<?php
// Start the session to store the cart data
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
// Connect to the database
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "coffee_lover"; // Replace with your actual database name

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}



// Fetch all orders with customer details, combined product names, quantities, and formatted order date
$sql = "
    SELECT o.order_id, u.first_name, u.last_name, 
           DATE_FORMAT(o.order_date, '%M %d, %Y') AS order_date, 
           o.total_price, o.tax, o.order_total, 
           GROUP_CONCAT(CONCAT(p.name, ' (', oi.product_quantity, ')') ORDER BY oi.product_id) AS product_names,
           GROUP_CONCAT(oi.product_quantity ORDER BY oi.product_id) AS quantities,
           GROUP_CONCAT(oi.product_price ORDER BY oi.product_id) AS product_prices
    FROM orders o
    JOIN users u ON o.user_id = u.user_id
    JOIN order_items oi ON o.order_id = oi.order_id
    JOIN products p ON oi.product_id = p.product_id
    GROUP BY o.order_id
    ORDER BY o.order_date DESC
";

$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $orders = $result->fetch_all(MYSQLI_ASSOC);
} else {
    $orders = [];
}

$conn->close();
?>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Coffee Lover</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        /* Basic Styles for the Dashboard */
        body, html {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
            background-color: #f4f6f7;
        }

        /* Sidebar */
        .sidebar {
            height: 100vh;
            width: 250px;
            background-color: #2c3e50;
            color: white;
            position: fixed;
            top: 0;
            left: 0;
            padding-top: 20px;
        }

        .sidebar a {
            padding: 10px;
            text-decoration: none;
            color: white;
            display: block;
            font-size: 18px;
            margin: 10px 0;
            border-radius: 4px;
            transition: background-color 0.3s;
        }

        .sidebar a:hover {
            background-color: #e67e22;
        }

        /* Add icons to sidebar */
        .sidebar a i {
            margin-right: 10px; /* Add space between icon and text */
        }

        /* Main content */
        .main-content {
            margin-left: 250px;
            padding: 20px;
        }

        .navbar {
            display: flex;
            justify-content: space-between;
            background-color: #34495e;
            color: white;
            padding: 15px;
        }

        .navbar h1 {
            margin: 0;
        }

        /* Cards for Dashboard Content */
        .card-container {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
        }

        .card {
            background-color: white;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
            margin: 20px;
            text-align: center;
            font-size: 18px;
            color: #34495e;
            width: 220px;
            transition: transform 0.3s;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        .card i {
            font-size: 40px;
            color: #e67e22;
        }

        .button {
            display: block;
            background-color: #e67e22;
            color: white;
            padding: 10px;
            margin-top: 20px;
            text-align: center;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            font-size: 18px;
        }

        .button:hover {
            background-color: #d35400;
        }

        /* Logout button */
        .logout-btn {
            color: white;
            background-color: #e67e22;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
        }

        .logout-btn:hover {
            background-color: #d35400;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background-color: white;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        table thead {
            background-color: #34495e;
            color: white;
        }

        table th, table td {
            padding: 12px;
            text-align: center;
            border: 1px solid #ddd;
        }

        table tbody tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        table tbody tr:hover {
            background-color: #f1f1f1;
        }
    </style>
</head>
<body>
<div class="sidebar">
        <h2 style="text-align:center;">Admin Dashboard</h2>
        <a href="admin_dashboard.php"><i class="fas fa-tachometer-alt"></i> Home</a>
        <a href="add_product.php"><i class="fas fa-box-open"></i> Add Product</a>
        <a href="view_products.php" ><i class="fas fa-list-alt"></i> View Products</a>
        <a href="view_orders.php" class="logout-btn"><i class="fas fa-shopping-cart"></i> View Orders</a>
        <a href="logout.php" id="logout-link" style="cursor:pointer;"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </div>

    <div class="main-content">
        <h1>Customer Orders</h1>

        <table>
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Customer Name</th>
                    <th>Order Date</th>
                    <th>Products</th>
                    <th>Quantities</th>
                    <th>Prices</th>
                    <th>Total Price</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($orders) > 0) : ?>
                    <?php foreach ($orders as $order) : ?>
                        <tr>
                            <td><?php echo $order['order_id']; ?></td>
                            <td><?php echo htmlspecialchars($order['first_name']) . ' ' . htmlspecialchars($order['last_name']); ?></td>
                            <td><?php echo $order['order_date']; ?></td>
                            <td><?php echo htmlspecialchars($order['product_names']); ?></td>
                            <td>
                            <?php
                            // Sum the quantities for each order
                            $quantities = explode(',', $order['quantities']);
                            $total_quantity = array_sum($quantities); // Sum of all quantities
                            echo $total_quantity;
                            ?>
                        </td>
                            <td>
                                <?php
                                // Handle product prices
                                $prices = explode(',', $order['product_prices']);
                                foreach ($prices as $price) {
                                    echo "₱" . number_format((float)$price, 2) . "<br>"; // Format each price
                                }
                                ?>
                            </td>
                            <td>₱<?php echo number_format($order['order_total'], 2); ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else : ?>
                    <tr>
                        <td colspan="7">No orders found</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <script>
    document.getElementById("logout-link").addEventListener("click", function (event) {
        event.preventDefault(); // Prevent default navigation
        const userConfirmed = confirm("Are you sure you want to log out?");
        if (userConfirmed) {
            window.location.href = "logout.php"; // Navigate to logout.php
        }
    });
    </script>
</body>
</html>
