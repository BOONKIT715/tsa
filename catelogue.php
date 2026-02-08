<?php
session_start();

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'dental_system');

$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
mysqli_set_charset($conn, "utf8mb4");

$services = [];
$error = null;

$sql = "SELECT s.*, c.category_name 
        FROM services s 
        LEFT JOIN categories c ON s.category_id = c.category_id 
        ORDER BY c.category_name, s.service_name";

$result = mysqli_query($conn, $sql);

if ($result) {
    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $services[] = $row;
        }
    }
} else {
    $error = "Query failed: " . mysqli_error($conn);
}

$categories = ['all' => 'All Services'];
$cat_sql = "SELECT DISTINCT category_name FROM categories ORDER BY category_name";
$cat_result = mysqli_query($conn, $cat_sql);

if ($cat_result) {
    while ($cat = mysqli_fetch_assoc($cat_result)) {
        $rawName = $cat['category_name'];
        $key = strtolower(str_replace(' ', '', $rawName));
        
        if (strpos($key, 'checkup') !== false) $key = 'checkup';
        elseif (strpos($key, 'cleaning') !== false) $key = 'cleaning';
        elseif (strpos($key, 'treatment') !== false) $key = 'treatment';
        elseif (strpos($key, 'cosmetic') !== false) $key = 'cosmetic';
        elseif (strpos($key, 'emergency') !== false) $key = 'emergency';
        
        $categories[$key] = $rawName;
    }
}

function getCategoryKey($name) {
    $name = strtolower($name);
    if (strpos($name, 'checkup') !== false) return 'checkup';
    if (strpos($name, 'cleaning') !== false) return 'cleaning';
    if (strpos($name, 'cosmetic') !== false || strpos($name, 'whitening') !== false) return 'cosmetic';
    if (strpos($name, 'emergency') !== false || strpos($name, 'extraction') !== false) return 'emergency';
    return 'treatment';
}

mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dental Services Catalogue</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --primary: #3498db; --secondary: #2c3e50; --accent: #27ae60; --light: #f8f9fa; }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: var(--light); color: #333; }
        
        .container { max-width: 1200px; margin: 0 auto; padding: 20px; }
        
        .navbar { background: white; padding: 15px 0; box-shadow: 0 2px 10px rgba(0,0,0,0.1); position: sticky; top: 0; z-index: 100; }
        .nav-container { display: flex; justify-content: space-between; align-items: center; }
        .logo { font-size: 1.5rem; font-weight: bold; color: var(--secondary); text-decoration: none; display: flex; align-items: center; gap: 10px; }
        .logo span { color: var(--primary); }
        .nav-links { list-style: none; display: flex; gap: 20px; }
        .nav-links a { text-decoration: none; color: var(--secondary); font-weight: 500; }
        .nav-links a:hover, .nav-links a.active { color: var(--primary); }

        .page-header { background: linear-gradient(135deg, var(--primary), var(--secondary)); color: white; padding: 60px 0; text-align: center; margin-bottom: 40px; }
        .page-header h1 { font-size: 2.5rem; margin-bottom: 10px; }

        .filters { display: flex; gap: 10px; flex-wrap: wrap; justify-content: center; margin-bottom: 30px; }
        .filter-btn { padding: 10px 20px; border: 2px solid #ddd; background: white; border-radius: 25px; cursor: pointer; transition: 0.3s; font-weight: 600; }
        .filter-btn:hover, .filter-btn.active { border-color: var(--primary); background: var(--primary); color: white; }

        .services-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 30px; }
        
        .service-card { background: white; border-radius: 15px; overflow: hidden; box-shadow: 0 5px 15px rgba(0,0,0,0.05); transition: 0.3s; display: flex; flex-direction: column; }
        .service-card:hover { transform: translateY(-5px); box-shadow: 0 10px 25px rgba(0,0,0,0.1); }
        
        .card-img { height: 200px; background: #eee; display: flex; align-items: center; justify-content: center; color: #aaa; font-size: 3rem; }
        .card-img img { width: 100%; height: 100%; object-fit: cover; }
        
        .card-body { padding: 20px; flex-grow: 1; display: flex; flex-direction: column; }
        .card-cat { font-size: 0.85rem; color: var(--primary); font-weight: 700; text-transform: uppercase; margin-bottom: 5px; }
        .card-title { font-size: 1.25rem; margin-bottom: 10px; color: var(--secondary); font-weight: 700; }
        .card-desc { color: #666; font-size: 0.95rem; line-height: 1.5; margin-bottom: 20px; flex-grow: 1; }
        
        .card-footer { border-top: 1px solid #eee; padding-top: 15px; display: flex; justify-content: space-between; align-items: center; }
        .price { font-size: 1.2rem; font-weight: bold; color: var(--accent); }
        .duration { font-size: 0.9rem; color: #888; }
        
        .book-btn { display: block; text-align: center; background: var(--secondary); color: white; text-decoration: none; padding: 12px; margin: 20px; margin-top: 0; border-radius: 10px; transition: 0.3s; }
        .book-btn:hover { background: var(--primary); }

        .error-box { background: #fee; color: #c00; padding: 20px; border-radius: 10px; text-align: center; width: 100%; grid-column: 1 / -1; }
    </style>
</head>
<body>

<nav class="navbar">
    <div class="container nav-container">
        <a href="index.php" class="logo"><i class="fas fa-tooth"></i> Smile<span>Care</span></a>
        <ul class="nav-links">
            <li><a href="index.php">Home</a></li>
            <li><a href="catalogue.php" class="active">Services</a></li>
            <?php if(isset($_SESSION['user_id'])): ?>
                <li><a href="user_dashboard.php">Dashboard</a></li>
            <?php else: ?>
                <li><a href="login.php">Login</a></li>
            <?php endif; ?>
        </ul>
    </div>
</nav>

<header class="page-header">
    <div class="container">
        <h1>Our Services</h1>
        <p>Comprehensive dental care for you and your family</p>
    </div>
</header>

<main class="container">
    
    <div class="filters">
        <button class="filter-btn active" onclick="filterServices('all', this)">All</button>
        <?php foreach($categories as $key => $name): ?>
            <?php if($key != 'all'): ?>
                <button class="filter-btn" onclick="filterServices('<?php echo $key; ?>', this)"><?php echo $name; ?></button>
            <?php endif; ?>
        <?php endforeach; ?>
    </div>

    <div class="services-grid" id="servicesGrid">
        <?php if($error): ?>
            <div class="error-box">
                <h3>Oops!</h3>
                <p><?php echo $error; ?></p>
            </div>
        <?php elseif(empty($services)): ?>
            <div class="error-box" style="background: #f9f9f9; color: #666;">
                <h3>No Services Found</h3>
                <p>Please go to Admin Panel to add some services.</p>
            </div>
        <?php else: ?>
            <?php foreach($services as $s): 
                $catKey = getCategoryKey($s['category_name'] ?? 'treatment');
            ?>
                <div class="service-card" data-category="<?php echo $catKey; ?>">
                    <div class="card-img">
                        <i class="fas fa-tooth"></i>
                    </div>
                    <div class="card-body">
                        <div class="card-cat"><?php echo htmlspecialchars($s['category_name'] ?? 'General'); ?></div>
                        <h3 class="card-title"><?php echo htmlspecialchars($s['service_name']); ?></h3>
                        <p class="card-desc"><?php echo htmlspecialchars(substr($s['description'] ?? '', 0, 100)) . '...'; ?></p>
                        
                        <div class="card-footer">
                            <div class="price">RM <?php echo number_format($s['price'], 2); ?></div>
                            <div class="duration"><i class="far fa-clock"></i> <?php echo htmlspecialchars($s['duration']); ?> mins</div>
                        </div>
                    </div>
                    <a href="appointment_details.php?service_id=<?php echo $s['service_id']; ?>" class="book-btn">Book Now</a>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

</main>

<script>
    function filterServices(category, btn) {
        const cards = document.querySelectorAll('.service-card');
        const buttons = document.querySelectorAll('.filter-btn');
        
        if(btn) {
            buttons.forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
        }

        cards.forEach(card => {
            if (category === 'all' || card.dataset.category === category) {
                card.style.display = 'flex';
            } else {
                card.style.display = 'none';
            }
        });
    }
</script>

</body>
</html>