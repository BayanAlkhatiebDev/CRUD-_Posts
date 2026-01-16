@extends('layouts.admin')

@section('title', 'Create User')

@section('content')

<h2>Create User</h2>

<div class="card p-4 shadow-sm">

    <form action="{{ route('users.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label">Name</label>
            <input name="name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Email</label>
            <input name="email" type="email" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Password</label>
            <input name="password" type="password" class="form-control" required>
        </div>

        <div class="form-check mb-3">
            <input class="form-check-input" type="checkbox" name="is_admin">
            <label class="form-check-label">Admin?</label>
        </div>

        <button class="btn btn-primary">Create</button>
    </form>

</div>

@endsection
