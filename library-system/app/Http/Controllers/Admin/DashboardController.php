<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Member;
use App\Models\Transaction;
use App\Models\Category;
use App\Services\DashboardService;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    protected DashboardService $dashboardService;

    public function __construct(DashboardService $dashboardService)
    {
        $this->dashboardService = $dashboardService;
    }

    /**
     * Display the dashboard with statistics and charts
     */
    public function index(Request $request)
    {
        // Get statistics
        $stats = $this->dashboardService->getStatistics();
        
        // Get chart data
        $period = $request->get('period', 30);
        $chartData = $this->dashboardService->getBorrowingChartData($period);
        $categoryData = $this->dashboardService->getCategoryChartData();
        
        // Get recent transactions
        $recentTransactions = Transaction::with(['member', 'book'])
            ->latest()
            ->limit(10)
            ->get();
        
        // Get overdue books
        $overdueBooks = Transaction::with(['member', 'book'])
            ->where('status', 'borrowed')
            ->where('due_date', '<', now())
            ->get();
        
        return view('admin.dashboard.index', compact(
            'stats',
            'chartData',
            'categoryData',
            'recentTransactions',
            'overdueBooks'
        ));
    }

    /**
     * Get dashboard statistics via API
     */
    public function stats(Request $request)
    {
        $period = $request->get('period', 30);
        
        $data = [
            'stats' => $this->dashboardService->getStatistics(),
            'chart' => $this->dashboardService->getBorrowingChartData($period),
        ];
        
        return response()->json($data);
    }
}
