<?php

include('../../koneksi.php');

$db = new database();

$data_ps = $db->tampil_ps();

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Data PS</title>

</head>

<body>

<h3 align="center">DATA PS</h3>

<hr/>

<a href="tambah.php">Tambah PS</a>

<br><br>

<a href="../../index.php">Kembali ke Dashboard</a>

<hr/>

<table border="1" align="center">

    <tr>
        <th>NO</th>
        <th>ID PS</th>
        <th>KODE PS</th>
        <th>JENIS PS</th>
        <th>HARGA PER JAM</th>
        <th>STATUS</th>
        <th>ACTION</th>
    </tr>

    <?php

    $no = 1;

    foreach($data_ps as $row){

    ?>

    <tr>

        <td>
            <?php echo $no++; ?>
        </td>

        <td>
            <?php echo $row['id_ps']; ?>
        </td>

        <td>
            <?php echo $row['kode_ps']; ?>
        </td>

        <td>
            <?php echo $row['jenis_ps']; ?>
        </td>

        <td>
            Rp <?php echo number_format($row['harga_per_jam'], 0, ',', '.'); ?>
        </td>

        <td>

            <form
                method="post"
                action="../../proses.php?action=update_status_ps"
            >

                <input
                    type="hidden"
                    name="id_ps"
                    value="<?php echo $row['id_ps']; ?>"
                >

                <select
                    name="status"
                    onchange="this.form.submit()"
                >

                    <option
                        value="Tersedia"
                        <?php
                        echo ($row['status'] == 'Tersedia')
                            ? 'selected'
                            : '';
                        ?>
                    >
                        Tersedia
                    </option>

                    <option
                        value="Disewa"
                        <?php
                        echo ($row['status'] == 'Disewa')
                            ? 'selected'
                            : '';
                        ?>
                    >
                        Disewa
                    </option>

                    <option
                        value="Maintenance"
                        <?php
                        echo ($row['status'] == 'Maintenance')
                            ? 'selected'
                            : '';
                        ?>
                    >
                        Maintenance
                    </option>

                </select>

            </form>

        </td>

        <td>

            <a href="edit.php?id=<?php echo $row['id_ps']; ?>">
                Update
            </a>

            |

            <a
                href="../../proses.php?action=delete_ps&id_ps=<?php echo $row['id_ps']; ?>"
                onclick="return confirm('Yakin ingin menghapus data PS ini?')"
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