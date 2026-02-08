<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DentalCare Clinic | Home</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body { background-color: #f8f9fa; color: #333; line-height: 1.6; }

        .navbar { display: flex; justify-content: space-between; align-items: center; padding: 1.5rem 5%; background-color: white; box-shadow: 0 2px 15px rgba(0, 0, 0, 0.05); position: sticky; top: 0; z-index: 1000; }
        .logo { font-size: 1.8rem; font-weight: bold; color: #2a9d8f; display: flex; align-items: center; gap: 10px; }
        
        .nav-links { display: flex; gap: 2rem; }
        .nav-links a { text-decoration: none; color: #555; font-weight: 500; font-size: 1.05rem; padding: 0.5rem 0; position: relative; transition: color 0.3s; }
        .nav-links a:hover { color: #2a9d8f; }
        .nav-links a.active { color: #2a9d8f; font-weight: 600; }
        .nav-links a.active::after { content: ''; position: absolute; bottom: 0; left: 0; width: 100%; height: 2px; background-color: #2a9d8f; }

        .nav-buttons { display: flex; gap: 1rem; }
        .btn { padding: 0.7rem 1.5rem; border-radius: 30px; text-decoration: none; font-weight: 600; transition: all 0.3s; display: inline-block; text-align: center; border: 2px solid transparent; }
        
        .login { background-color: transparent; border-color: #2a9d8f; color: #2a9d8f; }
        .login:hover { background-color: #2a9d8f; color: white; transform: translateY(-2px); }
        
        .book { background-color: #2a9d8f; color: white; }
        .book:hover { background-color: #21867a; transform: translateY(-2px); box-shadow: 0 5px 15px rgba(42, 157, 143, 0.3); }

        .hero { text-align: center; padding: 8rem 5%; background: linear-gradient(135deg, #e0f7fa 0%, #b2ebf2 100%); color: #00695c; }
        .hero h1 { font-size: 3.5rem; margin-bottom: 1rem; }
        .hero p { font-size: 1.2rem; max-width: 600px; margin: 0 auto 2rem; }
        
        .hero-btn { display: inline-block; background-color: #2a9d8f; color: white; padding: 1rem 2.5rem; font-size: 1.1rem; border-radius: 30px; text-decoration: none; box-shadow: 0 4px 15px rgba(42, 157, 143, 0.3); transition: 0.3s; }
        .hero-btn:hover { background-color: #21867a; transform: translateY(-3px); }

        .info { display: flex; justify-content: center; gap: 3rem; padding: 5rem 5%; flex-wrap: wrap; }
        .info-box { background: white; padding: 2.5rem; border-radius: 15px; box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05); text-align: center; flex: 1; min-width: 250px; max-width: 350px; transition: transform 0.3s; }
        .info-box:hover { transform: translateY(-10px); }
        .info-box i { font-size: 3rem; color: #2a9d8f; margin-bottom: 1rem; }
        .info-box h3 { color: #264653; margin-bottom: 1rem; font-size: 1.5rem; }
        .info-box p { color: #666; }

        .footer { text-align: center; padding: 2rem; background-color: #264653; color: white; margin-top: 3rem; }
        .footer p { opacity: 0.9; }

        @media (max-width: 768px) {
            .navbar { flex-direction: column; gap: 1.5rem; padding: 1.5rem; }
            .nav-links { flex-wrap: wrap; justify-content: center; }
            .hero h1 { font-size: 2.5rem; }
        }
    </style>
</head>
<body>

<header class="navbar">
    <div class="logo">
        <i class="fas fa-tooth"></i> DentalCare
    </div>

    <nav class="nav-links">
        <a href="index.php" class="active">Home</a>
        <a href="about.php">About</a>
        <a href="services.php">Services</a>
        <a href="contact.php">Contact</a>
    </nav>

    <div class="nav-buttons">
        <?php if(isset($_SESSION['user_id'])): ?>
            <a href="customer_dashboard.php" class="btn login">Dashboard</a>
            <a href="logout.php" class="btn book">Logout</a>
        <?php else: ?>
            <a href="customer_login.php" class="btn login">Sign In</a>
            <a href="services.php" class="btn book">Book Now</a>
        <?php endif; ?>
    </div>
</header>

<section class="hero">
    <h1>Welcome to DentalCare Clinic</h1>
    <p>Your smile is our priority. Professional and friendly dental services.</p>
    <a href="services.php" class="hero-btn">Make an Appointment</a>
</section>

<section class="info">
    <div class="info-box">
        <i class="fas fa-user-md"></i>
        <h3>Experienced Dentists</h3>
        <p>Our team consists of qualified and experienced dental professionals.</p>
    </div>

    <div class="info-box">
        <i class="fas fa-tools"></i>
        <h3>Modern Equipment</h3>
        <p>We use the latest dental technology for safe and effective treatments.</p>
    </div>

    <div class="info-box">
        <i class="fas fa-smile"></i>
        <h3>Comfortable Care</h3>
        <p>We ensure a comfortable and friendly environment for all patients.</p>
    </div>
</section>

<footer class="footer">
    <p>© 2026 DentalCare Clinic. All rights reserved.</p>
</footer>

</body>
</html>