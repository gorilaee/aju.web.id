@extends('admin.layout')

@section('content')
<header>
  <h1>Add Technical Skill Category</h1>
</header>

<div class="card">
  <form action="{{ route('admin.skills.store') }}" method="POST">
    @csrf

    <div class="form-group">
      <label>Category Name</label>
      <input type="text" name="category" value="{{ old('category') }}" required>
    </div>

    <div class="form-group">
      <label>Skills List (comma-separated)</label>
      <textarea name="skills_list" rows="3" required>{{ old('skills_list') }}</textarea>
    </div>

    <div class="form-group">
      <label>Sort Order (numeric)</label>
      <input type="number" name="sort_order" value="{{ old('sort_order', 1) }}">
    </div>

    <button type="submit" class="btn">Create Skill</button>
    <a href="{{ route('admin.skills.index') }}" class="btn btn-secondary" style="margin-left: 10px;">Cancel</a>
  </form>
</div>
@endsection
