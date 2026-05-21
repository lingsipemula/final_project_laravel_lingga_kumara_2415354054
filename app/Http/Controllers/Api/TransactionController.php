<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    // Menggunakan data transaksi lama kamu ditambah tanggal belanja untuk laporan [cite: 288, 417]
    public static function getRawData()
    {
        return [
            ["invoice" => "INV001", "customer" => "Andi", "total" => 500000, "date" => "2025-10-15"],
            ["invoice" => "INV002", "customer" => "Sinta", "total" => 1200000, "date" => "2025-10-20"],
            ["invoice" => "INV003", "customer" => "Andi", "total" => 300000, "date" => "2025-11-05"],
            ["invoice" => "INV004", "customer" => "Shina", "total" => 300000, "date" => "2025-12-06"],
            ["invoice" => "INV005", "customer" => "Ling", "total" => 300000, "date" => "2025-12-06"],
            ["invoice" => "INV006", "customer" => "Lilith", "total" => 300000, "date" => "2025-12-06"]
        ];
    }

    public function index()
    {
        return response()->json(self::getRawData());
    }

    // STUDI KASUS 3
    public function summary()
    {
        $transactions = self::getRawData();
        $totalCount = count($transactions);
        $totalNominal = 0;

        foreach ($transactions as $transaction) {
            $totalNominal += $transaction['total'];
        }

        $average = $totalCount > 0 ? $totalNominal / $totalCount : 0;

        return response()->json([
            'total_transaksi' => $totalCount,
            'total_nominal_transaksi' => $totalNominal,
            'rata_rata_transaksi' => $average
        ]);
    }

    // STUDI KASUS 4
    public function report($year, $month)
    {
        $transactions = self::getRawData();
        $filtered = [];

        foreach ($transactions as $transaction) {
            $transactionYear = date('Y', strtotime($transaction['date']));
            $transactionMonth = date('m', strtotime($transaction['date']));

            if ($transactionYear == $year && $transactionMonth == sprintf("%02d", $month)) {
                $filtered[] = $transaction;
            }
        }
        return response()->json($filtered);
    }

    //sesuai nama
    public function getByCustomer($name)
    {
        $transactions = self::getRawData();
        $filtered = [];

        foreach ($transactions as $transaction) {
            if (strtolower($transaction['customer']) === strtolower($name)) {
                $filtered[] = $transaction;
            }
        }
        return response()->json($filtered);
    }
}