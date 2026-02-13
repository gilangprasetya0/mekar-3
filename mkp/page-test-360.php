<?php
/**
 * 360 Viewer Test Page for WordPress
 * This page tests the 360 viewer functionality within the WordPress theme
 */

get_header(); 
?>

<div class="container mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold mb-8">360 Viewer Test Page</h1>
    
    <div class="bg-white rounded-lg shadow-lg p-6 mb-8">
        <h2 class="text-xl font-semibold mb-4">Test 360 Viewer</h2>
        <p class="text-gray-600 mb-4">Drag left/right on the image below to test the 360° rotation functionality.</p>
        
        <div class="360-viewer" id="test-viewer-1">
            <img src="https://via.placeholder.com/600x400/FF0000/FFFFFF?text=Image+1" alt="360 Image 1" class="360-image">
            <img src="https://via.placeholder.com/600x400/00FF00/FFFFFF?text=Image+2" alt="360 Image 2" class="360-image">
            <img src="https://via.placeholder.com/600x400/0000FF/FFFFFF?text=Image+3" alt="360 Image 3" class="360-image">
            <img src="https://via.placeholder.com/600x400/FFFF00/FFFFFF?text=Image+4" alt="360 Image 4" class="360-image">
            <img src="https://via.placeholder.com/600x400/FF00FF/FFFFFF?text=Image+5" alt="360 Image 5" class="360-image">
            <img src="https://via.placeholder.com/600x400/00FFFF/FFFFFF?text=Image+6" alt="360 Image 6" class="360-image">
        </div>
    </div>
    
    <div class="bg-white rounded-lg shadow-lg p-6">
        <h2 class="text-xl font-semibold mb-4">Debug Information</h2>
        <div id="debug-info" class="text-sm text-gray-600">
            <p>Checking 360 viewer functionality...</p>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const debugInfo = document.getElementById('debug-info');
    let debugMessages = [];
    
    // Check if circlr function exists
    if (typeof circlr === 'function') {
        debugMessages.push('✅ circlr() function is available');
    } else {
        debugMessages.push('❌ circlr() function is NOT available');
    }
    
    // Check for 360 viewers
    const viewers = document.querySelectorAll('.360-viewer');
    debugMessages.push(`Found ${viewers.length} 360 viewers`);
    
    // Check each viewer
    viewers.forEach((viewer, index) => {
        const images = viewer.querySelectorAll('img');
        debugMessages.push(`Viewer ${index + 1}: ${images.length} images`);
        
        // Check if viewer has been initialized
        if (viewer.classList.contains('circlr-initialized')) {
            debugMessages.push(`Viewer ${index + 1}: ✅ Initialized`);
        } else {
            debugMessages.push(`Viewer ${index + 1}: ❌ Not initialized`);
        }
    });
    
    // Display debug information
    debugInfo.innerHTML = debugMessages.map(msg => `<p>${msg}</p>`).join('');
    
    // Test initialization
    setTimeout(function() {
        viewers.forEach((viewer, index) => {
            try {
                circlr(viewer, {
                    mouse: true,
                    scroll: false,
                    cycle: true
                });
                viewer.classList.add('circlr-initialized');
                debugMessages.push(`Viewer ${index + 1}: ✅ Manual initialization successful`);
            } catch (error) {
                debugMessages.push(`Viewer ${index + 1}: ❌ Initialization failed - ${error.message}`);
            }
        });
        
        // Update debug info again
        debugInfo.innerHTML = debugMessages.map(msg => `<p>${msg}</p>`).join('');
    }, 1000);
});
</script>

<?php get_footer(); ?>