<?php
require_once __DIR__ . '/includes/functions.php';

if (current_user()) { redirect(BASE_URL . '/admin/dashboard.php'); }

$error = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $email = trim($_POST['email'] ?? '');
    $pass  = $_POST['password'] ?? '';
    $acct  = admin_account();

    if (strcasecmp($email, $acct['email']) === 0 && password_verify($pass, $acct['password'])) {
        $_SESSION['user'] = ['name' => $acct['name'] ?? 'Administrator', 'email' => $acct['email']];
        session_regenerate_id(true);
        flash('Welcome back!');
        redirect(BASE_URL . '/admin/dashboard.php');
    } else {
        $error = 'Invalid email or password.';
    }
}
$siteName = setting('site_name', APP_NAME);
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Admin Login — <?= e($siteName) ?></title>
<link rel="icon" href="<?= BASE_URL ?>/assets/img/logo-icon.svg">
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
<style>
  body{background:linear-gradient(135deg,#eaf2fe,#f7fbff);min-height:100vh;display:flex;align-items:center;justify-content:center;padding:24px}
  .login-wrap{display:grid;grid-template-columns:1fr 1fr;max-width:900px;width:100%;background:#fff;border-radius:22px;overflow:hidden;box-shadow:var(--shadow)}
  .login-side{background:linear-gradient(135deg,var(--blue),var(--blue-d));color:#fff;padding:48px 40px;display:flex;flex-direction:column;justify-content:center}
  .login-side img{height:52px;background:#fff;padding:8px 12px;border-radius:12px;margin-bottom:26px;width:max-content}
  .login-side h2{font-size:24px;margin:0 0 12px}
  .login-side p{opacity:.9}
  .login-side ul{list-style:none;padding:0;margin:22px 0 0}
  .login-side li{margin:10px 0;display:flex;gap:10px;align-items:center}
  .login-form{padding:48px 44px}
  .login-form h1{margin:0 0 6px;font-size:25px}
  .login-form .muted{color:var(--muted);margin:0 0 26px}
  label{display:block;font-weight:600;margin:16px 0 6px;font-size:14px}
  input{width:100%;padding:13px 14px;border:1px solid var(--line);border-radius:10px;font-size:15px}
  input:focus{outline:0;border-color:var(--blue);box-shadow:0 0 0 3px var(--blue-l)}
  .err{background:#fdecea;border:1px solid #f5c6c0;color:#a8281a;padding:12px 14px;border-radius:10px;margin-bottom:8px;font-size:14px}
  .btn-block{width:100%;margin-top:22px}
  .demo{margin-top:22px;font-size:13px;color:var(--muted);background:var(--bg);border:1px dashed var(--line);border-radius:10px;padding:12px 14px}
  .demo b{color:var(--ink)}
  .back{display:inline-block;margin-top:18px;font-size:14px}
  @media(max-width:760px){.login-wrap{grid-template-columns:1fr}.login-side{display:none}}
</style>
</head>
<body>
  <div class="login-wrap">
    <div class="login-side">
      <img src="<?= BASE_URL ?>/assets/img/logo.svg" alt="<?= e($siteName) ?>">
      <h2>Website Admin</h2>
      <p>Sign in to manage your website content — slides, features, pricing, testimonials and more.</p>
      <ul>
        <li>🖊️ Edit every section</li>
        <li>💬 View demo &amp; contact requests</li>
        <li>⚡ Changes go live instantly</li>
      </ul>
    </div>
    <div class="login-form">
      <h1>Admin Sign in</h1>
      <p class="muted">Enter your credentials to manage the website.</p>
      <?php if ($error): ?><div class="err"><?= e($error) ?></div><?php endif; ?>
      <form method="post" autocomplete="off">
        <?= csrf_field() ?>
        <label>Email address</label>
        <input type="email" name="email" placeholder="admin@inbschool.com" value="<?= e($_POST['email'] ?? '') ?>" required autofocus>
        <label>Password</label>
        <input type="password" name="password" placeholder="••••••••" required>
        <button class="btn btn-primary btn-block" type="submit">Sign in →</button>
      </form>
      <div class="demo"><b>Default login</b><br>admin@inbschool.com / admin123<br><span style="color:#a8281a">Change this in Admin → Account after first login.</span></div>
      <a class="back" href="<?= BASE_URL ?>/index.php">← Back to website</a>
    </div>
  </div>
</body>
</html>
