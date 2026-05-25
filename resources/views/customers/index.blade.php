@extends('layout')

@section('title', 'ERP - Customers')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">Customers</h1>
        <button type="button" id="openCustomerModalBtn" class="bg-slate-800 text-white px-4 py-2 rounded-lg text-sm transition hover:bg-slate-700 cursor-pointer">
            + Add Data
        </button>
    </div>

    <div class="bg-white rounded-lg shadow overflow-visible">
        <table class="min-w-full text-left text-sm text-gray-500">
            <thead class="bg-gray-50 text-xs uppercase text-gray-700 font-semibold border-b">
                <tr>
                    <th class="px-6 py-3">Customer ID</th>
                    <th class="px-6 py-3">Customer Name</th>
                    <th class="px-6 py-3">Email</th>
                    <th class="px-6 py-3">Address</th>
                    <th class="px-6 py-3">Status</th>
                    <th class="px-6 py-3">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @foreach($customers as $customer)
                <tr class="relative z-10">
                    <td class="px-6 py-4 font-medium text-gray-900">{{ $customer->customer_id_number }}</td>
                    <td class="px-6 py-4">{{ $customer->name }}</td>
                    <td class="px-6 py-4">{{ $customer->email }}</td>
                    <td class="px-6 py-4">{{ $customer->address }}</td>
                    <td class="px-6 py-4">
                        @if($customer->status == 'Active')
                            <span class="bg-green-100 text-green-800 text-xs px-2.5 py-0.5 rounded-full font-semibold">Active</span>
                        @else
                            <span class="bg-red-100 text-red-800 text-xs px-2.5 py-0.5 rounded-full font-semibold">Inactive</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 relative overflow-visible">
                        <button type="button" onclick="toggleDropdown(event, 'dropdown-customer-{{ $customer->id }}')" class="text-gray-600 hover:text-gray-900 focus:outline-none p-2 rounded hover:bg-gray-100 font-bold text-base cursor-pointer">
                            ☰
                        </button>

                        <div id="dropdown-customer-{{ $customer->id }}" class="dropdown-menu absolute right-0 top-full mt-1 w-40 bg-white rounded-lg shadow-xl border border-gray-200 z-50 py-1 text-xs text-left font-normal" style="display: none;">
                            <form action="{{ route('customers.update', $customer->id) }}" method="POST" class="m-0">
                                @csrf 
                                @method('PUT')
                                <input type="hidden" name="status" value="Active">
                                <button type="submit" class="w-full text-left px-4 py-2 hover:bg-gray-50 flex items-center gap-2 text-gray-700 cursor-pointer">
                                    🔑 Active
                                </button>
                            </form>

                            <form action="{{ route('customers.update', $customer->id) }}" method="POST" class="m-0">
                                @csrf 
                                @method('PUT')
                                <input type="hidden" name="status" value="Inactive">
                                <button type="submit" class="w-full text-left px-4 py-2 hover:bg-gray-50 flex items-center gap-2 text-gray-700 cursor-pointer">
                                    🔒 Deactivate
                                </button>
                            </form>

                            <button type="button" onclick="openEditCustomerModal({{ json_encode($customer) }}, event)" class="w-full text-left px-4 py-2 hover:bg-gray-50 flex items-center gap-2 text-gray-700 cursor-pointer">
                                📝 Edit
                            </button>

                            <hr class="border-gray-100 my-1">

                            <form action="{{ route('customers.destroy', $customer->id) }}" method="POST" onsubmit="return confirm('Yakin mau hapus customer ini?')" class="m-0">
                                @csrf 
                                @method('DELETE')
                                <button type="submit" class="w-full text-left px-4 py-2 hover:bg-red-50 flex items-center gap-2 text-red-600 font-semibold cursor-pointer">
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

    <div id="customerModal" class="fixed inset-0 bg-black/50 flex items-center justify-center p-4 z-50" style="display: none;">
        <div class="bg-white rounded-xl shadow-2xl max-w-lg w-full p-6 border-4 border-slate-800">
            <h2 class="text-xl font-bold text-center mb-4">Add Customer</h2>
            <form action="{{ route('customers.store') }}" method="POST">
                @csrf 
                <div class="mb-4">
                    <label class="block text-sm font-semibold mb-1">Customer ID</label>
                    <input type="text" name="customer_id_number" placeholder="Enter your ID" class="w-full border rounded-lg p-2 text-gray-800 focus:outline-none focus:border-slate-800" required>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-semibold mb-1">Customer Name</label>
                    <input type="text" name="name" placeholder="Enter your name" class="w-full border rounded-lg p-2 text-gray-800 focus:outline-none focus:border-slate-800" required>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-semibold mb-1">Email</label>
                    <input type="email" name="email" placeholder="Enter your email" class="w-full border rounded-lg p-2 text-gray-800 focus:outline-none focus:border-slate-800" required>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-semibold mb-1">Address</label>
                    <input type="text" name="address" placeholder="Enter your address" class="w-full border rounded-lg p-2 text-gray-800 focus:outline-none focus:border-slate-800" required>
                </div>
                <div class="mb-6">
                    <label class="block text-sm font-semibold mb-1">Status</label>
                    <select name="status" class="w-full border rounded-lg p-2 text-gray-800 focus:outline-none focus:border-slate-800" required>
                        <option value="Active">Active</option>
                        <option value="Inactive">Inactive</option>
                    </select>
                </div>
                <div class="flex justify-end gap-2">
                    <button type="button" id="closeCustomerModalBtn" class="px-4 py-2 bg-gray-200 rounded-lg text-sm hover:bg-gray-300 cursor-pointer">Cancel</button>
                    <button type="submit" class="px-4 py-2 bg-slate-800 text-white rounded-lg text-sm hover:bg-slate-700 cursor-pointer">Submit</button>
                </div>
            </form>
        </div>
    </div>

    <div id="editCustomerModal" class="fixed inset-0 bg-black/50 flex items-center justify-center p-4 z-50" style="display: none;">
        <div class="bg-white rounded-xl shadow-2xl max-w-lg w-full p-6 border-4 border-blue-600">
            <h2 class="text-xl font-bold text-center mb-4 text-blue-600">Edit Customer</h2>
            <form id="editCustomerForm" method="POST">
                @csrf 
                @method('PUT')
                <div class="mb-4">
                    <label class="block text-sm font-semibold mb-1">Customer ID</label>
                    <input type="text" id="edit_customer_id_number" name="customer_id_number" class="w-full border rounded-lg p-2 bg-gray-100 text-gray-500 cursor-not-allowed" readonly>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-semibold mb-1">Customer Name</label>
                    <input type="text" id="edit_name" name="name" class="w-full border rounded-lg p-2 text-gray-800 focus:outline-none focus:border-blue-600" required>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-semibold mb-1">Email</label>
                    <input type="email" id="edit_email" name="email" class="w-full border rounded-lg p-2 text-gray-800 focus:outline-none focus:border-blue-600" required>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-semibold mb-1">Address</label>
                    <input type="text" id="edit_address" name="address" class="w-full border rounded-lg p-2 text-gray-800 focus:outline-none focus:border-blue-600" required>
                </div>
                <div class="mb-6">
                    <label class="block text-sm font-semibold mb-1">Status</label>
                    <select id="edit_status" name="status" class="w-full border rounded-lg p-2 text-gray-800 focus:outline-none focus:border-blue-600" required>
                        <option value="Active">Active</option>
                        <option value="Inactive">Inactive</option>
                    </select>
                </div>
                <div class="flex justify-end gap-2">
                    <button type="button" onclick="closeEditCustomerModal()" class="px-4 py-2 bg-gray-200 rounded-lg text-sm hover:bg-gray-300 cursor-pointer">Cancel</button>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm hover:bg-blue-500 cursor-pointer">Save Changes</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // 1. MODAL ADD CUSTOMER CONTROL
        const modalAdd = document.getElementById('customerModal');
        const openAddBtn = document.getElementById('openCustomerModalBtn');
        const closeAddBtn = document.getElementById('closeCustomerModalBtn');

        if(openAddBtn) {
            openAddBtn.addEventListener('click', function() {
                modalAdd.style.display = 'flex';
            });
        }
        if(closeAddBtn) {
            closeAddBtn.addEventListener('click', function() {
                modalAdd.style.display = 'none';
            });
        }

        // 2. DROPDOWN TOGGLE CONTROL (Naikin z-index baris aktif secara dinamis)
        function toggleDropdown(event, dropdownId) {
            event.stopPropagation();
            
            const targetDropdown = document.getElementById(dropdownId);
            const currentDisplay = targetDropdown.style.display;

            // Tutup semua dropdown lain dan kembalikan z-index tr ke default (10)
            document.querySelectorAll('.dropdown-menu').forEach(el => {
                el.style.display = 'none';
                const tr = el.closest('tr');
                if(tr) tr.style.zIndex = "10";
            });

            if (currentDisplay === 'none' || currentDisplay === '') {
                targetDropdown.style.display = 'block';
                // Paksa baris tr yang aktif naik z-index ke 40 agar berada di atas baris di bawahnya
                targetDropdown.closest('tr').style.zIndex = "40";
            } else {
                targetDropdown.style.display = 'none';
                targetDropdown.closest('tr').style.zIndex = "10";
            }
        }

        // 3. MODAL EDIT CUSTOMER CONTROL
        const editModal = document.getElementById('editCustomerModal');
        const editForm = document.getElementById('editCustomerForm');

        function openEditCustomerModal(customer, event) {
            event.stopPropagation();
            
            // Sembunyikan dropdown biar rapi
            document.querySelectorAll('.dropdown-menu').forEach(el => {
                el.style.display = 'none';
                if(el.closest('tr')) el.closest('tr').style.zIndex = "10";
            });

            editForm.action = '/customers/' + customer.id;
            
            document.getElementById('edit_customer_id_number').value = customer.customer_id_number;
            document.getElementById('edit_name').value = customer.name;
            document.getElementById('edit_email').value = customer.email;
            document.getElementById('edit_address').value = customer.address;
            document.getElementById('edit_status').value = customer.status;

            editModal.style.display = 'flex';
        }

        function closeEditCustomerModal() {
            editModal.style.display = 'none';
        }

        // 4. GLOBAL CLICK EVENT TRIGGER
        window.addEventListener('click', function() {
            document.querySelectorAll('.dropdown-menu').forEach(el => {
                el.style.display = 'none';
                if(el.closest('tr')) el.closest('tr').style.zIndex = "10";
            });
        });
    </script>
@endsection