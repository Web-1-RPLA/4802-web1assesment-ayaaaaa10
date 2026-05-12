<?php
include "koneksi.php";

$id     = $_POST['id'];
$nama   = $_POST['nama'];
$ktp    = $_POST['no_ktp'];
$hp     = $_POST['no_hp'];
$alamat = $_POST['alamat'];

$sql = "UPDATE tamu SET nama='$nama', no_ktp='$ktp', no_hp='$hp', alamat='$alamat' WHERE id=$id";
if (mysqli_query($conn, $sql)) {
    header("Location: tamu.php");
} else {
    echo "Error: " . mysqli_error($conn);
}
?>
