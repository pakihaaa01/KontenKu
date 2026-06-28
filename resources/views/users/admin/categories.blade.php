@extends('layouts.dashboard')

@php
use Illuminate\Support\Str;
@endphp

@section('title', 'Manajemen Kategori Konten - SocialManager')
@section('page-title', 'Manajemen Kategori Konten')
@section('page-description', 'Kelola kategori konten dengan CRUD operations')

@section('content')
<div class="space-y-6">
    <!-- Add Category Button -->
    <div class="flex justify-between items-center">
        <h2 class="text-xl font-bold text-primary-900">Daftar Kategori</h2>
        <button onclick="showAddCategoryModal()" class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-lg transition duration-300">
            <i class="fas fa-plus mr-2"></i>Tambah Kategori
        </button>
    </div>

    <!-- Success/Error Messages -->
    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg">
            {{ session('error') }}
        </div>
    @endif

    <!-- Categories Table -->
    <div class="glassmorphism rounded-2xl p-6">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-white/20">
                <thead>
                    <tr class="bg-white/20">
                        <th class="px-6 py-3 text-left text-xs font-medium text-primary-600 uppercase tracking-wider">Nama</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-primary-600 uppercase tracking-wider">Deskripsi</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-primary-600 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-primary-600 uppercase tracking-wider">Total Used</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-primary-600 uppercase tracking-wider">Action</th>
                    </tr>
                </thead>
                <tbody class="bg-white/10 divide-y divide-white/20">
                    @forelse($categories as $category)
                    <tr class="hover:bg-white/20 transition duration-300">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center mr-3">
                                    <i class="fas fa-tag text-purple-600"></i>
                                </div>
                                <div class="text-sm font-medium text-primary-900">{{ $category->nama }}</div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="text-sm text-primary-700">{{ Str::limit($category->deskripsi ?? '-', 50) }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full 
                                {{ $category->publish ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                {{ $category->publish ? 'Published' : 'Draft' }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="text-sm font-medium text-primary-900">{{ $category->contents_count }}</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <div class="flex space-x-2">
                                <button onclick="showEditCategoryModal({{ $category->id }}, '{{ $category->nama }}', '{{ $category->deskripsi ?? '' }}', {{ $category->publish ? 'true' : 'false' }})" 
                                    class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded-lg transition duration-300">
                                    <i class="fas fa-edit mr-1"></i>Edit
                                </button>
                                @if($category->contents_count == 0)
                                    <button onclick="showDeleteCategoryModal({{ $category->id }}, '{{ $category->nama }}')" 
                                        class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded-lg transition duration-300">
                                        <i class="fas fa-trash mr-1"></i>Hapus
                                    </button>
                                @else
                                    <span class="text-gray-500 text-sm px-3 py-1">Tidak dapat dihapus</span>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-8 text-center text-sm text-primary-600">
                            <i class="fas fa-tags text-2xl mb-2"></i>
                            <p>Belum ada kategori yang terdaftar</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Add Category Modal -->
<div id="addCategoryModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden overflow-y-auto h-full w-full z-50">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-lg bg-white">
        <div class="mt-3">
            <h3 class="text-lg font-medium text-gray-900 mb-4 flex items-center">
                <i class="fas fa-plus-circle text-green-600 mr-2"></i>Tambah Kategori Baru
            </h3>
            <form id="addCategoryForm" method="POST" action="{{ route('admin.categories.store') }}">
                @csrf
                <div class="mb-4">
                    <label for="nama" class="block text-sm font-medium text-gray-700">Nama Kategori</label>
                    <input type="text" id="nama" name="nama" required 
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                </div>
                <div class="mb-4">
                    <label for="deskripsi" class="block text-sm font-medium text-gray-700">Deskripsi</label>
                    <textarea id="deskripsi" name="deskripsi" rows="3" 
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"></textarea>
                </div>
                <div class="mb-4">
                    <label class="flex items-center">
                        <input type="checkbox" name="publish" value="1" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500">
                        <span class="ml-2 text-sm text-gray-700">Published</span>
                    </label>
                </div>
                <div class="flex justify-end space-x-3">
                    <button type="button" onclick="closeAddCategoryModal()" class="px-4 py-2 bg-gray-300 text-gray-800 text-base font-medium rounded-md hover:bg-gray-400 transition duration-300">
                        Batal
                    </button>
                    <button type="submit" class="px-4 py-2 bg-green-600 text-white text-base font-medium rounded-md hover:bg-green-700 transition duration-300">
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Category Modal -->
<div id="editCategoryModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden overflow-y-auto h-full w-full z-50">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-lg bg-white">
        <div class="mt-3">
            <h3 class="text-lg font-medium text-gray-900 mb-4 flex items-center">
                <i class="fas fa-edit text-blue-600 mr-2"></i>Edit Kategori
            </h3>
            <form id="editCategoryForm" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-4">
                    <label for="edit_nama" class="block text-sm font-medium text-gray-700">Nama Kategori</label>
                    <input type="text" id="edit_nama" name="nama" required 
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                </div>
                <div class="mb-4">
                    <label for="edit_deskripsi" class="block text-sm font-medium text-gray-700">Deskripsi</label>
                    <textarea id="edit_deskripsi" name="deskripsi" rows="3" 
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"></textarea>
                </div>
                <div class="mb-4">
                    <label class="flex items-center">
                        <input type="checkbox" id="edit_publish" name="publish" value="1" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500">
                        <span class="ml-2 text-sm text-gray-700">Published</span>
                    </label>
                </div>
                <div class="flex justify-end space-x-3">
                    <button type="button" onclick="closeEditCategoryModal()" class="px-4 py-2 bg-gray-300 text-gray-800 text-base font-medium rounded-md hover:bg-gray-400 transition duration-300">
                        Batal
                    </button>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white text-base font-medium rounded-md hover:bg-blue-700 transition duration-300">
                        Update
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div id="deleteCategoryModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden overflow-y-auto h-full w-full z-50">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-lg bg-white">
        <div class="mt-3 text-center">
            <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-red-100">
                <i class="fas fa-exclamation-triangle text-red-600 text-xl"></i>
            </div>
            <h3 class="text-lg font-medium text-gray-900 mt-4 mb-2">Konfirmasi Hapus Kategori</h3>
            <p class="text-sm text-gray-500 mb-6">
                Apakah Anda yakin ingin menghapus kategori <span id="deleteCategoryName" class="font-semibold text-gray-900"></span>?
                <br><span class="text-red-600 font-medium">Tindakan ini tidak dapat dibatalkan.</span>
            </p>
            <div class="flex justify-center space-x-3">
                <button type="button" onclick="closeDeleteCategoryModal()" class="px-4 py-2 bg-gray-300 text-gray-800 text-base font-medium rounded-md hover:bg-gray-400 transition duration-300">
                    Batal
                </button>
                <button type="button" onclick="confirmDeleteCategory()" class="px-4 py-2 bg-red-600 text-white text-base font-medium rounded-md hover:bg-red-700 transition duration-300">
                    <i class="fas fa-trash mr-2"></i>Hapus
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    function showAddCategoryModal() {
        document.getElementById('addCategoryModal').classList.remove('hidden');
    }

    function closeAddCategoryModal() {
        document.getElementById('addCategoryModal').classList.add('hidden');
        document.getElementById('addCategoryForm').reset();
    }

    function showEditCategoryModal(id, nama, deskripsi, publish) {
        document.getElementById('edit_nama').value = nama;
        document.getElementById('edit_deskripsi').value = deskripsi;
        document.getElementById('edit_publish').checked = publish;
        document.getElementById('editCategoryForm').action = `/admin/categories/${id}`;
        document.getElementById('editCategoryModal').classList.remove('hidden');
    }

    function closeEditCategoryModal() {
        document.getElementById('editCategoryModal').classList.add('hidden');
        document.getElementById('editCategoryForm').reset();
    }

    // Global variable to store the category ID to be deleted
    let categoryToDelete = null;

    function showDeleteCategoryModal(id, name) {
        categoryToDelete = id;
        document.getElementById('deleteCategoryName').textContent = name;
        document.getElementById('deleteCategoryModal').classList.remove('hidden');
    }

    function closeDeleteCategoryModal() {
        document.getElementById('deleteCategoryModal').classList.add('hidden');
        categoryToDelete = null;
    }

    function confirmDeleteCategory() {
        if (!categoryToDelete) {
            showMessage('Terjadi kesalahan: ID kategori tidak ditemukan', 'error');
            return;
        }

        // Show loading state on delete button
        const deleteButton = document.querySelector('#deleteCategoryModal button:last-child');
        const originalText = deleteButton.innerHTML;
        deleteButton.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Menghapus...';
        deleteButton.disabled = true;

        fetch(`/admin/categories/${categoryToDelete}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json',
            }
        })
        .then(response => response.json())
        .then(data => {
            // Reset button state
            deleteButton.innerHTML = originalText;
            deleteButton.disabled = false;
            
            if (data.success) {
                closeDeleteCategoryModal();
                showMessage(data.message, 'success');
                setTimeout(() => {
                    window.location.reload();
                }, 1500);
            } else {
                showMessage(data.message, 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showMessage('Terjadi kesalahan saat menghapus kategori', 'error');
            
            // Reset button state on error
            deleteButton.innerHTML = originalText;
            deleteButton.disabled = false;
        });
    }

    function showMessage(message, type) {
        const messageDiv = document.createElement('div');
        messageDiv.className = `fixed top-4 right-4 p-4 rounded-lg text-white z-50 transition duration-300 ${
            type === 'success' ? 'bg-green-600' : 'bg-red-600'
        }`;
        messageDiv.textContent = message;
        
        document.body.appendChild(messageDiv);
        
        setTimeout(() => {
            messageDiv.remove();
        }, 3000);
    }

    // Close modals when clicking outside
    document.getElementById('addCategoryModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeAddCategoryModal();
        }
    });

    document.getElementById('editCategoryModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeEditCategoryModal();
        }
    });

    document.getElementById('deleteCategoryModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeDeleteCategoryModal();
        }
    });
</script>
@endsection

