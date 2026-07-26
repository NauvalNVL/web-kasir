<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Menu - NV Coffee POS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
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
            <h2>Create New Menu</h2>
            <a href="{{ route('admin.menu.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Back to List
            </a>
        </div>

        <div class="card">
            <div class="card-body">
                <form method="POST" action="{{ route('admin.menu.store') }}" enctype="multipart/form-data" id="menu-form">
                    @csrf
                    @include('admin.menu._form', ['menu' => new \App\Models\Menu()])
                    
                    <div class="row mt-4">
                        <div class="col-md-12">
                            <button type="submit" class="btn btn-primary" id="save-btn">
                                <i class="bi bi-save"></i> Save Menu
                            </button>
                            <a href="{{ route('admin.menu.index') }}" class="btn btn-secondary">
                                <i class="bi bi-x-circle"></i> Cancel
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        const menuForm = document.getElementById('menu-form');
        const saveBtn = document.getElementById('save-btn');

        menuForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';
            console.log('CSRF Token:', csrfToken);
            
            if (!csrfToken) {
                Swal.fire({
                    icon: 'error',
                    title: 'CSRF Token Missing',
                    text: 'Token keamanan tidak ditemukan. Silakan refresh halaman.',
                    confirmButtonText: 'OK',
                });
                saveBtn.disabled = false;
                saveBtn.innerHTML = '<i class="bi bi-save"></i> Save Menu';
                return;
            }
            
            const formData = new FormData(menuForm);
            
            // Debug: log form data
            console.log('FormData entries:');
            for (let [key, value] of formData.entries()) {
                if (value instanceof File) {
                    console.log('  ' + key + ': [File] ' + value.name + ' (' + value.size + ' bytes, ' + value.type + ')');
                } else {
                    console.log('  ' + key + ': ' + value);
                }
            }
            
            saveBtn.disabled = true;
            saveBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Saving...';

            const xhr = new XMLHttpRequest();
            xhr.open('POST', menuForm.action, true);
            xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
            xhr.setRequestHeader('X-CSRF-TOKEN', document.querySelector('meta[name="csrf-token"]').content);
            xhr.setRequestHeader('Accept', 'application/json');

            xhr.onload = function() {
                saveBtn.disabled = false;
                saveBtn.innerHTML = '<i class="bi bi-save"></i> Save Menu';

                const contentType = xhr.getResponseHeader('content-type');
                console.log('Response status:', xhr.status);
                console.log('Response content-type:', contentType);
                console.log('Response body:', xhr.responseText.substring(0, 500));

                let data = null;

                if (contentType && contentType.includes('application/json')) {
                    try {
                        data = JSON.parse(xhr.responseText);
                    } catch (e) {
                        data = { success: false, message: 'Server mengembalikan data tidak valid.' };
                    }
                } else {
                    data = { success: false, message: 'Server mengembalikan data tidak valid. (Status: ' + xhr.status + ', Content-Type: ' + contentType + ')' };
                }

                if (xhr.status >= 200 && xhr.status < 300 && data && data.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: data.message || 'Menu berhasil dibuat.',
                        timer: 1500,
                        showConfirmButton: false,
                    }).then(() => {
                        window.location.href = '{{ route('admin.menu.index') }}';
                    });
                } else {
                    let errorMessage = (data && data.message) || 'Gagal menyimpan menu. (Status: ' + xhr.status + ')';
                    let errorsHtml = '';

                    if (data && data.errors) {
                        errorsHtml = '<ul class="text-start">' + Object.values(data.errors).flat().map(err => `<li>${err}</li>`).join('') + '</ul>';
                    }

                    // Show response snippet for debugging
                    let responseSnippet = '';
                    if (!contentType || !contentType.includes('application/json')) {
                        responseSnippet = '<hr><small class="text-muted">Response: ' + xhr.responseText.substring(0, 200).replace(/</g, '&lt;') + '</small>';
                    }

                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal!',
                        html: errorMessage + '<br>' + errorsHtml + responseSnippet,
                        confirmButtonText: 'OK',
                    });
                }
            };

            xhr.onerror = function() {
                saveBtn.disabled = false;
                saveBtn.innerHTML = '<i class="bi bi-save"></i> Save Menu';
                console.error('Save menu network error:', xhr.status, xhr.statusText);
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Terjadi kesalahan koneksi. Status: ' + xhr.status + ' ' + xhr.statusText,
                    confirmButtonText: 'OK',
                });
            };

            xhr.ontimeout = function() {
                saveBtn.disabled = false;
                saveBtn.innerHTML = '<i class="bi bi-save"></i> Save Menu';
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Permintaan timeout. Silakan coba lagi.',
                    confirmButtonText: 'OK',
                });
            };

            xhr.timeout = 60000;
            xhr.send(formData);
        });
    </script>
</body>
</html>
