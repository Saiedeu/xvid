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
    <title>Terms of Service - <?php echo htmlspecialchars($siteName); ?></title>
    <meta name="description" content="Terms of Service for our X/Twitter video downloader. Read our terms and conditions before using the service.">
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
                <h1 class="text-4xl md:text-5xl font-bold text-white mb-4">Terms of Service</h1>
                <p class="text-gray-300">Last updated: <?php echo date('F d, Y'); ?></p>
            </div>

            <div class="bg-white/10 backdrop-blur-lg rounded-2xl shadow-2xl p-8 border border-white/20 space-y-6">
                <section>
                    <h2 class="text-2xl font-bold text-white mb-4 flex items-center">
                        <i class="fas fa-file-contract text-blue-400 mr-3"></i>
                        Agreement to Terms
                    </h2>
                    <p class="text-gray-300">
                        By accessing and using <?php echo htmlspecialchars($siteName); ?>, you accept and agree to be bound by the terms and conditions of this agreement. If you do not agree to these terms, please do not use our service.
                    </p>
                </section>

                <section>
                    <h2 class="text-2xl font-bold text-white mb-4 flex items-center">
                        <i class="fas fa-download text-blue-400 mr-3"></i>
                        Use of Service
                    </h2>
                    <p class="text-gray-300 mb-3">Our service allows you to download publicly available videos from X/Twitter. You agree to:</p>
                    <ul class="list-disc list-inside text-gray-300 space-y-2 ml-4">
                        <li>Use the service for personal, non-commercial purposes only</li>
                        <li>Download only videos that are publicly accessible</li>
                        <li>Respect copyright laws and intellectual property rights</li>
                        <li>Not use the service for any illegal or unauthorized purpose</li>
                        <li>Not attempt to harm, disrupt, or overload our service</li>
                    </ul>
                </section>

                <section>
                    <h2 class="text-2xl font-bold text-white mb-4 flex items-center">
                        <i class="fas fa-copyright text-blue-400 mr-3"></i>
                        Intellectual Property
                    </h2>
                    <p class="text-gray-300 mb-3">
                        The videos downloaded through our service remain the property of their respective owners. You acknowledge that:
                    </p>
                    <ul class="list-disc list-inside text-gray-300 space-y-2 ml-4">
                        <li>We do not claim ownership of any downloaded content</li>
                        <li>You are responsible for ensuring you have the right to download and use the content</li>
                        <li>Copyright infringement is strictly prohibited</li>
                        <li>You must respect X/Twitter's terms of service</li>
                    </ul>
                </section>

                <section>
                    <h2 class="text-2xl font-bold text-white mb-4 flex items-center">
                        <i class="fas fa-exclamation-triangle text-blue-400 mr-3"></i>
                        Prohibited Activities
                    </h2>
                    <p class="text-gray-300 mb-3">You may not:</p>
                    <ul class="list-disc list-inside text-gray-300 space-y-2 ml-4">
                        <li>Use the service to download private or protected content</li>
                        <li>Distribute, sell, or commercially exploit downloaded videos without permission</li>
                        <li>Use automated systems or bots to access the service</li>
                        <li>Reverse engineer or attempt to extract the source code of our service</li>
                        <li>Violate any laws or regulations in your jurisdiction</li>
                        <li>Impersonate others or provide false information</li>
                    </ul>
                </section>

                <section>
                    <h2 class="text-2xl font-bold text-white mb-4 flex items-center">
                        <i class="fas fa-shield-alt text-blue-400 mr-3"></i>
                        Disclaimer of Warranties
                    </h2>
                    <p class="text-gray-300">
                        Our service is provided "as is" and "as available" without any warranties of any kind, either express or implied. We do not guarantee that the service will be uninterrupted, error-free, or completely secure. We are not responsible for any damage or loss resulting from the use of our service.
                    </p>
                </section>

                <section>
                    <h2 class="text-2xl font-bold text-white mb-4 flex items-center">
                        <i class="fas fa-hand-paper text-blue-400 mr-3"></i>
                        Limitation of Liability
                    </h2>
                    <p class="text-gray-300">
                        To the maximum extent permitted by law, <?php echo htmlspecialchars($siteName); ?> and its operators shall not be liable for any indirect, incidental, special, consequential, or punitive damages, or any loss of profits or revenues, whether incurred directly or indirectly, or any loss of data, use, goodwill, or other intangible losses resulting from your use of the service.
                    </p>
                </section>

                <section>
                    <h2 class="text-2xl font-bold text-white mb-4 flex items-center">
                        <i class="fas fa-user-times text-blue-400 mr-3"></i>
                        Termination
                    </h2>
                    <p class="text-gray-300">
                        We reserve the right to terminate or suspend access to our service immediately, without prior notice or liability, for any reason, including but not limited to breach of these Terms. Upon termination, your right to use the service will immediately cease.
                    </p>
                </section>

                <section>
                    <h2 class="text-2xl font-bold text-white mb-4 flex items-center">
                        <i class="fas fa-balance-scale text-blue-400 mr-3"></i>
                        Governing Law
                    </h2>
                    <p class="text-gray-300">
                        These Terms shall be governed by and construed in accordance with applicable international laws, without regard to its conflict of law provisions. Any disputes arising from these terms or your use of the service will be subject to the exclusive jurisdiction of the courts.
                    </p>
                </section>

                <section>
                    <h2 class="text-2xl font-bold text-white mb-4 flex items-center">
                        <i class="fas fa-edit text-blue-400 mr-3"></i>
                        Changes to Terms
                    </h2>
                    <p class="text-gray-300">
                        We reserve the right to modify or replace these Terms at any time. We will provide notice of any significant changes by posting the new Terms on this page. Your continued use of the service after any changes constitutes acceptance of the new Terms.
                    </p>
                </section>

                <section>
                    <h2 class="text-2xl font-bold text-white mb-4 flex items-center">
                        <i class="fas fa-envelope text-blue-400 mr-3"></i>
                        Contact Information
                    </h2>
                    <p class="text-gray-300">
                        If you have any questions about these Terms of Service, please contact us:
                    </p>
                    <div class="mt-4 p-4 bg-white/5 rounded-lg">
                        <p class="text-white"><i class="fas fa-envelope mr-2"></i>info.saidur_bd@aol.com</p>
                        <p class="text-white mt-2"><i class="fas fa-link mr-2"></i><a href="/contact.php" class="text-blue-400 hover:text-blue-300">Contact Form</a></p>
                    </div>
                </section>

                <section class="border-t border-white/20 pt-6">
                    <p class="text-gray-400 text-sm">
                        By using <?php echo htmlspecialchars($siteName); ?>, you acknowledge that you have read, understood, and agree to be bound by these Terms of Service.
                    </p>
                </section>
            </div>
        </div>
    </main>
    
    <footer class="bg-black/40 backdrop-blur-md border-t border-white/10 mt-8">
        <div class="container mx-auto px-4 py-8">
            <div class="text-center">
                <div class="flex justify-center space-x-6 mb-4">
                    <a href="/faq.php" class="text-gray-400 hover:text-white transition">FAQ</a>
                    <a href="/privacy.php" class="text-gray-400 hover:text-white transition">Privacy</a>
                    <a href="/terms.php" class="text-white font-semibold">Terms</a>
                    <a href="/contact.php" class="text-gray-400 hover:text-white transition">Contact</a>
                </div>
                <p class="text-gray-400">&copy; <?php echo date('Y'); ?> <?php echo htmlspecialchars($siteName); ?>. All rights reserved.</p>
            </div>
        </div>
    </footer>
</body>
</html>
