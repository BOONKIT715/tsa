<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us | DentalCare</title>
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

        /* ===== 关于页面样式 ===== */
        .about-hero { background: linear-gradient(135deg, #e0f7fa 0%, #b2ebf2 100%); padding: 5rem 5%; text-align: center; color: #00695c; }
        .about-hero h1 { font-size: 3rem; margin-bottom: 1rem; }
        .about-hero p { font-size: 1.2rem; max-width: 800px; margin: 0 auto; }

        .about-content { padding: 5rem 5%; max-width: 1200px; margin: 0 auto; }
        
        .section-title { color: #264653; font-size: 2.2rem; text-align: center; margin-bottom: 3rem; position: relative; }
        .section-title::after { content: ''; display: block; width: 80px; height: 4px; background: #2a9d8f; margin: 10px auto 0; border-radius: 2px; }

        .team-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 2.5rem; margin-top: 2rem; }
        .team-member { background: white; border-radius: 15px; overflow: hidden; box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08); transition: transform 0.3s; text-align: center; }
        .team-member:hover { transform: translateY(-10px); }
        
        .member-photo { width: 150px; height: 150px; border-radius: 50%; margin: 2rem auto 1.5rem; background: #e0f7fa; display: flex; align-items: center; justify-content: center; font-size: 3.5rem; color: #2a9d8f; border: 5px solid white; box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1); }
        .member-info { padding: 0 1.5rem 2rem; }
        .member-info h3 { color: #264653; margin-bottom: 0.5rem; }
        .member-info .role { color: #2a9d8f; font-weight: 500; margin-bottom: 1rem; }
        .member-info p { color: #666; font-size: 0.95rem; }

        .tasks-table { width: 100%; background: white; border-radius: 15px; overflow: hidden; box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08); border-collapse: collapse; }
        .tasks-table th { background: #2a9d8f; color: white; padding: 1.2rem; text-align: left; }
        .tasks-table td { padding: 1.2rem; border-bottom: 1px solid #eee; }
        .task-list { list-style: none; padding-left: 0; }
        .task-list li { margin-bottom: 0.5rem; padding-left: 1.5rem; position: relative; }
        .task-list li::before { content: '✓'; position: absolute; left: 0; color: #2a9d8f; font-weight: bold; }

        .mission-vision { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 3rem; margin-bottom: 5rem; }
        .mission-box, .vision-box { background: white; padding: 2.5rem; border-radius: 15px; box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08); }
        .mission-box h3, .vision-box h3 { color: #2a9d8f; margin-bottom: 1rem; }

        .footer { text-align: center; padding: 2rem; background-color: #264653; color: white; margin-top: 3rem; }

        @media (max-width: 768px) {
            .navbar { flex-direction: column; gap: 1.5rem; padding: 1.5rem; }
            .nav-links { flex-wrap: wrap; justify-content: center; }
            .tasks-table { display: block; overflow-x: auto; }
        }
    </style>
</head>
<body>

<header class="navbar">
    <a href="index.php" class="logo"><i class="fas fa-tooth"></i> DentalCare</a>

    <nav class="nav-links">
        <a href="index.php">Home</a>
        <a href="about.php" class="active">About</a>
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

<section class="about-hero">
    <h1>About DentalCare Clinic</h1>
    <p>We are a team of passionate students developing a dental clinic management system as part of our TWP4213 project.</p>
</section>

<div class="about-content">
    
    <section class="team-section">
        <h2 class="section-title">Our Project Team</h2>
        <div class="team-grid">
            <div class="team-member">
                <div class="member-photo"><i class="fas fa-user-graduate"></i></div>
                <div class="member-info">
                    <h3>Alex Johnson</h3>
                    <p class="role">Project Leader & Frontend</p>
                    <p>Responsible for overall project coordination and user interface design.</p>
                </div>
            </div>
            <div class="team-member">
                <div class="member-photo"><i class="fas fa-code"></i></div>
                <div class="member-info">
                    <h3>Sarah Chen</h3>
                    <p class="role">Backend Developer</p>
                    <p>Handles database design, PHP logic, and server-side functionality.</p>
                </div>
            </div>
            <div class="team-member">
                <div class="member-photo"><i class="fas fa-laptop-code"></i></div>
                <div class="member-info">
                    <h3>Michael Wong</h3>
                    <p class="role">Full-stack Developer</p>
                    <p>Manages system integration, testing, and deployment processes.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="tasks-section">
        <h2 class="section-title">Project Responsibilities</h2>
        <table class="tasks-table">
            <thead>
                <tr>
                    <th width="25%">Team Member</th>
                    <th width="75%">Assigned Tasks</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="member-name">Alex Johnson</td>
                    <td>
                        <ul class="task-list">
                            <li>Project planning and coordination</li>
                            <li>Homepage design and implementation</li>
                            <li>User interface design (HTML/CSS)</li>
                        </ul>
                    </td>
                </tr>
                <tr>
                    <td class="member-name">Sarah Chen</td>
                    <td>
                        <ul class="task-list">
                            <li>Database design and implementation</li>
                            <li>PHP backend development</li>
                            <li>User authentication system</li>
                        </ul>
                    </td>
                </tr>
                <tr>
                    <td class="member-name">Michael Wong</td>
                    <td>
                        <ul class="task-list">
                            <li>System integration</li>
                            <li>Testing and debugging</li>
                            <li>Form validation (JavaScript)</li>
                        </ul>
                    </td>
                </tr>
            </tbody>
        </table>
    </section>

    <section class="mission-vision">
        <div class="mission-box">
            <h3><i class="fas fa-clipboard-list"></i> Project Mission</h3>
            <p>To develop a comprehensive, user-friendly dental clinic management system that demonstrates our understanding of web technologies.</p>
        </div>
        <div class="vision-box">
            <h3><i class="fas fa-bullseye"></i> Learning Objectives</h3>
            <p>Master full-stack web development, understand database management, and learn to work collaboratively using modern development tools.</p>
        </div>
    </section>

</div>

<footer class="footer">
    <p>© 2026 DentalCare Clinic. All rights reserved.</p>
</footer>

</body>
</html>