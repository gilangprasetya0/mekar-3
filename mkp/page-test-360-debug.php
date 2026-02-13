<?php
/**
 * Template Name: Test 360 Viewer Debug
 * Description: Test page for debugging 360 viewer functionality
 */

get_header();
?>

<div class="container mx-auto py-8">
    <h1 class="text-3xl font-bold mb-6">360 Viewer Debug Test</h1>
    
    <div class="bg-gray-100 p-6 rounded-lg mb-6">
        <h2 class="text-xl font-bold mb-4">Console Debug Info</h2>
        <p>Check your browser console for detailed debug information.</p>
        <p>Press F12 and go to Console tab to see debug messages.</p>
    </div>
    
    <div class="bg-white p-6 rounded-lg shadow-lg mb-6">
        <h2 class="text-xl font-bold mb-4">Test 360 Viewer</h2>
        <div class="360-viewer" id="test-360-viewer">
            <img src="https://via.placeholder.com/600x400/FF0000/FFFFFF?text=Image+1" alt="Test Image 1" class="360-image">
            <img src="https://via.placeholder.com/600x400/00FF00/FFFFFF?text=Image+2" alt="Test Image 2" class="360-image">
            <img src="https://via.placeholder.com/600x400/0000FF/FFFFFF?text=Image+3" alt="Test Image 3" class="360-image">
            <img src="https://via.placeholder.com/600x400/FFFF00/000000?text=Image+4" alt="Test Image 4" class="360-image">
            <img src="https://via.placeholder.com/600x400/FF00FF/FFFFFF?text=Image+5" alt="Test Image 5" class="360-image">
        </div>
        <p class="text-sm text-gray-600 mt-2">Try dragging the image above to rotate through the sequence.</p>
    </div>
    
    <div class="bg-white p-6 rounded-lg shadow-lg">
        <h2 class="text-xl font-bold mb-4">Troubleshooting Steps</h2>
        <ol class="list-decimal list-inside space-y-2">
            <li>Check browser console for error messages</li>
            <li>Verify circlr.min.js is loaded (check Network tab)</li>
            <li>Check if images are properly hidden (only first should be visible)</li>
            <li>Test drag functionality on the viewer above</li>
            <li>Verify CSS styles are applied correctly</li>
        </ol>
    </div>
</div>

<script>
// Additional debug information
window.addEventListener('load', function() {
    console.log('=== 360 VIEWER DEBUG INFO ===');
    console.log('Circlr function available:', typeof circlr === 'function');
    console.log('jQuery available:', typeof jQuery !== 'undefined');
    
    const viewers = document.querySelectorAll('.360-viewer');
    console.log('Number of 360 viewers found:', viewers.length);
    
    viewers.forEach((viewer, index) => {
        const images = viewer.querySelectorAll('img');
        console.log(`Viewer ${index + 1} - Images:`, images.length);
        console.log(`Viewer ${index + 1} - Has circlr-initialized class:`, viewer.classList.contains('circlr-initialized'));
        
        images.forEach((img, imgIndex) => {
            console.log(`  Image ${imgIndex + 1} - Display:`, window.getComputedStyle(img).display);
            console.log(`  Image ${imgIndex + 1} - Position:`, window.getComputedStyle(img).position);
        });
    });
    
    console.log('=== END DEBUG INFO ===');
});
</script>

<?php get_footer(); ?>