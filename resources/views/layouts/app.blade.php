<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIAKAD - Kampus Modern</title>
    <!-- Google Fonts: Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Axios -->
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
    
    <style>
        :root {
            --primary: #2563eb;
            --primary-dark: #1d4ed8;
            --secondary: #64748b;
            --success: #10b981;
            --warning: #f59e0b;
            --danger: #ef4444;
            --background: #f8fafc;
            --sidebar-bg: #ffffff;
            --sidebar-text: #334155;
            --sidebar-active-bg: #eff6ff;
            --sidebar-active-text: #2563eb;
            --navbar-bg: #ffffff;
            --card-bg: #ffffff;
            --text-main: #1e293b;
            --text-muted: #64748b;
            --border-color: #e2e8f0;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--background);
            color: var(--text-main);
            margin: 0;
            overflow-x: hidden;
        }

        /* Layout Structure */
        #wrapper {
            display: flex;
            width: 100%;
            align-items: stretch;
        }

        /* Sidebar Styling */
        #sidebar {
            min-width: 260px;
            max-width: 260px;
            background: var(--sidebar-bg);
            color: var(--sidebar-text);
            transition: all 0.3s;
            border-right: 1px solid var(--border-color);
            min-height: 100vh;
            z-index: 1000;
            position: fixed;
        }

        #sidebar.active {
            margin-left: -260px;
        }

        #sidebar .sidebar-header {
            padding: 20px;
            border-bottom: 1px solid var(--border-color);
            display: flex;
            align-items: center;
        }

        #sidebar .sidebar-header h3 {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--primary);
            margin: 0;
        }

        #sidebar ul.components {
            padding: 20px 0;
        }

        #sidebar ul p {
            color: var(--text-muted);
            padding: 10px 25px;
            font-size: 0.75rem;
            text-transform: uppercase;
            font-weight: 600;
            letter-spacing: 0.05em;
            margin-bottom: 5px;
        }

        #sidebar ul li a {
            padding: 12px 25px;
            font-size: 0.95rem;
            display: flex;
            align-items: center;
            color: var(--sidebar-text);
            text-decoration: none;
            transition: 0.2s;
            font-weight: 500;
        }

        #sidebar ul li a i {
            margin-right: 15px;
            width: 20px;
            text-align: center;
            font-size: 1.1rem;
        }

        #sidebar ul li a:hover {
            background: var(--sidebar-active-bg);
            color: var(--sidebar-active-text);
        }

        #sidebar ul li.active > a {
            background: var(--sidebar-active-bg);
            color: var(--sidebar-active-text);
            border-right: 3px solid var(--primary);
        }

        /* Main Content */
        #content {
            width: 100%;
            padding: 0;
            min-height: 100vh;
            transition: all 0.3s;
            margin-left: 260px;
        }

        #content.active {
            margin-left: 0;
        }

        /* Top Navbar */
        .navbar-custom {
            background: var(--navbar-bg);
            padding: 15px 30px;
            border-bottom: 1px solid var(--border-color);
            display: flex;
            justify-content: space-between;
            align-items: center;
            sticky-top: true;
        }

        .navbar-search {
            max-width: 400px;
            width: 100%;
        }

        .navbar-search .form-control {
            background: #f1f5f9;
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
        }

        .user-profile {
            display: flex;
            align-items: center;
            cursor: pointer;
        }

        .user-profile img {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            margin-right: 12px;
            object-fit: cover;
        }

        .user-info .user-name {
            font-weight: 600;
            font-size: 0.9rem;
            margin-bottom: 0;
        }

        .user-info .user-role {
            font-size: 0.75rem;
            color: var(--text-muted);
            margin-bottom: 0;
        }

        /* Cards & Components */
        .card {
            border: 1px solid var(--border-color);
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
            margin-bottom: 24px;
        }

        .card-header {
            background-color: transparent;
            border-bottom: 1px solid var(--border-color);
            padding: 20px;
            font-weight: 600;
        }

        .btn-primary {
            background-color: var(--primary);
            border-color: var(--primary);
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: 500;
        }

        .btn-primary:hover {
            background-color: var(--primary-dark);
            border-color: var(--primary-dark);
        }

        /* Page Transitions */
        .page-content {
            padding: 30px;
        }

        /* Auth Pages Styling */
        .auth-wrapper {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f8fafc;
        }

        .auth-card {
            display: flex;
            max-width: 1000px;
            width: 90%;
            background: #fff;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
        }

        .auth-illustration {
            flex: 1;
            background: linear-gradient(135deg, #2563eb 0%, #1e4ed8 100%);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 60px;
            color: white;
            text-align: center;
        }

        .auth-form-container {
            flex: 1;
            padding: 60px;
        }

        @media (max-width: 992px) {
            #sidebar { margin-left: -260px; }
            #sidebar.active { margin-left: 0; }
            #content { margin-left: 0; }
            #content.active { margin-left: 260px; }
            .auth-illustration { display: none; }
        }
    </style>
</head>
<body>
    <div id="wrapper">
        <!-- Sidebar -->
        <nav id="sidebar" class="d-none d-lg-block">
            <div class="sidebar-header">
                <i class="fas fa-graduation-cap fa-2x text-primary me-2"></i>
                <h3>SIAKAD</h3>
            </div>

            <ul class="list-unstyled components">
                <p>Menu Utama</p>
                <li class="{{ Request::is('dashboard') ? 'active' : '' }}">
                    <a href="/dashboard"><i class="fas fa-th-large"></i> Dashboard</a>
                </li>
                <li class="{{ Request::is('profil') ? 'active' : '' }}">
                    <a href="/profil"><i class="fas fa-user"></i> Profil Mahasiswa</a>
                </li>
                
                <p>Akademik</p>
                <li class="{{ Request::is('krs') ? 'active' : '' }}">
                    <a href="/krs"><i class="fas fa-file-signature"></i> KRS Online</a>
                </li>
                <li class="{{ Request::is('khs') ? 'active' : '' }}">
                    <a href="/khs"><i class="fas fa-file-alt"></i> KHS / Transkrip</a>
                </li>
                <li class="{{ Request::is('jadwal') ? 'active' : '' }}">
                    <a href="/jadwal"><i class="fas fa-calendar-alt"></i> Jadwal Kuliah</a>
                </li>
                <li class="{{ Request::is('matkul') ? 'active' : '' }}">
                    <a href="/matkul"><i class="fas fa-book"></i> Mata Kuliah</a>
                </li>
                
                <p>Layanan</p>
                <li class="{{ Request::is('pengumuman') ? 'active' : '' }}">
                    <a href="#"><i class="fas fa-bullhorn"></i> Pengumuman</a>
                </li>
                
                <p>Pengaturan</p>
                <li>
                    <a href="#" onclick="logout()"><i class="fas fa-sign-out-alt"></i> Keluar</a>
                </li>
            </ul>
        </nav>

        <!-- Page Content -->
        <div id="content">
            <!-- Top Navbar -->
            <nav class="navbar-custom">
                <div class="d-flex align-items-center">
                    <button type="button" id="sidebarCollapse" class="btn btn-light d-lg-none me-3">
                        <i class="fas fa-bars"></i>
                    </button>
                    <div class="navbar-search d-none d-md-block">
                        <div class="input-group">
                            <span class="input-group-text bg-light border-0"><i class="fas fa-search text-muted"></i></span>
                            <input type="text" class="form-control" placeholder="Cari layanan akademik...">
                        </div>
                    </div>
                </div>

                <div class="d-flex align-items-center">
                    <div class="dropdown me-4">
                        <a href="#" class="text-muted position-relative" id="notifDropdown" data-bs-toggle="dropdown">
                            <i class="fas fa-bell fa-lg"></i>
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 0.6rem;">
                                3
                            </span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow border-0" aria-labelledby="notifDropdown">
                            <li><h6 class="dropdown-header">Notifikasi Terbaru</h6></li>
                            <li><a class="dropdown-item" href="#">Jadwal UAS telah dirilis</a></li>
                            <li><a class="dropdown-item" href="#">Nilai Mata Kuliah PBO sudah masuk</a></li>
                        </ul>
                    </div>

                    <div class="user-profile dropdown" data-bs-toggle="dropdown" style="cursor: pointer;">
                        <img src="https://ui-avatars.com/api/?name=Mahasiswa&background=2563eb&color=fff" alt="User">
                        <div class="user-info d-none d-sm-block">
                            <p class="user-name" id="user-display-name">Loading...</p>
                            <p class="user-role">Mahasiswa</p>
                        </div>
                        <i class="fas fa-chevron-down ms-3 text-muted" style="font-size: 0.8rem;"></i>
                        <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-3">
                            <li><a class="dropdown-item" href="#"><i class="fas fa-user-circle me-2"></i> Profil Saya</a></li>
                            <li><a class="dropdown-item" href="#"><i class="fas fa-cog me-2"></i> Pengaturan</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item text-danger" href="#" onclick="logout()"><i class="fas fa-sign-out-alt me-2"></i> Keluar</a></li>
                        </ul>
                    </div>
                </div>
            </nav>

            <div class="page-content">
                @yield('content')
            </div>
        </div>
    </div>

    <!-- Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Sidebar Toggle for Mobile
        document.getElementById('sidebarCollapse').addEventListener('click', function() {
            document.getElementById('sidebar').classList.toggle('active');
            document.getElementById('sidebar').classList.toggle('d-none');
        });

        const token = localStorage.getItem('token');
        if (token) {
            axios.defaults.headers.common['Authorization'] = `Bearer ${token}`;
            // Fetch real user data
            axios.get('/api/profile')
                .then(res => {
                    document.getElementById('user-display-name').textContent = res.data.name;
                    const img = document.querySelector('.user-profile img');
                    if (res.data.photo) img.src = res.data.photo;
                    else img.src = `https://ui-avatars.com/api/?name=${encodeURIComponent(res.data.name)}&background=2563eb&color=fff`;
                })
                .catch(e => {
                    console.error('Failed to fetch profile', e);
                });
        } else {
            // If not on auth pages, redirect to login
            if (!window.location.pathname.includes('/login') && !window.location.pathname.includes('/register')) {
                window.location.href = '/login';
            }
        }

        async function logout() {
            try { await axios.post('/api/auth/logout'); } catch (e) {}
            localStorage.removeItem('token');
            window.location.href = '/login';
        }

        // Global Axios interceptor
        axios.interceptors.response.use(
            response => response,
            error => {
                if (error.response && error.response.status === 401) {
                    localStorage.removeItem('token');
                    window.location.href = '/login';
                }
                return Promise.reject(error);
            }
        );

        // Hide sidebar and navbar if on login/register pages
        if (window.location.pathname.includes('/login') || window.location.pathname.includes('/register')) {
            document.getElementById('sidebar').style.display = 'none';
            document.querySelector('.navbar-custom').style.display = 'none';
            document.getElementById('content').style.marginLeft = '0';
            document.querySelector('.page-content').style.padding = '0';
        }
    </script>
    @yield('scripts')
</body>
</html>
