<?php

include('../../koneksi.php');

$db = new database();

$data_pelanggan = $db->tampil_pelanggan();

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Data Pelanggan</title>

</head>

<body>

<h3 align="center">DATA PELANGGAN</h3>

<hr/>

<a href="tambah.php">Tambah Pelanggan</a>

<br><br>

<a href="../../index.php">Kembali ke Dashboard</a>

<hr/>

<table border="1" align="center">

    <tr>
        <th>NO</th>
        <th>ID PELANGGAN</th>
        <th>NAMA PELANGGAN</th>
        <th>NO HP</th>
        <th>ALAMAT</th>
        <th>TANGGAL DAFTAR</th>
        <th>ACTION</th>
    </tr>

    <?php

    $no = 1;

    foreach($data_pelanggan as $row){

    ?>

    <tr>

        <td>
            <?php echo $no++; ?>
        </td>

        <td>
            <?php echo $row['id_pelanggan']; ?>
        </td>

        <td>
            <?php echo $row['nama_pelanggan']; ?>
        </td>

        <td>
            <?php echo $row['no_hp']; ?>
        </td>

        <td>
            <?php echo $row['alamat']; ?>
        </td>

        <td>
            <?php
            echo date(
                'd-m-Y H:i',
                strtotime($row['tanggal_daftar'])
            );
            ?>
        </td>

        <td>

            <a href="edit.php?id=<?php echo $row['id_pelanggan']; ?>">
                Update
            </a>

            |

            <a
                href="../../proses.php?action=delete_pelanggan&id_pelanggan=<?php echo $row['id_pelanggan']; ?>"
                onclick="return confirm('Yakin ingin menghapus data pelanggan ini?')"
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