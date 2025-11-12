<?php
/**
 * index.php - Main Homepage and Video Downloader Interface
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
        $maintenanceMessage = $system['maintenance_message'] ?? 'We are currently performing scheduled maintenance. Please check back soon!';
        ?>
        <!DOCTYPE html>
        <html lang="en">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Under Maintenance</title>
            <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
            <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
        </head>
        <body class="bg-gradient-to-br from-gray-900 via-blue-900 to-black min-h-screen flex items-center justify-center">
            <div class="text-center px-4">
                <div class="bg-gradient-to-br from-blue-500 to-blue-700 w-32 h-32 rounded-full mx-auto mb-8 flex items-center justify-center animate-pulse">
                    <i class="fas fa-tools text-6xl text-white"></i>
                </div>
                <h1 class="text-5xl md:text-6xl font-bold text-white mb-6">Under Maintenance</h1>
                <p class="text-xl md:text-2xl text-gray-300 mb-8 max-w-2xl mx-auto">
                    <?php echo htmlspecialchars($maintenanceMessage); ?>
                </p>
                <div class="flex items-center justify-center space-x-4 text-gray-400">
                    <div class="animate-bounce">
                        <i class="fas fa-circle text-xs"></i>
                    </div>
                    <div class="animate-bounce" style="animation-delay: 0.2s;">
                        <i class="fas fa-circle text-xs"></i>
                    </div>
                    <div class="animate-bounce" style="animation-delay: 0.4s;">
                        <i class="fas fa-circle text-xs"></i>
                    </div>
                </div>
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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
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
    <meta property="og:url" content="<?php echo SITE_URL; ?>">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="<?php echo htmlspecialchars($siteName); ?>">
    
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?php echo htmlspecialchars($ogTitle); ?>">
    <meta name="twitter:description" content="<?php echo htmlspecialchars($ogDescription); ?>">
    <meta name="twitter:image" content="<?php echo SITE_URL . $ogImage; ?>">
    
    <link rel="canonical" href="<?php echo SITE_URL; ?>">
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
            background: linear-gradient(135deg, var(--body-color) 0%, var(--secondary-color) 100%) !important;
            color: var(--font-color) !important;
        }
        
        header {
            background-color: var(--header-color) !important;
            background: rgba(<?php 
                list($r, $g, $b) = sscanf($headerColor, "#%02x%02x%02x");
                echo "$r, $g, $b, 0.3";
            ?>) !important;
        }
        
        footer {
            background-color: var(--footer-color) !important;
            background: rgba(<?php 
                list($r, $g, $b) = sscanf($footerColor, "#%02x%02x%02x");
                echo "$r, $g, $b, 0.4";
            ?>) !important;
        }
        
        .bg-gradient-to-r.from-blue-500,
        .from-blue-500 {
            background: linear-gradient(to right, var(--primary-color), var(--secondary-color)) !important;
        }
        
        .bg-blue-500,
        .bg-gradient-to-br.from-blue-500 {
            background: var(--primary-color) !important;
        }
        
        .text-blue-400,
        .text-blue-600 {
            color: var(--primary-color) !important;
        }
        
        .border-blue-500,
        .border-blue-400 {
            border-color: var(--primary-color) !important;
        }
        
        .hover\:bg-blue-500:hover {
            background-color: var(--primary-color) !important;
        }
        
        .hover\:border-blue-500:hover {
            border-color: var(--primary-color) !important;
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
        
        @media (max-width: 768px) {
            .custom-ad-container {
                margin: 0 auto;
            }
            
            .max-w-4xl {
                max-width: 100% !important;
            }
        }
    </style>
    
    <?php if (!empty($customCss)): ?>
    <style><?php echo $customCss; ?></style>
    <?php endif; ?>
    
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "WebApplication",
        "name": "<?php echo htmlspecialchars($siteName); ?>",
        "description": "<?php echo htmlspecialchars($metaDescription); ?>",
        "url": "<?php echo SITE_URL; ?>",
        "applicationCategory": "MultimediaApplication",
        "operatingSystem": "Any",
        "offers": {
            "@type": "Offer",
            "price": "0",
            "priceCurrency": "USD"
        },
        "featureList": "Download Twitter videos, HD quality, Free service, Fast download"
    }
    </script>
    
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
<body class="bg-gradient-to-br from-gray-900 via-blue-900 to-black min-h-screen flex flex-col">
    <header class="bg-black/30 backdrop-blur-md border-b border-white/10 sticky top-0 z-50">
        <div class="container mx-auto px-4">
            <div class="flex items-center justify-between py-4">
                <div class="flex items-center space-x-3">
                    <?php if (!empty($siteLogo)): ?>
                    <img src="<?php echo htmlspecialchars($siteLogo); ?>" alt="<?php echo htmlspecialchars($siteName); ?>" class="h-12">
                    <?php else: ?>
                    <div class="bg-gradient-to-br from-blue-500 to-blue-700 p-3 rounded-xl">
                        <i class="fab fa-x-twitter text-3xl text-white"></i>
                    </div>
                    <?php endif; ?>
                    <div>
                        <h1 class="text-2xl font-bold text-white"><?php echo htmlspecialchars($siteName); ?></h1>
                        <p class="text-xs text-gray-400"><?php echo htmlspecialchars($siteDescription); ?></p>
                    </div>
                </div>
                
                <nav class="hidden md:flex items-center space-x-6">
                    <a href="#home" class="text-gray-300 hover:text-white transition">Home</a>
                    <a href="#features" class="text-gray-300 hover:text-white transition">Features</a>
                    <a href="#how-it-works" class="text-gray-300 hover:text-white transition">How It Works</a>
                    <a href="contact.php" class="text-gray-300 hover:text-white transition">Contact</a>
                    <a href="faq.php" class="text-gray-300 hover:text-white transition">FAQ</a>
                    <a href="terms.php" class="text-gray-300 hover:text-white transition">Terms</a>
                    <a href="privacy.php" class="text-gray-300 hover:text-white transition">Privacy</a>
                </nav>
                
                <button id="mobile-menu-btn" class="md:hidden text-white">
                    <i class="fas fa-bars text-2xl"></i>
                </button>
            </div>
            
            <div id="mobile-menu" class="hidden md:hidden pb-4">
                <nav class="flex flex-col space-y-3">
                    <a href="#home" class="text-gray-300 hover:text-white transition">Home</a>
                    <a href="#features" class="text-gray-300 hover:text-white transition">Features</a>
                    <a href="#how-it-works" class="text-gray-300 hover:text-white transition">How It Works</a>
                    <a href="contact.php" class="text-gray-300 hover:text-white transition">Contact</a>
                    <a href="faq.php" class="text-gray-300 hover:text-white transition">FAQ</a>
                    <a href="terms.php" class="text-gray-300 hover:text-white transition">Terms</a>
                    <a href="privacy.php" class="text-gray-300 hover:text-white transition">Privacy</a>
                </nav>
            </div>
        </div>
    </header>

    <main class="flex-grow">
        <div class="container mx-auto px-4 py-12">
            <section id="home" class="text-center mb-16">
                <div class="max-w-4xl mx-auto">
                    <h2 class="text-5xl md:text-6xl font-bold text-white mb-6 leading-tight">
                        Download <span class="bg-gradient-to-r from-blue-400 to-blue-600 bg-clip-text text-transparent">X/Twitter</span> Videos
                    </h2>
                    <p class="text-xl md:text-2xl text-gray-300 mb-8">
                        Fast, secure, and completely free HD video downloads
                    </p>
                    <div class="flex flex-wrap justify-center gap-4 mb-8">
                        <div class="flex items-center space-x-2 text-gray-300">
                            <i class="fas fa-check-circle text-green-400"></i>
                            <span>HD Quality</span>
                        </div>
                        <div class="flex items-center space-x-2 text-gray-300">
                            <i class="fas fa-check-circle text-green-400"></i>
                            <span>No Watermark</span>
                        </div>
                        <div class="flex items-center space-x-2 text-gray-300">
                            <i class="fas fa-check-circle text-green-400"></i>
                            <span>100% Free</span>
                        </div>
                        <div class="flex items-center space-x-2 text-gray-300">
                            <i class="fas fa-check-circle text-green-400"></i>
                            <span>No Registration</span>
                        </div>
                    </div>
                </div>
            </section>
        
        <div class="max-w-4xl mx-auto">
            <div class="bg-white/10 backdrop-blur-lg rounded-2xl shadow-2xl p-8 mb-8">
                <div class="mb-6">
                    <label for="tweet-url" class="block text-white text-lg font-semibold mb-2">
                        <i class="fas fa-link mr-2"></i>Paste X/Twitter Video URL
                    </label>
                    <div class="relative">
                        <input 
                            type="text" 
                            id="tweet-url" 
                            placeholder="https://twitter.com/username/status/123456789 or https://x.com/username/status/123456789"
                            class="w-full px-4 py-3 pr-12 rounded-lg bg-gray-800 text-white placeholder-gray-400 border border-gray-600 focus:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-400"
                        >
                        <button 
                            id="paste-btn" 
                            type="button"
                            class="absolute right-2 top-1/2 transform -translate-y-1/2 bg-blue-600 hover:bg-blue-700 text-white p-2 rounded-lg transition duration-200"
                            title="Paste from clipboard"
                        >
                            <i class="fas fa-paste"></i>
                        </button>
                    </div>
                </div>
                
                <button 
                    id="download-btn" 
                    class="w-full bg-gradient-to-r from-blue-500 to-blue-700 hover:from-blue-600 hover:to-blue-800 text-white font-bold py-4 px-6 rounded-lg transition duration-300 transform hover:scale-105 flex items-center justify-center"
                >
                    <i class="fas fa-download mr-2"></i>
                    <span id="btn-text">Download Video</span>
                </button>
                
                <div id="loading" class="hidden text-center mt-6">
                    <div class="inline-block animate-spin rounded-full h-12 w-12 border-t-2 border-b-2 border-blue-400"></div>
                    <p class="text-white mt-4">Fetching video...</p>
                </div>
                
                <div id="error-message" class="hidden mt-6 p-4 bg-red-500/20 border border-red-500 rounded-lg text-red-200"></div>
            </div>
            
            <div id="video-preview" class="hidden bg-white/10 backdrop-blur-lg rounded-2xl shadow-2xl p-8 mb-8">
                <h3 class="text-2xl font-bold text-white mb-4">
                    <i class="fas fa-video mr-2"></i>Video Preview
                </h3>
                <div id="thumbnail-container" class="mb-6"></div>
                <div id="quality-options" class="space-y-3"></div>
            </div>
            
            <?php
            if ($db->isConnected()) {
                $activeAds = $db->fetchAll("SELECT * FROM custom_ads WHERE is_enabled = true ORDER BY created_at DESC");
                if (!empty($activeAds)):
            ?>
            <section class="mb-8">
                <?php foreach ($activeAds as $ad): ?>
                <div class="bg-white/10 backdrop-blur-lg rounded-2xl shadow-2xl p-6 mb-6 border border-white/20">
                    <div class="custom-ad-container flex justify-center items-center">
                        <?php if ($ad['ad_type'] === 'image'): ?>
                            <img src="<?php echo htmlspecialchars($ad['content_url']); ?>" alt="Advertisement" class="max-w-full h-auto rounded-lg mx-auto">
                        
                        <?php elseif ($ad['ad_type'] === 'video'): ?>
                            <video controls class="max-w-full h-auto rounded-lg mx-auto" playsinline>
                                <source src="<?php echo htmlspecialchars($ad['content_url']); ?>" type="video/mp4">
                                Your browser does not support the video tag.
                            </video>
                        
                        <?php elseif ($ad['ad_type'] === 'gif'): ?>
                            <img src="<?php echo htmlspecialchars($ad['content_url']); ?>" alt="Advertisement" class="max-w-full h-auto rounded-lg mx-auto">
                        
                        <?php elseif ($ad['ad_type'] === 'youtube'): ?>
                            <?php if (strpos($ad['content_url'], '<iframe') !== false): ?>
                                <div class="aspect-w-16 aspect-h-9 mx-auto max-w-4xl">
                                    <?php echo $ad['content_url']; ?>
                                </div>
                            <?php else: ?>
                                <?php
                                $youtubeUrl = $ad['content_url'];
                                if (preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/ ]{11})/i', $youtubeUrl, $match)) {
                                    $videoId = $match[1];
                                    echo '<div class="aspect-w-16 aspect-h-9 mx-auto max-w-4xl"><iframe class="w-full h-full rounded-lg" src="https://www.youtube.com/embed/' . htmlspecialchars($videoId) . '" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe></div>';
                                }
                                ?>
                            <?php endif; ?>
                        
                        <?php elseif ($ad['ad_type'] === 'facebook'): ?>
                            <div class="aspect-w-16 aspect-h-9 mx-auto max-w-4xl">
                                <?php echo $ad['content_url']; ?>
                            </div>
                        
                        <?php elseif ($ad['ad_type'] === 'gdrive'): ?>
                            <?php if (strpos($ad['content_url'], '<iframe') !== false): ?>
                                <div class="aspect-w-16 aspect-h-9 mx-auto max-w-4xl">
                                    <?php echo $ad['content_url']; ?>
                                </div>
                            <?php else: ?>
                                <?php
                                $driveUrl = $ad['content_url'];
                                if (preg_match('/\/file\/d\/([a-zA-Z0-9_-]+)/', $driveUrl, $match)) {
                                    $fileId = $match[1];
                                    echo '<div class="aspect-w-16 aspect-h-9 mx-auto max-w-4xl"><iframe class="w-full h-full rounded-lg" src="https://drive.google.com/file/d/' . htmlspecialchars($fileId) . '/preview" frameborder="0" allowfullscreen></iframe></div>';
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
            
            <section id="how-it-works" class="bg-white/10 backdrop-blur-lg rounded-2xl shadow-2xl p-8 mb-8">
                <h2 class="text-3xl font-bold text-white mb-8 text-center">
                    <i class="fas fa-info-circle mr-2"></i>How It Works
                </h2>
                <div class="grid md:grid-cols-4 gap-6 text-gray-300">
                    <div class="text-center">
                        <div class="w-16 h-16 bg-gradient-to-br from-blue-500 to-blue-700 rounded-full flex items-center justify-center mx-auto mb-4">
                            <span class="text-white font-bold text-2xl">1</span>
                        </div>
                        <h3 class="text-white font-semibold mb-2">Copy URL</h3>
                        <p class="text-sm">Copy the X/Twitter video post URL you want to download</p>
                    </div>
                    <div class="text-center">
                        <div class="w-16 h-16 bg-gradient-to-br from-blue-500 to-blue-700 rounded-full flex items-center justify-center mx-auto mb-4">
                            <span class="text-white font-bold text-2xl">2</span>
                        </div>
                        <h3 class="text-white font-semibold mb-2">Paste URL</h3>
                        <p class="text-sm">Paste the URL in the input field above</p>
                    </div>
                    <div class="text-center">
                        <div class="w-16 h-16 bg-gradient-to-br from-blue-500 to-blue-700 rounded-full flex items-center justify-center mx-auto mb-4">
                            <span class="text-white font-bold text-2xl">3</span>
                        </div>
                        <h3 class="text-white font-semibold mb-2">Process</h3>
                        <p class="text-sm">Click download and wait for video processing</p>
                    </div>
                    <div class="text-center">
                        <div class="w-16 h-16 bg-gradient-to-br from-blue-500 to-blue-700 rounded-full flex items-center justify-center mx-auto mb-4">
                            <span class="text-white font-bold text-2xl">4</span>
                        </div>
                        <h3 class="text-white font-semibold mb-2">Download</h3>
                        <p class="text-sm">Choose quality and download your video</p>
                    </div>
                </div>
            </section>
            
            <section id="features" class="grid md:grid-cols-3 gap-6 mb-8">
                <div class="bg-white/5 backdrop-blur-lg rounded-xl p-6 border border-white/10 hover:border-blue-500/50 transition">
                    <div class="bg-blue-500/20 w-12 h-12 rounded-lg flex items-center justify-center mb-4">
                        <i class="fas fa-bolt text-blue-400 text-2xl"></i>
                    </div>
                    <h3 class="text-white font-semibold text-lg mb-2">Lightning Fast</h3>
                    <p class="text-gray-400 text-sm">Advanced extraction technology for instant video downloads</p>
                </div>
                
                <div class="bg-white/5 backdrop-blur-lg rounded-xl p-6 border border-white/10 hover:border-blue-500/50 transition">
                    <div class="bg-blue-500/20 w-12 h-12 rounded-lg flex items-center justify-center mb-4">
                        <i class="fas fa-shield-alt text-blue-400 text-2xl"></i>
                    </div>
                    <h3 class="text-white font-semibold text-lg mb-2">Secure & Private</h3>
                    <p class="text-gray-400 text-sm">Your downloads are private and secure with no data storage</p>
                </div>
                
                <div class="bg-white/5 backdrop-blur-lg rounded-xl p-6 border border-white/10 hover:border-blue-500/50 transition">
                    <div class="bg-blue-500/20 w-12 h-12 rounded-lg flex items-center justify-center mb-4">
                        <i class="fas fa-hd-video text-blue-400 text-2xl"></i>
                    </div>
                    <h3 class="text-white font-semibold text-lg mb-2">HD Quality</h3>
                    <p class="text-gray-400 text-sm">Download videos in the highest available quality up to 1080p</p>
                </div>
            </section>
            
            <section id="faq-short" class="bg-white/10 backdrop-blur-lg rounded-2xl shadow-2xl p-8">
                <h2 class="text-3xl font-bold text-white mb-6 text-center">
                    <i class="fas fa-question-circle mr-2"></i>Frequently Asked Questions
                </h2>
                <div class="max-w-3xl mx-auto space-y-4">
                    <div class="faq-item bg-white/5 rounded-lg overflow-hidden border border-white/10">
                        <button class="faq-question w-full text-left px-6 py-4 text-white font-semibold flex items-center justify-between hover:bg-white/10 transition">
                            <span>How do I download a video from X/Twitter?</span>
                            <i class="fas fa-chevron-down transition-transform"></i>
                        </button>
                        <div class="faq-answer hidden px-6 pb-4 text-gray-300">
                            <p>Simply copy the X or Twitter video URL, paste it into the input field above, click "Download Video", and choose your preferred quality option from the available downloads.</p>
                        </div>
                    </div>
                    
                    <div class="faq-item bg-white/5 rounded-lg overflow-hidden border border-white/10">
                        <button class="faq-question w-full text-left px-6 py-4 text-white font-semibold flex items-center justify-between hover:bg-white/10 transition">
                            <span>Is this X/Twitter video downloader free?</span>
                            <i class="fas fa-chevron-down transition-transform"></i>
                        </button>
                        <div class="faq-answer hidden px-6 pb-4 text-gray-300">
                            <p>Yes, our X/Twitter video downloader is completely free to use. There are no hidden fees, registration requirements, or download limits.</p>
                        </div>
                    </div>
                    
                    <div class="faq-item bg-white/5 rounded-lg overflow-hidden border border-white/10">
                        <button class="faq-question w-full text-left px-6 py-4 text-white font-semibold flex items-center justify-between hover:bg-white/10 transition">
                            <span>What video quality can I download?</span>
                            <i class="fas fa-chevron-down transition-transform"></i>
                        </button>
                        <div class="faq-answer hidden px-6 pb-4 text-gray-300">
                            <p>You can download videos in multiple quality options including 1080p HD, 720p HD, 480p, and 360p, depending on the original video's available qualities.</p>
                        </div>
                    </div>
                    
                    <div class="faq-item bg-white/5 rounded-lg overflow-hidden border border-white/10">
                        <button class="faq-question w-full text-left px-6 py-4 text-white font-semibold flex items-center justify-between hover:bg-white/10 transition">
                            <span>Can I download multiple videos from one tweet?</span>
                            <i class="fas fa-chevron-down transition-transform"></i>
                        </button>
                        <div class="faq-answer hidden px-6 pb-4 text-gray-300">
                            <p>Yes! If a tweet contains multiple videos, our downloader will display all of them with individual download options for each video.</p>
                        </div>
                    </div>
                    
                    <div class="faq-item bg-white/5 rounded-lg overflow-hidden border border-white/10">
                        <button class="faq-question w-full text-left px-6 py-4 text-white font-semibold flex items-center justify-between hover:bg-white/10 transition">
                            <span>Do I need to install any software?</span>
                            <i class="fas fa-chevron-down transition-transform"></i>
                        </button>
                        <div class="faq-answer hidden px-6 pb-4 text-gray-300">
                            <p>No installation required! Our X/Twitter video downloader works directly in your web browser. Just paste the URL and download instantly.</p>
                        </div>
                    </div>
                    
                    <div class="text-center mt-6">
                        <a href="/faq.php" class="inline-flex items-center text-blue-400 hover:text-blue-300 font-semibold transition">
                            View More Questions <i class="fas fa-arrow-right ml-2"></i>
                        </a>
                    </div>
                </div>
            </section>
        </div>
    </main>
    
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "FAQPage",
        "mainEntity": [
            {
                "@type": "Question",
                "name": "How do I download a video from X/Twitter?",
                "acceptedAnswer": {
                    "@type": "Answer",
                    "text": "Simply copy the X or Twitter video URL, paste it into the input field above, click 'Download Video', and choose your preferred quality option from the available downloads."
                }
            },
            {
                "@type": "Question",
                "name": "Is this X/Twitter video downloader free?",
                "acceptedAnswer": {
                    "@type": "Answer",
                    "text": "Yes, our X/Twitter video downloader is completely free to use. There are no hidden fees, registration requirements, or download limits."
                }
            },
            {
                "@type": "Question",
                "name": "What video quality can I download?",
                "acceptedAnswer": {
                    "@type": "Answer",
                    "text": "You can download videos in multiple quality options including 1080p HD, 720p HD, 480p, and 360p, depending on the original video's available qualities."
                }
            },
            {
                "@type": "Question",
                "name": "Can I download multiple videos from one tweet?",
                "acceptedAnswer": {
                    "@type": "Answer",
                    "text": "Yes! If a tweet contains multiple videos, our downloader will display all of them with individual download options for each video."
                }
            },
            {
                "@type": "Question",
                "name": "Do I need to install any software?",
                "acceptedAnswer": {
                    "@type": "Answer",
                    "text": "No installation required! Our X/Twitter video downloader works directly in your web browser. Just paste the URL and download instantly."
                }
            }
        ]
    }
    </script>
    
    <footer class="bg-black/40 backdrop-blur-md border-t border-white/10 mt-16">
        <div class="container mx-auto px-4 py-12">
            <div class="grid md:grid-cols-4 gap-8 mb-8">
                <div>
                    <div class="flex items-center space-x-3 mb-4">
                        <?php if (!empty($siteLogo)): ?>
                        <img src="<?php echo htmlspecialchars($siteLogo); ?>" alt="<?php echo htmlspecialchars($siteName); ?>" class="h-8">
                        <?php else: ?>
                        <div class="bg-gradient-to-br from-blue-500 to-blue-700 p-2 rounded-lg">
                            <i class="fab fa-x-twitter text-2xl text-white"></i>
                        </div>
                        <?php endif; ?>
                        <div>
                            <h3 class="text-xl font-bold text-white"><?php echo htmlspecialchars($siteName); ?></h3>
                            <p class="text-xs text-gray-400">Video Downloader</p>
                        </div>
                    </div>
                    <p class="text-gray-400 text-sm">
                        <?php echo htmlspecialchars($siteDescription); ?>
                    </p>
                </div>
                
                <div>
                    <h4 class="text-white font-semibold mb-4">Quick Links</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="#home" class="text-gray-400 hover:text-white transition">Home</a></li>
                        <li><a href="#features" class="text-gray-400 hover:text-white transition">Features</a></li>
                        <li><a href="#how-it-works" class="text-gray-400 hover:text-white transition">How It Works</a></li>
                        <li><a href="/sitemap.php" class="text-gray-400 hover:text-white transition">Sitemap</a></li>
                    </ul>
                </div>
                
                <div>
                    <h4 class="text-white font-semibold mb-4">Support</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="/faq.php" class="text-gray-400 hover:text-white transition">FAQ</a></li>
                        <li><a href="/contact.php" class="text-gray-400 hover:text-white transition">Contact Us</a></li>
                        <li><a href="/privacy.php" class="text-gray-400 hover:text-white transition">Privacy Policy</a></li>
                        <li><a href="/terms.php" class="text-gray-400 hover:text-white transition">Terms of Service</a></li>
                    </ul>
                </div>
                
                <div>
                    <h4 class="text-white font-semibold mb-4">Connect With Us</h4>
                    <div class="flex space-x-3 mb-4">
                        <a href="#" class="bg-white/10 hover:bg-blue-500 w-10 h-10 rounded-lg flex items-center justify-center transition">
                            <i class="fab fa-twitter text-white"></i>
                        </a>
                        <a href="#" class="bg-white/10 hover:bg-blue-500 w-10 h-10 rounded-lg flex items-center justify-center transition">
                            <i class="fab fa-facebook text-white"></i>
                        </a>
                        <a href="#" class="bg-white/10 hover:bg-blue-500 w-10 h-10 rounded-lg flex items-center justify-center transition">
                            <i class="fab fa-instagram text-white"></i>
                        </a>
                        <a href="#" class="bg-white/10 hover:bg-blue-500 w-10 h-10 rounded-lg flex items-center justify-center transition">
                            <i class="fab fa-youtube text-white"></i>
                        </a>
                    </div>
                    <p class="text-gray-400 text-xs">
                        Stay updated with the latest features
                    </p>
                </div>
            </div>
            
            <div class="border-t border-white/10 pt-8">
                <div class="flex flex-col md:flex-row justify-between items-center text-sm">
                    <p class="text-gray-400 mb-4 md:mb-0">
                        &copy; <?php echo date('Y'); ?> <?php echo htmlspecialchars($siteName); ?>. All rights reserved.
                    </p>
                    <p class="text-gray-500 text-xs text-center">
                        This tool is for personal use only. Please respect copyright laws and Twitter's terms of service.
                    </p>
                </div>
            </div>
        </div>
    </footer>
    
    <?php if (($system['popup_enabled'] ?? '0') === '1'): ?>
    <div id="customPopup" class="fixed inset-0 bg-black/50 backdrop-blur-sm flex items-center justify-center z-50 hidden">
        <div class="bg-gradient-to-br from-gray-900 to-blue-900 rounded-2xl shadow-2xl p-8 max-w-lg w-full mx-4 border border-white/20 transform transition-all">
            <button id="closePopup" class="absolute top-4 right-4 text-white hover:text-gray-300 transition">
                <i class="fas fa-times text-2xl"></i>
            </button>
            
            <?php if (in_array($system['popup_type'] ?? 'message', ['image', 'both']) && !empty($system['popup_image_url'])): ?>
            <div class="mb-6">
                <img src="<?php echo htmlspecialchars($system['popup_image_url']); ?>" alt="Popup Image" class="w-full rounded-lg">
            </div>
            <?php endif; ?>
            
            <?php if (in_array($system['popup_type'] ?? 'message', ['message', 'both'])): ?>
            <h3 class="text-3xl font-bold text-white mb-4"><?php echo htmlspecialchars($system['popup_title'] ?? ''); ?></h3>
            <p class="text-gray-300 mb-6"><?php echo nl2br(htmlspecialchars($system['popup_message'] ?? '')); ?></p>
            <?php endif; ?>
            
            <button id="popupBtn" class="w-full bg-gradient-to-r from-blue-500 to-blue-700 hover:from-blue-600 hover:to-blue-800 text-white font-bold py-3 px-6 rounded-lg transition duration-300">
                <?php echo htmlspecialchars($system['popup_button_text'] ?? 'Close'); ?>
            </button>
        </div>
    </div>
    
    <script>
        const popup = document.getElementById('customPopup');
        const closeBtn = document.getElementById('closePopup');
        const popupBtn = document.getElementById('popupBtn');
        const popupUrl = '<?php echo htmlspecialchars($system['popup_button_url'] ?? ''); ?>';
        
        if (!sessionStorage.getItem('popupShown')) {
            setTimeout(() => {
                popup.classList.remove('hidden');
            }, 1000);
        }
        
        function closePopup() {
            popup.classList.add('hidden');
            sessionStorage.setItem('popupShown', 'true');
        }
        
        closeBtn.addEventListener('click', closePopup);
        
        popupBtn.addEventListener('click', function() {
            if (popupUrl) {
                window.open(popupUrl, '_blank');
            }
            closePopup();
        });
        
        popup.addEventListener('click', function(e) {
            if (e.target === popup) {
                closePopup();
            }
        });
    </script>
    <?php endif; ?>
    
    <script src="/assets/js/main.js"></script>
</body>
</html>
