@extends('layout.App')

@section('title', 'Create Tag')

@section('content')

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show mx-auto mt-3"
         style="max-width: 500px;" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger mx-auto" style="max-width: 500px;">
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
<form method="POST" action="{{ route('tags.store') }}"
     
      class="p-3 border rounded-4 shadow-sm bg-light mx-auto"
      style="max-width: 500px;">

    @csrf
    <h6 class="mb-3 fw-semibold text-center">Create New Tag</h6>

    <!-- Tag Name -->
    <div class="mb-3">
        <label class="form-label fw-medium">Tag Name</label>

        <input type="text"
               name="name"
               class="form-control rounded-3 shadow-sm @error('name') is-invalid @enderror"
               placeholder="Enter tag name"
               value="{{ old('name') }}">
    </div>



    <!-- Submit -->
    <button type="submit"
            class="btn btn-primary w-100 rounded-3 shadow-sm">
        Create Tag
    </button>

</form>

@endsection