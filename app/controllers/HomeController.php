<?php
/**
 * Home Controller
 */

class HomeController extends Controller {
    
    public function index() {
        $bookModel = new Book();
        $categoryModel = new Category();
        $transactionModel = new Transaction();

        $data = [
            'total_books' => $bookModel->count(),
            'available_books' => $bookModel->countAvailable(),
            'categories' => $categoryModel->count(),
            'total_fines' => $transactionModel->getTotalFines(),
            'featured_books' => $bookModel->all(),
        ];

        $this->render('home/index', $data);
    }
}
