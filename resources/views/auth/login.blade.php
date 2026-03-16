@extends('layouts.guest')

@section('title', 'Connexion')

@push('styles')
<style>
    body {
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #f0f2f7;
        position: relative;
        overflow: hidden;
    }

    .bg-blob {
        position: fixed;
        border-radius: 50%;
        background: #dde3f0;
        opacity: 0.5;
    }
    .blob-1 { width: 300px; height: 300px; top: -80px; left: -80px; }
    .blob-2 { width: 250px; height: 250px; bottom: -60px; right: -60px; }

    .login-card {
        background: white;
        border-radius: 20px;
        padding: 48px 44px;
        width: 100%;
        max-width: 420px;
        box-shadow: 0 8px 40px rgba(26,39,68,0.12);
        position: relative;
        z-index: 1;
    }

    .login-brand {
        text-align: center;
        margin-bottom: 32px;
    }

    .login-icon {
        width: 64px; height: 64px;
        background: #1a2744;
        border-radius: 18px;
        display: flex; align-items: center; justify-content: center;
        font-size: 32px;
        margin: 0 auto 16px;
    }

    .login-brand h1 {
        font-size: 22px;
        font-weight: 800;
        color: #1a2744;
        margin-bottom: 4px;
    }

    .login-brand p {
        font-size: 13px;
        color: #6b7a99;
    }

    .form-group {
        margin-bottom: 18px;
    }

    .form-group label {
        display: block;
        font-size: 14px;
        font-weight: 600;
        color: #1a2744;
        margin-bottom: 6px;
    }

    .form-input {
        width: 100%;
        padding: 11px 14px;
        border: 1.5px solid #dde3f0;
        border-radius: 10px;
        font-size: 14px;
        color: #1a2744;
        background: white;
        transition: border-color 0.15s;
        outline: none;
    }
    .form-input:focus { border-color: #3d6dd4; }

    .input-wrap {
        position: relative;
    }
    .input-wrap .form-input { padding-right: 44px; }

    .toggle-password {
        position: absolute;
        right: 12px; top: 50%;
        transform: translateY(-50%);
        background: none;
        border: none;
        cursor: pointer;
        font-size: 18px;
        color: #6b7a99;
    }

    .form-select {
        width: 100%;
        padding: 11px 14px;
        border: 1.5px solid #dde3f0;
        border-radius: 10px;
        font-size: 14px;
        color: #6b7a99;
        background: white;
        outline: none;
        cursor: pointer;
        appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%236b7a99' d='M6 8L1 3h10z'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 14px center;
    }
    .form-select:focus { border-color: #3d6dd4; }

    .error-alert {
        background: #fee2e2;
        border: 1px solid #fecaca;
        border-radius: 10px;
        padding: 12px 14px;
        font-size: 13px;
        color: #991b1b;
        margin-bottom: 18px;
    }

    .submit-btn {
        width: 100%;
        padding: 13px;
        background: #1a2744;
        color: white;
        border: none;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        cursor: pointer;
        transition: background 0.15s;
        margin-top: 6px;
    }
    .submit-btn:hover { background: #243352; }
    .submit-btn:disabled { opacity: 0.6; cursor: not-allowed; }

    .login-hint {
        text-align: center;
        font-size: 12px;
        color: #6b7a99;
        margin-top: 16px;
    }
</style>
@endpush

@section('content')

<div class="bg-blob blob-1"></div>
<div class="bg-blob blob-2"></div>

<div class="login-card">
    <div class="login-brand">
        <div class="login-icon">🎓</div>
        <h1>UniPortal</h1>
        <p>Système de gestion universitaire</p>
    </div>

    @if($errors->any())
        <div class="error-alert">
            @foreach($errors->all() as $error)
                {{ $error }}<br>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="form-group">
            <label for="email">Email</label>
            <input
                type="email"
                id="email"
                name="email"
                class="form-input"
                value="{{ old('email') }}"
                placeholder="ahmed.benali@univ.dz"
                required
                autofocus
            >
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <div class="input-wrap">
                <input
                    type="password"
                    id="password"
                    name="password"
                    class="form-input"
                    placeholder="••••••••••••"
                    required
                >
                <button type="button" class="toggle-password" onclick="togglePwd(this)">👁</button>
            </div>
        </div>

        <div class="form-group">
            <label for="role">Se connecter en tant que</label>
            <select name="role" id="role" class="form-select" required>
                <option value="" disabled selected>Sélectionnez votre rôle</option>
                <option value="student" {{ old('role') == 'student' ? 'selected' : '' }}>Étudiant</option>
                <option value="teacher" {{ old('role') == 'teacher' ? 'selected' : '' }}>Enseignant</option>
                <option value="department_head" {{ old('role') == 'department_head' ? 'selected' : '' }}>Chef de département</option>
            </select>
        </div>

        <button type="submit" class="submit-btn">Se connecter</button>
    </form>

    <p class="login-hint">Application démo — choisissez un rôle et connectez‑vous pour explorer</p>
</div>

@push('scripts')
<script>
function togglePwd(btn) {
    const input = btn.previousElementSibling;
    if (input.type === 'password') {
        input.type = 'text';
        btn.textContent = '🙈';
    } else {
        input.type = 'password';
        btn.textContent = '👁';
    }
}
</script>
@endpush

@endsection
