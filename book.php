<?php
require_once 'includes/db.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = trim($_POST['name']    ?? '');
    $phone   = trim($_POST['phone']   ?? '');
    $email   = trim($_POST['email']   ?? '');
    $message = trim($_POST['message'] ?? '');

    if (strlen($name) < 3 || strlen($phone) < 8) {
        $error = "Please fill name and valid phone number.";
    } else {
        $stmt = $pdo->prepare("
            INSERT INTO inquiries (name, phone, email, message)
            VALUES (?,?,?,?)
        ");
        $stmt->execute([$name, $phone, $email, $message]);

        $message = "Thank you! We will contact you soon. ✓";
    }
}
?>

<!-- Your HTML form here -->
<section style="padding:80px 5%; background:#fdf8f2; text-align:center;">
    <h2 style="font-family:'Playfair Display',serif; color:#4a4238;">Book an Appointment</h2>
    
    <?php if ($message): ?>
    <div style="padding:20px; background:#d4edda; color:#155724; margin:20px auto; max-width:600px; border-radius:8px;">
        <?= $message ?>
    </div>
    <?php endif; ?>

    <form method="post" style="max-width:600px; margin:40px auto; text-align:left;">
        <input type="text"    name="name"    placeholder="Your Name *"    required style="width:100%; padding:12px; margin:10px 0;">
        <input type="tel"     name="phone"   placeholder="Phone Number *" required style="width:100%; padding:12px; margin:10px 0;">
        <input type="email"   name="email"   placeholder="Email"          style="width:100%; padding:12px; margin:10px 0;">
        <textarea name="message" placeholder="Tell us what service/date you are interested in..." rows="5" style="width:100%; padding:12px; margin:10px 0;"></textarea>
        
        <button type="submit" style="background:#c5a059; color:white; padding:14px 40px; border:none; border-radius:30px; font-weight:bold; cursor:pointer;">
            SEND REQUEST
        </button>
    </form>
</section>