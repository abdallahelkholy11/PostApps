@extends('layout.App')

@section('title', 'Edit post')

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

<<form method="POST"
      action="{{ route('update', $post->id) }}"
      enctype="multipart/form-data"
      class="p-3 border rounded-4 shadow-sm bg-light mx-auto"
      style="max-width: 500px;">

    @csrf
    @method('PUT')

    <h6 class="mb-3 fw-semibold text-center">Update Post</h6>

    <!-- Title -->
    <div class="mb-3">
        <label class="form-label fw-medium">Title</label>

        <input type="text"
               name="title"
               class="form-control rounded-3 shadow-sm"
               placeholder="Enter post title"
               value="{{ old('title', $post->title) }}"
               required>
    </div>

    <!-- Description -->
    <div class="mb-3">
        <label class="form-label fw-medium">Description</label>

        <textarea name="Description"
                  class="form-control rounded-3 shadow-sm"
                  rows="4"
                  placeholder="Write your post..."
                  required>{{ old('Description', $post->Description) }}</textarea>
    </div>

 <!-- user_id -->
<div class="mb-3">
    <label class="form-label fw-medium">Writer</label>

    <select name="user_id"
            class="form-select rounded-3 shadow-sm @error('user_id') is-invalid @enderror"
            required>

        <option value="">Select Writer</option>

        @foreach($users as $user)
            <option value="{{ $user->id }}"
                {{ old('user_id', $post->user_id) == $user->id ? 'selected' : '' }}>
                {{ $user->name }}
            </option>
        @endforeach

    </select>

    @error('user_id')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>


<select name="tags[]" multiple
        class="form-select rounded-3 shadow-sm @error('tags') is-invalid @enderror">

    <option value="" disabled>Select Tags</option>

    @foreach ($tags as $tag)
        <option value="{{ $tag->id }}"
            @selected($post->tags->contains($tag->id))>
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
        Update Post
    </button>

</form>

@endsection