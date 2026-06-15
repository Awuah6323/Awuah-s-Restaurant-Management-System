// Wait for the DOM to be fully loaded
document.addEventListener('DOMContentLoaded', function() {
    console.log('JavaScript is working!');

    // Example of enhancing functionality
    initializePageFeatures();
});

/**
 * Initialize page features and add event listeners
 */
function initializePageFeatures() {
    // Example: Add a click event listener to all buttons
    document.querySelectorAll('button').forEach(button => {
        button.addEventListener('click', function() {
            console.log('Button clicked:', this.innerText);
        });
    });

    // Example: Initialize Bootstrap tooltips if needed
    if (typeof bootstrap !== 'undefined') {
        const tooltips = document.querySelectorAll('[data-toggle="tooltip"]');
        tooltips.forEach(tooltip => new bootstrap.Tooltip(tooltip));
    }
}

/**
 * Utility function to log errors
 * @param {Error} error - The error object
 */
function logError(error) {
    console.error('An error occurred:', error.message);
}

/**
 * Utility function to create and show alert messages
 * @param {string} message - The alert message
 * @param {string} type - The type of alert (e.g., 'success', 'danger')
 */
function showAlert(message, type = 'info') {
    const alert = document.createElement('div');
    alert.className = `alert alert-${type}`;
    alert.role = 'alert';
    alert.innerText = message;

    // Append the alert to the body or a specific container
    document.body.appendChild(alert);

    // Auto-dismiss after 5 seconds
    setTimeout(() => {
        alert.remove();
    }, 5000);
}
