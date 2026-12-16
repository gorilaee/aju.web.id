@extends('admin.layout')

@section('content')
<header>
  <h1>Edit Blog Post</h1>
</header>

<div class="card">
  <form action="{{ route('admin.blogs.update', $blog->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="form-group">
      <label>Title</label>
      <input type="text" name="title" value="{{ old('title', $blog->title) }}" required>
    </div>

    <div class="form-group">
      <label>Excerpt / Summary</label>
      <textarea name="excerpt" rows="2">{{ old('excerpt', $blog->excerpt) }}</textarea>
    </div>

    <div class="form-group">
      <label>Content</label>
      <textarea name="content" rows="8" required>{{ old('content', $blog->content) }}</textarea>
    </div>

    <div class="form-group" style="display: flex; align-items: center; gap: 10px;">
      <input type="checkbox" name="is_published" id="is_published" value="1" {{ old('is_published', $blog->is_published) ? 'checked' : '' }} style="width: auto;">
      <label for="is_published" style="margin-bottom: 0; cursor: pointer;">Published</label>
    </div>

    <button type="submit" class="btn">Update Post</button>
    <a href="{{ route('admin.blogs.index') }}" class="btn btn-secondary" style="margin-left: 10px;">Cancel</a>
  </form>
</div>
@endsection
