<?php
/**
 * Admin - Web Stories Management
 */

require_once __DIR__ . '/includes/auth.php';
requireLogin();

$db = getDB();
$message = '';
$error = '';

// Handle actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'create' || $action === 'update') {
        $title = sanitizeInput($_POST['title'] ?? '');
        $slug = generateSlug($_POST['slug'] ?? $title);
        $categoryId = (int)($_POST['category_id'] ?? 0) ?: null;
        $author = sanitizeInput($_POST['author'] ?? '');
        $metaTitle = sanitizeInput($_POST['meta_title'] ?? '');
        $metaDesc = sanitizeInput($_POST['meta_description'] ?? '');
        $focusKeyword = sanitizeInput($_POST['focus_keyword'] ?? '');
        $status = sanitizeInput($_POST['status'] ?? 'draft');
        
        // Handle cover image upload
        $coverImage = $_POST['existing_cover'] ?? '';
        if (isset($_FILES['cover_image']) && $_FILES['cover_image']['error'] === UPLOAD_ERR_OK) {
            $allowed = ['image/jpeg', 'image/png', 'image/webp'];
            if (in_array($_FILES['cover_image']['type'], $allowed)) {
                $ext = pathinfo($_FILES['cover_image']['name'], PATHINFO_EXTENSION);
                $coverImage = 'story_' . time() . '_' . uniqid() . '.' . $ext;
                move_uploaded_file($_FILES['cover_image']['tmp_name'], UPLOAD_PATH . 'stories/' . $coverImage);
            }
        }
        
        if ($action === 'create') {
            $stmt = $db->prepare("INSERT INTO stories (title, slug, category_id, author, cover_image, meta_title, meta_description, focus_keyword, status, published_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $publishedAt = $status === 'published' ? date('Y-m-d H:i:s') : null;
            $stmt->execute([$title, $slug, $categoryId, $author, $coverImage, $metaTitle, $metaDesc, $focusKeyword, $status, $publishedAt]);
            $storyId = $db->lastInsertId();
            
            // Save story pages
            if (isset($_POST['pages'])) {
                foreach ($_POST['pages'] as $order => $page) {
                    $stmt = $db->prepare("INSERT INTO story_pages (story_id, page_order, heading, description, background_color, cta_text, cta_url) VALUES (?, ?, ?, ?, ?, ?, ?)");
                    $stmt->execute([$storyId, $order, $page['heading'] ?? '', $page['description'] ?? '', $page['bg_color'] ?? '#000000', $page['cta_text'] ?? '', $page['cta_url'] ?? '']);
                }
            }
            
            logAdminAction($_SESSION['admin_id'], 'create_story', 'story', $storyId);
            $message = 'Story created successfully!';
        } elseif ($action === 'update') {
            $storyId = (int)$_POST['story_id'];
            $stmt = $db->prepare("UPDATE stories SET title=?, slug=?, category_id=?, author=?, cover_image=?, meta_title=?, meta_description=?, focus_keyword=?, status=?, published_at=CASE WHEN ?='published' AND published_at IS NULL THEN NOW() ELSE published_at END WHERE id=?");
            $stmt->execute([$title, $slug, $categoryId, $author, $coverImage, $metaTitle, $metaDesc, $focusKeyword, $status, $status, $storyId]);
            
            // Update pages - delete and re-insert
            $db->prepare("DELETE FROM story_pages WHERE story_id = ?")->execute([$storyId]);
            if (isset($_POST['pages'])) {
                foreach ($_POST['pages'] as $order => $page) {
                    $stmt = $db->prepare("INSERT INTO story_pages (story_id, page_order, heading, description, background_color, cta_text, cta_url) VALUES (?, ?, ?, ?, ?, ?, ?)");
                    $stmt->execute([$storyId, $order, $page['heading'] ?? '', $page['description'] ?? '', $page['bg_color'] ?? '#000000', $page['cta_text'] ?? '', $page['cta_url'] ?? '']);
                }
            }
            
            logAdminAction($_SESSION['admin_id'], 'update_story', 'story', $storyId);
            $message = 'Story updated successfully!';
        }
    }
    
    if ($action === 'delete') {
        $storyId = (int)$_POST['story_id'];
        $db->prepare("DELETE FROM stories WHERE id = ?")->execute([$storyId]);
        logAdminAction($_SESSION['admin_id'], 'delete_story', 'story', $storyId);
        $message = 'Story deleted successfully!';
    }
}

// Get stories
$stories = $db->query("SELECT s.*, sc.name as category_name FROM stories s LEFT JOIN story_categories sc ON s.category_id = sc.id ORDER BY s.created_at DESC")->fetchAll();
$categories = $db->query("SELECT * FROM story_categories WHERE is_active = 1 ORDER BY name")->fetchAll();

// Edit mode
$editStory = null;
$editPages = [];
if (isset($_GET['edit'])) {
    $editId = (int)$_GET['edit'];
    $stmt = $db->prepare("SELECT * FROM stories WHERE id = ?");
    $stmt->execute([$editId]);
    $editStory = $stmt->fetch();
    if ($editStory) {
        $stmt = $db->prepare("SELECT * FROM story_pages WHERE story_id = ? ORDER BY page_order");
        $stmt->execute([$editId]);
        $editPages = $stmt->fetchAll();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Web Stories - Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/admin.css">
</head>
<body>

<!-- Sidebar -->
<aside class="admin-sidebar">
    <div class="sidebar-brand">
        <h2><i class="fas fa-balance-scale"></i> Admin Panel</h2>
        <p><?php echo sanitizeOutput(getSetting('firm_name')); ?></p>
    </div>
    <nav class="sidebar-nav">
        <a href="index.php"><i class="fas fa-home"></i> Dashboard</a>
        <div class="sidebar-section">Content</div>
        <a href="stories.php" class="active"><i class="fas fa-book-open"></i> Web Stories</a>
        <a href="blogs.php"><i class="fas fa-newspaper"></i> Blog Posts</a>
        <a href="testimonials.php"><i class="fas fa-quote-right"></i> Testimonials</a>
        <div class="sidebar-section">Leads</div>
        <a href="leads.php"><i class="fas fa-users"></i> Contact Leads</a>
        <a href="consultations.php"><i class="fas fa-calendar-check"></i> Consultations</a>
        <div class="sidebar-section">System</div>
        <a href="settings.php"><i class="fas fa-cog"></i> Settings</a>
        <a href="analytics.php"><i class="fas fa-chart-bar"></i> Analytics</a>
        <a href="?logout=1"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </nav>
</aside>

<main class="admin-main">
    <div class="admin-topbar">
        <h1><?php echo $editStory ? 'Edit Story' : (isset($_GET['create']) ? 'Create Story' : 'Web Stories'); ?></h1>
        <?php if (!isset($_GET['create']) && !$editStory): ?>
        <a href="stories.php?create=1" class="btn-admin btn-admin-primary"><i class="fas fa-plus"></i> Create Story</a>
        <?php else: ?>
        <a href="stories.php" class="btn-admin btn-admin-outline"><i class="fas fa-arrow-left"></i> Back to List</a>
        <?php endif; ?>
    </div>
    
    <?php if ($message): ?>
    <div style="padding: 12px 20px; background: rgba(52,199,89,0.1); color: #1b7a3a; border-radius: 8px; margin-bottom: 20px; font-size: 14px;">
        <i class="fas fa-check-circle"></i> <?php echo $message; ?>
    </div>
    <?php endif; ?>
    
    <?php if (isset($_GET['create']) || $editStory): ?>
    <!-- Create/Edit Form -->
    <form method="POST" enctype="multipart/form-data" class="admin-form">
        <input type="hidden" name="action" value="<?php echo $editStory ? 'update' : 'create'; ?>">
        <?php if ($editStory): ?>
        <input type="hidden" name="story_id" value="<?php echo $editStory['id']; ?>">
        <input type="hidden" name="existing_cover" value="<?php echo sanitizeOutput($editStory['cover_image']); ?>">
        <?php endif; ?>
        
        <div class="admin-form-row">
            <div class="admin-form-group">
                <label>Story Title *</label>
                <input type="text" name="title" class="admin-form-control" required value="<?php echo sanitizeOutput($editStory['title'] ?? ''); ?>">
            </div>
            <div class="admin-form-group">
                <label>Slug</label>
                <input type="text" name="slug" class="admin-form-control" value="<?php echo sanitizeOutput($editStory['slug'] ?? ''); ?>" placeholder="auto-generated-from-title">
            </div>
        </div>
        
        <div class="admin-form-row">
            <div class="admin-form-group">
                <label>Category</label>
                <select name="category_id" class="admin-form-control">
                    <option value="">Select Category</option>
                    <?php foreach ($categories as $cat): ?>
                    <option value="<?php echo $cat['id']; ?>" <?php echo ($editStory && $editStory['category_id'] == $cat['id']) ? 'selected' : ''; ?>>
                        <?php echo sanitizeOutput($cat['name']); ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="admin-form-group">
                <label>Author</label>
                <input type="text" name="author" class="admin-form-control" value="<?php echo sanitizeOutput($editStory['author'] ?? getSetting('advocate_name')); ?>">
            </div>
        </div>
        
        <div class="admin-form-row">
            <div class="admin-form-group">
                <label>Cover Image</label>
                <input type="file" name="cover_image" class="admin-form-control" accept="image/*">
                <?php if ($editStory && $editStory['cover_image']): ?>
                <small style="color: var(--admin-muted);">Current: <?php echo sanitizeOutput($editStory['cover_image']); ?></small>
                <?php endif; ?>
            </div>
            <div class="admin-form-group">
                <label>Status</label>
                <select name="status" class="admin-form-control">
                    <option value="draft" <?php echo ($editStory && $editStory['status'] === 'draft') ? 'selected' : ''; ?>>Draft</option>
                    <option value="published" <?php echo ($editStory && $editStory['status'] === 'published') ? 'selected' : ''; ?>>Published</option>
                    <option value="scheduled" <?php echo ($editStory && $editStory['status'] === 'scheduled') ? 'selected' : ''; ?>>Scheduled</option>
                </select>
            </div>
        </div>
        
        <div class="admin-form-row">
            <div class="admin-form-group">
                <label>Meta Title</label>
                <input type="text" name="meta_title" class="admin-form-control" value="<?php echo sanitizeOutput($editStory['meta_title'] ?? ''); ?>">
            </div>
            <div class="admin-form-group">
                <label>Focus Keyword</label>
                <input type="text" name="focus_keyword" class="admin-form-control" value="<?php echo sanitizeOutput($editStory['focus_keyword'] ?? ''); ?>">
            </div>
        </div>
        
        <div class="admin-form-group">
            <label>Meta Description</label>
            <textarea name="meta_description" class="admin-form-control" rows="2"><?php echo sanitizeOutput($editStory['meta_description'] ?? ''); ?></textarea>
        </div>
        
        <!-- Story Pages Builder -->
        <div style="margin-top: 24px; padding-top: 24px; border-top: 1px solid var(--admin-border);">
            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 16px;">
                <h3 style="font-size: 16px; font-weight: 600;">Story Pages</h3>
                <button type="button" onclick="addStoryPage()" class="btn-admin btn-admin-outline btn-admin-sm">
                    <i class="fas fa-plus"></i> Add Page
                </button>
            </div>
            
            <div id="story-pages-container">
                <?php if ($editPages): ?>
                    <?php foreach ($editPages as $i => $page): ?>
                    <div class="story-page-item" style="border: 1px solid var(--admin-border); border-radius: 8px; padding: 16px; margin-bottom: 12px; background: var(--admin-bg);">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px;">
                            <strong style="font-size: 13px;">Page <?php echo $i + 1; ?></strong>
                            <button type="button" onclick="this.closest('.story-page-item').remove()" style="background: none; border: none; color: var(--admin-danger); cursor: pointer;"><i class="fas fa-trash"></i></button>
                        </div>
                        <div class="admin-form-row">
                            <div><label style="font-size: 12px;">Heading</label><input type="text" name="pages[<?php echo $i; ?>][heading]" class="admin-form-control" value="<?php echo sanitizeOutput($page['heading']); ?>"></div>
                            <div><label style="font-size: 12px;">Background Color</label><input type="color" name="pages[<?php echo $i; ?>][bg_color]" value="<?php echo sanitizeOutput($page['background_color']); ?>" style="height: 40px; width: 100%;"></div>
                        </div>
                        <div style="margin-top: 8px;"><label style="font-size: 12px;">Description</label><textarea name="pages[<?php echo $i; ?>][description]" class="admin-form-control" rows="2"><?php echo sanitizeOutput($page['description']); ?></textarea></div>
                        <div class="admin-form-row" style="margin-top: 8px;">
                            <div><label style="font-size: 12px;">CTA Text</label><input type="text" name="pages[<?php echo $i; ?>][cta_text]" class="admin-form-control" value="<?php echo sanitizeOutput($page['cta_text']); ?>"></div>
                            <div><label style="font-size: 12px;">CTA URL</label><input type="text" name="pages[<?php echo $i; ?>][cta_url]" class="admin-form-control" value="<?php echo sanitizeOutput($page['cta_url']); ?>"></div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
        
        <div style="margin-top: 24px; display: flex; gap: 12px;">
            <button type="submit" class="btn-admin btn-admin-primary"><i class="fas fa-save"></i> <?php echo $editStory ? 'Update Story' : 'Create Story'; ?></button>
            <a href="stories.php" class="btn-admin btn-admin-outline">Cancel</a>
        </div>
    </form>
    
    <?php else: ?>
    <!-- Stories List -->
    <div class="admin-table-container">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Category</th>
                    <th>Status</th>
                    <th>Views</th>
                    <th>Created</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($stories as $story): ?>
                <tr>
                    <td><strong><?php echo sanitizeOutput($story['title']); ?></strong></td>
                    <td><?php echo sanitizeOutput($story['category_name'] ?? '-'); ?></td>
                    <td>
                        <span class="badge badge-<?php echo $story['status'] === 'published' ? 'success' : ($story['status'] === 'scheduled' ? 'warning' : 'default'); ?>">
                            <?php echo $story['status']; ?>
                        </span>
                    </td>
                    <td><?php echo number_format($story['views']); ?></td>
                    <td><?php echo date('M d, Y', strtotime($story['created_at'])); ?></td>
                    <td>
                        <a href="stories.php?edit=<?php echo $story['id']; ?>" class="btn-admin btn-admin-outline btn-admin-sm"><i class="fas fa-edit"></i></a>
                        <form method="POST" style="display: inline;" onsubmit="return confirm('Delete this story?')">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="story_id" value="<?php echo $story['id']; ?>">
                            <button type="submit" class="btn-admin btn-admin-danger btn-admin-sm"><i class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($stories)): ?>
                <tr><td colspan="6" style="text-align: center; color: var(--admin-muted);">No stories yet. Create your first story!</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>
</main>

<script>
let pageCount = <?php echo count($editPages); ?>;

function addStoryPage() {
    const container = document.getElementById('story-pages-container');
    const index = pageCount++;
    const html = `
    <div class="story-page-item" style="border: 1px solid var(--admin-border); border-radius: 8px; padding: 16px; margin-bottom: 12px; background: var(--admin-bg);">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px;">
            <strong style="font-size: 13px;">Page ${index + 1}</strong>
            <button type="button" onclick="this.closest('.story-page-item').remove()" style="background: none; border: none; color: var(--admin-danger); cursor: pointer;"><i class="fas fa-trash"></i></button>
        </div>
        <div class="admin-form-row">
            <div><label style="font-size: 12px;">Heading</label><input type="text" name="pages[${index}][heading]" class="admin-form-control"></div>
            <div><label style="font-size: 12px;">Background Color</label><input type="color" name="pages[${index}][bg_color]" value="#1d1d1f" style="height: 40px; width: 100%;"></div>
        </div>
        <div style="margin-top: 8px;"><label style="font-size: 12px;">Description</label><textarea name="pages[${index}][description]" class="admin-form-control" rows="2"></textarea></div>
        <div class="admin-form-row" style="margin-top: 8px;">
            <div><label style="font-size: 12px;">CTA Text</label><input type="text" name="pages[${index}][cta_text]" class="admin-form-control"></div>
            <div><label style="font-size: 12px;">CTA URL</label><input type="text" name="pages[${index}][cta_url]" class="admin-form-control"></div>
        </div>
    </div>`;
    container.insertAdjacentHTML('beforeend', html);
}
</script>

</body>
</html>
