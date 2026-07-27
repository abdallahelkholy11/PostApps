<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'Default Home')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg bg-body-tertiary">

    <div class="container-fluid">

        <a class="navbar-brand" href="{{ route('front.index') }}">
            Main Page
        </a>

        <button class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarSupportedContent">

            <span class="navbar-toggler-icon"></span>

        </button>

        <div class="collapse navbar-collapse" id="navbarSupportedContent">

            <!-- Left Links -->
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">

  
                <li class="nav-item">
                    <a class="nav-link active" href="{{ route('front.index') }}">
                        Home
                    </a>
                </li>
@auth
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('index') }}">
                        Posts
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('users.index') }}">
                        Users
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('tags.index') }}">
                        Tags
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('settings.edit') }}">
                        Settings
                    </a>
                </li>
@endauth

            </ul>

            <!-- Search -->
            <form class="d-flex me-3"
                  role="search"
                  action="{{ route('front.search') }}"
                  method="GET">

                <input class="form-control me-2"
                       type="search"
                       name="search"
                       placeholder="Search">

                <button class="btn btn-outline-success" type="submit">
                    Search
                </button>

            </form>

            <!-- Auth -->
            <ul class="navbar-nav">

                @guest

                    @if (Route::has('login'))
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('login') }}">
                                Login
                            </a>
                        </li>
                    @endif

                    @if (Route::has('register'))
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('register') }}">
                                Register
                            </a>
                        </li>
                    @endif

                @else

                    <li class="nav-item dropdown">

                        <a id="navbarDropdown"
                           class="nav-link dropdown-toggle"
                           href="#"
                           role="button"
                           data-bs-toggle="dropdown">

                            {{ Auth::user()->name }}

                        </a>

                        <div class="dropdown-menu dropdown-menu-end">

                            <a class="dropdown-item"
                               href="{{ route('logout') }}"
                               onclick="event.preventDefault();
                               document.getElementById('logout-form').submit();">

                                Logout

                            </a>

                            <form id="logout-form"
                                  action="{{ route('logout') }}"
                                  method="POST"
                                  class="d-none">

                                @csrf

                            </form>

                        </div>

                    </li>

                @endguest

            </ul>

        </div>

    </div>

</nav>

<!-- Main Content -->
<div class="container mt-4">

    @yield('content')

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>