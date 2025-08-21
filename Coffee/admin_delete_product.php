<?php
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

// Check if a product_id is passed
if (isset($_GET['product_id'])) {
    $product_id = $_GET['product_id'];

    // Prepare the delete query
    $sql = "DELETE FROM products WHERE product_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $product_id); // 'i' for integer type

    if ($stmt->execute()) {
      echo "<script>
      alert('Product Updated Successfully');
      window.location.href = 'view_products.php';
    </script>";
    } else {
        echo "Error deleting product: " . $conn->error;
    }
} else {
    echo "Product ID is missing.";
}

$conn->close();
?>
