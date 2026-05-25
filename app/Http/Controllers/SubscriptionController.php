<?php

namespace App\Http\Controllers;

use App\Models\Subscription;
use App\Models\Customer;
use App\Models\Service;
use Illuminate\Http\Request;

class SubscriptionController extends Controller
{
    public function index()
    {
        $subscriptions = Subscription::with(['customer', 'service'])->get();
        
        // Ambil data pendukung buat form modal "+ Add Data"
        $customers = Customer::where('status', 'Active')->get();
        $services = Service::where('status', 'Active')->get();

        return view('subscriptions.index', compact('subscriptions', 'customers', 'services'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'service_id' => 'required|exists:services,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'status' => 'required|in:Trial,Active,Isolir,Dismantle',
        ]);

        Subscription::create($request->all());

        return redirect()->route('subscriptions.index')->with('success', 'Subscription baru berhasil dicatat!');
    }

    public function edit($id)
    {
        $subscription = Subscription::findOrFail($id);
        $customers = Customer::all();
        $services = Service::all();

        return view('subscriptions.edit', compact('subscription', 'customers', 'services'));
    }

    public function update(Request $request, $id)
    {
        $subscription = Subscription::findOrFail($id);

        // LOGIKA DROPDOWN CEPAT: Mengubah status langganan secara instan dari menu garis 3
        if ($request->has('status') && !$request->has('customer_id')) {
            $request->validate([
                'status' => 'required|in:Trial,Active,Isolir,Dismantle',
            ]);

            $subscription->update(['status' => $request->status]);
            return redirect()->back()->with('success', 'Status Subscription berhasil diupdate!');
        }

        // LOGIKA FORM EDIT BIASA
        $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'service_id' => 'required|exists:services,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'status' => 'required|in:Trial,Active,Isolir,Dismantle',
        ]);

        $subscription->update($request->all());

        return redirect()->route('subscriptions.index')->with('success', 'Data Subscription berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $subscription = Subscription::findOrFail($id);
        $subscription->delete();

        return redirect()->route('subscriptions.index')->with('success', 'Subscription berhasil dihapus!');
    }
}