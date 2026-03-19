@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-md-8 mx-auto">
                <div class="card">
                    <div class="card-header d-flex justify-content-between">
                        <h4>Employee Details</h4>
                        <a href="{{ route('employees.index') }}" class="btn btn-secondary">Back to List</a>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <p><strong>Full Name:</strong> {{ $employee->full_name }}</p>
                                <p><strong>Email:</strong> {{ $employee->email }}</p>
                                <p><strong>Phone:</strong> {{ $employee->phone ?? 'N/A' }}</p>
                                <p><strong>Date of Birth:</strong> {{ $employee->date_of_birth->format('M d, Y') }}</p>
                            </div>
                            <div class="col-md-6">
                                <p><strong>Position:</strong> {{ $employee->position }}</p>
                                <p><strong>Department:</strong> {{ $employee->department }}</p>
                                <p><strong>Salary:</strong> ${{ number_format($employee->salary, 2) }}</p>
                                <p><strong>Created:</strong> {{ $employee->created_at->format('M d, Y') }}</p>
                            </div>
                        </div>
                        @if($employee->address)
                            <hr>
                            <p><strong>Address:</strong></p>
                            <p>{{ $employee->address }}</p>
                        @endif
                    </div>
                    <div class="card-footer">
                        <a href="{{ route('employees.edit', $employee) }}" class="btn btn-warning">Edit</a>
                        <a href="{{ route('employees.index') }}" class="btn btn-secondary">Back</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection