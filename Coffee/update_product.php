<?php
// Connect to the database
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "coffee_lover";

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if the form was submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get the product ID and other form data
    $product_id = $_POST['product_id'];
    $name = $_POST['name'];
    $price = $_POST['price'];
    $quantity = $_POST['quantity'];

    // Handle image upload (optional)
    if ($_FILES['image_path']['error'] == 0) {
        // New image uploaded, generate a unique file name
        $file_name = uniqid() . "_" . basename($_FILES['image_path']['name']);
        $target_dir = "images/";
        $target_file = $target_dir . $file_name;
        
        if (move_uploaded_file($_FILES['image_path']['tmp_name'], $target_file)) {
            echo "The file " . htmlspecialchars($file_name) . " has been uploaded.";
            $image_path = $target_file;
        } else {
            echo "Sorry, there was an error uploading your file.";
        }
    } else {
        // No new image, keep the old one
        $image_path = $_POST['existing_image_path'];
    }

    // Prepare SQL query to update product data
    $sql = "UPDATE products SET name=?, price=?, quantity=?, image_path=? WHERE product_id=?";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sdssi", $name, $price, $quantity, $image_path, $product_id);

    if ($stmt->execute()) {
      echo "<script>
      alert('Product Updated Successfully');
      window.location.href = 'view_products.php';
    </script>";
    } else {
        echo "Error updating product: " . $conn->error;
    }

    $stmt->close();
    $conn->close();
}
?>
