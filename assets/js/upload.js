/**
 * Image Upload JavaScript
 * Handles drag & drop and file selection for cover image preview.
 * Upload to Cloudinary is performed on form submit (see books.js) per requirement.
 */

document.addEventListener('DOMContentLoaded', function() {
    initializeImageUpload();
});

// Selected cover file to be uploaded on submit (used by books.js)
window.__selectedCoverFile = null;

/**
 * Initialize image upload functionality
 */
function initializeImageUpload() {
    const uploadArea = document.getElementById('imageUploadArea');
    const fileInput = document.getElementById('cover_image');
    const imagePreview = document.getElementById('imagePreview');
    const uploadPlaceholder = document.querySelector('.upload-placeholder');

    if (!uploadArea || !fileInput) return;

    // Click to upload
    uploadArea.addEventListener('click', function(e) {
        if (e.target !== fileInput) {
            fileInput.click();
        }
    });

    // File input change
    fileInput.addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            handleFileSelect(file);
        }
    });

    // Drag and drop
    uploadArea.addEventListener('dragover', function(e) {
        e.preventDefault();
        uploadArea.classList.add('drag-over');
    });

    uploadArea.addEventListener('dragleave', function(e) {
        e.preventDefault();
        uploadArea.classList.remove('drag-over');
    });

    uploadArea.addEventListener('drop', function(e) {
        e.preventDefault();
        uploadArea.classList.remove('drag-over');

        const file = e.dataTransfer.files[0];
        if (file) {
            handleFileSelect(file);
        }
    });
}

/**
 * Handle file selection
 */
async function handleFileSelect(file) {
    const imageError = document.getElementById('imageError');
    const imagePreview = document.getElementById('imagePreview');
    const uploadPlaceholder = document.querySelector('.upload-placeholder');

    // Validate file type
    if (!file.type.startsWith('image/')) {
        if (imageError) {
            imageError.textContent = 'Please select an image file';
        }
        return;
    }

    // Validate file size (5MB)
    if (file.size > 5 * 1024 * 1024) {
        if (imageError) {
            imageError.textContent = 'File size must be less than 5MB';
        }
        return;
    }

    // Clear error
    if (imageError) {
        imageError.textContent = '';
    }

    // Show preview immediately
    const reader = new FileReader();
    reader.onload = function(e) {
        if (imagePreview) {
            imagePreview.src = e.target.result;
            imagePreview.style.display = 'block';
        }
        if (uploadPlaceholder) {
            uploadPlaceholder.style.display = 'none';
        }
    };
    reader.readAsDataURL(file);

    // Store file for upload on submit
    window.__selectedCoverFile = file;
}
