<?php

namespace App\Livewire\Penduduk;

use App\Models\Penduduk;
use Livewire\Component;
use Livewire\Attributes\On;

class PendudukForm extends Component
{
    public $penduduk_id;
    public $nama;
    public $nik;
    public $jenis_kelamin;
    public $tanggal_lahir;
    public $alamat;
    public $kabupaten;
    public $kecamatan;
    public $desa;

    public $isModalOpen = false;

    protected function rules()
    {
        return [
            'nama' => 'required|string|max:255',
            'nik' => 'required|digits:16|unique:penduduk,nik,' . $this->penduduk_id,
            'jenis_kelamin' => 'required|in:L,P',
            'tanggal_lahir' => 'nullable|date',
            'alamat' => 'nullable|string',
            'kabupaten' => 'nullable|string|max:255',
            'kecamatan' => 'nullable|string|max:255',
            'desa' => 'nullable|string|max:255',
        ];
    }

    #[On('createPenduduk')]
    public function create()
    {
        $this->resetValidation();
        $this->reset(['penduduk_id', 'nama', 'nik', 'jenis_kelamin', 'tanggal_lahir', 'alamat', 'kabupaten', 'kecamatan', 'desa']);
        $this->isModalOpen = true;
    }

    #[On('editPenduduk')]
    public function edit($id)
    {
        $this->resetValidation();
        $penduduk = Penduduk::findOrFail($id);
        $this->penduduk_id = $penduduk->id;
        $this->nama = $penduduk->nama;
        $this->nik = $penduduk->nik;
        $this->jenis_kelamin = $penduduk->jenis_kelamin;
        $this->tanggal_lahir = $penduduk->tanggal_lahir ? $penduduk->tanggal_lahir->format('Y-m-d') : null;
        $this->alamat = $penduduk->alamat;
        $this->kabupaten = $penduduk->kabupaten;
        $this->kecamatan = $penduduk->kecamatan;
        $this->desa = $penduduk->desa;
        $this->isModalOpen = true;
    }

    public function closeModal()
    {
        $this->isModalOpen = false;
    }

    public function save()
    {
        $this->validate();

        Penduduk::updateOrCreate(
            ['id' => $this->penduduk_id],
            [
                'nama' => $this->nama,
                'nik' => $this->nik,
                'jenis_kelamin' => $this->jenis_kelamin,
                'tanggal_lahir' => $this->tanggal_lahir,
                'alamat' => $this->alamat,
                'kabupaten' => $this->kabupaten,
                'kecamatan' => $this->kecamatan,
                'desa' => $this->desa,
            ]
        );

        $this->isModalOpen = false;
        $this->dispatch('pendudukSaved');
        session()->flash('status', 'Data Penduduk berhasil disimpan.');
    }

    public function render()
    {
        return view('livewire.penduduk.form');
    }
}
