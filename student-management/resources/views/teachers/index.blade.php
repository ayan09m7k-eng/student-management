@extends('layouts.app')
@section('title', 'Teachers')
@section('heading', 'Teachers Management')
@section('content')
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h4 class="fw-bold">
                Teacher Records
            </h4>
            <p class="text-muted mb-0">
                View and manage registered teacher.
            </p>
        </div>
        <a href="{{ route('teachers.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-2"></i>
            Add Teachers
        </a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Teacher</th>
                    <th>Email</th>
                    <th>Course</th>
                </tr>
            </thead>
            <tbody>
                @forelse($teachers as $teacher)
                    <tr>
                        <td>
                            #{{ $teacher['id'] }}
                        </td>
                        <td class="fw-semibold">
                            {{ $teacher['name'] }}
                        </td>
                        <td>
                            {{ $teacher['email'] }}
                        </td>
                        <td>
                            <span class="badge text-bg-light">
                                {{ $teacher['course'] }}
                            </span>
                        </td>
                        <td>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-4">
                            No Teachers found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <!-- Statistics -->
        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="stat-card">
                    <small class="text-muted">
                        Total Teachers
                    </small>
                    <h3 class="fw-bold mt-2">
                        {{ $totalTeachers }}
                    </h3>

                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card">
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card">
                    <small class="text-muted">
                </div>
            </div>
        </div>
        <!-- Teacher Table -->
        <div class="content-card">
            <div class="d-flex justify-content-between
                                    align-items-center mb-3">
                <h5 class="fw-bold mb-0">
                    All Teachers
                </h5>
                <span class="badge text-bg-light">
                    {{ $totalTeachers }} Records
                </span>
            </div>
        </div>
    </div>
@endsection