<?php
/**
 * Book Model
 * Handles book data operations using PDO prepared statements
 */

namespace App\Models;

use PDO;

class Book
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    /**
     * Get all books with pagination
     * @param int $page Current page number
     * @param int $perPage Items per page
     * @param array $filters Search filters
     * @return array
     */
    public function getAll($page = 1, $perPage = 10, $filters = [])
    {
        $offset = ($page - 1) * $perPage;
        $where = [];
        $params = [];

        // Build WHERE clause based on filters
        if (!empty($filters['title'])) {
            $where[] = "title LIKE :title";
            $params['title'] = '%' . $filters['title'] . '%';
        }
        if (!empty($filters['author'])) {
            $where[] = "author LIKE :author";
            $params['author'] = '%' . $filters['author'] . '%';
        }
        if (!empty($filters['category'])) {
            $where[] = "category LIKE :category";
            $params['category'] = '%' . $filters['category'] . '%';
        }
        if (!empty($filters['publication_year'])) {
            $where[] = "publication_year = :publication_year";
            $params['publication_year'] = $filters['publication_year'];
        }

        $whereClause = !empty($where) ? 'WHERE ' . implode(' AND ', $where) : '';

        // Get total count
        $countSql = "SELECT COUNT(*) as total FROM books {$whereClause}";
        $countStmt = $this->pdo->prepare($countSql);
        $countStmt->execute($params);
        $total = $countStmt->fetch()['total'];

        // Get books
        $sql = "SELECT * FROM books {$whereClause} ORDER BY created_at DESC LIMIT :limit OFFSET :offset";
        $stmt = $this->pdo->prepare($sql);
        
        foreach ($params as $key => $value) {
            $stmt->bindValue(':' . $key, $value, PDO::PARAM_STR);
        }
        $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();

        return [
            'books' => $stmt->fetchAll(),
            'total' => $total,
            'page' => $page,
            'per_page' => $perPage,
            'total_pages' => ceil($total / $perPage)
        ];
    }

    /**
     * Get book by ID
     * @param int $bookId
     * @return array|false
     */
    public function findById($bookId)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM books WHERE book_id = :book_id LIMIT 1");
        $stmt->execute(['book_id' => $bookId]);
        return $stmt->fetch();
    }

    /**
     * Get book by ISBN
     * @param string $isbn
     * @return array|false
     */
    public function findByIsbn($isbn)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM books WHERE isbn = :isbn LIMIT 1");
        $stmt->execute(['isbn' => $isbn]);
        return $stmt->fetch();
    }

    /**
     * Get distinct categories
     * @return array Array of distinct category values
     */
    public function getDistinctCategories()
    {
        $stmt = $this->pdo->prepare("SELECT DISTINCT category FROM books WHERE category IS NOT NULL AND category != '' ORDER BY category ASC");
        $stmt->execute();
        $results = $stmt->fetchAll();
        return array_column($results, 'category');
    }

    /**
     * Create new book
     * @param array $data Book data
     * @return int|false Book ID on success
     */
    public function create($data)
    {
        $sql = "INSERT INTO books (
            isbn, title, author, publisher, category, language, 
            publication_year, edition, pages, description, cover_image, 
            total_copies, available_copies, shelf_location, status
        ) VALUES (
            :isbn, :title, :author, :publisher, :category, :language,
            :publication_year, :edition, :pages, :description, :cover_image,
            :total_copies, :available_copies, :shelf_location, :status
        )";

        $stmt = $this->pdo->prepare($sql);
        $success = $stmt->execute([
            'isbn' => $data['isbn'],
            'title' => $data['title'],
            'author' => $data['author'],
            'publisher' => $data['publisher'] ?? null,
            'category' => $data['category'] ?? null,
            'language' => $data['language'] ?? null,
            'publication_year' => $data['publication_year'] ?? null,
            'edition' => $data['edition'] ?? null,
            'pages' => $data['pages'] ?? null,
            'description' => $data['description'] ?? null,
            'cover_image' => $data['cover_image'] ?? null,
            'total_copies' => $data['total_copies'],
            'available_copies' => $data['available_copies'],
            'shelf_location' => $data['shelf_location'] ?? null,
            'status' => $data['status'] ?? 'available'
        ]);

        return $success ? $this->pdo->lastInsertId() : false;
    }

    /**
     * Update book
     * @param int $bookId
     * @param array $data Book data
     * @return bool
     */
    public function update($bookId, $data)
    {
        $sql = "UPDATE books SET
            isbn = :isbn,
            title = :title,
            author = :author,
            publisher = :publisher,
            category = :category,
            language = :language,
            publication_year = :publication_year,
            edition = :edition,
            pages = :pages,
            description = :description,
            cover_image = :cover_image,
            total_copies = :total_copies,
            available_copies = :available_copies,
            shelf_location = :shelf_location,
            status = :status
        WHERE book_id = :book_id";

        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            'book_id' => $bookId,
            'isbn' => $data['isbn'],
            'title' => $data['title'],
            'author' => $data['author'],
            'publisher' => $data['publisher'] ?? null,
            'category' => $data['category'] ?? null,
            'language' => $data['language'] ?? null,
            'publication_year' => $data['publication_year'] ?? null,
            'edition' => $data['edition'] ?? null,
            'pages' => $data['pages'] ?? null,
            'description' => $data['description'] ?? null,
            'cover_image' => $data['cover_image'] ?? null,
            'total_copies' => $data['total_copies'],
            'available_copies' => $data['available_copies'],
            'shelf_location' => $data['shelf_location'] ?? null,
            'status' => $data['status'] ?? 'available'
        ]);
    }

    /**
     * Delete book
     * @param int $bookId
     * @return bool
     */
    public function delete($bookId)
    {
        $stmt = $this->pdo->prepare("DELETE FROM books WHERE book_id = :book_id");
        return $stmt->execute(['book_id' => $bookId]);
    }
}
