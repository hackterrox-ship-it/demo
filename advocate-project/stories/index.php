<?php
/**
 * Individual Story Viewer - Google Web Stories Format
 */

require_once __DIR__ . '/../includes/functions.php';

// Get story slug from URL
$requestUri = $_SERVER['REQUEST_URI'];
$pathParts = explode('/stories/', $requestUri);
$slug = isset($pathParts[1]) ? trim($pathParts[1], '/') : '';
$slug = explode('?', $slug)[0]; // Remove query params

if (empty($slug)) {
    header('Location: ' . SITE_URL . '/stories.php');
    exit;
}

$story = getStoryBySlug($slug);

if (!$story) {
    http_response_code(404);
    echo '<h1>Story not found</h1><a href="' . SITE_URL . '/stories.php">Back to Stories</a>';
    exit;
}

$pages = getStoryPages($story['id']);
incrementStoryViews($story['id']);

// Track analytics
try {
    $db = getDB();
    $stmt = $db->prepare("INSERT INTO analytics (entity_type, entity_id, event_type, ip_address, user_agent, referrer) VALUES ('story', ?, 'view', ?, ?, ?)");
    $stmt->execute([$story['id'], $_SERVER['REMOTE_ADDR'] ?? '', $_SERVER['HTTP_USER_AGENT'] ?? '', $_SERVER['HTTP_REFERER'] ?? '']);
} catch (Exception $e) {}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, minimum-scale=1.0">
    <title><?php echo sanitizeOutput($story['meta_title'] ?: $story['title']); ?></title>
    <meta name="description" content="<?php echo sanitizeOutput($story['meta_description'] ?: $story['title']); ?>">
    <meta property="og:title" content="<?php echo sanitizeOutput($story['title']); ?>">
    <meta property="og:description" content="<?php echo sanitizeOutput($story['meta_description'] ?: $story['title']); ?>">
    <meta property="og:type" content="article">
    <link rel="canonical" href="<?php echo SITE_URL . '/stories/' . sanitizeOutput($story['slug']); ?>">
    
    <!-- Web Story Schema -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "Article",
        "headline": "<?php echo sanitizeOutput($story['title']); ?>",
        "author": {
            "@type": "Person",
            "name": "<?php echo sanitizeOutput($story['author'] ?: getSetting('advocate_name')); ?>"
        },
        "publisher": {
            "@type": "Organization",
            "name": "<?php echo sanitizeOutput(getSetting('firm_name')); ?>"
        },
        "datePublished": "<?php echo $story['published_at']; ?>",
        "image": "<?php echo $story['cover_image'] ? UPLOAD_URL . 'stories/' . sanitizeOutput($story['cover_image']) : ''; ?>"
    }
    </script>
    
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: #000; overflow: hidden; height: 100vh; }
        
        .story-container {
            position: relative;
            width: 100%;
            height: 100vh;
            max-width: 420px;
            margin: 0 auto;
            overflow: hidden;
        }
        
        .story-progress {
            position: absolute;
            top: 16px;
            left: 16px;
            right: 16px;
            display: flex;
            gap: 4px;
            z-index: 100;
        }
        
        .progress-bar {
            flex: 1;
            height: 3px;
            background: rgba(255,255,255,0.3);
            border-radius: 2px;
            overflow: hidden;
        }
        
        .progress-bar.active .progress-fill,
        .progress-bar.completed .progress-fill {
            width: 100%;
        }
        
        .progress-fill {
            width: 0;
            height: 100%;
            background: #fff;
            border-radius: 2px;
            transition: width 5s linear;
        }
        
        .progress-bar.active .progress-fill {
            animation: progressFill 5s linear forwards;
        }
        
        @keyframes progressFill {
            from { width: 0; }
            to { width: 100%; }
        }
        
        .story-header {
            position: absolute;
            top: 32px;
            left: 16px;
            right: 16px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            z-index: 100;
        }
        
        .story-author {
            display: flex;
            align-items: center;
            gap: 10px;
            color: white;
        }
        
        .story-author-avatar {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: rgba(255,255,255,0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            font-weight: 600;
        }
        
        .story-author span {
            font-size: 13px;
            font-weight: 500;
        }
        
        .story-close {
            color: white;
            font-size: 20px;
            text-decoration: none;
            padding: 8px;
        }
        
        .story-page {
            position: absolute;
            inset: 0;
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            padding: 24px;
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.3s;
        }
        
        .story-page.active {
            opacity: 1;
            visibility: visible;
        }
        
        .story-page-bg {
            position: absolute;
            inset: 0;
            background-size: cover;
            background-position: center;
        }
        
        .story-page-bg::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(transparent 40%, rgba(0,0,0,0.8) 100%);
        }
        
        .story-page-content {
            position: relative;
            z-index: 10;
            color: white;
        }
        
        .story-page-content h2 {
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 12px;
            line-height: 1.3;
        }
        
        .story-page-content p {
            font-size: 14px;
            line-height: 1.6;
            opacity: 0.9;
            margin-bottom: 20px;
        }
        
        .story-cta {
            display: inline-block;
            padding: 12px 24px;
            background: #0071e3;
            color: white;
            border-radius: 20px;
            font-size: 14px;
            font-weight: 500;
            text-decoration: none;
        }
        
        .story-nav {
            position: absolute;
            top: 80px;
            bottom: 80px;
            width: 40%;
            z-index: 50;
            cursor: pointer;
        }
        
        .story-nav-prev { left: 0; }
        .story-nav-next { right: 0; }
    </style>
</head>
<body>

<div class="story-container">
    <!-- Progress Bars -->
    <div class="story-progress">
        <?php foreach ($pages as $i => $page): ?>
        <div class="progress-bar <?php echo $i === 0 ? 'active' : ''; ?>">
            <div class="progress-fill"></div>
        </div>
        <?php endforeach; ?>
    </div>
    
    <!-- Header -->
    <div class="story-header">
        <div class="story-author">
            <div class="story-author-avatar"><?php echo strtoupper(substr($story['author'] ?: 'A', 0, 1)); ?></div>
            <span><?php echo sanitizeOutput($story['author'] ?: getSetting('advocate_name')); ?></span>
        </div>
        <a href="<?php echo SITE_URL; ?>/stories.php" class="story-close">&times;</a>
    </div>
    
    <!-- Story Pages -->
    <?php foreach ($pages as $i => $page): ?>
    <div class="story-page <?php echo $i === 0 ? 'active' : ''; ?>" data-page="<?php echo $i; ?>">
        <div class="story-page-bg" style="background-image: url('<?php echo $page['image'] ? UPLOAD_URL . 'stories/' . sanitizeOutput($page['image']) : ''; ?>'); background-color: <?php echo sanitizeOutput($page['background_color']); ?>;"></div>
        <div class="story-page-content">
            <?php if ($page['heading']): ?>
            <h2><?php echo sanitizeOutput($page['heading']); ?></h2>
            <?php endif; ?>
            <?php if ($page['description']): ?>
            <p><?php echo sanitizeOutput($page['description']); ?></p>
            <?php endif; ?>
            <?php if ($page['cta_text'] && $page['cta_url']): ?>
            <a href="<?php echo sanitizeOutput($page['cta_url']); ?>" class="story-cta"><?php echo sanitizeOutput($page['cta_text']); ?></a>
            <?php endif; ?>
        </div>
    </div>
    <?php endforeach; ?>
    
    <!-- Navigation Areas -->
    <div class="story-nav story-nav-prev" id="prev-area"></div>
    <div class="story-nav story-nav-next" id="next-area"></div>
</div>

<script>
(function() {
    let currentPage = 0;
    const pages = document.querySelectorAll('.story-page');
    const bars = document.querySelectorAll('.progress-bar');
    const totalPages = pages.length;
    let timer = null;
    
    function goToPage(index) {
        if (index < 0 || index >= totalPages) {
            if (index >= totalPages) {
                window.location.href = '<?php echo SITE_URL; ?>/stories.php';
            }
            return;
        }
        
        pages[currentPage].classList.remove('active');
        bars[currentPage].classList.remove('active');
        bars[currentPage].classList.add('completed');
        
        currentPage = index;
        pages[currentPage].classList.add('active');
        bars[currentPage].classList.add('active');
        
        // Reset future bars
        for (let i = currentPage + 1; i < totalPages; i++) {
            bars[i].classList.remove('active', 'completed');
        }
        
        resetTimer();
    }
    
    function nextPage() { goToPage(currentPage + 1); }
    function prevPage() { goToPage(currentPage - 1); }
    
    function resetTimer() {
        clearTimeout(timer);
        timer = setTimeout(nextPage, 5000);
    }
    
    document.getElementById('next-area').addEventListener('click', nextPage);
    document.getElementById('prev-area').addEventListener('click', prevPage);
    
    // Keyboard navigation
    document.addEventListener('keydown', (e) => {
        if (e.key === 'ArrowRight') nextPage();
        if (e.key === 'ArrowLeft') prevPage();
    });
    
    // Start auto-advance
    resetTimer();
})();
</script>

</body>
</html>
