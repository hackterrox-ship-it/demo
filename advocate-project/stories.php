<?php
/**
 * Web Stories Listing Page
 */

require_once __DIR__ . '/includes/functions.php';
trackVisitor('stories');

$category = isset($_GET['category']) ? sanitizeInput($_GET['category']) : null;
$search = isset($_GET['search']) ? sanitizeInput($_GET['search']) : null;

$stories = getPublishedStories(50, $category);
$categories = getStoryCategories();

// Filter by search
if ($search) {
    $stories = array_filter($stories, function($s) use ($search) {
        return stripos($s['title'], $search) !== false;
    });
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Visual legal stories and guides - Know your rights, case studies, and property dispute guides.">
    <title>Web Stories - <?php echo sanitizeOutput(getSetting('firm_name')); ?></title>
    <link rel="canonical" href="<?php echo SITE_URL; ?>/stories.php">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<!-- Navigation -->
<nav class="navbar">
    <div class="nav-container">
        <a href="<?php echo SITE_URL; ?>" class="nav-brand">
            <div class="logo"><i class="fas fa-balance-scale"></i></div>
            <span class="firm-name"><?php echo sanitizeOutput(getSetting('firm_name')); ?></span>
        </a>
        <div class="nav-menu">
            <a href="<?php echo SITE_URL; ?>">Home</a>
            <a href="<?php echo SITE_URL; ?>#about">About</a>
            <a href="<?php echo SITE_URL; ?>#practice-areas">Practice Areas</a>
            <a href="stories.php" class="active">Stories</a>
            <a href="blog.php">Blog</a>
            <a href="<?php echo SITE_URL; ?>#testimonials">Testimonials</a>
            <a href="<?php echo SITE_URL; ?>#contact">Contact</a>
        </div>
        <div class="nav-cta">
            <a href="<?php echo SITE_URL; ?>#consultation" class="btn btn-primary">Schedule Consultation</a>
        </div>
        <div class="nav-toggle"><span></span><span></span><span></span></div>
    </div>
</nav>

<main style="padding-top: 100px; min-height: 80vh;">
    <div class="container">
        <div class="section-header">
            <p class="section-label">Google Web Stories</p>
            <h1 class="section-title">Legal Stories & Guides</h1>
            <p class="section-subtitle">Visual stories to help you understand your legal rights and options</p>
        </div>
        
        <!-- Filters -->
        <div style="display: flex; gap: 16px; justify-content: center; flex-wrap: wrap; margin-bottom: 40px;">
            <a href="stories.php" class="btn <?php echo !$category ? 'btn-primary' : 'btn-outline'; ?>">All</a>
            <?php foreach ($categories as $cat): ?>
            <a href="stories.php?category=<?php echo urlencode($cat['slug']); ?>" class="btn <?php echo $category === $cat['slug'] ? 'btn-primary' : 'btn-outline'; ?>">
                <?php echo sanitizeOutput($cat['name']); ?>
            </a>
            <?php endforeach; ?>
        </div>
        
        <!-- Search -->
        <div style="max-width: 400px; margin: 0 auto 40px;">
            <form method="GET" style="display: flex; gap: 8px;">
                <?php if ($category): ?>
                <input type="hidden" name="category" value="<?php echo sanitizeOutput($category); ?>">
                <?php endif; ?>
                <input type="text" name="search" class="form-control" placeholder="Search stories..." value="<?php echo sanitizeOutput($search ?? ''); ?>">
                <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i></button>
            </form>
        </div>
        
        <!-- Stories Grid -->
        <?php if (!empty($stories)): ?>
        <div class="stories-grid">
            <?php foreach ($stories as $story): ?>
            <a href="stories/<?php echo sanitizeOutput($story['slug']); ?>" class="story-card" data-aos="fade-up">
                <img src="<?php echo $story['cover_image'] ? UPLOAD_URL . 'stories/' . sanitizeOutput($story['cover_image']) : 'data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 300 500%22%3E%3Crect fill=%22%231d1d1f%22 width=%22300%22 height=%22500%22/%3E%3Ctext x=%22150%22 y=%22250%22 text-anchor=%22middle%22 fill=%22%23fff%22 font-size=%2214%22%3EStory%3C/text%3E%3C/svg%3E'; ?>" alt="<?php echo sanitizeOutput($story['title']); ?>">
                <div class="story-card-overlay">
                    <div class="category"><?php echo sanitizeOutput($story['category_name'] ?? 'General'); ?></div>
                    <h3><?php echo sanitizeOutput($story['title']); ?></h3>
                </div>
            </a>
            <?php endforeach; ?>
        </div>
        <?php else: ?>
        <div class="text-center" style="padding: 60px 0;">
            <i class="fas fa-book-open" style="font-size: 48px; color: var(--mid-gray); margin-bottom: 16px;"></i>
            <p style="color: var(--text-secondary);">No stories found. Check back soon!</p>
        </div>
        <?php endif; ?>
    </div>
</main>

<!-- Footer -->
<footer class="footer">
    <div class="container">
        <div class="footer-bottom">
            <p>&copy; <?php echo date('Y'); ?> <?php echo sanitizeOutput(getSetting('firm_name')); ?>. All rights reserved.</p>
        </div>
    </div>
</footer>

<script src="assets/js/main.js"></script>
</body>
</html>
