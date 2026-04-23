<?php
require_once 'db.php';

// Fetch hero and status info
try {
    $stmt = $pdo->query("SELECT * FROM `program_info` WHERE `section` = 'hero'");
    $hero = $stmt->fetch();
    
    $stmt = $pdo->query("SELECT * FROM `testimonials` LIMIT 3");
    $testimonials = $stmt->fetchAll();
} catch (PDOException $e) {
    // Fail gracefully if DB not setup
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bachelor of Arts in Information Studies | National Institute</title>
    <meta name="description" content="Discover the future of digital ethics, user experience, and data science with our Bachelor of Arts in Information Studies.">
    <link rel="stylesheet" href="style.css">
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body>

    <!-- Navigation -->
    <nav class="navbar" id="navbar">
        <a href="#" class="nav-logo">INFO STUDIES</a>
        <ul class="nav-links">
            <li><a href="#about">About</a></li>
            <li><a href="#specialties">Specialties</a></li>
            <li><a href="#careers">Careers</a></li>
            <li><a href="#testimonials">Voices</a></li>
            <li><a href="#" class="btn-apply">Apply Now</a></li>
        </ul>
    </nav>

    <!-- Hero Section -->
    <header class="hero">
        <div class="hero-content">
            <h1><?php echo $hero['title'] ?? 'Master the Art of Information'; ?></h1>
            <p><?php echo $hero['content'] ?? 'Bridging the gap between digital technology and human values for the leaders of tomorrow.'; ?></p>
            <div class="hero-btns">
                <a href="#about" class="btn-apply">Explore Program</a>
            </div>
        </div>
    </header>

    <!-- About Section -->
    <section class="section" id="about">
        <div class="section-head">
            <h2>The Information Age, Defined.</h2>
            <p>We don't just teach technology; we teach the meaning behind it.</p>
        </div>
        <div class="grid">
            <div class="card">
                <i data-lucide="brain"></i>
                <h3>Human-Centered Design</h3>
                <p>Learn to design systems that prioritize user experience and accessibility for diverse global populations.</p>
            </div>
            <div class="card">
                <i data-lucide="shield-check"></i>
                <h3>Information Ethics</h3>
                <p>Navigate the complex landscape of data privacy, AI ethics, and information security in a digital-first world.</p>
            </div>
            <div class="card">
                <i data-lucide="bar-chart-3"></i>
                <h3>Data Storytelling</h3>
                <p>Master the art of translating complex data into actionable insights that drive policy and innovation.</p>
            </div>
        </div>
    </section>

    <!-- Specialties Section -->
    <section class="section" id="specialties" style="background: #edf2f7;">
        <div class="section-head">
            <h2>Core Specializations</h2>
            <p>Tailor your degree to your passion with our modern concentrations.</p>
        </div>
        <div class="grid">
            <div class="card">
                <h3>UX & Interaction Design</h3>
                <p>Crafting intuitive digital experiences for mobile, web, and emerging technologies.</p>
            </div>
            <div class="card">
                <h3>Digital Archiving</h3>
                <p>Preserving history and knowledge through sophisticated digital preservation techniques.</p>
            </div>
            <div class="card">
                <h3>AI & Society</h3>
                <p>Examining the social impact of automation and artificial intelligence.</p>
            </div>
        </div>
    </section>

    <!-- Careers Section -->
    <section class="section" id="careers">
        <div class="section-head">
            <h2>Where Our Graduates Go</h2>
            <p>From Silicon Valley to the United Nations, our alumni lead everywhere.</p>
        </div>
        <div class="grid">
            <div class="card">
                <h3>UX Research</h3>
                <p>Top companies hire our students to understand how people interact with their products.</p>
            </div>
            <div class="card">
                <h3>Information Governance</h3>
                <p>Ensuring compliance and ethical data usage in large scale organizations.</p>
            </div>
            <div class="card">
                <h3>Digital Content Strategy</h3>
                <p>Architecting the flow of information across global digital platforms.</p>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="section testimonials" id="testimonials">
        <div class="section-head">
            <h2>Alumni Voices</h2>
            <p>Hear from the people who are shaping the future of information.</p>
        </div>
        <div class="grid">
            <?php foreach ($testimonials as $t): ?>
            <div class="testimonial-card">
                <p>"<?php echo htmlspecialchars($t['quote']); ?>"</p>
                <div class="author">
                    <div class="author-info">
                        <h4><?php echo htmlspecialchars($t['name']); ?></h4>
                        <span><?php echo htmlspecialchars($t['role']); ?></span>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
            <?php if (empty($testimonials)): ?>
                <p style="grid-column: 1/-1; text-align: center;">Setup the database to see testimonials!</p>
            <?php endif; ?>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <ul class="footer-nav">
            <li><a href="#">Privacy Policy</a></li>
            <li><a href="#">Contact Us</a></li>
            <li><a href="#">Faculty Directory</a></li>
        </ul>
        <p>&copy; 2026 National Institute of Information Studies. All rights reserved.</p>
    </footer>

    <script src="main.js"></script>
    <script>
      // Initialize icons
      lucide.createIcons();
    </script>
</body>
</html>
