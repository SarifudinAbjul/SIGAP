<x-AppLayout title="Create-Roles">
    <div class="card bg-primary-subtle shadow-none position-relative overflow-hidden mb-4">
        <div class="card-body px-4 py-3">
            <div class="row align-items-center">
                <div class="col-9">
                    <h4 class="fw-semibold mb-8">Create Roles</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item">
                                <a class="text-muted text-decoration-none" href="#">Dashboard</a>
                            </li>
                            <li class="breadcrumb-item" aria-current="page">Create Roles</li>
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
            <h4 class="card-title mb-0">Create Roles</h4>
        </div>
        <div class="card-body  p-4">
            <form action="{{ route('admin.roles.store') }}" method="post">
                @csrf
                <div class="form-group">
                    <label for="name">Nama Role</label>
                    <input type="text"
                        class="form-control @error('name') is-invalid
                                @enderror"
                        name="name" id="name" value="{{ old('name') }}">
                    @if ($errors->has('name'))
                        <span class="text-danger">{{ $errors->first('name') }}</span>
                    @endif
                </div>
                <div class="form-group">
                    <label for="Permission">Permission</label>

                    <div
                        class="form-control @error('permissions') is-invalid

                                @enderror">
                        <div class="row">
                            @foreach ($authorities ?? '' as $names => $permissions)
                                <div class="col-md-3 my-3">
                                    <ul class="list-group">
                                        <li class="list-group-item bg-primary text-white text-center"
                                            data-bs-toggle="collapse" href="#{{ $names }}" role="button"
                                            aria-expanded="false">
                                            {{ trans("permission.{$names}") }}
                                        </li>
                                        @foreach ($permissions as $permission)
                                            <li class="list-group-item collapse" id="{{ $names }}">
                                                <div class="form-check form-check-sm">
                                                    @if (old('permissions'))
                                                        <input type="checkbox"
                                                            class="form-check-input form-check-primary"
                                                            name="permissions[]" id="{{ $permission }}"
                                                            value="{{ $permission }}"
                                                            {{ in_array($permission, old('permissions')) ? 'checked' : null }}>
                                                    @else
                                                        <input type="checkbox"
                                                            class="form-check-input form-check-primary"
                                                            name="permissions[]" id="{{ $permission }}"
                                                            value="{{ $permission }}">
                                                    @endif
                                                    <label class="form-check-label" for="{{ $permission }}">
                                                        <h6>{{ $permission }}</h6>
                                                    </label>
                                                </div>

                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    @if ($errors->has('permissions'))
                        <span class="text-danger">{{ $errors->first('permissions') }}</span>
                    @endif
                </div>
                <div class="btn-group mt-2 float-end">
                    <a href="{{ route('admin.roles.index') }}" class="btn btn-outline-primary">Kembali</a>
                    <button class="btn btn-primary float-end" type="submit">Simpan</button>
                </div>
            </form>
        </div>
    </div>

</x-AppLayout>
