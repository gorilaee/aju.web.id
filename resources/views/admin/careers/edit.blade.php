@extends('admin.layout')

@section('content')
<header>
  <h1>Edit Career Experience</h1>
</header>

<div class="card">
  <form action="{{ route('admin.careers.update', $career->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="form-group">
      <label>Company / Organization</label>
      <input type="text" name="company" value="{{ old('company', $career->company) }}" required>
    </div>

    <div class="form-group">
      <label>Position / Role</label>
      <input type="text" name="position" value="{{ old('position', $career->position) }}" required>
    </div>

    <div class="form-group">
      <label>Period (e.g. 2015–Present)</label>
      <input type="text" name="period" value="{{ old('period', $career->period) }}" required>
    </div>

    <div class="form-group">
      <label>Responsibilities & Details</label>
      <textarea name="responsibilities" rows="4">{{ old('responsibilities', $career->responsibilities) }}</textarea>
    </div>

    <div class="form-group">
      <label>Tools / Gear Used</label>
      <input type="text" name="tools" value="{{ old('tools', $career->tools) }}">
    </div>

    <div class="form-group">
      <label>Sort Order (numeric)</label>
      <input type="number" name="sort_order" value="{{ old('sort_order', $career->sort_order) }}">
    </div>

    <button type="submit" class="btn">Update Career</button>
    <a href="{{ route('admin.careers.index') }}" class="btn btn-secondary" style="margin-left: 10px;">Cancel</a>
  </form>
</div>
@endsection
