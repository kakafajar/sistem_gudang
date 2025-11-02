<div class="fixed inset-0 bg-gray-800 bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white rounded-xl p-6 w-full max-w-md shadow-lg">
        <h2 class="text-xl font-semibold mb-4">
            {{ $product_id ? 'Edit Produk' : 'Tambah Produk' }}
        </h2>

        <form>
            <div class="mb-4">
                <label class="block mb-1 font-medium text-gray-700">Nama</label>
                <input type="text" wire:model="nama"
                    class="w-full border-gray-300 rounded-lg shadow-sm focus:ring focus:ring-blue-200"
                    placeholder="Nama produk">
                @error('nama') <span class="text-red-500 text-sm">{{ $message }}</span>@enderror
            </div>

            <div class="mb-4">
                <label class="block mb-1 font-medium text-gray-700">Deskripsi</label>
                <textarea wire:model="deskripsi"
                    class="w-full border-gray-300 rounded-lg shadow-sm focus:ring focus:ring-blue-200"
                    placeholder="Deskripsi produk"></textarea>
            </div>

            <div class="mb-4">
                <label class="block mb-1 font-medium text-gray-700">Harga</label>
                <input type="number" wire:model="harga"
                    class="w-full border-gray-300 rounded-lg shadow-sm focus:ring focus:ring-blue-200"
                    placeholder="Harga produk">
                @error('harga') <span class="text-red-500 text-sm">{{ $message }}</span>@enderror
            </div>

            <div class="flex justify-end space-x-2">
                <button wire:click.prevent="store"
                    class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">Simpan</button>
                <button wire:click="closeModal" type="button"
                    class="bg-gray-400 text-white px-4 py-2 rounded-lg hover:bg-gray-500">Batal</button>
            </div>
        </form>
    </div>
</div>
