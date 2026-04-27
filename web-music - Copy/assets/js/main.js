// Main initialization
document.addEventListener('DOMContentLoaded', function() {
    console.log('Web Music Player loaded');
    
    // Load trending data
    loadTrending();
    
    // Close modals when clicking outside
    window.onclick = function(event) {
        if (event.target.classList.contains('modal')) {
            event.target.classList.remove('active');
        }
    };
});

function showToast(message, type = 'success') {
    const toast = document.getElementById('toast');
    toast.textContent = message;
    toast.className = 'toast show ' + type;
    
    setTimeout(() => {
        toast.classList.remove('show');
    }, 3000);
}

function loadMoreTrending() {
    showToast('Loading more songs...');
}

function loadMoreNewReleases() {
    showToast('Loading more songs...');
}

function loadTrending() {
    // Already loaded from PHP
}
