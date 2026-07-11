<?php
$pageTitle = 'Site Settings';
$activeNav = 'settings';
require_once __DIR__ . '/../includes/functions.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $c = content();
    $s = $c['settings'] ?? [];

    // Scalar text fields
    foreach (['site_name','tagline','phone','email','address','working_hours','hero_pill',
              'footer_about','cta_heading','cta_text','cta_button',
              'social_whatsapp','social_facebook','social_x','social_instagram','social_linkedin','social_youtube',
              'sms_provider','sms_api_key','sms_sender_id','sms_username','sms_password','sms_api_url'] as $k) {
        $s[$k] = trim($_POST[$k] ?? '');
    }

    // Hero stats (repeater)
    $stats = [];
    foreach (($_POST['stat_num'] ?? []) as $i => $num) {
        $num = trim($num); $label = trim($_POST['stat_label'][$i] ?? '');
        if ($num === '' && $label === '') continue;
        $stats[] = ['num' => $num, 'label' => $label];
    }
    $s['stats'] = $stats;

    // Optional logo upload
    if (!empty($_FILES['logo']['name']) && $_FILES['logo']['error'] === UPLOAD_ERR_OK) {
        $ext = strtolower(pathinfo($_FILES['logo']['name'], PATHINFO_EXTENSION));
        $allowed = ['svg','png','jpg','jpeg','webp','gif'];
        if (in_array($ext, $allowed, true) && $_FILES['logo']['size'] <= 3 * 1024 * 1024) {
            $fname = 'logo-custom.' . $ext;
            $dest  = __DIR__ . '/../assets/img/' . $fname;
            if (move_uploaded_file($_FILES['logo']['tmp_name'], $dest)) {
                $s['logo'] = $fname;
                flash('Logo uploaded successfully.');
            }
        } else {
            flash('Logo not saved: use an SVG/PNG/JPG/WEBP under 3MB.', 'error');
        }
    }

    $c['settings'] = $s;
    save_content($c);
    flash('Site settings saved — changes are live across the website.');
    redirect(BASE_URL . '/admin/settings.php');
}

$s = content()['settings'];
$stats = $s['stats'] ?? [];
require_once __DIR__ . '/../includes/admin_header.php';
?>
<form method="post" enctype="multipart/form-data">
  <?= csrf_field() ?>

  <div class="card">
    <div class="card-head"><h2>Brand &amp; Identity</h2></div>
    <div class="card-body">
      <div class="stack">
        <div class="form-row">
          <div><label>Site name</label><input name="site_name" value="<?= e($s['site_name'] ?? '') ?>"></div>
          <div><label>Tagline</label><input name="tagline" value="<?= e($s['tagline'] ?? '') ?>"></div>
        </div>
        <label>Hero pill text</label>
        <input name="hero_pill" value="<?= e($s['hero_pill'] ?? '') ?>" placeholder="Trusted by 500+ modern schools">
        <label>Logo <span class="hint" style="display:inline">(current: <?= e($s['logo'] ?? 'logo.svg') ?>)</span></label>
        <div style="display:flex;align-items:center;gap:16px">
          <img src="<?= BASE_URL ?>/assets/img/<?= e($s['logo'] ?? 'logo.svg') ?>" alt="logo" style="height:44px;background:#fff;border:1px solid var(--line);border-radius:8px;padding:4px">
          <input type="file" name="logo" accept=".svg,.png,.jpg,.jpeg,.webp,.gif">
        </div>
      </div>
    </div>
  </div>

  <div class="card">
    <div class="card-head"><h2>Contact Information</h2></div>
    <div class="card-body">
      <div class="stack">
        <div class="form-row">
          <div><label>Phone</label><input name="phone" value="<?= e($s['phone'] ?? '') ?>"></div>
          <div><label>Email</label><input name="email" value="<?= e($s['email'] ?? '') ?>"></div>
        </div>
        <div class="form-row">
          <div><label>Address</label><input name="address" value="<?= e($s['address'] ?? '') ?>"></div>
          <div><label>Working hours</label><input name="working_hours" value="<?= e($s['working_hours'] ?? '') ?>"></div>
        </div>
      </div>
    </div>
  </div>

  <div class="card">
    <div class="card-head"><h2>Social Links</h2></div>
    <div class="card-body">
      <div class="stack">
        <div class="form-row">
          <div><label>WhatsApp</label><input name="social_whatsapp" value="<?= e($s['social_whatsapp'] ?? '') ?>"></div>
          <div><label>Facebook</label><input name="social_facebook" value="<?= e($s['social_facebook'] ?? '') ?>"></div>
        </div>
        <div class="form-row">
          <div><label>X (Twitter)</label><input name="social_x" value="<?= e($s['social_x'] ?? '') ?>"></div>
          <div><label>Instagram</label><input name="social_instagram" value="<?= e($s['social_instagram'] ?? '') ?>"></div>
        </div>
        <div class="form-row">
          <div><label>LinkedIn</label><input name="social_linkedin" value="<?= e($s['social_linkedin'] ?? '') ?>"></div>
          <div><label>YouTube</label><input name="social_youtube" value="<?= e($s['social_youtube'] ?? '') ?>"></div>
        </div>
      </div>
    </div>
  </div>

  <div class="card">
    <div class="card-head"><h2>Hero Stats</h2></div>
    <div class="card-body">
      <p class="hint">The small trust stats under the hero (e.g. “500+ Schools onboarded”).</p>
      <div class="repeater">
        <div class="repeater-items">
          <?php
          $render = function($num='', $label='', $n=1){ ?>
            <div class="repeater-item">
              <button type="button" class="remove-btn">✕</button>
              <span class="item-num"><?= $n ?></span>
              <div class="form-row" style="grid-template-columns:160px 1fr">
                <div><label>Number</label><input name="stat_num[]" value="<?= e($num) ?>" placeholder="500+"></div>
                <div><label>Label</label><input name="stat_label[]" value="<?= e($label) ?>" placeholder="Schools onboarded"></div>
              </div>
            </div>
          <?php };
          if ($stats) { foreach ($stats as $i => $st) $render($st['num'] ?? '', $st['label'] ?? '', $i + 1); }
          else { $render('', '', 1); }
          ?>
        </div>
        <template><?php $render('', '', 0); ?></template>
        <button type="button" class="btn btn-light add-row">＋ Add stat</button>
      </div>
    </div>
  </div>

  <div class="card">
    <div class="card-head"><h2>Footer &amp; Call-to-Action</h2></div>
    <div class="card-body">
      <div class="stack">
        <label>Footer about text</label>
        <textarea name="footer_about" rows="3"><?= e($s['footer_about'] ?? '') ?></textarea>
        <div class="form-row">
          <div><label>CTA heading</label><input name="cta_heading" value="<?= e($s['cta_heading'] ?? '') ?>"></div>
          <div><label>CTA button text</label><input name="cta_button" value="<?= e($s['cta_button'] ?? '') ?>"></div>
        </div>
        <label>CTA subtitle</label>
        <input name="cta_text" value="<?= e($s['cta_text'] ?? '') ?>">
      </div>
    </div>
  </div>

  <div class="card">
    <div class="card-head"><h2>SMS Gateway (new-post alerts)</h2></div>
    <div class="card-body">
      <p class="hint">When you publish a new blog post, its heading is sent by SMS to all subscribers with a phone number. Add your gateway credentials here. Leave the provider on “None” to just log alerts inside <a href="<?= BASE_URL ?>/admin/sms.php">SMS Alerts</a> without sending.</p>
      <div class="stack">
        <div class="form-row" style="grid-template-columns:1fr 1fr">
          <div>
            <label>Provider</label>
            <select name="sms_provider">
              <?php $prov = $s['sms_provider'] ?? 'none';
              foreach (['none'=>'None (log only)','wigal'=>'Wigal Frog (frog.wigal.com.gh)','arkesel'=>'Arkesel','mnotify'=>'mNotify','hubtel'=>'Hubtel'] as $k=>$v): ?>
                <option value="<?= $k ?>" <?= $prov===$k?'selected':'' ?>><?= $v ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div><label>Sender ID</label><input name="sms_sender_id" value="<?= e($s['sms_sender_id'] ?? 'INBSchool') ?>" maxlength="11"></div>
        </div>
        <div class="form-row" style="grid-template-columns:1fr 1fr">
          <div><label>Username <span class="hint" style="display:inline">(Wigal Frog)</span></label><input name="sms_username" value="<?= e($s['sms_username'] ?? '') ?>" placeholder="your Frog username" autocomplete="off"></div>
          <div><label>API Key / Password <span class="hint" style="display:inline">(Wigal Frog)</span></label><input type="password" name="sms_password" value="<?= e($s['sms_password'] ?? '') ?>" placeholder="Frog API Key (not your login password)" autocomplete="new-password"></div>
        </div>
        <div class="form-row" style="grid-template-columns:1fr 1fr">
          <div><label>API URL <span class="hint" style="display:inline">(Wigal Frog)</span></label><input name="sms_api_url" value="<?= e($s['sms_api_url'] ?? 'https://frogapi.wigal.com.gh/api/v3/sms/send') ?>" placeholder="https://frogapi.wigal.com.gh/api/v3/sms/send"></div>
          <div><label>API key <span class="hint" style="display:inline">(Arkesel / mNotify / Hubtel)</span></label><input name="sms_api_key" value="<?= e($s['sms_api_key'] ?? '') ?>" placeholder="only for non-Wigal gateways"></div>
        </div>
        <div class="hint" style="margin:8px 0 0;background:#fff8e6;border:1px solid #f5e2a8;border-radius:10px;padding:12px 14px;color:#8a6d1a">
          <strong>Getting <code>PERMISSION_DENIED</code> (HTTP 403)?</strong> Wigal is rejecting the credentials. Check each of these in your Frog account:
          <ul style="margin:8px 0 0;padding-left:18px">
            <li>The <strong>API Key / Password</strong> above must be the <strong>API Key generated in the Frog dashboard</strong> (Developers → API Keys) — <em>not</em> your Frog login password.</li>
            <li>The <strong>Username</strong> must be your exact Frog API username.</li>
            <li>Your <strong>Sender ID</strong> (“<?= e($s['sms_sender_id'] ?? 'INBSchool') ?>”) must be <strong>registered &amp; approved</strong> by Wigal.</li>
            <li>Your <strong>server/public IP</strong> may need to be <strong>whitelisted</strong> in Frog, and the account must have <strong>SMS credits</strong>.</li>
          </ul>
          The full Wigal response for every attempt is shown in <a href="<?= BASE_URL ?>/admin/sms.php">SMS Alerts</a>.
        </div>
      </div>
    </div>
  </div>

  <div class="sticky-actions">
    <button class="btn btn-primary" type="submit">💾 Save All Settings</button>
    <a class="btn btn-light" href="<?= BASE_URL ?>/index.php" target="_blank">Preview site ↗</a>
  </div>
</form>
<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
