@extends('admin.layout')

@section('content')
<header>
  <h1>Edit Education Record</h1>
</header>

<div class="card">
  <form action="{{ route('admin.education.update', $education->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="form-group">
      <label>Institution Name</label>
      <input type="text" name="institution" value="{{ old('institution', $education->institution) }}" required>
    </div>

    <div class="form-group">
      <label>Degree / Major</label>
      <input type="text" name="degree" value="{{ old('degree', $education->degree) }}" required>
    </div>

    <div class="form-group">
      <label>Graduation Date (e.g. August 2005)</label>
      <input type="text" name="graduation_date" value="{{ old('graduation_date', $education->graduation_date) }}" required>
    </div>

    <div class="form-group">
      <label>GPA / IPK</label>
      <input type="text" name="gpa" value="{{ old('gpa', $education->gpa) }}">
    </div>

    <div class="form-group">
      <label>Thesis / Project Title</label>
      <input type="text" name="thesis_title" value="{{ old('thesis_title', $education->thesis_title) }}">
    </div>

    <div class="form-group">
      <label>Thesis Description</label>
      <textarea name="thesis_description" rows="4">{{ old('thesis_description', $education->thesis_description) }}</textarea>
    </div>

    <div class="form-group">
      <label>Sort Order (numeric)</label>
      <input type="number" name="sort_order" value="{{ old('sort_order', $education->sort_order) }}">
    </div>

    <button type="submit" class="btn">Update Education</button>
    <a href="{{ route('admin.education.index') }}" class="btn btn-secondary" style="margin-left: 10px;">Cancel</a>
  </form>
</div>
@endsection
