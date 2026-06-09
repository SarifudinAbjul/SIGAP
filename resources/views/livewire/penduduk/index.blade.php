<div>
    <div class="card bg-primary-subtle shadow-none position-relative overflow-hidden mb-4">
        <div class="card-body px-4 py-3">
            <div class="row align-items-center">
                <div class="col-9">
                    <h4 class="fw-semibold mb-8">Data Penduduk</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a class="text-muted text-decoration-none" href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item" aria-current="page">Penduduk</li>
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
                    <input type="text" class="form-control" placeholder="Cari nama atau NIK..." wire:model.live.debounce.500ms="search">
                </div>
                <div class="col-md-8 text-end">
                    <button class="btn btn-primary" wire:click="$dispatch('createPenduduk')">
                        <i class="ti ti-plus"></i> Tambah Penduduk
                    </button>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-striped text-nowrap mb-0 align-middle">
                    <thead class="text-dark fs-4">
                        <tr>
                            <th wire:click="sortBy('id')" style="cursor: pointer;">ID <i class="ti ti-sort-ascending"></i></th>
                            <th wire:click="sortBy('nik')" style="cursor: pointer;">NIK <i class="ti ti-sort-ascending"></i></th>
                            <th wire:click="sortBy('nama')" style="cursor: pointer;">Nama <i class="ti ti-sort-ascending"></i></th>
                            <th>Jenis Kelamin</th>
                            <th>Alamat</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($penduduks as $penduduk)
                        <tr>
                            <td>{{ $penduduk->id }}</td>
                            <td>{{ $penduduk->nik }}</td>
                            <td>{{ $penduduk->nama }}</td>
                            <td>{{ $penduduk->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
                            <td>{{ $penduduk->desa }}, {{ $penduduk->kecamatan }}</td>
                            <td class="text-center">
                                <button class="btn btn-sm btn-info" wire:click="$dispatch('editPenduduk', { id: {{ $penduduk->id }} })">
                                    <i class="ti ti-pencil"></i>
                                </button>
                                <button class="btn btn-sm btn-danger" onclick="confirmDelete({{ $penduduk->id }})">
                                    <i class="ti ti-trash"></i>
                                </button>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center">Data tidak ditemukan</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <div class="mt-3">
                {{ $penduduks->links() }}
            </div>
        </div>
    </div>

    <livewire:penduduk.penduduk-form />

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
