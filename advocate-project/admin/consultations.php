<?php
/**
 * Admin - Consultation Requests
 */

require_once __DIR__ . '/includes/auth.php';
requireLogin();

$db = getDB();
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'update_status') {
        $id = (int)$_POST['consultation_id'];
        $status = sanitizeInput($_POST['status']);
        $db->prepare("UPDATE consultations SET status = ? WHERE id = ?")->execute([$status, $id]);
        $message = 'Status updated!';
    }
    
    if ($action === 'delete') {
        $id = (int)$_POST['consultation_id'];
        $db->prepare("DELETE FROM consultations WHERE id = ?")->execute([$id]);
        $message = 'Consultation deleted!';
    }
}

$consultations = $db->query("SELECT * FROM consultations ORDER BY created_at DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Consultations - Admin</title>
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
        <a href="testimonials.php"><i class="fas fa-quote-right"></i> Testimonials</a>
        <div class="sidebar-section">Leads</div>
        <a href="leads.php"><i class="fas fa-users"></i> Contact Leads</a>
        <a href="consultations.php" class="active"><i class="fas fa-calendar-check"></i> Consultations</a>
        <div class="sidebar-section">System</div>
        <a href="settings.php"><i class="fas fa-cog"></i> Settings</a>
        <a href="analytics.php"><i class="fas fa-chart-bar"></i> Analytics</a>
        <a href="index.php?logout=1"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </nav>
</aside>

<main class="admin-main">
    <div class="admin-topbar">
        <h1>Consultation Requests</h1>
    </div>
    
    <?php if ($message): ?>
    <div style="padding: 12px 20px; background: rgba(52,199,89,0.1); color: #1b7a3a; border-radius: 8px; margin-bottom: 20px; font-size: 14px;">
        <i class="fas fa-check-circle"></i> <?php echo $message; ?>
    </div>
    <?php endif; ?>
    
    <div class="admin-table-container">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Preferred Date</th>
                    <th>Case Type</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($consultations as $c): ?>
                <tr>
                    <td><strong><?php echo sanitizeOutput($c['name']); ?></strong></td>
                    <td><?php echo sanitizeOutput($c['email']); ?></td>
                    <td><?php echo sanitizeOutput($c['phone']); ?></td>
                    <td>
                        <?php echo $c['preferred_date'] ? date('M d, Y', strtotime($c['preferred_date'])) : '-'; ?>
                        <?php echo $c['preferred_time'] ? '<br><small>' . date('h:i A', strtotime($c['preferred_time'])) . '</small>' : ''; ?>
                    </td>
                    <td><?php echo sanitizeOutput($c['case_type'] ?: '-'); ?></td>
                    <td>
                        <form method="POST" style="display: inline;">
                            <input type="hidden" name="action" value="update_status">
                            <input type="hidden" name="consultation_id" value="<?php echo $c['id']; ?>">
                            <select name="status" onchange="this.form.submit()" style="padding: 4px 8px; border: 1px solid var(--admin-border); border-radius: 6px; font-size: 12px;">
                                <option value="pending" <?php echo $c['status'] === 'pending' ? 'selected' : ''; ?>>Pending</option>
                                <option value="confirmed" <?php echo $c['status'] === 'confirmed' ? 'selected' : ''; ?>>Confirmed</option>
                                <option value="completed" <?php echo $c['status'] === 'completed' ? 'selected' : ''; ?>>Completed</option>
                                <option value="cancelled" <?php echo $c['status'] === 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                            </select>
                        </form>
                    </td>
                    <td>
                        <form method="POST" style="display: inline;" onsubmit="return confirm('Delete?')">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="consultation_id" value="<?php echo $c['id']; ?>">
                            <button type="submit" class="btn-admin btn-admin-danger btn-admin-sm"><i class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($consultations)): ?>
                <tr><td colspan="7" style="text-align: center; color: var(--admin-muted);">No consultation requests yet.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</main>

</body>
</html>
