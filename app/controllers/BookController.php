<?php
/**
 * Book Controller
 */

class BookController extends Controller {
    
    public function index() {
        $bookModel = new Book();
        $categoryModel = new Category();
        
        $keyword = isset($_GET['search']) ? trim($_GET['search']) : '';
        $categoryId = isset($_GET['category']) ? (int)$_GET['category'] : 0;

        if ($keyword) {
            $books = $bookModel->search($keyword);
        } elseif ($categoryId) {
            $books = $bookModel->getByCategory($categoryId);
        } else {
            $books = $bookModel->getAllWithCategory();
        }

        // Enhance books with category names if not already present
        foreach ($books as &$book) {
            if (!isset($book['category_name']) && $book['category_id']) {
                $category = $categoryModel->find($book['category_id']);
                $book['category_name'] = $category['name'] ?? 'Chưa phân loại';
            }
        }

        $data = [
            'books' => $books,
            'categories' => $categoryModel->all(),
            'keyword' => $keyword,
            'categoryId' => $categoryId
        ];

        $this->render('books/index', $data);
    }

    public function show($id) {
        $bookModel = new Book();
        $book = $bookModel->getBookWithCategory($id);

        if (!$book) {
            http_response_code(404);
            die('Sách không tìm thấy');
        }

        $data = ['book' => $book];
        $this->render('books/show', $data);
    }

    public function create() {
        if (!$this->isAdmin()) {
            $this->redirect(APP_URL);
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $bookModel = new Book();
            
            $data = [
                'isbn' => trim($_POST['isbn'] ?? ''),
                'title' => trim($_POST['title'] ?? ''),
                'author' => trim($_POST['author'] ?? ''),
                'publisher' => trim($_POST['publisher'] ?? ''),
                'publication_year' => (int)($_POST['publication_year'] ?? 0),
                'category_id' => (int)($_POST['category_id'] ?? 0),
                'quantity' => (int)($_POST['quantity'] ?? 1),
                'available' => (int)($_POST['quantity'] ?? 1),
                'description' => trim($_POST['description'] ?? ''),
                'image_url' => trim($_POST['image_url'] ?? '')
            ];

            if (!$data['title'] || !$data['author']) {
                $this->setFlash('Vui lòng nhập tên sách và tác giả!', 'danger');
            } else {
                if ($bookModel->insert($data)) {
                    $this->setFlash('Thêm sách thành công!', 'success');
                    $this->redirect(APP_URL . '/books');
                } else {
                    $this->setFlash('Lỗi thêm sách, vui lòng thử lại!', 'danger');
                }
            }
        }

        $categoryModel = new Category();
        $data = ['categories' => $categoryModel->all()];
        $this->render('books/create', $data);
    }

    public function edit($id) {
        if (!$this->isAdmin()) {
            $this->redirect(APP_URL);
        }

        $bookModel = new Book();
        $book = $bookModel->find($id);

        if (!$book) {
            http_response_code(404);
            die('Sách không tìm thấy');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'isbn' => trim($_POST['isbn'] ?? ''),
                'title' => trim($_POST['title'] ?? ''),
                'author' => trim($_POST['author'] ?? ''),
                'publisher' => trim($_POST['publisher'] ?? ''),
                'publication_year' => (int)($_POST['publication_year'] ?? 0),
                'category_id' => (int)($_POST['category_id'] ?? 0),
                'quantity' => (int)($_POST['quantity'] ?? 1),
                'available' => (int)($_POST['available'] ?? 1),
                'description' => trim($_POST['description'] ?? ''),
                'image_url' => trim($_POST['image_url'] ?? '')
            ];

            if ($bookModel->update($id, $data)) {
                $this->setFlash('Cập nhật sách thành công!', 'success');
                $this->redirect(APP_URL . '/books/' . $id);
            } else {
                $this->setFlash('Lỗi cập nhật sách!', 'danger');
            }
        }

        $categoryModel = new Category();
        $data = [
            'book' => $book,
            'categories' => $categoryModel->all()
        ];
        $this->render('books/edit', $data);
    }

    public function delete($id) {
        if (!$this->isAdmin()) {
            $this->redirect(APP_URL);
        }

        $bookModel = new Book();
        
        if ($bookModel->delete($id)) {
            $this->setFlash('Xóa sách thành công!', 'success');
        } else {
            $this->setFlash('Lỗi xóa sách!', 'danger');
        }

        $this->redirect(APP_URL . '/books');
    }
}
