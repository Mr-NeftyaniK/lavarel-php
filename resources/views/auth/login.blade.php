@extends('layouts.app')

@section('title', 'Вход')

@section('content')
<div class="row justify-content-center py-lg-3">
    <div class="col-md-5 col-lg-4">
        <div class="card shadow-lg" style="border: 1px solid rgba(255,255,255,0.10); background: rgba(255,255,255,0.055);">
            <div class="card-header py-4" style="background: rgba(0,0,0,0.35); border-bottom: 1px solid rgba(255,255,255,0.08);">
                <div class="d-flex align-items-center justify-content-between gap-3">
                    <div>
                        <div class="text-uppercase small fw-bold" style="letter-spacing: 0.18em; color: rgba(255,255,255,0.68);">Black Needle</div>
                        <h4 class="mb-0 mt-2">Вход</h4>
                        <div class="small" style="color: rgba(255,255,255,0.62);">Доступ к CRM тату-студии</div>
                    </div>
                    <div class="d-flex align-items-center justify-content-center rounded-circle" style="width: 44px; height: 44px; background: rgba(255,39,72,0.16); border: 1px solid rgba(255,39,72,0.30);">
                        <i class="bi bi-pen" style="color: rgba(255,255,255,0.92);"></i>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control @error('email') is-invalid @enderror"
                               id="email" name="email" value="{{ old('email') }}" required autofocus
                               placeholder="you@example.com">
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Пароль</label>
                        <input type="password" class="form-control @error('password') is-invalid @enderror"
                               id="password" name="password" required placeholder="••••••••">
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4 form-check">
                        <input type="checkbox" class="form-check-input" id="remember" name="remember">
                        <label class="form-check-label" for="remember">Запомнить меня</label>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 py-2">Войти</button>
                </form>

                <div class="mt-4 p-3 rounded" style="background: rgba(255,255,255,0.04); border: 1px dashed rgba(255,255,255,0.14);">
                    <div class="text-uppercase small fw-bold mb-2" style="letter-spacing: 0.18em; color: rgba(255,255,255,0.70);">
                        Тестовые аккаунты
                    </div>
                    <span class="text-muted">admin@gmail.com</span> · <span class="text-muted">manager@gmail.com</span> · <span class="text-muted">master@gmail.com</span> · <span class="text-muted">user@gmail.com</span><br>
                    Пароль для всех: <code>123456</code>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
