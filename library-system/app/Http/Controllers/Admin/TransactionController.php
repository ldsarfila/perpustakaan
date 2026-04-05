<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\Book;
use App\Models\Member;
use App\Services\TransactionService;
use App\Http\Requests\StoreTransactionRequest;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    protected TransactionService $transactionService;

    public function __construct(TransactionService $transactionService)
    {
        $this->transactionService = $transactionService;
    }

    /**
     * Display a listing of transactions
     */
    public function index(Request $request)
    {
        $query = Transaction::with(['member', 'book']);

        // Search filter
        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('transaction_code', 'like', "%{$request->search}%")
                  ->orWhereHas('member', function($q) use ($request) {
                      $q->where('name', 'like', "%{$request->search}%");
                  })
                  ->orWhereHas('book', function($q) use ($request) {
                      $q->where('title', 'like', "%{$request->search}%");
                  });
            });
        }

        // Status filter
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Tab filter (for frontend tabs)
        if ($request->filled('tab')) {
            if ($request->tab === 'overdue') {
                $query->where('status', 'borrowed')
                    ->where('due_date', '<', now());
            } else {
                $query->where('status', $request->tab);
            }
        }

        $transactions = $query->latest()->paginate(15);

        return view('admin.transactions.index', compact('transactions'));
    }

    /**
     * Show the form for creating a new transaction
     */
    public function create()
    {
        $members = Member::where('status', 'active')->get();
        $books = Book::where('stock', '>', 0)->get();
        
        return view('admin.transactions.create', compact('members', 'books'));
    }

    /**
     * Store a newly created transaction
     */
    public function store(StoreTransactionRequest $request)
    {
        $data = $request->validated();
        
        try {
            $transaction = $this->transactionService->createBorrowing($data);

            return redirect()->route('transactions.index')
                ->with('success', 'Transaksi peminjaman berhasil dibuat!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Gagal membuat transaksi: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified transaction
     */
    public function show(Transaction $transaction)
    {
        $transaction->load(['member', 'book', 'fines', 'payments']);
        
        return view('admin.transactions.show', compact('transaction'));
    }

    /**
     * Process book return
     */
    public function returnBook(Request $request, Transaction $transaction)
    {
        $request->validate([
            'confirm_return' => 'required|accepted',
        ]);

        try {
            $result = $this->transactionService->processReturn($transaction);

            $message = 'Pengembalian berhasil diproses.';
            if ($result['fine_amount'] > 0) {
                $message .= ' Denda: Rp ' . number_format($result['fine_amount'], 0, ',', '.');
            }

            return redirect()->route('transactions.index')
                ->with('success', $message);
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal memproses pengembalian: ' . $e->getMessage());
        }
    }

    /**
     * Generate and print invoice
     */
    public function invoice(Transaction $transaction)
    {
        $transaction->load(['member', 'book', 'fines', 'payments']);
        
        return view('admin.transactions.invoice', compact('transaction'));
    }

    /**
     * Send WhatsApp reminder
     */
    public function sendReminder(Transaction $transaction)
    {
        try {
            $this->transactionService->sendWhatsAppReminder($transaction);
            
            return redirect()->back()
                ->with('success', 'Notifikasi WhatsApp berhasil dikirim!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal mengirim notifikasi: ' . $e->getMessage());
        }
    }

    /**
     * Export transactions to Excel
     */
    public function export()
    {
        return $this->transactionService->exportToExcel();
    }
}
