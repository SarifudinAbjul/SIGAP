<x-AppLayout title="Show-Roles">
    <div class="card bg-primary-subtle shadow-none position-relative overflow-hidden mb-4">
        <div class="card-body px-4 py-3">
            <div class="row align-items-center">
                <div class="col-9">
                    <h4 class="fw-semibold mb-8">Show Roles</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item">
                                <a class="text-muted text-decoration-none" href="#">Dashboard</a>
                            </li>
                            <li class="breadcrumb-item" aria-current="page">Show Roles</li>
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
            <h4 class="card-title mb-0">Show Roles</h4>
        </div>
        <div class="card-body  p-4">

            <label for="namaRole">
                <h5>Nama Role</h5>
            </label>
            <input type="text" id="namaRole" class="form-control" aria-label="Sizing example input"
                aria-describedby="inputGroup-sizing" value="{{ $role->name }}" disabled>

            <div class="form-group ">
                <label>
                    <h5>Permission</h5>
                </label>
                <div
                    class="form-control @error('permissions')
                        is-invalid
                    @enderror">
                    <div class="row">
                        @foreach ($authorities ?? '' as $names => $permissions)
                            <div class="col-md-3 my-3">
                                <ul class="list-group">
                                    <li class="list-group-item bg-primary text-white text-center">
                                        {{ trans("permission.{$names}") }}
                                    </li>
                                    @foreach ($permissions as $permission)
                                        <li class="list-group-item">
                                            <div class="form-check">
                                                <input name="permissions[]" id="{{ $permission }}"
                                                    class="form-check-input" type="checkbox" value=""
                                                    {{ in_array($permission, $rolePermissions) ? 'checked' : null }}
                                                    onclick="return false;">

                                                <label for="{{ $permission }}" class="form-check-label">
                                                    {{ $permission }}
                                                </label>
                                            </div>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
            <a href="{{ route('admin.roles.index') }}" class="btn btn-primary mt-2">Kembali</a>
        </div>
    </div>

</x-AppLayout>
