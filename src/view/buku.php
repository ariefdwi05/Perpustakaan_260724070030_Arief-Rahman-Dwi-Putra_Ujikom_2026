<?php

session_start();

/*
|--------------------------------------------------------------------------
| CEK LOGIN
|--------------------------------------------------------------------------
*/

if (
    !isset($_SESSION['login']) ||
    $_SESSION['login'] !== true
) {

    header('Location: ../../index.php');
    exit;

}


/*
|--------------------------------------------------------------------------
| DATA USER
|--------------------------------------------------------------------------
*/

$namaUser = $_SESSION['nama'] ?? 'Administrator';

$username = $_SESSION['username'] ?? '';


/*
|--------------------------------------------------------------------------
| PATH PARTIAL
|--------------------------------------------------------------------------
*/

$navbarPath =
    __DIR__ . '/../../resources/views/partials/navbar.php';


$sidebarPath =
    __DIR__ . '/../../resources/views/partials/sidebar.php';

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
        Data Buku - Perpustakaan
    </title>


    <!-- =====================================================
         BOOTSTRAP CSS
    ====================================================== -->

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >


    <!-- =====================================================
         BOOTSTRAP ICON
    ====================================================== -->

    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
    >


    <!-- =====================================================
         ADMINLTE CSS
    ====================================================== -->

    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/admin-lte@4.0.0/dist/css/adminlte.min.css"
    >


    <!-- =====================================================
         STYLE TAMBAHAN
    ====================================================== -->

    <style>

        .table th {

            white-space: nowrap;

        }


        .card {

            border-radius: 10px;

        }


        .table {

            margin-bottom: 0;

        }


        .btn {

            border-radius: 6px;

        }


        .badge {

            font-size: 0.85rem;

        }


        .app-main {

            min-height: 100vh;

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

                <div class="row align-items-center">

                    <div class="col-sm-6">

                        <h3 class="mb-0">

                            <i class="bi bi-book me-2"></i>

                            Data Buku

                        </h3>

                    </div>


                    <div class="col-sm-6">

                        <ol class="breadcrumb float-sm-end mb-0">

                            <li class="breadcrumb-item">

                                <a href="dashboard.php">

                                    Home

                                </a>

                            </li>

                            <li class="breadcrumb-item active">

                                Data Buku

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
                     CARD DATA BUKU
                ================================================== -->

                <div class="card">


                    <!-- CARD HEADER -->

                    <div class="card-header">

                        <div class="d-flex justify-content-between align-items-center">

                            <h3 class="card-title mb-0">

                                <i class="bi bi-journal-bookmark me-2"></i>

                                Daftar Buku

                            </h3>


                            <button
                                type="button"
                                class="btn btn-primary"
                                id="btnTambah"
                            >

                                <i class="bi bi-plus-circle me-1"></i>

                                Tambah Buku

                            </button>

                        </div>

                    </div>


                    <!-- CARD BODY -->

                    <div class="card-body">


                        <!-- TABLE -->

                        <div class="table-responsive">

                            <table
                                class="table table-bordered table-hover align-middle"
                                id="tabelBuku"
                            >

                                <thead class="table-light">

                                    <tr>

                                        <th
                                            width="60"
                                            class="text-center"
                                        >

                                            No

                                        </th>


                                        <th>

                                            Judul Buku

                                        </th>


                                        <th>

                                            Penulis

                                        </th>


                                        <th>

                                            Penerbit

                                        </th>


                                        <th
                                            width="120"
                                        >

                                            Tahun Terbit

                                        </th>


                                        <th>

                                            Kategori

                                        </th>


                                        <th
                                            width="80"
                                            class="text-center"
                                        >

                                            Stok

                                        </th>


                                        <th
                                            width="130"
                                            class="text-center"
                                        >

                                            Aksi

                                        </th>

                                    </tr>

                                </thead>


                                <tbody id="dataBuku">

                                    <tr>

                                        <td
                                            colspan="8"
                                            class="text-center"
                                        >

                                            <div
                                                class="spinner-border spinner-border-sm text-primary me-2"
                                            ></div>

                                            Memuat data buku...

                                        </td>

                                    </tr>

                                </tbody>

                            </table>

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
     MODAL TAMBAH / EDIT BUKU
====================================================== -->

<div
    class="modal fade"
    id="modalBuku"
    tabindex="-1"
    aria-labelledby="modalTitle"
    aria-hidden="true"
>


    <div class="modal-dialog modal-lg">


        <div class="modal-content">


            <!-- MODAL HEADER -->

            <div class="modal-header">

                <h5
                    class="modal-title"
                    id="modalTitle"
                >

                    <i class="bi bi-book me-2"></i>

                    Tambah Buku

                </h5>


                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="modal"
                    aria-label="Close"
                ></button>

            </div>


            <!-- FORM -->

            <form id="formBuku">


                <!-- MODAL BODY -->

                <div class="modal-body">


                    <!-- ID BUKU -->

                    <input
                        type="hidden"
                        name="id_buku"
                        id="id_buku"
                    >


                    <div class="row">


                        <!-- =================================================
                             JUDUL BUKU
                        ================================================== -->

                        <div class="col-md-12 mb-3">

                            <label
                                for="judul_buku"
                                class="form-label"
                            >

                                Judul Buku

                                <span class="text-danger">

                                    *

                                </span>

                            </label>


                            <input
                                type="text"
                                class="form-control"
                                name="judul_buku"
                                id="judul_buku"
                                placeholder="Masukkan judul buku"
                                required
                            >

                        </div>


                        <!-- =================================================
                             PENULIS
                        ================================================== -->

                        <div class="col-md-6 mb-3">

                            <label
                                for="penulis"
                                class="form-label"
                            >

                                Penulis

                                <span class="text-danger">

                                    *

                                </span>

                            </label>


                            <input
                                type="text"
                                class="form-control"
                                name="penulis"
                                id="penulis"
                                placeholder="Masukkan nama penulis"
                                required
                            >

                        </div>


                        <!-- =================================================
                             PENERBIT
                        ================================================== -->

                        <div class="col-md-6 mb-3">

                            <label
                                for="penerbit"
                                class="form-label"
                            >

                                Penerbit

                                <span class="text-danger">

                                    *

                                </span>

                            </label>


                            <input
                                type="text"
                                class="form-control"
                                name="penerbit"
                                id="penerbit"
                                placeholder="Masukkan nama penerbit"
                                required
                            >

                        </div>


                        <!-- =================================================
                             TAHUN TERBIT
                        ================================================== -->

                        <div class="col-md-4 mb-3">

                            <label
                                for="tahun_terbit"
                                class="form-label"
                            >

                                Tahun Terbit

                                <span class="text-danger">

                                    *

                                </span>

                            </label>


                            <input
                                type="number"
                                class="form-control"
                                name="tahun_terbit"
                                id="tahun_terbit"
                                placeholder="Contoh: 2026"
                                min="1900"
                                max="<?= date('Y'); ?>"
                                required
                            >

                        </div>


                        <!-- =================================================
                             KATEGORI
                        ================================================== -->

                        <div class="col-md-4 mb-3">

                            <label
                                for="kategori"
                                class="form-label"
                            >

                                Kategori

                                <span class="text-danger">

                                    *

                                </span>

                            </label>


                            <select
                                class="form-select"
                                name="kategori"
                                id="kategori"
                                required
                            >

                                <option value="">

                                    -- Pilih Kategori --

                                </option>


                                <option value="Novel">

                                    Novel

                                </option>


                                <option value="Sejarah">

                                    Sejarah

                                </option>


                                <option value="Pendidikan">

                                    Pendidikan

                                </option>


                                <option value="Teknologi">

                                    Teknologi

                                </option>


                                <option value="Psikologi">

                                    Psikologi

                                </option>


                                <option value="Agama">

                                    Agama

                                </option>


                                <option value="Lainnya">

                                    Lainnya

                                </option>

                            </select>

                        </div>


                        <!-- =================================================
                             STOK
                        ================================================== -->

                        <div class="col-md-4 mb-3">

                            <label
                                for="stok"
                                class="form-label"
                            >

                                Stok

                                <span class="text-danger">

                                    *

                                </span>

                            </label>


                            <input
                                type="number"
                                class="form-control"
                                name="stok"
                                id="stok"
                                value="0"
                                min="0"
                                required
                            >

                        </div>


                    </div>

                </div>


                <!-- MODAL FOOTER -->

                <div class="modal-footer">


                    <button
                        type="button"
                        class="btn btn-secondary"
                        data-bs-dismiss="modal"
                    >

                        <i class="bi bi-x-circle me-1"></i>

                        Batal

                    </button>


                    <button
                        type="submit"
                        class="btn btn-primary"
                        id="btnSimpan"
                    >

                        <i class="bi bi-save me-1"></i>

                        Simpan

                    </button>


                </div>


            </form>


        </div>

    </div>

</div>


<!-- =====================================================
     JQUERY
====================================================== -->

<script
    src="https://code.jquery.com/jquery-3.7.1.min.js"
></script>


<!-- =====================================================
     BOOTSTRAP JS
====================================================== -->

<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
></script>


<!-- =====================================================
     ADMINLTE JS
====================================================== -->

<script
    src="https://cdn.jsdelivr.net/npm/admin-lte@4.0.0/dist/js/adminlte.min.js"
></script>


<!-- =====================================================
     SWEETALERT2
====================================================== -->

<script
    src="https://cdn.jsdelivr.net/npm/sweetalert2@11"
></script>


<!-- =====================================================
     BUKU JAVASCRIPT
====================================================== -->

<script
    src="../JS/buku.js"
></script>


</body>

</html>