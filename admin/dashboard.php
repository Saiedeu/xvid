<?php
/**
 * dashboard.php - Admin Analytics Dashboard
 * @package XVD Blue
 * @author Saieed Rahman
 * @company SidMan Solution
 * @version 1.0.0
 */
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/analytics.php';

if (!isset($_SESSION['admin_logged_in']) || !$_SESSION['admin_logged_in']) {
    header('Location: login.php');
    exit;
}

if (isset($_GET['logout'])) {
    $db = getDB();
    if ($db->isConnected() && isset($_SESSION['admin_id'])) {
        $db->execute("UPDATE admin_users SET remember_token = NULL WHERE id = ?", [$_SESSION['admin_id']]);
    }
    
    if (isset($_COOKIE['admin_remember'])) {
        setcookie('admin_remember', '', time() - 3600, '/', '', false, true);
    }
    
    session_destroy();
    header('Location: login.php');
    exit;
}

$analytics = new Analytics();

$totalDownloads = $analytics->getTotalDownloads();
$totalVisitors = $analytics->getTotalVisitors();
$downloadsToday = $analytics->getDownloadsToday();
$downloadsWeek = $analytics->getDownloadsThisWeek();
$downloadsMonth = $analytics->getDownloadsThisMonth();
$topCountries = $analytics->getTopCountries(5);
$deviceStats = $analytics->getDeviceStats();
$downloadsByDay = $analytics->getDownloadsByDay(7);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>
</head>
<body class="bg-gray-100">
    <?php include 'includes/nav.php'; ?>
    
    <div class="container mx-auto px-4 py-8">
        <?php include 'includes/menu.php'; ?>
        
        <h1 class="text-3xl font-bold text-gray-800 mb-8">
            <i class="fas fa-chart-bar mr-2"></i>Analytics Dashboard
        </h1>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm font-medium">Total Downloads</p>
                        <p class="text-3xl font-bold text-blue-600 mt-2"><?php echo number_format($totalDownloads); ?></p>
                    </div>
                    <div class="bg-blue-100 rounded-full p-4">
                        <i class="fas fa-download text-blue-600 text-2xl"></i>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm font-medium">Total Visitors</p>
                        <p class="text-3xl font-bold text-green-600 mt-2"><?php echo number_format($totalVisitors); ?></p>
                    </div>
                    <div class="bg-green-100 rounded-full p-4">
                        <i class="fas fa-users text-green-600 text-2xl"></i>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm font-medium">Today</p>
                        <p class="text-3xl font-bold text-purple-600 mt-2"><?php echo number_format($downloadsToday); ?></p>
                    </div>
                    <div class="bg-purple-100 rounded-full p-4">
                        <i class="fas fa-calendar-day text-purple-600 text-2xl"></i>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm font-medium">This Month</p>
                        <p class="text-3xl font-bold text-orange-600 mt-2"><?php echo number_format($downloadsMonth); ?></p>
                    </div>
                    <div class="bg-orange-100 rounded-full p-4">
                        <i class="fas fa-calendar-alt text-orange-600 text-2xl"></i>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-xl font-bold text-gray-800 mb-4">
                    <i class="fas fa-chart-line mr-2"></i>Downloads Last 7 Days
                </h3>
                <canvas id="downloadsChart"></canvas>
            </div>
            
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-xl font-bold text-gray-800 mb-4">
                    <i class="fas fa-mobile-alt mr-2"></i>Device Types
                </h3>
                <canvas id="deviceChart"></canvas>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-xl font-bold text-gray-800 mb-4">
                <i class="fas fa-globe-americas mr-2"></i>Top Countries
            </h3>
            <div class="overflow-x-auto">
                <table class="min-w-full">
                    <thead>
                        <tr class="bg-gray-50">
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Country</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Downloads</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        <?php foreach ($topCountries as $country): ?>
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?php echo htmlspecialchars($country['country']); ?></td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?php echo number_format($country['count']); ?></td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if (empty($topCountries)): ?>
                        <tr>
                            <td colspan="2" class="px-6 py-4 text-center text-sm text-gray-500">No data available yet</td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <script>
        const downloadDates = <?php echo json_encode(array_column($downloadsByDay, 'date')); ?>;
        const downloadCounts = <?php echo json_encode(array_column($downloadsByDay, 'count')); ?>;
        
        new Chart(document.getElementById('downloadsChart'), {
            type: 'line',
            data: {
                labels: downloadDates,
                datasets: [{
                    label: 'Downloads',
                    data: downloadCounts,
                    borderColor: 'rgb(59, 130, 246)',
                    backgroundColor: 'rgba(59, 130, 246, 0.1)',
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        display: false
                    }
                }
            }
        });
        
        const deviceTypes = <?php echo json_encode(array_column($deviceStats, 'device_type')); ?>;
        const deviceCounts = <?php echo json_encode(array_column($deviceStats, 'count')); ?>;
        
        new Chart(document.getElementById('deviceChart'), {
            type: 'doughnut',
            data: {
                labels: deviceTypes.length > 0 ? deviceTypes : ['No Data'],
                datasets: [{
                    data: deviceCounts.length > 0 ? deviceCounts : [1],
                    backgroundColor: ['rgb(59, 130, 246)', 'rgb(16, 185, 129)', 'rgb(245, 158, 11)']
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true
            }
        });
    </script>
</body>
</html>
