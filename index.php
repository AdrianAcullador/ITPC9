<?php
session_start();
if (isset($_SESSION['user_id'])) {
    header("Location: Dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Relationship Management (CRM) System</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css"> 
</head>
<body class="landing-body">

    <header>
        <div class="l-container">
            <div class="nav-wrapper">
                <a href="index.php" class="site-logo">CRM<span>System</span></a>
                <nav class="nav-links">
                    <a href="#features" class="nav-link">Features</a>
                    <a href="#" class="nav-link">Pricing</a>
                    <a href="#" class="nav-link">About</a>
                    <a href="login.php" class="btn-nav-cta">Log In</a>
                </nav>
            </div>
        </div>
    </header>

    <main>
        <section class="hero">
            <div class="l-container">
                <h1>Customer Relationship<br>Management <span>(CRM) System</span></h1>
                <p class="hero-subtitle">Effortlessly manage client interactions, track leads, and build stronger relationships with one intuitive platform designed for growing businesses.</p>
                <div class="hero-ctas">
                    <a href="login.php" class="btn-main">Get Started for Free</a>
                    <a href="#features" class="btn-secondary">Learn More</a>
                </div>
            </div>
        </section>

        <section id="features" class="features">
            <div class="l-container">
                <h2 class="section-title">Everything You Need to Manage Clients</h2>
                <div class="feature-grid">
                    <div class="feature-card">
                        <div class="feature-icon">👥</div>
                        <h3>Customer Tracking</h3>
                        <p>Centralize all customer details, including contact information, interaction history, and important context, accessible instantly from anywhere.</p>
                    </div>
                    <div class="feature-card">
                        <div class="feature-icon">📈</div>
                        <h3>Pipeline Management</h3>
                        <p>Visualize your deal workflow. Easily track leads through custom stages—from initial contact to proposal to deal won.</p>
                    </div>
                    <div class="feature-card">
                        <div class="feature-icon">🏷️</div>
                        <h3>Group Organization</h3>
                        <p>Categorize your clients by business type or loyalty tier (VIP, Wholesale, etc.) to target your communications and services.</p>
                    </div>
                    <div class="feature-card">
                        <div class="feature-icon">📝</div>
                        <h3>Interaction Notes</h3>
                        <p>Log meeting notes, phone call summaries, and key requirements within each client’s record so you never miss a detail.</p>
                    </div>
                    <div class="feature-card">
                        <div class="feature-icon">📱</div>
                        <h3>Mobile Friendly</h3>
                        <p>Access and update your CRM on the go. The dashboard and edit screens are optimized for phone and tablet use.</p>
                    </div>
                    <div class="feature-card">
                        <div class="feature-icon">🔒</div>
                        <h3>Secure & Private</h3>
                        <p>Your data is protected by password authentication and prepared SQL statements to defend against modern security threats.</p>
                    </div>
                </div>
            </div>
        </section>
        
        <section class="l-container">
            <div class="cta-banner">
                <h2>Build Better Relationships Today</h2>
                <p>Stop losing track of valuable client information. Start managing your interactions professionally.</p>
                <a href="login.php" class="btn-main">Get Instant Access</a>
            </div>
        </section>
    </main>

    <footer>
        <div class="l-container">
            <p>&copy; <?php echo date("Y"); ?> CRM System. All rights reserved.</p>
            <p style="font-size: 0.8rem; margin-top: 0.5rem; color: #94a3b8;">A secure client management application.</p>
        </div>
    </footer>

</body>
</html>