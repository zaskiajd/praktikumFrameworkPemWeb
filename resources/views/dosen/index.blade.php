@extends('layouts.app')

@section('content')
<div class="page-header">
    <h2 class="fw-bold">Manajemen Dosen</h2>
    <p class="text-muted">Kelola data tenaga pengajar profesional.</p>
</div>

<div class="card shadow-sm p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="m-0"><i class="fas fa-user-tie me-2"></i>Daftar Dosen</h4>
        <button class="btn btn-primary px-4" onclick="showAddModal()">
            <i class="fas fa-user-plus me-1"></i> Tambah Dosen
        </button>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>NIP</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Spesialisasi</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody id="dosen-list"></tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="dosenModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="modalTitle">Tambah Dosen</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <form id="dosen-form">
                    <input type="hidden" id="dosen-id">
                    <div class="mb-3">
                        <label class="form-label fw-bold">NIP</label>
                        <input type="text" id="nip" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Nama Lengkap</label>
                        <input type="text" id="nama" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Email</label>
                        <input type="email" id="email" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Spesialisasi</label>
                        <input type="text" id="spesialisasi" class="form-control" placeholder="Contoh: Kecerdasan Buatan" required>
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
    const dosenModal = new bootstrap.Modal(document.getElementById('dosenModal'));
    const dosenList = document.getElementById('dosen-list');
    const dosenForm = document.getElementById('dosen-form');

    async function fetchDosen() {
        const res = await axios.get('/api/dosens');
        dosenList.innerHTML = '';
        res.data.forEach(item => {
            dosenList.innerHTML += `
                <tr>
                    <td class="fw-bold">${item.nip}</td>
                    <td>${item.nama}</td>
                    <td>${item.email}</td>
                    <td><span class="badge bg-info text-dark">${item.spesialisasi}</span></td>
                    <td class="text-center">
                        <button class="btn btn-sm btn-outline-warning" onclick="editDosen(${item.id})"><i class="fas fa-edit"></i></button>
                        <button class="btn btn-sm btn-outline-danger" onclick="deleteDosen(${item.id})"><i class="fas fa-trash"></i></button>
                    </td>
                </tr>
            `;
        });
    }

    function showAddModal() {
        dosenForm.reset();
        document.getElementById('dosen-id').value = '';
        document.getElementById('modalTitle').textContent = 'Tambah Dosen';
        dosenModal.show();
    }

    async function editDosen(id) {
        const res = await axios.get(`/api/dosens/${id}`);
        const d = res.data;
        document.getElementById('dosen-id').value = d.id;
        document.getElementById('nip').value = d.nip;
        document.getElementById('nama').value = d.nama;
        document.getElementById('email').value = d.email;
        document.getElementById('spesialisasi').value = d.spesialisasi;
        document.getElementById('modalTitle').textContent = 'Edit Dosen';
        dosenModal.show();
    }

    async function deleteDosen(id) {
        if(confirm('Hapus dosen ini?')) {
            await axios.delete(`/api/dosens/${id}`);
            fetchDosen();
        }
    }

    dosenForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        const id = document.getElementById('dosen-id').value;
        const data = {
            nip: document.getElementById('nip').value,
            nama: document.getElementById('nama').value,
            email: document.getElementById('email').value,
            spesialisasi: document.getElementById('spesialisasi').value
        };
        try {
            if(id) await axios.put(`/api/dosens/${id}`, data);
            else await axios.post('/api/dosens', data);
            dosenModal.hide();
            fetchDosen();
        } catch(e) { alert('Error saving data'); }
    });

    fetchDosen();
</script>
@endsection
