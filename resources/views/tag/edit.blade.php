@extends('layout.App')

@section('title', 'Edit Tag')

@section('content')

@if(session('update_success'))
    <div class="alert alert-info alert-dismissible fade show" role="alert">
        {{ session('update_success') }}

        <button type="button"
                class="btn-close"
                data-bs-dismiss="alert">
        </button>
    </div>
@endif

<form method="POST"
      action="{{ route('tags.update', $tag->id) }}"
      class="p-3 border rounded-4 shadow-sm bg-light mx-auto"
      style="max-width: 500px;">

    @csrf
    @method('PUT')

    <h6 class="mb-3 fw-semibold text-center">Update Tag</h6>

    <!-- Name -->
    <div class="mb-3">
        <label class="form-label fw-medium">Name</label>

        <input type="text"
               name="name"
               class="form-control rounded-3 shadow-sm"
               placeholder="Enter New Tag Name"
               value="{{ old('name', $tag->name) }}"
               required>
    </div>

   

    @error('name')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

    <!-- Edit -->
    <button type="submit"
            class="btn btn-primary w-100 rounded-3 shadow-sm">
        Edit Tag
    </button>

</form>

@endsection