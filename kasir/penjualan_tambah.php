<?php include 'header.php'; ?>
<?php include '../koneksi.php'; ?>

<div class="container">
	<div class="panel">
		<div class="panel-heading">
			<h4>Penjualan Baru</h4>
		</div>
		<div class="panel-body">

			<div class="col-md-8 col-md-offset-2">
				<a href="penjualan.php" class="btn btn-sm btn-info pull-right">Kembali</a>
				<br><br>

				<form method="post" action="penjualan_aksi.php">

					<input type="hidden" name="user_id" value="<?= $_SESSION['user_id']; ?>">

					<div class="form-group">
						<label>Tanggal Penjualan</label>
						<input type="date" name="tgl_jual" class="form-control"
						       value="<?= date('Y-m-d'); ?>" required>
					</div>

					<br>

					<table class="table table-bordered table-striped">
						<tr>
							<th>Barang</th>
							<th width="20%">Jumlah</th>
						</tr>

						<?php for ($i=0; $i<5; $i++) { ?>
						<tr>
							<td>
								<select name="id_barang[]" class="form-control">
									<option value="">- Pilih Barang -</option>
									<?php
									$barang = mysqli_query($koneksi,"SELECT * FROM barang");
									while($b=mysqli_fetch_array($barang)){
										echo "<option value='$b[id_barang]'>
											$b[nama_barang] (Stok: $b[stok])
										</option>";
									}
									?>
								</select>
							</td>
							<td>
								<input type="number" name="jumlah[]" class="form-control" min="1">
							</td>
						</tr>
						<?php } ?>
					</table>

					<input type="submit" class="btn btn-primary" value="Simpan Penjualan">
				</form>

			</div>

		</div>
	</div>
</div>