<?php
require __DIR__.'/includes/site.php';
$token=(string)($_GET['token']??$_POST['token']??'');
$expected=(string)getenv('ADMIN_TRACKER_TOKEN');
$allowed=$expected!=='' && hash_equals($expected,$token);
$repairNumber=strtoupper(trim($_GET['repair']??$_POST['repair']??''));
$message=''; $repair=null; $repairs=[];
if($allowed){
  try {
    $db=database();
    if(($_SERVER['REQUEST_METHOD']??'GET')==='POST' && $repairNumber && isset($_POST['status'])){
      $status=trim($_POST['status']);
      if(!in_array($status,['Request received','Device received','In diagnosis','In repair','Ready for pickup','Completed'],true)) throw new RuntimeException('Invalid status.');
      $update=$db->prepare('UPDATE repairs SET status=:status,updated_at=NOW() WHERE repair_number=:repair');
      $update->execute(['status'=>$status,'repair'=>$repairNumber]); $message='Repair status updated.';
    }
    if($repairNumber){$query=$db->prepare('SELECT * FROM repairs WHERE repair_number=:repair LIMIT 1');$query->execute(['repair'=>$repairNumber]);$repair=$query->fetch();}
    else {$repairs=$db->query('SELECT repair_number,customer_name,device,status,created_at FROM repairs ORDER BY created_at DESC LIMIT 50')->fetchAll();}
  } catch(Throwable $exception) {error_log('Repair dashboard failed: '.$exception->getMessage());$message='The repair database could not be loaded.';}
}
header_site();
?>
<section class="page-hero"><div class="wrap"><div class="breadcrumbs">Repair management</div><h1><?= $repair ? 'Update repair status' : 'Repair dashboard' ?></h1><p>Keep this private link safe. It gives you access to repair records and status updates.</p></div></section>
<section class="section"><div class="wrap tracker"><?php if(!$allowed): ?><div class="notice" role="alert">This repair-management link is not authorised.</div><?php elseif($repair): ?><form class="form-card" method="post"><input type="hidden" name="token" value="<?=e($token)?>"><input type="hidden" name="repair" value="<?=e($repairNumber)?>"><div class="eyebrow"><?=e($repair['repair_number'])?></div><h2><?=e($repair['device'])?></h2><p><b><?=e($repair['customer_name'])?></b><br><?=e($repair['phone'])?><br><?=e($repair['email'])?></p><div class="field"><label for="status">Repair status</label><select id="status" name="status"><?php foreach(['Request received','Device received','In diagnosis','In repair','Ready for pickup','Completed'] as $status): ?><option<?=($repair['status']===$status?' selected':'')?>><?=e($status)?></option><?php endforeach; ?></select></div><div class="field"><label>Reported problem</label><p><?=nl2br(e($repair['problem']))?></p></div><button class="btn" type="submit">Update status →</button><?php if($message): ?><p class="notice" role="status"><?=e($message)?></p><?php endif; ?></form><?php elseif($message): ?><div class="notice" role="alert"><?=e($message)?></div><?php else: ?><div class="form-card"><h2>Recent repair requests</h2><p>Select a request to view its details and update its status.</p><?php if(!$repairs): ?><p>No repair requests yet.</p><?php else: ?><div class="radios"><?php foreach($repairs as $item): ?><a class="radio" href="admin-repair.php?token=<?=rawurlencode($token)?>&repair=<?=rawurlencode($item['repair_number'])?>"><span><b><?=e($item['repair_number'])?> · <?=e($item['device'])?></b><br><?=e($item['customer_name'])?> · <?=e($item['status'])?></span></a><?php endforeach; ?></div><?php endif; ?></div><?php endif; ?></div></section><?php footer_site(); ?>
