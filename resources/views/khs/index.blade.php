@extends('layouts.app')

@section('content')
<div class="page-header mb-4">
    <h2 class="fw-bold">KHS / Transkrip</h2>
    <p class="text-muted">Hasil studi akademik per semester.</p>
</div>

<div class="card shadow-sm border-0 p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="fw-bold m-0"><i class="fas fa-file-alt me-2 text-primary"></i>Kartu Hasil Studi</h5>
        <div class="d-flex gap-2">
            <select id="filter-semester" class="form-select form-select-sm" style="width: 150px;">
                <option value="all">Semua Semester</option>
                <option value="1">Semester 1</option>
                <option value="2">Semester 2</option>
            </select>
            <button class="btn btn-sm btn-outline-primary"><i class="fas fa-print me-1"></i> Cetak KHS</button>
        </div>
    </div>
    
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>Kode</th>
                    <th>Mata Kuliah</th>
                    <th>SKS</th>
                    <th>Semester</th>
                    <th>Nilai</th>
                    <th>Grade</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody id="khs-list">
                <tr>
                    <td colspan="7" class="text-center py-4 text-muted">Belum ada data nilai tersedia.</td>
                </tr>
            </tbody>
            <tfoot class="table-light fw-bold" id="khs-footer" style="display: none;">
                <tr>
                    <td colspan="2" class="text-end">Total SKS:</td>
                    <td id="total-sks-khs">0</td>
                    <td colspan="2" class="text-end">IPK Semester:</td>
                    <td id="ipk-semester" colspan="2">0.00</td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>
@endsection

@section('scripts')
<script>
    async function fetchKhs() {
        const res = await axios.get('/api/khs');
        const list = document.getElementById('khs-list');
        const footer = document.getElementById('khs-footer');
        const data = res.data;
        
        if (data.length === 0) {
            list.innerHTML = '<tr><td colspan="7" class="text-center py-4 text-muted">Belum ada data nilai tersedia.</td></tr>';
            footer.style.display = 'none';
            return;
        }
        
        footer.style.display = 'table-footer-group';
        list.innerHTML = '';
        let totalSks = 0;
        let totalPoint = 0;
        
        data.forEach(item => {
            const course = item.course;
            totalSks += course.credits;
            
            const gradePoints = { 'A': 4, 'B': 3, 'C': 2, 'D': 1, 'E': 0 };
            const point = (gradePoints[item.grade] || 0) * course.credits;
            totalPoint += point;
            
            list.innerHTML += `
                <tr>
                    <td class="small fw-bold">${course.code}</td>
                    <td>${course.name}</td>
                    <td>${course.credits}</td>
                    <td>${item.semester}</td>
                    <td>${item.score}</td>
                    <td><span class="badge ${item.grade === 'A' ? 'bg-success' : 'bg-primary'}">${item.grade}</span></td>
                    <td><span class="text-success small fw-bold">LULUS</span></td>
                </tr>
            `;
        });
        
        document.getElementById('total-sks-khs').textContent = totalSks;
        document.getElementById('ipk-semester').textContent = (totalPoint / totalSks).toFixed(2);
    }
    
    fetchKhs();
</script>
@endsection
