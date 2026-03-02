<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Detail Surat') }}
            </h2>
            <a href="{{ route('surat.index') }}" class="text-blue-500 hover:text-blue-700">Kembali</a>
        </div>
    </x-slot>

    <style>
        .sidebar-premium {
            display: none !important;
        }

        .main-content {
            margin-left: 0 !important;
            width: 100% !important;
        }

        nav.sticky {
            width: 100% !important;
            left: 0 !important;
        }

        main.flex-1 {
            padding-top: 0.5rem !important;
        }
    </style>

    <div class="py-0 animate-fade-up">
        <div class="max-w-[1400px] mx-auto xl:px-4">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8">
                <!-- PDF Viewer -->
                <div class="lg:col-span-8 xl:col-span-9 glass-card overflow-hidden flex flex-col min-h-[1000px]">
                    <div class="p-3 flex flex-col h-full">
                        @if($surat->file_path)
                            <div
                                class="rounded-xl overflow-hidden border border-gray-200 shadow-inner flex-1 w-full relative bg-gray-100">
                                <iframe src="{{ asset('storage/' . $surat->file_path) }}"
                                    class="absolute inset-0 w-full h-full" frameborder="0"></iframe>
                            </div>
                        @else
                            <div
                                class="h-[400px] flex flex-col items-center justify-center bg-gray-50 rounded-xl border border-dashed border-gray-300">
                                <p class="text-gray-400">File tidak ditemukan atau rusak.</p>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Metadata & Actions -->
                <div class="lg:col-span-4 xl:col-span-3 space-y-6 flex flex-col order-first lg:order-none">
                    <div class="glass-card p-5 border-l-4 border-indigo-500 rounded-l-none bg-white">
                        <div class="flex justify-between items-start mb-3 border-b border-gray-100 pb-2">
                            <div>
                                <h3 class="font-bold text-sm font-premium text-gray-800">Informasi & Distribusi</h3>
                                <p class="text-[11px] font-bold text-indigo-600 mt-0.5">{{ $surat->nomor_surat }}</p>
                            </div>
                            <span
                                class="px-2 py-0.5 text-[10px] font-bold rounded-full {{ $surat->jenis == 'masuk' ? 'bg-emerald-100 text-emerald-700' : 'bg-blue-100 text-blue-700' }}">
                                {{ ucfirst($surat->jenis) }}
                            </span>
                        </div>

                        <dl class="space-y-2 mb-3">
                            <div>
                                <dt class="text-[9px] font-semibold text-gray-400 uppercase tracking-widest">Perihal
                                </dt>
                                <dd class="text-xs text-gray-700 leading-relaxed font-medium mt-0.5">
                                    {{ $surat->perihal }}
                                </dd>
                            </div>
                            <div>
                                <dt class="text-[9px] font-semibold text-gray-400 uppercase tracking-widest mb-1">Status
                                    Utama</dt>
                                <dd>
                                    <span class="px-2 py-0.5 text-[10px] font-bold rounded bg-amber-100 text-amber-700">
                                        {{ ucfirst($surat->status) }}
                                    </span>
                                </dd>
                            </div>
                        </dl>

                        @if(Auth::user()->hasRole('Super Admin'))
                            <div class="pt-3 border-t border-gray-100">
                                <div class="flex justify-between items-center mb-2">
                                    <h4 class="font-bold text-[10px] uppercase tracking-wider text-gray-500">Distribusi
                                        Departemen</h4>
                                    <!-- Toggle Button -->
                                    <button onclick="document.getElementById('dist-form').classList.toggle('hidden')"
                                        class="text-indigo-600 hover:text-indigo-800 bg-indigo-50 hover:bg-indigo-100 p-1 rounded transition-colors"
                                        title="Tambah Distribusi">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M12 4v16m8-8H4"></path>
                                        </svg>
                                    </button>
                                </div>

                                <div id="dist-form"
                                    class="hidden mb-3 bg-indigo-50/50 p-2.5 rounded border border-indigo-100/50">
                                    <form action="{{ route('surat.distribusi_batch', $surat) }}" method="POST"
                                        class="space-y-1.5">
                                        @csrf
                                        <p class="text-[9px] font-bold text-indigo-800 uppercase tracking-wider">Pilih
                                            Bagian Tujuan:</p>
                                        <div class="grid grid-cols-1 gap-1 max-h-28 overflow-y-auto pr-1">
                                            @foreach($bagians as $bagian)
                                                @if(!$surat->bagians->contains($bagian->id))
                                                    <label
                                                        class="flex items-center space-x-2 p-1 bg-white border border-gray-100 hover:border-indigo-300 rounded cursor-pointer transition-colors shadow-sm">
                                                        <input type="checkbox" name="bagian_ids[]" value="{{ $bagian->id }}"
                                                            class="w-3 h-3 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500">
                                                        <span
                                                            class="text-[10px] font-medium text-gray-700 truncate">{{ $bagian->name }}</span>
                                                    </label>
                                                @endif
                                            @endforeach
                                        </div>
                                        <button type="submit"
                                            class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-1.5 rounded text-[10px] transition-colors mt-1 shadow-sm">
                                            Kirim Distribusi
                                        </button>
                                    </form>
                                </div>

                                @if($surat->bagians->count() > 0)
                                    <ul class="space-y-1">
                                        @foreach($surat->bagians as $b)
                                            <li
                                                class="flex justify-between items-center text-xs p-1.5 bg-gray-50 rounded border border-gray-100">
                                                <span class="font-semibold text-gray-700 truncate pr-2 text-[10px]"
                                                    title="{{ $b->name }}">{{ $b->name }}</span>
                                                <span
                                                    class="px-1.5 py-0.5 rounded flex-shrink-0 text-[9px] font-bold {{ $b->pivot->status == 'selesai' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                                                    {{ ucfirst(str_replace('_', ' ', $b->pivot->status)) }}
                                                </span>
                                            </li>
                                        @endforeach
                                    </ul>
                                @else
                                    <p
                                        class="text-[10px] text-gray-500 italic text-center py-1.5 bg-gray-50 rounded border border-dashed border-gray-200">
                                        Belum didistribusikan.</p>
                                @endif
                            </div>
                        @endif
                    </div>

                    <!-- Workflow Actions for Admin Bagian & Kabag -->
                    @if(!Auth::user()->hasRole('Super Admin') && $userStatus)

                        @if(Auth::user()->hasRole('Admin Bagian'))

                            @if($userStatus == 'dikirim')
                                <div class="glass-card p-8 bg-gradient-to-br from-white to-blue-50/50 border border-blue-100">
                                    <h3 class="font-bold text-lg mb-4 font-premium text-blue-800">Surat Baru Diterima</h3>
                                    <p class="text-sm text-gray-600 mb-6">Surat ini baru saja didistribusikan ke bagian Anda.
                                        Silakan konfirmasi penerimaan.</p>
                                    <form action="{{ route('surat.terima', $surat) }}" method="POST">
                                        @csrf
                                        <button type="submit"
                                            class="btn-premium w-full justify-center !from-blue-500 !to-indigo-600 !shadow-blue-200">
                                            Terima Surat
                                        </button>
                                    </form>
                                </div>

                            @elseif($userStatus == 'diterima')
                                <div class="glass-card p-8 bg-gradient-to-br from-white to-orange-50/50 border border-orange-100">
                                    <h3 class="font-bold text-lg mb-4 font-premium text-orange-800">Eskalasi ke Pimpinan</h3>
                                    <p class="text-sm text-gray-600 mb-6">Surat telah Anda terima. Naikkan surat ini ke Kepala
                                        Bagian untuk mendapatkan petunjuk/disposisi.</p>
                                    <form action="{{ route('surat.naikkan', $surat) }}" method="POST">
                                        @csrf
                                        <button type="submit"
                                            class="btn-premium w-full justify-center !from-orange-500 !to-red-500 !shadow-orange-200">
                                            Naikkan ke Kabag
                                        </button>
                                    </form>
                                </div>

                            @elseif($userStatus == 'didisposisikan')
                                <div class="glass-card p-8 bg-gradient-to-br from-white to-teal-50/50 border border-teal-100">
                                    <h3 class="font-bold text-lg mb-4 font-premium text-teal-800">Instruksi Pimpinan</h3>
                                    <p class="text-sm text-gray-600 mb-6">Kepala Bagian telah memberikan disposisi. Silakan mulai
                                        kerjakan instruksi berikut.</p>

                                    {{-- Temukan disposisi terbaru untuk surat ini --}}
                                    @php
                                        $latestDisposisi = $surat->disposisis()->latest()->first();
                                    @endphp
                                    @if($latestDisposisi)
                                        <div class="mb-6 p-4 bg-white rounded-lg border border-teal-100 shadow-sm">
                                            <p class="text-xs text-gray-500 font-bold mb-1">Catatan/Instruksi:</p>
                                            <p class="text-sm text-gray-800 italic">"{{ $latestDisposisi->instruksi }}"</p>
                                        </div>
                                    @endif

                                    <form action="{{ route('surat.proses', $surat) }}" method="POST">
                                        @csrf
                                        <button type="submit"
                                            class="btn-premium w-full justify-center !from-teal-500 !to-emerald-600 !shadow-teal-200">
                                            Mulai Proses
                                        </button>
                                    </form>
                                </div>

                            @elseif($userStatus == 'diproses')
                                <div class="glass-card p-8 bg-gradient-to-br from-white to-emerald-50/50 border border-emerald-100">
                                    <h3 class="font-bold text-lg mb-4 font-premium text-emerald-800">Penyelesaian Tugas</h3>
                                    <p class="text-sm text-gray-600 mb-6">Surat sedang Anda proses. Tandai selesai jika seluruh
                                        instruksi sudah rampung.</p>

                                    {{-- Temukan disposisi terbaru untuk surat ini --}}
                                    @php
                                        $latestDisposisi = $surat->disposisis()->latest()->first();
                                    @endphp
                                    @if($latestDisposisi)
                                        <div class="mb-6 p-4 bg-white rounded-lg border border-emerald-100 shadow-sm">
                                            <p class="text-xs text-gray-500 font-bold mb-1">Catatan/Instruksi:</p>
                                            <p class="text-sm text-gray-800 italic">"{{ $latestDisposisi->instruksi }}"</p>
                                        </div>
                                    @endif

                                    <form action="{{ route('surat.selesai', $surat) }}" method="POST">
                                        @csrf
                                        <button type="submit"
                                            class="btn-premium w-full justify-center !from-emerald-500 !to-teal-600 !shadow-emerald-200">
                                            Tandai Selesai Dikerjakan
                                        </button>
                                    </form>
                                </div>


                            @elseif($userStatus == 'menunggu_disposisi')
                                <div class="glass-card p-8 bg-gray-50 border border-gray-200 text-center">
                                    <div class="inline-flex p-3 bg-amber-100 text-amber-600 rounded-full mb-3">
                                        <svg class="w-6 h-6 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                    </div>
                                    <h3 class="font-bold text-md text-gray-700">Menunggu Instruksi Kabag</h3>
                                </div>
                            @elseif($userStatus == 'selesai')
                                <div class="glass-card p-8 bg-emerald-50 border border-emerald-200 text-center">
                                    <div class="inline-flex p-3 bg-emerald-200 text-emerald-700 rounded-full mb-3">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M5 13l4 4L19 7"></path>
                                        </svg>
                                    </div>
                                    <h3 class="font-bold text-md text-emerald-800">Tugas Departemen Selesai</h3>
                                </div>
                            @endif

                        @elseif(Auth::user()->hasRole('Kepala Bagian'))
                            @if($userStatus == 'menunggu_disposisi')
                                <div class="glass-card p-8 border border-indigo-100">
                                    <h3 class="font-bold text-lg mb-6 border-b border-gray-100 pb-3 font-premium">Isi Form Disposisi
                                    </h3>
                                    <form action="{{ route('surat.disposisi', $surat) }}" method="POST">
                                        @csrf
                                        <div class="mb-6">
                                            <x-input-label for="untuk_id" :value="__('Kembalikan Kepada/Tugaskan Ke')"
                                                class="font-semibold" />
                                            <select id="untuk_id" name="untuk_id"
                                                class="block mt-2 w-full border-gray-200 focus:border-indigo-500 focus:ring-indigo-500 rounded-xl shadow-sm bg-gray-50/50">
                                                @foreach($users as $user)
                                                    <option value="{{ $user->id }}">{{ $user->name }} -
                                                        {{ $user->roles->first()?->name ?? 'Staf' }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="mb-6">
                                            <x-input-label for="instruksi" :value="__('Instruksi Tindak Lanjut')"
                                                class="font-semibold" />
                                            <textarea id="instruksi" name="instruksi"
                                                class="block mt-2 w-full border-gray-200 focus:border-indigo-500 focus:ring-indigo-500 rounded-xl shadow-sm bg-gray-50/50"
                                                rows="3" required
                                                placeholder="Tulis instruksi pengerjaan untuk bawahan..."></textarea>
                                        </div>
                                        <button type="submit" class="btn-premium w-full justify-center">
                                            Kirim Disposisi
                                        </button>
                                    </form>
                                </div>
                            @elseif(in_array($userStatus, ['didisposisikan', 'diproses', 'selesai']))
                                <div class="glass-card p-8 border border-gray-200 text-center">
                                    <h3 class="font-bold text-md text-gray-700">Disposisi Telah Dikeluarkan</h3>
                                    <p class="text-sm text-gray-500 mt-2">Status Saat Ini:
                                        {{ ucfirst(str_replace('_', ' ', $userStatus)) }}
                                    </p>
                                </div>
                            @endif
                        @endif
                    @endif

                    <!-- Audit Logs (Moved to side panel) -->
                    <div class="glass-card p-6 mt-8">
                        <h3 class="font-bold text-lg mb-6 border-b border-gray-100 pb-3 font-premium">Riwayat Aktivitas
                        </h3>
                        <div class="flow-root">
                            <ul role="list" class="-mb-8">
                                @foreach($surat->logs()->latest()->get() as $log)
                                    <li>
                                        <div class="relative pb-8">
                                            @if (!$loop->last)
                                                <span class="absolute left-5 top-5 -ml-px h-full w-0.5 bg-indigo-50"
                                                    aria-hidden="true"></span>
                                            @endif
                                            <div class="relative flex space-x-4">
                                                <div>
                                                    <span
                                                        class="h-10 w-10 rounded-full bg-indigo-50 flex items-center justify-center ring-4 ring-white">
                                                        <svg class="h-5 w-5 text-indigo-500" viewBox="0 0 20 20"
                                                            fill="currentColor">
                                                            <path fill-rule="evenodd"
                                                                d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z"
                                                                clip-rule="evenodd" />
                                                        </svg>
                                                    </span>
                                                </div>
                                                <div class="flex min-w-0 flex-1 justify-between space-x-4 pt-1">
                                                    <div>
                                                        <p class="text-sm text-gray-700 font-medium">{{ $log->aktivitas }}
                                                        </p>
                                                        <p class="text-xs text-gray-400 mt-1">oleh <span
                                                                class="font-bold text-indigo-600">{{ $log->user->name }}</span>
                                                        </p>
                                                    </div>
                                                    <div
                                                        class="whitespace-nowrap text-right text-xs text-gray-400 font-semibold">
                                                        {{ $log->created_at->diffForHumans(null, true, true) }}
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>


            </div>
        </div>
    </div>
</x-app-layout>