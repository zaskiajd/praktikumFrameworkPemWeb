@extends('layouts.auth')

@section('title', 'Register')

@section('content')
<div class="auth-form">
    <h2>Daftar Akun</h2>
    <form id="register-form">
        <div class="mb-3">
            <label class="form-label">Nama Lengkap</label>
            <input type="text" id="name" class="form-control" placeholder="Masukkan nama" required>
        </div>
        <div class="mb-3">
            <label class="form-label">NIM</label>
            <input type="text" id="nim" class="form-control" placeholder="Masukkan NIM" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" id="email" class="form-control" placeholder="Masukkan email" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Jurusan</label>
            <select id="department" class="form-select" required>
                <option value="">Pilih Jurusan</option>
                <option value="Teknik Informatika">Teknik Informatika</option>
                <option value="Sistem Informasi">Sistem Informasi</option>
                <option value="Teknik Elektro">Teknik Elektro</option>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" id="password" class="form-control" placeholder="Masukkan password" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Konfirmasi Password</label>
            <input type="password" id="password_confirmation" class="form-control" placeholder="Ulangi password" required>
        </div>
        <button type="submit" class="btn btn-auth">Daftar</button>
        <div id="error-message" class="alert alert-danger d-none mt-3" style="background: rgba(220, 53, 69, 0.2); border: none; color: #fff;"></div>
    </form>
    <div class="auth-footer">
        <p>Sudah punya akun? <a href="/login">Login Sini</a></p>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.getElementById('register-form').addEventListener('submit', async (e) => {
        e.preventDefault();
        const name = document.getElementById('name').value;
        const nim = document.getElementById('nim').value;
        const email = document.getElementById('email').value;
        const department = document.getElementById('department').value;
        const password = document.getElementById('password').value;
        const password_confirmation = document.getElementById('password_confirmation').value;
        const errorMessage = document.getElementById('error-message');
        const submitBtn = e.target.querySelector('button[type="submit"]');

        submitBtn.disabled = true;
        submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Mendaftar...';
        errorMessage.classList.add('d-none');

        try {
            const response = await axios.post('/api/auth/register', { 
                name, nim, email, department, password, password_confirmation
            });
            localStorage.setItem('token', response.data.access_token);
            window.location.href = '/dashboard';
        } catch (error) {
            errorMessage.textContent = 'Registrasi gagal: ' + (JSON.stringify(error.response?.data) || 'Unknown error');
            errorMessage.classList.remove('d-none');
            submitBtn.disabled = false;
            submitBtn.innerHTML = 'Daftar';
        }
    });
</script>
@endsection
