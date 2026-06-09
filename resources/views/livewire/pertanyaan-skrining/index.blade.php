<div>
    <div class="card bg-primary-subtle shadow-none position-relative overflow-hidden mb-4">
        <div class="card-body px-4 py-3">
            <div class="row align-items-center">
                <div class="col-9">
                    <h4 class="fw-semibold mb-8">Data Pertanyaan Skrining</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a class="text-muted text-decoration-none" href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item" aria-current="page">Pertanyaan Skrining</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-4">
                    <input type="text" class="form-control" placeholder="Cari pertanyaan..." wire:model.live.debounce.500ms="search">
                </div>
                <div class="col-md-3">
                    <select class="form-select" wire:model.live="kategoriFilter">
                        <option value="">Semua Kategori</option>
                        <option value="keluhan">Keluhan Utama</option>
                        <option value="informasi">Informasi Tambahan / Komorbid</option>
                    </select>
                </div>
                <div class="col-md-5 text-end">
                    <button class="btn btn-primary" wire:click="$dispatch('createPertanyaan')">
                        <i class="ti ti-plus"></i> Tambah Pertanyaan
                    </button>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle text-nowrap mb-0">
                    <thead class="text-dark fs-4">
                        <tr>
                            <th wire:click="sortBy('no_pertanyaan')" style="cursor: pointer; width: 80px;">No <i class="ti ti-sort-ascending"></i></th>
                            <th wire:click="sortBy('kategori')" style="cursor: pointer;">Kategori <i class="ti ti-sort-ascending"></i></th>
                            <th>Pertanyaan</th>
                            <th class="text-center">Status</th>
                            <th class="text-center" style="width: 150px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pertanyaans as $p)
                        <tr>
                            <td class="text-center">{{ $p->no_pertanyaan }}</td>
                            <td>
                                @if($p->kategori == 'keluhan')
                                    <span class="badge bg-danger">Keluhan Utama</span>
                                @else
                                    <span class="badge bg-primary">Informasi / Komorbid</span>
                                @endif
                            </td>
                            <td class="text-wrap" style="min-width: 250px;">{{ $p->pertanyaan }}</td>
                            <td class="text-center">
                                <div class="form-check form-switch d-flex justify-content-center">
                                    <input class="form-check-input" type="checkbox" role="switch" id="switch{{ $p->id }}" 
                                        wire:click="toggleActive({{ $p->id }})" 
                                        {{ $p->is_active ? 'checked' : '' }}>
                                </div>
                            </td>
                            <td class="text-center">
                                <button class="btn btn-sm btn-info" wire:click="$dispatch('editPertanyaan', { id: {{ $p->id }} })">
                                    <i class="ti ti-pencil"></i>
                                </button>
                                <button class="btn btn-sm btn-danger" onclick="confirmDelete({{ $p->id }})">
                                    <i class="ti ti-trash"></i>
                                </button>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center">Data tidak ditemukan</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <div class="mt-3">
                {{ $pertanyaans->links() }}
            </div>
        </div>
    </div>

    <livewire:pertanyaan-skrining.pertanyaan-skrining-form />

    <script>
        function confirmDelete(id) {
            Swal.fire({
                title: 'Hapus data?',
                text: "Data ini tidak dapat dikembalikan!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#0F766E',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, hapus!'
            }).then((result) => {
                if (result.isConfirmed) {
                    @this.call('delete', id);
                    Swal.fire('Terhapus!', 'Data berhasil dihapus.', 'success');
                }
            })
        }
    </script>
</div>
