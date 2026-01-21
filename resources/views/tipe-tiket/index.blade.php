@extends('layouts.admin_layouts')

@section('content')
<div class="px-6 py-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-900">Manajemen Tipe Tiket</h1>
        <a href="{{ route('admin.tipe-tiket.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
            + Tambah Tipe Tiket
        </a>
    </div>

    @if ($message = Session::get('success'))
        <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded">
            {{ $message }}
        </div>
    @endif

    @if ($message = Session::get('error'))
        <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded">
            {{ $message }}
        </div>
    @endif

    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        @if($tipeTickets->count() > 0)
            <table class="w-full border-collapse">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="border px-6 py-3 text-left text-gray-700 font-semibold">No</th>
                        <th class="border px-6 py-3 text-left text-gray-700 font-semibold">Nama Tipe Tiket</th>
                        <th class="border px-6 py-3 text-left text-gray-700 font-semibold">Deskripsi</th>
                        <th class="border px-6 py-3 text-center text-gray-700 font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($tipeTickets as $index => $tipeTicket)
                        <tr class="border-b hover:bg-gray-50 transition">
                            <td class="border px-6 py-4">{{ $loop->iteration }}</td>
                            <td class="border px-6 py-4 font-medium text-gray-900">{{ $tipeTicket->nama }}</td>
                            <td class="border px-6 py-4 text-gray-600">
                                {{ $tipeTicket->deskripsi ? Str::limit($tipeTicket->deskripsi, 50) : '-' }}
                            </td>
                            <td class="border px-6 py-4 text-center">
                                <a href="{{ route('admin.tipe-tiket.show', $tipeTicket->id) }}" class="bg-blue-500 hover:bg-blue-600 text-white py-1 px-3 rounded text-sm inline-block mr-2">
                                    Lihat
                                </a>
                                <a href="{{ route('admin.tipe-tiket.edit', $tipeTicket->id) }}" class="bg-yellow-500 hover:bg-yellow-600 text-white py-1 px-3 rounded text-sm inline-block mr-2">
                                    Edit
                                </a>
                                <form action="{{ route('admin.tipe-tiket.destroy', $tipeTicket->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Yakin ingin menghapus?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="bg-red-500 hover:bg-red-600 text-white py-1 px-3 rounded text-sm">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="p-4">
                {{ $tipeTickets->links() }}
            </div>
        @else
            <div class="p-6 text-center text-gray-500">
                <p class="text-lg">Belum ada tipe tiket. <a href="{{ route('admin.tipe-tiket.create') }}" class="text-blue-600 hover:text-blue-700 font-semibold">Tambah sekarang</a></p>
            </div>
        @endif
    </div>
</div>
@endsection
