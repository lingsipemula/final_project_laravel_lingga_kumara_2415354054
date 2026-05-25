@extends('layout')

@section('title', 'ERP - Services')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">Services</h1>
        <button type="button" id="openServiceModalBtn" class="bg-slate-800 text-white px-4 py-2 rounded-lg text-sm transition hover:bg-slate-700 cursor-pointer">
            + Add Data
        </button>
    </div>

    <div class="bg-white rounded-lg shadow overflow-visible">
        <table class="min-w-full text-left text-sm text-gray-500">
            <thead class="bg-gray-50 text-xs uppercase text-gray-700 font-semibold border-b">
                <tr>
                    <th class="px-6 py-3">Service Name</th>
                    <th class="px-6 py-3">Price</th>
                    <th class="px-6 py-3">Status</th>
                    <th class="px-6 py-3">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @foreach($services as $service)
                <tr class="relative z-10">
                    <td class="px-6 py-4 font-medium text-gray-900">{{ $service->name }}</td>
                    <td class="px-6 py-4">Rp{{ number_format($service->price, 0, ',', '.') }},00</td>
                    <td class="px-6 py-4">
                        @if($service->status == 'Active')
                            <span class="bg-green-100 text-green-800 text-xs px-2.5 py-0.5 rounded-full font-semibold">Active</span>
                        @else
                            <span class="bg-red-100 text-red-800 text-xs px-2.5 py-0.5 rounded-full font-semibold">Inactive</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 relative overflow-visible">
                        <button type="button" onclick="toggleDropdown(event, 'dropdown-service-{{ $service->id }}')" class="text-gray-600 hover:text-gray-900 focus:outline-none p-2 rounded hover:bg-gray-100 font-bold text-base cursor-pointer">
                            ☰
                        </button>

                        <div id="dropdown-service-{{ $service->id }}" class="dropdown-menu absolute right-0 top-full mt-1 w-40 bg-white rounded-lg shadow-xl border border-gray-200 z-50 py-1 text-xs text-left font-normal" style="display: none;">
                            <form action="{{ route('services.update', $service->id) }}" method="POST" class="m-0">
                                @csrf 
                                @method('PUT')
                                <input type="hidden" name="status" value="Active">
                                <button type="submit" class="w-full text-left px-4 py-2 hover:bg-gray-50 flex items-center gap-2 text-gray-700 cursor-pointer">
                                    🔑 Active
                                </button>
                            </form>

                            <form action="{{ route('services.update', $service->id) }}" method="POST" class="m-0">
                                @csrf 
                                @method('PUT')
                                <input type="hidden" name="status" value="Inactive">
                                <button type="submit" class="w-full text-left px-4 py-2 hover:bg-gray-50 flex items-center gap-2 text-gray-700 cursor-pointer">
                                    🔒 Deactivate
                                </button>
                            </form>

                            <button type="button" onclick="openEditServiceModal({{ json_encode($service) }}, event)" class="w-full text-left px-4 py-2 hover:bg-gray-50 flex items-center gap-2 text-gray-700 cursor-pointer">
                                📝 Edit
                            </button>

                            <hr class="border-gray-100 my-1">

                            <form action="{{ route('services.destroy', $service->id) }}" method="POST" onsubmit="return confirm('Yakin mau hapus service ini?')" class="m-0">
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

    <div id="serviceModal" class="fixed inset-0 bg-black/50 flex items-center justify-center p-4 z-50" style="display: none;">
        <div class="bg-white rounded-xl shadow-2xl max-w-lg w-full p-6 border-4 border-slate-800">
            <h2 class="text-xl font-bold text-center mb-4">Add Services</h2>
            <form action="{{ route('services.store') }}" method="POST">
                @csrf 
                <div class="mb-4">
                    <label class="block text-sm font-semibold mb-1">Service Name</label>
                    <input type="text" name="name" placeholder="Enter your name" class="w-full border rounded-lg p-2 text-gray-800 focus:outline-none focus:border-slate-800" required>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-semibold mb-1">Price</label>
                    <input type="number" name="price" placeholder="Enter your price" class="w-full border rounded-lg p-2 text-gray-800 focus:outline-none focus:border-slate-800" required>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-semibold mb-1">Description</label>
                    <textarea name="description" placeholder="Enter your description" class="w-full border rounded-lg p-2 text-gray-800 focus:outline-none focus:border-slate-800"></textarea>
                </div>
                <div class="mb-6">
                    <label class="block text-sm font-semibold mb-1">Status</label>
                    <select name="status" class="w-full border rounded-lg p-2 text-gray-800 focus:outline-none focus:border-slate-800" required>
                        <option value="Active">Active</option>
                        <option value="Inactive">Inactive</option>
                    </select>
                </div>
                <div class="flex justify-end gap-2">
                    <button type="button" id="closeServiceModalBtn" class="px-4 py-2 bg-gray-200 rounded-lg text-sm hover:bg-gray-300 cursor-pointer">Cancel</button>
                    <button type="submit" class="px-4 py-2 bg-slate-800 text-white rounded-lg text-sm hover:bg-slate-700 cursor-pointer">Submit</button>
                </div>
            </form>
        </div>
    </div>

    <div id="editServiceModal" class="fixed inset-0 bg-black/50 flex items-center justify-center p-4 z-50" style="display: none;">
        <div class="bg-white rounded-xl shadow-2xl max-w-lg w-full p-6 border-4 border-blue-600">
            <h2 class="text-xl font-bold text-center mb-4 text-blue-600">Edit Services</h2>
            <form id="editServiceForm" method="POST">
                @csrf 
                @method('PUT')
                <div class="mb-4">
                    <label class="block text-sm font-semibold mb-1">Service Name</label>
                    <input type="text" id="edit_service_name" name="name" class="w-full border rounded-lg p-2 text-gray-800 focus:outline-none focus:border-blue-600" required>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-semibold mb-1">Price</label>
                    <input type="number" id="edit_service_price" name="price" class="w-full border rounded-lg p-2 text-gray-800 focus:outline-none focus:border-blue-600" required>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-semibold mb-1">Description</label>
                    <textarea id="edit_service_description" name="description" class="w-full border rounded-lg p-2 text-gray-800 focus:outline-none focus:border-blue-600"></textarea>
                </div>
                <div class="mb-6">
                    <label class="block text-sm font-semibold mb-1">Status</label>
                    <select id="edit_service_status" name="status" class="w-full border rounded-lg p-2 text-gray-800 focus:outline-none focus:border-blue-600" required>
                        <option value="Active">Active</option>
                        <option value="Inactive">Inactive</option>
                    </select>
                </div>
                <div class="flex justify-end gap-2">
                    <button type="button" onclick="closeEditServiceModal()" class="px-4 py-2 bg-gray-200 rounded-lg text-sm hover:bg-gray-300 cursor-pointer">Cancel</button>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm hover:bg-blue-500 cursor-pointer">Save Changes</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // 1. MODAL ADD SERVICE CONTROL (Menggunakan style.display seperti customer)
        const modalAdd = document.getElementById('serviceModal');
        const openAddBtn = document.getElementById('openServiceModalBtn');
        const closeAddBtn = document.getElementById('closeServiceModalBtn');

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

        // 2. DROPDOWN TOGGLE CONTROL (Sama persis jalurnya dengan logika customer kamu)
        function toggleDropdown(event, dropdownId) {
            event.stopPropagation();
            
            const targetDropdown = document.getElementById(dropdownId);
            const currentDisplay = targetDropdown.style.display;

            // Bersihkan semua dropdown lain dan kembalikan z-index tr ke default (10)
            document.querySelectorAll('.dropdown-menu').forEach(el => {
                el.style.display = 'none';
                const tr = el.closest('tr');
                if(tr) tr.style.zIndex = "10";
            });

            if (currentDisplay === 'none' || currentDisplay === '') {
                targetDropdown.style.display = 'block';
                // Naikkan z-index baris tabel agar dropdown melayang di atas baris di bawahnya!
                targetDropdown.closest('tr').style.zIndex = "40";
            } else {
                targetDropdown.style.display = 'none';
                targetDropdown.closest('tr').style.zIndex = "10";
            }
        }

        // 3. MODAL EDIT SERVICE CONTROL
        const editModal = document.getElementById('editServiceModal');
        const editForm = document.getElementById('editServiceForm');

        function openEditServiceModal(service, event) {
            event.stopPropagation();
            
            // Tutup semua dropdown biar gak berantakan di layar
            document.querySelectorAll('.dropdown-menu').forEach(el => {
                el.style.display = 'none';
                if(el.closest('tr')) el.closest('tr').style.zIndex = "10";
            });

            editForm.action = '/services/' + service.id;
            
            document.getElementById('edit_service_name').value = service.name;
            document.getElementById('edit_service_price').value = service.price;
            document.getElementById('edit_service_description').value = service.description;
            document.getElementById('edit_service_status').value = service.status;

            editModal.style.display = 'flex';
        }

        function closeEditServiceModal() {
            editModal.style.display = 'none';
        }

        // 4. GLOBAL CLICK EVENT (Klik di luar dropdown otomatis nutup semuanya)
        window.addEventListener('click', function() {
            document.querySelectorAll('.dropdown-menu').forEach(el => {
                el.style.display = 'none';
                if(el.closest('tr')) el.closest('tr').style.zIndex = "10";
            });
        });
    </script>
@endsection