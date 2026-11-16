<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="font-bold text-2xl text-slate-800 tracking-tight">
                    {{ __('Manajemen & Rekap Izin Pelatih (Sakit, Izin, Cuti)') }}
                </h2>
                <p class="text-sm text-slate-500 mt-1">Kelola persetujuan pengajuan ketidakhadiran pelatih dan pantau rekapitulasi laporan secara menyeluruh.</p>
            </div>
            <div>
                <button type="button" onclick="window.print()" class="px-4 py-2 rounded-xl border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 text-sm font-semibold shadow-sm inline-flex items-center gap-2 transition-colors">
                    <i class="fa-solid fa-print text-blue-600"></i> Cetak Rekap Laporan
                </button>
            </div>
        </div>
    </x-slot>

    <div class="py-8 bg-slate-50/50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if(session('success'))
                <div class="p-4 bg-emerald-50 border-l-4 border-emerald-500 rounded-r-xl text-emerald-700 font-medium text-sm flex items-center shadow-sm">
                    <i class="fa-solid fa-circle-check mr-3 text-lg"></i>
                    {{ session('success') }}
                </div>
            @endif

            <!-- Filter Laporan & Pengajuan -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-5">
                <form action="{{ route('admin.leaves.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-4 items-end">
                    <div>
                        <label for="coach_id" class="block text-xs font-semibold text-slate-500 uppercase mb-1">Pelatih</label>
                        <select name="coach_id" id="coach_id" class="block w-full rounded-lg border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                            <option value="">Semua Pelatih</option>
                            @foreach($coaches as $coach)
                                <option value="{{ $coach->id }}" {{ $coach_id == $coach->id ? 'selected' : '' }}>{{ $coach->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="month" class="block text-xs font-semibold text-slate-500 uppercase mb-1">Bulan</label>
                        <select name="month" id="month" class="block w-full rounded-lg border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                            <option value="">Semua Bulan</option>
                            @foreach([
                                '01' => 'Januari', '02' => 'Februari', '03' => 'Maret', '04' => 'April',
                                '05' => 'Mei', '06' => 'Juni', '07' => 'Juli', '08' => 'Agustus',
                                '09' => 'September', '10' => 'Oktober', '11' => 'November', '12' => 'Desember'
                            ] as $mVal => $mName)
                                <option value="{{ $mVal }}" {{ $month == $mVal ? 'selected' : '' }}>{{ $mName }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="year" class="block text-xs font-semibold text-slate-500 uppercase mb-1">Tahun</label>
                        <select name="year" id="year" class="block w-full rounded-lg border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                            <option value="">Semua Tahun</option>
                            @for($y = date('Y') + 1; $y >= date('Y') - 3; $y--)
                                <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
                            @endfor
                        </select>
                    </div>

                    <div>
                        <label for="type" class="block text-xs font-semibold text-slate-500 uppercase mb-1">Jenis Izin</label>
                        <select name="type" id="type" class="block w-full rounded-lg border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                            <option value="">Semua Jenis</option>
                            <option value="sakit" {{ $type === 'sakit' ? 'selected' : '' }}>Sakit</option>
                            <option value="izin" {{ $type === 'izin' ? 'selected' : '' }}>Izin</option>
                            <option value="cuti" {{ $type === 'cuti' ? 'selected' : '' }}>Cuti</option>
                        </select>
                    </div>

                    <div>
                        <label for="status" class="block text-xs font-semibold text-slate-500 uppercase mb-1">Status</label>
                        <select name="status" id="status" class="block w-full rounded-lg border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                            <option value="">Semua Status</option>
                            <option value="pending" {{ $status === 'pending' ? 'selected' : '' }}>Menunggu (Pending)</option>
                            <option value="approved" {{ $status === 'approved' ? 'selected' : '' }}>Disetujui (Approved)</option>
                            <option value="rejected" {{ $status === 'rejected' ? 'selected' : '' }}>Ditolak (Rejected)</option>
                        </select>
                    </div>

                    <div class="flex gap-2">
                        <button type="submit" class="flex-1 px-4 py-2 rounded-lg shadow-sm text-sm font-semibold text-white bg-blue-600 hover:bg-blue-700 transition-colors flex items-center justify-center gap-2">
                            <i class="fa-solid fa-filter"></i> Filter
                        </button>
                        @if(request()->hasAny(['coach_id', 'month', 'year', 'type', 'status']))
                            <a href="{{ route('admin.leaves.index') }}" class="px-3 py-2 border border-slate-300 rounded-lg text-sm font-medium text-slate-600 bg-white hover:bg-slate-50 flex items-center justify-center" title="Reset">
                                <i class="fa-solid fa-rotate-left"></i>
                            </a>
                        @endif
                    </div>
                </form>
            </div>

            <!-- Kartu Ringkasan Rekapitulasi -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-5 flex items-center justify-between">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wider text-blue-600">Menunggu Persetujuan</p>
                        <div class="mt-2 flex items-baseline gap-2">
                            <span class="text-2xl font-extrabold text-slate-800">{{ $summary['pending_count'] }}</span>
                            <span class="text-xs font-semibold text-slate-500">Pengajuan</span>
                        </div>
                    </div>
                    <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-xl">
                        <i class="fa-regular fa-clock"></i>
                    </div>
                </div>

                <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-5 flex items-center justify-between">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wider text-rose-600">Total Sakit (Disetujui)</p>
                        <div class="mt-2 flex items-baseline gap-2">
                            <span class="text-2xl font-extrabold text-slate-800">{{ $summary['sakit_days'] }}</span>
                            <span class="text-xs font-semibold text-slate-500">Hari ({{ $summary['sakit_count'] }}x)</span>
                        </div>
                    </div>
                    <div class="w-12 h-12 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center text-xl">
                        <i class="fa-solid fa-notes-medical"></i>
                    </div>
                </div>

                <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-5 flex items-center justify-between">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wider text-amber-600">Total Izin (Disetujui)</p>
                        <div class="mt-2 flex items-baseline gap-2">
                            <span class="text-2xl font-extrabold text-slate-800">{{ $summary['izin_days'] }}</span>
                            <span class="text-xs font-semibold text-slate-500">Hari ({{ $summary['izin_count'] }}x)</span>
                        </div>
                    </div>
                    <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center text-xl">
                        <i class="fa-solid fa-envelope-open-text"></i>
                    </div>
                </div>

                <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-5 flex items-center justify-between">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wider text-purple-600">Total Cuti (Disetujui)</p>
                        <div class="mt-2 flex items-baseline gap-2">
                            <span class="text-2xl font-extrabold text-slate-800">{{ $summary['cuti_days'] }}</span>
                            <span class="text-xs font-semibold text-slate-500">Hari ({{ $summary['cuti_count'] }}x)</span>
                        </div>
                    </div>
                    <div class="w-12 h-12 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center text-xl">
                        <i class="fa-solid fa-umbrella-beach"></i>
                    </div>
                </div>
            </div>

            <!-- Tabel Rekapitulasi Per Pelatih -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-2xl border border-slate-100 p-6" x-data="{ showRecap: true }">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h3 class="text-lg font-bold text-slate-800 flex items-center gap-2">
                            <i class="fa-solid fa-table-list text-blue-600"></i>
                            Rekapitulasi Ketidakhadiran Per Pelatih
                        </h3>
                        <p class="text-xs text-slate-500 mt-0.5">
                            Periode: {{ $month ? \Carbon\Carbon::createFromFormat('!m', $month)->translatedFormat('F') : 'Semua Bulan' }} {{ $year ?? 'Semua Tahun' }} (Hanya menghitung pengajuan yang telah disetujui)
                        </p>
                    </div>
                    <button type="button" @click="showRecap = !showRecap" class="text-xs font-semibold text-blue-600 hover:text-blue-800 flex items-center gap-1">
                        <span x-text="showRecap ? 'Sembunyikan Rekap' : 'Tampilkan Rekap'"></span>
                        <i class="fa-solid" :class="showRecap ? 'fa-chevron-up' : 'fa-chevron-down'"></i>
                    </button>
                </div>

                <div x-show="showRecap" x-transition class="overflow-x-auto">
                    <table class="w-full min-w-full divide-y divide-slate-200 border border-slate-100 rounded-xl overflow-hidden">
                        <thead class="bg-slate-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-bold text-slate-500 uppercase">Nama Pelatih</th>
                                <th class="px-4 py-3 text-center text-xs font-bold text-rose-600 uppercase">Sakit</th>
                                <th class="px-4 py-3 text-center text-xs font-bold text-amber-600 uppercase">Izin</th>
                                <th class="px-4 py-3 text-center text-xs font-bold text-purple-600 uppercase">Cuti</th>
                                <th class="px-4 py-3 text-center text-xs font-bold text-blue-600 uppercase">Pending</th>
                                <th class="px-4 py-3 text-center text-xs font-bold text-slate-700 uppercase">Total Hari Izin/Sakit/Cuti</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-slate-200 text-sm">
                            @forelse($coachRecap as $recap)
                                <tr class="hover:bg-slate-50 transition-colors">
                                    <td class="px-4 py-3 font-semibold text-slate-800">
                                        {{ $recap->coach->name }}
                                    </td>
                                    <td class="px-4 py-3 text-center">
                                        <span class="font-bold text-slate-800">{{ $recap->sakit_days }} Hari</span>
                                        <span class="text-xs text-slate-400">({{ $recap->sakit_count }}x)</span>
                                    </td>
                                    <td class="px-4 py-3 text-center">
                                        <span class="font-bold text-slate-800">{{ $recap->izin_days }} Hari</span>
                                        <span class="text-xs text-slate-400">({{ $recap->izin_count }}x)</span>
                                    </td>
                                    <td class="px-4 py-3 text-center">
                                        <span class="font-bold text-slate-800">{{ $recap->cuti_days }} Hari</span>
                                        <span class="text-xs text-slate-400">({{ $recap->cuti_count }}x)</span>
                                    </td>
                                    <td class="px-4 py-3 text-center">
                                        @if($recap->pending_count > 0)
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-blue-100 text-blue-700">
                                                {{ $recap->pending_count }} Menunggu
                                            </span>
                                        @else
                                            <span class="text-xs text-slate-400">0</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-center">
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold {{ $recap->total_days > 0 ? 'bg-slate-800 text-white' : 'bg-slate-100 text-slate-500' }}">
                                            {{ $recap->total_days }} Hari
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-4 py-6 text-center text-slate-400">Tidak ada data pelatih.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Daftar Pengajuan Izin Pelatih -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-2xl border border-slate-100 p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-bold text-slate-800 flex items-center gap-2">
                        <i class="fa-solid fa-clipboard-check text-blue-600"></i>
                        Daftar Pengajuan Sakit, Izin & Cuti Pelatih
                    </h3>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full min-w-full divide-y divide-slate-200">
                        <thead class="bg-slate-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-bold text-slate-500 uppercase">Pelatih</th>
                                <th class="px-6 py-3 text-left text-xs font-bold text-slate-500 uppercase">Jenis</th>
                                <th class="px-6 py-3 text-left text-xs font-bold text-slate-500 uppercase">Tanggal & Durasi</th>
                                <th class="px-6 py-3 text-left text-xs font-bold text-slate-500 uppercase">Alasan</th>
                                <th class="px-6 py-3 text-center text-xs font-bold text-slate-500 uppercase">Berkas Foto</th>
                                <th class="px-6 py-3 text-center text-xs font-bold text-slate-500 uppercase">Status</th>
                                <th class="px-6 py-3 text-right text-xs font-bold text-slate-500 uppercase">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-slate-200">
                            @forelse($leaves as $leave)
                                <tr class="hover:bg-slate-50 transition-colors">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="font-bold text-slate-900">{{ $leave->coach->name ?? 'N/A' }}</div>
                                        <div class="text-xs text-slate-400">Diajukan: {{ $leave->created_at->format('d M Y, H:i') }}</div>
                                    </td>

                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @if($leave->type === 'sakit')
                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-rose-100 text-rose-700">
                                                <i class="fa-solid fa-notes-medical mr-1.5"></i> Sakit
                                            </span>
                                        @elseif($leave->type === 'izin')
                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-700">
                                                <i class="fa-solid fa-envelope-open-text mr-1.5"></i> Izin
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-purple-100 text-purple-700">
                                                <i class="fa-solid fa-umbrella-beach mr-1.5"></i> Cuti
                                            </span>
                                        @endif
                                    </td>

                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-semibold text-slate-800">
                                            @if($leave->start_date->equalTo($leave->end_date))
                                                {{ $leave->start_date->translatedFormat('d M Y') }}
                                            @else
                                                {{ $leave->start_date->translatedFormat('d M Y') }} – {{ $leave->end_date->translatedFormat('d M Y') }}
                                            @endif
                                        </div>
                                        <div class="text-xs font-semibold text-blue-600 mt-0.5">
                                            {{ $leave->duration_days }} Hari
                                        </div>
                                    </td>

                                    <td class="px-6 py-4 text-sm text-slate-700 max-w-xs">
                                        <div class="line-clamp-2">{{ $leave->reason }}</div>
                                    </td>

                                    <td class="px-6 py-4 whitespace-nowrap text-center">
                                        @if($leave->attachment)
                                            <a href="{{ asset('storage/' . $leave->attachment) }}" target="_blank" class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-xs font-semibold bg-blue-50 text-blue-600 hover:bg-blue-100 border border-blue-200">
                                                <i class="fa-solid fa-image"></i> Lihat Foto
                                            </a>
                                        @else
                                            <span class="text-xs text-slate-400 italic">Tidak ada</span>
                                        @endif
                                    </td>

                                    <td class="px-6 py-4 whitespace-nowrap text-center">
                                        @if($leave->status === 'pending')
                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-blue-100 text-blue-700">
                                                <i class="fa-regular fa-clock mr-1"></i> Menunggu
                                            </span>
                                        @elseif($leave->status === 'approved')
                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-700">
                                                <i class="fa-solid fa-check mr-1"></i> Disetujui
                                            </span>
                                            @if($leave->approver)
                                                <div class="text-[10px] text-slate-400 mt-1">Oleh: {{ $leave->approver->name }}</div>
                                            @endif
                                        @else
                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-red-100 text-red-700">
                                                <i class="fa-solid fa-xmark mr-1"></i> Ditolak
                                            </span>
                                            @if($leave->approver)
                                                <div class="text-[10px] text-slate-400 mt-1">Oleh: {{ $leave->approver->name }}</div>
                                            @endif
                                        @endif
                                    </td>

                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                        <div class="flex items-center justify-end gap-2">
                                            <a href="{{ route('admin.leaves.show', $leave->id) }}" class="px-2.5 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold transition-colors inline-flex items-center gap-1" title="Lihat Detail Pengajuan">
                                                <i class="fa-regular fa-eye"></i> Detail
                                            </a>

                                            <button type="button"
                                                    onclick="openLeaveApprovalModal({{ $leave->id }}, '{{ $leave->status === 'pending' ? 'approved' : $leave->status }}', '{{ addslashes($leave->admin_note ?? '') }}', '{{ addslashes($leave->coach->name ?? '') }}')"
                                                    class="px-2.5 py-1.5 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold transition-colors inline-flex items-center gap-1 cursor-pointer">
                                                <i class="fa-solid fa-gavel"></i> {{ $leave->status === 'pending' ? 'Proses' : 'Ubah Status' }}
                                            </button>

                                            <form action="{{ route('admin.leaves.destroy', $leave->id) }}" method="POST" class="inline m-0" onsubmit="return confirm('Yakin ingin menghapus data pengajuan izin ini secara permanen?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="p-1.5 text-red-500 hover:text-red-700 transition-colors bg-transparent border-none cursor-pointer" title="Hapus Pengajuan">
                                                    <i class="fa-regular fa-trash-can"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-6 py-12 text-center text-slate-500">
                                        <i class="fa-solid fa-inbox text-3xl text-slate-300 mb-2 block"></i>
                                        Tidak ada data pengajuan izin pada filter ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($leaves->hasPages())
                    <div class="mt-4">
                        {{ $leaves->links() }}
                    </div>
                @endif
            </div>

        </div>
    </div>

    <!-- Modal Proses Persetujuan / Penolakan -->
    <div id="leaveApprovalModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 bg-slate-900 bg-opacity-75 transition-opacity" aria-hidden="true" onclick="closeLeaveApprovalModal()"></div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
            <div class="inline-block align-bottom bg-white rounded-2xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                <form id="leaveApprovalForm" method="POST">
                    @csrf
                    <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                        <div class="sm:flex sm:items-start">
                            <div class="mt-3 text-center sm:mt-0 sm:text-left w-full">
                                <h3 class="text-lg leading-6 font-bold text-slate-900" id="modal-title">
                                    Proses Pengajuan Izin <span id="modalCoachName" class="text-blue-600"></span>
                                </h3>
                                <div class="mt-4 space-y-4">
                                    <div>
                                        <label class="block text-sm font-semibold text-slate-700 mb-2">Keputusan</label>
                                        <select name="status" id="modalStatusSelect" required class="block w-full rounded-lg border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                                            <option value="approved">Setujui (Approve)</option>
                                            <option value="rejected">Tolak (Reject)</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-semibold text-slate-700 mb-2">Catatan Admin / Master (Opsional)</label>
                                        <textarea name="admin_note" id="modalAdminNote" rows="3" class="block w-full rounded-lg border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm" placeholder="Tambahkan catatan persetujuan atau alasan penolakan..."></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="bg-slate-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse rounded-b-2xl gap-2">
                        <button type="submit" class="w-full inline-flex justify-center rounded-lg border border-transparent shadow-sm px-4 py-2 bg-blue-600 text-base font-semibold text-white hover:bg-blue-700 focus:outline-none sm:w-auto sm:text-sm">
                            Simpan Keputusan
                        </button>
                        <button type="button" onclick="closeLeaveApprovalModal()" class="mt-3 w-full inline-flex justify-center rounded-lg border border-slate-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-slate-700 hover:bg-slate-50 focus:outline-none sm:mt-0 sm:w-auto sm:text-sm">
                            Batal
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function openLeaveApprovalModal(leaveId, currentStatus = 'approved', currentNote = '', coachName = '') {
            document.getElementById('leaveApprovalModal').classList.remove('hidden');
            document.getElementById('leaveApprovalForm').action = `/operations/coach-leaves/${leaveId}/status`;
            document.getElementById('modalCoachName').textContent = coachName ? `— ${coachName}` : '';

            const statusSelect = document.getElementById('modalStatusSelect');
            if (statusSelect) statusSelect.value = currentStatus;

            const noteTextarea = document.getElementById('modalAdminNote');
            if (noteTextarea) noteTextarea.value = currentNote;
        }

        function closeLeaveApprovalModal() {
            document.getElementById('leaveApprovalModal').classList.add('hidden');
        }
    </script>
</x-app-layout>
