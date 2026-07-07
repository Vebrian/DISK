<?php

include 'koneksi.php';
$email = $_POST['nama'];
$passw = $_POST['pass'];

$login = mysqli_query($koneksi,"select * from user where email='$email' and pass=$passw'");
//menghitung jumlah data yang ditemukan
$cek = mysqli_num_rows($login);

//cek apakah username dan password di temukan pada database
if ($cek > 0) {

	$data = mysqli_fetch_assoc($login);
	echo "Berhasil Login!";
}
else{
	echo "Username dan Password Anda Salah!";// code...
}

?>