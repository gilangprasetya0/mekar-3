/**
 * Simple Infinite Scroll Implementation
 * Custom infinite scroll for MKP theme
 */
document.addEventListener('DOMContentLoaded', function() {
    // Only run if a post grid exists
    const grid = document.getElementById('product-grid') || document.getElementById('post-container');
    if (!grid) return;

    let loading = false;
    let currentPage = 1;
    let hasMorePosts = true; // Flag to stop when no more posts
    
    function loadMorePosts() {
        if (loading || !hasMorePosts) return;
        
        loading = true;
        
        // Show loading indicator inside the grid or after it
        const loadingIndicator = document.createElement('div');
        loadingIndicator.className = 'loading-indicator col-span-full text-center py-4';
        loadingIndicator.innerHTML = '<p class="text-gray-500 animate-pulse">Loading more posts...</p>';
        grid.appendChild(loadingIndicator);
        
        // Simulate loading (replace with actual AJAX call)
        // In a real scenario, you would use fetch() to get the next page of posts
        setTimeout(function() {
            loadingIndicator.remove();
            loading = false;
            currentPage++;
            
            // For now, since this is a simulation, we stop after page 3
            if (currentPage >= 3) {
                hasMorePosts = false;
            }
        }, 1500);
    }
    
    // Scroll event listener
    window.addEventListener('scroll', function() {
        if (window.innerHeight + window.scrollY >= document.body.offsetHeight - 200) {
            loadMorePosts();
        }
    });
});