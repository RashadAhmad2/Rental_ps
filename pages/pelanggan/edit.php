<?php

include('../../koneksi.php');

$db = new database();

if(isset($_GET['id']))
{
    $id_pelanggan = $_GET['id'];

    $data_pelanggan = $db->edit_pelanggan($id_pelanggan);
}
else
{
    header('location:index.php');
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Pelanggan</title>

</head>

<body>

<h3 align="center">EDIT DATA PELANGGAN</h3>

<hr/>

<form method="post" action="../../proses.php?action=update_pelanggan">

<input
    type="hidden"
    name="id_pelanggan"
    value="<?php echo $data_pelanggan['id_pelanggan']; ?>"
>

<table align="center">

    <tr>

        <td>NAMA PELANGGAN</td>
        <td>:</td>

        <td>

            <input
                type="text"
                name="nama_pelanggan"
                value="<?php echo $data_pelanggan['nama_pelanggan']; ?>"
                required
            >

        </td>

    </tr>

    <tr>

        <td>NO HP</td>
        <td>:</td>

        <td>

            <input
                type="text"
                name="no_hp"
                value="<?php echo $data_pelanggan['no_hp']; ?>"
                required
            >

        </td>

    </tr>

    <tr>

        <td>ALAMAT</td>
        <td>:</td>

        <td>

            <input
                type="text"
                name="alamat"
                value="<?php echo $data_pelanggan['alamat']; ?>"
                required
            >

        </td>

    </tr>

    <tr>

        <td></td>
        <td></td>

        <td>

            <input
                type="submit"
                name="tombol"
                value="Simpan"
            >

            <a href="index.php">
                <button type="button">
                    Kembali
                </button>
            </a>

        </td>

    </tr>

</table>

</form>

</body>

</html>