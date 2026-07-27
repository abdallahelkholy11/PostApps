@extends('front.layout.app')

@section('content')

<!-- Page Header -->
<header class="masthead" style="background-image: url('{{ asset('front/assets/img/home-bg.jpg') }}')">
    <div class="container position-relative px-4 px-lg-5">
        <div class="row gx-4 gx-lg-5 justify-content-center">
            <div class="col-md-10 col-lg-8 col-xl-7">

                <div class="site-heading">
                    <h1>Clean Blog </h1>
                    <span class="subheading">A Blog Theme by Start Bootstrap</span>

                    <!-- Search -->
                    <form class="d-flex me-3 mt-3"
                        role="search"
                        action="{{ route('front.search') }}"
                        method="GET">

                        <input class="form-control me-2"
                            type="search"
                            name="search"
                            placeholder="Search">

                        <button class="btn btn-primary" type="submit">
                            Search
                        </button>
                    </form>

                </div>

            </div>
        </div>
    </div>
</header>

<!-- Main Content -->
<div class="container px-4 px-lg-5">
    <div class="row gx-4 gx-lg-5 justify-content-center">
        <div class="col-md-10 col-lg-8 col-xl-7">

            @foreach ($posts as $post)
            <div class="post-preview">

                <h2 class="post-title">
                    {{ $post->title }}
                </h2>

                <h4 class="post-subtitle">
                    {{ Str::limit($post->Description, 100) }}
                </h4>

                <img src="{{ $post->imageURL() }}" width="80" height="80" alt="Post image">

                <p class="post-meta">
                    Posted by {{ $post->user->name }}
                    on {{ $post->created_at->format('Y-m-d') }}
                </p>

            </div>

            <hr class="my-4" />
            @endforeach

            <div class="d-flex justify-content-center mt-4">
                {{ $posts->links() }}
            </div>

        </div>
    </div>
</div>

@endsection