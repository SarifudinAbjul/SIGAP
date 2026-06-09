<?php

namespace App\Livewire\PertanyaanSkrining;

use App\Models\PertanyaanSkrining;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\On;

class PertanyaanSkriningIndex extends Component
{
    use WithPagination;

    public $search = '';
    public $kategoriFilter = '';
    public $sortField = 'no_pertanyaan';
    public $sortAsc = true;

    #[On('pertanyaanSaved')]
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

    public function toggleActive($id)
    {
        $pertanyaan = PertanyaanSkrining::find($id);
        if ($pertanyaan) {
            $pertanyaan->is_active = !$pertanyaan->is_active;
            $pertanyaan->save();
        }
    }

    public function delete($id)
    {
        PertanyaanSkrining::find($id)->delete();
        $this->dispatch('pertanyaanSaved');
    }

    public function render()
    {
        $query = PertanyaanSkrining::query();

        if ($this->search) {
            $query->where('pertanyaan', 'like', '%' . $this->search . '%');
        }

        if ($this->kategoriFilter) {
            $query->where('kategori', $this->kategoriFilter);
        }

        $pertanyaans = $query->orderBy($this->sortField, $this->sortAsc ? 'asc' : 'desc')
                             ->paginate(10);

        return view('livewire.pertanyaan-skrining.index', [
            'pertanyaans' => $pertanyaans,
        ]);
    }
}
