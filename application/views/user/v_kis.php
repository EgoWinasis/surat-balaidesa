<div class="row mt-3 mb-5 f-surat" id="KIS">
	<div class="col-lg-12">
		<div class="card">
			<div class="card-header bg-primary">
				<h4>Form Surat Keterangan</h4>
			</div>
			<div class="card-body">
				<form action="<?= base_url('user/permohonan/add'); ?>" method="POST" enctype="multipart/form-data">
					<input type="hidden" name="idSurat" id="idSurat-KIS" value="<?= $idSurat; ?>">
					<?php if ($this->uri->segment(3) == 'detail') : ?>
						<input type="hidden" name="id" value="<?= $permohonan->id; ?>">
					<?php endif; ?>
					<input type="hidden" name="act" value="<?= ($this->uri->segment(3) == 'detail') ? 'edit' : 'tambah'; ?>">
					<div class="form-group">
						<label for="nama">Nama</label>
						<input type="text" name="nama" class="form-control" readonly value="<?= $this->dt_identitas->nama_lengkap; ?>">
					</div>
					<div class="form-group mt-3">
						<label for="tempat_lahir">Tempat, Tanggal Lahir</label>
						<input type="text" name="tempat_lahir" class="form-control" readonly required value="<?= $this->dt_identitas->tempat_lahir . ', ' . date('d M Y', strtotime($this->dt_identitas->tanggal_lahir)); ?>">
					</div>
					<div class="form-group mt-3">
						<label for="jk">Jenis Kelamin</label>
						<input type="text" name="jk" class="form-control" readonly value="<?= $this->dt_identitas->jenis_kelamin; ?>">
					</div>
					<div class="form-group mt-3">
						<label for="kawin">Status Perkawinan</label>
						<input type="text" name="kawin" class="form-control" required autocomplete="off" value="<?= ($this->uri->segment(3) == 'detail') ? $permohonan->kawin : ''; ?>">
					</div>
					<div class="form-group mt-3">
						<label for="pekerjaan">Pekerjaan</label>
						<input type="text" name="pekerjaan" class="form-control" required autocomplete="off" value="<?= ($this->uri->segment(3) == 'detail') ? $permohonan->pekerjaan : ''; ?>">
					</div>
					<div class="form-group mt-3">
						<label for="alamat">Alamat Terakhir</label>
						<textarea name="alamat" rows="5" class="form-control" required readonly><?= $this->dt_identitas->alamat; ?></textarea>
					</div>
					<div class="form-group mt-3">
						<label for="no_kis">Nomor Kartu KIS</label>
						<input type="text" name="no_kis" class="form-control" required autocomplete="off" value="<?= ($this->uri->segment(3) == 'detail') ? $permohonan->no_kis : ''; ?>">
					</div>
					<div class="form-group">
						<button type="submit" class="btn btn-primary mt-3">Simpan</button>
					</div>
				</form>
			</div>
		</div>
	</div>
</div>