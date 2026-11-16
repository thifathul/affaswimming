<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.leaves.index') }}" class="text-slate-500 hover:text-slate-700 transition-colors bg-slate-100 hover:bg-slate-200 p-2 rounded-full w-8 h-8 flex items-center justify-center">
                <i class="fa-solid fa-arrow-left"></i>
            </a>
            <div>
                <h2 class="font-bold text-2xl text-slate-800 tracking-tight">
                    {{ __('Detail Pengajuan ' . ucfirst($coachLeave->type) . ' Pelatih') }}
                </h2>
                <p class="text-sm text-slate-500 mt-0.5">Tinjau informasi lengkap, berkas pendukung, dan berikan keputusan persetujuan atau penolakan.</p>
            </div>
        </div>
    </x-slot>

    <div class="py-8 bg-slate-50/50 min-h-screen">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if(session('success'))
                <div class="p-4 bg-emerald-50 border-l-4 border-emerald-500 rounded-r-xl text-emerald-700 font-medium text-sm flex items-center shadow-sm">
                    <i class="fa-solid fa-circle-check mr-3 text-lg"></i>
                    {{ session('success') }}
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Informasi Pelatih & Pengajuan -->
                <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 space-y-5">
                    <h3 class="text-lg font-bold text-slate-800 border-l-4 border-blue-600 pl-3">
                        Informasi Pengajuan Ketidakhadiran
                    </h3>

                    <div class="space-y-4">
                        <div class="flex items-start gap-4">
                            <div class="w-11 h-11 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-lg shrink-0">
                                <i class="fa-solid fa-user-tie"></i>
                            </div>
                            <div>
                                <p class="text-xs text-slate-400 uppercase font-semibold">Nama Pelatih</p>
                                <p class="text-slate-800 font-bold text-base">{{ $coachLeave->coach->name ?? 'N/A' }}</p>
                                <p class="text-xs text-slate-500">{{ $coachLeave->coach->email ?? '-' }} {{ $coachLeave->coach->position ? '• ' . $coachLeave->coach->position->name : '' }}</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-4">
                            <div class="w-11 h-11 rounded-xl bg-slate-50 text-slate-600 flex items-center justify-center text-lg shrink-0">
                                <i class="fa-solid fa-tag"></i>
                            </div>
                            <div>
                                <p class="text-xs text-slate-400 uppercase font-semibold mb-1">Jenis Ketidakhadiran</p>
                                @if($coachLeave->type === 'sakit')
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-rose-100 text-rose-700">
                                        <i class="fa-solid fa-notes-medical mr-1.5"></i> Sakit
                                    </span>
                                @elseif($coachLeave->type === 'izin')
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-700">
                                        <i class="fa-solid fa-envelope-open-text mr-1.5"></i> Izin
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-purple-100 text-purple-700">
                                        <i class="fa-solid fa-umbrella-beach mr-1.5"></i> Cuti
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="flex items-start gap-4">
                            <div class="w-11 h-11 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-lg shrink-0">
                                <i class="fa-solid fa-calendar-days"></i>
                            </div>
                            <div>
                                <p class="text-xs text-slate-400 uppercase font-semibold">Tanggal & Durasi Izin</p>
                                <p class="text-slate-800 font-bold">
                                    @if($coachLeave->start_date->equalTo($coachLeave->end_date))
                                        {{ $coachLeave->start_date->translatedFormat('l, d F Y') }}
                                    @else
                                        {{ $coachLeave->start_date->translatedFormat('d F Y') }} s/d {{ $coachLeave->end_date->translatedFormat('d F Y') }}
                                    @endif
                                </p>
                                <p class="text-xs font-semibold text-blue-600 mt-0.5">Total Durasi: {{ $coachLeave->duration_days }} Hari</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-4">
                            <div class="w-11 h-11 rounded-xl bg-slate-50 text-slate-500 flex items-center justify-center text-lg shrink-0">
                                <i class="fa-regular fa-clock"></i>
                            </div>
                            <div>
                                <p class="text-xs text-slate-400 uppercase font-semibold">Waktu Diajukan</p>
                                <p class="text-slate-700 text-sm font-medium">{{ $coachLeave->created_at->translatedFormat('d F Y, H:i') }} WIB</p>
                            </div>
                        </div>
                    </div>

                    <div class="pt-4 border-t border-slate-100">
                        <p class="text-xs text-slate-400 uppercase font-semibold mb-2">Alasan / Keterangan Pelatih</p>
                        <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 text-slate-700 text-sm leading-relaxed whitespace-pre-line">
                            {{ $coachLeave->reason }}
                        </div>
                    </div>
                </div>

                <!-- Berkas Foto Pendukung & Panel Keputusan -->
                <div class="space-y-6">
                    <!-- Berkas Pendukung / Foto Arsip -->
                    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6">
                        <h3 class="text-lg font-bold text-slate-800 flex items-center gap-2 mb-4">
                            <i class="fa-solid fa-paperclip text-blue-600"></i>
                            Berkas Foto Pendukung / Arsip
                        </h3>

                        @if($coachLeave->attachment)
                            @php
                                $fileUrl = asset('storage/' . $coachLeave->attachment);
                                $ext = strtolower(pathinfo($coachLeave->attachment, PATHINFO_EXTENSION));
                                $isImage = in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif']);
                            @endphp

                            @if($isImage)
                                <div class="mb-4 bg-slate-50 border border-slate-200 rounded-xl p-3 text-center">
                                    <a href="{{ $fileUrl }}" target="_blank">
                                        <img src="{{ $fileUrl }}" alt="Lampiran Bukti Izin" class="max-h-72 mx-auto rounded-lg shadow-sm object-contain">
                                    </a>
                                </div>
                            @endif

                            <div class="flex items-center justify-between bg-blue-50/70 border border-blue-100 rounded-xl p-3">
                                <div class="flex items-center gap-2 text-xs font-semibold text-slate-700 truncate">
                                    <i class="fa-regular fa-file-lines text-blue-600 text-base"></i>
                                    <span class="truncate">{{ basename($coachLeave->attachment) }}</span>
                                </div>
                                <a href="{{ $fileUrl }}" target="_blank" class="px-3 py-1.5 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold shrink-0 inline-flex items-center gap-1.5">
                                    <i class="fa-solid fa-up-right-from-square"></i> Buka Berkas
                                </a>
                            </div>
                        @else
                            <div class="bg-slate-50 border border-dashed border-slate-200 rounded-xl p-6 text-center text-slate-400">
                                <i class="fa-regular fa-image text-3xl mb-2 block"></i>
                                <p class="text-sm">Pelatih tidak melampirkan berkas foto pada pengajuan ini.</p>
                            </div>
                        @endif
                    </div>

                    <!-- Panel Keputusan Persetujuan / Penolakan -->
                    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6">
                        <h3 class="text-lg font-bold text-slate-800 flex items-center gap-2 mb-4">
                            <i class="fa-solid fa-gavel text-slate-600"></i>
                            Keputusan Admin / Master
                        </h3>

                        <div class="mb-5 flex items-center justify-between bg-slate-50 p-3 rounded-xl border border-slate-200">
                            <span class="text-sm text-slate-600 font-medium">Status Saat Ini:</span>
                            <div>
                                @if($coachLeave->status === 'pending')
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-blue-100 text-blue-700">
                                        <i class="fa-regular fa-clock mr-1.5"></i> Menunggu Persetujuan
                                    </span>
                                @elseif($coachLeave->status === 'approved')
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-700">
                                        <i class="fa-solid fa-check mr-1.5"></i> Disetujui
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-red-100 text-red-700">
                                        <i class="fa-solid fa-xmark mr-1.5"></i> Ditolak
                                    </span>
                                @endif
                            </div>
                        </div>

                        @if($coachLeave->approver)
                            <p class="text-xs text-slate-500 mb-4">
                                Terakhir diproses oleh: <strong>{{ $coachLeave->approver->name }}</strong> ({{ $coachLeave->updated_at->translatedFormat('d M Y, H:i') }})
                            </p>
                        @endif

                        <form action="{{ route('admin.leaves.updateStatus', $coachLeave->id) }}" method="POST" class="space-y-4">
                            @csrf

                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-2">Berikan Keputusan</label>
                                <div class="grid grid-cols-2 gap-3" id="decisionRadios">
                                    <label class="cursor-pointer">
                                        <input type="radio" name="status" value="approved" class="sr-only decision-radio" {{ $coachLeave->status === 'approved' || $coachLeave->status === 'pending' ? 'checked' : '' }} required>
                                        <div class="decision-btn text-center px-4 py-2.5 rounded-xl border-2 border-slate-200 bg-white font-semibold text-sm transition-all"
                                             data-active="border-emerald-500 bg-emerald-50 text-emerald-700"
                                             data-inactive="border-slate-200 bg-white text-slate-600">
                                            <i class="fa-solid fa-check mr-1.5"></i> Setujui Izin
                                        </div>
                                    </label>

                                    <label class="cursor-pointer">
                                        <input type="radio" name="status" value="rejected" class="sr-only decision-radio" {{ $coachLeave->status === 'rejected' ? 'checked' : '' }} required>
                                        <div class="decision-btn text-center px-4 py-2.5 rounded-xl border-2 border-slate-200 bg-white font-semibold text-sm transition-all"
                                             data-active="border-red-500 bg-red-50 text-red-700"
                                             data-inactive="border-slate-200 bg-white text-slate-600">
                                            <i class="fa-solid fa-xmark mr-1.5"></i> Tolak Izin
                                        </div>
                                    </label>
                                </div>
                            </div>

                            <div>
                                <label for="admin_note" class="block text-sm font-semibold text-slate-700 mb-2">Catatan Balasan (Opsional)</label>
                                <textarea name="admin_note" id="admin_note" rows="3"
                                          placeholder="Tulis catatan persetujuan atau alasan penolakan untuk pelatih..."
                                          class="block w-full rounded-xl border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">{{ old('admin_note', $coachLeave->admin_note) }}</textarea>
                            </div>

                            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2.5 px-4 rounded-xl transition-colors shadow-sm flex items-center justify-center gap-2">
                                <i class="fa-solid fa-floppy-disk"></i> Simpan Keputusan
                            </button>
                        </form>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const radios = document.querySelectorAll('.decision-radio');

            function updateDecisionStyles() {
                radios.forEach(radio => {
                    const btn = radio.nextElementSibling;
                    const activeClasses = btn.getAttribute('data-active').split(' ');
                    const inactiveClasses = btn.getAttribute('data-inactive').split(' ');

                    if (radio.checked) {
                        btn.classList.remove(...inactiveClasses);
                        btn.classList.add(...activeClasses);
                    } else {
                        btn.classList.remove(...activeClasses);
                        btn.classList.add(...inactiveClasses);
                    }
                });
            }

            radios.forEach(radio => radio.addEventListener('change', updateDecisionStyles));
            updateDecisionStyles();
        });
    </script>
</x-app-layout>
