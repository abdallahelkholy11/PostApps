@extends('layout.App')

@section('title', 'All Posts For User -'. $user->name)
@section('content')

<div class="container mt-4">

    {{-- Update Success Message --}}
    @if(session('update_success'))
        <div class="alert alert-info alert-dismissible fade show" role="alert">
            {{ session('update_success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Delete Success Message --}}
    @if(session('delete_success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('delete_success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
<h4 class="mb-4">
    All 
    <a href="{{ route('users.edit', $user->id) }}" class="text-decoration-none">
        {{ $user->name }}
    </a>
    Posts
</h4>

    <table class="table table-bordered table-striped">

        <thead>
            <tr>
                <th>ID</th>
                <th>Title</th>
                <th>Description</th>
                <th>Writer</th>
                <th>Edit</th>
                <th>Delete</th>
            </tr>
        </thead>

        <tbody>

            @foreach ($posts as $post)
            <tr>

                <td>{{ $post->id }}</td>
                <td>{{ $post->title }}</td>
                <td>{{ $post->Description }}</td>
                <td>{{ $post->user->name }}</td>

                <td>
                    <a href="{{ route('edit', $post->id) }}"
                       class="btn btn-warning btn-sm">
                        Edit
                    </a>
                </td>

                <td>
                    <form action="{{ route('delete', $post->id) }}"
                          method="POST"
                          onsubmit="return confirm('Are you sure you want to delete this post?')">

                        @csrf
                        @method('DELETE')

                        <button type="submit"
                                class="btn btn-danger btn-sm">
                            Delete
                        </button>

                    </form>
                </td>

            </tr>
            @endforeach

        </tbody>

    </table>

  

@endsection