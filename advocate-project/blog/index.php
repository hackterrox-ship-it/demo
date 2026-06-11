<?php
/**
 * Individual Blog Post Page
 */

require_once __DIR__ . '/../includes/functions.php';

$requestUri = $_SERVER['REQUEST_URI'];
$pathParts = explode('/blog/', $requestUri);
$slug = isset($pathParts[1]) ? trim($pathParts[1], '/') : '';
$slug = explode('?', $slug)[0];

if (empty($slug)) {
    header('Location: ' . SITE_URL . '/blog.php');
    exit;
}

$blog = getBlogBySlug($slug);

if (!$blog) {
    http_response_code(404);
    echo '<!DOCTYPE html><html><head><title>Not Found</title></head><body><h1>Article not found</h1><a href="' . SITE_URL . '/blog.php">Back to Blog</a></body></html>';
    exit;
}

incrementBlogViews($blog['id']);
trackVisitor('blog/' . $slug);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo sanitizeOutput($blog['meta_title'] ?: $blog['title']); ?> - <?php echo sanitizeOutput(getSetting('firm_name')); ?></title>
    <meta name="description" content="<?php echo sanitizeOutput($blog['meta_description'] ?: substr(strip_tags($blog['content']), 0, 155)); ?>">
    <meta property="og:title" content="<?php echo sanitizeOutput($blog['title']); ?>">
    <meta property="og:description" content="<?php echo sanitizeOutput($blog['meta_description'] ?: ''); ?>">
    <meta property="og:type" content="article">
    <link rel="canonical" href="<?php echo SITE_URL . '/blog/' . sanitizeOutput($blog['slug']); ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/assets/css/style.css">
    
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "BlogPosting",
        "headline": "<?php echo sanitizeOutput($blog['title']); ?>",
        "author": { "@type": "Person", "name": "<?php echo sanitizeOutput($blog['author'] ?: getSetting('advocate_name')); ?>" },
        "datePublished": "<?php echo $blog['published_at']; ?>",
        "publisher": { "@type": "Organization", "name": "<?php echo sanitizeOutput(getSetting('firm_name')); ?>" }
    }
    </script>
    
    <style>
        .blog-post { max-width: 800px; margin: 0 auto; padding-top: 120px; padding-bottom: 80px; }
        .blog-post-header { margin-bottom: 40px; }
        .blog-post-category { font-size: 13px; font-weight: 600; color: var(--accent); text-transform: uppercase; letter-spacing: 1px; margin-bottom: 16px; }
        .blog-post-title { font-size: clamp(28px, 4vw, 42px); font-weight: 700; line-height: 1.2; margin-bottom: 16px; }
        .blog-post-meta { display: flex; gap: 20px; font-size: 14px; color: var(--text-secondary); }
        .blog-post-image { width: 100%; border-radius: var(--radius-lg); margin-bottom: 40px; aspect-ratio: 16/9; object-fit: cover; }
        .blog-post-content { font-size: 17px; line-height: 1.9; color: var(--dark-gray); }
        .blog-post-content h2 { font-size: 24px; font-weight: 600; margin: 32px 0 16px; color: var(--primary); }
        .blog-post-content h3 { font-size: 20px; font-weight: 600; margin: 24px 0 12px; color: var(--primary); }
        .blog-post-content p { margin-bottom: 16px; }
        .blog-post-content ul, .blog-post-content ol { margin: 16px 0; padding-left: 24px; }
        .blog-post-content li { margin-bottom: 8px; }
        .blog-post-tags { display: flex; flex-wrap: wrap; gap: 8px; margin-top: 40px; padding-top: 24px; border-top: 1px solid var(--mid-gray); }
        .blog-post-tags span { padding: 6px 14px; background: var(--light-gray); border-radius: 20px; font-size: 12px; font-weight: 500; color: var(--text-secondary); }
    </style>
</head>
<body>

<nav class="navbar">
    <div class="nav-container">
        <a href="<?php echo SITE_URL; ?>" class="nav-brand">
            <div class="logo"><i class="fas fa-balance-scale"></i></div>
            <span class="firm-name"><?php echo sanitizeOutput(getSetting('firm_name')); ?></span>
        </a>
        <div class="nav-menu">
            <a href="<?php echo SITE_URL; ?>">Home</a>
            <a href="<?php echo SITE_URL; ?>#about">About</a>
            <a href="<?php echo SITE_URL; ?>/stories.php">Stories</a>
            <a href="<?php echo SITE_URL; ?>/blog.php" class="active">Blog</a>
            <a href="<?php echo SITE_URL; ?>#contact">Contact</a>
        </div>
        <div class="nav-cta">
            <a href="<?php echo SITE_URL; ?>#consultation" class="btn btn-primary">Schedule Consultation</a>
        </div>
        <div class="nav-toggle"><span></span><span></span><span></span></div>
    </div>
</nav>

<article class="blog-post container">
    <header class="blog-post-header">
        <p class="blog-post-category"><?php echo sanitizeOutput($blog['category_name'] ?? 'General'); ?></p>
        <h1 class="blog-post-title"><?php echo sanitizeOutput($blog['title']); ?></h1>
        <div class="blog-post-meta">
            <span><i class="fas fa-user"></i> <?php echo sanitizeOutput($blog['author'] ?: getSetting('advocate_name')); ?></span>
            <span><i class="fas fa-calendar"></i> <?php echo date('F d, Y', strtotime($blog['published_at'])); ?></span>
            <span><i class="fas fa-eye"></i> <?php echo number_format($blog['views']); ?> views</span>
        </div>
    </header>
    
    <?php if ($blog['featured_image']): ?>
    <img src="<?php echo UPLOAD_URL . 'blog/' . sanitizeOutput($blog['featured_image']); ?>" alt="<?php echo sanitizeOutput($blog['title']); ?>" class="blog-post-image">
    <?php endif; ?>
    
    <div class="blog-post-content">
        <?php echo $blog['content']; ?>
    </div>
    
    <?php if ($blog['tags']): ?>
    <div class="blog-post-tags">
        <?php foreach (explode(',', $blog['tags']) as $tag): ?>
        <span><?php echo sanitizeOutput(trim($tag)); ?></span>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</article>

<footer class="footer">
    <div class="container">
        <div class="footer-bottom">
            <p>&copy; <?php echo date('Y'); ?> <?php echo sanitizeOutput(getSetting('firm_name')); ?>. All rights reserved.</p>
        </div>
    </div>
</footer>

<script src="<?php echo SITE_URL; ?>/assets/js/main.js"></script>
</body>
</html>
