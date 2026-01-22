<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password | AuraBliss Salon</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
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
        .card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            max-width: 450px;
            width: 100%;
        }
        .card-header {
            background: linear-gradient(90deg, #A0826A 0%, #8B6F47 100%);
            padding: 2.5rem;
            text-align: center;
            color: white;
            border-radius: 20px 20px 0 0;
        }
        .card-body {
            padding: 2.5rem;
        }
        .recovery-option {
            border: 2px solid #eee;
            border-radius: 12px;
            padding: 2rem;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s;
        }
        .recovery-option:hover {
            border-color: #8B6F47;
            background: #f8f3ea;
            transform: translateY(-5px);
        }
        .recovery-option i {
            font-size: 3.5rem;
            margin-bottom: 1.5rem;
            color: #8B6F47;
        }
        .recovery-option h4 {
            color: #6B5540;
            margin-bottom: 1rem;
        }
        a { color: #8B6F47; }
        a:hover { color: #7A5D3A; }
    </style>
</head>
<body>

<div class="card">
    <div class="card-header">
        <h3 class="mb-0">Forgot Password?</h3>
        <p class="mb-0 mt-2">We'll send you a link to reset your password</p>
    </div>

    <div class="card-body text-center">
        <a href="reset-via-email.php" class="text-decoration-none">
            <div class="recovery-option">
                <i class="fas fa-envelope"></i>
                <h4>Reset via Email</h4>
                <p class="text-muted mb-0">A password reset link will be sent to your registered email address</p>
            </div>
        </a>

        <div class="text-center mt-5">
            <a href="login.php">&larr; Back to Login</a>
        </div>
    </div>
</div>

</body>
</html>