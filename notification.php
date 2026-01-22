<?php
include 'db.php';

// Get settings
$sql = "SELECT * FROM notification_settings";
$settings_result = $conn->query($sql);
$settings = [];
while ($row = $settings_result->fetch_assoc()) {
    $settings[$row['setting_name']] = $row['setting_value'];
}

// 1. Check for upcoming appointments
$reminder_hours = intval($settings['appointment_reminder_hours']);
$reminder_time = date('Y-m-d H:i:s', strtotime("+$reminder_hours hours"));

$sql = "SELECT * FROM appointmentss 
        WHERE appointment_time <= ? 
        AND reminder_sent = 0 
        AND is_confirmed = 1";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $reminder_time);
$stmt->execute();
$result = $stmt->get_result();

while ($appointment = $result->fetch_assoc()) {
    // Create notification
    $message = "Reminder: " . $appointment['client_name'] . " has an appointment for " . 
               $appointment['service_type'] . " at " . 
               date('h:i A', strtotime($appointment['appointment_time']));
    
    $sql = "INSERT INTO notifications (type, title, message) 
            VALUES ('appointment', 'Appointment Reminder', ?)";
    $stmt2 = $conn->prepare($sql);
    $stmt2->bind_param("s", $message);
    $stmt2->execute();
    
    // Mark as reminder sent
    $sql = "UPDATE appointmentss SET reminder_sent = 1 WHERE id = ?";
    $stmt3 = $conn->prepare($sql);
    $stmt3->bind_param("i", $appointment['id']);
    $stmt3->execute();
}

// 2. Check low inventory
$threshold = intval($settings['inventory_threshold']);
$sql = "SELECT * FROM inventory_items 
        WHERE (current_stock * 100 / min_stock) < ? 
        AND DATE(last_ordered) < DATE_SUB(CURDATE(), INTERVAL 7 DAY)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $threshold);
$stmt->execute();
$result = $stmt->get_result();

while ($item = $result->fetch_assoc()) {
    $percentage = round(($item['current_stock'] / $item['min_stock']) * 100);
    $message = $item['item_name'] . " stock is at " . $percentage . "% (only " . 
               $item['current_stock'] . " " . $item['unit'] . " left)";
    
    $sql = "INSERT INTO notifications (type, title, message) 
            VALUES ('inventory', 'Low Stock Alert', ?)";
    $stmt2 = $conn->prepare($sql);
    $stmt2->bind_param("s", $message);
    $stmt2->execute();
    
    // Update last ordered date
    $sql = "UPDATE inventory_items SET last_ordered = CURDATE() WHERE id = ?";
    $stmt3 = $conn->prepare($sql);
    $stmt3->bind_param("i", $item['id']);
    $stmt3->execute();
}

$conn->close();
// echo "Cron job executed successfully at " . date('Y-m-d H:i:s');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AuraBliss Salon - Notifications & Reminders</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@400;700&family=Playfair+Display:wght@400;700&family=Montserrat:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            background-color: #E6D3B3;
            color: #d4af84;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            font-family:'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            
        }
       :root {
            --salon-pink: #d4af84;
            --salon-purple: #E6D3B3;
            --salon-teal: #d4af84;
            --salon-gold: #E6D3B3;
            --salon-green:#d4af84;
            --light-bg: #fff9fb;
            --border-color: #f0e6ea;
        }
        .salon-gradient {
            background: linear-gradient(135deg, var(--salon-pink) 0%, var(--salon-purple) 100%);
        }
        
        .notification-card {
            border-radius: 12px;
            border-left: 6px solid;
            transition: all 0.3s ease;
            margin-bottom: 15px;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.05);
        }
        
        .notification-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
        }
        
        .appointment-notification {
            border-left-color: var(--salon-pink);
        }
        
        .inventory-notification {
            border-left-color: var(--salon-gold);
        }
        
        .payment-notification {
            border-left-color: var(--salon-green);
        }
        
        .staff-notification {
            border-left-color: var(--salon-purple);
        }
        
        .promotion-notification {
            border-left-color: var(--salon-teal);
        }
        
        .notification-icon {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
        }
        
        .appointment-icon {
            background-color: rgba(255, 107, 139, 0.15);
            color: var(--salon-pink);
        }
        
        .inventory-icon {
            background-color: rgba(255, 158, 0, 0.15);
            color: var(--salon-gold);
        }
        
        .payment-icon {
            background-color: rgba(6, 214, 160, 0.15);
            color: var(--salon-green);
        }
        
        .staff-icon {
            background-color: rgba(157, 78, 221, 0.15);
            color: var(--salon-purple);
        }
        
        .promotion-icon {
            background-color: rgba(76, 201, 240, 0.15);
            color: var(--salon-teal);
        }
        
        .notification-badge {
            position: absolute;
            top: -5px;
            right: -5px;
        }
        
        .notification-time {
            font-size: 0.85rem;
            color: #8a7f85;
        }
        
        .filter-btn.active {
            background-color: var(--salon-pink);
            color: white;
            border-color: var(--salon-pink);
        }
        
        .progress-bar {
            height: 8px;
            border-radius: 4px;
        }
        
        .notification-count {
            font-size: 1.5rem;
            font-weight: bold;
        }
        
        .notification-preview {
            max-height: 400px;
            overflow-y: auto;
        }
        
        .empty-state {
            text-align: center;
            padding: 40px 20px;
            color: #8a7f85;
        }
        
        .empty-state i {
            font-size: 3rem;
            margin-bottom: 15px;
            opacity: 0.5;
        }
        
        .settings-panel {
            background-color: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.05);
        }
        
        .toggle-switch {
            position: relative;
            display: inline-block;
            width: 60px;
            height: 30px;
        }
        
        .toggle-switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }
        
        .toggle-slider {
            position: absolute;
            cursor: pointer;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: #e0d6dc;
            transition: .4s;
            border-radius: 34px;
        }
        
        .toggle-slider:before {
            position: absolute;
            content: "";
            height: 22px;
            width: 22px;
            left: 4px;
            bottom: 4px;
            background-color: white;
            transition: .4s;
            border-radius: 50%;
        }
        
        input:checked + .toggle-slider {
            background-color: var(--salon-pink);
        }
        
        input:checked + .toggle-slider:before {
            transform: translateX(30px);
        }
        
        .reminder-time {
            font-weight: 500;
            color: var(--salon-purple);
        }
        
        .staff-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
        }
        
        .appointment-badge {
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 0.75rem;
        }
        
        .hair-service { background-color: #ffefef; color: #ff6b8b; }
        .nails-service { background-color: #fff4e6; color: #ff9e00; }
        .skin-service { background-color: #e6f7ff; color: #4cc9f0; }
        .spa-service { background-color: #f0e6ff; color: #9d4edd; }
        
        .salon-header {
            background-color: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 3px 15px rgba(0, 0, 0, 0.05);
            margin-bottom: 25px;
        }
        
        .salon-logo {
            font-weight: 800;
            color: var(--salon-purple);
        }
        
        .inventory-progress {
            height: 10px;
            border-radius: 5px;
        }
        
        .client-reminder-btn {
            background: linear-gradient(135deg, var(--salon-pink) 0%, var(--salon-purple) 100%);
            color: white;
            border: none;
        }
        
        .quick-actions {
            background-color: white;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 20px;
        }
        
        .quick-action-btn {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 15px 10px;
            border-radius: 10px;
            border: 1px solid var(--border-color);
            transition: all 0.3s ease;
            background-color: white;
        }
        
        .quick-action-btn:hover {
            background-color: rgba(255, 107, 139, 0.05);
            border-color: var(--salon-pink);
            transform: translateY(-3px);
        }
        
        .quick-action-btn i {
            font-size: 1.5rem;
            margin-bottom: 8px;
        }
        
        .client-avatar {
            width: 35px;
            height: 35px;
            border-radius: 50%;
            background-color: #f0e6ff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            color: var(--salon-purple);
        }
    </style>
</head>
<body>
    <div class="container-fluid py-4">
        <!-- Header -->
        <div class="salon-header">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h1 class="salon-logo display-6 fw-bold">
                        <i class="bi bi-scissors me-2"></i>AuraBliss Salon
                    </h1>
                    <p class="text-muted mb-0">Notifications & Reminders System</p>
                </div>
                <div class="col-md-6 d-flex align-items-center justify-content-end">
                    <div class="me-3">
                         <a href="adminpanel.php" class="btn btn-primary">
    ← Back to Dashboard
</a>
                        <span class="badge bg-danger rounded-pill notification-badge" id="unread-count">15</span>
                        <button class="btn btn-outline-pink position-relative" id="mark-all-read">
                            <i class="bi bi-check-all me-1"></i> Mark all as read
                        </button>
                    </div>
                    <button class="btn salon-gradient text-white" data-bs-toggle="modal" data-bs-target="#settingsModal">
                        <i class="bi bi-gear me-1"></i> Settings
                    </button>
                </div>
            </div>
        </div>
        
        <div class="row">
            <!-- Left Column - Notifications & Quick Actions -->
            <div class="col-lg-8">
                <!-- Quick Actions -->
                <div class="quick-actions mb-4">
                    <h5 class="mb-3"><i class="bi bi-lightning me-2"></i>Quick Actions</h5>
                    <div class="row g-3">
                        <div class="col-6 col-md-3">
                            <button class="btn quick-action-btn w-100" id="send-today-reminders">
                                <i class="bi bi-calendar-check text-pink"></i>
                                <span class="small">Today's Reminders</span>
                            </button>
                        </div>
                        <div class="col-6 col-md-3">
                            <button class="btn quick-action-btn w-100" id="check-inventory">
                                <i class="bi bi-box-seam text-gold"></i>
                                <span class="small">Check Inventory</span>
                            </button>
                        </div>
                        <div class="col-6 col-md-3">
                            <button class="btn quick-action-btn w-100" id="send-promotions">
                                <i class="bi bi-megaphone text-teal"></i>
                                <span class="small">Send Promotions</span>
                            </button>
                        </div>
                        <div class="col-6 col-md-3">
                            <button class="btn quick-action-btn w-100" id="staff-broadcast">
                                <i class="bi bi-people text-purple"></i>
                                <span class="small">Staff Broadcast</span>
                            </button>
                        </div>
                    </div>
                </div>
                
                <!-- Notifications Card -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h5 class="card-title mb-0">Recent Notifications</h5>
                            <div class="btn-group" role="group">
                                <button type="button" class="btn btn-outline-secondary filter-btn active" data-filter="all">
                                    All <span class="badge bg-secondary ms-1" id="count-all">24</span>
                                </button>
                                <button type="button" class="btn btn-outline-secondary filter-btn" data-filter="appointment">
                                    <i class="bi bi-calendar me-1"></i> <span class="badge bg-pink ms-1" id="count-appointment">10</span>
                                </button>
                                <button type="button" class="btn btn-outline-secondary filter-btn" data-filter="inventory">
                                    <i class="bi bi-droplet me-1"></i> <span class="badge bg-gold ms-1" id="count-inventory">7</span>
                                </button>
                                <button type="button" class="btn btn-outline-secondary filter-btn" data-filter="payment">
                                    <i class="bi bi-credit-card me-1"></i> <span class="badge bg-green ms-1" id="count-payment">4</span>
                                </button>
                            </div>
                        </div>
                        
                        <div class="notification-preview" id="notifications-container">
                            <!-- Notifications will be loaded here by JavaScript -->
                        </div>
                    </div>
                </div>
                
                <!-- Statistics -->
                <div class="row">
                    <div class="col-md-3 mb-4">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <h6 class="card-subtitle text-muted">Today's Appointments</h6>
                                        <h3 class="notification-count text-pink mt-2">14</h3>
                                        <p class="small text-muted mb-0">3 pending confirmation</p>
                                    </div>
                                    <div class="notification-icon appointment-icon">
                                        <i class="bi bi-scissors"></i>
                                    </div>
                                </div>
                                <div class="progress mt-3">
                                    <div class="progress-bar bg-pink" role="progressbar" style="width: 85%;" aria-valuenow="85" aria-valuemin="0" aria-valuemax="100"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-3 mb-4">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <h6 class="card-subtitle text-muted">Low Inventory</h6>
                                        <h3 class="notification-count text-gold mt-2">10%</h3>
                                        <p class="small text-muted mb-0">2 critical items</p>
                                    </div>
                                    <div class="notification-icon inventory-icon">
                                        <i class="bi bi-droplet"></i>
                                    </div>
                                </div>
                                <div class="progress mt-3">
                                    <div class="progress-bar bg-gold" role="progressbar" style="width: 40%;" aria-valuenow="40" aria-valuemin="0" aria-valuemax="100"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-3 mb-4">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <h6 class="card-subtitle text-muted">Pending Payments</h6>
                                        <h3 class="notification-count text-green mt-2">15,000</h3>
                                        <p class="small text-muted mb-0">From 8 clients</p>
                                    </div>
                                    <div class="notification-icon payment-icon">
                                        <i class="bi bi-currency-dollar"></i>
                                    </div>
                                </div>
                                <div class="progress mt-3">
                                    <div class="progress-bar bg-green" role="progressbar" style="width: 65%;" aria-valuenow="65" aria-valuemin="0" aria-valuemax="100"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-3 mb-4">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <h6 class="card-subtitle text-muted">Staff Online</h6>
                                        <h3 class="notification-count text-purple mt-2">6/8</h3>
                                        <p class="small text-muted mb-0">2 on break</p>
                                    </div>
                                    <div class="notification-icon staff-icon">
                                        <i class="bi bi-person-check"></i>
                                    </div>
                                </div>
                                <div class="progress mt-3">
                                    <div class="progress-bar bg-purple" role="progressbar" style="width: 75%;" aria-valuenow="75" aria-valuemin="0" aria-valuemax="100"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header salon-gradient text-white">
                        <h5 class="mb-0"><i class="bi bi-clock me-2"></i>Today's Appointments</h5>
                    </div>
                    <div class="card-body">
                        <div class="list-group list-group-flush" id="upcoming-appointments">
                            
                        </div>
                        <div class="text-center mt-3">
                            <button class="btn client-reminder-btn btn-sm" id="send-reminders">
                                <i class="bi bi-send me-1"></i> Send Reminders to All
                            </button>
                        </div>
                    </div>
                </div>
                
                <!-- Low Inventory Alert -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-warning text-dark">
                        <h5 class="mb-0"><i class="bi bi-exclamation-triangle me-2"></i>Low Inventory</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <div class="d-flex justify-content-between mb-1">
                                <span class="small">Shampoo (Premium)</span>
                                <span class="small text-danger">12% left</span>
                            </div>
                            <div class="progress inventory-progress">
                                <div class="progress-bar bg-danger" style="width: 12%;"></div>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <div class="d-flex justify-content-between mb-1">
                                <span class="small">Hair Color (Brunette)</span>
                                <span class="small text-warning">18% left</span>
                            </div>
                            <div class="progress inventory-progress">
                                <div class="progress-bar bg-warning" style="width: 18%;"></div>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <div class="d-flex justify-content-between mb-1">
                                <span class="small">Nail Polish (All Desing)</span>
                                <span class="small text-warning">90% left</span>
                            </div>
                            <div class="progress inventory-progress">
                                <div class="progress-bar bg-warning" style="width: 22%;"></div>
                            </div>
                        </div>
                        
                        <div class="text-center">
                            <button class="btn btn-outline-warning btn-sm" id="order-supplies">
                                <i class="bi bi-cart-plus me-1"></i> Order Supplies
                            </button>
                        </div>
                    </div>
                </div>
                
                <!-- Notification Settings -->
                <div class="settings-panel">
                    <h5 class="mb-3"><i class="bi bi-sliders me-2"></i>Notification Settings</h5>
                    
                    <div class="mb-3">
                        <label class="form-label d-flex justify-content-between">
                            <span>Appointment Reminders</span>
                            <span class="reminder-time">24h before</span>
                        </label>
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="appointment-toggle" checked>
                            <label class="form-check-label" for="appointment-toggle">Send SMS & email reminders</label>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label d-flex justify-content-between">
                            <span>Inventory Alerts</span>
                            <span class="reminder-time">When < 15%</span>
                        </label>
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="inventory-toggle" checked>
                            <label class="form-check-label" for="inventory-toggle">Alert for low salon products</label>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label d-flex justify-content-between">
                            <span>Payment Reminders</span>
                            <span class="reminder-time">3 days overdue</span>
                        </label>
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="payment-toggle" checked>
                            <label class="form-check-label" for="payment-toggle">Notify about pending payments</label>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label d-flex justify-content-between">
                            <span>Promotional Messages</span>
                            <span class="reminder-time">Monthly</span>
                        </label>
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="promotion-toggle">
                            <label class="form-check-label" for="promotion-toggle">Send special offers to clients</label>
                        </div>
                    </div>
                    
                    <div class="text-center">
                        <button class="btn btn-outline-pink" data-bs-toggle="modal" data-bs-target="#settingsModal">
                            <i class="bi bi-pencil me-1"></i> Customize Settings
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Settings Modal -->
    <div class="modal fade" id="settingsModal" tabindex="-1" aria-labelledby="settingsModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header salon-gradient text-white">
                    <h5 class="modal-title" id="settingsModalLabel"><i class="bi bi-gear me-2"></i>Salon Notification Settings</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6 class="mb-3"><i class="bi bi-calendar-check me-2 text-pink"></i>Appointment Reminders</h6>
                            <div class="mb-3">
                                <label class="form-label">Send reminders before appointment</label>
                                <select class="form-select" id="appointment-time">
                                    <option value="2">2 hours before</option>
                                    <option value="24" selected>24 hours before</option>
                                    <option value="48">48 hours before</option>
                                    <option value="168">1 week before</option>
                                </select>
                            </div>
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" id="reminder-sms" checked>
                                <label class="form-check-label" for="reminder-sms">Send SMS reminders</label>
                            </div>
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" id="reminder-email" checked>
                                <label class="form-check-label" for="reminder-email">Send email reminders</label>
                            </div>
                            <div class="form-check mb-3">
                                <input class="form-check-input" type="checkbox" id="reminder-whatsapp">
                                <label class="form-check-label" for="reminder-whatsapp">Send WhatsApp reminders</label>
                            </div>
                            
                            <h6 class="mb-3 mt-4"><i class="bi bi-currency-dollar me-2 text-green"></i>Payment Notifications</h6>
                            <div class="mb-3">
                                <label class="form-label">Send payment reminder after due date</label>
                                <select class="form-select" id="payment-reminder-time">
                                    <option value="1">1 day after</option>
                                    <option value="3" selected>3 days after</option>
                                    <option value="7">7 days after</option>
                                    <option value="14">14 days after</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <h6 class="mb-3"><i class="bi bi-droplet me-2 text-gold"></i>Inventory Alerts</h6>
                            <div class="mb-3">
                                <label class="form-label">Alert when inventory falls below</label>
                                <div class="input-group">
                                    <input type="number" class="form-control" id="inventory-threshold" value="15" min="1" max="100">
                                    <span class="input-group-text">%</span>
                                </div>
                            </div>
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" id="inventory-critical" checked>
                                <label class="form-check-label" for="inventory-critical">Critical alerts for essential items</label>
                            </div>
                            <div class="form-check mb-3">
                                <input class="form-check-input" type="checkbox" id="inventory-autoorder">
                                <label class="form-check-label" for="inventory-autoorder">Auto-generate order lists</label>
                            </div>
                            
                            <h6 class="mb-3 mt-4"><i class="bi bi-megaphone me-2 text-teal"></i>Promotional Messages</h6>
                            <div class="mb-3">
                                <label class="form-label">Send promotional messages</label>
                                <select class="form-select" id="promotion-frequency">
                                    <option value="weekly">Weekly</option>
                                    <option value="biweekly" selected>Every 2 weeks</option>
                                    <option value="monthly">Monthly</option>
                                    <option value="quarterly">Quarterly</option>
                                </select>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="promotion-birthday">
                                <label class="form-check-label" for="promotion-birthday">Send birthday specials</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn salon-gradient text-white" id="save-settings">Save Settings</button>
                </div>
            </div>
        </div>
    </div>
    
    
    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Sample data for salon notifications
        const salonNotifications = [
            {
                id: 1,
                type: 'appointment',
                title: 'Appointment Reminder',
                message: 'Zara Ali has a hair coloring appointment at 2:30 PM today',
                time: '15 minutes ago',
                unread: true,
                icon: 'bi-scissors',
                staff: 'Maha Khan (Senior Stylist)'
            },
            {
                id: 2,
                type: 'inventory',
                title: 'Low Stock Alert',
                message: 'Premium shampoo stock is at 12% (only 8 bottles left)',
                time: '1 hour ago',
                unread: true,
                icon: 'bi-droplet',
                priority: 'Critical'
            },
            {
                id: 3,
                type: 'payment',
                title: 'Payment Overdue',
                message: 'Alishba Khan has an overdue payment of 1000 for last week\'s services',
                time: '3 hours ago',
                unread: true,
                icon: 'bi-credit-card',
                amount: '1000'
            },
            {
                id: 4,
                type: 'appointment',
                title: 'Appointment Confirmation Needed',
                message: 'Ayesha Baloch hasn\'t confirmed his haircut appointment for tomorrow',
                time: '5 hours ago',
                unread: false,
                icon: 'bi-calendar-check'
            },
            {
                id: 5,
                type: 'inventory',
                title: 'Restock Needed',
                message: 'Hair color (all shades) is at 70% (order before Friday)',
                time: '1 day ago',
                unread: false,
                icon: 'bi-palette'
            },
            {
                id: 6,
                type: 'promotion',
                title: 'Promotion Sent',
                message: 'Summer special promotion sent to 142 clients',
                time: '1 day ago',
                unread: false,
                icon: 'bi-megaphone'
            },
            {
                id: 7,
                type: 'staff',
                title: 'Staff Schedule Change',
                message: 'Sara Aslam called in sick for her shift today',
                time: '2 days ago',
                unread: false,
                icon: 'bi-person-x'
            },
            {
                id: 8,
                type: 'appointment',
                title: 'Client Feedback',
                message: 'Avisha rated her spa service 5 stars',
                time: '2 days ago',
                unread: false,
                icon: 'bi-star'
            }
        ];

        // Sample data for salon appointments
        const salonAppointments = [
            {
                id: 1,
                client: 'Zara Ali',
                time: 'Today, 10:30 AM',
                service: 'Hair Coloring',
                stylist: 'Zeenat',
                duration: '2 hours',
                confirmed: true,
                serviceType: 'Hair Styling'
            },
            {
                id: 2,
                client: 'Ayesha Khan',
                time: 'Today, 11:45 AM',
                service: 'Manicure & Pedicure',
                stylist: 'Arifa Rao',
                duration: '1.5 hours',
                confirmed: true,
                serviceType: 'nails'
            },
            {
                id: 3,
                client: 'Sana Ahmed',
                time: 'Today, 2:00 PM',
                service: 'Facial Treatment',
                stylist: 'Ayesha',
                duration: '1 hour',
                confirmed: false,
                serviceType: 'skin'
            },
            {
                id: 4,
                client: 'Ahsna',
                time: 'Today, 3:30 PM',
                service: 'Haircut & Styling',
                stylist: 'Maha Khan (Senior Stylist)',
                duration: '45 mins',
                confirmed: true,
                serviceType: 'Hair Styling'
            },
            {
                id: 5,
                client: 'Saina',
                time: 'Today, 5:00 PM',
                service: 'Full Body Massage',
                stylist: 'Ayesha Khan',
                duration: '1.5 hours',
                confirmed: true,
                serviceType: 'spa'
            }
        ];

        // Initialize the page
        $(document).ready(function() {
            renderNotifications();
            renderAppointments();
            updateNotificationCounts();
            
            // Filter notifications by type
            $('.filter-btn').click(function() {
                const filter = $(this).data('filter');
                
                // Update active button
                $('.filter-btn').removeClass('active');
                $(this).addClass('active');
                
                // Filter notifications
                if (filter === 'all') {
                    $('.notification-card').show();
                } else {
                    $('.notification-card').hide();
                    $(`.notification-card.${filter}-notification`).show();
                }
            });
            
            // Mark notification as read
            $(document).on('click', '.notification-card', function() {
                const id = $(this).data('id');
                const notification = salonNotifications.find(n => n.id == id);
                
                if (notification && notification.unread) {
                    notification.unread = false;
                    $(this).find('.unread-badge').remove();
                    updateNotificationCounts();
                }
            });
            
            // Mark all as read
            $('#mark-all-read').click(function() {
                salonNotifications.forEach(notification => {
                    notification.unread = false;
                });
                
                $('.unread-badge').remove();
                updateNotificationCounts();
                showAlert('All notifications marked as read', 'success');
            });
            
            // Send reminders now
            $('#send-reminders').click(function() {
                showAlert('Appointment reminders sent to all clients for today', 'success');
            });
            
            // Quick action buttons
            $('#send-today-reminders').click(function() {
                showAlert('Today\'s appointment reminders queued for sending', 'info');
            });
            
            $('#check-inventory').click(function() {
                showAlert('Inventory check completed. 7 items need restocking.', 'info');
            });
            
            $('#send-promotions').click(function() {
                showAlert('Promotional messages sent to 150 clients', 'success');
            });
            
            $('#staff-broadcast').click(function() {
                showAlert('Message sent to all staff members', 'success');
            });
            
            $('#order-supplies').click(function() {
                showAlert('Order list generated and sent to suppliers', 'success');
            });
            
            // Save settings
            $('#save-settings').click(function() {
                // In a real app, this would save to a backend
                const appointmentTime = $('#appointment-time').val();
                const inventoryThreshold = $('#inventory-threshold').val();
                const paymentReminderTime = $('#payment-reminder-time').val();
                const promotionFrequency = $('#promotion-frequency').val();
                
                // Update UI
                $('.reminder-time').eq(0).text(getTimeText(appointmentTime) + ' before');
                $('.reminder-time').eq(1).text('When < ' + inventoryThreshold + '%');
                $('.reminder-time').eq(2).text(paymentReminderTime + ' days overdue');
                $('.reminder-time').eq(3).text(promotionFrequency.charAt(0).toUpperCase() + promotionFrequency.slice(1));
                
                // Close modal
                $('#settingsModal').modal('hide');
                
                showAlert('Salon notification settings have been updated', 'success');
            });
            
            // Toggle switches
            $('.form-check-input').change(function() {
                const id = $(this).attr('id');
                const isChecked = $(this).is(':checked');
                
                if (id.includes('toggle')) {
                    const type = id.replace('-toggle', '');
                    const statusText = isChecked ? 'enabled' : 'disabled';
                    showAlert(`${type.charAt(0).toUpperCase() + type.slice(1)} notifications ${statusText}`, 'info');
                }
            });
        });
        
        // Render notifications
        function renderNotifications() {
            const container = $('#notifications-container');
            container.empty();
            
            if (salonNotifications.length === 0) {
                container.html(`
                    <div class="empty-state">
                        <i class="bi bi-bell-slash"></i>
                        <h5>No notifications</h5>
                        <p>You're all caught up!</p>
                    </div>
                `);
                return;
            }
            
            salonNotifications.forEach(notification => {
                const typeClass = `${notification.type}-notification`;
                const iconClass = `${notification.type}-icon`;
                
                // Additional info badge
                let extraInfo = '';
                if (notification.staff) {
                    extraInfo = `<span class="badge bg-light text-dark border ms-2">${notification.staff}</span>`;
                } else if (notification.priority) {
                    extraInfo = `<span class="badge bg-danger ms-2">${notification.priority}</span>`;
                } else if (notification.amount) {
                    extraInfo = `<span class="badge bg-success ms-2">${notification.amount}</span>`;
                }
                
                const card = $(`
                    <div class="notification-card ${typeClass} p-3 bg-white border" data-id="${notification.id}">
                        <div class="d-flex align-items-center">
                            <div class="notification-icon ${iconClass} me-3 position-relative">
                                <i class="bi ${notification.icon}"></i>
                                ${notification.unread ? '<span class="badge bg-danger rounded-pill unread-badge notification-badge"></span>' : ''}
                            </div>
                            <div class="flex-grow-1">
                                <div class="d-flex justify-content-between align-items-start">
                                    <h6 class="mb-1 fw-bold">${notification.title} ${extraInfo}</h6>
                                    <small class="notification-time">${notification.time}</small>
                                </div>
                                <p class="mb-0 text-muted">${notification.message}</p>
                            </div>
                        </div>
                    </div>
                `);
                
                container.append(card);
            });
        }
        
      
        function renderAppointments() {
            const container = $('#upcoming-appointments');
            container.empty();
            
            salonAppointments.forEach(appointment => {
                const confirmedBadge = appointment.confirmed ? 
                    '<span class="badge bg-success float-end">Confirmed</span>' : 
                    '<span class="badge bg-warning float-end">Pending</span>';
                
                const serviceClass = `${appointment.serviceType}-service`;
                const serviceBadge = `<span class="appointment-badge ${serviceClass}">${appointment.serviceType.toUpperCase()}</span>`;
                
                
                const clientInitials = appointment.client.split(' ').map(n => n[0]).join('');
                
                const item = $(`
                    <div class="list-group-item border-0 px-0 py-3">
                        <div class="d-flex align-items-center">
                            <div class="client-avatar me-3">${clientInitials}</div>
                            <div class="flex-grow-1">
                                <div class="d-flex justify-content-between align-items-center">
                                    <h6 class="mb-1">${appointment.client}</h6>
                                    ${confirmedBadge}
                                </div>
                                <p class="mb-1 small text-muted">
                                    <i class="bi bi-clock me-1"></i>${appointment.time} • ${appointment.duration}
                                </p>
                                <p class="mb-0 small">
                                    <i class="bi bi-person me-1"></i>${appointment.stylist} • ${serviceBadge}
                                </p>
                            </div>
                        </div>
                    </div>
                `);
                
                container.append(item);
            });
        }
        
        
        function updateNotificationCounts() {
            const unreadCount = salonNotifications.filter(n => n.unread).length;
            $('#unread-count').text(unreadCount);
            
            const appointmentCount = salonNotifications.filter(n => n.type === 'appointment').length;
            const inventoryCount = salonNotifications.filter(n => n.type === 'inventory').length;
            const paymentCount = salonNotifications.filter(n => n.type === 'payment').length;
            const staffCount = salonNotifications.filter(n => n.type === 'staff').length;
            const promotionCount = salonNotifications.filter(n => n.type === 'promotion').length;
            const allCount = salonNotifications.length;
            
            $('#count-all').text(allCount);
            $('#count-appointment').text(appointmentCount);
            $('#count-inventory').text(inventoryCount);
            $('#count-payment').text(paymentCount);
            
            
            $('.notification-count').eq(0).text('14'); 
            $('.notification-count').eq(1).text(inventoryCount);
            $('.notification-count').eq(2).text('12,500');
            $('.notification-count').eq(3).text('6/8');
        }
        
        
        function getTimeText(value) {
            switch(value) {
                case '2': return '2 hours';
                case '24': return '24 hours';
                case '48': return '48 hours';
                case '168': return '1 week';
                default: return value + ' hours';
            }
        }
        
        
        function showAlert(message, type) {
            const alertClass = type === 'success' ? 'alert-success' : 'alert-info';
            const icon = type === 'success' ? 'bi-check-circle' : 'bi-info-circle';
            
            const alert = $(`
                <div class="alert ${alertClass} alert-dismissible fade show position-fixed" style="bottom: 20px; right: 20px; z-index: 9999; max-width: 350px;">
                    <i class="bi ${icon} me-2"></i>
                    ${message}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            `);
            
            $('body').append(alert);
            
            
            setTimeout(() => {
                alert.alert('close');
            }, 5000);
        }
    </script>
</body>
</html>