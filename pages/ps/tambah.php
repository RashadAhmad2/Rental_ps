<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Tambah PS</title>

</head>

<body>

<h3 align="center">TAMBAH DATA PS</h3>

<hr/>

<form method="post" action="../../proses.php?action=add_ps">

<table align="center">

    <tr>
        <td>KODE PS</td>
        <td>:</td>
        <td>
            <input
                type="text"
                name="kode_ps"
                required
            >
        </td>
    </tr>

    <tr>

        <td>JENIS PS</td>
        <td>:</td>

        <td>

            <select name="jenis_ps" required>

                <option value="">
                    -- Pilih Jenis PS --
                </option>

                <option value="PS3">
                    PS 3
                </option>

                <option value="PS4">
                    PS 4
                </option>

                <option value="PS5">
                    PS 5
                </option>

            </select>

        </td>

    </tr>

    <tr>

        <td>HARGA PER JAM</td>
        <td>:</td>

        <td>

            <input
                type="number"
                name="harga_per_jam"
                placeholder="Contoh: 10000"
                min="0"
                step="0.01"
                required
            >

        </td>

    </tr>

    <tr>

        <td>STATUS</td>
        <td>:</td>

        <td>

            <input
                type="radio"
                name="status"
                value="Tersedia"
                required
            >
            Tersedia

            <input
                type="radio"
                name="status"
                value="Disewa"
            >
            Disewa

            <input
                type="radio"
                name="status"
                value="Maintenance"
            >
            Maintenance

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