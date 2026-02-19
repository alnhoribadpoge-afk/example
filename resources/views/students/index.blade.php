@extends('app')

@section('title', 'All Students')

@section('content')
    <div class="card">
        <h2>All Students</h2>

        <div class="search-box">
            <form method="GET" action="{{ route('students.index') }}" style="display: flex; gap: 10px; width: 100%;">
                <input type="text" name="search" placeholder="Search by name or email..." value="{{ $search }}">
                <button type="submit" class="btn btn-primary">Search</button>
                @if ($search)
                    <a href="{{ route('students.index') }}" class="btn btn-secondary">Clear</a>
                @endif
            </form>
        </div>

        @if ($students->count() > 0)
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Date of Birth</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($students as $student)
                        <tr>
                            <td>{{ $student->id }}</td>
                            <td>{{ $student->name }}</td>
                            <td>{{ $student->email }}</td>
                            <td>{{ $student->phone ?? 'N/A' }}</td>
                            <td>{{ $student->date_of_birth ? $student->date_of_birth->format('Y-m-d') : 'N/A' }}</td>
                            <td>
                                <div class="actions">
                                    <a href="{{ route('students.show', $student) }}" class="btn btn-primary">View</a>
                                    <a href="{{ route('students.edit', $student) }}" class="btn btn-secondary">Edit</a>
                                    <form method="POST" action="{{ route('students.destroy', $student) }}" style="display: inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="pagination">
                {{ $students->links('pagination::bootstrap-4') }}
            </div>
        @else
            <p>No students found. <a href="{{ route('students.create') }}">Add your first student</a></p>
        @endif
    </div>
@endsection
