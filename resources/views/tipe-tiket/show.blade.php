@extends('layouts.admin_layouts')

@section('content')
<div class="px-6 py-8 max-w-2xl">
    <div class="mb-6">
        <a href="{{ route('admin.tipe-tiket.index') }}" class="text-blue-600 hover:text-blue-700 font-semibold mb-4 inline-block">
            ← Kembali ke Daftar Tipe Tiket
        </a>
        <h1 class="text-3xl font-bold text-gray-900">{{ $tipeTicket->nama }}</h1>
    </div>

    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <div>
                <h2 class="text-gray-700 font-semibold text-sm uppercase tracking-wide mb-2">Nama Tipe Tiket</h2>
                <p class="text-gray-900 text-lg">{{ $tipeTicket->nama }}</p>
            </div>

            <div>
                <h2 class="text-gray-700 font-semibold text-sm uppercase tracking-wide mb-2">Status</h2>
                <p class="text-green-600 font-semibold">Aktif</p>
            </div>
        </div>

        <div class="mb-6">
            <h2 class="text-gray-700 font-semibold text-sm uppercase tracking-wide mb-2">Deskripsi</h2>
            <p class="text-gray-900">
                @if($tipeTicket->deskripsi)
                    {{ $tipeTicket->deskripsi }}
                @else
                    <span class="text-gray-500 italic">Tidak ada deskripsi</span>
                @endif
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <div>
                <h2 class="text-gray-700 font-semibold text-sm uppercase tracking-wide mb-2">Dibuat Pada</h2>
                <p class="text-gray-900">{{ $tipeTicket->created_at->format('d M Y H:i') }}</p>
            </div>

            <div>
                <h2 class="text-gray-700 font-semibold text-sm uppercase tracking-wide mb-2">Diperbarui Pada</h2>
                <p class="text-gray-900">{{ $tipeTicket->updated_at->format('d M Y H:i') }}</p>
            </div>
        </div>

        <div class="mb-6 p-4 bg-blue-50 border border-blue-200 rounded">
            <h3 class="font-semibold text-blue-900 mb-2">Informasi Tambahan</h3>
            <p class="text-blue-800 text-sm">
                Tipe tiket ini digunakan untuk mengelola variasi tiket yang tersedia dalam sistem. 
                Admin dapat mengedit atau menghapus tipe tiket ini sesuai kebutuhan.
            </p>
        </div>

        <div class="flex gap-4">
            <a 
                href="{{ route('admin.tipe-tiket.edit', $tipeTicket->id) }}" 
                class="bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-2 px-6 rounded transition"
            >
                Edit
            </a>
            <form action="{{ route('admin.tipe-tiket.destroy', $tipeTicket->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Yakin ingin menghapus tipe tiket ini?');">
                @csrf
                @method('DELETE')
                <button 
                    type="submit" 
                    class="bg-red-500 hover:bg-red-600 text-white font-bold py-2 px-6 rounded transition"
                >
                    Hapus
                </button>
            </form>
            <a 
                href="{{ route('admin.tipe-tiket.index') }}" 
                class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-6 rounded transition"
            >
                Kembali
            </a>
        </div>
    </div>
</div>
@endsection
