<?php
session_start();

// Admin Credientials
$admin_email = 'salonadmin1@gmail.com';
$admin_password = 'salonadmin786';


// ^^ Copy and Paste these, make sure to differnciate them, to add more, Do not share these with anyone unauthorized.

// When Form's Submitted Admin
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST('email'));
    $password = trim($_POST['password']);

    if ($email === $admin_email && $password === $admin_password) {
        $_SESSION['is_admin'] = true;
        $_SESSION['admin_email'] = $email;
        header('Location: appointments.php');
        exit();
    } else {
        echo "<script>alert('⚠ Invalid Credentials!'); window.location.href='appointments.php';</script>";
        exit();
    }
}

// When Form's Submitted for Admin.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST('email'));
    $password = trim($_POST['password']);

    if ($email === $style_email && $password === $style_password) {
        $_SESSION['is_style'] = true;
        $_SESSION['style_email'] = $email;
        header('Location: appointments.php');
        exit();
    } else {
        echo "<script>alert('⚠ Invalid Credentials!'); window.location.href='appointments.php';</script>";
        exit();
    }
}


// Stylist Credientials
$style_email = 'salonstyle1214@gmail.com';
$style_password = 'salonstyle665';


// ^^ Copy and Paste these, make sure to differnciate them, to add more, Do not share these with anyone unauthorized.

// When Form's Submitted for Stylist.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST('email'));
    $password = trim($_POST['password']);

    if ($email === $style_email && $password === $style_password) {
        $_SESSION['is_recept'] = true;
        $_SESSION['recept_email'] = $email;
        header('Location: appointments.php');
        exit();
    } else {
        echo "<script>alert('⚠ Invalid Credentials!'); window.location.href='appointments.php';</script>";
        exit();
    }
}

// Receptionist Credientials
$recept_email = 'salonrecept1010@gmail.com';
$recept_password = 'salonrecept556';


// ^^ Copy and Paste these, make sure to differnciate them, to add more, Do not share these with anyone unauthorized.

// When Form's Submitted for Receptionist.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST('email'));
    $password = trim($_POST['password']);

    if ($email === $recept_email && $password === $recept_password) {
        $_SESSION['is_recept'] = true;
        $_SESSION['recept_email'] = $email;
        header('Location: appointments.php');
        exit();
    } else {
        echo "<script>alert('⚠ Invalid Credentials!'); window.location.href='appointments.php';</script>";
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | AuraBliss Salon</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;700&family=Poppins:wght@300;400;500;600&family=Montserrat:wght@400;500;600;700&family=Dancing+Script:wght@700&display=swap" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #f5f0e6 0%, #faf5ed 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .login-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            max-width: 450px;
            width: 100%;
        }
        .login-header {
            background: linear-gradient(90deg, #A0826A 0%, #8B6F47 100%);
            padding: 2.5rem 1rem;
            text-align: center;
            color: white;
        }
        .login-body {
            padding: 2.5rem;
        }
        .btn-custom {
            background: #8B6F47;
            border: none;
            transition: all 0.3s;
        }
        .btn-custom:hover {
            background: #7A5D3A;
        }
        .form-label {
            font-weight: 600;
            color: #6B5540;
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

<div class="login-card">
    <div class="login-header">
        <h2 class="mb-1" id="title">AuraBliss Salon</h2>
        <p class="mb-0">Admin/Stylist/Receptionist Portal</p>
    </div>

    <div class="login-body">
        <form id="loginForm" action="appointments.php" method="POST">
            <div class="mb-4">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control form-control-lg" id="email" name="email" 
                       placeholder="Enter your Staff Email." required autofocus>
            </div>

            <div class="mb-4">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control form-control-lg" id="password" name="password" 
                       placeholder="Enter your Staff Password." required>
            </div>

            <div class="d-flex justify-content-between align-items-center mb-4">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="rememberMe">
                    <label class="form-check-label" for="rememberMe">Remember me</label>
                </div>
            </div>

            <button type="submit" class="btn btn-custom btn-lg w-100 text-white">
                Login
            </button>

            <div class="text-center mt-4">
                <small class="text-muted">Protected by AuraBliss Salon</small>
            </div>
        </form>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>