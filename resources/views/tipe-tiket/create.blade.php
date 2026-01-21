@extends('layouts.admin_layouts')

@section('content')
<div class="px-6 py-8 max-w-2xl">
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-900">Tambah Tipe Tiket Baru</h1>
    </div>

    @if ($errors->any())
        <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded">
            <h2 class="font-semibold mb-2">Ada kesalahan:</h2>
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white rounded-lg shadow-md p-6">
        <form action="{{ route('admin.tipe-tiket.store') }}" method="POST">
            @csrf

            <div class="mb-6">
                <label for="nama" class="block text-gray-700 font-semibold mb-2">
                    Nama Tipe Tiket <span class="text-red-500">*</span>
                </label>
                <input 
                    type="text" 
                    id="nama" 
                    name="nama" 
                    value="{{ old('nama') }}"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('nama') border-red-500 @enderror"
                    placeholder="Contoh: Tiket Reguler, VIP, Early Bird"
                    required
                >
                @error('nama')
                    <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label for="deskripsi" class="block text-gray-700 font-semibold mb-2">
                    Deskripsi (Opsional)
                </label>
                <textarea 
                    id="deskripsi" 
                    name="deskripsi" 
                    rows="4"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('deskripsi') border-red-500 @enderror"
                    placeholder="Masukkan deskripsi tipe tiket..."
                >{{ old('deskripsi') }}</textarea>
                @error('deskripsi')
                    <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex gap-4">
                <button 
                    type="submit" 
                    class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded transition"
                >
                    Simpan Tipe Tiket
                </button>
                <a 
                    href="{{ route('admin.tipe-tiket.index') }}" 
                    class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-6 rounded transition"
                >
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
