<?php
include ("koneksi.php");

$nama = $_POST['nama'];
$email = $_POST['email'];
$handphone = $_POST['handphone'];

// echo $nama . '<br>';
// echo $email . '<br>';
// echo $handphone . '<br>';

$aqua = mysqli_query($koneksi, "INSERT INTO data (nama,email,handphone) VALUES ('$nama', '$email',$handphone)");

if ($aqua == TRUE) {
    echo 'berhasil terhubung ke database';
    header("location: readdata.php");
}else{
    echo 'gagal terhubung';
}