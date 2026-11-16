<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CoachLeave;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CoachLeaveController extends Controller
{
    public function index(Request $request)
    {
        $coach_id = $request->get('coach_id');
        $month = $request->get('month');
        $year = $request->get('year', date('Y'));
        $type = $request->get('type');
        $status = $request->get('status');

        $coaches = User::where('role', 'pelatih')->orderBy('name', 'asc')->get();

        // Query dasar untuk rekapitulasi berdasarkan periode dan filter pelatih
        $periodQuery = CoachLeave::with(['coach', 'approver']);

        if ($coach_id) {
            $periodQuery->where('user_id', $coach_id);
        }
        if ($month) {
            $periodQuery->whereMonth('start_date', $month);
        }
        if ($year) {
            $periodQuery->whereYear('start_date', $year);
        }

        $periodLeaves = (clone $periodQuery)->get();
        $approvedLeaves = $periodLeaves->where('status', 'approved');

        $summary = [
            'pending_count' => $periodLeaves->where('status', 'pending')->count(),
            'sakit_count' => $approvedLeaves->where('type', 'sakit')->count(),
            'sakit_days' => $approvedLeaves->where('type', 'sakit')->sum('duration_days'),
            'izin_count' => $approvedLeaves->where('type', 'izin')->count(),
            'izin_days' => $approvedLeaves->where('type', 'izin')->sum('duration_days'),
            'cuti_count' => $approvedLeaves->where('type', 'cuti')->count(),
            'cuti_days' => $approvedLeaves->where('type', 'cuti')->sum('duration_days'),
            'total_approved_days' => $approvedLeaves->sum('duration_days'),
        ];

        // Rekapitulasi per pelatih untuk periode yang dipilih
        $coachRecap = $coaches->map(function ($coach) use ($periodLeaves) {
            $cLeaves = $periodLeaves->where('user_id', $coach->id);
            $cApproved = $cLeaves->where('status', 'approved');

            return (object) [
                'coach' => $coach,
                'sakit_count' => $cApproved->where('type', 'sakit')->count(),
                'sakit_days' => $cApproved->where('type', 'sakit')->sum('duration_days'),
                'izin_count' => $cApproved->where('type', 'izin')->count(),
                'izin_days' => $cApproved->where('type', 'izin')->sum('duration_days'),
                'cuti_count' => $cApproved->where('type', 'cuti')->count(),
                'cuti_days' => $cApproved->where('type', 'cuti')->sum('duration_days'),
                'pending_count' => $cLeaves->where('status', 'pending')->count(),
                'rejected_count' => $cLeaves->where('status', 'rejected')->count(),
                'total_days' => $cApproved->sum('duration_days'),
                'total_submissions' => $cLeaves->count(),
            ];
        });

        if ($coach_id) {
            $coachRecap = $coachRecap->filter(fn($item) => $item->coach->id == $coach_id);
        }

        // Daftar pengajuan dengan filter lengkap
        $listQuery = clone $periodQuery;
        if ($type) {
            $listQuery->where('type', $type);
        }
        if ($status) {
            $listQuery->where('status', $status);
        }

        $leaves = $listQuery->orderByRaw("CASE status WHEN 'pending' THEN 1 WHEN 'approved' THEN 2 WHEN 'rejected' THEN 3 ELSE 4 END")
            ->orderBy('start_date', 'desc')
            ->orderBy('created_at', 'desc')
            ->paginate(15)
            ->withQueryString();

        return view('admin.leaves.index', compact(
            'leaves',
            'coaches',
            'coachRecap',
            'summary',
            'coach_id',
            'month',
            'year',
            'type',
            'status'
        ));
    }

    public function show(CoachLeave $coachLeave)
    {
        $coachLeave->load(['coach.position', 'approver']);
        return view('admin.leaves.show', compact('coachLeave'));
    }

    public function updateStatus(Request $request, CoachLeave $coachLeave)
    {
        $validated = $request->validate([
            'status' => 'required|in:approved,rejected',
            'admin_note' => 'nullable|string|max:1000',
        ]);

        $coachLeave->update([
            'status' => $validated['status'],
            'admin_note' => $validated['admin_note'],
            'approved_by' => auth()->id(),
        ]);

        $statusLabel = $validated['status'] === 'approved' ? 'disetujui' : 'ditolak';

        return redirect()->back()->with('success', "Pengajuan izin pelatih {$coachLeave->coach->name} berhasil {$statusLabel}.");
    }

    public function destroy(CoachLeave $coachLeave)
    {
        if ($coachLeave->attachment) {
            Storage::disk('public')->delete($coachLeave->attachment);
        }

        $coachLeave->delete();

        return redirect()->route('admin.leaves.index')->with('success', 'Data pengajuan izin berhasil dihapus.');
    }
}
