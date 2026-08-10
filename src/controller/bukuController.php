<?php

session_start();

header('Content-Type: application/json; charset=utf-8');


/*
|--------------------------------------------------------------------------
| CEK LOGIN
|--------------------------------------------------------------------------
*/

if (
    !isset($_SESSION['login']) ||
    $_SESSION['login'] !== true
) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Sesi login telah berakhir.'
    ]);

    exit;
}


/*
|--------------------------------------------------------------------------
| KONEKSI DATABASE
|--------------------------------------------------------------------------
*/

require_once __DIR__ . '/../../config/koneksi.php';


/*
|--------------------------------------------------------------------------
| CEK KONEKSI
|--------------------------------------------------------------------------
*/

if (!isset($conn) || !$conn) {

    echo json_encode([
        'status' => 'error',
        'message' => 'Koneksi database gagal.'
    ]);

    exit;
}


/*
|--------------------------------------------------------------------------
| COMMAND
|--------------------------------------------------------------------------
*/

$cmd = $_REQUEST['cmd'] ?? '';


/*
|--------------------------------------------------------------------------
| ROUTING
|--------------------------------------------------------------------------
*/

switch ($cmd) {

    case 'getBuku':

        getBuku($conn);

        break;


    case 'getBukuById':

        getBukuById($conn);

        break;


    case 'saveBuku':

        saveBuku($conn);

        break;


    case 'updateBuku':

        updateBuku($conn);

        break;


    case 'deleteBuku':

        deleteBuku($conn);

        break;


    default:

        echo json_encode([
            'status' => 'error',
            'message' => 'Command tidak ditemukan.'
        ]);

        break;
}


/*
|--------------------------------------------------------------------------
| GET SEMUA DATA BUKU
|--------------------------------------------------------------------------
*/

function getBuku($conn)
{

    $sql = "

        SELECT

            id_buku,

            judul_buku,

            penulis,

            penerbit,

            tahun_terbit,

            kategori,

            stok

        FROM buku

        ORDER BY id_buku DESC

    ";


    $result = mysqli_query(
        $conn,
        $sql
    );


    if (!$result) {

        echo json_encode([
            'status' => 'error',
            'message' => mysqli_error($conn)
        ]);

        return;
    }


    $data = [];


    while (
        $row = mysqli_fetch_assoc($result)
    ) {

        $data[] = $row;

    }


    echo json_encode([
        'status' => 'success',
        'data' => $data
    ]);

}


/*
|--------------------------------------------------------------------------
| GET BUKU BERDASARKAN ID
|--------------------------------------------------------------------------
*/

function getBukuById($conn)
{

    $id_buku = intval(
        $_POST['id_buku']
        ??
        $_GET['id_buku']
        ??
        0
    );


    if ($id_buku <= 0) {

        echo json_encode([
            'status' => 'error',
            'message' => 'ID buku tidak valid.'
        ]);

        return;
    }


    $stmt = mysqli_prepare(
        $conn,

        "

        SELECT

            id_buku,

            judul_buku,

            penulis,

            penerbit,

            tahun_terbit,

            kategori,

            stok

        FROM buku

        WHERE id_buku = ?

        "
    );


    if (!$stmt) {

        echo json_encode([
            'status' => 'error',
            'message' => mysqli_error($conn)
        ]);

        return;
    }


    mysqli_stmt_bind_param(
        $stmt,
        'i',
        $id_buku
    );


    mysqli_stmt_execute($stmt);


    $result = mysqli_stmt_get_result(
        $stmt
    );


    $data = mysqli_fetch_assoc(
        $result
    );


    if (!$data) {

        echo json_encode([
            'status' => 'error',
            'message' => 'Data buku tidak ditemukan.'
        ]);

        return;
    }


    echo json_encode([
        'status' => 'success',
        'data' => $data
    ]);

}


/*
|--------------------------------------------------------------------------
| TAMBAH BUKU
|--------------------------------------------------------------------------
*/

function saveBuku($conn)
{

    $judul_buku = trim(
        $_POST['judul_buku'] ?? ''
    );


    $penulis = trim(
        $_POST['penulis'] ?? ''
    );


    $penerbit = trim(
        $_POST['penerbit'] ?? ''
    );


    $tahun_terbit = intval(
        $_POST['tahun_terbit'] ?? 0
    );


    $kategori = trim(
        $_POST['kategori'] ?? ''
    );


    $stok = intval(
        $_POST['stok'] ?? 0
    );


    /*
    |--------------------------------------------------------------------------
    | VALIDASI
    |--------------------------------------------------------------------------
    */

    if (
        $judul_buku === '' ||
        $penulis === '' ||
        $penerbit === '' ||
        $tahun_terbit <= 0 ||
        $kategori === ''
    ) {

        echo json_encode([
            'status' => 'error',
            'message' =>
                'Judul, penulis, penerbit, tahun terbit, dan kategori wajib diisi.'
        ]);

        return;
    }


    if ($stok < 0) {

        echo json_encode([
            'status' => 'error',
            'message' => 'Stok tidak boleh kurang dari 0.'
        ]);

        return;
    }


    /*
    |--------------------------------------------------------------------------
    | INSERT DATA
    |--------------------------------------------------------------------------
    */

    $stmt = mysqli_prepare(
        $conn,

        "

        INSERT INTO buku

        (

            judul_buku,

            penulis,

            penerbit,

            tahun_terbit,

            kategori,

            stok

        )

        VALUES

        (?, ?, ?, ?, ?, ?)

        "
    );


    if (!$stmt) {

        echo json_encode([
            'status' => 'error',
            'message' => mysqli_error($conn)
        ]);

        return;
    }


    mysqli_stmt_bind_param(
        $stmt,
        'sssisi',

        $judul_buku,

        $penulis,

        $penerbit,

        $tahun_terbit,

        $kategori,

        $stok
    );


    if (
        mysqli_stmt_execute($stmt)
    ) {

        echo json_encode([
            'status' => 'success',
            'message' =>
                'Data buku berhasil ditambahkan.'
        ]);

    } else {

        echo json_encode([
            'status' => 'error',
            'message' => mysqli_error($conn)
        ]);

    }

}


/*
|--------------------------------------------------------------------------
| UPDATE BUKU
|--------------------------------------------------------------------------
*/

function updateBuku($conn)
{

    $id_buku = intval(
        $_POST['id_buku'] ?? 0
    );


    $judul_buku = trim(
        $_POST['judul_buku'] ?? ''
    );


    $penulis = trim(
        $_POST['penulis'] ?? ''
    );


    $penerbit = trim(
        $_POST['penerbit'] ?? ''
    );


    $tahun_terbit = intval(
        $_POST['tahun_terbit'] ?? 0
    );


    $kategori = trim(
        $_POST['kategori'] ?? ''
    );


    $stok = intval(
        $_POST['stok'] ?? 0
    );


    /*
    |--------------------------------------------------------------------------
    | VALIDASI
    |--------------------------------------------------------------------------
    */

    if (
        $id_buku <= 0 ||
        $judul_buku === '' ||
        $penulis === '' ||
        $penerbit === '' ||
        $tahun_terbit <= 0 ||
        $kategori === ''
    ) {

        echo json_encode([
            'status' => 'error',
            'message' =>
                'Data buku belum lengkap.'
        ]);

        return;
    }


    if ($stok < 0) {

        echo json_encode([
            'status' => 'error',
            'message' =>
                'Stok tidak boleh kurang dari 0.'
        ]);

        return;
    }


    /*
    |--------------------------------------------------------------------------
    | UPDATE DATA
    |--------------------------------------------------------------------------
    */

    $stmt = mysqli_prepare(
        $conn,

        "

        UPDATE buku

        SET

            judul_buku = ?,

            penulis = ?,

            penerbit = ?,

            tahun_terbit = ?,

            kategori = ?,

            stok = ?

        WHERE id_buku = ?

        "
    );


    if (!$stmt) {

        echo json_encode([
            'status' => 'error',
            'message' => mysqli_error($conn)
        ]);

        return;
    }


    mysqli_stmt_bind_param(
        $stmt,
        'sssisis',

        $judul_buku,

        $penulis,

        $penerbit,

        $tahun_terbit,

        $kategori,

        $stok,

        $id_buku
    );


    if (
        mysqli_stmt_execute($stmt)
    ) {

        echo json_encode([
            'status' => 'success',
            'message' =>
                'Data buku berhasil diperbarui.'
        ]);

    } else {

        echo json_encode([
            'status' => 'error',
            'message' => mysqli_error($conn)
        ]);

    }

}


/*
|--------------------------------------------------------------------------
| DELETE BUKU
|--------------------------------------------------------------------------
*/

function deleteBuku($conn)
{

    $id_buku = intval(
        $_POST['id_buku'] ?? 0
    );


    if ($id_buku <= 0) {

        echo json_encode([
            'status' => 'error',
            'message' =>
                'ID buku tidak valid.'
        ]);

        return;
    }


    /*
    |--------------------------------------------------------------------------
    | DELETE
    |--------------------------------------------------------------------------
    */

    $stmt = mysqli_prepare(
        $conn,

        "

        DELETE FROM buku

        WHERE id_buku = ?

        "
    );


    if (!$stmt) {

        echo json_encode([
            'status' => 'error',
            'message' => mysqli_error($conn)
        ]);

        return;
    }


    mysqli_stmt_bind_param(
        $stmt,
        'i',
        $id_buku
    );


    if (
        mysqli_stmt_execute($stmt)
    ) {

        echo json_encode([
            'status' => 'success',
            'message' =>
                'Data buku berhasil dihapus.'
        ]);

    } else {

        echo json_encode([
            'status' => 'error',
            'message' => mysqli_error($conn)
        ]);

    }

}

?>