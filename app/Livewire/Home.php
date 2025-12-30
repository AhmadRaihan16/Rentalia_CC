<?php

namespace App\Livewire;

use App\Models\Mobil;
use Livewire\Component;
use Livewire\WithPagination;

class Home extends Component
{
    use WithPagination;
    protected $paginationTheme = 'bootstrap';
    public $search = '';
    public $filterMerk = '';
    public $filterKapasitas = '';
    public $filterHarga = '';


    public function updatingSearch() { $this->resetPage(); }
    public function updatingFilterMerk() { $this->resetPage(); }
    public function updatingFilterKapasitas() { $this->resetPage(); }
    public function updatingFilterHarga() { $this->resetPage(); }

    public function render()
    {
        $query = Mobil::query();
        if ($this->search) {
            $query->where('Merk', 'like', '%' . $this->search . '%');
        }
        if (!empty($this->filterMerk)) {
        $query->where('Merk', 'like', $this->filterMerk . '%');
        }
        if ($this->filterKapasitas) {
            $query->where('Kapasitas', $this->filterKapasitas);
        }
        if ($this->filterHarga) {
            if ($this->filterHarga == 'murah') {
                $query->where('Harga', '<', 350000);
            } elseif ($this->filterHarga == 'menengah') {
                $query->where('Harga', '>=', 350000)
                      ->where('Harga', '<=', 500000);
            } elseif ($this->filterHarga == 'mahal') {
                $query->where('Harga', '>', 500000);
            }
        }
        $searchResults = [];
        if (strlen($this->search) > 2) {
            $searchResults = Mobil::where('Merk', 'like', '%' . $this->search . '%')
                                  ->take(5)
                                  ->get();
        }

        return view('livewire.home', [
            'mobils' => $query->paginate(8),
            'searchResults' => $searchResults
        ])->layout('layout.template');
    }
}