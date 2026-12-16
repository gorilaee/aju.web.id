@extends('admin.layout')

@section('content')
<header>
  <h1>Edit Profile Bio</h1>
</header>

<div class="card">
  <form action="{{ route('admin.profile.update') }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="form-group">
      <label>Full Name</label>
      <input type="text" name="full_name" value="{{ old('full_name', $profile->full_name) }}" required>
    </div>

    <div class="form-group">
      <label>Birth Info / Location</label>
      <input type="text" name="birth_info" value="{{ old('birth_info', $profile->birth_info) }}">
    </div>

    <div class="form-group">
      <label>Address</label>
      <input type="text" name="address" value="{{ old('address', $profile->address) }}">
    </div>

    <div class="form-group">
      <label>Phone</label>
      <input type="text" name="phone" value="{{ old('phone', $profile->phone) }}">
    </div>

    <div class="form-group">
      <label>Email</label>
      <input type="email" name="email" value="{{ old('email', $profile->email) }}">
    </div>

    <div class="form-group">
      <label>Profile Avatar Image (Local Upload)</label>
      @if($profile->avatar)
        <div style="margin-bottom: 10px;">
          <img src="{{ asset($profile->avatar) }}" alt="Avatar" style="width: 80px; height: 80px; border-radius: 50%; object-fit: cover; border: 2px solid #30363d;">
        </div>
      @endif
      <input type="file" name="avatar" accept="image/*" style="background: transparent; border: none; padding: 0; color: #c9d1d9;">
      <small style="display: block; color: #8b949e; margin-top: 4px;">Upload a local image (PNG, JPG, WebP). It will be saved locally in public/uploads/profile/.</small>
    </div>

    <div class="form-group">
      <label>Professional Summary</label>
      <textarea name="summary" rows="5" required>{{ old('summary', $profile->summary) }}</textarea>
    </div>

    <button type="submit" class="btn">Save Changes</button>
  </form>
</div>
@endsection
