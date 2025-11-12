<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/db.php';

$db = getDB();
$site = [];

if ($db->isConnected()) {
    $siteSettings = $db->fetchAll("SELECT setting_key, setting_value FROM site_settings");
    foreach ($siteSettings as $setting) {
        $site[$setting['setting_key']] = $setting['setting_value'];
    }
}

$siteName = $site['site_name'] ?? 'X Video Downloader';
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
    <title>FAQ - Frequently Asked Questions - <?php echo htmlspecialchars($siteName); ?></title>
    <meta name="description" content="Find answers to frequently asked questions about our X/Twitter video downloader service.">
    <link rel="icon" type="image/x-icon" href="<?php echo htmlspecialchars($siteFavicon); ?>">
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
        
        body {
            background: linear-gradient(135deg, var(--body-color) 0%, var(--secondary-color) 100%) !important;
            color: var(--font-color) !important;
        }
        
        header {
            background: rgba(<?php 
                list($r, $g, $b) = sscanf($headerColor, "#%02x%02x%02x");
                echo "$r, $g, $b, 0.3";
            ?>) !important;
        }
        
        footer {
            background: rgba(<?php 
                list($r, $g, $b) = sscanf($footerColor, "#%02x%02x%02x");
                echo "$r, $g, $b, 0.4";
            ?>) !important;
        }
        
        .faq-item {
            cursor: pointer;
        }
        
        .faq-answer {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease;
        }
        
        .faq-answer.active {
            max-height: 500px;
        }
    </style>
</head>
<body class="min-h-screen flex flex-col">
    <header class="bg-black/30 backdrop-blur-md border-b border-white/10 sticky top-0 z-50">
        <div class="container mx-auto px-4">
            <div class="flex items-center justify-between py-4">
                <a href="/" class="flex items-center space-x-3 hover:opacity-80 transition">
                    <?php if (!empty($siteLogo)): ?>
                    <img src="<?php echo htmlspecialchars($siteLogo); ?>" alt="<?php echo htmlspecialchars($siteName); ?>" class="h-12">
                    <?php else: ?>
                    <div class="bg-gradient-to-br from-blue-500 to-blue-700 p-3 rounded-xl">
                        <i class="fab fa-x-twitter text-3xl text-white"></i>
                    </div>
                    <?php endif; ?>
                    <div>
                        <h1 class="text-2xl font-bold text-white"><?php echo htmlspecialchars($siteName); ?></h1>
                    </div>
                </a>
                
                <nav class="flex items-center space-x-6">
                    <a href="/" class="text-gray-300 hover:text-white transition font-bold">Home</a>
                    <a href="/contact.php" class="text-gray-300 hover:text-white transition font-bold">Contact</a>
                </nav>
            </div>
        </div>
    </header>

    <main class="flex-grow py-12">
        <div class="container mx-auto px-4 max-w-4xl">
            <div class="text-center mb-12">
                <h1 class="text-4xl md:text-5xl font-bold text-white mb-4">Frequently Asked Questions</h1>
                <p class="text-xl text-gray-300">Find answers to common questions about our service</p>
            </div>

            <div class="space-y-4">
                <div class="bg-white/10 backdrop-blur-lg rounded-xl shadow-2xl border border-white/20 overflow-hidden">
                    <div class="faq-item p-6 hover:bg-white/5 transition" onclick="toggleFaq(this)">
                        <div class="flex items-center justify-between">
                            <h3 class="text-lg font-semibold text-white flex items-center">
                                <i class="fas fa-question-circle text-blue-400 mr-3"></i>
                                How do I download videos from X/Twitter?
                            </h3>
                            <i class="fas fa-chevron-down text-gray-400 transform transition-transform"></i>
                        </div>
                        <div class="faq-answer mt-4">
                            <p class="text-gray-300 pl-9">Simply paste the X/Twitter video URL into the input field on our homepage, click the download button, and choose your preferred video quality. The download will start automatically.</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white/10 backdrop-blur-lg rounded-xl shadow-2xl border border-white/20 overflow-hidden">
                    <div class="faq-item p-6 hover:bg-white/5 transition" onclick="toggleFaq(this)">
                        <div class="flex items-center justify-between">
                            <h3 class="text-lg font-semibold text-white flex items-center">
                                <i class="fas fa-question-circle text-blue-400 mr-3"></i>
                                Is this service free?
                            </h3>
                            <i class="fas fa-chevron-down text-gray-400 transform transition-transform"></i>
                        </div>
                        <div class="faq-answer mt-4">
                            <p class="text-gray-300 pl-9">Yes! Our X/Twitter video downloader is 100% free to use. No registration, no hidden fees, and no limitations on the number of downloads.</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white/10 backdrop-blur-lg rounded-xl shadow-2xl border border-white/20 overflow-hidden">
                    <div class="faq-item p-6 hover:bg-white/5 transition" onclick="toggleFaq(this)">
                        <div class="flex items-center justify-between">
                            <h3 class="text-lg font-semibold text-white flex items-center">
                                <i class="fas fa-question-circle text-blue-400 mr-3"></i>
                                What video quality options are available?
                            </h3>
                            <i class="fas fa-chevron-down text-gray-400 transform transition-transform"></i>
                        </div>
                        <div class="faq-answer mt-4">
                            <p class="text-gray-300 pl-9">We provide multiple quality options including 1080p HD, 720p HD, 480p, and 360p, depending on the original video quality uploaded to X/Twitter.</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white/10 backdrop-blur-lg rounded-xl shadow-2xl border border-white/20 overflow-hidden">
                    <div class="faq-item p-6 hover:bg-white/5 transition" onclick="toggleFaq(this)">
                        <div class="flex items-center justify-between">
                            <h3 class="text-lg font-semibold text-white flex items-center">
                                <i class="fas fa-question-circle text-blue-400 mr-3"></i>
                                Do I need to create an account?
                            </h3>
                            <i class="fas fa-chevron-down text-gray-400 transform transition-transform"></i>
                        </div>
                        <div class="faq-answer mt-4">
                            <p class="text-gray-300 pl-9">No registration or account creation is required. Our service is completely anonymous and doesn't require any personal information.</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white/10 backdrop-blur-lg rounded-xl shadow-2xl border border-white/20 overflow-hidden">
                    <div class="faq-item p-6 hover:bg-white/5 transition" onclick="toggleFaq(this)">
                        <div class="flex items-center justify-between">
                            <h3 class="text-lg font-semibold text-white flex items-center">
                                <i class="fas fa-question-circle text-blue-400 mr-3"></i>
                                Can I download private or protected videos?
                            </h3>
                            <i class="fas fa-chevron-down text-gray-400 transform transition-transform"></i>
                        </div>
                        <div class="faq-answer mt-4">
                            <p class="text-gray-300 pl-9">No, we cannot download videos from private or protected accounts. Only publicly available videos can be downloaded using our service.</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white/10 backdrop-blur-lg rounded-xl shadow-2xl border border-white/20 overflow-hidden">
                    <div class="faq-item p-6 hover:bg-white/5 transition" onclick="toggleFaq(this)">
                        <div class="flex items-center justify-between">
                            <h3 class="text-lg font-semibold text-white flex items-center">
                                <i class="fas fa-question-circle text-blue-400 mr-3"></i>
                                Is it safe to use this downloader?
                            </h3>
                            <i class="fas fa-chevron-down text-gray-400 transform transition-transform"></i>
                        </div>
                        <div class="faq-answer mt-4">
                            <p class="text-gray-300 pl-9">Yes, our service is completely safe. We don't store your data, videos, or any personal information. All downloads are processed securely.</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white/10 backdrop-blur-lg rounded-xl shadow-2xl border border-white/20 overflow-hidden">
                    <div class="faq-item p-6 hover:bg-white/5 transition" onclick="toggleFaq(this)">
                        <div class="flex items-center justify-between">
                            <h3 class="text-lg font-semibold text-white flex items-center">
                                <i class="fas fa-question-circle text-blue-400 mr-3"></i>
                                Can I download videos on mobile devices?
                            </h3>
                            <i class="fas fa-chevron-down text-gray-400 transform transition-transform"></i>
                        </div>
                        <div class="faq-answer mt-4">
                            <p class="text-gray-300 pl-9">Yes! Our service works on all devices including smartphones, tablets, and desktop computers. Simply access our website from any browser.</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white/10 backdrop-blur-lg rounded-xl shadow-2xl border border-white/20 overflow-hidden">
                    <div class="faq-item p-6 hover:bg-white/5 transition" onclick="toggleFaq(this)">
                        <div class="flex items-center justify-between">
                            <h3 class="text-lg font-semibold text-white flex items-center">
                                <i class="fas fa-question-circle text-blue-400 mr-3"></i>
                                What should I do if the download fails?
                            </h3>
                            <i class="fas fa-chevron-down text-gray-400 transform transition-transform"></i>
                        </div>
                        <div class="faq-answer mt-4">
                            <p class="text-gray-300 pl-9">If a download fails, try the following: 1) Verify the URL is correct and publicly accessible, 2) Check your internet connection, 3) Try a different quality option, 4) Clear your browser cache. If the issue persists, contact our support team.</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white/10 backdrop-blur-lg rounded-xl shadow-2xl border border-white/20 overflow-hidden">
                    <div class="faq-item p-6 hover:bg-white/5 transition" onclick="toggleFaq(this)">
                        <div class="flex items-center justify-between">
                            <h3 class="text-lg font-semibold text-white flex items-center">
                                <i class="fas fa-question-circle text-blue-400 mr-3"></i>
                                Do downloaded videos have watermarks?
                            </h3>
                            <i class="fas fa-chevron-down text-gray-400 transform transition-transform"></i>
                        </div>
                        <div class="faq-answer mt-4">
                            <p class="text-gray-300 pl-9">No, all downloaded videos are watermark-free and in their original quality as posted on X/Twitter.</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white/10 backdrop-blur-lg rounded-xl shadow-2xl border border-white/20 overflow-hidden">
                    <div class="faq-item p-6 hover:bg-white/5 transition" onclick="toggleFaq(this)">
                        <div class="flex items-center justify-between">
                            <h3 class="text-lg font-semibold text-white flex items-center">
                                <i class="fas fa-question-circle text-blue-400 mr-3"></i>
                                How can I contact support?
                            </h3>
                            <i class="fas fa-chevron-down text-gray-400 transform transition-transform"></i>
                        </div>
                        <div class="faq-answer mt-4">
                            <p class="text-gray-300 pl-9">You can reach our support team through the <a href="/contact.php" class="text-blue-400 hover:text-blue-300">Contact Us</a> page. We typically respond within 24-48 hours.</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-12 text-center">
                <p class="text-gray-300 mb-4">Still have questions?</p>
                <a href="/contact.php" class="inline-block bg-gradient-to-r from-blue-500 to-blue-700 hover:from-blue-600 hover:to-blue-800 text-white font-bold py-3 px-8 rounded-lg transition duration-300">
                    <i class="fas fa-envelope mr-2"></i>Contact Us
                </a>
            </div>
        </div>
    </main>
    
    <footer class="bg-black/40 backdrop-blur-md border-t border-white/10 mt-8">
        <div class="container mx-auto px-4 py-8">
            <div class="text-center">
                <div class="flex justify-center space-x-6 mb-4">
                    <a href="/faq.php" class="text-white font-semibold">FAQ</a>
                    <a href="/privacy.php" class="text-gray-400 hover:text-white transition">Privacy</a>
                    <a href="/terms.php" class="text-gray-400 hover:text-white transition">Terms</a>
                    <a href="/contact.php" class="text-gray-400 hover:text-white transition">Contact</a>
                </div>
                <p class="text-gray-400">&copy; <?php echo date('Y'); ?> <?php echo htmlspecialchars($siteName); ?>. All rights reserved.</p>
            </div>
        </div>
    </footer>
    
    <script>
        function toggleFaq(element) {
            const answer = element.querySelector('.faq-answer');
            const icon = element.querySelector('.fa-chevron-down');
            
            document.querySelectorAll('.faq-answer').forEach(ans => {
                if (ans !== answer) {
                    ans.classList.remove('active');
                }
            });
            
            document.querySelectorAll('.fa-chevron-down').forEach(ic => {
                if (ic !== icon) {
                    ic.classList.remove('rotate-180');
                }
            });
            
            answer.classList.toggle('active');
            icon.classList.toggle('rotate-180');
        }
    </script>
</body>
</html>
