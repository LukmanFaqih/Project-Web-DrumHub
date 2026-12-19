
<?php
session_start();

if (!isset($_SESSION['nama']) || $_SESSION['nama'] == "") {
    header("Location: index.php");
    exit;
}
?>

<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>DrumHub | SOP Peminjaman</title>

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

    <!-- Custom SOP Style -->
    <style>

        body {
            font-family: 'Source Sans 3', sans-serif;
        }

        /* Intro Banner */
        .sop-banner {
            background: linear-gradient(
                120deg,
                #172b4d,
                #24577a,
                #267b87
            );
            color: white;
            padding: 28px;
            border-radius: 14px;
            margin-bottom: 24px;
            position: relative;
            overflow: hidden;
        }

        .sop-banner h2 {
            font-size: 25px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .sop-banner p {
            color: rgba(255,255,255,0.85);
            margin-bottom: 0;
            max-width: 700px;
        }

        .sop-banner-icon {
            position: absolute;
            right: 35px;
            top: 20px;
            font-size: 85px;
            color: rgba(255,255,255,0.13);
        }

        /* Document Information */
        .sop-info {
            border: 1px solid #e9ecef;
            border-radius: 12px;
            background: var(--bs-body-bg);
            padding: 18px;
            margin-bottom: 24px;
        }

        .sop-info-item {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .sop-info-icon {
            width: 42px;
            height: 42px;
            min-width: 42px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #eaf2ff;
            color: #2873c8;
            border-radius: 10px;
            font-size: 20px;
        }

        .sop-info small {
            color: #7d8792;
            display: block;
        }

        .sop-info strong {
            font-size: 14px;
        }

        /* SOP Section Card */
        .sop-card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.045);
            margin-bottom: 20px;
            overflow: hidden;
        }

        .sop-card .card-header {
            background: var(--bs-body-bg);
            border-bottom: 1px solid var(--bs-border-color);
            padding: 17px 22px;
        }

        .sop-card .card-body {
            padding: 22px;
        }

        .sop-heading {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 18px;
            font-weight: 700;
            margin: 0;
        }

        .sop-heading-icon {
            width: 39px;
            height: 39px;
            min-width: 39px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            font-size: 18px;
        }

        .icon-blue {
            background: #eaf2ff;
            color: #2873c8;
        }

        .icon-green {
            background: #e7f7ef;
            color: #198754;
        }

        .icon-orange {
            background: #fff4df;
            color: #df9820;
        }

        .icon-purple {
            background: #f0eaff;
            color: #7952b3;
        }

        .icon-red {
            background: #fdeaea;
            color: #dc3545;
        }

        /* Numbered SOP List */
        .sop-list {
            padding-left: 22px;
            margin-bottom: 0;
        }

        .sop-list li {
            padding-left: 8px;
            margin-bottom: 14px;
            line-height: 1.7;
            color: var(--bs-body-color);
        }

        .sop-list li:last-child {
            margin-bottom: 0;
        }

        .sop-list li::marker {
            color: #2873c8;
            font-weight: 700;
        }

        .sop-list strong {
            font-weight: 700;
        }

        /* Instrument List */
        .instrument-item {
            padding: 15px 16px;
            border: 1px solid var(--bs-border-color);
            border-radius: 10px;
            margin-bottom: 12px;
            display: flex;
            align-items: flex-start;
            gap: 13px;
            transition: 0.2s ease;
        }

        .instrument-item:hover {
            border-color: #8bb7e8;
            background: rgba(40, 115, 200, 0.025);
        }

        .instrument-number {
            width: 32px;
            height: 32px;
            min-width: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #eaf2ff;
            color: #2873c8;
            border-radius: 8px;
            font-weight: 700;
            font-size: 14px;
        }

        .instrument-item h6 {
            font-size: 15px;
            font-weight: 700;
            margin-bottom: 4px;
        }

        .instrument-item p {
            color: var(--bs-secondary-color);
            font-size: 14px;
            line-height: 1.6;
            margin-bottom: 0;
        }

        /* Warning Box */
        .sop-warning {
            border-left: 4px solid #dc3545;
            background: #fff5f5;
            padding: 17px 19px;
            border-radius: 7px;
            color: #842029;
            margin-top: 5px;
        }

        /* Closing */
        .sop-closing {
            background: #eaf2ff;
            border-radius: 12px;
            padding: 22px;
            text-align: center;
            margin-bottom: 25px;
        }

        .sop-closing i {
            font-size: 30px;
            color: #2873c8;
        }

        .sop-closing h5 {
            font-weight: 700;
            margin-top: 8px;
        }

        .sop-closing p {
            color: #64748b;
            margin-bottom: 0;
        }

        @media (max-width: 576px) {

            .sop-banner {
                padding: 23px;
            }

            .sop-banner h2 {
                font-size: 21px;
            }

            .sop-banner-icon {
                font-size: 55px;
                right: 15px;
            }

            .sop-card .card-body {
                padding: 17px;
            }

            .sop-info-item {
                margin-bottom: 13px;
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

                    <div class="col-sm-8">

                        <h1 class="mb-1 fs-3 fw-bold">
                            SOP Peminjaman
                        </h1>

                        <p class="text-secondary mb-0">
                            Standar Operasional Prosedur Peminjaman dan Penggunaan Alat Drumband.
                        </p>

                    </div>

                    <div class="col-sm-4">

                        <ol class="breadcrumb float-sm-end">

                            <li class="breadcrumb-item">
                                <a href="dashboard.php">Home</a>
                            </li>

                            <li class="breadcrumb-item active">
                                SOP Peminjaman
                            </li>

                        </ol>

                    </div>

                </div>

            </div>

        </div>


        <!-- SOP Content -->
        <div class="app-content">

            <div class="container-fluid">


                <!-- Banner -->
                <!-- Document Information -->
                <!-- A. Ketentuan Umum -->
                <div class="card sop-card">

                    <div class="card-header">

                        <h5 class="sop-heading">

                            <span class="sop-heading-icon icon-blue">
                                <i class="bi bi-info-circle"></i>
                            </span>

                            A. Ketentuan Umum

                        </h5>

                    </div>

                    <div class="card-body">

                        <ol class="sop-list">

                            <li>
                                Peminjaman hanya dapat dilakukan oleh
                                anggota drumband yang terdaftar.
                            </li>

                            <li>
                                Peminjam wajib mengisi formulir peminjaman
                                dan mencantumkan alat yang dipinjam sesuai kebutuhan.
                            </li>

                            <li>
                                Alat hanya boleh digunakan untuk kegiatan
                                latihan, pementasan, atau acara resmi drumband.
                            </li>

                            <li>
                                Peminjaman yang melibatkan alat tiup wajib
                                dilakukan oleh pemain yang ditunjuk atau
                                berkompeten, bukan untuk latihan sembarang orang.
                            </li>

                            <li>
                                Alat tidak boleh dipinjamkan kembali kepada
                                pihak lain tanpa izin pengurus atau pelatih.
                            </li>

                        </ol>

                    </div>

                </div>


                <!-- B. Prosedur Peminjaman -->
                <div class="card sop-card">

                    <div class="card-header">

                        <h5 class="sop-heading">

                            <span class="sop-heading-icon icon-green">
                                <i class="bi bi-clipboard-check"></i>
                            </span>

                            B. Prosedur Peminjaman

                        </h5>

                    </div>

                    <div class="card-body">

                        <ol class="sop-list">

                            <li>
                                <strong>Cek Ketersediaan Alat.</strong>
                                Peminjam melihat daftar alat (Snare, Bass Drum,
                                Tenor, Bellira, Quintom, Quatro, Cymbal,
                                Tongkat Mayoret, dan Alat Tiup) dan memastikan
                                statusnya Tersedia.
                            </li>

                            <li>
                                <strong>Isi Formulir Peminjaman.</strong>
                                Peminjam wajib melengkapi data berupa nama
                                peminjam, nama alat, jumlah, tanggal pinjam,
                                tanggal kembali, dan keperluan.
                            </li>

                            <li>
                                <strong>Verifikasi dan Persetujuan.</strong>
                                Pengurus atau pelatih memeriksa pengajuan.
                                Peminjaman disetujui bila alat tersedia
                                dan keperluan jelas.
                            </li>

                            <li>
                                Peminjam menerima alat yang sudah dicek
                                kondisinya dan menandatangani bukti serah
                                terima atau melakukan konfirmasi digital.
                            </li>

                            <li>
                                Alat digunakan sesuai jadwal dan ketentuan
                                yang berlaku.
                            </li>

                            <li>
                                Alat dikembalikan tepat waktu dalam kondisi
                                bersih dan lengkap. Pengurus melakukan
                                pengecekan terhadap alat yang dikembalikan.
                            </li>

                        </ol>

                    </div>

                </div>


                <!-- C. SOP Penggunaan per Alat -->
                <div class="card sop-card">

                    <div class="card-header">

                        <h5 class="sop-heading">

                            <span class="sop-heading-icon icon-orange">
                                <i class="bi bi-music-note-beamed"></i>
                            </span>

                            C. SOP Penggunaan per Alat

                        </h5>

                    </div>

                    <div class="card-body">

                        <p class="text-secondary mb-4">
                            Setiap alat drumband memiliki ketentuan
                            penggunaan dan perawatan yang harus diperhatikan
                            oleh peminjam.
                        </p>


                        <!-- Snare Drum -->
                        <div class="instrument-item">

                            <div class="instrument-number">1</div>

                            <div>

                                <h6>Snare Drum</h6>

                                <p>
                                    Pegang dengan benar, jangan dipukul
                                    dengan benda keras atau sembarangan,
                                    dan simpan kembali setelah latihan.
                                </p>

                            </div>

                        </div>


                        <!-- Bass Drum -->
                        <div class="instrument-item">

                            <div class="instrument-number">2</div>

                            <div>

                                <h6>Bass Drum</h6>

                                <p>
                                    Gunakan dengan tali pengait yang benar,
                                    hindari menjatuhkan atau membenturkan,
                                    dan bersihkan bagian kulitnya setelah pakai.
                                </p>

                            </div>

                        </div>


                        <!-- Tenor -->
                        <div class="instrument-item">

                            <div class="instrument-number">3</div>

                            <div>

                                <h6>Tenor</h6>

                                <p>
                                    Pasang rangka dengan stabil, hindari
                                    kontak dengan air, dan simpan di tempat kering.
                                </p>

                            </div>

                        </div>


                        <!-- Quintom -->
                        <div class="instrument-item">

                            <div class="instrument-number">4</div>

                            <div>

                                <h6>Quintom</h6>

                                <p>
                                    Pastikan rangka atau strap terpasang erat
                                    sebelum digunakan, dan jangan memukul
                                    di luar kulit drumband.
                                </p>

                            </div>

                        </div>


                        <!-- Quatro -->
                        <div class="instrument-item">

                            <div class="instrument-number">5</div>

                            <div>

                                <h6>Quatro</h6>

                                <p>
                                    Perhatikan keseimbangan rangka saat membawa,
                                    gunakan stik sesuai standar, dan bersihkan
                                    setelah pemakaian.
                                </p>

                            </div>

                        </div>


                        <!-- Bellira -->
                        <div class="instrument-item">

                            <div class="instrument-number">6</div>

                            <div>

                                <h6>Bellira</h6>

                                <p>
                                    Pegang dengan lembut, hindari benturan
                                    keras pada logam atau bell, dan bersihkan
                                    dengan kain kering.
                                </p>

                            </div>

                        </div>


                        <!-- Cymbal -->
                        <div class="instrument-item">

                            <div class="instrument-number">7</div>

                            <div>

                                <h6>Cymbal</h6>

                                <p>
                                    Pegang menggunakan simpul atau strap,
                                    hindari menjatuhkan, dan simpan dengan
                                    lapisan pelindung agar tidak berkarat.
                                </p>

                            </div>

                        </div>


                        <!-- Tongkat Mayoret -->
                        <div class="instrument-item">

                            <div class="instrument-number">8</div>

                            <div>

                                <h6>Tongkat Mayoret</h6>

                                <p>
                                    Digunakan hanya oleh mayoret atau petugas
                                    yang ditunjuk. Hindari dibanting atau
                                    dijatuhkan, dan simpan di tempat aman.
                                </p>

                            </div>

                        </div>


                        <!-- Alat Tiup -->
                        <div class="instrument-item mb-0">

                            <div class="instrument-number">9</div>

                            <div>

                                <h6>Alat Tiup</h6>

                                <p>
                                    Wajib dibilas atau dibersihkan setelah
                                    pakai (khusus mouthpiece), tidak dibagikan
                                    tanpa sterilisasi, dan disimpan di case
                                    untuk mencegah karat atau kerusakan.
                                </p>

                            </div>

                        </div>

                    </div>

                </div>


                <!-- D. Larangan -->
                <div class="card sop-card">

                    <div class="card-header">

                        <h5 class="sop-heading">

                            <span class="sop-heading-icon icon-red">
                                <i class="bi bi-shield-exclamation"></i>
                            </span>

                            D. Larangan

                        </h5>

                    </div>

                    <div class="card-body">

                        <ol class="sop-list">

                            <li>
                                Dilarang meminjam alat untuk keperluan
                                pribadi di luar kegiatan drumband.
                            </li>

                            <li>
                                Dilarang memukul atau menggunakan alat
                                dengan cara yang dapat merusak, seperti
                                benturan keras, air, dan panas.
                            </li>

                            <li>
                                Dilarang membawa alat keluar tanpa izin
                                atau tanpa pengawasan pengurus.
                            </li>

                            <li>
                                Dilarang mengembalikan alat dalam keadaan
                                kotor atau rusak tanpa melapor.
                            </li>

                        </ol>

                    </div>

                </div>


                <!-- E. Sanksi dan Tanggung Jawab -->
                <div class="card sop-card">

                    <div class="card-header">

                        <h5 class="sop-heading">

                            <span class="sop-heading-icon icon-purple">
                                <i class="bi bi-exclamation-triangle"></i>
                            </span>

                            E. Sanksi dan Tanggung Jawab

                        </h5>

                    </div>

                    <div class="card-body">

                        <ol class="sop-list">

                            <li>
                                Kerusakan akibat kelalaian menjadi tanggung
                                jawab peminjam. Perbaikan atau penggantian
                                dilakukan sesuai kesepakatan.
                            </li>

                            <li>
                                Keterlambatan pengembalian tanpa alasan
                                dapat dikenai sanksi atau teguran.
                            </li>

                            <li>
                                Peminjam wajib melaporkan kerusakan atau
                                hilangnya alat segera setelah terjadi.
                            </li>

                        </ol>


                        <div class="sop-warning mt-4">

                            <div class="d-flex gap-2">

                                <i class="bi bi-exclamation-circle-fill fs-5"></i>

                                <div>

                                    <strong>Perhatian!</strong>

                                    <p class="mb-0 mt-1">
                                        Setiap peminjam bertanggung jawab
                                        menjaga kondisi dan kelengkapan
                                        alat selama masa peminjaman.
                                        Segala kerusakan atau kehilangan
                                        wajib segera dilaporkan kepada
                                        pengurus atau pelatih.
                                    </p>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>


                <!-- Closing -->
                <div class="sop-closing">

                    <i class="bi bi-music-note-list"></i>

                    <h5>
                        Jaga Alat, Jaga Tanggung Jawab
                    </h5>

                    <p>
                        Mari bersama-sama menjaga dan merawat
                        perlengkapan drumband agar selalu dalam
                        kondisi baik dan siap digunakan.
                    </p>

                </div>


            </div>

        </div>

    </main>


    <!-- Footer -->
    <?php include('footer.php'); ?>


</div>


<!-- Required JavaScript -->

<!-- OverlayScrollbars -->
<script
    src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.17.1/browser/overlayscrollbars.browser.es6.min.js"
    crossorigin="anonymous"
></script>

<!-- Popper -->
<script
    src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
    crossorigin="anonymous"
></script>

<!-- Bootstrap -->
<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.min.js"
    crossorigin="anonymous"
></script>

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
