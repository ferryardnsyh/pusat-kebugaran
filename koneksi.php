<?php 
 
$koneksi = mysqli_connect("localhost", "u293255342_db_bugar", "AditFerrySani1", "u293255342_db_bugar");

if (!$koneksi) { 
    die("Koneksi gagal: " . mysqli_connect_error()); 
} 
 
?>