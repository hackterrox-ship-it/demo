<?php
/**
 * Admin - Lead Management
 */

require_once __DIR__ . '/includes/auth.php';
requireLogin();

$db = getDB();
$message = '';

// Handle status update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'update_status') {
        $leadId = (int)$_POST['lead_id'];
        $status = sanitizeInput($_POST['status']);
        $db->prepare("UPDATE contact_leads SET status = ? WHERE id = ?")->execute([$status, $leadId]);
        logAdminAction($_SESSION['admin_id'], 'update_lead_status', 'lead', $leadId);
        $message = 'Lead status updated!';
    }
    
    if ($action === 'delete') {
        $leadId = (int)$_POST['lead_id'];
        $db->prepare("DELETE FROM contact_leads WHERE id = ?")->execute([$leadId]);
        $message = 'Lead deleted!';
    }
    
    if ($action === 'export_csv') {
        $leads = $db->query("SELECT * FROM contact_leads ORDER BY created_at DESC")->fetchAll();
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="leads_' . date('Y-m-d') . '.csv"');
        $output = fopen('php://output', 'w');
        fputcsv($output, ['ID', 'Name', 'Email', 'Phone', 'Case Type', 'Message', 'Source', 'Status', 'Date']);
        foreach ($leads as $lead) {
            fputcsv($output, [$lead['id'], $lead['name'], $lead['email'], $lead['phone'], $lead['case_type'], $lead['message'], $lead['source'], $lead['status'], $lead['created_at']]);
        }
        fclose($output);
        exit;
    }
}

// Filter
$filter = $_GET['filter'] ?? 'all';
$sql = "SELECT * FROM contact_leads";
if ($filter !== 'all') {
    $sql .= " WHERE status = " . $db->quote($filter);
}
$sql .= " ORDER BY created_at DESC";
$leads = $db->query($sql)->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Leads - Admin</title>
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
        <a href="leads.php" class="active"><i class="fas fa-users"></i> Contact Leads</a>
        <a href="consultations.php"><i class="fas fa-calendar-check"></i> Consultations</a>
        <div class="sidebar-section">System</div>
        <a href="settings.php"><i class="fas fa-cog"></i> Settings</a>
        <a href="analytics.php"><i class="fas fa-chart-bar"></i> Analytics</a>
        <a href="index.php?logout=1"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </nav>
</aside>

<main class="admin-main">
    <div class="admin-topbar">
        <h1>Contact Leads</h1>
        <form method="POST" style="display: inline;">
            <input type="hidden" name="action" value="export_csv">
            <button type="submit" class="btn-admin btn-admin-outline"><i class="fas fa-download"></i> Export CSV</button>
        </form>
    </div>
    
    <?php if ($message): ?>
    <div style="padding: 12px 20px; background: rgba(52,199,89,0.1); color: #1b7a3a; border-radius: 8px; margin-bottom: 20px; font-size: 14px;">
        <i class="fas fa-check-circle"></i> <?php echo $message; ?>
    </div>
    <?php endif; ?>
    
    <!-- Filters -->
    <div style="display: flex; gap: 8px; margin-bottom: 24px;">
        <a href="leads.php?filter=all" class="btn-admin <?php echo $filter === 'all' ? 'btn-admin-primary' : 'btn-admin-outline'; ?> btn-admin-sm">All</a>
        <a href="leads.php?filter=new" class="btn-admin <?php echo $filter === 'new' ? 'btn-admin-primary' : 'btn-admin-outline'; ?> btn-admin-sm">New</a>
        <a href="leads.php?filter=contacted" class="btn-admin <?php echo $filter === 'contacted' ? 'btn-admin-primary' : 'btn-admin-outline'; ?> btn-admin-sm">Contacted</a>
        <a href="leads.php?filter=converted" class="btn-admin <?php echo $filter === 'converted' ? 'btn-admin-primary' : 'btn-admin-outline'; ?> btn-admin-sm">Converted</a>
        <a href="leads.php?filter=closed" class="btn-admin <?php echo $filter === 'closed' ? 'btn-admin-primary' : 'btn-admin-outline'; ?> btn-admin-sm">Closed</a>
    </div>
    
    <div class="admin-table-container">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Source</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($leads as $lead): ?>
                <tr>
                    <td><strong><?php echo sanitizeOutput($lead['name']); ?></strong></td>
                    <td><?php echo sanitizeOutput($lead['email']); ?></td>
                    <td><?php echo sanitizeOutput($lead['phone']); ?></td>
                    <td><span class="badge badge-info"><?php echo str_replace('_', ' ', $lead['source']); ?></span></td>
                    <td>
                        <form method="POST" style="display: inline;">
                            <input type="hidden" name="action" value="update_status">
                            <input type="hidden" name="lead_id" value="<?php echo $lead['id']; ?>">
                            <select name="status" onchange="this.form.submit()" style="padding: 4px 8px; border: 1px solid var(--admin-border); border-radius: 6px; font-size: 12px; font-weight: 500;">
                                <option value="new" <?php echo $lead['status'] === 'new' ? 'selected' : ''; ?>>New</option>
                                <option value="contacted" <?php echo $lead['status'] === 'contacted' ? 'selected' : ''; ?>>Contacted</option>
                                <option value="converted" <?php echo $lead['status'] === 'converted' ? 'selected' : ''; ?>>Converted</option>
                                <option value="closed" <?php echo $lead['status'] === 'closed' ? 'selected' : ''; ?>>Closed</option>
                            </select>
                        </form>
                    </td>
                    <td><?php echo date('M d, Y', strtotime($lead['created_at'])); ?></td>
                    <td>
                        <form method="POST" style="display: inline;" onsubmit="return confirm('Delete this lead?')">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="lead_id" value="<?php echo $lead['id']; ?>">
                            <button type="submit" class="btn-admin btn-admin-danger btn-admin-sm"><i class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($leads)): ?>
                <tr><td colspan="7" style="text-align: center; color: var(--admin-muted);">No leads found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</main>

</body>
</html>
