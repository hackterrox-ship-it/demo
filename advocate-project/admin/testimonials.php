<?php
/**
 * Admin - Testimonials Management
 */

require_once __DIR__ . '/includes/auth.php';
requireLogin();

$db = getDB();
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'create' || $action === 'update') {
        $clientName = sanitizeInput($_POST['client_name'] ?? '');
        $designation = sanitizeInput($_POST['client_designation'] ?? '');
        $review = sanitizeInput($_POST['review'] ?? '');
        $rating = (int)($_POST['rating'] ?? 5);
        $isFeatured = isset($_POST['is_featured']) ? 1 : 0;
        $isActive = isset($_POST['is_active']) ? 1 : 0;
        $order = (int)($_POST['display_order'] ?? 0);
        
        if ($action === 'create') {
            $stmt = $db->prepare("INSERT INTO testimonials (client_name, client_designation, review, rating, is_featured, is_active, display_order) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$clientName, $designation, $review, $rating, $isFeatured, $isActive, $order]);
            $message = 'Testimonial created!';
        } else {
            $id = (int)$_POST['testimonial_id'];
            $stmt = $db->prepare("UPDATE testimonials SET client_name=?, client_designation=?, review=?, rating=?, is_featured=?, is_active=?, display_order=? WHERE id=?");
            $stmt->execute([$clientName, $designation, $review, $rating, $isFeatured, $isActive, $order, $id]);
            $message = 'Testimonial updated!';
        }
    }
    
    if ($action === 'delete') {
        $id = (int)$_POST['testimonial_id'];
        $db->prepare("DELETE FROM testimonials WHERE id = ?")->execute([$id]);
        $message = 'Testimonial deleted!';
    }
}

$testimonials = $db->query("SELECT * FROM testimonials ORDER BY display_order ASC, created_at DESC")->fetchAll();

$editTestimonial = null;
if (isset($_GET['edit'])) {
    $stmt = $db->prepare("SELECT * FROM testimonials WHERE id = ?");
    $stmt->execute([(int)$_GET['edit']]);
    $editTestimonial = $stmt->fetch();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Testimonials - Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/admin.css">
</head>
<body>

<aside class="admin-sidebar">
    <div class="sidebar-brand">
        <h2><i class="fas fa-balance-scale"></i> Admin Panel</h2>
        <p><?php echo sanitizeOutput(getSetting('firm_name')); ?></p>
    </div>
    <nav class="sidebar-nav">
        <a href="index.php"><i class="fas fa-home"></i> Dashboard</a>
        <div class="sidebar-section">Content</div>
        <a href="stories.php"><i class="fas fa-book-open"></i> Web Stories</a>
        <a href="blogs.php"><i class="fas fa-newspaper"></i> Blog Posts</a>
        <a href="testimonials.php" class="active"><i class="fas fa-quote-right"></i> Testimonials</a>
        <div class="sidebar-section">Leads</div>
        <a href="leads.php"><i class="fas fa-users"></i> Contact Leads</a>
        <a href="consultations.php"><i class="fas fa-calendar-check"></i> Consultations</a>
        <div class="sidebar-section">System</div>
        <a href="settings.php"><i class="fas fa-cog"></i> Settings</a>
        <a href="analytics.php"><i class="fas fa-chart-bar"></i> Analytics</a>
        <a href="index.php?logout=1"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </nav>
</aside>

<main class="admin-main">
    <div class="admin-topbar">
        <h1><?php echo $editTestimonial ? 'Edit Testimonial' : (isset($_GET['create']) ? 'Add Testimonial' : 'Testimonials'); ?></h1>
        <?php if (!isset($_GET['create']) && !$editTestimonial): ?>
        <a href="testimonials.php?create=1" class="btn-admin btn-admin-primary"><i class="fas fa-plus"></i> Add Testimonial</a>
        <?php else: ?>
        <a href="testimonials.php" class="btn-admin btn-admin-outline"><i class="fas fa-arrow-left"></i> Back</a>
        <?php endif; ?>
    </div>
    
    <?php if ($message): ?>
    <div style="padding: 12px 20px; background: rgba(52,199,89,0.1); color: #1b7a3a; border-radius: 8px; margin-bottom: 20px; font-size: 14px;">
        <i class="fas fa-check-circle"></i> <?php echo $message; ?>
    </div>
    <?php endif; ?>
    
    <?php if (isset($_GET['create']) || $editTestimonial): ?>
    <form method="POST" class="admin-form">
        <input type="hidden" name="action" value="<?php echo $editTestimonial ? 'update' : 'create'; ?>">
        <?php if ($editTestimonial): ?>
        <input type="hidden" name="testimonial_id" value="<?php echo $editTestimonial['id']; ?>">
        <?php endif; ?>
        
        <div class="admin-form-row">
            <div class="admin-form-group">
                <label>Client Name *</label>
                <input type="text" name="client_name" class="admin-form-control" required value="<?php echo sanitizeOutput($editTestimonial['client_name'] ?? ''); ?>">
            </div>
            <div class="admin-form-group">
                <label>Designation</label>
                <input type="text" name="client_designation" class="admin-form-control" value="<?php echo sanitizeOutput($editTestimonial['client_designation'] ?? ''); ?>">
            </div>
        </div>
        
        <div class="admin-form-group">
            <label>Review *</label>
            <textarea name="review" class="admin-form-control" rows="4" required><?php echo sanitizeOutput($editTestimonial['review'] ?? ''); ?></textarea>
        </div>
        
        <div class="admin-form-row">
            <div class="admin-form-group">
                <label>Rating (1-5)</label>
                <select name="rating" class="admin-form-control">
                    <?php for ($i = 5; $i >= 1; $i--): ?>
                    <option value="<?php echo $i; ?>" <?php echo ($editTestimonial && $editTestimonial['rating'] == $i) ? 'selected' : ($i == 5 ? 'selected' : ''); ?>><?php echo $i; ?> Stars</option>
                    <?php endfor; ?>
                </select>
            </div>
            <div class="admin-form-group">
                <label>Display Order</label>
                <input type="number" name="display_order" class="admin-form-control" value="<?php echo $editTestimonial['display_order'] ?? 0; ?>">
            </div>
        </div>
        
        <div style="display: flex; gap: 24px; margin-bottom: 20px;">
            <label style="display: flex; align-items: center; gap: 8px; font-size: 14px; cursor: pointer;">
                <input type="checkbox" name="is_featured" <?php echo (!$editTestimonial || $editTestimonial['is_featured']) ? 'checked' : ''; ?>> Featured
            </label>
            <label style="display: flex; align-items: center; gap: 8px; font-size: 14px; cursor: pointer;">
                <input type="checkbox" name="is_active" <?php echo (!$editTestimonial || $editTestimonial['is_active']) ? 'checked' : ''; ?>> Active
            </label>
        </div>
        
        <button type="submit" class="btn-admin btn-admin-primary"><i class="fas fa-save"></i> <?php echo $editTestimonial ? 'Update' : 'Create'; ?></button>
    </form>
    
    <?php else: ?>
    <div class="admin-table-container">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Client</th>
                    <th>Review</th>
                    <th>Rating</th>
                    <th>Featured</th>
                    <th>Active</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($testimonials as $t): ?>
                <tr>
                    <td><strong><?php echo sanitizeOutput($t['client_name']); ?></strong><br><small style="color: var(--admin-muted);"><?php echo sanitizeOutput($t['client_designation']); ?></small></td>
                    <td style="max-width: 300px;"><?php echo sanitizeOutput(substr($t['review'], 0, 100)); ?>...</td>
                    <td><?php echo str_repeat('⭐', $t['rating']); ?></td>
                    <td><?php echo $t['is_featured'] ? '<span class="badge badge-success">Yes</span>' : '<span class="badge badge-default">No</span>'; ?></td>
                    <td><?php echo $t['is_active'] ? '<span class="badge badge-success">Yes</span>' : '<span class="badge badge-danger">No</span>'; ?></td>
                    <td>
                        <a href="testimonials.php?edit=<?php echo $t['id']; ?>" class="btn-admin btn-admin-outline btn-admin-sm"><i class="fas fa-edit"></i></a>
                        <form method="POST" style="display: inline;" onsubmit="return confirm('Delete?')">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="testimonial_id" value="<?php echo $t['id']; ?>">
                            <button type="submit" class="btn-admin btn-admin-danger btn-admin-sm"><i class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>
</main>

</body>
</html>
