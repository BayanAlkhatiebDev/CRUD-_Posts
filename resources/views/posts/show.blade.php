@extends("layouts.root")

@section("title" , "Post Details")

@section("content")

<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4 p-3">
    <form action="{{ route('logout') }}" method="POST" class="me-3">
        @csrf
        <button class="btn btn-outline-light">Logout</button>
    </form>
</nav>

<h2 class="mb-3">{{ $post->title }}</h2>

<div class="card shadow-sm p-4 mb-4">

    <p class="fs-5">{{ $post->description }}</p>

    @if($post->images->count() > 0)
        <h5 class="mt-4 mb-3">Images</h5>

        <div class="row">
            @foreach ($post->images as $image)
                <div class="col-md-3 mb-3">
                    <img src="{{ asset('storage/' . $image->image ) }}"
                        class="img-fluid rounded shadow-sm"
                        alt="post image">
                </div>
            @endforeach
        </div>
    @else
        <p class="text-muted mt-3">No images for this post.</p>
    @endif

</div>

<a href="{{ route('posts.index') }}" class="btn btn-secondary">Back</a>

@endsection
