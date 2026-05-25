<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index()
    {
        $customers = Customer::all();
        return view('customers.index', compact('customers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_id_number' => 'required|unique:customers,customer_id_number',
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:customers,email',
            'address' => 'required|string',
            'status' => 'required|in:Active,Inactive',
        ]);

        Customer::create($request->all());

        return redirect()->route('customers.index')->with('success', 'Customer berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $customer = Customer::findOrFail($id);
        return view('customers.edit', compact('customer'));
    }

    public function update(Request $request, $id)
    {
        $customer = Customer::findOrFail($id);

        // LOGIKA DROPDOWN CEPAT: Jika cuma ganti status dari menu garis 3
        if ($request->has('status') && !$request->has('name')) {
            $request->validate([
                'status' => 'required|in:Active,Inactive',
            ]);
            
            $customer->update(['status' => $request->status]);
            return redirect()->back()->with('success', 'Status Customer berhasil diperbarui!');
        }

        // LOGIKA FORM EDIT BIASA: Jika disubmit dari halaman/modal edit lengkap
        $request->validate([
            'customer_id_number' => 'required|unique:customers,customer_id_number,' . $id,
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:customers,email,' . $id,
            'address' => 'required|string',
            'status' => 'required|in:Active,Inactive',
        ]);

        $customer->update($request->all());

        return redirect()->route('customers.index')->with('success', 'Data Customer berhasil diubah!');
    }

    public function destroy($id)
    {
        $customer = Customer::findOrFail($id);
        $customer->delete();

        return redirect()->route('customers.index')->with('success', 'Customer berhasil dihapus!');
    }
}