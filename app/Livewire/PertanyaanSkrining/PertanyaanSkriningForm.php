<?php

namespace App\Livewire\PertanyaanSkrining;

use App\Models\PertanyaanSkrining;
use Livewire\Component;
use Livewire\Attributes\On;

class PertanyaanSkriningForm extends Component
{
    public $pertanyaan_id;
    public $no_pertanyaan;
    public $kategori = 'keluhan';
    public $pertanyaan;
    public $bobot = 1;
    public $is_active = true;

    public $isModalOpen = false;

    protected function rules()
    {
        return [
            'no_pertanyaan' => 'required|integer',
            'kategori' => 'required|in:keluhan,informasi',
            'pertanyaan' => 'required|string',
            'bobot' => 'required|integer|min:1|max:10',
            'is_active' => 'boolean',
        ];
    }

    #[On('createPertanyaan')]
    public function create()
    {
        $this->resetValidation();
        $this->reset(['pertanyaan_id', 'no_pertanyaan', 'pertanyaan']);
        $this->kategori = 'keluhan';
        $this->bobot = 1;
        $this->is_active = true;
        $this->isModalOpen = true;
    }

    #[On('editPertanyaan')]
    public function edit($id)
    {
        $this->resetValidation();
        $item = PertanyaanSkrining::findOrFail($id);
        $this->pertanyaan_id = $item->id;
        $this->no_pertanyaan = $item->no_pertanyaan;
        $this->kategori = $item->kategori;
        $this->pertanyaan = $item->pertanyaan;
        $this->bobot = $item->bobot;
        $this->is_active = $item->is_active;
        $this->isModalOpen = true;
    }

    public function closeModal()
    {
        $this->isModalOpen = false;
    }

    public function save()
    {
        $this->validate();

        PertanyaanSkrining::updateOrCreate(
            ['id' => $this->pertanyaan_id],
            [
                'no_pertanyaan' => $this->no_pertanyaan,
                'kategori' => $this->kategori,
                'pertanyaan' => $this->pertanyaan,
                'bobot' => $this->bobot,
                'is_active' => $this->is_active,
            ]
        );

        $this->isModalOpen = false;
        $this->dispatch('pertanyaanSaved');
        session()->flash('status', 'Data Pertanyaan Skrining berhasil disimpan.');
    }

    public function render()
    {
        return view('livewire.pertanyaan-skrining.form');
    }
}
