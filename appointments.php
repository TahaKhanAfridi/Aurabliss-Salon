<?php
require_once 'appoint1.php';

// Initialize variables
$error = '';
$success = '';
$booking_id = null;
$prefill_stylist = '';
$prefill_services = [];
$prefill_date = '';
$prefill_time = '';
$current_booking = null;
$booking_confirmed = false;
$stylistNames = [
    'maha' => 'Maha Khan',
    'zeenat' => 'Zeenat Fatima',
    'sara' => 'Sara Islam',
    'ayesha' => 'Ayesha Khan',
    'anaya' => 'Anaya Asim',
    'arifa' => 'Arifa Rao'
];

// Check if there's a booking ID in URL (for reschedule/cancel)
if (isset($_GET['booking_id']) && is_numeric($_GET['booking_id'])) {
    $booking_id = intval($_GET['booking_id']);
    
    // Fetch existing booking details
    $query = "SELECT * FROM bookings WHERE id = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "i", $booking_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    
    if (mysqli_num_rows($result) > 0) {
        $existing_booking = mysqli_fetch_assoc($result);
        $booking_confirmed = true;
        $current_booking = [
            'id' => $existing_booking['id'],
            'stylist' => $existing_booking['stylist_id'],
            'services' => json_decode($existing_booking['services'], true),
            'date' => $existing_booking['appointment_date'],
            'time' => $existing_booking['appointment_time'],
            'total' => $existing_booking['total_price'],
            'status' => $existing_booking['status'],
            'customer_name' => $existing_booking['customer_name'],
            'customer_email' => $existing_booking['customer_email'],
            'customer_phone' => $existing_booking['customer_phone'],
            'created_at' => $existing_booking['created_at'],
            'updated_at' => $existing_booking['updated_at']
        ];
        
        // Pre-fill form with existing booking data
        $prefill_stylist = $existing_booking['stylist_id'];
        $prefill_services = json_decode($existing_booking['services'], true);
        $prefill_date = $existing_booking['appointment_date'];
        $prefill_time = $existing_booking['appointment_time'];
    }
    mysqli_stmt_close($stmt);
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        $action = $_POST['action'];
        
        // Common validation
        $customer_name = trim($_POST['customer_name'] ?? '');
        $customer_email = trim($_POST['customer_email'] ?? '');
        $customer_phone = trim($_POST['customer_phone'] ?? '');
        $stylist = trim($_POST['stylist'] ?? '');
        $services = $_POST['services'] ?? [];
        $date = trim($_POST['appointment_date'] ?? '');
        $time = trim($_POST['appointment_time'] ?? '');
        
        if ($action === 'cancel' && isset($_POST['booking_id'])) {
            // Cancel booking - redirect to payment for fee processing
            $booking_id = intval($_POST['booking_id']);
            
            // First, fetch the booking details for the cancellation fee calculation
            $checkQuery = "SELECT * FROM bookings WHERE id = ?";
            $checkStmt = mysqli_prepare($conn, $checkQuery);
            mysqli_stmt_bind_param($checkStmt, "i", $booking_id);
            mysqli_stmt_execute($checkStmt);
            $checkResult = mysqli_stmt_get_result($checkStmt);
            
            if (mysqli_num_rows($checkResult) > 0) {
                $booking = mysqli_fetch_assoc($checkResult);
                $cancellation_fee = calculateCancellationFee($booking['total_price'], $booking['appointment_date'], $booking['appointment_time']);
                
                // Store payment data in session
                createPaymentSession($booking_id, 'cancel', 0, $cancellation_fee);
                
                // Redirect to payment page
                header("Location: pay.php");
                exit();
            } else {
                $error = "Booking not found.";
            }
            mysqli_stmt_close($checkStmt);
            
        } else {
            // For other actions (book, reschedule), validate inputs
            $errors = [];
            
            if (empty($customer_name)) $errors[] = "Name is required";
            if (empty($customer_email) || !filter_var($customer_email, FILTER_VALIDATE_EMAIL)) $errors[] = "Valid email is required";
            if (empty($customer_phone)) $errors[] = "Phone number is required";
            if (empty($stylist)) $errors[] = "Please select a stylist";
            if (empty($services)) $errors[] = "Please select at least one service";
            if (empty($date)) $errors[] = "Please select a date";
            if (empty($time)) $errors[] = "Please select a time";
            
            if (empty($errors)) {
                // Calculate total price
                $service_prices = [
                    'hairstyling' => 3500,
                    'manicurepedicure' => 6000,
                    'spatreatment' => 7000,
                    'keratin' => 12000,
                    'nailtechnician' => 5000,
                    'skincare' => 5500,
                    'wax' => 2500
                ];
                
                $total_price = 0;
                foreach ($services as $service) {
                    if (isset($service_prices[$service])) {
                        $total_price += $service_prices[$service];
                    }
                }
                
                // Add surcharge for weekends/Fridays
                $day_of_week = date('w', strtotime($date));
                if ($day_of_week == 0 || $day_of_week == 6) { // Sunday or Saturday
                    $total_price *= 1.20;
                } elseif ($day_of_week == 5) { // Friday
                    $total_price *= 1.10;
                }
                
                $total_price = round($total_price);
                
                if ($action === 'book') {
                    // Store booking data in session and redirect to payment
                    $_SESSION['pending_booking'] = [
                        'customer_name' => $customer_name,
                        'customer_email' => $customer_email,
                        'customer_phone' => $customer_phone,
                        'stylist' => $stylist,
                        'services' => $services,
                        'date' => $date,
                        'time' => $time,
                        'total' => $total_price,
                        'action' => 'book'
                    ];
                    
                    createPaymentSession(null, 'book', $total_price, 0);
                    
                    // Redirect to payment page
                    header("Location: pay.php");
                    exit();
                    
                } elseif ($action === 'reschedule' && isset($_POST['booking_id'])) {
                    // Update booking data in session and redirect to payment
                    $booking_id = intval($_POST['booking_id']);
                    
                    $_SESSION['pending_reschedule'] = [
                        'booking_id' => $booking_id,
                        'customer_name' => $customer_name,
                        'customer_email' => $customer_email,
                        'customer_phone' => $customer_phone,
                        'stylist' => $stylist,
                        'services' => $services,
                        'date' => $date,
                        'time' => $time,
                        'total' => $total_price,
                        'action' => 'reschedule'
                    ];
                    
                    // Rescheduling fee is 10% of the original total
                    $reschedule_fee = round($total_price * 0.10);
                    createPaymentSession($booking_id, 'reschedule', $reschedule_fee, 0);
                    
                    // Redirect to payment page
                    header("Location: pay.php");
                    exit();
                }
            } else {
                $error = implode("<br>", $errors);
            }
        }
    }
}

// Check for payment success
if (isset($_GET['payment']) && $_GET['payment'] == 'success') {
    if (isset($_SESSION['payment_success'])) {
        $success = $_SESSION['payment_success']['message'];
        unset($_SESSION['payment_success']);
    }
}

// Check for payment failure
if (isset($_GET['payment']) && $_GET['payment'] == 'failed') {
    if (isset($_SESSION['payment_error'])) {
        $error = $_SESSION['payment_error'];
        unset($_SESSION['payment_error']);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AuraBliss Salon - Book Your Appointment</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;700&family=Poppins:wght@300;400;500;600&family=Montserrat:wght@400;500;600;700&family=Dancing+Script:wght@700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/toastr@2.1.4/build/toastr.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #8B6F47;          /* Warm mocha brown */
            --primary-dark: #7A5D3A;     /* Darker hover */
            --accent: #A0826A;           /* Soft taupe accent */
            --bg-light: #f5f0e6;         /* Very light beige */
            --bg-lighter: #faf5ed;       /* Even lighter */
            --glass: rgba(255, 255, 255, 0.96);
            --shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            --text-muted: #6B5540;
        }

        body {
            background: linear-gradient(135deg, var(--bg-light) 0%, var(--bg-lighter) 100%);
            font-family: 'Poppins', sans-serif;
            color: #2d2d2d;
            min-height: 100vh;
            padding-top: 0;
            margin: 0;
        }

        /* Header Styles - REDUCED SIZE */
        header {
            background-color: #f5f0e8;
            box-shadow: 0 4px 15px rgba(230, 211, 179, 0.25);
            position: sticky;
            top: 0;
            z-index: 1000;
            padding: 0 4%;
        }
        
        .header-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 0;
            max-width: 1400px;
            margin: 0 auto;
        }
        
        .logo-container {
            display: flex;
            align-items: center;
        }
        
        .logo-icon {
            color: #d4af84;
            font-size: 1.8rem;
            margin-right: 12px;
        }
        
        .brand-name {
            font-family: 'Dancing Script', cursive;
            font-size: 2.2rem;
            font-weight: 700;
            color: #8a6d46;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.1);
            letter-spacing: 0.3px;
        }
        
        .brand-tagline {
            font-family: 'Playfair Display', serif;
            font-size: 0.8rem;
            color: #a08662;
            letter-spacing: 1.5px;
            margin-top: -3px;
        }
        
        nav ul {
            display: flex;
            list-style: none;
            margin: 0;
            padding: 0;
        }
        
        nav ul li {
            margin-left: 22px;
        }
        
        nav ul li a {
            text-decoration: none;
            color: #5d5d5d;
            font-weight: 500;
            font-size: 0.95rem;
            transition: color 0.3s;
            position: relative;
            padding: 4px 0;
        }
        
        nav ul li a:hover {
            color: #d4af84;
        }
        
        nav ul li a::after {
            content: '';
            position: absolute;
            width: 0;
            height: 1.5px;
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
            padding: 10px 22px;
            border-radius: 25px;
            font-weight: 600;
            font-size: 0.9rem;
            cursor: pointer;
            transition: all 0.3s;
            box-shadow: 0 3px 10px rgba(212, 175, 132, 0.25);
        }
        
        .book-btn:hover {
            background-color: #c19a6b;
            transform: translateY(-2px);
            box-shadow: 0 5px 12px rgba(212, 175, 132, 0.35);
        }
        
        .mobile-menu-btn {
            display: none;
            font-size: 1.5rem;
            color: #8a6d46;
            cursor: pointer;
        }

        .container-fluid { 
            max-width: 1280px; 
            padding-top: 25px;
            padding-bottom: 25px;
        }

        .card {
            border: none;
            border-radius: 18px;
            box-shadow: var(--shadow);
            background: var(--glass);
            backdrop-filter: blur(20px);
            margin-top: 18px;
        }

        .section-title {
            font-family: 'Playfair Display', serif;
            color: var(--primary);
            font-weight: 700;
            margin-bottom: 1.5rem;
            text-align: center;
            font-size: 2rem;
        }

        .form-select, .form-control {
            border-radius: 12px;
            padding: 10px 14px;
            border: 1px solid #ddd;
            transition: all 0.3s;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 0.2rem rgba(139, 111, 71, 0.2);
        }

        /* Services Section - Corrected Styling */
        .service-select-container {
            position: relative;
            width: 100%;
        }

        .select2-container--default .select2-selection--multiple {
            min-height: 48px !important;
            height: auto !important;
            padding: 7px 35px 7px 10px !important;
            border-radius: 12px !important;
            border: 1px solid #ddd !important;
            background: white !important;
            transition: all 0.3s !important;
            display: flex !important;
            align-items: center !important;
        }

        .select2-container--default.select2-container--focus .select2-selection--multiple {
            border-color: var(--primary) !important;
            box-shadow: 0 0 0 0.2rem rgba(139, 111, 71, 0.2) !important;
        }

        .select2-container .select2-search--inline {
            margin-top: 0 !important;
            flex: 1 !important;
        }

        .select2-container--default .select2-selection--multiple .select2-selection__rendered {
            display: flex !important;
            flex-wrap: wrap !important;
            gap: 5px !important;
            align-items: center !important;
            padding: 0 !important;
            margin: 0 !important;
            list-style: none !important;
            width: 100% !important;
        }

        .select2-container--default .select2-selection--multiple .select2-selection__choice {
            background: var(--primary) !important;
            color: white !important;
            border-radius: 10px !important;
            padding: 4px 8px 4px 10px !important;
            font-size: 0.85rem !important;
            border: none !important;
            display: flex !important;
            align-items: center !important;
            height: 26px !important;
            margin: 0 !important;
            line-height: 1 !important;
        }

        .select2-container--default .select2-selection--multiple .select2-selection__choice__remove {
            color: white !important;
            margin-right: 5px !important;
            font-size: 1.1rem !important;
            order: -1 !important;
            height: 16px !important;
            width: 16px !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            line-height: 1 !important;
            padding: 0 !important;
        }

        .select2-container--default .select2-selection--multiple .select2-selection__choice__remove:hover {
            color: #ffcccc !important;
            background: transparent !important;
        }

        .select2-container--default .select2-search__field {
            height: 28px !important;
            margin-top: 0 !important;
            padding: 0 4px !important;
            min-width: 110px !important;
        }

        /* Custom Clear All Button - Corrected Positioning */
        .custom-clear-all {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 1.6rem;
            color: #999;
            cursor: pointer;
            z-index: 20;
            background: transparent;
            border: none;
            width: 26px;
            height: 26px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            transition: all 0.3s;
            padding: 0;
            margin: 0;
        }

        .custom-clear-all:hover {
            color: var(--primary);
            background: rgba(139, 111, 71, 0.1);
        }

        /* Service dropdown styling */
        .select2-container--default .select2-results__group {
            color: var(--primary) !important;
            font-weight: 600 !important;
            font-size: 0.95rem !important;
            padding: 8px 10px !important;
            background: var(--bg-light) !important;
            border-top: 1px solid #eee !important;
            border-bottom: 1px solid #eee !important;
            margin: 0 !important;
        }

        .select2-container--default .select2-results__option {
            padding: 8px 14px !important;
            border-bottom: 1px solid #f5f5f5 !important;
            margin: 0 !important;
        }

        .select2-container--default .select2-results__option--highlighted[aria-selected] {
            background: rgba(139, 111, 71, 0.1) !important;
            color: var(--primary) !important;
        }

        .select2-container--default .select2-results__option[aria-selected=true] {
            background: var(--primary) !important;
            color: white !important;
        }

        /* Service price styling in dropdown */
        .service-option {
            display: flex !important;
            justify-content: space-between !important;
            align-items: center !important;
            padding: 8px 10px !important;
            width: 100% !important;
        }

        .service-name {
            flex: 1;
            text-align: left;
        }

        .service-price {
            color: var(--primary) !important;
            font-weight: 500 !important;
            font-size: 0.8rem !important;
            background: rgba(139, 111, 71, 0.1);
            padding: 3px 8px;
            border-radius: 8px;
            margin-left: 8px;
            white-space: nowrap;
        }

        /* Placeholder styling */
        .select2-container--default .select2-selection--multiple .select2-selection__placeholder {
            color: #999 !important;
            padding-left: 4px !important;
            margin-top: 0 !important;
            line-height: normal !important;
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
        }

        /* Fix Stylist Select Alignment */
        .select2-container--default .select2-selection--single {
            height: 48px !important;
            border-radius: 12px !important;
            border: 1px solid #ddd !important;
            padding: 7px 10px !important;
            display: flex !important;
            align-items: center !important;
        }

        .select2-container--default .select2-selection--single .select2-selection__rendered {
            line-height: normal !important;
            padding-left: 0 !important;
            padding-right: 18px !important;
        }

        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 48px !important;
            right: 7px !important;
        }

        /* Stylist option in dropdown - improved */
        .stylist-option {
            display: flex !important;
            align-items: center !important;
            padding: 8px 10px !important;
            min-height: 46px;
            width: 100% !important;
        }

        /* Time slots styling */
        .time-slot {
            padding: 10px 20px;
            margin: 5px;
            border-radius: 25px;
            background: #f8f3ea;
            font-weight: 500;
            transition: all 0.3s;
            cursor: pointer;
            border: 1px solid #eee;
        }

        .time-slot:hover {
            background: var(--accent);
            color: white;
            transform: scale(1.08);
            box-shadow: 0 4px 12px rgba(160, 130, 106, 0.25);
        }

        .time-slot.active {
            background: var(--primary) !important;
            color: white !important;
        }

        /* Time slot unavailable message */
        .unavailable-message {
            color: #dc3545 !important;
            font-weight: 600;
            padding: 10px;
            background: rgba(220, 53, 69, 0.1);
            border-radius: 8px;
            border-left: 3px solid #dc3545;
            margin: 8px 0;
        }

        /* Stylist info badge */
        .stylist-info-badge {
            background: rgba(139, 111, 71, 0.1);
            color: var(--primary);
            padding: 3px 8px;
            border-radius: 18px;
            font-size: 0.8rem;
            margin-left: 6px;
        }

        /* Buttons */
        .btn-book {
            background: var(--primary);
            border: none;
            border-radius: 12px;
            padding: 12px 28px;
            font-size: 1rem;
            font-weight: 600;
            transition: all 0.3s;
            color: white;
        }

        .btn-book:hover {
            background: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(139, 111, 71, 0.25);
            color: white;
        }

        /* Status badges */
        .status-badge {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }
        
        .status-confirmed {
            background-color: #d4edda;
            color: #155724;
        }
        
        .status-pending {
            background-color: #fff3cd;
            color: #856404;
        }
        
        .status-rescheduled {
            background-color: #cce5ff;
            color: #004085;
        }
        
        .status-cancelled {
            background-color: #f8d7da;
            color: #721c24;
        }

        /* Summary section */
        .summary {
            background: rgba(139, 111, 71, 0.06);
            border-radius: 18px;
            padding: 1.5rem;
            border: 1px solid rgba(139, 111, 71, 0.15);
        }

        .modal-content {
            border-radius: 18px;
            box-shadow: var(--shadow);
        }

        /* Form field spacing improvements */
        .col-md-6 {
            margin-bottom: 0.4rem;
        }

        .section-title.fs-4 {
            margin-bottom: 0.8rem !important;
            text-align: left !important;
        }

        /* Form labels */
        .form-label.fw-semibold {
            display: block;
            margin-bottom: 0.6rem;
            font-size: 0.95rem;
        }

        /* Consistent form control heights */
        .form-select, .form-control, .select2-container--default .select2-selection--single, 
        .select2-container--default .select2-selection--multiple {
            min-height: 48px;
            font-size: 0.95rem;
        }

        /* Card padding adjustment */
        .card.p-5 {
            padding: 2rem !important;
        }

        .text-muted { color: var(--text-muted) !important; }

        /* Footer Styles - REDUCED SIZE */
        footer {
            background-color: #2a2a2a;
            color: #e0e0e0;
            padding: 40px 4% 20px;
            margin-top: 25px;
        }
        
        .footer-container {
            max-width: 1400px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 30px;
            margin-bottom: 30px;
        }
        
        .footer-logo {
            font-family: 'Dancing Script', cursive;
            font-size: 2rem;
            color: #d4af84;
            margin-bottom: 12px;
            display: block;
        }
        
        .footer-tagline {
            font-family: 'Playfair Display', serif;
            color: #a08662;
            letter-spacing: 1.2px;
            font-size: 0.8rem;
            margin-bottom: 15px;
        }
        
        .footer-about {
            font-size: 0.85rem;
            line-height: 1.5;
            color: #b0b0b0;
            margin-bottom: 20px;
        }
        
        .footer-heading {
            font-family: 'Playfair Display', serif;
            color: #d4af84;
            font-size: 1.1rem;
            margin-bottom: 15px;
            position: relative;
            padding-bottom: 8px;
        }
        
        .footer-heading::after {
            content: '';
            position: absolute;
            width: 40px;
            height: 1.5px;
            background: #d4af84;
            left: 0;
            bottom: 0;
        }
        
        .footer-links ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        
        .footer-links ul li {
            margin-bottom: 10px;
        }
        
        .footer-links ul li a {
            color: #b0b0b0;
            text-decoration: none;
            transition: color 0.3s;
            font-size: 0.85rem;
        }
        
        .footer-links ul li a:hover {
            color: #d4af84;
            padding-left: 4px;
        }
        
        .contact-info p {
            margin-bottom: 12px;
            display: flex;
            align-items: flex-start;
            font-size: 0.85rem;
        }
        
        .contact-info i {
            color: #d4af84;
            margin-right: 10px;
            margin-top: 2px;
        }
        
        .social-icons {
            display: flex;
            margin-top: 15px;
        }
        
        .social-icons a {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 36px;
            height: 36px;
            background-color: #3a3a3a;
            color: #d4af84;
            border-radius: 50%;
            margin-right: 12px;
            text-decoration: none;
            transition: all 0.3s;
            font-size: 0.9rem;
        }
        
        .social-icons a:hover {
            background-color: #d4af84;
            color: #2a2a2a;
            transform: translateY(-2px);
        }
        
        .copyright {
            text-align: center;
            padding-top: 20px;
            border-top: 1px solid #3a3a3a;
            color: #b0b0b0;
            font-size: 0.8rem;
        }

        /* Responsive adjustments */
        @media (max-width: 992px) {
            .header-container {
                flex-wrap: wrap;
            }
            
            nav {
                order: 3;
                width: 100%;
                margin-top: 15px;
                display: none;
            }
            
            nav.active {
                display: block;
            }
            
            nav ul {
                flex-direction: column;
                padding-left: 0;
            }
            
            nav ul li {
                margin: 0 0 12px 0;
            }
            
            .mobile-menu-btn {
                display: block;
            }
        }
        
        @media (max-width: 768px) {
            .brand-name {
                font-size: 1.8rem;
            }
            
            .card.p-5 {
                padding: 1.2rem !important;
            }
            
            .section-title.fs-4 {
                font-size: 1.1rem !important;
            }
            
            .btn-book {
                padding: 10px 20px;
                font-size: 0.9rem;
            }
            
            .summary {
                padding: 1.2rem;
            }
            
            .action-buttons {
                flex-direction: column;
                gap: 8px !important;
            }
            
            .action-buttons button {
                width: 100%;
            }
            
            .footer-container {
                grid-template-columns: 1fr;
                gap: 25px;
            }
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
                    <li><a href="contact.php"><i class=></i> Contact Us</a></li>
                    <li><a href="login.php"><i class=></i> Login</a></li>
                     <li><a href="signup.php"><i class=></i> Sign in</a></li>
                </ul>
            </nav>
            
<div class="header-actions">
    <a href="appointments.php" class="book-btn">
        <i class="fas fa-calendar-check"></i> Book Now
    </a>
</div>
</div>
    </header>

<div class="container-fluid py-5">
    <!-- Display PHP messages -->
    <?php if ($error): ?>
        <div class="alert alert-danger alert-dismissible fade show text-center" role="alert">
            <?php echo $error; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>
    
    <?php if ($success): ?>
        <div class="alert alert-success alert-dismissible fade show text-center" role="alert">
            <?php echo $success; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>
    
    <div class="text-center mb-5">
        <h1 class="section-title display-4">Book Your Appointment</h1>
        <p class="lead text-muted">Indulge in elegance with our expert stylists at AuraBliss Salon</p>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-10">
            <form method="POST" id="bookingForm">
                <!-- Hidden fields for action and booking ID -->
                <input type="hidden" name="action" id="formAction" value="book">
                <input type="hidden" name="booking_id" id="bookingIdField" value="<?php echo $booking_id ?? ''; ?>">
                
                <div class="card p-5">
                    <div class="row g-4">
                        <!-- Customer Information -->
                        <div class="col-12">
                            <h3 class="section-title fs-4 mb-3">Your Information</h3>
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">Full Name *</label>
                                    <input type="text" class="form-control form-control-lg" name="customer_name" 
                                           value="<?php echo isset($current_booking['customer_name']) ? htmlspecialchars($current_booking['customer_name']) : ''; ?>" 
                                           required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">Email *</label>
                                    <input type="email" class="form-control form-control-lg" name="customer_email" 
                                           value="<?php echo isset($current_booking['customer_email']) ? htmlspecialchars($current_booking['customer_email']) : ''; ?>" 
                                           required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">Phone Number *</label>
                                    <input type="tel" class="form-control form-control-lg" name="customer_phone" 
                                           value="<?php echo isset($current_booking['customer_phone']) ? htmlspecialchars($current_booking['customer_phone']) : ''; ?>" 
                                           required>
                                </div>
                            </div>
                        </div>

                        <!-- Stylist -->
                        <div class="col-md-6">
                            <h3 class="section-title fs-4 mb-3">Select Your Stylist</h3>
                            <select class="form-select" id="stylistSelect" name="stylist" style="width: 100%;" required>
                                <option value="">Choose a stylist...</option>
                                <option value="maha" <?php echo (isset($prefill_stylist) && $prefill_stylist == 'maha') ? 'selected' : ''; ?>>Maha Khan - Senior Stylist</option>
                                <option value="zeenat" <?php echo (isset($prefill_stylist) && $prefill_stylist == 'zeenat') ? 'selected' : ''; ?>>Zeenat Fatima - Junior Stylist</option>
                                <option value="sara" <?php echo (isset($prefill_stylist) && $prefill_stylist == 'sara') ? 'selected' : ''; ?>>Sara Islam - Nail Technician</option>
                                <option value="ayesha" <?php echo (isset($prefill_stylist) && $prefill_stylist == 'ayesha') ? 'selected' : ''; ?>>Ayesha Khan - Keratin Treatment</option>
                                <option value="anaya" <?php echo (isset($prefill_stylist) && $prefill_stylist == 'anaya') ? 'selected' : ''; ?>>Anaya Asim - Receptionist</option>
                                <option value="arifa" <?php echo (isset($prefill_stylist) && $prefill_stylist == 'arifa') ? 'selected' : ''; ?>>Arifa Rao - Color Specialist</option>
                            </select>
                            <div id="stylistUnavailableInfo" class="mt-2 d-none">
                                <!-- Dynamic content will be added here -->
                            </div>
                        </div>

                        <!-- Services -->
                        <div class="col-md-6">
                            <h3 class="section-title fs-4 mb-3">Select Services</h3>
                            <div class="service-select-container">
                                <select class="form-select" id="servicesSelect" name="services[]" multiple style="width: 100%;" required>
                                    <option value="hairstyling" data-duration="90" data-baseprice="3500" <?php echo (isset($prefill_services) && in_array('hairstyling', $prefill_services)) ? 'selected' : ''; ?>>Hair styling & Hair Coloring (Rs.3500)</option>
                                    <option value="manicurepedicure" data-duration="90" data-baseprice="6000" <?php echo (isset($prefill_services) && in_array('manicurepedicure', $prefill_services)) ? 'selected' : ''; ?>>Manicure & Pedicure (Rs.6000)</option>
                                    <option value="spatreatment" data-duration="120" data-baseprice="7000" <?php echo (isset($prefill_services) && in_array('spatreatment', $prefill_services)) ? 'selected' : ''; ?>>Spa Treatment (Facial + Massage) (Rs.7000)</option>
                                    <option value="keratin" data-duration="120" data-baseprice="12000" <?php echo (isset($prefill_services) && in_array('keratin', $prefill_services)) ? 'selected' : ''; ?>>Keratin Treatment (Rs.12000)</option>
                                    <option value="nailtechnician" data-duration="75" data-baseprice="5000" <?php echo (isset($prefill_services) && in_array('nailtechnician', $prefill_services)) ? 'selected' : ''; ?>>Nail Technician (Rs.5000)</option>
                                    <option value="skincare" data-duration="75" data-baseprice="5500" <?php echo (isset($prefill_services) && in_array('skincare', $prefill_services)) ? 'selected' : ''; ?>>Skincare (Rs.5500)</option>
                                    <option value="wax" data-duration="60" data-baseprice="2500" <?php echo (isset($prefill_services) && in_array('wax', $prefill_services)) ? 'selected' : ''; ?>>Wax (Rs.2500)</option>
                                </select>
                                <button type="button" class="custom-clear-all d-none" id="servicesClearAll" title="Clear all services">
                                    ×
                                </button>
                            </div>
                        </div>

                        <!-- Date & Time -->
                        <div class="col-12">
                            <h3 class="section-title fs-4">Date & Time</h3>
                            <div class="row g-4">
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Select Date</label>
                                    <input type="date" class="form-control form-control-lg" id="appointmentDate" name="appointment_date" 
                                           value="<?php echo isset($prefill_date) ? $prefill_date : date('Y-m-d'); ?>" 
                                           min="<?php echo date('Y-m-d'); ?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Available Time Slots</label>
                                    <div id="timeSlots" class="d-flex flex-wrap gap-2 mt-2">
                                        <!-- Time slots will be populated by JavaScript -->
                                    </div>
                                    <!-- Hidden field for selected time -->
                                    <input type="hidden" id="selectedTimeField" name="appointment_time" value="<?php echo isset($prefill_time) ? htmlspecialchars($prefill_time) : ''; ?>">
                                </div>
                            </div>
                        </div>

                        <!-- Summary & Actions -->
                        <div class="col-12">
                            <div class="summary text-center">
                                <h6 class="mb-3 fw-bold">Your Booking Summary</h6>
                                
                                <?php if (isset($current_booking) && isset($existing_booking) && $existing_booking['status'] == 'cancelled'): ?>
                                <div class="alert alert-danger mb-3">
                                    <i class="bi bi-x-circle-fill me-2"></i>
                                    <strong>This booking has been cancelled</strong>
                                    <?php if ($existing_booking['updated_at']): ?>
                                    <br><small>Cancelled on: <?php echo date('F j, Y g:i A', strtotime($existing_booking['updated_at'])); ?></small>
                                    <?php endif; ?>
                                </div>
                                <?php elseif (isset($_GET['cancelled']) && $_GET['cancelled'] == 1): ?>
                                <div class="alert alert-danger mb-3">
                                    <i class="bi bi-x-circle-fill me-2"></i>
                                    <strong>This booking has been cancelled and removed</strong>
                                    <?php if (isset($cancelled_at)): ?>
                                    <br><small>Cancelled on: <?php echo $cancelled_at; ?></small>
                                    <?php endif; ?>
                                </div>
                                <?php elseif (isset($current_booking) && isset($existing_booking) && $existing_booking['status'] == 'rescheduled'): ?>
                                <div class="alert alert-info mb-3">
                                    <i class="bi bi-arrow-repeat me-2"></i>
                                    <strong>This booking has been rescheduled</strong>
                                    <?php if ($existing_booking['updated_at']): ?>
                                    <br><small>Last updated: <?php echo date('F j, Y g:i A', strtotime($existing_booking['updated_at'])); ?></small>
                                    <?php endif; ?>
                                </div>
                                <?php endif; ?>
                                
                                <p><strong>Name:</strong> <span id="summaryName"><?php echo isset($current_booking['customer_name']) ? htmlspecialchars($current_booking['customer_name']) : 'Not provided'; ?></span></p>
                                <p><strong>Stylist:</strong> <span id="selectedStylist">Not selected</span></p>
                                <p><strong>Services:</strong> <span id="selectedServices">None</span></p>
                                <p><strong>Date:</strong> <span id="selectedDate">Not selected</span></p>
                                <p><strong>Time:</strong> <span id="selectedTimeDisplay">Not selected</span></p>
                                
                                <?php if (isset($existing_booking) && $existing_booking['status']): ?>
                                <p><strong>Status:</strong> 
                                    <span class="status-badge status-<?php echo $existing_booking['status']; ?>">
                                        <?php echo ucfirst($existing_booking['status']); ?>
                                    </span>
                                </p>
                                <?php endif; ?>
                                
                                <hr>
                                <p class="fw-bold fs-4" style="color: var(--primary);">Total: Rs.<span id="totalPrice">0</span></p>

                                <div id="actionButtons" class="mt-4 d-flex justify-content-center gap-3 action-buttons">
                                    <?php if (!isset($_GET['cancelled']) || $_GET['cancelled'] != 1): ?>
                                    <button type="submit" class="btn btn-book px-5" id="confirmBtn" name="submit_booking" disabled>
                                        <i class="bi bi-calendar-check me-2"></i> <?php echo isset($booking_id) ? 'Update Booking' : 'Confirm Booking'; ?>
                                    </button>
                                    
                                    <?php if (isset($booking_id) && $booking_id && (!isset($_GET['cancelled']) || $_GET['cancelled'] != 1)): ?>
                                        <button type="button" class="btn btn-outline-primary px-4" id="rescheduleBtn" data-bs-toggle="modal" data-bs-target="#rescheduleModal">
                                            <i class="bi bi-arrow-repeat me-2"></i> Reschedule
                                        </button>
                                        <button type="button" class="btn btn-outline-danger px-4" id="cancelBtn" data-bs-toggle="modal" data-bs-target="#cancelModal">
                                            <i class="bi bi-trash me-2"></i> Cancel
                                        </button>
                                    <?php endif; ?>
                                    
                                    <?php else: ?>
                                    <div class="alert alert-warning w-100">
                                        <i class="bi bi-info-circle me-2"></i>
                                        This booking has been cancelled. Please create a new booking if you wish to schedule another appointment.
                                    </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="rescheduleModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title fw-bold">Reschedule Appointment</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" id="rescheduleForm">
                <input type="hidden" name="action" value="reschedule">
                <input type="hidden" name="booking_id" value="<?php echo $booking_id ?? ''; ?>">
                <!-- Copy all current form data -->
                <input type="hidden" name="customer_name" value="<?php echo isset($current_booking['customer_name']) ? htmlspecialchars($current_booking['customer_name']) : ''; ?>">
                <input type="hidden" name="customer_email" value="<?php echo isset($current_booking['customer_email']) ? htmlspecialchars($current_booking['customer_email']) : ''; ?>">
                <input type="hidden" name="customer_phone" value="<?php echo isset($current_booking['customer_phone']) ? htmlspecialchars($current_booking['customer_phone']) : ''; ?>">
                <input type="hidden" name="stylist" id="rescheduleStylist" value="<?php echo $prefill_stylist; ?>">
                <input type="hidden" name="services[]" id="rescheduleServices" value='<?php echo json_encode($prefill_services); ?>'>
                <input type="hidden" name="appointment_time" id="rescheduleTime">
                
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Select New Date</label>
                        <input type="date" class="form-control form-control-lg" id="rescheduleDate" name="appointment_date" 
                               value="<?php echo isset($current_booking['date']) ? $current_booking['date'] : date('Y-m-d'); ?>" 
                               min="<?php echo date('Y-m-d'); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Available Time Slots</label>
                        <div id="rescheduleTimeSlots" class="d-flex flex-wrap gap-2 mt-2"></div>
                    </div>
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle me-2"></i>
                        <strong>Rescheduling Fee:</strong> A fee of 10% of your booking total will apply for rescheduling.
                    </div>
                    <div class="alert alert-warning">
                        <i class="bi bi-exclamation-triangle me-2"></i>
                        You will be redirected to the payment page to process the rescheduling fee.
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-book" id="finalRescheduleBtn" disabled>Proceed to Payment</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Cancel Modal -->
<div class="modal fade" id="cancelModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title fw-bold text-danger">Cancel Appointment</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" id="cancelForm">
                <input type="hidden" name="action" value="cancel">
                <input type="hidden" name="booking_id" value="<?php echo $booking_id ?? ''; ?>">
                <div class="modal-body text-center">
                    <i class="bi bi-exclamation-triangle-fill text-danger" style="font-size: 3.5rem;"></i>
                    <h4 class="mt-3">Are you sure?</h4>
                    <p>You are about to cancel your appointment with <strong id="cancelStylistName">
                        <?php echo isset($current_booking['stylist']) ? htmlspecialchars($stylistNames[$current_booking['stylist']] ?? $current_booking['stylist']) : ''; ?>
                    </strong>.</p>
                    
                    <?php if (isset($current_booking['date']) && isset($current_booking['time'])): 
                        $appointment_datetime = strtotime($current_booking['date'] . ' ' . $current_booking['time']);
                        $current_datetime = time();
                        $hours_before = ($appointment_datetime - $current_datetime) / 3600;
                        
                        if ($hours_before < 24): 
                            $cancellation_fee = round($current_booking['total'] * 0.10);
                    ?>
                    <div class="alert alert-warning" id="cancellationFeeWarning">
                        <i class="bi bi-exclamation-triangle me-2"></i>
                        <strong>Cancellation Fee:</strong> You are cancelling less than 24 hours before your appointment. 
                        A cancellation fee of <strong>Rs.<?php echo $cancellation_fee; ?></strong> (10% of total) will apply.
                    </div>
                    <?php else: ?>
                    <div class="alert alert-info" id="noFeeInfo">
                        <i class="bi bi-info-circle me-2"></i>
                        <strong>No Fee:</strong> Cancellations made more than 24 hours in advance will not incur any fees.
                    </div>
                    <?php endif; endif; ?>
                    
                    <div class="alert alert-warning mt-3">
                        <i class="bi bi-credit-card me-2"></i>
                        You will be redirected to the payment page to complete the cancellation process.
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Keep Appointment</button>
                    <button type="submit" class="btn btn-danger" id="finalCancelBtn">Proceed to Payment</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Cancel Modal -->
<div class="modal fade" id="cancelModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title fw-bold text-danger">Cancel Appointment</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" id="cancelForm">
                <input type="hidden" name="action" value="cancel">
                <input type="hidden" name="booking_id" value="<?php echo $booking_id ?? ''; ?>">
                <div class="modal-body text-center">
                    <i class="bi bi-exclamation-triangle-fill text-danger" style="font-size: 3.5rem;"></i>
                    <h4 class="mt-3">Are you sure?</h4>
                    <p>You are about to cancel your appointment with <strong id="cancelStylistName">
                        <?php echo isset($current_booking['stylist']) ? htmlspecialchars($stylistNames[$current_booking['stylist']] ?? $current_booking['stylist']) : ''; ?>
                    </strong>.</p>
                    
                    <?php if (isset($current_booking['date']) && isset($current_booking['time'])): 
                        $appointment_datetime = strtotime($current_booking['date'] . ' ' . $current_booking['time']);
                        $current_datetime = time();
                        $hours_before = ($appointment_datetime - $current_datetime) / 3600;
                        
                        if ($hours_before < 24): 
                            $cancellation_fee = round($current_booking['total'] * 0.10);
                    ?>
                    <div class="alert alert-warning" id="cancellationFeeWarning">
                        <i class="bi bi-exclamation-triangle me-2"></i>
                        <strong>Cancellation Fee Warning:</strong> You are cancelling less than 24 hours before your appointment. 
                        A cancellation fee of <strong>Rs.<?php echo $cancellation_fee; ?></strong> (10% of total) may apply.
                    </div>
                    <div class="alert alert-info d-none" id="noFeeInfo">
                        <i class="bi bi-info-circle me-2"></i>
                        <strong>Note:</strong> Cancellations made more than 24 hours in advance will not incur any fees.
                    </div>
                    <?php else: ?>
                    <div class="alert alert-warning d-none" id="cancellationFeeWarning">
                        <i class="bi bi-exclamation-triangle me-2"></i>
                        <strong>Cancellation Fee Warning:</strong> You are cancelling less than 24 hours before your appointment. 
                        A cancellation fee of <strong>Rs.0</strong> (10% of total) may apply.
                    </div>
                    <div class="alert alert-info" id="noFeeInfo">
                        <i class="bi bi-info-circle me-2"></i>
                        <strong>Note:</strong> Cancellations made more than 24 hours in advance will not incur any fees.
                    </div>
                    <?php endif; endif; ?>
                    
                    <div class="mt-3">
                        <p class="text-muted"><small>Appointment details will be permanently deleted from our system.</small></p>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Keep Appointment</button>
                    <button type="submit" class="btn btn-danger" id="finalCancelBtn">Cancel Appointment</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Footer Section -->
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


<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/toastr@2.1.4/build/toastr.min.js"></script>

<script>
// JavaScript variables and functions
const stylistAvailability = { 
    maha: { 
        unavailableDays: [0], // Sunday (0=Sunday, 1=Monday, etc.)
        message: "Maha is not available on Sundays",
        info: "Available: Mon-Fri: 9AM-6PM"
    }, 
    zeenat: { 
        unavailableDays: [5, 6], // Friday & Saturday
        message: "Zeenat is not available on Fridays & Saturdays",
        info: "Available: Mon-Thu: 9AM-5PM"
    }, 
    sara: { 
        unavailableDays: [1, 2], // Monday & Tuesday
        message: "Sara is not available on Mondays & Tuesdays",
        info: "Available: Wed-Sun: 11AM-8PM"
    }, 
    ayesha: { 
        unavailableDays: [2, 3, 4], // Tue, Wed, Thu
        message: "Ayesha is not available on Tuesdays, Wednesdays & Thursdays",
        info: "Available: Fri-Mon: 10AM-6PM"
    },
    anaya: { 
        unavailableDays: [0, 1], // Sunday & Monday
        message: "Anaya is not available on Sundays & Mondays",
        info: "Available: Tue-Sat: 8AM-4PM"
    },
    arifa: { 
        unavailableDays: [0, 1], // Sunday & Monday
        message: "Arifa is not available on Sundays & Mondays",
        info: "Available: Tue-Sat: 10AM-7PM"
    }
};

const stylistNames = {
    maha: "Maha Khan",
    zeenat: "Zeenat Fatima",
    sara: "Sara Islam",
    ayesha: "Ayesha Khan",
    anaya: "Anaya Asim",
    arifa: "Arifa Rao"
};

const stylistSlots = { 
    maha: ["9:00 AM","10:00 AM","11:00 AM","12:00 PM","1:00 PM","2:00 PM","3:00 PM","4:00 PM","5:00 PM"], 
    zeenat: ["9:00 AM","10:00 AM","11:00 AM","12:00 PM","1:00 PM","2:00 PM","3:00 PM","4:00 PM"], 
    sara: ["11:00 AM","12:00 PM","1:00 PM","2:00 PM","3:00 PM","4:00 PM","5:00 PM","6:00 PM","7:00 PM"], 
    ayesha: ["10:00 AM","11:00 AM","12:00 PM","1:00 PM","2:00 PM","3:00 PM","4:00 PM","5:00 PM"], 
    anaya: ["8:00 AM","9:00 AM","10:00 AM","11:00 AM","12:00 PM","1:00 PM","2:00 PM","3:00 PM"], 
    arifa: ["10:00 AM","11:00 AM","12:00 PM","1:00 PM","2:00 PM","3:00 PM","4:00 PM","5:00 PM","6:00 PM"]
};

const services = {
    hairstyling: { name: "Hair styling & Hair Coloring", duration: 90, basePrice: 3500 },
    manicurepedicure: { name: "Manicure & Pedicure", duration: 90, basePrice: 6000 },
    spatreatment: { name: "Spa Treatment (Facial + Massage)", duration: 120, basePrice: 7000 },
    keratin: { name: "Keratin Treatment", duration: 120, basePrice: 12000 },
    nailtechnician: { name: "Nail Technician", duration: 75, basePrice: 5000 },
    skincare: { name: "Skincare", duration: 75, basePrice: 5500 },
    wax: { name: "Wax", duration: 60, basePrice: 2500 }
};

const dayNames = ["Sunday", "Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday"];

let selectedStylist = "<?php echo $prefill_stylist ?? ''; ?>";
let selectedServices = <?php echo isset($prefill_services) ? json_encode($prefill_services) : '[]'; ?>;
let selectedTime = "<?php echo $prefill_time ?? ''; ?>";

$(document).ready(function() {
    toastr.options = { positionClass: "toast-top-center", timeOut: 3000 };

    // Initialize Select2
    $('#stylistSelect').select2({
        templateResult: formatStylist,
        templateSelection: formatStylist,
        dropdownParent: $('#stylistSelect').parent()
    }).val(selectedStylist).trigger('change');

    $('#servicesSelect').select2({
        placeholder: "Choose services...",
        allowClear: false,
        closeOnSelect: false,
        dropdownParent: $('#servicesSelect').parent(),
        templateResult: formatServiceOption,
        templateSelection: formatServiceSelection
    }).val(selectedServices).trigger('change');

    // Event Listeners
    $('#stylistSelect').on('change', function() {
        selectedStylist = $(this).val();
        updateStylistInfo();
        updateSummary();
        updateTimeSlots();
    });

    $('#servicesSelect').on('change', function() {
        selectedServices = $(this).val() || [];
        updateSummary();
        updateTimeSlots();
        updateClearAllButton();
    });

    $('#appointmentDate').on('change', function() {
        updateTimeSlots();
        updateStylistInfo();
    });

    // Update summary when customer info changes
    $('input[name="customer_name"], input[name="customer_email"], input[name="customer_phone"]').on('input', function() {
        updateSummary();
    });

    // Form submission
    $('#bookingForm').on('submit', function(e) {
        if (!validateForm()) {
            e.preventDefault();
            toastr.error('Please complete all required fields correctly.');
        }
    });

    // Reschedule form setup
    $('#rescheduleModal').on('show.bs.modal', function() {
        // Copy current values to reschedule form
        $('#rescheduleStylist').val(selectedStylist);
        $('#rescheduleServices').val(JSON.stringify(selectedServices));
        $('#rescheduleDate').val($('#appointmentDate').val());
        updateTimeSlots('#rescheduleTimeSlots');
        $('#finalRescheduleBtn').prop('disabled', true);
    });

    // Time slot selection
    $(document).on('click', '.time-slot', function() {
        const $container = $(this).closest('#rescheduleTimeSlots, #timeSlots');
        const isReschedule = $container.attr('id') === 'rescheduleTimeSlots';
        
        // Remove active class from all time slots in the same container
        $container.find('.time-slot').removeClass('active');
        
        // Add active class to clicked time slot
        $(this).addClass('active');
        
        const selectedSlot = $(this).text();
        if (isReschedule) {
            $('#rescheduleTime').val(selectedSlot);
            $('#finalRescheduleBtn').prop('disabled', false);
        } else {
            selectedTime = selectedSlot;
            $('#selectedTimeField').val(selectedSlot);
            updateSummary();
        }
    });

    // Reschedule date change
    $('#rescheduleDate').on('change', function() {
        updateTimeSlots('#rescheduleTimeSlots');
        $('#finalRescheduleBtn').prop('disabled', true);
    });

    // Clear all services button
    $('#servicesClearAll').on('click', function(e) {
        e.stopPropagation();
        $('#servicesSelect').val(null).trigger('change');
        $(this).addClass('d-none');
        toastr.info('All services cleared');
    });

    // Initialize
    updateSummary();
    updateTimeSlots();
    updateClearAllButton();
    updateStylistInfo();
    
    // If there's a pre-filled time, select it
    if (selectedTime) {
        setTimeout(() => {
            $('#timeSlots .time-slot').each(function() {
                if ($(this).text() === selectedTime) {
                    $(this).addClass('active');
                }
            });
        }, 100);
    }
});

function updateStylistInfo() {
    const $infoContainer = $('#stylistUnavailableInfo');
    $infoContainer.empty();
    
    if (!selectedStylist) {
        $infoContainer.addClass('d-none');
        return;
    }
    
    const stylistInfo = stylistAvailability[selectedStylist];
    
    if (stylistInfo.unavailableDays.length > 0) {
        const selectedDate = $('#appointmentDate').val();
        let message = '';
        
        if (selectedDate) {
            const dayOfWeek = new Date(selectedDate).getDay();
            if (stylistInfo.unavailableDays.includes(dayOfWeek)) {
                message = `<div class="unavailable-message">
                    <i class="bi bi-x-circle me-2"></i>
                    ${stylistInfo.message}
                </div>`;
            }
        }
        
        const infoHtml = `
            <div class="alert alert-info p-2 mb-0">
                <i class="bi bi-info-circle me-2"></i>
                <small>${stylistInfo.info}</small>
            </div>
            ${message}
        `;
        
        $infoContainer.html(infoHtml).removeClass('d-none');
    } else {
        $infoContainer.addClass('d-none');
    }
}

function updateTimeSlots(container = '#timeSlots') {
    const dateInput = container === '#timeSlots' ? $('#appointmentDate') : $('#rescheduleDate');
    const date = dateInput.val();
    const $container = $(container);
    $container.empty();

    if (!date) {
        $container.html('<p class="text-muted">Select a date to see available slots.</p>');
        return;
    }

    const dayOfWeek = new Date(date).getDay();
    const stylistInfo = stylistAvailability[selectedStylist];
    
    if (!selectedStylist) {
        $container.html('<p class="text-muted">Select a stylist to see available slots.</p>');
        return;
    }
    
    // Check if stylist is unavailable on this day
    if (stylistInfo && stylistInfo.unavailableDays.includes(dayOfWeek)) {
        const unavailableMessage = `
            <div class="unavailable-message">
                <i class="bi bi-x-circle me-2"></i>
                ${stylistInfo.message || `${stylistNames[selectedStylist]} is not available on ${dayNames[dayOfWeek]}s`}
            </div>
            <div class="text-muted mt-2">
                <i class="bi bi-calendar-week me-1"></i>
                Please select a different date to see available time slots.
            </div>
        `;
        $container.html(unavailableMessage);
        return;
    }

    let slots = [...stylistSlots[selectedStylist]]; // Create a copy
    if (dayOfWeek === 0) { // Sunday - reduced hours
        slots = slots.filter(s => s.includes('PM') || parseInt(s.split(':')[0]) >= 12);
    }

    const totalDuration = selectedServices.reduce((sum, s) => sum + (services[s]?.duration || 0), 0);
    if (totalDuration > 0) {
        slots = slots.filter(slot => {
            const [time, period] = slot.split(' ');
            let hour = parseInt(time.split(':')[0]);
            if (period === 'PM' && hour < 12) hour += 12;
            const mins = (hour * 60) + parseInt(time.split(':')[1] || 0);
            return mins + totalDuration <= 17 * 60; // 5 PM
        });
    }

    if (slots.length === 0) {
        $container.html('<p class="text-muted">No available slots for the selected services duration.</p>');
        return;
    }

    slots.forEach(s => $container.append(`<span class="time-slot">${s}</span>`));
    
    // If it's the main time slots and we have a selected time, highlight it
    if (container === '#timeSlots' && selectedTime) {
        $container.find('.time-slot').each(function() {
            if ($(this).text() === selectedTime) {
                $(this).addClass('active');
            }
        });
    }
}

function updateSummary() {
    // Update customer info
    $('#summaryName').text($('input[name="customer_name"]').val() || 'Not provided');
    
    // Update stylist
    $('#selectedStylist').text(selectedStylist ? $('#stylistSelect option:selected').text() : 'Not selected');
    
    // Update services
    const serviceNames = selectedServices.map(s => services[s]?.name || s);
    $('#selectedServices').text(serviceNames.length ? serviceNames.join(', ') : 'None');
    
    // Update date and time
    $('#selectedDate').text($('#appointmentDate').val() || 'Not selected');
    $('#selectedTimeDisplay').text(selectedTime || 'Not selected');

    // Calculate total
    let total = 0;
    const date = $('#appointmentDate').val();
    const dayOfWeek = date ? new Date(date).getDay() : null;
    
    selectedServices.forEach(s => {
        let price = services[s]?.basePrice || 0;
        if (dayOfWeek === 0 || dayOfWeek === 6) price *= 1.20; // 20% weekend surcharge
        else if (dayOfWeek === 5) price *= 1.10; // 10% Friday surcharge
        total += price;
    });
    
    $('#totalPrice').text(Math.round(total));

    // Enable/disable confirm button
    const canConfirm = $('input[name="customer_name"]').val() && 
                       $('input[name="customer_email"]').val() &&
                       $('input[name="customer_phone"]').val() &&
                       selectedStylist && 
                       selectedServices.length > 0 && 
                       selectedTime && 
                       $('#appointmentDate').val();
    
    $('#confirmBtn').prop('disabled', !canConfirm);
}

function validateForm() {
    const name = $('input[name="customer_name"]').val();
    const email = $('input[name="customer_email"]').val();
    const phone = $('input[name="customer_phone"]').val();
    
    if (!name || !email || !phone) {
        return false;
    }
    
    if (!selectedStylist || selectedServices.length === 0 || !selectedTime) {
        return false;
    }
    
    return true;
}

function formatStylist(data) {
    if (!data.id) return data.text;
    const stylistId = $(data.element).val();
    const stylistInfo = stylistAvailability[stylistId] || { info: '' };
    
    return $(`
        <div class="stylist-option">
            <div>
                <div>${data.text}</div>
                ${stylistInfo.info ? `<small class="text-muted">${stylistInfo.info}</small>` : ''}
            </div>
        </div>`
    );
}

function formatServiceOption(data) {
    if (!data.id) return data.text;
    const text = data.text.replace(/\(\d+ min,\s*₹\d+\)/, '').replace(/\(\d+ min,\s*Rs\.\d+\)/, '');
    const match = data.text.match(/\((Rs\.\d+)\)/);
    const priceText = match ? match[1] : '';
    
    return $(
        `<div class="service-option">
            <span class="service-name">${text}</span>
            ${priceText ? `<span class="service-price">${priceText}</span>` : ''}
        </div>`
    );
}

function formatServiceSelection(data) {
    if (!data.id) return data.text;
    const cleanedText = data.text.replace(/\(\d+ min,\s*₹\d+\)/, '').replace(/\(\d+ min,\s*Rs\.\d+\)/, '');
    return cleanedText;
}

function updateClearAllButton() {
    if (selectedServices.length > 0) {
        $('#servicesClearAll').removeClass('d-none');
    } else {
        $('#servicesClearAll').addClass('d-none');
    }
}

// Header functionality
function scrollToBooking() {
    document.querySelector('.container-fluid').scrollIntoView({ 
        behavior: 'smooth' 
    });
}

// Initialize header
document.getElementById('mobileMenuBtn').addEventListener('click', function() {
    const nav = document.getElementById('mainNav');
    nav.classList.toggle('active');
    
    const icon = this.querySelector('i');
    if (icon.classList.contains('fa-bars')) {
        icon.classList.remove('fa-bars');
        icon.classList.add('fa-times');
    } else {
        icon.classList.remove('fa-times');
        icon.classList.add('fa-bars');
    }
});

// Smooth scrolling
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function(e) {
        e.preventDefault();
        
        const targetId = this.getAttribute('href');
        if(targetId === '#') return;
        
        const targetElement = document.querySelector(targetId);
        if(targetElement) {
            window.scrollTo({
                top: targetElement.offsetTop - 100,
                behavior: 'smooth'
            });
            
            const nav = document.getElementById('mainNav');
            const mobileBtnIcon = document.querySelector('#mobileMenuBtn i');
            if(nav.classList.contains('active')) {
                nav.classList.remove('active');
                mobileBtnIcon.classList.remove('fa-times');
                mobileBtnIcon.classList.add('fa-bars');
            }
        }
    });
});
</script>
</body>
</html>