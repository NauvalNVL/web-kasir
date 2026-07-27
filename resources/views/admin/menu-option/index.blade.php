@extends('layouts.admin')

@section('title', 'Menu Option Management - NV Coffee POS')

@section('page-title', 'Menu Option Management')

@section('content')
<div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Menu Option Management</h2>
            <a href="{{ route('admin.menu-option.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Add New Menu Option
            </a>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="card">
            <div class="card-header">
                <form method="GET" action="{{ route('admin.menu-option.index') }}" class="d-flex">
                    <input type="text" name="search" class="form-control me-2" placeholder="Search menu option..." value="{{ $search }}">
                    <button type="submit" class="btn btn-secondary">
                        <i class="bi bi-search"></i>
                    </button>
                    @if ($search)
                        <a href="{{ route('admin.menu-option.index') }}" class="btn btn-outline-secondary ms-2">Clear</a>
                    @endif
                </form>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Nama</th>
                                <th>Harga</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($menuOptions as $menuOption)
                                <tr>
                                    <td>
                                        <strong>{{ $menuOption->name }}</strong>
                                    </td>
                                    <td>Rp {{ number_format($menuOption->price, 0, ',', '.') }}</td>
                                    <td>
                                        @if ($menuOption->is_active)
                                            <span class="badge bg-success">Active</span>
                                        @else
                                            <span class="badge bg-secondary">Inactive</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('admin.menu-option.show', $menuOption) }}" class="btn btn-sm btn-info" title="View">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                            <a href="{{ route('admin.menu-option.edit', $menuOption) }}" class="btn btn-sm btn-warning" title="Edit">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <form method="POST" action="{{ route('admin.menu-option.destroy', $menuOption) }}" style="display: inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this menu option?')" title="Delete">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-4">
                                        <p class="text-muted">No menu options found.</p>
                                        <a href="{{ route('admin.menu-option.create') }}" class="btn btn-primary">Create your first menu option</a>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($menuOptions->hasPages())
                    <div class="d-flex justify-content-center mt-4">
                        {{ $menuOptions->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection