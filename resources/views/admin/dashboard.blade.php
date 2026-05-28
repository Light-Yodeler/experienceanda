@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
<div class="page-header">
    <h2><i class="fas fa-tachometer-alt mr-2"></i>Dashboard Admin</h2>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item active">Dashboard</li>
        </ol>
    </nav>
</div>

<!-- Stat Cards -->
<div class="row mb-4">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card h-100">
            <div class="stat-card d-flex justify-content-between align-items-center" style="border-left-color: #4e73df;">
                <div>
                    <div class="stat-label text-primary">Total Users</div>
                    <div class="stat-value">{{ $stats['total_users'] }}</div>
                </div>
                <i class="fas fa-users stat-icon text-primary"></i>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card h-100">
            <div class="stat-card d-flex justify-content-between align-items-center" style="border-left-color: #1cc88a;">
                <div>
                    <div class="stat-label text-success">Total Roles</div>
                    <div class="stat-value">{{ $stats['total_roles'] }}</div>
                </div>
                <i class="fas fa-user-tag stat-icon text-success"></i>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card h-100">
            <div class="stat-card d-flex justify-content-between align-items-center" style="border-left-color: #36b9cc;">
                <div>
                    <div class="stat-label text-info">Total Permissions</div>
                    <div class="stat-value">{{ $stats['total_permissions'] }}</div>
                </div>
                <i class="fas fa-key stat-icon text-info"></i>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card h-100">
            <div class="stat-card d-flex justify-content-between align-items-center" style="border-left-color: #e74a3b;">
                <div>
                    <div class="stat-label text-danger">Admin Users</div>
                    <div class="stat-value">{{ $stats['admin_count'] }}</div>
                </div>
                <i class="fas fa-user-shield stat-icon text-danger"></i>
            </div>
        </div>
    </div>
</div>

<!-- Quick Links -->
<div class="row">
    <div class="col-md-4 mb-4">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-users mr-1"></i> Manajemen Users
            </div>
            <div class="card-body">
                <p class="text-muted small">Kelola semua user, buat user baru, edit data, ubah password, dan assign role.</p>
                <a href="{{ route('admin.users.index') }}" class="btn btn-primary btn-sm">
                    <i class="fas fa-arrow-right mr-1"></i> Kelola Users
                </a>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-4">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-user-tag mr-1"></i> Manajemen Roles
            </div>
            <div class="card-body">
                <p class="text-muted small">Buat dan kelola role, assign permissions ke setiap role untuk kontrol akses.</p>
                <a href="{{ route('admin.roles.index') }}" class="btn btn-success btn-sm">
                    <i class="fas fa-arrow-right mr-1"></i> Kelola Roles
                </a>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-4">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-key mr-1"></i> Manajemen Permissions
            </div>
            <div class="card-body">
                <p class="text-muted small">Buat dan kelola permission yang bisa di-assign ke role untuk fitur tertentu.</p>
                <a href="{{ route('admin.permissions.index') }}" class="btn btn-info btn-sm">
                    <i class="fas fa-arrow-right mr-1"></i> Kelola Permissions
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
