@extends('layouts.admin')

@section('title', 'Edit User')

@section('content')

<h2>Edit User</h2>

<div class="card p-4 shadow-sm">

    <form action="{{ route('users.update', $user) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Name</label>
            <input name="name" class="form-control" value="{{ $user->name }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Email</label>
            <input name="email" type="email" class="form-control" value="{{ $user->email }}" required>
        </div>

        <div class="form-check mb-3">
            <input class="form-check-input" type="checkbox" name="is_admin" {{ $user->is_admin ? 'checked' : '' }}>
            <label class="form-check-label">Admin?</label>
        </div>

        <button class="btn btn-success">Update</button>
    </form>

</div>

@endsection
