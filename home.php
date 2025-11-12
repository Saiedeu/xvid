<?php
/**
 * home2.php - Alternative Homepage Design 2 (Split-Screen Minimalist)
 * @package XVD Blue
 * @author Saieed Rahman
 * @company SidMan Solution
 * @version 1.0.0
 */
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/analytics.php';

$db = getDB();
$seo = [];
$site = [];
$system = [];

if ($db->isConnected()) {
    $systemSettings = $db->fetchAll("SELECT setting_key, setting_value FROM system_settings");
    foreach ($systemSettings as $setting) {
        $system[$setting['setting_key']] = $setting['setting_value'];
    }
    
    if (($system['maintenance_mode'] ?? '0') === '1' && !isset($_SESSION['admin_logged_in'])) {
        header('Location: /');
        exit;
    }
    
    $analytics = new Analytics();
    $analytics->trackVisitor();
    
    $seoSettings = $db->fetchAll("SELECT setting_key, setting_value FROM seo_settings");
    foreach ($seoSettings as $setting) {
        $seo[$setting['setting_key']] = $setting['setting_value'];
    }
    
    $siteSettings = $db->fetchAll("SELECT setting_key, setting_value FROM site_settings");
    foreach ($siteSettings as $setting) {
        $site[$setting['setting_key']] = $setting['setting_value'];
    }
}

$siteName = $site['site_name'] ?? 'X Video Downloader';
$siteDescription = $site['site_description'] ?? 'The fastest and most reliable X/Twitter video downloader. Download videos in HD quality for free.';
$siteFavicon = $site['site_favicon'] ?? '/assets/images/favicon.ico';
$siteLogo = $site['site_logo'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <title>Free X/Twitter Video Downloader - Download HD Videos Online</title>
    <meta name="description" content="Download X and Twitter videos online for free. No registration, no limits. Extract videos in HD, 720p, 480p quality. Simple and fast video downloading tool.">
    <meta name="keywords" content="x video download, twitter video download, download x videos, save twitter videos, twitter video saver online">
    <meta name="author" content="<?php echo htmlspecialchars($siteName); ?>">
    <meta name="robots" content="index, follow">
    
    <link rel="canonical" href="<?php echo SITE_URL; ?>/home2.php">
    <link rel="icon" type="image/x-icon" href="<?php echo htmlspecialchars($siteFavicon); ?>">
    
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="/assets/css/style.css">
    
    <style>
        body {
            background: #0a0a0a;
            color: #ffffff;
            overflow-x: hidden;
        }
        
        .gradient-text {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .split-container {
            min-height: 100vh;
            display: grid;
            grid-template-columns: 1fr 1fr;
        }
        
        @media (max-width: 768px) {
            .split-container {
                grid-template-columns: 1fr;
            }
        }
        
        .left-panel {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            position: relative;
            overflow: hidden;
        }
        
        .left-panel::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url("data:image/svg+xml,%3Csvg width='100' height='100' viewBox='0 0 100 100' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M11 18c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm48 25c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm-43-7c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm63 31c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zM34 90c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm56-76c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zM12 86c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm28-65c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm23-11c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm-6 60c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm29 22c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zM32 63c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm57-13c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm-9-21c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM60 91c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM35 41c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM12 60c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2z' fill='%23ffffff' fill-opacity='0.05' fill-rule='evenodd'/%3E%3C/svg%3E");
            opacity: 0.3;
        }
        
        .right-panel {
            background: #0a0a0a;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
        }
        
        .feature-card {
            transition: all 0.3s ease;
        }
        
        .feature-card:hover {
            transform: translateX(10px);
        }
    </style>
</head>
<body>
    <div class="split-container">
        <!-- Left Panel -->
        <div class="left-panel">
            <div class="relative z-10 max-w-lg">
                <a href="/" class="mb-6 inline-block hover:opacity-80 transition">
                    <?php if (!empty($siteLogo)): ?>
                    <img src="<?php echo htmlspecialchars($siteLogo); ?>" alt="<?php echo htmlspecialchars($siteName); ?>" class="h-12 mb-4">
                    <?php else: ?>
                    <i class="fab fa-x-twitter text-6xl text-white mb-4"></i>
                    <?php endif; ?>
                </a>
                <h1 class="text-5xl md:text-6xl font-black text-white mb-6 leading-tight">
                    Download X Videos<br/>In Seconds
                </h1>
                <p class="text-xl text-white/90 mb-8">
                    The easiest way to save videos from X (Twitter). Fast, secure, and completely free.
                </p>
                
                <div class="space-y-4 mb-8">
                    <div class="feature-card flex items-center space-x-3">
                        <div class="bg-white/20 backdrop-blur-sm rounded-full p-2">
                            <i class="fas fa-check text-white text-sm"></i>
                        </div>
                        <span class="text-white/90">No registration or login required</span>
                    </div>
                    <div class="feature-card flex items-center space-x-3">
                        <div class="bg-white/20 backdrop-blur-sm rounded-full p-2">
                            <i class="fas fa-check text-white text-sm"></i>
                        </div>
                        <span class="text-white/90">Download in Full HD quality (1080p)</span>
                    </div>
                    <div class="feature-card flex items-center space-x-3">
                        <div class="bg-white/20 backdrop-blur-sm rounded-full p-2">
                            <i class="fas fa-check text-white text-sm"></i>
                        </div>
                        <span class="text-white/90">Works on all devices and browsers</span>
                    </div>
                    <div class="feature-card flex items-center space-x-3">
                        <div class="bg-white/20 backdrop-blur-sm rounded-full p-2">
                            <i class="fas fa-check text-white text-sm"></i>
                        </div>
                        <span class="text-white/90">Unlimited downloads, forever free</span>
                    </div>
                </div>
                
                <div class="flex items-center space-x-4 text-white/80 text-sm">
                    <a href="/faq.php" class="hover:text-white transition font-bold">FAQ</a>
                    <span>•</span>
                    <a href="/contact.php" class="hover:text-white transition font-bold">Contact</a>
                    <span>•</span>
                    <a href="/privacy.php" class="hover:text-white transition font-bold">Privacy</a>
                </div>
            </div>
        </div>
        
        <!-- Right Panel -->
        <div class="right-panel">
            <div class="w-full max-w-2xl">
                <!-- Download Form -->
                <div class="bg-gray-900 rounded-2xl p-8 mb-8 border border-gray-800">
                    <h2 class="text-2xl font-bold text-white mb-6">Start Downloading</h2>
                    
                    <div class="mb-6">
                        <label class="block text-gray-400 text-sm mb-3">Enter X/Twitter Video URL</label>
                        <div class="relative">
                            <input 
                                type="text" 
                                id="tweet-url" 
                                placeholder="https://x.com/username/status/123456789"
                                class="w-full px-5 py-4 pr-14 rounded-lg bg-black text-white placeholder-gray-600 border border-gray-700 focus:border-purple-500 focus:outline-none focus:ring-2 focus:ring-purple-500/50 transition"
                            >
                            <button 
                                id="paste-btn" 
                                type="button"
                                class="absolute right-2 top-1/2 transform -translate-y-1/2 bg-gray-800 hover:bg-gray-700 text-gray-300 px-3 py-2 rounded-md transition duration-200"
                                title="Paste from clipboard"
                            >
                                <i class="fas fa-clipboard"></i>
                            </button>
                        </div>
                    </div>
                    
                    <button 
                        id="download-btn" 
                        class="w-full bg-gradient-to-r from-purple-600 to-indigo-600 hover:from-purple-700 hover:to-indigo-700 text-white font-bold py-4 px-6 rounded-lg transition duration-300 flex items-center justify-center"
                    >
                        <i class="fas fa-download mr-2"></i>
                        <span id="btn-text">Download Video</span>
                    </button>
                    
                    <div id="loading" class="hidden text-center mt-6">
                        <div class="inline-block animate-spin rounded-full h-10 w-10 border-t-2 border-b-2 border-purple-400"></div>
                        <p class="text-gray-400 mt-4 text-sm">Extracting video...</p>
                    </div>
                    
                    <div id="error-message" class="hidden mt-6 p-4 bg-red-500/10 border border-red-500/50 rounded-lg text-red-300 text-sm"></div>
                </div>
                
                <!-- Video Preview Section -->
                <div id="video-preview" class="hidden">
                    <div class="bg-gray-900 rounded-2xl p-8 border border-gray-800">
                        <h3 class="text-xl font-bold text-white mb-6 flex items-center">
                            <i class="fas fa-video mr-3 text-purple-400"></i>Your Videos
                        </h3>
                        <div id="thumbnail-container" class="mb-6"></div>
                        <div id="quality-options" class="space-y-3"></div>
                    </div>
                </div>
                
                <!-- Info Cards -->
                <div class="grid grid-cols-3 gap-4 mt-8">
                    <div class="text-center p-4 bg-gray-900 rounded-lg border border-gray-800">
                        <div class="text-3xl font-bold text-purple-400 mb-1">HD</div>
                        <div class="text-xs text-gray-500">Quality</div>
                    </div>
                    <div class="text-center p-4 bg-gray-900 rounded-lg border border-gray-800">
                        <div class="text-3xl font-bold text-purple-400 mb-1">∞</div>
                        <div class="text-xs text-gray-500">Downloads</div>
                    </div>
                    <div class="text-center p-4 bg-gray-900 rounded-lg border border-gray-800">
                        <div class="text-3xl font-bold text-purple-400 mb-1">0$</div>
                        <div class="text-xs text-gray-500">Cost</div>
                    </div>
                </div>
                
                <!-- How It Works -->
                <div class="mt-8 p-6 bg-gray-900/50 rounded-lg border border-gray-800">
                    <h3 class="text-lg font-bold text-white mb-4">How It Works</h3>
                    <ol class="space-y-3 text-gray-400 text-sm">
                        <li class="flex items-start">
                            <span class="bg-purple-600 text-white rounded-full w-6 h-6 flex items-center justify-center mr-3 flex-shrink-0 text-xs font-bold">1</span>
                            <span>Go to X/Twitter and find the video you want to download</span>
                        </li>
                        <li class="flex items-start">
                            <span class="bg-purple-600 text-white rounded-full w-6 h-6 flex items-center justify-center mr-3 flex-shrink-0 text-xs font-bold">2</span>
                            <span>Copy the video URL and paste it in the box above</span>
                        </li>
                        <li class="flex items-start">
                            <span class="bg-purple-600 text-white rounded-full w-6 h-6 flex items-center justify-center mr-3 flex-shrink-0 text-xs font-bold">3</span>
                            <span>Click download and choose your preferred quality</span>
                        </li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <!-- Mobile Navigation -->
    <nav class="md:hidden fixed bottom-0 left-0 right-0 bg-gray-900 border-t border-gray-800 p-4 z-50">
        <div class="flex justify-around">
            <a href="/" class="text-gray-400 hover:text-white transition">
                <i class="fas fa-home text-xl"></i>
            </a>
            <a href="/faq.php" class="text-gray-400 hover:text-white transition">
                <i class="fas fa-question-circle text-xl"></i>
            </a>
            <a href="/contact.php" class="text-gray-400 hover:text-white transition">
                <i class="fas fa-envelope text-xl"></i>
            </a>
        </div>
    </nav>

    <script src="/assets/js/main.js"></script>
</body>
</html>
