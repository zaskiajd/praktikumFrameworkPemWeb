@extends('layouts.app')

@section('content')
<div class="page-header mb-4">
    <h2 class="fw-bold">Jadwal Kuliah</h2>
    <p class="text-muted">Informasi waktu dan tempat perkuliahan Anda.</p>
</div>

<div class="row">
    <div class="col-12">
        <div class="card shadow-sm border-0 p-4">
            <h5 class="fw-bold mb-4"><i class="fas fa-calendar-alt me-2 text-primary"></i>Daftar Jadwal</h5>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Hari</th>
                            <th>Mata Kuliah</th>
                            <th>Dosen Pengampu</th>
                            <th>Jam Mulai</th>
                            <th>Jam Selesai</th>
                            <th>Ruangan</th>
                        </tr>
                    </thead>
                    <tbody id="schedule-list">
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">Loading jadwal...</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    async function fetchSchedules() {
        try {
            const res = await axios.get('/api/schedules');
            const list = document.getElementById('schedule-list');
            const data = res.data;
            
            if (data.length === 0) {
                list.innerHTML = '<tr><td colspan="6" class="text-center py-4 text-muted">Belum ada jadwal tersedia.</td></tr>';
                return;
            }
            
            list.innerHTML = '';
            data.forEach(s => {
                list.innerHTML += `
                    <tr>
                        <td class="fw-bold text-primary">${s.day}</td>
                        <td>
                            <div class="fw-bold">${s.course.name}</div>
                            <div class="text-muted small">${s.course.code}</div>
                        </td>
                        <td>${s.lecturer.name}</td>
                        <td>${s.start_time}</td>
                        <td>${s.end_time}</td>
                        <td><span class="badge bg-light text-dark border">${s.room}</span></td>
                    </tr>
                `;
            });
        } catch (e) {
            console.error(e);
            document.getElementById('schedule-list').innerHTML = '<tr><td colspan="6" class="text-center py-4 text-danger">Gagal memuat jadwal.</td></tr>';
        }
    }
    
    fetchSchedules();
</script>
@endsection
