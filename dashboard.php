
<?php
session_start();

if (!isset($_SESSION['nama']) || $_SESSION['nama'] == "") {
    header("Location: index.php");
    exit;
}

$namaPengguna = htmlspecialchars(
    $_SESSION['nama'],
    ENT_QUOTES,
    'UTF-8'
);
?>

<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>DrumHub | Halaman Dashboard</title>

    <!-- Font -->
    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.3.1/index.css"
    >

    <!-- OverlayScrollbars -->
    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.17.1/styles/overlayscrollbars.min.css"
    >

    <!-- Bootstrap Icons -->
    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css"
    >

    <!-- AdminLTE CSS -->
    <link rel="stylesheet" href="adminlte.css">

    <!-- Custom Dashboard Style -->
    <style>
        body {
            font-family: 'Source Sans 3', sans-serif;
        }

        .dashboard-hero {
            background: linear-gradient(
                120deg,
                #172b4d,
                #24577a,
                #267b87
            );
            color: white;
            border-radius: 16px;
            padding: 32px;
            position: relative;
            overflow: hidden;
        }

        .dashboard-hero::after {
            content: "";
            position: absolute;
            width: 250px;
            height: 250px;
            background: rgba(255,255,255,0.07);
            border-radius: 50%;
            right: -65px;
            top: -100px;
        }

        .dashboard-hero h2 {
            font-weight: 700;
            font-size: 29px;
        }

        .dashboard-hero p {
            color: rgba(255,255,255,0.8);
            max-width: 570px;
        }

        .dashboard-hero .btn {
            border-radius: 8px;
            font-weight: 600;
        }

        .dashboard-stat {
            border: none;
            border-radius: 13px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.05);
            height: 100%;
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
        }

        .stat-number {
            font-size: 28px;
            font-weight: 700;
            margin-top: 12px;
            margin-bottom: 0;
        }

        .stat-label {
            color: #78818c;
            font-size: 14px;
        }

        .dashboard-section {
            font-size: 19px;
            font-weight: 700;
            margin-bottom: 17px;
        }

        .quick-card {
            border: 1px solid #e9ecef;
            border-radius: 12px;
            padding: 20px;
            height: 100%;
            display: block;
            text-decoration: none;
            color: inherit;
            transition: 0.2s ease;
            background: var(--bs-body-bg);
        }

        .quick-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 5px 18px rgba(0,0,0,0.08);
            color: inherit;
        }

        .quick-icon {
            width: 45px;
            height: 45px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 11px;
            font-size: 21px;
            margin-bottom: 14px;
        }

        .quick-card h6 {
            font-size: 16px;
            font-weight: 700;
        }

        .quick-card p {
            font-size: 13px;
            color: #78818c;
            margin-bottom: 0;
        }

        .dashboard-panel {
            border: none;
            border-radius: 13px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.05);
            height: 100%;
        }

        .step-item {
            display: flex;
            gap: 13px;
            margin-bottom: 21px;
        }

        .step-number {
            width: 32px;
            height: 32px;
            min-width: 32px;
            background: #eaf2ff;
            color: #2873c8;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
        }

        .step-item h6 {
            font-weight: 700;
            margin-bottom: 3px;
        }

        .step-item p {
            color: #78818c;
            font-size: 13px;
            margin-bottom: 0;
        }

        .empty-state {
            padding: 30px 15px;
            text-align: center;
            color: #89919b;
        }

        .empty-state i {
            font-size: 35px;
            display: block;
            margin-bottom: 10px;
        }

        @media (max-width: 576px) {
            .dashboard-hero {
                padding: 24px;
            }

            .dashboard-hero h2 {
                font-size: 23px;
            }
        }
    </style>
</head>

<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">

<div class="app-wrapper">

    <!-- Header -->
    <?php include('header.php'); ?>

    <!-- Sidebar -->
    <?php include('sidebar.php'); ?>

    <!-- Main Content -->
    <main class="app-main">

        <!-- Page Header -->
        <div class="app-content-header">
            <div class="container-fluid">
                <div class="row align-items-center">
                    <div class="col-sm-6">
                        <h1 class="mb-0 fs-3 fw-bold">Dashboard</h1>
                        <p class="text-secondary mb-0">
                            Ringkasan informasi peminjaman alat drumband.
                        </p>
                    </div>

                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-end">
                            <li class="breadcrumb-item active">
                                Home
                            </li>
                            <li class="breadcrumb-item active">
                                Dashboard
                            </li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <!-- Dashboard Content -->
        <div class="app-content">
            <div class="container-fluid">

                <!-- Welcome Banner -->
                <div class="dashboard-hero mb-4">

                    <h2>
                        Selamat Datang, <?php echo $namaPengguna; ?>!
                    </h2>

                    <p class="mt-2 mb-4 text-justify">
                        Selamat datang di DrumHub, sistem informasi
                        peminjaman dan pengelolaan alat drumband.
                        Temukan alat yang dibutuhkan dan lakukan
                        peminjaman dengan mudah melalui satu platform.
                    </p>

                    <div class="d-flex flex-wrap gap-2">

                        <a href="alat.php" class="btn btn-light">
                            <i class="bi bi-music-note-list me-1"></i>
                            Lihat Daftar Alat
                        </a>

                        <a href="formPeminjaman.php"
                           class="btn btn-outline-light">
                            <i class="bi bi-plus-circle me-1"></i>
                            Ajukan Peminjaman
                        </a>

                    </div>
                </div>


                <!-- Statistic Cards -->
                <h5 class="dashboard-section">
                    Ringkasan Informasi
                </h5>

                <div class="row g-3 mb-4">

                    <!-- Total Alat -->
                    <div class="col-xl-3 col-md-6 col-12">
                        <div class="card dashboard-stat">
                            <div class="card-body">

                                <div class="d-flex justify-content-between align-items-center">

                                    <div>
                                        <span class="stat-label">
                                            Total Alat
                                        </span>

                                        <h3 class="stat-number">—</h3>
                                    </div>

                                    <div class="stat-icon"
                                         style="background:#eaf2ff;color:#2873c8;">
                                        <i class="bi bi-music-note-list"></i>
                                    </div>

                                </div>

                                <small class="text-secondary">
                                    Jumlah inventaris alat
                                </small>

                            </div>
                        </div>
                    </div>


                    <!-- Alat Tersedia -->
                    <div class="col-xl-3 col-md-6 col-12">
                        <div class="card dashboard-stat">
                            <div class="card-body">

                                <div class="d-flex justify-content-between align-items-center">

                                    <div>
                                        <span class="stat-label">
                                            Alat Tersedia
                                        </span>

                                        <h3 class="stat-number">—</h3>
                                    </div>

                                    <div class="stat-icon"
                                         style="background:#e7f7ef;color:#198754;">
                                        <i class="bi bi-check-circle"></i>
                                    </div>

                                </div>

                                <small class="text-secondary">
                                    Alat siap dipinjam
                                </small>

                            </div>
                        </div>
                    </div>


                    <!-- Menunggu Persetujuan -->
                    <div class="col-xl-3 col-md-6 col-12">
                        <div class="card dashboard-stat">
                            <div class="card-body">

                                <div class="d-flex justify-content-between align-items-center">

                                    <div>
                                        <span class="stat-label">
                                            Menunggu Persetujuan
                                        </span>

                                        <h3 class="stat-number">—</h3>
                                    </div>

                                    <div class="stat-icon"
                                         style="background:#fff4df;color:#e09b20;">
                                        <i class="bi bi-clock-history"></i>
                                    </div>

                                </div>

                                <small class="text-secondary">
                                    Pengajuan peminjaman
                                </small>

                            </div>
                        </div>
                    </div>


                    <!-- Sedang Dipinjam -->
                    <div class="col-xl-3 col-md-6 col-12">
                        <div class="card dashboard-stat">
                            <div class="card-body">

                                <div class="d-flex justify-content-between align-items-center">

                                    <div>
                                        <span class="stat-label">
                                            Sedang Dipinjam
                                        </span>

                                        <h3 class="stat-number">—</h3>
                                    </div>

                                    <div class="stat-icon"
                                         style="background:#f0eaff;color:#7952b3;">
                                        <i class="bi bi-clipboard-check"></i>
                                    </div>

                                </div>

                                <small class="text-secondary">
                                    Peminjaman berlangsung
                                </small>

                            </div>
                        </div>
                    </div>

                </div>


                <!-- Quick Access -->
                <h5 class="dashboard-section">
                    Akses Cepat
                </h5>

                <div class="row g-3 mb-4">

                    <div class="col-lg-3 col-md-6 col-12">
                        <a href="alat.php" class="quick-card">

                            <div class="quick-icon"
                                 style="background:#eaf2ff;color:#2873c8;">
                                <i class="bi bi-music-note-list"></i>
                            </div>

                            <h6>Daftar Alat</h6>

                            <p>
                                Lihat informasi dan ketersediaan
                                alat drumband.
                            </p>

                        </a>
                    </div>


                    <div class="col-lg-3 col-md-6 col-12">
                        <a href="formPeminjaman.php" class="quick-card">

                            <div class="quick-icon"
                                 style="background:#e7f7ef;color:#198754;">
                                <i class="bi bi-file-earmark-plus"></i>
                            </div>

                            <h6>Form Peminjaman</h6>

                            <p>
                                Isi formulir untuk mengajukan
                                peminjaman alat.
                            </p>

                        </a>
                    </div>


                    <div class="col-lg-3 col-md-6 col-12">
                        <a href="peminjaman.php" class="quick-card">

                            <div class="quick-icon"
                                 style="background:#fff4df;color:#e09b20;">
                                <i class="bi bi-clipboard-check"></i>
                            </div>

                            <h6>Riwayat Peminjaman</h6>

                            <p>
                                Lihat daftar dan informasi
                                peminjaman alat.
                            </p>

                        </a>
                    </div>


                    <div class="col-lg-3 col-md-6 col-12">
                        <a href="sop.php" class="quick-card">

                            <div class="quick-icon"
                                 style="background:#f0eaff;color:#7952b3;">
                                <i class="bi bi-journal-text"></i>
                            </div>

                            <h6>SOP Peminjaman</h6>

                            <p>
                                Pelajari prosedur dan ketentuan
                                peminjaman alat.
                            </p>

                        </a>
                    </div>

                </div>


                <!-- Bottom Section -->
                <div class="row g-3 mb-4">

                    <!-- Latest Activities -->
                    <div class="col-lg-7">

                        <div class="card dashboard-panel">

                            <div class="card-header bg-transparent py-3">
                                <h5 class="mb-0 fw-bold">
                                    <i class="bi bi-clock-history me-2"></i>
                                    Aktivitas Peminjaman
                                </h5>
                            </div>

                            <div class="card-body p-0">

                                <div class="empty-state">

                                    <i class="bi bi-inbox"></i>

                                    <h6 class="fw-bold">
                                        Belum Ada Aktivitas
                                    </h6>

                                    <p class="mb-3">
                                        Informasi peminjaman terbaru
                                        akan ditampilkan di sini.
                                    </p>

                                    <a href="peminjaman.php"
                                       class="btn btn-sm btn-outline-primary">
                                        Lihat Peminjaman
                                    </a>

                                </div>

                            </div>

                        </div>

                    </div>


                    <!-- Borrowing Guide -->
                    <div class="col-lg-5">

                        <div class="card dashboard-panel">

                            <div class="card-header bg-transparent py-3">
                                <h5 class="mb-0 fw-bold">
                                    <i class="bi bi-list-check me-2"></i>
                                    Alur Peminjaman
                                </h5>
                            </div>

                            <div class="card-body">

                                <div class="step-item">

                                    <div class="step-number">1</div>

                                    <div>
                                        <h6>Pilih Alat</h6>
                                        <p>
                                            Periksa daftar dan
                                            ketersediaan alat.
                                        </p>
                                    </div>

                                </div>


                                <div class="step-item">

                                    <div class="step-number">2</div>

                                    <div>
                                        <h6>Isi Formulir</h6>
                                        <p>
                                            Lengkapi data dan
                                            kebutuhan peminjaman.
                                        </p>
                                    </div>

                                </div>


                                <div class="step-item">

                                    <div class="step-number">3</div>

                                    <div>
                                        <h6>Persetujuan</h6>
                                        <p>
                                            Tunggu verifikasi dari
                                            petugas.
                                        </p>
                                    </div>

                                </div>


                                <div class="step-item mb-0">

                                    <div class="step-number">4</div>

                                    <div>
                                        <h6>Pengembalian</h6>
                                        <p>
                                            Kembalikan alat sesuai
                                            jadwal dan ketentuan.
                                        </p>
                                    </div>

                                </div>

                            </div>

                            <div class="card-footer bg-transparent">

                                <a href="SOPPeminjaman.php"
                                   class="btn btn-outline-primary btn-sm w-100">

                                    <i class="bi bi-book me-1"></i>
                                    Baca SOP Peminjaman

                                </a>

                            </div>

                        </div>

                    </div>

                </div>


                <!-- Important Information -->
                <div class="alert alert-info d-flex align-items-start gap-3">

                    <i class="bi bi-info-circle-fill fs-4"></i>

                    <div>
                        <strong>Informasi Penting</strong>

                        <p class="mb-0">
                            Sebelum mengajukan peminjaman, pastikan
                            alat yang dipilih tersedia dan baca SOP
                            peminjaman agar proses berjalan dengan baik.
                        </p>
                    </div>

                </div>

            </div>
        </div>

    </main>

    <!-- Footer -->
    <?php include('footer.php'); ?>

</div>


<!-- Required JavaScript -->

<!-- OverlayScrollbars -->
<script src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.17.1/browser/overlayscrollbars.browser.es6.min.js"></script>

<!-- Popper -->
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>

<!-- Bootstrap -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.min.js"></script>

<!-- AdminLTE -->
<script src="./js/adminlte.js"></script>

<!-- OverlayScrollbars Configuration -->
<script>
document.addEventListener('DOMContentLoaded', function () {

    const sidebarWrapper = document.querySelector('.sidebar-wrapper');

    const isMobile = window.innerWidth <= 992;

    if (
        sidebarWrapper &&
        !isMobile &&
        globalThis.OverlayScrollbarsGlobal?.OverlayScrollbars
    ) {

        OverlayScrollbarsGlobal.OverlayScrollbars(
            sidebarWrapper,
            {
                scrollbars: {
                    theme: 'os-theme-light',
                    autoHide: 'leave',
                    clickScroll: true
                }
            }
        );

    }

});
</script>

</body>
</html>
