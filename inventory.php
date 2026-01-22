<?php
require_once 'dbconfig.php';
require_once 'functions.php';

// Handle form submissions
$message = '';
$messageType = '';

// Handle AJAX requests for getting individual items
if (isset($_GET['action']) && $_GET['action'] === 'get_item' && isset($_GET['id'])) {
    header('Content-Type: application/json');
    try {
        $itemId = (int)$_GET['id'];
        $item = getInventoryById($pdo, $itemId);

        if ($item) {
            echo json_encode($item);
        } else {
            echo json_encode(['error' => 'Item not found']);
        }
    } catch (Exception $e) {
        echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
    }
    exit; // Exit after sending JSON response
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'add_inventory':
                try {
                    $data = [
                        'product_name' => trim($_POST['productName']),
                        'sku' => trim($_POST['sku']),
                        'category' => $_POST['category'],
                        'brand' => trim($_POST['brand']),
                        'selling_price' => floatval($_POST['price']),
                        'cost_price' => floatval($_POST['cost']) ?: null,
                        'current_stock' => (int)$_POST['stock'],
                        'min_stock_level' => (int)($_POST['minStock'] ?: 10),
                        'expiry_date' => $_POST['expiry'] ?: null,
                        'supplier' => trim($_POST['supplier']),
                        'description' => trim($_POST['description'])
                    ];

                    if (addInventory($pdo, $data)) {
                        $message = 'Inventory item added successfully!';
                        $messageType = 'success';
                    } else {
                        $message = 'Failed to add inventory item.';
                        $messageType = 'error';
                    }
                } catch (Exception $e) {
                    $message = 'Error: ' . $e->getMessage();
                    $messageType = 'error';
                }
                break;

            case 'update_inventory':
                try {
                    $id = (int)$_POST['item_id'];
                    $data = [
                        'product_name' => trim($_POST['productName']),
                        'sku' => trim($_POST['sku']),
                        'category' => $_POST['category'],
                        'brand' => trim($_POST['brand']),
                        'selling_price' => floatval($_POST['price']),
                        'cost_price' => floatval($_POST['cost']) ?: null,
                        'current_stock' => (int)$_POST['stock'],
                        'min_stock_level' => (int)($_POST['minStock'] ?: 10),
                        'expiry_date' => $_POST['expiry'] ?: null,
                        'supplier' => trim($_POST['supplier']),
                        'description' => trim($_POST['description'])
                    ];

                    if (updateInventory($pdo, $id, $data)) {
                        $message = 'Inventory item updated successfully!';
                        $messageType = 'success';
                    } else {
                        $message = 'Failed to update inventory item.';
                        $messageType = 'error';
                    }
                } catch (Exception $e) {
                    $message = 'Error: ' . $e->getMessage();
                    $messageType = 'error';
                }
                break;

            case 'delete_inventory':
                try {
                    $id = (int)$_POST['item_id'];
                    if (deleteInventory($pdo, $id)) {
                        $message = 'Inventory item deleted successfully!';
                        $messageType = 'success';
                    } else {
                        $message = 'Failed to delete inventory item.';
                        $messageType = 'error';
                    }
                } catch (Exception $e) {
                    $message = 'Error: ' . $e->getMessage();
                    $messageType = 'error';
                }
                break;
        }
    }
}

// Get URL parameters for filtering
$search = $_GET['search'] ?? '';
$category = $_GET['category'] ?? 'all';
$status = $_GET['status'] ?? 'all';

// Get all inventory items based on filters
$inventory = getAllInventory($pdo, $search, $category, $status);

// Get categories for filter dropdown
$categories = getInventoryCategories($pdo);

// Get counts for stats
$counts = getTotalCounts($pdo);
$recentActivities = getRecentActivities($pdo);
$recentInventory = getRecentInventory($pdo, 3);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventory | Shohreh Management</title>
    <link rel="stylesheet" href="inventory.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <!-- Animate.css for animations -->
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@400;700&family=Playfair+Display:wght@400;700&family=Montserrat:wght@300;400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
  
    <!-- Google Fonts -->
    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&family=Playfair+Display:wght@400;700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body>

    <!-- Responsive Navbar -->
    <nav>
        <div class="nav-container">
    <div class="logo-container">
                <div>
                    <div class=" brand-name">AuraBliss Salon</div>
                    <div class="brand-tagline">ELEGANCE & BEAUTY</div>
                </div>
            </div>

            <div class="mobile-menu-btn" id="mobileMenuBtn">
                <i class="fas fa-bars"></i>
            </div>

            <nav id="mainNav">
                <ul>
                    <li><a href="home.php"><i class=></i> Home</a></li>
                    <li><a href="inventory.php"><i class=></i> Inventory</a></li>
                    <li><a href="clients.php"><i class=></i> Clients</a></li>
                    <li><a href="staff.php"><i class=></i> Staff</a></li>
                    <li><a href="calander.php"><i class=></i> Calendar</a></li>
                    <li><a href="contact.php"><i class=></i> Contact Us</a></li>
                    <li><a href="feedback.php"><i class=></i> FeedBack</a></li>
                    <li><a href="login.php"><i class=></i> Login</a></li>
                     <li><a href="signup.php"><i class=></i> Sign in</a></li>

                </ul>
            </nav>

            <div class="header-actions">
                <button class="book-btn"><i class="fas fa-calendar-check"></i> Book Now</button>
            </div>
        </div>
    
</nav>
    <div class="container">

        <header class="dashboard-header">
            <div>
                <p style="color: var(--text-muted); margin-bottom: 0.5rem;">Inventory Management</p>
                <h1>Inventory Dashboard</h1>
            </div>
            <button class="btn btn-gold" id="addItemBtn">
                <i class="fa-solid fa-plus" style="margin-right: 8px;"></i> Add New Item
            </button>
        </header>

        <!-- Message display -->
        <?php if ($message): ?>
        <div class="alert alert-<?php echo $messageType; ?>" style="padding: 10px; margin-bottom: 20px; border-radius: 5px; 
             background-color: <?php echo $messageType === 'success' ? '#d4edda' : '#f8d7da'; ?>;
             color: <?php echo $messageType === 'success' ? '#155724' : '#721c24'; ?>;
             border: 1px solid <?php echo $messageType === 'success' ? '#c3e6cb' : '#f5c6cb'; ?>;">
            <?php echo htmlspecialchars($message); ?>
        </div>
        <?php endif; ?>

        <!-- Stats Row -->
        <div class="stats-grid">
            <div class="stat-card">
                <i class="fa-solid fa-box-open" style="font-size: 1.5rem; color: #ddd; margin-bottom: 1rem;"></i>
                <h3><?php echo $counts['total_products']; ?></h3>
                <p>Total Products</p>
            </div>
            <div class="stat-card">
                <i class="fa-solid fa-triangle-exclamation"
                    style="font-size: 1.5rem; color: #ddd; margin-bottom: 1rem;"></i>
                <h3><?php echo $counts['low_stock']; ?></h3>
                <p>Low Stock</p>
            </div>
            <div class="stat-card">
                <i class="fa-solid fa-tags" style="font-size: 1.5rem; color: #ddd; margin-bottom: 1rem;"></i>
                <h3><?php echo count($categories); ?></h3>
                <p>Categories</p>
            </div>
            <div class="stat-card">
                <i class="fa-solid fa-truck-fast" style="font-size: 1.5rem; color: #ddd; margin-bottom: 1rem;"></i>
                <h3>0</h3>
                <p>Pending Orders</p>
            </div>
        </div>

        <!-- Dashboard Main Grid -->
        <div class="dashboard-grid">

            <!-- Main Content (Table) -->
            <div class="main-content">
                <!-- Search & Filters -->
                <div class="search-filter-bar">
                    <form method="GET" style="display: flex; gap: 1rem; width: 100%;">
                        <input type="text" class="search-input" name="search" placeholder="Search inventory..." 
                               value="<?php echo htmlspecialchars($search); ?>">
                        <select class="filter-select" name="category">
                            <option value="all" <?php echo $category === 'all' ? 'selected' : ''; ?>>All Categories</option>
                            <?php foreach ($categories as $cat): ?>
                            <option value="<?php echo htmlspecialchars($cat); ?>" 
                                    <?php echo $category === $cat ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars(ucfirst($cat)); ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                        <select class="filter-select" name="status">
                            <option value="all" <?php echo $status === 'all' ? 'selected' : ''; ?>>Status: All</option>
                            <option value="instock" <?php echo $status === 'instock' ? 'selected' : ''; ?>>In Stock</option>
                            <option value="lowstock" <?php echo $status === 'lowstock' ? 'selected' : ''; ?>>Low Stock</option>
                        </select>
                        <button type="submit" class="btn-gold" style="padding: 0.8rem 1.5rem;">Filter</button>
                        <a href="inventory.php" class="btn-secondary" style="padding: 0.8rem 1.5rem; text-align: center; line-height: 1.5;">Reset</a>
                    </form>
                </div>

                <section class="inventory-section">
                    <div class="section-title">Inventory Items</div>

                    <table>
                        <thead>
                            <tr>
                                <th>Product Name</th>
                                <th>Category</th>
                                <th>SKU</th>
                                <th>Price</th>
                                <th>Stock</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($inventory as $item): ?>
                            <tr>
                                <td style="font-weight: 500; color: var(--text-main);">
                                    <?php echo htmlspecialchars($item['product_name']); ?>
                                </td>
                                <td><?php echo htmlspecialchars(ucfirst($item['category'])); ?></td>
                                <td><?php echo htmlspecialchars($item['sku']); ?></td>
                                <td>$<?php echo number_format($item['selling_price'], 2); ?></td>
                                <td><?php echo $item['current_stock']; ?></td>
                                <td>
                                    <span class="status-badge 
                                        <?php 
                                            if ($item['current_stock'] <= $item['min_stock_level']) echo 'status-low'; 
                                            else echo 'status-in-stock'; 
                                        ?>">
                                        <?php 
                                            if ($item['current_stock'] <= $item['min_stock_level']) echo 'Low Stock'; 
                                            else echo 'In Stock'; 
                                        ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="dropdown">
                                        <i class="fa-solid fa-ellipsis-vertical" 
                                           style="cursor: pointer; color: var(--text-muted);" 
                                           onclick="toggleDropdown(<?php echo $item['id']; ?>)"></i>
                                        <div class="dropdown-content" id="dropdown-<?php echo $item['id']; ?>">
                                            <a href="#" onclick="editItem(<?php echo $item['id']; ?>)">Edit</a>
                                            <a href="#" onclick="confirmDelete(<?php echo $item['id']; ?>)">Delete</a>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            
                            <?php if (empty($inventory)): ?>
                            <tr>
                                <td colspan="7" style="text-align: center;">No inventory items found</td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </section>
            </div>

            <!-- Sidebar Widgets -->
            <aside class="dashboard-sidebar">

                <!-- Recent Activity Widget -->
                <div class="widget-card">
                    <h4 class="widget-title">Recent Activity</h4>
                    <ul class="activity-list">
                        <?php foreach (array_slice($recentActivities, 0, 3) as $activity): ?>
                        <li class="activity-item">
                            <div class="activity-icon" 
                                 style="
                                     <?php if ($activity['type'] === 'client_added'): ?>color: #2E7D32; background: rgba(76, 175, 80, 0.1);
                                     <?php elseif ($activity['type'] === 'low_stock'): ?>color: #EF6C00; background: rgba(255, 152, 0, 0.1);
                                     <?php endif; ?>
                                 ">
                                <i class="fa-solid 
                                    <?php 
                                        if ($activity['type'] === 'client_added') echo 'fa-user-plus';
                                        elseif ($activity['type'] === 'low_stock') echo 'fa-triangle-exclamation';
                                    ?>
                                "></i>
                            </div>
                            <div>
                                <strong><?php echo $activity['message']; ?></strong><br>
                                <span style="font-size: 0.8rem; color: var(--text-muted);">
                                    <?php echo htmlspecialchars($activity['name']); ?> •
                                    <?php echo time_elapsed_string($activity['time']); ?>
                                </span>
                            </div>
                        </li>
                        <?php endforeach; ?>
                        
                        <?php if (empty($recentActivities)): ?>
                        <li class="activity-item">
                            <div class="activity-icon"><i class="fa-solid fa-info-circle"></i></div>
                            <div>No recent activity</div>
                        </li>
                        <?php endif; ?>
                    </ul>
                </div>

                <!-- Recent Inventory Widget -->
                <div class="widget-card">
                    <h4 class="widget-title">Recent Items</h4>

                    <?php foreach ($recentInventory as $item): ?>
                    <div class="top-product-item">
                        <div class="top-product-info">
                            <div class="activity-icon" style="width: 40px; height: 40px; font-size: 1rem; background-color: #eee;">
                                <i class="fa-solid fa-box"></i>
                            </div>
                            <div>
                                <div style="font-weight: 600; font-size: 0.9rem;">
                                    <?php echo htmlspecialchars($item['product_name']); ?>
                                </div>
                                <div style="font-size: 0.8rem; color: var(--text-muted);">
                                    $<?php echo number_format($item['selling_price'], 2); ?>
                                </div>
                            </div>
                        </div>
                        <div style="font-weight: 600; color: var(--primary-gold);">
                            <?php echo $item['current_stock']; ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                    
                    <?php if (empty($recentInventory)): ?>
                    <div style="text-align: center; padding: 1rem; color: var(--text-muted);">No recent items</div>
                    <?php endif; ?>

                </div>

            </aside>

        </div> <!-- End Dashboard Grid -->

    </div>

    <!-- Add Item Modal -->
    <div class="modal-overlay" id="addItemModal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Add Inventory Item</h2>
                <button class="close-modal" id="closeModal">&times;</button>
            </div>

            <form id="addInventoryForm" method="POST">
                <input type="hidden" name="action" value="add_inventory">
                <div class="form-row">
                    <div class="form-group">
                        <label for="productName">Product Name *</label>
                        <input type="text" id="productName" name="productName" placeholder="e.g. Gold Radiance Mask" required>
                    </div>
                    <div class="form-group">
                        <label for="sku">SKU / Barcode</label>
                        <input type="text" id="sku" name="sku" placeholder="e.g. SKU-12345">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="category">Category *</label>
                        <select id="category" name="category" required>
                            <option value="">Select Category</option>
                            <option value="skincare">Skincare</option>
                            <option value="haircare">Haircare</option>
                            <option value="cosmetics">Cosmetics / Makeup</option>
                            <option value="tools">Salon Tools</option>
                            <option value="disposables">Disposables</option>
                            <option value="body">Body</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="brand">Brand</label>
                        <input type="text" id="brand" name="brand" placeholder="e.g. L'Oréal, Kerastase">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="price">Selling Price ($) *</label>
                        <input type="number" id="price" name="price" min="0" step="0.01" placeholder="0.00" required>
                    </div>
                    <div class="form-group">
                        <label for="cost">Cost Price ($)</label>
                        <input type="number" id="cost" name="cost" min="0" step="0.01" placeholder="0.00">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="stock">Current Stock *</label>
                        <input type="number" id="stock" name="stock" min="0" placeholder="0" required>
                    </div>
                    <div class="form-group">
                        <label for="minStock">Low Stock Alert Level</label>
                        <input type="number" id="minStock" name="minStock" min="0" placeholder="10">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="expiry">Expiration Date</label>
                        <input type="date" id="expiry" name="expiry">
                    </div>
                    <div class="form-group">
                        <label for="supplier">Supplier</label>
                        <input type="text" id="supplier" name="supplier" placeholder="Supplier Name">
                    </div>
                </div>

                <div class="form-group">
                    <label for="description">Description (Optional)</label>
                    <textarea id="description" name="description" rows="3" placeholder="Enter product details..."></textarea>
                </div>

                <div class="form-footer">
                    <button type="button" class="btn-secondary" id="cancelBtn">Cancel</button>
                    <button type="submit" class="btn-gold">Save Item</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Edit Item Modal -->
    <div class="modal-overlay" id="editItemModal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Edit Inventory Item</h2>
                <button class="close-modal" id="closeEditModal">&times;</button>
            </div>

            <form id="editInventoryForm" method="POST">
                <input type="hidden" name="action" value="update_inventory">
                <input type="hidden" name="item_id" id="editItemId">
                <div class="form-row">
                    <div class="form-group">
                        <label for="editProductName">Product Name *</label>
                        <input type="text" id="editProductName" name="productName" placeholder="e.g. Gold Radiance Mask" required>
                    </div>
                    <div class="form-group">
                        <label for="editSku">SKU / Barcode</label>
                        <input type="text" id="editSku" name="sku" placeholder="e.g. SKU-12345">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="editCategory">Category *</label>
                        <select id="editCategory" name="category" required>
                            <option value="">Select Category</option>
                            <option value="skincare">Skincare</option>
                            <option value="haircare">Haircare</option>
                            <option value="cosmetics">Cosmetics / Makeup</option>
                            <option value="tools">Salon Tools</option>
                            <option value="disposables">Disposables</option>
                            <option value="body">Body</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="editBrand">Brand</label>
                        <input type="text" id="editBrand" name="brand" placeholder="e.g. L'Oréal, Kerastase">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="editPrice">Selling Price ($) *</label>
                        <input type="number" id="editPrice" name="price" min="0" step="0.01" placeholder="0.00" required>
                    </div>
                    <div class="form-group">
                        <label for="editCost">Cost Price ($)</label>
                        <input type="number" id="editCost" name="cost" min="0" step="0.01" placeholder="0.00">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="editStock">Current Stock *</label>
                        <input type="number" id="editStock" name="stock" min="0" placeholder="0" required>
                    </div>
                    <div class="form-group">
                        <label for="editMinStock">Low Stock Alert Level</label>
                        <input type="number" id="editMinStock" name="minStock" min="0" placeholder="10">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="editExpiry">Expiration Date</label>
                        <input type="date" id="editExpiry" name="expiry">
                    </div>
                    <div class="form-group">
                        <label for="editSupplier">Supplier</label>
                        <input type="text" id="editSupplier" name="supplier" placeholder="Supplier Name">
                    </div>
                </div>

                <div class="form-group">
                    <label for="editDescription">Description (Optional)</label>
                    <textarea id="editDescription" name="description" rows="3" placeholder="Enter product details..."></textarea>
                </div>

                <div class="form-footer">
                    <button type="button" class="btn-secondary" id="cancelEditBtn">Cancel</button>
                    <button type="submit" class="btn-gold">Update Item</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div class="modal-overlay" id="deleteModal">
        <div class="modal-content" style="max-width: 400px; text-align: center; padding: 2rem;">
            <div class="modal-header" style="border-bottom: none; padding-bottom: 0;">
                <h2 style="color: #C0A062;">Confirm Deletion</h2>
            </div>
            <p>Are you sure you want to delete this inventory item? This action cannot be undone.</p>
            <form id="deleteForm" method="POST" style="margin-top: 1.5rem;">
                <input type="hidden" name="action" value="delete_inventory">
                <input type="hidden" name="item_id" id="deleteItemId">
                <div class="form-footer">
                    <button type="button" class="btn-secondary" id="cancelDeleteBtn">Cancel</button>
                    <button type="submit" class="btn-gold" style="background-color: #dc3545;">Delete</button>
                </div>
            </form>
        </div>
    </div>
    <footer>
    <div class="footer-container">
            <div class="footer-about">
                <span class="footer-logo">AuraBliss Salon</span>
                <div class="footer-tagline">ELEGANCE & BEAUTY</div>
                <p>AuraBliss Salon offers premium beauty services in a luxurious and relaxing environment. Our
                    experienced professionals are dedicated to enhancing your natural beauty and providing an
                    exceptional experience.</p>
                <div class="social-icons">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-pinterest-p"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                </div>
            </div>

            <div class="footer-links">
                <h3 class="footer-heading">Quick Links</h3>
                <ul>
                    <li><a href="#"><i class="fas fa-chevron-right"></i> Home</a></li>
                    <li><a href="#"><i class="fas fa-chevron-right"></i> Services</a></li>
                    <li><a href="#"><i class="fas fa-chevron-right"></i> About Us</a></li>
                    <li><a href="#"><i class="fas fa-chevron-right"></i> Pricing</a></li>
                    <li><a href="#"><i class="fas fa-chevron-right"></i> Gallery</a></li>
                    <li><a href="#"><i class="fas fa-chevron-right"></i> Contact</a></li>
                </ul>
            </div>

            <div class="footer-links">
                <h3 class="footer-heading">Our Services</h3>
                <ul>
                    <li><a href="#"><i class="fas fa-chevron-right"></i> Hair Styling</a></li>
                    <li><a href="#"><i class="fas fa-chevron-right"></i> Hair Coloring</a></li>
                    <li><a href="#"><i class="fas fa-chevron-right"></i> Facials & Skincare</a></li>
                    <li><a href="#"><i class="fas fa-chevron-right"></i> Manicure & Pedicure</a></li>
                    <li><a href="#"><i class="fas fa-chevron-right"></i> Makeup Artistry</a></li>
                    <li><a href="#"><i class="fas fa-chevron-right"></i> Spa Treatments</a></li>
                </ul>
            </div>

            <div class="contact-info">
                <h3 class="footer-heading">Contact Us</h3>
                <p><i class="fas fa-map-marker-alt"></i> 123 Beauty Street, Elegance City, EC 10001</p>
                <p><i class="fas fa-phone"></i> (123) 456-7890</p>
                <p><i class="fas fa-envelope"></i> info@AuraBlisssalon.com</p>
                <p><i class="fas fa-clock"></i> Mon-Fri: 9am-7pm, Sat: 9am-5pm, Sun: 10am-4pm</p>
            </div>
        </div>

        <div class="copyright">
            <p>&copy; 2023 AuraBliss Salon. All Rights Reserved. | Designed with <i class="fas fa-heart"
                    style="color: #d4af84;"></i> for beauty enthusiasts</p>
        </div>
</footer>


    <script>
        // Modal Logic for Add Item
        const addModal = document.getElementById('addItemModal');
        const openBtn = document.getElementById('addItemBtn');
        const closeBtn = document.getElementById('closeModal');
        const cancelBtn = document.getElementById('cancelBtn');
        const addForm = document.getElementById('addInventoryForm');

        if (openBtn) {
            openBtn.addEventListener('click', () => {
                addModal.style.display = 'flex';
                document.body.style.overflow = 'hidden';
            });
        }

        function closeAddModal() {
            addModal.style.display = 'none';
            document.body.style.overflow = 'auto';
            addForm.reset();
        }

        if (closeBtn) closeBtn.addEventListener('click', closeAddModal);
        if (cancelBtn) cancelBtn.addEventListener('click', closeAddModal);

        window.addEventListener('click', (e) => {
            if (e.target === addModal) {
                closeAddModal();
            }
        });

        // Modal Logic for Edit Item
        const editModal = document.getElementById('editItemModal');
        const closeEditBtn = document.getElementById('closeEditModal');
        const cancelEditBtn = document.getElementById('cancelEditBtn');
        const editForm = document.getElementById('editInventoryForm');

        function closeEditModal() {
            editModal.style.display = 'none';
            document.body.style.overflow = 'auto';
            // Clear any previous error messages
            clearErrorMessages();
        }

        if (closeEditBtn) closeEditBtn.addEventListener('click', closeEditModal);
        if (cancelEditBtn) cancelEditBtn.addEventListener('click', closeEditModal);

        window.addEventListener('click', (e) => {
            if (e.target === editModal) {
                closeEditModal();
            }
        });

        // Delete Modal Logic
        const deleteModal = document.getElementById('deleteModal');
        const cancelDeleteBtn = document.getElementById('cancelDeleteBtn');
        const deleteForm = document.getElementById('deleteForm');

        function closeDeleteModal() {
            deleteModal.style.display = 'none';
            document.body.style.overflow = 'auto';
        }

        if (cancelDeleteBtn) cancelDeleteBtn.addEventListener('click', closeDeleteModal);

        window.addEventListener('click', (e) => {
            if (e.target === deleteModal) {
                closeDeleteModal();
            }
        });

        // Function to edit an item
        async function editItem(itemId) {
            try {
                // Show loading state
                document.getElementById('editItemId').value = itemId;

                // Fetch item data via AJAX
                const response = await fetch(`inventory.php?action=get_item&id=${itemId}`);
                const item = await response.json();

                if (item.error) {
                    throw new Error(item.error);
                }

                // Populate the form with item data
                document.getElementById('editItemId').value = item.id;
                document.getElementById('editProductName').value = item.product_name || '';
                document.getElementById('editSku').value = item.sku || '';

                // Set category dropdown
                const categorySelect = document.getElementById('editCategory');
                categorySelect.value = item.category || '';

                document.getElementById('editBrand').value = item.brand || '';
                document.getElementById('editPrice').value = item.selling_price || '';
                document.getElementById('editCost').value = item.cost_price || '';
                document.getElementById('editStock').value = item.current_stock || '';
                document.getElementById('editMinStock').value = item.min_stock_level || '';

                // Format date for input field (YYYY-MM-DD)
                if (item.expiry_date) {
                    const expiryDate = new Date(item.expiry_date);
                    const formattedDate = expiryDate.toISOString().split('T')[0];
                    document.getElementById('editExpiry').value = formattedDate;
                } else {
                    document.getElementById('editExpiry').value = '';
                }

                document.getElementById('editSupplier').value = item.supplier || '';
                document.getElementById('editDescription').value = item.description || '';

                // Show the edit modal
                editModal.style.display = 'flex';
                document.body.style.overflow = 'hidden';
            } catch (error) {
                alert('Error loading item data: ' + error.message);
                console.error('Error fetching item:', error);
            }
        }

        // Function to confirm deletion
        function confirmDelete(itemId) {
            document.getElementById('deleteItemId').value = itemId;
            deleteModal.style.display = 'flex';
            document.body.style.overflow = 'hidden';
        }

        // Function to toggle dropdown menu
        function toggleDropdown(itemId) {
            const dropdown = document.getElementById('dropdown-' + itemId);
            dropdown.classList.toggle('show');
        }

        // Close dropdowns when clicking elsewhere
        window.onclick = function(event) {
            if (!event.target.matches('.fa-ellipsis-vertical')) {
                const dropdowns = document.getElementsByClassName("dropdown-content");
                for (let i = 0; i < dropdowns.length; i++) {
                    const openDropdown = dropdowns[i];
                    if (openDropdown.classList.contains('show')) {
                        openDropdown.classList.remove('show');
                    }
                }
            }
        }

        // Function to clear error messages
        function clearErrorMessages() {
            // Remove any existing error message elements
            const existingErrors = document.querySelectorAll('.error-message');
            existingErrors.forEach(error => error.remove());

            // Remove error styling from inputs
            const inputs = document.querySelectorAll('input, select, textarea');
            inputs.forEach(input => {
                input.classList.remove('error');
            });
        }

        // Function to show error message for a specific field
        function showError(fieldId, message) {
            const field = document.getElementById(fieldId);
            if (!field) return;

            // Add error class to the field
            field.classList.add('error');

            // Remove any existing error message for this field
            const existingError = document.querySelector(`#${fieldId}-error`);
            if (existingError) {
                existingError.remove();
            }

            // Create error message element
            const errorElement = document.createElement('div');
            errorElement.className = 'error-message';
            errorElement.id = `${fieldId}-error`;
            errorElement.textContent = message;
            errorElement.style.color = '#dc3545';
            errorElement.style.fontSize = '0.85rem';
            errorElement.style.marginTop = '0.25rem';

            // Insert after the field
            field.parentNode.insertBefore(errorElement, field.nextSibling);
        }

        // Handle form submission with error handling
        document.getElementById('editInventoryForm').addEventListener('submit', async function(e) {
            e.preventDefault();

            // Clear previous errors
            clearErrorMessages();

            const formData = new FormData(this);
            const submitButton = this.querySelector('button[type="submit"]');

            try {
                // Disable submit button during submission
                submitButton.disabled = true;
                submitButton.textContent = 'Updating...';

                const response = await fetch('inventory.php', {
                    method: 'POST',
                    body: formData
                });

                const result = await response.text();

                // Reload the page to reflect changes
                window.location.reload();
            } catch (error) {
                alert('Error updating inventory item: ' + error.message);
                console.error('Submission error:', error);
            } finally {
                // Re-enable submit button
                submitButton.disabled = false;
                submitButton.textContent = 'Update Item';
            }
        });

        // Handle form submission for add form as well
        document.getElementById('addInventoryForm')?.addEventListener('submit', async function(e) {
            e.preventDefault();

            // Clear previous errors
            clearErrorMessages();

            const formData = new FormData(this);
            const submitButton = this.querySelector('button[type="submit"]');

            try {
                // Disable submit button during submission
                submitButton.disabled = true;
                submitButton.textContent = 'Saving...';

                const response = await fetch('inventory.php', {
                    method: 'POST',
                    body: formData
                });

                const result = await response.text();

                // Reload the page to reflect changes
                window.location.reload();
            } catch (error) {
                alert('Error saving inventory item: ' + error.message);
                console.error('Submission error:', error);
            } finally {
                // Re-enable submit button
                submitButton.disabled = false;
                submitButton.textContent = 'Save Item';
            }
        });

        // Helper function to calculate time elapsed
        // Note: Time calculation is handled server-side in PHP
    </script>

    <style>
        /* Add error styling */
        input.error, select.error, textarea.error {
            border-color: #dc3545 !important;
            box-shadow: 0 0 0 3px rgba(220, 53, 69, 0.1) !important;
        }

        .error-message {
            color: #dc3545;
            font-size: 0.85rem;
            margin-top: 0.25rem;
        }
        .dropdown {
            position: relative;
            display: inline-block;
        }

        .dropdown-content {
            display: none;
            position: absolute;
            right: 0;
            background-color: #f9f9f9;
            min-width: 160px;
            box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2);
            z-index: 1;
            border-radius: 8px;
            overflow: hidden;
        }

        .dropdown-content a {
            color: black;
            padding: 12px 16px;
            text-decoration: none;
            display: block;
        }

        .dropdown-content a:hover {
            background-color: #f1f1f1;
        }

        .dropdown-content.show {
            display: block;
        }
        
        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .alert-error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
    </style>

</body>

</html>