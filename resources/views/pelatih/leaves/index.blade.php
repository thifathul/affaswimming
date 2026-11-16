<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="font-bold text-2xl text-slate-800 tracking-tight">
                    {{ __('Absensi Izin, Sakit & Cuti') }}
                </h2>
                <p class="text-sm text-slate-500 mt-1">Ajukan permohonan ketidakhadiran, pantau status persetujuan, dan lihat rekapitulasi izin Anda.</p>
            </div>
            <div>
                <a href="{{ route('pelatih.leaves.create') }}" class="action-btn-gold">
                    <i class="fa-solid fa-plus"></i> Ajukan Izin Baru
                </a>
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

            @if(session('error'))
                <div class="p-4 bg-red-50 border-l-4 border-red-500 rounded-r-xl text-red-700 font-medium text-sm flex items-center shadow-sm">
                    <i class="fa-solid fa-circle-exclamation mr-3 text-lg"></i>
                    {{ session('error') }}
                </div>
            @endif

            <!-- Filter Periode & Status -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-5">
                <form action="{{ route('pelatih.leaves.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-5 gap-4 items-end">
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
                        @if(request()->hasAny(['month', 'year', 'type', 'status']))
                            <a href="{{ route('pelatih.leaves.index') }}" class="px-3 py-2 border border-slate-300 rounded-lg text-sm font-medium text-slate-600 bg-white hover:bg-slate-50 flex items-center justify-center" title="Reset Filter">
                                <i class="fa-solid fa-rotate-left"></i>
                            </a>
                        @endif
                    </div>
                </form>
            </div>

            <!-- Kartu Rekapitulasi Kehadiran (Sakit, Izin, Cuti) -->
            <div>
                <div class="flex items-center justify-between mb-3">
                    <h3 class="text-sm font-bold text-slate-700 uppercase tracking-wider flex items-center gap-2">
                        <i class="fa-solid fa-chart-pie text-blue-600"></i>
                        Rekapitulasi Ketidakhadiran Anda (Disetujui)
                        @if($month || $year)
                            <span class="text-xs font-normal text-slate-500">
                                — Periode {{ $month ? \Carbon\Carbon::createFromFormat('!m', $month)->translatedFormat('F') : '' }} {{ $year ?? 'Semua Tahun' }}
                            </span>
                        @endif
                    </h3>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <!-- Rekap Sakit -->
                    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-5 flex items-center justify-between">
                        <div>
                            <p class="text-xs font-bold uppercase tracking-wider text-rose-600">Sakit</p>
                            <div class="mt-2 flex items-baseline gap-2">
                                <span class="text-2xl font-extrabold text-slate-800">{{ $summary['sakit_days'] }}</span>
                                <span class="text-xs font-semibold text-slate-500">Hari ({{ $summary['sakit_count'] }} pengajuan)</span>
                            </div>
                        </div>
                        <div class="w-12 h-12 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center text-xl">
                            <i class="fa-solid fa-notes-medical"></i>
                        </div>
                    </div>

                    <!-- Rekap Izin -->
                    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-5 flex items-center justify-between">
                        <div>
                            <p class="text-xs font-bold uppercase tracking-wider text-amber-600">Izin</p>
                            <div class="mt-2 flex items-baseline gap-2">
                                <span class="text-2xl font-extrabold text-slate-800">{{ $summary['izin_days'] }}</span>
                                <span class="text-xs font-semibold text-slate-500">Hari ({{ $summary['izin_count'] }} pengajuan)</span>
                            </div>
                        </div>
                        <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center text-xl">
                            <i class="fa-solid fa-envelope-open-text"></i>
                        </div>
                    </div>

                    <!-- Rekap Cuti -->
                    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-5 flex items-center justify-between">
                        <div>
                            <p class="text-xs font-bold uppercase tracking-wider text-purple-600">Cuti</p>
                            <div class="mt-2 flex items-baseline gap-2">
                                <span class="text-2xl font-extrabold text-slate-800">{{ $summary['cuti_days'] }}</span>
                                <span class="text-xs font-semibold text-slate-500">Hari ({{ $summary['cuti_count'] }} pengajuan)</span>
                            </div>
                        </div>
                        <div class="w-12 h-12 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center text-xl">
                            <i class="fa-solid fa-umbrella-beach"></i>
                        </div>
                    </div>

                    <!-- Total & Status Pending -->
                    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-5 flex items-center justify-between">
                        <div>
                            <p class="text-xs font-bold uppercase tracking-wider text-blue-600">Total Disetujui</p>
                            <div class="mt-2 flex items-baseline gap-2">
                                <span class="text-2xl font-extrabold text-slate-800">{{ $summary['total_approved_days'] }}</span>
                                <span class="text-xs font-semibold text-slate-500">Hari</span>
                            </div>
                            <p class="text-[11px] text-slate-500 mt-1">
                                Menunggu: <strong class="text-blue-600">{{ $summary['pending_count'] }}</strong> |
                                Ditolak: <strong class="text-red-600">{{ $summary['rejected_count'] }}</strong>
                            </p>
                        </div>
                        <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-xl">
                            <i class="fa-solid fa-calendar-check"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tabel Monitoring & Riwayat Pengajuan -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-2xl border border-slate-100 p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-bold text-slate-800">Daftar & Monitoring Status Pengajuan</h3>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full min-w-full divide-y divide-slate-200">
                        <thead class="bg-slate-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-bold text-slate-500 uppercase">Jenis</th>
                                <th class="px-6 py-3 text-left text-xs font-bold text-slate-500 uppercase">Tanggal & Durasi</th>
                                <th class="px-6 py-3 text-left text-xs font-bold text-slate-500 uppercase">Alasan / Keterangan</th>
                                <th class="px-6 py-3 text-center text-xs font-bold text-slate-500 uppercase">Berkas / Foto</th>
                                <th class="px-6 py-3 text-left text-xs font-bold text-slate-500 uppercase">Status & Catatan</th>
                                <th class="px-6 py-3 text-right text-xs font-bold text-slate-500 uppercase">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-slate-200">
                            @forelse($leaves as $leave)
                                <tr class="hover:bg-slate-50 transition-colors">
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
                                        <div class="text-[11px] text-slate-400 mt-1.5">
                                            Diajukan: {{ $leave->created_at->format('d M Y, H:i') }}
                                        </div>
                                    </td>

                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-bold text-slate-800">
                                            @if($leave->start_date->equalTo($leave->end_date))
                                                {{ $leave->start_date->translatedFormat('d F Y') }}
                                            @else
                                                {{ $leave->start_date->translatedFormat('d M Y') }} – {{ $leave->end_date->translatedFormat('d M Y') }}
                                            @endif
                                        </div>
                                        <div class="text-xs font-semibold text-blue-600 mt-1">
                                            <i class="fa-regular fa-calendar mr-1"></i> Durasi: {{ $leave->duration_days }} Hari
                                        </div>
                                    </td>

                                    <td class="px-6 py-4 text-sm text-slate-700 max-w-xs">
                                        <div class="line-clamp-3">{{ $leave->reason }}</div>
                                    </td>

                                    <td class="px-6 py-4 whitespace-nowrap text-center">
                                        @if($leave->attachment)
                                            <a href="{{ asset('storage/' . $leave->attachment) }}" target="_blank" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold bg-blue-50 text-blue-600 hover:bg-blue-100 transition-colors border border-blue-200">
                                                <i class="fa-solid fa-paperclip"></i> Lihat Berkas
                                            </a>
                                        @else
                                            <span class="text-xs text-slate-400 italic">Tidak ada</span>
                                        @endif
                                    </td>

                                    <td class="px-6 py-4">
                                        @if($leave->status === 'pending')
                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-blue-100 text-blue-700">
                                                <i class="fa-regular fa-clock mr-1.5"></i> Menunggu Persetujuan
                                            </span>
                                            <p class="text-xs text-slate-500 italic mt-1">Sedang ditinjau oleh Admin / Master.</p>
                                        @elseif($leave->status === 'approved')
                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-700">
                                                <i class="fa-solid fa-check mr-1.5"></i> Disetujui
                                            </span>
                                            @if($leave->approver)
                                                <div class="text-[11px] text-slate-400 mt-1">Oleh: {{ $leave->approver->name }}</div>
                                            @endif
                                            @if($leave->admin_note)
                                                <div class="bg-slate-50 border border-slate-200 rounded-lg p-2 text-xs text-slate-600 mt-1.5">
                                                    <strong>Catatan:</strong> {{ $leave->admin_note }}
                                                </div>
                                            @endif
                                        @else
                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-red-100 text-red-700">
                                                <i class="fa-solid fa-xmark mr-1.5"></i> Ditolak
                                            </span>
                                            @if($leave->approver)
                                                <div class="text-[11px] text-slate-400 mt-1">Oleh: {{ $leave->approver->name }}</div>
                                            @endif
                                            @if($leave->admin_note)
                                                <div class="bg-rose-50 border border-rose-100 rounded-lg p-2 text-xs text-rose-700 mt-1.5">
                                                    <strong>Alasan Ditolak:</strong> {{ $leave->admin_note }}
                                                </div>
                                            @endif
                                        @endif
                                    </td>

                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm">
                                        @if($leave->status === 'pending')
                                            <form action="{{ route('pelatih.leaves.destroy', $leave->id) }}" method="POST" class="inline" onsubmit="return confirm('Batalkan dan hapus pengajuan izin ini?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg text-xs font-semibold bg-red-50 text-red-600 hover:bg-red-100 border border-red-200 transition-colors cursor-pointer">
                                                    <i class="fa-regular fa-trash-can"></i> Batalkan
                                                </button>
                                            </form>
                                        @else
                                            <span class="text-xs text-slate-400">—</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-12 text-center">
                                        <div class="flex flex-col items-center justify-center text-slate-400">
                                            <i class="fa-solid fa-file-circle-check text-4xl mb-3"></i>
                                            <p class="text-base font-medium text-slate-500">Belum ada data pengajuan izin / sakit / cuti</p>
                                            <p class="text-sm mt-1 text-slate-400">Klik tombol "Ajukan Izin Baru" di kanan atas untuk membuat pengajuan.</p>
                                        </div>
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
</x-app-layout>
