<x-AppLayout title="Roles">
    <div class="card bg-primary-subtle shadow-none position-relative overflow-hidden mb-4">
        <div class="card-body px-4 py-3">
            <div class="row align-items-center">
                <div class="col-9">
                    <h4 class="fw-semibold mb-8">Roles</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item">
                                <a class="text-muted text-decoration-none" href="#">Dashboard</a>
                            </li>
                            <li class="breadcrumb-item" aria-current="page">Roles</li>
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
                    <h4 class="card-title">List Roles</h4>
                </div>
                <div class="col-4 text-end">
                    <a href="{{ route('admin.roles.create') }}" class="btn btn-primary">
                        <i class="ti ti-plus fs-4"> Tambah Role</i>
                    </a>
                </div>
            </div>
        </div>
        <div class="card-body p-4">
            <div class="table-responsive mb-4 border rounded-1">
                <table class="table text-nowrap mb-0 align-middle col-md-8" id="table1">
                    <thead class="text-dark fs-4">
                        <tr>
                            <th class="fs-4 fw-semibold mb-0 text-center">Nama</th>
                            <th class="fs-4 fw-semibold mb-0 text-center">Aksi</th>
                        </tr>
                    </thead>
                    {{-- <i class="fa-regular fa-pen-to-square"></i> --}}
                    <tbody>
                        @foreach ($roles as $role)
                            <tr id="role_{{ $role->id }}">
                                <td>{{ $role->name }}</td>
                                <td align="right">
                                    <div class="btn-group" role="group" aria-label="Basic example">
                                        <a href="{{ route('admin.roles.show', $role->id) }}" class="btn btn-info"><i
                                                class="fs-4 ti ti-eye"></i></a>
                                        <a href="{{ route('admin.roles.edit', $role->id) }}" class="btn btn-warning"><i
                                                class="fs-4 ti ti-edit"></i></a>
                                        @can('delete-roles')
                                            <a href="javascript:void(0)" class="btn btn-danger" id="btn-delete-role"
                                                data-nama="{{ $role->name }}" data-id="{{ $role->id }}"><i
                                                    class="fs-4 ti ti-trash"></i></a>
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @push('script')
        <script>
            // delete role
            $("body").on("click", "#btn-delete-role", function() {
                let id_role = $(this).data("id");
                let role = $(this).data("nama");
                let token = $("meta[name='csrf-token']").attr("content");
                let urlAjax = `/admin/roles/${id_role}`;
                Swal.fire({
                    title: "Apakah Anda Yakin?",
                    text: `ingin menghapus data ${role}!`,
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
                                        timer: 2000,
                                    });

                                    $(`#role_${id_role}`).remove();
                                }
                            },
                        });
                    }
                });
            });
        </script>
    @endpush
</x-AppLayout>
