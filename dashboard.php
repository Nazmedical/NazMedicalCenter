<?php require 'config.php'; admin_required(); $pdo=db();
$patients=(int)$pdo->query("SELECT COUNT(*) FROM patients")->fetchColumn();
$reports=(int)$pdo->query("SELECT COUNT(*) FROM reports")->fetchColumn();
$ready=(int)$pdo->query("SELECT COUNT(*) FROM reports WHERE status='Ready'")->fetchColumn();
$processing=(int)$pdo->query("SELECT COUNT(*) FROM reports WHERE status='Processing'")->fetchColumn();
$recent=$pdo->query("SELECT r.*,p.name patient_name,p.patient_code FROM reports r JOIN patients p ON p.id=r.patient_id ORDER BY r.id DESC LIMIT 8")->fetchAll();
include 'partials/header.php'; ?>
<div class="page-head"><div><h2>Dashboard</h2><p>আজকের রিপোর্ট ও রোগী ব্যবস্থাপনার সারাংশ।</p></div><a class="btn primary" href="report_form.php">+ নতুন রিপোর্ট</a></div>
<div class="cards"><div class="stat-card"><span>মোট রোগী</span><b><?=$patients?></b><small>Registered patients</small></div><div class="stat-card"><span>মোট রিপোর্ট</span><b><?=$reports?></b><small>All reports</small></div><div class="stat-card green"><span>Ready</span><b><?=$ready?></b><small>Published reports</small></div><div class="stat-card orange"><span>Processing</span><b><?=$processing?></b><small>Pending reports</small></div></div>
<div class="panel"><div class="panel-head"><h3>সাম্প্রতিক রিপোর্ট</h3><a href="reports.php">সব রিপোর্ট →</a></div>
<div class="table-wrap"><table><thead><tr><th>Report ID</th><th>Patient</th><th>Test</th><th>Date</th><th>Status</th><th>Action</th></tr></thead><tbody>
<?php foreach($recent as $r): ?><tr><td><b><?=e($r['report_code'])?></b></td><td><?=e($r['patient_name'])?><small><?=e($r['patient_code'])?></small></td><td><?=e($r['test_name'])?></td><td><?=e($r['report_date'])?></td><td><span class="badge <?=strtolower($r['status'])?>"><?=e($r['status'])?></span></td><td><a class="link" href="report_view.php?id=<?=$r['id']?>">View</a></td></tr><?php endforeach; ?>
<?php if(!$recent): ?><tr><td colspan="6" class="empty">এখনও কোনো রিপোর্ট নেই।</td></tr><?php endif; ?></tbody></table></div></div>
<?php include 'partials/footer.php'; ?>