@extends('admin.layout')

@section('content')
<header>
  <h1>Add Education Record</h1>
</header>

<div class="card">
  <form action="{{ route('admin.education.store') }}" method="POST">
    @csrf

    <div class="form-group">
      <label>Institution Name</label>
      <input type="text" name="institution" value="{{ old('institution') }}" required>
    </div>

    <div class="form-group">
      <label>Degree / Major</label>
      <input type="text" name="degree" value="{{ old('degree') }}" required>
    </div>

    <div class="form-group">
      <label>Graduation Date (e.g. August 2005)</label>
      <input type="text" name="graduation_date" value="{{ old('graduation_date') }}" required>
    </div>

    <div class="form-group">
      <label>GPA / IPK</label>
      <input type="text" name="gpa" value="{{ old('gpa') }}">
    </div>

    <div class="form-group">
      <label>Thesis / Project Title</label>
      <input type="text" name="thesis_title" value="{{ old('thesis_title') }}">
    </div>

    <div class="form-group">
      <label>Thesis Description</label>
      <textarea name="thesis_description" rows="4">{{ old('thesis_description') }}</textarea>
    </div>

    <div class="form-group">
      <label>Sort Order (numeric)</label>
      <input type="number" name="sort_order" value="{{ old('sort_order', 1) }}">
    </div>

    <button type="submit" class="btn">Create Education</button>
    <a href="{{ route('admin.education.index') }}" class="btn btn-secondary" style="margin-left: 10px;">Cancel</a>
  </form>
</div>
@endsection
