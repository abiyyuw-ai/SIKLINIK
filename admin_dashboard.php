<?php
require_once __DIR__.'/includes/bootstrap.php';requireRole('admin');$queue=new Queue($db);$message='';$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 $action=$_POST['action']??'';
 if($action==='offline'){
  $name=trim($_POST['name']??'');$nik=trim($_POST['nik']??'');$address=trim($_POST['address']??'');$age=(int)($_POST['age']??0);$poli=$_POST['poli']??'';$pregnant=($_POST['pregnant']??'')==='1';
  if(!$name||!$nik||!$address||$age<1||!in_array($poli,['Umum','Gigi','THT','Kandungan','Bedah','Mata'],true))$error='Lengkapi data pasien offline.';
  else{$cat=$age>=60?new ElderlyQueue():($pregnant?new PregnancyQueue():new GeneralQueue());$queue->create(0,$name,$nik,$address,$age,$poli,$cat,true);$message='Antrean offline berhasil ditambahkan.';}
 } else {
  $id=(int)($_POST['queue_id']??0);$status=$_POST['status']??'';
  if($queue->updateStatus($id,$status))$message='Status antrean berhasil diperbarui.';else $error='Perubahan status tidak valid.';
 }
}
$rows=$queue->getToday();$counts=['pending'=>0,'verified'=>0,'called'=>0,'done'=>0];foreach($rows as $r)if(isset($counts[$r['status']]))$counts[$r['status']]++;
$pageTitle='Administrasi Antrean';require __DIR__.'/includes/header.php';?>
<div class="section-title"><div><span class="eyebrow" style="color:var(--teal)">PANEL PETUGAS</span><h2>Administrasi Antrean</h2><p class="muted">Verifikasi pendaftaran online, input pasien offline, dan panggil pasien melalui display.</p></div><a class="btn" href="display.php" target="_blank">Buka Display ↗</a></div>
<?php if($message):?><div class="alert success"><?=e($message)?></div><?php endif;?><?php if($error):?><div class="alert"><?=e($error)?></div><?php endif;?>
<div class="stats"><?php foreach(['pending'=>'Menunggu verifikasi','verified'=>'Terverifikasi','called'=>'Dipanggil','done'=>'Selesai'] as $key=>$label):?><div class="card stat"><span><?=e($label)?></span><strong><?=e($counts[$key])?></strong></div><?php endforeach;?></div>
<div class="section-title"><h2>Input Antrean Offline</h2></div>
<div class="card"><form method="post"><input type="hidden" name="action" value="offline"><div class="form-grid">
<div class="field"><label>Nama pasien</label><input name="name" required></div><div class="field"><label>NIK</label><input name="nik" required></div>
<div class="field full"><label>Alamat</label><input name="address" required></div><div class="field"><label>Usia</label><input type="number" name="age" min="1" max="120" required></div>
<div class="field"><label>Poli</label><select name="poli"><?php foreach(['Umum','Gigi','THT','Kandungan','Bedah','Mata'] as $v):?><option><?=e($v)?></option><?php endforeach;?></select></div>
<div class="field full"><label><input style="width:auto" type="checkbox" name="pregnant" value="1"> Ibu hamil</label></div></div><button class="btn">Tambah Antrean Offline</button></form></div>
<div class="section-title"><h2>Daftar Antrean Hari Ini</h2><span class="muted">Urutan terbaru diperbarui saat halaman dimuat</span></div>
<div class="table-wrap"><table><thead><tr><th>Nomor</th><th>Pasien</th><th>Poli</th><th>Kategori</th><th>Sumber</th><th>Status</th><th>Aksi</th></tr></thead><tbody>
<?php foreach($rows as $r):?><tr><td><b><?=e($r['queue_no'])?></b></td><td><?=e($r['patient_name'])?><br><small class="muted"><?=e($r['nik'])?></small></td><td><?=e($r['poli'])?></td><td><?=e($r['category'])?></td><td><?= $r['is_offline']?'Offline':'Online' ?></td><td><span class="pill <?=e($r['status'])?>"><?=e(ucfirst($r['status']))?></span></td><td><div class="actions">
<?php if($r['status']==='pending'):?><form method="post"><input type="hidden" name="queue_id" value="<?=$r['id']?>"><input type="hidden" name="status" value="verified"><button class="btn btn-sm">Verifikasi</button></form><form method="post"><input type="hidden" name="queue_id" value="<?=$r['id']?>"><input type="hidden" name="status" value="rejected"><button class="btn btn-sm" style="background:#d95d5d">Tolak</button></form><?php endif;?>
<?php if($r['status']==='verified'):?><form method="post"><input type="hidden" name="queue_id" value="<?=$r['id']?>"><input type="hidden" name="status" value="called"><button class="btn btn-sm">Panggil</button></form><?php endif;?>
<?php if($r['status']==='called'):?><form method="post"><input type="hidden" name="queue_id" value="<?=$r['id']?>"><input type="hidden" name="status" value="done"><button class="btn btn-sm btn-light">Selesai</button></form><?php endif;?>
</div></td></tr><?php endforeach;?>
<?php if(!$rows):?><tr><td colspan="7">Belum ada antrean hari ini.</td></tr><?php endif;?></tbody></table></div>
<?php require __DIR__.'/includes/footer.php';?>
