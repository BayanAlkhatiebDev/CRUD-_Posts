@extends("layouts.root")

@section("title" , "Edit Post")

@section("content")

<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4 p-3">
    <form action="{{ route('logout') }}" method="POST" class="me-3">
        @csrf
        <button class="btn btn-outline-light">Logout</button>
    </form>
</nav>

<h2 class="mb-3">Edit Post</h2>

<div class="card shadow-sm p-4 mb-4">

    <form action="{{ route('posts.update', $post) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Title</label>
            <input type="text" name="title" class="form-control" value="{{ $post->title }}" required>
            @error('title')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" rows="5" required>{{ $post->description }}</textarea>
            @error('description')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Add new images</label>
            <input type="file" name="images[]" multiple class="form-control">

            @error('images')
                <small class="text-danger d-block">{{ $message }}</small>
            @enderror
            @error('images.*')
                <small class="text-danger d-block">{{ $message }}</small>
            @enderror
        </div>

        <button class="btn btn-success">Update Post</button>
    </form>

</div>

{{-- Current Images --}}
@if ($post->images->count())
    <h4 class="mb-3">Current Images</h4>

    <div class="row">
        @foreach ($post->images as $image)
            <div class="col-md-3 mb-4 text-center">
                <img src="{{ asset('storage/'.$image->image) }}" class="img-fluid rounded shadow-sm mb-2" alt="post image">

                <form action="{{ route('post-images.destroy', $image->id) }}" method="POST"
                    onsubmit="return confirm('Delete this image?')">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger btn-sm">Delete</button>
                </form>
            </div>
        @endforeach
    </div>
@endif

<a href="{{ route('posts.index') }}" class="btn btn-secondary mt-3">Back</a>

@endsection
