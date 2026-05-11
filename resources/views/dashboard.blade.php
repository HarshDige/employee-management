@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="text-secondary fw-bold">Dashboard</h4>
</div>

<div class="row">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm rounded-4 text-center p-4" style="background: linear-gradient(135deg, #f6f8fd 0%, #f1f6f9 100%);">
            <div class="card-body">
                <div class="mb-3">
                    <i class="fas fa-users fa-3x text-primary" style="opacity: 0.8;"></i>
                </div>
                <h5 class="text-muted fw-semibold">Total Employees</h5>
                <h2 class="display-4 fw-bold text-dark">{{ $totalEmployees }}</h2>
            </div>
        </div>
    </div>
</div>
@endsection
