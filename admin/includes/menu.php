<div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-8 gap-3 mb-8">
    <a href="dashboard.php" class="<?php echo basename($_SERVER['PHP_SELF']) === 'dashboard.php' ? 'bg-blue-600' : 'bg-gray-600'; ?> hover:bg-blue-700 text-white font-semibold py-2.5 px-3 rounded-lg transition text-center text-sm">
        <i class="fas fa-chart-line block mb-1"></i>Dashboard
    </a>
    <a href="site-settings.php" class="<?php echo basename($_SERVER['PHP_SELF']) === 'site-settings.php' ? 'bg-blue-600' : 'bg-gray-600'; ?> hover:bg-blue-700 text-white font-semibold py-2.5 px-3 rounded-lg transition text-center text-sm">
        <i class="fas fa-cog block mb-1"></i>Settings
    </a>
    <a href="seo-settings.php" class="<?php echo basename($_SERVER['PHP_SELF']) === 'seo-settings.php' ? 'bg-blue-600' : 'bg-gray-600'; ?> hover:bg-blue-700 text-white font-semibold py-2.5 px-3 rounded-lg transition text-center text-sm">
        <i class="fas fa-search block mb-1"></i>SEO
    </a>
    <a href="ad-settings.php" class="<?php echo basename($_SERVER['PHP_SELF']) === 'ad-settings.php' ? 'bg-blue-600' : 'bg-gray-600'; ?> hover:bg-blue-700 text-white font-semibold py-2.5 px-3 rounded-lg transition text-center text-sm">
        <i class="fas fa-ad block mb-1"></i>Ads
    </a>
    <a href="popup-settings.php" class="<?php echo basename($_SERVER['PHP_SELF']) === 'popup-settings.php' ? 'bg-blue-600' : 'bg-gray-600'; ?> hover:bg-blue-700 text-white font-semibold py-2.5 px-3 rounded-lg transition text-center text-sm">
        <i class="fas fa-window-restore block mb-1"></i>Popup
    </a>
    <a href="maintenance.php" class="<?php echo basename($_SERVER['PHP_SELF']) === 'maintenance.php' ? 'bg-blue-600' : 'bg-gray-600'; ?> hover:bg-blue-700 text-white font-semibold py-2.5 px-3 rounded-lg transition text-center text-sm">
        <i class="fas fa-tools block mb-1"></i>Maintenance
    </a>
    <a href="custom-css.php" class="<?php echo basename($_SERVER['PHP_SELF']) === 'custom-css.php' ? 'bg-blue-600' : 'bg-gray-600'; ?> hover:bg-blue-700 text-white font-semibold py-2.5 px-3 rounded-lg transition text-center text-sm">
        <i class="fas fa-paint-brush block mb-1"></i>CSS
    </a>
    <a href="/" target="_blank" class="bg-gray-600 hover:bg-gray-700 text-white font-semibold py-2.5 px-3 rounded-lg transition text-center text-sm">
        <i class="fas fa-globe block mb-1"></i>View Site
    </a>
</div>
