<?php

include('../../koneksi.php');

$db = new database();

if(isset($_GET['id']))
{
    $id_paket = $_GET['id'];

    $data_paket = $db->edit_paket($id_paket);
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

    <title>Edit Paket Sewa</title>

</head>

<body>

<h3 align="center">EDIT PAKET SEWA</h3>

<hr/>

<form method="post" action="../../proses.php?action=update_paket">

<input
    type="hidden"
    name="id_paket"
    value="<?php echo $data_paket['id_paket']; ?>"
>

<table align="center">

    <tr>

        <td>NAMA PAKET</td>
        <td>:</td>

        <td>

            <input
                type="text"
                name="nama_paket"
                value="<?php echo $data_paket['nama_paket']; ?>"
                required
            >

        </td>

    </tr>

    <tr>

        <td>DURASI</td>
        <td>:</td>

        <td>

            <input
                type="number"
                name="durasi"
                min="1"
                value="<?php echo $data_paket['durasi']; ?>"
                required
            >

            Jam

        </td>

    </tr>

    <tr>

        <td>HARGA</td>
        <td>:</td>

        <td>

            Rp

            <input
                type="number"
                name="harga"
                min="0"
                step="1000"
                value="<?php echo $data_paket['harga']; ?>"
                required
            >

        </td>

    </tr>

    <tr>

        <td>KETERANGAN</td>
        <td>:</td>

        <td>

            <textarea
                name="keterangan"
                rows="4"
                cols="30"
            ><?php echo $data_paket['keterangan']; ?></textarea>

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