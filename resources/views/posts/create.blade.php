@extends('layout.App')

@section('title', 'Create Posts')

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
<form method="POST" action="{{ route('store') }}" enctype="multipart/form-data"
     
      class="p-3 border rounded-4 shadow-sm bg-light mx-auto"
      style="max-width: 500px;">

    @csrf
    <h6 class="mb-3 fw-semibold text-center">Create New Post</h6>

    <!-- Post Title -->
    <div class="mb-3">
        <label class="form-label fw-medium">Post Title</label>

        <input type="text"
               name="title"
               class="form-control rounded-3 shadow-sm @error('title') is-invalid @enderror"
               placeholder="Enter post title"
               value="{{ old('title') }}">
    </div>

   <!-- Post Description -->
<div class="mb-3">
    <label class="form-label fw-medium">Post Description</label>

    <textarea name="Description"
              rows="4"
              class="form-control rounded-3 shadow-sm @error('Description') is-invalid @enderror"
              placeholder="Enter post description">{{ old('Description') }}</textarea>
</div>

   <!-- user_id -->
<div class="mb-3">
    <label class="form-label fw-medium">Writer</label>

    <select name="user_id"
            class="form-select rounded-3 shadow-sm @error('user_id') is-invalid @enderror">

        <option value="">Select Writer</option>

        @foreach ($users as $user)
            <option value="{{ $user->id }}"
                {{ old('user_id') == $user->id ? 'selected' : '' }}>
                {{ $user->name }}
            </option>
        @endforeach

    </select>

    @error('user_id')
        <div class="invalid-feedback">
            {{ $message }}
        </div>
    @enderror
</div>





<select name="tags[]" multiple
        class="form-select rounded-3 shadow-sm @error('tags') is-invalid @enderror">

    <option value="" disabled>Select Tags</option>

    @foreach ($tags as $tag)
        <option value="{{ $tag->id }}">
            {{ $tag->name }}
        </option>
    @endforeach

</select>



<div>
 <label class="form-label fw-medium">Image</label>
    <input type="file" name="image">

</div>
    


    <!-- Submit -->
    <button type="submit"
            class="btn btn-primary w-100 rounded-3 shadow-sm">
        Publish Post
    </button>

</form>

@endsection