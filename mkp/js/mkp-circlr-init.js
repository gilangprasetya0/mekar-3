document.addEventListener('DOMContentLoaded', function() {
    console.log('MKP 360 Viewer: DOM loaded, initializing...');
    
    if (typeof circlr !== 'function') {
        console.error('MKP 360 Viewer: circlr() function not found! Make sure circlr.min.js is loaded.');
        return;
    }
    
    const viewers = document.querySelectorAll('.360-viewer');
    console.log(`MKP 360 Viewer: Found ${viewers.length} viewers`);
    
    if (viewers.length === 0) {
        console.warn('MKP 360 Viewer: No .360-viewer elements found');
        return;
    }
    
    viewers.forEach((viewer, index) => {
        const images = viewer.querySelectorAll('img');
        console.log(`MKP 360 Viewer: Viewer ${index + 1} has ${images.length} images`);
        
        if (images.length === 0) {
            console.warn(`MKP 360 Viewer: Viewer ${index + 1} has no images`);
            return;
        }
        
        try {
            circlr(viewer, {
                mouse: true,
                scroll: false,
                cycle: true
            });
            console.log(`MKP 360 Viewer: Viewer ${index + 1} initialized successfully`);
            viewer.classList.add('circlr-initialized');
        } catch (error) {
            console.error(`MKP 360 Viewer: Failed to initialize viewer ${index + 1}:`, error);
        }
    });
});