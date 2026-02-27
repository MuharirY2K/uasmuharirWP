<?php
    #1. Meng-koneksikan PHP ke MySQL
    include("../koneksi.php");
    #2. Mengambil Value dari Form Tambah
    $id = $_POST['id'];
    $nama_unit = $_POST['nama_unit'];
    $no_rangka = $_POST['no_rangka'];
    $tahun_produksi = $_POST['tahun_produksi'];
    $harga_jual = $_POST['harga_jual'];
    $status_stok = $_POST['status_stok'];
    $id_merk = $_POST['id_merk'];
    $id_tipe = $_POST['id_tipe'];
    $nama_foto = $_FILES['foto_unit']['name'];
    $tmp_foto = $_FILES['foto_unit']['tmp_name'];
    if($nama_foto != ""){
        $ext = pathinfo($nama_foto, PATHINFO_EXTENSION);
        if (!in_array($ext, ['jpg', 'jpeg', 'png'])) {
            echo "Format file hanya JPG/PNG.";
            exit();
        }
        $qry = "SELECT * FROM kendaraan WHERE id_kendaraan='$id'";
        $hapus_foto = mysqli_query($koneksi,$qry);
        $data = mysqli_fetch_array($hapus_foto);
        $nama_foto_hapus = $data['foto_unit'];
        $lokasi_foto = "../img/$nama_foto_hapus";
        if(file_exists($lokasi_foto)){
            unlink($lokasi_foto);
        }
        #3. Query Update (proses edit data)
        $query = "UPDATE kendaraan SET nama_unit='$nama_unit', no_rangka='$no_rangka', tahun_produksi='$tahun_produksi',
        harga_jual='$harga_jual', status_stok='$status_stok', id_merk='$id_merk', id_tipe='$id_tipe', foto_unit='$nama_foto'
        WHERE id_kendaraan='$id'";
        move_uploaded_file($tmp_foto,"../img/$nama_foto");
    }else{
        #3. Query Update (proses edit data)
        $query = "UPDATE kendaraan SET nama_unit='$nama_unit', no_rangka='$no_rangka', tahun_produksi='$tahun_produksi',
        harga_jual='$harga_jual', status_stok='$status_stok', id_merk='$id_merk', id_tipe='$id_tipe'
        WHERE id_kendaraan='$id'";
    }
    $tambah = mysqli_query($koneksi,$query);
    #4. Jika Berhasil triggernya apa? (optional)
    if($tambah){
        header("location:index.php");
    }else{
        echo "Data Gagal diubah";
    }
?>