@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold m-0">Dashboard Akademik</h3>
        <p class="text-muted">Selamat datang kembali, <span class="fw-bold text-primary" id="dashboard-user-name">Loading...</span></p>
    </div>
    <div class="d-none d-md-block">
        <a href="/khs" class="btn btn-outline-primary me-2"><i class="fas fa-download me-2"></i>Unduh KHS</a>
        <a href="/krs" class="btn btn-primary"><i class="fas fa-plus me-2"></i>KRS Online</a>
    </div>
</div>

<!-- Stats Cards -->
<div class="row mb-4">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-0 border-start border-primary border-4 shadow-sm h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">IPK Kumulatif</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800" id="stat-ipk">3.75</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-chart-line fa-2x text-gray-300 opacity-25"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-0 border-start border-success border-4 shadow-sm h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">SKS Tempuh</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800" id="stat-sks">0 / 144</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-book-open fa-2x text-gray-300 opacity-25"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-0 border-start border-warning border-4 shadow-sm h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Semester Aktif</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800" id="stat-semester">Semester 1</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-graduation-cap fa-2x text-gray-300 opacity-25"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-0 border-start border-info border-4 shadow-sm h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Presensi</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">100%</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-calendar-check fa-2x text-gray-300 opacity-25"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Today's Schedule -->
    <div class="col-lg-8 mb-4">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h5 class="m-0 fw-bold"><i class="fas fa-calendar-day text-primary me-2"></i>Jadwal Kuliah Hari Ini</h5>
                <a href="/jadwal" class="small text-decoration-none">Lihat Semua</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-4">Mata Kuliah</th>
                                <th>Waktu</th>
                                <th>Ruang</th>
                                <th>Dosen</th>
                                <th class="text-end pe-4">Status</th>
                            </tr>
                        </thead>
                        <tbody id="today-schedule">
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">Memuat jadwal...</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Right Column -->
    <div class="col-lg-4">
        <!-- Announcements -->
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-white">
                <h5 class="m-0 fw-bold"><i class="fas fa-bullhorn text-warning me-2"></i>Pengumuman Terbaru</h5>
            </div>
            <div class="card-body">
                <div class="mb-4 pb-3 border-bottom">
                    <div class="d-flex justify-content-between mb-1">
                        <span class="badge bg-danger mb-2">Penting</span>
                        <small class="text-muted">12 Mar 2026</small>
                    </div>
                    <h6 class="fw-bold mb-1">Jadwal UTS Genap 2025/2026</h6>
                    <p class="small text-muted mb-0">Pelaksanaan UTS akan dimulai pada tanggal 23 Maret 2026. Persiapkan diri Anda dengan baik.</p>
                </div>
                <div class="mb-4 pb-3 border-bottom">
                    <div class="d-flex justify-content-between mb-1">
                        <span class="badge bg-info mb-2 text-white">Akademik</span>
                        <small class="text-muted">10 Mar 2026</small>
                    </div>
                    <h6 class="fw-bold mb-1">Pendaftaran Beasiswa PPA</h6>
                    <p class="small text-muted mb-0">Pendaftaran beasiswa PPA tahun 2026 telah dibuka. Batas akhir pengumpulan berkas...</p>
                </div>
                <div class="d-grid mt-4">
                    <button class="btn btn-light text-primary fw-bold">Lihat Semua Pengumuman</button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    async function fetchDashboard() {
        try {
            const profile = await axios.get('/api/profile');
            document.getElementById('dashboard-user-name').textContent = profile.data.name;
            document.getElementById('stat-semester').textContent = 'Semester ' + profile.data.semester;
            
            const krs = await axios.get('/api/krs');
            let totalSks = 0;
            krs.data.forEach(item => totalSks += item.course.credits);
            document.getElementById('stat-sks').textContent = totalSks + ' / 144';
            
            const schedule = await axios.get('/api/schedules');
            const tbody = document.getElementById('today-schedule');
            if (schedule.data.length === 0) {
                tbody.innerHTML = '<tr><td colspan="5" class="text-center py-4 text-muted">Tidak ada jadwal hari ini.</td></tr>';
            } else {
                tbody.innerHTML = '';
                schedule.data.slice(0, 3).forEach(s => {
                    tbody.innerHTML += `
                        <tr>
                            <td class="ps-4">
                                <div class="fw-bold">${s.course.name}</div>
                                <small class="text-muted">${s.course.code}</small>
                            </td>
                            <td>${s.start_time} - ${s.end_time}</td>
                            <td>${s.room}</td>
                            <td>${s.lecturer.name}</td>
                            <td class="text-end pe-4"><span class="badge bg-primary bg-opacity-10 text-primary px-3">Mendatang</span></td>
                        </tr>
                    `;
                });
            }

            const announcements = await axios.get('/api/announcements');
            const announceList = document.querySelector('.col-lg-4 .card-body');
            if (announcements.data.length > 0) {
                let announceHtml = '';
                announcements.data.slice(0, 3).forEach(a => {
                    const badgeClass = a.type === 'Penting' ? 'bg-danger' : (a.type === 'Akademik' ? 'bg-info' : 'bg-primary');
                    const date = new Date(a.created_at).toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric' });
                    announceHtml += `
                        <div class="mb-4 pb-3 border-bottom">
                            <div class="d-flex justify-content-between mb-1">
                                <span class="badge ${badgeClass} mb-2">${a.type}</span>
                                <small class="text-muted">${date}</small>
                            </div>
                            <h6 class="fw-bold mb-1">${a.title}</h6>
                            <p class="small text-muted mb-0">${a.content}</p>
                        </div>
                    `;
                });
                announceHtml += `
                    <div class="d-grid mt-4">
                        <button class="btn btn-light text-primary fw-bold">Lihat Semua Pengumuman</button>
                    </div>
                `;
                announceList.innerHTML = announceHtml;
            }
        } catch (e) {
            console.error(e);
        }
    }
    fetchDashboard();
</script>
@endsection
