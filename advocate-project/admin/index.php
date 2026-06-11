<?php
/**
 * Admin Dashboard
 */

require_once __DIR__ . '/includes/auth.php';
requireLogin();

$db = getDB();

// Dashboard Stats
$totalVisitors = $db->query("SELECT COUNT(*) FROM visitors")->fetchColumn();
$todayVisitors = $db->query("SELECT COUNT(*) FROM visitors WHERE DATE(visited_at) = CURDATE()")->fetchColumn();
$monthlyVisitors = $db->query("SELECT COUNT(*) FROM visitors WHERE MONTH(visited_at) = MONTH(CURDATE()) AND YEAR(visited_at) = YEAR(CURDATE())")->fetchColumn();
$totalStories = $db->query("SELECT COUNT(*) FROM stories")->fetchColumn();
$publishedStories = $db->query("SELECT COUNT(*) FROM stories WHERE status = 'published'")->fetchColumn();
$totalLeads = $db->query("SELECT COUNT(*) FROM contact_leads")->fetchColumn();
$contactRequests = $db->query("SELECT COUNT(*) FROM contact_leads WHERE source = 'contact_form'")->fetchColumn();
$consultationRequests = $db->query("SELECT COUNT(*) FROM consultations")->fetchColumn();

// Recent Leads
$recentLeads = $db->query("SELECT * FROM contact_leads ORDER BY created_at DESC LIMIT 5")->fetchAll();

// Daily visitors for chart (last 7 days)
$dailyVisitors = $db->query("SELECT DATE(visited_at) as date, COUNT(*) as count FROM visitors WHERE visited_at >= DATE_SUB(CURDATE(), INTERVAL 7 DAY) GROUP BY DATE(visited_at) ORDER BY date")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Dashboard - Admin Panel</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/admin.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>

<!-- Sidebar -->
<aside class="admin-sidebar">
    <div class="sidebar-brand">
        <h2><i class="fas fa-balance-scale"></i> Admin Panel</h2>
        <p><?php echo sanitizeOutput(getSetting('firm_name')); ?></p>
    </div>
    
    <nav class="sidebar-nav">
        <a href="index.php" class="active"><i class="fas fa-home"></i> Dashboard</a>
        
        <div class="sidebar-section">Content</div>
        <a href="stories.php"><i class="fas fa-book-open"></i> Web Stories</a>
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

<!-- Main Content -->
<main class="admin-main">
    <div class="admin-topbar">
        <h1>Dashboard</h1>
        <div class="admin-topbar-right">
            <div class="admin-user">
                <div class="admin-user-avatar"><?php echo strtoupper(substr($_SESSION['admin_name'], 0, 1)); ?></div>
                <span><?php echo sanitizeOutput($_SESSION['admin_name']); ?></span>
            </div>
        </div>
    </div>
    
    <!-- Stats Cards -->
    <div class="dashboard-grid">
        <div class="dash-card">
            <div class="dash-card-header">
                <div class="dash-card-icon blue"><i class="fas fa-eye"></i></div>
            </div>
            <div class="dash-card-value"><?php echo number_format($totalVisitors); ?></div>
            <div class="dash-card-label">Total Visitors</div>
        </div>
        
        <div class="dash-card">
            <div class="dash-card-header">
                <div class="dash-card-icon green"><i class="fas fa-users"></i></div>
            </div>
            <div class="dash-card-value"><?php echo number_format($todayVisitors); ?></div>
            <div class="dash-card-label">Today Visitors</div>
        </div>
        
        <div class="dash-card">
            <div class="dash-card-header">
                <div class="dash-card-icon orange"><i class="fas fa-calendar"></i></div>
            </div>
            <div class="dash-card-value"><?php echo number_format($monthlyVisitors); ?></div>
            <div class="dash-card-label">Monthly Visitors</div>
        </div>
        
        <div class="dash-card">
            <div class="dash-card-header">
                <div class="dash-card-icon blue"><i class="fas fa-book"></i></div>
            </div>
            <div class="dash-card-value"><?php echo $totalStories; ?></div>
            <div class="dash-card-label">Total Stories</div>
        </div>
        
        <div class="dash-card">
            <div class="dash-card-header">
                <div class="dash-card-icon green"><i class="fas fa-check-circle"></i></div>
            </div>
            <div class="dash-card-value"><?php echo $publishedStories; ?></div>
            <div class="dash-card-label">Published Stories</div>
        </div>
        
        <div class="dash-card">
            <div class="dash-card-header">
                <div class="dash-card-icon orange"><i class="fas fa-user-plus"></i></div>
            </div>
            <div class="dash-card-value"><?php echo $totalLeads; ?></div>
            <div class="dash-card-label">Total Leads</div>
        </div>
        
        <div class="dash-card">
            <div class="dash-card-header">
                <div class="dash-card-icon red"><i class="fas fa-envelope"></i></div>
            </div>
            <div class="dash-card-value"><?php echo $contactRequests; ?></div>
            <div class="dash-card-label">Contact Requests</div>
        </div>
        
        <div class="dash-card">
            <div class="dash-card-header">
                <div class="dash-card-icon blue"><i class="fas fa-calendar-alt"></i></div>
            </div>
            <div class="dash-card-value"><?php echo $consultationRequests; ?></div>
            <div class="dash-card-label">Consultations</div>
        </div>
    </div>
    
    <!-- Charts -->
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px; margin-bottom: 32px;">
        <div class="chart-container">
            <h3>Daily Visitors (Last 7 Days)</h3>
            <canvas id="dailyVisitorsChart"></canvas>
        </div>
        <div class="chart-container">
            <h3>Leads by Source</h3>
            <canvas id="leadsSourceChart"></canvas>
        </div>
    </div>
    
    <!-- Recent Leads Table -->
    <div class="admin-table-container">
        <div class="admin-table-header">
            <h3>Recent Leads</h3>
            <a href="leads.php" class="btn-admin btn-admin-outline btn-admin-sm">View All</a>
        </div>
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Source</th>
                    <th>Status</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($recentLeads as $lead): ?>
                <tr>
                    <td><?php echo sanitizeOutput($lead['name']); ?></td>
                    <td><?php echo sanitizeOutput($lead['email']); ?></td>
                    <td><span class="badge badge-info"><?php echo sanitizeOutput($lead['source']); ?></span></td>
                    <td><span class="badge badge-<?php echo $lead['status'] === 'new' ? 'warning' : ($lead['status'] === 'converted' ? 'success' : 'default'); ?>"><?php echo sanitizeOutput($lead['status']); ?></span></td>
                    <td><?php echo date('M d, Y', strtotime($lead['created_at'])); ?></td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($recentLeads)): ?>
                <tr><td colspan="5" style="text-align: center; color: var(--admin-muted);">No leads yet</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</main>

<script>
// Daily Visitors Chart
const dailyCtx = document.getElementById('dailyVisitorsChart').getContext('2d');
new Chart(dailyCtx, {
    type: 'line',
    data: {
        labels: <?php echo json_encode(array_map(fn($d) => date('M d', strtotime($d['date'])), $dailyVisitors)); ?>,
        datasets: [{
            label: 'Visitors',
            data: <?php echo json_encode(array_map(fn($d) => (int)$d['count'], $dailyVisitors)); ?>,
            borderColor: '#0071e3',
            backgroundColor: 'rgba(0,113,227,0.1)',
            fill: true,
            tension: 0.4,
            borderWidth: 2
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: {
            y: { beginAtZero: true, grid: { color: '#f0f0f0' } },
            x: { grid: { display: false } }
        }
    }
});

// Leads Source Chart
const leadsCtx = document.getElementById('leadsSourceChart').getContext('2d');
new Chart(leadsCtx, {
    type: 'doughnut',
    data: {
        labels: ['Contact Form', 'Consultation', 'Disclaimer Popup'],
        datasets: [{
            data: [<?php echo $contactRequests; ?>, <?php echo $consultationRequests; ?>, <?php echo $totalLeads - $contactRequests; ?>],
            backgroundColor: ['#0071e3', '#34c759', '#ff9f0a'],
            borderWidth: 0
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { position: 'bottom' } }
    }
});
</script>

<?php
// Handle logout
if (isset($_GET['logout'])) {
    adminLogout();
}
?>

</body>
</html>
