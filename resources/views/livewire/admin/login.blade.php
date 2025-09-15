<div class="container">

    @if(Request::is('Login'))
    <div class="row g-2">
        <div class="col-md-4 offset-md-4">
            <div class="card mt-5">
                <div class="card-header">
                    <div class="card-title text-center">
                        <img src="{{ env(APP_LOGO) }}" alt="{{ env(APP_NAME) }}" class="img-fluid"><br>
                        Login
                    </div>
                </div>
                <div class="card-body p-2">
                    @if(session()->has('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif
                    <form wire:submit.prevent="login">
                        <div class="mb-2">
                            <label for="username">Username</label>
                            <input type="username" wire:model="username" class="form-control form-control-sm">
                            @error('username') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                        <div class="mb-3">
                            <label for="password">Password</label>
                            <input type="password" wire:model="password" class="form-control form-control-sm">
                            @error('password') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                        <div class="mb-3">
                            <button type="submit" class="btn btn-primary btn-sm w-100">Login</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @endif

    @if(Request::is('Register'))
    <div class="row g-2">
        <div class="col-md-6 p-2">
            <div class="card mt-5">
                <div class="card-header">Register</div>
                <div class="card-body p-2">
                    @if(session()->has('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif
                    <form wire:submit.prevent="register">
                        <div class="mb-2">
                            <label for="name">Name</label>
                            <input type="name" wire:model="name" class="form-control form-control-sm">
                            @error('name') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                        <div class="mb-2">
                            <label for="username">Username</label>
                            <input type="username" wire:model="username" class="form-control form-control-sm">
                            @error('username') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                        <div class="mb-2">
                            <label for="email">Email</label>
                            <input type="email" wire:model="email" class="form-control form-control-sm">
                            @error('email') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                        <div class="mb-2">
                            <label for="password">Password</label>
                            <input type="password" wire:model="password" class="form-control form-control-sm">
                            @error('password') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                        <div class="mb-2">
                            <button type="submit" class="btn btn-primary btn-sm w-100">Register</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-md-6 p-2">
            <div class="card mt-5">
                <div class="card-header">
                    <h5 class="card-title">Users</h5>
                </div>
                <div class="card-body">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th scope="col">Name</th>
                                <th scope="col">Username</th>
                                <th scope="col">Email</th>
                                <th scope="col">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($users as $user)
                            <tr>
                                <td>{{ $user->name }}</td>
                                <td>{{ $user->username }}</td>
                                <td>{{ $user->email }}</td>
                                <td>
                                    <button wire:click="deleteUser({{ $user->id }})"
                                        class="btn btn-sm btn-danger">Delete</button>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    @endif

</div>