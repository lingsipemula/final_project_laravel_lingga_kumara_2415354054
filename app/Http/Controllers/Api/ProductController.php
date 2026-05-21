<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // Menggunakan data array statis sesuai dengan Modul Penugasan Halaman 2-3 
    public static function getRawData()
    {
        return [
            ['id' => 1, 'name' => 'Laptop', 'price' => 12000000, 'stock' => 10, 'category' => 'electronic'],
            ['id' => 2, 'name' => 'Mouse', 'price' => 150000, 'stock' => 5, 'category' => 'electronic'],
            ['id' => 3, 'name' => 'Keyboard', 'price' => 350000, 'stock' => 15, 'category' => 'electronic'],
            ['id' => 4, 'name' => 'Piano', 'price' => 35000000, 'stock' => 2, 'category' => 'music'],
            ['id' => 5, 'name' => 'Viola', 'price' => 3700000, 'stock' => 3, 'category' => 'music']
        ];
    }

    // Praktikum 6 & 7 (Menampilkan semua produk)
    public function index()
    {
        return response()->json(self::getRawData());
    }

    //menampilkan sesuai id
    public function show($id)
    {
        $products = self::getRawData();
        foreach ($products as $product) {
            if ($product['id'] == $id) {
                return response()->json($product);
            }
        }
        return response()->json(['message' => 'Product Not Found'], 404);
    }

    //mencari produk pakai nama
    public function search(Request $request)
    {
        $searchTerm = strtolower($request->query('name'));
        $products = self::getRawData();
        $filtered = [];

        foreach ($products as $product) {
            if (str_contains(strtolower($product['name']), $searchTerm)) {
                $filtered[] = $product;
            }
        }
        return response()->json($filtered);
    }

    // STUDI KASUS 1
    public function filterStock(Request $request)
    {
        $minStock = $request->query('stock', 0);
        $products = self::getRawData();
        $filtered = [];

        foreach ($products as $product) {
            if ($product['stock'] > $minStock) {
                $filtered[] = $product;
            }
        }
        return response()->json($filtered);
    }

    public function StockPas(Request $request)
    {
       $targetStock = $request->query('stock');
        $products = self::getRawData();
        $filtered = [];
        if ($targetStock === null) {
            return response()->json(['message' => 'Parameter stock harus diisi!'], 400);
        }
        foreach ($products as $product) {
            if ($product['stock'] == $targetStock) {
                $filtered[] = $product;
            }
        }
        return response()->json($filtered);
    }

    // STUDI KASUS 5
    public function categoryFilter(Request $request, $category)
    {
        $minPrice = $request->query('min_price', 0);
        $products = self::getRawData();
        $filtered = [];

        foreach ($products as $product) {
            // Filter berdasarkan category dari URL dan min_price dari query string [cite: 425, 426]
            if (strtolower($product['category']) === strtolower($category) && $product['price'] >= $minPrice) {
                $filtered[] = $product;
            }
        }
        return response()->json($filtered);
    }

    // tugas tambahan 1
    public function maxPrice()
    {
        $products = self::getRawData();
        $maxProduct = null;

        foreach ($products as $product) {
            if ($maxProduct === null || $product['price'] > $maxProduct['price']) {
                $maxProduct = $product;
            }
        }
        return response()->json($maxProduct);
    }

    // tugass tambahan 2
    public function minStock()
    {
        $products = self::getRawData();
        $minProduct = null;

        foreach ($products as $product) {
            if ($minProduct === null || $product['stock'] < $minProduct['stock']) {
                $minProduct = $product;
            }
        }
        return response()->json($minProduct);
    }
}