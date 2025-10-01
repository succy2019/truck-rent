// Document ready function
document.addEventListener('DOMContentLoaded', function() {
    // Initialize tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });

    // Initialize popovers
    var popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'));
    var popoverList = popoverTriggerList.map(function (popoverTriggerEl) {
        return new bootstrap.Popover(popoverTriggerEl);
    });

    // Auto-hide flash messages after 5 seconds
    setTimeout(function() {
        var alerts = document.querySelectorAll('.alert');
        alerts.forEach(function(alert) {
            var bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        });
    }, 5000);

    // Vehicle image gallery functionality
    initializeVehicleGallery();

    // Form validation
    initializeFormValidation();

    // Search functionality
    initializeSearch();

    // Date picker for rental forms
    initializeDatePickers();

    // Image upload preview
    initializeImageUpload();
});

// Vehicle image gallery
function initializeVehicleGallery() {
    const thumbnails = document.querySelectorAll('.vehicle-thumbnails img');
    const mainImage = document.querySelector('.vehicle-main-image');

    if (thumbnails.length > 0 && mainImage) {
        thumbnails.forEach(function(thumbnail) {
            thumbnail.addEventListener('click', function() {
                const tempSrc = mainImage.src;
                mainImage.src = this.src;
                this.src = tempSrc;
            });
        });
    }
}

// Form validation
function initializeFormValidation() {
    const forms = document.querySelectorAll('.needs-validation');
    
    forms.forEach(function(form) {
        form.addEventListener('submit', function(event) {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }
            form.classList.add('was-validated');
        });
    });

    // Real-time password validation
    const passwordInputs = document.querySelectorAll('input[type="password"]');
    passwordInputs.forEach(function(input) {
        input.addEventListener('input', function() {
            validatePassword(this);
        });
    });

    // Email validation
    const emailInputs = document.querySelectorAll('input[type="email"]');
    emailInputs.forEach(function(input) {
        input.addEventListener('blur', function() {
            validateEmail(this);
        });
    });
}

// Password validation
function validatePassword(input) {
    const password = input.value;
    const minLength = 8;
    const hasUpperCase = /[A-Z]/.test(password);
    const hasLowerCase = /[a-z]/.test(password);
    const hasNumbers = /\d/.test(password);
    const hasSpecialChar = /[!@#$%^&*(),.?":{}|<>]/.test(password);

    let feedback = '';
    if (password.length < minLength) {
        feedback += 'Password must be at least 8 characters long. ';
    }
    if (!hasUpperCase) {
        feedback += 'Password must contain at least one uppercase letter. ';
    }
    if (!hasLowerCase) {
        feedback += 'Password must contain at least one lowercase letter. ';
    }
    if (!hasNumbers) {
        feedback += 'Password must contain at least one number. ';
    }
    if (!hasSpecialChar) {
        feedback += 'Password must contain at least one special character. ';
    }

    const feedbackElement = document.getElementById(input.id + '-feedback');
    if (feedbackElement) {
        feedbackElement.textContent = feedback;
        if (password.length > 0 && feedback === '') {
            input.setCustomValidity('');
            feedbackElement.textContent = 'Password is strong!';
            feedbackElement.style.color = 'green';
        } else if (password.length > 0) {
            input.setCustomValidity(feedback);
            feedbackElement.style.color = 'red';
        } else {
            input.setCustomValidity('');
            feedbackElement.textContent = '';
        }
    }
}

// Email validation
function validateEmail(input) {
    const email = input.value;
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    
    if (email.length > 0 && !emailRegex.test(email)) {
        input.setCustomValidity('Please enter a valid email address.');
    } else {
        input.setCustomValidity('');
    }
}

// Search functionality
function initializeSearch() {
    const searchForm = document.querySelector('.search-bar form');
    if (searchForm) {
        searchForm.addEventListener('submit', function(event) {
            const searchInput = this.querySelector('input[name="query"]');
            if (searchInput.value.trim().length < 2) {
                event.preventDefault();
                alert('Please enter at least 2 characters for search.');
            }
        });
    }

    // Live search for admin panels
    const liveSearchInputs = document.querySelectorAll('.live-search');
    liveSearchInputs.forEach(function(input) {
        input.addEventListener('input', function() {
            performLiveSearch(this);
        });
    });
}

// Live search functionality
function performLiveSearch(input) {
    const searchTerm = input.value.toLowerCase();
    const targetTable = document.querySelector(input.dataset.target);
    
    if (targetTable) {
        const rows = targetTable.querySelectorAll('tbody tr');
        rows.forEach(function(row) {
            const text = row.textContent.toLowerCase();
            if (text.includes(searchTerm)) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    }
}

// Date picker initialization
function initializeDatePickers() {
    const dateInputs = document.querySelectorAll('input[type="date"]');
    const today = new Date().toISOString().split('T')[0];
    
    dateInputs.forEach(function(input) {
        // Set minimum date to today
        input.min = today;
        
        // Validate date range for rental forms
        if (input.name === 'start_date' || input.name === 'end_date') {
            input.addEventListener('change', function() {
                validateDateRange(this);
            });
        }
    });
}

// Date range validation
function validateDateRange(input) {
    const form = input.form;
    const startDateInput = form.querySelector('input[name="start_date"]');
    const endDateInput = form.querySelector('input[name="end_date"]');
    
    if (startDateInput && endDateInput) {
        const startDate = new Date(startDateInput.value);
        const endDate = new Date(endDateInput.value);
        
        if (startDate && endDate && startDate >= endDate) {
            if (input.name === 'end_date') {
                input.setCustomValidity('End date must be after start date.');
            } else {
                endDateInput.setCustomValidity('End date must be after start date.');
            }
        } else {
            input.setCustomValidity('');
            endDateInput.setCustomValidity('');
        }
    }
}

// Image upload preview
function initializeImageUpload() {
    const imageInputs = document.querySelectorAll('input[type="file"].image-upload');
    
    imageInputs.forEach(function(input) {
        input.addEventListener('change', function() {
            previewImage(this);
        });
    });
}

// Image preview functionality
function previewImage(input) {
    const preview = document.getElementById(input.id + '-preview');
    
    if (preview && input.files && input.files[0]) {
        const reader = new FileReader();
        
        reader.onload = function(e) {
            preview.src = e.target.result;
            preview.style.display = 'block';
        };
        
        reader.readAsDataURL(input.files[0]);
    }
}

// Utility functions
function showLoadingSpinner(button) {
    const originalText = button.innerHTML;
    button.disabled = true;
    button.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Loading...';
    button.dataset.originalText = originalText;
}

function hideLoadingSpinner(button) {
    button.disabled = false;
    button.innerHTML = button.dataset.originalText || button.innerHTML;
}

function confirmAction(message) {
    return confirm(message || 'Are you sure you want to perform this action?');
}

function formatCurrency(amount) {
    return new Intl.NumberFormat('en-US', {
        style: 'currency',
        currency: 'USD'
    }).format(amount);
}

function formatDate(dateString) {
    const options = { year: 'numeric', month: 'long', day: 'numeric' };
    return new Date(dateString).toLocaleDateString(undefined, options);
}

// AJAX helper functions
function makeRequest(url, method = 'GET', data = null) {
    const options = {
        method: method,
        headers: {
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        }
    };

    if (data && (method === 'POST' || method === 'PUT')) {
        options.body = JSON.stringify(data);
    }

    return fetch(url, options)
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            return response.json();
        })
        .catch(error => {
            console.error('Error:', error);
            throw error;
        });
}

// Vehicle comparison functionality
function compareVehicles() {
    const checkboxes = document.querySelectorAll('input[name="compare_vehicle"]:checked');
    
    if (checkboxes.length < 2) {
        alert('Please select at least 2 vehicles to compare.');
        return;
    }
    
    const vehicleIds = Array.from(checkboxes).map(cb => cb.value);
    const url = 'compare.php?vehicles=' + vehicleIds.join(',');
    window.location.href = url;
}

// Rating system
function initializeRating() {
    const ratingInputs = document.querySelectorAll('.rating-input input[type="radio"]');
    
    ratingInputs.forEach(function(input) {
        input.addEventListener('change', function() {
            updateStarDisplay(this);
        });
    });
}

function updateStarDisplay(selectedInput) {
    const ratingGroup = selectedInput.closest('.rating-input');
    const stars = ratingGroup.querySelectorAll('.star');
    const selectedRating = parseInt(selectedInput.value);
    
    stars.forEach(function(star, index) {
        if (index < selectedRating) {
            star.classList.add('filled');
        } else {
            star.classList.remove('filled');
        }
    });
}

// Print functionality
function printPage() {
    window.print();
}

// Share functionality
function sharePage() {
    if (navigator.share) {
        navigator.share({
            title: document.title,
            url: window.location.href
        });
    } else {
        // Fallback: copy to clipboard
        navigator.clipboard.writeText(window.location.href).then(function() {
            alert('Link copied to clipboard!');
        });
    }
}

// Responsive navigation
function initializeResponsiveNav() {
    const navbarToggler = document.querySelector('.navbar-toggler');
    const navbarCollapse = document.querySelector('.navbar-collapse');
    
    if (navbarToggler && navbarCollapse) {
        // Close navbar when clicking outside
        document.addEventListener('click', function(event) {
            const isClickInside = navbarCollapse.contains(event.target) || navbarToggler.contains(event.target);
            
            if (!isClickInside && navbarCollapse.classList.contains('show')) {
                navbarToggler.click();
            }
        });
    }
}

// Initialize responsive navigation
initializeResponsiveNav();

// Export functions for global use
window.showLoadingSpinner = showLoadingSpinner;
window.hideLoadingSpinner = hideLoadingSpinner;
window.confirmAction = confirmAction;
window.formatCurrency = formatCurrency;
window.formatDate = formatDate;
window.makeRequest = makeRequest;
window.compareVehicles = compareVehicles;
window.printPage = printPage;
window.sharePage = sharePage;
