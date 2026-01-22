<?php 

include 'dbconnect.php';
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST ['email'];
    $password = $_POST ['password'];


    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_assoc($result);


        if ($password == $row['password']) {
            $_SESSION['email'] = $row['email'];
            echo "<script>alert('✔ Login Successful!'); window.location.href='home.php';</script>";
            exit;
        } else {
            echo "<script>alert('⚠ Incorrect Password!');</script>";
        } 
    } else {
        echo "<script>alert('⚠ No user found with this Email!');</script>";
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
            background: url('img/background1.jpg') center/cover no-repeat fixed;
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
        .login-card {
            background: rgba(255, 255, 255, 0.85);
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.25);
            overflow: hidden;
            max-width: 450px;
            width: 100%;
            backdrop-filter: blur(3px);
            border: 1px solid rgba(255, 255, 255, 0.5);
        }
        .login-header {
            background: linear-gradient(90deg, rgba(160, 130, 106, 0.8) 0%, rgba(139, 111, 71, 0.8) 100%),
                        url('img/background1.jpg') center/cover;
            padding: 2.5rem 1rem;
            text-align: center;
            color: white;
            position: relative;
            overflow: hidden;
        }
        .login-body {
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

<div class="login-card">
    <div class="login-header">
        <h2 class="mb-1" id="title">AuraBliss Salon</h2>
        <p class="mb-0">Customer Portal</p>
    </div>

    <div class="login-body">
        <form id="loginForm" action="login.php" method="POST">
            <div class="mb-4">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control form-control-lg" id="email" name="email" placeholder="Enter your email" required autofocus>
            </div>

            <div class="mb-4">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control form-control-lg" id="password" name="password" placeholder="Enter your password" required>
            </div>

            <div class="mb-4">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="rememberMe">
                    <label class="form-check-label" for="rememberMe">Remember me</label>
                </div>
            </div>

            <button type="submit" class="btn btn-custom btn-lg w-100">
                Login
            </button>
        </form>

        <div class="text-center mt-4">
            <p class="mb-0">Don't have an account? <a href="signup.php">Sign Up</a></p>
        </div>

        <div class="text-center mt-4">
            <small class="text-muted">Welcome to AuraBliss Salon</small>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>