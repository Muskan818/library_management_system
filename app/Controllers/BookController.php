<?php
/**
 * Book Controller
 * Handles book CRUD operations via AJAX
 */

namespace App\Controllers;

use App\Models\Book;
use App\Helpers\CSRF;

class BookController
{
    private $bookModel;
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
        $this->bookModel = new Book($pdo);
    }

    /**
     * Validate CSRF token for state-changing operations
     * @return bool
     */
    private function validateCSRF()
    {
        return CSRF::validate();
    }

    /**
     * Get all books with pagination and filters
     */
    public function index()
    {
        header('Content-Type: application/json');
        
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $perPage = isset($_GET['per_page']) ? (int)$_GET['per_page'] : 10;
        
        // Sanitize filters
        $filters = [
            'title' => isset($_GET['title']) ? trim($_GET['title']) : '',
            'author' => isset($_GET['author']) ? trim($_GET['author']) : '',
            'category' => isset($_GET['category']) ? trim($_GET['category']) : '',
            'publication_year' => isset($_GET['publication_year']) ? trim($_GET['publication_year']) : ''
        ];

        // Remove empty filters
        $filters = array_filter($filters, function($value) {
            return $value !== '';
        });

        try {
            $result = $this->bookModel->getAll($page, $perPage, $filters);
            echo json_encode([
                'success' => true,
                'data' => $result
            ]);
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'message' => 'Error fetching books: ' . htmlspecialchars($e->getMessage())
            ]);
        }
    }

    /**
     * Get single book by ID
     */
    public function show()
    {
        header('Content-Type: application/json');
        
        $bookId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        
        if ($bookId <= 0) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Invalid book ID']);
            return;
        }

        try {
            $book = $this->bookModel->findById($bookId);
            
            if (!$book) {
                http_response_code(404);
                echo json_encode(['success' => false, 'message' => 'Book not found']);
                return;
            }

            echo json_encode([
                'success' => true,
                'data' => $book
            ]);
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'message' => 'Error fetching book: ' . htmlspecialchars($e->getMessage())
            ]);
        }
    }

    /**
     * Create new book
     */
    public function create()
    {
        header('Content-Type: application/json');
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['success' => false, 'message' => 'Method not allowed']);
            return;
        }

        // Validate CSRF token
        if (!$this->validateCSRF()) {
            http_response_code(403);
            echo json_encode(['success' => false, 'message' => 'Invalid CSRF token. Please refresh the page and try again.']);
            return;
        }

        $input = json_decode(file_get_contents('php://input'), true);
        
        // Validate required fields
        $errors = $this->validateBookData($input);
        if (!empty($errors)) {
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $errors
            ]);
            return;
        }

        try {
            $bookData = [
                'isbn' => trim($input['isbn']),
                'title' => trim($input['title']),
                'author' => trim($input['author']),
                'publisher' => isset($input['publisher']) ? trim($input['publisher']) : null,
                'category' => isset($input['category']) ? trim($input['category']) : null,
                'language' => isset($input['language']) ? trim($input['language']) : null,
                'publication_year' => isset($input['publication_year']) ? (int)$input['publication_year'] : null,
                'edition' => isset($input['edition']) ? trim($input['edition']) : null,
                'pages' => isset($input['pages']) ? (int)$input['pages'] : null,
                'description' => isset($input['description']) ? trim($input['description']) : null,
                'cover_image' => isset($input['cover_image']) ? trim($input['cover_image']) : null,
                'total_copies' => (int)$input['total_copies'],
                'available_copies' => (int)$input['available_copies'],
                'shelf_location' => isset($input['shelf_location']) ? trim($input['shelf_location']) : null,
                'status' => isset($input['status']) ? $input['status'] : 'available'
            ];

            $bookId = $this->bookModel->create($bookData);
            
            if ($bookId) {
                echo json_encode([
                    'success' => true,
                    'message' => 'Book created successfully',
                    'book_id' => $bookId
                ]);
            } else {
                throw new \Exception('Failed to create book');
            }
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'message' => 'Error creating book: ' . htmlspecialchars($e->getMessage())
            ]);
        }
    }

    /**
     * Update book
     */
    public function update()
    {
        header('Content-Type: application/json');
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' && $_SERVER['REQUEST_METHOD'] !== 'PUT') {
            http_response_code(405);
            echo json_encode(['success' => false, 'message' => 'Method not allowed']);
            return;
        }

        // Validate CSRF token
        if (!$this->validateCSRF()) {
            http_response_code(403);
            echo json_encode(['success' => false, 'message' => 'Invalid CSRF token. Please refresh the page and try again.']);
            return;
        }

        $input = json_decode(file_get_contents('php://input'), true);
        $bookId = isset($input['book_id']) ? (int)$input['book_id'] : 0;
        
        if ($bookId <= 0) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Invalid book ID']);
            return;
        }

        // Check if book exists
        $existingBook = $this->bookModel->findById($bookId);
        if (!$existingBook) {
            http_response_code(404);
            echo json_encode(['success' => false, 'message' => 'Book not found']);
            return;
        }

        // Validate required fields
        $errors = $this->validateBookData($input);
        if (!empty($errors)) {
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $errors
            ]);
            return;
        }

        // Check ISBN uniqueness (if changed)
        if (isset($input['isbn']) && $input['isbn'] !== $existingBook['isbn']) {
            $isbnBook = $this->bookModel->findByIsbn($input['isbn']);
            if ($isbnBook) {
                http_response_code(400);
                echo json_encode([
                    'success' => false,
                    'message' => 'ISBN already exists'
                ]);
                return;
            }
        }

        try {
            $bookData = [
                'isbn' => trim($input['isbn']),
                'title' => trim($input['title']),
                'author' => trim($input['author']),
                'publisher' => isset($input['publisher']) ? trim($input['publisher']) : null,
                'category' => isset($input['category']) ? trim($input['category']) : null,
                'language' => isset($input['language']) ? trim($input['language']) : null,
                'publication_year' => isset($input['publication_year']) ? (int)$input['publication_year'] : null,
                'edition' => isset($input['edition']) ? trim($input['edition']) : null,
                'pages' => isset($input['pages']) ? (int)$input['pages'] : null,
                'description' => isset($input['description']) ? trim($input['description']) : null,
                'cover_image' => isset($input['cover_image']) ? trim($input['cover_image']) : $existingBook['cover_image'],
                'total_copies' => (int)$input['total_copies'],
                'available_copies' => (int)$input['available_copies'],
                'shelf_location' => isset($input['shelf_location']) ? trim($input['shelf_location']) : null,
                'status' => isset($input['status']) ? $input['status'] : 'available'
            ];

            $success = $this->bookModel->update($bookId, $bookData);
            
            if ($success) {
                echo json_encode([
                    'success' => true,
                    'message' => 'Book updated successfully'
                ]);
            } else {
                throw new \Exception('Failed to update book');
            }
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'message' => 'Error updating book: ' . htmlspecialchars($e->getMessage())
            ]);
        }
    }

    /**
     * Get distinct categories
     */
    public function getCategories()
    {
        header('Content-Type: application/json');
        
        try {
            $categories = $this->bookModel->getDistinctCategories();
            echo json_encode([
                'success' => true,
                'data' => $categories
            ]);
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'message' => 'Error fetching categories: ' . htmlspecialchars($e->getMessage())
            ]);
        }
    }

    /**
     * Delete book
     */
    public function delete()
    {
        header('Content-Type: application/json');
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' && $_SERVER['REQUEST_METHOD'] !== 'DELETE') {
            http_response_code(405);
            echo json_encode(['success' => false, 'message' => 'Method not allowed']);
            return;
        }

        // Validate CSRF token
        if (!$this->validateCSRF()) {
            http_response_code(403);
            echo json_encode(['success' => false, 'message' => 'Invalid CSRF token. Please refresh the page and try again.']);
            return;
        }

        $input = json_decode(file_get_contents('php://input'), true);
        $bookId = isset($input['book_id']) ? (int)$input['book_id'] : 0;
        
        if ($bookId <= 0) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Invalid book ID']);
            return;
        }

        // Check if book exists
        $book = $this->bookModel->findById($bookId);
        if (!$book) {
            http_response_code(404);
            echo json_encode(['success' => false, 'message' => 'Book not found']);
            return;
        }

        try {
            $success = $this->bookModel->delete($bookId);
            
            if ($success) {
                echo json_encode([
                    'success' => true,
                    'message' => 'Book deleted successfully'
                ]);
            } else {
                throw new \Exception('Failed to delete book');
            }
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'message' => 'Error deleting book: ' . htmlspecialchars($e->getMessage())
            ]);
        }
    }

    /**
     * Validate book data
     * @param array $data
     * @return array Array of error messages
     */
    private function validateBookData($data)
    {
        $errors = [];

        if (empty($data['isbn']) || trim($data['isbn']) === '') {
            $errors['isbn'] = 'ISBN is required';
        }

        if (empty($data['title']) || trim($data['title']) === '') {
            $errors['title'] = 'Title is required';
        }

        if (empty($data['author']) || trim($data['author']) === '') {
            $errors['author'] = 'Author is required';
        }

        if (!isset($data['total_copies']) || (int)$data['total_copies'] < 0) {
            $errors['total_copies'] = 'Total copies must be a positive number';
        }

        if (!isset($data['available_copies']) || (int)$data['available_copies'] < 0) {
            $errors['available_copies'] = 'Available copies must be a positive number';
        }

        if (isset($data['available_copies']) && isset($data['total_copies'])) {
            if ((int)$data['available_copies'] > (int)$data['total_copies']) {
                $errors['available_copies'] = 'Available copies cannot exceed total copies';
            }
        }

        return $errors;
    }
}
