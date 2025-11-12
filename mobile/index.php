<?php
/**
 * mobile/index.php - Mobile-Optimized Homepage and Video Downloader Interface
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
        $maintenanceMessage = $system['maintenance_message'] ?? 'We are currently performing scheduled maintenance. Please check back soon!';
        ?>
        <!DOCTYPE html>
        <html lang="en">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
            <title>Under Maintenance</title>
            <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
            <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
        </head>
        <body class="bg-gradient-to-br from-gray-900 via-blue-900 to-black min-h-screen flex items-center justify-center p-4">
            <div class="text-center">
                <div class="bg-gradient-to-br from-blue-500 to-blue-700 w-24 h-24 rounded-full mx-auto mb-6 flex items-center justify-center animate-pulse">
                    <i class="fas fa-tools text-4xl text-white"></i>
                </div>
                <h1 class="text-3xl font-bold text-white mb-4">Under Maintenance</h1>
                <p class="text-lg text-gray-300 mb-6">
                    <?php echo htmlspecialchars($maintenanceMessage); ?>
                </p>
            </div>
        </body>
        </html>
        <?php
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

$metaTitle = $seo['meta_title'] ?? 'X/Twitter Video Downloader';
$metaDescription = $seo['meta_description'] ?? 'Download Twitter/X videos easily';
$metaKeywords = $seo['meta_keywords'] ?? 'twitter video downloader';
$ogTitle = $seo['og_title'] ?? $metaTitle;
$ogDescription = $seo['og_description'] ?? $metaDescription;
$ogImage = $seo['og_image'] ?? '/assets/images/og-image.jpg';
$googleAnalytics = $seo['google_analytics'] ?? '';
$googleSearchConsole = $seo['google_search_console'] ?? '';
$bingWebmaster = $seo['bing_webmaster'] ?? '';
$googleAdsense = $seo['google_adsense'] ?? '';
$facebookPixel = $seo['facebook_pixel'] ?? '';
$customCss = $system['custom_css'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0, user-scalable=yes">
    <meta name="theme-color" content="<?php echo htmlspecialchars($primaryColor); ?>">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    
    <title><?php echo htmlspecialchars($metaTitle); ?></title>
    <meta name="description" content="<?php echo htmlspecialchars($metaDescription); ?>">
    <meta name="keywords" content="<?php echo htmlspecialchars($metaKeywords); ?>">
    <meta name="author" content="<?php echo htmlspecialchars($siteName); ?>">
    <meta name="robots" content="index, follow">
    
    <?php if (!empty($googleSearchConsole)): ?>
    <meta name="google-site-verification" content="<?php echo htmlspecialchars($googleSearchConsole); ?>">
    <?php endif; ?>
    
    <?php if (!empty($bingWebmaster)): ?>
    <meta name="msvalidate.01" content="<?php echo htmlspecialchars($bingWebmaster); ?>">
    <?php endif; ?>
    
    <?php if (!empty($googleAdsense)): ?>
    <meta name="google-adsense-account" content="<?php echo htmlspecialchars($googleAdsense); ?>">
    <?php endif; ?>
    
    <meta property="og:title" content="<?php echo htmlspecialchars($ogTitle); ?>">
    <meta property="og:description" content="<?php echo htmlspecialchars($ogDescription); ?>">
    <meta property="og:image" content="<?php echo SITE_URL . $ogImage; ?>">
    <meta property="og:url" content="<?php echo SITE_URL; ?>/mobile/">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="<?php echo htmlspecialchars($siteName); ?>">
    
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?php echo htmlspecialchars($ogTitle); ?>">
    <meta name="twitter:description" content="<?php echo htmlspecialchars($ogDescription); ?>">
    <meta name="twitter:image" content="<?php echo SITE_URL . $ogImage; ?>">
    
    <link rel="canonical" href="<?php echo SITE_URL; ?>/mobile/">
    <link rel="icon" type="image/x-icon" href="<?php echo htmlspecialchars($siteFavicon); ?>">
    <link rel="apple-touch-icon" href="<?php echo htmlspecialchars($siteFavicon); ?>">
    
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --header-color: <?php echo htmlspecialchars($headerColor); ?>;
            --footer-color: <?php echo htmlspecialchars($footerColor); ?>;
            --body-color: <?php echo htmlspecialchars($bodyColor); ?>;
            --primary-color: <?php echo htmlspecialchars($primaryColor); ?>;
            --secondary-color: <?php echo htmlspecialchars($secondaryColor); ?>;
            --font-color: <?php echo htmlspecialchars($fontColor); ?>;
        }
        
        * {
            -webkit-tap-highlight-color: rgba(59, 130, 246, 0.3);
        }
        
        body {
            background: linear-gradient(135deg, var(--body-color) 0%, var(--secondary-color) 100%);
            color: var(--font-color);
            touch-action: pan-y;
            overscroll-behavior-y: contain;
        }
        
        .mobile-header {
            background: rgba(<?php 
                list($r, $g, $b) = sscanf($headerColor, "#%02x%02x%02x");
                echo "$r, $g, $b, 0.95";
            ?>);
            backdrop-filter: blur(10px);
        }
        
        .mobile-footer {
            background: rgba(<?php 
                list($r, $g, $b) = sscanf($footerColor, "#%02x%02x%02x");
                echo "$r, $g, $b, 0.95";
            ?>);
        }
        
        .btn-primary {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            min-height: 56px;
            font-size: 18px;
            touch-action: manipulation;
        }
        
        .btn-primary:active {
            transform: scale(0.98);
        }
        
        input, textarea {
            font-size: 16px !important;
        }
        
        .touch-target {
            min-height: 48px;
            min-width: 48px;
        }
        
        .menu-item {
            padding: 16px 20px;
            font-size: 16px;
            touch-action: manipulation;
        }
        
        .card-mobile {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border-radius: 20px;
        }
        
        .feature-icon {
            width: 56px;
            height: 56px;
        }
        
        .custom-ad-container {
            max-width: 100%;
            overflow: hidden;
        }
        
        .custom-ad-container img,
        .custom-ad-container video {
            max-width: 100%;
            height: auto;
            display: block;
        }
        
        .custom-ad-container iframe {
            max-width: 100%;
            width: 100%;
            height: auto;
            aspect-ratio: 16 / 9;
        }
        
        .aspect-w-16 {
            position: relative;
            padding-bottom: 56.25%;
            height: 0;
            overflow: hidden;
        }
        
        .aspect-w-16 iframe {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
        }
        
        @media (max-width: 375px) {
            .text-mobile-lg {
                font-size: 1.5rem;
            }
        }
    </style>
    
    <?php if (!empty($customCss)): ?>
    <style><?php echo $customCss; ?></style>
    <?php endif; ?>
    
    <?php if (!empty($googleAnalytics)): ?>
    <script async src="https://www.googletagmanager.com/gtag/js?id=<?php echo htmlspecialchars($googleAnalytics); ?>"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
        gtag('config', '<?php echo htmlspecialchars($googleAnalytics); ?>');
    </script>
    <?php endif; ?>
    
    <?php if (!empty($facebookPixel)): ?>
    <script>
        !function(f,b,e,v,n,t,s)
        {if(f.fbq)return;n=f.fbq=function(){n.callMethod?
        n.callMethod.apply(n,arguments):n.queue.push(arguments)};
        if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
        n.queue=[];t=b.createElement(e);t.async=!0;
        t.src=v;s=b.getElementsByTagName(e)[0];
        s.parentNode.insertBefore(t,s)}(window, document,'script',
        'https://connect.facebook.net/en_US/fbevents.js');
        fbq('init', '<?php echo htmlspecialchars($facebookPixel); ?>');
        fbq('track', 'PageView');
    </script>
    <noscript><img height="1" width="1" style="display:none"
        src="https://www.facebook.com/tr?id=<?php echo htmlspecialchars($facebookPixel); ?>&ev=PageView&noscript=1"/></noscript>
    <?php endif; ?>
</head>
<body class="min-h-screen flex flex-col">
    <header class="mobile-header sticky top-0 z-50 border-b border-white/10">
        <div class="px-4 py-3">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-2">
                    <?php if (!empty($siteLogo)): ?>
                    <img src="<?php echo htmlspecialchars($siteLogo); ?>" alt="<?php echo htmlspecialchars($siteName); ?>" class="h-10">
                    <?php else: ?>
                    <div class="bg-gradient-to-br from-blue-500 to-blue-700 p-2 rounded-lg">
                        <i class="fab fa-x-twitter text-2xl text-white"></i>
                    </div>
                    <?php endif; ?>
                    <div>
                        <h1 class="text-lg font-bold text-white"><?php echo htmlspecialchars($siteName); ?></h1>
                        <p class="text-xs text-gray-400 hidden sm:block">HD Downloads</p>
                    </div>
                </div>
                
                <button id="mobile-menu-toggle" class="text-white touch-target">
                    <i class="fas fa-bars text-2xl"></i>
                </button>
            </div>
        </div>
        
        <nav id="mobile-nav" class="hidden border-t border-white/10">
            <a href="#home" class="menu-item block text-gray-300 hover:text-white hover:bg-white/5 border-b border-white/5">
                <i class="fas fa-home w-6"></i> Home
            </a>
            <a href="#how" class="menu-item block text-gray-300 hover:text-white hover:bg-white/5 border-b border-white/5">
                <i class="fas fa-info-circle w-6"></i> How It Works
            </a>
            <a href="/faq.php" class="menu-item block text-gray-300 hover:text-white hover:bg-white/5 border-b border-white/5">
                <i class="fas fa-question-circle w-6"></i> FAQ
            </a>
            <a href="/contact.php" class="menu-item block text-gray-300 hover:text-white hover:bg-white/5 border-b border-white/5">
                <i class="fas fa-envelope w-6"></i> Contact
            </a>
            <a href="/terms.php" class="menu-item block text-gray-300 hover:text-white hover:bg-white/5 border-b border-white/5">
                <i class="fas fa-file-contract w-6"></i> Terms
            </a>
            <a href="/privacy.php" class="menu-item block text-gray-300 hover:text-white hover:bg-white/5">
                <i class="fas fa-shield-alt w-6"></i> Privacy
            </a>
        </nav>
    </header>

    <main class="flex-grow pb-4">
        <section id="home" class="px-4 py-8">
            <div class="text-center mb-8">
                <h2 class="text-3xl sm:text-4xl font-bold text-white mb-4 leading-tight">
                    Download <span class="bg-gradient-to-r from-blue-400 to-blue-600 bg-clip-text text-transparent">X/Twitter</span> Videos
                </h2>
                <p class="text-lg text-gray-300 mb-6">
                    Fast, secure & 100% free
                </p>
                
                <div class="flex flex-wrap justify-center gap-3 text-sm">
                    <div class="flex items-center space-x-1 text-gray-300">
                        <i class="fas fa-check-circle text-green-400"></i>
                        <span>HD Quality</span>
                    </div>
                    <div class="flex items-center space-x-1 text-gray-300">
                        <i class="fas fa-check-circle text-green-400"></i>
                        <span>No Watermark</span>
                    </div>
                    <div class="flex items-center space-x-1 text-gray-300">
                        <i class="fas fa-check-circle text-green-400"></i>
                        <span>100% Free</span>
                    </div>
                </div>
            </div>
            
            <div class="card-mobile p-5 mb-6 shadow-xl">
                <div class="mb-4">
                    <label for="tweet-url" class="block text-white text-base font-semibold mb-3">
                        <i class="fas fa-link mr-2"></i>Paste Video URL
                    </label>
                    <div class="relative">
                        <input 
                            type="url" 
                            id="tweet-url" 
                            placeholder="https://x.com/username/status/..."
                            class="w-full px-4 py-4 pr-14 rounded-xl bg-gray-800 text-white placeholder-gray-500 border border-gray-600 focus:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-400"
                            autocomplete="off"
                            autocorrect="off"
                            autocapitalize="off"
                            spellcheck="false"
                        >
                        <button 
                            id="paste-btn" 
                            type="button"
                            class="absolute right-2 top-1/2 transform -translate-y-1/2 bg-blue-600 hover:bg-blue-700 text-white p-3 rounded-lg transition touch-target"
                            title="Paste"
                        >
                            <i class="fas fa-paste"></i>
                        </button>
                    </div>
                </div>
                
                <button 
                    id="download-btn" 
                    class="btn-primary w-full text-white font-bold py-4 px-6 rounded-xl transition transform active:scale-98 flex items-center justify-center shadow-lg"
                >
                    <i class="fas fa-download mr-2 text-xl"></i>
                    <span id="btn-text" class="text-lg">Download Video</span>
                </button>
                
                <div id="loading" class="hidden text-center mt-6">
                    <div class="inline-block animate-spin rounded-full h-12 w-12 border-t-2 border-b-2 border-blue-400"></div>
                    <p class="text-white mt-4">Fetching video...</p>
                </div>
                
                <div id="error-message" class="hidden mt-4 p-4 bg-red-500/20 border border-red-500 rounded-xl text-red-200 text-sm"></div>
            </div>
            
            <div id="video-preview" class="hidden card-mobile p-5 mb-6 shadow-xl">
                <h3 class="text-xl font-bold text-white mb-4">
                    <i class="fas fa-video mr-2"></i>Video Preview
                </h3>
                <div id="thumbnail-container" class="mb-4"></div>
                <div id="quality-options" class="space-y-3"></div>
            </div>
            
            <?php
            if ($db->isConnected()) {
                $activeAds = $db->fetchAll("SELECT * FROM custom_ads WHERE is_enabled = true ORDER BY created_at DESC LIMIT 2");
                if (!empty($activeAds)):
            ?>
            <section class="mb-6">
                <?php foreach ($activeAds as $ad): ?>
                <div class="card-mobile p-4 mb-4 border border-white/20">
                    <div class="custom-ad-container">
                        <?php if ($ad['ad_type'] === 'image'): ?>
                            <img src="<?php echo htmlspecialchars($ad['content_url']); ?>" alt="Ad" class="w-full h-auto rounded-lg">
                        
                        <?php elseif ($ad['ad_type'] === 'video'): ?>
                            <video controls class="w-full h-auto rounded-lg" playsinline>
                                <source src="<?php echo htmlspecialchars($ad['content_url']); ?>" type="video/mp4">
                            </video>
                        
                        <?php elseif ($ad['ad_type'] === 'gif'): ?>
                            <img src="<?php echo htmlspecialchars($ad['content_url']); ?>" alt="Ad" class="w-full h-auto rounded-lg">
                        
                        <?php elseif ($ad['ad_type'] === 'youtube'): ?>
                            <?php if (strpos($ad['content_url'], '<iframe') !== false): ?>
                                <div class="aspect-w-16 aspect-h-9">
                                    <?php echo $ad['content_url']; ?>
                                </div>
                            <?php else: ?>
                                <?php
                                if (preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/ ]{11})/i', $ad['content_url'], $match)) {
                                    echo '<div class="aspect-w-16 aspect-h-9"><iframe class="w-full h-full rounded-lg" src="https://www.youtube.com/embed/' . htmlspecialchars($match[1]) . '" frameborder="0" allowfullscreen></iframe></div>';
                                }
                                ?>
                            <?php endif; ?>
                        
                        <?php elseif ($ad['ad_type'] === 'facebook'): ?>
                            <div class="aspect-w-16 aspect-h-9">
                                <?php echo $ad['content_url']; ?>
                            </div>
                        
                        <?php elseif ($ad['ad_type'] === 'gdrive'): ?>
                            <?php if (strpos($ad['content_url'], '<iframe') !== false): ?>
                                <div class="aspect-w-16 aspect-h-9">
                                    <?php echo $ad['content_url']; ?>
                                </div>
                            <?php else: ?>
                                <?php
                                if (preg_match('/\/file\/d\/([a-zA-Z0-9_-]+)/', $ad['content_url'], $match)) {
                                    echo '<div class="aspect-w-16 aspect-h-9"><iframe class="w-full h-full rounded-lg" src="https://drive.google.com/file/d/' . htmlspecialchars($match[1]) . '/preview" frameborder="0" allowfullscreen></iframe></div>';
                                }
                                ?>
                            <?php endif; ?>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </section>
            <?php 
                endif;
            }
            ?>
        </section>
        
        <section id="how" class="px-4 py-8 bg-black/20">
            <h2 class="text-2xl font-bold text-white mb-6 text-center">
                <i class="fas fa-info-circle mr-2"></i>How It Works
            </h2>
            <div class="space-y-4">
                <div class="card-mobile p-4 flex items-start space-x-4">
                    <div class="feature-icon bg-gradient-to-br from-blue-500 to-blue-700 rounded-full flex items-center justify-center flex-shrink-0">
                        <span class="text-white font-bold text-xl">1</span>
                    </div>
                    <div>
                        <h3 class="text-white font-semibold text-lg mb-1">Copy URL</h3>
                        <p class="text-gray-300 text-sm">Copy the X/Twitter video link you want to download</p>
                    </div>
                </div>
                
                <div class="card-mobile p-4 flex items-start space-x-4">
                    <div class="feature-icon bg-gradient-to-br from-blue-500 to-blue-700 rounded-full flex items-center justify-center flex-shrink-0">
                        <span class="text-white font-bold text-xl">2</span>
                    </div>
                    <div>
                        <h3 class="text-white font-semibold text-lg mb-1">Paste URL</h3>
                        <p class="text-gray-300 text-sm">Paste it in the input field above</p>
                    </div>
                </div>
                
                <div class="card-mobile p-4 flex items-start space-x-4">
                    <div class="feature-icon bg-gradient-to-br from-blue-500 to-blue-700 rounded-full flex items-center justify-center flex-shrink-0">
                        <span class="text-white font-bold text-xl">3</span>
                    </div>
                    <div>
                        <h3 class="text-white font-semibold text-lg mb-1">Choose Quality</h3>
                        <p class="text-gray-300 text-sm">Select your preferred video quality</p>
                    </div>
                </div>
                
                <div class="card-mobile p-4 flex items-start space-x-4">
                    <div class="feature-icon bg-gradient-to-br from-blue-500 to-blue-700 rounded-full flex items-center justify-center flex-shrink-0">
                        <span class="text-white font-bold text-xl">4</span>
                    </div>
                    <div>
                        <h3 class="text-white font-semibold text-lg mb-1">Download</h3>
                        <p class="text-gray-300 text-sm">Click download and enjoy your video</p>
                    </div>
                </div>
            </div>
        </section>
        
        <section class="px-4 py-8">
            <h2 class="text-2xl font-bold text-white mb-6 text-center">
                <i class="fas fa-star mr-2"></i>Key Features
            </h2>
            <div class="grid grid-cols-2 gap-3">
                <div class="card-mobile p-4 text-center">
                    <i class="fas fa-hd-video text-3xl text-blue-400 mb-2"></i>
                    <p class="text-white font-semibold text-sm">HD Quality</p>
                </div>
                <div class="card-mobile p-4 text-center">
                    <i class="fas fa-bolt text-3xl text-yellow-400 mb-2"></i>
                    <p class="text-white font-semibold text-sm">Fast Download</p>
                </div>
                <div class="card-mobile p-4 text-center">
                    <i class="fas fa-shield-alt text-3xl text-green-400 mb-2"></i>
                    <p class="text-white font-semibold text-sm">100% Safe</p>
                </div>
                <div class="card-mobile p-4 text-center">
                    <i class="fas fa-gift text-3xl text-purple-400 mb-2"></i>
                    <p class="text-white font-semibold text-sm">Free Forever</p>
                </div>
            </div>
        </section>
    </main>

    <footer class="mobile-footer border-t border-white/10 py-6 px-4">
        <div class="text-center">
            <p class="text-gray-400 text-sm mb-3">
                &copy; <?php echo date('Y'); ?> <?php echo htmlspecialchars($siteName); ?>. All rights reserved.
            </p>
            <div class="flex flex-wrap justify-center gap-4 text-xs">
                <a href="/terms.php" class="text-gray-400 hover:text-white touch-target">Terms</a>
                <a href="/privacy.php" class="text-gray-400 hover:text-white touch-target">Privacy</a>
                <a href="/contact.php" class="text-gray-400 hover:text-white touch-target">Contact</a>
                <a href="/faq.php" class="text-gray-400 hover:text-white touch-target">FAQ</a>
            </div>
            <p class="text-gray-500 text-xs mt-3">
                Powered by <span class="text-blue-400">XVD Blue v1.0</span>
            </p>
        </div>
    </footer>

    <script>
        const mobileMenuToggle = document.getElementById('mobile-menu-toggle');
        const mobileNav = document.getElementById('mobile-nav');
        const tweetUrlInput = document.getElementById('tweet-url');
        const pasteBtn = document.getElementById('paste-btn');
        const downloadBtn = document.getElementById('download-btn');
        const loading = document.getElementById('loading');
        const errorMessage = document.getElementById('error-message');
        const videoPreview = document.getElementById('video-preview');
        const btnText = document.getElementById('btn-text');
        
        mobileMenuToggle.addEventListener('click', () => {
            mobileNav.classList.toggle('hidden');
            const icon = mobileMenuToggle.querySelector('i');
            icon.classList.toggle('fa-bars');
            icon.classList.toggle('fa-times');
        });
        
        mobileNav.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', () => {
                mobileNav.classList.add('hidden');
                const icon = mobileMenuToggle.querySelector('i');
                icon.classList.remove('fa-times');
                icon.classList.add('fa-bars');
            });
        });
        
        pasteBtn.addEventListener('click', async () => {
            try {
                const text = await navigator.clipboard.readText();
                tweetUrlInput.value = text;
                tweetUrlInput.focus();
            } catch (err) {
                tweetUrlInput.select();
            }
        });
        
        downloadBtn.addEventListener('click', async () => {
            const url = tweetUrlInput.value.trim();
            
            if (!url) {
                showError('Please enter a valid X/Twitter video URL');
                return;
            }
            
            if (!url.includes('twitter.com') && !url.includes('x.com')) {
                showError('Please enter a valid X/Twitter URL');
                return;
            }
            
            errorMessage.classList.add('hidden');
            videoPreview.classList.add('hidden');
            loading.classList.remove('hidden');
            downloadBtn.disabled = true;
            btnText.textContent = 'Processing...';
            
            try {
                const response = await fetch('/api/download.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({ url: url })
                });
                
                const data = await response.json();
                
                if (data.success) {
                    displayVideoOptions(data.data);
                } else {
                    showError(data.message || 'Failed to fetch video. Please try again.');
                }
            } catch (error) {
                showError('Network error. Please check your connection and try again.');
            } finally {
                loading.classList.add('hidden');
                downloadBtn.disabled = false;
                btnText.textContent = 'Download Video';
            }
        });
        
        function showError(message) {
            errorMessage.textContent = message;
            errorMessage.classList.remove('hidden');
            setTimeout(() => {
                errorMessage.classList.add('hidden');
            }, 5000);
        }
        
        function displayVideoOptions(data) {
            const thumbnailContainer = document.getElementById('thumbnail-container');
            const qualityOptions = document.getElementById('quality-options');
            
            thumbnailContainer.innerHTML = data.thumbnail ? 
                `<img src="${data.thumbnail}" alt="Video Thumbnail" class="w-full h-auto rounded-lg shadow-lg">` : '';
            
            qualityOptions.innerHTML = '';
            
            if (data.videos && data.videos.length > 0) {
                data.videos.forEach((video, index) => {
                    const qualityBtn = document.createElement('a');
                    qualityBtn.href = `/api/download.php?url=${encodeURIComponent(video.url)}`;
                    qualityBtn.className = 'block bg-gradient-to-r from-blue-500 to-blue-700 hover:from-blue-600 hover:to-blue-800 text-white font-semibold py-4 px-5 rounded-xl transition transform active:scale-98 text-center shadow-lg';
                    qualityBtn.innerHTML = `
                        <i class="fas fa-download mr-2"></i>
                        <span>Download ${video.quality || 'Video'}</span>
                        ${video.size ? `<span class="text-xs ml-2 opacity-80">(${video.size})</span>` : ''}
                    `;
                    qualityOptions.appendChild(qualityBtn);
                });
            }
            
            videoPreview.classList.remove('hidden');
            videoPreview.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }
        
        tweetUrlInput.addEventListener('keypress', (e) => {
            if (e.key === 'Enter') {
                downloadBtn.click();
            }
        });
        
        document.addEventListener('DOMContentLoaded', () => {
            if ('serviceWorker' in navigator) {
                console.log('Mobile version loaded');
            }
        });
    </script>
</body>
</html>
