<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Kendaraan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body style="background-color:#d1e6d4">
    <?php
    include_once("../navbar.php");
    ?>
    <div class="container">
        <div class="row my-5">
            <div class="col-8 m-auto">
                <div class="card shadow p-3 mb-5 bg-body-tertiary rounded">
                    <div class="card-header">
                        <b>FORM TAMBAH KENDARAAN</b>
                    </div>
                    <div class="card-body">
                        <form action="proses_tambah.php" method="POST" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label for="exampleInputEmail1" class="form-label">Nama Unit</label>
                                <input name="nama_unit" type="text" class="form-control" id="exampleInputEmail1"
                                    aria-describedby="emailHelp" required>
                            </div>
                            <div class="mb-3">
                                <label for="exampleInputEmail1" class="form-label">No Rangka</label>
                                <input name="no_rangka" type="text" class="form-control" id="exampleInputEmail1"
                                    aria-describedby="emailHelp" required>
                            </div>
                            <div class="mb-3">
                                <label for="exampleInputEmail1" class="form-label">Tahun Produksi</label>
                                <input name="tahun_produksi" type="number" class="form-control" id="exampleInputEmail1"
                                    aria-describedby="emailHelp" min="1900" max="2099" step="1" required>
                            </div>
                            <div class="mb-3">
                                <label for="exampleInputEmail1" class="form-label">Harga Jual</label>
                                <input name="harga_jual" type="number" class="form-control" id="exampleInputEmail1"
                                    aria-describedby="emailHelp" min="1000000" required>
                            </div>
                            <div class="mb-3">
                                <label for="exampleInputEmail1" class="form-label">Status Stok</label>
                                <select class="form-control" name="status_stok" id="" required>
                                    <option value="">-Pilih Status-</option>
                                    <option value="Tersedia">Tersedia</option>
                                    <option value="Terjual">Terjual</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="exampleInputEmail1" class="form-label">Merk</label>
                                <select class="form-control" name="id_merk" id="" required>
                                    <option value="">-Pilih Merk-</option>
                                    <?php
                                        //kode untuk looping data merk
                                        include_once('../koneksi.php');
                                        $qry_merk = "SELECT * FROM merk";
                                        $data_merk = mysqli_query($koneksi,$qry_merk);
                                        foreach($data_merk as $item_merk){
                                    ?>
                                    <option value="<?=$item_merk['id_merk']?>"><?=$item_merk['nama_merk']?></option>
                                    <?php
                                        }
                                    ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="exampleInputEmail1" class="form-label">Tipe Kendaraan</label>
                                <select class="form-control" name="id_tipe" id="" required>
                                    <option value="">-Pilih Tipe-</option>
                                    <?php
                                        //kode untuk looping data tipe_kendaraan
                                        include_once('../koneksi.php');
                                        $qry_tipe = "SELECT * FROM tipe_kendaraan";
                                        $data_tipe = mysqli_query($koneksi,$qry_tipe);
                                        foreach($data_tipe as $item_tipe){
                                    ?>
                                    <option value="<?=$item_tipe['id_tipe']?>"><?=$item_tipe['nama_tipe']?></option>
                                    <?php
                                        }
                                    ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="exampleInputEmail1" class="form-label">Foto Unit</label>
                                <input name="foto_unit" accept="image/jpeg,image/png" type="file" class="form-control" id="exampleInputEmail1"
                                    aria-describedby="emailHelp" required>
                            </div>
                            <button type="submit" class="btn btn-primary">Submit</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>
</body>
</html>