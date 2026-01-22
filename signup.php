<?php 

include 'dbconnect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "INSERT INTO users (name, email, password) VALUES ('$name', '$email', '$password')";

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('✔ Account created Successfully! Welcome to AuraBliss Beauty Salon.'); window.location.href='login.php';</script>";
    } else {
        echo "<script>alert('⚠ Registration Failed!: Email may already exist!');</script>";
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up | AuraBliss Salon</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;700&family=Poppins:wght@300;400;500;600&family=Montserrat:wght@400;500;600;700&family=Dancing+Script:wght@700&display=swap" rel="stylesheet">
    <style>
        body {
            background: url('img/background2.jpg') center/cover no-repeat fixed;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            position: relative;
        }
        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(255, 255, 255, 0.7);
            z-index: -1;
        }
        .signup-card {
            background: rgba(255, 255, 255, 0.85);
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.25);
            overflow: hidden;
            max-width: 500px;
            width: 100%;
            backdrop-filter: blur(3px);
            border: 1px solid rgba(255, 255, 255, 0.5);
        }
        .signup-header {
            background: linear-gradient(90deg, rgba(160, 130, 106, 0.8) 0%, rgba(139, 111, 71, 0.8) 100%),
                        url('img/background2.jpg') center/cover;
            padding: 2.5rem 1rem;
            text-align: center;
            color: white;
            position: relative;
            overflow: hidden;
        }
        .signup-body {
            padding: 2.5rem;
            background: rgba(255, 255, 255, 0.8);
        }
        .btn-custom {
            background: #8B6F47;
            border: none;
            color: white;
            transition: all 0.3s ease;
        }
        .btn-custom:hover {
            background: #7A5D3A;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(139, 111, 71, 0.3);
        }
        a { color: #8B6F47; }
        a:hover { color: #7A5D3A; }
        .form-label {
            font-weight: 600;
            color: #6B5540;
        }
        .form-control {
            border: 1px solid #d4c9b8;
            background: rgba(255, 255, 255, 0.9);
            transition: all 0.3s ease;
        }
        .form-control:focus {
            border-color: #8B6F47;
            background: white;
            box-shadow: 0 0 0 0.25rem rgba(139, 111, 71, 0.25);
        }
        .text-center.mt-4 small {
            color: #6B5540;
            font-weight: 500;
        }
        #title {
            font-family: 'Dancing Script', cursive;
            font-size: 2.2rem; /* Reduced from 2.8rem */
            font-weight: 700;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.1); /* Reduced shadow */
            letter-spacing: 0.3px; /* Reduced from 0.5px */
        }
    </style>
</head>
<body>

<div class="signup-card">
    <div class="signup-header">
        <h2 class="mb-1" id="title">AuraBliss Salon</h2>
        <p class="mb-0">Create Your Account</p>
    </div>

    <div class="signup-body">
        <form id="signupForm" action="signup.php" method="POST">
            <div class="mb-4">
                <label for="name" class="form-label">Name</label>
                <input type="text" class="form-control form-control-lg" id="name" name="name" required placeholder="Choose a name">
                <small class="text-muted">This will be your display name</small>
            </div>

            <div class="mb-4">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control form-control-lg" id="email" name="email" required placeholder="Enter your email">
            </div>

            <div class="mb-4">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control form-control-lg" id="password" name="password" required placeholder="Create a password">
                <small class="text-muted">Must be at least 8 characters long</small>
            </div>

            <div class="mb-4">
                <label for="confirmPassword" class="form-label">Confirm Password</label>
                <input type="password" class="form-control form-control-lg" id="confirmPassword" required placeholder="Confirm your password">
            </div>

            <div class="form-check mb-4">
                <input class="form-check-input" type="checkbox" id="terms" required>
                <label class="form-check-label" for="terms">
                    I agree to the <a href="#">Terms & Conditions</a> and <a href="#">Privacy Policy</a>
                </label>
            </div>

            <button type="submit" class="btn btn-custom btn-lg w-100">
                Create Account
            </button>
        </form>

        <div class="text-center mt-4">
            <p class="mb-0">Already have an account? <a href="login.php">Login</a></p>
        </div>

        <div class="text-center mt-4">
            <small class="text-muted">Join AuraBliss Salon today!</small>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>
$(document).ready(function() {
    $('#signupForm').on('submit', function(e) {
        e.preventDefault();
        const name = $('#name').val();
        const email = $('#email').val();
        const password = $('#password').val();
        const confirmPassword = $('#confirmPassword').val();

        // Name validation
        if (name.length < 3) {
            alert('Name must be at least 3 characters long.');
            return;
        }

        // Email validation
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test(email)) {
            alert('Please enter a valid email address.');
            return;
        }

        // Password validation
        if (password !== confirmPassword) {
            alert('Passwords do not match!');
            return;
        }
        if (password.length < 8) {
            alert('Password must be at least 8 characters long.');
            return;
        }

        // Check if terms are agreed
        if (!$('#terms').is(':checked')) {
            alert('You must agree to the Terms & Conditions and Privacy Policy.');
            return;
        }

        // Submit the form to PHP for processing
        this.submit();
    });
});
</script>
</body>
</html>