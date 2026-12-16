@extends('admin.layout')

@section('content')
<header>
  <h1>Technical Skills</h1>
  <a href="{{ route('admin.skills.create') }}" class="btn">Add Skill Category</a>
</header>

<div class="card">
  <div class="table-responsive">
    <table>
      <thead>
        <tr>
          <th>Sort</th>
          <th>Category</th>
          <th>Skills List</th>
          <th style="text-align: right;">Actions</th>
        </tr>
      </thead>
      <tbody>
        @foreach($skills as $skill)
        <tr>
          <td>{{ $skill->sort_order }}</td>
          <td><strong>{{ $skill->category }}</strong></td>
          <td>{{ $skill->skills_list }}</td>
          <td style="text-align: right; white-space: nowrap;">
            <a href="{{ route('admin.skills.edit', $skill->id) }}" class="btn btn-secondary" style="padding: 4px 10px; font-size: 12px;">Edit</a>
            <form action="{{ route('admin.skills.destroy', $skill->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure?');">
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
