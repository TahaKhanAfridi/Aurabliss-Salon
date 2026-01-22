<?php
// ────────────────────────────────────────────────
//  CONFIG
// ────────────────────────────────────────────────
$servername   = "localhost";
$username     = "root";
$password     = "";
$dbname       = "aurabliss_salon";

// ────────────────────────────────────────────────
//  CONNECT
// ────────────────────────────────────────────────
$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// ────────────────────────────────────────────────
//  HANDLE BOOKING
// ────────────────────────────────────────────────
$show_modal        = false;
$booking_success   = false;
$booking_message   = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['book_appointment'])) {
    $show_modal = true;

    $customer_name     = trim($_POST['customer_name'] ?? '');
    $customer_phone    = trim($_POST['customer_phone'] ?? '');
    $appointment_date  = $_POST['appointment_date'] ?? '';
    $appointment_time  = $_POST['appointment_time'] ?? '';
    $service_type      = $_POST['service_type'] ?? '';
    $staff_preference  = $_POST['staff_preference'] ?? '';

    $errors = [];
    if (empty($customer_name))     $errors[] = "Full name is required";
    if (empty($customer_phone))    $errors[] = "Phone number is required";
    if (empty($appointment_date))  $errors[] = "Date is required";
    if (empty($appointment_time))  $errors[] = "Time is required";
    if (empty($service_type))      $errors[] = "Please select a service";

    if (empty($errors)) {
        $stmt = $conn->prepare("
            INSERT INTO appointments 
            (customer_name, phone, appointment_date, appointment_time, service, staff_preference)
            VALUES (?, ?, ?, ?, ?, ?)
        ");

        $stmt->bind_param("ssssss",
            $customer_name,
            $customer_phone,
            $appointment_date,
            $appointment_time,
            $service_type,
            $staff_preference
        );

        if ($stmt->execute()) {
            $booking_success = true;
            $booking_message = "Appointment booked successfully!<br>Booking ID: " . $conn->insert_id;
        } else {
            $booking_success = false;
            $booking_message = "Database error: " . $stmt->error;
        }

        $stmt->close();
    } else {
        $booking_success = false;
        $booking_message = implode("<br>", $errors);
    }
}

// ────────────────────────────────────────────────
//  SAMPLE DATA
// ────────────────────────────────────────────────
$current_month = date('F Y');

$staff_members = [
    ['name' => 'Maha Khan (Senior Stylist)',     'status' => 'online'],
    ['name' => 'Zeenat (Junior stylist)',      'status' => 'online'],
    ['name' => 'Sara (Wax)',         'status' => 'offline'],
    ['name' => 'Anya (Nail Technician)',      'status' => 'online'],
    ['name' => 'Aisha (Spa Treatment)',       'status' => 'offline'],
];

$staff_schedules = [
    'Maha Khan (Senior Stylist)' => [
        ['time' => '09:00 AM', 'status' => 'available', 'label' => 'Available Slot'],
        ['time' => '10:30 AM', 'status' => 'booked',    'label' => ' Hair styling (Zahra)'],
        ['time' => '12:00 PM', 'status' => 'break',     'label' => 'Lunch Break'],
        ['time' => '01:30 PM', 'status' => 'available', 'label' => 'Available Slot'],
    ],
    'Zeenat (Junior stylist)' => [
        ['time' => '09:00 AM', 'status' => 'available', 'label' => 'Available Slot'],
        ['time' => '11:00 AM', 'status' => 'booked',    'label' => 'Bridal Makeup (Ayesha)'],
        ['time' => '12:30 PM', 'status' => 'break',     'label' => 'Lunch Break'],
        ['time' => '02:00 PM', 'status' => 'available', 'label' => 'Available Slot'],
    ],
    'Sara (Wax)' => [
        ['time' => '09:00 AM', 'status' => 'available', 'label' => 'Available Slot'],
        ['time' => '10:00 AM', 'status' => 'booked',    'label' => 'Waxing (Zara)'],
        ['time' => '11:30 AM', 'status' => 'break',     'label' => 'Tea Break'],
        ['time' => '01:00 PM', 'status' => 'available', 'label' => 'Available Slot'],
    ],
    'Anya (Nail Technician)' => [
        ['time' => '09:00 AM', 'status' => 'available', 'label' => 'Available Slot'],
        ['time' => '10:00 AM', 'status' => 'booked',    'label' => 'Nail Art (Sana)'],
        ['time' => '11:30 AM', 'status' => 'break',     'label' => 'Tea Break'],
        ['time' => '01:00 PM', 'status' => 'available', 'label' => 'Available Slot'],
    ],
    'Aisha (Spa Treatment)' => [
        ['time' => '09:00 AM', 'status' => 'available', 'label' => 'Available Slot'],
        ['time' => '10:30 AM', 'status' => 'booked',    'label' => 'Massage (Zoya)'],
        ['time' => '11:30 AM', 'status' => 'break',     'label' => 'Tea Break'],
        ['time' => '01:00 PM', 'status' => 'available', 'label' => 'Available Slot'],
    ],
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AuraBliss Salon - Book Appointment</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&family=Dancing+Script:wght@700&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        :root {
            --gold: #C5B358;
            --soft-gold: #E6D5AC;
            --dark-text: #2D2D2D;
            --bg-light: #F9F7F2;
            --cream: #F5F0E8;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Montserrat', sans-serif;
            background: #E6D3B3;
            color: #333;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* ── Header ── */
        header {
            background: var(--cream);
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .header-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 15px 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .brand-name {
            font-family: 'Dancing Script', cursive;
            font-size: 2.8rem;
            color: #8a6d46;
        }

        .brand-tagline {
            font-family: 'Playfair Display', serif;
            font-size: 0.95rem;
            color: #a08662;
            letter-spacing: 1.8px;
        }

        nav ul {
            display: flex;
            list-style: none;
            gap: 2.2rem;
        }

        nav a {
            color: #555;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.25s;
        }

        nav a:hover {
            color: var(--gold);
        }

        .book-btn {
            background: var(--gold);
            color: white;
            border: none;
            padding: 12px 28px;
            border-radius: 30px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.25s;
        }

        .book-btn:hover {
            background: #b39c4c;
            transform: translateY(-1px);
        }

        /* ── Dashboard ── */
        .salon-admin-wrapper {
            max-width: 1100px;
            margin: 40px auto;
            background: white;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.07);
            overflow: hidden;
            display: flex;
            border: 1px solid var(--soft-gold);
        }

        .staff-sidebar {
            width: 280px;
            background: var(--bg-light);
            padding: 30px;
            border-right: 1px solid #eee;
        }

        .staff-sidebar h3 {
            color: var(--gold);
            margin-bottom: 1.4rem;
        }

        .staff-member {
            padding: 12px;
            margin-bottom: 8px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            cursor: pointer;
            transition: all 0.2s;
        }

        .staff-member:hover,
        .staff-member.active {
            background: white;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06);
        }

        .status-dot {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            margin-right: 12px;
        }

        .online  { background: #4CAF50; }
        .offline { background: #aaa; }

        .calendar-main {
            flex: 1;
            padding: 35px;
        }

        .calendar-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .time-slots-section {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .slot {
            padding: 16px 20px;
            border: 1px solid #eee;
            border-radius: 8px;
            display: flex;
            gap: 20px;
            align-items: center;
        }

        .slot.available { border-left: 5px solid var(--soft-gold); background: #fdfdf9; }
        .slot.booked    { border-left: 5px solid var(--gold);      background: #fff8e8; }
        .slot.break     { background: #f5f5f5; color: #777; }

        .slot .time {
            font-weight: 700;
            min-width: 100px;
            color: var(--dark-text);
        }

        /* ── Modal ── */
        .booking-modal {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.55);
            z-index: 2000;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .modal-content {
            background: white;
            border-radius: 12px;
            max-width: 520px;
            width: 100%;
            padding: 32px;
            max-height: 92vh;
            overflow-y: auto;
            position: relative;
        }

        .close-modal {
            position: absolute;
            top: 16px;
            right: 24px;
            font-size: 32px;
            cursor: pointer;
            color: #777;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 7px;
            font-weight: 600;
            color: #444;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 15px;
        }

        .message {
            padding: 16px;
            margin: 20px 0;
            border-radius: 6px;
            text-align: center;
            line-height: 1.5;
        }

        .success { background: #e6ffe6; color: #006400; border: 1px solid #b3ffb3; }
        .error   { background: #ffe6e6; color: #8b0000; border: 1px solid #ffb3b3; }

        /* ── Footer ── */
        footer {
            background: #222;
            color: #ccc;
            padding: 60px 5% 30px;
            margin-top: auto;
        }

        .footer-container {
            max-width: 1400px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 40px;
        }

        .footer-logo {
            font-family: 'Dancing Script', cursive;
            font-size: 2.6rem;
            color: var(--gold);
        }

        .copyright {
            text-align: center;
            margin-top: 40px;
            padding-top: 30px;
            border-top: 1px solid #333;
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
<div class="salon-admin-wrapper">
    <aside class="staff-sidebar">
        <h3>Our Team</h3>
        <div class="staff-list">
            <?php foreach($staff_members as $index => $staff): ?>
            <div class="staff-member <?= $index === 0 ? 'active' : '' ?>" data-name="<?= htmlspecialchars($staff['name']) ?>">
                <div class="status-dot <?= $staff['status'] ?>"></div>
                <?= htmlspecialchars($staff['name']) ?>
            </div>
            <?php endforeach; ?>
        </div>
    </aside>

    <main class="calendar-main">
        <header class="calendar-header">
            <h2>Today's Schedule – <?= $current_month ?></h2>
            <a href="appointments.php"><button class="book-btn" id="addAppointmentBtn">+ New Booking</button></a>
        </header>

        <div class="time-slots-section" id="scheduleSection">
            <?php 
            $active_staff = $staff_members[0]['name']; // default active staff
            foreach($staff_schedules[$active_staff] as $slot): ?>
                <div class="slot <?= $slot['status'] ?>">
                    <span class="time"><?= $slot['time'] ?></span>
                    <span><?= htmlspecialchars($slot['label']) ?></span>
                </div>
            <?php endforeach; ?>
        </div>

    </main>
</div>

<footer>
    <div class="footer-container">
        <div>
            <div class="footer-logo">AuraBliss</div>
            <p style="margin:12px 0 20px; color:#aaa;">Luxury • Beauty • Relaxation</p>
            <p>© <?= date("Y") ?> AuraBliss Salon. All rights reserved.</p>
        </div>

        <div>
            <h4 style="color:var(--gold); margin-bottom:16px;">Contact</h4>
            <p><i class="fas fa-phone"></i> (123) 456-7890</p>
            <p><i class="fas fa-envelope"></i> hello@aurabliss.pk</p>
            <p><i class="fas fa-map-marker-alt"></i> Karachi, Pakistan</p>
        </div>
    </div>
</footer>

<script>
document.addEventListener("DOMContentLoaded", function () {

    const staffMembers = document.querySelectorAll('.staff-member');
    const scheduleSection = document.getElementById('scheduleSection');

    const staffSchedules = <?php echo json_encode($staff_schedules); ?>;

    staffMembers.forEach(member => {
        member.addEventListener('click', () => {
            // Remove active class from all
            staffMembers.forEach(m => m.classList.remove('active'));
            // Add active class to clicked
            member.classList.add('active');

            const staffName = member.getAttribute('data-name');
            const slots = staffSchedules[staffName];

            scheduleSection.innerHTML = '';

            slots.forEach(slot => {
                const div = document.createElement('div');
                div.className = 'slot ' + slot.status;
                div.innerHTML = `<span class="time">${slot.time}</span><span>${slot.label}</span>`;
                scheduleSection.appendChild(div);
            });
        });
    });

});
</script>

</body>
</html>

<?php
$conn->close();
?>
