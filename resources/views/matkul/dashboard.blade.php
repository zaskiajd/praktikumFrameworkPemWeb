@extends('layouts.app')

@section('content')
<div class="page-header">
    <h2 class="fw-bold">Manajemen Mata Kuliah</h2>
    <p class="text-muted">Kelola daftar mata kuliah yang tersedia di universitas.</p>
</div>

<div class="card shadow-sm p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="m-0"><i class="fas fa-list me-2"></i>Daftar Matkul</h4>
        <button class="btn btn-primary px-4" onclick="showAddModal()">
            <i class="fas fa-plus-circle me-1"></i> Tambah Matkul
        </button>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Nama Mata Kuliah</th>
                    <th>Jurusan</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody id="matkul-list"></tbody>
        </table>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="matkulModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="modalTitle">Tambah Mata Kuliah</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <form id="matkul-form">
                    <input type="hidden" id="matkul-id">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Kode Matkul</label>
                        <input type="text" id="kode" class="form-control" placeholder="Contoh: CS101" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Nama Mata Kuliah</label>
                        <input type="text" id="nama" class="form-control" placeholder="Nama Lengkap Matkul" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Jurusan</label>
                        <select id="jurusan" class="form-select" required>
                            <option value="">Pilih Jurusan</option>
                            <option value="Teknik Informatika">Teknik Informatika</option>
                            <option value="Sistem Informasi">Sistem Informasi</option>
                            <option value="Teknik Elektro">Teknik Elektro</option>
                            <option value="Manajemen">Manajemen</option>
                        </select>
                    </div>
                    <div class="d-grid mt-4">
                        <button type="submit" class="btn btn-primary py-2">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    const matkulModal = new bootstrap.Modal(document.getElementById('matkulModal'));
    const matkulForm = document.getElementById('matkul-form');
    const matkulList = document.getElementById('matkul-list');

    async function fetchMatkuls() {
        try {
            const res = await axios.get('/api/matkuls');
            matkulList.innerHTML = '';
            res.data.forEach(item => {
                matkulList.innerHTML += `
                    <tr>
                        <td class="fw-bold">${item.kode}</td>
                        <td>${item.nama}</td>
                        <td><span class="badge bg-light text-dark">${item.jurusan}</span></td>
                        <td class="text-center">
                            <button class="btn btn-sm btn-outline-warning me-1" onclick="editMatkul(${item.id})">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="btn btn-sm btn-outline-danger" onclick="deleteMatkul(${item.id})">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                `;
            });
        } catch (e) { console.error(e); }
    }

    function showAddModal() {
        document.getElementById('modalTitle').textContent = 'Tambah Mata Kuliah';
        matkulForm.reset();
        document.getElementById('matkul-id').value = '';
        matkulModal.show();
    }

    async function editMatkul(id) {
        const res = await axios.get(`/api/matkuls/${id}`);
        document.getElementById('modalTitle').textContent = 'Edit Mata Kuliah';
        document.getElementById('matkul-id').value = res.data.id;
        document.getElementById('kode').value = res.data.kode;
        document.getElementById('nama').value = res.data.nama;
        document.getElementById('jurusan').value = res.data.jurusan;
        matkulModal.show();
    }

    async function deleteMatkul(id) {
        if (confirm('Hapus data ini?')) {
            await axios.delete(`/api/matkuls/${id}`);
            fetchMatkuls();
        }
    }

    matkulForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        const id = document.getElementById('matkul-id').value;
        const data = {
            kode: document.getElementById('kode').value,
            nama: document.getElementById('nama').value,
            jurusan: document.getElementById('jurusan').value
        };
        try {
            if (id) await axios.put(`/api/matkuls/${id}`, data);
            else await axios.post('/api/matkuls', data);
            matkulModal.hide();
            fetchMatkuls();
        } catch (e) { alert('Error saving data'); }
    });

    fetchMatkuls();
</script>
@endsection
