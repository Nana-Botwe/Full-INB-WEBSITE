<?php
/**
 * INB SCHOOL SYSTEM — database schema + auto-install/seed.
 * Tables live in the `new_website_data` database. On first use the site
 * creates every table and seeds content from data/content.json (and any
 * existing data/*.json runtime files), so nothing is lost in the migration.
 */
require_once __DIR__ . '/../config/database.php';

function db_schema(): array
{
    return [
        "CREATE TABLE IF NOT EXISTS settings (
            skey   VARCHAR(64) PRIMARY KEY,
            svalue MEDIUMTEXT
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",

        "CREATE TABLE IF NOT EXISTS slides (
            id INT AUTO_INCREMENT PRIMARY KEY, sort INT DEFAULT 0,
            heading TEXT, body TEXT,
            c1_text VARCHAR(120), c1_link VARCHAR(160),
            c2_text VARCHAR(120), c2_link VARCHAR(160),
            core VARCHAR(24), badges TEXT
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",

        "CREATE TABLE IF NOT EXISTS highlights (
            id INT AUTO_INCREMENT PRIMARY KEY, sort INT DEFAULT 0,
            icon VARCHAR(24), title VARCHAR(200), descr TEXT
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",

        "CREATE TABLE IF NOT EXISTS features (
            id INT AUTO_INCREMENT PRIMARY KEY, sort INT DEFAULT 0,
            icon VARCHAR(24), title VARCHAR(200), descr TEXT
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",

        "CREATE TABLE IF NOT EXISTS pricing (
            id INT AUTO_INCREMENT PRIMARY KEY, sort INT DEFAULT 0,
            name VARCHAR(120), price VARCHAR(60), unit VARCHAR(160),
            featured TINYINT(1) DEFAULT 0, badge VARCHAR(80),
            feats TEXT, cta_text VARCHAR(120), cta_link VARCHAR(160),
            description TEXT, population INT DEFAULT 0, color VARCHAR(20)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",

        "CREATE TABLE IF NOT EXISTS testimonials (
            id INT AUTO_INCREMENT PRIMARY KEY, sort INT DEFAULT 0,
            initials VARCHAR(8), name VARCHAR(120), role VARCHAR(180), quote TEXT
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",

        "CREATE TABLE IF NOT EXISTS faqs (
            id INT AUTO_INCREMENT PRIMARY KEY, sort INT DEFAULT 0,
            question TEXT, answer TEXT
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",

        "CREATE TABLE IF NOT EXISTS blog (
            post_id VARCHAR(40) PRIMARY KEY, sort INT DEFAULT 0,
            title TEXT, excerpt TEXT, body MEDIUMTEXT,
            icon VARCHAR(24), image VARCHAR(200), post_date DATE, views INT DEFAULT 0
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",

        "CREATE TABLE IF NOT EXISTS comments (
            id INT AUTO_INCREMENT PRIMARY KEY,
            post_id VARCHAR(40), name VARCHAR(120), email VARCHAR(160), body TEXT,
            created_at DATETIME, INDEX(post_id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",

        "CREATE TABLE IF NOT EXISTS reactions (
            post_id VARCHAR(40) PRIMARY KEY, likes INT DEFAULT 0
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",

        "CREATE TABLE IF NOT EXISTS subscribers (
            id INT AUTO_INCREMENT PRIMARY KEY,
            email VARCHAR(160), phone VARCHAR(40), created_at DATETIME
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",

        "CREATE TABLE IF NOT EXISTS messages (
            id INT AUTO_INCREMENT PRIMARY KEY,
            mtype VARCHAR(40), name VARCHAR(120), email VARCHAR(160), phone VARCHAR(40),
            school VARCHAR(180), school_type VARCHAR(80), subject VARCHAR(200), body TEXT,
            is_read TINYINT(1) DEFAULT 0, created_at DATETIME
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",

        "CREATE TABLE IF NOT EXISTS sms_log (
            id INT AUTO_INCREMENT PRIMARY KEY,
            recipient VARCHAR(40), message TEXT, status VARCHAR(180), created_at DATETIME
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",

        "CREATE TABLE IF NOT EXISTS visits (
            vdate DATE PRIMARY KEY, cnt INT DEFAULT 0
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",

        "CREATE TABLE IF NOT EXISTS visitors (
            id INT AUTO_INCREMENT PRIMARY KEY,
            ip VARCHAR(45), country VARCHAR(80), region VARCHAR(120), city VARCHAR(120),
            isp VARCHAR(160), device VARCHAR(60), user_agent VARCHAR(255), page VARCHAR(255),
            created_at DATETIME, INDEX(ip), INDEX(created_at)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",

        "CREATE TABLE IF NOT EXISTS admins (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(120), email VARCHAR(160) UNIQUE, password VARCHAR(255)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",
    ];
}

/** Create every table (idempotent) and seed once from the JSON files. */
function install_database(bool $seed = true): void
{
    $pdo = db();
    foreach (db_schema() as $sql) { $pdo->exec($sql); }

    if (!$seed) return;
    if ((int)$pdo->query("SELECT COUNT(*) c FROM settings")->fetch()['c'] > 0) return; // already seeded

    $dataDir = __DIR__ . '/../data';

    // ---- content sections + settings ----
    $content = json_read($dataDir . '/content.json', []);
    if ($content) { save_content($content); }

    // ---- admin account ----
    $admin = json_read($dataDir . '/admin.json', []);
    $pdo->prepare("INSERT INTO admins (name,email,password) VALUES (?,?,?)")->execute([
        $admin['name'] ?? 'Administrator',
        $admin['email'] ?? 'admin@inbschool.com',
        $admin['password'] ?? password_hash('admin123', PASSWORD_DEFAULT),
    ]);

    // ---- runtime data (import if the old JSON files still exist) ----
    foreach (array_reverse(json_read($dataDir . '/messages.json', [])) as $m) {
        $pdo->prepare("INSERT INTO messages (mtype,name,email,phone,school,school_type,subject,body,is_read,created_at) VALUES (?,?,?,?,?,?,?,?,?,?)")
            ->execute([$m['type'] ?? 'Message', $m['name'] ?? '', $m['email'] ?? '', $m['phone'] ?? '',
                       $m['school'] ?? '', $m['school_type'] ?? '', $m['subject'] ?? '', $m['message'] ?? '',
                       !empty($m['read']) ? 1 : 0, iso_to_dt($m['date'] ?? null)]);
    }
    foreach (array_reverse(json_read($dataDir . '/subscribers.json', [])) as $s) {
        $pdo->prepare("INSERT INTO subscribers (email,phone,created_at) VALUES (?,?,?)")
            ->execute([$s['email'] ?? '', $s['phone'] ?? '', iso_to_dt($s['date'] ?? null)]);
    }
    foreach (json_read($dataDir . '/comments.json', []) as $postId => $list) {
        foreach ($list as $cm) {
            $pdo->prepare("INSERT INTO comments (post_id,name,email,body,created_at) VALUES (?,?,?,?,?)")
                ->execute([$postId, $cm['name'] ?? '', $cm['email'] ?? '', $cm['body'] ?? '', iso_to_dt($cm['date'] ?? null)]);
        }
    }
    foreach (json_read($dataDir . '/reactions.json', []) as $postId => $likes) {
        $pdo->prepare("INSERT INTO reactions (post_id,likes) VALUES (?,?)")->execute([$postId, (int)$likes]);
    }
    foreach (array_reverse(json_read($dataDir . '/sms_log.json', [])) as $l) {
        $pdo->prepare("INSERT INTO sms_log (recipient,message,status,created_at) VALUES (?,?,?,?)")
            ->execute([$l['to'] ?? '', $l['message'] ?? '', $l['status'] ?? '', iso_to_dt($l['date'] ?? null)]);
    }
    $analytics = json_read($dataDir . '/analytics.json', ['daily' => []]);
    foreach (($analytics['daily'] ?? []) as $d => $n) {
        $pdo->prepare("INSERT INTO visits (vdate,cnt) VALUES (?,?)")->execute([$d, (int)$n]);
    }
}

define('SCHEMA_VERSION', 3);

/** Column additions for existing installs (idempotent — duplicates are ignored). */
function db_migrations(): array
{
    return [
        "ALTER TABLE pricing ADD COLUMN description TEXT",
        "ALTER TABLE pricing ADD COLUMN population INT DEFAULT 0",
        "ALTER TABLE pricing ADD COLUMN color VARCHAR(20)",
    ];
}

/** Ensure the schema exists & is up to date; runs once per request, cheaply. */
function ensure_installed(): void
{
    static $checked = false;
    if ($checked) return;
    $checked = true;

    try {
        $v = db()->query("SELECT svalue FROM settings WHERE skey='schema_version'")->fetchColumn();
    } catch (PDOException $e) {
        $v = false; // settings table doesn't exist yet
    }

    if ($v === false) {
        // Fresh install OR upgrade from an unversioned DB: create tables (+seed only if empty).
        install_database(true);
        foreach (db_migrations() as $sql) { try { db()->exec($sql); } catch (PDOException $e) {} }
        db()->prepare("REPLACE INTO settings (skey,svalue) VALUES ('schema_version',?)")->execute([SCHEMA_VERSION]);
    } elseif ((int)$v < SCHEMA_VERSION) {
        // Upgrade: create any new tables + add any new columns (no reseed).
        foreach (db_schema() as $sql) { db()->exec($sql); }
        foreach (db_migrations() as $sql) { try { db()->exec($sql); } catch (PDOException $e) {} }
        db()->prepare("REPLACE INTO settings (skey,svalue) VALUES ('schema_version',?)")->execute([SCHEMA_VERSION]);
    }
}

function iso_to_dt(?string $iso): string
{
    $t = $iso ? strtotime($iso) : time();
    return date('Y-m-d H:i:s', $t ?: time());
}
