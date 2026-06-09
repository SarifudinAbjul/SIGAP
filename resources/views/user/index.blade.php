<x-AppLayout title="Users">
    <div class="card bg-primary-subtle shadow-none position-relative overflow-hidden mb-4">
        <div class="card-body px-4 py-3">
            <div class="row align-items-center">
                <div class="col-9">
                    <h4 class="fw-semibold mb-8">Users</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item">
                                <a class="text-muted text-decoration-none" href="#">Dashboard</a>
                            </li>
                            <li class="breadcrumb-item" aria-current="page">users</li>
                        </ol>
                    </nav>
                </div>
                <div class="col-3">
                    <div class="text-center mb-n5">
                        <img src="{{ asset('build/assets/images/breadcrumb/ChatBc.png') }}" alt="modernize-img"
                            class="img-fluid mb-n4" />
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="card w-100 position-relative overflow-hidden">
        <div class="px-4 py-3 border-bottom">
            <div class="row justify-content-between">
                <div class="col-4">
                    <h4 class="card-title">List Users</h4>
                </div>
                <div class="col-4 text-end">
                    <a href="{{ route('admin.users.create') }}" class="btn btn-primary">
                        <i class="ti ti-plus fs-4"> Tambah User</i>
                    </a>
                </div>
            </div>
        </div>
        <div class="datatables">
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered text-nowrap align-middle" id="tableUsers">
                            <thead>
                                <tr>
                                    <th>Nama</th>
                                    <th>Email</th>
                                    <th>No.Hp</th>
                                    <th>Role</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            </thead>
                            <tbody>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @push('script')
        <script>
            $(document).ready(function() {
                let table = $("#tableUsers").DataTable({
                    processing: true,
                    serverSide: true,
                    responsive: true,
                    ajax: {
                        url: `{{ route('admin.users.index') }}`,
                    },
                    columns: [{
                            name: 'name',
                            data: 'name',
                        },
                        {
                            name: 'email',
                            data: 'email',
                        },
                        {
                            name: 'phone',
                            data: 'phone',
                        },
                        {
                            name: 'role',
                            data: 'role',
                        },
                        {
                            name: 'action',
                            data: 'action',
                            orderable: false,
                            searchable: false,
                        },
                    ],
                    "bDestroy": true,
                })
            })
            // delete user
            $("body").on("click", "#btn-delete-user", function() {
                let id_user = $(this).data("id");
                let user = $(this).data("nama");
                let token = $("meta[name='csrf-token']").attr("content");
                let urlAjax = `/admin/users/${id_user}`;
                Swal.fire({
                    title: "Apakah Anda Yakin?",
                    text: `ingin menghapus data ${user}!`,
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonText: "Ya, Hapus!",
                    cancelButtonText: "Tidak",
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: urlAjax,
                            type: "DELETE",
                            cache: false,
                            data: {
                                _token: token,
                            },
                            success: function(res) {
                                if (res.success == false) {
                                    Swal.fire({
                                        title: 'Ooops..',
                                        type: "error",
                                        icon: "error",
                                        text: `${res.message}`,
                                        showConfirmButton: true,
                                        // timer: 5000,
                                    });
                                } else {
                                    Swal.fire({
                                        type: "success",
                                        icon: "success",
                                        text: `${res.message}`,
                                        showConfirmButton: false,
                                    });

                                    setTimeout(function() {
                                        location.reload();
                                    }, 1000);
                                }
                            },
                        });
                    }
                });
            });
        </script>
    @endpush
</x-AppLayout>
