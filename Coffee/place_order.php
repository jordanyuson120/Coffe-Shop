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

// Fetch products from cart
$sql = "SELECT cart.product_id, cart.product_quantity, products.name, products.price, products.image_path 
        FROM cart 
        JOIN products ON cart.product_id = products.product_id 
        WHERE cart.user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$cart_items_result = $stmt->get_result();

// Initialize total price
$total_price = 0;

// If the user has items in the cart
if ($cart_items_result->num_rows > 0) {
    $conn->begin_transaction(); // Start transaction

    try {
        // Calculate total price for the order
        while ($row = $cart_items_result->fetch_assoc()) {
            $total_price += $row["price"] * $row["product_quantity"];
        }

        // Calculate tax (10% tax)
        $tax = $total_price * 0.1;
        $order_total = $total_price + $tax;

        // Insert the order into the orders table
        $insert_order_sql = "INSERT INTO orders (user_id, total_price, tax, order_total) 
                             VALUES (?, ?, ?, ?)";
        $insert_order_stmt = $conn->prepare($insert_order_sql);
        $insert_order_stmt->bind_param("iddd", $user_id, $total_price, $tax, $order_total);
        $insert_order_stmt->execute();

        // Get the inserted order_id
        $order_id = $conn->insert_id;

        // Insert each item from the cart into the order_items table
        $cart_items_result->data_seek(0); // Reset the result set pointer
        while ($row = $cart_items_result->fetch_assoc()) {
            $product_id = $row["product_id"];
            $quantity = $row["product_quantity"];
            $product_price = $row["price"];

            // Insert into order_items table
            $insert_item_sql = "INSERT INTO order_items (order_id, product_id, product_quantity, product_price) 
                                VALUES (?, ?, ?, ?)";
            $insert_item_stmt = $conn->prepare($insert_item_sql);
            $insert_item_stmt->bind_param("iiid", $order_id, $product_id, $quantity, $product_price);
            $insert_item_stmt->execute();

            // Update product quantity in inventory
            $update_product_sql = "UPDATE products SET quantity = quantity - ? WHERE product_id = ?";
            $update_product_stmt = $conn->prepare($update_product_sql);
            $update_product_stmt->bind_param("ii", $quantity, $product_id);
            $update_product_stmt->execute();
        }

        // Clear the user's cart after placing the order
        $clear_cart_sql = "DELETE FROM cart WHERE user_id = ?";
        $clear_cart_stmt = $conn->prepare($clear_cart_sql);
        $clear_cart_stmt->bind_param("i", $user_id);
        $clear_cart_stmt->execute();

        // Commit the transaction
        $conn->commit();

        // Redirect to order confirmation or home page
        echo "<script>alert('Order placed successfully!'); window.location.href='user_home.php';</script>";
    } catch (Exception $e) {
        // Rollback transaction if an error occurs
        $conn->rollback();
        echo "<script>alert('Failed to place order. Please try again later.'); window.location.href='cart.php';</script>";
    }
} else {
    echo "<script>alert('Your cart is empty.'); window.location.href='user_home.php';</script>";
}

$conn->close();
?>
