<?php
require_once __DIR__.'/includes/bootstrap.php';requireRole('patient');
$uid=(int)$_SESSION['user_id'];$p=$db->prepare("SELECT p.* FROM patients p WHERE p.user_id=?");$p->execute([$uid]);$profile=$p->fetch();
$queue=new Queue($db);$message='';$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 $name=trim($_POST['name']??'');$nik=trim($_POST['nik']??'');$address=trim($_POST['address']??'');$age=(int)($_POST['age']??0);$poli=$_POST['poli']??'';$pregnant=($_POST['pregnant']??'')==='1';
 $polis=['Umum','Gigi','THT','Kandungan','Bedah','Mata'];
 if(!$name||!$nik||!$address||$age<1||!in_array($poli,$polis,true))$error='Periksa kembali data pendaftaran.';
 else{
  $category=$age>=60?new ElderlyQueue():($pregnant?new PregnancyQueue():new GeneralQueue());
  try{$queue->create($uid,$name,$nik,$address,$age,$poli,$category,false);$message='Nomor antrean berhasil dibuat. Pantau status pada riwayat antrean.';}
  catch(Throwable $e){$error='Antrean gagal dibuat: '.$e->getMessage();}
 }
}
$queues=$queue->getPatientQueues($uid);$pageTitle='Dashboard Pasien';require __DIR__.'/includes/header.php';?>
<div class="section-title"><div><span class="eyebrow" style="color:var(--teal)">AREA PASIEN</span><h2>Halo, <?=e($_SESSION['name'])?> 👋</h2><p class="muted">Daftar antrean online dan pantau proses pelayanan.</p></div><button class="senior-toggle" id="seniorToggle">Aa Mode Lansia</button></div>
<?php if($message):?><div class="alert success"><?=e($message)?></div><?php endif;?><?php if($error):?><div class="alert"><?=e($error)?></div><?php endif;?>
<div class="form-card" style="max-width:none"><h3>Ambil Nomor Antrean</h3><p class="muted">Untuk demo, data identitas dapat disesuaikan saat mendaftar antrean.</p>
<form method="post"><div class="form-grid">
<div class="field"><label>Nama pasien</label><input name="name" value="<?=e($profile['name']??$_SESSION['name'])?>" required></div><div class="field"><label>NIK</label><input name="nik" value="<?=e($profile['nik']??'')?>" required></div>
<div class="field full"><label>Alamat</label><textarea name="address" rows="2" required><?=e($profile['address']??'')?></textarea></div>
<div class="field"><label>Usia</label><input type="number" name="age" min="1" max="120" value="<?=e($profile['age']??'')?>" required></div>
<div class="field"><label>Poliklinik</label><select name="poli" required><option value="">Pilih poli</option><?php foreach(['Umum','Gigi','THT','Kandungan','Bedah','Mata'] as $v):?><option><?=e($v)?></option><?php endforeach;?></select></div>
<div class="field full"><label><input style="width:auto" type="checkbox" name="pregnant" value="1"> Pasien ibu hamil (prioritas khusus)</label><small class="muted">Usia 60 tahun ke atas otomatis masuk kategori lansia.</small></div>
</div><button class="btn">Ambil Antrean Online</button></form></div>
<div class="section-title"><h2>Riwayat Antrean Saya</h2><a href="display.php">Lihat display publik →</a></div>
<div class="table-wrap"><table><thead><tr><th>Tanggal</th><th>Nomor</th><th>Poli</th><th>Kategori</th><th>Status</th></tr></thead><tbody>
<?php foreach($queues as $q):?><tr><td><?=e($q['queue_date'])?></td><td><b><?=e($q['queue_no'])?></b></td><td><?=e($q['poli'])?></td><td><?=e($q['category'])?></td><td><span class="pill <?=e($q['status'])?>"><?=e(ucfirst($q['status']))?></span></td></tr><?php endforeach;?>
<?php if(!$queues):?><tr><td colspan="5">Belum ada riwayat antrean.</td></tr><?php endif;?></tbody></table></div>
<?php require __DIR__.'/includes/footer.php';?>
