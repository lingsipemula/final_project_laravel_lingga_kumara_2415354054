<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    // Menggunakan data lama yang disesuaikan dengan contoh kota di modul baru
    public static function getRawData()
    {
        return [
            ['id' => 1, 'name' => 'Andi', 'city' => 'Denpasar'],
            ['id' => 2, 'name' => 'Sinta', 'city' => 'Bandung'],
            ['id' => 3, 'name' => 'Budi', 'city' => 'Jakarta'],
            ['id' => 4, 'name' => 'Ling', 'city' => 'Barat'],
            ['id' => 5, 'name' => 'Shina', 'city' => 'Timur'],
            ['id' => 6, 'name' => 'Lilith', 'city' => 'Selatan']
        ];
    }

    public function index()
    {
        return response()->json(self::getRawData());
    }

    // STUDI KASUS 2: Menampilkan customer berdasarkan kota dari route parameter
    public function getByCity($city)
    {
        $customers = self::getRawData();
        $filtered = [];

        foreach ($customers as $customer) {
            if (strtolower($customer['city']) === strtolower($city)) {
                $filtered[] = $customer;
            }
        }
        return response()->json($filtered);
    }

    // // TUGAS TAMBAHAN 3: Mencari customer berdasarkan kota via query parameter (?city=jakarta)
    // public function searchByCity(Request $request)
    // {
    //     $city = $request->query('city');
    //     $customers = self::getRawData();
    //     $filtered = [];

    //     foreach ($customers as $customer) {
    //         if (strtolower($customer['city']) === strtolower($city)) {
    //             $filtered[] = $customer;
    //         }
    //     }
    //     return response()->json($filtered);
    // }

    public function getByName($name)
    {
        $customers = self::getRawData();
        $filtered = [];

        foreach ($customers as $customer) {
            if (strtolower($customer['name']) === strtolower($name)) {
                $filtered[] = $customer;
            }
        }
        return response()->json($filtered);
    }
    // public function searchByName(Request $request)
    // {
    //     $name = $request->query('name');
    //     $customers = self::getRawData();
    //     $filtered = [];

    //     foreach ($customers as $customer) {
    //         if (strtolower($customer['name']) === strtolower($name)) {
    //             $filtered[] = $customer;
    //         }
    //     }
    //     return response()->json($filtered);
    // }

    public function search(Request $request)
    {
        $customers = self::getRawData();
        $filtered = [];

        if ($request->has('name')) {
            $name = strtolower($request->query('name'));
            foreach ($customers as $customer) {
                if (str_contains(strtolower($customer['name']), $name)) {
                    $filtered[] = $customer;
                }
            }
        } 

        elseif ($request->has('city')) {
            $city = strtolower($request->query('city'));
            foreach ($customers as $customer) {
                if (strtolower($customer['city']) === $city) {
                    $filtered[] = $customer;
                }
            }
        } 
            else {
                $filtered = $customers;
            }
        return response()->json($filtered);
    }

}