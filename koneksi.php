<?php
$koneksi =mysqli_connect("localhost","sql12832460","cQr1yjiTE7","sql12832460");

//cek koneksi
if (msqli_connect_error()){
	echo "Koneksi Database Gagal:". mysqli_connect_error();
}
?>