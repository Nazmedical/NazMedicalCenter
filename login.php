<?php require 'config.php';
if (!empty($_SESSION['admin_id'])) redirect('dashboard.php');
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $stmt = db()->prepare("SELECT * FROM admins WHERE username=? LIMIT 1");
    $stmt->execute([$username]); $admin = $stmt->fetch();
    if ($admin && password_verify($password, $admin['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_name'] = $admin['name'];
        redirect('dashboard.php');
    }
    $error = 'ইউজারনেম অথবা পাসওয়ার্ড সঠিক নয়।';
}
?>
<!doctype html><html lang="bn"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Admin Login | Naz Medical Center</title><link rel="stylesheet" href="assets/style.css"></head><body class="login-page">
<div class="login-card"><div class="logo-mark">✚</div><h1>Naz Medical Center</h1><p>Medical Report Management System</p>
<?php if($error): ?><div class="alert danger"><?=e($error)?></div><?php endif; ?>
<form method="post"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>">
<label>Username</label><input name="username" autocomplete="username" required>
<label>Password</label><input type="password" name="password" autocomplete="current-password" required>
<button class="btn primary full">Sign in to Dashboard</button></form>
<div class="hint">প্রথমবার লগইন: <b>admin</b> / <b>ChangeMe123!</b><br>নিরাপত্তার জন্য লগইনের পর পাসওয়ার্ড পরিবর্তন করুন।</div>
</div></body></html>