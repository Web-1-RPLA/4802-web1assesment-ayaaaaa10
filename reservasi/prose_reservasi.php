<?php
include "koneksi.php";

$id_tamu  = $_POST['id_tamu'];
$id_kamar = $_POST['id_kamar'];
$checkin  = $_POST['checkin'];
$checkout = $_POST['checkout'];
$status   = "Aktif";

$sql = "INSERT INTO reservasi (id_tamu, id_kamar, checkin, checkout, status) 
        VALUES ('$id_tamu','$id_kamar','$checkin','$checkout','$status')";
if (mysqli_query($conn, $sql)) {
    header("Location: reservasi.php");
} else {
    echo "Error: " . mysqli_error($conn);
}
?>
