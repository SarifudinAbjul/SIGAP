<div>
    @if($isModalOpen)
    <div class="modal fade show d-block" tabindex="-1" style="background: rgba(0,0,0,0.5);">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">{{ $pertanyaan_id ? 'Edit Pertanyaan' : 'Tambah Pertanyaan' }}</h5>
                    <button type="button" class="btn-close" wire:click="closeModal"></button>
                </div>
                <div class="modal-body">
                    <form wire:submit.prevent="save">
                        <div class="mb-3">
                            <label class="form-label">No Pertanyaan <span class="text-danger">*</span></label>
                            <input type="number" class="form-control @error('no_pertanyaan') is-invalid @enderror" wire:model="no_pertanyaan">
                            @error('no_pertanyaan') <span class="invalid-feedback">{{ $message }}</span> @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Kategori <span class="text-danger">*</span></label>
                            <select class="form-select @error('kategori') is-invalid @enderror" wire:model="kategori">
                                <option value="keluhan">Keluhan Utama</option>
                                <option value="informasi">Informasi Tambahan / Komorbid</option>
                            </select>
                            @error('kategori') <span class="invalid-feedback">{{ $message }}</span> @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Pertanyaan <span class="text-danger">*</span></label>
                            <textarea class="form-control @error('pertanyaan') is-invalid @enderror" wire:model="pertanyaan" rows="3"></textarea>
                            @error('pertanyaan') <span class="invalid-feedback">{{ $message }}</span> @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Bobot Skor <span class="text-danger">*</span></label>
                            <input type="number" class="form-control @error('bobot') is-invalid @enderror" wire:model="bobot" min="1" max="10">
                            @error('bobot') <span class="invalid-feedback">{{ $message }}</span> @enderror
                        </div>
                        <div class="mb-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" role="switch" id="isActiveSwitch" wire:model="is_active">
                                <label class="form-check-label" for="isActiveSwitch">Aktif</label>
                            </div>
                        </div>
                        <div class="modal-footer px-0 pb-0 mt-3">
                            <button type="button" class="btn btn-secondary" wire:click="closeModal">Batal</button>
                            <button type="submit" class="btn btn-primary">Simpan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>
