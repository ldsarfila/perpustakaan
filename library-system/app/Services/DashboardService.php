<?php

namespace App\Services;

use App\Models\Book;
use App\Models\Member;
use App\Models\Transaction;
use App\Models\Fine;
use App\Enums\TransactionStatus;
use Carbon\Carbon;

class DashboardService
{
    /**
     * Get dashboard statistics
     */
    public function getStatistics(): array
    {
        return [
            'total_books' => Book::count(),
            'books_available' => Book::where('stock', '>', 0)->sum('stock'),
            'books_borrowed' => Transaction::where('status', 'borrowed')->count(),
            'overdue_books' => Transaction::where('status', 'borrowed')
                ->where('due_date', '<', now())
                ->count(),
            'total_members' => Member::count(),
            'active_members' => Member::where('status', 'active')->count(),
            'monthly_income' => Fine::where('is_paid', true)
                ->whereMonth('paid_at', now()->month)
                ->whereYear('paid_at', now()->year)
                ->sum('amount'),
            'income_growth' => $this->calculateIncomeGrowth(),
        ];
    }

    /**
     * Calculate income growth percentage from previous month
     */
    private function calculateIncomeGrowth(): float
    {
        $currentMonth = Fine::where('is_paid', true)
            ->whereMonth('paid_at', now()->month)
            ->whereYear('paid_at', now()->year)
            ->sum('amount');

        $previousMonth = Fine::where('is_paid', true)
            ->whereMonth('paid_at', now()->copy()->subMonth()->month)
            ->whereYear('paid_at', now()->copy()->subMonth()->year)
            ->sum('amount');

        if ($previousMonth == 0) {
            return $currentMonth > 0 ? 100 : 0;
        }

        return round((($currentMonth - $previousMonth) / $previousMonth) * 100, 2);
    }

    /**
     * Get borrowing chart data
     */
    public function getBorrowingChartData(int $days = 30): array
    {
        $startDate = now()->subDays($days);
        
        $labels = [];
        $borrowed = [];
        $returned = [];

        for ($i = $days; $i >= 0; $i--) {
            $date = now()->copy()->subDays($i);
            $dateStr = $date->format('d M');
            
            $labels[] = $dateStr;
            
            $borrowed[] = Transaction::whereDate('borrow_date', $date)
                ->count();
            
            $returned[] = Transaction::whereDate('return_date', $date)
                ->count();
        }

        return [
            'labels' => $labels,
            'borrowed' => $borrowed,
            'returned' => $returned,
        ];
    }

    /**
     * Get category distribution chart data
     */
    public function getCategoryChartData(): array
    {
        $categories = Book::select('category_id')
            ->selectRaw('COUNT(*) as count')
            ->groupBy('category_id')
            ->with('category')
            ->get();

        return [
            'labels' => $categories->pluck('category.name')->toArray(),
            'values' => $categories->pluck('count')->toArray(),
        ];
    }

    /**
     * Get recent activity data
     */
    public function getRecentActivity(int $limit = 10)
    {
        return Transaction::with(['member', 'book'])
            ->latest()
            ->limit($limit)
            ->get();
    }

    /**
     * Get overdue transactions
     */
    public function getOverdueTransactions()
    {
        return Transaction::with(['member', 'book'])
            ->where('status', 'borrowed')
            ->where('due_date', '<', now())
            ->get();
    }
}
