<div>
        <div>
        <h2 class="text-2xl font-bold mb-6 text-gray-800">Manajemen Produk</h2>
        
        @if (session()->has('message'))
            <div class="bg-green-100 text-green-800 p-3 rounded-lg mb-4">
                {{ session('message') }}
            </div>
            @endif
            
            <button wire:click="create"
            class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
            + Tambah Produk
        </button>
        
        @if($isModalOpen)
        @include('livewire.create')
        @endif
        
        <table class="min-w-full mt-6 bg-white border border-gray-200 rounded-lg shadow">
            <thead class="bg-gray-100 text-gray-700">
                <tr>
                    <th class="px-4 py-2 border-b">Nama</th>
                    <th class="px-4 py-2 border-b">Deskripsi</th>
                    <th class="px-4 py-2 border-b">Harga</th>
                    <th class="px-4 py-2 border-b text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                    <tr class="border-t hover:bg-gray-50">
                        <td class="px-4 py-2">{{ $product->nama }}</td>
                        <td class="px-4 py-2">{{ $product->deskripsi }}</td>
                        <td class="px-4 py-2">Rp{{ number_format($product->harga,0,',','.') }}</td>
                        <td class="px-4 py-2 text-center space-x-2">
                            <button wire:click="edit({{ $product->id }})"
                                class="bg-yellow-500 text-white px-3 py-1 rounded-md hover:bg-yellow-600">Edit</button>
                            <button wire:click="delete({{ $product->id }})"
                            class="bg-red-600 text-white px-3 py-1 rounded-md hover:bg-red-700">Hapus</button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center py-4 text-gray-500">Belum ada produk.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
</div>
    