@extends("layouts.root")

@section("title" , "Posts")

@section("content")

<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4 p-3">

    <form action="{{ route('logout') }}" method="POST" class="me-3">
        @csrf
        <button class="btn btn-outline-light">Logout</button>
    </form>

    @can('viewAny', App\Models\User::class)
        <a href="{{ route('users.index') }}" class="btn btn-primary">
            Manage Users
        </a>
    @endcan

</nav>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Posts</h2>

    <a href="{{ route('posts.create') }}" class="btn btn-success">
        + Add Post
    </a>
</div>

<div class="card shadow-sm p-3">

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Title</th>
                <th>Publisher</th>
                <th width="200">Actions</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($posts as $post)
                <tr>
                    <td>{{ $post->id }}</td>
                    <td>{{ $post->title }}</td>
                    <td>{{ $post->user->name }}</td>

                    <td>
                        <a href="{{ route('posts.show', $post) }}" class="btn btn-sm btn-info">Show</a>
                        <a href="{{ route('posts.edit', $post) }}" class="btn btn-sm btn-warning">Edit</a>

                        <form action="{{ route('posts.destroy', $post) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger"
                                    onclick="return confirm('Delete this post?')">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>

            @empty
                <tr>
                    <td colspan="4" class="text-center">There is no data to show</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</div>

@endsection
