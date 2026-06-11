<?php
/**
 * Dynamic XML Sitemap Generator
 */

require_once __DIR__ . '/includes/config.php';

header('Content-Type: application/xml; charset=utf-8');

$db = getDB();

echo '<?xml version="1.0" encoding="UTF-8"?>';
?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    <!-- Homepage -->
    <url>
        <loc><?php echo SITE_URL; ?>/</loc>
        <changefreq>daily</changefreq>
        <priority>1.0</priority>
    </url>
    
    <!-- Stories Page -->
    <url>
        <loc><?php echo SITE_URL; ?>/stories.php</loc>
        <changefreq>daily</changefreq>
        <priority>0.8</priority>
    </url>
    
    <!-- Blog Page -->
    <url>
        <loc><?php echo SITE_URL; ?>/blog.php</loc>
        <changefreq>daily</changefreq>
        <priority>0.8</priority>
    </url>
    
    <!-- Published Stories -->
    <?php
    $stories = $db->query("SELECT slug, updated_at FROM stories WHERE status = 'published' ORDER BY published_at DESC");
    while ($story = $stories->fetch()):
    ?>
    <url>
        <loc><?php echo SITE_URL; ?>/stories/<?php echo $story['slug']; ?></loc>
        <lastmod><?php echo date('Y-m-d', strtotime($story['updated_at'])); ?></lastmod>
        <changefreq>weekly</changefreq>
        <priority>0.7</priority>
    </url>
    <?php endwhile; ?>
    
    <!-- Published Blogs -->
    <?php
    $blogs = $db->query("SELECT slug, updated_at FROM blogs WHERE status = 'published' ORDER BY published_at DESC");
    while ($blog = $blogs->fetch()):
    ?>
    <url>
        <loc><?php echo SITE_URL; ?>/blog/<?php echo $blog['slug']; ?></loc>
        <lastmod><?php echo date('Y-m-d', strtotime($blog['updated_at'])); ?></lastmod>
        <changefreq>weekly</changefreq>
        <priority>0.7</priority>
    </url>
    <?php endwhile; ?>
</urlset>
