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
    <title>Privacy Policy - <?php echo htmlspecialchars($siteName); ?></title>
    <meta name="description" content="Privacy policy for our X/Twitter video downloader service. Learn how we protect your data and privacy.">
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
                <h1 class="text-4xl md:text-5xl font-bold text-white mb-4">Privacy Policy</h1>
                <p class="text-gray-300">Last updated: <?php echo date('F d, Y'); ?></p>
            </div>

            <div class="bg-white/10 backdrop-blur-lg rounded-2xl shadow-2xl p-8 border border-white/20 space-y-6">
                <section>
                    <h2 class="text-2xl font-bold text-white mb-4 flex items-center">
                        <i class="fas fa-shield-alt text-blue-400 mr-3"></i>
                        Introduction
                    </h2>
                    <p class="text-gray-300">
                        <?php echo htmlspecialchars($siteName); ?> ("we," "our," or "us") is committed to protecting your privacy. This Privacy Policy explains how we collect, use, and safeguard your information when you use our video downloading service.
                    </p>
                </section>

                <section>
                    <h2 class="text-2xl font-bold text-white mb-4 flex items-center">
                        <i class="fas fa-database text-blue-400 mr-3"></i>
                        Information We Collect
                    </h2>
                    <p class="text-gray-300 mb-3">We collect minimal information to provide our service:</p>
                    <ul class="list-disc list-inside text-gray-300 space-y-2 ml-4">
                        <li><strong>Usage Data:</strong> We may collect anonymous usage statistics such as the number of downloads, browser type, and general location (country level).</li>
                        <li><strong>Video URLs:</strong> We temporarily process the X/Twitter video URLs you provide to extract and deliver the video content.</li>
                        <li><strong>Technical Data:</strong> IP addresses, device information, and browser information for security and analytics purposes.</li>
                    </ul>
                </section>

                <section>
                    <h2 class="text-2xl font-bold text-white mb-4 flex items-center">
                        <i class="fas fa-lock text-blue-400 mr-3"></i>
                        How We Use Your Information
                    </h2>
                    <ul class="list-disc list-inside text-gray-300 space-y-2 ml-4">
                        <li>To provide and maintain our video downloading service</li>
                        <li>To improve and optimize our service functionality</li>
                        <li>To monitor service usage and prevent abuse</li>
                        <li>To analyze trends and gather anonymous statistics</li>
                        <li>To respond to your inquiries and support requests</li>
                    </ul>
                </section>

                <section>
                    <h2 class="text-2xl font-bold text-white mb-4 flex items-center">
                        <i class="fas fa-user-shield text-blue-400 mr-3"></i>
                        Data Storage and Security
                    </h2>
                    <p class="text-gray-300 mb-3">
                        We do not store the videos you download. Video URLs are processed temporarily and are not retained after the download is complete. We implement appropriate security measures to protect your data:
                    </p>
                    <ul class="list-disc list-inside text-gray-300 space-y-2 ml-4">
                        <li>SSL/HTTPS encryption for all data transmission</li>
                        <li>Regular security audits and updates</li>
                        <li>Limited data retention policies</li>
                        <li>Secure server infrastructure</li>
                    </ul>
                </section>

                <section>
                    <h2 class="text-2xl font-bold text-white mb-4 flex items-center">
                        <i class="fas fa-cookie-bite text-blue-400 mr-3"></i>
                        Cookies and Tracking
                    </h2>
                    <p class="text-gray-300">
                        We may use cookies and similar tracking technologies to improve user experience and gather analytics. You can control cookie preferences through your browser settings. Disabling cookies may affect some features of our service.
                    </p>
                </section>

                <section>
                    <h2 class="text-2xl font-bold text-white mb-4 flex items-center">
                        <i class="fas fa-share-alt text-blue-400 mr-3"></i>
                        Third-Party Services
                    </h2>
                    <p class="text-gray-300 mb-3">
                        We may use third-party services for analytics and functionality:
                    </p>
                    <ul class="list-disc list-inside text-gray-300 space-y-2 ml-4">
                        <li>Google Analytics (for usage statistics)</li>
                        <li>Content Delivery Networks (CDN) for faster service</li>
                        <li>Cloud hosting providers for infrastructure</li>
                    </ul>
                    <p class="text-gray-300 mt-3">
                        These third parties may have their own privacy policies governing their use of your information.
                    </p>
                </section>

                <section>
                    <h2 class="text-2xl font-bold text-white mb-4 flex items-center">
                        <i class="fas fa-gavel text-blue-400 mr-3"></i>
                        Your Rights
                    </h2>
                    <p class="text-gray-300 mb-3">You have the right to:</p>
                    <ul class="list-disc list-inside text-gray-300 space-y-2 ml-4">
                        <li>Access the personal information we hold about you</li>
                        <li>Request correction of inaccurate information</li>
                        <li>Request deletion of your personal information</li>
                        <li>Opt-out of analytics tracking</li>
                        <li>Object to processing of your personal information</li>
                    </ul>
                </section>

                <section>
                    <h2 class="text-2xl font-bold text-white mb-4 flex items-center">
                        <i class="fas fa-child text-blue-400 mr-3"></i>
                        Children's Privacy
                    </h2>
                    <p class="text-gray-300">
                        Our service is not intended for children under 13 years of age. We do not knowingly collect personal information from children. If you believe we have collected information from a child, please contact us immediately.
                    </p>
                </section>

                <section>
                    <h2 class="text-2xl font-bold text-white mb-4 flex items-center">
                        <i class="fas fa-sync-alt text-blue-400 mr-3"></i>
                        Changes to This Policy
                    </h2>
                    <p class="text-gray-300">
                        We may update this Privacy Policy from time to time. We will notify you of any changes by posting the new policy on this page with an updated "Last updated" date. We encourage you to review this policy periodically.
                    </p>
                </section>

                <section>
                    <h2 class="text-2xl font-bold text-white mb-4 flex items-center">
                        <i class="fas fa-envelope text-blue-400 mr-3"></i>
                        Contact Us
                    </h2>
                    <p class="text-gray-300">
                        If you have any questions about this Privacy Policy, please contact us at:
                    </p>
                    <div class="mt-4 p-4 bg-white/5 rounded-lg">
                        <p class="text-white"><i class="fas fa-envelope mr-2"></i>info.saidur_bd@aol.com</p>
                        <p class="text-white mt-2"><i class="fas fa-link mr-2"></i><a href="/contact.php" class="text-blue-400 hover:text-blue-300">Contact Form</a></p>
                    </div>
                </section>
            </div>
        </div>
    </main>
    
    <footer class="bg-black/40 backdrop-blur-md border-t border-white/10 mt-8">
        <div class="container mx-auto px-4 py-8">
            <div class="text-center">
                <div class="flex justify-center space-x-6 mb-4">
                    <a href="/faq.php" class="text-gray-400 hover:text-white transition">FAQ</a>
                    <a href="/privacy.php" class="text-white font-semibold">Privacy</a>
                    <a href="/terms.php" class="text-gray-400 hover:text-white transition">Terms</a>
                    <a href="/contact.php" class="text-gray-400 hover:text-white transition">Contact</a>
                </div>
                <p class="text-gray-400">&copy; <?php echo date('Y'); ?> <?php echo htmlspecialchars($siteName); ?>. All rights reserved.</p>
            </div>
        </div>
    </footer>
</body>
</html>
