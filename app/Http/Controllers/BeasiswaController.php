<?php

namespace App\Http\Controllers;

use App\Models\Beasiswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Response;

class BeasiswaController extends Controller
{
    // ini buat nampilin halaman pilihan beasiswa
    // jd user bisa liat2 dulu mau milih beasiswa sesuka hati dia 
    public function pilihan()
    {
        return view('beasiswa.pilihan');
    }

    // ini yg buat halaman form pendaftaran
    // di sini generate random IPK buat simulasi aja
    public function daftar()
    {
        // bikin IPK random 2.00 - 4.00
        // pake rand(200,400) trs dibagi 100 biar dapet desimal
        $randomIpk = round(rand(200, 400) / 100, 2);

        // cek eligible apa engga, syaratnya IPK min 3.00
        // kalo dibawah 3 gabisa milih beasiswa, disabled form nya
        $isEligible = $randomIpk >= 3.00;

        return view('beasiswa.daftar', [
            'ipk' => $randomIpk,
            'isEligible' => $isEligible
        ]);
    }

    // proses submit form pendaftaran beasiswa
    // di sini validasi + upload file + simpen ke database
    public function store(Request $request)
    {
        // validasi input form, standar sih
        $rules = [
            'nama' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:beasiswas,email', // email harus unik biar ga double daftar
            'nomor_hp' => 'required|numeric|digits_between:10,15',
            'semester' => 'required|integer|min:1|max:8',
            'ipk' => 'required|numeric|min:2.00|max:4.00',
            'berkas_syarat' => 'required|file|mimes:pdf,jpg,jpeg,png,zip|max:2048' // max 2MB
        ];

        // kalo IPK nya 3 keatas wajib milih jenis beasiswa
        // kalo dibawah 3 ga perlu validasi ini soalnya form nya disabled
        if ($request->ipk >= 3.00) {
            $rules['pilihan_beasiswa'] = 'required|in:Beasiswa Akademik,Beasiswa Non-Akademik';
        }

        $request->validate($rules);

        // upload file berkas ke storage
        // pake hashName biar nama file random, lebih aman
        $berkas = $request->file('berkas_syarat');
        $berkasName = $berkas->hashName(); 
        $berkas->storeAs('public/berkas', $berkasName);

        // simpen semua data ke tabel beasiswas
        Beasiswa::create([
            'nama' => $request->nama,
            'email' => $request->email,
            'nomor_hp' => $request->nomor_hp,
            'semester' => $request->semester,
            'ipk' => $request->ipk,
            'pilihan_beasiswa' => ($request->ipk < 3.00) ? null : $request->pilihan_beasiswa, // kalo IPK <3 diisi null
            'berkas_syarat' => $berkasName,
            'status_ajuan' => 'belum di verifikasi' // status default pas baru daftar
        ]);

        // redirect ke halaman hasil dengan pesan sukses
        return redirect()->route('beasiswa.hasil')->with('success', 'Pendaftaran beasiswa berhasil! Silakan cek hasil pengajuan Anda.');
    }

    // nampilin semua data pendaftar beasiswa
    // urutannya dari yang paling baru daftar
    public function hasil()
    {
        $beasiswas = Beasiswa::orderBy('created_at', 'desc')->get();
        return view('beasiswa.hasil', compact('beasiswas'));
    }

    // fungsi buat download berkas yang udah diupload pendaftar
    // jadi admin atau siapapun bisa download file nya
    public function downloadBerkas($filename)
    {
        $path = 'public/berkas/' . $filename;

        // cek dulu file nya ada apa engga
        if (!Storage::exists($path)) {
            abort(404, 'Berkas tidak ditemukan.');
        }

        // cari data beasiswa berdasarkan nama file
        // buat bikin nama download yang lebih informatif
        $beasiswa = Beasiswa::where('berkas_syarat', $filename)->first();
        $originalName = 'Berkas-Beasiswa-' . ($beasiswa->nama ?? 'Pendaftar-Anonim') . '-' . time() . '.' . pathinfo($filename, PATHINFO_EXTENSION);

        // trigger download file
        return Storage::download($path, $originalName);
    }
}