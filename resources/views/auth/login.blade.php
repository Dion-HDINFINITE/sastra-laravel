@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-center align-items-center vh-100">
    <div class="card shadow p-4" style="width:350px">
        <h3 class="text-center mb-3">Login</h3>
        
        @if($errors->any())
            <div class="alert alert-danger">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login.post') }}" id="loginForm">
            @csrf
            <div class="mb-3">
                <label>Username</label>
                <input type="text" name="username" class="form-control" value="{{ old('username') }}" required>
            </div>
            <div class="mb-3">
                <label>Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <div class="mb-3 form-check">
                <input type="checkbox" class="form-check-input" name="remember" id="remember">
                <label class="form-check-label" for="remember">Remember Me</label>
            </div>
            <button class="btn btn-primary w-100">Login</button>
            <p class="mt-3 text-center">Belum punya akun? <a href="{{ route('register') }}">Daftar</a></p>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
// Validasi client-side
document.getElementById("loginForm").addEventListener("submit", function(e) {
    const user = document.querySelector("input[name='username']").value.trim();
    const pass = document.querySelector("input[name='password']").value.trim();
    
    if (!user || !pass) {
        e.preventDefault();
        alert("Harap isi semua kolom sebelum login!");
    }
});
</script>
@endsection