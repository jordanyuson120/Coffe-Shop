
<?php
// Start the session to store the cart data
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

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
    </style>
</head>
<body>
<div class="sidebar">
        <h2 style="text-align:center;" >Admin Dashboard</h2>
        <a href="admin_dashboard.php" class="logout-btn"><i class="fas fa-tachometer-alt"></i> Home</a>
        <a href="add_product.php"><i class="fas fa-box-open"></i> Add Product</a>
        <a href="view_products.php" ><i class="fas fa-list-alt"></i> View Products</a>
        <a href="view_orders.php"><i class="fas fa-shopping-cart"></i> View Orders</a>
        <a href="logout.php" id="logout-link" style="cursor:pointer;"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Dashboard Cards -->
        <div class="card-container">
            <div class="card">
                <i class="fas fa-box-open"></i>
                <h3>Add New Product</h3>
                <p>Manage the products available in your store.</p>
                <a href="add_product.php" class="button">Add Product</a>
            </div>

            <div class="card">
                <i class="fas fa-list-alt"></i>
                <h3>View Products</h3>
                <p>Review and manage the products.</p>
                <a href="add_product.php" class="button">Add Product</a>
            </div>

            <div class="card">
                <i class="fas fa-list-alt"></i>
                <h3>View Orders</h3>
                <p>Review and manage the customer orders.</p>
                <a href="view_orders.php" class="button">View Orders</a>
            </div>
        </div>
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
