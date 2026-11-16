<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('pelatih.leaves.index') }}" class="text-slate-500 hover:text-slate-700 transition-colors bg-slate-100 hover:bg-slate-200 p-2 rounded-full w-8 h-8 flex items-center justify-center">
                <i class="fa-solid fa-arrow-left"></i>
            </a>
            <div>
                <h2 class="font-bold text-2xl text-slate-800 tracking-tight">
                    {{ __('Formulir Pengajuan Izin / Sakit / Cuti') }}
                </h2>
                <p class="text-sm text-slate-500 mt-0.5">Isi formulir di bawah ini beserta berkas foto pendukung/arsip untuk mengajukan ketidakhadiran.</p>
            </div>
        </div>
    </x-slot>

    <div class="py-8 bg-slate-50/50 min-h-screen">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

            @if($errors->any())
                <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 rounded-r-xl text-red-700 text-sm shadow-sm">
                    <div class="font-bold mb-1 flex items-center gap-2">
                        <i class="fa-solid fa-circle-exclamation"></i> Terdapat kesalahan pada input Anda:
                    </div>
                    <ul class="list-disc list-inside space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-2xl border border-slate-100 p-6 sm:p-8">
                <form action="{{ route('pelatih.leaves.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                    @csrf

                    <!-- Pilihan Jenis Ketidakhadiran -->
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-3">
                            Jenis Pengajuan <span class="text-red-500">*</span>
                        </label>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4" id="leaveTypeCards">
                            <!-- Sakit -->
                            <label class="cursor-pointer">
                                <input type="radio" name="type" value="sakit" class="sr-only leave-type-radio" {{ old('type', 'sakit') === 'sakit' ? 'checked' : '' }} required>
                                <div class="leave-type-card p-4 rounded-xl border-2 border-slate-200 bg-white hover:bg-slate-50 transition-all flex items-center gap-3"
                                     data-active="border-rose-500 bg-rose-50/60 text-rose-700"
                                     data-inactive="border-slate-200 bg-white text-slate-700">
                                    <div class="w-10 h-10 rounded-lg bg-rose-100 text-rose-600 flex items-center justify-center text-lg shrink-0">
                                        <i class="fa-solid fa-notes-medical"></i>
                                    </div>
                                    <div>
                                        <div class="font-bold text-sm">Sakit</div>
                                        <div class="text-xs text-slate-500">Istirahat medis / sakit</div>
                                    </div>
                                </div>
                            </label>

                            <!-- Izin -->
                            <label class="cursor-pointer">
                                <input type="radio" name="type" value="izin" class="sr-only leave-type-radio" {{ old('type') === 'izin' ? 'checked' : '' }} required>
                                <div class="leave-type-card p-4 rounded-xl border-2 border-slate-200 bg-white hover:bg-slate-50 transition-all flex items-center gap-3"
                                     data-active="border-amber-500 bg-amber-50/60 text-amber-700"
                                     data-inactive="border-slate-200 bg-white text-slate-700">
                                    <div class="w-10 h-10 rounded-lg bg-amber-100 text-amber-600 flex items-center justify-center text-lg shrink-0">
                                        <i class="fa-solid fa-envelope-open-text"></i>
                                    </div>
                                    <div>
                                        <div class="font-bold text-sm">Izin</div>
                                        <div class="text-xs text-slate-500">Keperluan mendesak / pribadi</div>
                                    </div>
                                </div>
                            </label>

                            <!-- Cuti -->
                            <label class="cursor-pointer">
                                <input type="radio" name="type" value="cuti" class="sr-only leave-type-radio" {{ old('type') === 'cuti' ? 'checked' : '' }} required>
                                <div class="leave-type-card p-4 rounded-xl border-2 border-slate-200 bg-white hover:bg-slate-50 transition-all flex items-center gap-3"
                                     data-active="border-purple-500 bg-purple-50/60 text-purple-700"
                                     data-inactive="border-slate-200 bg-white text-slate-700">
                                    <div class="w-10 h-10 rounded-lg bg-purple-100 text-purple-600 flex items-center justify-center text-lg shrink-0">
                                        <i class="fa-solid fa-umbrella-beach"></i>
                                    </div>
                                    <div>
                                        <div class="font-bold text-sm">Cuti</div>
                                        <div class="text-xs text-slate-500">Cuti terjadwal / liburan</div>
                                    </div>
                                </div>
                            </label>
                        </div>
                    </div>

                    <!-- Tanggal Mulai & Selesai -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <div>
                            <label for="start_date" class="block text-sm font-bold text-slate-700 mb-2">
                                Tanggal Mulai <span class="text-red-500">*</span>
                            </label>
                            <input type="date" name="start_date" id="start_date" value="{{ old('start_date', date('Y-m-d')) }}" required
                                   class="block w-full rounded-xl border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                        </div>

                        <div>
                            <label for="end_date" class="block text-sm font-bold text-slate-700 mb-2">
                                Tanggal Selesai <span class="text-red-500">*</span>
                            </label>
                            <input type="date" name="end_date" id="end_date" value="{{ old('end_date', date('Y-m-d')) }}" required
                                   class="block w-full rounded-xl border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                            <p class="text-xs text-slate-400 mt-1">Isi sama dengan tanggal mulai jika hanya izin 1 hari.</p>
                        </div>
                    </div>

                    <!-- Alasan / Keterangan -->
                    <div>
                        <label for="reason" class="block text-sm font-bold text-slate-700 mb-2">
                            Alasan / Keterangan Lengkap <span class="text-red-500">*</span>
                        </label>
                        <textarea name="reason" id="reason" rows="4" required
                                  placeholder="Jelaskan alasan sakit, izin, atau cuti secara jelas..."
                                  class="block w-full rounded-xl border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">{{ old('reason') }}</textarea>
                    </div>

                    <!-- Unggah Berkas Foto / Arsip Pendukung -->
                    <div>
                        <label for="attachment" class="block text-sm font-bold text-slate-700 mb-2">
                            Unggah Berkas Foto Pendukung / Arsip <span class="text-slate-400 font-normal">(Opsional)</span>
                        </label>
                        <div class="border-2 border-dashed border-slate-300 rounded-xl p-6 text-center hover:border-blue-400 transition-colors bg-slate-50/50">
                            <input type="file" name="attachment" id="attachment" accept=".jpg,.jpeg,.png,.webp,.pdf"
                                   class="block w-full text-sm text-slate-600 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 cursor-pointer"
                                   onchange="previewAttachment(this)">
                            <p class="text-xs text-slate-500 mt-2">
                                <i class="fa-solid fa-cloud-arrow-up mr-1"></i>
                                Unggah foto surat keterangan dokter, bukti pendukung, atau dokumen arsip (Format: JPG, PNG, WEBP, atau PDF, Maks. 5 MB).
                            </p>
                            <div id="imagePreviewContainer" class="mt-4 hidden">
                                <p class="text-xs font-semibold text-slate-600 mb-2">Preview Foto:</p>
                                <img id="imagePreview" src="#" alt="Preview Berkas" class="max-h-56 mx-auto rounded-lg border border-slate-200 shadow-sm">
                            </div>
                        </div>
                    </div>

                    <!-- Tombol Submit -->
                    <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                        <a href="{{ route('pelatih.leaves.index') }}" class="px-5 py-2.5 rounded-xl border border-slate-300 text-sm font-semibold text-slate-700 bg-white hover:bg-slate-50 transition-colors">
                            Batal
                        </a>
                        <button type="submit" class="action-btn-gold">
                            <i class="fa-solid fa-paper-plane"></i> Kirim Pengajuan
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const radios = document.querySelectorAll('.leave-type-radio');
            const startInput = document.getElementById('start_date');
            const endInput = document.getElementById('end_date');

            function updateRadioCards() {
                radios.forEach(radio => {
                    const card = radio.nextElementSibling;
                    const activeClasses = card.getAttribute('data-active').split(' ');
                    const inactiveClasses = card.getAttribute('data-inactive').split(' ');

                    if (radio.checked) {
                        card.classList.remove(...inactiveClasses);
                        card.classList.add(...activeClasses);
                    } else {
                        card.classList.remove(...activeClasses);
                        card.classList.add(...inactiveClasses);
                    }
                });
            }

            radios.forEach(radio => radio.addEventListener('change', updateRadioCards));
            updateRadioCards();

            startInput.addEventListener('change', function () {
                if (endInput.value < startInput.value) {
                    endInput.value = startInput.value;
                }
                endInput.min = startInput.value;
            });
        });

        function previewAttachment(input) {
            const container = document.getElementById('imagePreviewContainer');
            const preview = document.getElementById('imagePreview');

            if (input.files && input.files[0]) {
                const file = input.files[0];
                if (file.type.startsWith('image/')) {
                    const reader = new FileReader();
                    reader.onload = function (e) {
                        preview.src = e.target.result;
                        container.classList.remove('hidden');
                    };
                    reader.readAsDataURL(file);
                } else {
                    container.classList.add('hidden');
                }
            } else {
                container.classList.add('hidden');
            }
        }
    </script>
</x-app-layout>
