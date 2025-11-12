<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LMS SMK AL INTISAB</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #3498db;
            --secondary-color: #2980b9;
            --accent-color: #e74c3c;
            --text-color: #333;
            --light-color: #f8f9fa;
            --dark-color: #2c3e50;
            --success-color: #2ecc71;
            --warning-color: #f39c12;
            --danger-color: #e74c3c;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background-color: #f5f5f5;
            color: var(--text-color);
            line-height: 1.6;
        }

        /* Login Page Styles */
        .login-container {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            background-image: url(69726019-14.jpg);
            background-size: cover;
            background-position: center;
            position: relative;
        }

        .login-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.6);
            z-index: 1;
        }

        .login-content {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 20px;
            position: relative;
            z-index: 2;
        }

        .login-card {
            background-color: rgba(255, 255, 255, 0.95);
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            width: 100%;
            max-width: 400px;
            padding: 30px;
            text-align: center;
        }

        .logo-container {
            margin-bottom: 20px;
        }

        .logo {
            width: 120px;
            height: 120px;
            object-fit: contain;
            border-radius: 50%;
            border: 3px solid var(--primary-color);
        }

        .welcome-text {
            font-size: 24px;
            font-weight: bold;
            color: var(--dark-color);
            margin-bottom: 30px;
        }

        .form-group {
            margin-bottom: 20px;
            text-align: left;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: 600;
            color: var(--dark-color);
        }

        .form-control {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 16px;
            transition: border-color 0.3s;
        }

        .form-control:focus {
            border-color: var(--primary-color);
            outline: none;
            box-shadow: 0 0 0 2px rgba(52, 152, 219, 0.2);
        }

        .btn {
            display: inline-block;
            padding: 12px 20px;
            background-color: var(--primary-color);
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 600;
            transition: background-color 0.3s;
            width: 100%;
        }

        .btn:hover {
            background-color: var(--secondary-color);
        }

        .login-footer {
            background-color: rgba(0, 0, 0, 0.7);
            color: white;
            padding: 20px;
            text-align: center;
            position: relative;
            z-index: 2;
        }

        .contact-info {
            margin-bottom: 10px;
        }

        .whatsapp-link {
            display: inline-flex;
            align-items: center;
            color: #25D366;
            text-decoration: none;
            font-weight: 600;
            transition: transform 0.3s;
        }

        .whatsapp-link:hover {
            transform: scale(1.05);
        }

        .whatsapp-link i {
            margin-right: 8px;
            font-size: 20px;
        }

        /* Dashboard Styles */
        .dashboard-container {
            display: none;
            min-height: 100vh;
            background-color: #f5f5f5;
        }

        .dashboard-header {
            background-color: var(--primary-color);
            color: white;
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .dashboard-title {
            font-size: 24px;
            font-weight: bold;
        }

        .user-info {
            display: flex;
            align-items: center;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
            margin-right: 10px;
            border: 2px solid white;
        }

        .user-name {
            margin-right: 15px;
            font-weight: 600;
        }

        .logout-btn {
            background-color: var(--danger-color);
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 5px;
            cursor: pointer;
            font-weight: 600;
            transition: background-color 0.3s;
        }

        .logout-btn:hover {
            background-color: #c0392b;
        }

        .dashboard-content {
            display: flex;
            flex: 1;
        }

        .sidebar {
            width: 250px;
            background-color: white;
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1);
            padding: 20px 0;
            overflow-y: auto;
        }

        .sidebar-menu {
            list-style: none;
        }

        .sidebar-menu li {
            margin-bottom: 5px;
        }

        .sidebar-menu a {
            display: block;
            padding: 12px 20px;
            color: var(--text-color);
            text-decoration: none;
            transition: background-color 0.3s;
            border-left: 3px solid transparent;
        }

        .sidebar-menu a:hover, .sidebar-menu a.active {
            background-color: #f0f0f0;
            border-left: 3px solid var(--primary-color);
        }

        .sidebar-menu i {
            margin-right: 10px;
            width: 20px;
            text-align: center;
        }

        .main-content {
            flex: 1;
            padding: 20px;
            overflow-y: auto;
        }

        .content-header {
            margin-bottom: 20px;
        }

        .content-title {
            font-size: 24px;
            font-weight: bold;
            color: var(--dark-color);
            margin-bottom: 10px;
        }

        .breadcrumb {
            display: flex;
            list-style: none;
            font-size: 14px;
        }

        .breadcrumb li {
            margin-right: 5px;
        }

        .breadcrumb li:not(:last-child)::after {
            content: '/';
            margin-left: 5px;
            color: #999;
        }

        .card {
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            padding: 20px;
            margin-bottom: 20px;
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 1px solid #eee;
        }

        .card-title {
            font-size: 18px;
            font-weight: bold;
            color: var(--dark-color);
        }

        .btn-primary {
            background-color: var(--primary-color);
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 5px;
            cursor: pointer;
            font-weight: 600;
            transition: background-color 0.3s;
        }

        .btn-primary:hover {
            background-color: var(--secondary-color);
        }

        .table-container {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }

        th {
            background-color: #f8f9fa;
            font-weight: 600;
            color: var(--dark-color);
        }

        tr:hover {
            background-color: #f8f9fa;
        }

        .action-buttons {
            display: flex;
            gap: 5px;
        }

        .btn-action {
            padding: 5px 10px;
            border: none;
            border-radius: 3px;
            cursor: pointer;
            font-size: 14px;
            transition: background-color 0.3s;
        }

        .btn-edit {
            background-color: var(--warning-color);
            color: white;
        }

        .btn-edit:hover {
            background-color: #e67e22;
        }

        .btn-delete {
            background-color: var(--danger-color);
            color: white;
        }

        .btn-delete:hover {
            background-color: #c0392b;
        }

        .form-row {
            display: flex;
            flex-wrap: wrap;
            margin: 0 -10px;
        }

        .form-col {
            flex: 1;
            min-width: 200px;
            padding: 0 10px;
            margin-bottom: 15px;
        }

        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 1000;
            overflow-y: auto;
        }

        .modal-content {
            background-color: white;
            margin: 50px auto;
            padding: 20px;
            border-radius: 10px;
            width: 90%;
            max-width: 600px;
            position: relative;
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 1px solid #eee;
        }

        .modal-title {
            font-size: 20px;
            font-weight: bold;
            color: var(--dark-color);
        }

        .close-btn {
            background: none;
            border: none;
            font-size: 24px;
            cursor: pointer;
            color: #999;
        }

        .close-btn:hover {
            color: var(--dark-color);
        }

        .modal-footer {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 20px;
            padding-top: 10px;
            border-top: 1px solid #eee;
        }

        .btn-secondary {
            background-color: #6c757d;
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 5px;
            cursor: pointer;
            font-weight: 600;
        }

        .btn-secondary:hover {
            background-color: #5a6268;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 20px;
        }

        .stat-card {
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            padding: 20px;
            display: flex;
            align-items: center;
        }

        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
            font-size: 24px;
            color: white;
        }

        .stat-icon.blue {
            background-color: var(--primary-color);
        }

        .stat-icon.green {
            background-color: var(--success-color);
        }

        .stat-icon.orange {
            background-color: var(--warning-color);
        }

        .stat-icon.red {
            background-color: var(--danger-color);
        }

        .stat-info h3 {
            font-size: 24px;
            margin-bottom: 5px;
            color: var(--dark-color);
        }

        .stat-info p {
            color: #777;
            font-size: 14px;
        }

        .chart-container {
            height: 300px;
            margin-top: 20px;
        }

        .notification {
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 15px 20px;
            border-radius: 5px;
            color: white;
            font-weight: 600;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
            z-index: 2000;
            transform: translateX(120%);
            transition: transform 0.3s ease-out;
        }

        .notification.show {
            transform: translateX(0);
        }

        .notification.success {
            background-color: var(--success-color);
        }

        .notification.error {
            background-color: var(--danger-color);
        }

        .notification.warning {
            background-color: var(--warning-color);
        }

        .notification.info {
            background-color: var(--primary-color);
        }

        /* Responsive Styles */
        @media (max-width: 768px) {
            .dashboard-content {
                flex-direction: column;
            }

            .sidebar {
                width: 100%;
                padding: 10px 0;
            }

            .sidebar-menu {
                display: flex;
                overflow-x: auto;
                padding: 0 10px;
            }

            .sidebar-menu li {
                margin-right: 5px;
                white-space: nowrap;
            }

            .sidebar-menu a {
                padding: 10px 15px;
                border-radius: 5px;
                border-left: none;
            }

            .sidebar-menu a:hover, .sidebar-menu a.active {
                background-color: #f0f0f0;
                border-left: none;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .form-row {
                flex-direction: column;
            }

            .form-col {
                padding: 0;
            }
        }

        /* Loading Spinner */
        .spinner {
            display: none;
            width: 40px;
            height: 40px;
            border: 4px solid rgba(0, 0, 0, 0.1);
            border-radius: 50%;
            border-top-color: var(--primary-color);
            animation: spin 1s ease-in-out infinite;
            margin: 20px auto;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        /* Tabs */
        .tabs {
            display: flex;
            border-bottom: 1px solid #eee;
            margin-bottom: 20px;
        }

        .tab {
            padding: 10px 20px;
            cursor: pointer;
            border-bottom: 2px solid transparent;
            font-weight: 600;
            color: #777;
            transition: all 0.3s;
        }

        .tab:hover {
            color: var(--primary-color);
        }

        .tab.active {
            color: var(--primary-color);
            border-bottom-color: var(--primary-color);
        }

        .tab-content {
            display: none;
        }

        .tab-content.active {
            display: block;
        }
    </style>
</head>
<body>
    <!-- Login Page -->
    <div class="login-container" id="loginPage">
        <div class="login-content">
            <div class="login-card">
                <div class="logo-container">
                    <img src="logo-smk-al-intisab.png" alt="Logo SMK AL INTISAB" class="logo">
                </div>
                <h1 class="welcome-text">Selamat Datang Di LMS SMK AL INTISAB</h1>
                <form id="loginForm">
                    <div class="form-group">
                        <label for="username">Username</label>
                        <input type="text" id="username" class="form-control" placeholder="Masukkan username" required>
                    </div>
                    <div class="form-group">
                        <label for="password">Password</label>
                        <input type="password" id="password" class="form-control" placeholder="Masukkan password" required>
                    </div>
                    <button type="submit" class="btn">Login</button>
                </form>
            </div>
        </div>
        <div class="login-footer">
            <div class="contact-info">Hubungi Admin Jika Terkendala</div>
            <a href="https://wa.me/6285141606925" target="_blank" class="whatsapp-link">
                <i class="fab fa-whatsapp"></i> 085141606925 (Agus)
            </a>
        </div>
    </div>

    <!-- Admin Dashboard -->
    <div class="dashboard-container" id="adminDashboard">
        <header class="dashboard-header">
            <div class="dashboard-title">LMS SMK AL INTISAB - Admin</div>
            <div class="user-info">
                <img src="logo-smk-al-intisab.png" alt="Admin" class="user-avatar">
                <span class="user-name">Admin</span>
                <button class="logout-btn" onclick="logout()">Logout</button>
            </div>
        </header>
        <div class="dashboard-content">
            <aside class="sidebar">
                <ul class="sidebar-menu">
                    <li><a href="#" class="active" onclick="showSection('dashboard')"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                    <li><a href="#" onclick="showSection('users')"><i class="fas fa-users"></i> Kelola Data User</a></li>
                    <li><a href="#" onclick="showSection('subjects')"><i class="fas fa-book"></i> Kelola Data Mata Pelajaran</a></li>
                    <li><a href="#" onclick="showSection('finance')"><i class="fas fa-money-bill-wave"></i> Kelola Data Keuangan Siswa</a></li>
                    <li><a href="#" onclick="showSection('info')"><i class="fas fa-info-circle"></i> Kelola Data Informasi Sekolah</a></li>
                    <li><a href="#" onclick="showSection('library')"><i class="fas fa-book-open"></i> Kelola Perpustakaan</a></li>
                    <li><a href="#" onclick="showSection('attendance')"><i class="fas fa-user-check"></i> Kelola Rekap Kehadiran Siswa</a></li>
                    <li><a href="#" onclick="showSection('grades')"><i class="fas fa-chart-line"></i> Kelola Rekap Nilai Siswa</a></li>
                </ul>
            </aside>
            <main class="main-content">
                <!-- Dashboard Section -->
                <section id="dashboardSection" class="content-section">
                    <div class="content-header">
                        <h2 class="content-title">Dashboard</h2>
                        <ul class="breadcrumb">
                            <li>Home</li>
                            <li>Dashboard</li>
                        </ul>
                    </div>
                    
                    <div class="stats-grid">
                        <div class="stat-card">
                            <div class="stat-icon blue">
                                <i class="fas fa-users"></i>
                            </div>
                            <div class="stat-info">
                                <h3>256</h3>
                                <p>Total Siswa</p>
                            </div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-icon green">
                                <i class="fas fa-chalkboard-teacher"></i>
                            </div>
                            <div class="stat-info">
                                <h3>35</h3>
                                <p>Total Guru</p>
                            </div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-icon orange">
                                <i class="fas fa-book"></i>
                            </div>
                            <div class="stat-info">
                                <h3>42</h3>
                                <p>Total Mata Pelajaran</p>
                            </div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-icon red">
                                <i class="fas fa-book-open"></i>
                            </div>
                            <div class="stat-info">
                                <h3>1,250</h3>
                                <p>Total Buku</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Grafik Pengunjung</h3>
                        </div>
                        <div class="chart-container">
                            <canvas id="visitorChart"></canvas>
                        </div>
                    </div>
                </section>
                
                <!-- Users Section -->
                <section id="usersSection" class="content-section" style="display: none;">
                    <div class="content-header">
                        <h2 class="content-title">Kelola Data User</h2>
                        <ul class="breadcrumb">
                            <li>Home</li>
                            <li>Kelola Data User</li>
                        </ul>
                    </div>
                    
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Data User</h3>
                            <button class="btn-primary" onclick="openModal('userModal')">Tambah User</button>
                        </div>
                        <div class="table-container">
                            <table>
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Nama Lengkap</th>
                                        <th>NIP/NUPTK/NISN/NIK</th>
                                        <th>Peran</th>
                                        <th>Kelas/Jabatan</th>
                                        <th>Tempat Lahir</th>
                                        <th>Tanggal Lahir</th>
                                        <th>No. Kartu RFID</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>1</td>
                                        <td>Ahmad Fauzi</td>
                                        <td>198506152010011001</td>
                                        <td>Guru</td>
                                        <td>Guru Matematika</td>
                                        <td>Surabaya</td>
                                        <td>15 Juni 1985</td>
                                        <td>RF001</td>
                                        <td>
                                            <div class="action-buttons">
                                                <button class="btn-action btn-edit">Edit</button>
                                                <button class="btn-action btn-delete">Hapus</button>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>2</td>
                                        <td>Siti Nurhaliza</td>
                                        <td>2021050120230001</td>
                                        <td>Siswa</td>
                                        <td>XI RPL 1</td>
                                        <td>Malang</td>
                                        <td>01 Mei 2005</td>
                                        <td>RF101</td>
                                        <td>
                                            <div class="action-buttons">
                                                <button class="btn-action btn-edit">Edit</button>
                                                <button class="btn-action btn-delete">Hapus</button>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>3</td>
                                        <td>Budi Santoso</td>
                                        <td>197803221998031001</td>
                                        <td>Orang Tua</td>
                                        <td>Orang Tua Siswa</td>
                                        <td>Jakarta</td>
                                        <td>22 Maret 1978</td>
                                        <td>-</td>
                                        <td>
                                            <div class="action-buttons">
                                                <button class="btn-action btn-edit">Edit</button>
                                                <button class="btn-action btn-delete">Hapus</button>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </section>
                
                <!-- Subjects Section -->
                <section id="subjectsSection" class="content-section" style="display: none;">
                    <div class="content-header">
                        <h2 class="content-title">Kelola Data Mata Pelajaran</h2>
                        <ul class="breadcrumb">
                            <li>Home</li>
                            <li>Kelola Data Mata Pelajaran</li>
                        </ul>
                    </div>
                    
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Data Mata Pelajaran</h3>
                            <button class="btn-primary" onclick="openModal('subjectModal')">Tambah Mata Pelajaran</button>
                        </div>
                        <div class="table-container">
                            <table>
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Nama Mata Pelajaran</th>
                                        <th>Kelas</th>
                                        <th>Jurusan</th>
                                        <th>Nama Guru Pengampu</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>1</td>
                                        <td>Matematika</td>
                                        <td>X, XI, XII</td>
                                        <td>Semua Jurusan</td>
                                        <td>Ahmad Fauzi, S.Pd</td>
                                        <td>
                                            <div class="action-buttons">
                                                <button class="btn-action btn-edit">Edit</button>
                                                <button class="btn-action btn-delete">Hapus</button>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>2</td>
                                        <td>Pemrograman Web</td>
                                        <td>XI, XII</td>
                                        <td>RPL</td>
                                        <td>Dewi Lestari, S.Kom</td>
                                        <td>
                                            <div class="action-buttons">
                                                <button class="btn-action btn-edit">Edit</button>
                                                <button class="btn-action btn-delete">Hapus</button>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>3</td>
                                        <td>Bahasa Inggris</td>
                                        <td>X, XI, XII</td>
                                        <td>Semua Jurusan</td>
                                        <td>Siti Aminah, S.Pd</td>
                                        <td>
                                            <div class="action-buttons">
                                                <button class="btn-action btn-edit">Edit</button>
                                                <button class="btn-action btn-delete">Hapus</button>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </section>
                
                <!-- Finance Section -->
                <section id="financeSection" class="content-section" style="display: none;">
                    <div class="content-header">
                        <h2 class="content-title">Kelola Data Keuangan Siswa</h2>
                        <ul class="breadcrumb">
                            <li>Home</li>
                            <li>Kelola Data Keuangan Siswa</li>
                        </ul>
                    </div>
                    
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Data Keuangan Siswa</h3>
                            <button class="btn-primary" onclick="openModal('financeModal')">Tambah Data Keuangan</button>
                        </div>
                        <div class="table-container">
                            <table>
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Nama Siswa</th>
                                        <th>Kelas</th>
                                        <th>Nominal</th>
                                        <th>Keterangan</th>
                                        <th>Status</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>1</td>
                                        <td>Siti Nurhaliza</td>
                                        <td>XI RPL 1</td>
                                        <td>Rp 500.000</td>
                                        <td>SPP Bulan Juni</td>
                                        <td><span style="color: var(--success-color);">Lunas</span></td>
                                        <td>
                                            <div class="action-buttons">
                                                <button class="btn-action btn-edit">Edit</button>
                                                <button class="btn-action btn-delete">Hapus</button>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>2</td>
                                        <td>Budi Pratama</td>
                                        <td>XI TKJ 2</td>
                                        <td>Rp 500.000</td>
                                        <td>SPP Bulan Juni</td>
                                        <td><span style="color: var(--danger-color);">Tunggakan</span></td>
                                        <td>
                                            <div class="action-buttons">
                                                <button class="btn-action btn-edit">Edit</button>
                                                <button class="btn-action btn-delete">Hapus</button>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>3</td>
                                        <td>Rina Wijaya</td>
                                        <td>X MM 1</td>
                                        <td>Rp 1.000.000</td>
                                        <td>Tabungan</td>
                                        <td><span style="color: var(--success-color);">Simpanan</span></td>
                                        <td>
                                            <div class="action-buttons">
                                                <button class="btn-action btn-edit">Edit</button>
                                                <button class="btn-action btn-delete">Hapus</button>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </section>
                
                <!-- Info Section -->
                <section id="infoSection" class="content-section" style="display: none;">
                    <div class="content-header">
                        <h2 class="content-title">Kelola Data Informasi Sekolah</h2>
                        <ul class="breadcrumb">
                            <li>Home</li>
                            <li>Kelola Data Informasi Sekolah</li>
                        </ul>
                    </div>
                    
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Data Informasi Sekolah</h3>
                            <button class="btn-primary" onclick="openModal('infoModal')">Tambah Informasi</button>
                        </div>
                        <div class="table-container">
                            <table>
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Judul Informasi</th>
                                        <th>Link Informasi</th>
                                        <th>Gambar</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>1</td>
                                        <td>Pengumuman Libur Semester Ganjil</td>
                                        <td><a href="#">https://smk-al-intisab.sch.id/pengumuman-libur</a></td>
                                        <td><img src="https://picsum.photos/seed/info1/100/60.jpg" alt="Info" style="width: 100px; height: 60px; object-fit: cover;"></td>
                                        <td>
                                            <div class="action-buttons">
                                                <button class="btn-action btn-edit">Edit</button>
                                                <button class="btn-action btn-delete">Hapus</button>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>2</td>
                                        <td>Jadwal Ujian Tengah Semester</td>
                                        <td><a href="#">https://smk-al-intisab.sch.id/jadwal-uts</a></td>
                                        <td><img src="https://picsum.photos/seed/info2/100/60.jpg" alt="Info" style="width: 100px; height: 60px; object-fit: cover;"></td>
                                        <td>
                                            <div class="action-buttons">
                                                <button class="btn-action btn-edit">Edit</button>
                                                <button class="btn-action btn-delete">Hapus</button>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>3</td>
                                        <td>Kegiatan Ekstrakurikuler Pramuka</td>
                                        <td><a href="#">https://smk-al-intisab.sch.id/ekskul-pramuka</a></td>
                                        <td><img src="https://picsum.photos/seed/info3/100/60.jpg" alt="Info" style="width: 100px; height: 60px; object-fit: cover;"></td>
                                        <td>
                                            <div class="action-buttons">
                                                <button class="btn-action btn-edit">Edit</button>
                                                <button class="btn-action btn-delete">Hapus</button>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </section>
                
                <!-- Library Section -->
                <section id="librarySection" class="content-section" style="display: none;">
                    <div class="content-header">
                        <h2 class="content-title">Kelola Perpustakaan</h2>
                        <ul class="breadcrumb">
                            <li>Home</li>
                            <li>Kelola Perpustakaan</li>
                        </ul>
                    </div>
                    
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Data Buku Perpustakaan</h3>
                            <button class="btn-primary" onclick="openModal('libraryModal')">Tambah Buku</button>
                        </div>
                        <div class="table-container">
                            <table>
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Judul Buku</th>
                                        <th>Pengarang</th>
                                        <th>Penerbit</th>
                                        <th>Link e-Book</th>
                                        <th>Cover Buku</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>1</td>
                                        <td>Pemrograman Web Dasar</td>
                                        <td>Andi Prasetyo</td>
                                        <td>Informatika</td>
                                        <td><a href="#">https://e-book.com/pemrograman-web</a></td>
                                        <td><img src="https://picsum.photos/seed/book1/100/150.jpg" alt="Cover" style="width: 60px; height: 90px; object-fit: cover;"></td>
                                        <td>
                                            <div class="action-buttons">
                                                <button class="btn-action btn-edit">Edit</button>
                                                <button class="btn-action btn-delete">Hapus</button>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>2</td>
                                        <td>Matematika untuk SMK Kelas XI</td>
                                        <td>Siti Nurjanah</td>
                                        <td>Erlangga</td>
                                        <td><a href="#">https://e-book.com/matematika-smk</a></td>
                                        <td><img src="https://picsum.photos/seed/book2/100/150.jpg" alt="Cover" style="width: 60px; height: 90px; object-fit: cover;"></td>
                                        <td>
                                            <div class="action-buttons">
                                                <button class="btn-action btn-edit">Edit</button>
                                                <button class="btn-action btn-delete">Hapus</button>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>3</td>
                                        <td>Bahasa Inggris Komunikatif</td>
                                        <td>John Smith</td>
                                        <td>Gramedia</td>
                                        <td><a href="#">https://e-book.com/bahasa-inggris</a></td>
                                        <td><img src="https://picsum.photos/seed/book3/100/150.jpg" alt="Cover" style="width: 60px; height: 90px; object-fit: cover;"></td>
                                        <td>
                                            <div class="action-buttons">
                                                <button class="btn-action btn-edit">Edit</button>
                                                <button class="btn-action btn-delete">Hapus</button>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </section>
                
                <!-- Attendance Section -->
                <section id="attendanceSection" class="content-section" style="display: none;">
                    <div class="content-header">
                        <h2 class="content-title">Kelola Rekap Kehadiran Siswa</h2>
                        <ul class="breadcrumb">
                            <li>Home</li>
                            <li>Kelola Rekap Kehadiran Siswa</li>
                        </ul>
                    </div>
                    
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Data Kehadiran Siswa</h3>
                            <a href="https://hubinmassmksalintisab.blogspot.com/p/presensi.html" target="_blank" class="btn-primary">Lihat Data RFID</a>
                        </div>
                        <div class="table-container">
                            <table>
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Nama Siswa</th>
                                        <th>Kelas</th>
                                        <th>Bulan</th>
                                        <th>Hadir</th>
                                        <th>Sakit</th>
                                        <th>Izin</th>
                                        <th>Alpa</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>1</td>
                                        <td>Siti Nurhaliza</td>
                                        <td>XI RPL 1</td>
                                        <td>Juni 2023</td>
                                        <td>20</td>
                                        <td>1</td>
                                        <td>0</td>
                                        <td>0</td>
                                        <td>
                                            <div class="action-buttons">
                                                <button class="btn-action btn-edit">Detail</button>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>2</td>
                                        <td>Budi Pratama</td>
                                        <td>XI TKJ 2</td>
                                        <td>Juni 2023</td>
                                        <td>18</td>
                                        <td>0</td>
                                        <td>2</td>
                                        <td>1</td>
                                        <td>
                                            <div class="action-buttons">
                                                <button class="btn-action btn-edit">Detail</button>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>3</td>
                                        <td>Rina Wijaya</td>
                                        <td>X MM 1</td>
                                        <td>Juni 2023</td>
                                        <td>19</td>
                                        <td>1</td>
                                        <td>1</td>
                                        <td>0</td>
                                        <td>
                                            <div class="action-buttons">
                                                <button class="btn-action btn-edit">Detail</button>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </section>
                
                <!-- Grades Section -->
                <section id="gradesSection" class="content-section" style="display: none;">
                    <div class="content-header">
                        <h2 class="content-title">Kelola Rekap Nilai Siswa</h2>
                        <ul class="breadcrumb">
                            <li>Home</li>
                            <li>Kelola Rekap Nilai Siswa</li>
                        </ul>
                    </div>
                    
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Data Nilai Siswa</h3>
                            <button class="btn-primary" onclick="openModal('gradeModal')">Input Nilai</button>
                        </div>
                        <div class="table-container">
                            <table>
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Nama Siswa</th>
                                        <th>Kelas</th>
                                        <th>Mata Pelajaran</th>
                                        <th>Tugas</th>
                                        <th>UTS</th>
                                        <th>UAS</th>
                                        <th>Nilai Akhir</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>1</td>
                                        <td>Siti Nurhaliza</td>
                                        <td>XI RPL 1</td>
                                        <td>Pemrograman Web</td>
                                        <td>85</td>
                                        <td>80</td>
                                        <td>90</td>
                                        <td>85</td>
                                        <td>
                                            <div class="action-buttons">
                                                <button class="btn-action btn-edit">Edit</button>
                                                <button class="btn-action btn-delete">Hapus</button>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>2</td>
                                        <td>Budi Pratama</td>
                                        <td>XI TKJ 2</td>
                                        <td>Jaringan Komputer</td>
                                        <td>75</td>
                                        <td>70</td>
                                        <td>80</td>
                                        <td>75</td>
                                        <td>
                                            <div class="action-buttons">
                                                <button class="btn-action btn-edit">Edit</button>
                                                <button class="btn-action btn-delete">Hapus</button>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>3</td>
                                        <td>Rina Wijaya</td>
                                        <td>X MM 1</td>
                                        <td>Desain Grafis</td>
                                        <td>90</td>
                                        <td>85</td>
                                        <td>95</td>
                                        <td>90</td>
                                        <td>
                                            <div class="action-buttons">
                                                <button class="btn-action btn-edit">Edit</button>
                                                <button class="btn-action btn-delete">Hapus</button>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </section>
            </main>
        </div>
    </div>

    <!-- Teacher Dashboard -->
    <div class="dashboard-container" id="teacherDashboard">
        <header class="dashboard-header">
            <div class="dashboard-title">LMS SMK AL INTISAB - Guru</div>
            <div class="user-info">
                <img src="GuruKu.png" alt="Guru" class="user-avatar">
                <span class="Agus,A.Md.Kom">Guru</span>
                <button class="logout-btn" onclick="logout()">Logout</button>
            </div>
        </header>
        <div class="dashboard-content">
            <aside class="sidebar">
                <ul class="sidebar-menu">
                    <li><a href="#" class="active" onclick="showTeacherSection('dashboard')"><i class="fas fa-tachometer-alt"></i> Beranda</a></li>
                    <li><a href="#" onclick="showTeacherSection('subjects')"><i class="fas fa-book"></i> Kelola Mata Pelajaran</a></li>
                    <li><a href="#" onclick="showTeacherSection('tasks')"><i class="fas fa-tasks"></i> Pemberian Tugas</a></li>
                    <li><a href="#" onclick="showTeacherSection('grading')"><i class="fas fa-clipboard-check"></i> Penilaian Tugas</a></li>
                    <li><a href="#" onclick="showTeacherSection('library')"><i class="fas fa-book-open"></i> Perpustakaan</a></li>
                    <li><a href="#" onclick="showTeacherSection('profile')"><i class="fas fa-user"></i> Profil</a></li>
                </ul>
            </aside>
            <main class="main-content">
                <!-- Teacher Dashboard Section -->
                <section id="teacherDashboardSection" class="content-section">
                    <div class="content-header">
                        <h2 class="content-title">Beranda</h2>
                        <ul class="breadcrumb">
                            <li>Home</li>
                            <li>Beranda</li>
                        </ul>
                    </div>
                    
                    <div class="stats-grid">
                        <div class="stat-card">
                            <div class="stat-icon blue">
                                <i class="fas fa-users"></i>
                            </div>
                            <div class="stat-info">
                                <h3>35</h3>
                                <p>Total Siswa</p>
                            </div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-icon green">
                                <i class="fas fa-tasks"></i>
                            </div>
                            <div class="stat-info">
                                <h3>5</h3>
                                <p>Tugas Aktif</p>
                            </div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-icon orange">
                                <i class="fas fa-clipboard-check"></i>
                            </div>
                            <div class="stat-info">
                                <h3>12</h3>
                                <p>Tugas Dinilai</p>
                            </div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-icon red">
                                <i class="fas fa-book"></i>
                            </div>
                            <div class="stat-info">
                                <h3>3</h3>
                                <p>Mata Pelajaran</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Grafik Pengunjung</h3>
                        </div>
                        <div class="chart-container">
                            <canvas id="teacherVisitorChart"></canvas>
                        </div>
                    </div>
                </section>
                
                <!-- Teacher Subjects Section -->
                <section id="teacherSubjectsSection" class="content-section" style="display: none;">
                    <div class="content-header">
                        <h2 class="content-title">Kelola Mata Pelajaran</h2>
                        <ul class="breadcrumb">
                            <li>Home</li>
                            <li>Kelola Mata Pelajaran</li>
                        </ul>
                    </div>
                    
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Mata Pelajaran Saya</h3>
                            <button class="btn-primary" onclick="openModal('teacherSubjectModal')">Tambah Materi</button>
                        </div>
                        <div class="table-container">
                            <table>
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Nama Mata Pelajaran</th>
                                        <th>Kelas</th>
                                        <th>Jurusan</th>
                                        <th>Jumlah Materi</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>1</td>
                                        <td>Pemrograman Web</td>
                                        <td>XI RPL 1</td>
                                        <td>RPL</td>
                                        <td>12</td>
                                        <td>
                                            <div class="action-buttons">
                                                <button class="btn-action btn-edit">Lihat</button>
                                                <button class="btn-action btn-edit">Edit</button>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>2</td>
                                        <td>Basis Data</td>
                                        <td>XI RPL 1</td>
                                        <td>RPL</td>
                                        <td>8</td>
                                        <td>
                                            <div class="action-buttons">
                                                <button class="btn-action btn-edit">Lihat</button>
                                                <button class="btn-action btn-edit">Edit</button>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>3</td>
                                        <td>Desain Web</td>
                                        <td>XII RPL 1</td>
                                        <td>RPL</td>
                                        <td>10</td>
                                        <td>
                                            <div class="action-buttons">
                                                <button class="btn-action btn-edit">Lihat</button>
                                                <button class="btn-action btn-edit">Edit</button>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </section>
                
                <!-- Teacher Tasks Section -->
                <section id="teacherTasksSection" class="content-section" style="display: none;">
                    <div class="content-header">
                        <h2 class="content-title">Pemberian Tugas</h2>
                        <ul class="breadcrumb">
                            <li>Home</li>
                            <li>Pemberian Tugas</li>
                        </ul>
                    </div>
                    
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Daftar Tugas</h3>
                            <button class="btn-primary" onclick="openModal('teacherTaskModal')">Buat Tugas Baru</button>
                        </div>
                        <div class="table-container">
                            <table>
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Judul Tugas</th>
                                        <th>Mata Pelajaran</th>
                                        <th>Kelas</th>
                                        <th>Tenggat Waktu</th>
                                        <th>Status</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>1</td>
                                        <td>Membuat Form Login dengan HTML dan CSS</td>
                                        <td>Pemrograman Web</td>
                                        <td>XI RPL 1</td>
                                        <td>25 Juni 2023</td>
                                        <td><span style="color: var(--success-color);">Aktif</span></td>
                                        <td>
                                            <div class="action-buttons">
                                                <button class="btn-action btn-edit">Edit</button>
                                                <button class="btn-action btn-delete">Hapus</button>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>2</td>
                                        <td>Query SQL untuk Data Siswa</td>
                                        <td>Basis Data</td>
                                        <td>XI RPL 1</td>
                                        <td>20 Juni 2023</td>
                                        <td><span style="color: var(--warning-color);">Dinilai</span></td>
                                        <td>
                                            <div class="action-buttons">
                                                <button class="btn-action btn-edit">Lihat</button>
                                                <button class="btn-action btn-delete">Hapus</button>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>3</td>
                                        <td>Desain Landing Page</td>
                                        <td>Desain Web</td>
                                        <td>XII RPL 1</td>
                                        <td>30 Juni 2023</td>
                                        <td><span style="color: var(--success-color);">Aktif</span></td>
                                        <td>
                                            <div class="action-buttons">
                                                <button class="btn-action btn-edit">Edit</button>
                                                <button class="btn-action btn-delete">Hapus</button>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </section>
                
                <!-- Teacher Grading Section -->
                <section id="teacherGradingSection" class="content-section" style="display: none;">
                    <div class="content-header">
                        <h2 class="content-title">Penilaian Tugas</h2>
                        <ul class="breadcrumb">
                            <li>Home</li>
                            <li>Penilaian Tugas</li>
                        </ul>
                    </div>
                    
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Tugas yang Perlu Dinilai</h3>
                        </div>
                        <div class="table-container">
                            <table>
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Judul Tugas</th>
                                        <th>Nama Siswa</th>
                                        <th>Kelas</th>
                                        <th>Tanggal Pengumpulan</th>
                                        <th>Status</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>1</td>
                                        <td>Membuat Form Login dengan HTML dan CSS</td>
                                        <td>Siti Nurhaliza</td>
                                        <td>XI RPL 1</td>
                                        <td>23 Juni 2023</td>
                                        <td><span style="color: var(--warning-color);">Belum Dinilai</span></td>
                                        <td>
                                            <div class="action-buttons">
                                                <button class="btn-action btn-edit">Nilai</button>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>2</td>
                                        <td>Membuat Form Login dengan HTML dan CSS</td>
                                        <td>Budi Pratama</td>
                                        <td>XI RPL 1</td>
                                        <td>24 Juni 2023</td>
                                        <td><span style="color: var(--warning-color);">Belum Dinilai</span></td>
                                        <td>
                                            <div class="action-buttons">
                                                <button class="btn-action btn-edit">Nilai</button>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>3</td>
                                        <td>Query SQL untuk Data Siswa</td>
                                        <td>Rina Wijaya</td>
                                        <td>XI RPL 1</td>
                                        <td>18 Juni 2023</td>
                                        <td><span style="color: var(--success-color);">Sudah Dinilai</span></td>
                                        <td>
                                            <div class="action-buttons">
                                                <button class="btn-action btn-edit">Lihat</button>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </section>
                
                <!-- Teacher Library Section -->
                <section id="teacherLibrarySection" class="content-section" style="display: none;">
                    <div class="content-header">
                        <h2 class="content-title">Perpustakaan</h2>
                        <ul class="breadcrumb">
                            <li>Home</li>
                            <li>Perpustakaan</li>
                        </ul>
                    </div>
                    
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Koleksi Buku</h3>
                        </div>
                        <div class="table-container">
                            <table>
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Judul Buku</th>
                                        <th>Pengarang</th>
                                        <th>Penerbit</th>
                                        <th>Link e-Book</th>
                                        <th>Cover Buku</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>1</td>
                                        <td>Pemrograman Web Dasar</td>
                                        <td>Andi Prasetyo</td>
                                        <td>Informatika</td>
                                        <td><a href="#">https://e-book.com/pemrograman-web</a></td>
                                        <td><img src="https://picsum.photos/seed/book1/100/150.jpg" alt="Cover" style="width: 60px; height: 90px; object-fit: cover;"></td>
                                        <td>
                                            <div class="action-buttons">
                                                <button class="btn-action btn-edit">Baca</button>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>2</td>
                                        <td>Matematika untuk SMK Kelas XI</td>
                                        <td>Siti Nurjanah</td>
                                        <td>Erlangga</td>
                                        <td><a href="#">https://e-book.com/matematika-smk</a></td>
                                        <td><img src="https://picsum.photos/seed/book2/100/150.jpg" alt="Cover" style="width: 60px; height: 90px; object-fit: cover;"></td>
                                        <td>
                                            <div class="action-buttons">
                                                <button class="btn-action btn-edit">Baca</button>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>3</td>
                                        <td>Bahasa Inggris Komunikatif</td>
                                        <td>John Smith</td>
                                        <td>Gramedia</td>
                                        <td><a href="#">https://e-book.com/bahasa-inggris</a></td>
                                        <td><img src="https://picsum.photos/seed/book3/100/150.jpg" alt="Cover" style="width: 60px; height: 90px; object-fit: cover;"></td>
                                        <td>
                                            <div class="action-buttons">
                                                <button class="btn-action btn-edit">Baca</button>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </section>
                
                <!-- Teacher Profile Section -->
                <section id="teacherProfileSection" class="content-section" style="display: none;">
                    <div class="content-header">
                        <h2 class="content-title">Profil</h2>
                        <ul class="breadcrumb">
                            <li>Home</li>
                            <li>Profil</li>
                        </ul>
                    </div>
                    
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Data Profil</h3>
                            <button class="btn-primary" onclick="openModal('teacherProfileModal')">Edit Profil</button>
                        </div>
                        <div class="form-row">
                            <div class="form-col">
                                <div class="form-group">
                                    <label for="teacherPhoto">Foto Profil</label>
                                    <div style="text-align: center; margin-bottom: 15px;">
                                        <img src="GuruKu.png" alt="Foto Profil" style="width: 150px; height: 150px; border-radius: 50%; object-fit: cover; border: 3px solid var(--primary-color);">
                                    </div>
                                </div>
                            </div>
                            <div class="form-col">
                                <div class="form-group">
                                    <label for="teacherName">Nama Lengkap</label>
                                    <input type="text" id="teacherName" class="form-control" value="Agus,A.Md.Kom" readonly>
                                </div>
                                <div class="form-group">
                                    <label for="teacherNip">NIP</label>
                                    <input type="text" id="teacherNip" class="form-control" value="198506152010011001" readonly>
                                </div>
                                <div class="form-group">
                                    <label for="teacherPosition">Jabatan</label>
                                    <input type="text" id="teacherPosition" class="form-control" value="Guru Kejuruan RPL" readonly>
                                </div>
                            </div>
                            <div class="form-col">
                                <div class="form-group">
                                    <label for="teacherBirthPlace">Tempat Lahir</label>
                                    <input type="text" id="teacherBirthPlace" class="form-control" value="Jakarta" readonly>
                                </div>
                                <div class="form-group">
                                    <label for="teacherBirthDate">Tanggal Lahir</label>
                                    <input type="text" id="teacherBirthDate" class="form-control" value="15 Maret 1992" readonly>
                                </div>
                                <div class="form-group">
                                    <label for="teacherEmail">Email</label>
                                    <input type="text" id="teacherEmail" class="form-control" value="agusdoang1503@smk-alintisab.sch.id" readonly>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            </main>
        </div>
    </div>

    <!-- Student Dashboard -->
    <div class="dashboard-container" id="studentDashboard">
        <header class="dashboard-header">
            <div class="dashboard-title">LMS SMK AL INTISAB - Siswa</div>
            <div class="user-info">
                <img src="MuridKu.jpeg" alt="Siswa" class="user-avatar">
                <span class="Acep Kurniawan">Siswa</span>
                <button class="logout-btn" onclick="logout()">Logout</button>
            </div>
        </header>
        <div class="dashboard-content">
            <aside class="sidebar">
                <ul class="sidebar-menu">
                    <li><a href="#" class="active" onclick="showStudentSection('dashboard')"><i class="fas fa-tachometer-alt"></i> Beranda</a></li>
                    <li><a href="https://hubinmassmksalintisab.blogspot.com/p/presensi.html" target="_blank"><i class="fas fa-user-check"></i> Daftar Hadir</a></li>
                    <li><a href="#" onclick="showStudentSection('subjects')"><i class="fas fa-book"></i> Materi Pelajaran</a></li>
                    <li><a href="#" onclick="showStudentSection('tasks')"><i class="fas fa-tasks"></i> Tugas</a></li>
                    <li><a href="#" onclick="showStudentSection('finance')"><i class="fas fa-money-bill-wave"></i> Status Keuangan</a></li>
                    <li><a href="#" onclick="showStudentSection('library')"><i class="fas fa-book-open"></i> Perpustakaan</a></li>
                    <li><a href="#" onclick="showStudentSection('profile')"><i class="fas fa-user"></i> Profil</a></li>
                </ul>
            </aside>
            <main class="main-content">
                <!-- Student Dashboard Section -->
                <section id="studentDashboardSection" class="content-section">
                    <div class="content-header">
                        <h2 class="content-title">Beranda</h2>
                        <ul class="breadcrumb">
                            <li>Home</li>
                            <li>Beranda</li>
                        </ul>
                    </div>
                    
                    <div class="stats-grid">
                        <div class="stat-card">
                            <div class="stat-icon blue">
                                <i class="fas fa-calendar-check"></i>
                            </div>
                            <div class="stat-info">
                                <h3>20</h3>
                                <p>Hadir Bulan Ini</p>
                            </div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-icon green">
                                <i class="fas fa-tasks"></i>
                            </div>
                            <div class="stat-info">
                                <h3>3</h3>
                                <p>Tugas Aktif</p>
                            </div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-icon orange">
                                <i class="fas fa-book"></i>
                            </div>
                            <div class="stat-info">
                                <h3>5</h3>
                                <p>Materi Dipelajari</p>
                            </div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-icon red">
                                <i class="fas fa-money-bill-wave"></i>
                            </div>
                            <div class="stat-info">
                                <h3>Lunas</h3>
                                <p>Status Keuangan</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Jadwal Hari Ini</h3>
                        </div>
                        <div class="table-container">
                            <table>
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Jam</th>
                                        <th>Mata Pelajaran</th>
                                        <th>Guru</th>
                                        <th>Ruangan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>1</td>
                                        <td>07:00 - 08:30</td>
                                        <td>Matematika</td>
                                        <td>Ahmad Fauzi, S.Pd</td>
                                        <td>Ruang 301</td>
                                    </tr>
                                    <tr>
                                        <td>2</td>
                                        <td>08:30 - 10:00</td>
                                        <td>Pemrograman Web</td>
                                        <td>Dewi Lestari, S.Kom</td>
                                        <td>Lab Komputer</td>
                                    </tr>
                                    <tr>
                                        <td>3</td>
                                        <td>10:15 - 11:45</td>
                                        <td>Bahasa Inggris</td>
                                        <td>Siti Aminah, S.Pd</td>
                                        <td>Ruang 302</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </section>
                
                <!-- Student Subjects Section -->
                <section id="studentSubjectsSection" class="content-section" style="display: none;">
                    <div class="content-header">
                        <h2 class="content-title">Materi Pelajaran</h2>
                        <ul class="breadcrumb">
                            <li>Home</li>
                            <li>Materi Pelajaran</li>
                        </ul>
                    </div>
                    
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Daftar Materi</h3>
                        </div>
                        <div class="table-container">
                            <table>
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Mata Pelajaran</th>
                                        <th>Judul Materi</th>
                                        <th>Guru</th>
                                        <th>Tanggal Upload</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>1</td>
                                        <td>Pemrograman Web</td>
                                        <td>Pengenalan HTML dan CSS</td>
                                        <td>Dewi Lestari, S.Kom</td>
                                        <td>10 Juni 2023</td>
                                        <td>
                                            <div class="action-buttons">
                                                <button class="btn-action btn-edit">Buka</button>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>2</td>
                                        <td>Matematika</td>
                                        <td>Trigonometri Dasar</td>
                                        <td>Ahmad Fauzi, S.Pd</td>
                                        <td>12 Juni 2023</td>
                                        <td>
                                            <div class="action-buttons">
                                                <button class="btn-action btn-edit">Buka</button>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>3</td>
                                        <td>Bahasa Inggris</td>
                                        <td>Reading Comprehension</td>
                                        <td>Siti Aminah, S.Pd</td>
                                        <td>15 Juni 2023</td>
                                        <td>
                                            <div class="action-buttons">
                                                <button class="btn-action btn-edit">Buka</button>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </section>
                
                <!-- Student Tasks Section -->
                <section id="studentTasksSection" class="content-section" style="display: none;">
                    <div class="content-header">
                        <h2 class="content-title">Tugas</h2>
                        <ul class="breadcrumb">
                            <li>Home</li>
                            <li>Tugas</li>
                        </ul>
                    </div>
                    
                    <div class="tabs">
                        <div class="tab active" onclick="showTab('activeTasks')">Tugas Aktif</div>
                        <div class="tab" onclick="showTab('completedTasks')">Tugas Selesai</div>
                    </div>
                    
                    <div id="activeTasks" class="tab-content active">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Daftar Tugas Aktif</h3>
                            </div>
                            <div class="table-container">
                                <table>
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Judul Tugas</th>
                                            <th>Mata Pelajaran</th>
                                            <th>Tenggat Waktu</th>
                                            <th>Status</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>1</td>
                                            <td>Membuat Form Login dengan HTML dan CSS</td>
                                            <td>Pemrograman Web</td>
                                            <td>25 Juni 2023</td>
                                            <td><span style="color: var(--warning-color);">Belum Dikumpulkan</span></td>
                                            <td>
                                                <div class="action-buttons">
                                                    <button class="btn-action btn-edit">Kumpulkan</button>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>2</td>
                                            <td>Latihan Soal Trigonometri</td>
                                            <td>Matematika</td>
                                            <td>28 Juni 2023</td>
                                            <td><span style="color: var(--warning-color);">Belum Dikumpulkan</span></td>
                                            <td>
                                                <div class="action-buttons">
                                                    <button class="btn-action btn-edit">Kumpulkan</button>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>3</td>
                                            <td>Desain Landing Page</td>
                                            <td>Desain Web</td>
                                            <td>30 Juni 2023</td>
                                            <td><span style="color: var(--warning-color);">Belum Dikumpulkan</span></td>
                                            <td>
                                                <div class="action-buttons">
                                                    <button class="btn-action btn-edit">Kumpulkan</button>
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    
                    <div id="completedTasks" class="tab-content">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Daftar Tugas Selesai</h3>
                            </div>
                            <div class="table-container">
                                <table>
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Judul Tugas</th>
                                            <th>Mata Pelajaran</th>
                                            <th>Tanggal Pengumpulan</th>
                                            <th>Nilai</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>1</td>
                                            <td>Query SQL untuk Data Siswa</td>
                                            <td>Basis Data</td>
                                            <td>18 Juni 2023</td>
                                            <td>85</td>
                                            <td>
                                                <div class="action-buttons">
                                                    <button class="btn-action btn-edit">Lihat</button>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>2</td>
                                            <td>Essay tentang Global Warming</td>
                                            <td>Bahasa Inggris</td>
                                            <td>10 Juni 2023</td>
                                            <td>90</td>
                                            <td>
                                                <div class="action-buttons">
                                                    <button class="btn-action btn-edit">Lihat</button>
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </section>
                
                <!-- Student Finance Section -->
                <section id="studentFinanceSection" class="content-section" style="display: none;">
                    <div class="content-header">
                        <h2 class="content-title">Status Keuangan</h2>
                        <ul class="breadcrumb">
                            <li>Home</li>
                            <li>Status Keuangan</li>
                        </ul>
                    </div>
                    
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Riwayat Pembayaran</h3>
                        </div>
                        <div class="table-container">
                            <table>
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Jenis Pembayaran</th>
                                        <th>Bulan</th>
                                        <th>Nominal</th>
                                        <th>Tanggal Bayar</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>1</td>
                                        <td>SPP</td>
                                        <td>Juni 2025</td>
                                        <td>Rp 200.000</td>
                                        <td>05 Juni 2025</td>
                                        <td><span style="color: var(--success-color);">Lunas</span></td>
                                    </tr>
                                    <tr>
                                        <td>2</td>
                                        <td>SPP</td>
                                        <td>Mei 2025</td>
                                        <td>Rp 200.000</td>
                                        <td>03 Mei 2025</td>
                                        <td><span style="color: var(--success-color);">Lunas</span></td>
                                    </tr>
                                    <tr>
                                        <td>3</td>
                                        <td>Tabungan</td>
                                        <td>Juni 2025</td>
                                        <td>Rp 100.000</td>
                                        <td>10 Juni 2025</td>
                                        <td><span style="color: var(--success-color);">Simpanan</span></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </section>
                
                <!-- Student Library Section -->
                <section id="studentLibrarySection" class="content-section" style="display: none;">
                    <div class="content-header">
                        <h2 class="content-title">Perpustakaan</h2>
                        <ul class="breadcrumb">
                            <li>Home</li>
                            <li>Perpustakaan</li>
                        </ul>
                    </div>
                    
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Koleksi Buku</h3>
                        </div>
                        <div class="table-container">
                            <table>
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Judul Buku</th>
                                        <th>Pengarang</th>
                                        <th>Penerbit</th>
                                        <th>Link e-Book</th>
                                        <th>Cover Buku</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>1</td>
                                        <td>Pemrograman Web Dasar</td>
                                        <td>Andi Prasetyo</td>
                                        <td>Informatika</td>
                                        <td><a href="#">https://e-book.com/pemrograman-web</a></td>
                                        <td><img src="https://picsum.photos/seed/book1/100/150.jpg" alt="Cover" style="width: 60px; height: 90px; object-fit: cover;"></td>
                                        <td>
                                            <div class="action-buttons">
                                                <button class="btn-action btn-edit">Baca</button>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>2</td>
                                        <td>Matematika untuk SMK Kelas XI</td>
                                        <td>Siti Nurjanah</td>
                                        <td>Erlangga</td>
                                        <td><a href="#">https://e-book.com/matematika-smk</a></td>
                                        <td><img src="https://picsum.photos/seed/book2/100/150.jpg" alt="Cover" style="width: 60px; height: 90px; object-fit: cover;"></td>
                                        <td>
                                            <div class="action-buttons">
                                                <button class="btn-action btn-edit">Baca</button>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>3</td>
                                        <td>Bahasa Inggris Komunikatif</td>
                                        <td>John Smith</td>
                                        <td>Gramedia</td>
                                        <td><a href="#">https://e-book.com/bahasa-inggris</a></td>
                                        <td><img src="https://picsum.photos/seed/book3/100/150.jpg" alt="Cover" style="width: 60px; height: 90px; object-fit: cover;"></td>
                                        <td>
                                            <div class="action-buttons">
                                                <button class="btn-action btn-edit">Baca</button>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </section>
                
                <!-- Student Profile Section -->
                <section id="studentProfileSection" class="content-section" style="display: none;">
                    <div class="content-header">
                        <h2 class="content-title">Profil</h2>
                        <ul class="breadcrumb">
                            <li>Home</li>
                            <li>Profil</li>
                        </ul>
                    </div>
                    
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Data Profil</h3>
                            <button class="btn-primary" onclick="openModal('studentProfileModal')">Edit Profil</button>
                        </div>
                        <div class="form-row">
                            <div class="form-col">
                                <div class="form-group">
                                    <label for="studentPhoto">Foto Profil</label>
                                    <div style="text-align: center; margin-bottom: 15px;">
                                        <img src="MuridKu.jpeg" alt="Foto Profil" style="width: 150px; height: 150px; border-radius: 50%; object-fit: cover; border: 3px solid var(--primary-color);">
                                    </div>
                                </div>
                            </div>
                            <div class="form-col">
                                <div class="form-group">
                                    <label for="studentName">Nama Lengkap</label>
                                    <input type="text" id="studentName" class="form-control" value="Acep Kurniawan" readonly>
                                </div>
                                <div class="form-group">
                                    <label for="studentNisn">NISN</label>
                                    <input type="text" id="studentNisn" class="form-control" value="2021050120230001" readonly>
                                </div>
                                <div class="form-group">
                                    <label for="studentClass">Kelas</label>
                                    <input type="text" id="studentClass" class="form-control" value="XI RPL 1" readonly>
                                </div>
                            </div>
                            <div class="form-col">
                                <div class="form-group">
                                    <label for="studentBirthPlace">Tempat Lahir</label>
                                    <input type="text" id="studentBirthPlace" class="form-control" value="Subang" readonly>
                                </div>
                                <div class="form-group">
                                    <label for="studentBirthDate">Tanggal Lahir</label>
                                    <input type="text" id="studentBirthDate" class="form-control" value="01 Mei 2010" readonly>
                                </div>
                                <div class="form-group">
                                    <label for="studentEmail">Email</label>
                                    <input type="text" id="studentEmail" class="form-control" value="acepkurniawan@smk-alintisab.sch.id" readonly>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            </main>
        </div>
    </div>

    <!-- Parent Dashboard -->
    <div class="dashboard-container" id="parentDashboard">
        <header class="dashboard-header">
            <div class="dashboard-title">LMS SMK AL INTISAB - Orang Tua</div>
            <div class="user-info">
                <img src="Ortu.jpeg" alt="Orang Tua" class="user-avatar">
                <span class="Ibu Siti Nurhalizah">Orang Tua</span>
                <button class="logout-btn" onclick="logout()">Logout</button>
            </div>
        </header>
        <div class="dashboard-content">
            <aside class="sidebar">
                <ul class="sidebar-menu">
                    <li><a href="#" class="active" onclick="showParentSection('dashboard')"><i class="fas fa-tachometer-alt"></i> Beranda</a></li>
                    <li><a href="#" onclick="showParentSection('attendance')"><i class="fas fa-user-check"></i> Rekap Kehadiran Siswa</a></li>
                    <li><a href="#" onclick="showParentSection('grades')"><i class="fas fa-chart-line"></i> Rekap Penilaian Siswa</a></li>
                    <li><a href="#" onclick="showParentSection('finance')"><i class="fas fa-money-bill-wave"></i> Rekap Keuangan Siswa</a></li>
                </ul>
            </aside>
            <main class="main-content">
                <!-- Parent Dashboard Section -->
                <section id="parentDashboardSection" class="content-section">
                    <div class="content-header">
                        <h2 class="content-title">Beranda</h2>
                        <ul class="breadcrumb">
                            <li>Home</li>
                            <li>Beranda</li>
                        </ul>
                    </div>
                    
                    <div class="stats-grid">
                        <div class="stat-card">
                            <div class="stat-icon blue">
                                <i class="fas fa-user-graduate"></i>
                            </div>
                            <div class="stat-info">
                                <h3>Acep Kurniawan</h3>
                                <p>Nama Siswa</p>
                            </div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-icon green">
                                <i class="fas fa-calendar-check"></i>
                            </div>
                            <div class="stat-info">
                                <h3>20</h3>
                                <p>Hadir Bulan Ini</p>
                            </div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-icon orange">
                                <i class="fas fa-chart-line"></i>
                            </div>
                            <div class="stat-info">
                                <h3>85</h3>
                                <p>Rata-rata Nilai</p>
                            </div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-icon red">
                                <i class="fas fa-money-bill-wave"></i>
                            </div>
                            <div class="stat-info">
                                <h3>Lunas</h3>
                                <p>Status Keuangan</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Informasi Terkini</h3>
                        </div>
                        <div class="table-container">
                            <table>
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Judul Informasi</th>
                                        <th>Tanggal</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>1</td>
                                        <td>Pengumuman Libur Semester Genap</td>
                                        <td>15 Juni 2025</td>
                                        <td>
                                            <div class="action-buttons">
                                                <button class="btn-action btn-edit">Lihat</button>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>2</td>
                                        <td>Jadwal Ujian Semester Genap</td>
                                        <td>10 Juni 2025</td>
                                        <td>
                                            <div class="action-buttons">
                                                <button class="btn-action btn-edit">Lihat</button>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>3</td>
                                        <td>Kegiatan Ekstrakurikuler Pramuka</td>
                                        <td>05 Juni 2025</td>
                                        <td>
                                            <div class="action-buttons">
                                                <button class="btn-action btn-edit">Lihat</button>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </section>
                
                <!-- Parent Attendance Section -->
                <section id="parentAttendanceSection" class="content-section" style="display: none;">
                    <div class="content-header">
                        <h2 class="content-title">Rekap Kehadiran Siswa</h2>
                        <ul class="breadcrumb">
                            <li>Home</li>
                            <li>Rekap Kehadiran Siswa</li>
                        </ul>
                    </div>
                    
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Data Kehadiran Siswa</h3>
                        </div>
                        <div class="table-container">
                            <table>
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Bulan</th>
                                        <th>Hadir</th>
                                        <th>Sakit</th>
                                        <th>Izin</th>
                                        <th>Alpa</th>
                                        <th>Presentase</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>1</td>
                                        <td>Juni 2025</td>
                                        <td>20</td>
                                        <td>1</td>
                                        <td>0</td>
                                        <td>0</td>
                                        <td>95.2%</td>
                                    </tr>
                                    <tr>
                                        <td>2</td>
                                        <td>Mei 2025</td>
                                        <td>19</td>
                                        <td>0</td>
                                        <td>2</td>
                                        <td>0</td>
                                        <td>90.5%</td>
                                    </tr>
                                    <tr>
                                        <td>3</td>
                                        <td>April 2025</td>
                                        <td>18</td>
                                        <td>1</td>
                                        <td>1</td>
                                        <td>1</td>
                                        <td>85.7%</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </section>
                
                <!-- Parent Grades Section -->
                <section id="parentGradesSection" class="content-section" style="display: none;">
                    <div class="content-header">
                        <h2 class="content-title">Rekap Penilaian Siswa</h2>
                        <ul class="breadcrumb">
                            <li>Home</li>
                            <li>Rekap Penilaian Siswa</li>
                        </ul>
                    </div>
                    
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Data Nilai Siswa</h3>
                        </div>
                        <div class="table-container">
                            <table>
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Mata Pelajaran</th>
                                        <th>Tugas</th>
                                        <th>UTS</th>
                                        <th>UAS</th>
                                        <th>Nilai Akhir</th>
                                        <th>Predikat</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>1</td>
                                        <td>Pemrograman Web</td>
                                        <td>85</td>
                                        <td>80</td>
                                        <td>90</td>
                                        <td>85</td>
                                        <td>B</td>
                                    </tr>
                                    <tr>
                                        <td>2</td>
                                        <td>Basis Data</td>
                                        <td>80</td>
                                        <td>75</td>
                                        <td>85</td>
                                        <td>80</td>
                                        <td>B</td>
                                    </tr>
                                    <tr>
                                        <td>3</td>
                                        <td>Matematika</td>
                                        <td>75</td>
                                        <td>70</td>
                                        <td>80</td>
                                        <td>75</td>
                                        <td>C</td>
                                    </tr>
                                    <tr>
                                        <td>4</td>
                                        <td>Bahasa Inggris</td>
                                        <td>90</td>
                                        <td>85</td>
                                        <td>95</td>
                                        <td>90</td>
                                        <td>A</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </section>
                
                <!-- Parent Finance Section -->
                <section id="parentFinanceSection" class="content-section" style="display: none;">
                    <div class="content-header">
                        <h2 class="content-title">Rekap Keuangan Siswa</h2>
                        <ul class="breadcrumb">
                            <li>Home</li>
                            <li>Rekap Keuangan Siswa</li>
                        </ul>
                    </div>
                    
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Riwayat Pembayaran</h3>
                        </div>
                        <div class="table-container">
                            <table>
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Jenis Pembayaran</th>
                                        <th>Bulan</th>
                                        <th>Nominal</th>
                                        <th>Tanggal Bayar</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>1</td>
                                        <td>SPP</td>
                                        <td>April 2025</td>
                                        <td>Rp 200.000</td>
                                        <td>05 April 2025</td>
                                        <td><span style="color: var(--success-color);">Lunas</span></td>
                                    </tr>
                                    <tr>
                                        <td>2</td>
                                        <td>SPP</td>
                                        <td>Mei 2025</td>
                                        <td>Rp 200.000</td>
                                        <td>03 Mei 2025</td>
                                        <td><span style="color: var(--success-color);">Lunas</span></td>
                                    </tr>
                                    <tr>
                                        <td>3</td>
                                        <td>SPP</td>
                                        <td>Juni 2025</td>
                                        <td>Rp 200.000</td>
                                        <td>-</td>
                                        <td><span style="color: var(--danger-color);">Belum Dibayar</span></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div style="margin-top: 20px; padding: 15px; background-color: #f8f9fa; border-radius: 5px; border-left: 4px solid var(--warning-color);">
                            <p style="margin: 0; font-weight: 600; color: var(--dark-color);">Catatan:</p>
                            <p style="margin: 5px 0 0 0;">Jika Terjadi Kesalahan Data Laporan Keuangan Silahkan Langsung Hubungi Bendahara Sekolah di nomor 0877-6099-7040</p>
                        </div>
                    </div>
                </section>
            </main>
        </div>
    </div>

    <!-- Modals -->
    <!-- User Modal -->
    <div id="userModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title">Tambah User Baru</h3>
                <button class="close-btn" onclick="closeModal('userModal')">&times;</button>
            </div>
            <div class="modal-body">
                <div class="form-row">
                    <div class="form-col">
                        <div class="form-group">
                            <label for="userFullName">Nama Lengkap</label>
                            <input type="text" id="userFullName" class="form-control" placeholder="Masukkan nama lengkap">
                        </div>
                    </div>
                    <div class="form-col">
                        <div class="form-group">
                            <label for="userIdNumber">NIP/NUPTK/NISN/NIK</label>
                            <input type="text" id="userIdNumber" class="form-control" placeholder="Masukkan NIP/NUPTK/NISN/NIK">
                        </div>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-col">
                        <div class="form-group">
                            <label for="userRole">Peran</label>
                            <select id="userRole" class="form-control">
                                <option value="">Pilih Peran</option>
                                <option value="guru">Guru</option>
                                <option value="siswa">Siswa</option>
                                <option value="orangtua">Orang Tua</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-col">
                        <div class="form-group">
                            <label for="userClassPosition">Kelas/Jabatan</label>
                            <input type="text" id="userClassPosition" class="form-control" placeholder="Masukkan kelas/jabatan">
                        </div>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-col">
                        <div class="form-group">
                            <label for="userBirthPlace">Tempat Lahir</label>
                            <input type="text" id="userBirthPlace" class="form-control" placeholder="Masukkan tempat lahir">
                        </div>
                    </div>
                    <div class="form-col">
                        <div class="form-group">
                            <label for="userBirthDate">Tanggal Lahir</label>
                            <input type="date" id="userBirthDate" class="form-control">
                        </div>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-col">
                        <div class="form-group">
                            <label for="userRfid">Nomor Kartu RFID</label>
                            <input type="text" id="userRfid" class="form-control" placeholder="Masukkan nomor kartu RFID">
                        </div>
                    </div>
                    <div class="form-col">
                        <div class="form-group">
                            <label for="userUsername">Username</label>
                            <input type="text" id="userUsername" class="form-control" placeholder="Masukkan username">
                        </div>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-col">
                        <div class="form-group">
                            <label for="userPassword">Password</label>
                            <input type="password" id="userPassword" class="form-control" placeholder="Masukkan password">
                        </div>
                    </div>
                    <div class="form-col">
                        <div class="form-group">
                            <label for="userConfirmPassword">Konfirmasi Password</label>
                            <input type="password" id="userConfirmPassword" class="form-control" placeholder="Konfirmasi password">
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn-secondary" onclick="closeModal('userModal')">Batal</button>
                <button class="btn-primary" onclick="saveUser()">Simpan</button>
            </div>
        </div>
    </div>

    <!-- Subject Modal -->
    <div id="subjectModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title">Tambah Mata Pelajaran</h3>
                <button class="close-btn" onclick="closeModal('subjectModal')">&times;</button>
            </div>
            <div class="modal-body">
                <div class="form-row">
                    <div class="form-col">
                        <div class="form-group">
                            <label for="subjectName">Nama Mata Pelajaran</label>
                            <input type="text" id="subjectName" class="form-control" placeholder="Masukkan nama mata pelajaran">
                        </div>
                    </div>
                    <div class="form-col">
                        <div class="form-group">
                            <label for="subjectClass">Kelas</label>
                            <input type="text" id="subjectClass" class="form-control" placeholder="Masukkan kelas">
                        </div>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-col">
                        <div class="form-group">
                            <label for="subjectMajor">Jurusan</label>
                            <select id="subjectMajor" class="form-control">
                                <option value="">Pilih Jurusan</option>
                                <option value="rpl">Rekayasa Perangkat Lunak</option>
                                <option value="tkj">Teknik Komputer dan Jaringan</option>
                                <option value="mm">Multimedia</option>
                                <option value="all">Semua Jurusan</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-col">
                        <div class="form-group">
                            <label for="subjectTeacher">Nama Guru Pengampu</label>
                            <input type="text" id="subjectTeacher" class="form-control" placeholder="Masukkan nama guru pengampu">
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn-secondary" onclick="closeModal('subjectModal')">Batal</button>
                <button class="btn-primary" onclick="saveSubject()">Simpan</button>
            </div>
        </div>
    </div>

    <!-- Finance Modal -->
    <div id="financeModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title">Tambah Data Keuangan</h3>
                <button class="close-btn" onclick="closeModal('financeModal')">&times;</button>
            </div>
            <div class="modal-body">
                <div class="form-row">
                    <div class="form-col">
                        <div class="form-group">
                            <label for="financeStudent">Nama Siswa</label>
                            <select id="financeStudent" class="form-control">
                                <option value="">Pilih Siswa</option>
                                <option value="1">Siti Nurhaliza - XI RPL 1</option>
                                <option value="2">Budi Pratama - XI TKJ 2</option>
                                <option value="3">Rina Wijaya - X MM 1</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-col">
                        <div class="form-group">
                            <label for="financeClass">Kelas</label>
                            <input type="text" id="financeClass" class="form-control" placeholder="Kelas akan otomatis terisi">
                        </div>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-col">
                        <div class="form-group">
                            <label for="financeAmount">Nominal</label>
                            <input type="text" id="financeAmount" class="form-control" placeholder="Masukkan nominal">
                        </div>
                    </div>
                    <div class="form-col">
                        <div class="form-group">
                            <label for="financeType">Keterangan</label>
                            <select id="financeType" class="form-control">
                                <option value="">Pilih Keterangan</option>
                                <option value="tunggakan">Tunggakan</option>
                                <option value="simpanan">Simpanan</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-col">
                        <div class="form-group">
                            <label for="financeDescription">Deskripsi</label>
                            <textarea id="financeDescription" class="form-control" rows="3" placeholder="Masukkan deskripsi"></textarea>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn-secondary" onclick="closeModal('financeModal')">Batal</button>
                <button class="btn-primary" onclick="saveFinance()">Simpan</button>
            </div>
        </div>
    </div>

    <!-- Info Modal -->
    <div id="infoModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title">Tambah Informasi Sekolah</h3>
                <button class="close-btn" onclick="closeModal('infoModal')">&times;</button>
            </div>
            <div class="modal-body">
                <div class="form-row">
                    <div class="form-col">
                        <div class="form-group">
                            <label for="infoTitle">Judul Informasi</label>
                            <input type="text" id="infoTitle" class="form-control" placeholder="Masukkan judul informasi">
                        </div>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-col">
                        <div class="form-group">
                            <label for="infoLink">Link Informasi</label>
                            <input type="text" id="infoLink" class="form-control" placeholder="Masukkan link informasi">
                        </div>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-col">
                        <div class="form-group">
                            <label for="infoImage">Gambar</label>
                            <input type="file" id="infoImage" class="form-control">
                        </div>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-col">
                        <div class="form-group">
                            <label for="infoDescription">Deskripsi</label>
                            <textarea id="infoDescription" class="form-control" rows="5" placeholder="Masukkan deskripsi informasi"></textarea>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn-secondary" onclick="closeModal('infoModal')">Batal</button>
                <button class="btn-primary" onclick="saveInfo()">Simpan</button>
            </div>
        </div>
    </div>

    <!-- Library Modal -->
    <div id="libraryModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title">Tambah Buku</h3>
                <button class="close-btn" onclick="closeModal('libraryModal')">&times;</button>
            </div>
            <div class="modal-body">
                <div class="form-row">
                    <div class="form-col">
                        <div class="form-group">
                            <label for="bookTitle">Judul Buku</label>
                            <input type="text" id="bookTitle" class="form-control" placeholder="Masukkan judul buku">
                        </div>
                    </div>
                    <div class="form-col">
                        <div class="form-group">
                            <label for="bookAuthor">Pengarang</label>
                            <input type="text" id="bookAuthor" class="form-control" placeholder="Masukkan nama pengarang">
                        </div>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-col">
                        <div class="form-group">
                            <label for="bookPublisher">Penerbit</label>
                            <input type="text" id="bookPublisher" class="form-control" placeholder="Masukkan nama penerbit">
                        </div>
                    </div>
                    <div class="form-col">
                        <div class="form-group">
                            <label for="bookYear">Tahun Terbit</label>
                            <input type="text" id="bookYear" class="form-control" placeholder="Masukkan tahun terbit">
                        </div>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-col">
                        <div class="form-group">
                            <label for="bookEbook">Link e-Book</label>
                            <input type="text" id="bookEbook" class="form-control" placeholder="Masukkan link e-book">
                        </div>
                    </div>
                    <div class="form-col">
                        <div class="form-group">
                            <label for="bookCover">Cover Buku</label>
                            <input type="file" id="bookCover" class="form-control">
                        </div>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-col">
                        <div class="form-group">
                            <label for="bookDescription">Deskripsi</label>
                            <textarea id="bookDescription" class="form-control" rows="3" placeholder="Masukkan deskripsi buku"></textarea>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn-secondary" onclick="closeModal('libraryModal')">Batal</button>
                <button class="btn-primary" onclick="saveBook()">Simpan</button>
            </div>
        </div>
    </div>

    <!-- Grade Modal -->
    <div id="gradeModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title">Input Nilai Siswa</h3>
                <button class="close-btn" onclick="closeModal('gradeModal')">&times;</button>
            </div>
            <div class="modal-body">
                <div class="form-row">
                    <div class="form-col">
                        <div class="form-group">
                            <label for="gradeStudent">Nama Siswa</label>
                            <select id="gradeStudent" class="form-control">
                                <option value="">Pilih Siswa</option>
                                <option value="1">Siti Nurhaliza - XI RPL 1</option>
                                <option value="2">Budi Pratama - XI TKJ 2</option>
                                <option value="3">Rina Wijaya - X MM 1</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-col">
                        <div class="form-group">
                            <label for="gradeSubject">Mata Pelajaran</label>
                            <select id="gradeSubject" class="form-control">
                                <option value="">Pilih Mata Pelajaran</option>
                                <option value="1">Pemrograman Web</option>
                                <option value="2">Basis Data</option>
                                <option value="3">Matematika</option>
                                <option value="4">Bahasa Inggris</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-col">
                        <div class="form-group">
                            <label for="gradeTask">Nilai Tugas</label>
                            <input type="number" id="gradeTask" class="form-control" placeholder="Masukkan nilai tugas" min="0" max="100">
                        </div>
                    </div>
                    <div class="form-col">
                        <div class="form-group">
                            <label for="gradeMid">Nilai UTS</label>
                            <input type="number" id="gradeMid" class="form-control" placeholder="Masukkan nilai UTS" min="0" max="100">
                        </div>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-col">
                        <div class="form-group">
                            <label for="gradeFinal">Nilai UAS</label>
                            <input type="number" id="gradeFinal" class="form-control" placeholder="Masukkan nilai UAS" min="0" max="100">
                        </div>
                    </div>
                    <div class="form-col">
                        <div class="form-group">
                            <label for="gradeTotal">Nilai Akhir</label>
                            <input type="number" id="gradeTotal" class="form-control" placeholder="Akan dihitung otomatis" readonly>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn-secondary" onclick="closeModal('gradeModal')">Batal</button>
                <button class="btn-primary" onclick="saveGrade()">Simpan</button>
            </div>
        </div>
    </div>

    <!-- Teacher Subject Modal -->
    <div id="teacherSubjectModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title">Tambah Materi</h3>
                <button class="close-btn" onclick="closeModal('teacherSubjectModal')">&times;</button>
            </div>
            <div class="modal-body">
                <div class="form-row">
                    <div class="form-col">
                        <div class="form-group">
                            <label for="teacherSubject">Mata Pelajaran</label>
                            <select id="teacherSubject" class="form-control">
                                <option value="">Pilih Mata Pelajaran</option>
                                <option value="1">Pemrograman Web</option>
                                <option value="2">Basis Data</option>
                                <option value="3">Desain Web</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-col">
                        <div class="form-group">
                            <label for="teacherClass">Kelas</label>
                            <select id="teacherClass" class="form-control">
                                <option value="">Pilih Kelas</option>
                                <option value="1">XI RPL 1</option>
                                <option value="2">XII RPL 1</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-col">
                        <div class="form-group">
                            <label for="materialTitle">Judul Materi</label>
                            <input type="text" id="materialTitle" class="form-control" placeholder="Masukkan judul materi">
                        </div>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-col">
                        <div class="form-group">
                            <label for="materialContent">Konten Materi</label>
                            <textarea id="materialContent" class="form-control" rows="5" placeholder="Masukkan konten materi"></textarea>
                        </div>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-col">
                        <div class="form-group">
                            <label for="materialFile">File Materi</label>
                            <input type="file" id="materialFile" class="form-control">
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn-secondary" onclick="closeModal('teacherSubjectModal')">Batal</button>
                <button class="btn-primary" onclick="saveMaterial()">Simpan</button>
            </div>
        </div>
    </div>

    <!-- Teacher Task Modal -->
    <div id="teacherTaskModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title">Buat Tugas Baru</h3>
                <button class="close-btn" onclick="closeModal('teacherTaskModal')">&times;</button>
            </div>
            <div class="modal-body">
                <div class="form-row">
                    <div class="form-col">
                        <div class="form-group">
                            <label for="taskTitle">Judul Tugas</label>
                            <input type="text" id="taskTitle" class="form-control" placeholder="Masukkan judul tugas">
                        </div>
                    </div>
                    <div class="form-col">
                        <div class="form-group">
                            <label for="taskSubject">Mata Pelajaran</label>
                            <select id="taskSubject" class="form-control">
                                <option value="">Pilih Mata Pelajaran</option>
                                <option value="1">Pemrograman Web</option>
                                <option value="2">Basis Data</option>
                                <option value="3">Desain Web</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-col">
                        <div class="form-group">
                            <label for="taskClass">Kelas</label>
                            <select id="taskClass" class="form-control">
                                <option value="">Pilih Kelas</option>
                                <option value="1">XI RPL 1</option>
                                <option value="2">XII RPL 1</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-col">
                        <div class="form-group">
                            <label for="taskDeadline">Tenggat Waktu</label>
                            <input type="date" id="taskDeadline" class="form-control">
                        </div>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-col">
                        <div class="form-group">
                            <label for="taskDescription">Deskripsi Tugas</label>
                            <textarea id="taskDescription" class="form-control" rows="5" placeholder="Masukkan deskripsi tugas"></textarea>
                        </div>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-col">
                        <div class="form-group">
                            <label for="taskFile">File Tugas</label>
                            <input type="file" id="taskFile" class="form-control">
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn-secondary" onclick="closeModal('teacherTaskModal')">Batal</button>
                <button class="btn-primary" onclick="saveTask()">Simpan</button>
            </div>
        </div>
    </div>

    <!-- Teacher Profile Modal -->
    <div id="teacherProfileModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title">Edit Profil</h3>
                <button class="close-btn" onclick="closeModal('teacherProfileModal')">&times;</button>
            </div>
            <div class="modal-body">
                <div class="form-row">
                    <div class="form-col">
                        <div class="form-group">
                            <label for="editTeacherPhoto">Foto Profil</label>
                            <input type="file" id="editTeacherPhoto" class="form-control">
                        </div>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-col">
                        <div class="form-group">
                            <label for="editTeacherName">Nama Lengkap</label>
                            <input type="text" id="editTeacherName" class="form-control" value="Ahmad Fauzi, S.Pd">
                        </div>
                    </div>
                    <div class="form-col">
                        <div class="form-group">
                            <label for="editTeacherEmail">Email</label>
                            <input type="text" id="editTeacherEmail" class="form-control" value="ahmad.fauzi@smk-alintisab.sch.id">
                        </div>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-col">
                        <div class="form-group">
                            <label for="editTeacherPhone">Nomor Telepon</label>
                            <input type="text" id="editTeacherPhone" class="form-control" value="081234567890">
                        </div>
                    </div>
                    <div class="form-col">
                        <div class="form-group">
                            <label for="editTeacherAddress">Alamat</label>
                            <input type="text" id="editTeacherAddress" class="form-control" value="Jl. Contoh No. 123, Surabaya">
                        </div>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-col">
                        <div class="form-group">
                            <label for="editTeacherBio">Bio</label>
                            <textarea id="editTeacherBio" class="form-control" rows="3" placeholder="Masukkan bio">Guru Matematika dengan pengalaman 10 tahun mengajar di SMK AL INTISAB.</textarea>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn-secondary" onclick="closeModal('teacherProfileModal')">Batal</button>
                <button class="btn-primary" onclick="saveTeacherProfile()">Simpan</button>
            </div>
        </div>
    </div>

    <!-- Student Profile Modal -->
    <div id="studentProfileModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title">Edit Profil</h3>
                <button class="close-btn" onclick="closeModal('studentProfileModal')">&times;</button>
            </div>
            <div class="modal-body">
                <div class="form-row">
                    <div class="form-col">
                        <div class="form-group">
                            <label for="editStudentPhoto">Foto Profil</label>
                            <input type="file" id="editStudentPhoto" class="form-control">
                        </div>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-col">
                        <div class="form-group">
                            <label for="editStudentName">Nama Lengkap</label>
                            <input type="text" id="editStudentName" class="form-control" value="Siti Nurhaliza">
                        </div>
                    </div>
                    <div class="form-col">
                        <div class="form-group">
                            <label for="editStudentEmail">Email</label>
                            <input type="text" id="editStudentEmail" class="form-control" value="siti.nurhaliza@smk-alintisab.sch.id">
                        </div>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-col">
                        <div class="form-group">
                            <label for="editStudentPhone">Nomor Telepon</label>
                            <input type="text" id="editStudentPhone" class="form-control" value="081234567891">
                        </div>
                    </div>
                    <div class="form-col">
                        <div class="form-group">
                            <label for="editStudentAddress">Alamat</label>
                            <input type="text" id="editStudentAddress" class="form-control" value="Jl. Contoh No. 456, Malang">
                        </div>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-col">
                        <div class="form-group">
                            <label for="editStudentBio">Bio</label>
                            <textarea id="editStudentBio" class="form-control" rows="3" placeholder="Masukkan bio">Siswa kelas XI RPL 1 yang aktif dalam kegiatan ekstrakurikuler dan organisasi sekolah.</textarea>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn-secondary" onclick="closeModal('studentProfileModal')">Batal</button>
                <button class="btn-primary" onclick="saveStudentProfile()">Simpan</button>
            </div>
        </div>
    </div>

    <!-- Notification -->
    <div id="notification" class="notification"></div>

    <!-- Chart.js Library -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <script>
        // Login functionality
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const username = document.getElementById('username').value;
            const password = document.getElementById('password').value;
            
            // Check credentials
            if (username === 'admin' && password === '123abc') {
                showNotification('Login berhasil sebagai Admin', 'success');
                document.getElementById('loginPage').style.display = 'none';
                document.getElementById('adminDashboard').style.display = 'block';
                initAdminCharts();
            } else if (username === 'guruku' && password === '123abc') {
                showNotification('Login berhasil sebagai Guru', 'success');
                document.getElementById('loginPage').style.display = 'none';
                document.getElementById('teacherDashboard').style.display = 'block';
                initTeacherCharts();
            } else if (username === 'muridku' && password === 'abc123') {
                showNotification('Login berhasil sebagai Siswa', 'success');
                document.getElementById('loginPage').style.display = 'none';
                document.getElementById('studentDashboard').style.display = 'block';
            } else if (username === 'ortuku' && password === 'abc123') {
                showNotification('Login berhasil sebagai Orang Tua', 'success');
                document.getElementById('loginPage').style.display = 'none';
                document.getElementById('parentDashboard').style.display = 'block';
            } else {
                showNotification('Username atau password salah', 'error');
            }
        });
        
        // Logout functionality
        function logout() {
            document.getElementById('loginPage').style.display = 'flex';
            document.getElementById('adminDashboard').style.display = 'none';
            document.getElementById('teacherDashboard').style.display = 'none';
            document.getElementById('studentDashboard').style.display = 'none';
            document.getElementById('parentDashboard').style.display = 'none';
            document.getElementById('username').value = '';
            document.getElementById('password').value = '';
            showNotification('Anda telah keluar dari sistem', 'info');
        }
        
        // Show notification
        function showNotification(message, type) {
            const notification = document.getElementById('notification');
            notification.textContent = message;
            notification.className = 'notification ' + type;
            notification.classList.add('show');
            
            setTimeout(() => {
                notification.classList.remove('show');
            }, 3000);
        }
        
        // Modal functionality
        function openModal(modalId) {
            document.getElementById(modalId).style.display = 'block';
        }
        
        function closeModal(modalId) {
            document.getElementById(modalId).style.display = 'none';
        }
        
        // Close modal when clicking outside
        window.onclick = function(event) {
            if (event.target.classList.contains('modal')) {
                event.target.style.display = 'none';
            }
        }
        
        // Admin section navigation
        function showSection(sectionName) {
            // Hide all sections
            const sections = document.querySelectorAll('#adminDashboard .content-section');
            sections.forEach(section => {
                section.style.display = 'none';
            });
            
            // Show selected section
            document.getElementById(sectionName + 'Section').style.display = 'block';
            
            // Update active menu
            const menuItems = document.querySelectorAll('#adminDashboard .sidebar-menu a');
            menuItems.forEach(item => {
                item.classList.remove('active');
            });
            event.target.classList.add('active');
        }
        
        // Teacher section navigation
        function showTeacherSection(sectionName) {
            // Hide all sections
            const sections = document.querySelectorAll('#teacherDashboard .content-section');
            sections.forEach(section => {
                section.style.display = 'none';
            });
            
            // Show selected section
            document.getElementById('teacher' + sectionName.charAt(0).toUpperCase() + sectionName.slice(1) + 'Section').style.display = 'block';
            
            // Update active menu
            const menuItems = document.querySelectorAll('#teacherDashboard .sidebar-menu a');
            menuItems.forEach(item => {
                item.classList.remove('active');
            });
            event.target.classList.add('active');
        }
        
        // Student section navigation
        function showStudentSection(sectionName) {
            // Hide all sections
            const sections = document.querySelectorAll('#studentDashboard .content-section');
            sections.forEach(section => {
                section.style.display = 'none';
            });
            
            // Show selected section
            document.getElementById('student' + sectionName.charAt(0).toUpperCase() + sectionName.slice(1) + 'Section').style.display = 'block';
            
            // Update active menu
            const menuItems = document.querySelectorAll('#studentDashboard .sidebar-menu a');
            menuItems.forEach(item => {
                item.classList.remove('active');
            });
            event.target.classList.add('active');
        }
        
        // Parent section navigation
        function showParentSection(sectionName) {
            // Hide all sections
            const sections = document.querySelectorAll('#parentDashboard .content-section');
            sections.forEach(section => {
                section.style.display = 'none';
            });
            
            // Show selected section
            document.getElementById('parent' + sectionName.charAt(0).toUpperCase() + sectionName.slice(1) + 'Section').style.display = 'block';
            
            // Update active menu
            const menuItems = document.querySelectorAll('#parentDashboard .sidebar-menu a');
            menuItems.forEach(item => {
                item.classList.remove('active');
            });
            event.target.classList.add('active');
        }
        
        // Tab functionality
        function showTab(tabId) {
            // Hide all tabs
            const tabs = document.querySelectorAll('.tab-content');
            tabs.forEach(tab => {
                tab.classList.remove('active');
            });
            
            // Show selected tab
            document.getElementById(tabId).classList.add('active');
            
            // Update active tab button
            const tabButtons = document.querySelectorAll('.tab');
            tabButtons.forEach(button => {
                button.classList.remove('active');
            });
            event.target.classList.add('active');
        }
        
        // Save functions
        function saveUser() {
            showNotification('Data user berhasil disimpan', 'success');
            closeModal('userModal');
        }
        
        function saveSubject() {
            showNotification('Mata pelajaran berhasil disimpan', 'success');
            closeModal('subjectModal');
        }
        
        function saveFinance() {
            showNotification('Data keuangan berhasil disimpan', 'success');
            closeModal('financeModal');
        }
        
        function saveInfo() {
            showNotification('Informasi sekolah berhasil disimpan', 'success');
            closeModal('infoModal');
        }
        
        function saveBook() {
            showNotification('Buku berhasil ditambahkan', 'success');
            closeModal('libraryModal');
        }
        
        function saveGrade() {
            showNotification('Nilai berhasil disimpan', 'success');
            closeModal('gradeModal');
        }
        
        function saveMaterial() {
            showNotification('Materi berhasil ditambahkan', 'success');
            closeModal('teacherSubjectModal');
        }
        
        function saveTask() {
            showNotification('Tugas berhasil dibuat', 'success');
            closeModal('teacherTaskModal');
        }
        
        function saveTeacherProfile() {
            showNotification('Profil berhasil diperbarui', 'success');
            closeModal('teacherProfileModal');
        }
        
        function saveStudentProfile() {
            showNotification('Profil berhasil diperbarui', 'success');
            closeModal('studentProfileModal');
        }
        
        // Initialize charts
        function initAdminCharts() {
            const ctx = document.getElementById('visitorChart').getContext('2d');
            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'],
                    datasets: [{
                        label: 'Pengunjung',
                        data: [65, 78, 90, 81, 56, 55, 40],
                        backgroundColor: 'rgba(52, 152, 219, 0.2)',
                        borderColor: 'rgba(52, 152, 219, 1)',
                        borderWidth: 2,
                        tension: 0.4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    }
                }
            });
        }
        
        function initTeacherCharts() {
            const ctx = document.getElementById('teacherVisitorChart').getContext('2d');
            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'],
                    datasets: [{
                        label: 'Pengunjung',
                        data: [65, 78, 90, 81, 56, 55, 40],
                        backgroundColor: 'rgba(52, 152, 219, 0.5)',
                        borderColor: 'rgba(52, 152, 219, 1)',
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    }
                }
            });
        }
        
        // Auto-calculate grade total
        document.getElementById('gradeTask').addEventListener('input', calculateGradeTotal);
        document.getElementById('gradeMid').addEventListener('input', calculateGradeTotal);
        document.getElementById('gradeFinal').addEventListener('input', calculateGradeTotal);
        
        function calculateGradeTotal() {
            const task = parseFloat(document.getElementById('gradeTask').value) || 0;
            const mid = parseFloat(document.getElementById('gradeMid').value) || 0;
            const final = parseFloat(document.getElementById('gradeFinal').value) || 0;
            
            // Formula: 30% task + 30% mid + 40% final
            const total = (task * 0.3) + (mid * 0.3) + (final * 0.4);
            document.getElementById('gradeTotal').value = total.toFixed(2);
        }
        
        // Auto-fill class based on student selection
        document.getElementById('financeStudent').addEventListener('change', function() {
            const studentId = this.value;
            let className = '';
            
            switch(studentId) {
                case '1':
                    className = 'XI RPL 1';
                    break;
                case '2':
                    className = 'XI TKJ 2';
                    break;
                case '3':
                    className = 'X MM 1';
                    break;
            }
            
            document.getElementById('financeClass').value = className;
        });
    </script>
</body>
</html>