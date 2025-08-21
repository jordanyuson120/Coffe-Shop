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


// Check if a search query was passed
$search_query = isset($_GET['search']) ? $_GET['search'] : '';

// Modify the SQL query to filter products based on the search input
if ($search_query) {
    $sql = "SELECT * FROM products WHERE name LIKE ?";
    $stmt = $conn->prepare($sql);
    $search_term = '%' . $search_query . '%'; // Use % for partial matching
    $stmt->bind_param("s", $search_term);
} else {
    // No search, fetch all products
    $sql = "SELECT * FROM products";
    $stmt = $conn->prepare($sql);
}

$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Coffee Lover</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        body, html {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
            background-color: #f4f6f7;
        }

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

        .sidebar a i {
            margin-right: 10px;
        }

        .main-content {
            margin-left: 250px;
            padding: 20px;
        }

        h1 {
            color: #34495e;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background-color: white;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        table thead {
            background-color: #34495e;
            color: white;
        }

        table th, table td {
            padding: 12px;
            text-align: center;
            border: 1px solid #ddd;
        }

        table tbody tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        table tbody tr:hover {
            background-color: #f1f1f1;
        }

        table img {
            width: 50px;
            height: 50px;
            border-radius: 5px;
            object-fit: cover;
        }

        .actions a {
            text-decoration: none;
            padding: 5px 10px;
            border-radius: 5px;
            color: white;
            margin: 0 5px;
            display: inline-block;
        }

        .actions a.edit {
            background-color: #3498db;
            cursor:pointer;
        }

        .actions a.edit:hover {
            background-color: #2980b9;
        }

        .actions a.delete {
            background-color: #e74c3c;
            cursor:pointer;
        }

        .actions a.delete:hover {
            background-color: #c0392b;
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

/* Modal styling */
.modal, .modal-backdrop {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    z-index: 1000;
    align-items: center; /* This centers the modal vertically */
    justify-content: center; /* This centers the modal horizontally */
}

.modal {
    margin-left:300px;
    margin-top:50px;
    background: white;
    width: 50%;
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
    transition: all 0.3s ease-in-out;
    max-height: 80%; /* To prevent modal from being too tall */
    overflow-y: scroll; /* Allows scrolling if content exceeds height */
}

.modal-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
}

.modal-header h2 {
    margin: 0;
    font-size: 24px;
    color: #34495e;
}

.modal-header button {
    background: none;
    border: none;
    font-size: 24px;
    cursor: pointer;
}

.modal-footer {
    display: flex;
    justify-content: center;
    margin-top: 20px;
}

.modal-footer button {
    background-color: #3498db;
    border: none;
    padding: 10px 60px;
    color: white;
    cursor: pointer;
    border-radius: 4px;
    transition: background-color 0.3s;
}

.modal-footer button:hover {
    background-color: #2980b9;
}

.modal-backdrop {
    background: rgba(0, 0, 0, 0.7); /* Darker backdrop */
    z-index: 999;
}


        input[type="text"], input[type="number"], input[type="file"] {
            width: 90%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 16px;
        }

        label {
            font-weight: bold;
            margin-top: 10px;
            display: inline-block;
        }
        .search-container {
            margin-bottom: 20px;
        }

        .search-container input[type="text"] {
            width: 85%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 16px;
            outline:none;
        }

        .search-container button {
            padding: 10px 20px;
            background-color: #3498db;
            border: none;
            color: white;
            cursor: pointer;
            border-radius: 4px;
        }

        .search-container button:hover {
            background-color: #2980b9;
        }

    </style>
</head>
<body>
    <div class="sidebar">
        <h2 style="text-align:center;">Admin Dashboard</h2>
        <a href="admin_dashboard.php"><i class="fas fa-tachometer-alt"></i> Home</a>
        <a href="add_product.php"><i class="fas fa-box-open"></i> Add Product</a>
        <a href="view_products.php" class="logout-btn"><i class="fas fa-list-alt"></i> View Products</a>
        <a href="view_orders.php"><i class="fas fa-shopping-cart"></i> View Orders</a>
        <a href="logout.php" id="logout-link" style="cursor:pointer;"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </div>

    <div class="main-content">
        <h1>View Products</h1>

        <div class="search-container">
            <form action="view_products.php" method="GET">
                <input type="text" name="search" placeholder="Search products by name..." value="<?php echo htmlspecialchars($search_query); ?>">
                <button type="submit">Search</button>
            </form>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Image</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()) { ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['name']); ?></td>
                        <td>&#8369;<?php echo number_format($row['price'], 2); ?></td>
                        <td><?php echo $row['quantity']; ?></td>
                        <td><img src="<?php echo htmlspecialchars($row['image_path']); ?>" alt="Product Image"></td>
                        <td class="actions">
                        <a 
                            class="edit" 
                            data-id="<?php echo $row['product_id']; ?>" 
                            data-name="<?php echo htmlspecialchars($row['name']); ?>" 
                            data-price="<?php echo $row['price']; ?>" 
                            data-quantity="<?php echo $row['quantity']; ?>" 
                            data-image="<?php echo htmlspecialchars($row['image_path']); ?>"
                        >
                            Edit
                        </a>
                        <a 
                            class="delete" 
                            href="admin_delete_product.php?product_id=<?php echo $row['product_id']; ?>" 
                            onclick="return confirm('Are you sure you want to delete this product?');"
                        >
                            Delete
                        </a>
                    </td>

                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

    <!-- Modal -->
    <div class="modal" id="editModal">
        <div class="modal-header">
            <h2>Edit Product</h2>
            <button id="closeModal">&times;</button>
        </div>
        <form action="update_product.php" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="product_id" id="product_id">
            <div>
                <label for="name">Name</label>
                <input type="text" name="name" id="name" required>
            </div>
            <div>
                <label for="price">Price</label>
                <input type="number" name="price" id="price" step="0.01" required>
            </div>
            <div>
                <label for="quantity">Quantity</label>
                <input type="number" name="quantity" id="quantity" required>
            </div>
            <div>
                <label for="image_path">Image</label>
                <input type="file" name="image_path" id="image_path">
            </div>
            <div class="modal-footer">
                <button type="submit">Update</button>
            </div>
        </form>
    </div>
    <div class="modal-backdrop" id="modalBackdrop"></div>

    <script>
    document.getElementById("logout-link").addEventListener("click", function (event) {
        event.preventDefault(); // Prevent default navigation
        const userConfirmed = confirm("Are you sure you want to log out?");
        if (userConfirmed) {
            window.location.href = "logout.php"; // Navigate to logout.php
        }
    });

        const editButtons = document.querySelectorAll(".edit");
        const modal = document.getElementById("editModal");
        const backdrop = document.getElementById("modalBackdrop");
        const closeModal = document.getElementById("closeModal");

        editButtons.forEach(button => {
            button.addEventListener("click", () => {
                const productId = button.getAttribute("data-id");
                const name = button.getAttribute("data-name");
                const price = button.getAttribute("data-price");
                const quantity = button.getAttribute("data-quantity");

                document.getElementById("product_id").value = productId;
                document.getElementById("name").value = name;
                document.getElementById("price").value = price;
                document.getElementById("quantity").value = quantity;

                modal.style.display = "block";
                backdrop.style.display = "block";
            });
        });

        closeModal.addEventListener("click", () => {
            modal.style.display = "none";
            backdrop.style.display = "none";
        });

        backdrop.addEventListener("click", () => {
            modal.style.display = "none";
            backdrop.style.display = "none";
        });
    </script>
</body>
</html>
