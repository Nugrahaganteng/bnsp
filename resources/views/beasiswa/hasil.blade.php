@extends('layouts.app')

@section('title', 'Hasil Pendaftaran')

@section('content')
<div class="max-w-7xl mx-auto">
    <h2 class="text-3xl font-bold text-center mb-8 text-primary">Hasil Pendaftaran Beasiswa</h2>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-6 shadow-md" role="alert">
            {{ session('success') }}
        </div>
    @endif

    @if(isset($beasiswas) && $beasiswas->count() > 0)
        <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="gradient-primary text-white">
                        <tr>
                            <th class="px-6 py-4 text-left font-semibold">No</th>
                            <th class="px-6 py-4 text-left font-semibold">Nama</th>
                            <th class="px-6 py-4 text-left font-semibold">Email</th>
                            <th class="px-6 py-4 text-left font-semibold">Nomor HP</th>
                            <th class="px-6 py-4 text-left font-semibold">Semester</th>
                            <th class="px-6 py-4 text-left font-semibold">IPK</th>
                            <th class="px-6 py-4 text-left font-semibold">Pilihan Beasiswa</th>
                            <th class="px-6 py-4 text-left font-semibold">Berkas</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach($beasiswas as $index => $beasiswa)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4">{{ $index + 1 }}</td>
                            <td class="px-6 py-4 font-medium">{{ $beasiswa->nama }}</td>
                            <td class="px-6 py-4 text-gray-600">{{ $beasiswa->email }}</td>
                            <td class="px-6 py-4 text-gray-600">{{ $beasiswa->nomor_hp }}</td>
                            <td class="px-6 py-4 text-center">{{ $beasiswa->semester }}</td>
                            <td class="px-6 py-4 text-center">
                                <span class="px-3 py-1 rounded-full text-sm font-semibold
                                    {{ $beasiswa->ipk >= 3.00 ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                        {{ number_format($beasiswa->ipk, 2) }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                @if($beasiswa->pilihan_beasiswa)
                                <span class="px-3 py-1 rounded-full text-xs font-semibold
                                    {{ $beasiswa->pilihan_beasiswa == 'Beasiswa Akademik' ? 'bg-blue-100 text-blue-800' : 'bg-yellow-100 text-yellow-800' }}">
                                        {{ $beasiswa->pilihan_beasiswa }}
                                </span>
                                @else
                                <span class="text-gray-500 italic">Tidak Eligible</span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <a href="{{ route('beasiswa.download', ['filename' => $beasiswa->berkas_syarat]) }}" 
                                    class="text-blue-600 hover:text-blue-800 hover:underline flex items-center transition">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                    </svg>
                                    Unduh
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-6 text-center">
            <p class="text-gray-600">Total Pendaftar: <span class="font-bold text-primary">{{ $beasiswas->count() }}</span></p>
        </div>
    @else
        <div class="bg-white rounded-2xl shadow-xl p-12 text-center">
            <svg class="w-24 h-24 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
            </svg>
            <h3 class="text-2xl font-bold text-gray-700 mb-2">Belum ada data pendaftaran</h3>
            <p class="text-gray-500 mb-6">Silakan isi form di menu 'Daftar'</p>
            <a href="{{ route('beasiswa.daftar') }}" class="inline-block btn-primary-gradient px-8 py-3 text-white font-bold rounded-lg transition duration-300">
                Daftar Sekarang
            </a>
        </div>
    @endif
</div>
@endsection