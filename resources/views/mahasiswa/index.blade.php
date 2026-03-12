@extends('layouts.app')

@section('content')
<div class="page-header">
    <h2 class="fw-bold">Manajemen Mahasiswa</h2>
    <p class="text-muted">Kelola data mahasiswa aktif di universitas.</p>
</div>

<div class="card shadow-sm p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="m-0"><i class="fas fa-users me-2"></i>Daftar Mahasiswa</h4>
        <button class="btn btn-primary px-4" onclick="showAddModal()">
            <i class="fas fa-user-plus me-1"></i> Tambah Mahasiswa
        </button>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>NIM</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Jurusan</th>
                    <th>Angkatan</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody id="mhs-list"></tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="mhsModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="modalTitle">Tambah Mahasiswa</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <form id="mhs-form">
                    <input type="hidden" id="mhs-id">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">NIM</label>
                            <input type="text" id="nim" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Angkatan</label>
                            <input type="number" id="angkatan" class="form-control" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Nama Lengkap</label>
                        <input type="text" id="name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Email</label>
                        <input type="email" id="email" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Jurusan</label>
                        <select id="department" class="form-select" required>
                            <option value="Teknik Informatika">Teknik Informatika</option>
                            <option value="Sistem Informasi">Sistem Informasi</option>
                            <option value="Teknik Elektro">Teknik Elektro</option>
                        </select>
                    </div>
                    <div class="d-grid mt-4">
                        <button type="submit" class="btn btn-primary py-2">Simpan Data</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    const mhsModal = new bootstrap.Modal(document.getElementById('mhsModal'));
    const mhsList = document.getElementById('mhs-list');
    const mhsForm = document.getElementById('mhs-form');

    async function fetchMhs() {
        const res = await axios.get('/api/mahasiswas');
        mhsList.innerHTML = '';
        res.data.forEach(item => {
            mhsList.innerHTML += `
                <tr>
                    <td class="fw-bold">${item.nim}</td>
                    <td>${item.name}</td>
                    <td>${item.email}</td>
                    <td><span class="badge bg-light text-dark">${item.department}</span></td>
                    <td>${item.angkatan}</td>
                    <td class="text-center">
                        <button class="btn btn-sm btn-outline-warning" onclick="editMhs(${item.id})"><i class="fas fa-edit"></i></button>
                        <button class="btn btn-sm btn-outline-danger" onclick="deleteMhs(${item.id})"><i class="fas fa-trash"></i></button>
                    </td>
                </tr>
            `;
        });
    }

    function showAddModal() {
        mhsForm.reset();
        document.getElementById('mhs-id').value = '';
        document.getElementById('modalTitle').textContent = 'Tambah Mahasiswa';
        mhsModal.show();
    }

    async function editMhs(id) {
        const res = await axios.get(`/api/mahasiswas/${id}`);
        const d = res.data;
        document.getElementById('mhs-id').value = d.id;
        document.getElementById('nim').value = d.nim;
        document.getElementById('name').value = d.name;
        document.getElementById('email').value = d.email;
        document.getElementById('department').value = d.department;
        document.getElementById('angkatan').value = d.angkatan;
        document.getElementById('modalTitle').textContent = 'Edit Mahasiswa';
        mhsModal.show();
    }

    async function deleteMhs(id) {
        if(confirm('Hapus mahasiswa ini?')) {
            await axios.delete(`/api/mahasiswas/${id}`);
            fetchMhs();
        }
    }

    mhsForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        const id = document.getElementById('mhs-id').value;
        const data = {
            nim: document.getElementById('nim').value,
            name: document.getElementById('name').value,
            email: document.getElementById('email').value,
            department: document.getElementById('department').value,
            angkatan: document.getElementById('angkatan').value
        };
        try {
            if(id) await axios.put(`/api/mahasiswas/${id}`, data);
            else await axios.post('/api/mahasiswas', data);
            mhsModal.hide();
            fetchMhs();
        } catch(e) { alert('Error: ' + JSON.stringify(e.response.data)); }
    });

    fetchMhs();
</script>
@endsection
