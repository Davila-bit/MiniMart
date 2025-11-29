// Form validation for all forms
document.addEventListener('DOMContentLoaded', function() {
    // Register form validation
    const registerForm = document.getElementById('registerForm');
    if (registerForm) {
        registerForm.addEventListener('submit', function(e) {
            let isValid = true;

            // Clear previous errors
            clearErrors();

            // Validate username
            const username = document.getElementById('username').value.trim();
            if (username.length < 3) {
                showError('usernameError', 'Username must be at least 3 characters');
                isValid = false;
            }

            // Validate email
            const email = document.getElementById('email').value.trim();
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(email)) {
                showError('emailError', 'Please enter a valid email address');
                isValid = false;
            }

            // Validate password
            const password = document.getElementById('password').value;
            if (password.length < 6) {
                showError('passwordError', 'Password must be at least 6 characters');
                isValid = false;
            }

            // Validate confirm password
            const confirmPassword = document.getElementById('confirm_password').value;
            if (password !== confirmPassword) {
                showError('confirmError', 'Passwords do not match');
                isValid = false;
            }

            if (!isValid) {
                e.preventDefault();
            }
        });
    }

    // Login form validation
    const loginForm = document.getElementById('loginForm');
    if (loginForm) {
        loginForm.addEventListener('submit', function(e) {
            let isValid = true;

            // Clear previous errors
            clearErrors();

            // Validate username
            const username = document.getElementById('username').value.trim();
            if (username === '') {
                showError('usernameError', 'Username is required');
                isValid = false;
            }

            // Validate password
            const password = document.getElementById('password').value;
            if (password === '') {
                showError('passwordError', 'Password is required');
                isValid = false;
            }

            if (!isValid) {
                e.preventDefault();
            }
        });
    }

    // Create listing form validation
    const createForm = document.getElementById('createForm');
    if (createForm) {
        createForm.addEventListener('submit', function(e) {
            let isValid = true;

            // Clear previous errors
            clearErrors();

            // Validate title
            const title = document.getElementById('title').value.trim();
            if (title.length < 3) {
                showError('titleError', 'Title must be at least 3 characters');
                isValid = false;
            }

            // Validate description
            const description = document.getElementById('description').value.trim();
            if (description.length < 10) {
                showError('descriptionError', 'Description must be at least 10 characters');
                isValid = false;
            }

            // Validate price
            const price = document.getElementById('price').value;
            if (price === '' || parseFloat(price) < 0) {
                showError('priceError', 'Please enter a valid price');
                isValid = false;
            }

            // Validate photo (optional but check file type if provided)
            const photoInput = document.getElementById('photo');
            if (photoInput.files.length > 0) {
                const file = photoInput.files[0];
                const allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
                if (!allowedTypes.includes(file.type)) {
                    showError('photoError', 'Only image files (JPEG, PNG, GIF, WebP) are allowed');
                    isValid = false;
                }
                if (file.size > 5 * 1024 * 1024) {
                    showError('photoError', 'Image size must be less than 5MB');
                    isValid = false;
                }
            }

            if (!isValid) {
                e.preventDefault();
            }
        });

        // Image preview
        const photoInput = document.getElementById('photo');
        if (photoInput) {
            photoInput.addEventListener('change', function() {
                const preview = document.getElementById('imagePreview');
                preview.innerHTML = '';

                if (this.files && this.files[0]) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        const img = document.createElement('img');
                        img.src = e.target.result;
                        img.style.maxWidth = '300px';
                        img.style.borderRadius = '8px';
                        img.style.boxShadow = '0 3px 10px rgba(0, 0, 0, 0.1)';
                        preview.appendChild(img);
                    };
                    reader.readAsDataURL(this.files[0]);
                }
            });
        }
    }

    // Edit listing form validation
    const editForm = document.getElementById('editForm');
    if (editForm) {
        editForm.addEventListener('submit', function(e) {
            let isValid = true;

            // Clear previous errors
            clearErrors();

            // Validate title
            const title = document.getElementById('title').value.trim();
            if (title.length < 3) {
                showError('titleError', 'Title must be at least 3 characters');
                isValid = false;
            }

            // Validate description
            const description = document.getElementById('description').value.trim();
            if (description.length < 10) {
                showError('descriptionError', 'Description must be at least 10 characters');
                isValid = false;
            }

            // Validate price
            const price = document.getElementById('price').value;
            if (price === '' || parseFloat(price) < 0) {
                showError('priceError', 'Please enter a valid price');
                isValid = false;
            }

            // Validate photo (optional but check file type if provided)
            const photoInput = document.getElementById('photo');
            if (photoInput.files.length > 0) {
                const file = photoInput.files[0];
                const allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
                if (!allowedTypes.includes(file.type)) {
                    showError('photoError', 'Only image files (JPEG, PNG, GIF, WebP) are allowed');
                    isValid = false;
                }
                if (file.size > 5 * 1024 * 1024) {
                    showError('photoError', 'Image size must be less than 5MB');
                    isValid = false;
                }
            }

            if (!isValid) {
                e.preventDefault();
            }
        });

        // Image preview
        const photoInput = document.getElementById('photo');
        if (photoInput) {
            photoInput.addEventListener('change', function() {
                const preview = document.getElementById('imagePreview');
                preview.innerHTML = '';

                if (this.files && this.files[0]) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        const img = document.createElement('img');
                        img.src = e.target.result;
                        img.style.maxWidth = '300px';
                        img.style.borderRadius = '8px';
                        img.style.boxShadow = '0 3px 10px rgba(0, 0, 0, 0.1)';
                        preview.appendChild(img);
                    };
                    reader.readAsDataURL(this.files[0]);
                }
            });
        }
    }
});

// Helper functions
function showError(elementId, message) {
    const errorElement = document.getElementById(elementId);
    if (errorElement) {
        errorElement.textContent = message;
        errorElement.style.display = 'block';
    }
}

function clearErrors() {
    const errorElements = document.querySelectorAll('.error-message');
    errorElements.forEach(element => {
        element.textContent = '';
        element.style.display = 'none';
    });
}
