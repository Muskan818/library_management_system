/**
 * Books Management JavaScript
 * Handles book listing, search, pagination, add, edit, and delete operations
 */

// Get CSRF token from meta tag or hidden input
function getCSRFToken() {
    const metaTag = document.querySelector('meta[name="csrf-token"]');
    if (metaTag) {
        return metaTag.getAttribute('content');
    }
    const hiddenInput = document.getElementById('csrf_token');
    if (hiddenInput) {
        return hiddenInput.value;
    }
    return null;
}

// Global variables
let currentPage = 1;
let currentFilters = {};
let perPage = 12;

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    // Check if we're on the books listing page
    if (document.getElementById('booksGrid')) {
        initializeBooksPage();
    }

    // Check if we're on the add book page
    if (document.getElementById('addBookForm')) {
        initializeAddBookForm();
    }

    // Check if we're on the edit book page
    if (document.getElementById('editBookForm')) {
        initializeEditBookForm();
    }
});

/**
 * Initialize books listing page
 */
function initializeBooksPage() {
    // Load categories first
    loadCategories();

    // Load initial books
    loadBooks();

    // Setup search and filters
    setupSearchFilters();

    // Setup pagination
    setupPagination();
}

/**
 * Load categories from API
 */
async function loadCategories() {
    const searchCategory = document.getElementById('searchCategory');
    if (!searchCategory) return;

    try {
        const response = await fetch('/library_management_system/public/books.php?action=categories');
        const data = await response.json();

        if (data.success && data.data) {
            const categories = data.data;
            
            // Clear existing options except "All Categories"
            searchCategory.innerHTML = '<option value="">All Categories</option>';
            
            // Add category options
            categories.forEach(category => {
                const option = document.createElement('option');
                option.value = category;
                option.textContent = category;
                searchCategory.appendChild(option);
            });
        }
    } catch (error) {
        console.error('Error loading categories:', error);
    }
}

/**
 * Setup search and filter inputs
 */
function setupSearchFilters() {
    const searchTitle = document.getElementById('searchTitle');
    const searchAuthor = document.getElementById('searchAuthor');
    const searchCategory = document.getElementById('searchCategory');
    const searchYear = document.getElementById('searchYear');
    const clearFilters = document.getElementById('clearFilters');

    let searchTimeout;

    // Debounced search for text inputs
    [searchTitle, searchAuthor, searchYear].forEach(input => {
        if (input) {
            input.addEventListener('input', function() {
                clearTimeout(searchTimeout);
                searchTimeout = setTimeout(() => {
                    currentPage = 1;
                    updateFilters();
                    loadBooks();
                }, 500);
            });
        }
    });

    // Immediate filter for category dropdown
    if (searchCategory) {
        searchCategory.addEventListener('change', function() {
            currentPage = 1;
            updateFilters();
            loadBooks();
        });
    }

    // Clear filters
    if (clearFilters) {
        clearFilters.addEventListener('click', function() {
            searchTitle.value = '';
            searchAuthor.value = '';
            searchCategory.value = '';
            searchYear.value = '';
            currentPage = 1;
            currentFilters = {};
            loadBooks();
        });
    }
}

/**
 * Update filters from input fields
 */
function updateFilters() {
    const categoryValue = document.getElementById('searchCategory')?.value || '';
    
    currentFilters = {
        title: document.getElementById('searchTitle')?.value.trim() || '',
        author: document.getElementById('searchAuthor')?.value.trim() || '',
        category: categoryValue.trim() || '',
        publication_year: document.getElementById('searchYear')?.value.trim() || ''
    };

    // Remove empty filters
    Object.keys(currentFilters).forEach(key => {
        if (currentFilters[key] === '') {
            delete currentFilters[key];
        }
    });
}

/**
 * Load books via AJAX
 */
async function loadBooks() {
    const booksGrid = document.getElementById('booksGrid');
    const loadingIndicator = document.getElementById('loadingIndicator');
    const emptyState = document.getElementById('emptyState');
    const pagination = document.getElementById('pagination');

    if (!booksGrid) return;

    // Show loading
    booksGrid.innerHTML = '';
    if (loadingIndicator) loadingIndicator.style.display = 'block';
    if (emptyState) emptyState.style.display = 'none';

    try {
        // Build query string
        const params = new URLSearchParams({
            action: 'index',
            page: currentPage,
            per_page: perPage,
            ...currentFilters
        });

        const response = await fetch(`/library_management_system/public/books.php?${params}`);
        const data = await response.json();

        if (data.success && data.data) {
            const books = data.data.books || [];
            const totalPages = data.data.total_pages || 1;

            // Hide loading
            if (loadingIndicator) loadingIndicator.style.display = 'none';

            if (books.length === 0) {
                if (emptyState) emptyState.style.display = 'block';
                booksGrid.innerHTML = '';
            } else {
                // Render books
                booksGrid.innerHTML = books.map(book => renderBookCard(book)).join('');
                if (emptyState) emptyState.style.display = 'none';
            }

            // Render pagination
            if (pagination) {
                pagination.innerHTML = renderPagination(totalPages, currentPage);
            }
        } else {
            throw new Error(data.message || 'Failed to load books');
        }
    } catch (error) {
        console.error('Error loading books:', error);
        if (loadingIndicator) loadingIndicator.style.display = 'none';
        booksGrid.innerHTML = '<div class="alert alert-error">Error loading books. Please try again.</div>';
    }
}

/**
 * Render book card
 */
function renderBookCard(book) {
    const coverImage = book.cover_image 
        ? `<img src="${escapeHtml(book.cover_image)}" alt="${escapeHtml(book.title)}" class="book-cover">`
        : '<div class="book-cover-placeholder">📚</div>';

    return `
        <div class="book-card" data-book-id="${book.book_id}">
            <div class="book-cover-container">
                ${coverImage}
            </div>
            <div class="book-info">
                <h3 class="book-title">${escapeHtml(book.title)}</h3>
                <p class="book-author">by ${escapeHtml(book.author)}</p>
                <div class="book-meta">
                    <span class="book-isbn">ISBN: ${escapeHtml(book.isbn || 'N/A')}</span>
                    ${book.category ? `<span class="book-category">${escapeHtml(book.category)}</span>` : ''}
                    ${book.publication_year ? `<span class="book-year">${book.publication_year}</span>` : ''}
                </div>
                <div class="book-copies">
                    <span class="copies-info">Available: ${book.available_copies} / ${book.total_copies}</span>
                </div>
                <div class="book-actions">
                    <a href="/library_management_system/public/edit-book.php?id=${book.book_id}" class="btn btn-sm btn-primary">Edit</a>
                    <button class="btn btn-sm btn-danger" onclick="deleteBook(${book.book_id})">Delete</button>
                </div>
            </div>
        </div>
    `;
}

/**
 * Render pagination
 */
function renderPagination(totalPages, currentPage) {
    if (totalPages <= 1) return '';

    let html = '<div class="pagination-controls">';

    // Previous button
    if (currentPage > 1) {
        html += `<button class="pagination-btn" onclick="goToPage(${currentPage - 1})">← Previous</button>`;
    }

    // Page numbers
    for (let i = 1; i <= totalPages; i++) {
        if (i === 1 || i === totalPages || (i >= currentPage - 2 && i <= currentPage + 2)) {
            html += `<button class="pagination-btn ${i === currentPage ? 'active' : ''}" onclick="goToPage(${i})">${i}</button>`;
        } else if (i === currentPage - 3 || i === currentPage + 3) {
            html += `<span class="pagination-ellipsis">...</span>`;
        }
    }

    // Next button
    if (currentPage < totalPages) {
        html += `<button class="pagination-btn" onclick="goToPage(${currentPage + 1})">Next →</button>`;
    }

    html += '</div>';
    return html;
}

/**
 * Go to specific page
 */
function goToPage(page) {
    currentPage = page;
    loadBooks();
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

/**
 * Initialize add book form
 */
function initializeAddBookForm() {
    const form = document.getElementById('addBookForm');
    if (!form) return;

    form.addEventListener('submit', async function(e) {
        e.preventDefault();
        await submitBookForm(form, 'create');
    });

    // Validate available copies against total copies
    const totalCopiesInput = document.getElementById('total_copies');
    const availableCopiesInput = document.getElementById('available_copies');

    if (totalCopiesInput && availableCopiesInput) {
        totalCopiesInput.addEventListener('input', function() {
            validateCopies();
        });

        availableCopiesInput.addEventListener('input', function() {
            validateCopies();
        });
    }
}

/**
 * Initialize edit book form
 */
function initializeEditBookForm() {
    const form = document.getElementById('editBookForm');
    if (!form) return;

    form.addEventListener('submit', async function(e) {
        e.preventDefault();
        await submitBookForm(form, 'update');
    });

    // Validate available copies against total copies
    const totalCopiesInput = document.getElementById('total_copies');
    const availableCopiesInput = document.getElementById('available_copies');

    if (totalCopiesInput && availableCopiesInput) {
        totalCopiesInput.addEventListener('input', function() {
            validateCopies();
        });

        availableCopiesInput.addEventListener('input', function() {
            validateCopies();
        });
    }
}

/**
 * Load book data for editing
 */
async function loadBookForEdit(bookId) {
    const loadingIndicator = document.getElementById('loadingIndicator');
    const form = document.getElementById('editBookForm');
    const formError = document.getElementById('formError');

    try {
        const response = await fetch(`/library_management_system/public/books.php?action=show&id=${bookId}`);
        const data = await response.json();

        if (data.success && data.data) {
            const book = data.data;
            
            // Populate form fields
            document.getElementById('book_id').value = book.book_id;
            document.getElementById('isbn').value = book.isbn || '';
            document.getElementById('title').value = book.title || '';
            document.getElementById('author').value = book.author || '';
            document.getElementById('publisher').value = book.publisher || '';
            document.getElementById('category').value = book.category || '';
            document.getElementById('language').value = book.language || '';
            document.getElementById('publication_year').value = book.publication_year || '';
            document.getElementById('edition').value = book.edition || '';
            document.getElementById('pages').value = book.pages || '';
            document.getElementById('description').value = book.description || '';
            document.getElementById('total_copies').value = book.total_copies || 0;
            document.getElementById('available_copies').value = book.available_copies || 0;
            document.getElementById('shelf_location').value = book.shelf_location || '';

            // Set cover image if exists
            if (book.cover_image) {
                const imagePreview = document.getElementById('imagePreview');
                const uploadPlaceholder = document.getElementById('uploadPlaceholder');
                if (imagePreview && uploadPlaceholder) {
                    imagePreview.src = book.cover_image;
                    imagePreview.style.display = 'block';
                    uploadPlaceholder.style.display = 'none';
                }
            }

            // Show form, hide loading
            if (loadingIndicator) loadingIndicator.style.display = 'none';
            if (form) form.style.display = 'block';
        } else {
            throw new Error(data.message || 'Failed to load book');
        }
    } catch (error) {
        console.error('Error loading book:', error);
        if (loadingIndicator) loadingIndicator.style.display = 'none';
        if (formError) {
            formError.textContent = 'Error loading book. Please try again.';
            formError.style.display = 'block';
        }
    }
}

/**
 * Submit book form (add or update)
 */
async function submitBookForm(form, action) {
    const submitBtn = document.getElementById('submitBtn');
    const btnText = submitBtn.querySelector('.btn-text');
    const btnLoader = submitBtn.querySelector('.btn-loader');
    const formError = document.getElementById('formError');
    const formSuccess = document.getElementById('formSuccess');

    // Clear previous messages
    clearFormErrors();
    hideMessage(formError);
    hideMessage(formSuccess);

    // Client-side validation
    if (!validateBookForm(form)) {
        return;
    }

    // Get form data
    const formData = new FormData(form);
    const data = {};
    formData.forEach((value, key) => {
        if (key === 'cover_image') {
            // Skip file input, image is handled separately
            return;
        }
        data[key] = value;
    });

    // Cover image handling:
    // - If user selected a new file (window.__selectedCoverFile), upload it NOW (on submit) and use returned URL
    // - Otherwise, keep existing URL (edit page) if present
    const imagePreview = document.getElementById('imagePreview');
    const existingUrl = (imagePreview && imagePreview.src && !imagePreview.src.includes('data:')) ? imagePreview.src : null;
    const selectedFile = window.__selectedCoverFile || null;

    // Convert numeric fields
    if (data.publication_year) data.publication_year = parseInt(data.publication_year);
    if (data.pages) data.pages = parseInt(data.pages);
    data.total_copies = parseInt(data.total_copies) || 0;
    data.available_copies = parseInt(data.available_copies) || 0;

    // Show loading state
    setFormLoadingState(true);

    try {
        // Upload cover image to Cloudinary only on submit
        if (selectedFile) {
            const uploadedUrl = await uploadCoverImageOnSubmit(selectedFile);
            if (uploadedUrl) {
                data.cover_image = uploadedUrl;
                if (imagePreview) {
                    imagePreview.src = uploadedUrl;
                }
            }
        } else if (existingUrl) {
            data.cover_image = existingUrl;
        }

        // Get CSRF token
        const csrfToken = getCSRFToken();
        if (!csrfToken) {
            showMessage(formError, 'CSRF token missing. Please refresh the page and try again.');
            setFormLoadingState(false);
            return;
        }

        // Add CSRF token to data
        data.csrf_token = csrfToken;

        const url = action === 'create' 
            ? '/library_management_system/public/books.php?action=create'
            : '/library_management_system/public/books.php?action=update';

        const response = await fetch(url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-Token': csrfToken
            },
            body: JSON.stringify(data)
        });

        const result = await response.json();

        if (result.success) {
            showMessage(formSuccess, result.message || 'Book saved successfully!');
            // Clear selected file after success
            window.__selectedCoverFile = null;
            setTimeout(() => {
                window.location.href = '/library_management_system/public/index.php';
            }, 1500);
        } else {
            showFormErrors(result.errors || {});
            showMessage(formError, result.message || 'Failed to save book. Please check the errors.');
        }
    } catch (error) {
        console.error('Error saving book:', error);
        showMessage(formError, 'An error occurred. Please try again.');
    } finally {
        setFormLoadingState(false);
    }
}

/**
 * Upload cover image to Cloudinary on form submit.
 * Returns secure URL.
 */
async function uploadCoverImageOnSubmit(file) {
    const imageError = document.getElementById('imageError');
    const uploadArea = document.getElementById('imageUploadArea');

    if (uploadArea) uploadArea.classList.add('uploading');
    if (imageError) imageError.textContent = '';

    try {
        const formData = new FormData();
        formData.append('image', file);

        const response = await fetch('/library_management_system/public/upload.php', {
            method: 'POST',
            body: formData
        });

        const data = await response.json();
        if (!data.success || !data.url) {
            throw new Error(data.message || 'Upload failed');
        }

        return data.url;
    } catch (err) {
        if (imageError) imageError.textContent = err.message || 'Failed to upload image.';
        throw err;
    } finally {
        if (uploadArea) uploadArea.classList.remove('uploading');
    }
}

/**
 * Validate book form
 */
function validateBookForm(form) {
    let isValid = true;
    clearFormErrors();

    // Required fields
    const requiredFields = ['isbn', 'title', 'author', 'total_copies', 'available_copies'];
    requiredFields.forEach(fieldId => {
        const field = document.getElementById(fieldId);
        if (field && !field.value.trim()) {
            showFieldError(fieldId, `${getFieldLabel(fieldId)} is required`);
            isValid = false;
        }
    });

    // Validate copies
    if (!validateCopies()) {
        isValid = false;
    }

    return isValid;
}

/**
 * Validate copies (available <= total)
 */
function validateCopies() {
    const totalCopies = parseInt(document.getElementById('total_copies')?.value || 0);
    const availableCopies = parseInt(document.getElementById('available_copies')?.value || 0);
    const errorElement = document.getElementById('availableCopiesError');

    if (availableCopies > totalCopies) {
        if (errorElement) {
            errorElement.textContent = 'Available copies cannot exceed total copies';
        }
        return false;
    } else {
        if (errorElement) {
            errorElement.textContent = '';
        }
        return true;
    }
}

/**
 * Delete book
 */
async function deleteBook(bookId) {
    if (!confirm('Are you sure you want to delete this book? This action cannot be undone.')) {
        return;
    }

    // Get CSRF token
    const csrfToken = getCSRFToken();
    if (!csrfToken) {
        alert('CSRF token missing. Please refresh the page and try again.');
        return;
    }

    try {
        const response = await fetch('/library_management_system/public/books.php?action=delete', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-Token': csrfToken
            },
            body: JSON.stringify({ 
                book_id: bookId,
                csrf_token: csrfToken
            })
        });

        const data = await response.json();

        if (data.success) {
            alert('Book deleted successfully!');
            loadBooks();
        } else {
            alert(data.message || 'Failed to delete book');
        }
    } catch (error) {
        console.error('Error deleting book:', error);
        alert('An error occurred. Please try again.');
    }
}

/**
 * Helper functions
 */
function setFormLoadingState(loading) {
    const submitBtn = document.getElementById('submitBtn');
    const btnText = submitBtn.querySelector('.btn-text');
    const btnLoader = submitBtn.querySelector('.btn-loader');
    
    if (loading) {
        btnText.style.display = 'none';
        btnLoader.style.display = 'inline';
        submitBtn.disabled = true;
    } else {
        btnText.style.display = 'inline';
        btnLoader.style.display = 'none';
        submitBtn.disabled = false;
    }
}

function clearFormErrors() {
    document.querySelectorAll('.error-message').forEach(el => {
        el.textContent = '';
    });
}

function showFormErrors(errors) {
    Object.keys(errors).forEach(field => {
        showFieldError(field, errors[field]);
    });
}

function showFieldError(fieldId, message) {
    const errorElement = document.getElementById(fieldId + 'Error');
    if (errorElement) {
        errorElement.textContent = message;
    }
}

function getFieldLabel(fieldId) {
    const labels = {
        'isbn': 'ISBN',
        'title': 'Title',
        'author': 'Author',
        'total_copies': 'Total copies',
        'available_copies': 'Available copies'
    };
    return labels[fieldId] || fieldId;
}

function showMessage(element, message) {
    if (element) {
        element.textContent = message;
        element.style.display = 'block';
    }
}

function hideMessage(element) {
    if (element) {
        element.style.display = 'none';
    }
}

function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}
