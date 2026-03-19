@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Employees ({{ $employees->total() }})</h2>
        <a href="{{ route('employees.create') }}" class="btn btn-primary">➕ Add Employee</a>
    </div>

    <div class="table-responsive">
        <table class="table table-striped table-hover">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Position</th>
                    <th>Department</th>
                    <th>Salary</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($employees as $employee)
                    <tr>
                        <td>{{ $employee->id }}</td>
                        <td><strong>{{ $employee->full_name }}</strong></td>
                        <td>{{ $employee->email }}</td>
                        <td>{{ $employee->position }}</td>
                        <td><span class="badge bg-secondary">{{ $employee->department }}</span></td>
                        <td>${{ number_format($employee->salary, 2) }}</td>
                        <td>
                            <a href="{{ route('employees.show', $employee) }}" class="btn btn-info btn-sm">👁️</a>
                            <a href="{{ route('employees.edit', $employee) }}" class="btn btn-warning btn-sm">✏️</a>
                            <form method="POST" action="{{ route('employees.destroy', $employee) }}" class="d-inline"
                                onsubmit="return confirm('Delete {{ $employee->full_name }}?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-danger btn-sm">🗑️</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-4">📭 No employees found</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $employees->links() }}
@endsection