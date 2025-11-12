<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/db.php';

$db = getDB();
$seo = [];
$site = [];

if ($db->isConnected()) {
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
$siteFavicon = $site['site_favicon'] ?? '/assets/images/favicon.ico';
$siteLogo = $site['site_logo'] ?? '';
$headerColor = $site['header_color'] ?? '#000000';
$footerColor = $site['footer_color'] ?? '#000000';
$bodyColor = $site['body_color'] ?? '#1a1a2e';
$primaryColor = $site['primary_color'] ?? '#3b82f6';
$secondaryColor = $site['secondary_color'] ?? '#1e40af';
$fontColor = $site['font_color'] ?? '#ffffff';

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');
    
    $name = preg_replace('/[\r\n]/', '', $name);
    $email = preg_replace('/[\r\n]/', '', $email);
    $subject = preg_replace('/[\r\n]/', '', $subject);
    
    if (empty($name) || empty($email) || empty($subject) || empty($message)) {
        $error = 'All fields are required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } else {
        $to = 'info.saidur_bd@aol.com';
        $emailSubject = "Contact Form: " . $subject;
        $emailBody = "Name: " . htmlspecialchars($name) . "\nEmail: " . htmlspecialchars($email) . "\n\nMessage:\n" . htmlspecialchars($message);
        $headers = "From: noreply@" . $_SERVER['HTTP_HOST'] . "\r\nReply-To: " . $email;
        
        if (mail($to, $emailSubject, $emailBody, $headers)) {
            $success = 'Thank you for contacting us! We will get back to you within 24-48 hours.';
        } else {
            $error = 'Failed to send message. Please try again later or email us directly.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - <?php echo htmlspecialchars($siteName); ?></title>
    <meta name="description" content="Get in touch with our team. Contact us for support, questions, or feedback.">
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
                    <a href="/contact.php" class="text-white font-bold">Contact</a>
                </nav>
            </div>
        </div>
    </header>

    <main class="flex-grow py-12">
        <div class="container mx-auto px-4 max-w-6xl">
            <div class="text-center mb-12">
                <h1 class="text-4xl md:text-5xl font-bold text-white mb-4">Contact Us</h1>
                <p class="text-xl text-gray-300">We'd love to hear from you. Get in touch with our team!</p>
            </div>

            <div class="grid md:grid-cols-2 gap-8 mb-12">
                <div class="bg-white/10 backdrop-blur-lg rounded-2xl shadow-2xl p-8 border border-white/20">
                    <h2 class="text-2xl font-bold text-white mb-6">Send us a Message</h2>
                    
                    <?php if ($success): ?>
                    <div class="mb-6 p-4 bg-green-500/20 border border-green-500 rounded-lg text-green-200">
                        <i class="fas fa-check-circle mr-2"></i><?php echo htmlspecialchars($success); ?>
                    </div>
                    <?php endif; ?>
                    
                    <?php if ($error): ?>
                    <div class="mb-6 p-4 bg-red-500/20 border border-red-500 rounded-lg text-red-200">
                        <i class="fas fa-exclamation-circle mr-2"></i><?php echo htmlspecialchars($error); ?>
                    </div>
                    <?php endif; ?>
                    
                    <form method="POST" action="" class="space-y-4">
                        <div>
                            <label for="name" class="block text-white font-semibold mb-2">Your Name</label>
                            <input 
                                type="text" 
                                id="name" 
                                name="name" 
                                placeholder="John Doe"
                                required
                                class="w-full px-4 py-3 rounded-lg bg-gray-800 text-white placeholder-gray-400 border border-gray-600 focus:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-400"
                            >
                        </div>
                        
                        <div>
                            <label for="email" class="block text-white font-semibold mb-2">Email Address</label>
                            <input 
                                type="email" 
                                id="email" 
                                name="email" 
                                placeholder="john@example.com"
                                required
                                class="w-full px-4 py-3 rounded-lg bg-gray-800 text-white placeholder-gray-400 border border-gray-600 focus:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-400"
                            >
                        </div>
                        
                        <div>
                            <label for="subject" class="block text-white font-semibold mb-2">Subject</label>
                            <input 
                                type="text" 
                                id="subject" 
                                name="subject" 
                                placeholder="How can we help?"
                                required
                                class="w-full px-4 py-3 rounded-lg bg-gray-800 text-white placeholder-gray-400 border border-gray-600 focus:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-400"
                            >
                        </div>
                        
                        <div>
                            <label for="message" class="block text-white font-semibold mb-2">Message</label>
                            <textarea 
                                id="message" 
                                name="message" 
                                rows="5"
                                placeholder="Tell us more about your inquiry..."
                                required
                                class="w-full px-4 py-3 rounded-lg bg-gray-800 text-white placeholder-gray-400 border border-gray-600 focus:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-400"
                            ></textarea>
                        </div>
                        
                        <button 
                            type="submit"
                            class="w-full bg-gradient-to-r from-blue-500 to-blue-700 hover:from-blue-600 hover:to-blue-800 text-white font-bold py-3 px-6 rounded-lg transition duration-300"
                        >
                            <i class="fas fa-paper-plane mr-2"></i>Send Message
                        </button>
                    </form>
                </div>
                
                <div class="space-y-6">
                    <div class="bg-white/10 backdrop-blur-lg rounded-2xl shadow-2xl p-8 border border-white/20">
                        <h2 class="text-2xl font-bold text-white mb-6">Developer Information</h2>
                        
                        <div class="space-y-4">
                            <div class="flex items-start space-x-4">
                                <div class="bg-blue-500/20 w-12 h-12 rounded-lg flex items-center justify-center flex-shrink-0">
                                    <i class="fas fa-user text-blue-400 text-xl"></i>
                                </div>
                                <div>
                                    <p class="text-gray-400 text-sm">Developer</p>
                                    <p class="text-white font-semibold">Saieed Rahman</p>
                                </div>
                            </div>
                            
                            <div class="flex items-start space-x-4">
                                <div class="bg-blue-500/20 w-12 h-12 rounded-lg flex items-center justify-center flex-shrink-0">
                                    <i class="fas fa-phone text-blue-400 text-xl"></i>
                                </div>
                                <div>
                                    <p class="text-gray-400 text-sm">Phone</p>
                                    <p class="text-white font-semibold">+974-66489944</p>
                                </div>
                            </div>
                            
                            <div class="flex items-start space-x-4">
                                <div class="bg-blue-500/20 w-12 h-12 rounded-lg flex items-center justify-center flex-shrink-0">
                                    <i class="fas fa-envelope text-blue-400 text-xl"></i>
                                </div>
                                <div>
                                    <p class="text-gray-400 text-sm">Email</p>
                                    <p class="text-white font-semibold">info.saidur_bd@aol.com</p>
                                </div>
                            </div>
                            
                            <div class="flex items-start space-x-4">
                                <div class="bg-blue-500/20 w-12 h-12 rounded-lg flex items-center justify-center flex-shrink-0">
                                    <i class="fas fa-map-marker-alt text-blue-400 text-xl"></i>
                                </div>
                                <div>
                                    <p class="text-gray-400 text-sm">Location</p>
                                    <p class="text-white font-semibold">Doha, Qatar</p>
                                    <p class="text-gray-400 text-xs mt-1">Origin: Tajpur/Beanibazar/Sylhet, Bangladesh</p>
                                </div>
                            </div>
                            
                            <div class="flex items-start space-x-4">
                                <div class="bg-blue-500/20 w-12 h-12 rounded-lg flex items-center justify-center flex-shrink-0">
                                    <i class="fas fa-globe text-blue-400 text-xl"></i>
                                </div>
                                <div>
                                    <p class="text-gray-400 text-sm">Website</p>
                                    <a href="http://saieed-rahman.rf.gd" target="_blank" class="text-blue-400 hover:text-blue-300 font-semibold">saieed-rahman.rf.gd</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="bg-white/10 backdrop-blur-lg rounded-2xl shadow-2xl p-8 border border-white/20">
                        <h3 class="text-xl font-bold text-white mb-4">Quick Support</h3>
                        <p class="text-gray-300 mb-4">For immediate assistance with technical issues:</p>
                        <ul class="space-y-2 text-gray-300">
                            <li><i class="fas fa-check text-green-400 mr-2"></i>Check our <a href="/faq.php" class="text-blue-400 hover:text-blue-300">FAQ page</a></li>
                            <li><i class="fas fa-check text-green-400 mr-2"></i>Report bugs or issues via email</li>
                            <li><i class="fas fa-check text-green-400 mr-2"></i>Average response time: 24-48 hours</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </main>
    
    <footer class="bg-black/40 backdrop-blur-md border-t border-white/10 mt-8">
        <div class="container mx-auto px-4 py-8">
            <div class="text-center">
                <div class="flex justify-center space-x-6 mb-4">
                    <a href="/faq.php" class="text-gray-400 hover:text-white transition">FAQ</a>
                    <a href="/privacy.php" class="text-gray-400 hover:text-white transition">Privacy</a>
                    <a href="/terms.php" class="text-gray-400 hover:text-white transition">Terms</a>
                </div>
                <p class="text-gray-400">&copy; <?php echo date('Y'); ?> <?php echo htmlspecialchars($siteName); ?>. All rights reserved.</p>
            </div>
        </div>
    </footer>
</body>
</html>
