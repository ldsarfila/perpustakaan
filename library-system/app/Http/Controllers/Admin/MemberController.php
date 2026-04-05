<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Member;
use App\Services\MemberService;
use App\Http\Requests\StoreMemberRequest;
use App\Http\Requests\UpdateMemberRequest;
use Illuminate\Http\Request;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class MemberController extends Controller
{
    protected MemberService $memberService;

    public function __construct(MemberService $memberService)
    {
        $this->memberService = $memberService;
    }

    /**
     * Display a listing of members
     */
    public function index(Request $request)
    {
        $query = Member::withCount(['transactions as borrowed_books_count' => function($q) {
            $q->where('status', 'borrowed');
        }]);

        // Search filter
        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('name', 'like', "%{$request->search}%")
                  ->orWhere('member_id', 'like', "%{$request->search}%")
                  ->orWhere('email', 'like', "%{$request->search}%");
            });
        }

        // Status filter
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $members = $query->latest()->paginate(12);

        return view('admin.members.index', compact('members'));
    }

    /**
     * Show the form for creating a new member
     */
    public function create()
    {
        return view('admin.members.create');
    }

    /**
     * Store a newly created member
     */
    public function store(StoreMemberRequest $request)
    {
        $data = $request->validated();
        
        $member = $this->memberService->create($data);

        return redirect()->route('members.index')
            ->with('success', 'Anggota berhasil ditambahkan!');
    }

    /**
     * Display the specified member
     */
    public function show(Member $member)
    {
        $member->load(['transactions.book', 'fines']);
        
        $stats = [
            'total_borrows' => $member->transactions()->count(),
            'active_borrows' => $member->transactions()->where('status', 'borrowed')->count(),
            'total_fines' => $member->fines()->sum('amount'),
            'paid_fines' => $member->fines()->where('is_paid', true)->sum('amount'),
        ];

        return view('admin.members.show', compact('member', 'stats'));
    }

    /**
     * Show the form for editing the specified member
     */
    public function edit(Member $member)
    {
        return view('admin.members.edit', compact('member'));
    }

    /**
     * Update the specified member
     */
    public function update(UpdateMemberRequest $request, Member $member)
    {
        $data = $request->validated();

        $this->memberService->update($member, $data);

        return redirect()->route('members.index')
            ->with('success', 'Data anggota berhasil diperbarui!');
    }

    /**
     * Remove the specified member
     */
    public function destroy(Member $member)
    {
        try {
            // Check if member has active transactions
            $hasActiveTransactions = $member->transactions()
                ->whereIn('status', ['borrowed', 'overdue'])
                ->exists();

            if ($hasActiveTransactions) {
                return redirect()->route('members.index')
                    ->with('error', 'Tidak dapat menghapus anggota yang masih memiliki transaksi aktif.');
            }

            $this->memberService->delete($member);
            
            return redirect()->route('members.index')
                ->with('success', 'Anggota berhasil dihapus!');
        } catch (\Exception $e) {
            return redirect()->route('members.index')
                ->with('error', 'Gagal menghapus anggota.');
        }
    }

    /**
     * Generate and display QR code for member card
     */
    public function qrCard(Member $member)
    {
        $qrCode = QrCode::format('png')
            ->size(300)
            ->generate($member->member_id);

        return view('admin.members.qr-card', compact('member', 'qrCode'));
    }

    /**
     * Export members to Excel
     */
    public function export()
    {
        return $this->memberService->exportToExcel();
    }
}
