<?php

include('koneksi.php');

$db = new database();

$action = $_GET['action'];


// =====================================================
// PS
// =====================================================

if ($action == "add_ps") {

    $db->tambah_ps(
        $_POST['id_ps'],
        $_POST['kode_ps'],
        $_POST['jenis_ps'],
        $_POST['harga_per_jam'],
        $_POST['status']
    );

    header('Location: pages/ps/index.php');
}


elseif ($action == "update_ps") {

    $db->update_ps(
        $_POST['id_ps'],
        $_POST['kode_ps'],
        $_POST['jenis_ps'],
        $_POST['harga_per_jam'],
        $_POST['status']
    );

    header('Location: pages/ps/index.php');
}

elseif ($action == "update_status_ps") {

    $db->update_status_ps(
        $_POST['id_ps'],
        $_POST['status']
    );

    header('Location: pages/ps/index.php');
}


elseif ($action == "delete_ps") {

    $db->delete_ps($_GET['id_ps']);

    header('Location: pages/ps/index.php');
}



// =====================================================
// PELANGGAN
// =====================================================

elseif ($action == "add_pelanggan") {

    $db->tambah_pelanggan(
        $_POST['nama_pelanggan'],
        $_POST['no_hp'],
        $_POST['alamat']
    );

    header('Location: pages/pelanggan/index.php');
}


elseif ($action == "update_pelanggan") {

    $db->update_pelanggan(
        $_POST['id_pelanggan'],
        $_POST['nama_pelanggan'],
        $_POST['no_hp'],
        $_POST['alamat']
    );

    header('Location: pages/pelanggan/index.php');
}


elseif ($action == "delete_pelanggan") {

    $db->delete_pelanggan($_GET['id_pelanggan']);

    header('Location: pages/pelanggan/index.php');
}



// =====================================================
// PAKET
// =====================================================

elseif ($action == "add_paket") {

    $db->tambah_paket(
        $_POST['id_paket'],
        $_POST['nama_paket'],
        $_POST['durasi'],
        $_POST['harga'],
        $_POST['keterangan']
    );

    header('Location: pages/paket/index.php');
}


elseif ($action == "update_paket") {

    $db->update_paket(
        $_POST['id_paket'],
        $_POST['nama_paket'],
        $_POST['durasi'],
        $_POST['harga'],
        $_POST['keterangan']
    );

    header('Location: pages/paket/index.php');
}


elseif ($action == "delete_paket") {

    $db->delete_paket($_GET['id_paket']);

    header('Location: pages/paket/index.php');
}



// =====================================================
// RENTAL
// =====================================================

elseif ($action == "add_rental") {

    $db->tambah_rental(
        $_POST['id_rental'],
        $_POST['id_pelanggan'],
        $_POST['tanggal_rental'],
        $_POST['waktu_mulai'],
        $_POST['waktu_selesai'],
        $_POST['total_harga'],
        $_POST['status']
    );

    header('Location: pages/rental/index.php');
}


elseif ($action == "update_rental") {

    $db->update_rental(
        $_POST['id_rental'],
        $_POST['id_pelanggan'],
        $_POST['tanggal_rental'],
        $_POST['waktu_mulai'],
        $_POST['waktu_selesai'],
        $_POST['total_harga'],
        $_POST['status']
    );

    header('Location: pages/rental/index.php');
}


elseif ($action == "delete_rental") {

    $db->delete_rental($_GET['id_rental']);

    header('Location: pages/rental/index.php');
}



// =====================================================
// DETAIL RENTAL
// =====================================================

elseif ($action == "add_detail_rental") {

    $db->tambah_detail_rental(
        $_POST['id_detail'],
        $_POST['id_rental'],
        $_POST['id_ps'],
        $_POST['id_paket'],
        $_POST['harga']
    );

    header('Location: pages/rental/index.php');
}


elseif ($action == "update_detail_rental") {

    $db->update_detail_rental(
        $_POST['id_detail'],
        $_POST['id_rental'],
        $_POST['id_ps'],
        $_POST['id_paket'],
        $_POST['harga']
    );

    header('Location: pages/rental/index.php');
}


elseif ($action == "delete_detail_rental") {

    $db->delete_detail_rental($_GET['id_detail']);

    header('Location: pages/rental/index.php');
}



// =====================================================
// PEMBAYARAN
// =====================================================

elseif ($action == "add_pembayaran") {

    $db->tambah_pembayaran(
        $_POST['id_pembayaran'],
        $_POST['id_rental'],
        $_POST['tanggal_pembayaran'],
        $_POST['jumlah_bayar'],
        $_POST['metode_pembayaran'],
        $_POST['kembalian']
    );

    header('Location: pages/pembayaran/index.php');
}


elseif ($action == "update_pembayaran") {

    $db->update_pembayaran(
        $_POST['id_pembayaran'],
        $_POST['id_rental'],
        $_POST['tanggal_pembayaran'],
        $_POST['jumlah_bayar'],
        $_POST['metode_pembayaran'],
        $_POST['kembalian']
    );

    header('Location: pages/pembayaran/index.php');
}


elseif ($action == "delete_pembayaran") {

    $db->delete_pembayaran($_GET['id_pembayaran']);

    header('Location: pages/pembayaran/index.php');
}



// =====================================================
// PENGEMBALIAN
// =====================================================

elseif ($action == "add_pengembalian") {

    $db->tambah_pengembalian(
        $_POST['id_pengembalian'],
        $_POST['id_rental'],
        $_POST['waktu_pengembalian'],
        $_POST['keterlambatan'],
        $_POST['denda'],
        $_POST['kondisi_ps']
    );

    header('Location: pages/pengembalian/index.php');
}


elseif ($action == "update_pengembalian") {

    $db->update_pengembalian(
        $_POST['id_pengembalian'],
        $_POST['id_rental'],
        $_POST['waktu_pengembalian'],
        $_POST['keterlambatan'],
        $_POST['denda'],
        $_POST['kondisi_ps']
    );

    header('Location: pages/pengembalian/index.php');
}


elseif ($action == "delete_pengembalian") {

    $db->delete_pengembalian($_GET['id_pengembalian']);

    header('Location: pages/pengembalian/index.php');
}

?>