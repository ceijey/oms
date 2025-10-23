<!DOCTYPE html>
<html>
<head>
    <title>Customer, Product & Order Management</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            line-height: 1.6;
            background-color: #f5f5f5;
            padding-top: 70px; /* Add padding to account for fixed navbar */
        }
        
        /* Navigation Styles */
        .navbar {
            background-color: #2c3e50;
            padding: 0;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            position: fixed; /* Make navbar fixed */
            top: 0; /* Position at the top */
            width: 100%; /* Full width */
            z-index: 1000; /* Ensure it stays above other content */
        }
        
        .nav-container {
            max-width: 1400px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 20px;
        }
        
        .nav-brand {
            color: white;
            font-size: 24px;
            font-weight: bold;
            text-decoration: none;
            padding: 15px 0;
        }
        
        .nav-menu {
            display: flex;
            list-style: none;
            margin: 0;
            padding: 0;
        }
        
        .nav-item {
            position: relative;
        }
        
        .nav-link {
            color: white;
            text-decoration: none;
            padding: 20px 15px;
            display: block;
            transition: background-color 0.3s;
            border-bottom: 3px solid transparent;
        }
        
        .nav-link:hover {
            background-color: #34495e;
            border-bottom: 3px solid #3498db;
        }
        
        .nav-link.active {
            background-color: #34495e;
            border-bottom: 3px solid #e74c3c;
        }
        
        /* Main Content Styles */
        .container {
            max-width: 1400px;
            margin: 20px auto;
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .header {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #eaeaea;
        }
        
        .header h1 {
            color: #2c3e50;
            margin-bottom: 10px;
        }
        
        .section {
            margin-bottom: 40px;
            padding: 20px;
            border: 1px solid #eaeaea;
            border-radius: 5px;
            background: #fafafa;
        }
        
        .section h2 {
            color: #2c3e50;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 1px solid #eaeaea;
        }
        
        /* Table Styles */
        table {
            border-collapse: collapse;
            width: 100%;
            margin-top: 20px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            background: white;
        }
        
        th, td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
        }
        
        th {
            background-color: #34495e;
            color: white;
            font-weight: bold;
        }
        
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        
        tr:hover {
            background-color: #f1f1f1;
        }
        
        /* Button Styles */
        .add-btn {
            display: inline-block;
            background-color: #27ae60;
            color: white;
            padding: 10px 20px;
            border-radius: 4px;
            margin-bottom: 15px;
            text-decoration: none;
            font-weight: bold;
            transition: background-color 0.3s;
        }
        
        .add-btn:hover {
            background-color: #219a52;
            text-decoration: none;
            color: white;
        }
        
        .action-links a {
            margin-right: 5px;
            padding: 5px 10px;
            border-radius: 3px;
            text-decoration: none;
            transition: background-color 0.2s;
        }
        
        .edit-link {
            color: #3498db;
        }
        
        .edit-link:hover {
            background-color: #ebf5fb;
        }
        
        .delete-link {
            color: #e74c3c;
        }
        
        .delete-link:hover {
            background-color: #fdedec;
        }
        
        /* Status Styles */
        .status-pending { 
            background-color: #fff3cd; 
            color: #856404; 
            padding: 4px 8px;
            border-radius: 3px;
            font-weight: bold;
        }
        .status-shipped { 
            background-color: #cce7ff; 
            color: #004085; 
            padding: 4px 8px;
            border-radius: 3px;
            font-weight: bold;
        }
        .status-delivered { 
            background-color: #d4edda; 
            color: #155724; 
            padding: 4px 8px;
            border-radius: 3px;
            font-weight: bold;
        }
        .status-cancelled { 
            background-color: #f8d7da; 
            color: #721c24; 
            padding: 4px 8px;
            border-radius: 3px;
            font-weight: bold;
        }
        
        /* Mobile Responsive */
        @media (max-width: 768px) {
            body {
                padding-top: 60px; /* Adjust padding for mobile */
            }
            
            .navbar {
                padding: 0;
            }
            
            .nav-container {
                flex-direction: column;
                padding: 0;
            }
            
            .nav-brand {
                padding: 10px 0;
                font-size: 20px;
            }
            
            .nav-menu {
                flex-direction: column;
                width: 100%;
            }
            
            .nav-link {
                padding: 12px;
                text-align: center;
                border-bottom: 1px solid #34495e;
            }
            
            .container {
                margin: 10px;
                padding: 15px;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation Bar -->
    <nav class="navbar">
        <div class="nav-container">
            <a href="index.php" class="nav-brand">Management System</a>
            <ul class="nav-menu">
                <li class="nav-item">
                    <a href="#customers" class="nav-link active">Customers</a>
                </li>
                <li class="nav-item">
                    <a href="#products" class="nav-link">Products</a>
                </li>
                <li class="nav-item">
                    <a href="#orders" class="nav-link">Orders</a>
                </li>
                <li class="nav-item">
                    <a href="#order-items" class="nav-link">Order Items</a>
                </li>
            </ul>
        </div>
    </nav>

    <div class="container">
        <div class="header">
            <h1>Customer, Product & Order Management System</h1>
        </div>

        <!-- Customers Section -->
        <div id="customers" class="section">
            <h2>Customer List</h2>
            <a href="create.php" class="add-btn">+ Add Customer</a>
            
            <table>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Address</th>
                    <th>Action</th>
                </tr>
                <?php
                require_once "config/database.php";
                require_once "classes/customer.php";
                
                try {
                    $db = (new Database())->getConnection();
                    $customerObj = new Customer($db);
                    $customers = $customerObj->readAll();
                    
                    while ($row = $customers->fetch(PDO::FETCH_ASSOC)): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['customer_id']) ?></td>
                            <td><?= htmlspecialchars($row['full_name']) ?></td>
                            <td><?= htmlspecialchars($row['email']) ?></td>
                            <td><?= htmlspecialchars($row['contact_number']) ?></td>
                            <td><?= htmlspecialchars($row['address']) ?></td>
                            <td class="action-links">
                                <a href="edit.php?id=<?= $row['customer_id'] ?>" class="edit-link">Edit</a>
                                <a href="delete.php?id=<?= $row['customer_id'] ?>" class="delete-link" onclick="return confirm('Delete this customer?')">Delete</a>
                            </td>
                        </tr>
                    <?php endwhile;
                    
                } catch(PDOException $e) {
                    echo "<tr><td colspan='6'>Error loading customers: " . $e->getMessage() . "</td></tr>";
                }
                ?>
            </table>
        </div>

        <!-- Products Section -->
        <div id="products" class="section">
            <h2>Product List</h2>
            <a href="create_products.php" class="add-btn">+ Add Product</a>
            
            <table>
                <tr>
                    <th>ID</th>
                    <th>Product Name</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Stock Quantity</th>
                    <th>Action</th>
                </tr>
                <?php
                require_once "classes/products.php";
                
                try {
                    $productObj = new Product($db);
                    $products = $productObj->readAll();
                    
                    while ($row = $products->fetch(PDO::FETCH_ASSOC)): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['product_id']) ?></td>
                            <td><?= htmlspecialchars($row['product_name']) ?></td>
                            <td><?= htmlspecialchars($row['category']) ?></td>
                            <td>$<?= number_format($row['price'], 2) ?></td>
                            <td><?= htmlspecialchars($row['stock_quantity']) ?></td>
                            <td class="action-links">
                                <a href="edit_products.php?id=<?= $row['product_id'] ?>" class="edit-link">Edit</a>
                                <a href="delete_products.php?id=<?= $row['product_id'] ?>" class="delete-link" onclick="return confirm('Delete this product?')">Delete</a>
                            </td>
                        </tr>
                    <?php endwhile;
                    
                } catch(PDOException $e) {
                    echo "<tr><td colspan='6'>Error loading products: " . $e->getMessage() . "</td></tr>";
                }
                ?>
            </table>
        </div>

        <!-- Orders Section -->
        <div id="orders" class="section">
            <h2>Order List</h2>
            <a href="create_order.php" class="add-btn">+ Add Order</a>
            
            <table>
                <tr>
                    <th>Order ID</th>
                    <th>Customer ID</th>
                    <th>Order Date</th>
                    <th>Status</th>
                    <th>Total Amount</th>
                    <th>Delivery Date</th>
                    <th>Action</th>
                </tr>
                <?php
                require_once "classes/order.php";
                
                try {
                    $orderObj = new Order($db);
                    $orders = $orderObj->readAll();
                    
                    while ($row = $orders->fetch(PDO::FETCH_ASSOC)): 
                        $statusClass = 'status-' . strtolower($row['status']);
                    ?>
                        <tr>
                            <td><?= htmlspecialchars($row['order_id']) ?></td>
                            <td><?= htmlspecialchars($row['customer_id']) ?></td>
                            <td><?= htmlspecialchars($row['order_date']) ?></td>
                            <td><span class="<?= $statusClass ?>"><?= htmlspecialchars($row['status']) ?></span></td>
                            <td>$<?= number_format($row['total_amount'], 2) ?></td>
                            <td><?= htmlspecialchars($row['delivery_date']) ?></td>
                            <td class="action-links">
                                <a href="edit_order.php?id=<?= $row['order_id'] ?>" class="edit-link">Edit</a>
                                <a href="delete_order.php?id=<?= $row['order_id'] ?>" class="delete-link" onclick="return confirm('Delete this order?')">Delete</a>
                            </td>
                        </tr>
                    <?php endwhile;
                    
                } catch(PDOException $e) {
                    echo "<tr><td colspan='7'>Error loading orders: " . $e->getMessage() . "</td></tr>";
                }
                ?>
            </table>
        </div>

        <!-- Order Items Section -->
        <div id="order-items" class="section">
            <h2>Order Items List</h2>
            <a href="create_order_items.php" class="add-btn">+ Add Order Item</a>
            
            <table>
                <tr>
                    <th>Order Item ID</th>
                    <th>Order ID</th>
                    <th>Product ID</th>
                    <th>Quantity</th>
                    <th>Subtotal</th>
                    <th>Action</th>
                </tr>
                <?php
                require_once "classes/order_items.php";

                try {
                    $orderItem = new OrderItem($db);
                    $orderItems = $orderItem->readAll();

                    if ($orderItems) {
                        while ($row = $orderItems->fetch(PDO::FETCH_ASSOC)): ?>
                            <tr>
                                <td><?= htmlspecialchars($row['order_item_id']) ?></td>
                                <td><?= htmlspecialchars($row['order_id']) ?></td>
                                <td><?= htmlspecialchars($row['product_id']) ?></td>
                                <td><?= htmlspecialchars($row['quantity']) ?></td>
                                <td>$<?= number_format($row['subtotal'], 2) ?></td>
                                <td class="action-links">
                                    <a href="edit_order_items.php?id=<?= $row['order_item_id'] ?>" class="edit-link">Edit</a>
                                    <a href="delete_order_items.php?id=<?= $row['order_item_id'] ?>" class="delete-link" onclick="return confirm('Delete this order item?')">Delete</a>
                                </td>
                            </tr>
                        <?php endwhile;
                    } else {
                        echo "<tr><td colspan='6'>No order items found</td></tr>";
                    }
                    
                } catch(PDOException $e) {
                    echo "<tr><td colspan='6'>Error loading order items: " . $e->getMessage() . "</td></tr>";
                }
                
                // Close connection at the very end
                $db = null;
                ?>
            </table>
        </div>
    </div>

    <script>
        // Smooth scrolling for navigation links
        document.querySelectorAll('.nav-link').forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                
                // Remove active class from all links
                document.querySelectorAll('.nav-link').forEach(l => l.classList.remove('active'));
                
                // Add active class to clicked link
                this.classList.add('active');
                
                // Scroll to section
                const targetId = this.getAttribute('href');
                const targetSection = document.querySelector(targetId);
                if (targetSection) {
                    // Calculate offset to account for fixed navbar
                    const navbarHeight = document.querySelector('.navbar').offsetHeight;
                    const targetPosition = targetSection.offsetTop - navbarHeight;
                    
                    window.scrollTo({
                        top: targetPosition,
                        behavior: 'smooth'
                    });
                }
            });
        });

        // Update active nav link based on scroll position
        window.addEventListener('scroll', function() {
            const sections = document.querySelectorAll('.section');
            const navLinks = document.querySelectorAll('.nav-link');
            const navbarHeight = document.querySelector('.navbar').offsetHeight;
            
            let currentSection = '';
            
            sections.forEach(section => {
                const sectionTop = section.offsetTop - navbarHeight - 20;
                if (window.scrollY >= sectionTop) {
                    currentSection = section.getAttribute('id');
                }
            });
            
            navLinks.forEach(link => {
                link.classList.remove('active');
                if (link.getAttribute('href') === `#${currentSection}`) {
                    link.classList.add('active');
                }
            });
        });
    </script>
</body>
</html>