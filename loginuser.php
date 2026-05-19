<?php
session_start();

$conn = mysqli_connect("localhost", "root", "", "vinyl");

if (!$conn) {
    echo json_encode(['success' => false, 'message' => 'Koneksi database gagal.']);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Sanitasi input dasar
    $username = mysqli_real_escape_string($conn, $_POST['username'] ?? '');
    $email    = mysqli_real_escape_string($conn, $_POST['email'] ?? '');
    $password = mysqli_real_escape_string($conn, $_POST['password'] ?? '');
    $nohp     = mysqli_real_escape_string($conn, $_POST['nohp'] ?? '');
    $alamat   = mysqli_real_escape_string($conn, $_POST['alamat'] ?? '');

    if (!$username || !$email || !$password || !$nohp || !$alamat) {
        echo json_encode(['success' => false, 'message' => 'Semua field wajib diisi.']);
        exit();
    }

    // Cek user — exclude admin dengan iduser='vinyl'
    $query  = "SELECT * FROM user WHERE username='$username' AND email='$email' AND password='$password' AND nohp='$nohp' AND alamat='$alamat' AND iduser != 'vinyl'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) > 0) {
        $_SESSION['user'] = mysqli_fetch_assoc($result);
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Username, email, atau data lainnya tidak cocok.']);
    }
    mysqli_close($conn);
}
?>
