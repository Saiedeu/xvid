<?php
/**
 * seo-settings.php - SEO and Analytics Configuration
 * @package XVD Blue
 * @author Saieed Rahman
 * @company SidMan Solution
 * @version 1.0.0
 */
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db.php';

if (!isset($_SESSION['admin_logged_in']) || !$_SESSION['admin_logged_in']) {
    header('Location: login.php');
    exit;
}

$db = getDB();
$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $settings = [
        'meta_title', 'meta_description', 'meta_keywords',
        'og_title', 'og_description', 'og_image',
        'google_analytics', 'google_search_console', 'bing_webmaster', 'google_adsense', 'facebook_pixel'
    ];
    
    foreach ($settings as $key) {
        $value = $_POST[$key] ?? '';
        $db->execute(
            "INSERT INTO seo_settings (setting_key, setting_value) VALUES (?, ?) 
             ON DUPLICATE KEY UPDATE setting_value = ?",
            [$key, $value, $value]
        );
    }
    
    $success = 'SEO settings updated successfully!';
}

$currentSettings = $db->fetchAll("SELECT setting_key, setting_value FROM seo_settings");
$seo = [];
foreach ($currentSettings as $setting) {
    $seo[$setting['setting_key']] = $setting['setting_value'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SEO Settings - Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100">
    <?php include 'includes/nav.php'; ?>
    
    <div class="container mx-auto px-4 py-8">
        <?php include 'includes/menu.php'; ?>
        
        <h1 class="text-3xl font-bold text-gray-800 mb-8">
            <i class="fas fa-search mr-2"></i>SEO Settings
        </h1>
        
        <?php if ($success): ?>
        <div class="mb-6 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg">
            <i class="fas fa-check-circle mr-2"></i><?php echo htmlspecialchars($success); ?>
        </div>
        <?php endif; ?>
        
        <form method="POST" action="" class="space-y-6">
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-xl font-bold text-gray-800 mb-4">
                    <i class="fas fa-tags mr-2"></i>Meta Tags
                </h3>
                
                <div class="mb-4">
                    <label for="meta_title" class="block text-gray-700 font-semibold mb-2">Meta Title</label>
                    <input 
                        type="text" 
                        id="meta_title" 
                        name="meta_title" 
                        value="<?php echo htmlspecialchars($seo['meta_title'] ?? ''); ?>"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-400 focus:border-transparent"
                        placeholder="Download Twitter Videos Online – Free HD X Video Downloader"
                    >
                </div>
                
                <div class="mb-4">
                    <label for="meta_description" class="block text-gray-700 font-semibold mb-2">Meta Description</label>
                    <textarea 
                        id="meta_description" 
                        name="meta_description" 
                        rows="3"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-400 focus:border-transparent"
                        placeholder="Easily download videos from X (Twitter) in HD quality. Fast, secure, and free."
                    ><?php echo htmlspecialchars($seo['meta_description'] ?? ''); ?></textarea>
                </div>
                
                <div class="mb-4">
                    <label for="meta_keywords" class="block text-gray-700 font-semibold mb-2">Meta Keywords</label>
                    <input 
                        type="text" 
                        id="meta_keywords" 
                        name="meta_keywords" 
                        value="<?php echo htmlspecialchars($seo['meta_keywords'] ?? ''); ?>"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-400 focus:border-transparent"
                        placeholder="twitter video downloader, x downloader, free twitter mp4 download"
                    >
                </div>
            </div>
            
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-xl font-bold text-gray-800 mb-4">
                    <i class="fab fa-facebook mr-2"></i>Open Graph Tags
                </h3>
                
                <div class="mb-4">
                    <label for="og_title" class="block text-gray-700 font-semibold mb-2">OG Title</label>
                    <input 
                        type="text" 
                        id="og_title" 
                        name="og_title" 
                        value="<?php echo htmlspecialchars($seo['og_title'] ?? ''); ?>"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-400 focus:border-transparent"
                    >
                </div>
                
                <div class="mb-4">
                    <label for="og_description" class="block text-gray-700 font-semibold mb-2">OG Description</label>
                    <textarea 
                        id="og_description" 
                        name="og_description" 
                        rows="3"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-400 focus:border-transparent"
                    ><?php echo htmlspecialchars($seo['og_description'] ?? ''); ?></textarea>
                </div>
                
                <div class="mb-4">
                    <label for="og_image" class="block text-gray-700 font-semibold mb-2">OG Image URL</label>
                    <input 
                        type="text" 
                        id="og_image" 
                        name="og_image" 
                        value="<?php echo htmlspecialchars($seo['og_image'] ?? ''); ?>"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-400 focus:border-transparent"
                        placeholder="/assets/images/og-image.jpg"
                    >
                </div>
            </div>
            
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-xl font-bold text-gray-800 mb-4">
                    <i class="fas fa-chart-line mr-2"></i>Tracking & Analytics
                </h3>
                
                <div class="mb-4">
                    <label for="google_analytics" class="block text-gray-700 font-semibold mb-2">Google Analytics Measurement ID</label>
                    <input 
                        type="text" 
                        id="google_analytics" 
                        name="google_analytics" 
                        value="<?php echo htmlspecialchars($seo['google_analytics'] ?? ''); ?>"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-400 focus:border-transparent"
                        placeholder="G-XXXXXXXXXX"
                    >
                    <p class="text-sm text-gray-500 mt-1">Enter your GA4 Measurement ID (e.g., G-XXXXXXXXXX)</p>
                </div>
                
                <div class="mb-4">
                    <label for="google_search_console" class="block text-gray-700 font-semibold mb-2">Google Search Console Verification</label>
                    <input 
                        type="text" 
                        id="google_search_console" 
                        name="google_search_console" 
                        value="<?php echo htmlspecialchars($seo['google_search_console'] ?? ''); ?>"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-400 focus:border-transparent"
                        placeholder="google-site-verification-code"
                    >
                </div>
                
                <div class="mb-4">
                    <label for="bing_webmaster" class="block text-gray-700 font-semibold mb-2">Bing Webmaster Verification</label>
                    <input 
                        type="text" 
                        id="bing_webmaster" 
                        name="bing_webmaster" 
                        value="<?php echo htmlspecialchars($seo['bing_webmaster'] ?? ''); ?>"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-400 focus:border-transparent"
                        placeholder="msvalidate.01-xxxxxxxxxx"
                    >
                </div>
                
                <div class="mb-4">
                    <label for="google_adsense" class="block text-gray-700 font-semibold mb-2">Google AdSense Verification</label>
                    <input 
                        type="text" 
                        id="google_adsense" 
                        name="google_adsense" 
                        value="<?php echo htmlspecialchars($seo['google_adsense'] ?? ''); ?>"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-400 focus:border-transparent"
                        placeholder="ca-pub-xxxxxxxxxx"
                    >
                </div>
                
                <div class="mb-4">
                    <label for="facebook_pixel" class="block text-gray-700 font-semibold mb-2">Facebook Pixel ID</label>
                    <input 
                        type="text" 
                        id="facebook_pixel" 
                        name="facebook_pixel" 
                        value="<?php echo htmlspecialchars($seo['facebook_pixel'] ?? ''); ?>"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-400 focus:border-transparent"
                        placeholder="1234567890"
                    >
                </div>
            </div>
            
            <button 
                type="submit" 
                class="w-full bg-gradient-to-r from-blue-500 to-blue-700 hover:from-blue-600 hover:to-blue-800 text-white font-bold py-3 px-6 rounded-lg transition duration-300"
            >
                <i class="fas fa-save mr-2"></i>Save Settings
            </button>
        </form>
    </div>
</body>
</html>
