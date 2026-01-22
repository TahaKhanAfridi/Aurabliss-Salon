<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Change Password | AuraBliss Salon</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;700&family=Poppins:wght@300;400;500;600&family=Montserrat:wght@400;500;600;700&family=Dancing+Script:wght@700&display=swap" rel="stylesheet">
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
        .card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            max-width: 450px;
            width: 100%;
        }
        .card-header {
            background: linear-gradient(90deg, #A0826A 0%, #8B6F47 100%);
            padding: 2rem;
            text-align: center;
            color: white;
            border-radius: 20px 20px 0 0;
        }
        .card-body {
            padding: 2.5rem;
        }
        .btn-custom {
            background: #8B6F47;
            border: none;
            color: white;
        }
        .btn-custom:hover {
            background: #7A5D3A;
        }
        a { color: #8B6F47; }
    </style>
</head>
<body>

<div class="card">
    <div class="card-header">
        <h3 class="mb-0">Set New Password</h3>
        <p class="mb-0 mt-2">Your new password must be different from previous ones</p>
    </div>

    <div class="card-body">
        <form id="changePasswordForm">
            <div class="mb-4">
                <label for="newPassword" class="form-label">New Password</label>
                <input type="password" class="form-control form-control-lg" id="newPassword" required>
            </div>

            <div class="mb-4">
                <label for="confirmPassword" class="form-label">Confirm Password</label>
                <input type="password" class="form-control form-control-lg" id="confirmPassword" required>
            </div>

            <button type="submit" class="btn btn-custom btn-lg w-100">
                Update Password
            </button>

            <div class="text-center mt-4">
                <a href="login.php">&larr; Back to Login</a>
            </div>
        </form>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>
$(document).ready(function() {
    $('#changePasswordForm').on('submit', function(e) {
        e.preventDefault();
        const newPass = $('#newPassword').val();
        const confirmPass = $('#confirmPassword').val();

        if (newPass !== confirmPass) {
            alert('Passwords do not match!');
            return;
        }
        if (newPass.length < 8) {
            alert('Password must be at least 8 characters long.');
            return;
        }

        alert('Password successfully updated!');
        window.location.href = 'login.php';
    });
});
</script>
</body>
</html>