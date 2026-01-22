<?php
require_once 'dbconfig.php';
require_once 'functions.php';

// Handle form submissions
$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'add_client':
                try {
                    $data = [
                        'first_name' => trim($_POST['firstName']),
                        'last_name' => trim($_POST['lastName']),
                        'email' => trim($_POST['email']),
                        'phone' => trim($_POST['phone']),
                        'birthday' => $_POST['birthday'] ?: null,
                        'status' => $_POST['clientStatus'],
                        'preferred_services' => $_POST['preferredServices'],
                        'referred_by' => trim($_POST['referredBy']),
                        'notes' => trim($_POST['notes']),
                        'total_visits' => 0,
                        'last_visit' => null
                    ];
                    
                    if (addClient($pdo, $data)) {
                        $message = 'Client added successfully!';
                        $messageType = 'success';
                    } else {
                        $message = 'Failed to add client.';
                        $messageType = 'error';
                    }
                } catch (Exception $e) {
                    $message = 'Error: ' . $e->getMessage();
                    $messageType = 'error';
                }
                break;
                
            case 'update_client':
                try {
                    $id = (int)$_POST['client_id'];
                    $data = [
                        'first_name' => trim($_POST['firstName']),
                        'last_name' => trim($_POST['lastName']),
                        'email' => trim($_POST['email']),
                        'phone' => trim($_POST['phone']),
                        'birthday' => $_POST['birthday'] ?: null,
                        'status' => $_POST['clientStatus'],
                        'preferred_services' => $_POST['preferredServices'],
                        'referred_by' => trim($_POST['referredBy']),
                        'notes' => trim($_POST['notes']),
                        'total_visits' => (int)$_POST['totalVisits'],
                        'last_visit' => $_POST['lastVisit'] ?: null
                    ];
                    
                    if (updateClient($pdo, $id, $data)) {
                        $message = 'Client updated successfully!';
                        $messageType = 'success';
                    } else {
                        $message = 'Failed to update client.';
                        $messageType = 'error';
                    }
                } catch (Exception $e) {
                    $message = 'Error: ' . $e->getMessage();
                    $messageType = 'error';
                }
                break;
                
            case 'delete_client':
                try {
                    $id = (int)$_POST['client_id'];
                    if (deleteClient($pdo, $id)) {
                        $message = 'Client deleted successfully!';
                        $messageType = 'success';
                    } else {
                        $message = 'Failed to delete client.';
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

// Get URL parameters for filtering and sorting
$search = $_GET['search'] ?? '';
$status = $_GET['status'] ?? 'all';
$sort = $_GET['sort'] ?? 'recent';

// Get all clients based on filters
$clients = getAllClients($pdo, $search, $status, $sort);

// Get counts for stats
$counts = getTotalCounts($pdo);
$recentActivities = getRecentActivities($pdo);
$topClients = getTopClients($pdo, 3);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Client Dashboard - AuraBliss Salon</title>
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
    <nav class="header-nav">
        <div class="nav-container">
    <div class="logo-container ms-auto">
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
                <p style="color: var(--text-muted); margin-bottom: 0.5rem;">Client Management</p>
                <h1>Client Dashboard</h1>
            </div>
            <button class="btn btn-gold" id="addClientBtn">
                <i class="fa-solid fa-user-plus" style="margin-right: 8px;"></i> Add New Client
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
                <i class="fa-solid fa-calendar-check" style="font-size: 1.5rem; color: #ddd; margin-bottom: 1rem;"></i>
                <h3><?php echo $counts['active_clients']; ?></h3>
                <p>Appointments Today</p>
            </div>
            <div class="stat-card">
                <i class="fa-solid fa-crown" style="font-size: 1.5rem; color: #ddd; margin-bottom: 1rem;"></i>
                <h3><?php echo $counts['vip_clients']; ?></h3>
                <p>VIP Clients</p>
            </div>
        </div>

        <!-- Dashboard Main Grid -->
        <div class="dashboard-grid">

            <!-- Main Content (Table) -->
            <div class="main-content">
                <!-- Search & Filters -->
                <div class="search-filter-bar">
                    <form method="GET" style="display: flex; gap: 1rem; width: 100%;">
                        <input type="text" class="search-input" name="search" placeholder="Search clients..." 
                               value="<?php echo htmlspecialchars($search); ?>">
                        <select class="filter-select" name="status">
                            <option value="all" <?php echo $status === 'all' ? 'selected' : ''; ?>>All Status</option>
                            <option value="active" <?php echo $status === 'active' ? 'selected' : ''; ?>>Active</option>
                            <option value="inactive" <?php echo $status === 'inactive' ? 'selected' : ''; ?>>Inactive</option>
                            <option value="vip" <?php echo $status === 'vip' ? 'selected' : ''; ?>>VIP</option>
                        </select>
                        <select class="filter-select" name="sort">
                            <option value="recent" <?php echo $sort === 'recent' ? 'selected' : ''; ?>>Recent Visit</option>
                            <option value="name" <?php echo $sort === 'name' ? 'selected' : ''; ?>>Name A-Z</option>
                            <option value="visits" <?php echo $sort === 'visits' ? 'selected' : ''; ?>>Most Visits</option>
                        </select>
                        <button type="submit" class="btn-gold" style="padding: 0.8rem 1.5rem;">Filter</button>
                        <a href="clients.php" class="btn-secondary" style="padding: 0.8rem 1.5rem; text-align: center; line-height: 1.5;">Reset</a>
                    </form>
                </div>

                <section class="inventory-section">
                    <div class="section-title">Client List</div>

                    <table>
                        <thead>
                            <tr>
                                <th>Client Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Last Visit</th>
                                <th>Total Visits</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($clients as $client): ?>
                            <tr>
                                <td style="font-weight: 500; color: var(--text-main);">
                                    <?php echo htmlspecialchars($client['first_name'] . ' ' . $client['last_name']); ?>
                                </td>
                                <td><?php echo htmlspecialchars($client['email']); ?></td>
                                <td><?php echo htmlspecialchars($client['phone']); ?></td>
                                <td>
                                    <?php echo $client['last_visit'] ? date('M j, Y', strtotime($client['last_visit'])) : 'N/A'; ?>
                                </td>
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
                                <td>
                                    <div class="dropdown">
                                        <i class="fa-solid fa-ellipsis-vertical" 
                                           style="cursor: pointer; color: var(--text-muted);" 
                                           onclick="toggleDropdown(<?php echo $client['id']; ?>)"></i>
                                        <div class="dropdown-content" id="dropdown-<?php echo $client['id']; ?>">
                                            <a href="#" onclick="editClient(<?php echo $client['id']; ?>)">Edit</a>
                                            <a href="#" onclick="confirmDelete(<?php echo $client['id']; ?>)">Delete</a>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            
                            <?php if (empty($clients)): ?>
                            <tr>
                                <td colspan="7" style="text-align: center;">No clients found</td>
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

    <!-- Add Client Modal -->
    <div class="modal-overlay" id="addClientModal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Add New Client</h2>
                <button class="close-modal" id="closeModal">&times;</button>
            </div>

            <form id="addClientForm" method="POST">
                <input type="hidden" name="action" value="add_client">
                <div class="form-row">
                    <div class="form-group">
                        <label for="firstName">First Name *</label>
                        <input type="text" id="firstName" name="firstName" placeholder="e.g. Sarah" required>
                    </div>
                    <div class="form-group">
                        <label for="lastName">Last Name *</label>
                        <input type="text" id="lastName" name="lastName" placeholder="e.g. Johnson" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="email">Email Address *</label>
                        <input type="email" id="email" name="email" placeholder="client@email.com" required>
                    </div>
                    <div class="form-group">
                        <label for="phone">Phone Number *</label>
                        <input type="tel" id="phone" name="phone" placeholder="+1 555-0123" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="birthday">Birthday</label>
                        <input type="date" id="birthday" name="birthday">
                    </div>
                    <div class="form-group">
                        <label for="clientStatus">Client Status</label>
                        <select id="clientStatus" name="clientStatus">
                            <option value="active">Active</option>
                            <option value="vip">VIP</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="preferredServices">Preferred Services</label>
                        <select id="preferredServices" name="preferredServices">
                            <option value="">Select Service</option>
                            <option value="haircut">Haircut & Styling</option>
                            <option value="coloring">Hair Coloring</option>
                            <option value="facial">Facial Treatment</option>
                            <option value="manicure">Manicure/Pedicure</option>
                            <option value="massage">Massage</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="referredBy">Referred By</label>
                        <input type="text" id="referredBy" name="referredBy" placeholder="Client name or source">
                    </div>
                </div>

                <div class="form-group">
                    <label for="notes">Notes (Optional)</label>
                    <textarea id="notes" name="notes" rows="3" placeholder="Allergies, preferences, special requests..."></textarea>
                </div>

                <div class="form-footer">
                    <button type="button" class="btn-secondary" id="cancelBtn">Cancel</button>
                    <button type="submit" class="btn-gold">Save Client</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Edit Client Modal -->
    <div class="modal-overlay" id="editClientModal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Edit Client</h2>
                <button class="close-modal" id="closeEditModal">&times;</button>
            </div>

            <form id="editClientForm" method="POST">
                <input type="hidden" name="action" value="update_client">
                <input type="hidden" name="client_id" id="editClientId">
                <div class="form-row">
                    <div class="form-group">
                        <label for="editFirstName">First Name *</label>
                        <input type="text" id="editFirstName" name="firstName" placeholder="e.g. Sarah" required>
                    </div>
                    <div class="form-group">
                        <label for="editLastName">Last Name *</label>
                        <input type="text" id="editLastName" name="lastName" placeholder="e.g. Johnson" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="editEmail">Email Address *</label>
                        <input type="email" id="editEmail" name="email" placeholder="client@email.com" required>
                    </div>
                    <div class="form-group">
                        <label for="editPhone">Phone Number *</label>
                        <input type="tel" id="editPhone" name="phone" placeholder="+1 555-0123" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="editBirthday">Birthday</label>
                        <input type="date" id="editBirthday" name="birthday">
                    </div>
                    <div class="form-group">
                        <label for="editClientStatus">Client Status</label>
                        <select id="editClientStatus" name="clientStatus">
                            <option value="active">Active</option>
                            <option value="vip">VIP</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="editPreferredServices">Preferred Services</label>
                        <select id="editPreferredServices" name="preferredServices">
                            <option value="">Select Service</option>
                            <option value="haircut">Haircut & Styling</option>
                            <option value="coloring">Hair Coloring</option>
                            <option value="facial">Facial Treatment</option>
                            <option value="manicure">Manicure/Pedicure</option>
                            <option value="massage">Massage</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="editReferredBy">Referred By</label>
                        <input type="text" id="editReferredBy" name="referredBy" placeholder="Client name or source">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="editTotalVisits">Total Visits</label>
                        <input type="number" id="editTotalVisits" name="totalVisits" min="0" value="0">
                    </div>
                    <div class="form-group">
                        <label for="editLastVisit">Last Visit</label>
                        <input type="date" id="editLastVisit" name="lastVisit">
                    </div>
                </div>

                <div class="form-group">
                    <label for="editNotes">Notes (Optional)</label>
                    <textarea id="editNotes" name="notes" rows="3" placeholder="Allergies, preferences, special requests..."></textarea>
                </div>

                <div class="form-footer">
                    <button type="button" class="btn-secondary" id="cancelEditBtn">Cancel</button>
                    <button type="submit" class="btn-gold">Update Client</button>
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
            <p>Are you sure you want to delete this client? This action cannot be undone.</p>
            <form id="deleteForm" method="POST" style="margin-top: 1.5rem;">
                <input type="hidden" name="action" value="delete_client">
                <input type="hidden" name="client_id" id="deleteClientId">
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
                <p>AuraBliss Salon offers premium beauty services in a luxurious and relaxing environment. Our experienced professionals are dedicated to enhancing your natural beauty and providing an exceptional experience.</p>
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
                    <li><a href="home.php"><i class="fas fa-chevron-right"></i> Home</a></li>
                    <li><a href="appointments.php"><i class="fas fa-chevron-right"></i> Appointments</a></li>
                    <li><a href="feedback.php"><i class="fas fa-chevron-right"></i> Feedback</a></li>
                    <li><a href="contact.php"><i class="fas fa-chevron-right"></i> Contact</a></li>
                    <li><a href="notification.php"><i class="fas fa-chevron-right"></i> Notification</a></li>
                    <li><a href="calander.php"><i class="fas fa-chevron-right"></i> Calendar</a></li>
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
            <p>&copy; 2023 AuraBliss Salon. All Rights Reserved. | Designed with <i class="fas fa-heart" style="color: #d4af84;"></i> for beauty enthusiasts</p>
        </div>
    </footer>



    <script>
        // Modal Logic for Add Client
        const addModal = document.getElementById('addClientModal');
        const openBtn = document.getElementById('addClientBtn');
        const closeBtn = document.getElementById('closeModal');
        const cancelBtn = document.getElementById('cancelBtn');
        const addForm = document.getElementById('addClientForm');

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

        // Modal Logic for Edit Client
        const editModal = document.getElementById('editClientModal');
        const closeEditBtn = document.getElementById('closeEditModal');
        const cancelEditBtn = document.getElementById('cancelEditBtn');
        const editForm = document.getElementById('editClientForm');

        function closeEditModal() {
            editModal.style.display = 'none';
            document.body.style.overflow = 'auto';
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

        // Function to edit a client
        function editClient(clientId) {
            // In a real application, you would fetch client data via AJAX
            // For now, we'll just show an alert
            alert('Edit functionality would load client data for ID: ' + clientId);
            
            // In a real implementation, you would populate the form with client data
            // document.getElementById('editClientId').value = clientId;
            // ... populate other fields
            
            editModal.style.display = 'flex';
            document.body.style.overflow = 'hidden';
        }

        // Function to confirm deletion
        function confirmDelete(clientId) {
            document.getElementById('deleteClientId').value = clientId;
            deleteModal.style.display = 'flex';
            document.body.style.overflow = 'hidden';
        }

        // Function to toggle dropdown menu
        function toggleDropdown(clientId) {
            const dropdown = document.getElementById('dropdown-' + clientId);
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

        // Helper function to calculate time elapsed
        // Note: Time calculation is handled server-side in PHP
    </script>

    <style>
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