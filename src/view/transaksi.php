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

$namaUser =
    $_SESSION['nama']
    ??
    'Administrator';


$username =
    $_SESSION['username']
    ??
    '';


/*
|--------------------------------------------------------------------------
| PATH PARTIAL
|--------------------------------------------------------------------------
*/

$navbarPath =
    __DIR__ .
    '/../../resources/views/partials/navbar.php';


$sidebarPath =
    __DIR__ .
    '/../../resources/views/partials/sidebar.php';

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
    Transaksi Perpustakaan
</title>


<!-- BOOTSTRAP -->

<link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    rel="stylesheet"
>


<!-- BOOTSTRAP ICON -->

<link
    rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
>


<!-- ADMINLTE -->

<link
    rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/admin-lte@4.0.0/dist/css/adminlte.min.css"
>


<style>

.table th {

    white-space: nowrap;

}


.card {

    border-radius: 10px;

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

if (
    file_exists($navbarPath)
) {

    include $navbarPath;

}

?>


<!-- =====================================================
     SIDEBAR
====================================================== -->

<?php

if (
    file_exists($sidebarPath)
) {

    include $sidebarPath;

}

?>


<!-- =====================================================
     MAIN
====================================================== -->

<main class="app-main">


<!-- HEADER -->

<div class="app-content-header">

<div class="container-fluid">

<div class="row">

<div class="col-sm-6">

<h3 class="mb-0">

<i class="bi bi-arrow-left-right me-2"></i>

Transaksi Peminjaman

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

Transaksi

</li>

</ol>

</div>

</div>

</div>

</div>


<!-- CONTENT -->

<div class="app-content">

<div class="container-fluid">


<!-- STATISTIK -->

<div class="row mb-3">


<div class="col-lg-3 col-6">

<div class="small-box text-bg-primary">

<div class="inner">

<h3 id="totalTransaksi">

0

</h3>

<p>

Total Transaksi

</p>

</div>

<i class="small-box-icon bi bi-journal-text"></i>

</div>

</div>


<div class="col-lg-3 col-6">

<div class="small-box text-bg-warning">

<div class="inner">

<h3 id="totalDipinjam">

0

</h3>

<p>

Sedang Dipinjam

</p>

</div>

<i class="small-box-icon bi bi-book"></i>

</div>

</div>


<div class="col-lg-3 col-6">

<div class="small-box text-bg-success">

<div class="inner">

<h3 id="totalDikembalikan">

0

</h3>

<p>

Dikembalikan

</p>

</div>

<i class="small-box-icon bi bi-check-circle"></i>

</div>

</div>


<div class="col-lg-3 col-6">

<div class="small-box text-bg-danger">

<div class="inner">

<h3 id="totalTerlambat">

0

</h3>

<p>

Terlambat

</p>

</div>

<i class="small-box-icon bi bi-exclamation-triangle"></i>

</div>

</div>


</div>


<!-- CARD TRANSAKSI -->

<div class="card">


<!-- HEADER -->

<div class="card-header">

<div class="d-flex justify-content-between align-items-center">

<h3 class="card-title mb-0">

<i class="bi bi-list-ul me-2"></i>

Daftar Transaksi

</h3>


<button
    type="button"
    class="btn btn-primary"
    id="btnTambah"
>

<i class="bi bi-plus-circle me-1"></i>

Peminjaman Baru

</button>

</div>

</div>


<!-- BODY -->

<div class="card-body">


<div class="table-responsive">


<table
    class="table table-bordered table-hover align-middle"
>


<thead class="table-light">

<tr>

<th width="50">
No
</th>

<th>
Mahasiswa
</th>

<th>
Buku
</th>

<th>
Tanggal Pinjam
</th>

<th>
Jatuh Tempo
</th>

<th>
Tanggal Kembali
</th>

<th>
Status
</th>

<th>
Denda
</th>

<th width="160">
Aksi
</th>

</tr>

</thead>


<tbody id="dataTransaksi">

<tr>

<td
    colspan="9"
    class="text-center"
>

Memuat data transaksi...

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
     MODAL TAMBAH TRANSAKSI
====================================================== -->

<div
    class="modal fade"
    id="modalTransaksi"
    tabindex="-1"
>


<div class="modal-dialog modal-lg">


<div class="modal-content">


<div class="modal-header">

<h5 class="modal-title">

<i class="bi bi-plus-circle me-2"></i>

Peminjaman Buku

</h5>


<button
    type="button"
    class="btn-close"
    data-bs-dismiss="modal"
></button>

</div>


<form id="formTransaksi">


<div class="modal-body">


<div class="row">


<!-- MAHASISWA -->

<div class="col-md-6 mb-3">

<label class="form-label">

Mahasiswa

<span class="text-danger">*</span>

</label>


<select
    class="form-select"
    id="nim"
    name="nim"
    required
>

<option value="">

-- Pilih Mahasiswa --

</option>

</select>

</div>


<!-- BUKU -->

<div class="col-md-6 mb-3">

<label class="form-label">

Buku

<span class="text-danger">*</span>

</label>


<select
    class="form-select"
    id="id_buku"
    name="id_buku"
    required
>

<option value="">

-- Pilih Buku --

</option>

</select>

</div>


<!-- TANGGAL PINJAM -->

<div class="col-md-6 mb-3">

<label class="form-label">

Tanggal Pinjam

</label>


<input
    type="date"
    class="form-control"
    id="tanggal_pinjam"
    name="tanggal_pinjam"
    value="<?= date('Y-m-d'); ?>"
    required
>

</div>


<!-- JATUH TEMPO -->

<div class="col-md-6 mb-3">

<label class="form-label">

Tanggal Jatuh Tempo

<span class="text-danger">*</span>

</label>


<input
    type="date"
    class="form-control"
    id="tanggal_jatuh_tempo"
    name="tanggal_jatuh_tempo"
    required
>

</div>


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

<i class="bi bi-save me-1"></i>

Simpan Peminjaman

</button>


</div>


</form>

</div>

</div>

</div>


<!-- =====================================================
     MODAL EDIT JATUH TEMPO
====================================================== -->

<div
    class="modal fade"
    id="modalEdit"
    tabindex="-1"
>


<div class="modal-dialog">


<div class="modal-content">


<div class="modal-header">

<h5 class="modal-title">

Edit Jatuh Tempo

</h5>


<button
    type="button"
    class="btn-close"
    data-bs-dismiss="modal"
></button>

</div>


<form id="formEdit">


<div class="modal-body">


<input
    type="hidden"
    id="edit_id_transaksi"
    name="id_transaksi"
>


<label class="form-label">

Tanggal Jatuh Tempo

</label>


<input
    type="date"
    class="form-control"
    id="edit_tanggal_jatuh_tempo"
    name="tanggal_jatuh_tempo"
    required
>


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
>

Simpan Perubahan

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


<!-- BOOTSTRAP -->

<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
></script>


<!-- ADMINLTE -->

<script
    src="https://cdn.jsdelivr.net/npm/admin-lte@4.0.0/dist/js/adminlte.min.js"
></script>


<!-- SWEETALERT -->

<script
    src="https://cdn.jsdelivr.net/npm/sweetalert2@11"
></script>


<!-- TRANSAKSI JS -->

<script
    src="../JS/transaksi.js"
></script>


</body>

</html>