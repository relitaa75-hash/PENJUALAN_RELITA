<?php include 'header.php'; ?>
<?php include '../koneksi.php'; ?>

<div class="container">
	<div class="panel">
		<div class="panel-heading">
			<h4>Edit Penjualan</h4>
		</div>
		<div class="panel-body">

			<div class="col-md-8 col-md-offset-2">
				<a href="penjualan.php" class="btn btn-sm btn-info pull-right">Kembali</a>
				<br><br>

				<?php
				$id = $_GET['id'];
				$data = mysqli_query($koneksi,"SELECT * FROM penjualan WHERE id_jual='$id'");
				$p = mysqli_fetch_assoc($data);
				?>

				<form method="post" action="penjualan_update.php">
					<input type="hidden" name="id_jual" value="<?= $p['id_jual']; ?>">

					<div class="form-group">
						<label>Pembeli</label>
						<select class="form-control" name="pelanggan" required>
							<option value="">- Pilih Pembeli -</option>
							<?php
							$pelanggan = mysqli_query($koneksi,"SELECT * FROM pelanggan");
							while($pl = mysqli_fetch_assoc($pelanggan)){
							?>
								<option value="<?= $pl['pelanggan_id']; ?>"
									<?php if($pl['pelanggan_id']==$p['pelanggan_id']) echo "selected"; ?>>
									<?= $pl['pelanggan_nama']; ?>
								</option>
							<?php } ?>
						</select>
					</div>

					<div class="form-group">
						<label>Total Harga</label>
						<input type="number" class="form-control" 
							   name="total_harga" 
							   value="<?= $p['total_harga']; ?>" required>
					</div>

					<input type="submit" class="btn btn-primary" value="Update">
				</form>

			</div>

		</div>
	</div>
</div>