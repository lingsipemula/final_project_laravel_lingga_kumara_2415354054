<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\CustomerController;
use App\Http\Controllers\Api\TransactionController;

class DashboardController extends Controller
{
    public function index()
    {
        
        $productController = new ProductController();
        $productsResponse = $productController->index();
        $products = json_decode($productsResponse->getContent(), true);

        $transactionController = new TransactionController();
        $transactionsResponse = $transactionController->index();
        $transactions = json_decode($transactionsResponse->getContent(), true);

        $customerController = new CustomerController();
        $customerResponse = $customerController->index();
        $customers = json_decode($customerResponse->getContent(), true);

        return view('dashboard', compact('products', 'transactions','customers'));
    }
}
