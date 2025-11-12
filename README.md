Overview
This is a Twitter/X video downloader web application that allows users to download videos from Twitter/X posts by providing a tweet URL. The application features a modern, responsive frontend with playable video previews, multiple video support, quality selection options, and custom ad management. It's built with PHP backend and vanilla JavaScript frontend with a clean, gradient-based UI design.

Recent Changes (October 28, 2025)
Latest Updates
Alternative Homepage Designs for SEO (October 28, 2025)
Created: Two additional homepage variations with different designs
Page 1 (/home/index.php): Modern card-based layout with pattern backgrounds
Hero section: "Save X Videos Instantly"
Card-based feature grid with hover animations
3-step process visualization
Different meta title: "Download X/Twitter Videos - Free HD Video Downloader Tool"
Page 2 (/home2.php): Split-screen minimalist design
Purple/indigo gradient theme
Left panel: Features and benefits
Right panel: Download form
Different meta title: "Free X/Twitter Video Downloader - Download HD Videos Online"
SEO Benefits: Multiple pages targeting similar keywords with varied content presentation
Functionality: All pages maintain same core download functionality
Mobile-Responsive: All designs work seamlessly on all devices
Homepage FAQ Section for SEO (October 28, 2025)
Added: Short FAQ section on homepage after features section
SEO Optimized: Includes JSON-LD FAQPage schema markup for rich snippets
Interactive: Accordion-style questions with expand/collapse functionality
Content: 5 common questions about downloading X/Twitter videos
Navigation: "View More Questions" link to full FAQ page
Mobile-Friendly: Responsive design matching homepage aesthetic
Video Display and Download Improvements
Fixed: Videos no longer disappear when clicking download button - all videos remain visible during download
Fixed: Download options now properly placed directly below each individual video
Added: New showStatusMessage() function for non-intrusive download status notifications
Improved: Download status messages now show in different colors (blue for info, green for success, yellow for warnings)
Enhanced: Better user experience with videos staying visible while downloading
New Features Added
1. Individual Video Download Options
Download options now display below each video individually with multiple quality selections
Each video shows its own quality options (1080p HD, 720p HD, 480p, 360p, etc.)
Supports multiple videos from a single tweet with separate download buttons for each
2. Color Customization System
Added comprehensive color customization in Admin Site Settings
Customizable colors:
Header color (with transparency)
Footer color (with transparency)
Body background color (gradient)
Primary color (buttons, links, accents)
Secondary color (gradients)
Font color
All colors use CSS variables for dynamic theming across all pages
Color picker with hex code display in admin panel
Changes apply instantly to homepage and all SEO pages
3. SEO Pages Created
Contact Us (/contact.php): Contact form with developer information (Saieed Rahman, Doha, Qatar)
Secure form with email header injection protection
Developer contact details and location information
Links to FAQ and support resources
FAQ (/faq.php): Frequently asked questions with collapsible answers
10 common questions about the service
Interactive accordion interface
Mobile-responsive design
Privacy Policy (/privacy.php): Complete privacy policy
Data collection and usage information
Cookie policy
User rights and security measures
Terms of Service (/terms.php): Terms and conditions
Usage guidelines
Copyright and intellectual property information
Liability disclaimers
All SEO pages are mobile-responsive, follow consistent design, and use custom color scheme
Footer links updated across all pages to include new pages
4. Enhanced Ad System
Custom ads table added to database with proper indexing
Test YouTube video configured in system
Supports multiple ad types: image, video, gif, youtube, facebook, gdrive
Enable/disable individual ads through admin panel
Ads display above "How It Works" section on homepage
User Preferences
Preferred communication style: Simple, everyday language.

System Architecture
Frontend Architecture
Technology Stack: The application uses vanilla JavaScript with HTML5 and CSS3, leveraging modern browser APIs for clipboard access and media handling.

Design System: The UI is built with Tailwind CSS (v2.2.19) for rapid styling and responsive design, combined with Font Awesome (v6.4.0) for icons. Custom CSS provides additional animations and gradient effects.

Component Structure: The application follows a single-page architecture with modular JavaScript event handlers for different user interactions (URL input, download button, quality selection, mobile menu, clipboard paste).

Responsive Design: Mobile-first approach with dedicated mobile menu toggle functionality and responsive breakpoints handled through Tailwind's utility classes.

User Experience Features:

Smooth scroll navigation for anchor links
Animated gradients and loading states for visual feedback
Playable video previews with HTML5 video player (not just thumbnails)
Multiple video support - Displays all videos from a tweet separately with individual players
Quality selection options for each video (1080p HD, 720p HD, 480p, etc.)
Download Options clearly labeled below each video player
Clipboard paste functionality with visual confirmation
Custom ad display system above "How It Works" section
State Management
The application maintains client-side state through JavaScript variables:

currentVideoData: Stores fetched video information for quality selection and preview
DOM element references cached at initialization for performance
Error Handling
Client-side validation includes:

URL format validation for Twitter/X URLs
Error message display system with dedicated UI component
Clipboard access error handling with fallback messaging
Asset Organization
Static Assets: Organized in /assets directory with subdirectories for CSS and JavaScript

/assets/css/style.css: Main stylesheet with custom animations and Inter font integration
/assets/js/main.js: Primary application logic and event handlers
/attached_assets: Contains legacy or alternate versions of assets (appears to be duplicates)
Maintenance Page: Separate maintenance.html file for service interruption display with animated UI elements

External Dependencies
CDN Resources
Tailwind CSS (v2.2.19): Utility-first CSS framework loaded via jsDelivr CDN for responsive styling and component design.

Font Awesome (v6.4.0): Icon library loaded via CDN for UI iconography throughout the application.

Google Fonts: Inter font family (weights 300-900) for typography consistency across the application.

Browser APIs
Clipboard API: Used for paste functionality to read clipboard content with user permission (navigator.clipboard.readText()).

DOM API: Standard browser DOM manipulation for dynamic UI updates, event handling, and element manipulation.

Scroll API: Smooth scrolling behavior for navigation links using native browser scroll methods.

Backend Architecture
PHP Backend: Server-side video extraction and processing with PostgreSQL database integration.

Video Extraction: Multi-method approach using FxTwitter, VxTwitter, and Twitter Syndication APIs for reliable video fetching.

Database: PostgreSQL database for storing system settings, SEO configurations, site settings, analytics data, and custom ads.

Key Features:

Multiple video detection and grouping by source
Quality variant sorting (highest to lowest)
Individual thumbnails for each video when available
Rate limiting and analytics tracking
Admin panel for content management
Admin Panel
Location: /admin/ directory

Features:

Analytics dashboard with download statistics, visitor tracking, and device analytics
Site settings management (logo, favicon, site name, description, color customization)
NEW: Color customization for header, footer, body, primary, secondary, and font colors
Color picker interface with hex code display
Real-time preview of color changes
SEO settings (meta tags, Google Analytics, Facebook Pixel, etc.)
Custom Ad Management (/admin/ad-settings.php)
Upload and display images, videos, GIFs
Embed YouTube, Facebook, and Google Drive content
Enable/disable ads individually
Ads display above "How It Works" section on homepage
Test YouTube video pre-configured
Maintenance mode toggle
Custom CSS editor
Popup settings
Database Tables:

system_settings: System configuration
seo_settings: SEO and tracking codes
site_settings: Site branding and content, color settings (NEW)
NEW fields: header_color, footer_color, body_color, primary_color, secondary_color, font_color
analytics_visitors: Visitor tracking
analytics_downloads: Download tracking
custom_ads: Ad management system
Supports: image, video, gif, youtube, facebook, gdrive
Fields: id, ad_type, content_url, is_enabled, created_at
Indexed on: is_enabled, created_at, ad_type
SEO Pages
Location: Root directory

Pages Created:

/contact.php: Contact form with developer information and support links
/faq.php: Frequently asked questions with interactive accordion
/privacy.php: Privacy policy with data collection and usage information
/terms.php: Terms of service with usage guidelines and legal information
Common Features:

Consistent design with main application
Mobile-responsive layout
Custom color scheme support
SEO-optimized meta tags
Security measures (email header injection protection on contact form)