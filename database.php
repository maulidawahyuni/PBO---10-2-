<?php
class database{
    var $host = "localhost";
    var $username = "root";
    var $password = "";
    var $database = "belajar_oop";
    var $koneksi = "";

    function __construct(){
        session_start();
        $this->koneksi = mysqli_connect($this->host, $this->username, $this->password, $this->database);
        if(mysqli_connect_errno()){
            echo "Koneksi database gagal : " . mysqli_connect_error();
        }
    }

    // =================== READ ===================
    function tampil_data(){
        $hasil = [];
        $query = "SELECT id_barang, kode_barang, nama_barang, stok, harga_beli, harga_jual FROM tb_barang";
        $data = mysqli_query($this->koneksi, $query);
        while($row = mysqli_fetch_array($data)){
            $hasil[] = $row;
        }
        return $hasil;
    }

    function tampil_edit_data($id_barang){
        $hasil = [];
        $query = "SELECT id_barang, kode_barang, nama_barang, stok, harga_beli, harga_jual FROM tb_barang WHERE id_barang='$id_barang'";
        $data = mysqli_query($this->koneksi, $query);
        while($d = mysqli_fetch_array($data)){
            $hasil[] = $d;
        }
        return $hasil;
    }

    function cari_data($nama_barang){
        $hasil = [];
        $query = "SELECT id_barang, kode_barang, nama_barang, stok, harga_beli, harga_jual 
                  FROM tb_barang 
                  WHERE nama_barang LIKE '%$nama_barang%'";
        $data = mysqli_query($this->koneksi, $query);
        while($row = mysqli_fetch_array($data)){
            $hasil[] = $row;
        }
        return $hasil;
    }

    // =================== CREATE ===================
    function tambah_data($kode_barang,$nama_barang,$stok,$harga_beli,$harga_jual){
        $query = "INSERT INTO tb_barang VALUES ('','$kode_barang','$nama_barang','$stok','$harga_beli','$harga_jual')";
        mysqli_query($this->koneksi, $query);
    }

    // =================== UPDATE ===================
    function edit_data($id_barang,$kode_barang,$nama_barang,$stok,$harga_beli,$harga_jual){
        $query = "UPDATE tb_barang SET 
                    kode_barang='$kode_barang', 
                    nama_barang='$nama_barang', 
                    stok='$stok', 
                    harga_beli='$harga_beli', 
                    harga_jual='$harga_jual' 
                  WHERE id_barang='$id_barang'";
        mysqli_query($this->koneksi, $query);
    }

    // =================== DELETE ===================
    function delete_data($id_barang){
        mysqli_query($this->koneksi, "DELETE FROM tb_barang WHERE id_barang='$id_barang'");
    }
}
?>
