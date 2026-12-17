<?php require_once __DIR__.'/includes/bootstrap.php'; $pageTitle='Beranda'; require __DIR__.'/includes/header.php'; ?>
<section class="hero"><div><div class="eyebrow">Layanan kesehatan lebih mudah</div><h1>Antrean klinik, lebih tertib dan nyaman.</h1><p>Ambil nomor antrean dari rumah, pantau status secara langsung, atau datang ke klinik untuk dibantu petugas. Tersedia jalur prioritas ibu hamil dan lansia.</p><a class="btn" href="register.php">Daftar Pasien</a><a class="btn" href="display.php">Lihat Display Antrean</a></div><div class="hero-art">✚</div></section>
<div class="section-title"><h2>Layanan Poliklinik</h2><span class="muted">Pilih layanan saat mengambil antrean</span></div>
<div class="grid">
<?php foreach(['Poli Umum','Poli Gigi','Poli THT','Poli Kandungan','Poli Bedah','Poli Mata'] as $i=>$p): ?><div class="card"><span class="tag">0<?= $i+1 ?></span><h3 style="margin-top:14px"><?= e($p) ?></h3><p class="muted">Pendaftaran antrean tersedia secara online maupun melalui petugas klinik.</p></div><?php endforeach; ?>
</div>
<div class="card"><h3>Mode ramah lansia</h3><p class="muted">Aktifkan tombol di bawah untuk memperbesar teks dan area interaksi agar lebih mudah dibaca.</p><button class="senior-toggle" id="seniorToggle">Aa Aktifkan Mode Lansia</button></div>
<?php require __DIR__.'/includes/footer.php'; ?>
