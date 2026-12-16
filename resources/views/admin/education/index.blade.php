@extends('admin.layout')

@section('content')
<header>
  <h1>Education & Thesis</h1>
  <a href="{{ route('admin.education.create') }}" class="btn">Add Education</a>
</header>

<div class="card">
  <div class="table-responsive">
    <table>
      <thead>
        <tr>
          <th>Sort</th>
          <th>Institution</th>
          <th>Degree / Major</th>
          <th>Graduation</th>
          <th style="text-align: right;">Actions</th>
        </tr>
      </thead>
      <tbody>
        @foreach($educations as $edu)
        <tr>
          <td>{{ $edu->sort_order }}</td>
          <td><strong>{{ $edu->institution }}</strong></td>
          <td>{{ $edu->degree }}</td>
          <td>{{ $edu->graduation_date }}</td>
          <td style="text-align: right; white-space: nowrap;">
            <a href="{{ route('admin.education.edit', $edu->id) }}" class="btn btn-secondary" style="padding: 4px 10px; font-size: 12px;">Edit</a>
            <form action="{{ route('admin.education.destroy', $edu->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure?');">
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
