// This is a general-purpose JavaScript file for the entire application.

document.addEventListener('DOMContentLoaded', function() {
    console.log('Main JS loaded.');

    // You can add site-wide scripts here.
    // For example, handling success/error messages passed in the URL.
    const urlParams = new URLSearchParams(window.location.search);
    const successMessage = urlParams.get('success');
    const errorMessage = urlParams.get('error');

    if (successMessage) {
        displayAlert(successMessage, 'success');
    }
    if (errorMessage) {
        displayAlert(errorMessage, 'danger');
    }
});

function displayAlert(message, type) {
    const alertContainer = document.createElement('div');
    alertContainer.className = `alert alert-${type} alert-dismissible fade show fixed-top m-3`;
    alertContainer.setAttribute('role', 'alert');
    alertContainer.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    `;
    document.body.prepend(alertContainer);

    // Automatically remove the alert after 5 seconds
    setTimeout(() => {
        const bootstrapAlert = new bootstrap.Alert(alertContainer);
        bootstrapAlert.close();
    }, 5000);
}
