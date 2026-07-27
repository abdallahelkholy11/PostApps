
@extends('layout.App')

@section('title', 'All Tags')

@section('content')

<div class="container mt-4">

    {{-- Update Success Message --}}
    @if(session('update_success'))
        <div class="alert alert-info alert-dismissible fade show" role="alert">
            {{ session('update_success') }}

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert">
            </button>
        </div>
    @endif

    {{-- Delete Success Message --}}
    @if(session('delete_success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('delete_success') }}

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert">
            </button>
        </div>
    @endif

    <h1 class="mb-4">All Tags</h1>


@can('create',App\Models\Tag::class)
    

    <a class="btn btn-primary mb-3" href="{{ route('tags.create') }}">
        + Add Tag
    </a>
@endcan
    <table class="table table-bordered table-striped">

        <thead>
            <tr>
                <th>id</th>
                <th>Name</th>
                <th>Posts</th>
                <th>Edit</th>
                <th>Delete</th>
            </tr>
        </thead>

        <tbody>

            @foreach ($tags as $tag)

                <tr>

                    <td>{{ $tag->id }}</td>
                    <td>{{ $tag->name }}</td>
<td>
    @foreach ($tag->posts as $post)
        <span class="badge bg-secondary">
            {{ $post->title }}
            
        </span>
    @endforeach
</td>

                 

                    <td>
                        <a href="{{ route('tags.edit', $tag->id) }}"
                           class="btn btn-warning btn-sm">
                            Edit
                        </a>
                    </td>

                    <td>
                        <form action="{{ route('tags.destroy', $tag->id) }}"
                              method="POST"
                              onsubmit="return confirm('Are you sure you want to delete this Tag?')">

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

   

</div>

@endsection