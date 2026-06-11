<?php
/**
 * Blog Listing Page
 */

require_once __DIR__ . '/includes/functions.php';
trackVisitor('blog');

$category = isset($_GET['category']) ? sanitizeInput($_GET['category']) : null;
$blogs = getPublishedBlogs(20, $category);
$categories = getBlogCategories();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Legal blog - Articles on civil law, criminal defense, family law, property disputes and more.">
    <title>Blog - <?php echo sanitizeOutput(getSetting('firm_name')); ?></title>
    <link rel="canonical" href="<?php echo SITE_URL; ?>/blog.php">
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
            <a href="stories.php">Stories</a>
            <a href="blog.php" class="active">Blog</a>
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
            <p class="section-label">Our Blog</p>
            <h1 class="section-title">Legal Insights & Updates</h1>
            <p class="section-subtitle">Stay informed with our latest articles on legal matters</p>
        </div>
        
        <!-- Category Filters -->
        <div style="display: flex; gap: 12px; justify-content: center; flex-wrap: wrap; margin-bottom: 40px;">
            <a href="blog.php" class="btn <?php echo !$category ? 'btn-primary' : 'btn-outline'; ?>">All</a>
            <?php foreach ($categories as $cat): ?>
            <a href="blog.php?category=<?php echo urlencode($cat['slug']); ?>" class="btn <?php echo $category === $cat['slug'] ? 'btn-primary' : 'btn-outline'; ?>">
                <?php echo sanitizeOutput($cat['name']); ?>
            </a>
            <?php endforeach; ?>
        </div>
        
        <!-- Blog Grid -->
        <?php if (!empty($blogs)): ?>
        <div class="blog-grid">
            <?php foreach ($blogs as $blog): ?>
            <a href="blog/<?php echo sanitizeOutput($blog['slug']); ?>" class="blog-card" data-aos="fade-up">
                <div class="blog-card-image">
                    <img src="<?php echo $blog['featured_image'] ? UPLOAD_URL . 'blog/' . sanitizeOutput($blog['featured_image']) : 'data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 600 400%22%3E%3Crect fill=%22%23f5f5f7%22 width=%22600%22 height=%22400%22/%3E%3Ctext x=%22300%22 y=%22200%22 text-anchor=%22middle%22 fill=%22%2386868b%22 font-size=%2218%22%3EBlog Image%3C/text%3E%3C/svg%3E'; ?>" alt="<?php echo sanitizeOutput($blog['title']); ?>">
                </div>
                <div class="blog-card-content">
                    <div class="blog-card-meta">
                        <span><i class="fas fa-folder"></i> <?php echo sanitizeOutput($blog['category_name'] ?? 'General'); ?></span>
                        <span><i class="fas fa-calendar"></i> <?php echo date('M d, Y', strtotime($blog['published_at'])); ?></span>
                    </div>
                    <h3><?php echo sanitizeOutput($blog['title']); ?></h3>
                    <p><?php echo sanitizeOutput($blog['excerpt'] ?? substr(strip_tags($blog['content']), 0, 120) . '...'); ?></p>
                </div>
            </a>
            <?php endforeach; ?>
        </div>
        <?php else: ?>
        <div class="text-center" style="padding: 60px 0;">
            <i class="fas fa-newspaper" style="font-size: 48px; color: var(--mid-gray); margin-bottom: 16px;"></i>
            <p style="color: var(--text-secondary);">No articles published yet. Check back soon!</p>
        </div>
        <?php endif; ?>
    </div>
</main>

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
