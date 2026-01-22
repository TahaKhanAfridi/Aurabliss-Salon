<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | AuraBliss Salon</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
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
    </style>
</head>
<body>

<div class="login-card">
    <div class="login-header">
        <h2 class="mb-1">AuraBliss Salon</h2>
        <p class="mb-0">Admin & Staff Portal</p>
    </div>

    <div class="login-body">
        <form id="loginForm">
            <div class="mb-4">
                <label for="email" class="form-label">Email / Username</label>
                <input type="email" class="form-control form-control-lg" id="email" name="email" 
                       placeholder="Enter your email or username" required autofocus>
            </div>

            <div class="mb-4">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control form-control-lg" id="password" name="password" 
                       placeholder="Enter your password" required>
            </div>

            <div class="d-flex justify-content-between align-items-center mb-4">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="rememberMe">
                    <label class="form-check-label" for="rememberMe">Remember me</label>
                </div>
                <a href="#" class="text-decoration-none" style="color: #8B6F47;">Forgot Password?</a>
            </div>

            <button type="submit" class="btn btn-custom btn-lg w-100 text-white">
                Sign In
            </button>

            <div class="text-center mt-4">
                <small class="text-muted">Protected by OHREH Beauty Salon</small>
            </div>
        </form>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
$(document).ready(function() {
    $('#loginForm').on('submit', function(e) {
        e.preventDefault();
        alert('Login successful! Redirecting...');
    });
});
</script>
</body>
</html>