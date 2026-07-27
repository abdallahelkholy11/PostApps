@extends('layout.App')

@section('title', 'Single Post')

@section('content')

<div class="container mt-4">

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
                Description is: {{ $post->Description }}
            </p>

            <small class="text-muted d-block mb-2">
                user_id is: {{ $post->user_id }}
            </small>

        </div>
    </div>

</div>

@endsection