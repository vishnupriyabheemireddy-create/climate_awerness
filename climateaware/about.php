<?php
session_start();
require_once 'config/database.php';

// Get dynamic statistics from database
$conn = getConnection();

// Get total users count
$userResult = $conn->query("SELECT COUNT(*) as count FROM users WHERE role = 'user' AND status = 'active'");
$totalUsers = $userResult ? $userResult->fetch_assoc()['count'] : 0;

// Get total alerts delivered count
$alertResult = $conn->query("SELECT COUNT(*) as count FROM alerts");
$totalAlerts = $alertResult ? $alertResult->fetch_assoc()['count'] : 0;

// Get distinct countries (simulated - you can add country column to users table)
$countriesResult = $conn->query("SELECT COUNT(DISTINCT SUBSTRING(email, INSTR(email, '.') + 1)) as count FROM users WHERE email LIKE '%.%'");
$countriesCount = $countriesResult && $countriesResult->num_rows > 0 ? $countriesResult->fetch_assoc()['count'] : 120;

// Get alert accuracy (simulated - based on active vs expired)
$accuracyResult = $conn->query("SELECT 
    (SELECT COUNT(*) FROM alerts WHERE status = 'active') as active,
    (SELECT COUNT(*) FROM alerts) as total");
$accuracy = 99.9;
if ($accuracyResult && $accuracyResult->num_rows > 0) {
    $row = $accuracyResult->fetch_assoc();
    if ($row['total'] > 0) {
        $accuracy = round(($row['active'] / $row['total']) * 100, 1);
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Climate Aware | About Us</title>
    <link rel="stylesheet" href="css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,600;14..32,700;14..32,800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        /* Enhanced about page styles */
        :root {
            --primary-red: #c52828;
            --dark-red: #9b1d1d;
            --soft-red: #fbe9e9;
            --pure-white: #ffffff;
            --light-gray: #f8f5f2;
            --border-light: #f0e2dc;
        }
        .about-hero {
            background: linear-gradient(135deg, var(--primary-red) 0%, var(--dark-red) 100%);
            color: white;
            padding: 80px 0;
            text-align: center;
            margin-bottom: 50px;
        }
        .about-hero h1 {
            font-size: 3rem;
            margin-bottom: 20px;
        }
        .about-hero p {
            font-size: 1.2rem;
            max-width: 700px;
            margin: 0 auto;
            opacity: 0.95;
        }
        .mission-vision {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            margin: 50px 0;
        }
        .mission-card, .vision-card {
            background: white;
            padding: 40px 30px;
            border-radius: 24px;
            text-align: center;
            box-shadow: 0 10px 30px rgba(197, 40, 40, 0.08);
            border: 1px solid var(--border-light);
            transition: transform 0.3s ease;
        }
        .mission-card:hover, .vision-card:hover {
            transform: translateY(-5px);
        }
        .mission-card i, .vision-card i {
            font-size: 3rem;
            color: var(--primary-red);
            margin-bottom: 20px;
        }
        .mission-card h3, .vision-card h3 {
            color: var(--dark-red);
            margin-bottom: 15px;
        }
        .stats-showcase {
            background: linear-gradient(135deg, #fff5f0 0%, #ffe8e0 100%);
            padding: 60px 0;
            margin: 50px 0;
        }
        .stats-grid-about {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 30px;
            text-align: center;
        }
        .stat-about {
            background: white;
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        }
        .stat-about .number {
            font-size: 2.5rem;
            font-weight: 800;
            color: var(--primary-red);
        }
        .team-section {
            margin: 60px 0;
        }
        .team-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 30px;
            margin-top: 40px;
        }
        .team-member {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            text-align: center;
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
            border: 1px solid var(--border-light);
            transition: transform 0.3s;
        }
        .team-member:hover {
            transform: translateY(-5px);
        }
        .member-img {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            margin: 30px auto 0;
            background: linear-gradient(135deg, var(--primary-red), var(--dark-red));
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .member-img i {
            font-size: 4rem;
            color: white;
        }
        .team-member h4 {
            margin: 20px 0 5px;
            font-size: 1.3rem;
        }
        .team-member p {
            color: #666;
            padding: 0 20px;
        }
        .timeline {
            margin: 60px 0;
            position: relative;
        }
        .timeline-item {
            display: flex;
            margin-bottom: 30px;
            position: relative;
        }
        .timeline-year {
            min-width: 120px;
            font-weight: 800;
            font-size: 1.5rem;
            color: var(--primary-red);
        }
        .timeline-content {
            background: white;
            padding: 20px;
            border-radius: 16px;
            border-left: 4px solid var(--primary-red);
            box-shadow: 0 3px 10px rgba(0,0,0,0.05);
        }
        .values-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 25px;
            margin: 40px 0;
        }
        .value-item {
            text-align: center;
            padding: 30px 20px;
            background: var(--soft-red);
            border-radius: 20px;
        }
        .value-item i {
            font-size: 2rem;
            color: var(--primary-red);
            margin-bottom: 15px;
        }
        .cta-about {
            background: var(--primary-red);
            color: white;
            text-align: center;
            padding: 60px 0;
            margin-top: 50px;
        }
        .cta-about h2 {
            margin-bottom: 20px;
        }
        .btn-white {
            background: white;
            color: var(--primary-red);
            padding: 12px 30px;
            border-radius: 40px;
            text-decoration: none;
            font-weight: 600;
            display: inline-block;
            margin-top: 15px;
            transition: all 0.3s;
        }
        .btn-white:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        .navbar {
            background: var(--pure-white);
            box-shadow: 0 2px 12px rgba(197,40,40,0.08);
            border-bottom: 2px solid var(--primary-red);
            position: sticky;
            top: 0;
            z-index: 100;
        }
        .container {
            max-width: 1280px;
            margin: 0 auto;
            padding: 0 24px;
        }
        .nav-flex {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem 0;
            flex-wrap: wrap;
        }
        .logo {
            font-size: 1.6rem;
            font-weight: 800;
            color: var(--primary-red);
            text-decoration: none;
        }
        .logo i {
            margin-right: 8px;
        }
        .nav-links a {
            margin-left: 28px;
            text-decoration: none;
            color: #3a2a24;
            font-weight: 500;
            transition: color 0.2s;
        }
        .nav-links a:hover, .nav-links a.active {
            color: var(--primary-red);
        }
        .btn-outline {
            border: 2px solid var(--primary-red);
            padding: 8px 18px;
            border-radius: 40px;
            color: var(--primary-red) !important;
        }
        footer {
            background: #2c1810;
            color: #f0e2dc;
            text-align: center;
            padding: 32px 0;
        }
        @media (max-width: 768px) {
            .about-hero h1 { font-size: 2rem; }
            .timeline-item { flex-direction: column; }
            .timeline-year { margin-bottom: 10px; }
            .nav-flex { flex-direction: column; gap: 12px; }
            .nav-links a { margin: 0 12px; }
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="container nav-flex">
            <a href="index.php" class="logo"><i class="fas fa-leaf"></i> Climate Aware</a>
            <div class="nav-links">
                <a href="index.php">Home</a>
                <a href="about.php" class="active">About</a>
                <a href="contact.php">Contact</a>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <?php if ($_SESSION['user_role'] === 'admin'): ?>
                        <a href="admin/dashboard.php">Admin Panel</a>
                    <?php else: ?>
                        <a href="user/dashboard.php">Dashboard</a>
                    <?php endif; ?>
                    <a href="auth/logout.php">Logout</a>
                <?php else: ?>
                    <a href="auth/login.php">Login</a>
                    <a href="auth/signup.php" class="btn-outline">Sign Up</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <main>
        <!-- Hero Section -->
        <div class="about-hero">
            <div class="container">
                <h1><i class="fas fa-leaf"></i> About Climate Aware</h1>
                <p>Empowering communities worldwide with climate intelligence, real-time alerts, and emergency preparedness tools.</p>
            </div>
        </div>

        <div class="container">
            <!-- Mission & Vision -->
            <div class="mission-vision">
                <div class="mission-card">
                    <i class="fas fa-bullseye"></i>
                    <h3>Our Mission</h3>
                    <p>To bridge the gap between climate data and community action by providing accessible, real-time alerts and preparedness resources that save lives and protect property.</p>
                </div>
                <div class="vision-card">
                    <i class="fas fa-eye"></i>
                    <h3>Our Vision</h3>
                    <p>A world where every community is climate-resilient, informed, and prepared to face environmental challenges with confidence and speed.</p>
                </div>
            </div>

            <!-- Story Section -->
            <div style="margin: 50px 0;">
                <h2 style="text-align: center; color: var(--primary-red);"><i class="fas fa-history"></i> Our Story</h2>
                <p style="text-align: center; max-width: 800px; margin: 20px auto; line-height: 1.8;">Founded in 2020 by climate scientists and emergency responders, Climate Aware was born from a simple observation: life-saving climate information wasn't reaching the people who needed it most. Today, we're proud to serve <?php echo number_format($totalUsers); ?>+ users across <?php echo $countriesCount; ?>+ countries.</p>
            </div>
        </div>

        <!-- Stats Showcase - Dynamic Data -->
        <div class="stats-showcase">
            <div class="container">
                <div class="stats-grid-about">
                    <div class="stat-about">
                        <div class="number"><?php echo number_format($totalUsers); ?>+</div>
                        <p>Active Users</p>
                    </div>
                    <div class="stat-about">
                        <div class="number"><?php echo number_format($totalAlerts); ?>+</div>
                        <p>Alerts Delivered</p>
                    </div>
                    <div class="stat-about">
                        <div class="number"><?php echo $countriesCount; ?>+</div>
                        <p>Countries Covered</p>
                    </div>
                    <div class="stat-about">
                        <div class="number"><?php echo $accuracy; ?>%</div>
                        <p>Alert Accuracy</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="container">
            <!-- Core Values -->
            <h2 style="text-align: center; color: var(--primary-red); margin-top: 50px;"><i class="fas fa-heart"></i> Our Core Values</h2>
            <div class="values-grid">
                <div class="value-item">
                    <i class="fas fa-shield-alt"></i>
                    <h4>Safety First</h4>
                    <p>Every decision prioritizes community protection</p>
                </div>
                <div class="value-item">
                    <i class="fas fa-chart-line"></i>
                    <h4>Data-Driven</h4>
                    <p>Based on verified scientific sources</p>
                </div>
                <div class="value-item">
                    <i class="fas fa-globe"></i>
                    <h4>Accessibility</h4>
                    <p>Free and available to everyone</p>
                </div>
                <div class="value-item">
                    <i class="fas fa-handshake"></i>
                    <h4>Community First</h4>
                    <p>Built with and for local communities</p>
                </div>
            </div>

            <!-- Timeline -->
            <h2 style="text-align: center; color: var(--primary-red); margin-top: 50px;"><i class="fas fa-road"></i> Our Journey</h2>
            <div class="timeline">
                <div class="timeline-item">
                    <div class="timeline-year">2020</div>
                    <div class="timeline-content">
                        <h4>Founded</h4>
                        <p>Climate Aware launched with a mission to democratize climate alert systems.</p>
                    </div>
                </div>
                <div class="timeline-item">
                    <div class="timeline-year">2021</div>
                    <div class="timeline-content">
                        <h4>First 10,000 Users</h4>
                        <p>Reached 10,000 active users across 30 countries.</p>
                    </div>
                </div>
                <div class="timeline-item">
                    <div class="timeline-year">2023</div>
                    <div class="timeline-content">
                        <h4>Global Recognition</h4>
                        <p>Recognized by UN Climate for excellence in community preparedness.</p>
                    </div>
                </div>
                <div class="timeline-item">
                    <div class="timeline-year">2025</div>
                    <div class="timeline-content">
                        <h4><?php echo number_format($totalUsers); ?>+ Users</h4>
                        <p>Expanded to <?php echo $countriesCount; ?>+ countries with enhanced AI-powered alerts.</p>
                    </div>
                </div>
            </div>

            <!-- Team Section -->
            <div class="team-section">
                <h2 style="text-align: center; color: var(--primary-red);"><i class="fas fa-users"></i> Meet Our Leadership</h2>
                <div class="team-grid">
                    <div class="team-member">
                        <div class="member-img"><i class="fas fa-user-circle"></i></div>
                        <h4>Dr. Sarah Chen</h4>
                        <p><strong>CEO & Co-Founder</strong></p>
                        <p>Climate scientist with 15+ years of experience in disaster management.</p>
                    </div>
                    <div class="team-member">
                        <div class="member-img"><i class="fas fa-user-circle"></i></div>
                        <h4>Marcus Rodriguez</h4>
                        <p><strong>CTO</strong></p>
                        <p>Expert in real-time alert systems and emergency communication.</p>
                    </div>
                    <div class="team-member">
                        <div class="member-img"><i class="fas fa-user-circle"></i></div>
                        <h4>Dr. Emily Okonkwo</h4>
                        <p><strong>Head of Research</strong></p>
                        <p>Leading climate resilience research in vulnerable communities.</p>
                    </div>
                </div>
            </div>

            <!-- Partners & Recognition -->
            <div style="margin: 60px 0; text-align: center;">
                <h2 style="color: var(--primary-red);"><i class="fas fa-trophy"></i> Recognized By</h2>
                <div style="display: flex; justify-content: center; gap: 30px; flex-wrap: wrap; margin-top: 30px;">
                    <span style="background: var(--soft-red); padding: 10px 25px; border-radius: 40px;">🏛️ UN Climate</span>
                    <span style="background: var(--soft-red); padding: 10px 25px; border-radius: 40px;">🏥 Red Cross</span>
                    <span style="background: var(--soft-red); padding: 10px 25px; border-radius: 40px;">🌍 World Weather Org</span>
                    <span style="background: var(--soft-red); padding: 10px 25px; border-radius: 40px;">🏅 FEMA Partner</span>
                </div>
            </div>
        </div>

        <!-- Call to Action -->
        <div class="cta-about">
            <div class="container">
                <h2>Join Our Mission</h2>
                <p>Help us build a climate-resilient future for everyone.</p>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <a href="user/dashboard.php" class="btn-white">Go to Dashboard <i class="fas fa-arrow-right"></i></a>
                <?php else: ?>
                    <a href="auth/signup.php" class="btn-white">Get Started Today <i class="fas fa-arrow-right"></i></a>
                <?php endif; ?>
            </div>
        </div>
    </main>

    <footer>
        <div class="container">
            <p>&copy; 2025 Climate Aware. All rights reserved. | <a href="#" style="color: white;">Privacy Policy</a> | <a href="#" style="color: white;">Terms of Use</a></p>
        </div>
    </footer>

    <script src="js/main.js"></script>
</body>
</html>