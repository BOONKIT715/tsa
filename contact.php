<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us | DentalCare</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body { background-color: #f8f9fa; color: #333; line-height: 1.6; }


        .navbar { display: flex; justify-content: space-between; align-items: center; padding: 1.5rem 5%; background-color: white; box-shadow: 0 2px 15px rgba(0, 0, 0, 0.05); position: sticky; top: 0; z-index: 1000; }
        .logo { font-size: 1.8rem; font-weight: bold; color: #2a9d8f; display: flex; align-items: center; gap: 10px; text-decoration: none; }
        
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


        .contact-hero { background: linear-gradient(135deg, #e0f7fa 0%, #b2ebf2 100%); padding: 5rem 5%; text-align: center; color: #00695c; }
        .contact-hero h1 { font-size: 3rem; margin-bottom: 1rem; }
        .contact-hero p { font-size: 1.2rem; max-width: 800px; margin: 0 auto; }

        .contact-content { padding: 5rem 5%; max-width: 1200px; margin: 0 auto; }
        .section-title { color: #264653; font-size: 2.2rem; text-align: center; margin-bottom: 3rem; position: relative; }
        .section-title::after { content: ''; display: block; width: 80px; height: 4px; background: #2a9d8f; margin: 10px auto 0; border-radius: 2px; }

        .contact-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 3rem; margin-bottom: 5rem; }
        .contact-info { background: white; padding: 2.5rem; border-radius: 15px; box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08); }
        
        .info-item { display: flex; align-items: flex-start; gap: 1.5rem; margin-bottom: 2rem; }
        .info-icon { width: 60px; height: 60px; background: #e0f7fa; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; color: #2a9d8f; flex-shrink: 0; }
        .info-content h3 { color: #264653; margin-bottom: 0.5rem; font-size: 1.2rem; }
        .info-content p { color: #666; line-height: 1.7; }
        .info-content a { color: #2a9d8f; text-decoration: none; transition: color 0.3s; }
        .info-content a:hover { color: #21867a; text-decoration: underline; }

        .hours-table { width: 100%; border-collapse: collapse; margin-top: 1rem; }
        .hours-table tr { border-bottom: 1px solid #eee; }
        .hours-table td { padding: 1rem 0; color: #666; }
        .hours-table td:first-child { font-weight: 500; color: #495057; }
        .highlight { color: #2a9d8f !important; font-weight: 600 !important; }

        .map-container { margin-top: 5rem; border-radius: 15px; overflow: hidden; box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08); height: 400px; background: #e0f7fa; position: relative; }
        .map-placeholder { height: 100%; display: flex; flex-direction: column; align-items: center; justify-content: center; color: #2a9d8f; text-align: center; padding: 2rem; }
        
        .emergency-banner { background: linear-gradient(135deg, #ff6b6b 0%, #ff8e8e 100%); color: white; padding: 2rem; border-radius: 15px; text-align: center; margin-top: 3rem; }
        .emergency-phone { font-size: 2rem; font-weight: bold; margin: 1rem 0; }
        .emergency-btn { display: inline-block; background: white; color: #ff6b6b; padding: 0.8rem 2rem; border-radius: 30px; text-decoration: none; font-weight: 600; margin-top: 1rem; transition: all 0.3s; }
        .emergency-btn:hover { transform: translateY(-2px); box-shadow: 0 5px 15px rgba(255, 255, 255, 0.2); }

        .footer { text-align: center; padding: 2rem; background-color: #264653; color: white; margin-top: 5rem; }

        @media (max-width: 768px) {
            .navbar { flex-direction: column; gap: 1.5rem; padding: 1.5rem; }
            .nav-links { flex-wrap: wrap; justify-content: center; }
            .contact-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

<header class="navbar">
    <a href="index.php" class="logo"><i class="fas fa-tooth"></i> DentalCare</a>

    <nav class="nav-links">
        <a href="index.php">Home</a>
        <a href="about.php">About</a>
        <a href="services.php">Services</a>
        <a href="contact.php" class="active">Contact</a>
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

<section class="contact-hero">
    <h1>Contact DentalCare Clinic</h1>
    <p>Get in touch with us for appointments, inquiries, or emergency dental care.</p>
</section>

<div class="contact-content">
    
    <div class="contact-grid">
        <div class="contact-info">
            <h2 class="section-title">Contact Information</h2>
            
            <div class="info-item">
                <div class="info-icon"><i class="fas fa-map-marker-alt"></i></div>
                <div class="info-content">
                    <h3>Our Location</h3>
                    <p>123 Dental Street<br>Health District<br>Kuala Lumpur 50000<br>Malaysia</p>
                </div>
            </div>

            <div class="info-item">
                <div class="info-icon"><i class="fas fa-phone-alt"></i></div>
                <div class="info-content">
                    <h3>Phone Numbers</h3>
                    <p>
                        Appointment: <a href="tel:+60312345678">+60 3-1234 5678</a><br>
                        General: <a href="tel:+60387654321">+60 3-8765 4321</a>
                    </p>
                </div>
            </div>

            <div class="info-item">
                <div class="info-icon"><i class="fas fa-envelope"></i></div>
                <div class="info-content">
                    <h3>Email Address</h3>
                    <p>
                        General: <a href="mailto:info@dentalcare.com">info@dentalcare.com</a><br>
                        Emergency: <a href="mailto:emergency@dentalcare.com">emergency@dentalcare.com</a>
                    </p>
                </div>
            </div>
        </div>

        <div class="contact-info">
            <h2 class="section-title">Operating Hours</h2>
            <table class="hours-table">
                <tr><td>Monday - Friday</td><td>9:00 AM - 6:00 PM</td></tr>
                <tr><td class="highlight">Saturday</td><td class="highlight">9:00 AM - 2:00 PM</td></tr>
                <tr><td>Sunday</td><td>Closed</td></tr>
            </table>
            <div class="info-item" style="margin-top: 2rem;">
                <div class="info-icon"><i class="far fa-clock"></i></div>
                <div class="info-content">
                    <h3>Appointment Hours</h3>
                    <p>Last appointment is 1 hour before closing time.</p>
                </div>
            </div>
        </div>
    </div>

    <div class="map-container">
        <div class="map-placeholder">
            <i class="fas fa-map-marked-alt" style="font-size: 4rem; margin-bottom: 1rem;"></i>
            <h3>Our Clinic Location</h3>
            <p>123 Dental Street, Kuala Lumpur</p>
        </div>
    </div>

    <div class="emergency-banner">
        <h3><i class="fas fa-ambulance"></i> Dental Emergency?</h3>
        <p>We provide emergency dental services.</p>
        <div class="emergency-phone">+60 3-1234 9999</div>
        <a href="tel:+60312349999" class="emergency-btn">Call Emergency Line</a>
    </div>
</div>

<footer class="footer">
    <p>© 2026 DentalCare Clinic. All rights reserved.</p>
</footer>

</body>
</html>