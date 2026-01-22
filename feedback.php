<?php
session_start();
require_once __DIR__ . "/db.php";

$errors  = [];
$success = false;

$name = $service = $feedback = "";
$rating = 0;

if (isset($_GET['success'])) {
    $success = true;

    // 🔥 RESET FORM VALUES
    $name = "";
    $service = "";
    $feedback = "";
    $rating = 0;
}

/* ---------- FORM SUBMIT ---------- */
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name     = trim($_POST['name'] ?? '');
    $service  = $_POST['service'] ?? '';
    $feedback = trim($_POST['feedback'] ?? '');
    $rating   = (int)($_POST['rating'] ?? 0);

    /* ---------- VALIDATION ---------- */
    if ($rating < 1 || $rating > 5) $errors[] = "Please select rating";
    if ($name === "")    $errors[] = "Name required";
    if ($service === "") $errors[] = "Service required";
    if ($feedback === "")$errors[] = "Feedback required";

    /* ---------- INSERT ---------- */
    if (empty($errors)) {

        $stmt = mysqli_prepare(
            $conn,
            "INSERT INTO feedbacks (name, service, rating, feedback)
             VALUES (?, ?, ?, ?)"
        );

        //  IF prepare FAILS
        if (!$stmt) {
            die("Prepare failed: " . mysqli_error($conn));
        }

        mysqli_stmt_bind_param($stmt, "ssis",
            $name, $service, $rating, $feedback
        );

        if (mysqli_stmt_execute($stmt)) {
            header("Location: ".$_SERVER['PHP_SELF']."?success=1");
            exit;
        } else {
            $errors[] = "Execute failed: " . mysqli_stmt_error($stmt);
        }
    }
}

/* ---------- SUCCESS MESSAGE ---------- */
// if (isset($_GET['success'])) {
//     $success = true;
// }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Client Feedback — AuraBliss Salon</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@700&family=Playfair+Display:wght@400;500;700&family=Montserrat:wght@300;400;500;600&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <style>
        :root {
            --cream:    #fdf8f2;
            --gold:     #c5a059;
            --gold-dk:  #a68b5b;
            --brown:    #4a4238;
            --gray:     #6b6b6b;
            --light:    #f8f4ed;
        }

        * { margin:0; padding:0; box-sizing:border-box; }

        body {
            font-family: 'Montserrat', sans-serif;
            background: var(--cream);
            color: var(--brown);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            line-height: 1.6;
        }

        header {
            background: var(--light);
            box-shadow: 0 2px 12px rgba(0,0,0,0.06);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .header-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 1.1rem 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .brand {
            line-height: 1;
        }

        .brand-name {
            font-family: 'Dancing Script', cursive;
            font-size: 3.1rem;
            color: var(--gold);
        }

        .brand-tagline {
            font-family: 'Playfair Display', serif;
            font-size: 1rem;
            color: var(--gold-dk);
            letter-spacing: 1.2px;
        }

        nav ul {
            display: flex;
            list-style: none;
            gap: 2rem;
        }

        nav a {
            color: #555;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.25s;
        }

        nav a:hover { color: var(--gold); }

        .mobile-menu-btn {
            display: none;
            font-size: 1.9rem;
            color: var(--gold-dk);
            cursor: pointer;
        }

        .book-btn {
            background: var(--gold);
            color: white;
            border: none;
            padding: 0.75rem 1.6rem;
            border-radius: 50px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.25s;
        }

        .book-btn:hover {
            background: var(--gold-dk);
            transform: translateY(-1px);
        }

        /* ── Feedback ──────────────────────────────────────── */
        main {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 4rem 1.2rem 6rem;
        }

        .card {
            background: white;
            padding: 2.8rem 2.2rem;
            max-width: 560px;
            width: 100%;
            border-radius: 12px;
            box-shadow: 0 8px 32px rgba(0,0,0,0.07);
            border-top: 5px solid var(--gold);
            text-align: center;
        }

        h1.title {
            font-family: 'Playfair Display', serif;
            font-size: 2.5rem;
            margin-bottom: 0.5rem;
            color: var(--brown);
        }

        .subtitle {
            color: var(--gray);
            margin-bottom: 2rem;
        }

        .msg {
            padding: 1rem;
            margin-bottom: 1.8rem;
            border-radius: 8px;
            font-weight: 500;
        }

        .success { background:#e8f5e9; color:#1b5e20; border:1px solid #a5d6a7; }
        .error   { background:#ffebee; color:#c62828; border:1px solid #ef9a9a; }

        .form-group {
            margin-bottom: 1.5rem;
            text-align: left;
        }

        input[type="text"],
        select,
        textarea {
            width: 100%;
            padding: 0.9rem 1.1rem;
            border: 1px solid #d5d5d5;
            border-radius: 6px;
            font-size: 1rem;
            font-family: inherit;
        }

        textarea { min-height: 130px; resize: vertical; }

        .rating-stars {
            margin: 1.6rem 0 2rem;
        }

        .stars {
            display: flex;
            flex-direction: row-reverse;
            justify-content: center;
            font-size: 2.5rem;
        }

        .stars input { display: none; }

        .stars label {
            color: #e0e0e0;
            cursor: pointer;
            transition: color 0.2s;
        }

        .stars input:checked ~ label,
        .stars label:hover,
        .stars label:hover ~ label {
            color: var(--gold);
        }

        .btn-submit {
            width: 100%;
            background: var(--gold);
            color: white;
            border: none;
            padding: 1rem;
            border-radius: 8px;
            font-size: 1.05rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.25s;
        }

        .btn-submit:hover { background: var(--gold-dk); }

        /* ── Footer ────────────────────────────────────────── */
        footer {
            background: #1f1f1f;
            color: #ccc;
            padding: 3.5rem 5% 2rem;
            margin-top: auto;
        }

        .footer-grid {
            max-width: 1400px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 2.5rem;
        }

        .footer-logo {
            font-family: 'Dancing Script', cursive;
            font-size: 2.6rem;
            color: var(--gold);
            margin-bottom: 0.4rem;
        }

        .footer-heading {
            color: var(--gold);
            font-family: 'Playfair Display', serif;
            font-size: 1.35rem;
            margin-bottom: 1.1rem;
        }

        footer a { color: #aaa; text-decoration: none; }
        footer a:hover { color: var(--gold); }

        .social a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 38px;
            height: 38px;
            background: #333;
            color: var(--gold);
            border-radius: 50%;
            margin-right: 0.8rem;
            transition: 0.3s;
        }

        .social a:hover {
            background: var(--gold);
            color: #1f1f1f;
        }

        .copyright {
            text-align: center;
            margin-top: 2.5rem;
            padding-top: 1.8rem;
            border-top: 1px solid #333;
            font-size: 0.9rem;
        }

        /* ── Responsive ────────────────────────────────────── */
        @media (max-width: 980px) {
            .mobile-menu-btn { display: block; }
            nav {
                display: none;
                width: 100%;
                margin-top: 1rem;
            }
            nav.active { display: block; }
            nav ul {
                flex-direction: column;
                gap: 1.1rem;
                text-align: center;
            }
        }

        @media (max-width: 480px) {
            .card { padding: 2rem 1.4rem; }
            h1.title { font-size: 2.1rem; }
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
<main>
    <div class="card">
        <h1 class="title">Your Experience Matters</h1>
        <p class="subtitle">We truly value your thoughts — thank you for helping us improve.</p>

        <?php if ($success): ?>
    
    <?php elseif (!empty($errors)): ?>
        <div class="msg error">
            Please correct the following:<br>
            <?php foreach ($errors as $e): ?>
                • <?= htmlspecialchars($e) ?><br>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <form method="post" action="<?= htmlspecialchars($_SERVER['PHP_SELF']) ?>">

    <div class="rating-stars">
        <p>Rate your visit:</p>
        <div class="stars">
             <input type="radio" id="s5" name="rating" value="5" required <?= $rating===5?'checked':'' ?>>
            <label for="s5">★</label>

            <input type="radio" id="s4" name="rating" value="4" <?= $rating===4?'checked':'' ?>>
            <label for="s4">★</label>

            <input type="radio" id="s3" name="rating" value="3" <?= $rating===3?'checked':'' ?>>
            <label for="s3">★</label>

            <input type="radio" id="s2" name="rating" value="2" <?= $rating===2?'checked':'' ?>>
            <label for="s2">★</label>

            <input type="radio" id="s1" name="rating" value="1" <?= $rating===1?'checked':'' ?>>
            <label for="s1">★</label>
        </div>
    </div>

    <div class="form-group">
        <input type="text" name="name" placeholder="Full Name"
               value="<?= htmlspecialchars($name) ?>" required>
    </div>

    <div class="form-group">
        <select name="service" required>
            <option value="" disabled <?= !$service?'selected':'' ?>>Service Received</option>
            <option value="hair"   <?= $service==='hair'?'selected':'' ?>>Hair Styling / Color</option>
            <option value="skin"   <?= $service==='skin'?'selected':'' ?>>Skin Care / Facial</option>
            <option value="makeup" <?= $service==='makeup'?'selected':'' ?>>Makeup Artistry</option>
            <option value="nails"  <?= $service==='nails'?'selected':'' ?>>Nail Services</option>
        </select>
    </div>

    <div class="form-group">
        <textarea name="feedback" placeholder="Tell us about your experience..." required><?= htmlspecialchars($feedback) ?></textarea>
    </div>

    <button type="submit" class="btn-submit">Submit Feedback</button>
</form>

    </div>
</main>

<footer>
    <div class="footer-grid">
        <div>
            <div class="footer-logo">AuraBliss</div>
            <div class="brand-tagline">ELEGANCE & BEAUTY</div>
            <p style="margin:1.2rem 0 1.6rem;">Luxury beauty services in a warm, relaxing atmosphere.</p>
            <div class="social">
                <a href="#"><i class="fab fa-facebook-f"></i></a>
                <a href="#"><i class="fab fa-instagram"></i></a>
                <a href="#"><i class="fab fa-pinterest-p"></i></a>
            </div>
        </div>

        <div>
            <h3 class="footer-heading">Quick Links</h3>
            <ul style="list-style:none; line-height:2;">
                <li><a href="#">Home</a></li>
                <li><a href="#">Services</a></li>
                <li><a href="#">About Us</a></li>
                <li><a href="#">Gallery</a></li>
                <li><a href="#">Contact</a></li>
            </ul>
        </div>

        <div>
            <h3 class="footer-heading">Contact</h3>
            <p><i class="fas fa-map-marker-alt"></i> 123 Beauty Lane, Elegance City</p>
            <p><i class="fas fa-phone"></i> (123) 456-7890</p>
            <p><i class="fas fa-envelope"></i> <?= $recipient_email ?></p>
        </div>
    </div>

    <div class="copyright">
        © <?= date("Y") ?> AuraBliss Salon — All rights reserved.
    </div>
</footer>

<script>
// Mobile menu toggle
document.getElementById('menuToggle').addEventListener('click', () => {
    document.getElementById('nav').classList.toggle('active');
});

// Optional: disable button during submit
document.querySelector('form')?.addEventListener('submit', function() {
    const btn = this.querySelector('.btn-submit');
    if (btn) {
        btn.disabled = true;
        btn.textContent = 'Sending…';
    }
});
</script>

</body>
</html>