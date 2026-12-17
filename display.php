<?php require_once __DIR__.'/includes/bootstrap.php';$pageTitle='Display Antrean';require __DIR__.'/includes/header.php';?>
<div class="display-page" id="liveDisplay"><div class="display-head"><div><span class="eyebrow" style="color:var(--teal)">INFORMASI PELAYANAN</span><h1>Display Antrean Klinik</h1><p class="muted">Informasi diperbarui otomatis setiap 5 detik.</p></div><button class="senior-toggle" id="seniorToggle">Aa Mode Lansia</button></div>
<div class="display-grid"><div class="now-card"><div class="eyebrow">NOMOR SEDANG DIPANGGIL</div><div class="number" id="currentQueue">—</div><h2 id="currentPoli">Belum ada pemanggilan</h2><p>Silakan menuju ruang poliklinik sesuai informasi di layar.</p></div>
<div class="card"><h3>Antrean Hari Ini</h3><div id="queueList"><p class="muted">Memuat data antrean...</p></div></div></div></div>
<?php require __DIR__.'/includes/footer.php';?>
