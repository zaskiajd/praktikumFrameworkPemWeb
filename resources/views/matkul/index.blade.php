@extends('layouts.app')

@section('content')
<div class="page-header mb-4">
    <h2 class="fw-bold">Mata Kuliah</h2>
    <p class="text-muted">Daftar mata kuliah yang ditawarkan di universitas.</p>
</div>

<div class="card shadow-sm border-0 p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="fw-bold m-0"><i class="fas fa-book me-2 text-primary"></i>Katalog Mata Kuliah</h5>
        <div class="input-group" style="width: 300px;">
            <span class="input-group-text bg-light border-0"><i class="fas fa-search text-muted"></i></span>
            <input type="text" class="form-control bg-light border-0" placeholder="Cari mata kuliah...">
        </div>
    </div>
    
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>Kode</th>
                    <th>Nama Mata Kuliah</th>
                    <th>SKS</th>
                    <th>Semester</th>
                    <th>Departemen</th>
                </tr>
            </thead>
            <tbody id="course-catalog">
                <tr>
                    <td colspan="5" class="text-center py-4 text-muted">Loading data...</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection

@section('scripts')
<script>
    async function fetchCatalog() {
        try {
            const res = await axios.get('/api/courses');
            const list = document.getElementById('course-catalog');
            const data = res.data;
            
            if (data.length === 0) {
                list.innerHTML = '<tr><td colspan="5" class="text-center py-4 text-muted">Belum ada mata kuliah terdaftar.</td></tr>';
                return;
            }
            
            list.innerHTML = '';
            data.forEach(c => {
                list.innerHTML += `
                    <tr>
                        <td class="fw-bold">${c.code}</td>
                        <td>${c.name}</td>
                        <td>${c.credits} SKS</td>
                        <td>Semester ${c.semester}</td>
                        <td><span class="badge bg-soft-info text-info">${c.department || '-'}</span></td>
                    </tr>
                `;
            });
        } catch (e) {
            list.innerHTML = '<tr><td colspan="5" class="text-center py-4 text-danger">Gagal memuat katalog.</td></tr>';
        }
    }
    
    fetchCatalog();
</script>
<style>
    .bg-soft-info { background-color: rgba(13, 202, 240, 0.1); }
</style>
@endsection
