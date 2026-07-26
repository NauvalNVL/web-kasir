<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu Details - NV Coffee POS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="{{ route('admin.dashboard') }}">NV Coffee POS - Admin</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('admin.dashboard') }}">
                            <i class="bi bi-speedometer2 me-1"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('admin.menu.index') }}">
                            <i class="bi bi-cup-hot me-1"></i> Menu
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('admin.users.index') }}">
                            <i class="bi bi-people me-1"></i> Users
                        </a>
                    </li>
                </ul>
                <div class="navbar-nav">
                    <span class="navbar-text me-3">Welcome, {{ auth()->user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}" class="d-flex">
                        @csrf
                        <button type="submit" class="btn btn-outline-light btn-sm">Logout</button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Menu Details: {{ $menu->name }}</h2>
            <a href="{{ route('admin.menu.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Back to List
            </a>
        </div>

        <div class="row">
            <div class="col-md-4">
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Menu Image</h5>
                    </div>
                    <div class="card-body text-center">
                        @if ($menu->image)
                            <img src="{{ asset('storage/' . $menu->image) }}" alt="{{ $menu->name }}" 
                                 class="img-fluid rounded" style="max-height: 300px;">
                        @else
                            <div class="bg-secondary d-flex align-items-center justify-content-center" 
                                 style="height: 300px;">
                                <i class="bi bi-image text-white fs-1"></i>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="col-md-8">
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Menu Information</h5>
                    </div>
                    <div class="card-body">
                        <table class="table">
                            <tr>
                                <th width="30%">Name</th>
                                <td>{{ $menu->name }}</td>
                            </tr>
                            <tr>
                                <th>Slug</th>
                                <td><code>{{ $menu->slug }}</code></td>
                            </tr>
                            <tr>
                                <th>Category</th>
                                <td>{{ $menu->category->name ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Description</th>
                                <td>{{ $menu->description ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Price</th>
                                <td class="text-success fw-bold">Rp {{ number_format($menu->price, 0, ',', '.') }}</td>
                            </tr>
                            <tr>
                                <th>Cost</th>
                                <td>Rp {{ number_format($menu->cost ?? 0, 0, ',', '.') }}</td>
                            </tr>
                            <tr>
                                <th>Stock</th>
                                <td>
                                    <span class="badge {{ $menu->stock <= $menu->low_stock_threshold ? 'bg-danger' : 'bg-success' }}">
                                        {{ $menu->stock }}
                                    </span>
                                    <small class="text-muted">(Low stock threshold: {{ $menu->low_stock_threshold }})</small>
                                </td>
                            </tr>
                            <tr>
                                <th>Sort Order</th>
                                <td>{{ $menu->sort_order }}</td>
                            </tr>
                            <tr>
                                <th>Status</th>
                                <td>
                                    @if ($menu->is_active)
                                        <span class="badge bg-success">Active</span>
                                    @else
                                        <span class="badge bg-secondary">Inactive</span>
                                    @endif
                                    @if ($menu->is_available)
                                        <span class="badge bg-info">Available</span>
                                    @else
                                        <span class="badge bg-warning">Unavailable</span>
                                    @endif
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>

                @if ($menu->options && $menu->options->count() > 0)
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="mb-0">Menu Options ({{ $menu->options->count() }})</h5>
                        </div>
                        <div class="card-body">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Option Name</th>
                                        <th>Type</th>
                                        <th>Price</th>
                                        <th>Required</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($menu->options as $option)
                                        <tr>
                                            <td>{{ $option->name }}</td>
                                            <td>
                                                <span class="badge bg-secondary">{{ $option->type }}</span>
                                            </td>
                                            <td>Rp {{ number_format($option->price, 0, ',', '.') }}</td>
                                            <td>
                                                @if ($option->is_required)
                                                    <i class="bi bi-check-circle-fill text-success"></i>
                                                @else
                                                    <i class="bi bi-x-circle text-muted"></i>
                                                @endif
                                            </td>
                                            <td>
                                                @if ($option->is_active)
                                                    <span class="badge bg-success">Active</span>
                                                @else
                                                    <span class="badge bg-secondary">Inactive</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endif

                <div class="card">
                    <div class="card-body">
                        <div class="d-flex gap-2">
                            <a href="{{ route('admin.menu.edit', $menu) }}" class="btn btn-warning">
                                <i class="bi bi-pencil"></i> Edit
                            </a>
                            <form method="POST" action="{{ route('admin.menu.destroy', $menu) }}" style="display: inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this menu?')">
                                    <i class="bi bi-trash"></i> Delete
                                </button>
                            </form>
                            <a href="{{ route('admin.menu.index') }}" class="btn btn-secondary">
                                <i class="bi bi-list"></i> Back to List
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
