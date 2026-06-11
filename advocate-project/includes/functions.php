<?php
/**
 * Common Functions
 * Advocate Website
 */

require_once __DIR__ . '/config.php';

// Get all practice areas
function getPracticeAreas() {
    $db = getDB();
    $stmt = $db->query("SELECT * FROM practice_areas WHERE is_active = 1 ORDER BY display_order ASC");
    return $stmt->fetchAll();
}

// Get all testimonials
function getTestimonials($featured = false) {
    $db = getDB();
    $sql = "SELECT * FROM testimonials WHERE is_active = 1";
    if ($featured) $sql .= " AND is_featured = 1";
    $sql .= " ORDER BY display_order ASC";
    $stmt = $db->query($sql);
    return $stmt->fetchAll();
}

// Get published stories
function getPublishedStories($limit = 12, $category = null) {
    $db = getDB();
    $sql = "SELECT s.*, sc.name as category_name FROM stories s 
            LEFT JOIN story_categories sc ON s.category_id = sc.id 
            WHERE s.status = 'published'";
    $params = [];
    
    if ($category) {
        $sql .= " AND sc.slug = ?";
        $params[] = $category;
    }
    
    $sql .= " ORDER BY s.published_at DESC LIMIT ?";
    $params[] = (int)$limit;
    
    $stmt = $db->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

// Get single story
function getStoryBySlug($slug) {
    $db = getDB();
    $stmt = $db->prepare("SELECT s.*, sc.name as category_name FROM stories s 
                          LEFT JOIN story_categories sc ON s.category_id = sc.id 
                          WHERE s.slug = ? AND s.status = 'published'");
    $stmt->execute([$slug]);
    return $stmt->fetch();
}

// Get story pages
function getStoryPages($storyId) {
    $db = getDB();
    $stmt = $db->prepare("SELECT * FROM story_pages WHERE story_id = ? ORDER BY page_order ASC");
    $stmt->execute([$storyId]);
    return $stmt->fetchAll();
}

// Get published blogs
function getPublishedBlogs($limit = 10, $category = null) {
    $db = getDB();
    $sql = "SELECT b.*, bc.name as category_name FROM blogs b 
            LEFT JOIN blog_categories bc ON b.category_id = bc.id 
            WHERE b.status = 'published'";
    $params = [];
    
    if ($category) {
        $sql .= " AND bc.slug = ?";
        $params[] = $category;
    }
    
    $sql .= " ORDER BY b.published_at DESC LIMIT ?";
    $params[] = (int)$limit;
    
    $stmt = $db->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

// Get single blog
function getBlogBySlug($slug) {
    $db = getDB();
    $stmt = $db->prepare("SELECT b.*, bc.name as category_name FROM blogs b 
                          LEFT JOIN blog_categories bc ON b.category_id = bc.id 
                          WHERE b.slug = ? AND b.status = 'published'");
    $stmt->execute([$slug]);
    return $stmt->fetch();
}

// Get story categories
function getStoryCategories() {
    $db = getDB();
    $stmt = $db->query("SELECT * FROM story_categories WHERE is_active = 1 ORDER BY name ASC");
    return $stmt->fetchAll();
}

// Get blog categories
function getBlogCategories() {
    $db = getDB();
    $stmt = $db->query("SELECT * FROM blog_categories WHERE is_active = 1 ORDER BY name ASC");
    return $stmt->fetchAll();
}

// Submit contact form
function submitContactForm($data) {
    $db = getDB();
    $stmt = $db->prepare("INSERT INTO contact_leads (name, email, phone, case_type, message, source, ip_address) VALUES (?, ?, ?, ?, ?, 'contact_form', ?)");
    return $stmt->execute([
        sanitizeInput($data['name']),
        sanitizeInput($data['email']),
        sanitizeInput($data['phone'] ?? ''),
        sanitizeInput($data['case_type'] ?? ''),
        sanitizeInput($data['message'] ?? ''),
        $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0'
    ]);
}

// Submit consultation request
function submitConsultation($data) {
    $db = getDB();
    $stmt = $db->prepare("INSERT INTO consultations (name, email, phone, preferred_date, preferred_time, case_type, message, ip_address) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    return $stmt->execute([
        sanitizeInput($data['name']),
        sanitizeInput($data['email']),
        sanitizeInput($data['phone']),
        sanitizeInput($data['date'] ?? null),
        sanitizeInput($data['time'] ?? null),
        sanitizeInput($data['case_type'] ?? ''),
        sanitizeInput($data['message'] ?? ''),
        $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0'
    ]);
}

// Submit disclaimer lead
function submitDisclaimerLead($data) {
    $db = getDB();
    $stmt = $db->prepare("INSERT INTO contact_leads (name, email, phone, source, ip_address) VALUES ('Visitor', ?, ?, 'disclaimer_popup', ?)");
    return $stmt->execute([
        sanitizeInput($data['email'] ?? ''),
        sanitizeInput($data['phone'] ?? ''),
        $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0'
    ]);
}

// Increment story views
function incrementStoryViews($storyId) {
    $db = getDB();
    $stmt = $db->prepare("UPDATE stories SET views = views + 1 WHERE id = ?");
    $stmt->execute([$storyId]);
}

// Increment blog views
function incrementBlogViews($blogId) {
    $db = getDB();
    $stmt = $db->prepare("UPDATE blogs SET views = views + 1 WHERE id = ?");
    $stmt->execute([$blogId]);
}
