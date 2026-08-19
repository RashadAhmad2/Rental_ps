<?php

class database {

    public $host = "localhost";
    public $username = "root";
    public $password = "";
    public $database = "rental_ps";
    public $koneksi;

    function __construct(){

        $this->koneksi = mysqli_connect(
            $this->host,
            $this->username,
            $this->password,
            $this->database
        );

        if (mysqli_connect_errno()) {
            echo "Koneksi database gagal : " . mysqli_connect_error();
        }
    }
    
    //ps

    function tampil_ps(){

        $data = mysqli_query(
            $this->koneksi,
            "SELECT * FROM ps"
        );

        $hasil = [];

        while ($row = mysqli_fetch_array($data)){
            $hasil[] = $row;
        }

        return $hasil;
    }


    function tambah_ps(
        $id_ps,
        $kode_ps,
        $jenis_ps,
        $harga_per_jam,
        $status
    ){

        mysqli_query(
            $this->koneksi,
            "INSERT INTO ps VALUES (
                '$id_ps',
                '$kode_ps',
                '$jenis_ps',
                '$harga_per_jam',
                '$status'
            )"
        );
    }


    function update_ps(
        $id_ps,
        $kode_ps,
        $jenis_ps,
        $harga_per_jam,
        $status
    ){

        mysqli_query(
            $this->koneksi,
            "UPDATE ps SET
                kode_ps='$kode_ps',
                jenis_ps='$jenis_ps',
                harga_per_jam='$harga_per_jam',
                status='$status'
            WHERE id_ps='$id_ps'"
        );
    }

    function update_status_ps($id_ps, $status)
    {
        mysqli_query(
            $this->koneksi,
            "UPDATE ps SET
                status='$status'
            WHERE id_ps='$id_ps'"
        );
    }


    function edit_ps($id_ps){

        $query = mysqli_query(
            $this->koneksi,
            "SELECT * FROM ps
             WHERE id_ps='$id_ps'"
        );

        return mysqli_fetch_array($query);
    }


    function delete_ps($id_ps){

        mysqli_query(
            $this->koneksi,
            "DELETE FROM ps
             WHERE id_ps='$id_ps'"
        );
    }

    // pelanggan

function tampil_pelanggan(){

    $data = mysqli_query(
        $this->koneksi,
        "SELECT * FROM pelanggan"
    );

    $hasil = [];

    while ($row = mysqli_fetch_array($data)){
        $hasil[] = $row;
    }

    return $hasil;
}


function tambah_pelanggan($nama_pelanggan, $no_hp, $alamat)
{
    mysqli_query(
        $this->koneksi,
        "INSERT INTO pelanggan
        (nama_pelanggan, no_hp, alamat)
        VALUES
        ('$nama_pelanggan', '$no_hp', '$alamat')"
    );
}


function update_pelanggan($id_pelanggan, $nama_pelanggan, $no_hp, $alamat)
{
    mysqli_query(
        $this->koneksi,
        "UPDATE pelanggan SET
        nama_pelanggan='$nama_pelanggan',
        no_hp='$no_hp',
        alamat='$alamat'
        WHERE id_pelanggan='$id_pelanggan'"
    );
}


function edit_pelanggan($id_pelanggan){

    $query = mysqli_query(
        $this->koneksi,
        "SELECT * FROM pelanggan
        WHERE id_pelanggan='$id_pelanggan'"
    );

    return mysqli_fetch_array($query);
}


function delete_pelanggan($id_pelanggan){

    mysqli_query(
        $this->koneksi,
        "DELETE FROM pelanggan
        WHERE id_pelanggan='$id_pelanggan'"
    );
}

    //paket sewa

    function tampil_paket(){

        $data = mysqli_query(
            $this->koneksi,
            "SELECT * FROM paket_sewa"
        );

        $hasil = [];

        while ($row = mysqli_fetch_array($data)){
            $hasil[] = $row;
        }

        return $hasil;
    }


    function tambah_paket(
        $id_paket,
        $nama_paket,
        $durasi,
        $harga,
        $keterangan
    ){

        mysqli_query(
            $this->koneksi,
            "INSERT INTO paket_sewa VALUES (
                '$id_paket',
                '$nama_paket',
                '$durasi',
                '$harga',
                '$keterangan'
            )"
        );
    }


    function update_paket(
        $id_paket,
        $nama_paket,
        $durasi,
        $harga,
        $keterangan
    ){

        mysqli_query(
            $this->koneksi,
            "UPDATE paket_sewa SET
                nama_paket='$nama_paket',
                durasi='$durasi',
                harga='$harga',
                keterangan='$keterangan'
            WHERE id_paket='$id_paket'"
        );
    }


    function edit_paket($id_paket){

        $query = mysqli_query(
            $this->koneksi,
            "SELECT * FROM paket_sewa
             WHERE id_paket='$id_paket'"
        );

        return mysqli_fetch_array($query);
    }


    function delete_paket($id_paket){

        mysqli_query(
            $this->koneksi,
            "DELETE FROM paket_sewa
             WHERE id_paket='$id_paket'"
        );
    }

    //rental
    function tampil_rental(){

        $data = mysqli_query(
            $this->koneksi,
            "SELECT * FROM rental"
        );

        $hasil = [];

        while ($row = mysqli_fetch_array($data)){
            $hasil[] = $row;
        }

        return $hasil;
    }


    function tambah_rental(
        $id_rental,
        $id_pelanggan,
        $tanggal_rental,
        $waktu_mulai,
        $waktu_selesai,
        $total_harga,
        $status
    ){

        mysqli_query(
            $this->koneksi,
            "INSERT INTO rental VALUES (
                '$id_rental',
                '$id_pelanggan',
                '$tanggal_rental',
                '$waktu_mulai',
                '$waktu_selesai',
                '$total_harga',
                '$status'
            )"
        );
    }


    function update_rental(
        $id_rental,
        $id_pelanggan,
        $tanggal_rental,
        $waktu_mulai,
        $waktu_selesai,
        $total_harga,
        $status
    ){

        mysqli_query(
            $this->koneksi,
            "UPDATE rental SET
                id_pelanggan='$id_pelanggan',
                tanggal_rental='$tanggal_rental',
                waktu_mulai='$waktu_mulai',
                waktu_selesai='$waktu_selesai',
                total_harga='$total_harga',
                status='$status'
            WHERE id_rental='$id_rental'"
        );
    }


    function edit_rental($id_rental){

        $query = mysqli_query(
            $this->koneksi,
            "SELECT * FROM rental
             WHERE id_rental='$id_rental'"
        );

        return mysqli_fetch_array($query);
    }


    function delete_rental($id_rental){

        mysqli_query(
            $this->koneksi,
            "DELETE FROM rental
             WHERE id_rental='$id_rental'"
        );
    }

    //detail rental

    function tampil_detail_rental(){

        $data = mysqli_query(
            $this->koneksi,
            "SELECT * FROM detail_rental"
        );

        $hasil = [];

        while ($row = mysqli_fetch_array($data)){
            $hasil[] = $row;
        }

        return $hasil;
    }


    function tambah_detail_rental(
        $id_detail,
        $id_rental,
        $id_ps,
        $id_paket,
        $harga
    ){

        mysqli_query(
            $this->koneksi,
            "INSERT INTO detail_rental VALUES (
                '$id_detail',
                '$id_rental',
                '$id_ps',
                '$id_paket',
                '$harga'
            )"
        );
    }


    function update_detail_rental(
        $id_detail,
        $id_rental,
        $id_ps,
        $id_paket,
        $harga
    ){

        mysqli_query(
            $this->koneksi,
            "UPDATE detail_rental SET
                id_rental='$id_rental',
                id_ps='$id_ps',
                id_paket='$id_paket',
                harga='$harga'
            WHERE id_detail='$id_detail'"
        );
    }


    function edit_detail_rental($id_detail){

        $query = mysqli_query(
            $this->koneksi,
            "SELECT * FROM detail_rental
             WHERE id_detail='$id_detail'"
        );

        return mysqli_fetch_array($query);
    }


    function delete_detail_rental($id_detail){

        mysqli_query(
            $this->koneksi,
            "DELETE FROM detail_rental
             WHERE id_detail='$id_detail'"
        );
    }

    //pembayaran

    function tampil_pembayaran(){

        $data = mysqli_query(
            $this->koneksi,
            "SELECT * FROM pembayaran"
        );

        $hasil = [];

        while ($row = mysqli_fetch_array($data)){
            $hasil[] = $row;
        }

        return $hasil;
    }


    function tambah_pembayaran(
        $id_pembayaran,
        $id_rental,
        $tanggal_pembayaran,
        $jumlah_bayar,
        $metode_pembayaran,
        $kembalian
    ){

        mysqli_query(
            $this->koneksi,
            "INSERT INTO pembayaran VALUES (
                '$id_pembayaran',
                '$id_rental',
                '$tanggal_pembayaran',
                '$jumlah_bayar',
                '$metode_pembayaran',
                '$kembalian'
            )"
        );
    }


    function update_pembayaran(
        $id_pembayaran,
        $id_rental,
        $tanggal_pembayaran,
        $jumlah_bayar,
        $metode_pembayaran,
        $kembalian
    ){

        mysqli_query(
            $this->koneksi,
            "UPDATE pembayaran SET
                id_rental='$id_rental',
                tanggal_pembayaran='$tanggal_pembayaran',
                jumlah_bayar='$jumlah_bayar',
                metode_pembayaran='$metode_pembayaran',
                kembalian='$kembalian'
            WHERE id_pembayaran='$id_pembayaran'"
        );
    }


    function edit_pembayaran($id_pembayaran){

        $query = mysqli_query(
            $this->koneksi,
            "SELECT * FROM pembayaran
             WHERE id_pembayaran='$id_pembayaran'"
        );

        return mysqli_fetch_array($query);
    }


    function delete_pembayaran($id_pembayaran){

        mysqli_query(
            $this->koneksi,
            "DELETE FROM pembayaran
             WHERE id_pembayaran='$id_pembayaran'"
        );
    }

    //pengembalian

    function tampil_pengembalian(){

        $data = mysqli_query(
            $this->koneksi,
            "SELECT * FROM pengembalian"
        );

        $hasil = [];

        while ($row = mysqli_fetch_array($data)){
            $hasil[] = $row;
        }

        return $hasil;
    }


    function tambah_pengembalian(
        $id_pengembalian,
        $id_rental,
        $waktu_pengembalian,
        $keterlambatan,
        $denda,
        $kondisi_ps
    ){

        mysqli_query(
            $this->koneksi,
            "INSERT INTO pengembalian VALUES (
                '$id_pengembalian',
                '$id_rental',
                '$waktu_pengembalian',
                '$keterlambatan',
                '$denda',
                '$kondisi_ps'
            )"
        );
    }


    function update_pengembalian(
        $id_pengembalian,
        $id_rental,
        $waktu_pengembalian,
        $keterlambatan,
        $denda,
        $kondisi_ps
    ){

        mysqli_query(
            $this->koneksi,
            "UPDATE pengembalian SET
                id_rental='$id_rental',
                waktu_pengembalian='$waktu_pengembalian',
                keterlambatan='$keterlambatan',
                denda='$denda',
                kondisi_ps='$kondisi_ps'
            WHERE id_pengembalian='$id_pengembalian'"
        );
    }


    function edit_pengembalian($id_pengembalian){

        $query = mysqli_query(
            $this->koneksi,
            "SELECT * FROM pengembalian
             WHERE id_pengembalian='$id_pengembalian'"
        );

        return mysqli_fetch_array($query);
    }


    function delete_pengembalian($id_pengembalian){

        mysqli_query(
            $this->koneksi,
            "DELETE FROM pengembalian
             WHERE id_pengembalian='$id_pengembalian'"
        );
    }

}

?>