@extends('layouts.admin')

@section('title', 'Create Menu - NV Coffee POS')

@section('page-title', 'Create New Menu')

@section('content')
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
@endsection

@section('scripts')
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
@endsection
