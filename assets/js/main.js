document.addEventListener('DOMContentLoaded', function() {
    const urlInput = document.getElementById('tweet-url');
    const downloadBtn = document.getElementById('download-btn');
    const btnText = document.getElementById('btn-text');
    const loading = document.getElementById('loading');
    const errorMessage = document.getElementById('error-message');
    const videoPreview = document.getElementById('video-preview');
    const thumbnailContainer = document.getElementById('thumbnail-container');
    const qualityOptions = document.getElementById('quality-options');
    const mobileMenuBtn = document.getElementById('mobile-menu-btn');
    const mobileMenu = document.getElementById('mobile-menu');
    const pasteBtn = document.getElementById('paste-btn');
    
    let currentVideoData = null;
    
    if (mobileMenuBtn && mobileMenu) {
        mobileMenuBtn.addEventListener('click', function() {
            mobileMenu.classList.toggle('hidden');
        });
    }
    
    if (pasteBtn) {
        pasteBtn.addEventListener('click', async function() {
            try {
                const text = await navigator.clipboard.readText();
                if (text) {
                    urlInput.value = text;
                    urlInput.focus();
                    
                    const originalIcon = pasteBtn.innerHTML;
                    pasteBtn.innerHTML = '<i class="fas fa-check"></i>';
                    pasteBtn.classList.remove('bg-blue-600', 'hover:bg-blue-700');
                    pasteBtn.classList.add('bg-green-600');
                    
                    setTimeout(() => {
                        pasteBtn.innerHTML = originalIcon;
                        pasteBtn.classList.remove('bg-green-600');
                        pasteBtn.classList.add('bg-blue-600', 'hover:bg-blue-700');
                    }, 1500);
                }
            } catch (err) {
                console.error('Failed to read clipboard:', err);
                showError('Please allow clipboard access or paste manually (Ctrl+V)');
            }
        });
    }
    
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                if (mobileMenu && !mobileMenu.classList.contains('hidden')) {
                    mobileMenu.classList.add('hidden');
                }
            }
        });
    });
    
    if (downloadBtn) {
        downloadBtn.addEventListener('click', function() {
            const url = urlInput.value.trim();
            
            if (!url) {
                showError('Please enter a Twitter/X video URL');
                return;
            }
            
            if (!isValidTwitterUrl(url)) {
                showError('Please enter a valid Twitter or X.com URL');
                return;
            }
            
            fetchVideo(url);
        });
    }
    
    if (urlInput) {
        urlInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                downloadBtn.click();
            }
        });
    }
    
    function isValidTwitterUrl(url) {
        const pattern = /(twitter\.com|x\.com)\/([\w]+)\/status\/(\d+)/i;
        return pattern.test(url);
    }
    
    function showError(message) {
        errorMessage.textContent = message;
        errorMessage.classList.remove('hidden');
        videoPreview.classList.add('hidden');
        
        setTimeout(() => {
            errorMessage.classList.add('hidden');
        }, 5000);
    }
    
    function showStatusMessage(message, type = 'info', duration = 3000) {
        errorMessage.textContent = message;
        errorMessage.classList.remove('hidden');
        errorMessage.classList.remove('bg-red-500/20', 'border-red-500', 'text-red-200');
        errorMessage.classList.remove('bg-blue-500/20', 'border-blue-500', 'text-blue-200');
        errorMessage.classList.remove('bg-green-500/20', 'border-green-500', 'text-green-200');
        errorMessage.classList.remove('bg-yellow-500/20', 'border-yellow-500', 'text-yellow-200');
        
        if (type === 'success') {
            errorMessage.classList.add('bg-green-500/20', 'border-green-500', 'text-green-200');
        } else if (type === 'warning') {
            errorMessage.classList.add('bg-yellow-500/20', 'border-yellow-500', 'text-yellow-200');
        } else if (type === 'error') {
            errorMessage.classList.add('bg-red-500/20', 'border-red-500', 'text-red-200');
        } else {
            errorMessage.classList.add('bg-blue-500/20', 'border-blue-500', 'text-blue-200');
        }
        
        setTimeout(() => {
            errorMessage.classList.add('hidden');
            errorMessage.classList.remove('bg-blue-500/20', 'border-blue-500', 'text-blue-200');
            errorMessage.classList.remove('bg-green-500/20', 'border-green-500', 'text-green-200');
            errorMessage.classList.remove('bg-yellow-500/20', 'border-yellow-500', 'text-yellow-200');
            errorMessage.classList.add('bg-red-500/20', 'border-red-500', 'text-red-200');
        }, duration);
    }
    
    function showLoading() {
        downloadBtn.disabled = true;
        btnText.textContent = 'Processing...';
        loading.classList.remove('hidden');
        errorMessage.classList.add('hidden');
        videoPreview.classList.add('hidden');
    }
    
    function hideLoading() {
        downloadBtn.disabled = false;
        btnText.textContent = 'Download Video';
        loading.classList.add('hidden');
    }
    
    async function fetchVideo(url) {
        showLoading();
        
        try {
            const response = await fetch(`/api/download.php?url=${encodeURIComponent(url)}`);
            const data = await response.json();
            
            if (data.status === 'success') {
                currentVideoData = data;
                displayVideoPreview(data);
                hideLoading();
            } else {
                hideLoading();
                showError(data.message || 'Failed to extract video. Please try again.');
            }
        } catch (error) {
            hideLoading();
            showError('Network error. Please check your connection and try again.');
            console.error('Error:', error);
        }
    }
    
    function displayVideoPreview(data) {
        thumbnailContainer.innerHTML = '';
        qualityOptions.innerHTML = '';
        
        // Add author info header if available
        if (data.author) {
            const authorCard = document.createElement('div');
            authorCard.className = 'bg-gradient-to-br from-gray-800 to-gray-900 rounded-xl overflow-hidden shadow-2xl fade-in mb-4';
            authorCard.innerHTML = `
                <div class="p-4 flex items-center space-x-3">
                    ${data.author.avatar ? 
                        `<img src="${escapeHtml(data.author.avatar)}" alt="${escapeHtml(data.author.name)}" class="w-12 h-12 rounded-full border-2 border-blue-500">` : 
                        `<div class="w-12 h-12 rounded-full bg-blue-600 flex items-center justify-center">
                            <i class="fas fa-user text-white text-xl"></i>
                        </div>`
                    }
                    <div>
                        <p class="text-white font-semibold">${escapeHtml(data.author.name)}</p>
                        <p class="text-gray-400 text-sm">@${escapeHtml(data.author.username)}</p>
                    </div>
                </div>
                ${data.text ? `
                    <div class="p-4 border-t border-white/10">
                        <p class="text-gray-300 text-sm">${escapeHtml(data.text).substring(0, 200)}${data.text.length > 200 ? '...' : ''}</p>
                    </div>
                ` : ''}
            `;
            thumbnailContainer.appendChild(authorCard);
        }
        
        // Display all videos if available
        if (data.videos && data.videos.length > 0) {
            data.videos.forEach((video, index) => {
                // Create video card
                const videoCard = createVideoCard(video, index + 1, data.videos.length);
                thumbnailContainer.appendChild(videoCard);
                
                // Add quality options directly below this video
                if (video.video_urls && video.video_urls.length > 0) {
                    const qualitySection = document.createElement('div');
                    qualitySection.className = 'bg-gradient-to-br from-gray-800 to-gray-900 rounded-xl overflow-hidden shadow-2xl fade-in mb-6 p-6';
                    
                    const header = document.createElement('h3');
                    header.className = 'text-white font-bold text-lg mb-4 pb-2 border-b-2 border-blue-500';
                    if (data.videos.length > 1) {
                        header.innerHTML = `<i class="fas fa-download mr-2 text-blue-400"></i>Video ${index + 1} - Download Options`;
                    } else {
                        header.innerHTML = `<i class="fas fa-download mr-2 text-blue-400"></i>Download Options`;
                    }
                    qualitySection.appendChild(header);
                    
                    const optionsContainer = document.createElement('div');
                    optionsContainer.className = 'space-y-3';
                    
                    video.video_urls.forEach((videoUrl, qIndex) => {
                        const quality = extractQuality(videoUrl);
                        const button = createQualityButton(videoUrl, quality, qIndex === 0);
                        optionsContainer.appendChild(button);
                    });
                    
                    qualitySection.appendChild(optionsContainer);
                    thumbnailContainer.appendChild(qualitySection);
                }
            });
        } else {
            // Fallback to old format for backward compatibility
            const videoCard = document.createElement('div');
            videoCard.className = 'bg-gradient-to-br from-gray-800 to-gray-900 rounded-xl overflow-hidden shadow-2xl fade-in mb-4';
            
            let cardHTML = '';
            
            const videoUrl = data.highest_quality || (data.video_urls && data.video_urls.length > 0 ? data.video_urls[0] : null);
            
            if (videoUrl) {
                cardHTML += `
                    <div class="relative bg-black">
                        <video 
                            controls 
                            preload="metadata"
                            class="w-full"
                            ${data.thumbnail ? `poster="${escapeHtml(data.thumbnail)}"` : ''}
                            playsinline
                        >
                            <source src="${escapeHtml(videoUrl)}" type="video/mp4">
                            Your browser does not support the video tag.
                        </video>
                    </div>
                `;
            } else if (data.thumbnail) {
                cardHTML += `
                    <div class="relative">
                        <img src="${escapeHtml(data.thumbnail)}" alt="Video Thumbnail" class="w-full">
                        <div class="absolute inset-0 bg-black/30 flex items-center justify-center">
                            <div class="bg-blue-600 rounded-full p-4 hover:bg-blue-700 transition">
                                <i class="fas fa-play text-white text-3xl"></i>
                            </div>
                        </div>
                    </div>
                `;
            }
            
            videoCard.innerHTML = cardHTML;
            thumbnailContainer.appendChild(videoCard);
            
            // Add quality options directly below the video
            if (data.video_urls && data.video_urls.length > 0) {
                const qualitySection = document.createElement('div');
                qualitySection.className = 'bg-gradient-to-br from-gray-800 to-gray-900 rounded-xl overflow-hidden shadow-2xl fade-in mb-6 p-6';
                
                const header = document.createElement('h3');
                header.className = 'text-white font-bold text-lg mb-4 pb-2 border-b-2 border-blue-500';
                header.innerHTML = `<i class="fas fa-download mr-2 text-blue-400"></i>Download Options`;
                qualitySection.appendChild(header);
                
                const optionsContainer = document.createElement('div');
                optionsContainer.className = 'space-y-3';
                
                data.video_urls.forEach((videoUrl, index) => {
                    const quality = extractQuality(videoUrl);
                    const button = createQualityButton(videoUrl, quality, index === 0);
                    optionsContainer.appendChild(button);
                });
                
                qualitySection.appendChild(optionsContainer);
                thumbnailContainer.appendChild(qualitySection);
            }
        }
        
        videoPreview.classList.remove('hidden');
        videoPreview.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    }
    
    function createVideoCard(video, videoNumber, totalVideos) {
        const videoCard = document.createElement('div');
        videoCard.className = 'bg-gradient-to-br from-gray-800 to-gray-900 rounded-xl overflow-hidden shadow-2xl fade-in mb-4';
        
        let cardHTML = '';
        
        if (totalVideos > 1) {
            cardHTML += `
                <div class="p-3 bg-blue-600/20 border-b border-white/10">
                    <p class="text-white font-semibold"><i class="fas fa-video mr-2"></i>Video ${videoNumber} of ${totalVideos}</p>
                </div>
            `;
        }
        
        const videoUrl = video.highest_quality || (video.video_urls && video.video_urls.length > 0 ? video.video_urls[0] : null);
        
        if (videoUrl) {
            cardHTML += `
                <div class="relative bg-black">
                    <video 
                        controls 
                        preload="metadata"
                        class="w-full"
                        ${video.thumbnail ? `poster="${escapeHtml(video.thumbnail)}"` : ''}
                        playsinline
                    >
                        <source src="${escapeHtml(videoUrl)}" type="video/mp4">
                        Your browser does not support the video tag.
                    </video>
                </div>
            `;
        } else if (video.thumbnail) {
            cardHTML += `
                <div class="relative">
                    <img src="${escapeHtml(video.thumbnail)}" alt="Video Thumbnail" class="w-full">
                    <div class="absolute inset-0 bg-black/30 flex items-center justify-center">
                        <div class="bg-blue-600 rounded-full p-4 hover:bg-blue-700 transition">
                            <i class="fas fa-play text-white text-3xl"></i>
                        </div>
                    </div>
                </div>
            `;
        }
        
        videoCard.innerHTML = cardHTML;
        return videoCard;
    }
    
    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }
    
    function extractQuality(url) {
        const match = url.match(/\/(\d+)x(\d+)\//);
        if (match) {
            const width = parseInt(match[1]);
            const height = parseInt(match[2]);
            
            if (height >= 1080) return '1080p HD';
            if (height >= 720) return '720p HD';
            if (height >= 480) return '480p';
            if (height >= 360) return '360p';
            return `${width}x${height}`;
        }
        
        if (url.includes('720')) return '720p HD';
        if (url.includes('480')) return '480p';
        if (url.includes('360')) return '360p';
        
        return 'Standard Quality';
    }
    
    function createQualityButton(videoUrl, quality, isHighest) {
        const div = document.createElement('div');
        div.className = 'quality-btn flex items-center justify-between bg-white/20 hover:bg-white/30 rounded-lg p-4 cursor-pointer border border-white/30';
        
        div.innerHTML = `
            <div class="flex items-center">
                <i class="fas fa-video text-blue-400 text-xl mr-3"></i>
                <div>
                    <p class="text-white font-semibold">${quality}</p>
                    ${isHighest ? '<p class="text-xs text-blue-300">Highest Quality</p>' : ''}
                </div>
            </div>
            <button class="bg-gradient-to-r from-blue-500 to-blue-700 hover:from-blue-600 hover:to-blue-800 text-white font-semibold py-2 px-6 rounded-lg transition">
                <i class="fas fa-download mr-2"></i>Download
            </button>
        `;
        
        div.querySelector('button').addEventListener('click', function(e) {
            e.stopPropagation();
            downloadVideo(videoUrl, quality);
        });
        
        return div;
    }
    
    async function downloadVideo(url, quality) {
        try {
            // Show downloading feedback
            showStatusMessage('Starting download... Please wait.', 'info');
            
            // Fetch the video
            const response = await fetch(url);
            const blob = await response.blob();
            
            // Create blob URL and download
            const blobUrl = window.URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = blobUrl;
            a.download = `twitter-video-${quality}-${Date.now()}.mp4`;
            document.body.appendChild(a);
            a.click();
            document.body.removeChild(a);
            
            // Clean up
            window.URL.revokeObjectURL(blobUrl);
            
            // Show success message
            showStatusMessage('Download started successfully!', 'success');
            
            // Track download
            if (typeof gtag !== 'undefined') {
                gtag('event', 'download', {
                    'event_category': 'Video',
                    'event_label': quality,
                    'value': 1
                });
            }
            
            if (typeof fbq !== 'undefined') {
                fbq('track', 'Download', {
                    content_name: 'Twitter Video',
                    content_category: quality
                });
            }
        } catch (error) {
            console.error('Download error:', error);
            // Fallback to direct link if fetch fails
            const a = document.createElement('a');
            a.href = url;
            a.download = `twitter-video-${quality}-${Date.now()}.mp4`;
            document.body.appendChild(a);
            a.click();
            document.body.removeChild(a);
            
            showStatusMessage('Download started! If it doesn\'t work, try right-click > Save As', 'warning', 5000);
        }
    }
    
    // FAQ Accordion functionality
    const faqQuestions = document.querySelectorAll('.faq-question');
    faqQuestions.forEach(question => {
        question.addEventListener('click', function() {
            const faqItem = this.parentElement;
            const answer = faqItem.querySelector('.faq-answer');
            const icon = this.querySelector('i');
            
            // Toggle current FAQ
            answer.classList.toggle('hidden');
            icon.classList.toggle('rotate-180');
        });
    });
});
