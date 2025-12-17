<div class="row mt-3 mb-5 f-surat" id="SUKET">
	<div class="col-lg-12">
		<div class="card">
			<div class="card-header bg-primary">
				<h4>Form Surat Keterangan</h4>
			</div>
			<div class="card-body">
				<form action="<?= base_url('admin/surat/editPermohonan'); ?>" method="POST">
					<input type="hidden" name="idSurat" id="idSurat-SUKET" value="<?= $permohonan->idSurat; ?>">
					<input type="hidden" name="id" value="<?= $permohonan->id; ?>">
					<div class="form-group">
						<label for="nama">Nama</label>
						<input type="text" name="nama" class="form-control" readonly value="<?= $identitas->name; ?>">
					</div>
					<div class="form-group mt-3">
						<label for="tempat_lahir">Tempat, Tanggal Lahir</label>
						<input type="text" name="tempat_lahir" class="form-control" readonly required value="<?= $identitas->tempat_lahir . ', ' . date('d M Y', strtotime($identitas->tanggal_lahir)); ?>">
					</div>
					<div class="form-group mt-3">
						<label for="alamat">Alamat</label>
						<textarea name="alamat" rows="5" class="form-control" required readonly><?= $identitas->alamat; ?></textarea>
					</div>
					<div class="form-group mt-3">
						<label for="keterangan">Keterangan</label>
						<textarea name="keterangan" rows="5" class="form-control" required><?= ($this->uri->segment(3) == 'detail') ? $permohonan->keterangan : ''; ?></textarea>
					</div>
					<div class="form-group">
						<button type="submit" class="btn btn-primary mt-3">Simpan</button>
					</div>
				</form>
			</div>
		</div>
	</div>
</div>