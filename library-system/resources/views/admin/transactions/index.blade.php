@extends('layouts.app')

@section('page-title', 'Transaksi Peminjaman')

@section('content')

<div class="space-y-6" x-data="{ 
    showDeleteModal: false, 
    deleteId: null,
    showReturnModal: false,
    returnId: null,
    searchQuery: '',
    filterStatus: '',
    activeTab: 'all'
}">

    <!-- Header Actions -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Transaksi</h2>
            <p class="text-sm text-gray-500 mt-1">Kelola peminjaman dan pengembalian buku</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('transactions.export') }}" 
               class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors flex items-center gap-2">
                <span>📊</span>
                <span>Export Excel</span>
            </a>
            <a href="{{ route('transactions.create') }}" 
               class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition-colors flex items-center gap-2">
                <span>📝</span>
                <span>Peminjaman Baru</span>
            </a>
        </div>
    </div>

    <!-- Tabs & Filters -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-4">
            <!-- Tabs -->
            <div class="flex items-center gap-2 border-b border-gray-200">
                <button 
                    @click="activeTab = 'all'"
                    :class="activeTab === 'all' ? 'border-indigo-600 text-indigo-600' : 'border-transparent text-gray-500 hover:text-gray-700'"
                    class="px-4 py-2 border-b-2 font-medium transition-colors">
                    Semua
                </button>
                <button 
                    @click="activeTab = 'borrowed'"
                    :class="activeTab === 'borrowed' ? 'border-indigo-600 text-indigo-600' : 'border-transparent text-gray-500 hover:text-gray-700'"
                    class="px-4 py-2 border-b-2 font-medium transition-colors">
                    Dipinjam
                </button>
                <button 
                    @click="activeTab = 'overdue'"
                    :class="activeTab === 'overdue' ? 'border-red-600 text-red-600' : 'border-transparent text-gray-500 hover:text-gray-700'"
                    class="px-4 py-2 border-b-2 font-medium transition-colors">
                    Terlambat
                </button>
                <button 
                    @click="activeTab = 'returned'"
                    :class="activeTab === 'returned' ? 'border-green-600 text-green-600' : 'border-transparent text-gray-500 hover:text-gray-700'"
                    class="px-4 py-2 border-b-2 font-medium transition-colors">
                    Kembali
                </button>
            </div>

            <!-- Search & Filter -->
            <div class="flex items-center gap-3">
                <input 
                    type="text" 
                    x-model="searchQuery"
                    placeholder="Cari transaksi..."
                    class="border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                >
                <select 
                    x-model="filterStatus"
                    class="border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                >
                    <option value="">Semua Status</option>
                    <option value="borrowed">Dipinjam</option>
                    <option value="returned">Kembali</option>
                    <option value="overdue">Terlambat</option>
                </select>
            </div>
        </div>
    </div>

    <!-- Transactions Table -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            ID Transaksi
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Anggota
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Buku
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Tanggal Pinjam
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Jatuh Tempo
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Tanggal Kembali
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Denda
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Status
                        </th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Aksi
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($transactions as $transaction)
                        @php
                            $isOverdue = $transaction->status === 'overdue' || 
                                ($transaction->status === 'borrowed' && 
                                 \Carbon\Carbon::parse($transaction->due_date)->isPast());
                            
                            $statusColors = [
                                'borrowed' => 'bg-blue-100 text-blue-700',
                                'returned' => 'bg-green-100 text-green-700',
                                'overdue' => 'bg-red-100 text-red-700',
                            ];
                            $statusLabels = [
                                'borrowed' => 'Dipinjam',
                                'returned' => 'Kembali',
                                'overdue' => 'Terlambat',
                            ];
                        @endphp
                        <tr class="hover:bg-gray-50 transition-colors {{ $isOverdue ? 'bg-red-50' : '' }}">
                            <td class="px-6 py-4">
                                <span class="font-mono text-sm font-semibold text-gray-800">
                                    {{ $transaction->transaction_code }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-full bg-indigo-100 flex items-center justify-center text-sm font-semibold text-indigo-600">
                                        {{ substr($transaction->member->name ?? 'N/A', 0, 2) }}
                                    </div>
                                    <div>
                                        <p class="font-medium text-gray-800">{{ $transaction->member->name ?? 'N/A' }}</p>
                                        <p class="text-xs text-gray-500">{{ $transaction->member->member_id ?? '' }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div>
                                    <p class="font-medium text-gray-800">{{ $transaction->book->title ?? 'N/A' }}</p>
                                    <p class="text-xs text-gray-500">{{ $transaction->book->author ?? '' }}</p>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div>
                                    <p class="text-sm text-gray-800">
                                        {{ \Carbon\Carbon::parse($transaction->borrow_date)->format('d M Y') }}
                                    </p>
                                    <p class="text-xs text-gray-500">
                                        {{ \Carbon\Carbon::parse($transaction->borrow_date)->format('H:i') }}
                                    </p>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div>
                                    <p class="text-sm {{ $isOverdue ? 'text-red-600 font-semibold' : 'text-gray-800' }}">
                                        {{ \Carbon\Carbon::parse($transaction->due_date)->format('d M Y') }}
                                    </p>
                                    @if($isOverdue)
                                        <p class="text-xs text-red-500">
                                            ({{ \Carbon\Carbon::parse($transaction->due_date)->diffInDays(now()) }} hari terlambat)
                                        </p>
                                    @endif
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                @if($transaction->return_date)
                                    <div>
                                        <p class="text-sm text-gray-800">
                                            {{ \Carbon\Carbon::parse($transaction->return_date)->format('d M Y') }}
                                        </p>
                                        <p class="text-xs text-gray-500">
                                            {{ \Carbon\Carbon::parse($transaction->return_date)->format('H:i') }}
                                        </p>
                                    </div>
                                @else
                                    <span class="text-sm text-gray-400">-</span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                @if($transaction->fine_amount > 0)
                                    <div>
                                        <p class="font-semibold text-red-600">
                                            Rp {{ number_format($transaction->fine_amount, 0, ',', '.') }}
                                        </p>
                                        @if($transaction->fine_paid)
                                            <span class="text-xs text-green-600">✓ Lunas</span>
                                        @else
                                            <span class="text-xs text-orange-600">⏳ Belum</span>
                                        @endif
                                    </div>
                                @else
                                    <span class="text-sm text-gray-400">-</span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-2 py-1 rounded-full text-xs font-medium {{ $statusColors[$transaction->status] ?? 'bg-gray-100 text-gray-700' }}">
                                    {{ $statusLabels[$transaction->status] ?? ucfirst($transaction->status) }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center justify-end gap-2">
                                    @if($transaction->status !== 'returned')
                                        <button 
                                            @click="returnId = {{ $transaction->id }}; showReturnModal = true"
                                            class="p-2 text-green-600 hover:bg-green-50 rounded-lg transition-colors"
                                            title="Proses Pengembalian">
                                            ↩️
                                        </button>
                                    @endif
                                    
                                    <a href="{{ route('transactions.show', $transaction->id) }}" 
                                       class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition-colors"
                                       title="Lihat Detail">
                                        👁️
                                    </a>
                                    
                                    <a href="{{ route('transactions.invoice', $transaction->id) }}" 
                                       target="_blank"
                                       class="p-2 text-purple-600 hover:bg-purple-50 rounded-lg transition-colors"
                                       title="Cetak Invoice">
                                        🖨️
                                    </a>
                                    
                                    @if($transaction->member?->phone)
                                        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $transaction->member->phone) }}?text={{ urlencode('Halo ' . $transaction->member->name . ', ini reminder untuk pengembalian buku.') }}" 
                                           target="_blank"
                                           class="p-2 text-green-600 hover:bg-green-50 rounded-lg transition-colors"
                                           title="Kirim WhatsApp">
                                            📱
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="px-6 py-12 text-center">
                                <div class="text-gray-400">
                                    <span class="text-6xl block mb-4">🔁</span>
                                    <p class="text-lg font-medium">Belum ada transaksi</p>
                                    <p class="text-sm mt-1">Mulai catat peminjaman buku</p>
                                    <a href="{{ route('transactions.create') }}" 
                                       class="inline-block mt-4 px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition-colors">
                                        Buat Transaksi Pertama
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($transactions->hasPages())
            <div class="px-6 py-4 border-t border-gray-200">
                {{ $transactions->links() }}
            </div>
        @endif
    </div>

    <!-- Return Modal -->
    <div 
        x-show="showReturnModal" 
        x-cloak
        class="fixed inset-0 z-50 overflow-y-auto"
    >
        <div class="flex items-center justify-center min-h-screen px-4">
            
            <div 
                x-show="showReturnModal"
                x-transition
                class="fixed inset-0 bg-gray-500 bg-opacity-75"
                @click="showReturnModal = false"
            ></div>

            <div 
                x-show="showReturnModal"
                x-transition
                class="relative bg-white rounded-xl shadow-2xl max-w-lg w-full p-6"
            >
                <button 
                    @click="showReturnModal = false"
                    class="absolute top-4 right-4 text-gray-400 hover:text-gray-600"
                >
                    ✕
                </button>

                <h3 class="text-xl font-bold text-gray-800 mb-4">Proses Pengembalian</h3>
                
                <form :action="'/transactions/' + returnId + '/return'" method="POST">
                    @csrf
                    @method('PATCH')
                    
                    <div class="space-y-4">
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <p class="text-sm text-gray-600">Konfirmasi pengembalian buku?</p>
                            <p class="text-xs text-gray-500 mt-1">Denda akan dihitung otomatis jika terlambat.</p>
                        </div>
                        
                        <div class="flex items-center gap-3">
                            <label class="flex items-center gap-2">
                                <input type="checkbox" name="confirm_return" required class="rounded">
                                <span class="text-sm text-gray-700">Saya konfirmasi buku telah dikembalikan</span>
                            </label>
                        </div>
                    </div>

                    <div class="flex items-center justify-end gap-3 mt-6">
                        <button 
                            type="button"
                            @click="showReturnModal = false"
                            class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-colors">
                            Batal
                        </button>
                        <button 
                            type="submit"
                            class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors">
                            Konfirmasi Pengembalian
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</div>

@endsection

@push('scripts')
<script>
// Transaction filtering
document.addEventListener('alpine:init', () => {
    Alpine.effect(() => {
        console.log('Transaction filters updated');
    });
});
</script>
@endpush
