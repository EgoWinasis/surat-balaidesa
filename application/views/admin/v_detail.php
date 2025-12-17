<div class="container-xl px-4 mt-5">
	<!-- Custom page header alternative example-->
	<div class="d-flex justify-content-between align-items-sm-center flex-column flex-sm-row mb-4">
		<div class="me-4 mb-3 mb-sm-0">
			<h1 class="mb-0"><?= $title; ?></h1>
			<div class="small">
				<span class="fw-500 text-primary"><?= date('D'); ?></span>
				&middot; <?= date('F d, Y'); ?> &middot; <?= date('H:m'); ?>
			</div>
		</div>
	</div>
	<div class="mb-3">
		<a href="<?= base_url('admin/surat/permohonanSurat'); ?>" class="btn btn-sm btn-warning"><i class="fas fa-arrow-left"></i> Kembali</a>
	</div>
	<?php if ($v_surat != null) : ?>
		<?php $this->load->view($v_surat); ?>
	<?php endif; ?>
</div>