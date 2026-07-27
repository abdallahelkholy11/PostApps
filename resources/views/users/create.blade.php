@extends('layout.App')

@section('title', 'Create User')

@section('content')

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show mx-auto mt-3"
         style="max-width: 500px;"
         role="alert">

        {{ session('success') }}

        <button type="button"
                class="btn-close"
                data-bs-dismiss="alert">
        </button>
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger mx-auto"
         style="max-width: 500px;">

        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form method="POST"
      action="{{ route('users.store') }}"
      class="p-4 border rounded-4 shadow-sm bg-light mx-auto"
      style="max-width: 500px;">

    @csrf

    <h4 class="mb-4 text-center fw-bold">
        Create New User
    </h4>

    <!-- Name -->
    <div class="mb-3">
        <label class="form-label fw-medium">
            Name
        </label>

        <input type="text"
               name="name"
               class="form-control rounded-3 @error('name') is-invalid @enderror"
               placeholder="Enter User Name"
               value="{{ old('name') }}">

        @error('name')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror
    </div>

    <!-- Email -->
<div class="mb-3">
    <label class="form-label fw-medium">
        Email
    </label>

    <input type="email"
           name="email"
           class="form-control rounded-3 @error('email') is-invalid @enderror"
           placeholder="Enter User Email"
           value="{{ old('email') }}">

    @error('email')
        <div class="invalid-feedback">
            {{ $message }}
        </div>
    @enderror
</div>

<!-- Password -->
<div class="mb-3">
    <label class="form-label fw-medium">
        Password
    </label>

    <input type="password"
           name="password"
           class="form-control rounded-3 @error('password') is-invalid @enderror"
           placeholder="Enter User Password">

    @error('password')
        <div class="invalid-feedback">
            {{ $message }}
        </div>
    @enderror
</div>

    <!-- Type -->
    <div class="mb-4">
        <label class="form-label fw-medium">
            Type
        </label>

        <select name="type"
                class="form-select rounded-3 @error('type') is-invalid @enderror">

            <option value="">Choose Type</option>

            <option value="Admin"
                {{ old('type') == 'Admin' ? 'selected' : '' }}>
                Admin
            </option>

            <option value="User"
                {{ old('type') == 'User' ? 'selected' : '' }}>
                User
            </option>
        </select>

        @error('type')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror
    </div>

    <!-- Submit -->
    <button type="submit"
            class="btn btn-primary w-100 rounded-3 shadow-sm">
        Create User
    </button>

</form>

@endsection