<?php

include('../../koneksi.php');

$db = new database();

if(isset($_GET['id']))
{
    $id_ps = $_GET['id'];

    $data_ps = $db->edit_ps($id_ps);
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

    <title>Edit PS</title>

</head>

<body>

<h3 align="center">EDIT DATA PS</h3>

<hr/>

<form method="post" action="../../proses.php?action=update_ps">

<input
    type="hidden"
    name="id_ps"
    value="<?php echo $data_ps['id_ps']; ?>"
>

<table align="center">

    <tr>
        <td>KODE PS</td>
        <td>:</td>
        <td>
            <input
                type="text"
                name="kode_ps"
                value="<?php echo $data_ps['kode_ps']; ?>"
                required
            >
        </td>
    </tr>

    <tr>
        <td>JENIS PS</td>
        <td>:</td>

        <td>

            <select name="jenis_ps" required>

                <option value="PS3"
                <?php
                echo ($data_ps['jenis_ps'] == 'PS3')
                    ? 'selected'
                    : '';
                ?>>
                    PS 3
                </option>

                <option value="PS4"
                <?php
                echo ($data_ps['jenis_ps'] == 'PS4')
                    ? 'selected'
                    : '';
                ?>>
                    PS 4
                </option>

                <option value="PS5"
                <?php
                echo ($data_ps['jenis_ps'] == 'PS5')
                    ? 'selected'
                    : '';
                ?>>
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
                value="<?php echo $data_ps['harga_per_jam']; ?>"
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
                <?php
                echo ($data_ps['status'] == 'Tersedia')
                    ? 'checked'
                    : '';
                ?>
            >
            Tersedia

            <input
                type="radio"
                name="status"
                value="Disewa"
                <?php
                echo ($data_ps['status'] == 'Disewa')
                    ? 'checked'
                    : '';
                ?>
            >
            Disewa

            <input
                type="radio"
                name="status"
                value="Maintenance"
                <?php
                echo ($data_ps['status'] == 'Maintenance')
                    ? 'checked'
                    : '';
                ?>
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