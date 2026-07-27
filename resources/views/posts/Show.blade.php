@extends('layout.App')

@section('title', 'Home')

@section('content')

<div class="container mt-4">

    <h4 class="mb-3">Welcome To HomePage</h4>

    @foreach ($posts as $post)

        <div class="card mb-3 shadow-sm border-0">

            <div class="card-header py-1 small d-flex justify-content-between bg-light">
                <span>#{{ $post->id }}</span>
                <span class="text-muted">{{ $post->created_at }}</span>
            </div>

            <div class="card-body py-2">

                <h6 class="card-title mb-1">
                    Title is: {{ $post->title }}
                </h6>

                <p class="card-text small mb-1">
                    Content is: {{ $post->Description }}
                </p>

                <small class="text-muted d-block mb-2">
                    user_id is: {{ $post->user->name }}
                </small>

                <a href="{{ route('showone', $post->id) }}" class="btn btn-sm btn-primary">
                    Show Post
                </a>

            </div>
        </div>

    @endforeach

</div>

@endsection