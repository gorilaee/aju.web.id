@extends('admin.layout')

@section('content')
<header>
  <h1>Add Career Experience</h1>
</header>

<div class="card">
  <form action="{{ route('admin.careers.store') }}" method="POST">
    @csrf

    <div class="form-group">
      <label>Company / Organization</label>
      <input type="text" name="company" value="{{ old('company') }}" required>
    </div>

    <div class="form-group">
      <label>Position / Role</label>
      <input type="text" name="position" value="{{ old('position') }}" required>
    </div>

    <div class="form-group">
      <label>Period (e.g. 2015–Present)</label>
      <input type="text" name="period" value="{{ old('period') }}" required>
    </div>

    <div class="form-group">
      <label>Responsibilities & Details</label>
      <textarea name="responsibilities" rows="4">{{ old('responsibilities') }}</textarea>
    </div>

    <div class="form-group">
      <label>Tools / Gear Used</label>
      <input type="text" name="tools" value="{{ old('tools') }}">
    </div>

    <div class="form-group">
      <label>Sort Order (numeric)</label>
      <input type="number" name="sort_order" value="{{ old('sort_order', 1) }}">
    </div>

    <button type="submit" class="btn">Create Career</button>
    <a href="{{ route('admin.careers.index') }}" class="btn btn-secondary" style="margin-left: 10px;">Cancel</a>
  </form>
</div>
@endsection
