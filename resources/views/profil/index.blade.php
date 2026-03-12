@extends('layouts.app')

@section('content')
<div class="page-header mb-4">
    <h2 class="fw-bold">Profil Mahasiswa</h2>
    <p class="text-muted">Informasi data diri dan akademik Anda.</p>
</div>

<div class="row">
    <div class="col-lg-4 mb-4">
        <div class="card shadow-sm border-0 text-center p-4">
            <div class="position-relative d-inline-block mx-auto mb-3">
                <img id="profile-img" src="https://ui-avatars.com/api/?name=Mahasiswa&background=2563eb&color=fff&size=128" alt="Profile" class="rounded-circle shadow-sm" style="width: 150px; height: 150px; object-fit: cover;">
                <button class="btn btn-primary btn-sm position-absolute bottom-0 end-0 rounded-circle" style="width: 32px; height: 32px; padding: 0;">
                    <i class="fas fa-camera" style="font-size: 0.8rem;"></i>
                </button>
            </div>
            <h4 class="fw-bold mb-1" id="display-name">Loading...</h4>
            <p class="text-muted mb-3" id="display-nim">NIM: -</p>
            <div class="badge bg-soft-primary text-primary px-3 py-2 mb-3" id="display-status">Mahasiswa Aktif</div>
            <hr>
            <div class="text-start">
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted small">Angkatan</span>
                    <span class="fw-medium small" id="display-angkatan">-</span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted small">Semester</span>
                    <span class="fw-medium small" id="display-semester">-</span>
                </div>
                <div class="d-flex justify-content-between">
                    <span class="text-muted small">IPK Terakhir</span>
                    <span class="fw-medium small text-success">3.75</span>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card shadow-sm border-0 p-4">
            <h5 class="fw-bold mb-4"><i class="fas fa-edit me-2 text-primary"></i>Edit Informasi Profil</h5>
            <form id="profile-form">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-600">Nama Lengkap</label>
                        <input type="text" id="name" class="form-control" placeholder="Masukkan nama lengkap">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-600">Email</label>
                        <input type="email" id="email" class="form-control" placeholder="Masukkan email">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-600">NIM</label>
                        <input type="text" id="nim" class="form-control" readonly>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-600">Jurusan</label>
                        <input type="text" id="department" class="form-control" placeholder="Masukkan jurusan">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-600">Fakultas</label>
                        <input type="text" id="faculty" class="form-control" placeholder="Masukkan fakultas">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-600">Semester</label>
                        <input type="number" id="semester" class="form-control" placeholder="Masukkan semester saat ini">
                    </div>
                </div>
                <div class="d-grid mt-4">
                    <button type="submit" class="btn btn-primary py-2 fw-bold">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    async function fetchProfile() {
        try {
            const res = await axios.get('/api/profile');
            const d = res.data;
            
            document.getElementById('name').value = d.name || '';
            document.getElementById('email').value = d.email || '';
            document.getElementById('nim').value = d.nim || '';
            document.getElementById('department').value = d.department || '';
            document.getElementById('faculty').value = d.faculty || '';
            document.getElementById('semester').value = d.semester || '';
            
            document.getElementById('display-name').textContent = d.name || 'Anonymous';
            document.getElementById('display-nim').textContent = 'NIM: ' + (d.nim || '-');
            document.getElementById('display-angkatan').textContent = d.angkatan || '-';
            document.getElementById('display-semester').textContent = d.semester || '-';
            
            if (d.photo) {
                document.getElementById('profile-img').src = d.photo;
            } else {
                document.getElementById('profile-img').src = `https://ui-avatars.com/api/?name=${encodeURIComponent(d.name)}&background=2563eb&color=fff&size=128`;
            }
        } catch (e) {
            console.error(e);
        }
    }

    document.getElementById('profile-form').addEventListener('submit', async (e) => {
        e.preventDefault();
        const data = {
            name: document.getElementById('name').value,
            email: document.getElementById('email').value,
            department: document.getElementById('department').value,
            faculty: document.getElementById('faculty').value,
            semester: document.getElementById('semester').value
        };
        try {
            await axios.put('/api/profile', data);
            alert('Profil berhasil diperbarui!');
            fetchProfile();
        } catch (e) {
            alert('Gagal memperbarui profil: ' + (e.response?.data?.message || 'Error Unknown'));
        }
    });

    fetchProfile();
</script>
@endsection
