<?php
// Start the session to store the cart data
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Get the logged-in user's ID from session
$user_id = $_SESSION['user_id'];

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "coffee_lover";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch user details
$sql = "SELECT first_name, last_name, profile_image FROM users WHERE user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();
} else {
    echo "User not found.";
    exit();
}

// Fetch products based on search query (if provided)
$search_term = isset($_GET['search']) ? $_GET['search'] : ''; // Get the search term

// Modify the SQL query to filter products based on the search term
if ($search_term) {
    $sql = "SELECT * FROM products WHERE name LIKE ?";
    $stmt = $conn->prepare($sql);
    $search_term_like = "%" . $search_term . "%"; // Use % for partial matching
    $stmt->bind_param("s", $search_term_like);
} else {
    $sql = "SELECT * FROM products"; // Fetch all products when no search term is provided
    $stmt = $conn->prepare($sql);
}

$stmt->execute();
$result = $stmt->get_result();

$sql = "SELECT cart.product_id, cart.product_quantity, products.name, products.price, products.image_path 
        FROM cart 
        JOIN products ON cart.product_id = products.product_id 
        WHERE cart.user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$cart_items_result = $stmt->get_result(); // Store this in a separate variable

$total_price = 0;
// Fetch the cart count for the current user
$cart_count_sql = "SELECT SUM(product_quantity) AS cart_count FROM cart WHERE user_id = ?";
$cart_stmt = $conn->prepare($cart_count_sql);
$cart_stmt->bind_param("i", $user_id);
$cart_stmt->execute();
$cart_count_result = $cart_stmt->get_result(); // Store this in a separate variable
$cart_count = $cart_count_result->fetch_assoc()['cart_count'];
$cart_count = $cart_count ? $cart_count : 0;


$sql = "
    SELECT o.order_id, o.order_date, o.total_price, 
           GROUP_CONCAT(p.name ORDER BY oi.product_id) AS product_names, 
           GROUP_CONCAT(oi.product_quantity ORDER BY oi.product_id) AS quantities,
           GROUP_CONCAT(oi.product_price ORDER BY oi.product_id) AS product_prices
    FROM orders o
    JOIN order_items oi ON o.order_id = oi.order_id
    JOIN products p ON oi.product_id = p.product_id
    WHERE o.user_id = ?
    GROUP BY o.order_id
    ORDER BY o.order_date DESC
";


// Prepare and bind
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);  // Bind the current user's ID
$stmt->execute();
$result = $stmt->get_result();

// Fetch all orders
$orders = [];
while ($row = $result->fetch_assoc()) {
    $orders[] = $row; // Collect all orders into an array
}


// Fetch the order count for the current user
$order_count_sql = "SELECT COUNT(*) AS order_count FROM orders WHERE user_id = ?";
$order_stmt = $conn->prepare($order_count_sql);
$order_stmt->bind_param("i", $user_id);
$order_stmt->execute();
$order_result = $order_stmt->get_result();
$order_count = $order_result->fetch_assoc()['order_count'];
$order_count = $order_count ? $order_count : 0;


// Close the connection
$stmt->close();
$conn->close();
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Cart - Coffe Lover</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

    <style>
        /* Global Styles */
        body, html {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
            box-sizing: border-box;
        }

        /* Navbar */
        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background-color: #000;
            padding: 15px 30px;
        }

        .navbar .logo {
            color: #fff;
            font-size: 24px;
            font-weight: bold;
        }

        .nav-links {
            list-style: none;
            display: flex;
            gap: 20px;
        }

        .nav-links a {
            text-decoration: none;
            color: #fff;
            font-size: 16px;
        }

        .nav-links a:hover {
            color: #e67e22;
        }

        .cart-icon {
            position: relative;
            color: #fff;
            font-size: 24px;
        }

        .cart-icon .badge {
            position: absolute;
            top: -20px;
            right: -5px;
            background-color: red;
            color: white;
            font-size: 12px;
            padding: 5px;
            border-radius: 50%;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #e67e22;
            color: white;
        }




        .search-container {
        display: flex;
        justify-content: center;
        align-items: center;
        flex: 1;
    }

    .search-container input[type="text"] {
        padding: 10px 30px;
        font-size: 16px;
        border: 2px solid #ccc;
        border-radius: 20px;
        width: 300px;
        transition: border-color 0.3s ease;
    }

    .search-container input[type="text"]:focus {
        border-color: #e67e22;
        outline: none;
    }

    .search-container button {
        background-color: #e67e22;
        color: white;
        padding: 10px 15px;
        border: none;
        cursor: pointer;
        border-radius: 20px;
        margin-left: 10px;
        transition: background-color 0.3s ease;
    }

    .search-container button:hover {
        background-color: #e67e22;
    }
    .main-content {
            padding: 40px;
            max-width: 1200px;
            margin: 0 auto;
        }

        h2 {
            font-size: 28px;
            color: #34495e;
            margin-bottom: 20px;
        }

        .order-card {
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            padding: 20px;
            margin-bottom: 40px;
        }

        .order-card .order-header {
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
        }

        .order-card .order-header p {
            font-size: 18px;
            color: #2c3e50;
            margin: 0;
        }

        .order-card .order-details {
            border-top: 1px solid #ddd;
            padding-top: 20px;
        }

        .order-card .order-details h3 {
            font-size: 22px;
            color: #e67e22;
        }

        .order-card .order-items {
            margin-top: 10px;
            font-size: 16px;
        }

        .order-card .order-items li {
            list-style: none;
            margin-bottom: 10px;
            font-size: 16px;
            color: #34495e;
        }

        .order-card .order-items li span {
            font-weight: bold;
        }

        .order-card .total-price {
            font-size: 20px;
            color: #e67e22;
            margin-top: 20px;
            font-weight: bold;
        }
        .order-icon .badge {
    position: absolute;
    top: -20px;
    right: -5px;
    background-color: red;
    color: white;
    font-size: 12px;
    padding: 5px;
    border-radius: 50%;
}
.nav-links .dropdown {
    position: relative;
    display: inline-block;
}

.nav-links .profile-icon {
    text-decoration: none;
    color: white;
    cursor: pointer;
}

.nav-links .dropdown-menu {
    display: none;
    position: absolute;
    right: 0;
    background-color: #333;
    box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
    z-index: 1;
    min-width: 300px;
    border-radius: 5px;
    overflow: hidden;
}

.nav-links .dropdown-menu a {
    display: block;
    color: white;
    padding: 10px 15px;
    text-decoration: none;
}

.nav-links .dropdown-menu a:hover {
    background-color: #555;
}

.nav-links .dropdown:hover .dropdown-menu {
    display: block;
}


    </style>
</head>

<body>
<header>
        <nav class="navbar">
            <div class="logo">Coffee Lover</div>
            <div class="search-container">
            <form method="GET" action="user_home.php" style="display: flex; justify-content: center; align-items: center; flex: 1;">
            <input type="text" name="search" placeholder="Search products..." value="<?php echo isset($_GET['search']) ? $_GET['search'] : ''; ?>">
            <button type="submit">Search</button>
        </form>
        </div>
            <ul class="nav-links">
                <li><a href="cart.php" class="cart-icon">
                    <i class="fas fa-shopping-cart" style="font-size:25px;"></i>
                    <span class="badge"><?php echo $cart_count; ?></span>
                </a></li>
                <li>
    <a href="orders.php" class="order-icon" style="color: #fff; position: relative;">
        <i class="fas fa-box-open" style="font-size:25px;"></i>
        <span class="badge"><?php echo $order_count; ?></span>
    </a>
</li>
<li class="dropdown">
                <a href="#" class="profile-icon">
                    <!-- Display user profile image -->
                    <img src="<?php echo htmlspecialchars($user['profile_image']); ?>" 
                         alt="Profile" 
                         style="width: 30px; height: 25px; border-radius: 50%; object-fit: cover;">
                </a>
                <div class="dropdown-menu">
                    <a href="profile.php">Profile</a>
                    <a id="logout-link" style="cursor:pointer;">Logout</a>
                </div>
            </li>
            </ul>
        </nav>
    </header>

    <div class="main-content">
    <a href="user_home.php" style="text-decoration:none;">← Back to Home</a>
    <h2>Your Orders</h2>

    <?php if (count($orders) > 0): ?>
        <?php foreach ($orders as $order): ?>
            <?php
                $product_names = explode(",", $order['product_names']);
                $quantities = explode(",", $order['quantities']);
                $product_prices = explode(",", $order['product_prices']);
            ?>
            <div class="order-card">
                <div class="order-header">
                    <p><strong>Order Date:</strong> <?php echo date("M d, Y", strtotime($order['order_date'])); ?></p>
                </div>

                <div class="order-details">
                    <h3>Order Details:</h3>
                    <ul class="order-items">
                        <?php
                        for ($i = 0; $i < count($product_names); $i++) {
                            echo "<li><span>" . $product_names[$i] . "</span> (Qty: " . $quantities[$i] . ") - $" . number_format($product_prices[$i], 2) . "</li>";
                        }
                        ?>
                    </ul>
                    <p class="total-price">Total Price: $<?php echo number_format($order['total_price'], 2); ?></p>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <p>You have not placed any orders yet.</p>
    <?php endif; ?>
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
