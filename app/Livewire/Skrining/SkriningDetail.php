<?php

namespace App\Livewire\Skrining;

use App\Models\Skrining;
use Livewire\Component;
use Livewire\Attributes\On;

class SkriningDetail extends Component
{
    public $skrining;
    public $isModalOpen = false;

    #[On('showSkriningDetail')]
    public function show($id)
    {
        $this->skrining = Skrining::with(['penduduk', 'createdBy', 'jawabanSkrinings.pertanyaanSkrining'])->findOrFail($id);
        $this->isModalOpen = true;
    }

    public function closeModal()
    {
        $this->isModalOpen = false;
        $this->skrining = null;
    }

    public function render()
    {
        return view('livewire.skrining.detail');
    }
}
