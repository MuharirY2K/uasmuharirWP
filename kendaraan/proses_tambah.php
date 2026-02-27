<?php
    #1. Meng-koneksikan PHP ke MySQL
    include("../koneksi.php");
    #2. Mengambil Value dari Form Tambah
    $nama_unit = $_POST['nama_unit'];
    $no_rangka = $_POST['no_rangka'];
    $tahun_produksi = $_POST['tahun_produksi'];
    $harga_jual = $_POST['harga_jual'];
    $status_stok = $_POST['status_stok'];
    $id_merk = $_POST['id_merk'];
    $id_tipe = $_POST['id_tipe'];
    $nama_foto = $_FILES['foto_unit']['name'];
    $tmp_foto = $_FILES['foto_unit']['tmp_name'];
    $ext = pathinfo($nama_foto, PATHINFO_EXTENSION);
    if (!in_array($ext, ['jpg', 'jpeg', 'png'])) {
        echo "Format file hanya JPG/PNG.";
        exit();
    }
    #3. Query Insert (proses tambah data)
    $query = "INSERT INTO kendaraan (nama_unit, no_rangka, tahun_produksi, harga_jual, status_stok, id_merk, id_tipe, foto_unit)
    VALUES ('$nama_unit', '$no_rangka', '$tahun_produksi', '$harga_jual', '$status_stok', '$id_merk', '$id_tipe', '$nama_foto')";
    move_uploaded_file($tmp_foto,"../img/$nama_foto");
    $tambah = mysqli_query($koneksi,$query);
    #4. Jika Berhasil triggernya apa? (optional)
    if($tambah){
        header("location:index.php");
    }else{
        echo "Data Gagal ditambah";
    }
?>