<?php
$pageTitle = 'Account';
$activeNav = 'account';
require_once __DIR__ . '/../includes/functions.php';
require_login();

$acct = admin_account();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $name    = trim($_POST['name'] ?? '');
    $email   = trim($_POST['email'] ?? '');
    $current = $_POST['current_password'] ?? '';
    $new     = $_POST['new_password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    if (!password_verify($current, $acct['password'])) {
        flash('Current password is incorrect.', 'error');
    } elseif ($name === '' || $email === '') {
        flash('Name and email are required.', 'error');
    } elseif ($new !== '' && $new !== $confirm) {
        flash('New passwords do not match.', 'error');
    } elseif ($new !== '' && strlen($new) < 6) {
        flash('New password must be at least 6 characters.', 'error');
    } else {
        $acct['name']  = $name;
        $acct['email'] = $email;
        if ($new !== '') { $acct['password'] = password_hash($new, PASSWORD_DEFAULT); }
        save_admin_account($acct);
        $_SESSION['user'] = ['name' => $name, 'email' => $email];
        flash('Account updated successfully.');
    }
    redirect(BASE_URL . '/admin/account.php');
}
require_once __DIR__ . '/../includes/admin_header.php';
?>
<div class="card" style="max-width:640px">
  <div class="card-head"><h2>Admin Account</h2></div>
  <div class="card-body">
    <p class="hint">Update your login details. You must enter your current password to save changes.</p>
    <form class="stack" method="post" autocomplete="off">
      <?= csrf_field() ?>
      <div class="form-row">
        <div><label>Name</label><input name="name" value="<?= e($acct['name'] ?? '') ?>" required></div>
        <div><label>Email</label><input type="email" name="email" value="<?= e($acct['email'] ?? '') ?>" required></div>
      </div>
      <label>Current password *</label>
      <input type="password" name="current_password" required placeholder="Enter current password to confirm">
      <hr style="border:0;border-top:1px solid var(--line);margin:18px 0">
      <p class="hint">Leave the password fields blank to keep your current password.</p>
      <div class="form-row">
        <div><label>New password</label><input type="password" name="new_password" placeholder="At least 6 characters"></div>
        <div><label>Confirm new password</label><input type="password" name="confirm_password"></div>
      </div>
      <div class="form-actions"><button class="btn btn-primary" type="submit">💾 Update Account</button></div>
    </form>
  </div>
</div>
<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
