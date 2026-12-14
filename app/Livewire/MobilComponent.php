<?php

namespace App\Livewire;

use App\Models\Mobil;
use Livewire\Component;
use Livewire\WithoutUrlPagination;
use Livewire\WithPagination;

class MobilComponent extends Component
{
    use WithPagination, WithoutUrlPagination;
    protected $paginationTheme = 'bootstrap';
    public $addPage = false, $editPage = false;
    public $Plat_nomor, $Merk, $Jenis, $Kapasitas, $Harga, $id;

    public $data_lama_foto;

    public function mount()
    {
        if (session('open_add')) {
            $this->addPage = true;
        } elseif ($editId = session('open_edit_id')) {
            $this->edit($editId);
        }
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $data['mobil']=Mobil::paginate(10);
        return view('livewire.mobil-component', $data);
    }

    public function create()
    {
        $this->reset(['Plat_nomor', 'Merk', 'Jenis', 'Kapasitas', 'Harga', 'id', 'data_lama_foto']);
        $this->editPage = false;
        $this->addPage = true;
    }

    public function edit($id)
    {
        $this->addPage = false;
        $this->editPage = true;
        $this->id = $id;
        $Mobil = Mobil::findOrFail($id);
        $this->Plat_nomor = $Mobil->Plat_nomor;
        $this->Merk = $Mobil->Merk;
        $this->Jenis = $Mobil->Jenis;
        $this->Kapasitas = $Mobil->Kapasitas;
        $this->Harga = $Mobil->Harga;
        $this->data_lama_foto = $Mobil->Foto; 
    }

    public function destroy($id)
    {
        $Mobil=Mobil::find($id);
        Mobil::deleteFoto($Mobil?->Foto);
        $Mobil?->delete();
        session()->flash('success', 'Behasil Dihapus!');
        $this->reset();
    }
}