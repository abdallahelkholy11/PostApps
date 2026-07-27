@extends('layout.App')
@section('title', 'All User')

@section('content')

<div class="container mt-4">

@if(session('update_success'))

    <div class="alert alert-info alert-dismissible fade show"
         role="alert">

        {{ session('update_success') }}

        <button type="button"
                class="btn-close"
                data-bs-dismiss="alert">
        </button>

    </div>

@endif


    {{-- Success Message --}}
    @if(session('delete_success'))

        <div class="alert alert-success alert-dismissible fade show"
             role="alert">

            {{ session('delete_success') }}

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert">
            </button>

        </div>

    @endif

    <h1 class="mb-4">All Users</h1>

    <a class="btn btn-primary mb-3" href="{{ route('users.create') }}">
        + Add user
    </a>

    <table class="table table-bordered table-striped">

        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Type</th>
                <th>Posts</th>
                <th>Edit</th>
                <th>Delete</th>
            </tr>
        </thead>

        <tbody>

            @foreach ($users as $user)

            <tr>

                <td>{{ $user->id }}</td>
                <td>{{ $user->name }}</td>
                <td>{{ $user->email }}</td>
                <td>{{ $user->type}}</td> 


                        <td>
                    <a href="{{ route('posts', $user->id) }}"
                       class="btn btn-warning btn-sm">
                        Posts
                    </a>
                </td>
 
                              <td>
                    <a href="{{ route('users.edit', $user->id) }}"
                       class="btn btn-warning btn-sm">
                        Edit
                    </a>
                </td>

                <td>

                    <form action="{{ route('users.destroy', $user->id) }}"
                          method="POST"
                          onsubmit="return confirm('Are you sure you want to delete this user?')">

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
        </div>

{{ $users->links()}}
</div>
@endsection