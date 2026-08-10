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


$namaUser =
    $_SESSION['nama']
    ?? 'Administrator';


$username =
    $_SESSION['username']
    ?? '';


/*
|--------------------------------------------------------------------------
| PARTIAL
|--------------------------------------------------------------------------
*/

$navbarPath =
    __DIR__ .
    '/../../resources/views/partials/navbar.php';


$sidebarPath =
    __DIR__ .
    '/../../resources/views/partials/sidebar.php';


if (!file_exists($navbarPath)) {

    die(
        'Navbar tidak ditemukan: ' .
        $navbarPath
    );

}


if (!file_exists($sidebarPath)) {

    die(
        'Sidebar tidak ditemukan: ' .
        $sidebarPath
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
        Data Mahasiswa
    </title>


    <!-- ADMINLTE -->

    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/admin-lte@4.0.0/dist/css/adminlte.min.css"
    >


    <!-- BOOTSTRAP ICON -->

    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
    >

</head>


<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">


<div class="app-wrapper">


    <!-- NAVBAR -->

    <?php include $navbarPath; ?>


    <!-- SIDEBAR -->

    <?php include $sidebarPath; ?>


    <!-- MAIN -->

    <main class="app-main">


        <!-- HEADER -->

        <div class="app-content-header">

            <div class="container-fluid">

                <div class="row">

                    <div class="col-sm-6">

                        <h3 class="mb-0">

                            Data Mahasiswa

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

                                Mahasiswa

                            </li>

                        </ol>

                    </div>

                </div>

            </div>

        </div>


        <!-- CONTENT -->

        <div class="app-content">

            <div class="container-fluid">


                <div class="card">


                    <!-- HEADER -->

                    <div class="card-header">

                        <h3 class="card-title">

                            <i class="bi bi-people me-2"></i>

                            Data Mahasiswa

                        </h3>


                        <div class="card-tools">

                            <button

                                type="button"

                                class="btn btn-primary"

                                id="btnTambah"

                            >

                                <i class="bi bi-plus-circle"></i>

                                Tambah Mahasiswa

                            </button>

                        </div>

                    </div>


                    <!-- BODY -->

                    <div class="card-body">


                        <div class="table-responsive">


                            <table

                                class="
                                    table
                                    table-bordered
                                    table-striped
                                    table-hover
                                "

                                id="tableMahasiswa"

                            >


                                <thead>

                                    <tr>

                                        <th width="5%">

                                            No

                                        </th>

                                        <th>

                                            NIM

                                        </th>

                                        <th>

                                            Nama Mahasiswa

                                        </th>

                                        <th>

                                            Jurusan

                                        </th>

                                        <th>

                                            No. HP

                                        </th>

                                        <th width="18%">

                                            Aksi

                                        </th>

                                    </tr>

                                </thead>


                                <tbody>

                                    <tr>

                                        <td

                                            colspan="6"

                                            class="text-center"

                                        >

                                            Memuat data...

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


    <!-- FOOTER -->

    <footer class="app-footer">

        <strong>

            Sistem Perpustakaan

        </strong>

        &copy;

        <?= date('Y'); ?>

    </footer>


</div>


<!-- =====================================================
     MODAL
====================================================== -->

<div

    class="modal fade"

    id="modalMahasiswa"

    tabindex="-1"

>


    <div class="modal-dialog modal-lg">


        <div class="modal-content">


            <div class="modal-header">


                <h5

                    class="modal-title"

                    id="modalTitle"

                >

                    Tambah Mahasiswa

                </h5>


                <button

                    type="button"

                    class="btn-close"

                    data-bs-dismiss="modal"

                ></button>


            </div>


            <form

                id="formMahasiswa"

                autocomplete="off"

            >


                <div class="modal-body">


                    <!-- NIM LAMA -->

                    <input

                        type="hidden"

                        id="nim_lama"

                        name="nim_lama"

                    >


                    <!-- NIM -->

                    <div class="mb-3">


                        <label

                            class="form-label"

                            for="nim"

                        >

                            NIM

                            <span class="text-danger">

                                *

                            </span>

                        </label>


                        <input

                            type="text"

                            class="form-control"

                            id="nim"

                            name="nim"

                            maxlength="20"

                            required

                        >

                    </div>


                    <!-- NAMA -->

                    <div class="mb-3">


                        <label

                            class="form-label"

                            for="nama_mahasiswa"

                        >

                            Nama Mahasiswa

                            <span class="text-danger">

                                *

                            </span>

                        </label>


                        <input

                            type="text"

                            class="form-control"

                            id="nama_mahasiswa"

                            name="nama_mahasiswa"

                            maxlength="100"

                            required

                        >

                    </div>


                    <!-- JURUSAN -->

                    <div class="mb-3">


                        <label

                            class="form-label"

                            for="jurusan"

                        >

                            Jurusan

                            <span class="text-danger">

                                *

                            </span>

                        </label>


                        <input

                            type="text"

                            class="form-control"

                            id="jurusan"

                            name="jurusan"

                            maxlength="100"

                            required

                        >

                    </div>


                    <!-- NO HP -->

                    <div class="mb-3">


                        <label

                            class="form-label"

                            for="no_hp"

                        >

                            No. HP

                        </label>


                        <input

                            type="text"

                            class="form-control"

                            id="no_hp"

                            name="no_hp"

                            maxlength="15"

                        >

                    </div>


                    <!-- ALAMAT -->

                    <div class="mb-3">


                        <label

                            class="form-label"

                            for="alamat"

                        >

                            Alamat

                        </label>


                        <textarea

                            class="form-control"

                            id="alamat"

                            name="alamat"

                            rows="3"

                        ></textarea>

                    </div>


                </div>


                <div class="modal-footer">


                    <button

                        type="button"

                        class="btn btn-secondary"

                        data-bs-dismiss="modal"

                    >

                        Batal

                    </button>


                    <button

                        type="submit"

                        class="btn btn-primary"

                        id="btnSimpan"

                    >

                        <i class="bi bi-save"></i>

                        Simpan

                    </button>


                </div>


            </form>

        </div>

    </div>

</div>


<!-- JQUERY -->

<script

    src="https://code.jquery.com/jquery-3.7.1.min.js"

></script>


<!-- ADMINLTE -->

<script

    src="https://cdn.jsdelivr.net/npm/admin-lte@4.0.0/dist/js/adminlte.min.js"

></script>


<!-- MAHASISWA JS -->

<script

    src="../JS/mahasiswa.js"

></script>


</body>

</html>