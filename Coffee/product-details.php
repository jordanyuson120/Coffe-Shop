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



// Get the product ID from the URL
$product_id = isset($_GET['product_id']) ? intval($_GET['product_id']) : 0;

// Fetch product details
$sql = "SELECT name, price, quantity, image_path FROM products WHERE product_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $product = $result->fetch_assoc();
} else {
    die("Product not found.");
}

// Handle review submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['review'])) {
    $review_text = trim($_POST['review']);
    if (!empty($review_text)) {
        $insert_review_sql = "INSERT INTO reviews (product_id, user_id, review_text) VALUES (?, ?, ?)";
        $insert_stmt = $conn->prepare($insert_review_sql);
        $insert_stmt->bind_param("iis", $product_id, $_SESSION['user_id'], $review_text);
        if ($insert_stmt->execute()) {
            // Redirect to the same product page with product_id in URL
            header("Location: product-details.php?product_id=" . $product_id);
            exit();
        } else {
            echo "Error saving review.";
        }
    } else {
        echo "Review cannot be empty.";
    }
}


// Fetch reviews for the specific product
$review_sql = "SELECT r.review_text, r.created_at, u.email , u.first_name , u.last_name , u.profile_image 
               FROM reviews r
               JOIN users u ON r.user_id = u.user_id
               WHERE r.product_id = ?
               ORDER BY r.created_at DESC";
$review_stmt = $conn->prepare($review_sql);
$review_stmt->bind_param("i", $product_id);
$review_stmt->execute();
$reviews = $review_stmt->get_result();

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


$stmt->close();
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

    <title>Product Details - Coffee Lover</title>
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

/* Product Container */
.product-container {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    padding: 40px;
    margin: 20px auto;
    max-width: 1200px;
    border: 1px solid #ddd;
    border-radius: 10px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    background-color: #fff;
}

/* Product Image */
.product-image img {
    width: 100%;
    height: auto;
    border-radius: 10px;
    border: 1px solid #ccc;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
}

/* Product Details */
.product-details {
    width: 45%;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}

.product-details h3 {
    font-size: 35px;
    padding-bottom:10px;
    font-weight: bold;
    margin-bottom: 10px;
    color: #333;
}

.product-details p {
    font-size: 18px;
    margin: 10px 0;
    color: #555;
}

.product-details label {
    font-size: 16px;
    color: #333;
}

.product-details input {
    width: 80px;
    padding: 8px;
    font-size: 16px;
    margin-left: 10px;
    border: 1px solid #ccc;
    border-radius: 5px;
}

/* Button */
form .cart , form .button {
    width:80%;
    padding: 12px 25px;
    margin-left:50px;
    margin-top: 50px;
    background-color: #e67e22;
    color: white;
    font-size: 16px;
    font-weight: bold;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    transition: background-color 0.3s ease;
}

.product-details button:hover {
    background-color: #d35400;
}

        .review-section {
            margin: 20px;
        }

        .review-section textarea {
            width: calc(100% - 100px);
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            resize: none;
        }

        .review-section button {
    padding: 15px; /* Adjust the padding to create a circular button */
    width: 20px;   /* Set the width of the button */
    height: 20px;  /* Set the height of the button */
    background-color: #e67e22;
    color: white;
    border: none;
    border-radius: 50%;  /* Make the button circular */
    cursor: pointer;
    position:relative;
    top:-90px;
    left:1050px;
    font-size:30px;  /* Font size for the arrow icon */
    display: flex;
    justify-content: center;
    align-items: center;
}

.review-section button:hover {
    background-color: #d35400;
}

        h3 {
            font-size:30px;
        }
        .product-details a:hover {
            text-decoration:underline;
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

    <section class="product-container">
        <div class="product-image">
            <img src="<?php echo htmlspecialchars($product['image_path']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
        </div>

        <div class="product-details">
            <h3><?php echo htmlspecialchars($product['name']); ?></h3>
            <p style="color:red">Price: ₱<?php echo number_format($product['price'], 2); ?></p>
            <label for="quantity">Quantity:</label>
            <input type="number" name="quantity" min="1" max="<?php echo $product['quantity']; ?>" required>
            <p>Available: <span><?php echo $product['quantity']; ?></span></p>
            <form method="POST">
            <button type="submit" name="add_to_cart" class="cart">Add to Cart</button>
        </form><br><br>
            <a href="user_home.php" style="text-align:center; text-decoration:none;">← Back to Home</a>
        </div>
    </section>

    <section class="review-section">
    <h3>Customer Reviews</h3>
    <?php while ($review = $reviews->fetch_assoc()): ?>
    <div class="review">
    <img src="<?php echo htmlspecialchars($review['profile_image']); ?>" 
         alt="Profile"
         style="width: 30px; height: 30px; border-radius: 50%; object-fit: cover; position:relative; top:5px; margin-right:5px;">
        <p style="display:inline-block;"><strong><?php echo htmlspecialchars($review['first_name']); ?> <?php echo htmlspecialchars($review['last_name']); ?></strong> - 
           <small>
               <?php 
               // Format the timestamp
               $formatted_date = date("F j, Y \\a\\t g:iA", strtotime($review['created_at']));
               echo htmlspecialchars($formatted_date); 
               ?>
           </small>
        </p>
        <p><?php echo htmlspecialchars($review['review_text']); ?></p>
        <hr>
    </div>
<?php endwhile; ?>


    <form method="POST">
        <textarea name="review" rows="4" placeholder="Write your review..." required></textarea>
        <button type="submit" class="button">↑</button>
    </form>
</section>


<script>
    document.addEventListener("DOMContentLoaded", function () {
        const reviewTextarea = document.querySelector('textarea[name="review"]');
        const reviewForm = reviewTextarea.closest('form');

        // Listen for the Enter keypress
        reviewTextarea.addEventListener("keydown", function (event) {
            if (event.key === "Enter" && !event.shiftKey) { // Prevent default behavior and submit on Enter
                event.preventDefault(); // Prevent adding a new line
                reviewForm.submit();   // Submit the form
            }
        });

        // Logout confirmation
        document.getElementById("logout-link").addEventListener("click", function (event) {
            event.preventDefault(); // Prevent default navigation
            const userConfirmed = confirm("Are you sure you want to log out?");
            if (userConfirmed) {
                window.location.href = "logout.php"; // Navigate to logout.php
            }
        });
    });
</script>

</body>
</html>
