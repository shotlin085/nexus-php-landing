<?php
// Features array for dynamic rendering
$features = [
    [
        'icon' => '🚀',
        'title' => 'Lightning Fast',
        'description' => 'Optimized for speed and performance, ensuring an amazing user experience.'
    ],
    [
        'icon' => '🎨',
        'title' => 'Stunning Design',
        'description' => 'Modern aesthetics with beautiful gradients and micro-animations.'
    ],
    [
        'icon' => '🔒',
        'title' => 'Secure by Default',
        'description' => 'Built with best practices to keep your data safe and sound.'
    ],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="A beautiful and dynamic PHP landing page featuring modern aesthetics and rich animations.">
    <title>Nexus | Modern PHP Landing Page</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
</head>
<body>
    <nav class="navbar">
        <div class="logo">Nexus</div>
        <div class="nav-links">
            <a href="#home">Home</a>
            <a href="#features">Features</a>
            <a href="#contact" class="btn-primary">Get Started</a>
        </div>
    </nav>

    <header id="home" class="hero">
        <div class="hero-content">
            <h1>Build <span class="gradient-text">Beautiful</span> Things</h1>
            <p>Experience the next generation of web development with our stunning, high-performance PHP templates.</p>
            <div class="cta-group">
                <a href="#features" class="btn-primary cta-btn">Explore Features</a>
                <a href="#" class="btn-secondary cta-btn">View Demo</a>
            </div>
        </div>
        <div class="hero-visual">
            <div class="glass-card">
                <div class="code-snippet">
                    <pre><code>
&lt;?php
  echo "Hello, Nexus!";
?&gt;
                    </code></pre>
                </div>
            </div>
        </div>
    </header>

    <section id="features" class="features-section">
        <div class="section-header">
            <h2>Why Choose Nexus?</h2>
            <p>Everything you need to build powerful web applications.</p>
        </div>
        <div class="features-grid">
            <?php foreach ($features as $feature): ?>
                <div class="feature-card">
                    <div class="feature-icon"><?php echo $feature['icon']; ?></div>
                    <h3><?php echo htmlspecialchars($feature['title']); ?></h3>
                    <p><?php echo htmlspecialchars($feature['description']); ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <footer>
        <div class="footer-content">
            <div class="logo">Nexus</div>
            <p>&copy; <?php echo date('Y'); ?> Nexus Technologies. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>
