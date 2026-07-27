@extends('layout.App')

@section('title', 'Home')

@section('content')

<div class="container-fluid py-4">

    <div class="text-center mb-4">
        <h4>📌 Latest Posts</h4>
        <span class="text-muted small">Total: {{ $posts->count() }}</span>
    </div>

    <div class="d-flex flex-column gap-3">

        @foreach ($posts as $post)

            <div class="card shadow-sm border-0 rounded-3 mx-3">

                <div class="card-body py-3 px-4">

                    {{-- Header --}}
                    <div class="d-flex justify-content-between mb-2">
                        <small class="text-muted">#{{ $post->id }}</small>
                        <small class="text-muted">
                            {{ $post->created_at->format('Y-m-d') }}
                        </small>
                    </div>

                    {{-- Title --}}
                    <h5 class="fw-bold mb-2 text-center">
                        {{ $post->title }}
                    </h5>

                    {{-- Image --}}
<div class="text-center mb-3">
    <img src="{{ asset('storage/' . ($post->image ?? 'posts/default.png')) }}"
         alt="Post image"
         style="width: 50%; max-height: 300px; object-fit: cover;"
         class="rounded shadow-sm">
</div>

                    {{-- Description --}}
                    <p class="text-muted small text-center mb-3">
                        {{ Str::limit($post->description, 120) }}
                    </p>

                    {{-- Footer --}}
                    <div class="d-flex justify-content-between align-items-center">

                        <span class="small text-secondary text-nowrap">
                         👤 {{ $post->user->name }}
                                </span>

                        <a href="{{ route('showone', $post->id) }}"
                           class="btn btn-sm btn-primary">
                            View Post
                        </a>

                    </div>

                </div>

            </div>

        @endforeach

    </div>

    {{-- Pagination --}}
    <div class="d-flex justify-content-center mt-4">
        {{ $posts->links() }}
    </div>

</div>

@endsection