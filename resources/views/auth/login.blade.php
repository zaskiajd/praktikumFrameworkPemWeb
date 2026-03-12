@extends('layouts.auth')

@section('title', 'Login')

@section('content')
<div class="auth-form">
    <h2>Login Akun</h2>
    <form id="login-form">
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" id="email" class="form-control" placeholder="Masukkan email" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" id="password" class="form-control" placeholder="Masukkan password" required>
        </div>
        <button type="submit" class="btn btn-auth">Masuk</button>
        <div id="error-message" class="alert alert-danger d-none mt-3" style="background: rgba(220, 53, 69, 0.2); border: none; color: #fff;"></div>
    </form>
    <div class="auth-footer">
        <p>Belum punya akun? <a href="/register">Daftar Sekarang</a></p>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.getElementById('login-form').addEventListener('submit', async (e) => {
        e.preventDefault();
        const email = document.getElementById('email').value;
        const password = document.getElementById('password').value;
        const errorMessage = document.getElementById('error-message');
        const submitBtn = e.target.querySelector('button[type="submit"]');

        submitBtn.disabled = true;
        submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Memproses...';
        errorMessage.classList.add('d-none');

        try {
            const response = await axios.post('/api/auth/login', { email, password });
            localStorage.setItem('token', response.data.access_token);
            window.location.href = '/dashboard';
        } catch (error) {
            errorMessage.textContent = 'Login gagal: ' + (error.response?.data?.error || 'Email atau password salah');
            errorMessage.classList.remove('d-none');
            submitBtn.disabled = false;
            submitBtn.innerHTML = 'Masuk';
        }
    });
</script>
@endsection
