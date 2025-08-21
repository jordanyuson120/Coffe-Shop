<?php
require_once 'connection.php';
session_start();

// Initialize error messages
$error_message = '';

// Process form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $first_name = $_POST['firstname'];
    $last_name = $_POST['lastname'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // Check if passwords match
    if ($password !== $confirm_password) {
        $error_message = "Passwords do not match.";
    } else {
        // Check if email already exists
        $sql = "SELECT * FROM users WHERE email = '$email'";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            $error_message = "Email is already registered.";
        } else {
            // Insert user into the database
            $user_type = 'user'; // Default user type for registration
            $sql = "INSERT INTO users (first_name, last_name, email, password, user_type) 
                    VALUES ('$first_name', '$last_name', '$email', '$password', '$user_type')";

            if ($conn->query($sql) === TRUE) {
                echo "<script>alert('Registered Successfully! Please login.')</script>";
                header("Location: login.php");
                exit;
            } else {
                $error_message = "Error: " . $sql . "<br>" . $conn->error;
            }
        }
    }
    $conn->close();
}
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register Page - Coffee Lover</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="styles.css">
    <style>
        /* Global Styles */
        body, html {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
            box-sizing: border-box;
        }
        body {
            background-image: url('images/coffee.jpg');
            background-repeat: no-repeat;
            background-size: cover;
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

        .nav-links li {
            display: inline;
        }

        .nav-links a {
            text-decoration: none;
            color: #fff;
            font-size: 16px;
            padding: 5px 10px;
        }

        .nav-links a:hover {
            color: #e67e22;
        }

        /* Registration Form Styles */
        .registration-container {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .registration-form {
            background-color: rgba(255, 255, 255, 0.9);
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 400px;
        }

        .registration-form h2 {
            text-align: center;
            color: #333;
            margin-bottom: 20px;
        }

        .registration-form input[type="text"],
        .registration-form input[type="email"],
        .registration-form input[type="password"] {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 16px;
        }

        .registration-form button {
            width: 100%;
            padding: 10px;
            background-color: #e67e22;
            border: none;
            color: #fff;
            font-size: 16px;
            border-radius: 5px;
            cursor: pointer;
            margin-top: 10px;
        }

        .registration-form button:hover {
            background-color: #d35400;
        }

        .registration-form p {
            text-align: center;
        }
        .registration-form a {
            text-decoration: none;
            color: #e67e22;
            font-size: 14px;
            margin-top: 10px;
            text-align: center;
        }

        .registration-form a:hover {
            text-decoration: underline;
        }

        /* Error Message */
        .error {
            color: red;
            text-align: center;
            margin-top: 10px;
        }
    </style>
</head>
<body>
    <!-- Header Navbar -->
    <header>
        <nav class="navbar">
            <div class="logo">Coffee Lover</div>
            <ul class="nav-links">
                <li><a href="index.php">Home</a></li>
                <li><a href="index.php">About Us</a></li>
                <li><a href="index.php">Gallery</a></li>
                <li><a href="index.php">Services</a></li>
                <li><a href="index.php">Contact Us</a></li>
                <li><a href="login.php">Login</a></li>
            </ul>
        </nav>
    </header>

    <!-- Registration Form -->
    <section class="registration-container">
        <div class="registration-form">
            <h2>Create an Account</h2>
            <form action="" method="POST">
                <input type="text" name="firstname" placeholder="First Name" required>
                <input type="text" name="lastname" placeholder="Last Name" required>
                <input type="email" name="email" placeholder="Email Address" required>
                <input type="password" name="password" placeholder="Password" required>
                <input type="password" name="confirm_password" placeholder="Confirm Password" required>
                <button type="submit">Register</button>
                <p>Already have an account? <a href="login.php">Login</a></p>
            </form>
            <?php
            // Display error message if exists
            if ($error_message) {
                echo "<div class='error'>$error_message</div>";
            }
            ?>
        </div>
    </section>
</body>
</html>
