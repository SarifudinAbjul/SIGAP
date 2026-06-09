<?php

namespace App\Livewire\Skrining;

use App\Models\Skrining;
use App\Models\Penduduk;
use App\Models\PertanyaanSkrining;
use App\Models\JawabanSkrining;
use Livewire\Component;
use Livewire\Attributes\On;
use Illuminate\Support\Facades\Auth;

class SkriningForm extends Component
{
    public $skrining_id;
    public $penduduk_id;
    public $input_mode = 'mandiri';
    public $berat_badan;
    public $result_status = 'low';
    
    public $jawabans = []; // array of pertanyaan_id => boolean
    
    public $isModalOpen = false;

    protected function rules()
    {
        return [
            'penduduk_id' => 'required|exists:penduduk,id',
            'input_mode' => 'required|in:mandiri,nakes',
            'berat_badan' => 'required|numeric|min:1|max:999.99',
            'result_status' => 'required|in:low,medium,high',
            'jawabans.*' => 'boolean',
        ];
    }

    #[On('createSkrining')]
    public function create()
    {
        $this->resetValidation();
        $this->reset(['skrining_id', 'penduduk_id', 'berat_badan']);
        $this->input_mode = 'mandiri';
        $this->result_status = 'low';
        
        // Load all active pertanyaans and set default false
        $this->jawabans = [];
        $pertanyaans = PertanyaanSkrining::where('is_active', true)->get();
        foreach($pertanyaans as $p) {
            $this->jawabans[$p->id] = false;
        }

        $this->isModalOpen = true;
    }

    #[On('editSkrining')]
    public function edit($id)
    {
        $this->resetValidation();
        $skrining = Skrining::with('jawabanSkrinings')->findOrFail($id);
        
        $this->skrining_id = $skrining->id;
        $this->penduduk_id = $skrining->penduduk_id;
        $this->input_mode = $skrining->input_mode;
        $this->berat_badan = $skrining->berat_badan;
        $this->result_status = $skrining->result_status;
        
        $this->jawabans = [];
        $pertanyaans = PertanyaanSkrining::where('is_active', true)->get();
        
        foreach($pertanyaans as $p) {
            $jawabanDb = $skrining->jawabanSkrinings->where('pertanyaan_skrining_id', $p->id)->first();
            $this->jawabans[$p->id] = $jawabanDb ? (bool)$jawabanDb->jawaban : false;
        }
        
        $this->isModalOpen = true;
    }

    public function closeModal()
    {
        $this->isModalOpen = false;
    }

    public function save()
    {
        $this->validate();

        $skrining = Skrining::updateOrCreate(
            ['id' => $this->skrining_id],
            [
                'penduduk_id' => $this->penduduk_id,
                'input_mode' => $this->input_mode,
                'berat_badan' => $this->berat_badan,
                'result_status' => $this->result_status,
                'created_by' => $this->skrining_id ? Skrining::find($this->skrining_id)->created_by : Auth::id(),
            ]
        );

        // Save jawabans
        foreach ($this->jawabans as $pertanyaanId => $jawaban) {
            JawabanSkrining::updateOrCreate(
                [
                    'skrining_id' => $skrining->id,
                    'pertanyaan_skrining_id' => $pertanyaanId
                ],
                [
                    'jawaban' => $jawaban ? true : false,
                ]
            );
        }

        $this->isModalOpen = false;
        $this->dispatch('skriningSaved');
        session()->flash('status', 'Data Skrining berhasil disimpan.');
    }

    public function render()
    {
        return view('livewire.skrining.form', [
            'penduduks' => Penduduk::orderBy('nama', 'asc')->get(),
            'pertanyaans' => PertanyaanSkrining::where('is_active', true)->orderBy('no_pertanyaan', 'asc')->get()
        ]);
    }
}
