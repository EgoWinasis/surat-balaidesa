<html>

<head>
	<title>Surat Keterangan</title>
	<style>
		body {
			margin: 0;
		}

		#footer {
			position: relative;
			right: 50px;
		}

		.bungkus {
			padding: 10px 40px;
			line-height: 1.8;
			font-size: 16px;
			width: 590px;
		}

		.instansi {
			margin-top: 30px;
			width: 670px;
			border: 1px;
		}

		.isi {
			margin-top: 10px;
			width: 667px;
		}

		.mhs {
			border-collapse: collapse;
			margin-top: -8px;
		}

		.mhs tr td {
			border: 1px solid #000;
			padding: 4px 6px;
		}

		.mhs2 {
			margin-left: 50px;
			border-collapse: collapse
		}

		.mhs2 tr td {
			padding: 4px 6px;
		}

		.meta_surat tr td {
			padding: 4px 0;
		}

		.ttd {
			line-height: normal;
			margin-left: 400px;
		}

		.tab {
			display: inline-block;
			margin-left: 32px;
		}
	</style>
</head>

<body>
	<img src="<?= base_url('assets/img/kop-surat.jpg'); ?>" width="750" />
	<br />
	<div style="text-align: center; margin-top: 10px;">
		<b style="font-size: 20px;"><u>SURAT KETERANGAN</u></b><br />
		<span style="font-size: 16px;">No : <?= $permohonan->nomor; ?></span>
	</div>
	<br />
	<div class="bungkus">
		<table style="margin-bottom: 10px;">
			<tr>
				<td width="670">Kecamatan Kramat kabupaten Tegal, dengan ini menerbitkan Surat Keterangan / Pengantar untuk mendapatkan pelayanan tersebut di bawah ini kepada :</td>
			</tr>
		</table>

		<table style="table-layout: fixed; width: 100%; line-height: normal; margin-left: 25px;">
			<tr>
				<td width="170">NIK</td>
				<td width="10">:</td>
				<td><?= $identitas->nik; ?></td>
			</tr>
			<tr>
				<td width="170">Nama</td>
				<td width="10">:</td>
				<td><b><?= $identitas->nama_lengkap; ?></b></td>
			</tr>
			<tr>
				<td>Tempat, Tanggal Lahir</td>
				<td>:</td>
				<td><?= $identitas->tempat_lahir; ?>, <?= tanggal($identitas->tanggal_lahir); ?></td>
			</tr>
			<tr>
				<td>Jenis Kelamin</td>
				<td>:</td>
				<td><?= $identitas->jenis_kelamin; ?></td>
			</tr>
			<tr>
				<td>Status Perkawinan</td>
				<td>:</td>
				<td><?= $permohonan->kawin; ?></td>
			</tr>
			<tr>
				<td>Pekerjaan</td>
				<td>:</td>
				<td><?= $permohonan->pekerjaan; ?></td>
			</tr>
			<tr>
				<td>Alamat</td>
				<td>:</td>
				<td align="justify" width="420" style="word-wrap: break-word; margin: 0;"><?= $identitas->alamat; ?></td>
			</tr>
			<tr>
				<td rowspan="2">Status Bukti Diri</td>
				<td></td>
				<td>Nomor NIK : <?= $identitas->nik; ?></td>
			</tr>
			<tr>
				<td></td>
				<td>Nomor KK : <?= $identitas->no_kk; ?></td>
			</tr>
			<tr>
				<td>Keterangan</td>
				<td>:</td>
				<td align="justify" width="420" style="word-wrap: break-word; margin: 0;"><?= $permohonan->keterangan; ?></td>
			</tr>
			<tr>
				<td>Keperluan</td>
				<td>:</td>
				<td align="justify" width="420" style="word-wrap: break-word; margin: 0;"><?= $permohonan->keperluan; ?></td>
			</tr>
		</table>

		<br>
		<div class="isi">
			<p align="justify" style="margin: 0;">
				Demikian surat ini kami buat dengan sebenar - benarnya untuk mendapatkan periksa dan pelayanan yang sebaik-baiknya.
			</p>

			<br> <br>
			<div class="ttd">
				Kertaharja, <?= tanggal_indo(); ?><br />
				Kepala Desa Kertaharja<br />
				<br /><br /><br /><br /><br /><br />
				<u><b><?= $setting->namaLurah; ?></b></u><br />
			</div>
		</div>
	</div>
</body>

</html>