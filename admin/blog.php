<?php
$pageTitle = 'Blog';
$activeNav = 'blog';
require_once __DIR__ . '/../includes/functions.php';
require_login();

$BLOG_DIR = __DIR__ . '/../assets/img/blog';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $c = content();
    $posts = $c['blog'] ?? [];
    $action = $_POST['action'] ?? '';

    if ($action === 'save') {
        $id = trim($_POST['id'] ?? '');
        $post = [
            'id'      => $id ?: ('post' . date('YmdHis') . rand(10, 99)),
            'title'   => trim($_POST['title'] ?? ''),
            'excerpt' => trim($_POST['excerpt'] ?? ''),
            'body'    => trim($_POST['body'] ?? ''),
            'icon'    => trim($_POST['icon'] ?? '') ?: '📝',
            'date'    => $_POST['date'] ?: date('Y-m-d'),
            'views'   => (int)($_POST['views'] ?? 0),
            'image'   => '',
        ];

        // keep existing image if editing
        if ($id) {
            foreach ($posts as $p) { if (($p['id'] ?? '') === $id) { $post['image'] = $p['image'] ?? ''; break; } }
        }

        // handle upload
        if (!empty($_FILES['image']['name']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
            if (in_array($ext, ['jpg','jpeg','png','webp','gif','svg'], true) && $_FILES['image']['size'] <= 4 * 1024 * 1024) {
                if (!is_dir($BLOG_DIR)) { @mkdir($BLOG_DIR, 0775, true); }
                $fname = 'blog-' . $post['id'] . '.' . $ext;
                if (move_uploaded_file($_FILES['image']['tmp_name'], $BLOG_DIR . '/' . $fname)) {
                    $post['image'] = 'blog/' . $fname;
                }
            } else {
                flash('Image not saved: use JPG/PNG/WEBP/GIF/SVG under 4MB.', 'error');
            }
        }

        // upsert
        $found = false;
        foreach ($posts as &$p) { if (($p['id'] ?? '') === $post['id']) { $p = $post; $found = true; break; } }
        unset($p);
        if (!$found) { array_unshift($posts, $post); }

        $c['blog'] = $posts;
        save_content($c);

        // New post (not an edit) → SMS-alert all subscribers with the heading
        if (!$id) {
            $sent = notify_subscribers_new_post($post['title']);
            flash('Blog post published. SMS alert sent to ' . $sent . ' subscriber' . ($sent === 1 ? '' : 's') . '.');
        } else {
            flash('Blog post updated — it is live on the website.');
        }
        redirect(BASE_URL . '/admin/blog.php');
    }

    if ($action === 'delete') {
        $id = $_POST['id'] ?? '';
        $c['blog'] = array_values(array_filter($posts, fn($p) => ($p['id'] ?? '') !== $id));
        save_content($c);
        flash('Blog post deleted.', 'error');
        redirect(BASE_URL . '/admin/blog.php');
    }

    if ($action === 'generate') {
        $topic = trim($_POST['topic'] ?? '');
        if ($topic === '') {
            flash('Enter a topic to generate a post.', 'error');
        } else {
            $post = generate_post_from_topic($topic);
            $post['id']    = 'post' . date('YmdHis') . rand(10, 99);
            $post['image'] = '';
            array_unshift($posts, $post);
            $c['blog'] = $posts;
            save_content($c);
            $sent = notify_subscribers_new_post($post['title']);
            flash('✨ Post generated & published: “' . $post['title'] . '”. SMS alert sent to ' . $sent . ' subscriber' . ($sent === 1 ? '' : 's') . '.');
        }
        redirect(BASE_URL . '/admin/blog.php');
    }
}

$edit = null;
if (isset($_GET['edit'])) {
    foreach (section('blog') as $p) { if (($p['id'] ?? '') === $_GET['edit']) { $edit = $p; break; } }
}
$posts = section('blog');

// DataTables (Copy / Print / PDF) assets — only needed on this page.
$extraHead = <<<HTML
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.dataTables.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.dataTables.min.css">
HTML;

require_once __DIR__ . '/../includes/admin_header.php';
?>
<!-- AI Post Generator -->
<div class="card" style="border:2px solid var(--blue-l)">
  <div class="card-head"><h2>✨ AI Post Generator</h2></div>
  <div class="card-body">
    <p class="hint">Type a topic and click <strong>Generate &amp; Publish</strong> — a full blog post (title, summary, article &amp; icon) is created and posted automatically, and subscribers get an SMS alert.</p>
    <form method="post" class="gen-form">
      <?= csrf_field() ?>
      <input type="hidden" name="action" value="generate">
      <input type="text" name="topic" required placeholder="e.g. Using AI to improve school attendance">
      <button class="btn btn-primary" type="submit">✨ Generate &amp; Publish</button>
    </form>
  </div>
</div>

<div class="grid-2">
  <div class="card">
    <div class="card-head"><h2>Blog Posts (<?= count($posts) ?>)</h2>
      <a class="btn btn-light btn-sm" href="<?= BASE_URL ?>/blog.php" target="_blank">Preview ↗</a></div>
    <div class="table-wrap">
      <table class="data" id="blogTable" style="width:100%">
        <thead><tr><th>Post</th><th>Date</th><th>Views</th><th>Actions</th></tr></thead>
        <tbody>
        <?php if (!$posts): ?>
          <tr><td colspan="4" class="empty">No blog posts yet. Create your first on the right →</td></tr>
        <?php else: foreach ($posts as $p): ?>
          <tr>
            <td>
              <div style="display:flex;align-items:center;gap:12px">
                <?php if (!empty($p['image'])): ?>
                  <img src="<?= BASE_URL ?>/assets/img/<?= e($p['image']) ?>" style="width:52px;height:40px;object-fit:cover;border-radius:8px;flex:none">
                <?php else: ?>
                  <span style="width:52px;height:40px;border-radius:8px;background:var(--blue-l);display:grid;place-items:center;font-size:20px;flex:none"><?= $p['icon'] ?? '📝' ?></span>
                <?php endif; ?>
                <strong style="white-space:normal"><?= e(mb_strimwidth($p['title'] ?? '', 0, 60, '…')) ?></strong>
              </div>
            </td>
            <td><?= e(date('d M Y', strtotime($p['date'] ?? 'now'))) ?></td>
            <td><span class="badge blue">👁 <?= (int)($p['views'] ?? 0) ?></span></td>
            <td style="display:flex;gap:6px">
              <a class="btn btn-light btn-sm" href="?edit=<?= e($p['id']) ?>">Edit</a>
              <form method="post" data-confirm="Delete this post?"><?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= e($p['id']) ?>"><button class="btn btn-danger-ghost btn-sm">Delete</button></form>
            </td>
          </tr>
        <?php endforeach; endif; ?>
        </tbody>
      </table>
    </div>
  </div>

  <div class="card">
    <div class="card-head"><h2><?= $edit ? 'Edit Post' : 'New Blog Post' ?></h2></div>
    <div class="card-body">
      <form class="stack" method="post" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="save">
        <input type="hidden" name="id" value="<?= e($edit['id'] ?? '') ?>">
        <label>Title *</label>
        <input name="title" required value="<?= e($edit['title'] ?? '') ?>">
        <label>Short excerpt <span class="hint" style="display:inline">(shown on cards)</span></label>
        <textarea name="excerpt" rows="2"><?= e($edit['excerpt'] ?? '') ?></textarea>
        <label>Full article</label>
        <textarea name="body" rows="6"><?= e($edit['body'] ?? '') ?></textarea>
        <div class="form-row" style="grid-template-columns:1fr 1fr 100px">
          <div><label>Date</label><input type="date" name="date" value="<?= e($edit['date'] ?? date('Y-m-d')) ?>"></div>
          <div><label>Views</label><input type="number" name="views" value="<?= e($edit['views'] ?? 0) ?>"></div>
          <div><label>Icon</label><input class="emoji-input" name="icon" value="<?= e($edit['icon'] ?? '📝') ?>"></div>
        </div>
        <label>Cover image <span class="hint" style="display:inline">(optional — falls back to the icon)</span></label>
        <?php if (!empty($edit['image'])): ?>
          <img src="<?= BASE_URL ?>/assets/img/<?= e($edit['image']) ?>" style="width:100%;max-height:150px;object-fit:cover;border-radius:10px;margin-bottom:8px">
        <?php endif; ?>
        <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp,.gif,.svg">
        <div class="form-actions">
          <button class="btn btn-primary" type="submit"><?= $edit ? 'Update Post' : 'Publish Post' ?></button>
          <?php if ($edit): ?><a class="btn btn-light" href="<?= BASE_URL ?>/admin/blog.php">Cancel</a><?php endif; ?>
        </div>
      </form>
    </div>
  </div>
</div>

<?php if ($posts): ?>
<!-- DataTables: Copy / Print / PDF -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
  if (!(window.jQuery && jQuery.fn && jQuery.fn.dataTable)) return; // offline fallback = plain table
  new DataTable('#blogTable', {
    order: [],
    columnDefs: [{ orderable: false, targets: -1 }], // Actions column not sortable
    dom: '<"dt-top"Bf>rt<"dt-bottom"ip>',
    pageLength: 10,
    buttons: [
      { extend: 'copyHtml5',  text: '📋 Copy',  title: 'INB School — Blog Posts', exportOptions: { columns: [0, 1, 2] } },
      { extend: 'print',      text: '🖨️ Print', title: 'INB School — Blog Posts', exportOptions: { columns: [0, 1, 2] } },
      { extend: 'pdfHtml5',   text: '📄 PDF',   title: 'INB School — Blog Posts', filename: 'inb-blog-posts', exportOptions: { columns: [0, 1, 2] } }
    ]
  });
});
</script>
<?php endif; ?>

<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
