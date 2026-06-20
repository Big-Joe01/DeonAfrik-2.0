<?php
/**
 * DeonAfrik – Database Setup Script
 *
 * Run this file ONCE in your browser or via CLI to create all required tables.
 * e.g.  https://yourdomain.com/setup.php
 *
 * After the tables are created you can delete or rename this file for security.
 */

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/classes/Database.php';

// ── Only run when accessed directly ──────────────────────────
if (php_sapi_name() !== 'cli') {
    header('Content-Type: text/plain; charset=utf-8');
}

$errors  = [];
$success = [];

try {
    $pdo = Database::getInstance();

    // ── 1. Properties ────────────────────────────────────────
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS properties (
            id          VARCHAR(64)  NOT NULL PRIMARY KEY,
            title       VARCHAR(255) NOT NULL,
            location    VARCHAR(255) NOT NULL,
            price       VARCHAR(100) NOT NULL,
            bedrooms    INT          NOT NULL DEFAULT 1,
            bathrooms   INT          NOT NULL DEFAULT 1,
            area        VARCHAR(100)          DEFAULT NULL,
            image       VARCHAR(500)          DEFAULT NULL,
            tag         VARCHAR(100)          DEFAULT 'New Listing',
            description TEXT                  DEFAULT NULL,
            videos      JSON                  DEFAULT NULL,
            created_at  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
            updated_at  DATETIME              DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
            INDEX idx_tag (tag)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
    ");
    $success[] = '✔ Table `properties` ready.';

    // ── 2. Contacts / Inquiries ──────────────────────────────
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS contacts (
            id                VARCHAR(64)  NOT NULL PRIMARY KEY,
            name              VARCHAR(255) NOT NULL,
            email             VARCHAR(255) NOT NULL,
            phone             VARCHAR(50)           DEFAULT NULL,
            property_interest VARCHAR(255)          DEFAULT NULL,
            message           TEXT                  DEFAULT NULL,
            is_read           TINYINT(1)   NOT NULL DEFAULT 0,
            created_at        DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
            INDEX idx_is_read (is_read)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
    ");
    $success[] = '✔ Table `contacts` ready.';

    // ── 3. Bookings ──────────────────────────────────────────
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS bookings (
            id               VARCHAR(64)   NOT NULL PRIMARY KEY,
            property_id      VARCHAR(64)            DEFAULT NULL,
            name             VARCHAR(255)  NOT NULL,
            email            VARCHAR(255)  NOT NULL,
            phone            VARCHAR(50)            DEFAULT NULL,
            preferred_date   DATE                   DEFAULT NULL,
            special_requests TEXT                   DEFAULT NULL,
            amount           DECIMAL(12,2)          DEFAULT NULL,
            status           VARCHAR(50)   NOT NULL DEFAULT 'pending',
            created_at       DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
    ");
    $success[] = '✔ Table `bookings` ready.';

    // ── 4. Team Members ──────────────────────────────────────
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS team_members (
            id            INT          NOT NULL AUTO_INCREMENT PRIMARY KEY,
            name          VARCHAR(255) NOT NULL,
            role          VARCHAR(255)          DEFAULT NULL,
            image         VARCHAR(500)          DEFAULT NULL,
            bio           TEXT                  DEFAULT NULL,
            display_order INT          NOT NULL DEFAULT 0,
            is_active     TINYINT(1)   NOT NULL DEFAULT 1,
            created_at    DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
    ");
    $success[] = '✔ Table `team_members` ready.';

    // ── 5. Seed default team members (only if table is empty) ─
    $count = (int) $pdo->query('SELECT COUNT(*) FROM team_members')->fetchColumn();
    if ($count === 0) {
        $pdo->exec("
            INSERT INTO team_members (name, role, bio, image, display_order) VALUES
            ('Gideon Adeyemi',   'Founder & CEO',               'Visionary leader with 15+ years of luxury real estate across Africa. Former investment banker turned property mogul.',                    'assets/images/team-1.jpg', 1),
            ('Amara Okafor',     'Head of Sales',               'Expert negotiator with a portfolio exceeding ₦10 billion in closed deals. Specialist in waterfront and beachfront estates.',          'assets/images/team-2.jpg', 2),
            ('David Mensah',     'Chief Investment Officer',    'Former Wall Street analyst bringing data-driven insights to African property markets. Certified RICS member.',                         'assets/images/team-3.jpg', 3),
            ('Sarah Ndungu',     'Property Manager',            'Dedicated property manager ensuring seamless experiences for both landlords and tenants across our short-let portfolio.',               'assets/images/team-4.jpg', 4);
        ");
        $success[] = '✔ Default team members inserted.';
    } else {
        $success[] = '— Team members already exist, skipping seed.';
    }

    // ── 6. Migrate existing JSON properties to DB ─────────────
    $jsonFile = DATA_PATH . 'properties.json';
    if (file_exists($jsonFile)) {
        $existing = json_decode(file_get_contents($jsonFile), true) ?: [];
        if (!empty($existing)) {
            $stmt = $pdo->prepare("
                INSERT IGNORE INTO properties
                    (id, title, location, price, bedrooms, bathrooms, area, image, tag, description, videos, created_at)
                VALUES
                    (:id, :title, :location, :price, :bedrooms, :bathrooms, :area, :image, :tag, :description, :videos, :created_at)
            ");
            $migrated = 0;
            foreach ($existing as $p) {
                $stmt->execute([
                    ':id'          => $p['id']          ?? generateId('prop'),
                    ':title'       => $p['title']       ?? '',
                    ':location'    => $p['location']    ?? '',
                    ':price'       => $p['price']       ?? '',
                    ':bedrooms'    => (int)($p['bedrooms']  ?? 1),
                    ':bathrooms'   => (int)($p['bathrooms'] ?? 1),
                    ':area'        => $p['area']        ?? null,
                    ':image'       => $p['image']       ?? null,
                    ':tag'         => $p['tag']         ?? 'New Listing',
                    ':description' => $p['description'] ?? null,
                    ':videos'      => json_encode($p['videos'] ?? []),
                    ':created_at'  => $p['created_at']  ?? date('Y-m-d H:i:s'),
                ]);
                $migrated++;
            }
            $success[] = "✔ Migrated {$migrated} properties from JSON to database.";
        }
    }

} catch (RuntimeException $e) {
    $errors[] = '✘ ' . $e->getMessage();
} catch (PDOException $e) {
    $errors[] = '✘ SQL Error: ' . $e->getMessage();
}

// ── Output ───────────────────────────────────────────────────
echo "DeonAfrik – Database Setup\n";
echo str_repeat('─', 48) . "\n\n";

foreach ($success as $msg) echo $msg . "\n";
foreach ($errors  as $msg) echo $msg . "\n";

echo "\n";
if (empty($errors)) {
    echo "All done! You can now delete this file.\n";
} else {
    echo "Some steps failed. Check the errors above and your DB credentials in config.php.\n";
}
