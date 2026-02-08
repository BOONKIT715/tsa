<?php
session_start();
require_once 'db_connect.php'; 

$services = [];
$sql = "SELECT s.*, c.category_name 
        FROM services s 
        LEFT JOIN categories c ON s.category_id = c.category_id 
        ORDER BY s.service_id DESC"; 

$result = mysqli_query($conn, $sql);
if ($result && mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $services[] = $row;
    }
}

$categories = [];
$cat_sql = "SELECT DISTINCT category_name FROM categories ORDER BY category_name";
$cat_result = mysqli_query($conn, $cat_sql);
if ($cat_result) {
    while ($row = mysqli_fetch_assoc($cat_result)) {
        $categories[] = $row['category_name'];
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Services | DentalCare</title>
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

        .services-hero { background: linear-gradient(135deg, #e0f7fa 0%, #b2ebf2 100%); padding: 5rem 5%; text-align: center; color: #00695c; }
        .services-hero h1 { font-size: 3rem; margin-bottom: 1rem; }
        .services-hero p { font-size: 1.2rem; max-width: 800px; margin: 0 auto; }

        .filter-container { display: flex; justify-content: center; gap: 1rem; margin: 3rem 0; padding: 0 5%; flex-wrap: wrap; }
        .filter-btn { padding: 0.8rem 2rem; background: white; border: 2px solid #ddd; border-radius: 30px; cursor: pointer; font-weight: 500; transition: all 0.3s; font-family: inherit; font-size: 1rem; color: #555; }
        .filter-btn:hover { border-color: #2a9d8f; color: #2a9d8f; }
        .filter-btn.active { background: #2a9d8f; color: white; border-color: #2a9d8f; box-shadow: 0 5px 15px rgba(42, 157, 143, 0.3); }

        .services-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 2.5rem; padding: 0 5% 5rem; max-width: 1200px; margin: 0 auto; }
        
        .service-card { background: white; border-radius: 15px; overflow: hidden; box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05); transition: all 0.3s; display: flex; flex-direction: column; border: 1px solid #eee; }
        .service-card:hover { transform: translateY(-10px); box-shadow: 0 15px 35px rgba(0, 0, 0, 0.12); border-color: #e0f2f1; }
        
        .card-icon { height: 180px; background: linear-gradient(135deg, #e0f7fa 0%, #b2ebf2 100%); display: flex; align-items: center; justify-content: center; font-size: 4rem; color: #2a9d8f; }
        
        .card-body { padding: 2rem; flex-grow: 1; display: flex; flex-direction: column; }
        .category-tag { font-size: 0.85rem; text-transform: uppercase; color: #2a9d8f; font-weight: 700; letter-spacing: 1px; margin-bottom: 0.5rem; }
        .service-title { font-size: 1.5rem; color: #264653; margin-bottom: 1rem; font-weight: 600; }
        .service-desc { color: #666; margin-bottom: 1.5rem; line-height: 1.7; flex-grow: 1; font-size: 0.95rem; }
        
        .card-footer { display: flex; justify-content: space-between; align-items: center; margin-top: auto; padding-top: 1.5rem; border-top: 1px solid #eee; }
        .price { font-size: 1.3rem; font-weight: 700; color: #264653; }
        .duration { font-size: 0.9rem; color: #888; display: flex; align-items: center; gap: 5px; }
        
        .book-now-btn { display: block; text-align: center; background: #2a9d8f; color: white; text-decoration: none; padding: 1rem; margin: 0 2rem 2rem; border-radius: 30px; font-weight: 600; transition: 0.3s; }
        .book-now-btn:hover { background: #21867a; box-shadow: 0 5px 15px rgba(42, 157, 143, 0.3); }

        .footer { text-align: center; padding: 2rem; background-color: #264653; color: white; margin-top: 3rem; }
        .footer p { font-size: 1rem; opacity: 0.9; }

        @media (max-width: 768px) {
            .navbar { flex-direction: column; gap: 1.5rem; padding: 1.5rem; }
            .nav-links { flex-wrap: wrap; justify-content: center; }
            .services-hero h1 { font-size: 2.2rem; }
        }
    </style>
</head>
<body>

    <header class="navbar">
        <a href="index.php" class="logo"><i class="fas fa-tooth"></i> DentalCare</a>

        <nav class="nav-links">
            <a href="index.php">Home</a>
            <a href="about.php">About</a>
            <a href="services.php" class="active">Services</a>
            <a href="contact.php">Contact</a>
        </nav>

        <div class="nav-buttons">
            <?php if(isset($_SESSION['user_id'])): ?>
                <a href="customer_dashboard.php" class="btn login">Dashboard</a>
                <a href="logout.php" class="btn book">Logout</a>
            <?php else: ?>
                <a href="customer_login.php" class="btn login">Sign In</a>
                <a href="customer_register.php" class="btn book">Book Now</a>
            <?php endif; ?>
        </div>
    </header>

    <section class="services-hero">
        <h1>Our Dental Services</h1>
        <p>Comprehensive dental care using modern technology and techniques for your optimal oral health.</p>
    </section>

    <div class="filter-container">
        <button class="filter-btn active" onclick="filterServices('all', this)">All Services</button>
        <?php foreach($categories as $cat): ?>
            <button class="filter-btn" 
                    onclick="filterServices('<?php echo htmlspecialchars($cat); ?>', this)">
                <?php echo htmlspecialchars($cat); ?>
            </button>
        <?php endforeach; ?>
    </div>

    <div class="services-grid">
        <?php if(empty($services)): ?>
            <p style="text-align:center; width:100%; grid-column:1/-1; padding: 50px; color: #666;">No services found in database.</p>
        <?php else: ?>
            <?php foreach($services as $s): ?>
                <div class="service-card" data-category="<?php echo htmlspecialchars($s['category_name'] ?? 'General'); ?>">
                    <div class="card-icon">
                        <?php 
                            $cat = strtolower($s['category_name'] ?? '');
                            if(strpos($cat, 'checkup') !== false) echo '<i class="fas fa-stethoscope"></i>';
                            elseif(strpos($cat, 'clean') !== false) echo '<i class="fas fa-broom"></i>';
                            elseif(strpos($cat, 'whitening') !== false) echo '<i class="fas fa-star"></i>';
                            elseif(strpos($cat, 'implant') !== false) echo '<i class="fas fa-screw"></i>';
                            elseif(strpos($cat, 'braces') !== false) echo '<i class="fas fa-teeth-open"></i>';
                            elseif(strpos($cat, 'emergency') !== false) echo '<i class="fas fa-first-aid"></i>';
                            else echo '<i class="fas fa-tooth"></i>';
                        ?>
                    </div>
                    <div class="card-body">
                        <div class="category-tag"><?php echo htmlspecialchars($s['category_name'] ?? 'General'); ?></div>
                        <h3 class="service-title"><?php echo htmlspecialchars($s['service_name']); ?></h3>
                        <p class="service-desc">
                            <?php 
                            
                                $desc = $s['description'] ?? 'Professional dental service.';
                                echo strlen($desc) > 80 ? substr($desc, 0, 80) . '...' : $desc;
                            ?>
                        </p>
                        <div class="card-footer">
                            <div class="price">RM <?php echo number_format($s['price'], 2); ?></div>
                            <div class="duration"><i class="far fa-clock"></i> <?php echo htmlspecialchars($s['duration']); ?> mins</div>
                        </div>
                    </div>
                    <a href="appointment_details.php?service_id=<?php echo $s['service_id']; ?>" class="book-now-btn">Book Appointment</a>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <footer class="footer">
        <p>© 2026 DentalCare Clinic. All rights reserved.</p>
    </footer>

    <script>
        function filterServices(category, btn) {
            const buttons = document.querySelectorAll('.filter-btn');
            buttons.forEach(b => b.classList.remove('active'));
            btn.classList.add('active');

            const cards = document.querySelectorAll('.service-card');
            cards.forEach(card => {
                const cardCategory = card.getAttribute('data-category');
                
                if (category === 'all' || cardCategory === category) {
                    card.style.display = 'flex'; 
                } else {
                    card.style.display = 'none'; 
                }
            });
        }
    </script>

</body>
</html>