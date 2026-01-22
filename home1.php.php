<?php
require_once 'dbconfig.php';
require_once 'functions.php';

// Get dashboard statistics
$counts = getTotalCounts($pdo);
$recentClients = getRecentClients($pdo, 5);
$recentInventory = getRecentInventory($pdo, 5);
$topClients = getTopClients($pdo, 3);
$recentActivities = getRecentActivities($pdo);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Shohreh Management</title>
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
    <nav class="header-nav">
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
                    <li><a href="#"><i class=></i> Home</a></li>
                    <li><a href="#"><i class=></i> Services</a></li>
                    <li><a href="#"><i class=></i> About Us</a></li>
                    <li><a href="#"><i class=></i> Gallery</a></li>
                    <li><a href="#"><i class=></i> Contact Us</a></li>
                    <li><a href="#"><i class=></i> Login</a></li>
                    <li><a href="#"><i class=></i> Sign in</a></li>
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
                <p style="color: var(--text-muted); margin-bottom: 0.5rem;">Welcome back,</p>
                <h1>Dashboard Overview</h1>
            </div>
        </header>

        <!-- Stats Row -->
        <div class="stats-grid">
            <div class="stat-card">
                <i class="fa-solid fa-users" style="font-size: 1.5rem; color: #ddd; margin-bottom: 1rem;"></i>
                <h3><?php echo $counts['total_clients']; ?></h3>
                <p>Total Clients</p>
            </div>
            <div class="stat-card">
                <i class="fa-solid fa-user-plus" style="font-size: 1.5rem; color: #ddd; margin-bottom: 1rem;"></i>
                <h3><?php echo $counts['active_clients']; ?></h3>
                <p>Active Clients</p>
            </div>
            <div class="stat-card">
                <i class="fa-solid fa-crown" style="font-size: 1.5rem; color: #ddd; margin-bottom: 1rem;"></i>
                <h3><?php echo $counts['vip_clients']; ?></h3>
                <p>VIP Clients</p>
            </div>
            <div class="stat-card">
                <i class="fa-solid fa-box-open" style="font-size: 1.5rem; color: #ddd; margin-bottom: 1rem;"></i>
                <h3><?php echo $counts['total_products']; ?></h3>
                <p>Total Products</p>
            </div>
        </div>

        <!-- Dashboard Main Grid -->
        <div class="dashboard-grid">

            <!-- Main Content -->
            <div class="main-content">
                
                <!-- Recent Clients Section -->
                <section class="inventory-section">
                    <div class="section-title">Recent Clients</div>

                    <table>
                        <thead>
                            <tr>
                                <th>Client Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Last Visit</th>
                                <th>Total Visits</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recentClients as $client): ?>
                            <tr>
                                <td style="font-weight: 500; color: var(--text-main);">
                                    <?php echo htmlspecialchars($client['first_name'] . ' ' . $client['last_name']); ?>
                                </td>
                                <td><?php echo htmlspecialchars($client['email']); ?></td>
                                <td><?php echo htmlspecialchars($client['phone']); ?></td>
                                <td><?php echo $client['last_visit'] ? date('M j, Y', strtotime($client['last_visit'])) : 'N/A'; ?></td>
                                <td><?php echo $client['total_visits']; ?></td>
                                <td>
                                    <span class="status-badge 
                                        <?php 
                                            if ($client['status'] === 'active') echo 'status-in-stock'; 
                                            elseif ($client['status'] === 'vip') echo 'status-vip';
                                            else echo 'status-low';
                                        ?>"
                                        style="<?php 
                                            if ($client['status'] === 'vip') echo 'background: rgba(192, 160, 98, 0.15); color: #A08050;';
                                        ?>">
                                        <?php echo ucfirst($client['status']); ?>
                                    </span>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            
                            <?php if (empty($recentClients)): ?>
                            <tr>
                                <td colspan="6" style="text-align: center;">No clients found</td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </section>

                <!-- Recent Inventory Section -->
                <section class="inventory-section" style="margin-top: 2rem;">
                    <div class="section-title">Recent Inventory</div>

                    <table>
                        <thead>
                            <tr>
                                <th>Product Name</th>
                                <th>Category</th>
                                <th>SKU</th>
                                <th>Price</th>
                                <th>Stock</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recentInventory as $item): ?>
                            <tr>
                                <td style="font-weight: 500; color: var(--text-main);">
                                    <?php echo htmlspecialchars($item['product_name']); ?>
                                </td>
                                <td><?php echo htmlspecialchars($item['category']); ?></td>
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
                            </tr>
                            <?php endforeach; ?>
                            
                            <?php if (empty($recentInventory)): ?>
                            <tr>
                                <td colspan="6" style="text-align: center;">No inventory items found</td>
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
                        <?php foreach ($recentActivities as $activity): ?>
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
                                    "<?php echo htmlspecialchars($activity['name']); ?>" •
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

                <!-- Top Clients Widget -->
                <div class="widget-card">
                    <h4 class="widget-title">Top Clients</h4>

                    <?php foreach ($topClients as $client): ?>
                    <div class="top-product-item">
                        <div class="top-product-info">
                            <div class="activity-icon" style="width: 40px; height: 40px; font-size: 1rem;">
                                <?php echo strtoupper(substr($client['first_name'], 0, 1) . substr($client['last_name'], 0, 1)); ?>
                            </div>
                            <div>
                                <div style="font-weight: 600; font-size: 0.9rem;">
                                    <?php echo htmlspecialchars($client['first_name'] . ' ' . $client['last_name']); ?>
                                </div>
                                <div style="font-size: 0.8rem; color: var(--text-muted);">
                                    <?php echo $client['total_visits']; ?> Visits
                                </div>
                            </div>
                        </div>
                        <div style="font-weight: 600; color: var(--primary-gold);">
                            $<?php echo number_format($client['total_visits'] * 75, 1); ?>k
                        </div>
                    </div>
                    <?php endforeach; ?>
                    
                    <?php if (empty($topClients)): ?>
                    <div style="text-align: center; padding: 1rem; color: var(--text-muted);">No top clients yet</div>
                    <?php endif; ?>

                </div>

            </aside>

        </div> <!-- End Dashboard Grid -->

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
        // Mobile Menu Logic
        const mobileMenuBtn = document.getElementById('mobileMenuBtn');
        const navLinks = document.getElementById('navLinks');

        if (mobileMenuBtn) {
            mobileMenuBtn.addEventListener('click', () => {
                navLinks.classList.toggle('active');
                const icon = mobileMenuBtn.querySelector('i');
                if (navLinks.classList.contains('active')) {
                    icon.classList.remove('fa-bars');
                    icon.classList.add('fa-times');
                } else {
                    icon.classList.remove('fa-times');
                    icon.classList.add('fa-bars');
                }
            });
        }
        
        // Helper function to calculate time elapsed
        // Note: Time calculation is handled server-side in PHP
    </script>

</body>

</html>