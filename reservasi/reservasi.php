<?php
include "koneksi.php";

$sql = "SELECT r.id, t.nama, k.nomor_kamar, k.tipe, r.checkin, r.checkout, r.status
        FROM reservasi r
        INNER JOIN tamu t ON r.id_tamu = t.id
        INNER JOIN kamar k ON r.id_kamar = k.id";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) > 0) {
    echo "<table border='1'>
            <tr><th>ID</th><th>Tamu</th><th>Kamar</th><th>Tipe</th><th>Check-in</th><th>Check-out</th><th>Status</th></tr>";
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>
                <td>".$row['id']."</td>
                <td>".$row['nama']."</td>
                <td>".$row['nomor_kamar']."</td>
                <td>".$row['tipe']."</td>
                <td>".$row['checkin']."</td>
                <td>".$row['checkout']."</td>
                <td>".$row['status']."</td>
              </tr>";
    }
    echo "</table>";
} else {
    echo "Belum ada data reservasi.";
}
?>
