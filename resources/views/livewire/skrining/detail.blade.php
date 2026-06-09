<div>
    @if ($isModalOpen && $skrining)
        <div class="modal fade show d-block" tabindex="-1" style="background: rgba(0,0,0,0.5); overflow-y: auto;">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title text-white">Detail Skrining #{{ $skrining->id }}</h5>
                        <button type="button" class="btn-close btn-close-white" wire:click="closeModal"></button>
                    </div>
                    <div class="modal-body p-0">
                        <div class="row g-0">
                            <div class="col-md-5 bg-light p-4">
                                <h6 class="text-uppercase text-muted fw-bold mb-3">Informasi Subjek</h6>
                                <div class="mb-3">
                                    <small class="text-muted d-block">Nama Lengkap</small>
                                    <span
                                        class="fw-semibold fs-4">{{ $skrining->penduduk->nama ?? 'Nama tidak tersedia' }}</span>
                                </div>
                                <div class="mb-3">
                                    <small class="text-muted d-block">NIK</small>
                                    <span>{{ $skrining->penduduk->nik ?? 'NIK tidak tersedia' }}</span>
                                </div>
                                <div class="mb-3">
                                    <small class="text-muted d-block">Tanggal Skrining</small>
                                    <span>{{ $skrining->created_at->format('d F Y H:i') ?? 'Tanggal tidak tersedia' }}</span>
                                </div>
                                <div class="mb-3">
                                    <small class="text-muted d-block">Berat Badan</small>
                                    <span>{{ $skrining->berat_badan ?? 'Berat badan tidak tersedia' }} kg</span>
                                </div>
                                <div class="mb-3">
                                    <small class="text-muted d-block">Mode Input</small>
                                    <span
                                        class="text-capitalize">{{ $skrining->input_mode ?? 'Mode input tidak tersedia' }}</span>
                                </div>
                                <div
                                    class="mb-0 mt-4 p-3 border rounded 
                                @if ($skrining->result_status == 'low') bg-success-subtle border-success text-success
                                @elseif($skrining->result_status == 'medium') bg-warning-subtle border-warning text-warning
                                @else bg-danger-subtle border-danger text-danger @endif">
                                    <h6 class="mb-1 fw-bold">Kesimpulan Hasil</h6>
                                    <h4 class="mb-0 text-uppercase">
                                        {{ $skrining->result_status ?? 'Status hasil tidak tersedia' }} RISK</h4>
                                </div>
                            </div>
                            <div class="col-md-7 p-4">
                                <h6 class="text-uppercase text-muted fw-bold mb-3">Jawaban Kuesioner</h6>
                                <ul class="list-group list-group-flush">
                                    @forelse($skrining->jawabanSkrinings as $j)
                                        @if ($j->pertanyaanSkrining)
                                            <li class="list-group-item px-0 py-3">
                                                <div class="d-flex w-100 justify-content-between align-items-start">
                                                    <div>
                                                        <small
                                                            class="badge @if ($j->pertanyaanSkrining->kategori == 'keluhan') bg-danger @else bg-primary @endif mb-2">
                                                            {{ $j->pertanyaanSkrining->no_pertanyaan }}.
                                                            {{ ucfirst($j->pertanyaanSkrining->kategori) }}
                                                        </small>
                                                        <p class="mb-0">{{ $j->pertanyaanSkrining->pertanyaan }}</p>
                                                    </div>
                                                    <div class="ms-3">
                                                        @if ($j->jawaban)
                                                            <span
                                                                class="badge bg-success rounded-pill px-3 py-2 fs-3"><i
                                                                    class="ti ti-check"></i> Ya</span>
                                                        @else
                                                            <span
                                                                class="badge bg-light text-dark rounded-pill border px-3 py-2">Tidak</span>
                                                        @endif
                                                    </div>
                                                </div>
                                            </li>
                                        @endif
                                    @empty
                                        <li class="list-group-item text-center text-muted">Belum ada jawaban.</li>
                                    @endforelse
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" wire:click="closeModal">Tutup</button>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
