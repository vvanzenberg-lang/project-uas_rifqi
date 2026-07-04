{{-- resources/views/product/index.blade.php --}}
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Data Product</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-lg rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">

                    <h3 class="text-xl font-bold mb-4">Data Product</h3>

                    {{-- Tombol Tambah & Cetak PDF --}}
                    <div class="flex justify-end mb-4 gap-3 mr-6">
                        <a href="{{ route('product.create') }}"
                           class="inline-flex items-center bg-green-600 hover:bg-green-700 text-white text-base font-medium px-5 py-2 rounded-md shadow">
                            <span class="text-white font-bold text-xl mr-2">+</span>
                            Tambah Product
                        </a>

                        <a href="{{ route('product.cetakPdf') }}"
                           class="inline-flex items-center bg-blue-600 hover:bg-blue-700 text-white text-base font-medium px-4 py-2 rounded-md shadow">
                            <i class="bi bi-printer-fill mr-2"></i>
                            Cetak PDF
                        </a>
                    </div>

                    {{-- Notifikasi Sukses --}}
                    @if(session('success'))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                            {{ session('success') }}
                        </div>
                    @endif

                    {{-- Tabel --}}
                    <table class="w-full border border-gray-200 text-sm text-left">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="p-2 border text-center">No</th>
                                <th class="p-2 border">Nama</th>
                                <th class="p-2 border text-center">Gambar</th>
                                <th class="p-2 border">Deskripsi</th>
                                <th class="p-2 border">Harga</th>
                                <th class="p-2 border text-center">Stock</th>
                                <th class="p-2 border text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($product as $row)
                            <tr class="hover:bg-gray-50">
                                <td class="p-2 border text-center">{{ $loop->iteration }}</td>
                                <td class="p-2 border">{{ $row->name }}</td>
                                <td class="p-2 border text-center">
                                    @if($row->image)
                                        <img src="{{ asset('storage/' . $row->image) }}" width="60" class="rounded shadow mx-auto">
                                    @else
                                        <span class="text-gray-400 text-xs">No Image</span>
                                    @endif
                                </td>
                                <td class="p-2 border">{{ $row->descriptions }}</td>
                                <td class="p-2 border">Rp {{ number_format($row->price, 0, ',', '.') }}</td>
                                <td class="p-2 border text-center">{{ $row->stock ?? '0' }}</td>
                                
                                <td class="p-2 border text-center">
                                    <div class="flex justify-center items-center gap-1">
                                        <a href="{{ route('product.show', $row->id) }}" 
                                           class="bg-gray-500 hover:bg-gray-600 text-white px-2 py-1 rounded text-xs transition duration-200">
                                            Lihat
                                        </a>
                                        <a href="{{ route('product.edit', $row->id) }}" 
                                           class="bg-yellow-500 hover:bg-yellow-600 text-white px-2 py-1 rounded text-xs transition duration-200">
                                            Edit
                                        </a>
                                        <form action="{{ route('product.destroy', $row->id) }}" method="POST" class="inline">
                                            @csrf 
                                            @method('DELETE')
                                            <button type="submit" 
                                                    class="bg-red-500 hover:bg-red-600 text-white px-2 py-1 rounded text-xs transition duration-200" 
                                                    onclick="return confirm('Hapus produk ini?')">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center p-4 text-gray-500">Data kosong.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>