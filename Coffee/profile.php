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


// Initialize success message
$success_message = "";

// Handle the "Add to Cart" action
if (isset($_POST['add_to_cart'])) {
    $product_id = $_POST['product_id'];
    $quantity = $_POST['quantity'];

    // Fetch the current stock quantity from the products table
    $product_sql = "SELECT quantity FROM products WHERE product_id = ?";
    $product_stmt = $conn->prepare($product_sql);
    $product_stmt->bind_param("i", $product_id);
    $product_stmt->execute();
    $product_result = $product_stmt->get_result();
    $product = $product_result->fetch_assoc();

    if ($product['quantity'] >= $quantity) {
        // Check if the product is already in the cart
        $check_cart_sql = "SELECT * FROM cart WHERE user_id = ? AND product_id = ?";
        $stmt = $conn->prepare($check_cart_sql);
        $stmt->bind_param("ii", $user_id, $product_id);
        $stmt->execute();
        $result_check = $stmt->get_result();

        // If product is already in cart, update the quantity, else insert new cart item
        if ($result_check->num_rows > 0) {
            // Product already in cart, update the quantity
            $update_sql = "UPDATE cart SET product_quantity = product_quantity + ? WHERE user_id = ? AND product_id = ?";
            $update_stmt = $conn->prepare($update_sql);
            $update_stmt->bind_param("iii", $quantity, $user_id, $product_id);
            $update_stmt->execute();
        } else {
            // Product is not in cart, insert new cart item
            $insert_sql = "INSERT INTO cart (user_id, product_id, product_quantity) VALUES (?, ?, ?)";
            $insert_stmt = $conn->prepare($insert_sql);
            $insert_stmt->bind_param("iii", $user_id, $product_id, $quantity);
            $insert_stmt->execute();
        }

        // Update the product quantity in the products table
        $new_quantity = $product['quantity'] - $quantity;
        $update_product_sql = "UPDATE products SET quantity = ? WHERE product_id = ?";
        $update_product_stmt = $conn->prepare($update_product_sql);
        $update_product_stmt->bind_param("ii", $new_quantity, $product_id);
        $update_product_stmt->execute();

        // Set the success message
        $success_message = "Cart has been added successfully!";
    } else {
        // Not enough stock
        $success_message = "Not enough stock available!";
    }
}

// Fetch the cart count for the current user
$cart_count_sql = "SELECT SUM(product_quantity) AS cart_count FROM cart WHERE user_id = ?";
$cart_stmt = $conn->prepare($cart_count_sql);
$cart_stmt->bind_param("i", $user_id);
$cart_stmt->execute();
$cart_result = $cart_stmt->get_result();
$cart_count = $cart_result->fetch_assoc()['cart_count'];
$cart_count = $cart_count ? $cart_count : 0;

// Fetch the order count for the current user
$order_count_sql = "SELECT COUNT(*) AS order_count FROM orders WHERE user_id = ?";
$order_stmt = $conn->prepare($order_count_sql);
$order_stmt->bind_param("i", $user_id);
$order_stmt->execute();
$order_result = $order_stmt->get_result();
$order_count = $order_result->fetch_assoc()['order_count'];
$order_count = $order_count ? $order_count : 0;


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

// Handle profile image update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['profile_image'])) {
    $target_dir = "images/";
    $target_file = $target_dir . basename($_FILES["profile_image"]["name"]);
    $upload_ok = 1;
    $image_file_type = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

    // Check if file is an image
    $check = getimagesize($_FILES["profile_image"]["tmp_name"]);
    if ($check === false) {
        echo "File is not an image.";
        $upload_ok = 0;
    }

    // Allow certain file formats
    if (!in_array($image_file_type, ['jpg', 'png', 'jpeg', 'gif'])) {
        echo "Only JPG, JPEG, PNG & GIF files are allowed.";
        $upload_ok = 0;
    }

    // Check file size (max 2MB)
    if ($_FILES["profile_image"]["size"] > 2 * 1024 * 1024) {
        echo "File is too large.";
        $upload_ok = 0;
    }

    if ($upload_ok) {
        // Move uploaded file
        if (move_uploaded_file($_FILES["profile_image"]["tmp_name"], $target_file)) {
            // Update profile image path in database
            $update_sql = "UPDATE users SET profile_image = ? WHERE user_id = ?";
            $update_stmt = $conn->prepare($update_sql);
            $update_stmt->bind_param("si", $target_file, $user_id);
            $update_stmt->execute();

            // Refresh the page to show the updated image
            header("Location: profile.php");
            exit();
        } else {
            echo "Sorry, there was an error uploading your file.";
        }
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile Page</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

    <style>
        /* Global Styles */
        body, html {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
            box-sizing: border-box;
            background-color: #f4f4f4;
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

 /* Coffee Menu Section */
 .coffee-menu {
            padding: 40px;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            background-color: #f8f8f8;
        }

        .coffee-item {
            background-color: #fff;
            border: 1px solid #ddd;
            border-radius: 10px;
            overflow: hidden;
            text-align: center;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .coffee-item img {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }

        .coffee-item h3 {
            margin: 15px 0;
            font-size: 20px;
        }

        .coffee-item p {
            color: #777;
            margin: 5px 0;
        }

        .coffee-item .btn1 {
            background-color: #e67e22;
            color: #fff;
            padding: 10px 20px;
            border: none;
            cursor: pointer;
            margin-bottom: 20px;
            margin-left:10px;
        }

       .btn {
        background-color:#3498db;
        color: #fff;
            padding: 10px 20px;
            border: none;
            cursor: pointer;
            margin-bottom: 20px;
            margin-left:10px;
       } 
       .btn:hover {
        background-color: #3498db;
       }

        .coffee-item .btn1:hover {
            background-color: #d35400;
        }

        /* Quantity input */
        .coffee-item input {
            width: 50px;
            padding: 5px;
            margin: 5px 0;
            text-align: center;
        }
        label {
            color:#777;
            padding-left:20px;
            padding-right:10px;
        }
        input {
            color:#777;
        }
            /* Search bar */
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



        .profile-container {
          margin-left:400px;
          margin-TOP:100px;
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            width: 400px;
            padding: 20px;
            text-align: center;
        }

        .profile-container img {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            object-fit: cover;
            margin-bottom: 20px;
        }

        .profile-container h2 {
            margin: 10px 0;
            font-size: 24px;
        }

        .profile-container form {
            margin-top: 20px;
        }

        .profile-container input[type="file"] {
            display: block;
            margin: 10px auto;
        }

        .profile-container button {
            background-color: #3498db;
            color: #fff;
            border: none;
            padding: 10px 20px;
            cursor: pointer;
            border-radius: 5px;
            font-size: 16px;
        }

        .profile-container button:hover {
            background-color: #2980b9;
        }
       .profile-container a {
            position:relative;
            top:-350px;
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
    
    <div class="profile-container">

        <img src="<?php echo htmlspecialchars($user['profile_image']); ?>" alt="Profile Image">
        <h2><?php echo htmlspecialchars($user['first_name'] . " " . $user['last_name']); ?></h2>
        <form method="POST" enctype="multipart/form-data">
            <label for="profile_image">Update Profile Image:</label>
            <input type="file" name="profile_image" id="profile_image" required>
            <button type="submit">Update</button><br>
            <a href="user_home.php" style="text-decoration:none;">← Back to Home</a>
        </form>
    </div>
</body>
</html>
