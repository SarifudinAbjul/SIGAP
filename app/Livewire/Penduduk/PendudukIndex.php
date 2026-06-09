<?php

namespace App\Livewire\Penduduk;

use App\Models\Penduduk;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\On;

class PendudukIndex extends Component
{
    use WithPagination;

    public $search = '';
    public $sortField = 'id';
    public $sortAsc = false;

    #[On('pendudukSaved')]
    public function refreshList()
    {
        $this->resetPage();
    }

    public function sortBy($field)
    {
        if ($this->sortField === $field) {
            $this->sortAsc = !$this->sortAsc;
        } else {
            $this->sortAsc = true;
            $this->sortField = $field;
        }
    }

    public function delete($id)
    {
        Penduduk::find($id)->delete();
        $this->dispatch('pendudukSaved');
    }

    public function render()
    {
        $penduduks = Penduduk::where('nama', 'like', '%'.$this->search.'%')
            ->orWhere('nik', 'like', '%'.$this->search.'%')
            ->orderBy($this->sortField, $this->sortAsc ? 'asc' : 'desc')
            ->paginate(10);

        return view('livewire.penduduk.index', [
            'penduduks' => $penduduks,
        ]);
    }
}
