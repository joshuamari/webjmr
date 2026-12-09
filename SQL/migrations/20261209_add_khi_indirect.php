<?php
/**
 * Migration: Add KHI Indirect on user-created projects.
 *
 * projectstable.fldKHIIndirect
 *   0 = KHI Direct (default for every existing user project)
 *   1 = KHI Indirect
 *
 * fldDirect stays unchanged. 0 is still a seeded KDT Indirect project.
 *
 * Usage (CLI):
 *   php SQL/migrations/20261209_add_khi_indirect.php
 *
 * Usage (browser, local only):
 *   http://localhost/webJMR/SQL/migrations/20261209_add_khi_indirect.php
 *
 * Safe to run multiple times (idempotent).
 */

date_default_timezone_set('Asia/Manila');

require_once __DIR__ . '/../../dbconn/dbconnectwebjmr.php';

$isCli = PHP_SAPI === 'cli';

function migrateOut(string $message, bool $isCli): void
{
    if ($isCli) {
        echo $message . PHP_EOL;
        return;
    }

    echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8') . "<br>\n";
}

if (!isset($connwebjmr) || !($connwebjmr instanceof PDO)) {
    migrateOut('ERROR: Database connection failed.', $isCli);
    exit(1);
}

try {
    $columnStmt = $connwebjmr->query("
        SELECT COUNT(*)
        FROM information_schema.COLUMNS
        WHERE TABLE_SCHEMA = DATABASE()
          AND TABLE_NAME = 'projectstable'
          AND COLUMN_NAME = 'fldKHIIndirect'
    ");
    $exists = (int) $columnStmt->fetchColumn() > 0;

    if ($exists) {
        migrateOut('SKIPPED: projectstable.fldKHIIndirect already exists.', $isCli);
        exit(0);
    }

    $connwebjmr->exec("
        ALTER TABLE projectstable
        ADD COLUMN fldKHIIndirect TINYINT(1) NOT NULL DEFAULT 0
        AFTER fldDirect
    ");

    migrateOut('SUCCESS: projectstable.fldKHIIndirect added. Existing projects are KHI Direct (0).', $isCli);
    exit(0);
} catch (Throwable $e) {
    migrateOut('ERROR: Migration failed — ' . $e->getMessage(), $isCli);
    exit(1);
}
