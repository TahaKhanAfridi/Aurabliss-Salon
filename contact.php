<?php
session_start();
require_once __DIR__ . "/db.php";

$success = "";
$error = "";

// PREVENT DOUBLE SUBMIT
if (isset($_POST['send'])) {

    if (isset($_SESSION['submitted'])) {
        header("Location: contact.php");
        exit;
    }

    $_SESSION['submitted'] = true;

    $name    = mysqli_real_escape_string($conn, $_POST['name']);
    $email   = mysqli_real_escape_string($conn, $_POST['email']);
    $subject = mysqli_real_escape_string($conn, $_POST['subject']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);

    if ($name && $email && $subject && $message) {

        $sql = "INSERT INTO contact_messages (name,email,subject,message)
                VALUES ('$name','$email','$subject','$message')";

        if (mysqli_query($conn, $sql)) {
            header("Location: contact.php?success=1");
            exit;
        }
    }
}

if (isset($_GET['success'])) {
    unset($_SESSION['submitted']); // allow next submit
    
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - AuraBliss Salon</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;1,400&family=Montserrat:wght@300;400;600&display=swap" rel="stylesheet">
</head>
<style> 
    /* Color Palette */
:root {
    --bg-cream: #fdf8f2;      /* Soft warm cream background */
    --gold-deep: #c5a059;     /* Signature gold */
    --gold-light: #e2c285;    /* Light gold for hover */
    --text-brown: #4a4238;    /* Elegant dark brown instead of harsh black */
    --white: #ffffff;
}

body {
    margin: 0;
    font-family: 'Montserrat', sans-serif;
    background-color: var(--bg-cream);
    color: var(--text-brown);
}
      /* .btn-gold-nav {
    border: 2px solid var(--gold-deep);
    padding: 10px 20px;
    border-radius: 0px;
        color: var(--gold-deep) !important
      } */

* {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Montserrat', sans-serif;
            background-color: #E6D3B3;
            color:#E6D3B3;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
/* Header Styles */
        header {
            background-color: #f5f0e8;
            box-shadow: 0 4px 20px rgba(230, 211, 179);
            position: sticky;
            top: 0;
            z-index: 1000;
            padding: 0 5%;
        }
        
        .header-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 0;
            max-width: 1400px;
            margin: 0 auto;
        }
        
        .logo-container {
            display: flex;
            align-items: center;
        }
        
        .logo-icon {
            color: #d4af84;
            font-size: 2.2rem;
            margin-right: 15px;
        }
        
        .brand-name {
            font-family: 'Dancing Script', cursive;
            font-size: 2.8rem;
            font-weight: 700;
            color: #8a6d46;
            text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.1);
            letter-spacing: 0.5px;
        }
        
        .brand-tagline {
            font-family: 'Playfair Display', serif;
            font-size: 0.9rem;
            color: #a08662;
            letter-spacing: 2px;
            margin-top: -5px;
        }
        
        nav ul {
            display: flex;
            list-style: none;
        }
        
        nav ul li {
            margin-left: 30px;
        }
        
        nav ul li a {
            text-decoration: none;
            color: #5d5d5d;
            font-weight: 500;
            font-size: 1.05rem;
            transition: color 0.3s;
            position: relative;
            padding: 5px 0;
        }
        
        nav ul li a:hover {
            color: #d4af84;
        }
        
        nav ul li a::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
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
            padding: 12px 28px;
            border-radius: 30px;
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s;
            box-shadow: 0 4px 12px rgba(212, 175, 132, 0.3);
        }
        
        .book-btn:hover {
            background-color: #c19a6b;
            transform: translateY(-2px);
            box-shadow: white
        }
        
        .mobile-menu-btn {
            display: none;
            font-size: 1.8rem;
            color: #8a6d46;
            cursor: pointer;
        }

/* Locations Section */
.locations-area { padding: 100px 6%; text-align: center; }
.main-title { font-family: 'Playfair Display', serif; font-size: 3rem; color: var(--text-brown); }

.location-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 40px; margin-top: 50px; }

.arch-frame {
    width: 100%;
    height: 450px;
    border-radius: 250px 250px 0 0; /* The Arch shape from your photo */
    overflow: hidden;
    border: 8px solid var(--white);
    box-shadow: 0 15px 35px rgba(0,0,0,0.05);
    margin-bottom: 25px;
}

.arch-frame img { width: 100%; height: 100%; object-fit: cover; }

.city-tag { color: var(--gold-deep); font-size: 13px; letter-spacing: 3px; margin-bottom: 10px; }
.branch-card h3 { font-family: 'Playfair Display', serif; font-size: 1.4rem; margin: 10px 0; }
.map-link { color: var(--gold-deep); font-size: 12px; font-weight: bold; text-decoration: none; border-bottom: 1px solid var(--gold-deep); }

/* Form Section - Clean & Elegant */
.contact-form-section { background: var(--white); padding: 100px 6%; margin: 50px 0; }
.form-wrapper { max-width: 900px; margin: 0 auto; text-align: center; }
.form-title { font-family: 'Playfair Display', serif; font-size: 3.5rem; margin-bottom: 50px; }

.input-row { display: flex; gap: 20px; }
.gold-input {
    width: 100%;
    padding: 18px;
    margin-bottom: 20px;
    border: 1px solid #eee;
    background: var(--bg-cream);
    font-family: inherit;
    outline: none;
    transition: 0.3s;
}

.gold-input:focus { border-color: var(--gold-deep); }

.btn-send {
    background: var(--text-brown);
    color: var(--white);
    padding: 20px 60px;
    border: none;
    font-size: 14px;
    font-weight: bold;
    letter-spacing: 2px;
    cursor: pointer;
    transition: 0.3s;
}

.btn-send:hover { background: var(--gold-deep); }

/* Footer Styles */
        footer {
            background-color: #2a2a2a;
            color: #e0e0e0;
            padding: 60px 5% 30px;
            margin-top: auto;
        }
        
        .footer-container {
            max-width: 1400px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 40px;
            margin-bottom: 40px;
        }
        
        .footer-logo {
            font-family: 'Dancing Script', cursive;
            font-size: 2.5rem;
            color: #d4af84;
            margin-bottom: 15px;
            display: block;
        }
        
        .footer-tagline {
            font-family: 'Playfair Display', serif;
            color: #a08662;
            letter-spacing: 1.5px;
            font-size: 0.9rem;
            margin-bottom: 20px;
        }
        
        .footer-about {
            font-size: 0.95rem;
            line-height: 1.6;
            color: #b0b0b0;
            margin-bottom: 25px;
        }
        
        .footer-heading {
            font-family: 'Playfair Display', serif;
            color: #d4af84;
            font-size: 1.3rem;
            margin-bottom: 20px;
            position: relative;
            padding-bottom: 10px;
        }
        
        .footer-heading::after {
            content: '';
            position: absolute;
            width: 50px;
            height: 2px;
            background: #d4af84;
            left: 0;
            bottom: 0;
        }
        
        .footer-links ul {
            list-style: none;
        }
        
        .footer-links ul li {
            margin-bottom: 12px;
        }
        
        .footer-links ul li a {
            color: #b0b0b0;
            text-decoration: none;
            transition: color 0.3s;
        }
        
        .footer-links ul li a:hover {
            color: #d4af84;
            padding-left: 5px;
        }
        
        .contact-info p {
            margin-bottom: 15px;
            display: flex;
            align-items: flex-start;
        }
        
        .contact-info i {
            color: #d4af84;
            margin-right: 12px;
            margin-top: 3px;
        }
        
        .social-icons {
            display: flex;
            margin-top: 20px;
        }
        
        .social-icons a {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            background-color: #3a3a3a;
            color: #d4af84;
            border-radius: 50%;
            margin-right: 15px;
            text-decoration: none;
            transition: all 0.3s;
        }
        
        .social-icons a:hover {
            background-color: #d4af84;
            color: #2a2a2a;
            transform: translateY(-3px);
        }
        
        .copyright {
            text-align: center;
            padding-top: 30px;
            border-top: 1px solid #3a3a3a;
            color: #b0b0b0;
            font-size: 0.9rem;
        }
        
        /* Responsive Design */
        @media (max-width: 992px) {
            .header-container {
                flex-wrap: wrap;
            }
            
            nav {
                order: 3;
                width: 100%;
                margin-top: 20px;
                display: none;
            }
            
            nav.active {
                display: block;
            }
            
            nav ul {
                flex-direction: column;
            }
            
            nav ul li {
                margin: 0 0 15px 0;
            }
            
            .mobile-menu-btn {
                display: block;
            }
            
            .hero-title {
                font-size: 2.5rem;
            }
        }
        
        @media (max-width: 768px) {
            .brand-name {
                font-size: 2.2rem;
            }
            
            .hero-title {
                font-size: 2rem;
            }
            
            .footer-container {
                grid-template-columns: 1fr;
                gap: 30px;
            }
        }
</style>
 <!-- Header Section -->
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

     <section class="locations-area">
        <h2 class="main-title">Our Locations</h2>
        <p class="sub-text">Experience luxury at our premium branches</p>
        
        <div class="location-grid">
            <div class="branch-card">
                <div class="arch-frame">
                    <img src="images/1.jpeg" alt="Interior">
                </div>
                <h4 class="city-tag">KARACHI</h4>
                <h3>NORTH NAZIMABAD BRANCH</h3>
                <p>Shop #1 Plot # B-74 Block L North<br>Nazimabad Karachi</p>
                <a href="#" class="map-link">FIND US ON MAP ></a>
            </div>

            <div class="branch-card">
                <div class="arch-frame">
                    <img src="images/2.jpeg" alt="Interior">
                </div>
                <h4 class="city-tag">KARACHI</h4>
                <h3>TARIQ ROAD BRANCH</h3>
                <p>Shop #2 Dilkusha & Gohar Residency<br>Main Tariq Road, Karachi</p>
                <a href="#" class="map-link">FIND US ON MAP ></a>
            </div>

            <div class="branch-card">
                <div class="arch-frame">
                    <img src="images/3.jpeg" alt="Interior">
                </div>
                <h4 class="city-tag">HYDERABAD</h4>
                <h3>HYDERABAD BRANCH</h3>
                <p>Plot No. B/1-54, Ground Floor<br>Main Auto Bhan Road, Hyderabad</p>
                <a href="#" class="map-link">FIND US ON MAP ></a>
            </div>
        </div>
    </section>

    <section class="contact-form-section">
        <div class="form-wrapper">
            <h2 class="form-title">Get In Touch</h2>
            <form>
                <div class="input-row">
                    <input type="text" placeholder="Name" class="gold-input">
                    <input type="email" placeholder="Email" class="gold-input">
                </div>
                <input type="text" placeholder="Subjects" class="gold-input">
                <textarea placeholder="Message" rows="6" class="gold-input"></textarea>
                <button type="submit" class="btn-send">SEND MESSAGE</button>
            </form>
        </div>
    </section>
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
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
    <script>
        // Mobile menu toggle
        document.getElementById('mobileMenuBtn').addEventListener('click', function() {
            const nav = document.getElementById('mainNav');
            nav.classList.toggle('active');
            
            // Change icon
            const icon = this.querySelector('i');
            if (icon.classList.contains('fa-bars')) {
                icon.classList.remove('fa-bars');
                icon.classList.add('fa-times');
            } else {
                icon.classList.remove('fa-times');
                icon.classList.add('fa-bars');
            }
        });
        
        // Smooth scrolling for anchor links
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
                    
                    // Close mobile menu if open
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
        
        // Book button functionality
        document.querySelectorAll('.book-btn').forEach(button => {
            button.addEventListener('click', function() {
                alert('Thank you for choosing Shohreh Beauty Salon! Our booking system is currently under development. Please call us at (123) 456-7890 to schedule your appointment.');
            });
        });
    </script>
    </div>
</body>
</html>