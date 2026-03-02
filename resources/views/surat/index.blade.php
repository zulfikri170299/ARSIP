<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Daftar Surat') }}
            </h2>
        </div>
    </x-slot>

    <style>
        main.flex-1 {
            padding-top: 0.5rem !important;
        }
    </style>

    <div class="py-0 animate-fade-up">
        <div class="max-w-[1400px] mx-auto xl:px-4 sm:px-6">
            <div class="glass-card overflow-hidden">
                <div class="p-6 md:p-8">
                    <div class="flex justify-between items-center mb-6">
                        <div>
                            <h3 class="text-2xl font-bold text-gray-800 font-premium">Daftar Arsip Digital</h3>
                            <p class="text-sm text-gray-500 mt-1">Kelola dan lacak seluruh dokumen masuk dan keluar.</p>
                        </div>
                            <div class="flex flex-wrap gap-2">
                                <a href="{{ route('surat.pdf', request()->all()) }}" target="_blank" class="px-3 py-1.5 bg-rose-50 text-rose-600 hover:bg-rose-100 hover:text-rose-700 rounded text-xs font-bold flex items-center gap-1 transition-colors border border-rose-200 shadow-sm">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                    Cetak PDF
                                </a>
                                <a href="{{ route('surat.export', request()->all()) }}" class="px-3 py-1.5 bg-emerald-50 text-emerald-600 hover:bg-emerald-100 hover:text-emerald-700 rounded text-xs font-bold flex items-center gap-1 transition-colors border border-emerald-200 shadow-sm">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                                    Export Excel
                                </a>
                                @can('input surat')
                                    <a href="{{ route('surat.create') }}" class="btn-premium py-1.5 px-3 shadow-sm !text-xs !rounded">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 mr-1" viewBox="0 0 20 20" fill="currentColor">
                                            <path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd" />
                                        </svg>
                                        Tambah Surat
                                    </a>
                                @endcan
                            </div>
                    </div>

                    <!-- Filter & Pencarian -->
                    <form action="{{ route('surat.index') }}" method="GET" class="mb-4 bg-gray-50 p-2.5 rounded-lg border border-gray-200 shadow-sm flex flex-col md:flex-row gap-3 items-end">
                        
                        <!-- Page Size -->
                        <div class="w-full md:w-auto">
                            <label for="per_page" class="block text-[10px] font-bold text-gray-500 uppercase tracking-widest mb-1">Tampilkan</label>
                            <select name="per_page" id="per_page" class="w-full md:w-20 border-gray-300 py-1.5 focus:border-indigo-500 focus:ring-indigo-500 rounded text-[11px]" onchange="this.form.submit()">
                                <option value="10" {{ request('per_page') == 10 ? 'selected' : '' }}>10</option>
                                <option value="25" {{ request('per_page') == 25 ? 'selected' : '' }}>25</option>
                                <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50</option>
                                <option value="100" {{ request('per_page') == 100 ? 'selected' : '' }}>100</option>
                            </select>
                        </div>

                        <!-- Filter Bagian -->
                        <div class="w-full md:w-56">
                            <label for="bagian_id" class="block text-[10px] font-bold text-gray-500 uppercase tracking-widest mb-1">Filter Bagian</label>
                            <select name="bagian_id" id="bagian_id" class="w-full border-gray-300 py-1.5 focus:border-indigo-500 focus:ring-indigo-500 rounded text-[11px]" onchange="this.form.submit()">
                                <option value="">Semua Bagian</option>
                                @foreach($bagians as $b)
                                    <option value="{{ $b->id }}" {{ request('bagian_id') == $b->id ? 'selected' : '' }}>{{ $b->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Filter Tanggal -->
                        <div class="w-full md:w-40">
                            <label for="tanggal" class="block text-[10px] font-bold text-gray-500 uppercase tracking-widest mb-1">Tanggal Kirim</label>
                            <input type="date" name="tanggal" id="tanggal" value="{{ request('tanggal') }}" 
                                class="w-full border-gray-300 py-1.5 focus:border-indigo-500 focus:ring-indigo-500 rounded text-[11px]" onchange="this.form.submit()">
                        </div>

                        <!-- Pencarian -->
                        <div class="w-full md:flex-1">
                            <label for="search" class="block text-[10px] font-bold text-gray-500 uppercase tracking-widest mb-1">Cari Spesifik</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none">
                                    <svg class="h-3.5 w-3.5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                                <input type="text" name="search" id="search" value="{{ request('search') }}" 
                                    class="w-full pl-8 py-1.5 border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded text-[11px] shadow-none" 
                                    placeholder="No. Surat atau Perihal...">
                            </div>
                        </div>

                        <div class="w-full md:w-auto">
                            <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-1.5 px-4 rounded text-[11px] transition-colors shadow-sm">
                                Terapkan
                            </button>
                        </div>
                    </form>

                    <table class="min-w-full bg-white border border-gray-100 rounded-lg overflow-hidden">
                        <thead class="bg-gray-50 border-b border-gray-200">
                            <tr>
                                <th class="text-left font-bold text-[11px] text-gray-500 uppercase tracking-wider py-2 px-3 w-12">NO</th>
                                <th class="text-left font-bold text-[11px] text-gray-500 uppercase tracking-wider py-2 px-3">Bagian</th>
                                <th class="text-left font-bold text-[11px] text-gray-500 uppercase tracking-wider py-2 px-3">Tgl Kirim</th>
                                <th class="text-left font-bold text-[11px] text-gray-500 uppercase tracking-wider py-2 px-3 text-nowrap">No. Surat</th>
                                <th class="text-left font-bold text-[11px] text-gray-500 uppercase tracking-wider py-2 px-3">Perihal</th>
                                <th class="text-left font-bold text-[11px] text-gray-500 uppercase tracking-wider py-2 px-3">Status</th>
                                <th class="text-center font-bold text-[11px] text-gray-500 uppercase tracking-wider py-2 px-3 w-28">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($surats as $surat)
                                <tr class="hover:bg-gray-50/50">
                                    <td class="px-3 py-1.5 text-xs text-gray-500 font-bold border-b border-gray-50">
                                        {{ ($surats->currentPage() - 1) * $surats->perPage() + $loop->iteration }}
                                    </td>
                                    <td class="px-3 py-1.5 border-b border-gray-50">
                                        @if($surat->bagians->count() > 0)
                                            <div class="flex flex-wrap gap-1">
                                                @foreach($surat->bagians as $b)
                                                    <span class="px-1.5 py-0.5 bg-gray-100 border border-gray-200 rounded text-[10px] font-bold text-gray-600 whitespace-nowrap">{{ $b->name }}</span>
                                                @endforeach
                                            </div>
                                        @else
                                            <span class="text-[10px] text-red-500 font-bold bg-red-50 px-1.5 py-0.5 rounded border border-red-100">Belum Distribusi</span>
                                        @endif
                                    </td>
                                    <td class="px-3 py-1.5 text-xs text-gray-600 font-medium whitespace-nowrap border-b border-gray-50 text-center">
                                        @if($surat->bagians->count() > 0)
                                            {{ $surat->created_at->format('d M Y') }}
                                        @else
                                            <span class="text-gray-400">-</span>
                                        @endif
                                    </td>
                                    <td class="px-3 py-1.5 font-bold text-xs text-indigo-700 whitespace-nowrap border-b border-gray-50">{{ $surat->nomor_surat }}</td>
                                    <td class="px-3 py-1.5 text-xs text-gray-700 max-w-xs truncate border-b border-gray-50" title="{{ $surat->perihal }}">{{ $surat->perihal }}</td>
                                    <td class="px-3 py-1.5 border-b border-gray-50">
                                        @if(Auth::user()->hasRole('Super Admin'))
                                            @php
                                                // Simplify status display for Super Admin
                                                $overallStatus = 'Menunggu';
                                                $statusColor = 'bg-amber-100 text-amber-800';
                                                
                                                if ($surat->bagians->count() > 0) {
                                                    $allDone = true;
                                                    $anyProcess = false;
                                                    foreach($surat->bagians as $b) {
                                                        if ($b->pivot->status !== 'selesai') $allDone = false;
                                                        if (in_array($b->pivot->status, ['diterima', 'diproses', 'menunggu_disposisi', 'didisposisikan'])) {
                                                            $anyProcess = true;
                                                        }
                                                    }
                                                    
                                                    if ($allDone) {
                                                        $overallStatus = 'Selesai';
                                                        $statusColor = 'bg-emerald-100 text-emerald-800';
                                                    } elseif ($anyProcess) {
                                                        $overallStatus = 'Diproses'; // Changed from Diproses Dept
                                                        $statusColor = 'bg-indigo-100 text-indigo-800';
                                                    } else {
                                                        $overallStatus = 'Terdistribusi';
                                                        $statusColor = 'bg-blue-100 text-blue-800';
                                                    }
                                                }
                                            @endphp
                                            <span class="px-2 py-0.5 inline-flex text-[10px] leading-4 font-bold rounded {{ $statusColor }}">
                                                {{ $overallStatus }}
                                            </span>
                                        @else
                                            @php
                                                $myBagian = $surat->bagians->where('id', Auth::user()->bagian_id)->first();
                                                $pivotStatus = $myBagian ? $myBagian->pivot->status : 'menunggu';
                                                
                                                $statusColor = match($pivotStatus) {
                                                    'selesai' => 'bg-emerald-100 text-emerald-800',
                                                    'diproses' => 'bg-blue-100 text-blue-800',
                                                    'dikirim' => 'bg-amber-100 text-amber-800',
                                                    default => 'bg-indigo-100 text-indigo-800',
                                                };
                                            @endphp
                                            <span class="px-2 py-0.5 inline-flex text-[10px] leading-4 font-bold rounded {{ $statusColor }}">
                                                {{ ucfirst(str_replace('_', ' ', $pivotStatus)) }}
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-3 py-1.5 border-b border-gray-50 text-center text-xs">
                                        <div class="flex items-center justify-center gap-1.5 flex-wrap w-full">
                                            <!-- Detail Button (Eye Icon) -->
                                            <a href="{{ route('surat.show', $surat) }}"
                                                title="Lihat Detail"
                                                class="text-indigo-600 hover:text-indigo-900 transition-colors bg-indigo-50 p-1.5 rounded hover:bg-indigo-100">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                            </a>
                                            <!-- Edit Button (Pencil Icon) -->
                                            @can('input surat')
                                            <a href="{{ route('surat.edit', $surat) }}"
                                                title="Edit"
                                                class="text-amber-600 hover:text-amber-900 transition-colors bg-amber-50 p-1.5 rounded hover:bg-amber-100">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                                            </a>
                                            @endcan

                                            @if($surat->is_delete_requested)
                                                @if(Auth::user()->hasRole('Super Admin'))
                                                    <span class="text-[10px] font-bold text-amber-600 bg-amber-50 px-2 py-1 rounded border border-amber-200" title="Menunggu Persetujuan Penerima">Menunggu Hapus</span>
                                                @else
                                                    @if($surat->bagians->contains(Auth::user()->bagian_id))
                                                        <!-- Approve Delete -->
                                                        <form action="{{ route('surat.approve_delete', $surat->id) }}" method="POST" class="inline" onsubmit="return confirm('Bagian Anda akan menyetujui penghapusan surat ini secara permanen?')">
                                                            @csrf
                                                            <button type="submit" title="Setujui Hapus" class="text-emerald-600 hover:text-emerald-900 bg-emerald-50 p-1.5 rounded hover:bg-emerald-100 flex items-center justify-center">
                                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                                            </button>
                                                        </form>
                                                        <!-- Reject Delete -->
                                                        <form action="{{ route('surat.reject_delete', $surat->id) }}" method="POST" class="inline" onsubmit="return confirm('Tolak permintaan hapus surat?')">
                                                            @csrf
                                                            <button type="submit" title="Tolak Hapus" class="text-red-500 hover:text-red-800 bg-red-100 p-1.5 rounded hover:bg-red-200 flex items-center justify-center">
                                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                                            </button>
                                                        </form>
                                                    @endif
                                                @endif
                                            @else
                                                @can('input surat')
                                                <!-- Delete Button (Trash Icon) -->
                                                <form action="{{ route('surat.destroy', $surat->id) }}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus surat ini? Jika surat sudah didistribusikan, ini akan meminta persetujuan penerima.')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" title="Hapus" class="text-red-600 hover:text-red-900 transition-colors bg-red-50 p-1.5 rounded hover:bg-red-100">
                                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                                    </button>
                                                </form>
                                                @endcan
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-6 py-10 text-center text-gray-500">
                                        <div class="flex flex-col items-center justify-center">
                                            <svg class="w-12 h-12 text-gray-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 13h6m-3-3v6m5 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                            <p class="text-lg font-medium text-gray-600">Tidak ada surat ditemukan</p>
                                            <p class="text-sm text-gray-400">Sesuaikan filter atau kata kunci pencarian Anda.</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                    <!-- Pagination -->
                    @if($surats->hasPages())
                        <div class="mt-6 border-t border-gray-100 pt-6">
                            {{ $surats->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>