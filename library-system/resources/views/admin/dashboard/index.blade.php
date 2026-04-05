@extends('layouts.app')

@section('page-title', 'Dashboard')

@section('content')

<div class="space-y-6" x-data="{ loading: false }">

    <!-- Stats Cards with Modern Hover Effect -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        
        <!-- Total Buku -->
        <div class="card-hover">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 font-medium">Total Buku</p>
                    <h3 class="text-3xl font-bold text-gray-800 mt-1">{{ number_format($stats['total_books'] ?? 0) }}</h3>
                    <p class="text-xs text-green-600 mt-2 flex items-center gap-1">
                        <span>↑</span>
                        <span>{{ $stats['books_available'] ?? 0 }} Tersedia</span>
                    </p>
                </div>
                <div class="w-14 h-14 bg-indigo-100 rounded-full flex items-center justify-center">
                    <span class="text-2xl">📚</span>
                </div>
            </div>
        </div>

        <!-- Buku Dipinjam -->
        <div class="card-hover">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 font-medium">Buku Dipinjam</p>
                    <h3 class="text-3xl font-bold text-gray-800 mt-1">{{ number_format($stats['books_borrowed'] ?? 0) }}</h3>
                    <p class="text-xs text-orange-600 mt-2 flex items-center gap-1">
                        <span>⏰</span>
                        <span>{{ $stats['overdue_books'] ?? 0 }} Terlambat</span>
                    </p>
                </div>
                <div class="w-14 h-14 bg-orange-100 rounded-full flex items-center justify-center">
                    <span class="text-2xl">🔁</span>
                </div>
            </div>
        </div>

        <!-- Total Anggota -->
        <div class="card-hover">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 font-medium">Total Anggota</p>
                    <h3 class="text-3xl font-bold text-gray-800 mt-1">{{ number_format($stats['total_members'] ?? 0) }}</h3>
                    <p class="text-xs text-blue-600 mt-2 flex items-center gap-1">
                        <span>✓</span>
                        <span>{{ $stats['active_members'] ?? 0 }} Aktif</span>
                    </p>
                </div>
                <div class="w-14 h-14 bg-blue-100 rounded-full flex items-center justify-center">
                    <span class="text-2xl">👥</span>
                </div>
            </div>
        </div>

        <!-- Pemasukan Bulan Ini -->
        <div class="card-hover">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 font-medium">Pemasukan Bulan Ini</p>
                    <h3 class="text-2xl font-bold text-gray-800 mt-1">Rp {{ number_format($stats['monthly_income'] ?? 0, 0, ',', '.') }}</h3>
                    <p class="text-xs text-green-600 mt-2 flex items-center gap-1">
                        <span>↑</span>
                        <span>+{{ $stats['income_growth'] ?? 0 }}% dari bulan lalu</span>
                    </p>
                </div>
                <div class="w-14 h-14 bg-green-100 rounded-full flex items-center justify-center">
                    <span class="text-2xl">💰</span>
                </div>
            </div>
        </div>

    </div>

    <!-- Charts & Recent Activity -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <!-- Chart Peminjaman (2/3 width) -->
        <div class="lg:col-span-2 card-hover">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-gray-800">Statistik Peminjaman</h3>
                <select 
                    x-model="chartPeriod"
                    @change="updateChart()"
                    class="border border-gray-300 rounded-lg px-3 py-1 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500"
                >
                    <option value="7">7 Hari Terakhir</option>
                    <option value="30">30 Hari Terakhir</option>
                    <option value="365">Tahun Ini</option>
                </select>
            </div>
            <canvas id="borrowingChart" height="120"></canvas>
        </div>

        <!-- Kategori Populer (1/3 width) -->
        <div class="card-hover">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Kategori Populer</h3>
            <canvas id="categoryChart" height="200"></canvas>
        </div>

    </div>

    <!-- Recent Transactions & Overdue Books -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        
        <!-- Transaksi Terbaru -->
        <div class="card-hover">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-gray-800">Transaksi Terbaru</h3>
                <a href="{{ route('transactions.index') }}" class="text-sm text-indigo-600 hover:text-indigo-800 font-medium">
                    Lihat Semua →
                </a>
            </div>
            
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="text-left text-xs text-gray-500 uppercase border-b border-gray-100">
                            <th class="pb-3 font-medium">Anggota</th>
                            <th class="pb-3 font-medium">Buku</th>
                            <th class="pb-3 font-medium">Tanggal</th>
                            <th class="pb-3 font-medium">Status</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm">
                        @forelse($recentTransactions as $transaction)
                            <tr class="border-b border-gray-50 hover:bg-gray-50">
                                <td class="py-3">
                                    <div class="flex items-center gap-2">
                                        <div class="w-8 h-8 rounded-full bg-indigo-100 flex items-center justify-center text-xs font-semibold text-indigo-600">
                                            {{ substr($transaction->member->name ?? 'N/A', 0, 2) }}
                                        </div>
                                        <span class="font-medium text-gray-800">{{ $transaction->member->name ?? 'N/A' }}</span>
                                    </div>
                                </td>
                                <td class="py-3 text-gray-600">{{ $transaction->book->title ?? 'N/A' }}</td>
                                <td class="py-3 text-gray-500">{{ $transaction->borrow_date->format('d M Y') ?? '-' }}</td>
                                <td class="py-3">
                                    @php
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
                                    <span class="px-2 py-1 rounded-full text-xs font-medium {{ $statusColors[$transaction->status] ?? 'bg-gray-100 text-gray-700' }}">
                                        {{ $statusLabels[$transaction->status] ?? ucfirst($transaction->status) }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-8 text-center text-gray-500">
                                    Belum ada transaksi
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Buku Terlambat -->
        <div class="card-hover">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-gray-800">⚠️ Buku Terlambat</h3>
                <span class="px-2 py-1 bg-red-100 text-red-700 rounded-full text-xs font-medium">
                    {{ count($overdueBooks) }} Buku
                </span>
            </div>
            
            <div class="space-y-3">
                @forelse($overdueBooks as $item)
                    <div class="flex items-center justify-between p-3 bg-red-50 rounded-lg border border-red-100">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-lg bg-red-100 flex items-center justify-center">
                                <span class="text-lg">📚</span>
                            </div>
                            <div>
                                <p class="font-medium text-gray-800">{{ $item->book->title ?? 'N/A' }}</p>
                                <p class="text-xs text-gray-500">{{ $item->member->name ?? 'N/A' }}</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="text-sm font-semibold text-red-600">
                                {{ \Carbon\Carbon::parse($item->due_date)->diffInDays(now()) }} hari
                            </p>
                            <p class="text-xs text-gray-500">Telat</p>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-8 text-gray-500">
                        <span class="text-4xl">✅</span>
                        <p class="mt-2">Tidak ada buku terlambat</p>
                    </div>
                @endforelse
            </div>
        </div>

    </div>

    <!-- Quick Actions -->
    <div class="card-hover">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Aksi Cepat</h3>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <a href="{{ route('transactions.create') }}" 
               class="flex flex-col items-center justify-center p-4 bg-gradient-to-br from-indigo-500 to-blue-600 text-white rounded-xl hover:shadow-lg transition-all transform hover:-translate-y-1">
                <span class="text-3xl mb-2">📝</span>
                <span class="text-sm font-medium">Peminjaman Baru</span>
            </a>
            
            <a href="{{ route('transactions.return') }}" 
               class="flex flex-col items-center justify-center p-4 bg-gradient-to-br from-green-500 to-emerald-600 text-white rounded-xl hover:shadow-lg transition-all transform hover:-translate-y-1">
                <span class="text-3xl mb-2">↩️</span>
                <span class="text-sm font-medium">Pengembalian</span>
            </a>
            
            <a href="{{ route('members.create') }}" 
               class="flex flex-col items-center justify-center p-4 bg-gradient-to-br from-purple-500 to-pink-600 text-white rounded-xl hover:shadow-lg transition-all transform hover:-translate-y-1">
                <span class="text-3xl mb-2">👤</span>
                <span class="text-sm font-medium">Anggota Baru</span>
            </a>
            
            <a href="{{ route('books.create') }}" 
               class="flex flex-col items-center justify-center p-4 bg-gradient-to-br from-orange-500 to-red-600 text-white rounded-xl hover:shadow-lg transition-all transform hover:-translate-y-1">
                <span class="text-3xl mb-2">📖</span>
                <span class="text-sm font-medium">Tambah Buku</span>
            </a>
        </div>
    </div>

</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    
    // Borrowing Chart with Gradient
    const borrowingCtx = document.getElementById('borrowingChart').getContext('2d');
    
    // Create gradient for borrowed line
    let borrowGradient = borrowingCtx.createLinearGradient(0, 0, 0, 400);
    borrowGradient.addColorStop(0, 'rgba(79, 70, 229, 0.5)');
    borrowGradient.addColorStop(1, 'rgba(79, 70, 229, 0)');
    
    // Create gradient for returned line
    let returnGradient = borrowingCtx.createLinearGradient(0, 0, 0, 400);
    returnGradient.addColorStop(0, 'rgba(16, 185, 129, 0.5)');
    returnGradient.addColorStop(1, 'rgba(16, 185, 129, 0)');
    
    const borrowingChart = new Chart(borrowingCtx, {
        type: 'line',
        data: {
            labels: {!! json_encode($chartData['labels'] ?? []) !!},
            datasets: [{
                label: 'Peminjaman',
                data: {!! json_encode($chartData['borrowed'] ?? []) !!},
                borderColor: '#4F46E5',
                backgroundColor: borrowGradient,
                tension: 0.4,
                fill: true,
                pointBackgroundColor: '#4F46E5',
                pointBorderColor: '#fff',
                pointBorderWidth: 2,
                pointRadius: 4,
                pointHoverRadius: 6,
                pointHoverBackgroundColor: '#4F46E5',
                pointHoverBorderColor: '#fff',
                pointHoverBorderWidth: 3
            }, {
                label: 'Pengembalian',
                data: {!! json_encode($chartData['returned'] ?? []) !!},
                borderColor: '#10B981',
                backgroundColor: returnGradient,
                tension: 0.4,
                fill: true,
                pointBackgroundColor: '#10B981',
                pointBorderColor: '#fff',
                pointBorderWidth: 2,
                pointRadius: 4,
                pointHoverRadius: 6,
                pointHoverBackgroundColor: '#10B981',
                pointHoverBorderColor: '#fff',
                pointHoverBorderWidth: 3
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: true,
                    position: 'top',
                },
                tooltip: {
                    mode: 'index',
                    intersect: false,
                    backgroundColor: 'rgba(255, 255, 255, 0.9)',
                    titleColor: '#1F2937',
                    bodyColor: '#6B7280',
                    borderColor: '#E5E7EB',
                    borderWidth: 1,
                    padding: 12,
                    displayColors: true,
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: {
                        color: '#F3F4F6',
                    },
                    ticks: {
                        color: '#6B7280',
                    }
                },
                x: {
                    grid: {
                        display: false,
                    },
                    ticks: {
                        color: '#6B7280',
                    }
                }
            }
        }
    });
    
    // Category Chart
    const categoryCtx = document.getElementById('categoryChart').getContext('2d');
    const categoryChart = new Chart(categoryCtx, {
        type: 'doughnut',
        data: {
            labels: {!! json_encode($categoryData['labels'] ?? []) !!},
            datasets: [{
                data: {!! json_encode($categoryData['values'] ?? []) !!},
                backgroundColor: [
                    '#4F46E5',
                    '#10B981',
                    '#F59E0B',
                    '#EF4444',
                    '#8B5CF6',
                    '#EC4899',
                    '#06B6D4',
                    '#84CC16',
                ],
                borderWidth: 0,
                hoverOffset: 10
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '65%',
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        padding: 15,
                        usePointStyle: true,
                        pointStyle: 'circle',
                    }
                },
                tooltip: {
                    backgroundColor: 'rgba(255, 255, 255, 0.9)',
                    titleColor: '#1F2937',
                    bodyColor: '#6B7280',
                    borderColor: '#E5E7EB',
                    borderWidth: 1,
                    padding: 12,
                    callbacks: {
                        label: function(context) {
                            const total = context.dataset.data.reduce((a, b) => a + b, 0);
                            const percentage = ((context.raw / total) * 100).toFixed(1);
                            return `${context.label}: ${context.raw} (${percentage}%)`;
                        }
                    }
                }
            }
        }
    });
    
    // Update chart based on period selection
    window.updateChart = function() {
        const period = document.querySelector('[x-model="chartPeriod"]').value;
        // Fetch new data via AJAX and update chart
        fetch(`/api/dashboard/stats?period=${period}`)
            .then(response => response.json())
            .then(data => {
                borrowingChart.data.labels = data.labels;
                borrowingChart.data.datasets[0].data = data.borrowed;
                borrowingChart.data.datasets[1].data = data.returned;
                borrowingChart.update();
            });
    };
});
</script>
@endpush
