<?php

include('../../koneksi.php');

$db = new database();

$data_paket = $db->tampil_paket();

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Data Paket Sewa</title>

</head>

<body>

<h3 align="center">DATA PAKET SEWA</h3>

<hr/>

<a href="tambah.php">Tambah Paket</a>

<br><br>

<a href="../../index.php">Kembali ke Dashboard</a>

<hr/>

<table border="1" align="center">

    <tr>
        <th>NO</th>
        <th>ID PAKET</th>
        <th>NAMA PAKET</th>
        <th>DURASI</th>
        <th>HARGA</th>
        <th>KETERANGAN</th>
        <th>ACTION</th>
    </tr>

    <?php

    $no = 1;

    foreach($data_paket as $row){

    ?>

    <tr>

        <td>
            <?php echo $no++; ?>
        </td>

        <td>
            <?php echo $row['id_paket']; ?>
        </td>

        <td>
            <?php echo $row['nama_paket']; ?>
        </td>

        <td>
            <?php echo $row['durasi']; ?> Jam
        </td>

        <td>
            Rp <?php echo number_format($row['harga'], 0, ',', '.'); ?>
        </td>

        <td>
            <?php echo $row['keterangan']; ?>
        </td>

        <td>

            <a href="edit.php?id=<?php echo $row['id_paket']; ?>">
                Update
            </a>

            |

            <a
                href="../../proses.php?action=delete_paket&id_paket=<?php echo $row['id_paket']; ?>"
                onclick="return confirm('Yakin ingin menghapus paket ini?')"
            >
                Delete
            </a>

        </td>

    </tr>

    <?php

    }

    ?>

</table>

</body>

</html>