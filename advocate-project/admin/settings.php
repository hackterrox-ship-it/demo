<?php
/**
 * Admin - Website Settings
 */

require_once __DIR__ . '/includes/auth.php';
requireLogin();

$db = getDB();
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $settings = [
        'firm_name', 'address', 'phone', 'email', 'whatsapp',
        'facebook', 'twitter', 'linkedin', 'instagram', 'youtube',
        'footer_content', 'google_analytics', 'search_console',
        'advocate_name', 'advocate_bio', 'advocate_experience',
        'advocate_cases', 'advocate_success_rate', 'advocate_satisfaction'
    ];
    
    foreach ($settings as $key) {
        if (isset($_POST[$key])) {
            $value = $_POST[$key]; // Don't sanitize google_analytics (it contains script tags)
            if ($key !== 'google_analytics') {
                $value = sanitizeInput($value);
            }
            $stmt = $db->prepare("UPDATE website_settings SET setting_value = ? WHERE setting_key = ?");
            $stmt->execute([$value, $key]);
        }
    }
    
    // Handle logo upload
    if (isset($_FILES['logo']) && $_FILES['logo']['error'] === UPLOAD_ERR_OK) {
        $allowed = ['image/jpeg', 'image/png', 'image/svg+xml', 'image/webp'];
        if (in_array($_FILES['logo']['type'], $allowed)) {
            $ext = pathinfo($_FILES['logo']['name'], PATHINFO_EXTENSION);
            $filename = 'logo_' . time() . '.' . $ext;
            move_uploaded_file($_FILES['logo']['tmp_name'], UPLOAD_PATH . 'general/' . $filename);
            $db->prepare("UPDATE website_settings SET setting_value = ? WHERE setting_key = 'logo'")->execute([$filename]);
        }
    }
    
    logAdminAction($_SESSION['admin_id'], 'update_settings', 'settings', null);
    $message = 'Settings updated successfully!';
}

// Get current settings
$settings = $db->query("SELECT setting_key, setting_value FROM website_settings")->fetchAll(PDO::FETCH_KEY_PAIR);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Settings - Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/admin.css">
</head>
<body>

<aside class="admin-sidebar">
    <div class="sidebar-brand">
        <h2><i class="fas fa-balance-scale"></i> Admin Panel</h2>
        <p><?php echo sanitizeOutput($settings['firm_name'] ?? ''); ?></p>
    </div>
    <nav class="sidebar-nav">
        <a href="index.php"><i class="fas fa-home"></i> Dashboard</a>
        <div class="sidebar-section">Content</div>
        <a href="stories.php"><i class="fas fa-book-open"></i> Web Stories</a>
        <a href="blogs.php"><i class="fas fa-newspaper"></i> Blog Posts</a>
        <a href="testimonials.php"><i class="fas fa-quote-right"></i> Testimonials</a>
        <div class="sidebar-section">Leads</div>
        <a href="leads.php"><i class="fas fa-users"></i> Contact Leads</a>
        <a href="consultations.php"><i class="fas fa-calendar-check"></i> Consultations</a>
        <div class="sidebar-section">System</div>
        <a href="settings.php" class="active"><i class="fas fa-cog"></i> Settings</a>
        <a href="analytics.php"><i class="fas fa-chart-bar"></i> Analytics</a>
        <a href="index.php?logout=1"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </nav>
</aside>

<main class="admin-main">
    <div class="admin-topbar">
        <h1>Website Settings</h1>
    </div>
    
    <?php if ($message): ?>
    <div style="padding: 12px 20px; background: rgba(52,199,89,0.1); color: #1b7a3a; border-radius: 8px; margin-bottom: 20px; font-size: 14px;">
        <i class="fas fa-check-circle"></i> <?php echo $message; ?>
    </div>
    <?php endif; ?>
    
    <form method="POST" enctype="multipart/form-data">
        <!-- General Settings -->
        <div class="admin-form" style="margin-bottom: 24px;">
            <h3 style="font-size: 16px; font-weight: 600; margin-bottom: 20px; padding-bottom: 12px; border-bottom: 1px solid var(--admin-border);">
                <i class="fas fa-building"></i> General Information
            </h3>
            
            <div class="admin-form-row">
                <div class="admin-form-group">
                    <label>Law Firm Name</label>
                    <input type="text" name="firm_name" class="admin-form-control" value="<?php echo sanitizeOutput($settings['firm_name'] ?? ''); ?>">
                </div>
                <div class="admin-form-group">
                    <label>Logo</label>
                    <input type="file" name="logo" class="admin-form-control" accept="image/*">
                    <?php if (!empty($settings['logo'])): ?>
                    <small style="color: var(--admin-muted);">Current: <?php echo sanitizeOutput($settings['logo']); ?></small>
                    <?php endif; ?>
                </div>
            </div>
            
            <div class="admin-form-group">
                <label>Office Address</label>
                <textarea name="address" class="admin-form-control" rows="2"><?php echo sanitizeOutput($settings['address'] ?? ''); ?></textarea>
            </div>
            
            <div class="admin-form-row">
                <div class="admin-form-group">
                    <label>Phone</label>
                    <input type="text" name="phone" class="admin-form-control" value="<?php echo sanitizeOutput($settings['phone'] ?? ''); ?>">
                </div>
                <div class="admin-form-group">
                    <label>Email</label>
                    <input type="email" name="email" class="admin-form-control" value="<?php echo sanitizeOutput($settings['email'] ?? ''); ?>">
                </div>
            </div>
            
            <div class="admin-form-group">
                <label>WhatsApp Number (with country code, no spaces)</label>
                <input type="text" name="whatsapp" class="admin-form-control" value="<?php echo sanitizeOutput($settings['whatsapp'] ?? ''); ?>" placeholder="+919876543210">
            </div>
            
            <div class="admin-form-group">
                <label>Footer Content</label>
                <textarea name="footer_content" class="admin-form-control" rows="2"><?php echo sanitizeOutput($settings['footer_content'] ?? ''); ?></textarea>
            </div>
        </div>
        
        <!-- Advocate Profile -->
        <div class="admin-form" style="margin-bottom: 24px;">
            <h3 style="font-size: 16px; font-weight: 600; margin-bottom: 20px; padding-bottom: 12px; border-bottom: 1px solid var(--admin-border);">
                <i class="fas fa-user-tie"></i> Advocate Profile
            </h3>
            
            <div class="admin-form-row">
                <div class="admin-form-group">
                    <label>Advocate Name</label>
                    <input type="text" name="advocate_name" class="admin-form-control" value="<?php echo sanitizeOutput($settings['advocate_name'] ?? ''); ?>">
                </div>
                <div class="admin-form-group">
                    <label>Years of Experience</label>
                    <input type="number" name="advocate_experience" class="admin-form-control" value="<?php echo sanitizeOutput($settings['advocate_experience'] ?? ''); ?>">
                </div>
            </div>
            
            <div class="admin-form-group">
                <label>Biography</label>
                <textarea name="advocate_bio" class="admin-form-control" rows="4"><?php echo sanitizeOutput($settings['advocate_bio'] ?? ''); ?></textarea>
            </div>
            
            <div class="admin-form-row">
                <div class="admin-form-group">
                    <label>Cases Handled</label>
                    <input type="number" name="advocate_cases" class="admin-form-control" value="<?php echo sanitizeOutput($settings['advocate_cases'] ?? ''); ?>">
                </div>
                <div class="admin-form-group">
                    <label>Success Rate (%)</label>
                    <input type="number" name="advocate_success_rate" class="admin-form-control" value="<?php echo sanitizeOutput($settings['advocate_success_rate'] ?? ''); ?>">
                </div>
            </div>
            
            <div class="admin-form-group">
                <label>Client Satisfaction (%)</label>
                <input type="number" name="advocate_satisfaction" class="admin-form-control" value="<?php echo sanitizeOutput($settings['advocate_satisfaction'] ?? ''); ?>">
            </div>
        </div>
        
        <!-- Social Links -->
        <div class="admin-form" style="margin-bottom: 24px;">
            <h3 style="font-size: 16px; font-weight: 600; margin-bottom: 20px; padding-bottom: 12px; border-bottom: 1px solid var(--admin-border);">
                <i class="fas fa-share-alt"></i> Social Links
            </h3>
            
            <div class="admin-form-row">
                <div class="admin-form-group">
                    <label>Facebook</label>
                    <input type="url" name="facebook" class="admin-form-control" value="<?php echo sanitizeOutput($settings['facebook'] ?? ''); ?>">
                </div>
                <div class="admin-form-group">
                    <label>Twitter / X</label>
                    <input type="url" name="twitter" class="admin-form-control" value="<?php echo sanitizeOutput($settings['twitter'] ?? ''); ?>">
                </div>
            </div>
            
            <div class="admin-form-row">
                <div class="admin-form-group">
                    <label>LinkedIn</label>
                    <input type="url" name="linkedin" class="admin-form-control" value="<?php echo sanitizeOutput($settings['linkedin'] ?? ''); ?>">
                </div>
                <div class="admin-form-group">
                    <label>Instagram</label>
                    <input type="url" name="instagram" class="admin-form-control" value="<?php echo sanitizeOutput($settings['instagram'] ?? ''); ?>">
                </div>
            </div>
            
            <div class="admin-form-group">
                <label>YouTube</label>
                <input type="url" name="youtube" class="admin-form-control" value="<?php echo sanitizeOutput($settings['youtube'] ?? ''); ?>">
            </div>
        </div>
        
        <!-- SEO & Analytics -->
        <div class="admin-form" style="margin-bottom: 24px;">
            <h3 style="font-size: 16px; font-weight: 600; margin-bottom: 20px; padding-bottom: 12px; border-bottom: 1px solid var(--admin-border);">
                <i class="fas fa-chart-line"></i> SEO & Analytics
            </h3>
            
            <div class="admin-form-group">
                <label>Google Analytics Code</label>
                <textarea name="google_analytics" class="admin-form-control" rows="4" placeholder="Paste your Google Analytics script tag here"><?php echo $settings['google_analytics'] ?? ''; ?></textarea>
            </div>
            
            <div class="admin-form-group">
                <label>Google Search Console Verification (meta tag content value)</label>
                <input type="text" name="search_console" class="admin-form-control" value="<?php echo sanitizeOutput($settings['search_console'] ?? ''); ?>">
            </div>
        </div>
        
        <button type="submit" class="btn-admin btn-admin-primary btn-admin-lg" style="padding: 14px 32px;">
            <i class="fas fa-save"></i> Save All Settings
        </button>
    </form>
</main>

</body>
</html>
