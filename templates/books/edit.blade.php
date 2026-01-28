@extends('layouts.main')

@section('title', 'Edit Book - Library Management System')

@section('content')
<div class="book-form-page">
    <div class="page-header">
        <h2>Edit Book</h2>
        <a href="/library_management_system/public/index.php" class="btn btn-secondary">← Back to Books</a>
    </div>

    <div class="form-card">
        <div class="loading-indicator" id="loadingIndicator">
            <div class="spinner"></div>
            <p>Loading book details...</p>
        </div>

        <form id="editBookForm" class="book-form" style="display: none;">
            <input type="hidden" id="book_id" name="book_id">
            <input type="hidden" name="csrf_token" id="csrf_token" value="{{ $csrf_token ?? '' }}">

            <div class="form-row">
                <div class="form-group">
                    <label for="isbn" class="form-label">ISBN <span class="required">*</span></label>
                    <input 
                        type="text" 
                        id="isbn" 
                        name="isbn" 
                        class="form-control" 
                        placeholder="Enter ISBN (max 20 characters)"
                        required
                        maxlength="20"
                    >
                    <span class="error-message" id="isbnError"></span>
                </div>

                <div class="form-group">
                    <label for="title" class="form-label">Title <span class="required">*</span></label>
                    <input 
                        type="text" 
                        id="title" 
                        name="title" 
                        class="form-control" 
                        placeholder="Enter book title"
                        required
                    >
                    <span class="error-message" id="titleError"></span>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="author" class="form-label">Author <span class="required">*</span></label>
                    <input 
                        type="text" 
                        id="author" 
                        name="author" 
                        class="form-control" 
                        placeholder="Enter author name"
                        required
                    >
                    <span class="error-message" id="authorError"></span>
                </div>

                <div class="form-group">
                    <label for="publisher" class="form-label">Publisher</label>
                    <input 
                        type="text" 
                        id="publisher" 
                        name="publisher" 
                        class="form-control" 
                        placeholder="Enter publisher"
                    >
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="category" class="form-label">Category</label>
                    <input 
                        type="text" 
                        id="category" 
                        name="category" 
                        class="form-control" 
                        placeholder="e.g., Fiction, Science, History"
                    >
                </div>

                <div class="form-group">
                    <label for="language" class="form-label">Language</label>
                    <input 
                        type="text" 
                        id="language" 
                        name="language" 
                        class="form-control" 
                        placeholder="e.g., English, Spanish"
                    >
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="publication_year" class="form-label">Publication Year</label>
                    <input 
                        type="number" 
                        id="publication_year" 
                        name="publication_year" 
                        class="form-control" 
                        placeholder="YYYY"
                        min="1900"
                        max="2100"
                    >
                </div>

                <div class="form-group">
                    <label for="edition" class="form-label">Edition</label>
                    <input 
                        type="text" 
                        id="edition" 
                        name="edition" 
                        class="form-control" 
                        placeholder="e.g., 1st, 2nd, Revised"
                    >
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="pages" class="form-label">Pages</label>
                    <input 
                        type="number" 
                        id="pages" 
                        name="pages" 
                        class="form-control" 
                        placeholder="Number of pages"
                        min="1"
                    >
                </div>

                <div class="form-group">
                    <label for="shelf_location" class="form-label">Shelf Location</label>
                    <input 
                        type="text" 
                        id="shelf_location" 
                        name="shelf_location" 
                        class="form-control" 
                        placeholder="e.g., A-12, B-05"
                    >
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="total_copies" class="form-label">Total Copies <span class="required">*</span></label>
                    <input 
                        type="number" 
                        id="total_copies" 
                        name="total_copies" 
                        class="form-control" 
                        placeholder="Total number of copies"
                        required
                        min="0"
                    >
                    <span class="error-message" id="totalCopiesError"></span>
                </div>

                <div class="form-group">
                    <label for="available_copies" class="form-label">Available Copies <span class="required">*</span></label>
                    <input 
                        type="number" 
                        id="available_copies" 
                        name="available_copies" 
                        class="form-control" 
                        placeholder="Available number of copies"
                        required
                        min="0"
                    >
                    <span class="error-message" id="availableCopiesError"></span>
                </div>
            </div>

            <div class="form-group">
                <label for="description" class="form-label">Description</label>
                <textarea 
                    id="description" 
                    name="description" 
                    class="form-control" 
                    rows="4"
                    placeholder="Enter book description..."
                ></textarea>
            </div>

            <div class="form-group">
                <label for="cover_image" class="form-label">Cover Image</label>
                <div class="image-upload-container">
                    <div class="image-upload-area" id="imageUploadArea">
                        <input 
                            type="file" 
                            id="cover_image" 
                            name="cover_image" 
                            accept="image/*"
                            style="display: none;"
                        >
                        <div class="upload-placeholder" id="uploadPlaceholder">
                            <span class="upload-icon">📷</span>
                            <p>Click to upload or drag and drop</p>
                            <p class="upload-hint">PNG, JPG, GIF up to 5MB</p>
                        </div>
                        <img id="imagePreview" class="image-preview" style="display: none;">
                    </div>
                    <span class="error-message" id="imageError"></span>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary" id="submitBtn">
                    <span class="btn-text">Update Book</span>
                    <span class="btn-loader" style="display: none;">Saving...</span>
                </button>
                <a href="/library_management_system/public/index.php" class="btn btn-secondary">Cancel</a>
            </div>

            <div class="alert alert-error" id="formError" style="display: none;"></div>
            <div class="alert alert-success" id="formSuccess" style="display: none;"></div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script src="/library_management_system/assets/js/upload.js"></script>
<script src="/library_management_system/assets/js/books.js"></script>
<script>
    // Load book data on page load
    document.addEventListener('DOMContentLoaded', function() {
        const bookId = new URLSearchParams(window.location.search).get('id');
        if (bookId) {
            loadBookForEdit(bookId);
        }
    });
</script>
@endpush
