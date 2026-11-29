<?php   
$server = 'localhost';
$user = 'root';
$password = '';
$database = 'formulir';

$koneksi = mysqli_connect($server, $user, $password, $database);

if ($koneksi == TRUE) {
    // echo 'berhasil terhubung ke database';
}else{
    // echo 'gagal terhubung ke database';
}
?>