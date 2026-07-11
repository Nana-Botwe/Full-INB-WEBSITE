<?php
$pageTitle = 'Hero Slides';
$activeNav = 'slides';
require_once __DIR__ . '/../includes/functions.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $c = content();
    $slides = [];
    $headings = $_POST['heading'] ?? [];
    foreach ($headings as $i => $heading) {
        $heading = trim($heading);
        $text = trim($_POST['text'][$i] ?? '');
        if ($heading === '' && $text === '') continue; // skip empty rows
        $badges = array_values(array_filter(preg_split('/\s+/', trim($_POST['badges'][$i] ?? '')), fn($b) => $b !== ''));
        $slides[] = [
            'heading' => $heading,
            'text'    => $text,
            'c1_text' => trim($_POST['c1_text'][$i] ?? ''),
            'c1_link' => trim($_POST['c1_link'][$i] ?? 'demo.php'),
            'c2_text' => trim($_POST['c2_text'][$i] ?? ''),
            'c2_link' => trim($_POST['c2_link'][$i] ?? 'features.php'),
            'core'    => trim($_POST['core'][$i] ?? '🎓') ?: '🎓',
            'badges'  => $badges,
        ];
    }
    $c['slides'] = $slides;
    save_content($c);
    flash('Hero slides updated — changes are live on the homepage.');
    redirect(BASE_URL . '/admin/slides.php');
}

$slides = section('slides');
require_once __DIR__ . '/../includes/admin_header.php';

/** Render one slide editor row */
function slide_row(array $s = [], int $n = 1): void { ?>
  <div class="repeater-item">
    <button type="button" class="remove-btn">✕ Remove</button>
    <span class="item-num"><?= $n ?></span>
    <div class="stack" style="margin:0">
    <label>Heading <span class="hint" style="display:inline">(wrap the coloured part in &lt;span&gt;…&lt;/span&gt;)</span></label>
    <input name="heading[]" value="<?= e($s['heading'] ?? '') ?>" placeholder="The Premier &lt;span&gt;School Management&lt;/span&gt; Software">
    <label>Description</label>
    <textarea name="text[]" rows="3"><?= e($s['text'] ?? '') ?></textarea>
    <div class="form-row">
      <div><label>Button 1 text</label><input name="c1_text[]" value="<?= e($s['c1_text'] ?? '') ?>"></div>
      <div><label>Button 1 link</label><input name="c1_link[]" value="<?= e($s['c1_link'] ?? 'demo.php') ?>"></div>
    </div>
    <div class="form-row">
      <div><label>Button 2 text</label><input name="c2_text[]" value="<?= e($s['c2_text'] ?? '') ?>"></div>
      <div><label>Button 2 link</label><input name="c2_link[]" value="<?= e($s['c2_link'] ?? 'features.php') ?>"></div>
    </div>
    <div class="form-row">
      <div><label>Main icon (emoji)</label><input class="emoji-input" name="core[]" value="<?= e($s['core'] ?? '🎓') ?>"></div>
      <div><label>Floating icons (space-separated emojis)</label><input name="badges[]" value="<?= e(implode(' ', $s['badges'] ?? [])) ?>" placeholder="📚 🎓 ✏️ 📐 🍎"></div>
    </div>
    </div>
  </div>
<?php }
?>
<div class="card">
  <div class="card-head">
    <h2>Homepage Hero Slides</h2>
    <a class="btn btn-light btn-sm" href="<?= BASE_URL ?>/index.php" target="_blank">Preview ↗</a>
  </div>
  <div class="card-body">
    <p class="hint">These rotating slides appear at the top of your homepage. Links are page names like <code>demo.php</code> or <code>features.php</code>.</p>
    <form method="post">
      <?= csrf_field() ?>
      <div class="repeater">
        <div class="repeater-items">
          <?php if ($slides) { foreach ($slides as $i => $s) slide_row($s, $i + 1); } else { slide_row([], 1); } ?>
        </div>
        <template>
          <?php ob_start(); slide_row([], 0); echo str_replace('</template>', '', ob_get_clean()); ?>
        </template>
        <button type="button" class="btn btn-light add-row">＋ Add slide</button>
      </div>
      <div class="sticky-actions">
        <button class="btn btn-primary" type="submit">💾 Save Slides</button>
        <a class="btn btn-light" href="<?= BASE_URL ?>/admin/dashboard.php">Cancel</a>
      </div>
    </form>
  </div>
</div>
<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
