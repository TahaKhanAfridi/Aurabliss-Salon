<?php
include 'dbconnect.php';

/* ───────────────── 1. Staff List ───────────────── */
$query = "
    SELECT *,
           CONCAT(
               LEFT(full_name, 1),
               LEFT(SUBSTRING_INDEX(full_name, ' ', -1), 1)
           ) AS initials_calc
    FROM staff
    ORDER BY full_name ASC
";

$result = mysqli_query($conn, $query);
if (!$result) {
    die("Staff list query failed: " . mysqli_error($conn));
}

$staff_members = mysqli_fetch_all($result, MYSQLI_ASSOC);

/* ──────────────── 2. Insert Demo Data ─────────────── */
if (empty($staff_members)) {

    $demo = [
        ['Maha Khan', 'Senior Stylist', '0300-1234567', 'maha@aurabliss.com', 'Mon-Fri 09:00-18:00', 15.00, 1],
        ['Arifa Rao', 'Color Specialist', '0311-9876543', 'arifa@aurabliss.com', 'Tue-Sat 10:00-19:00', 12.00, 1],
        ['Sara Islam', 'Nail Technician', '0333-4567890', 'sara@aurabliss.com', 'Wed-Sun 11:00-20:00', 10.00, 1],
        ['Zeenat Fatima', 'Spa Therapist', '0345-2345678', 'zeenat@aurabliss.com', 'Mon-Thu 09:00-17:00', 8.00, 0],
        ['Ayesha Khan', 'Keratin Specialist', '0321-8765432', 'ayesha@aurabliss.com', 'Fri-Mon 10:00-18:00', 15.00, 1],
        ['Anaya Asim', 'Wax Specialist', '0300-3456789', 'anaya@aurabliss.com', 'Tue-Sat 08:00-16:00', 5.00, 0],
    ];

    $stmt = mysqli_prepare(
        $conn,
        "INSERT INTO staff
        (full_name, position, phone, email, work_schedule, commission_rate, is_active)
        VALUES (?,?,?,?,?,?,?)"
    );

    if (!$stmt) {
        die("Prepare insert failed: " . mysqli_error($conn));
    }

    foreach ($demo as $row) {
        mysqli_stmt_bind_param(
            $stmt,
            "sssssdi",
            $row[0], $row[1], $row[2], $row[3], $row[4], $row[5], $row[6]
        );
        mysqli_stmt_execute($stmt);
    }

    mysqli_stmt_close($stmt);
    header("Location: staff.php");
    exit;
}

/* ──────────────── 3. Selected Staff ─────────────── */
$selected_id = isset($_GET['id']) ? (int)$_GET['id'] : ($staff_members[0]['id'] ?? 0);
$staff = null;

if ($selected_id > 0) {
    $stmt = mysqli_prepare($conn, "SELECT * FROM staff WHERE id = ?");
    if (!$stmt) {
        die("Prepare failed (staff select): " . mysqli_error($conn));
    }

    mysqli_stmt_bind_param($stmt, "i", $selected_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $staff = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);
}

if (!$staff && !empty($staff_members)) {
    $staff = $staff_members[0];
}

/* ──────────────── 4. Recent Services (FIXED) ─────────────── */
$services = [];

if ($staff) {
    $stmt = mysqli_prepare(
        $conn,
        "SELECT *
         FROM services_log
         WHERE staff_id = ?
         ORDER BY service_date DESC, id DESC
         LIMIT 15"
    );

    if (!$stmt) {
        die("Prepare failed (services): " . mysqli_error($conn));
    }

    mysqli_stmt_bind_param($stmt, "i", $staff['id']);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $services = mysqli_fetch_all($result, MYSQLI_ASSOC);
    mysqli_stmt_close($stmt);
}

/* ──────────────── 5. Commission Stats (FIXED) ─────────────── */
$total_revenue_this_month = 0;
$commission_this_month = 0;

if ($staff) {
    $stmt = mysqli_prepare(
        $conn,
        "SELECT
            COALESCE(SUM(amount),0) AS revenue,
            COALESCE(SUM(commission),0) AS commission
         FROM services_log
         WHERE staff_id = ?
           AND YEAR(service_date) = YEAR(CURDATE())
           AND MONTH(service_date) = MONTH(CURDATE())"
    );

    if (!$stmt) {
        die("Prepare failed (commission): " . mysqli_error($conn));
    }

    mysqli_stmt_bind_param($stmt, "i", $staff['id']);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $stats = mysqli_fetch_assoc($result);

    $total_revenue_this_month = (float)$stats['revenue'];
    $commission_this_month = (float)$stats['commission'];

    mysqli_stmt_close($stmt);
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff Management AuraBliss Salon</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <!-- Animate.css for animations -->
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@400;700&family=Playfair+Display:wght@400;700&family=Montserrat:wght@300;400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        } */
            * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            background-color: #f9f5f0;
            color: #333;
            line-height: 1.6;
        }
        
        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 20px;
        }
        header {
            background-color: #f5f0e8;
            box-shadow: 0 4px 20px rgba(230, 211, 179);
            position: sticky;
            top: 0;
            z-index: 1000;
            padding: 0 5%;
        }
        
        .header-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 0;
            max-width: 1400px;
            margin: 0 auto;
        }
        
        .logo-container {
            display: flex;
            align-items: center;
        }
        
        .logo-icon {
            color: #d4af84;
            font-size: 2.2rem;
            margin-right: 15px;
        }
        
        .brand-name {
            font-family: 'Dancing Script', cursive;
            font-size: 2.8rem;
            font-weight: 700;
            color: #8a6d46;
            text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.1);
            letter-spacing: 0.5px;
        }
        
        .brand-tagline {
            font-family: 'Playfair Display', serif;
            font-size: 0.9rem;
            color: #a08662;
            letter-spacing: 2px;
            margin-top: -5px;
        }
        
        nav ul {
            display: flex;
            list-style: none;
        }
        
        nav ul li {
            margin-left: 30px;
        }
        
        nav ul li a {
            text-decoration: none;
            color: #5d5d5d;
            font-weight: 500;
            font-size: 1.05rem;
            transition: color 0.3s;
            position: relative;
            padding: 5px 0;
        }
        
        nav ul li a:hover {
            color: #d4af84;
        }
        
        nav ul li a::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            background: #d4af84;
            left: 0;
            bottom: 0;
            transition: width 0.3s;
        }
        
        nav ul li a:hover::after {
            width: 100%;
        }
        
        .header-actions {
            display: flex;
            align-items: center;
        }
        
        .book-btn {
            background-color: #d4af84;
            color: white;
            border: none;
            padding: 12px 28px;
            border-radius: 30px;
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s;
            box-shadow: 0 4px 12px rgba(212, 175, 132, 0.3);
        }
        
        .book-btn:hover {
            background-color: #c19a6b;
            transform: translateY(-2px);
            box-shadow: white
        }
        
        .mobile-menu-btn {
            display: none;
            font-size: 1.8rem;
            color: #8a6d46;
            cursor: pointer;
        }

        .invoice-box {
            max-width: 900px;
            margin: auto;
            padding: 30px;
            background: white;
            border-radius: 15px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
        }

        .table th,
        .table td {
            vertical-align: middle;
        }

        .btn-animate {
            transition: all 0.3s ease;
        }

        .btn-animate:hover {
            transform: scale(1.05);
        }

        .item-row {
            transition: all 0.3s ease;
        }

        .item-row:hover {
            background-color: #f1f1f1;
        }

        @media print {
            .no-print {
                display: none;
            }

            body {
                background: white;
            }
}

        /* Footer Styles */
        footer {
            background-color: #2a2a2a;
            color: #e0e0e0;
            padding: 60px 5% 30px;
            margin-top: auto;
        }

        .footer-container {
            max-width: 1400px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 40px;
            margin-bottom: 40px;
        }

        .footer-logo {
            font-family: 'Dancing Script', cursive;
            font-size: 2.5rem;
            color: #d4af84;
            margin-bottom: 15px;
            display: block;
        }

        .footer-tagline {
            font-family: 'Playfair Display', serif;
            color: #a08662;
            letter-spacing: 1.5px;
            font-size: 0.9rem;
            margin-bottom: 20px;
        }

        .footer-about {
            font-size: 0.95rem;
            line-height: 1.6;
            color: #b0b0b0;
            margin-bottom: 25px;
        }

        .footer-heading {
            font-family: 'Playfair Display', serif;
            color: #d4af84;
            font-size: 1.3rem;
            margin-bottom: 20px;
            position: relative;
            padding-bottom: 10px;
        }

        .footer-heading::after {
            content: '';
            position: absolute;
            width: 50px;
            height: 2px;
            background: #d4af84;
            left: 0;
            bottom: 0;
        }

        .footer-links ul {
            list-style: none;
        }

        .footer-links ul li {
            margin-bottom: 12px;
        }

        .footer-links ul li a {
            color: #b0b0b0;
            text-decoration: none;
            transition: color 0.3s;
        }

        .footer-links ul li a:hover {
            color: #d4af84;
            padding-left: 5px;
        }

        .contact-info p {
            margin-bottom: 15px;
            display: flex;
            align-items: flex-start;
        }

        .contact-info i {
            color: #d4af84;
            margin-right: 12px;
            margin-top: 3px;
        }

        .social-icons {
            display: flex;
            margin-top: 20px;
        }

        .social-icons a {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            background-color: #3a3a3a;
            color: #d4af84;
            border-radius: 50%;
            margin-right: 15px;
            text-decoration: none;
            transition: all 0.3s;
        }

        .social-icons a:hover {
            background-color: #d4af84;
            color: #2a2a2a;
            transform: translateY(-3px);
        }

        .copyright {
            text-align: center;
            padding-top: 30px;
            border-top: 1px solid #3a3a3a;
            color: #b0b0b0;
            font-size: 0.9rem;
        }

        /* Responsive Design */
        @media (max-width: 992px) {
            .header-container {
                flex-wrap: wrap;
            }

            nav {
                order: 3;
                width: 100%;
                margin-top: 20px;
                display: none;
            }

            nav.active {
                display: block;
            }

            nav ul {
                flex-direction: column;
            }

            nav ul li {
                margin: 0 0 15px 0;
            }

            .mobile-menu-btn {
                display: block;
            }

            .hero-title {
                font-size: 2.5rem;
            }
        }

        @media (max-width: 768px) {
            .brand-name {
                font-size: 2.2rem;
            }

            .hero-title {
                font-size: 2rem;
            }

            .footer-container {
                grid-template-columns: 1fr;
                gap: 30px;
            }
        }
    
        
        /* Header styling matching the image */
        .header1 {
            background: linear-gradient(135deg, #e6d3c1 0%, #d4b9a1 100%);
            padding: 25px 40px;
            border-radius: 15px;
            margin-bottom: 30px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
        }

        .header1::before {
            content: "";
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 1px, transparent 1px);
            background-size: 20px 20px;
            z-index: 0;
        }
        
        .salon-title {
            position: relative;
            z-index: 1;
        }
        
        .salon-name {
            font-family: 'Playfair Display', serif;
            font-size: 2.8rem;
            font-weight: 700;
            color: #5a3921;
            letter-spacing: 2px;
            line-height: 1.2;
        }
        
        .salon-subtitle {
            font-size: 1.2rem;
            color: #7a5c3c;
            letter-spacing: 8px;
            margin-top: 5px;
            font-weight: 300;
        }

        .header1-actions {
            position: relative;
            z-index: 1;
        }
        
        .btn-primary {
            background-color: #a67c52;
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 1rem;
        }
        
        .btn-primary:hover {
            background-color: #8c6846;
            transform: translateY(-2px);
            box-shadow: 0 5px 10px rgba(0, 0, 0, 0.1);
        }
        
        /* Main layout */
        .main-content {
            display: grid;
            grid-template-columns: 1fr 2fr;
            gap: 30px;
        }
        
        /* Staff list panel */
        .staff-panel {
            background-color: white;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            padding: 25px;
            height: fit-content;
        }
        
        .panel-title {
            font-size: 1.5rem;
            color: #5a3921;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #e6d3c1;
            font-weight: 600;
        }
        
        .staff-list {
            max-height: 500px;
            overflow-y: auto;
        }
        
        .staff-item {
            display: flex;
            align-items: center;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 15px;
            background-color: #f9f5f0;
            transition: all 0.3s ease;
            cursor: pointer;
        }
        
        .staff-item:hover {
            background-color: #f0e6d9;
            transform: translateX(5px);
        }
        
        .staff-item.active {
            background-color: #e6d3c1;
            border-left: 5px solid #a67c52;
        }
        
        .staff-avatar {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background-color: #d4b9a1;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #5a3921;
            font-size: 1.8rem;
            margin-right: 15px;
            font-weight: 600;
        }
        
        .staff-info h4 {
            color: #5a3921;
            margin-bottom: 5px;
            font-size: 1.2rem;
        }
        
        .staff-info p {
            color: #7a5c3c;
            font-size: 0.9rem;
        }
        
        /* Staff details panel */
        .details-panel {
            background-color: white;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            padding: 25px;
        }
        
        .staff-header {
            display: flex;
            align-items: center;
            margin-bottom: 25px;
            padding-bottom: 20px;
            border-bottom: 2px solid #f0e6d9;
        }
        
        .staff-details {
            flex-grow: 1;
        }
        
        .staff-details h3 {
            color: #5a3921;
            font-size: 1.8rem;
            margin-bottom: 5px;
        }
        
        .staff-details p {
            color: #7a5c3c;
            margin-bottom: 8px;
        }
        
        /* Tabs */
        .tabs {
            display: flex;
            border-bottom: 2px solid #f0e6d9;
            margin-bottom: 25px;
        }
        
        .tab {
            padding: 12px 25px;
            background: none;
            border: none;
            font-size: 1rem;
            color: #7a5c3c;
            cursor: pointer;
            position: relative;
            font-weight: 500;
        }
        
        .tab.active {
            color: #a67c52;
            font-weight: 600;
        }
        
        .tab.active::after {
            content: "";
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 100%;
            height: 2px;
            background-color: #a67c52;
        }
        
        .tab-content {
            display: none;
        }
        
        .tab-content.active {
            display: block;
        }
        
        /* Form styling */
        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 25px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #5a3921;
            font-weight: 500;
        }
        
        .form-control {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #e6d3c1;
            border-radius: 8px;
            font-size: 1rem;
            transition: border 0.3s ease;
        }
        
        .form-control:focus {
            outline: none;
            border-color: #a67c52;
        }
        
        /* Table styling */
        .table-container {
            overflow-x: auto;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
        }
        
        th {
            background-color: #f0e6d9;
            color: #5a3921;
            padding: 15px;
            text-align: left;
            font-weight: 600;
        }
        
        td {
            padding: 15px;
            border-bottom: 1px solid #f0e6d9;
            color: #5a3921;
        }
        
        tr:hover {
            background-color: #f9f5f0;
        }
        
        .commission-display {
            background-color: #f9f5f0;
            padding: 20px;
            border-radius: 10px;
            margin-top: 25px;
        }
        
        .commission-amount {
            font-size: 2rem;
            color: #a67c52;
            font-weight: 700;
            margin: 10px 0;
        }
        
        /* Responsive adjustments */
        @media (max-width: 1024px) {
            .main-content {
                grid-template-columns: 1fr;
            }
        }
        
        @media (max-width: 768px) {
            .header1 {
                flex-direction: column;
                text-align: center;
                padding: 20px;
            }
            
            .header1-actions {
                margin-top: 20px;
            }
            
            .salon-name {
                font-size: 2.2rem;
            }
            
            .salon-subtitle {
                font-size: 1rem;
                letter-spacing: 5px;
            }
            
            .form-grid {
                grid-template-columns: 1fr;
            }
        }
        
        /* Icons */
        .icon {
            margin-right: 8px;
            color: #a67c52;
        }
        
        .stats {
            display: flex;
            justify-content: space-between;
            background-color: #f9f5f0;
            padding: 20px;
            border-radius: 10px;
            margin-top: 25px;
        }
        
        .stat-item {
            text-align: center;
        }
        
        .stat-value {
            font-size: 1.8rem;
            color: #a67c52;
            font-weight: 700;
        }
        
        .stat-label {
            color: #7a5c3c;
            font-size: 0.9rem;
        }
    </style>
</head>
<body>
     <header>
        <div class="header-container">
            <div class="logo-container">
                <div>
                    <div class="brand-name">AuraBliss Salon</div>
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
                <!--<li><a href="login.php"><i class=></i> Login</a></li>
                    <li><a href="signup.php"><i class=></i> Sign in</a></li> -->
                </ul>
            </nav>
            <div class="header-actions">
            <a href="appointments.php" class="book-btn">
            <i class="fas fa-calendar-check"></i> Book Now
            </a>
</div>
</div>
    </header>

    <div class="container">
        <!-- Header matching the provided image -->
        <header class="header1">
            <div class="salon-title">
                <h1 class="salon-name">AuraBliss </h1>
                <p class="salon-subtitle">Salon</p>
            </div>
            <div class="header1-actions">
                <button class="btn-primary" id="addStaffBtn">
                    <i class="fas fa-user-plus icon"></i>Add New Staff
                </button>
            </div>
        </header>
        
        <div class="main-content">
            <!-- Staff List Panel -->
            <div class="staff-panel">
                <h2 class="panel-title"><i class="fas fa-users icon"></i>Staff Members</h2>
                <div class="staff-list" id="staffList">
                    <!-- Staff items will be populated here -->
                </div>
                
                <div class="stats">
                    <div class="stat-item">
                        <div class="stat-value" id="totalStaff">6</div>
                        <div class="stat-label">Total Staff</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-value" id="activeShifts">4</div>
                        <div class="stat-label">On Duty</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-value">2,8400</div>
                        <div class="stat-label">Commissions Due</div>
                    </div>
                </div>
            </div>
            
            <!-- Staff Details Panel -->
            <div class="details-panel">
                <div class="staff-header">
                    <div class="staff-avatar" id="staffAvatar">JD</div>
                    <div class="staff-details">
                        <h3 id="staffName">Maha Khan</h3>
                        <p id="staffPosition"><i class="fas fa-cut icon"></i>Senior Stylist</p>
                        <p id="staffContact"><i class="fas fa-phone icon"></i>(555) 123-4567 | Aurabliss@salon.com</p>
                        <p id="staffSchedule"><i class="fas fa-calendar icon"></i>Mon-Fri: 9AM-6PM</p>
                    </div>
                </div>
                
                <!-- Tabs -->
                <div class="tabs">
                    <button class="tab active" data-tab="profile">Profile</button>
                    <button class="tab" data-tab="schedule">Schedule & Tasks</button>
                    <button class="tab" data-tab="services">Services & Commissions</button>
                </div>
                
                <!-- Profile Tab -->
                <div id="profile" class="tab-content active">
                    <h3 class="panel-title">Staff Information</h3>
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="editName">Full Name</label>
                            <input type="text" id="editName" class="form-control" value="Jane Doe">
                        </div>
                        <div class="form-group">
                            <label for="editPosition">Position</label>
                            <select id="editPosition" class="form-control">
                                <option>Senior Stylist</option>
                                <option>Wax</option>
                                <option>Color Specialist</option>
                                <option>Nail Technician</option>
                                <option>Spa Treatement</option>
                                <option>Keratin Treatement</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="editPhone">Phone Number</label>
                            <input type="tel" id="editPhone" class="form-control" value="(555) 123-4567">
                        </div>
                        <div class="form-group">
                            <label for="editEmail">Email Address</label>
                            <input type="email" id="editEmail" class="form-control" value="jane@ohrehsalon.com">
                        </div>
                        <div class="form-group">
                            <label for="editSchedule">Work Schedule</label>
                            <input type="text" id="editSchedule" class="form-control" value="Mon-Fri: 9AM-6PM">
                        </div>
                        <div class="form-group">
                            <label for="editCommission">Commission Rate</label>
                            <input type="text" id="editCommission" class="form-control" value="15%">
                        </div>
                    </div>
                    <div style="display: flex; gap: 15px;">
                        <button class="btn-primary" id="saveProfileBtn">Save Changes</button>
                        <button class="btn-primary" style="background-color: #7a5c3c;">Assign New Task</button>
                    </div>
                </div>
                
                <!-- Schedule Tab -->
                <div id="schedule" class="tab-content">
                    <h3 class="panel-title">Weekly Schedule & Tasks</h3>
                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>Day</th>
                                    <th>Shift</th>
                                    <th>Assigned Tasks</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Monday</td>
                                    <td>9:00 AM - 6:00 PM</td>
                                    <td>Haircuts, Coloring, Client Consultations</td>
                                    <td><span style="color: green; font-weight: 600;">Completed</span></td>
                                </tr>
                                <tr>
                                    <td>Tuesday</td>
                                    <td>9:00 AM - 6:00 PM</td>
                                    <td>Haircuts, Styling, Training</td>
                                    <td><span style="color: green; font-weight: 600;">Completed</span></td>
                                </tr>
                                <tr>
                                    <td>Wednesday</td>
                                    <td>9:00 AM - 6:00 PM</td>
                                    <td>Haircuts, Highlights, Inventory Check</td>
                                    <td><span style="color: #a67c52; font-weight: 600;">In Progress</span></td>
                                </tr>
                                <tr>
                                    <td>Thursday</td>
                                    <td>9:00 AM - 6:00 PM</td>
                                    <td>Haircuts, Coloring, Staff Meeting</td>
                                    <td><span style="color: #ccc; font-weight: 600;">Scheduled</span></td>
                                </tr>
                                <tr>
                                    <td>Friday</td>
                                    <td>9:00 AM - 6:00 PM</td>
                                    <td>Haircuts, Special Styling, Client Follow-ups</td>
                                    <td><span style="color: #ccc; font-weight: 600;">Scheduled</span></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="form-group" style="margin-top: 25px;">
                        <label for="newTask">Assign New Task</label>
                        <input type="text" id="newTask" class="form-control" placeholder="Enter task description">
                    </div>
                    <button class="btn-primary">Assign Task</button>
                </div>
                
                <!-- Services & Commissions Tab -->
                <div id="services" class="tab-content">
                    <h3 class="panel-title">Services Performed & Commissions</h3>
                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Service</th>
                                    <th>Client</th>
                                    <th>Amount</th>
                                    <th>Commission</th>
                                </tr>
                            </thead>
                            <tbody id="servicesTable">
                                <!-- Services will be populated here -->
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="commission-display">
                        <h3>Commission Summary</h3>
                        <p>Total Services This Month: <strong id="totalServices">24</strong></p>
                        <p>Total Revenue: <strong>4,850,0000</strong></p>
                        <p>Commission Rate: <strong id="commissionRate">15%</strong></p>
                        <div class="commission-amount" id="commissionTotal">727.500</div>
                        <p>Commission paid: 600.000 | Balance due: 127.500</p>
                    </div>
                </div>
            </div>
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
        // Sample staff data
        const staffData = [
            { id: 1, name: "Maha khan", position: "Senior Stylist", contact: "(555) 123-4567 | jane@Aurablisssalon.com", schedule: "Mon-Fri: 9AM-6PM", commission: "15%", initials: "MK", active: true },
            { id: 2, name: "Arifa Rao", position: "Color Specialist", contact: "(555) 987-6543 | michael@Aurablisssalon.com", schedule: "Tue-Sat: 10AM-7PM", commission: "12%", initials: "AR", active: true },
            { id: 3, name: "Sara Islam", position: "Nail Technician", contact: "(555) 456-7890 | sarah@Aurablisssalon.com", schedule: "Wed-Sun: 11AM-8PM", commission: "10%", initials: "SI", active: true },
            { id: 4, name: "Zeenat Fatima", position: "Spa Treatment", contact: "(555) 234-5678 | robert@Aurablisssalon.com", schedule: "Mon-Thu: 9AM-5PM", commission: "8%", initials: "ZF", active: false },
            { id: 5, name: "Ayesha Khan", position: "Keratin Treatment", contact: "(555) 876-5432 | amanda@Aurablisssalon.com", schedule: "Fri-Mon: 10AM-6PM", commission: "15%", initials: "AK", active: true },
            { id: 6, name: "Anaya Asim", position: "Wax", contact: "(555) 345-6789 | david@ohrehsalon.com", schedule: "Tue-Sat: 8AM-4PM", commission: "5%", initials: "AA", active: false }
        ];
        
        // Sample services data
        const servicesData = [
            { date: "2023-10-15", service: "Haircut & Styling", client: "Emily Roberts", amount: 25000, commission: 12.75 },
            { date: "2023-10-16", service: "Full Color", client: "Jessica Miller", amount: 12000, commission: 18.00 },
            { date: "2023-10-17", service: "Balayage Highlights", client: "Sophia Williams", amount: 18000, commission: 27.00 },
            { date: "2023-10-18", service: "Haircut", client: "Olivia Jones", amount: 6500, commission: 9.75 },
            { date: "2023-10-19", service: "Keratin Treatment", client: "Ava Garcia", amount: 25000, commission: 37.50 }
        ];
        
        // Initialize the page
        document.addEventListener('DOMContentLoaded', function() {
            // Populate staff list
            const staffList = document.getElementById('staffList');
            staffData.forEach(staff => {
                const staffItem = document.createElement('div');
                staffItem.className = `staff-item ${staff.id === 1 ? 'active' : ''}`;
                staffItem.dataset.id = staff.id;
                
                staffItem.innerHTML = `
                    <div class="staff-avatar">${staff.initials}</div>
                    <div class="staff-info">
                        <h4>${staff.name}</h4>
                        <p>${staff.position}</p>
                        <p>${staff.schedule}</p>
                    </div>
                `;
                
                staffItem.addEventListener('click', () => selectStaff(staff.id));
                staffList.appendChild(staffItem);
            });
            
            // Populate services table
            const servicesTable = document.getElementById('servicesTable');
            servicesData.forEach(service => {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td>${service.date}</td>
                    <td>${service.service}</td>
                    <td>${service.client}</td>
                    <td>$${service.amount.toFixed(2)}</td>
                    <td>$${service.commission.toFixed(2)}</td>
                `;
                servicesTable.appendChild(row);
            });
            
            // Tab switching functionality
            const tabs = document.querySelectorAll('.tab');
            tabs.forEach(tab => {
                tab.addEventListener('click', () => {
                    // Remove active class from all tabs and tab contents
                    tabs.forEach(t => t.classList.remove('active'));
                    document.querySelectorAll('.tab-content').forEach(content => {
                        content.classList.remove('active');
                    });
                    
                    // Add active class to clicked tab and corresponding content
                    tab.classList.add('active');
                    const tabId = tab.getAttribute('data-tab');
                    document.getElementById(tabId).classList.add('active');
                });
            });
            
            // Add new staff button functionality
            document.getElementById('addStaffBtn').addEventListener('click', function() {
                alert('Add New Staff form would open here. In a real application, this would open a modal or form to add a new staff member.');
            });
            
            // Save profile button functionality
            document.getElementById('saveProfileBtn').addEventListener('click', function() {
                const name = document.getElementById('editName').value;
                const position = document.getElementById('editPosition').value;
                const phone = document.getElementById('editPhone').value;
                const email = document.getElementById('editEmail').value;
                const schedule = document.getElementById('editSchedule').value;
                const commission = document.getElementById('editCommission').value;
                
                // Update the displayed staff information
                document.getElementById('staffName').textContent = name;
                document.getElementById('staffPosition').innerHTML = `<i class="fas fa-cut icon"></i>${position}`;
                document.getElementById('staffContact').innerHTML = `<i class="fas fa-phone icon"></i>${phone} | ${email}`;
                document.getElementById('staffSchedule').innerHTML = `<i class="fas fa-calendar icon"></i>${schedule}`;
                document.getElementById('commissionRate').textContent = commission;
                
                // Update commission total based on new rate
                updateCommissionTotal(commission);
                
                alert('Staff profile updated successfully!');
            });
            
            // Calculate active shifts
            const activeShifts = staffData.filter(staff => staff.active).length;
            document.getElementById('activeShifts').textContent = activeShifts;
        });
        
        // Function to select a staff member
        function selectStaff(staffId) {
            // Remove active class from all staff items
            document.querySelectorAll('.staff-item').forEach(item => {
                item.classList.remove('active');
            });
            
            // Add active class to selected staff item
            document.querySelector(`.staff-item[data-id="${staffId}"]`).classList.add('active');
            
            // Find selected staff data
            const staff = staffData.find(s => s.id === staffId);
            
            // Update staff details
            document.getElementById('staffAvatar').textContent = staff.initials;
            document.getElementById('staffName').textContent = staff.name;
            document.getElementById('staffPosition').innerHTML = `<i class="fas fa-cut icon"></i>${staff.position}`;
            document.getElementById('staffContact').innerHTML = `<i class="fas fa-phone icon"></i>${staff.contact}`;
            document.getElementById('staffSchedule').innerHTML = `<i class="fas fa-calendar icon"></i>${staff.schedule}`;
            
            // Update form fields
            document.getElementById('editName').value = staff.name;
            document.getElementById('editPosition').value = staff.position;
            document.getElementById('editPhone').value = staff.contact.split(' | ')[0];
            document.getElementById('editEmail').value = staff.contact.split(' | ')[1];
            document.getElementById('editSchedule').value = staff.schedule;
            document.getElementById('editCommission').value = staff.commission;
            
            // Update commission rate and recalculate
            document.getElementById('commissionRate').textContent = staff.commission;
            updateCommissionTotal(staff.commission);
        }
        
        // Function to update commission total based on rate
        function updateCommissionTotal(rate) {
            const ratePercent = parseInt(rate) / 100;
            const totalRevenue = 4850; // Example total revenue
            const commissionTotal = totalRevenue * ratePercent;
            document.getElementById('commissionTotal').textContent = `$${commissionTotal.toFixed(2)}`;
        }
    </script>
</body>
</html>