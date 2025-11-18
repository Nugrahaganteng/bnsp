@extends('layouts.app')

@section('title', 'Formulir Pendaftaran')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-2xl shadow-xl p-8">
        <h2 class="text-3xl font-bold text-center mb-8 text-primary">Formulir Pendaftaran Beasiswa</h2>

        @if ($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-6">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('beasiswa.store') }}" method="POST" enctype="multipart/form-data" id="formBeasiswa">
            @csrf

            {{-- Bagian Kiri-Kanan (Grid 2 Kolom) --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                
                <div class="mb-2">
                    <label class="block text-gray-700 font-semibold mb-2">Masukkan Nama</label>
                    <input type="text" name="nama" id="nama" value="{{ old('nama') }}"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                        placeholder="Nama lengkap Anda" required>
                </div>

                <div class="mb-2">
                    <label class="block text-gray-700 font-semibold mb-2">Masukkan Email</label>
                    <input type="email" name="email" id="email" value="{{ old('email') }}"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                        placeholder="contoh@email.com" required>
                </div>

                <div class="mb-2">
                    <label class="block text-gray-700 font-semibold mb-2">Nomor HP</label>
                    <input type="number" name="nomor_hp" id="nomor_hp" value="{{ old('nomor_hp') }}"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                        placeholder="08123456789" required>
                </div>

                <div class="mb-2">
                    <label class="block text-gray-700 font-semibold mb-2">Semester Saat Ini</label>
                    <select name="semester" id="semester"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                            required>
                        <option value="">Pilih Semester</option>
                        @for ($i = 1; $i <= 8; $i++)
                            <option value="{{ $i }}" {{ old('semester') == $i ? 'selected' : '' }}>Semester {{ $i }}</option>
                        @endfor
                    </select>
                </div>

                <div class="mb-2">
                    <label class="block text-gray-700 font-semibold mb-2">IPK Terakhir (Otomatis)</label>
                    <div class="w-full px-4 py-3 bg-gray-100 border border-gray-300 rounded-lg font-bold text-lg text-primary">
                        {{ number_format($ipk, 2) }}
                    </div>
                    <input type="hidden" name="ipk" id="ipk" value="{{ $ipk }}">
                    <p class="text-sm text-gray-500 mt-2">* IPK ini di-generate secara acak.</p>
                </div>

                <div class="mb-2">
                    <label class="block text-gray-700 font-semibold mb-2">Pilihan Beasiswa</label>
                    
                    @if ($isEligible)
                        <select name="pilihan_beasiswa" id="pilihan_beasiswa"
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                                required>
                            <option value="">-- Pilih Beasiswa --</option>
                            <option value="Beasiswa Akademik" {{ old('pilihan_beasiswa') == 'Beasiswa Akademik' ? 'selected' : '' }}>
                                Beasiswa Akademik
                            </option>
                            <option value="Beasiswa Non-Akademik" {{ old('pilihan_beasiswa') == 'Beasiswa Non-Akademik' ? 'selected' : '' }}>
                                Beasiswa Non-Akademik
                            </option>
                        </select>
                        <p class="text-sm text-green-600 mt-2"> Anda memenuhi syarat untuk memilih beasiswa</p>
                    @else
                        <div class="w-full px-4 py-3 bg-red-100 border border-red-300 rounded-lg font-bold text-lg text-red-700">
                            Tidak Tersedia (IPK di bawah 3.00)
                        </div>
                        <p class="text-sm text-red-600 mt-2"> IPK minimal 3.00 untuk memilih beasiswa</p>
                    @endif
                </div>

            </div>
            
            {{-- Bagian Satu Kolom (Upload Berkas) --}}
            <div class="mt-6">
                <label class="block text-gray-700 font-semibold mb-2">Upload Berkas Syarat</label>
                <input type="file" name="berkas_syarat" id="berkas_syarat"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                    accept=".pdf,.jpg,.jpeg,.png,.zip" required>
                <p class="text-sm text-gray-500 mt-2">Format: PDF, JPG, PNG, ZIP (Max: 2MB)</p>
            </div>

            {{-- Buttons --}}
            <div class="flex gap-4 mt-8">
                <button type="submit" id="btnDaftar"
                        class="btn-primary-gradient flex-1 px-6 py-3 text-white font-bold rounded-lg shadow-lg disabled:opacity-50 disabled:cursor-not-allowed transition"
                        {{ !$isEligible ? 'disabled' : '' }}>
                    Daftar
                </button>
                <a href="{{ route('beasiswa.pilihan') }}"
                    class="bg-gray-300 hover:bg-gray-400 px-6 py-3 text-gray-700 font-bold rounded-lg transition inline-flex items-center justify-center">
                    Batal
                </a>
            </div>

            {{-- Peringatan IPK --}}
            @if (!$isEligible)
                <div id="warningIPK" class="mt-6 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg">
                    <p class="font-semibold"> IPK Anda tidak memenuhi syarat!</p>
                    <p class="text-sm mt-1">Maaf, IPK minimal untuk mendaftar beasiswa adalah 3.00. Anda tidak dapat melanjutkan pendaftaran.</p>
                </div>
            @endif

        </form>
    </div>
</div>
@endsection