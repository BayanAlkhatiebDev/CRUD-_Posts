@extends("layouts.root")

@section("title" , "Add Post")

@section("content")

<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4 p-3">
    <form action="{{ route('logout') }}" method="POST" class="me-3">
        @csrf
        <button class="btn btn-outline-light">Logout</button>
    </form>
</nav>

<h2 class="mb-3">Create New Post</h2>

<div class="card shadow-sm p-4">

    <form action="{{ route('posts.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label class="form-label">Title</label>
            <input type="text" name="title" class="form-control" required>
            @error('title')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" rows="5" required></textarea>
            @error('description')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Select one or more images</label>
            <input type="file" name="images[]" multiple class="form-control">
            <small class="text-muted">You can select multiple images by holding Ctrl while clicking.</small>

            @error('images')
                <small class="text-danger d-block">{{ $message }}</small>
            @enderror
            @error('images.*')
                <small class="text-danger d-block">{{ $message }}</small>
            @enderror
        </div>

        <button class="btn btn-primary">Add Post</button>
    </form>

</div>

@endsection
