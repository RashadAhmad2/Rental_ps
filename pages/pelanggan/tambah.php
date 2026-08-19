<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Tambah Pelanggan</title>
</head>

<body>

<h3 align="center">TAMBAH DATA PELANGGAN</h3>

<hr/>

<form method="post" action="../../proses.php?action=add_pelanggan">

<table align="center">

    <tr>
        <td>NAMA PELANGGAN</td>
        <td>:</td>
        <td>
            <input
                type="text"
                name="nama_pelanggan"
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
                required
            >
        </td>
    </tr>

    <tr>
        <td></td>
        <td></td>

        <td>
            <input type="submit" value="Simpan">
            <input type="reset" value="Reset">
        </td>
    </tr>

</table>

</form>

<br>

<center>
    <a href="index.php">Kembali</a>
</center>

</body>
</html>