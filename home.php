<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AuraBliss salon - Home</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@400;700&family=Playfair+Display:wght@400;700&family=Montserrat:wght@300;400;500&display=swap" rel="stylesheet">
</head>
<body>
    <style>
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
            margin:0;
          
        }
        .main-content{
   flex:1;
        }
/* Header Styles */
        header {
            background-color: #f5f0e8;
            box-shadow: 0 4px 20px rgba(230, 211, 179);
            position: sticky;
            top: 0;
            z-index: 1000;
            padding: 0 ;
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
        /* Hero Section Styles */
.hero-slider {
    position: relative;
    width: 100%;
    height: 100vh; /* Full screen height */
    overflow: hidden;
    background-color: #fdf8f2; /* Cream Theme Base */
}

.slides-wrapper {
    width: 100%;
    height: 100%;
}

.slide {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-size: cover;
    background-position: center;
    opacity: 0;
    transition: opacity 1.5s ease-in-out;
    display: flex;
    align-items: center;
    padding-left: 10%;
}

.slide.active {
    opacity: 1;
    z-index: 10;
}

/* POP-UP ANIMATION FROM LEFT */
.pop-up {
    opacity: 0;
    transform: translateX(-100px); /* Starts 100px from left */
    transition: all 1s ease-out;
    color: white;
    font-family: 'Playfair Display', serif;
}

.slide.active .pop-up {
    opacity: 1;
    transform: translateX(0); /* Pops to normal position */
}

/* Delays for smooth appearance */
.delay-1 { transition-delay: 0.4s; }
.delay-2 { transition-delay: 0.8s; }

/* Text Content Styling */
.hero-text-box h1 {
    font-size: 4.5rem;
    margin-bottom: 15px;
    line-height: 1.1;
    text-shadow: 2px 2px 10px rgba(0,0,0,0.3);
}

.hero-text-box p {
    font-size: 1.3rem;
    margin-bottom: 30px;
    font-family: 'Montserrat', sans-serif;
}

/* Gold Button Style */
.btn-hero {
    display: inline-block;
    padding: 15px 40px;
    background: #c5a059; /* Your Gold Theme */
    color: white;
    text-decoration: none;
    font-weight: bold;
    letter-spacing: 2px;
    border-radius: 2px;
    transition: 0.3s;
}

.btn-hero:hover {
    background: white;
    color: #c5a059;
}
/* Section 2 Styling */
.locations-section {
    padding: 100px 5%;
    background-color: #fdf8f2; /* Cream Theme Background */
    text-align: center;
}

.gold-subtitle {
    color: #c5a059; /* Your Gold Theme */
    font-size: 14px;
    letter-spacing: 4px;
    font-weight: 700;
    display: block;
    margin-bottom: 10px;
}

.section-main-title {
    font-family: 'Playfair Display', serif;
    font-size: 40px;
    color: #4a4238; /* Dark Brown Theme */
    margin-bottom: 60px;
}

.locations-grid {
    display: flex;
    justify-content: center;
    gap: 40px;
    flex-wrap: wrap;
}

.location-item {
    flex: 1;
    max-width: 450px;
    background: transparent;
    transition: transform 0.3s ease;
}

.location-item:hover {
    transform: translateY(-10px);
}

/* THE ARCHED IMAGE EFFECT */
.arch-frame {
    width: 100%;
    height: 550px;
    border-radius: 250px 250px 0 0; /* Arched Shape */
    overflow: hidden;
    border: 8px solid white; /* Clean white border around image */
    box-shadow: 0 15px 35px rgba(0,0,0,0.1);
    margin-bottom: 30px;
}

.arch-frame img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.city-name {
    color: #c5a059;
    letter-spacing: 3px;
    font-size: 13px;
    margin-bottom: 5px;
}

.branch-name {
    font-family: 'Playfair Display', serif;
    font-size: 26px;
    color: #333;
    margin-bottom: 15px;
}

.address {
    font-size: 15px;
    color: #666;
    line-height: 1.6;
    margin-bottom: 20px;
}

.view-map {
    font-size: 12px;
    font-weight: bold;
    color: #333;
    text-decoration: none;
    border-bottom: 1px solid #c5a059;
    padding-bottom: 5px;
    transition: 0.3s;
}

.view-map:hover {
    color: #c5a059;
}
/* Section 3 Styling */
.services-section {
    padding: 100px 8%;
    background-color: #ffffff; /* Contrast with Section 2 cream */
    text-align: center;
}

.services-grid {
    display: flex;
    justify-content: center;
    gap: 30px;
    flex-wrap: wrap;
    margin-top: 50px;
}

.service-card {
    flex: 1;
    min-width: 300px;
    max-width: 380px;
    background: #fdf8f2; /* Cream Theme */
    border: 1px solid #eee;
    transition: all 0.4s ease;
    text-align: left;
}

.service-card:hover {
    box-shadow: 0 20px 40px rgba(0,0,0,0.08);
    transform: translateY(-10px);
}

.service-img-box {
    width: 100%;
    height: 300px;
    overflow: hidden;
}

.service-img-box img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: 0.5s;
}

.service-card:hover .service-img-box img {
    transform: scale(1.1);
}

.service-details {
    padding: 30px;
}

.service-details h3 {
    font-family: 'Playfair Display', serif;
    font-size: 22px;
    color: #4a4238; /* Dark Brown */
    margin-bottom: 15px;
}

.service-details p {
    font-size: 14px;
    color: #666;
    line-height: 1.6;
    margin-bottom: 25px;
}

.read-more {
    font-size: 12px;
    font-weight: bold;
    color: #c5a059; /* Gold Theme */
    text-decoration: none;
    letter-spacing: 2px;
    border-bottom: 2px solid #c5a059;
    padding-bottom: 3px;
    transition: 0.3s;
}

.read-more:hover {
    color: #4a4238;
    border-color: #4a4238;
}
/* Section 4 Styling */
.gallery-section {
    padding: 80px 5%;
    background-color: #fdf8f2; /* Cream Theme */
    text-align: center;
}

.gallery-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
    margin-top: 40px;
}

.gallery-item {
    position: relative;
    height: 350px;
    overflow: hidden; /* Image bahar na nikle zoom hote waqt */
    border-radius: 10px;
    cursor: pointer;
}

.gallery-item img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.6s ease; /* Smooth Zoom */
}

/* THE HOVER EFFECT */
.gallery-item:hover img {
    transform: scale(1.15); /* Image zoom hogi */
}

/* Gold Overlay that appears on Hover */
.overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(197, 160, 89, 0.6); /* Gold color with transparency */
    display: flex;
    justify-content: center;
    align-items: center;
    opacity: 0; /* Shuru mein nazar nahi aayega */
    transition: opacity 0.4s ease;
}

.gallery-item:hover .overlay {
    opacity: 1; /* Cursor rakhne par dikhega */
}

.overlay-text {
    color: white;
    font-family: 'Playfair Display', serif;
    font-size: 20px;
    letter-spacing: 2px;
    font-weight: bold;
    border: 2px solid white;
    padding: 10px 20px;
    transform: translateY(20px);
    transition: transform 0.4s ease;
}

.gallery-item:hover .overlay-text {
    transform: translateY(0); /* Text niche se upar slide hoga */
}
/* Section 5 Styling */
.shohreh-footer {
    width: 100%;
    min-height: 600px;

    background-image: url('image_a92fa5.jpg');
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;

    /* Footer content alignment */
    display: flex;
    justify-content: center;
    align-items: center;
}

/* Glassmorphism Effect for the center card */
.newsletter-card {
    background: rgba(255, 255, 255, 0.8); /* Semi-transparent white */
    backdrop-filter: blur(12px); /* Blur effect for glass look */
    max-width: 800px;
    margin: 0 auto;
    padding: 60px 40px;
    border: 1px solid rgba(255, 255, 255, 0.4);
    box-shadow: 0 15px 35px rgba(0,0,0,0.1);
    text-align: center;
}

.label-gold {
    color: #c5a059; /* Salon Gold */
    font-size: 12px;
    letter-spacing: 5px;
    font-weight: bold;
    display: block;
    margin-bottom: 20px;
}

.footer-heading {
    font-family: 'Playfair Display', serif;
    font-size: 34px;
    color: #4a4238; /* Dark Brown */
    line-height: 1.3;
    margin-bottom: 30px;
}

/* Newsletter Input Styling */
.newsletter-form {
    display: flex;
    justify-content: center;
    gap: 10px;
    margin-bottom: 30px;
}

.newsletter-form input {
    padding: 12px 20px;
    width: 300px;
    border: 1px solid #ddd;
    outline: none;
}

.newsletter-form button {
    padding: 12px 30px;
    background: #c5a059;
    color: white;
    border: none;
    font-weight: bold;
    cursor: pointer;
    transition: 0.3s;
}

.newsletter-form button:hover {
    background: #4a4238;
}
/* Container Styling */
.salon-intro-section {
    padding: 100px 8%;
    background-color: #fdf8f2; /* Cream Theme */
    display: flex;
    align-items: center;
}

.intro-container {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 80px;
    align-items: center;
}

/* LEFT SIDE: Image Styling */
.intro-image-area {
    position: relative;
}

.arch-wrapper {
    width: 100%;
    max-width: 400px;
    height: 550px;
    border-radius: 200px 200px 0 0; /* Arched Shape */
    overflow: hidden;
    border: 10px solid #fff;
    box-shadow: 0 20px 40px rgba(0,0,0,0.1);
}

.main-arch-img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

/* Small Floating Circle Image */
.floating-circle {
    position: absolute;
    bottom: -30px;
    right: -30px;
    width: 180px;
    height: 180px;
    border-radius: 50%; /* Circle Shape */
    overflow: hidden;
    border: 8px solid #c5a059; /* Gold Border */
    box-shadow: 0 10px 30px rgba(0,0,0,0.2);
    z-index: 5;
}

.floating-circle img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

/* RIGHT SIDE: Text Styling */
.gold-subtitle {
    color: #c5a059; /* Gold Theme */
    font-size: 13px;
    letter-spacing: 4px;
    font-weight: 700;
    display: block;
    margin-bottom: 15px;
}

.main-heading {
    font-family: 'Playfair Display', serif;
    font-size: 42px;
    color: #4a4238; /* Dark Brown */
    line-height: 1.2;
    margin-bottom: 25px;
}

.description {
    color: #666;
    line-height: 1.8;
    margin-bottom: 30px;
}

.feature-list {
    list-style: none;
    padding: 0;
    margin-bottom: 40px;
}

.feature-list li {
    margin-bottom: 12px;
    font-weight: 600;
    color: #333;
    display: flex;
    align-items: center;
}

.dot {
    height: 8px;
    width: 8px;
    background-color: #c5a059;
    border-radius: 50%;
    margin-right: 15px;
}

.gold-btn {
    display: inline-block;
    padding: 15px 40px;
    background-color: #c5a059;
    color: #fff;
    text-decoration: none;
    font-weight: bold;
    letter-spacing: 1px;
    transition: 0.3s;
}

.gold-btn:hover {
    background-color: #4a4238;
}

/* Responsive for Mobile */
@media (max-width: 992px) {
    .intro-container {
        grid-template-columns: 1fr;
        text-align: center;
    }
    .arch-wrapper { margin: 0 auto; }
    .feature-list li { justify-content: center; }
}
/* Gallery Section Base */
.aesthetic-gallery {
    padding: 80px 5%;
    background-color: #fdf8f2; /* Aapki Cream Theme */
    text-align: center;
}

.gallery-layout {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 30px;
    margin-top: 50px;
}

/* Image Box with Initial Arched Shape */
.gallery-box {
    position: relative;
    height: 450px;
    overflow: hidden;
    cursor: pointer;
    /* Shuru mein sirf ooper se round (Arched) */
    border-radius: 200px 200px 0 0; 
    border: 5px solid white;
    box-shadow: 0 10px 30px rgba(0,0,0,0.05);
    transition: all 0.6s cubic-bezier(0.4, 0, 0.2, 1); /* Smooth Transition */
}

.gallery-box img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.8s ease;
}

/* HOVER EFFECT: Full Round & Zoom */
.gallery-box:hover {
    /* Neeche wali side bhi round ho jayegi */
    border-radius: 200px; 
    border-color: #c5a059; /* Gold Border on hover */
    transform: translateY(-10px);
}

.gallery-box:hover img {
    transform: scale(1.1); /* Zoom effect */
}

/* Overlay Text Styling */
.image-title {
    position: absolute;
    bottom: 0;
    width: 100%;
    background: rgba(74, 66, 56, 0.7); /* Dark Brown with transparency */
    color: white;
    padding: 15px 0;
    font-family: 'Playfair Display', serif;
    font-size: 18px;
    opacity: 0;
    transition: 0.4s;
}

.gallery-box:hover .image-title {
    opacity: 1;
    bottom: 20px; /* Thora ooper slide hoga */
}

/* Gold Subtitle Styling */
.gold-subtitle {
    color: #c5a059;
    letter-spacing: 4px;
    font-weight: bold;
    font-size: 12px;
}

.main-heading {
    font-family: 'Playfair Display', serif;
    font-size: 38px;
    color: #4a4238;
    margin-top: 10px;
}
/* Base Section Styling */
.provide-section {
    padding: 100px 8%;
    background-color: #ffffff; /* Clean White Background as per pic */
}

.provide-flex {
    display: flex;
    align-items: center;
    gap: 50px;
    flex-wrap: wrap;
}

.provide-content {
    flex: 1;
    min-width: 400px;
}

/* Text Details */
.gold-subtitle {
    color: #c5a059; /* Your Gold Theme */
    font-size: 13px;
    letter-spacing: 3px;
    font-weight: bold;
    display: block;
    margin-bottom: 10px;
}

.main-heading {
    font-family: 'Playfair Display', serif;
    font-size: 42px;
    color: #333;
    line-height: 1.2;
    margin-bottom: 50px;
}

/* Features Grid */
.features-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 40px;
}

.feature-item {
    display: flex;
    gap: 15px;
    padding-bottom: 20px;
    border-bottom: 1px solid #eee; /* Clean divider */
}

.icon-box {
    font-size: 24px;
    background: #fdf8f2;
    width: 60px;
    height: 60px;
    display: flex;
    justify-content: center;
    align-items: center;
    border-radius: 50%;
    color: #c5a059;
}

.feat-text h3 {
    font-size: 18px;
    margin-bottom: 5px;
    color: #333;
}

.feat-text p {
    font-size: 14px;
    color: #777;
    line-height: 1.5;
}

/* IMAGE SECTION WITH DYNAMIC HOVER */
.provide-image-area {
    flex: 1;
    display: flex;
    justify-content: center;
}

.arched-frame {
    width: 100%;
    max-width: 450px;
    height: 550px;
    overflow: hidden;
    position: relative;
    /* Initial Arched Shape (Pic ki tarah) */
    border-radius: 250px 250px 0 0; 
    border: 1px solid #ddd;
    transition: all 0.7s cubic-bezier(0.4, 0, 0.2, 1);
    cursor: pointer;
}

.arched-frame img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.7s ease;
}

/* HOVER EFFECT: Straight side turns round */
.arched-frame:hover {
    border-radius: 250px; /* Neeche se bhi round ho jayegi */
    border-color: #c5a059;
    box-shadow: 0 20px 40px rgba(197, 160, 89, 0.2);
}

.arched-frame:hover img {
    transform: scale(1.1); /* Halka sa zoom */
}

/* Responsive */
@media (max-width: 768px) {
    .features-grid { grid-template-columns: 1fr; }
    .provide-flex { flex-direction: column; text-align: center; }
}
/* Leaders Section Styling */
.leaders-section {
    padding: 80px 5%;
    background-color: #ffffff; /* Clean white background as per h7.png */
    text-align: center;
}

.leaders-section .gold-subtitle {
    color: #c5a059; /* Your Gold Theme */
    font-size: 13px;
    letter-spacing: 3px;
    font-weight: bold;
    display: block;
    margin-bottom: 10px;
}

.leaders-section .main-heading {
    font-family: 'Playfair Display', serif;
    font-size: 40px;
    color: #4a4238; /* Dark Brown/Charcoal */
    line-height: 1.2;
    margin-bottom: 60px;
}

/* Grid Layout */
.leaders-grid {
    display: flex;
    justify-content: center;
    gap: 50px;
    flex-wrap: wrap;
}

.leader-card {
    flex: 1;
    max-width: 350px;
    transition: transform 0.3s ease;
}

/* EXACT OVAL IMAGE SHAPE */
.leader-image-wrapper {
    width: 100%;
    aspect-ratio: 4 / 5; /* Professional portrait ratio */
    border-radius: 200px 200px 200px 200px; /* Perfect Oval shape from h7.png */
    overflow: hidden;
    margin-bottom: 25px;
    border: 1px solid #eee;
    background-color: #fdf8f2; /* Light cream base */
}

.leader-image-wrapper img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.5s ease;
}

/* HOVER EFFECT */
.leader-card:hover .leader-image-wrapper img {
    transform: scale(1.08); /* Smooth zoom */
}

.leader-card:hover h3 {
    color: #c5a059; /* Name turns gold on hover */
}

/* Typography for Names */
.leader-info h3 {
    font-family: 'Playfair Display', serif;
    font-size: 24px;
    color: #333;
    margin-bottom: 5px;
    transition: 0.3s;
}

.leader-info p {
    font-size: 14px;
    color: #888;
    letter-spacing: 1px;
    text-transform: capitalize;
}

/* Responsive */
@media (max-width: 768px) {
    .leaders-grid {
        flex-direction: column;
        align-items: center;
    }
    .leader-card {
        margin-bottom: 40px;
    }
}
.testimonial-section {
    padding: 100px 0;
    background-color: #ffffff;
    overflow: hidden;
}

.top-content {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0 8%;
    margin-bottom: 60px;
    position: relative;
}

/* IMAGE SHAPES FROM h8.jpg */
.side-img {
    width: 300px;
    height: 400px;
    overflow: hidden;
    transition: all 0.6s ease;
    cursor: pointer;
}

.left-img {
    border-radius: 200px 200px 200px 0; /* Corner arched shape */
}

.right-img {
    border-radius: 200px 200px 0 200px; /* Opposite arched shape */
    margin-top: 80px; /* Offset like in h8.jpg */
}

.side-img img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: 0.6s;
}

/* HOVER EFFECT: Turns into full Oval */
.side-img:hover {
    border-radius: 200px;
    border: 2px solid #c5a059;
}

.side-img:hover img {
    transform: scale(1.1);
}

.center-text { text-align: left; flex: 1; padding: 0 50px; }

/* REVIEWS SCROLLING ANIMATION */
.reviews-ticker {
    width: 100%;
    border-top: 1px solid #f1f1f1;
    padding-top: 40px;
}

.ticker-track {
    display: flex;
    gap: 50px;
    animation: scrollText 25s linear infinite; /* Comments chaltay rahain gay */
}

@keyframes scrollText {
    0% { transform: translateX(0); }
    100% { transform: translateX(-100%); }
}

.review-item {
    min-width: 350px;
    padding: 20px;
}

.quote-mark {
    color: #c5a059;
    font-size: 40px;
    font-family: serif;
    display: block;
    line-height: 1;
}

.review-item p {
    font-size: 15px;
    color: #555;
    margin: 10px 0 20px 0;
}

.client-meta { display: flex; align-items: center; gap: 15px; }

.client-icon {
    width: 40px;
    height: 40px;
    background: #fdf8f2;
    border-radius: 50%;
    display: flex;
    justify-content: center;
    align-items: center;
    font-size: 20px;
}

.meta-text strong { display: block; font-size: 14px; color: #333; }
.meta-text span { font-size: 12px; color: #999; }

/* Section Styling */
.location-hours-section {
    padding: 100px 8%;
    background-color: #fdf8f2; /* Cream Theme */
}

.location-flex {
    display: flex;
    align-items: center;
    gap: 80px;
    flex-wrap: wrap;
}

/* LEFT SIDE: CIRCLE IMAGE */
.location-image-area {
    flex: 1;
    display: flex;
    justify-content: center;
    position: relative;
}

.circle-frame {
    width: 450px;
    height: 450px;
    border-radius: 50%;
    border: 2px solid #c5a059; /* Gold Border from h9.png */
    padding: 15px; /* Space between border and image */
    overflow: hidden;
    transition: all 0.5s ease;
    cursor: pointer;
}

.circle-frame img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    border-radius: 50%;
    transition: transform 0.6s ease;
}

/* HOVER EFFECT */
.circle-frame:hover {
    box-shadow: 0 0 30px rgba(197, 160, 89, 0.4);
    transform: scale(1.02);
}

.circle-frame:hover img {
    transform: scale(1.1);
}

/* RIGHT SIDE: CONTENT */
.location-content {
    flex: 1;
    min-width: 400px;
}

.location-content .gold-subtitle {
    color: #c5a059;
    font-size: 12px;
    letter-spacing: 3px;
    font-weight: bold;
    display: block;
    margin-bottom: 15px;
}

.location-content .main-heading {
    font-family: 'Playfair Display', serif;
    font-size: 42px;
    color: #333;
    line-height: 1.2;
    margin-bottom: 25px;
}

.location-content .description {
    font-size: 15px;
    color: #666;
    line-height: 1.8;
    margin-bottom: 40px;
}

/* STATS GRID from h9.png */
.stats-grid {
    display: flex;
    gap: 60px;
    margin-bottom: 40px;
}

.stat-number {
    display: block;
    font-size: 48px;
    font-family: 'Playfair Display', serif;
    color: #c5a059; /* Gold Theme */
    font-weight: bold;
}

.stat-label {
    font-size: 14px;
    color: #888;
    text-transform: capitalize;
}

/* BUTTON STYLE */
.location-btn {
    display: inline-block;
    padding: 12px 30px;
    border: 1px solid #333;
    color: #333;
    text-decoration: none;
    font-size: 12px;
    font-weight: bold;
    letter-spacing: 2px;
    transition: 0.3s;
} 

.location-btn:hover {
    background: #333;
    color: #fff; */
}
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
    <body class="salon-theme"></body>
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
                    <li><a href="calander.php"><i class=></i> Calendar</a></li>
                    <li><a href="contact.php"><i class=></i> Contact Us</a></li>
                    <li><a href="feedback.php"><i class=></i> FeedBack</a></li>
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
    <div class="main-content">
        
    <section class="hero-slider">
    <div class="slides-wrapper">
        <div class="slide active" style="background-image: url('images/img1.jpeg')">
            <div class="hero-text-box">
                <h1 class="pop-up">Model Party <br> Makeup</h1>
                <p class="pop-up delay-1">Step into a world of timeless beauty</p>
                <a href="#" class="btn-hero pop-up delay-2">VIEW MORE</a>
            </div>
        </div>
        
        <div class="slide" style="background-image: url('images/img2.jpeg')">
            <div class="hero-text-box">
                <h1 class="pop-up">Royal Bridal <br> Make up</h1>
                <p class="pop-up delay-1">Enhance your natural beauty with us</p>
                <a href="#" class="btn-hero pop-up delay-2">VIEW MORE</a>
            </div>
        </div>
    </div>
</section>
<section class="locations-section">
    <div class="container">
        <span class="gold-subtitle">OUR BRANCHES</span>
        <h2 class="section-main-title">Experience Excellence Near You</h2>

        <div class="locations-grid">
            <div class="location-item">
                <div class="arch-frame">
                    <img src="images/img3.jpeg" alt="Interior View">
                </div>
                <div class="location-info">
                    <h4 class="city-name">KARACHI</h4>
                    <h3 class="branch-name">JOHAR BRANCH</h3>
                    <p class="address">C-104, Block 15 Gulistan-e-Johar, Karachi</p>
                    <a href="#" class="view-map">GET DIRECTIONS</a>
                </div>
            </div>

            <div class="location-item">
                <div class="arch-frame">
                    <img src="images/img4.jpeg" alt="Interior View">
                </div>
                <div class="location-info">
                    <h4 class="city-name">LAHORE</h4>
                    <h3 class="branch-name">GULBERG BRANCH</h3>
                    <p class="address">House # 82 - Block B2, Gulberg III, Lahore</p>
                    <a href="#" class="view-map">GET DIRECTIONS</a>
                </div>
            </div>
        </div>
    </div>
</section>
<section class="services-section">
    <div class="container">
        <span class="gold-subtitle">OUR SERVICES</span>
        <h2 class="section-main-title">Premium Beauty Treatments</h2>

        <div class="services-grid">
            <div class="service-card">
                <div class="service-img-box">
                    <img src="images//img5.jpeg" alt="Makeup Services">
                </div>
                <div class="service-details">
                    <h3>Bridal & Party Makeup</h3>
                    <p>Expert makeup services for your special day, ranging from royal bridal looks to elegant party makeup.</p>
                    <a href="#" class="read-more">EXPLORE MORE</a>
                </div>
            </div>

            <div class="service-card">
                <div class="service-img-box">
                    <img src="images/img6.jpeg" alt="Hair Services">
                </div>
                <div class="service-details">
                    <h3>Hair Styling & Care</h3>
                    <p>Transform your hair with our professional styling, coloring, and deep conditioning treatments.</p>
                    <a href="#" class="read-more">EXPLORE MORE</a>
                </div>
            </div>

            <div class="service-card">
                <div class="service-img-box">
                    <img src="images/img7.jpeg" alt="Skin Care">
                </div>
                <div class="service-details">
                    <h3>Skin & Wellness</h3>
                    <p>Rejuvenate your skin with our premium facials and wellness treatments designed for a glowing look.</p>
                    <a href="#" class="read-more">EXPLORE MORE</a>
                </div>
            </div>
        </div>
    </div>
</section>
<section class="gallery-section">
    <div class="container">
        <span class="gold-subtitle">OUR MASTERPIECES</span>
        <h2 class="section-main-title">Gallery & Portfolios</h2>

        <div class="gallery-grid">
            <div class="gallery-item">
                <img src="images/img8.jpeg" alt="Bridal Look">
                <div class="overlay">
                    <div class="overlay-text">BRIDAL MAKEUP</div>
                </div>
            </div>

            <div class="gallery-item">
                <img src="images/img9.jpeg" alt="Hair Style">
                <div class="overlay">
                    <div class="overlay-text">HAIR STYLING</div>
                </div>
            </div>

            <div class="gallery-item">
                <img src="images/img10.jpeg" alt="Nail Art">
                <div class="overlay">
                    <div class="overlay-text">NAIL ART</div>
                </div>
            </div>

            <div class="gallery-item">
                <img src="images/img11.jpeg" alt="Skin Care">
                <div class="overlay">
                    <div class="overlay-text">SKIN CARE</div>
                </div>
            </div>
        </div>
    </div>
    <section class="salon-intro-section">
    <div class="intro-container">
        <div class="intro-image-area">
            <div class="arch-wrapper">
                <img src="images/img12.jpeg" alt="Salon Interior" class="main-arch-img">
                <div class="floating-circle">
                    <img src="images/img13.jpeg" alt="Service Detail">
                </div>
            </div>
        </div>

        <div class="intro-text-area">
            <span class="gold-subtitle">ESTABLISHED 2026</span>
            <h2 class="main-heading">Redefining Elegance <br> At Shohreh Salon</h2>
            <p class="description">
                Step into a world where beauty meets luxury. Our expert team is dedicated 
                to providing you with the finest treatments, from royal bridal makeups 
                to rejuvenating skin therapies.
            </p>
            
            <ul class="feature-list">
                <li><span class="dot"></span> Professional Beauty Experts</li>
                <li><span class="dot"></span> Premium International Products</li>
                <li><span class="dot"></span> Relaxing & Luxury Environment</li>
            </ul>
            <a href="#" class="gold-btn">DISCOVER MORE</a>
        </div>
    </div>
</section>
<section class="aesthetic-gallery">
    <div class="container">
        <span class="gold-subtitle">OUR MASTERPIECES</span>
        <h2 class="main-heading">Expert Artistry</h2>
        
        <div class="gallery-layout">
            <div class="gallery-box">
                <img src="images/img14.jpeg" alt="Bridal Makeup">
                <div class="image-title">Skin Care</div>
            </div>
            
            <div class="gallery-box">
                <img src="images/img15.jpeg" alt="Interior">
                <div class="image-title">Body Waxing</div>
            </div>

             <div class="gallery-box">
                <img src="images/img16.jpeg" alt="Hair Style">
                <div class="image-title">Mehendi</div>
            </div>

            <div class="gallery-box">
                <img src="images/img17.jpeg" alt="Hair Style">
                <div class="image-title">Hair Styling</div>
            </div>
        </div>
    </div>
</section>
<section class="provide-section">
    <div class="container">
        <div class="provide-flex">
            
            <div class="provide-content">
                <span class="gold-subtitle">WHO WE OFFER</span>
                <h2 class="main-heading">What We Provide To <br> Our Customers</h2>

                <div class="features-grid">
                    <div class="feature-item">
                        <div class="icon-box">🏅</div>
                        <div class="feat-text">
                            <h3>Experts</h3>
                            <p>Our talented specialists are ready to share their secrets.</p>
                        </div>
                    </div>

                    <div class="feature-item">
                        <div class="icon-box">👍</div>
                        <div class="feat-text">
                            <h3>Reliable Products</h3>
                            <p>Trusted quality and desired results.</p>
                        </div>
                    </div>

                    <div class="feature-item">
                        <div class="icon-box">🎧</div>
                        <div class="feat-text">
                            <h3>Customer Service</h3>
                            <p>Exceptional customer service for personalized beauty experience.</p>
                        </div>
                    </div>

                    <div class="feature-item">
                        <div class="icon-box">🛒</div>
                        <div class="feat-text">
                            <h3>Luxury Lounge</h3>
                            <p>Experience luxury and elegance in our branches.</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="provide-image-area">
                <div class="arched-frame">
                    <img src="images/img18.jpeg" alt="Salon Service">
                </div>
            </div>

        </div>
    </div>
</section>
<section class="leaders-section">
    <div class="container">
        <span class="gold-subtitle">MEET OUR LEADERS</span>
        <h2 class="main-heading">Specialists With Many Years <br> Of Experience</h2>

        <div class="leaders-grid">
            <div class="leader-card">
                <div class="leader-image-wrapper">
                    <img src="images/img19.jpeg" alt="Ms. Sana Umair">
                </div>
                <div class="leader-info">
                    <h3>Ms. Sana Umair</h3>
                    <p>Founder</p>
                </div>
            </div>

            <div class="leader-card">
                <div class="leader-image-wrapper">
                    <img src="images/img20.jpeg" alt="Ms. Sara">
                </div>
                <div class="leader-info">
                    <h3>Ms. Sara</h3>
                    <p>Founder</p>
                </div>
            </div>
        </div>
    </div>
</section>
<section class="testimonial-section">
    <div class="top-content">
        <div class="side-img left-img">
            <img src="images/img21.jpeg" alt="Happy Client">
        </div>

        <div class="center-text">
            <span class="gold-subtitle">OUR HAPPY CLIENTS</span>
            <h2 class="main-heading">Here's What Our Satisfied <br> Clients Are Saying</h2>
        </div>

        <div class="side-img right-img">
            <img src="images/img22.jpeg" alt="Happy Client">
        </div>
    </div>

    <div class="reviews-ticker">
        <div class="ticker-track">
            <div class="review-item">
                <span class="quote-mark">“</span>
                <p>Best Experience ever! Too much satisfied with their services. Highly Recommended ❤️</p>
                <div class="client-meta">
                    <div class="client-icon">👤</div>
                    <div class="meta-text">
                        <strong>Maha Zaib</strong>
                        <span>Happy Customer</span>
                    </div>
                </div>
            </div>

            <div class="review-item">
                <span class="quote-mark">“</span>
                <p>I take service from their amazing experience and their staff are too cooperative and friendly.</p>
                <div class="client-meta">
                    <div class="client-icon">👤</div>
                    <div class="meta-text">
                        <strong>Khizra Usman</strong>
                        <span>Happy Customer</span>
                    </div>
                </div>
            </div>

            <div class="review-item">
                <span class="quote-mark">“</span>
                <p>Love the place, prices, ambiance and quality service n genuine product usage. Overall perfect package.</p>
                <div class="client-meta">
                    <div class="client-icon">👤</div>
                    <div class="meta-text">
                        <strong>Sana</strong>
                        <span>Happy Customer</span>
                    </div>
                </div>
            </div>

            </div>
    </div>
</section>
<section class="location-hours-section">
    <div class="container">
        <div class="location-flex">
            
            <div class="location-image-area">
                <div class="circle-frame">
                    <img src="images/img23.jpeg" alt="Shohreh Salon Interior">
                </div>
            </div>

            <div class="location-content">
                <span class="gold-subtitle">THE BEST STUDIO YOU CHOOSE</span>
                <h2 class="main-heading">We Will Change Your <br> Out Looks</h2>
                
                <p class="description">
                    We believe in delivering nothing but the best. Immerse yourself in a world 
                    of unparalleled beauty treatments and rejuvenation. Experience the epitome 
                    of excellence with us. Your pampering awaits.
                </p>

                <div class="stats-grid">
                    <div class="stat-item">
                        <span class="stat-number">10+</span>
                        <span class="stat-label">Years experience</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-number">1,000+</span>
                        <span class="stat-label">Happy clients</span>
                    </div>
                </div>

                <a href="#" class="location-btn">LOCATION & HOURS</a>
            </div>

        </div>
    </div>
</section>
    </div>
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
                alert('Thank you for choosing AuraBliss Salon! Our booking system is currently under development. Please call us at (123) 456-7890 to schedule your appointment.');
            });
        });
    </script>
    

</body>
</html>