<?php

namespace App\Http\Controllers\Pelatih;

use App\Http\Controllers\Controller;
use App\Models\CoachLeave;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CoachLeaveController extends Controller
{
    public function index(Request $request)
    {
        $month = $request->get('month');
        $year = $request->get('year', date('Y'));
        $type = $request->get('type');
        $status = $request->get('status');

        $baseQuery = CoachLeave::where('user_id', auth()->id());

        if ($month) {
            $baseQuery->whereMonth('start_date', $month);
        }
        if ($year) {
            $baseQuery->whereYear('start_date', $year);
        }

        // Hitung rekap berdasarkan periode (bulan/tahun) yang dipilih
        $allForPeriod = (clone $baseQuery)->get();
        $approvedForPeriod = $allForPeriod->where('status', 'approved');

        $summary = [
            'sakit_count' => $approvedForPeriod->where('type', 'sakit')->count(),
            'sakit_days' => $approvedForPeriod->where('type', 'sakit')->sum('duration_days'),
            'izin_count' => $approvedForPeriod->where('type', 'izin')->count(),
            'izin_days' => $approvedForPeriod->where('type', 'izin')->sum('duration_days'),
            'cuti_count' => $approvedForPeriod->where('type', 'cuti')->count(),
            'cuti_days' => $approvedForPeriod->where('type', 'cuti')->sum('duration_days'),
            'pending_count' => $allForPeriod->where('status', 'pending')->count(),
            'rejected_count' => $allForPeriod->where('status', 'rejected')->count(),
            'total_approved_days' => $approvedForPeriod->sum('duration_days'),
        ];

        $listQuery = (clone $baseQuery)->with('approver');

        if ($type) {
            $listQuery->where('type', $type);
        }
        if ($status) {
            $listQuery->where('status', $status);
        }

        $leaves = $listQuery->orderBy('start_date', 'desc')
            ->orderBy('created_at', 'desc')
            ->paginate(15)
            ->withQueryString();

        return view('pelatih.leaves.index', compact('leaves', 'summary', 'month', 'year', 'type', 'status'));
    }

    public function create()
    {
        return view('pelatih.leaves.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'type' => 'required|in:sakit,izin,cuti',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'reason' => 'required|string|max:1000',
            'attachment' => 'nullable|file|mimes:jpg,jpeg,png,webp,pdf|max:5120',
        ], [
            'type.required' => 'Jenis pengajuan wajib dipilih.',
            'start_date.required' => 'Tanggal mulai wajib diisi.',
            'end_date.required' => 'Tanggal selesai wajib diisi.',
            'end_date.after_or_equal' => 'Tanggal selesai harus sama dengan atau setelah tanggal mulai.',
            'reason.required' => 'Alasan atau keterangan wajib diisi.',
            'attachment.mimes' => 'Format berkas harus berupa JPG, JPEG, PNG, WEBP, atau PDF.',
            'attachment.max' => 'Ukuran berkas maksimal 5 MB.',
        ]);

        $attachmentPath = null;
        if ($request->hasFile('attachment')) {
            $attachmentPath = $request->file('attachment')->store('coach_leaves', 'public');
        }

        CoachLeave::create([
            'user_id' => auth()->id(),
            'type' => $validated['type'],
            'start_date' => $validated['start_date'],
            'end_date' => $validated['end_date'],
            'reason' => $validated['reason'],
            'attachment' => $attachmentPath,
            'status' => 'pending',
        ]);

        return redirect()->route('pelatih.leaves.index')->with('success', 'Pengajuan ' . ucfirst($validated['type']) . ' berhasil dikirim dan sedang menunggu persetujuan Admin/Master.');
    }

    public function destroy(CoachLeave $coachLeave)
    {
        if ($coachLeave->user_id !== auth()->id()) {
            abort(403, 'Anda tidak memiliki akses ke pengajuan ini.');
        }

        if ($coachLeave->status !== 'pending') {
            return back()->with('error', 'Pengajuan yang sudah diproses tidak dapat dibatalkan.');
        }

        if ($coachLeave->attachment) {
            Storage::disk('public')->delete($coachLeave->attachment);
        }

        $coachLeave->delete();

        return redirect()->route('pelatih.leaves.index')->with('success', 'Pengajuan berhasil dibatalkan dan dihapus.');
    }
}
