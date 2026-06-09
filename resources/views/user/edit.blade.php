<x-AppLayout title="Users-update">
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
                            <li class="breadcrumb-item" aria-current="page">Users Update</li>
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
            <div class="col-4">
                <h4 class="card-title">Users Update</h4>
            </div>
        </div>
        <div class="card-body">
            <form class="m-2" action="{{ route('admin.users.update', $user->id) }}" method="post">
                @method('PUT')
                @csrf
                <div class="form-group mb-3">
                    <label for="name" class="form-label">Nama Lengkap</label>
                    <input name="name" type="text"
                        class="form-control @error('name')
                                        is-invalid
                                    @enderror"
                        id="name" aria-describedby="name" placeholder="Nama" value="{{ $user->name }}">
                    @if ($errors->has('name'))
                        <span class="text-danger">{{ $errors->first('name') }}</span>
                    @endif
                </div>
                <div class="form-group mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input name="email" type="email"
                        class="form-control @error('email')
                                        is-invalid
                                    @enderror"
                        id="email" placeholder="email@email.com" value="{{ $user->email }}">
                    @if ($errors->has('email'))
                        <span class="text-danger">{{ $errors->first('email') }}</span>
                    @endif
                </div>
                <div class="form-group mb-3">
                    <label for="phone" class="form-label">No.Handpone</label>
                    <input name="phone" type="text"
                        class="form-control @error('phone')
                                        is-invalid
                                    @enderror"
                        id="phone" aria-describedby="phone" placeholder="08xxx.." value="{{ $user->phone }}">
                    @if ($errors->has('phone'))
                        <span class="text-danger">{{ $errors->first('phone') }}</span>
                    @endif
                </div>
                <div class="form-group mb-3">
                    <label for="role" class="form-label"><span class="text-danger">* </span>Role</label>
                    <select name="roles" id="role" class="form-select">
                        @foreach ($roles as $role)
                            <option value="{{ $role->id }}" {{ $roleSelected->id == $role->id ? 'selected' : '' }}>
                                {{ $role->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group mb-3">
                    <input type="hidden" name="old_pass" value="{{ $user->password }}">
                    <label for="password" class="col-md-4 col-form-label text-md-right">Password</label>
                    <input id="password" type="password" class="form-control @error('password') is-invalid @enderror"
                        name="password" autocomplete="current-password">
                    @error('password')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>
                <div class="form-group mb-3">
                    <label for="password" class="col-md-4 col-form-label text-md-right">Konfirmasi
                        Password</label>
                    <input id="password" type="password"
                        class="form-control password-confirm @error('password') is-invalid @enderror"
                        name="password_confirmation" autocomplete="current-password">
                </div>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </form>
        </div>
    </div>
</x-AppLayout>
