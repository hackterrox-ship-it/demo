<?php
/**
 * Admin - Analytics Dashboard
 */

require_once __DIR__ . '/includes/auth.php';
requireLogin();

$db = getDB();

// Total stats
$totalViews = $db->query("SELECT COUNT(*) FROM visitors")->fetchColumn();
$todayViews = $db->query("SELECT COUNT(*) FROM visitors WHERE DATE(visited_at) = CURDATE()")->fetchColumn();
$uniqueToday = $db->query("SELECT COUNT(DISTINCT ip_address) FROM visitors WHERE DATE(visited_at) = CURDATE()")->fetchColumn();

// Device breakdown
$devices = $db->query("SELECT device_type, COUNT(*) as count FROM visitors GROUP BY device_type")->fetchAll(PDO::FETCH_KEY_PAIR);

// Daily visitors (last 30 days)
$dailyData = $db->query("SELECT DATE(visited_at) as date, COUNT(*) as views FROM visitors WHERE visited_at >= DATE_SUB(CURDATE(), INTERVAL 30 DAY) GROUP BY DATE(visited_at) ORDER BY date")->fetchAll();

// Monthly visitors (last 12 months)
$monthlyData = $db->query("SELECT DATE_FORMAT(visited_at, '%Y-%m') as month, COUNT(*) as views FROM visitors WHERE visited_at >= DATE_SUB(CURDATE(), INTERVAL 12 MONTH) GROUP BY DATE_FORMAT(visited_at, '%Y-%m') ORDER BY month")->fetchAll();

// Top pages
$topPages = $db->query("SELECT page_visited, COUNT(*) as views FROM visitors WHERE page_visited IS NOT NULL AND page_visited != '' GROUP BY page_visited ORDER BY views DESC LIMIT 10")->fetchAll();

// Top stories
$topStories = $db->query("SELECT title, views, clicks, shares FROM stories WHERE status = 'published' ORDER BY views DESC LIMIT 10")->fetchAll();

// Story performance (last 7 days)
$storyPerformance = $db->query("SELECT DATE(a.created_at) as date, COUNT(*) as views FROM analytics a WHERE a.entity_type = 'story' AND a.created_at >= DATE_SUB(CURDATE(), INTERVAL 7 DAY) GROUP BY DATE(a.created_at) ORDER BY date")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Analytics - Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/admin.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
        <a href="consultations.php"><i class="fas fa-calendar-check"></i> Consultations</a>
        <div class="sidebar-section">System</div>
        <a href="settings.php"><i class="fas fa-cog"></i> Settings</a>
        <a href="analytics.php" class="active"><i class="fas fa-chart-bar"></i> Analytics</a>
        <a href="index.php?logout=1"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </nav>
</aside>

<main class="admin-main">
    <div class="admin-topbar">
        <h1>Analytics</h1>
    </div>
    
    <!-- Quick Stats -->
    <div class="dashboard-grid">
        <div class="dash-card">
            <div class="dash-card-header"><div class="dash-card-icon blue"><i class="fas fa-eye"></i></div></div>
            <div class="dash-card-value"><?php echo number_format($totalViews); ?></div>
            <div class="dash-card-label">Total Page Views</div>
        </div>
        <div class="dash-card">
            <div class="dash-card-header"><div class="dash-card-icon green"><i class="fas fa-users"></i></div></div>
            <div class="dash-card-value"><?php echo number_format($todayViews); ?></div>
            <div class="dash-card-label">Today Views</div>
        </div>
        <div class="dash-card">
            <div class="dash-card-header"><div class="dash-card-icon orange"><i class="fas fa-user"></i></div></div>
            <div class="dash-card-value"><?php echo number_format($uniqueToday); ?></div>
            <div class="dash-card-label">Unique Today</div>
        </div>
        <div class="dash-card">
            <div class="dash-card-header"><div class="dash-card-icon blue"><i class="fas fa-mobile-alt"></i></div></div>
            <div class="dash-card-value"><?php echo number_format($devices['mobile'] ?? 0); ?></div>
            <div class="dash-card-label">Mobile Visitors</div>
        </div>
    </div>
    
    <!-- Charts Row -->
    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 24px; margin-bottom: 24px;">
        <div class="chart-container">
            <h3>Daily Visitors (Last 30 Days)</h3>
            <canvas id="dailyChart"></canvas>
        </div>
        <div class="chart-container">
            <h3>Traffic by Device</h3>
            <canvas id="deviceChart"></canvas>
        </div>
    </div>
    
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px; margin-bottom: 24px;">
        <div class="chart-container">
            <h3>Monthly Visitors</h3>
            <canvas id="monthlyChart"></canvas>
        </div>
        <div class="chart-container">
            <h3>Story Performance (7 Days)</h3>
            <canvas id="storyChart"></canvas>
        </div>
    </div>
    
    <!-- Tables Row -->
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px;">
        <div class="admin-table-container">
            <div class="admin-table-header"><h3>Top Pages</h3></div>
            <table class="admin-table">
                <thead><tr><th>Page</th><th>Views</th></tr></thead>
                <tbody>
                    <?php foreach ($topPages as $page): ?>
                    <tr>
                        <td><?php echo sanitizeOutput($page['page_visited']); ?></td>
                        <td><?php echo number_format($page['views']); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        
        <div class="admin-table-container">
            <div class="admin-table-header"><h3>Top Stories</h3></div>
            <table class="admin-table">
                <thead><tr><th>Story</th><th>Views</th><th>Clicks</th></tr></thead>
                <tbody>
                    <?php foreach ($topStories as $story): ?>
                    <tr>
                        <td><?php echo sanitizeOutput(substr($story['title'], 0, 40)); ?></td>
                        <td><?php echo number_format($story['views']); ?></td>
                        <td><?php echo number_format($story['clicks']); ?></td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($topStories)): ?>
                    <tr><td colspan="3" style="text-align: center; color: var(--admin-muted);">No data</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>

<script>
// Daily Visitors Chart
new Chart(document.getElementById('dailyChart').getContext('2d'), {
    type: 'line',
    data: {
        labels: <?php echo json_encode(array_map(fn($d) => date('M d', strtotime($d['date'])), $dailyData)); ?>,
        datasets: [{
            label: 'Views',
            data: <?php echo json_encode(array_map(fn($d) => (int)$d['views'], $dailyData)); ?>,
            borderColor: '#0071e3',
            backgroundColor: 'rgba(0,113,227,0.05)',
            fill: true,
            tension: 0.4,
            borderWidth: 2
        }]
    },
    options: { responsive: true, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true } } }
});

// Device Chart
new Chart(document.getElementById('deviceChart').getContext('2d'), {
    type: 'doughnut',
    data: {
        labels: ['Desktop', 'Mobile', 'Tablet'],
        datasets: [{
            data: [<?php echo ($devices['desktop'] ?? 0) . ',' . ($devices['mobile'] ?? 0) . ',' . ($devices['tablet'] ?? 0); ?>],
            backgroundColor: ['#0071e3', '#34c759', '#ff9f0a'],
            borderWidth: 0
        }]
    },
    options: { responsive: true, plugins: { legend: { position: 'bottom' } } }
});

// Monthly Chart
new Chart(document.getElementById('monthlyChart').getContext('2d'), {
    type: 'bar',
    data: {
        labels: <?php echo json_encode(array_map(fn($d) => date('M Y', strtotime($d['month'] . '-01')), $monthlyData)); ?>,
        datasets: [{
            label: 'Views',
            data: <?php echo json_encode(array_map(fn($d) => (int)$d['views'], $monthlyData)); ?>,
            backgroundColor: 'rgba(0,113,227,0.8)',
            borderRadius: 4
        }]
    },
    options: { responsive: true, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true } } }
});

// Story Performance Chart
new Chart(document.getElementById('storyChart').getContext('2d'), {
    type: 'line',
    data: {
        labels: <?php echo json_encode(array_map(fn($d) => date('M d', strtotime($d['date'])), $storyPerformance)); ?>,
        datasets: [{
            label: 'Story Views',
            data: <?php echo json_encode(array_map(fn($d) => (int)$d['views'], $storyPerformance)); ?>,
            borderColor: '#34c759',
            backgroundColor: 'rgba(52,199,89,0.1)',
            fill: true,
            tension: 0.4
        }]
    },
    options: { responsive: true, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true } } }
});
</script>

</body>
</html>
