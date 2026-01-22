<?php
require 'dbconnect.php';
require_once 'dbconnect2.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AuraBliss SALON - Admin Panel</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        :root {
            --primary-color: #8a6a4d; /* Elegant bronze from beauty theme */
            --secondary-color: #f5ebe0; /* Light beige background */
            --accent-color: #d4b896; /* Warm gold accent */
            --text-dark: #3c2f2f; /* Dark brown text */
            --text-light: #7a6c5d; /* Light brown text */
            --success-color: #9db89a; /* Soft green */
            --warning-color: #e6c3a3; /* Soft orange */
            --danger-color: #d4a6a6; /* Soft red */
            --sidebar-width: 250px;
            --header-height: 70px;
        }

        body {
            background-color: var(--secondary-color);
            color: var(--text-dark);
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar Styles */
        .sidebar {
            width: var(--sidebar-width);
            background-color: white;
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.05);
            display: flex;
            flex-direction: column;
            position: fixed;
            height: 100vh;
            z-index: 100;
        }

        .logo-container {
            padding: 25px 20px;
            border-bottom: 1px solid #f0f0f0;
            text-align: center;
        }

        .logo {
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .logo-sh {
            font-size: 2.8rem;
            font-weight: 700;
            color: var(--primary-color);
            letter-spacing: 2px;
        }

        .logo-ohreh {
            font-size: 1.6rem;
            font-weight: 300;
            color: var(--text-light);
            letter-spacing: 8px;
            margin-top: -5px;
        }

        .logo-beauty {
            font-size: 0.9rem;
            font-weight: 400;
            color: var(--text-light);
            letter-spacing: 3px;
            margin-top: 5px;
        }

        .nav-menu {
            flex: 1;
            padding: 25px 0;
        }

        .nav-item {
            display: flex;
            align-items: center;
            padding: 15px 25px;
            color: var(--text-light);
            text-decoration: none;
            transition: all 0.3s ease;
            border-left: 4px solid transparent;
        }

        .nav-item:hover {
            background-color: rgba(138, 106, 77, 0.05);
            color: var(--primary-color);
        }

        .nav-item.active {
            background-color: rgba(138, 106, 77, 0.1);
            color: var(--primary-color);
            border-left: 4px solid var(--primary-color);
        }

        .nav-icon {
            width: 30px;
            font-size: 1.2rem;
        }

        .admin-profile {
            padding: 20px;
            border-top: 1px solid #f0f0f0;
            display: flex;
            align-items: center;
        }

        .admin-avatar {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            background-color: var(--primary-color);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 1.2rem;
            margin-right: 15px;
        }

        .admin-info h4 {
            font-size: 0.95rem;
            margin-bottom: 3px;
        }

        .admin-info p {
            font-size: 0.8rem;
            color: var(--text-light);
        }

        /* Main Content Styles */
        .main-content {
            flex: 1;
            margin-left: var(--sidebar-width);
            padding: 20px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 0;
            border-bottom: 1px solid #eee;
            margin-bottom: 30px;
        }

        .header h1 {
            color: var(--primary-color);
            font-weight: 400;
            font-size: 1.8rem;
        }

        .header-actions {
            display: flex;
            gap: 15px;
        }
.notification-btn, .logout-btn {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: white;
            color: var(--text-light);
            border: 1px solid #eee;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .notification-btn:hover, .logout-btn:hover {
            background-color: var(--primary-color);
            color: white;
        }

        .notification-btn .badge {
            position: absolute;
            top: -5px;
            right: -5px;
            background-color: var(--danger-color);
            color: white;
            border-radius: 50%;
            width: 18px;
            height: 18px;
            font-size: 0.7rem;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .notification-container {
            position: relative;
}

        /* Dashboard Content */
        .dashboard-content {
            display: none;
        }

        .dashboard-content.active {
            display: block;
        }

        .welcome-section {
            background: linear-gradient(135deg, rgba(138, 106, 77, 0.9), rgba(212, 184, 150, 0.8));
            color: white;
            padding: 25px;
            border-radius: 10px;
            margin-bottom: 30px;
        }

        .welcome-section h2 {
            font-weight: 400;
            margin-bottom: 10px;
            font-size: 1.8rem;
        }

        .stats-cards {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background-color: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            display: flex;
            align-items: center;
            transition: transform 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }

        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
            font-size: 1.8rem;
            color: white;
        }

        .stat-icon.inventory {
            background-color: var(--primary-color);
        }

        .stat-icon.users {
            background-color: var(--accent-color);
        }

        .stat-icon.products {
            background-color: var(--success-color);
        }

        .stat-icon.sales {
            background-color: var(--warning-color);
        }

        .stat-info h3 {
            font-size: 1.8rem;
            margin-bottom: 5px;
        }

        .stat-info p {
            color: var(--text-light);
            font-size: 0.9rem;
        }

        /* Table Styles */
        .table-container {
            background-color: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            margin-bottom: 30px;
            overflow-x: auto;
        }

        .table-title {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 1px solid #eee;
        }

        .table-title h3 {
            color: var(--primary-color);
            font-weight: 500;
        }

        .btn {
            padding: 8px 20px;
            background-color: var(--primary-color);
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 0.9rem;
        }

        .btn:hover {
            background-color: #7a5a40;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            text-align: left;
            padding: 15px 10px;
            color: var(--text-light);
            font-weight: 500;
            border-bottom: 1px solid #eee;
        }

        td {
            padding: 15px 10px;
            border-bottom: 1px solid #f9f9f9;
        }

        tr:hover {
            background-color: rgba(138, 106, 77, 0.03);
        }

        .status {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 500;
        }

        .status.in-stock {
            background-color: rgba(157, 184, 154, 0.2);
            color: #5a7a56;
        }

        .status.low-stock {
            background-color: rgba(230, 195, 163, 0.3);
            color: #9e7a4a;
        }

        .status.out-of-stock {
            background-color: rgba(212, 166, 166, 0.3);
            color: #a55a5a;
        }

        .actions button {
            background: none;
            border: none;
            color: var(--text-light);
            margin-right: 10px;
            cursor: pointer;
            transition: color 0.3s;
        }

        .actions button:hover {
            color: var(--primary-color);
        }

        /* Form Styles */
        .form-container {
            background-color: white;
            border-radius: 10px;
            padding: 25px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            max-width: 800px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: var(--text-dark);
            font-weight: 500;
        }

        .form-group input, 
        .form-group select, 
        .form-group textarea {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 1rem;
            color: var(--text-dark);
            transition: border 0.3s;
        }

        .form-group input:focus, 
        .form-group select:focus, 
        .form-group textarea:focus {
            border-color: var(--primary-color);
            outline: none;
        }

        .form-row {
            display: flex;
            gap: 20px;
        }

        .form-row .form-group {
            flex: 1;
        }

        /* Responsive */
        @media (max-width: 992px) {
            .sidebar {
                transform: translateX(-100%);
                transition: transform 0.3s ease;
            }

            .sidebar.active {
                transform: translateX(0);
            }

            .main-content {
                margin-left: 0;
                padding: 15px;
            }

            .mobile-menu-btn {
                display: block;
                position: fixed;
                top: 20px;
                left: 20px;
                z-index: 99;
                background-color: var(--primary-color);
                color: white;
                border: none;
                border-radius: 5px;
                padding: 10px 15px;
                cursor: pointer;
            }
        }

        @media (min-width: 993px) {
            .mobile-menu-btn {
                display: none;
            }
        }

        /* Tabs for content updates */
        .content-tabs {
            display: flex;
            border-bottom: 1px solid #eee;
            margin-bottom: 20px;
        }

        .tab-btn {
            padding: 12px 25px;
            background: none;
            border: none;
            color: var(--text-light);
            cursor: pointer;
            border-bottom: 3px solid transparent;
            transition: all 0.3s;
        }

        .tab-btn.active {
            color: var(--primary-color);
            border-bottom: 3px solid var(--primary-color);
        }

        .tab-content {
            display: none;
        }

        .tab-content.active {
            display: block;
        }
    </style>
</head>
<body>
   <!-- Mobile Menu Button -->
    <button  class="mobile-menu-btn" id="mobileMenuBtn">
        <i class="fas fa-bars"></i>
    </button>


    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="logo-container">
            <div class="logo">
                <div class="logo-sh">AuraBliss</div>
                <div class="logo-beauty">BEAUTY SALON</div>
            </div>
        </div>

        <div class="nav-menu">
            <a href="#" class="nav-item active" data-target="dashboard">
                <i class="fas fa-tachometer-alt nav-icon"></i>
                <span>Dashboard</span>
            </a>
            <a href="#" class="nav-item" data-target="inventory">
                <i class="fas fa-boxes nav-icon"></i>
                <span>Stock & Inventory</span>
            </a>
            <a href="#" class="nav-item" data-target="users">
                <i class="fas fa-users nav-icon"></i>
                <span>User Accounts</span>
            </a>
            <a href="#" class="nav-item" data-target="content">
                <i class="fas fa-edit nav-icon"></i>
                <span>Content Updates</span>
            </a>
           <a href="analytics.php" class="nav-item external-link d-flex align-items-center gap-2">
    <i class="fas fa-chart-bar nav-icon"></i>
    <span>Reports & Analytics</span>
</a>

        </div>

        <div class="admin-profile">
            <div class="admin-avatar">AM</div>
            <div class="admin-info">
                <h4>Admin Manager</h4>
                <p>Beauty Salon Admin</p>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="header">
            <h1 id="pageTitle">Dashboard</h1>
            <div class="header-actions">
                <div class="notification-container">
           <a href="notification.php" class="notification-btn" title="Notifications">
        <i class="fas fa-bell"></i>
        <div class="badge">3</div>
    </a>
</div>

                <div class="logout-btn" title="Logout">
                    <i class="fas fa-sign-out-alt"></i>
                </div>
            </div>
        </div>

        <!-- Dashboard Content -->
        <div class="dashboard-content active" id="dashboard">
            <div class="welcome-section">
                <h2>Welcome to AuraBliss Salon Admin</h2>
                <p>Manage your inventory, user accounts, and website content from this panel.</p>
            </div>

            <div class="stats-cards">
                <div class="stat-card">
                    <div class="stat-icon inventory">
                        <i class="fas fa-boxes"></i>
                    </div>
                    <div class="stat-info">
                        <h3>142</h3>
                        <p>Products in Stock</p>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon users">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="stat-info">
                        <h3>89</h3>
                        <p>Active Users</p>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon products">
                        <i class="fas fa-spa"></i>
                    </div>
                    <div class="stat-info">
                        <h3>24</h3>
                        <p>Low Stock Items</p>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon sales">
                        <i class="fas fa-shopping-cart"></i>
                    </div>
                    <div class="stat-info">
                        <h3>$3,240</h3>
                        <p>Sales This Month</p>
                    </div>
                </div>
            </div>

            <div class="table-container">
                <div class="table-title">
                    <h3>Recent Stock Updates</h3>
                    <button class="btn">View All</button>
                </div>
                <table>
                    <thead>
                        <tr>
                            <th>Product Name</th>
                            <th>Category</th>
                            <th>Current Stock</th>
                            <th>Status</th>
                            <th>Last Updated</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Argan Oil Shampoo</td>
                            <td>Hair Care</td>
                            <td>45</td>
                            <td><span class="status in-stock">In Stock</span></td>
                            <td>2023-10-15</td>
                        </tr>
                        <tr>
                            <td>Rose Facial Cream</td>
                            <td>Skin Care</td>
                            <td>12</td>
                            <td><span class="status low-stock">Low Stock</span></td>
                            <td>2023-10-14</td>
                        </tr>
                        <tr>
                            <td>Lavender Body Lotion</td>
                            <td>Body Care</td>
                            <td>0</td>
                            <td><span class="status out-of-stock">Out of Stock</span></td>
                            <td>2023-10-13</td>
                        </tr>
                        <tr>
                            <td>Vitamin C Serum</td>
                            <td>Skin Care</td>
                            <td>67</td>
                            <td><span class="status in-stock">In Stock</span></td>
                            <td>2023-10-12</td>
                        </tr>
                        <tr>
                            <td>Hair Styling Gel</td>
                            <td>Hair Care</td>
                            <td>8</td>
                            <td><span class="status low-stock">Low Stock</span></td>
                            <td>2023-10-10</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Inventory Content -->
        <div class="dashboard-content" id="inventory">
            <div class="table-container">
                <div class="table-title">
                    <h3>Stock & Inventory Management</h3>
                    <button class="btn" id="addProductBtn"><i class="fas fa-plus"></i> Add New Product</button>
                </div>
                <table>
                    <thead>
                        <tr>
                            <th>Product ID</th>
                            <th>Product Name</th>
                            <th>Category</th>
                            <th>Stock Level</th>
                            <th>Price</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>BS-001</td>
                            <td>Argan Oil Shampoo</td>
                            <td>Hair Care</td>
                            <td>45</td>
                            <td>2499</td>
                            <td><span class="status in-stock">In Stock</span></td>
                            <td class="actions">
                                <button title="Edit"><i class="fas fa-edit"></i></button>
                                <button title="Delete"><i class="fas fa-trash"></i></button>
                                <button title="View Details"><i class="fas fa-eye"></i></button>
                            </td>
                        </tr>
                        <tr>
                            <td>BS-002</td>
                            <td>Rose Facial Cream</td>
                            <td>Skin Care</td>
                            <td>12</td>
                            <td>3250</td>
                            <td><span class="status low-stock">Low Stock</span></td>
                            <td class="actions">
                                <button title="Edit"><i class="fas fa-edit"></i></button>
                                <button title="Delete"><i class="fas fa-trash"></i></button>
                                <button title="View Details"><i class="fas fa-eye"></i></button>
                            </td>
                        </tr>
                        <tr>
                            <td>BS-003</td>
                            <td>Lavender Body Lotion</td>
                            <td>Body Care</td>
                            <td>0</td>
                            <td>1875</td>
                            <td><span class="status out-of-stock">Out of Stock</span></td>
                            <td class="actions">
                                <button title="Edit"><i class="fas fa-edit"></i></button>
                                <button title="Delete"><i class="fas fa-trash"></i></button>
                                <button title="View Details"><i class="fas fa-eye"></i></button>
                            </td>
                        </tr>
                        <tr>
                            <td>BS-004</td>
                            <td>Vitamin C Serum</td>
                            <td>Skin Care</td>
                            <td>67</td>
                            <td>4500</td>
                            <td><span class="status in-stock">In Stock</span></td>
                            <td class="actions">
                                <button title="Edit"><i class="fas fa-edit"></i></button>
                                <button title="Delete"><i class="fas fa-trash"></i></button>
                                <button title="View Details"><i class="fas fa-eye"></i></button>
                            </td>
                        </tr>
                        <tr>
                            <td>BS-005</td>
                            <td>Hair Styling Gel</td>
                            <td>Hair Care</td>
                            <td>8</td>
                            <td>15999</td>
                            <td><span class="status low-stock">Low Stock</span></td>
                            <td class="actions">
                                <button title="Edit"><i class="fas fa-edit"></i></button>
                                <button title="Delete"><i class="fas fa-trash"></i></button>
                                <button title="View Details"><i class="fas fa-eye"></i></button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Users Content -->
        <div class="dashboard-content" id="users">
            <div class="table-container">
                <div class="table-title">
                    <h3>User Account Management</h3>
                    <button class="btn"><i class="fas fa-user-plus"></i> Add New User</button>
                </div>
                <table>
                    <thead>
                        <tr>
                            <th>User ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Join Date</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>U-1001</td>
                            <td>Alex Johnson</td>
                            <td>alex@example.com</td>
                            <td>Admin</td>
                            <td>2023-05-12</td>
                            <td><span class="status in-stock">Active</span></td>
                            <td class="actions">
                                <button title="Edit"><i class="fas fa-edit"></i></button>
                                <button title="Delete"><i class="fas fa-trash"></i></button>
                            </td>
                        </tr>
                        <tr>
                            <td>U-1002</td>
                            <td>Maria Garcia</td>
                            <td>maria@example.com</td>
                            <td>Staff</td>
                            <td>2023-07-22</td>
                            <td><span class="status in-stock">Active</span></td>
                            <td class="actions">
                                <button title="Edit"><i class="fas fa-edit"></i></button>
                                <button title="Delete"><i class="fas fa-trash"></i></button>
                            </td>
                        </tr>
                        <tr>
                            <td>U-1003</td>
                            <td>Robert Chen</td>
                            <td>robert@example.com</td>
                            <td>Customer</td>
                            <td>2023-09-05</td>
                            <td><span class="status in-stock">Active</span></td>
                            <td class="actions">
                                <button title="Edit"><i class="fas fa-edit"></i></button>
                                <button title="Delete"><i class="fas fa-trash"></i></button>
                            </td>
                        </tr>
                        <tr>
                            <td>U-1004</td>
                            <td>Sophie Williams</td>
                            <td>sophie@example.com</td>
                            <td>Staff</td>
                            <td>2023-08-14</td>
                            <td><span class="status low-stock">Inactive</span></td>
                            <td class="actions">
                                <button title="Edit"><i class="fas fa-edit"></i></button>
                                <button title="Delete"><i class="fas fa-trash"></i></button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Content Updates -->
        <div class="dashboard-content" id="content">
            <div class="content-tabs">
                <button class="tab-btn active" data-tab="website">Website Content</button>
                <button class="tab-btn" data-tab="blog">Blog Posts</button>
                <button class="tab-btn" data-tab="services">Services & Pricing</button>
            </div>

            <div class="tab-content active" id="website">
                <div class="form-container">
                    <h3 style="margin-bottom: 20px; color: var(--primary-color);">Update Website Content</h3>
                    <div class="form-group">
                        <label for="homepageTitle">Homepage Title</label>
                        <input type="text" id="homepageTitle" value="AuraBliss Salon - Luxury Beauty Experience">
                    </div>
                    <div class="form-group">
                        <label for="homepageDescription">Homepage Description</label>
                        <textarea id="homepageDescription" rows="4">Welcome to AuraBliss Salon, where luxury meets personalized beauty care. Our expert stylists and aestheticians provide premium services using only the finest products.</textarea>
                    </div>
                    <div class="form-group">
                        <label for="contactInfo">Contact Information</label>
                        <textarea id="contactInfo" rows="3">123 Beauty Street, Elegant City | Phone: (123) 456-7890 | Email: info@Aurablisssalon.com</textarea>
                    </div>
                    <div class="form-group">
                        <label for="businessHours">Business Hours</label>
                        <textarea id="businessHours" rows="3">Monday - Friday: 9:00 AM - 8:00 PM | Saturday: 10:00 AM - 6:00 PM | Sunday: 11:00 AM - 5:00 PM</textarea>
                    </div>
                    <button class="btn">Update Website Content</button>
                </div>
            </div>

            <div class="tab-content" id="blog">
                <div class="table-container">
                    <div class="table-title">
                        <h3>Blog Post Management</h3>
                        <button class="btn"><i class="fas fa-plus"></i> Add New Post</button>
                    </div>
                    <table>
                        <thead>
                            <tr>
                                <th>Title</th>
                                <th>Category</th>
                                <th>Author</th>
                                <th>Publish Date</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Top 5 Skincare Tips for Winter</td>
                                <td>Skincare</td>
                                <td>Alex Johnson</td>
                                <td>2023-10-10</td>
                                <td><span class="status in-stock">Published</span></td>
                                <td class="actions">
                                    <button title="Edit"><i class="fas fa-edit"></i></button>
                                    <button title="Delete"><i class="fas fa-trash"></i></button>
                                </td>
                            </tr>
                            <tr>
                                <td>Latest Hair Color Trends 2023</td>
                                <td>Haircare</td>
                                <td>Maria Garcia</td>
                                <td>2023-10-05</td>
                                <td><span class="status in-stock">Published</span></td>
                                <td class="actions">
                                    <button title="Edit"><i class="fas fa-edit"></i></button>
                                    <button title="Delete"><i class="fas fa-trash"></i></button>
                                </td>
                            </tr>
                            <tr>
                                <td>The Benefits of Organic Beauty Products</td>
                                <td>Wellness</td>
                                <td>Sophie Williams</td>
                                <td>2023-09-28</td>
                                <td><span class="status low-stock">Draft</span></td>
                                <td class="actions">
                                    <button title="Edit"><i class="fas fa-edit"></i></button>
                                    <button title="Delete"><i class="fas fa-trash"></i></button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script>
       // Mobile menu toggle
        document.getElementById('mobileMenuBtn').addEventListener('click', function() {
            document.getElementById('sidebar').classList.toggle('active');
        });

        // Navigation between sections
        const navItems = document.querySelectorAll('.nav-item');
        const pageTitle = document.getElementById('pageTitle');
        const dashboardContents = document.querySelectorAll('.dashboard-content');

      navItems.forEach(item => {
    item.addEventListener('click', function(e) {

        // ✅ Agar external link hai to normally open hone do
        if (this.classList.contains('external-link')) {
            return;
        }

        e.preventDefault();

        navItems.forEach(nav => nav.classList.remove('active'));
        this.classList.add('active');

        const targetId = this.getAttribute('data-target');
        if (!targetId) return;

        const titleText = this.querySelector('span').textContent;
        pageTitle.textContent = titleText;

        dashboardContents.forEach(content => {
            content.classList.remove('active');
        });

        document.getElementById(targetId).classList.add('active');

        if (window.innerWidth <= 992) {
            document.getElementById('sidebar').classList.remove('active');
        }
    });
});

        // Tab functionality for content updates
        const tabBtns = document.querySelectorAll('.tab-btn');
        const tabContents = document.querySelectorAll('.tab-content');

        tabBtns.forEach(btn => {
            btn.addEventListener('click', function() {
                const tabId = this.getAttribute('data-tab');
                
                // Remove active class from all tab buttons
                tabBtns.forEach(tab => tab.classList.remove('active'));
                
                // Add active class to clicked tab
                this.classList.add('active');
                
                // Hide all tab contents
                tabContents.forEach(content => {
                    content.classList.remove('active');
                });
                
                // Show selected tab content
                document.getElementById(tabId).classList.add('active');
            });
        });

        // Logout button functionality
        document.querySelector('.logout-btn').addEventListener('click', function() {
            if (confirm('Are you sure you want to logout?')) {
                alert('Logged out successfully!');
                window.location.href = 'adminauth.php';
                // In a real application, you would redirect to logout page
            }
        });

        // Add Product button functionality
        document.getElementById('addProductBtn').addEventListener('click', function() {
            alert('Add new product form would open here. In a real application, this would show a modal with a form.');
        });

       
    </script>
</body>
</html>