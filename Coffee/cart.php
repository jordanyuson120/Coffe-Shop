<?php
// Start the session to store the cart data
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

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

$user_id = $_SESSION['user_id'];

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


// Fetch the order count for the current user
$order_count_sql = "SELECT COUNT(*) AS order_count FROM orders WHERE user_id = ?";
$order_stmt = $conn->prepare($order_count_sql);
$order_stmt->bind_param("i", $user_id);
$order_stmt->execute();
$order_result = $order_stmt->get_result();
$order_count = $order_result->fetch_assoc()['order_count'];
$order_count = $order_count ? $order_count : 0;

// Close the connection
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Cart - GrandCoffee</title>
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



/* Cart Container */
.cart-container {
            display: flex;
            width: 80%;
            margin: 50px auto;
            gap: 40px;
        }

        .cart-items {
            width: 60%;
            background-color: #f4f6f7;
            border: solid 1px black;
            border-radius: 10px;
            padding: 20px;
            text-align:center;
        }

        .computation {
            width: 35%;
            background-color: #f4f6f7;
            border: solid 1px black;
            border-radius: 10px;
            padding: 20px;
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

        .total, .computation div {
            text-align: left;
            margin-top: 20px;
            font-size: 18px;
            
        }
        .computation {
            height:250px;
        }

        .place-order-btn {
            width: 100%;
            background-color: #e67e22;
            color: white;
            padding: 10px;
            text-align: center;
            font-size: 18px;
            cursor: pointer;
            border: none;
            border-radius: 5px;
        }

        .place-order-btn:hover {
            background-color: #d35400;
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
/* Profile Dropdown */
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

    <div class="cart-container">
    <!-- Left side: Cart items -->
    <div class="cart-items">
        <a href="user_home.php" style="text-decoration:none;">← Back to Home</a>
        <h1>Your Cart</h1>
        <?php
        // Check if there are items in the cart
        if ($cart_items_result->num_rows > 0) {
            // Output data of each row
            while ($row = $cart_items_result->fetch_assoc()) {
                $total_item_price = $row["price"] * $row["product_quantity"];
                $total_price += $total_item_price; // Accumulate total price
                echo '<a href="delete_product.php?product_id=' . $row["product_id"] . '" class="delete-icon" onclick="return confirm(\'Are you sure you want to delete this product?\');">';
                echo '<i class="fas fa-trash" style="position:relative; left:220px; top:-20px; font-size: 20px; color: red; cursor: pointer;"></i>';
                echo '</a>';
                echo '<div class="cart-item">';

                echo '<img src="' . $row["image_path"] . '" alt="' . $row["name"] . '" class="item-image">';

                echo '<div class="item-details">';
                echo '<h2>' . $row["name"] . '</h2>';
                echo '<p><strong>Price:</strong> $' . number_format($row["price"], 2) . '</p>';
                echo '<p><strong>Quantity:</strong> ' . $row["product_quantity"] . '</p>';
                echo '<br>';
                echo '</div>';
                echo '</div>';
            }
        } else {
            echo '<p>No items in your cart</p>';
        }
        ?>
    </div>

    <!-- Right side: Computation of total -->
    <div class="computation">
        <h2>Order Summary</h2>
        <strong><div>Sub-total: </strong> $<?php echo number_format($total_price, 2); ?></div>
        <?php
        // Calculate tax (e.g., 10%)
        $tax = $total_price * 0.1;
        $order_total = $total_price + $tax;
        ?>
        <strong><div>Tax:</strong> $<?php echo number_format($tax, 2); ?></div>
        <strong><div>Order Total: </strong> $<?php echo number_format($order_total, 2); ?></div>
        <br><br>
        <button class="place-order-btn" onclick="window.location.href='place_order.php'">Place Order</button>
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
