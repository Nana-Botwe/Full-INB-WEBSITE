<?php
/**
 * CMS admin shell header. Set $pageTitle and $activeNav before including.
 */
require_once __DIR__ . '/functions.php';
require_login();
$U = current_user();
$active = $activeNav ?? '';
$pageTitle = $pageTitle ?? 'Dashboard';
$siteName = setting('site_name', APP_NAME);

$nav = [
    'main' => [
        'dashboard' => ['📊', 'Dashboard', 'dashboard.php'],
    ],
    'Website Content' => [
        'slides'       => ['🖼️', 'Hero Slides', 'slides.php'],
        'highlights'   => ['⭐', 'Highlights', 'highlights.php'],
        'features'     => ['🧩', 'Features', 'features.php'],
        'pricing'      => ['💳', 'Pricing Plans', 'pricing.php'],
        'testimonials' => ['💬', 'Testimonials', 'testimonials.php'],
        'faqs'         => ['❓', 'FAQs', 'faqs.php'],
        'blog'         => ['📝', 'Blog', 'blog.php'],
    ],
    'Insights' => [
        'analytics'   => ['📈', 'Analytics', 'analytics.php'],
        'visitors'    => ['🌍', 'Visitors', 'visitors.php'],
        'subscribers' => ['📧', 'Subscribers', 'subscribers.php'],
        'comments'    => ['🗨️', 'Comments', 'comments.php'],
        'sms'         => ['📶', 'SMS Alerts', 'sms.php'],
    ],
    'Site' => [
        'settings' => ['⚙️', 'Site Settings', 'settings.php'],
        'messages' => ['📨', 'Messages', 'messages.php'],
        'account'  => ['🔑', 'Account', 'account.php'],
    ],
];
$initials = strtoupper(substr($U['name'], 0, 1) . (strpos($U['name'], ' ') ? substr($U['name'], strpos($U['name'], ' ') + 1, 1) : ''));
$unread = unread_count();
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($pageTitle) ?> — <?= e($siteName) ?> Admin</title>
<link rel="icon" href="<?= BASE_URL ?>/assets/img/logo-icon.svg">
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/admin.css">
<?php if (!empty($extraHead)) echo $extraHead; ?>
</head>
<body>
<div class="layout">
  <aside class="sidebar" id="sidebar">
    <div class="brand">
      <img src="<?= BASE_URL ?>/assets/img/logo-icon.svg" alt="INB">
      <div><b>INB SCHOOL</b><span>Website Admin</span></div>
    </div>
    <nav>
      <?php foreach ($nav as $group => $navGroupItems): ?>
        <?php if ($group !== 'main'): ?><div class="grouplabel"><?= e($group) ?></div><?php endif; ?>
        <?php foreach ($navGroupItems as $key => $it): ?>
          <a class="item <?= $active === $key ? 'active' : '' ?>" href="<?= BASE_URL ?>/admin/<?= $it[2] ?>">
            <span class="ic"><?= $it[0] ?></span> <?= e($it[1]) ?>
            <?php if ($key === 'messages' && $unread): ?><span class="nav-badge"><?= $unread ?></span><?php endif; ?>
          </a>
        <?php endforeach; ?>
      <?php endforeach; ?>
      <div class="grouplabel">Account</div>
      <a class="item" href="<?= BASE_URL ?>/index.php" target="_blank"><span class="ic">🌐</span> View Website ↗</a>
      <a class="item" href="<?= BASE_URL ?>/logout.php"><span class="ic">🚪</span> Logout</a>
    </nav>
  </aside>

  <div class="main">
    <div class="topbar">
      <div style="display:flex;align-items:center;gap:12px">
        <button class="menu-btn" onclick="document.getElementById('sidebar').classList.toggle('open')">☰</button>
        <h1><?= e($pageTitle) ?></h1>
      </div>
      <div class="right">
        <a class="btn btn-light btn-sm" href="<?= BASE_URL ?>/index.php" target="_blank">🌐 Visit site</a>
        <div class="user">
          <div class="av"><?= e($initials) ?></div>
          <div><strong><?= e($U['name']) ?></strong><br><small>Administrator</small></div>
        </div>
      </div>
    </div>
    <div class="content">
      <?php foreach (get_flashes() as $f): ?>
        <div class="flash <?= e($f['type']) ?>"><?= e($f['msg']) ?></div>
      <?php endforeach; ?>
