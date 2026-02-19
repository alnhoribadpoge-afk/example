@extends('app')

@section('title', $student->name)

@section('content')
    <div class="card">
        <h2>{{ $student->name }}</h2>

        <div class="detail-view">
            <div class="detail-item">
                <span class="detail-label">ID:</span>
                <span>{{ $student->id }}</span>
            </div>

            <div class="detail-item">
                <span class="detail-label">Name:</span>
                <span>{{ $student->name }}</span>
            </div>

            <div class="detail-item">
                <span class="detail-label">Email:</span>
                <span>
                    <a href="mailto:{{ $student->email }}">{{ $student->email }}</a>
                </span>
            </div>

            <div class="detail-item">
                <span class="detail-label">Phone:</span>
                <span>{{ $student->phone ?? 'N/A' }}</span>
            </div>

            <div class="detail-item">
                <span class="detail-label">Date of Birth:</span>
                <span>{{ $student->date_of_birth ? $student->date_of_birth->format('M d, Y') : 'N/A' }}</span>
            </div>

            <div class="detail-item">
                <span class="detail-label">Address:</span>
                <span>{{ $student->address ?? 'N/A' }}</span>
            </div>

            <div class="detail-item">
                <span class="detail-label">Created:</span>
                <span>{{ $student->created_at->format('M d, Y h:i A') }}</span>
            </div>

            <div class="detail-item">
                <span class="detail-label">Updated:</span>
                <span>{{ $student->updated_at->format('M d, Y h:i A') }}</span>
            </div>
        </div>

        <div style="margin-top: 30px; display: flex; gap: 10px;">
            <a href="{{ route('students.edit', $student) }}" class="btn btn-primary">Edit</a>
            <form method="POST" action="{{ route('students.destroy', $student) }}" style="display: inline;">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this student?')">Delete</button>
            </form>
            <a href="{{ route('students.index') }}" class="btn btn-secondary">Back to List</a>
        </div>
    </div>
@endsection
