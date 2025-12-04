@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-center align-items-center vh-100">
    <div class="card shadow p-4" style="width:350px">
        <h3 class="text-center mb-3">Daftar Akun</h3>
        
        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <form method="POST" action="{{ route('register.post') }}" id="registerForm">
            @csrf
            <div class="mb-3">
                <label>Username</label>
                <input type="text" name="username" class="form-control" value="{{ old('username') }}" required>
            </div>
            <div class="mb-3">
                <label>Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <button class="btn btn-success w-100">Daftar</button>
            <p class="mt-3 text-center">Sudah punya akun? <a href="{{ route('login') }}">Login</a></p>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
// Validasi client-side
document.getElementById("registerForm").addEventListener("submit", function(e) {
    const user = document.querySelector("input[name='username']").value.trim();
    const pass = document.querySelector("input[name='password']").value.trim();
    
    if (!user || !pass) {
        e.preventDefault();
        alert("Harap isi username dan password!");
        return;
    }
    
    if (user.length < 3) {
        e.preventDefault();
        alert("Username minimal 3 karakter!");
        return;
    }
    
    if (pass.length < 6) {
        e.preventDefault();
        alert("Password minimal 6 karakter!");
        return;
    }
});
</script>
@endsection