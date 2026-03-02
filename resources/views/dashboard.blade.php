<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12 animate-fade-up">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <div class="glass-card p-6 stat-card-indigo">
                    <div class="text-sm font-semibold text-gray-400 uppercase tracking-wider">Total Arsip</div>
                    <div class="text-4xl font-bold mt-2 text-indigo-600">{{ $stats['total_surat'] }}</div>
                </div>
                <div class="glass-card p-6 stat-card-green">
                    <div class="text-sm font-semibold text-gray-400 uppercase tracking-wider">Surat Masuk</div>
                    <div class="text-4xl font-bold mt-2 text-emerald-600">{{ $stats['surat_masuk'] }}</div>
                </div>
                <div class="glass-card p-6 stat-card-blue">
                    <div class="text-sm font-semibold text-gray-400 uppercase tracking-wider">Surat Keluar</div>
                    <div class="text-4xl font-bold mt-2 text-blue-600">{{ $stats['surat_keluar'] }}</div>
                </div>
                <div class="glass-card p-6 stat-card-yellow">
                    <div class="text-sm font-semibold text-gray-400 uppercase tracking-wider">Tugas Pending</div>
                    <div class="text-4xl font-bold mt-2 text-amber-500">{{ $stats['surat_baru'] }}</div>
                </div>
            </div>

            <div class="glass-card">
                <div class="p-8 text-gray-700 leading-relaxed">
                    <h3 class="text-2xl font-bold mb-4 font-premium">Selamat Datang, {{ Auth::user()->name }}!</h3>
                    <p class="text-lg opacity-80 italic">"Efisiensi arsip digital untuk produktivitas yang lebih
                        cerdas."</p>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>