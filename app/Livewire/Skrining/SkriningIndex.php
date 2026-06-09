<?php

namespace App\Livewire\Skrining;

use App\Models\Skrining;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\On;

class SkriningIndex extends Component
{
    use WithPagination;

    public $search = '';
    public $resultStatusFilter = '';
    public $inputModeFilter = '';
    public $sortField = 'created_at';
    public $sortAsc = false;

    #[On('skriningSaved')]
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
        Skrining::find($id)->delete();
        $this->dispatch('skriningSaved');
    }

    public function render()
    {
        $query = Skrining::with('penduduk');

        if ($this->search) {
            $query->whereHas('penduduk', function($q) {
                $q->where('nama', 'like', '%' . $this->search . '%')
                  ->orWhere('nik', 'like', '%' . $this->search . '%');
            });
        }

        if ($this->resultStatusFilter) {
            $query->where('result_status', $this->resultStatusFilter);
        }

        if ($this->inputModeFilter) {
            $query->where('input_mode', $this->inputModeFilter);
        }

        $skrinings = $query->orderBy($this->sortField, $this->sortAsc ? 'asc' : 'desc')
                           ->paginate(10);

        return view('livewire.skrining.index', [
            'skrinings' => $skrinings,
        ]);
    }
}
