<?php
/**
 * INB SCHOOL SYSTEM — content store, now backed by the MySQL
 * `new_website_data` database. Public function signatures are unchanged so
 * every page keeps working; the storage layer moved from JSON files to tables.
 */
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/db_schema.php';

/** Read a JSON file (used only when seeding the database on first install). */
function json_read(string $file, $default = []) {
    if (!is_file($file)) return $default;
    $data = json_decode(file_get_contents($file), true);
    return is_array($data) ? $data : $default;
}

/* =========================================================================
   CONTENT (settings + editable website sections)
   ========================================================================= */
function content(bool $fresh = false): array {
    static $cache = null;
    if ($cache !== null && !$fresh) return $cache;
    $pdo = db();

    $settings = [];
    foreach ($pdo->query("SELECT skey, svalue FROM settings") as $r) { $settings[$r['skey']] = $r['svalue']; }
    if (isset($settings['stats'])) {
        $dec = json_decode($settings['stats'], true);
        $settings['stats'] = is_array($dec) ? $dec : [];
    }

    $slides = [];
    foreach ($pdo->query("SELECT * FROM slides ORDER BY sort, id") as $r) {
        $slides[] = ['heading' => $r['heading'], 'text' => $r['body'],
            'c1_text' => $r['c1_text'], 'c1_link' => $r['c1_link'],
            'c2_text' => $r['c2_text'], 'c2_link' => $r['c2_link'],
            'core' => $r['core'], 'badges' => json_decode($r['badges'] ?: '[]', true) ?: []];
    }
    $highlights = [];
    foreach ($pdo->query("SELECT * FROM highlights ORDER BY sort, id") as $r) {
        $highlights[] = ['icon' => $r['icon'], 'title' => $r['title'], 'desc' => $r['descr']];
    }
    $features = [];
    foreach ($pdo->query("SELECT * FROM features ORDER BY sort, id") as $r) {
        $features[] = ['icon' => $r['icon'], 'title' => $r['title'], 'desc' => $r['descr']];
    }
    $pricing = [];
    foreach ($pdo->query("SELECT * FROM pricing ORDER BY sort, id") as $r) {
        $pricing[] = ['name' => $r['name'], 'price' => $r['price'], 'unit' => $r['unit'],
            'featured' => (bool)$r['featured'], 'badge' => $r['badge'],
            'features' => json_decode($r['feats'] ?: '[]', true) ?: [],
            'cta_text' => $r['cta_text'], 'cta_link' => $r['cta_link'],
            'description' => $r['description'] ?? '', 'population' => (int)($r['population'] ?? 0),
            'color' => $r['color'] ?: 'blue'];
    }
    $testimonials = [];
    foreach ($pdo->query("SELECT * FROM testimonials ORDER BY sort, id") as $r) {
        $testimonials[] = ['initials' => $r['initials'], 'name' => $r['name'], 'role' => $r['role'], 'quote' => $r['quote']];
    }
    $faqs = [];
    foreach ($pdo->query("SELECT * FROM faqs ORDER BY sort, id") as $r) {
        $faqs[] = ['q' => $r['question'], 'a' => $r['answer']];
    }
    $blog = [];
    foreach ($pdo->query("SELECT * FROM blog ORDER BY sort, post_id") as $r) {
        $blog[] = ['id' => $r['post_id'], 'title' => $r['title'], 'excerpt' => $r['excerpt'],
            'body' => $r['body'], 'icon' => $r['icon'], 'image' => $r['image'],
            'date' => $r['post_date'], 'views' => (int)$r['views']];
    }

    $cache = compact('settings', 'slides', 'highlights', 'features', 'pricing', 'testimonials', 'faqs', 'blog');
    return $cache;
}

/** Persist the whole content array (each editor sends the full set back). */
function save_content(array $c): void {
    $pdo = db();

    if (isset($c['settings'])) {
        $stmt = $pdo->prepare("REPLACE INTO settings (skey, svalue) VALUES (?, ?)");
        foreach ($c['settings'] as $k => $v) {
            if (is_array($v)) $v = json_encode(array_values($v), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
            $stmt->execute([$k, (string)$v]);
        }
    }
    if (isset($c['slides'])) {
        db_replace('slides', $c['slides'], ['sort','heading','body','c1_text','c1_link','c2_text','c2_link','core','badges'],
            fn($r, $i) => [$i, $r['heading'] ?? '', $r['text'] ?? '', $r['c1_text'] ?? '', $r['c1_link'] ?? '',
                $r['c2_text'] ?? '', $r['c2_link'] ?? '', $r['core'] ?? '🎓',
                json_encode(array_values($r['badges'] ?? []), JSON_UNESCAPED_UNICODE)]);
    }
    if (isset($c['highlights'])) {
        db_replace('highlights', $c['highlights'], ['sort','icon','title','descr'],
            fn($r, $i) => [$i, $r['icon'] ?? '⭐', $r['title'] ?? '', $r['desc'] ?? '']);
    }
    if (isset($c['features'])) {
        db_replace('features', $c['features'], ['sort','icon','title','descr'],
            fn($r, $i) => [$i, $r['icon'] ?? '⭐', $r['title'] ?? '', $r['desc'] ?? '']);
    }
    if (isset($c['pricing'])) {
        db_replace('pricing', $c['pricing'],
            ['sort','name','price','unit','featured','badge','feats','cta_text','cta_link','description','population','color'],
            fn($r, $i) => [$i, $r['name'] ?? '', $r['price'] ?? '', $r['unit'] ?? 'PER MONTH',
                !empty($r['featured']) ? 1 : 0, $r['badge'] ?? '',
                json_encode(array_values($r['features'] ?? []), JSON_UNESCAPED_UNICODE),
                $r['cta_text'] ?? 'Get Started', $r['cta_link'] ?? 'demo.php',
                $r['description'] ?? '', (int)($r['population'] ?? 0), $r['color'] ?? 'blue']);
    }
    if (isset($c['testimonials'])) {
        db_replace('testimonials', $c['testimonials'], ['sort','initials','name','role','quote'],
            fn($r, $i) => [$i, $r['initials'] ?? '', $r['name'] ?? '', $r['role'] ?? '', $r['quote'] ?? '']);
    }
    if (isset($c['faqs'])) {
        db_replace('faqs', $c['faqs'], ['sort','question','answer'],
            fn($r, $i) => [$i, $r['q'] ?? '', $r['a'] ?? '']);
    }
    if (isset($c['blog'])) {
        db_replace('blog', $c['blog'], ['post_id','sort','title','excerpt','body','icon','image','post_date','views'],
            fn($r, $i) => [$r['id'] ?? ('post' . $i), $i, $r['title'] ?? '', $r['excerpt'] ?? '',
                $r['body'] ?? '', $r['icon'] ?? '📝', $r['image'] ?? '',
                ($r['date'] ?? date('Y-m-d')) ?: date('Y-m-d'), (int)($r['views'] ?? 0)]);
    }
    content(true); // refresh cache
}

/** DELETE all rows then re-insert an ordered list. */
function db_replace(string $table, array $rows, array $cols, callable $map): void {
    $pdo = db();
    $pdo->exec("DELETE FROM `$table`");
    $ph = implode(',', array_fill(0, count($cols), '?'));
    $stmt = $pdo->prepare("INSERT INTO `$table` (`" . implode('`,`', $cols) . "`) VALUES ($ph)");
    $i = 0;
    foreach ($rows as $r) { $stmt->execute($map($r, $i++)); }
}

function section(string $key): array { return content()[$key] ?? []; }
function setting(string $key, $default = '') {
    $s = content()['settings'] ?? [];
    return (isset($s[$key]) && $s[$key] !== '') ? $s[$key] : $default;
}

/** Build a full social-media URL from either a full URL or a handle like "@inbitfirm". */
function social_url(string $platform, string $val): string {
    $val = trim($val);
    if ($val === '' || $val === '#') return '';
    if (preg_match('#^https?://#i', $val)) return $val;  // already a full URL
    $handle = ltrim($val, '@');
    switch ($platform) {
        case 'whatsapp':  return 'https://wa.me/' . preg_replace('/\D+/', '', $val);
        case 'facebook':  return 'https://facebook.com/' . $handle;
        case 'x':         return 'https://x.com/' . $handle;
        case 'instagram': return 'https://instagram.com/' . $handle;
        case 'linkedin':  return 'https://linkedin.com/company/' . $handle;
        case 'youtube':   return 'https://youtube.com/@' . $handle;
        default:          return $val;
    }
}

/* =========================================================================
   MESSAGES (contact & demo submissions)
   ========================================================================= */
function messages(): array {
    $out = [];
    foreach (db()->query("SELECT * FROM messages ORDER BY id DESC") as $r) {
        $out[] = ['id' => (string)$r['id'], 'type' => $r['mtype'], 'name' => $r['name'], 'email' => $r['email'],
            'phone' => $r['phone'], 'school' => $r['school'], 'school_type' => $r['school_type'],
            'subject' => $r['subject'], 'message' => $r['body'], 'read' => (bool)$r['is_read'], 'date' => $r['created_at']];
    }
    return $out;
}
function add_message(array $m): void {
    db()->prepare("INSERT INTO messages (mtype,name,email,phone,school,school_type,subject,body,is_read,created_at)
                   VALUES (?,?,?,?,?,?,?,?,0,NOW())")
        ->execute([$m['type'] ?? 'Message', $m['name'] ?? '', $m['email'] ?? '', $m['phone'] ?? '',
            $m['school'] ?? '', $m['school_type'] ?? '', $m['subject'] ?? '', $m['message'] ?? '']);
}
function delete_message(string $id): void { db()->prepare("DELETE FROM messages WHERE id=?")->execute([$id]); }
function mark_messages_read(): void { db()->exec("UPDATE messages SET is_read=1 WHERE is_read=0"); }
function unread_count(): int { return (int)db()->query("SELECT COUNT(*) c FROM messages WHERE is_read=0")->fetch()['c']; }

/* =========================================================================
   BLOG helpers
   ========================================================================= */
function blog_post(string $id): ?array {
    foreach (section('blog') as $p) { if (($p['id'] ?? '') === $id) return $p; }
    return null;
}
/** Generate a complete blog post (title, excerpt, body, icon) from a topic. */
function generate_post_from_topic(string $topic): array {
    $topic = trim($topic);
    $t = rtrim($topic, " .");
    $site = setting('site_name', 'INB SCHOOL SYSTEM');

    // pick an icon by keyword
    $icon = '📝';
    $map = ['ai' => '🤖', 'artificial' => '🤖', 'fee' => '💳', 'billing' => '💳', 'attendance' => '✅',
        'exam' => '📝', 'result' => '📊', 'report' => '📊', 'parent' => '👪', 'library' => '📖',
        'transport' => '🚌', 'security' => '🔐', 'biometric' => '🔐', 'payroll' => '💼', 'hr' => '💼',
        'admission' => '🎓', 'learning' => '🧠', 'online' => '💻', 'communication' => '💬', 'sms' => '💬',
        'hostel' => '🛏️', 'canteen' => '🍽️', 'timetable' => '📅', 'data' => '📊'];
    foreach ($map as $k => $v) { if (stripos($topic, $k) !== false) { $icon = $v; break; } }

    // Title patterns that read well for any topic phrasing.
    $titlePatterns = [
        ucfirst($t),
        ucfirst($t) . ': A Practical Guide for Schools',
        ucfirst($t) . ' — What Every School Should Know',
        ucfirst($t) . ': Why It Matters for Your School',
    ];
    $title = $titlePatterns[array_rand($titlePatterns)];

    $excerpt = 'A closer look at ' . lcfirst($t) . ' — why it matters and how ' . $site . ' helps schools do it better.';

    $paras = [
        ucfirst($t) . ' is becoming increasingly important for modern schools. As education evolves, schools that get this right gain a real advantage in efficiency, communication and results.',
        'With ' . $site . ', handling ' . lcfirst($t) . ' becomes simple. The platform automates the repetitive work, keeps accurate records, and gives administrators, teachers and parents the information they need in real time.',
        'The benefits are clear: less paperwork, fewer errors, faster decisions and a better experience for the whole school community. Staff save hours every week and can focus on what matters most — the students.',
        'Getting started is easy. ' . $site . ' is cloud-based, secure and built for basic, senior high and tertiary schools of any size. Whether you are just beginning or scaling up, the tools grow with your school.',
        'In short, ' . lcfirst($t) . ' does not have to be a challenge. With the right system in place, your school can turn it into a strength — and ' . $site . ' is built to make that happen.',
    ];

    return [
        'title'   => $title,
        'excerpt' => $excerpt,
        'body'    => implode("\n\n", $paras),
        'icon'    => $icon,
        'date'    => date('Y-m-d'),
        'views'   => 0,
    ];
}
function blog_card(array $p): void {
    $url = BASE_URL . '/post.php?id=' . urlencode($p['id'] ?? '');
    ?>
    <article class="blog-card">
      <a class="blog-thumb" href="<?= $url ?>">
        <?php if (!empty($p['image'])): ?>
          <img src="<?= BASE_URL ?>/assets/img/<?= e($p['image']) ?>" alt="<?= e($p['title'] ?? '') ?>">
        <?php else: ?>
          <span class="blog-thumb-icon"><?= $p['icon'] ?? '📝' ?></span>
        <?php endif; ?>
      </a>
      <div class="blog-body">
        <div class="blog-meta">
          <span><?= e(date('M d, Y', strtotime($p['date'] ?? 'now'))) ?></span>
          <span class="blog-views">👁 <?= (int)($p['views'] ?? 0) ?></span>
        </div>
        <h3><a href="<?= $url ?>"><?= e($p['title'] ?? '') ?></a></h3>
        <p><?= e(mb_strimwidth($p['excerpt'] ?: ($p['body'] ?? ''), 0, 130, '…')) ?></p>
        <a class="blog-more" href="<?= $url ?>">Read More →</a>
      </div>
    </article>
    <?php
}

/* =========================================================================
   VISITOR ANALYTICS
   ========================================================================= */
/** Best-guess client IP (honours common proxy headers). */
function client_ip(): string {
    foreach (['HTTP_CF_CONNECTING_IP', 'HTTP_X_FORWARDED_FOR', 'HTTP_X_REAL_IP', 'REMOTE_ADDR'] as $k) {
        if (!empty($_SERVER[$k])) {
            $ip = trim(explode(',', $_SERVER[$k])[0]);
            if ($ip !== '') return $ip;
        }
    }
    return '';
}
function http_get_body(string $url, int $timeout = 3): string {
    if (!function_exists('curl_init')) return '';
    $ch = curl_init($url);
    curl_setopt_array($ch, [CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => $timeout,
        CURLOPT_SSL_VERIFYPEER => false, CURLOPT_USERAGENT => 'INB-School']);
    $res = curl_exec($ch);
    curl_close($ch);
    return $res === false ? '' : (string)$res;
}
/** Resolve an IP to country / region / city via ip-api.com (free). Local IPs short-circuit. */
function geo_lookup(string $ip): array {
    $blank = ['country' => 'Unknown', 'region' => '', 'city' => '', 'isp' => ''];
    if ($ip === '' || $ip === '::1' || $ip === '127.0.0.1'
        || preg_match('/^(10\.|192\.168\.|172\.(1[6-9]|2\d|3[01])\.|169\.254\.)/', $ip)) {
        return ['country' => 'Local', 'region' => 'Local network', 'city' => 'Localhost', 'isp' => ''];
    }
    $res = http_get_body('http://ip-api.com/json/' . urlencode($ip) . '?fields=status,country,regionName,city,isp');
    $j = json_decode($res, true);
    if (is_array($j) && ($j['status'] ?? '') === 'success') {
        return ['country' => $j['country'] ?? '', 'region' => $j['regionName'] ?? '',
                'city' => $j['city'] ?? '', 'isp' => $j['isp'] ?? ''];
    }
    return $blank;
}
function device_from_ua(string $ua): string {
    if (preg_match('/iPad|Tablet/i', $ua)) return 'Tablet';
    if (preg_match('/Mobile|Android|iPhone/i', $ua)) return 'Mobile';
    if ($ua === '') return 'Unknown';
    return 'Desktop';
}
function track_visit(): void {
    try {
        if (($_SESSION['visit_day'] ?? '') === date('Y-m-d')) return;
        $_SESSION['visit_day'] = date('Y-m-d');
        db()->prepare("INSERT INTO visits (vdate, cnt) VALUES (CURDATE(), 1)
                       ON DUPLICATE KEY UPDATE cnt = cnt + 1")->execute();

        // Record this visitor with IP + geolocation.
        $ip  = client_ip();
        $ua  = substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 255);
        $geo = geo_lookup($ip);
        db()->prepare("INSERT INTO visitors (ip,country,region,city,isp,device,user_agent,page,created_at)
                       VALUES (?,?,?,?,?,?,?,?,NOW())")
            ->execute([$ip, $geo['country'], $geo['region'], $geo['city'], $geo['isp'],
                device_from_ua($ua), $ua, substr($_SERVER['REQUEST_URI'] ?? '/', 0, 255)]);
    } catch (Throwable $e) { /* analytics must never break a page */ }
}
function visitors(int $limit = 300): array {
    $stmt = db()->prepare("SELECT * FROM visitors ORDER BY id DESC LIMIT ?");
    $stmt->bindValue(1, $limit, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll();
}
function visitor_total(): int { return (int)db()->query("SELECT COUNT(*) FROM visitors")->fetchColumn(); }
function analytics_daily(): array {
    $out = [];
    foreach (db()->query("SELECT vdate, cnt FROM visits") as $r) { $out[$r['vdate']] = (int)$r['cnt']; }
    return $out;
}
function visits_today(): int { return (int)(db()->query("SELECT cnt FROM visits WHERE vdate=CURDATE()")->fetchColumn() ?: 0); }
function visits_between(string $start, string $end): int {
    $stmt = db()->prepare("SELECT COALESCE(SUM(cnt),0) FROM visits WHERE vdate BETWEEN ? AND ?");
    $stmt->execute([$start, $end]);
    return (int)$stmt->fetchColumn();
}
function visits_week(): int  { return visits_between(date('Y-m-d', strtotime('-6 days')), date('Y-m-d')); }
function visits_month(): int { return visits_between(date('Y-m-01'), date('Y-m-d')); }
function visits_total(): int { return (int)db()->query("SELECT COALESCE(SUM(cnt),0) FROM visits")->fetchColumn(); }

/* =========================================================================
   BLOG COMMENTS  (public fetch limited to the latest 15)
   ========================================================================= */
function comments(string $postId): array {
    $stmt = db()->prepare("SELECT id, name, email, body, created_at FROM comments WHERE post_id=? ORDER BY id DESC LIMIT 15");
    $stmt->execute([$postId]);
    return array_map(fn($r) => ['id' => (string)$r['id'], 'name' => $r['name'], 'email' => $r['email'],
        'body' => $r['body'], 'date' => $r['created_at']], $stmt->fetchAll());
}
function all_comments(): array {
    $out = [];
    foreach (db()->query("SELECT * FROM comments ORDER BY post_id, id ASC") as $r) {
        $out[$r['post_id']][] = ['id' => (string)$r['id'], 'name' => $r['name'], 'email' => $r['email'],
            'body' => $r['body'], 'date' => $r['created_at']];
    }
    return $out;
}
function add_comment(string $postId, array $c): void {
    db()->prepare("INSERT INTO comments (post_id,name,email,body,created_at) VALUES (?,?,?,?,NOW())")
        ->execute([$postId, $c['name'] ?? '', $c['email'] ?? '', $c['body'] ?? '']);
}
function delete_comment(string $postId, string $id): void {
    db()->prepare("DELETE FROM comments WHERE id=?")->execute([$id]);
}
function comments_count(): int { return (int)db()->query("SELECT COUNT(*) FROM comments")->fetchColumn(); }
function comments_count_for(string $postId): int {
    $stmt = db()->prepare("SELECT COUNT(*) FROM comments WHERE post_id=?");
    $stmt->execute([$postId]);
    return (int)$stmt->fetchColumn();
}

/* =========================================================================
   BLOG REACTIONS (likes)
   ========================================================================= */
function reactions_map(): array {
    $out = [];
    foreach (db()->query("SELECT post_id, likes FROM reactions") as $r) { $out[$r['post_id']] = (int)$r['likes']; }
    return $out;
}
function reaction_count(string $postId): int {
    $stmt = db()->prepare("SELECT likes FROM reactions WHERE post_id=?");
    $stmt->execute([$postId]);
    return (int)($stmt->fetchColumn() ?: 0);
}
function add_reaction(string $postId): int {
    if (!empty($_SESSION['reacted'][$postId])) return reaction_count($postId);
    db()->prepare("INSERT INTO reactions (post_id, likes) VALUES (?,1)
                   ON DUPLICATE KEY UPDATE likes = likes + 1")->execute([$postId]);
    $_SESSION['reacted'][$postId] = true;
    return reaction_count($postId);
}
function reactions_total(): int { return (int)db()->query("SELECT COALESCE(SUM(likes),0) FROM reactions")->fetchColumn(); }

/* =========================================================================
   NEWSLETTER SUBSCRIBERS
   ========================================================================= */
function subscribers(): array {
    $out = [];
    foreach (db()->query("SELECT * FROM subscribers ORDER BY id DESC") as $r) {
        $out[] = ['id' => (string)$r['id'], 'email' => $r['email'], 'phone' => $r['phone'], 'date' => $r['created_at']];
    }
    return $out;
}
function add_subscriber(string $email, string $phone = ''): bool {
    $pdo = db();
    if ($email) {
        $s = $pdo->prepare("SELECT id FROM subscribers WHERE email=?"); $s->execute([$email]);
        if ($s->fetch()) return false;
    }
    if ($phone) {
        $s = $pdo->prepare("SELECT id FROM subscribers WHERE phone=?"); $s->execute([$phone]);
        if ($s->fetch()) return false;
    }
    $pdo->prepare("INSERT INTO subscribers (email, phone, created_at) VALUES (?,?,NOW())")->execute([$email, $phone]);
    return true;
}
function delete_subscriber(string $id): void { db()->prepare("DELETE FROM subscribers WHERE id=?")->execute([$id]); }

/* =========================================================================
   SMS GATEWAY + ALERTS
   ========================================================================= */
function sms_log(): array {
    $out = [];
    foreach (db()->query("SELECT * FROM sms_log ORDER BY id DESC LIMIT 500") as $r) {
        $out[] = ['to' => $r['recipient'], 'message' => $r['message'], 'status' => $r['status'], 'date' => $r['created_at']];
    }
    return $out;
}
function log_sms(string $to, string $msg, string $status): void {
    db()->prepare("INSERT INTO sms_log (recipient,message,status,created_at) VALUES (?,?,?,NOW())")
        ->execute([$to, $msg, $status]);
}
function clear_sms_log(): void { db()->exec("DELETE FROM sms_log"); }
function http_get_quiet(string $url): string {
    if (!function_exists('curl_init')) return 'failed: cURL unavailable';
    $ch = curl_init($url);
    curl_setopt_array($ch, [CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 8, CURLOPT_SSL_VERIFYPEER => false]);
    $res = curl_exec($ch);
    $err = curl_error($ch);
    $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    if ($res === false) return 'failed: ' . $err;
    return 'sent (HTTP ' . $code . ')';
}
function http_post_json_quiet(string $url, string $body, array $headers): string {
    if (!function_exists('curl_init')) return 'failed: cURL unavailable';
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST           => true,
        CURLOPT_POSTFIELDS     => $body,
        CURLOPT_HTTPHEADER     => $headers,
        CURLOPT_TIMEOUT        => 12,
        CURLOPT_SSL_VERIFYPEER => false,
    ]);
    $res  = curl_exec($ch);
    $err  = curl_error($ch);
    $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    if ($res === false) return 'failed: ' . $err;
    return 'HTTP ' . $code . ' ' . trim(mb_strimwidth((string)$res, 0, 300, '…'));
}
/** Normalise a Ghana phone number to international MSISDN (233XXXXXXXXX). */
function gh_msisdn(string $p): string {
    $p = preg_replace('/\D+/', '', $p); // digits only
    if (strncmp($p, '233', 3) === 0) return $p;
    if (strncmp($p, '0', 1) === 0)   return '233' . substr($p, 1);
    if (strlen($p) === 9)            return '233' . $p;
    return $p;
}
function send_sms(string $to, string $msg): string {
    $provider = strtolower(setting('sms_provider', 'none'));
    $key      = setting('sms_api_key', '');
    $sender   = setting('sms_sender_id', 'INBSchool');
    $username = setting('sms_username', '');
    $status   = 'queued (no SMS gateway configured — add one in Settings)';

    if ($provider === 'wigal') {
        // Wigal Frog — JSON POST to the API URL, authenticated with USERNAME + password (API-KEY).
        $apiUrl   = setting('sms_api_url', 'https://frogapi.wigal.com.gh/api/v3/sms/send');
        $password = setting('sms_password', '');
        $body = json_encode([
            'senderid'     => $sender,
            'destinations' => [[
                'destination' => gh_msisdn($to),
                'message'     => $msg,
                'msgid'       => 'inb-' . date('YmdHis') . rand(100, 999),
            ]],
            'smstype' => 'text',
        ], JSON_UNESCAPED_UNICODE);
        if ($username === '' || $password === '') {
            $status = 'queued (Wigal Frog needs username + password in Settings)';
            log_sms($to, $msg, $status);
            return $status;
        }
        $status = http_post_json_quiet($apiUrl, $body, [
            'Content-Type: application/json',
            'USERNAME: ' . $username,
            'API-KEY: ' . $password,
            'Cache-Control: no-cache',
        ]);
    } elseif ($provider === 'arkesel' && $key) {
        $status = http_get_quiet('https://sms.arkesel.com/sms/api?action=send-sms&api_key=' . urlencode($key)
            . '&to=' . urlencode($to) . '&from=' . urlencode($sender) . '&sms=' . urlencode($msg));
    } elseif ($provider === 'mnotify' && $key) {
        $status = http_get_quiet('https://apps.mnotify.net/smsapi?key=' . urlencode($key)
            . '&to=' . urlencode($to) . '&msg=' . urlencode($msg) . '&sender_id=' . urlencode($sender));
    } elseif ($provider === 'hubtel' && $key) {
        $status = http_get_quiet('https://smsc.hubtel.com/v1/messages/send?clientid=' . urlencode($sender)
            . '&clientsecret=' . urlencode($key) . '&from=' . urlencode($sender)
            . '&to=' . urlencode($to) . '&content=' . urlencode($msg));
    }
    log_sms($to, $msg, $status);
    return $status;
}
/** Send a plain-text email via PHP mail(). Returns true on hand-off to the mail server. */
function send_email(string $to, string $subject, string $body): bool {
    $from = setting('email', 'no-reply@inbschool.com');
    $name = setting('site_name', 'INB SCHOOL SYSTEM');
    $headers  = 'From: ' . $name . ' <' . $from . ">\r\n";
    $headers .= 'Reply-To: ' . $from . "\r\n";
    $headers .= "MIME-Version: 1.0\r\n";
    $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";
    try { return @mail($to, $subject, $body, $headers); }
    catch (Throwable $e) { return false; }
}
function notify_subscribers_new_post(string $title): int {
    $msg = 'New post on ' . setting('site_name', 'INB SCHOOL SYSTEM') . ': ' . $title;
    $count = 0;
    foreach (subscribers() as $s) {
        $phone = trim($s['phone'] ?? '');
        if ($phone !== '') { send_sms($phone, $msg); $count++; }
    }
    return $count;
}

/* =========================================================================
   ADMIN ACCOUNT
   ========================================================================= */
function admin_account(): array {
    $row = db()->query("SELECT * FROM admins ORDER BY id LIMIT 1")->fetch();
    if (!$row) {
        $pw = password_hash('admin123', PASSWORD_DEFAULT);
        db()->prepare("INSERT INTO admins (name,email,password) VALUES (?,?,?)")
            ->execute(['Administrator', 'admin@inbschool.com', $pw]);
        return ['id' => (int)db()->lastInsertId(), 'name' => 'Administrator', 'email' => 'admin@inbschool.com', 'password' => $pw];
    }
    return ['id' => (int)$row['id'], 'name' => $row['name'], 'email' => $row['email'], 'password' => $row['password']];
}
function save_admin_account(array $acct): bool {
    $id = (int)($acct['id'] ?? admin_account()['id']);
    return db()->prepare("UPDATE admins SET name=?, email=?, password=? WHERE id=?")
        ->execute([$acct['name'] ?? '', $acct['email'] ?? '', $acct['password'] ?? '', $id]);
}

// Provision the database (create tables + seed) on first use.
ensure_installed();
