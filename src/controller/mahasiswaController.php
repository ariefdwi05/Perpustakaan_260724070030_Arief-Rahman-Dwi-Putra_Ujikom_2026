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
| ROUTING COMMAND
|--------------------------------------------------------------------------
*/

switch ($cmd) {

    /*
    |--------------------------------------------------------------------------
    | GET SEMUA MAHASISWA
    |--------------------------------------------------------------------------
    */

    case 'getMahasiswa':

        getMahasiswa($conn);

        break;


    /*
    |--------------------------------------------------------------------------
    | GET MAHASISWA BERDASARKAN NIM
    |--------------------------------------------------------------------------
    */

    case 'getMahasiswaByNim':

        getMahasiswaByNim($conn);

        break;


    /*
    |--------------------------------------------------------------------------
    | TAMBAH MAHASISWA
    |--------------------------------------------------------------------------
    */

    case 'saveMahasiswa':

        saveMahasiswa($conn);

        break;


    /*
    |--------------------------------------------------------------------------
    | UPDATE MAHASISWA
    |--------------------------------------------------------------------------
    */

    case 'updateMahasiswa':

        updateMahasiswa($conn);

        break;


    /*
    |--------------------------------------------------------------------------
    | HAPUS MAHASISWA
    |--------------------------------------------------------------------------
    */

    case 'deleteMahasiswa':

        deleteMahasiswa($conn);

        break;


    /*
    |--------------------------------------------------------------------------
    | COMMAND TIDAK DIKENAL
    |--------------------------------------------------------------------------
    */

    default:

        echo json_encode([

            'status' => 'error',

            'message' => 'Command tidak ditemukan.'

        ]);

        break;

}


/*
|--------------------------------------------------------------------------
| FUNCTION GET MAHASISWA
|--------------------------------------------------------------------------
*/

function getMahasiswa($conn)
{

    $sql = "

        SELECT

            nim,

            nama_mahasiswa,

            jurusan,

            no_hp,

            alamat

        FROM mahasiswa

        ORDER BY nama_mahasiswa ASC

    ";


    $result = mysqli_query(

        $conn,

        $sql

    );


    /*
    |--------------------------------------------------------------------------
    | CEK QUERY
    |--------------------------------------------------------------------------
    */

    if (!$result) {

        echo json_encode([

            'status' => 'error',

            'message' => mysqli_error($conn)

        ]);

        return;

    }


    /*
    |--------------------------------------------------------------------------
    | ARRAY DATA
    |--------------------------------------------------------------------------
    */

    $data = [];


    while (

        $row = mysqli_fetch_assoc(

            $result

        )

    ) {

        $data[] = $row;

    }


    /*
    |--------------------------------------------------------------------------
    | RESPONSE
    |--------------------------------------------------------------------------
    */

    echo json_encode([

        'status' => 'success',

        'data' => $data

    ]);

}


/*
|--------------------------------------------------------------------------
| FUNCTION GET MAHASISWA BY NIM
|--------------------------------------------------------------------------
*/

function getMahasiswaByNim($conn)
{

    $nim = trim(

        $_POST['nim'] ?? ''

    );


    /*
    |--------------------------------------------------------------------------
    | VALIDASI
    |--------------------------------------------------------------------------
    */

    if ($nim === '') {

        echo json_encode([

            'status' => 'error',

            'message' => 'NIM tidak boleh kosong.'

        ]);

        return;

    }


    /*
    |--------------------------------------------------------------------------
    | QUERY
    |--------------------------------------------------------------------------
    */

    $stmt = mysqli_prepare(

        $conn,

        "

        SELECT

            nim,

            nama_mahasiswa,

            jurusan,

            no_hp,

            alamat

        FROM mahasiswa

        WHERE nim = ?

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

        's',

        $nim

    );


    mysqli_stmt_execute(

        $stmt

    );


    $result = mysqli_stmt_get_result(

        $stmt

    );


    $data = mysqli_fetch_assoc(

        $result

    );


    /*
    |--------------------------------------------------------------------------
    | DATA TIDAK DITEMUKAN
    |--------------------------------------------------------------------------
    */

    if (!$data) {

        echo json_encode([

            'status' => 'error',

            'message' => 'Data mahasiswa tidak ditemukan.'

        ]);

        return;

    }


    /*
    |--------------------------------------------------------------------------
    | RESPONSE
    |--------------------------------------------------------------------------
    */

    echo json_encode([

        'status' => 'success',

        'data' => $data

    ]);

}


/*
|--------------------------------------------------------------------------
| FUNCTION TAMBAH MAHASISWA
|--------------------------------------------------------------------------
*/

function saveMahasiswa($conn)
{

    /*
    |--------------------------------------------------------------------------
    | AMBIL DATA FORM
    |--------------------------------------------------------------------------
    */

    $nim = trim(

        $_POST['nim'] ?? ''

    );


    $nama_mahasiswa = trim(

        $_POST['nama_mahasiswa'] ?? ''

    );


    $jurusan = trim(

        $_POST['jurusan'] ?? ''

    );


    $no_hp = trim(

        $_POST['no_hp'] ?? ''

    );


    $alamat = trim(

        $_POST['alamat'] ?? ''

    );


    /*
    |--------------------------------------------------------------------------
    | VALIDASI
    |--------------------------------------------------------------------------
    */

    if (

        $nim === '' ||

        $nama_mahasiswa === '' ||

        $jurusan === ''

    ) {

        echo json_encode([

            'status' => 'error',

            'message' =>
                'NIM, Nama Mahasiswa, dan Jurusan wajib diisi.'

        ]);

        return;

    }


    /*
    |--------------------------------------------------------------------------
    | CEK NIM SUDAH ADA
    |--------------------------------------------------------------------------
    */

    $stmtCheck = mysqli_prepare(

        $conn,

        "

        SELECT nim

        FROM mahasiswa

        WHERE nim = ?

        "

    );


    mysqli_stmt_bind_param(

        $stmtCheck,

        's',

        $nim

    );


    mysqli_stmt_execute(

        $stmtCheck

    );


    mysqli_stmt_store_result(

        $stmtCheck

    );


    if (

        mysqli_stmt_num_rows(

            $stmtCheck

        ) > 0

    ) {

        echo json_encode([

            'status' => 'error',

            'message' => 'NIM sudah terdaftar.'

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

        INSERT INTO mahasiswa

        (

            nim,

            nama_mahasiswa,

            jurusan,

            no_hp,

            alamat

        )

        VALUES

        (?, ?, ?, ?, ?)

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

        'sssss',

        $nim,

        $nama_mahasiswa,

        $jurusan,

        $no_hp,

        $alamat

    );


    /*
    |--------------------------------------------------------------------------
    | EKSEKUSI
    |--------------------------------------------------------------------------
    */

    if (

        mysqli_stmt_execute(

            $stmt

        )

    ) {

        echo json_encode([

            'status' => 'success',

            'message' =>
                'Data mahasiswa berhasil ditambahkan.'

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
| FUNCTION UPDATE MAHASISWA
|--------------------------------------------------------------------------
*/

function updateMahasiswa($conn)
{

    /*
    |--------------------------------------------------------------------------
    | AMBIL DATA
    |--------------------------------------------------------------------------
    */

    $nim = trim(

        $_POST['nim'] ?? ''

    );


    $nama_mahasiswa = trim(

        $_POST['nama_mahasiswa'] ?? ''

    );


    $jurusan = trim(

        $_POST['jurusan'] ?? ''

    );


    $no_hp = trim(

        $_POST['no_hp'] ?? ''

    );


    $alamat = trim(

        $_POST['alamat'] ?? ''

    );


    /*
    |--------------------------------------------------------------------------
    | VALIDASI
    |--------------------------------------------------------------------------
    */

    if (

        $nim === '' ||

        $nama_mahasiswa === '' ||

        $jurusan === ''

    ) {

        echo json_encode([

            'status' => 'error',

            'message' =>
                'NIM, Nama Mahasiswa, dan Jurusan wajib diisi.'

        ]);

        return;

    }


    /*
    |--------------------------------------------------------------------------
    | UPDATE
    |--------------------------------------------------------------------------
    */

    $stmt = mysqli_prepare(

        $conn,

        "

        UPDATE mahasiswa

        SET

            nama_mahasiswa = ?,

            jurusan = ?,

            no_hp = ?,

            alamat = ?

        WHERE nim = ?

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

        'sssss',

        $nama_mahasiswa,

        $jurusan,

        $no_hp,

        $alamat,

        $nim

    );


    /*
    |--------------------------------------------------------------------------
    | EKSEKUSI
    |--------------------------------------------------------------------------
    */

    if (

        mysqli_stmt_execute(

            $stmt

        )

    ) {

        echo json_encode([

            'status' => 'success',

            'message' =>
                'Data mahasiswa berhasil diperbarui.'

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
| FUNCTION DELETE MAHASISWA
|--------------------------------------------------------------------------
*/

function deleteMahasiswa($conn)
{

    /*
    |--------------------------------------------------------------------------
    | AMBIL NIM
    |--------------------------------------------------------------------------
    */

    $nim = trim(

        $_POST['nim'] ?? ''

    );


    /*
    |--------------------------------------------------------------------------
    | VALIDASI
    |--------------------------------------------------------------------------
    */

    if ($nim === '') {

        echo json_encode([

            'status' => 'error',

            'message' => 'NIM tidak boleh kosong.'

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

        DELETE FROM mahasiswa

        WHERE nim = ?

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

        's',

        $nim

    );


    /*
    |--------------------------------------------------------------------------
    | EKSEKUSI
    |--------------------------------------------------------------------------
    */

    if (

        mysqli_stmt_execute(

            $stmt

        )

    ) {

        echo json_encode([

            'status' => 'success',

            'message' =>
                'Data mahasiswa berhasil dihapus.'

        ]);

    } else {

        echo json_encode([

            'status' => 'error',

            'message' => mysqli_error($conn)

        ]);

    }

}

?>