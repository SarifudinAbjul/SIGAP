<div>
    <div class="card bg-primary-subtle shadow-none position-relative overflow-hidden mb-4">
        <div class="card-body px-4 py-3">
            <div class="row align-items-center">
                <div class="col-9">
                    <h4 class="fw-semibold mb-8">Data Skrining</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a class="text-muted text-decoration-none"
                                    href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item" aria-current="page">Skrining</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-3">
                    <input type="text" class="form-control" placeholder="Cari penduduk (Nama/NIK)..."
                        wire:model.live.debounce.500ms="search">
                </div>
                <div class="col-md-3">
                    <select class="form-select" wire:model.live="resultStatusFilter">
                        <option value="">Semua Status Hasil</option>
                        <option value="low">Low</option>
                        <option value="medium">Medium</option>
                        <option value="high">High</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <select class="form-select" wire:model.live="inputModeFilter">
                        <option value="">Semua Mode Input</option>
                        <option value="mandiri">Mandiri</option>
                        <option value="nakes">Nakes</option>
                    </select>
                </div>
                <div class="col-md-3 text-end">
                    <button class="btn btn-primary" wire:click="$dispatch('createSkrining')">
                        <i class="ti ti-plus"></i> Tambah Skrining
                    </button>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle text-nowrap mb-0">
                    <thead class="text-dark fs-4">
                        <tr>
                            <th wire:click="sortBy('id')" style="cursor: pointer;">ID <i
                                    class="ti ti-sort-ascending"></i></th>
                            <th wire:click="sortBy('created_at')" style="cursor: pointer;">Tanggal <i
                                    class="ti ti-sort-ascending"></i></th>
                            <th>Penduduk</th>
                            <th wire:click="sortBy('berat_badan')" style="cursor: pointer;">Berat Badan <i
                                    class="ti ti-sort-ascending"></i></th>
                            <th>Mode Input</th>
                            <th>Status Hasil</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($skrinings as $s)
                            <tr>
                                <td>{{ $s->id }}</td>
                                <td>{{ $s->created_at->format('d/m/Y H:i') }}</td>
                                <td>
                                    <strong>{{ $s->penduduk->nama ?? 'Nama tidak tersedia' }}</strong><br>
                                    <small class="text-muted">{{ $s->penduduk->nik ?? 'NIK tidak tersedia' }}</small>
                                </td>
                                <td>{{ $s->berat_badan }} kg</td>
                                <td>
                                    @if ($s->input_mode == 'mandiri')
                                        <span class="badge bg-secondary">Mandiri</span>
                                    @else
                                        <span class="badge bg-primary">Nakes</span>
                                    @endif
                                </td>
                                <td>
                                    @if ($s->result_status == 'low')
                                        <span class="badge bg-success">Low</span>
                                    @elseif($s->result_status == 'medium')
                                        <span class="badge bg-warning">Medium</span>
                                    @else
                                        <span class="badge bg-danger">High</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <button class="btn btn-sm btn-primary"
                                        wire:click="$dispatch('showSkriningDetail', { id: {{ $s->id }} })">
                                        <i class="ti ti-eye"></i>
                                    </button>
                                    <button class="btn btn-sm btn-info"
                                        wire:click="$dispatch('editSkrining', { id: {{ $s->id }} })">
                                        <i class="ti ti-pencil"></i>
                                    </button>
                                    <button class="btn btn-sm btn-danger" onclick="confirmDelete({{ $s->id }})">
                                        <i class="ti ti-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center">Data tidak ditemukan</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $skrinings->links() }}
            </div>
        </div>
    </div>

    <livewire:skrining.skrining-form />
    <livewire:skrining.skrining-detail />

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
