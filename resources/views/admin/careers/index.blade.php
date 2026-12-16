@extends('admin.layout')

@section('content')
<header>
  <h1>Career Experience</h1>
  <a href="{{ route('admin.careers.create') }}" class="btn">Add New Career</a>
</header>

<div class="card">
  <div class="table-responsive">
    <table>
      <thead>
        <tr>
          <th>Sort</th>
          <th>Company / Organization</th>
          <th>Position / Role</th>
          <th>Period</th>
          <th style="text-align: right;">Actions</th>
        </tr>
      </thead>
      <tbody>
        @foreach($careers as $career)
        <tr>
          <td>{{ $career->sort_order }}</td>
          <td><strong>{{ $career->company }}</strong></td>
          <td>{{ $career->position }}</td>
          <td>{{ $career->period }}</td>
          <td style="text-align: right; white-space: nowrap;">
            <a href="{{ route('admin.careers.edit', $career->id) }}" class="btn btn-secondary" style="padding: 4px 10px; font-size: 12px;">Edit</a>
            <form action="{{ route('admin.careers.destroy', $career->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure?');">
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
