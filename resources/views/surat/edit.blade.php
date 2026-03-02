<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Surat') }}
        </h2>
    </x-slot>

    <div class="py-12 animate-fade-up">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="glass-card shadow-lg p-8">
                <div class="mb-8">
                    <h3 class="text-2xl font-bold text-gray-800 font-premium">Edit Arsip: {{ $surat->nomor_surat }}</h3>
                    <p class="text-sm text-gray-500 mt-1">Perbarui informasi surat atau ganti dokumen PDF jika
                        dibutuhkan.</p>
                </div>

                <form action="{{ route('surat.update', $surat->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div>
                            <x-input-label for="nomor_surat" :value="__('Nomor Surat')"
                                class="font-semibold text-gray-700" />
                            <x-text-input id="nomor_surat" class="block mt-2 w-full glass-input" type="text"
                                name="nomor_surat" required autofocus
                                value="{{ old('nomor_surat', $surat->nomor_surat) }}" />
                            <x-input-error :messages="$errors->get('nomor_surat')" class="mt-2" />
                        </div>

                        <div class="md:col-span-2">
                            <x-input-label for="perihal" :value="__('Perihal')" class="font-semibold text-gray-700" />
                            <x-text-input id="perihal" class="block mt-2 w-full glass-input" type="text" name="perihal"
                                required value="{{ old('perihal', $surat->perihal) }}" />
                            <x-input-error :messages="$errors->get('perihal')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="jenis" :value="__('Klasifikasi Surat')"
                                class="font-semibold text-gray-700" />
                            <select id="jenis" name="jenis"
                                class="block mt-2 w-full border-gray-200 focus:border-indigo-500 focus:ring-indigo-500 rounded-xl shadow-sm bg-white/50">
                                <option value="masuk" {{ $surat->jenis == 'masuk' ? 'selected' : '' }}>Surat Masuk
                                </option>
                                <option value="keluar" {{ $surat->jenis == 'keluar' ? 'selected' : '' }}>Surat Keluar
                                </option>
                            </select>
                            <x-input-error :messages="$errors->get('jenis')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="file_surat" :value="__('Dokumen PDF Baru (Opsional, Max 20MB)')"
                                class="font-semibold text-gray-700" />
                            <p class="text-xs text-gray-500 mt-1 mb-2">Abaikan jika tidak ingin mengganti dokumen
                                sebelumnya.</p>
                            <input id="file_surat"
                                class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100"
                                type="file" name="file_surat" accept="application/pdf" />
                            <x-input-error :messages="$errors->get('file_surat')" class="mt-2" />
                        </div>
                    </div>

                    <div class="flex items-center justify-end mt-10 gap-4">
                        <a href="{{ route('surat.index') }}"
                            class="text-gray-500 hover:text-gray-700 font-medium">Batal</a>
                        <button type="submit" class="btn-premium px-10">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>