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

    <?php if ($this->uri->segment(3) != 'detail') : ?>
        <div class="row">
            <div class="col-sm-6">
                <div class="form-group">
                    <label for="surat">Jenis Surat</label>
                    <select name="surat" id="surat" class="form-control">
                        <option value="">-- Pilih Jenis Surat</option>
                        <?php foreach (templateSurat() as $surat) : ?>
                            <option value="<?= $surat->id; ?>" <?= ($idSurat == $surat->id) ? 'selected' : ''; ?> data-kode="<?= $surat->kode; ?>"><?= $surat->perihal; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <?php if ($v_surat != null) : ?>
        <?php $this->load->view($v_surat); ?>
    <?php endif; ?>
</div>

<script>
    $('#surat').change(function() {
        const idSurat = $(this).find(':selected').val();
        const kode = $(this).find(':selected').data('kode');

        if (idSurat === '') {
            return 0;
        }

        document.location.href = `<?php echo base_url('user/permohonan?surat=') ?>${idSurat}`;
    })
</script>