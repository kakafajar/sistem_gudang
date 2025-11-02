<?php

namespace App\Livewire;

use Livewire\Attributes\Layout;
use Livewire\Component;
use App\Models\product;

class Products extends Component
{
        public $products, $nama, $deskripsi, $harga, $product_id;
    public $isModalOpen = false;

    public function render()
    {
        $this->products = Product::latest()->get();
        return view('livewire.products');
    }

    public function create()
    {
        $this->resetInputFields();
        $this->openModal();
    }

    public function openModal() { $this->isModalOpen = true; }
    public function closeModal() { $this->isModalOpen = false; }

    private function resetInputFields()
    {
        $this->nama = '';
        $this->deskripsi = '';
        $this->harga = '';
        $this->product_id = '';
    }

    public function store()
    {
        $this->validate([
            'nama' => 'required',
            'harga' => 'required|numeric'
        ]);

        Product::updateOrCreate(['id' => $this->product_id], [
            'nama' => $this->nama,
            'deskripsi' => $this->deskripsi,
            'harga' => $this->harga,
        ]);

        session()->flash('message',
            $this->product_id ? 'Produk berhasil diupdate.' : 'Produk berhasil ditambahkan.');

        $this->closeModal();
        $this->resetInputFields();
    }

    public function edit($id)
    {
        $product = Product::findOrFail($id);
        $this->product_id = $id;
        $this->nama = $product->nama;
        $this->deskripsi = $product->deskripsi;
        $this->harga = $product->harga;

        $this->openModal();
    }

    public function delete($id)
    {
        Product::find($id)->delete();
        session()->flash('message', 'Produk berhasil dihapus.');
    }
}
