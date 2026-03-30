
document.addEventListener('DOMContentLoaded', function() {
    initializeApp();
});

/**
 * Initialize the application
 */
function initializeApp() {
    initializeAlerts();
    initializeSearch();
    initializeFormHandling();
    initializeKeyboardShortcuts();
    initializeImageHandling();
    initializeScrollEffects();
}

/**
 * Handle alert auto-hiding
 */
function initializeAlerts() {
    const alerts = document.querySelectorAll('.alert:not(.alert-info)');
    alerts.forEach(alert => {
        // Auto-hide alerts after 5 seconds
        setTimeout(() => {
            if (alert.classList.contains('show')) {
                alert.classList.remove('show');
                setTimeout(() => {
                    if (alert.parentNode) {
                        alert.remove();
                    }
                }, 300);
            }
        }, 5000);
        
        // Add close button functionality if not already present
        const closeBtn = alert.querySelector('.btn-close');
        if (closeBtn) {
            closeBtn.addEventListener('click', () => {
                alert.classList.remove('show');
                setTimeout(() => {
                    if (alert.parentNode) {
                        alert.remove();
                    }
                }, 300);
            });
        }
    });
}

/**
 * Enhanced search functionality
 */
function initializeSearch() {
    const searchForm = document.getElementById('searchForm');
    const searchInput = document.getElementById('searchInput');
    const searchBtn = document.getElementById('searchBtn');
    
    if (!searchForm || !searchInput || !searchBtn) return;
    
    // Handle search form submission
    searchForm.addEventListener('submit', function(e) {
        const searchTerm = searchInput.value.trim();
        
        // If search is empty, redirect to clear search
        if (searchTerm === '') {
            e.preventDefault();
            clearSearch();
            return;
        }
        
        // Show loading state
        showSearchLoading(searchBtn);
    });
    
    // Real-time search handling
    let searchTimeout;
    searchInput.addEventListener('input', function() {
        clearTimeout(searchTimeout);
        const searchTerm = this.value.trim();
        
        // Clear search if input is empty and we're currently searching
        if (searchTerm === '' && window.location.search.includes('search=')) {
            searchTimeout = setTimeout(() => {
                clearSearch();
            }, 1000);
        }
    });
    
    // Handle Enter key in search input
    searchInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            searchForm.dispatchEvent(new Event('submit'));
        }
    });
    
    // Focus and scroll to results if coming from a search
    if (window.location.search.includes('search=') || window.location.search.includes('filter=')) {
        handleSearchResults();
    }
}

/**
 * Show loading state for search button
 */
// function showSearchLoading(button) {
//     const originalContent = button.innerHTML;
//     button.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
//     button.disabled = true;
    
//     // Re-enable button after timeout as fallback
//     setTimeout(() => {
//         button.innerHTML = originalContent;
//         button.disabled = false;
//     }, 3000);
// }

/**
 * Clear search and redirect appropriately
 */
function clearSearch() {
    const currentFilter = new URLSearchParams(window.location.search).get('filter');
    if (currentFilter) {
        window.location.href = '?filter=' + encodeURIComponent(currentFilter);
    } else {
        window.location.href = 'index.php';
    }
}

/**
 * Handle search results display
 */
function handleSearchResults() {
    const moviesGrid = document.getElementById('moviesGrid');
    const searchInput = document.getElementById('searchInput');
    
    // Smooth scroll to results
    if (moviesGrid) {
        setTimeout(() => {
            moviesGrid.scrollIntoView({ 
                behavior: 'smooth', 
                block: 'start',
                inline: 'nearest'
            });
        }, 100);
    }
    
    // Focus search input if coming from a search
    if (window.location.search.includes('search=') && searchInput) {
        setTimeout(() => {
            searchInput.focus();
            // Move cursor to end of input
            searchInput.setSelectionRange(searchInput.value.length, searchInput.value.length);
        }, 200);
    }
}

/**
 * Handle form submissions (excluding search forms)
 */
function initializeFormHandling() {
    // Add loading state only to form submit buttons (not search buttons)
    const formSubmitButtons = document.querySelectorAll('form:not(#searchForm):not(#filterForm) button[type="submit"]');
    
    formSubmitButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            // Don't add loading state if form is invalid
            const form = this.closest('form');
            if (form && !form.checkValidity()) {
                return;
            }
            
            showFormLoading(this);
        });
    });
    
    // Handle file input changes for image preview
    const fileInputs = document.querySelectorAll('input[type="file"]');
    fileInputs.forEach(input => {
        input.addEventListener('change', handleFileInputChange);
    });
}

/**
 * Show loading state for form buttons
 */
// function showFormLoading(button) {
//     const originalContent = button.innerHTML;
//     const loadingText = getLoadingText(button);
    
//     button.innerHTML = `<i class="fas fa-spinner fa-spin me-2"></i>${loadingText}`;
//     button.disabled = true;
    
//     // Re-enable after timeout as fallback
//     setTimeout(() => {
//         button.innerHTML = originalContent;
//         button.disabled = false;
//     }, 10000);
// }

/**
 * Get appropriate loading text based on button content
 */
// function getLoadingText(button) {
//     const text = button.textContent.toLowerCase();
//     if (text.includes('add')) return 'Adding...';
//     if (text.includes('update') || text.includes('edit')) return 'Updating...';
//     if (text.includes('delete')) return 'Deleting...';
//     if (text.includes('save')) return 'Saving...';
//     return 'Processing...';
// }

/**
 * Handle file input changes for image preview
 */
function handleFileInputChange(e) {
    const file = e.target.files[0];
    const preview = document.getElementById('imagePreview');
    const previewImg = document.getElementById('previewImg');
    
    if (file && preview && previewImg) {
        // Validate file type
        const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
        if (!allowedTypes.includes(file.type)) {
            showAlert('Invalid file type. Please select a JPG, PNG, or GIF image.', 'danger');
            e.target.value = '';
            return;
        }
        
        // Validate file size (5MB)
        
        
        // Show preview
        const reader = new FileReader();
        reader.onload = function(e) {
            previewImg.src = e.target.result;
            preview.classList.remove('d-none');
            
            // Add fade-in animation
            preview.style.opacity = '0';
            setTimeout(() => {
                preview.style.transition = 'opacity 0.3s ease-in-out';
                preview.style.opacity = '1';
            }, 10);
        };
        reader.readAsDataURL(file);
        
        // Hide remove checkbox if present
        const removeCheckbox = document.getElementById('remove_image');
        if (removeCheckbox) {
            removeCheckbox.checked = false;
        }
    } else {
        clearImagePreview();
    }
}

/**
 * Clear image preview
 */
function clearImagePreview() {
    const imageInput = document.getElementById('image');
    const preview = document.getElementById('imagePreview');
    const previewImg = document.getElementById('previewImg');
    
    if (imageInput) imageInput.value = '';
    if (preview) preview.classList.add('d-none');
    if (previewImg) previewImg.src = '';
}

/**
 * Initialize keyboard shortcuts
 */


/**
 * Handle escape key functionality
 */


/**
 * Initialize image handling effects
 */



/**
 * Show alert message
 */
function showAlert(message, type = 'info') {
    const alertContainer = document.querySelector('.container .row .col-12');
    if (!alertContainer) return;
    
    const alert = document.createElement('div');
    alert.className = `alert alert-${type} alert-dismissible fade show`;
    alert.innerHTML = `
        <i class="fas fa-${getAlertIcon(type)} me-2"></i>
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    
    // Insert after the title
    const title = alertContainer.querySelector('h1');
    if (title) {
        title.insertAdjacentElement('afterend', alert);
    } else {
        alertContainer.insertBefore(alert, alertContainer.firstChild);
    }
    
    // Auto-hide after 5 seconds
    setTimeout(() => {
        if (alert.parentNode) {
            alert.classList.remove('show');
            setTimeout(() => {
                if (alert.parentNode) {
                    alert.remove();
                }
            }, 300);
        }
    }, 3000);
}

/**
 * Get appropriate icon for alert type
 */
function getAlertIcon(type) {
    const icons = {
        'success': 'check-circle',
        'danger': 'exclamation-triangle',
        'warning': 'exclamation-circle',
        'info': 'info-circle'
    };
    return icons[type] || 'info-circle';
}

/**
 * Utility function to debounce function calls
 */
function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}

/**
 * Utility function to throttle function calls
 */
function throttle(func, limit) {
    let inThrottle;
    return function() {
        const args = arguments;
        const context = this;
        if (!inThrottle) {
            func.apply(context, args);
            inThrottle = true;
            setTimeout(() => inThrottle = false, limit);
        }
    }
}

// Make functions available globally for inline event handlers
window.clearImagePreview = clearImagePreview;
window.showAlert = showAlert;

// Export functions for potential module use
if (typeof module !== 'undefined' && module.exports) {
    module.exports = {
        initializeApp,
        clearImagePreview,
        showAlert,
        debounce,
        throttle
    };
}