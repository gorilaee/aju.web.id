@extends('admin.layout')

@section('content')
<header>
  <h1>Admin Dashboard</h1>
  <span>Welcome back, <strong>{{ auth()->user()->name }}</strong></span>
</header>

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 30px;">
  <div class="card" style="text-align: center;">
    <div style="font-size: 32px; font-weight: 700; color: #58a6ff;">{{ $careerCount }}</div>
    <div style="color: #8b949e; margin-top: 5px;">Career Milestones</div>
  </div>
  <div class="card" style="text-align: center;">
    <div style="font-size: 32px; font-weight: 700; color: #3fb950;">{{ $skillCount }}</div>
    <div style="color: #8b949e; margin-top: 5px;">Skill Categories</div>
  </div>
  <div class="card" style="text-align: center;">
    <div style="font-size: 32px; font-weight: 700; color: #d29922;">{{ $blogCount }}</div>
    <div style="color: #8b949e; margin-top: 5px;">Blog Posts</div>
  </div>
</div>

<div class="card">
  <h2>Quick Management Overview</h2>
  <p>Use the sidebar menu to update your personal bio, education background, career experience timeline, technical skills, and publish or edit blog articles instantly.</p>
  <p style="margin-bottom: 0;">
    <a href="{{ route('admin.profile.edit') }}" class="btn">Edit Profile Bio</a>
    <a href="{{ route('admin.careers.index') }}" class="btn btn-secondary" style="margin-left: 10px;">Manage Careers</a>
    <a href="{{ route('admin.blogs.index') }}" class="btn btn-secondary" style="margin-left: 10px;">Manage Blog Posts</a>
  </p>
</div>
@endsection
