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

    case 'getTransaksi':

        getTransaksi($conn);

        break;


    case 'getMahasiswa':

        getMahasiswa($conn);

        break;


    case 'getBuku':

        getBuku($conn);

        break;


    case 'getTransaksiById':

        getTransaksiById($conn);

        break;


    case 'saveTransaksi':

        saveTransaksi($conn);

        break;


    case 'updateTransaksi':

        updateTransaksi($conn);

        break;


    case 'kembalikanBuku':

        kembalikanBuku($conn);

        break;


    case 'deleteTransaksi':

        deleteTransaksi($conn);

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
| GET SEMUA TRANSAKSI
|--------------------------------------------------------------------------
*/

function getTransaksi($conn)
{

    $sql = "

        SELECT

            t.id_transaksi,

            t.nim,

            m.nama_mahasiswa,

            t.id_buku,

            b.judul_buku,

            t.tanggal_pinjam,

            t.tanggal_jatuh_tempo,

            t.tanggal_kembali,

            t.status,

            t.denda

        FROM transaksi t

        INNER JOIN mahasiswa m
            ON t.nim = m.nim

        INNER JOIN buku b
            ON t.id_buku = b.id_buku

        ORDER BY t.id_transaksi DESC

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
| GET DATA MAHASISWA
|--------------------------------------------------------------------------
*/

function getMahasiswa($conn)
{

    $sql = "

        SELECT

            nim,

            nama_mahasiswa

        FROM mahasiswa

        ORDER BY nama_mahasiswa ASC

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
| GET DATA BUKU
|--------------------------------------------------------------------------
|
| Hanya menampilkan buku yang stoknya masih tersedia.
|
*/

function getBuku($conn)
{

    $sql = "

        SELECT

            id_buku,

            judul_buku,

            penulis,

            stok

        FROM buku

        WHERE stok > 0

        ORDER BY judul_buku ASC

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
| GET TRANSAKSI BY ID
|--------------------------------------------------------------------------
*/

function getTransaksiById($conn)
{

    $id_transaksi = intval(
        $_POST['id_transaksi']
        ??
        $_GET['id_transaksi']
        ??
        0
    );


    if ($id_transaksi <= 0) {

        echo json_encode([
            'status' => 'error',
            'message' => 'ID transaksi tidak valid.'
        ]);

        return;

    }


    $stmt = mysqli_prepare(
        $conn,

        "

        SELECT

            id_transaksi,

            nim,

            id_buku,

            tanggal_pinjam,

            tanggal_jatuh_tempo,

            tanggal_kembali,

            status,

            denda

        FROM transaksi

        WHERE id_transaksi = ?

        "
    );


    mysqli_stmt_bind_param(
        $stmt,
        'i',
        $id_transaksi
    );


    mysqli_stmt_execute(
        $stmt
    );


    $result =
        mysqli_stmt_get_result(
            $stmt
        );


    $data =
        mysqli_fetch_assoc(
            $result
        );


    if (!$data) {

        echo json_encode([
            'status' => 'error',
            'message' => 'Data transaksi tidak ditemukan.'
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
| TAMBAH TRANSAKSI
|--------------------------------------------------------------------------
*/

function saveTransaksi($conn)
{

    $nim = trim(
        $_POST['nim'] ?? ''
    );


    $id_buku = intval(
        $_POST['id_buku'] ?? 0
    );


    $tanggal_pinjam =
        $_POST['tanggal_pinjam']
        ?? date('Y-m-d');


    $tanggal_jatuh_tempo =
        $_POST['tanggal_jatuh_tempo']
        ?? '';


    /*
    |--------------------------------------------------------------------------
    | VALIDASI
    |--------------------------------------------------------------------------
    */

    if (
        $nim === '' ||
        $id_buku <= 0 ||
        $tanggal_pinjam === '' ||
        $tanggal_jatuh_tempo === ''
    ) {

        echo json_encode([
            'status' => 'error',
            'message' => 'Semua data transaksi wajib diisi.'
        ]);

        return;

    }


    /*
    |--------------------------------------------------------------------------
    | CEK STOK
    |--------------------------------------------------------------------------
    */

    $stmtStok =
        mysqli_prepare(
            $conn,

            "

            SELECT stok

            FROM buku

            WHERE id_buku = ?

            FOR UPDATE

            "
        );


    mysqli_begin_transaction(
        $conn
    );


    mysqli_stmt_bind_param(
        $stmtStok,
        'i',
        $id_buku
    );


    mysqli_stmt_execute(
        $stmtStok
    );


    $resultStok =
        mysqli_stmt_get_result(
            $stmtStok
        );


    $dataStok =
        mysqli_fetch_assoc(
            $resultStok
        );


    if (
        !$dataStok ||
        $dataStok['stok'] <= 0
    ) {

        mysqli_rollback(
            $conn
        );


        echo json_encode([
            'status' => 'error',
            'message' => 'Stok buku tidak tersedia.'
        ]);

        return;

    }


    /*
    |--------------------------------------------------------------------------
    | INSERT TRANSAKSI
    |--------------------------------------------------------------------------
    */

    $stmt =
        mysqli_prepare(
            $conn,

            "

            INSERT INTO transaksi

            (

                nim,

                id_buku,

                tanggal_pinjam,

                tanggal_jatuh_tempo,

                status,

                denda

            )

            VALUES

            (?, ?, ?, ?, 'Dipinjam', 0)

            "
        );


    if (!$stmt) {

        mysqli_rollback(
            $conn
        );


        echo json_encode([
            'status' => 'error',
            'message' => mysqli_error($conn)
        ]);

        return;

    }


    mysqli_stmt_bind_param(
        $stmt,
        'siss',
        $nim,
        $id_buku,
        $tanggal_pinjam,
        $tanggal_jatuh_tempo
    );


    if (
        !mysqli_stmt_execute(
            $stmt
        )
    ) {

        mysqli_rollback(
            $conn
        );


        echo json_encode([
            'status' => 'error',
            'message' => mysqli_error($conn)
        ]);

        return;

    }


    /*
    |--------------------------------------------------------------------------
    | KURANGI STOK BUKU
    |--------------------------------------------------------------------------
    */

    $stmtUpdateStok =
        mysqli_prepare(
            $conn,

            "

            UPDATE buku

            SET stok = stok - 1

            WHERE id_buku = ?

            AND stok > 0

            "
        );


    mysqli_stmt_bind_param(
        $stmtUpdateStok,
        'i',
        $id_buku
    );


    if (
        !mysqli_stmt_execute(
            $stmtUpdateStok
        )
    ) {

        mysqli_rollback(
            $conn
        );


        echo json_encode([
            'status' => 'error',
            'message' => 'Gagal mengurangi stok buku.'
        ]);

        return;

    }


    /*
    |--------------------------------------------------------------------------
    | COMMIT
    |--------------------------------------------------------------------------
    */

    mysqli_commit(
        $conn
    );


    echo json_encode([

        'status' => 'success',

        'message' =>
            'Transaksi peminjaman berhasil ditambahkan.'

    ]);

}


/*
|--------------------------------------------------------------------------
| UPDATE TRANSAKSI
|--------------------------------------------------------------------------
*/

function updateTransaksi($conn)
{

    $id_transaksi = intval(
        $_POST['id_transaksi'] ?? 0
    );


    $tanggal_jatuh_tempo =
        $_POST['tanggal_jatuh_tempo']
        ?? '';


    if (
        $id_transaksi <= 0 ||
        $tanggal_jatuh_tempo === ''
    ) {

        echo json_encode([
            'status' => 'error',
            'message' => 'Data tidak lengkap.'
        ]);

        return;

    }


    $stmt =
        mysqli_prepare(
            $conn,

            "

            UPDATE transaksi

            SET tanggal_jatuh_tempo = ?

            WHERE id_transaksi = ?

            AND status = 'Dipinjam'

            "
        );


    mysqli_stmt_bind_param(
        $stmt,
        'si',
        $tanggal_jatuh_tempo,
        $id_transaksi
    );


    if (
        mysqli_stmt_execute(
            $stmt
        )
    ) {

        echo json_encode([

            'status' => 'success',

            'message' =>
                'Tanggal jatuh tempo berhasil diperbarui.'

        ]);

    } else {

        echo json_encode([

            'status' => 'error',

            'message' =>
                mysqli_error($conn)

        ]);

    }

}


/*
|--------------------------------------------------------------------------
| KEMBALIKAN BUKU
|--------------------------------------------------------------------------
*/

function kembalikanBuku($conn)
{

    $id_transaksi = intval(
        $_POST['id_transaksi'] ?? 0
    );


    $tanggal_kembali =
        $_POST['tanggal_kembali']
        ?? date('Y-m-d');


    if (
        $id_transaksi <= 0
    ) {

        echo json_encode([
            'status' => 'error',
            'message' => 'ID transaksi tidak valid.'
        ]);

        return;

    }


    /*
    |--------------------------------------------------------------------------
    | MULAI TRANSAKSI DATABASE
    |--------------------------------------------------------------------------
    */

    mysqli_begin_transaction(
        $conn
    );


    /*
    |--------------------------------------------------------------------------
    | AMBIL DATA TRANSAKSI
    |--------------------------------------------------------------------------
    */

    $stmt =
        mysqli_prepare(
            $conn,

            "

            SELECT

                id_buku,

                tanggal_jatuh_tempo,

                status

            FROM transaksi

            WHERE id_transaksi = ?

            FOR UPDATE

            "
        );


    mysqli_stmt_bind_param(
        $stmt,
        'i',
        $id_transaksi
    );


    mysqli_stmt_execute(
        $stmt
    );


    $result =
        mysqli_stmt_get_result(
            $stmt
        );


    $transaksi =
        mysqli_fetch_assoc(
            $result
        );


    if (!$transaksi) {

        mysqli_rollback(
            $conn
        );


        echo json_encode([
            'status' => 'error',
            'message' => 'Transaksi tidak ditemukan.'
        ]);

        return;

    }


    if (
        $transaksi['status']
        ===
        'Dikembalikan'
    ) {

        mysqli_rollback(
            $conn
        );


        echo json_encode([
            'status' => 'error',
            'message' => 'Buku sudah dikembalikan.'
        ]);

        return;

    }


    /*
    |--------------------------------------------------------------------------
    | HITUNG DENDA
    |--------------------------------------------------------------------------
    */

    $tanggalJatuhTempo =
        new DateTime(
            $transaksi['tanggal_jatuh_tempo']
        );


    $tanggalKembali =
        new DateTime(
            $tanggal_kembali
        );


    $denda = 0;


    if (
        $tanggalKembali >
        $tanggalJatuhTempo
    ) {

        $selisih =
            $tanggalJatuhTempo
            ->diff(
                $tanggalKembali
            );


        $hariTerlambat =
            $selisih->days;


        /*
        |--------------------------------------------------------------------------
        | DENDA RP 1.000 PER HARI
        |--------------------------------------------------------------------------
        */

        $denda =
            $hariTerlambat * 1000;

    }


    /*
    |--------------------------------------------------------------------------
    | UPDATE TRANSAKSI
    |--------------------------------------------------------------------------
    */

    $stmtUpdate =
        mysqli_prepare(
            $conn,

            "

            UPDATE transaksi

            SET

                tanggal_kembali = ?,

                status = 'Dikembalikan',

                denda = ?

            WHERE id_transaksi = ?

            "
        );


    mysqli_stmt_bind_param(
        $stmtUpdate,
        'sii',
        $tanggal_kembali,
        $denda,
        $id_transaksi
    );


    if (
        !mysqli_stmt_execute(
            $stmtUpdate
        )
    ) {

        mysqli_rollback(
            $conn
        );


        echo json_encode([
            'status' => 'error',
            'message' => 'Gagal mengupdate transaksi.'
        ]);

        return;

    }


    /*
    |--------------------------------------------------------------------------
    | KEMBALIKAN STOK BUKU
    |--------------------------------------------------------------------------
    */

    $id_buku =
        intval(
            $transaksi['id_buku']
        );


    $stmtStok =
        mysqli_prepare(
            $conn,

            "

            UPDATE buku

            SET stok = stok + 1

            WHERE id_buku = ?

            "
        );


    mysqli_stmt_bind_param(
        $stmtStok,
        'i',
        $id_buku
    );


    if (
        !mysqli_stmt_execute(
            $stmtStok
        )
    ) {

        mysqli_rollback(
            $conn
        );


        echo json_encode([
            'status' => 'error',
            'message' => 'Gagal mengembalikan stok buku.'
        ]);

        return;

    }


    /*
    |--------------------------------------------------------------------------
    | COMMIT
    |--------------------------------------------------------------------------
    */

    mysqli_commit(
        $conn
    );


    echo json_encode([

        'status' => 'success',

        'message' =>
            'Buku berhasil dikembalikan.',

        'denda' =>
            $denda

    ]);

}


/*
|--------------------------------------------------------------------------
| HAPUS TRANSAKSI
|--------------------------------------------------------------------------
*/

function deleteTransaksi($conn)
{

    $id_transaksi = intval(
        $_POST['id_transaksi'] ?? 0
    );


    if (
        $id_transaksi <= 0
    ) {

        echo json_encode([
            'status' => 'error',
            'message' => 'ID transaksi tidak valid.'
        ]);

        return;

    }


    /*
    |--------------------------------------------------------------------------
    | CEK STATUS
    |--------------------------------------------------------------------------
    */

    $stmtCek =
        mysqli_prepare(
            $conn,

            "

            SELECT

                status,

                id_buku

            FROM transaksi

            WHERE id_transaksi = ?

            "
        );


    mysqli_stmt_bind_param(
        $stmtCek,
        'i',
        $id_transaksi
    );


    mysqli_stmt_execute(
        $stmtCek
    );


    $result =
        mysqli_stmt_get_result(
            $stmtCek
        );


    $data =
        mysqli_fetch_assoc(
            $result
        );


    if (!$data) {

        echo json_encode([
            'status' => 'error',
            'message' => 'Data transaksi tidak ditemukan.'
        ]);

        return;

    }


    /*
    |--------------------------------------------------------------------------
    | JIKA MASIH DIPINJAM
    |--------------------------------------------------------------------------
    |
    | Stok harus dikembalikan karena transaksi dihapus.
    |
    */

    mysqli_begin_transaction(
        $conn
    );


    if (
        $data['status']
        ===
        'Dipinjam'
    ) {

        $id_buku =
            intval(
                $data['id_buku']
            );


        $stmtStok =
            mysqli_prepare(
                $conn,

                "

                UPDATE buku

                SET stok = stok + 1

                WHERE id_buku = ?

                "
            );


        mysqli_stmt_bind_param(
            $stmtStok,
            'i',
            $id_buku
        );


        if (
            !mysqli_stmt_execute(
                $stmtStok
            )
        ) {

            mysqli_rollback(
                $conn
            );


            echo json_encode([
                'status' => 'error',
                'message' => 'Gagal mengembalikan stok.'
            ]);

            return;

        }

    }


    /*
    |--------------------------------------------------------------------------
    | HAPUS
    |--------------------------------------------------------------------------
    */

    $stmtDelete =
        mysqli_prepare(
            $conn,

            "

            DELETE FROM transaksi

            WHERE id_transaksi = ?

            "
        );


    mysqli_stmt_bind_param(
        $stmtDelete,
        'i',
        $id_transaksi
    );


    if (
        mysqli_stmt_execute(
            $stmtDelete
        )
    ) {

        mysqli_commit(
            $conn
        );


        echo json_encode([

            'status' => 'success',

            'message' =>
                'Data transaksi berhasil dihapus.'

        ]);

    } else {

        mysqli_rollback(
            $conn
        );


        echo json_encode([

            'status' => 'error',

            'message' =>
                mysqli_error($conn)

        ]);

    }

}

?>