<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Tambah Paket Sewa</title>

</head>

<body>

<h3 align="center">TAMBAH PAKET SEWA</h3>

<hr/>

<form method="post" action="../../proses.php?action=add_paket">

<table align="center">

    <tr>

        <td>NAMA PAKET</td>
        <td>:</td>

        <td>
            <input
                type="text"
                name="nama_paket"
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
                placeholder="Contoh: 25000"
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
            ></textarea>

        </td>

    </tr>

    <tr>

        <td></td>
        <td></td>

        <td>

            <input
                type="submit"
                value="Simpan"
            >

            <input
                type="reset"
                value="Reset"
            >

        </td>

    </tr>

</table>

</form>

<br>

<center>

    <a href="index.php">
        Kembali
    </a>

</center>

</body>

</html>