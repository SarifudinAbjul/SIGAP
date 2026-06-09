<div>
    @if($isModalOpen)
    <div class="modal fade show d-block" tabindex="-1" style="background: rgba(0,0,0,0.5); overflow-y: auto;">
        <div class="modal-dialog modal-dialog-centered modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">{{ $skrining_id ? 'Edit Skrining' : 'Tambah Skrining' }}</h5>
                    <button type="button" class="btn-close" wire:click="closeModal"></button>
                </div>
                <div class="modal-body">
                    <form wire:submit.prevent="save">
                        <div class="row">
                            <div class="col-md-4">
                                <h5 class="mb-3 border-bottom pb-2">Informasi Dasar</h5>
                                <div class="mb-3">
                                    <label class="form-label">Penduduk <span class="text-danger">*</span></label>
                                    <select class="form-select @error('penduduk_id') is-invalid @enderror" wire:model="penduduk_id">
                                        <option value="">Pilih Penduduk</option>
                                        @foreach($penduduks as $p)
                                            <option value="{{ $p->id }}">{{ $p->nik }} - {{ $p->nama }}</option>
                                        @endforeach
                                    </select>
                                    @error('penduduk_id') <span class="invalid-feedback">{{ $message }}</span> @enderror
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Mode Input <span class="text-danger">*</span></label>
                                    <select class="form-select @error('input_mode') is-invalid @enderror" wire:model="input_mode">
                                        <option value="mandiri">Mandiri</option>
                                        <option value="nakes">Tenaga Kesehatan</option>
                                    </select>
                                    @error('input_mode') <span class="invalid-feedback">{{ $message }}</span> @enderror
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Berat Badan (kg) <span class="text-danger">*</span></label>
                                    <input type="number" step="0.1" class="form-control @error('berat_badan') is-invalid @enderror" wire:model="berat_badan">
                                    @error('berat_badan') <span class="invalid-feedback">{{ $message }}</span> @enderror
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Status Hasil Akhir <span class="text-danger">*</span></label>
                                    <select class="form-select @error('result_status') is-invalid @enderror" wire:model="result_status">
                                        <option value="low">Low Risk</option>
                                        <option value="medium">Medium Risk</option>
                                        <option value="high">High Risk</option>
                                    </select>
                                    @error('result_status') <span class="invalid-feedback">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-8 border-start">
                                <h5 class="mb-3 border-bottom pb-2">Kuesioner Skrining</h5>
                                <div style="max-height: 400px; overflow-y: auto; padding-right: 10px;">
                                    @foreach($pertanyaans as $p)
                                        <div class="mb-3 p-3 border rounded @if($p->kategori == 'keluhan') bg-danger-subtle @else bg-primary-subtle @endif">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <div>
                                                    <span class="badge @if($p->kategori == 'keluhan') bg-danger @else bg-primary @endif mb-1">
                                                        {{ $p->no_pertanyaan }}. {{ ucfirst($p->kategori) }}
                                                    </span>
                                                    <p class="mb-0 fw-semibold">{{ $p->pertanyaan }}</p>
                                                </div>
                                                <div class="form-check form-switch ms-3">
                                                    <input class="form-check-input form-check-input-lg" style="transform: scale(1.5);" type="checkbox" role="switch" wire:model="jawabans.{{ $p->id }}">
                                                    <label class="form-check-label ms-2 d-none d-sm-inline">Ya</label>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <div class="modal-footer px-0 pb-0 mt-3 border-top pt-3">
                            <button type="button" class="btn btn-secondary" wire:click="closeModal">Batal</button>
                            <button type="submit" class="btn btn-primary">Simpan Skrining</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>
