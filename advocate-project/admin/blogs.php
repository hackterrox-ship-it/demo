<?php
/**
 * Admin - Blog Management
 */

require_once __DIR__ . '/includes/auth.php';
requireLogin();

$db = getDB();
$message = '';

// Handle actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'create' || $action === 'update') {
        $title = sanitizeInput($_POST['title'] ?? '');
        $slug = generateSlug($_POST['slug'] ?? $title);
        $content = $_POST['content'] ?? '';
        $excerpt = sanitizeInput($_POST['excerpt'] ?? '');
        $categoryId = (int)($_POST['category_id'] ?? 0) ?: null;
        $tags = sanitizeInput($_POST['tags'] ?? '');
        $author = sanitizeInput($_POST['author'] ?? '');
        $metaTitle = sanitizeInput($_POST['meta_title'] ?? '');
        $metaDesc = sanitizeInput($_POST['meta_description'] ?? '');
        $focusKeyword = sanitizeInput($_POST['focus_keyword'] ?? '');
        $status = sanitizeInput($_POST['status'] ?? 'draft');
        
        // Handle featured image upload
        $featuredImage = $_POST['existing_image'] ?? '';
        if (isset($_FILES['featured_image']) && $_FILES['featured_image']['error'] === UPLOAD_ERR_OK) {
            $allowed = ['image/jpeg', 'image/png', 'image/webp'];
            if (in_array($_FILES['featured_image']['type'], $allowed)) {
                $ext = pathinfo($_FILES['featured_image']['name'], PATHINFO_EXTENSION);
                $featuredImage = 'blog_' . time() . '_' . uniqid() . '.' . $ext;
                move_uploaded_file($_FILES['featured_image']['tmp_name'], UPLOAD_PATH . 'blog/' . $featuredImage);
            }
        }
        
        if ($action === 'create') {
            $stmt = $db->prepare("INSERT INTO blogs (title, slug, content, excerpt, featured_image, category_id, tags, author, meta_title, meta_description, focus_keyword, status, published_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $publishedAt = $status === 'published' ? date('Y-m-d H:i:s') : null;
            $stmt->execute([$title, $slug, $content, $excerpt, $featuredImage, $categoryId, $tags, $author, $metaTitle, $metaDesc, $focusKeyword, $status, $publishedAt]);
            logAdminAction($_SESSION['admin_id'], 'create_blog', 'blog', $db->lastInsertId());
            $message = 'Blog post created successfully!';
        } elseif ($action === 'update') {
            $blogId = (int)$_POST['blog_id'];
            $stmt = $db->prepare("UPDATE blogs SET title=?, slug=?, content=?, excerpt=?, featured_image=?, category_id=?, tags=?, author=?, meta_title=?, meta_description=?, focus_keyword=?, status=?, published_at=CASE WHEN ?='published' AND published_at IS NULL THEN NOW() ELSE published_at END WHERE id=?");
            $stmt->execute([$title, $slug, $content, $excerpt, $featuredImage, $categoryId, $tags, $author, $metaTitle, $metaDesc, $focusKeyword, $status, $status, $blogId]);
            logAdminAction($_SESSION['admin_id'], 'update_blog', 'blog', $blogId);
            $message = 'Blog post updated successfully!';
        }
    }
    
    if ($action === 'delete') {
        $blogId = (int)$_POST['blog_id'];
        $db->prepare("DELETE FROM blogs WHERE id = ?")->execute([$blogId]);
        logAdminAction($_SESSION['admin_id'], 'delete_blog', 'blog', $blogId);
        $message = 'Blog post deleted successfully!';
    }
}

$blogs = $db->query("SELECT b.*, bc.name as category_name FROM blogs b LEFT JOIN blog_categories bc ON b.category_id = bc.id ORDER BY b.created_at DESC")->fetchAll();
$categories = $db->query("SELECT * FROM blog_categories WHERE is_active = 1 ORDER BY name")->fetchAll();

// Edit mode
$editBlog = null;
if (isset($_GET['edit'])) {
    $stmt = $db->prepare("SELECT * FROM blogs WHERE id = ?");
    $stmt->execute([(int)$_GET['edit']]);
    $editBlog = $stmt->fetch();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog Posts - Admin</title>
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
        <a href="blogs.php" class="active"><i class="fas fa-newspaper"></i> Blog Posts</a>
        <a href="testimonials.php"><i class="fas fa-quote-right"></i> Testimonials</a>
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
        <h1><?php echo $editBlog ? 'Edit Blog Post' : (isset($_GET['create']) ? 'Create Blog Post' : 'Blog Posts'); ?></h1>
        <?php if (!isset($_GET['create']) && !$editBlog): ?>
        <a href="blogs.php?create=1" class="btn-admin btn-admin-primary"><i class="fas fa-plus"></i> Create Post</a>
        <?php else: ?>
        <a href="blogs.php" class="btn-admin btn-admin-outline"><i class="fas fa-arrow-left"></i> Back to List</a>
        <?php endif; ?>
    </div>
    
    <?php if ($message): ?>
    <div style="padding: 12px 20px; background: rgba(52,199,89,0.1); color: #1b7a3a; border-radius: 8px; margin-bottom: 20px; font-size: 14px;">
        <i class="fas fa-check-circle"></i> <?php echo $message; ?>
    </div>
    <?php endif; ?>
    
    <?php if (isset($_GET['create']) || $editBlog): ?>
    <!-- Create/Edit Form -->
    <form method="POST" enctype="multipart/form-data" class="admin-form">
        <input type="hidden" name="action" value="<?php echo $editBlog ? 'update' : 'create'; ?>">
        <?php if ($editBlog): ?>
        <input type="hidden" name="blog_id" value="<?php echo $editBlog['id']; ?>">
        <input type="hidden" name="existing_image" value="<?php echo sanitizeOutput($editBlog['featured_image']); ?>">
        <?php endif; ?>
        
        <div class="admin-form-row">
            <div class="admin-form-group">
                <label>Post Title *</label>
                <input type="text" name="title" class="admin-form-control" required value="<?php echo sanitizeOutput($editBlog['title'] ?? ''); ?>">
            </div>
            <div class="admin-form-group">
                <label>Slug</label>
                <input type="text" name="slug" class="admin-form-control" value="<?php echo sanitizeOutput($editBlog['slug'] ?? ''); ?>" placeholder="auto-generated">
            </div>
        </div>
        
        <div class="admin-form-group">
            <label>Content *</label>
            <textarea name="content" class="admin-form-control" rows="12" required><?php echo $editBlog ? $editBlog['content'] : ''; ?></textarea>
            <small style="color: var(--admin-muted);">HTML is supported for formatting.</small>
        </div>
        
        <div class="admin-form-group">
            <label>Excerpt</label>
            <textarea name="excerpt" class="admin-form-control" rows="2"><?php echo sanitizeOutput($editBlog['excerpt'] ?? ''); ?></textarea>
        </div>
        
        <div class="admin-form-row">
            <div class="admin-form-group">
                <label>Category</label>
                <select name="category_id" class="admin-form-control">
                    <option value="">Select Category</option>
                    <?php foreach ($categories as $cat): ?>
                    <option value="<?php echo $cat['id']; ?>" <?php echo ($editBlog && $editBlog['category_id'] == $cat['id']) ? 'selected' : ''; ?>>
                        <?php echo sanitizeOutput($cat['name']); ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="admin-form-group">
                <label>Tags (comma separated)</label>
                <input type="text" name="tags" class="admin-form-control" value="<?php echo sanitizeOutput($editBlog['tags'] ?? ''); ?>" placeholder="legal, property, rights">
            </div>
        </div>
        
        <div class="admin-form-row">
            <div class="admin-form-group">
                <label>Featured Image</label>
                <input type="file" name="featured_image" class="admin-form-control" accept="image/*">
                <?php if ($editBlog && $editBlog['featured_image']): ?>
                <small style="color: var(--admin-muted);">Current: <?php echo sanitizeOutput($editBlog['featured_image']); ?></small>
                <?php endif; ?>
            </div>
            <div class="admin-form-group">
                <label>Author</label>
                <input type="text" name="author" class="admin-form-control" value="<?php echo sanitizeOutput($editBlog['author'] ?? getSetting('advocate_name')); ?>">
            </div>
        </div>
        
        <div class="admin-form-row">
            <div class="admin-form-group">
                <label>Status</label>
                <select name="status" class="admin-form-control">
                    <option value="draft" <?php echo ($editBlog && $editBlog['status'] === 'draft') ? 'selected' : ''; ?>>Draft</option>
                    <option value="published" <?php echo ($editBlog && $editBlog['status'] === 'published') ? 'selected' : ''; ?>>Published</option>
                </select>
            </div>
            <div class="admin-form-group">
                <label>Focus Keyword</label>
                <input type="text" name="focus_keyword" class="admin-form-control" value="<?php echo sanitizeOutput($editBlog['focus_keyword'] ?? ''); ?>">
            </div>
        </div>
        
        <div class="admin-form-row">
            <div class="admin-form-group">
                <label>Meta Title</label>
                <input type="text" name="meta_title" class="admin-form-control" value="<?php echo sanitizeOutput($editBlog['meta_title'] ?? ''); ?>">
            </div>
            <div class="admin-form-group">
                <label>Meta Description</label>
                <textarea name="meta_description" class="admin-form-control" rows="2"><?php echo sanitizeOutput($editBlog['meta_description'] ?? ''); ?></textarea>
            </div>
        </div>
        
        <div style="margin-top: 24px; display: flex; gap: 12px;">
            <button type="submit" class="btn-admin btn-admin-primary"><i class="fas fa-save"></i> <?php echo $editBlog ? 'Update Post' : 'Create Post'; ?></button>
            <a href="blogs.php" class="btn-admin btn-admin-outline">Cancel</a>
        </div>
    </form>
    
    <?php else: ?>
    <!-- Blog List -->
    <div class="admin-table-container">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Category</th>
                    <th>Status</th>
                    <th>Views</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($blogs as $blog): ?>
                <tr>
                    <td><strong><?php echo sanitizeOutput($blog['title']); ?></strong></td>
                    <td><?php echo sanitizeOutput($blog['category_name'] ?? '-'); ?></td>
                    <td><span class="badge badge-<?php echo $blog['status'] === 'published' ? 'success' : 'default'; ?>"><?php echo $blog['status']; ?></span></td>
                    <td><?php echo number_format($blog['views']); ?></td>
                    <td><?php echo date('M d, Y', strtotime($blog['created_at'])); ?></td>
                    <td>
                        <a href="blogs.php?edit=<?php echo $blog['id']; ?>" class="btn-admin btn-admin-outline btn-admin-sm"><i class="fas fa-edit"></i></a>
                        <form method="POST" style="display: inline;" onsubmit="return confirm('Delete this post?')">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="blog_id" value="<?php echo $blog['id']; ?>">
                            <button type="submit" class="btn-admin btn-admin-danger btn-admin-sm"><i class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($blogs)): ?>
                <tr><td colspan="6" style="text-align: center; color: var(--admin-muted);">No blog posts yet.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>
</main>

</body>
</html>
