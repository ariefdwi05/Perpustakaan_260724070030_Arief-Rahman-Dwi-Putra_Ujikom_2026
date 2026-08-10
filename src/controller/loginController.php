<?php

session_start();

header('Content-Type: application/json; charset=utf-8');


// ========================================
// KONEKSI DATABASE
// ========================================

require_once __DIR__ . "/../../config/koneksi.php";


// ========================================
// CEK REQUEST
// ========================================

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

    echo json_encode([
        'status' => 'error',
        'message' => 'Request tidak valid.'
    ]);

    exit;
}


// ========================================
// AMBIL DATA AJAX
// ========================================

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';


// ========================================
// VALIDASI
// ========================================

if ($username === '' || $password === '') {

    echo json_encode([
        'status' => 'error',
        'message' => 'Username dan password wajib diisi.'
    ]);

    exit;
}


// ========================================
// QUERY USER
// ========================================

$query = "
    SELECT
        username,
        nama,
        password
    FROM `user`
    WHERE username = ?
    LIMIT 1
";


$stmt = mysqli_prepare($conn, $query);


// ========================================
// CEK PREPARE
// ========================================

if (!$stmt) {

    echo json_encode([
        'status' => 'error',
        'message' => 'Query database gagal.'
    ]);

    exit;
}


// ========================================
// BIND PARAMETER
// ========================================

mysqli_stmt_bind_param(
    $stmt,
    "s",
    $username
);


// ========================================
// EKSEKUSI
// ========================================

mysqli_stmt_execute($stmt);


// ========================================
// AMBIL HASIL
// ========================================

$result = mysqli_stmt_get_result($stmt);


// ========================================
// CEK USER
// ========================================

if (mysqli_num_rows($result) === 1) {

    $user = mysqli_fetch_assoc($result);


    // ========================================
    // CEK PASSWORD
    // ========================================

    if ($password === $user['password']) {


        // ========================================
        // SESSION
        // ========================================

        session_regenerate_id(true);


        $_SESSION['login'] = true;

        $_SESSION['username'] =
            $user['username'];

        $_SESSION['nama'] =
            $user['nama'];


        // ========================================
        // RESPONSE SUCCESS
        // ========================================

        echo json_encode([
            'status' => 'success',
            'message' => 'Login berhasil.'
        ]);

        mysqli_stmt_close($stmt);

        exit;

    }

}


// ========================================
// LOGIN GAGAL
// ========================================

echo json_encode([
    'status' => 'error',
    'message' => 'Username atau password salah.'
]);


mysqli_stmt_close($stmt);

exit;

?>

