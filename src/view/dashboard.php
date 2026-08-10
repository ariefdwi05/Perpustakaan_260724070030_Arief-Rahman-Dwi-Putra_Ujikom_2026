<?php

session_start();

/*
|--------------------------------------------------------------------------
| CEK LOGIN
|--------------------------------------------------------------------------
*/

if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {

    header('Location: ../../index.php');

    exit;

}


/*
|--------------------------------------------------------------------------
| DATA USER LOGIN
|--------------------------------------------------------------------------
*/

$namaUser = $_SESSION['nama'] ?? 'Administrator';

$username = $_SESSION['username'] ?? '';


/*
|--------------------------------------------------------------------------
| PATH PARTIAL
|--------------------------------------------------------------------------
|
| dashboard.php:
| src/View/dashboard.php
|
| navbar.php:
| resources/views/partials/navbar.php
|
| sidebar.php:
| resources/views/partials/sidebar.php
|
*/

$navbarPath = __DIR__ . '/../../resources/views/partials/navbar.php';

$sidebarPath = __DIR__ . '/../../resources/views/partials/sidebar.php';


/*
|--------------------------------------------------------------------------
| CEK FILE PARTIAL
|--------------------------------------------------------------------------
*/

if (!file_exists($navbarPath)) {

    die(
        'Navbar tidak ditemukan.<br>' .
        'Path: ' . $navbarPath
    );

}


if (!file_exists($sidebarPath)) {

    die(
        'Sidebar tidak ditemukan.<br>' .
        'Path: ' . $sidebarPath
    );

}

?>
<!DOCTYPE html>

<html lang="id">

<head>


<meta charset="UTF-8">

<meta
    name="viewport"
    content="width=device-width, initial-scale=1.0"
>

<title>
    Dashboard - Perpustakaan
</title>


<!-- =====================================================
     ADMINLTE 4 CSS
====================================================== -->

<link
    rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/admin-lte@4.0.0/dist/css/adminlte.min.css"
>


<!-- =====================================================
     BOOTSTRAP ICONS
====================================================== -->

<link
    rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
>


<!-- =====================================================
     STYLE TAMBAHAN
====================================================== -->

<style>

    .small-box {

        border-radius: 10px;

        overflow: hidden;

    }


    .card {

        border-radius: 10px;

    }


    .card-header {

        font-weight: 600;

    }


    .table th {

        white-space: nowrap;

    }


    #peminjaman-chart {

        min-height: 300px;

    }


    #kategori-chart {

        min-height: 300px;

    }

</style>


</head>

<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">

<div class="app-wrapper">


<!-- =====================================================
     NAVBAR
====================================================== -->

<?php

if (file_exists($navbarPath)) {

    include $navbarPath;

}

?>


<!-- =====================================================
     SIDEBAR
====================================================== -->

<?php

if (file_exists($sidebarPath)) {

    include $sidebarPath;

}

?>


<!-- =====================================================
     MAIN CONTENT
====================================================== -->

<main class="app-main">


    <!-- =================================================
         HEADER
    ================================================== -->

    <div class="app-content-header">

        <div class="container-fluid">

            <div class="row">

                <div class="col-sm-6">

                    <h3 class="mb-0">

                        Dashboard

                    </h3>

                </div>


                <div class="col-sm-6">

                    <ol class="breadcrumb float-sm-end">

                        <li class="breadcrumb-item">

                            <a href="dashboard.php">

                                Home

                            </a>

                        </li>

                        <li class="breadcrumb-item active">

                            Dashboard

                        </li>

                    </ol>

                </div>

            </div>

        </div>

    </div>


    <!-- =================================================
         CONTENT
    ================================================== -->

    <div class="app-content">

        <div class="container-fluid">


            <!-- =================================================
                 SELAMAT DATANG
            ================================================== -->

            <div class="row mb-3">

                <div class="col-12">

                    <div class="card">

                        <div class="card-body">

                            <h4 class="mb-1">

                                Selamat Datang,

                                <strong>

                                    <?= htmlspecialchars($namaUser); ?>

                                </strong>

                            </h4>


                            <p class="text-muted mb-0">

                                Selamat datang di Sistem Informasi
                                Perpustakaan.

                            </p>

                        </div>

                    </div>

                </div>

            </div>


            <!-- =================================================
                 STATISTIK
            ================================================== -->

            <div class="row">


                <!-- TOTAL MAHASISWA -->

                <div class="col-lg-3 col-6">

                    <div class="small-box text-bg-primary">

                        <div class="inner">

                            <h3>
                                7
                            </h3>

                            <p>
                                Total Mahasiswa
                            </p>

                        </div>


                        <i class="small-box-icon bi bi-people"></i>


                        <a
                            href="mahasiswa.php"
                            class="small-box-footer"
                        >

                            Lihat Data

                            <i class="bi bi-arrow-right"></i>

                        </a>

                    </div>

                </div>


                <!-- TOTAL BUKU -->

                <div class="col-lg-3 col-6">

                    <div class="small-box text-bg-success">

                        <div class="inner">

                            <h3>
                                7
                            </h3>

                            <p>
                                Total Buku
                            </p>

                        </div>


                        <i class="small-box-icon bi bi-book"></i>


                        <a
                            href="buku.php"
                            class="small-box-footer"
                        >

                            Lihat Data

                            <i class="bi bi-arrow-right"></i>

                        </a>

                    </div>

                </div>


                <!-- BUKU DIPINJAM -->

                <div class="col-lg-3 col-6">

                    <div class="small-box text-bg-warning">

                        <div class="inner">

                            <h3>
                                2
                            </h3>

                            <p>
                                Buku Sedang Dipinjam
                            </p>

                        </div>


                        <i class="small-box-icon bi bi-bookmark"></i>


                        <a
                            href="transaksi.php"
                            class="small-box-footer"
                        >

                            Lihat Transaksi

                            <i class="bi bi-arrow-right"></i>

                        </a>

                    </div>

                </div>


                <!-- TERLAMBAT -->

                <div class="col-lg-3 col-6">

                    <div class="small-box text-bg-danger">

                        <div class="inner">

                            <h3>
                                2
                            </h3>

                            <p>
                                Peminjaman Terlambat
                            </p>

                        </div>


                        <i class="small-box-icon bi bi-exclamation-triangle"></i>


                        <a
                            href="transaksi.php"
                            class="small-box-footer"
                        >

                            Lihat Transaksi

                            <i class="bi bi-arrow-right"></i>

                        </a>

                    </div>

                </div>

            </div>


            <!-- =================================================
                 GRAFIK
            ================================================== -->

            <div class="row">


                <!-- GRAFIK PEMINJAMAN -->

                <div class="col-lg-7">

                    <div class="card mb-4">

                        <div class="card-header">

                            <h3 class="card-title">

                                Statistik Peminjaman Buku

                            </h3>

                        </div>


                        <div class="card-body">

                            <div
                                id="peminjaman-chart"
                            ></div>

                        </div>

                    </div>

                </div>


                <!-- GRAFIK KATEGORI -->

                <div class="col-lg-5">

                    <div class="card mb-4">

                        <div class="card-header">

                            <h3 class="card-title">

                                Kategori Buku

                            </h3>

                        </div>


                        <div class="card-body">

                            <div
                                id="kategori-chart"
                            ></div>

                        </div>

                    </div>

                </div>

            </div>


            <!-- =================================================
                 TRANSAKSI TERBARU
            ================================================== -->

            <div class="row">


                <!-- TRANSAKSI -->

                <div class="col-md-7">

                    <div class="card mb-4">

                        <div class="card-header">

                            <h3 class="card-title">

                                Transaksi Terbaru

                            </h3>


                            <div class="card-tools">

                                <a
                                    href="transaksi.php"
                                    class="btn btn-primary btn-sm"
                                >

                                    Lihat Semua

                                </a>

                            </div>

                        </div>


                        <div class="card-body p-0">

                            <div class="table-responsive">

                                <table
                                    class="table table-hover mb-0"
                                >

                                    <thead>

                                        <tr>

                                            <th>
                                                No
                                            </th>

                                            <th>
                                                Mahasiswa
                                            </th>

                                            <th>
                                                Buku
                                            </th>

                                            <th>
                                                Status
                                            </th>

                                        </tr>

                                    </thead>


                                    <tbody>


                                        <tr>

                                            <td>
                                                1
                                            </td>

                                            <td>
                                                Ahmad Fauzan
                                            </td>

                                            <td>
                                                Laskar Pelangi
                                            </td>

                                            <td>

                                                <span
                                                    class="badge text-bg-success"
                                                >

                                                    Dikembalikan

                                                </span>

                                            </td>

                                        </tr>


                                        <tr>

                                            <td>
                                                2
                                            </td>

                                            <td>
                                                Siti Nurhaliza
                                            </td>

                                            <td>
                                                Sejarah Indonesia Modern
                                            </td>

                                            <td>

                                                <span
                                                    class="badge text-bg-warning"
                                                >

                                                    Dipinjam

                                                </span>

                                            </td>

                                        </tr>


                                        <tr>

                                            <td>
                                                3
                                            </td>

                                            <td>
                                                Rizky Ramadhan
                                            </td>

                                            <td>
                                                Filosofi Teras
                                            </td>

                                            <td>

                                                <span
                                                    class="badge text-bg-danger"
                                                >

                                                    Terlambat

                                                </span>

                                            </td>

                                        </tr>


                                    </tbody>

                                </table>

                            </div>

                        </div>

                    </div>

                </div>


                <!-- INFORMASI PERPUSTAKAAN -->

                <div class="col-md-5">

                    <div class="card mb-4">

                        <div class="card-header">

                            <h3 class="card-title">

                                Informasi Perpustakaan

                            </h3>

                        </div>


                        <div class="card-body">


                            <!-- MAHASISWA -->

                            <div class="d-flex mb-3">

                                <i
                                    class="bi bi-people fs-3 text-primary me-3"
                                ></i>

                                <div>

                                    <strong>

                                        Mahasiswa

                                    </strong>

                                    <br>

                                    <span class="text-muted">

                                        7 Mahasiswa Terdaftar

                                    </span>

                                </div>

                            </div>


                            <!-- BUKU -->

                            <div class="d-flex mb-3">

                                <i
                                    class="bi bi-book fs-3 text-success me-3"
                                ></i>

                                <div>

                                    <strong>

                                        Koleksi Buku

                                    </strong>

                                    <br>

                                    <span class="text-muted">

                                        7 Buku Terdaftar

                                    </span>

                                </div>

                            </div>


                            <!-- DENDA -->

                            <div class="d-flex">

                                <i
                                    class="bi bi-cash-coin fs-3 text-danger me-3"
                                ></i>

                                <div>

                                    <strong>

                                        Denda

                                    </strong>

                                    <br>

                                    <span class="text-muted">

                                        Denda keterlambatan
                                        Rp1.000/hari

                                    </span>

                                </div>

                            </div>


                        </div>

                    </div>

                </div>

            </div>


        </div>

    </div>

</main>


<!-- =====================================================
     FOOTER
====================================================== -->

<footer class="app-footer">

    <strong>

        Sistem Perpustakaan

    </strong>

    &copy;

    <?= date('Y'); ?>

</footer>


</div>

<!-- =====================================================
     ADMINLTE JS
====================================================== -->

<script
    src="https://cdn.jsdelivr.net/npm/admin-lte@4.0.0/dist/js/adminlte.min.js"
></script>

<!-- =====================================================
     APEXCHARTS
====================================================== -->

<script
    src="https://cdn.jsdelivr.net/npm/apexcharts"
></script>

<!-- =====================================================
     DASHBOARD JAVASCRIPT
====================================================== -->

<script>

document.addEventListener(
    'DOMContentLoaded',
    function () {


        /*
        |--------------------------------------------------------------------------
        | GRAFIK PEMINJAMAN
        |--------------------------------------------------------------------------
        */

        const peminjamanElement =
            document.querySelector(
                '#peminjaman-chart'
            );


        if (
            peminjamanElement &&
            typeof ApexCharts !== 'undefined'
        ) {


            const peminjamanChart =

                new ApexCharts(

                    peminjamanElement,

                    {

                        series: [

                            {

                                name: 'Peminjaman',

                                data: [

                                    5,
                                    8,
                                    6,
                                    10,
                                    7,
                                    12,
                                    9

                                ]

                            }

                        ],


                        chart: {

                            height: 300,

                            type: 'area',

                            toolbar: {

                                show: false

                            }

                        },


                        dataLabels: {

                            enabled: false

                        },


                        stroke: {

                            curve: 'smooth'

                        },


                        xaxis: {

                            categories: [

                                'Januari',
                                'Februari',
                                'Maret',
                                'April',
                                'Mei',
                                'Juni',
                                'Juli'

                            ]

                        }

                    }

                );


            peminjamanChart.render();

        }


        /*
        |--------------------------------------------------------------------------
        | GRAFIK KATEGORI
        |--------------------------------------------------------------------------
        */

        const kategoriElement =
            document.querySelector(
                '#kategori-chart'
            );


        if (
            kategoriElement &&
            typeof ApexCharts !== 'undefined'
        ) {


            const kategoriChart =

                new ApexCharts(

                    kategoriElement,

                    {

                        series: [

                            3,
                            2,
                            2

                        ],


                        labels: [

                            'Novel',
                            'Sejarah',
                            'Psikologi'

                        ],


                        chart: {

                            type: 'donut',

                            height: 300

                        },


                        legend: {

                            position: 'bottom'

                        }

                    }

                );


            kategoriChart.render();

        }


    }

);

</script>

</body>

</html>
