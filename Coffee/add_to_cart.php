<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['error' => 'User not logged in']);
    exit();
}

// Check if product details are provided
if (!isset($_POST['product_name']) || !isset($_POST['product_price'])) {
    echo json_encode(['error' => 'Missing product data']);
    exit();
}

$product_name = $_POST['product_name'];
$product_price = $_POST['product_price'];
$user_id = $_SESSION['user_id'];  // Get the user ID from the session

// Log incoming request for debugging
error_log("Product Name: " . $product_name);
error_log("Product Price: " . $product_price);
error_log("User ID: " . $user_id);

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "coffee_lover"; // Replace with your database name

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Find the product_id based on the product name
$sql = "SELECT product_id FROM products WHERE name = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $product_name);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $product_id = $row['product_id'];

    // Log the product_id found for debugging
    error_log("Product ID found: " . $product_id);
    
    // Insert the item into the cart
    $sql = "INSERT INTO cart (user_id, product_id, quantity, price) VALUES (?, ?, 1, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iid", $user_id, $product_id, $product_price);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => 'Product added to cart']);
    } else {
        echo json_encode(['error' => 'Failed to add product to cart']);
    }
} else {
    echo json_encode(['error' => 'Product not found']);
}

$stmt->close();
$conn->close();
?>
