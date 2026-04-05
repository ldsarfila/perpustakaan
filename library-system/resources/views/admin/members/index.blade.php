@extends('layouts.app')

@section('page-title', 'Manajemen Anggota')

@section('content')

<div class="space-y-6" x-data="{ 
    showDeleteModal: false, 
    deleteId: null,
    showQRModal: false,
    selectedMember: null,
    searchQuery: '',
    filterStatus: ''
}">

    <!-- Header Actions -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Daftar Anggota</h2>
            <p class="text-sm text-gray-500 mt-1">Kelola keanggotaan perpustakaan</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('members.export') }}" 
               class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors flex items-center gap-2">
                <span>📊</span>
                <span>Export Excel</span>
            </a>
            <a href="{{ route('members.create') }}" 
               class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition-colors flex items-center gap-2">
                <span>➕</span>
                <span>Tambah Anggota</span>
            </a>
        </div>
    </div>

    <!-- Filters & Search -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="md:col-span-2">
                <input 
                    type="text" 
                    x-model="searchQuery"
                    placeholder="Cari nama, NIS/NIP, email..."
                    class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                >
            </div>
            <div>
                <select 
                    x-model="filterStatus"
                    class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                >
                    <option value="">Semua Status</option>
                    <option value="active">Aktif</option>
                    <option value="inactive">Tidak Aktif</option>
                    <option value="suspended">Ditangguhkan</option>
                </select>
            </div>
        </div>
    </div>

    <!-- Members Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
        @forelse($members as $member)
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden hover:shadow-md transition-shadow">
                <!-- Card Header -->
                <div class="bg-gradient-to-r from-indigo-500 to-blue-600 p-4">
                    <div class="flex items-center justify-between">
                        <div class="w-16 h-16 bg-white rounded-full flex items-center justify-center text-2xl font-bold text-indigo-600">
                            {{ substr($member->name, 0, 1) }}
                        </div>
                        @php
                            $statusColors = [
                                'active' => 'bg-green-500',
                                'inactive' => 'bg-gray-500',
                                'suspended' => 'bg-red-500',
                            ];
                            $statusLabels = [
                                'active' => 'Aktif',
                                'inactive' => 'Tidak Aktif',
                                'suspended' => 'Ditangguhkan',
                            ];
                        @endphp
                        <span class="px-2 py-1 {{ $statusColors[$member->status] ?? 'bg-gray-500' }} text-white rounded-full text-xs font-medium">
                            {{ $statusLabels[$member->status] ?? ucfirst($member->status) }}
                        </span>
                    </div>
                </div>

                <!-- Card Body -->
                <div class="p-4 space-y-3">
                    <div>
                        <h4 class="font-semibold text-gray-800">{{ $member->name }}</h4>
                        <p class="text-sm text-gray-500">{{ $member->member_id }}</p>
                    </div>

                    <div class="space-y-2 text-sm">
                        <div class="flex items-center gap-2 text-gray-600">
                            <span>📧</span>
                            <span class="truncate">{{ $member->email ?? '-' }}</span>
                        </div>
                        <div class="flex items-center gap-2 text-gray-600">
                            <span>📱</span>
                            <span>{{ $member->phone ?? '-' }}</span>
                        </div>
                        <div class="flex items-center gap-2 text-gray-600">
                            <span>🏫</span>
                            <span>{{ ucwords(str_replace('_', ' ', $member->type)) ?? 'Umum' }}</span>
                        </div>
                    </div>

                    <!-- Stats -->
                    <div class="grid grid-cols-2 gap-2 pt-3 border-t border-gray-100">
                        <div class="text-center">
                            <p class="text-lg font-bold text-indigo-600">{{ $member->borrowed_books_count ?? 0 }}</p>
                            <p class="text-xs text-gray-500">Sedang Pinjam</p>
                        </div>
                        <div class="text-center">
                            <p class="text-lg font-bold text-green-600">{{ $member->total_borrows ?? 0 }}</p>
                            <p class="text-xs text-gray-500">Total Pinjam</p>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="flex items-center justify-between gap-2 pt-3 border-t border-gray-100">
                        <a href="{{ route('members.show', $member->id) }}" 
                           class="flex-1 px-3 py-2 bg-indigo-50 text-indigo-600 rounded-lg hover:bg-indigo-100 transition-colors text-center text-sm font-medium">
                            👁️ Detail
                        </a>
                        <button 
                            @click="selectedMember = {{ json_encode(['id' => $member->id, 'name' => $member->name, 'member_id' => $member->member_id]) }}; showQRModal = true"
                            class="px-3 py-2 bg-purple-50 text-purple-600 rounded-lg hover:bg-purple-100 transition-colors text-sm font-medium"
                            title="Lihat QR Code">
                            📱 QR
                        </button>
                        <a href="{{ route('members.edit', $member->id) }}" 
                           class="px-3 py-2 bg-blue-50 text-blue-600 rounded-lg hover:bg-blue-100 transition-colors text-sm font-medium">
                            ✏️
                        </a>
                        <button 
                            @click="deleteId = {{ $member->id }}; showDeleteModal = true"
                            class="px-3 py-2 bg-red-50 text-red-600 rounded-lg hover:bg-red-100 transition-colors text-sm font-medium"
                            title="Hapus">
                            🗑️
                        </button>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full">
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-12 text-center">
                    <div class="text-gray-400">
                        <span class="text-6xl block mb-4">👥</span>
                        <p class="text-lg font-medium">Belum ada anggota</p>
                        <p class="text-sm mt-1">Mulai daftarkan anggota perpustakaan Anda</p>
                        <a href="{{ route('members.create') }}" 
                           class="inline-block mt-4 px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition-colors">
                            Tambah Anggota Pertama
                        </a>
                    </div>
                </div>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if($members->hasPages())
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 px-6 py-4">
            {{ $members->links() }}
        </div>
    @endif

    <!-- QR Code Modal -->
    <div 
        x-show="showQRModal" 
        x-cloak
        class="fixed inset-0 z-50 overflow-y-auto"
        aria-labelledby="modal-title" 
        role="dialog" 
        aria-modal="true"
    >
        <div class="flex items-center justify-center min-h-screen px-4">
            
            <!-- Background overlay -->
            <div 
                x-show="showQRModal"
                x-transition:enter="ease-out duration-300"
                x-transition:enter-start="opacity-0"
                x-transition:enter-end="opacity-100"
                x-transition:leave="ease-in duration-200"
                x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0"
                class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity"
                @click="showQRModal = false"
            ></div>

            <!-- Modal panel -->
            <div 
                x-show="showQRModal"
                x-transition:enter="ease-out duration-300"
                x-transition:enter-start="opacity-0 scale-95"
                x-transition:enter-end="opacity-100 scale-100"
                x-transition:leave="ease-in duration-200"
                x-transition:leave-start="opacity-100 scale-100"
                x-transition:leave-end="opacity-0 scale-95"
                class="relative bg-white rounded-xl shadow-2xl transform transition-all max-w-md w-full p-6"
            >
                <button 
                    @click="showQRModal = false"
                    class="absolute top-4 right-4 text-gray-400 hover:text-gray-600"
                >
                    ✕
                </button>

                <div class="text-center">
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Kartu Anggota</h3>
                    <p class="text-sm text-gray-500 mb-6" x-text="selectedMember?.name"></p>

                    <!-- QR Code Placeholder -->
                    <div class="bg-white p-6 rounded-xl border-2 border-indigo-100 inline-block mb-4">
                        {{-- QR Code will be generated here --}}
                        <img src="data:image/png;base64,{{ \SimpleSoftwareIO\QrCode\Facades\QrCode::format('png')->size(200)->generate(selectedMember['member_id'] ?? '') }}" 
                             alt="QR Code"
                             class="w-48 h-48">
                    </div>

                    <p class="text-sm font-mono text-gray-600 mb-6" x-text="selectedMember?.member_id"></p>

                    <!-- Actions -->
                    <div class="flex items-center justify-center gap-3">
                        <a :href="'/members/' + selectedMember?.id + '/qr-card'" 
                           target="_blank"
                           class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition-colors flex items-center gap-2">
                            🖨️ Cetak Kartu
                        </a>
                        <button 
                            @click="showQRModal = false"
                            class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-colors">
                            Tutup
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div 
        x-show="showDeleteModal" 
        x-cloak
        class="fixed inset-0 z-50 overflow-y-auto"
        aria-labelledby="modal-title" 
        role="dialog" 
        aria-modal="true"
    >
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            
            <!-- Background overlay -->
            <div 
                x-show="showDeleteModal"
                x-transition:enter="ease-out duration-300"
                x-transition:enter-start="opacity-0"
                x-transition:enter-end="opacity-100"
                x-transition:leave="ease-in duration-200"
                x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0"
                class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity"
                @click="showDeleteModal = false"
            ></div>

            <!-- Modal panel -->
            <div 
                x-show="showDeleteModal"
                x-transition:enter="ease-out duration-300"
                x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                x-transition:leave="ease-in duration-200"
                x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full"
            >
                <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                    <div class="sm:flex sm:items-start">
                        <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-red-100 sm:mx-0 sm:h-10 sm:w-10">
                            <span class="text-xl">⚠️</span>
                        </div>
                        <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left">
                            <h3 class="text-lg leading-6 font-medium text-gray-900" id="modal-title">
                                Hapus Anggota?
                            </h3>
                            <div class="mt-2">
                                <p class="text-sm text-gray-500">
                                    Apakah Anda yakin ingin menghapus anggota ini? Pastikan tidak ada transaksi aktif.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                    <form :action="'/members/' + deleteId" method="POST" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" 
                                class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-red-600 text-base font-medium text-white hover:bg-red-700 focus:outline-none sm:ml-3 sm:w-auto sm:text-sm">
                            Hapus
                        </button>
                    </form>
                    <button 
                        @click="showDeleteModal = false"
                        type="button" 
                        class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                        Batal
                    </button>
                </div>
            </div>
        </div>
    </div>

</div>

@endsection

@push('scripts')
<script>
// Member card functionality
document.addEventListener('alpine:init', () => {
    Alpine.data('memberCard', () => ({
        init() {
            console.log('Member card initialized');
        }
    }));
});
</script>
@endpush
