// DOM elements
const photoInput = document.getElementById('photo');
const photoPreviewContainer = document.getElementById('photoPreviewContainer');
const photoPreview = document.getElementById('photoPreview');
const errorPhoto = document.getElementById('error-photo');

// Maximum file size: 2MB
const MAX_SIZE = 2 * 1024 * 1024;
const ALLOWED_TYPES = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];

let initialPhotoUrl = window.initialPhotoUrl || null;

// Initialize preview on page load if there is an existing photo (for edit)
if (initialPhotoUrl && photoPreview) {
    photoPreview.src = initialPhotoUrl;
    if (photoPreviewContainer) photoPreviewContainer.style.display = 'block';
}

// --- Custom file input label update ---
if (photoInput) {
    const customLabel = document.querySelector('.custom-file-label');
    if (customLabel) {
        photoInput.addEventListener('change', function() {
            const fileName = this.files[0] ? this.files[0].name : 'Choose an image (JPG, PNG, GIF, WEBP, max 2MB)';
            customLabel.textContent = fileName;
        });
    }

    // Photo change handler
    photoInput.addEventListener('change', function() {
        const file = this.files[0];
        errorPhoto.textContent = '';

        if (!file) {
            if (initialPhotoUrl) {
                photoPreview.src = initialPhotoUrl;
                photoPreviewContainer.style.display = 'block';
            } else {
                photoPreviewContainer.style.display = 'none';
                photoPreview.src = '#';
            }
            return;
        }

        if (!ALLOWED_TYPES.includes(file.type)) {
            errorPhoto.textContent = 'Only JPG, PNG, GIF, or WEBP images are allowed.';
            this.value = '';
            return;
        }

        if (file.size > MAX_SIZE) {
            errorPhoto.textContent = 'File size must be less than 2MB.';
            this.value = '';
            return;
        }

        const reader = new FileReader();
        reader.onload = function(e) {
            photoPreview.src = e.target.result;
            photoPreviewContainer.style.display = 'block';
        };
        reader.readAsDataURL(file);
    });
}

// Form submit validation (same as before, but with smooth scroll to first error)
document.getElementById('biodataForm')?.addEventListener('submit', function(e) {
    e.preventDefault();
    clearErrors();

    let isValid = true;

    // ... (all validation code exactly as before)

    // After validation, if valid submit else scroll to first error
    if (isValid) {
        this.submit();
    } else {
        const firstError = document.querySelector('.error:not(:empty)');
        if (firstError) {
            firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
    }
});

// Helper functions (same as before)
function showError(fieldId, message) {
    const errorDiv = document.getElementById(`error-${fieldId}`);
    if (errorDiv) errorDiv.textContent = message;
}

function clearErrors() {
    document.querySelectorAll('.error').forEach(el => el.textContent = '');
}

// Reset handler
const resetBtn = document.querySelector('.btn-reset');
if (resetBtn) {
    resetBtn.addEventListener('click', function(e) {
        setTimeout(() => {
            clearErrors();
            if (initialPhotoUrl) {
                photoPreview.src = initialPhotoUrl;
                photoPreviewContainer.style.display = 'block';
                if (photoInput) photoInput.value = '';
                const customLabel = document.querySelector('.custom-file-label');
                if (customLabel) customLabel.textContent = 'Choose an image (JPG, PNG, GIF, WEBP, max 2MB)';
            } else {
                photoPreviewContainer.style.display = 'none';
                photoPreview.src = '#';
                if (photoInput) photoInput.value = '';
                const customLabel = document.querySelector('.custom-file-label');
                if (customLabel) customLabel.textContent = 'Choose an image (JPG, PNG, GIF, WEBP, max 2MB)';
            }
            if (errorPhoto) errorPhoto.textContent = '';
        }, 10);
    });
}