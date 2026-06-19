@extends('layouts.app') {{-- Pastikan layout ini tidak memaksa sidebar admin muncul --}}

@section('content')
<style>
    body {
        font-family: 'Nunito', sans-serif;
        background: linear-gradient(135deg, #fce4ec 0%, #e0f2fe 100%);
        background-attachment: fixed;
        min-height: 100vh;
    }
    .glass-card {
        background: rgba(255, 255, 255, 0.85);
        backdrop-filter: blur(12px);
        border: 1px solid rgba(255, 255, 255, 0.4);
        box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.07);
    }
    .title-font { font-family: 'Fredoka One', cursive; }
</style>

<div class="p-4 md:p-8">
    <div class="max-w-3xl mx-auto">
        {{-- Header --}}
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-800 title-font tracking-wide">Detail Masyarakat</h1>
            <p class="text-gray-500 italic mt-1 text-sm">Informasi lengkap data penduduk</p>
        </div>

        <div class="glass-card rounded-3xl p-8">
            @if(isset($balita))
                <div class="space-y-6">
                    {{-- Avatar & Nama Utama --}}
                    <div class="flex items-center gap-6 pb-6 border-b border-gray-100">
                        <div class="w-20 h-20 rounded-3xl bg-pink-100 flex items-center justify-center text-pink-600 text-3xl font-black shadow-sm">
                            {{ strtoupper(substr($balita->nama, 0, 1)) }}
                        </div>
                        <div>
                            <h2 class="text-2xl font-bold text-gray-800">{{ $balita->nama }}</h2>
                            <span class="px-4 py-1 bg-pink-100 text-pink-700 rounded-xl text-xs font-black uppercase">
                                {{ $balita->kategori ?? 'Masyarakat' }}
                            </span>
                        </div>
                    </div>

                    {{-- Tabel Informasi --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="text-xs font-bold text-gray-400 uppercase tracking-widest">NIK</label>
                            <p class="text-gray-700 font-semibold">{{ $balita->nik ?? '-' }}</p>
                        </div>
                        <div>
                            <label class="text-xs font-bold text-gray-400 uppercase tracking-widest">No. Telepon</label>
                            <p class="text-gray-700 font-semibold">{{ $balita->no_telp ?? '-' }}</p>
                        </div>
                        <div>
                            <label class="text-xs font-bold text-gray-400 uppercase tracking-widest">Tanggal Lahir</label>
                            <p class="text-gray-700 font-semibold">
                                {{ $balita->tgl_lahir ? \Carbon\Carbon::parse($balita->tgl_lahir)->format('d F Y') : '-' }}
                            </p>
                        </div>
                        <div>
                            <label class="text-xs font-bold text-gray-400 uppercase tracking-widest">Umur</label>
                            <p class="text-gray-700 font-semibold">
                                {{ $balita->tgl_lahir ? \Carbon\Carbon::parse($balita->tgl_lahir)->age : '-' }} Tahun
                            </p>
                        </div>
                    </div>
                </div>
            @else
                <div class="text-center py-10">
                    <p class="text-gray-400 italic">Data tidak ditemukan.</p>
                </div>
            @endif
            
            {{-- Tombol Kembali yang Diperbaiki --}}
            <div class="mt-10 pt-6 border-t border-gray-100">
                <a href="{{ route('masyarakat.index') }}" 
                   class="inline-block bg-gray-800 hover:bg-gray-900 text-white font-bold py-3 px-8 rounded-2xl transition shadow-lg text-center w-full md:w-auto">
                     Kembali ke Daftar
                </a>
            </div>
        </div>
    </div>
</div>
@endsection