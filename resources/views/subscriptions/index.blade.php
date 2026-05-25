@extends('layout')

@section('title', 'ERP - Subscriptions')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">Subscriptions</h1>
        <button id="openModalBtn" class="bg-slate-800 text-white px-4 py-2 rounded-lg text-sm transition hover:bg-slate-700">
            + Add Data
        </button>
    </div>

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="min-w-full text-left text-sm text-gray-500">
            <thead class="bg-gray-50 text-xs uppercase text-gray-700 font-semibold border-b">
                <tr>
                    <th class="px-6 py-3">Customer Name</th>
                    <th class="px-6 py-3">Services</th>
                    <th class="px-6 py-3">Services Period</th>
                    <th class="px-6 py-3">Status</th>
                    <th class="px-6 py-3">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @foreach($subscriptions as $subscription)
                <tr>
                    <td class="px-6 py-4 font-medium text-gray-900">{{ $subscription->customer->name }}</td>
                    <td class="px-6 py-4">{{ $subscription->service->name }}</td>
                    <td class="px-6 py-4">{{ $subscription->start_date }} - {{ $subscription->end_date }}</td>
                    <td class="px-6 py-4">
                        @if($subscription->status == 'Active')
                            <span class="bg-green-100 text-green-800 text-xs px-2.5 py-0.5 rounded-full font-semibold">Active</span>
                        @elseif($subscription->status == 'Trial')
                            <span class="bg-yellow-100 text-yellow-800 text-xs px-2.5 py-0.5 rounded-full font-semibold">Trial</span>
                        @elseif($subscription->status == 'Isolir')
                            <span class="bg-red-100 text-red-800 text-xs px-2.5 py-0.5 rounded-full font-semibold">Isolir</span>
                        @else
                            <span class="bg-gray-100 text-gray-800 text-xs px-2.5 py-0.5 rounded-full font-semibold">Dismantle</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 relative">
                        <button onclick="toggleDropdown(event, 'dropdown-sub-{{ $subscription->id }}')" class="text-gray-600 hover:text-gray-900 focus:outline-none p-1 rounded hover:bg-gray-100">
                            ☰
                        </button>

                        <div id="dropdown-sub-{{ $subscription->id }}" class="dropdown-menu hidden absolute right-0 mt-2 w-44 bg-white rounded-lg shadow-xl border border-gray-200 z-30 py-1 text-xs">
                            @foreach(['Active' => '🔑 Active', 'Inactive' => '🔒 Deactivate', 'Trial' => '⏳ Trial', 'Isolir' => '🚫 Isolir', 'Dismantle' => '❌ Dismantle'] as $val => $label)
                                <form action="{{ route('subscriptions.update', $subscription->id) }}" method="POST">
                                    @csrf @method('PUT')
                                    <input type="hidden" name="status" value="{{ $val }}">
                                    <button type="submit" class="w-full text-left px-4 py-2 hover:bg-gray-50 text-gray-700">
                                        {{ $label }}
                                    </button>
                                </form>
                            @endforeach

                            <a href="{{ route('subscriptions.edit', $subscription->id) }}" class="block px-4 py-2 hover:bg-gray-50 text-gray-700 border-t border-gray-100">
                                📝 Edit
                            </a>

                            <form action="{{ route('subscriptions.destroy', $subscription->id) }}" method="POST" onsubmit="return confirm('Hapus subskripsi ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="w-full text-left px-4 py-2 hover:bg-red-50 text-red-600 font-semibold">
                                    🗑️ Delete
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div id="subscriptionModal" class="fixed inset-0 bg-black/50 flex items-center justify-center p-4 hidden z-50">
        <div class="bg-white rounded-xl shadow-2xl max-w-lg w-full p-6 border-4 border-purple-500">
            <h2 class="text-xl font-bold text-center mb-4">Add Subscription</h2>
            <form action="{{ route('subscriptions.store') }}" method="POST">
                @csrf 
                <div class="mb-4">
                    <label class="block text-sm font-semibold mb-1">Customer</label>
                    <select name="customer_id" class="w-full border rounded-lg p-2" required>
                        <option value="">Select Customer</option>
                        @foreach($customers as $customer)
                            <option value="{{ $customer->id }}">{{ $customer->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-semibold mb-1">Service</label>
                    <select name="service_id" class="w-full border rounded-lg p-2" required>
                        <option value="">Select Service</option>
                        @foreach($services as $service)
                            <option value="{{ $service->id }}">{{ $service->name }} (Rp{{ number_format($service->price, 0, ',', '.') }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-sm font-semibold mb-1">Start Date</label>
                        <input type="date" name="start_date" class="w-full border rounded-lg p-2" required>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold mb-1">End Date</label>
                        <input type="date" name="end_date" class="w-full border rounded-lg p-2" required>
                    </div>
                </div>
                <div class="mb-6">
                    <label class="block text-sm font-semibold mb-1">Status</label>
                    <select name="status" class="w-full border rounded-lg p-2" required>
                        <option value="Trial">Trial</option>
                        <option value="Active">Active</option>
                        <option value="Isolir">Isolir</option>
                        <option value="Dismantle">Dismantle</option>
                    </select>
                </div>
                <div class="flex justify-end gap-2">
                    <button type="button" id="closeModalBtn" class="px-4 py-2 bg-gray-200 rounded-lg text-sm hover:bg-gray-300">Cancel</button>
                    <button type="submit" class="px-4 py-2 bg-slate-800 text-white rounded-lg text-sm">Submit</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const modal = document.getElementById('subscriptionModal');
        const openBtn = document.getElementById('openModalBtn');
        const closeBtn = document.getElementById('closeModalBtn');
        openBtn.addEventListener('click', () => { modal.classList.remove('hidden'); });
        closeBtn.addEventListener('click', () => { modal.classList.add('hidden'); });

        function toggleDropdown(event, id) {
            event.stopPropagation();
            document.querySelectorAll('.dropdown-menu').forEach(el => {
                if(el.id !== id) el.classList.add('hidden');
            });
            document.getElementById(id).classList.toggle('hidden');
        }

        window.addEventListener('click', () => {
            document.querySelectorAll('.dropdown-menu').forEach(el => el.classList.add('hidden'));
        });
    </script>
@endsection