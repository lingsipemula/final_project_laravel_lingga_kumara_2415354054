<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::all();
        return view('services.index', compact('services'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'status' => 'required|in:Active,Inactive',
        ]);

        Service::create($request->all());

        return redirect()->route('services.index')->with('success', 'Service berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $service = Service::findOrFail($id);
        return view('services.edit', compact('service'));
    }

    public function update(Request $request, $id)
    {
        $service = Service::findOrFail($id);

        // LOGIKA DROPDOWN CEPAT: Jika cuma ganti status dari menu garis 3
        if ($request->has('status') && !$request->has('name')) {
            $request->validate([
                'status' => 'required|in:Active,Inactive',
            ]);

            $service->update(['status' => $request->status]);
            return redirect()->back()->with('success', 'Status Service berhasil diperbarui!');
        }

        // LOGIKA FORM EDIT BIASA
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'status' => 'required|in:Active,Inactive',
        ]);

        $service->update($request->all());

        return redirect()->route('services.index')->with('success', 'Data Service berhasil diubah!');
    }

    public function destroy($id)
    {
        $service = Service::findOrFail($id);
        $service->delete();

        return redirect()->route('services.index')->with('success', 'Service berhasil dihapus!');
    }
}