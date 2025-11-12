<?php
/**
 * home/index.php - Alternative Homepage Design 1 (Modern Card Layout)
 * @package XVD Blue
 * @author Saieed Rahman
 * @company SidMan Solution
 * @version 1.0.0
 */
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/analytics.php';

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

$headerColor = $site['header_color'] ?? '#000000';
$footerColor = $site['footer_color'] ?? '#000000';
$bodyColor = $site['body_color'] ?? '#1a1a2e';
$primaryColor = $site['primary_color'] ?? '#3b82f6';
$secondaryColor = $site['secondary_color'] ?? '#1e40af';
$fontColor = $site['font_color'] ?? '#ffffff';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <title>Download X/Twitter Videos - Free HD Video Downloader Tool</title>
    <meta name="description" content="Easily download Twitter and X videos in HD quality. Fast, free, and no registration required. Multiple quality options available including 1080p, 720p, and more.">
    <meta name="keywords" content="twitter video downloader, x video downloader, download twitter videos, x.com video download, twitter video saver">
    <meta name="author" content="<?php echo htmlspecialchars($siteName); ?>">
    <meta name="robots" content="index, follow">
    
    <link rel="canonical" href="<?php echo SITE_URL; ?>/home/">
    <link rel="icon" type="image/x-icon" href="<?php echo htmlspecialchars($siteFavicon); ?>">
    
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="/assets/css/style.css">
    
    <style>
        :root {
            --header-color: <?php echo htmlspecialchars($headerColor); ?>;
            --footer-color: <?php echo htmlspecialchars($footerColor); ?>;
            --body-color: <?php echo htmlspecialchars($bodyColor); ?>;
            --primary-color: <?php echo htmlspecialchars($primaryColor); ?>;
            --secondary-color: <?php echo htmlspecialchars($secondaryColor); ?>;
            --font-color: <?php echo htmlspecialchars($fontColor); ?>;
        }
        
        body {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%) !important;
            color: var(--font-color) !important;
            min-height: 100vh;
        }
        
        .hero-pattern {
            background-color: #0f172a;
            background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%233b82f6' fill-opacity='0.05'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }
        
        .card-hover {
            transition: all 0.3s ease;
        }
        
        .card-hover:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 25px -5px rgba(59, 130, 246, 0.3);
        }
    </style>
</head>
<body class="hero-pattern">
    <!-- Header -->
    <header class="bg-black/50 backdrop-blur-md border-b border-white/10 sticky top-0 z-50">
        <nav class="container mx-auto px-4 py-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <?php if (!empty($siteLogo)): ?>
                    <img src="<?php echo htmlspecialchars($siteLogo); ?>" alt="<?php echo htmlspecialchars($siteName); ?>" class="h-10">
                    <?php else: ?>
                    <div class="bg-gradient-to-br from-blue-500 to-blue-700 p-2 rounded-lg">
                        <i class="fab fa-x-twitter text-2xl text-white"></i>
                    </div>
                    <?php endif; ?>
                    <div>
                        <h1 class="text-xl font-bold text-white"><?php echo htmlspecialchars($siteName); ?></h1>
                        <p class="text-xs text-gray-400">HD Video Downloader</p>
                    </div>
                </div>
                
                <!-- Desktop Menu -->
                <div class="hidden md:flex items-center space-x-6">
                    <a href="/" class="text-gray-300 hover:text-white transition"><i class="fas fa-home mr-2"></i>Home</a>
                    <a href="/faq.php" class="text-gray-300 hover:text-white transition"><i class="fas fa-question-circle mr-2"></i>FAQ</a>
                    <a href="/contact.php" class="text-gray-300 hover:text-white transition"><i class="fas fa-envelope mr-2"></i>Contact</a>
                </div>
                
                <!-- Mobile Menu Button -->
                <button id="mobile-menu-btn" class="md:hidden text-white">
                    <i class="fas fa-bars text-2xl"></i>
                </button>
            </div>
            
            <!-- Mobile Menu -->
            <div id="mobile-menu" class="hidden md:hidden mt-4 pb-4 border-t border-white/10 pt-4">
                <a href="/" class="block py-2 text-gray-300 hover:text-white transition"><i class="fas fa-home mr-2"></i>Home</a>
                <a href="/faq.php" class="block py-2 text-gray-300 hover:text-white transition"><i class="fas fa-question-circle mr-2"></i>FAQ</a>
                <a href="/contact.php" class="block py-2 text-gray-300 hover:text-white transition"><i class="fas fa-envelope mr-2"></i>Contact</a>
            </div>
        </nav>
    </header>

    <!-- Main Content -->
    <main class="container mx-auto px-4 py-12">
        <!-- Hero Section -->
        <div class="text-center mb-12">
            <h2 class="text-4xl md:text-6xl font-bold text-white mb-4">
                Save <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-400 to-cyan-400">X Videos</span> Instantly
            </h2>
            <p class="text-xl text-gray-300 mb-8">Premium quality downloads, zero cost, lightning speed</p>
            <div class="flex flex-wrap justify-center gap-4 mb-8">
                <span class="px-4 py-2 bg-blue-500/20 border border-blue-500/50 rounded-full text-blue-300 text-sm">
                    <i class="fas fa-check-circle mr-2"></i>No Watermarks
                </span>
                <span class="px-4 py-2 bg-green-500/20 border border-green-500/50 rounded-full text-green-300 text-sm">
                    <i class="fas fa-check-circle mr-2"></i>1080p Quality
                </span>
                <span class="px-4 py-2 bg-purple-500/20 border border-purple-500/50 rounded-full text-purple-300 text-sm">
                    <i class="fas fa-check-circle mr-2"></i>100% Free
                </span>
            </div>
        </div>

        <!-- Download Card -->
        <div class="max-w-4xl mx-auto mb-12">
            <div class="bg-gradient-to-br from-gray-800/90 to-gray-900/90 backdrop-blur-lg rounded-3xl shadow-2xl p-8 border border-white/10 card-hover">
                <div class="flex items-center mb-6">
                    <div class="bg-blue-500/20 p-3 rounded-lg mr-4">
                        <i class="fas fa-download text-blue-400 text-2xl"></i>
                    </div>
                    <div>
                        <h3 class="text-2xl font-bold text-white">Start Downloading</h3>
                        <p class="text-gray-400">Paste your X/Twitter video URL below</p>
                    </div>
                </div>
                
                <div class="mb-6">
                    <div class="relative">
                        <input 
                            type="text" 
                            id="tweet-url" 
                            placeholder="https://x.com/username/status/123456789 or https://twitter.com/..."
                            class="w-full px-6 py-4 pr-14 rounded-xl bg-gray-900/50 text-white placeholder-gray-500 border-2 border-gray-700 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/50 transition"
                        >
                        <button 
                            id="paste-btn" 
                            type="button"
                            class="absolute right-3 top-1/2 transform -translate-y-1/2 bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition duration-200"
                            title="Paste from clipboard"
                        >
                            <i class="fas fa-paste"></i>
                        </button>
                    </div>
                </div>
                
                <button 
                    id="download-btn" 
                    class="w-full bg-gradient-to-r from-blue-600 to-cyan-600 hover:from-blue-700 hover:to-cyan-700 text-white font-bold py-5 px-6 rounded-xl transition duration-300 transform hover:scale-105 flex items-center justify-center shadow-lg shadow-blue-500/50"
                >
                    <i class="fas fa-rocket mr-3 text-xl"></i>
                    <span id="btn-text" class="text-lg">Get Video Now</span>
                </button>
                
                <div id="loading" class="hidden text-center mt-6">
                    <div class="inline-block animate-spin rounded-full h-12 w-12 border-t-2 border-b-2 border-blue-400"></div>
                    <p class="text-white mt-4">Processing your request...</p>
                </div>
                
                <div id="error-message" class="hidden mt-6 p-4 bg-red-500/20 border border-red-500 rounded-lg text-red-200"></div>
            </div>
        </div>

        <!-- Video Preview Section -->
        <div id="video-preview" class="hidden max-w-4xl mx-auto mb-12">
            <div class="bg-gradient-to-br from-gray-800/90 to-gray-900/90 backdrop-blur-lg rounded-3xl shadow-2xl p-8 border border-white/10">
                <h3 class="text-2xl font-bold text-white mb-6 flex items-center">
                    <i class="fas fa-play-circle mr-3 text-blue-400"></i>Your Videos
                </h3>
                <div id="thumbnail-container" class="mb-6"></div>
                <div id="quality-options" class="space-y-3"></div>
            </div>
        </div>

        <!-- Features Grid -->
        <div class="max-w-6xl mx-auto mb-12">
            <h3 class="text-3xl font-bold text-white text-center mb-8">Why Choose Us?</h3>
            <div class="grid md:grid-cols-3 gap-6">
                <div class="bg-white/5 backdrop-blur-lg rounded-2xl p-6 border border-white/10 card-hover">
                    <div class="bg-gradient-to-br from-blue-500 to-blue-600 w-14 h-14 rounded-xl flex items-center justify-center mb-4">
                        <i class="fas fa-tachometer-alt text-white text-2xl"></i>
                    </div>
                    <h4 class="text-white font-bold text-xl mb-3">Ultra Fast</h4>
                    <p class="text-gray-400">Advanced technology ensures instant video extraction and downloads in seconds.</p>
                </div>
                
                <div class="bg-white/5 backdrop-blur-lg rounded-2xl p-6 border border-white/10 card-hover">
                    <div class="bg-gradient-to-br from-green-500 to-green-600 w-14 h-14 rounded-xl flex items-center justify-center mb-4">
                        <i class="fas fa-lock text-white text-2xl"></i>
                    </div>
                    <h4 class="text-white font-bold text-xl mb-3">100% Secure</h4>
                    <p class="text-gray-400">Your privacy matters. We don't store any videos or personal information.</p>
                </div>
                
                <div class="bg-white/5 backdrop-blur-lg rounded-2xl p-6 border border-white/10 card-hover">
                    <div class="bg-gradient-to-br from-purple-500 to-purple-600 w-14 h-14 rounded-xl flex items-center justify-center mb-4">
                        <i class="fas fa-film text-white text-2xl"></i>
                    </div>
                    <h4 class="text-white font-bold text-xl mb-3">Best Quality</h4>
                    <p class="text-gray-400">Download in highest available quality including Full HD 1080p videos.</p>
                </div>
            </div>
        </div>

        <!-- Steps Section -->
        <div class="max-w-4xl mx-auto mb-12">
            <h3 class="text-3xl font-bold text-white text-center mb-8">Simple 3-Step Process</h3>
            <div class="grid md:grid-cols-3 gap-6">
                <div class="text-center">
                    <div class="w-20 h-20 bg-gradient-to-br from-blue-500 to-blue-600 rounded-full flex items-center justify-center mx-auto mb-4 shadow-lg shadow-blue-500/50">
                        <span class="text-white font-bold text-3xl">1</span>
                    </div>
                    <h4 class="text-white font-bold text-lg mb-2">Copy Link</h4>
                    <p class="text-gray-400 text-sm">Find the video on X/Twitter and copy its URL from the address bar</p>
                </div>
                <div class="text-center">
                    <div class="w-20 h-20 bg-gradient-to-br from-cyan-500 to-cyan-600 rounded-full flex items-center justify-center mx-auto mb-4 shadow-lg shadow-cyan-500/50">
                        <span class="text-white font-bold text-3xl">2</span>
                    </div>
                    <h4 class="text-white font-bold text-lg mb-2">Paste & Process</h4>
                    <p class="text-gray-400 text-sm">Paste the URL in the box above and click the download button</p>
                </div>
                <div class="text-center">
                    <div class="w-20 h-20 bg-gradient-to-br from-green-500 to-green-600 rounded-full flex items-center justify-center mx-auto mb-4 shadow-lg shadow-green-500/50">
                        <span class="text-white font-bold text-3xl">3</span>
                    </div>
                    <h4 class="text-white font-bold text-lg mb-2">Save Video</h4>
                    <p class="text-gray-400 text-sm">Choose your preferred quality and save the video to your device</p>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-black/40 backdrop-blur-md border-t border-white/10 mt-16">
        <div class="container mx-auto px-4 py-12">
            <div class="grid md:grid-cols-4 gap-8 mb-8">
                <div>
                    <h3 class="text-xl font-bold text-white mb-4"><?php echo htmlspecialchars($siteName); ?></h3>
                    <p class="text-gray-400 text-sm"><?php echo htmlspecialchars($siteDescription); ?></p>
                </div>
                
                <div>
                    <h4 class="text-white font-semibold mb-4">Quick Links</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="/" class="text-gray-400 hover:text-white transition">Home</a></li>
                        <li><a href="/faq.php" class="text-gray-400 hover:text-white transition">FAQ</a></li>
                        <li><a href="/contact.php" class="text-gray-400 hover:text-white transition">Contact</a></li>
                    </ul>
                </div>
                
                <div>
                    <h4 class="text-white font-semibold mb-4">Legal</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="/privacy.php" class="text-gray-400 hover:text-white transition">Privacy Policy</a></li>
                        <li><a href="/terms.php" class="text-gray-400 hover:text-white transition">Terms of Service</a></li>
                    </ul>
                </div>
                
                <div>
                    <h4 class="text-white font-semibold mb-4">About</h4>
                    <p class="text-gray-400 text-sm">Free tool to download videos from X (formerly Twitter) in high quality.</p>
                </div>
            </div>
            
            <div class="border-t border-white/10 pt-8 text-center">
                <p class="text-gray-400 text-sm">&copy; <?php echo date('Y'); ?> <?php echo htmlspecialchars($siteName); ?>. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script src="/assets/js/main.js"></script>
</body>
</html>
