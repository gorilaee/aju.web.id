@extends('admin.layout')

@section('content')
<header>
  <h1>Blog Posts</h1>
  <a href="{{ route('admin.blogs.create') }}" class="btn">New Blog Post</a>
</header>

<div class="card">
  <div class="table-responsive">
    <table>
      <thead>
        <tr>
          <th>Title</th>
          <th>Status</th>
          <th>Published At</th>
          <th style="text-align: right;">Actions</th>
        </tr>
      </thead>
      <tbody>
        @foreach($posts as $post)
        <tr>
          <td><strong>{{ $post->title }}</strong></td>
          <td>
            @if($post->is_published)
              <span style="color: #3fb950;">Published</span>
            @else
              <span style="color: #d29922;">Draft</span>
            @endif
          </td>
          <td>{{ $post->published_at ? $post->published_at->format('d M Y, H:i') : '-' }}</td>
          <td style="text-align: right; white-space: nowrap;">
            <a href="{{ route('admin.blogs.edit', $post->id) }}" class="btn btn-secondary" style="padding: 4px 10px; font-size: 12px;">Edit</a>
            <form action="{{ route('admin.blogs.destroy', $post->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure?');">
              @csrf
              @method('DELETE')
              <button type="submit" class="btn btn-danger" style="padding: 4px 10px; font-size: 12px;">Delete</button>
            </form>
          </td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>
@endsection
