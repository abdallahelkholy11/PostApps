@extends('layout.App')

@section('title', 'Edit User')

@section('content')

@if(session('update_success'))
    <div class="alert alert-info alert-dismissible fade show mx-auto mt-3"
         style="max-width: 500px;"
         role="alert">

        {{ session('update_success') }}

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
      action="{{ route('users.update', $user->id) }}"
      class="p-4 border rounded-4 shadow-sm bg-light mx-auto"
      style="max-width: 500px;">

    @csrf
    @method('PUT')

    <h4 class="mb-4 text-center fw-bold">
        Update User
    </h4>

    <!-- Name -->
    <div class="mb-3">
        <label class="form-label fw-medium">Name</label>

        <input type="text"
               name="name"
               class="form-control rounded-3 @error('name') is-invalid @enderror"
               value="{{ old('name', $user->name) }}">

        @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- Email -->
    <div class="mb-3">
        <label class="form-label fw-medium">Email</label>

        <input type="email"
               name="email"
               class="form-control rounded-3 @error('email') is-invalid @enderror"
               value="{{ old('email', $user->email) }}">

        @error('email')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- Password (NEW) -->
    <div class="mb-3">
        <label class="form-label fw-medium">Password</label>

        <input type="password"
               name="password"
               class="form-control rounded-3 @error('password') is-invalid @enderror"
               placeholder="Leave empty if you don't want to change it">

        @error('password')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

   <div class="mb-4">
    <label class="form-label fw-medium">Type</label>

   <select name="type"
        class="form-select rounded-3 @error('type') is-invalid @enderror">

    <option value="">Choose Type</option>

    <option value="Admin"
        @selected(old('type', $user->type) == 'Admin')>
        Admin
    </option>

    <option value="User"
        @selected(old('type', $user->type) == 'User')>
        User
    </option>

</select>

    @error('type')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

        @error('type')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- Submit -->
    <button type="submit"
            class="btn btn-primary w-100 rounded-3 shadow-sm">
        Update User
    </button>

</form>

@endsection