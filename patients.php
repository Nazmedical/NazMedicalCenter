<?php require 'config.php'; admin_required(); $q=trim($_GET['q']??''); $pdo=db();
if($q){$st=$pdo->prepare("SELECT * FROM patients WHERE name LIKE ? OR patient_code LIKE ? OR phone LIKE ? ORDER BY id DESC");$x="%$q%";$st->execute([$x,$x,$x]);$rows=$st->fetchAll();}else{$rows=$pdo->query("SELECT * FROM patients ORDER BY id DESC")->fetchAll();}
include 'partials/header.php'; ?>
<div class="page-head"><div><h2>Patients</h2><p>রোগীর তথ্য যোগ, খোঁজা ও ব্যবস্থাপনা করুন।</p></div><a class="btn primary" href="patient_form.php">+ নতুন রোগী</a></div>
<div class="panel"><form class="search" method="get"><input name="q" value="<?=e($q)?>" placeholder="নাম, Patient ID বা ফোন দিয়ে খুঁজুন"><button class="btn">Search</button></form>
<div class="table-wrap"><table><thead><tr><th>Patient ID</th><th>Name</th><th>Phone</th><th>Age/Gender</th><th>Created</th><th>Action</th></tr></thead><tbody>
<?php foreach($rows as $p): ?><tr><td><b><?=e($p['patient_code'])?></b></td><td><?=e($p['name'])?></td><td><?=e($p['phone'])?></td><td><?=e((string)$p['age'])?> / <?=e($p['gender'])?></td><td><?=e($p['created_at'])?></td><td><a class="link" href="patient_form.php?id=<?=$p['id']?>">Edit</a> · <a class="link" href="reports.php?patient=<?=$p['id']?>">Reports</a></td></tr><?php endforeach; ?>
<?php if(!$rows): ?><tr><td colspan="6" class="empty">কোনো রোগী পাওয়া যায়নি।</td></tr><?php endif; ?></tbody></table></div></div>
<?php include 'partials/footer.php'; ?>