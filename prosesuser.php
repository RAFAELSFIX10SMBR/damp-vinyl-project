<?php
$conn = mysqli_connect("localhost", "root", "", "vinyl");
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $iduser = $_POST['iduser']; 
    $user = $_POST['user'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $nohp = $_POST['hp'];
    $alamat = $_POST['alamat'];

    $query = mysqli_query($conn, "INSERT INTO user (iduser, username, email, password, nohp, alamat) VALUES ('$iduser', '$user', '$email', '$password', '$nohp', '$alamat')");
    
    if ($query) {
        echo "sukses";
    } else {
        echo "ERROR: " . mysqli_error($conn);
    }
}

mysqli_close($conn); 
?>