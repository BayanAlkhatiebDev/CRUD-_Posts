@extends("layouts.root")

@section("title" , "Login")

@section("content")

<div class="d-flex justify-content-center mt-5">
    <div class="card shadow-sm p-4" style="width: 400px;">

        <h3 class="text-center mb-4">Login</h3>

        <form action="{{ route('login') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                @error('email')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" required>
                @error('password')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <button class="btn btn-primary w-100">Login</button>
        </form>

        <p class="text-center mt-3 mb-0">
            Don't have an account?
            <a href="{{ route('register') }}">Register</a>
        </p>

    </div>
</div>

@endsection
