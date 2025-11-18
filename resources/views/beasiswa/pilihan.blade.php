@extends('layouts.app')

@section('title', 'Pilihan Beasiswa Unggulan')

@section('content')
<div class="max-w-7xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
    <h2 class="text-4xl font-extrabold text-center mb-4 text-gray-900">
        Jelajahi Peluang Beasiswa Anda
    </h2>
    <p class="text-xl text-center text-gray-600 mb-12">
        Pilih jalur yang paling sesuai dengan prestasi dan potensi diri Anda.
    </p>
    
    <div class="grid md:grid-cols-2 gap-10">
        
        <div class="bg-white rounded-3xl shadow-2xl overflow-hidden transition duration-500 hover:shadow-primary/50 hover:scale-[1.01] border border-gray-100">
            <!-- Gambar Akademik -->
            <div class="h-65 overflow-hidden">
                <img src="{{ asset('image/potopesat1.png') }}" alt="Beasiswa Akademik" class="w-full h-full object-cover">
            </div>
            
            <div class="p-10">
                <div class="flex items-center mb-6">
                    <div class="w-16 h-16 bg-blue-500 rounded-full flex items-center justify-center mr-4">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                        </svg>
                    </div>
                    <h3 class="text-3xl font-extrabold text-blue-700">Akademik</h3>
                </div>
                
                <p class="text-gray-700 mb-8 leading-relaxed">
                    Didedikasikan bagi mahasiswa yang menunjukkan keunggulan dan konsistensi dalam pencapaian Indeks Prestasi Kumulatif (IPK) tertinggi.
                </p>
                
                <h4 class="font-bold text-lg text-blue-700 mb-3 border-b pb-2 border-blue-100">Persyaratan Utama:</h4>
                
                <div class="space-y-4">
                    <div class="flex items-start">
                        <svg class="w-6 h-6 text-blue-500 mr-3 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                        </svg>
                        <span class="text-gray-700 font-semibold">IPK minimal <span class="text-blue-600">3.00</span></span>
                    </div>
                    <div class="flex items-start">
                        <svg class="w-6 h-6 text-blue-500 mr-3 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                        </svg>
                        <span class="text-gray-700">Aktif berpartisipasi dalam <span class="font-medium">kegiatan perkuliahan</span></span>
                    </div>
                    <div class="flex items-start">
                        <svg class="w-6 h-6 text-blue-500 mr-3 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                        </svg>
                        <span class="text-gray-700">Dokumen <span class="font-medium">rekomendasi Dosen Wali</span></span>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-3xl shadow-2xl overflow-hidden transition duration-500 hover:shadow-yellow-500/50 hover:scale-[1.01] border border-gray-100">
            <!-- Gambar Non-Akademik -->
            <div class="h-65 overflow-hidden">
                <img src="{{ asset('image/pesatt.png') }}" alt="Beasiswa Non-Akademik" class="w-full h-full object-cover">
            </div>
            
            <div class="p-10">
                <div class="flex items-center mb-6">
                    <div class="w-16 h-16 bg-yellow-500 rounded-full flex items-center justify-center mr-4">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path>
                        </svg>
                    </div>
                    <h3 class="text-3xl font-extrabold text-yellow-700">Non-Akademik</h3>
                </div>
                
                <p class="text-gray-700 mb-8 leading-relaxed">
                    Dirancang untuk mengapresiasi mahasiswa yang berprestasi di luar kelas, mencakup bidang olahraga, seni, atau kepemimpinan organisasi.
                </p>

                <h4 class="font-bold text-lg text-yellow-700 mb-3 border-b pb-2 border-yellow-100">Persyaratan Utama:</h4>

                <div class="space-y-4">
                    <div class="flex items-start">
                        <svg class="w-6 h-6 text-yellow-500 mr-3 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                        </svg>
                        <span class="text-gray-700">Sertifikat kejuaraan <span class="font-medium">minimal tingkat provinsi</span></span>
                    </div>
                    <div class="flex items-start">
                        <svg class="w-6 h-6 text-yellow-500 mr-3 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                        </svg>
                        <span class="text-gray-700">Keterlibatan aktif dalam <span class="font-medium">Unit Kegiatan Mahasiswa (UKM)</span></span>
                    </div>
                    <div class="flex items-start">
                        <svg class="w-6 h-6 text-yellow-500 mr-3 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                        </svg>
                        <span class="text-gray-700">IPK minimal <span class="text-yellow-600">2.75</span></span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="text-center mt-16">
        <a href="{{ route('beasiswa.daftar') }}" 
           class="inline-block btn-primary-gradient px-10 py-4 text-white text-xl font-bold rounded-xl shadow-xl transition duration-300 transform tracking-wider">
            Mulai Pendaftaran Beasiswa →
        </a>
    </div>
</div>
@endsection