/**
 * Enhanced 360 Viewer Initialization
 * Handles timing issues and provides fallback initialization
 */

function initialize360Viewers() {
    console.log('MKP 360 Viewer: Starting initialization...');
    
    if (typeof circlr !== 'function') {
        console.error('MKP 360 Viewer: circlr() function not found! Make sure circlr.min.js is loaded.');
        return false;
    }
    
    const viewers = document.querySelectorAll('.mkp-360-viewer');
    console.log(`MKP 360 Viewer: Found ${viewers.length} viewers`);
    
    if (viewers.length === 0) {
        console.warn('MKP 360 Viewer: No .mkp-360-viewer elements found');
        return false;
    }
    
    let initializedCount = 0;
    
    viewers.forEach((viewer, index) => {
        const images = viewer.querySelectorAll('img');
        console.log(`MKP 360 Viewer: Viewer ${index + 1} has ${images.length} images`);
        
        if (images.length === 0) {
            console.warn(`MKP 360 Viewer: Viewer ${index + 1} has no images`);
            return;
        }
        
        images.forEach((img, imgIndex) => {
            if (imgIndex === 0) {
                img.style.display = 'block';
                img.classList.add('active');
            } else {
                img.style.display = 'none';
                img.classList.remove('active');
            }
        });
        
        try {
            circlr(viewer, {
                mouse: true,
                touch: true,
                scroll: false,
                cycle: true
            });
            console.log(`MKP 360 Viewer: Viewer ${index + 1} initialized successfully`);
            viewer.classList.add('circlr-initialized');
            initializedCount++;
        } catch (error) {
            console.error(`MKP 360 Viewer: Failed to initialize viewer ${index + 1}:`, error);
        }
    });
    
    return initializedCount > 0;
}
document.addEventListener('DOMContentLoaded', function() {
    console.log('MKP 360 Viewer: DOMContentLoaded event fired');
    
    if (!initialize360Viewers()) {
        console.log('MKP 360 Viewer: Initial initialization failed, trying delayed...');
        
        setTimeout(function() {
            initialize360Viewers();
        }, 1000);
        
        window.addEventListener('load', function() {
            setTimeout(function() {
                console.log('MKP 360 Viewer: Window loaded, trying final initialization...');
                initialize360Viewers();
            }, 500);
        });
    }
});

// Fallback for AJAX-loaded content
jQuery(document).ajaxComplete(function() {
    console.log('MKP 360 Viewer: AJAX complete detected, reinitializing...');
    setTimeout(function() {
        initialize360Viewers();
    }, 300);
});