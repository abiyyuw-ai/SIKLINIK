<?php
require_once __DIR__.'/../includes/bootstrap.php';
header('Content-Type: application/json; charset=utf-8');
$stmt=$db->query("SELECT * FROM queues WHERE queue_date=CURDATE() ORDER BY FIELD(status,'called','verified','pending','done'), created_at ASC");
$rows=$stmt->fetchAll();$current=null;$items=[];
$labels=['pending'=>'Menunggu','verified'=>'Terverifikasi','called'=>'Dipanggil','done'=>'Selesai','rejected'=>'Ditolak'];
foreach($rows as $r){if($r['status']==='called' && $current===null)$current=$r;$items[]=[
 'queue_no'=>$r['queue_no'],'poli'=>'Poli '.$r['poli'],'category_label'=>$r['category'],
 'status'=>$r['status'],'status_label'=>$labels[$r['status']]??$r['status']
];}
echo json_encode(['current'=>$current?['queue_no'=>$current['queue_no'],'poli'=>'Poli '.$current['poli']]:null,'items'=>$items],JSON_UNESCAPED_UNICODE);
