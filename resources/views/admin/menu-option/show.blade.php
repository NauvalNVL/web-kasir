@extends('layouts.admin')

@section('title', 'Menu Option Details - NV Coffee POS')

@section('page-title', 'Menu Option Details')

@section('content')
<div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Menu Option Details</h2>
            <div>
                <a href="{{ route('admin.menu-option.edit', $menuOption) }}" class="btn btn-warning me-2">
                    <i class="bi bi-pencil"></i> Edit
                </a>
                <a href="{{ route('admin.menu-option.index') }}" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Back to List
                </a>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Menu Option Information</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-bordered">
                            <tr>
                                <th width="30%">Nama</th>
                                <td>{{ $menuOption->name }}</td>
                            </tr>
                            <tr>
                                <th>Harga</th>
                                <td>Rp {{ number_format($menuOption->price, 0, ',', '.') }}</td>
                            </tr>
                            <tr>
                                <th>Status</th>
                                <td>
                                    @if ($menuOption->is_active)
                                        <span class="badge bg-success">Active</span>
                                    @else
                                        <span class="badge bg-secondary">Inactive</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th>Sort Order</th>
                                <td>{{ $menuOption->sort_order }}</td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-bordered">
                            <tr>
                                <th width="30%">Type</th>
                                <td>{{ ucfirst(str_replace('_', ' ', $menuOption->type)) }}</td>
                            </tr>
                            <tr>
                                <th>Required</th>
                                <td>
                                    @if ($menuOption->is_required)
                                        <span class="badge bg-primary">Yes</span>
                                    @else
                                        <span class="badge bg-secondary">No</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th>Created At</th>
                                <td>{{ $menuOption->created_at->format('d M Y H:i') }}</td>
                            </tr>
                            <tr>
                                <th>Updated At</th>
                                <td>{{ $menuOption->updated_at->format('d M Y H:i') }}</td>
                            </tr>
                        </table>
                    </div>
                </div>

                @if ($menuOption->menu)
                    <div class="mt-4">
                        <h5>Associated Menu</h5>
                        <a href="{{ route('admin.menu.show', $menuOption->menu) }}" class="btn btn-outline-primary">
                            <i class="bi bi-link"></i> {{ $menuOption->menu->name }}
                        </a>
                    </div>
                @endif
            </div>
        </div>

        <div class="mt-4">
            <form method="POST" action="{{ route('admin.menu-option.destroy', $menuOption) }}" onsubmit="return confirm('Are you sure you want to delete this menu option?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">
                    <i class="bi bi-trash"></i> Delete Menu Option
                </button>
            </form>
        </div>
    </div>
@endsection