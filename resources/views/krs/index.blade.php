@extends('layouts.app')

@section('content')
<div class="page-header mb-4">
    <h2 class="fw-bold">KRS Online</h2>
    <p class="text-muted">Pilih mata kuliah untuk semester aktif.</p>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card shadow-sm border-0 p-4 mb-4">
            <h5 class="fw-bold mb-4"><i class="fas fa-list me-2 text-primary"></i>Mata Kuliah Tersedia</h5>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Mata Kuliah</th>
                            <th>SKS</th>
                            <th>Semester</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="course-list"></tbody>
                </table>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card shadow-sm border-0 p-4">
            <h5 class="fw-bold mb-4"><i class="fas fa-check-circle me-2 text-success"></i>KRS Terpilih</h5>
            <div id="selected-krs">
                <p class="text-muted small text-center my-4">Belum ada mata kuliah terpilih.</p>
            </div>
            <hr>
            <div class="d-flex justify-content-between">
                <span class="fw-bold">Total SKS</span>
                <span id="total-sks" class="fw-bold text-primary">0</span>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    let studentSemester = 1;
    let selectedCourses = [];

    async function fetchCourses() {
        const profile = await axios.get('/api/profile');
        studentSemester = profile.data.semester || 1;
        
        const res = await axios.get('/api/courses');
        const courses = res.data;
        const list = document.getElementById('course-list');
        list.innerHTML = '';
        
        courses.forEach(c => {
            list.innerHTML += `
                <tr>
                    <td class="small fw-bold">${c.code}</td>
                    <td>${c.name}</td>
                    <td>${c.credits}</td>
                    <td>${c.semester}</td>
                    <td class="text-center">
                        <button class="btn btn-sm btn-primary" onclick="addToKrs(${c.id}, '${c.name}', ${c.credits})">
                            <i class="fas fa-plus"></i>
                        </button>
                    </td>
                </tr>
            `;
        });
    }

    async function fetchKrs() {
        const res = await axios.get('/api/krs');
        selectedCourses = res.data;
        renderKrs();
    }

    function renderKrs() {
        const container = document.getElementById('selected-krs');
        const totalSksEl = document.getElementById('total-sks');
        let total = 0;
        
        if (selectedCourses.length === 0) {
            container.innerHTML = '<p class="text-muted small text-center my-4">Belum ada mata kuliah terpilih.</p>';
            totalSksEl.textContent = 0;
            return;
        }
        
        container.innerHTML = '';
        selectedCourses.forEach(k => {
            total += k.course.credits;
            container.innerHTML += `
                <div class="d-flex justify-content-between align-items-center mb-2 p-2 bg-light rounded">
                    <div>
                        <div class="small fw-bold">${k.course.name}</div>
                        <div class="text-muted" style="font-size: 0.7rem;">${k.course.credits} SKS</div>
                    </div>
                    <button class="btn btn-sm text-danger" onclick="removeFromKrs(${k.id})">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            `;
        });
        totalSksEl.textContent = total;
    }

    async function addToKrs(courseId, name, credits) {
        try {
            await axios.post('/api/krs', {
                course_id: courseId,
                semester: studentSemester,
                academic_year: '2025/2026'
            });
            fetchKrs();
        } catch (e) {
            alert('Gagal menambah KRS: ' + (e.response?.data?.message || 'Error'));
        }
    }

    async function removeFromKrs(id) {
        if (confirm('Hapus dari KRS?')) {
            await axios.delete(`/api/krs/${id}`);
            fetchKrs();
        }
    }

    fetchCourses();
    fetchKrs();
</script>
@endsection
