<?php
include "koneksi.php";
$sql = "SELECT * FROM tamu";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) > 0) {
    echo "<table border='1'>
            <tr><th>ID</th>
            <th>Nama</th><th>
            No KTP</th><th>
            No HP</th><th>
            Alamat</th><th>
            Aksi</th></tr>";
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>
                <td>".$row['id']."</td>
                <td>".$row['nama']."</td>
                <td>".$row['no_ktp']."</td>
                <td>".$row['no_hp']."</td>
                <td>".$row['alamat']."</td>
                <td><a href='edittamu.php?id=".$row['id']."'>Edit</a> | 
                    <a href='hapustamu.php?id=".$row['id']."' onclick='return confirm(\"Yakin ingin hapus?\")'>Hapus</a></td>
              </tr>";
    }
    echo "</table>";
} else {
    echo "Belum ada data tamu.";
}
?>
