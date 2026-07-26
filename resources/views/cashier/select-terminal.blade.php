@extends('layouts.cashier-layout')

@section('content')
<div class="container d-flex flex-column align-items-center justify-content-center min-vh-100">
    <div class="row w-100 justify-content-center">
        <div class="col-md-5">
            <div class="glass-card p-5 text-center">
                <div class="mb-4">
                    <i class="bi bi-shop text-primary" style="font-size: 4rem;"></i>
                    <h2 class="mt-3 fw-bold">NVCoffee POS</h2>
                    <p class="text-secondary">Silakan pilih Mesin Kasir / Terminal Anda untuk memulai shift</p>
                </div>

                @if($terminals->isEmpty())
                    <div class="alert alert-warning py-3 rounded-4 mb-4" role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>
                        Belum ada terminal aktif. Harap jalankan Seeder database terlebih dahulu!
                    </div>
                @else
                    <form action="{{ route('cashier.set_terminal') }}" method="POST">
                        @csrf
                        <div class="mb-4 text-start">
                            <label for="terminal_id" class="form-label text-secondary fw-semibold">Pilih Terminal</label>
                            <select name="terminal_id" id="terminal_id" class="form-select form-select-lg bg-dark text-white border-secondary rounded-3 py-3 px-4 shadow-none" required>
                                <option value="" disabled selected>-- Pilih Terminal Register --</option>
                                @foreach($terminals as $t)
                                    <option value="{{ $t->id }}">{{ $t->name }} ({{ $t->slug }})</option>
                                @endforeach
                            </select>
                            @error('terminal_id')
                                <div class="text-danger small mt-2">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-accent btn-lg w-100 py-3 rounded-3 fs-5">
                            <i class="bi bi-door-open me-2"></i> Buka Layar Kasir
                        </button>
                    </form>
                @endif
            </div>
            
            <div class="text-center mt-4 d-flex flex-column align-items-center gap-3">
                <form action="{{ route('logout') }}" method="POST" class="w-100" style="max-width: 420px;">
                    @csrf
                    <button type="submit" class="btn btn-outline-custom btn-lg w-100 py-3 rounded-3 fs-5">
                        <i class="bi bi-box-arrow-right me-2"></i> Logout
                    </button>
                </form>
                <p class="text-secondary small mb-0">NVCoffee System v1.0.0 &copy; {{ date('Y') }}</p>
            </div>
        </div>
    </div>
</div>
@endsection
