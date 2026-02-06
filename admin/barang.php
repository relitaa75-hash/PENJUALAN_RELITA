 <?php
  include 'header.php';
  include '../koneksi.php';
?>

<div class="container">
  <div class="panel">
    <div class="panel-heading">
      <h4>Data Barang</h4>
    </div>

    <div class="panel-body">

      <!-- FORM TAMBAH BARANG -->
      <form method="post">
        <div class="row">
          <div class="col-md-3">
            <input type="text" name="nama" class="form-control" placeholder="Nama Barang" required>
          </div>
          <div class="col-md-2">
            <input type="number" name="hb" class="form-control" placeholder="Harga Beli" required>
          </div>
          <div class="col-md-2">
            <input type="number" name="hj" class="form-control" placeholder="Harga Jual" required>
          </div>
          <div class="col-md-2">
            <input type="number" name="stok" class="form-control" placeholder="Stok" required>
          </div>
          <div class="col-md-3">
            <button type="submit" name="simpan" class="btn btn-primary">
              <i class="glyphicon glyphicon-plus"></i> Tambah
            </button>
          </div>
        </div>
      </form>

      <br>

      <?php
      // SIMPAN BARANG
      if(isset($_POST['simpan'])){
        mysqli_query($koneksi,"INSERT INTO barang VALUES(
          NULL,
          '$_POST[nama]',
          '$_POST[hb]',
          '$_POST[hj]',
          '$_POST[stok]'
        )");
        echo "<script>location='barang.php';</script>";
      }
      ?>

      <!-- TABEL BARANG -->
      <table class="table table-bordered table-striped">
        <tr>
          <th width="1%">No</th>
          <th>Nama Barang</th>
          <th>Harga Beli</th>
          <th>Harga Jual</th>
          <th>Stok</th>
          <th width="15%">Opsi</th>
        </tr>

        <?php
        $no = 1;
        $data = mysqli_query($koneksi,"SELECT * FROM barang ORDER BY id_barang DESC");
        while($d = mysqli_fetch_assoc($data)){
        ?>
        <tr>
          <td><?php echo $no++; ?></td>
          <td><?php echo $d['nama_barang']; ?></td>
          <td><?php echo "Rp.".number_format($d['harga_beli']); ?></td>
          <td><?php echo "Rp.".number_format($d['harga_jual']); ?></td>
          <td><?php echo $d['stok']; ?></td>
          <td>
            <a href="barang_hapus.php?id=<?php echo $d['id_barang']; ?>" 
               class="btn btn-danger btn-sm"
               onclick="return confirm('Yakin hapus data?')">
               <i class="glyphicon glyphicon-trash"></i>
            </a>
          </td>
        </tr>
        <?php } ?>
      </table>

    </div>
  </div>
</div>

