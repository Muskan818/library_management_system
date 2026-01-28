@extends('layouts.main')

@section('title', 'Books - Library Management System')

@section('content')
<div class="books-page">
    <div class="page-header">
        <h2>Book Collection</h2>
        <a href="/library_management_system/public/add-book.php" class="btn btn-primary">
            Add New Book
        </a>
    </div>

    <!-- Search and Filters -->
    <div class="search-filters">
        <div class="search-box">
            <input 
                type="text" 
                id="searchTitle" 
                class="form-control" 
                placeholder="Search by title..."
            >
        </div>
        <div class="filter-group">
            <input 
                type="text" 
                id="searchAuthor" 
                class="form-control" 
                placeholder="Author..."
            >
            <select 
                id="searchCategory" 
                class="form-control"
            >
                <option value="">All Categories</option>
                <!-- Categories will be loaded here via AJAX -->
            </select>
            <input 
                type="number" 
                id="searchYear" 
                class="form-control" 
                placeholder="Year..."
                min="1900"
                max="2100"
            >
            <button class="btn btn-secondary" id="clearFilters">Clear</button>
        </div>
    </div>

    <!-- Loading Indicator -->
    <div class="loading-indicator" id="loadingIndicator" style="display: none;">
        <div class="spinner"></div>
        <p>Loading books...</p>
    </div>

    <!-- Books Grid -->
    <div class="books-grid" id="booksGrid">
        <!-- Books will be loaded here via AJAX -->
    </div>

    <!-- Pagination -->
    <div class="pagination" id="pagination">
        <!-- Pagination will be generated here -->
    </div>

    <!-- Empty State -->
    <div class="empty-state" id="emptyState" style="display: none;">
        <p>No books found. Try adjusting your search filters.</p>
    </div>
</div>
@endsection

@push('scripts')
<script src="/library_management_system/assets/js/books.js"></script>
@endpush
