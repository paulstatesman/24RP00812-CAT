<?php
// One-time migration: create admins table (if needed),
// backfill admins from users(role='admin'), and remove the original seed admin.
// Visit: http://localhost/karongi-library/scripts/migrate_admins.php
// After a successful run, DELETE this file for security.

require_once __DIR__ . '/../config/db.php';
header('Content-Type: text/plain');

$conn->begin_transaction();
try {
    // Ensure admins table exists
    $conn->query("CREATE TABLE IF NOT EXISTS admins (
      id INT AUTO_INCREMENT PRIMARY KEY,
      user_id INT NOT NULL UNIQUE,
      created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
      CONSTRAINT fk_admin_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
    ) ENGINE=InnoDB");

    // Backfill admins mapping from users table role
    $res = $conn->query("SELECT id FROM users WHERE role='admin'");
    $inserted = 0; $skipped = 0;
    while ($row = $res->fetch_assoc()) {
        $uid = (int)$row['id'];
        $stmt = $conn->prepare('SELECT 1 FROM admins WHERE user_id = ?');
        $stmt->bind_param('i', $uid);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows === 0) {
            $stmt2 = $conn->prepare('INSERT INTO admins (user_id) VALUES (?)');
            $stmt2->bind_param('i', $uid);
            $stmt2->execute();
            $inserted++;
        } else {
            $skipped++;
        }
    }

    // Remove the previously seeded admin account if it exists
    // (from scripts/seed_admin.php): email='admin@rpk.rw', user_id='ADMIN001'
    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ? AND user_id = ? LIMIT 1");
    $seedEmail = 'admin@rpk.rw';
    $seedUid = 'ADMIN001';
    $stmt->bind_param('ss', $seedEmail, $seedUid);
    $stmt->execute();
    $userRes = $stmt->get_result()->fetch_assoc();
    $deletedSeed = false;
    if ($userRes) {
        $uid = (int)$userRes['id'];
        // Deleting user cascades to admins mapping if any
        $stmtDel = $conn->prepare('DELETE FROM users WHERE id = ?');
        $stmtDel->bind_param('i', $uid);
        $stmtDel->execute();
        $deletedSeed = true;
    }

    $conn->commit();

    echo "Admins backfilled: $inserted\n";
    echo "Admins skipped (already mapped): $skipped\n";
    echo $deletedSeed ? "Seed admin removed.\n" : "Seed admin not found or already removed.\n";
    echo "Migration complete.\n";
} catch (Throwable $e) {
    $conn->rollback();
    http_response_code(500);
    echo "Migration failed.";
}
