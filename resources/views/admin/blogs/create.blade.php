@extends('admin.layout')

@section('content')
<header>
  <h1>New Blog Post</h1>
</header>

<div class="card">
  <form action="{{ route('admin.blogs.store') }}" method="POST">
    @csrf

    <div class="form-group">
      <label>Title</label>
      <input type="text" name="title" value="{{ old('title') }}" required>
    </div>

    <div class="form-group">
      <label>Excerpt / Summary</label>
      <textarea name="excerpt" rows="2">{{ old('excerpt') }}</textarea>
    </div>

    <div class="form-group">
      <label>Content</label>
      <textarea name="content" rows="8" required>{{ old('content') }}</textarea>
    </div>

    <div class="form-group" style="display: flex; align-items: center; gap: 10px;">
      <input type="checkbox" name="is_published" id="is_published" value="1" {{ old('is_published') ? 'checked' : '' }} style="width: auto;">
      <label for="is_published" style="margin-bottom: 0; cursor: pointer;">Publish immediately</label>
    </div>

    <button type="submit" class="btn">Create Post</button>
    <a href="{{ route('admin.blogs.index') }}" class="btn btn-secondary" style="margin-left: 10px;">Cancel</a>
  </form>
</div>
@endsection
