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

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form data
    $name = trim($_POST['name']);
    $price = trim($_POST['price']);
    $quantity = trim($_POST['quantity']);

    // Check if required fields are empty
    if (empty($name) || empty($price) || empty($quantity) || !isset($_FILES['image_path'])) {
        echo "<script>alert('All fields are required. Please fill out the form completely.');</script>";
    } else {
        // Handle file upload
        if (isset($_FILES['image_path']) && $_FILES['image_path']['error'] == 0) {
            $file_name = $_FILES['image_path']['name'];
            $file_tmp = $_FILES['image_path']['tmp_name'];
            $file_size = $_FILES['image_path']['size'];
            $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
            
            // Define allowed file extensions and max file size
            $allowed_exts = ['jpg', 'jpeg', 'png', 'gif'];
            $max_size = 5 * 1024 * 1024; // 5MB

            if (in_array($file_ext, $allowed_exts) && $file_size <= $max_size) {
                // Ensure the upload directory exists, if not, create it
                $upload_dir = 'images/';
                if (!is_dir($upload_dir)) {
                    mkdir($upload_dir, 0777, true);  // Create directory if it doesn't exist
                }

                $new_file_name = uniqid(true) . '.' . $file_ext;
                $file_path = $upload_dir . $new_file_name;
                
                // Move the uploaded file to the designated folder
                if (move_uploaded_file($file_tmp, $file_path)) {
                    // Insert product into the database
                    $sql = "INSERT INTO products (name, price, quantity, image_path) 
                            VALUES ('$name', '$price', '$quantity', '$file_path')";

                    if ($conn->query($sql) === TRUE) {
                        echo "<script>
                        alert('New product added successfully');
                        window.location.href = 'view_products.php';
                      </script>";
                    } else {
                        echo "Error: " . $sql . "<br>" . $conn->error;
                    }
                } else {
                    echo "<script>alert('File upload failed. Please try again.');</script>";
                }
            } else {
                echo "<script>alert('Invalid file or file size too large.');</script>";
            }
        } else {
            echo "<script>alert('Please upload an image.');</script>";
        }
    }
}

?>





<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Product - Coffee Lover</title>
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

        .main-content {
            margin-left: 250px;
            padding: 40px;
            background-color: #ecf0f1;
            min-height: 100vh;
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

        h1 {
            color: #34495e;
            font-size: 28px;
            margin-bottom: 20px;
        }

        form {
            background-color: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            max-width: 600px;
            margin: 0 auto;
        }

        label {
            font-size: 16px;
            color: #34495e;
            margin-bottom: 8px;
            display: block;
        }

        input[type="text"], input[type="number"], input[type="file"] {
            width: 95%;
            padding: 12px;
            margin-bottom: 20px;
            border-radius: 4px;
            border: 1px solid #ccc;
            font-size: 16px;
            color: #34495e;
        }

        input[type="text"]:focus, input[type="number"]:focus {
            border-color: #e67e22;
        }

        .button {
            background-color: #e67e22;
            color: white;
            padding: 15px;
            text-align: center;
            border-radius: 5px;
            cursor: pointer;
            font-size: 18px;
            width: 100%;
            border: none;
        }

        .button:hover {
            background-color: #d35400;
        }

        .form-group {
            margin-bottom: 20px;
        }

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
        <h2 style="text-align:center;">Admin Dashboard</h2>
        <a href="admin_dashboard.php" ><i class="fas fa-tachometer-alt"></i> Home</a>
        <a href="add_product.php" class="logout-btn"><i class="fas fa-box-open"></i> Add Product</a>
        <a href="view_products.php"><i class="fas fa-list-alt"></i> View Products</a>
        <a href="view_orders.php"><i class="fas fa-shopping-cart"></i> View Orders</a>
        <a href="logout.php" id="logout-link" style="cursor:pointer;"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </div>

    <!-- Main content -->
    <div class="main-content">
        <h1 style="text-align:center;">Add Product</h1>
        <form method="POST" action="add_product.php" enctype="multipart/form-data">
            <div class="form-group">
                <label for="name">Product Name</label>
                <input type="text" id="name" name="name" required placeholder="Enter product name">
            </div>
            <div class="form-group">
                <label for="price">Price</label>
                <input type="text" id="price" name="price" required placeholder="Enter price">
            </div>
            <div class="form-group">
                <label for="quantity">Quantity</label>
                <input type="number" id="quantity" name="quantity" required placeholder="Enter quantity">
            </div>
            <div class="form-group">
                <label for="image_path">Product Image</label>
                <input type="file" id="image_path" name="image_path" accept="images/*" required>
            </div>
            <button type="submit" class="button">Add Product</button>
        </form>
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
