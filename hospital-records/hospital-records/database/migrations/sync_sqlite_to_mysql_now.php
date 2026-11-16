<?php
declare(strict_types=1);

require_once __DIR__ . '/../../includes/db.php';

$pdo = db();
$driver = $pdo->getAttribute(PDO::ATTR_DRIVER_NAME);
echo "Connected driver: {$driver}\n";

if ($driver === 'mysql') {
    $sq = new PDO('sqlite:' . __DIR__ . '/../medicore.sqlite');

    // Clean out old test rows D-1002 and D-1003 in MySQL
    $pdo->exec("DELETE FROM accounts WHERE user_id IN ('D-1002', 'D-1003')");
    $pdo->exec("DELETE FROM user_roles WHERE user_id IN ('D-1002', 'D-1003')");

    // Sync all accounts from SQLite into MySQL
    $sqAccs = $sq->query("SELECT * FROM accounts")->fetchAll(PDO::FETCH_ASSOC);
    foreach ($sqAccs as $a) {
        $chk = $pdo->prepare("SELECT id FROM accounts WHERE UPPER(user_id) = UPPER(:uid) LIMIT 1");
        $chk->execute([':uid' => $a['user_id']]);
        if ($existingId = $chk->fetchColumn()) {
            $upd = $pdo->prepare("UPDATE accounts SET first_name = :fn, middle_name = :mn, last_name = :ln, email = :em, password_hash = :pw, role = :rl, status = :st, department = :dp, specialty = :sp, license_number = :lc, birthdate = :bd, phone = :ph, phone_verified = :pv, country = :co, province = :pr, city = :ci, barangay = :bg, street = :str, postal_code = :pc, sex = :sx, force_password_change = :fpc, set_password_token = :spt, set_password_expires_at = :spe WHERE id = :id");
            $upd->execute([
                ':fn'  => $a['first_name'],
                ':mn'  => $a['middle_name'],
                ':ln'  => $a['last_name'],
                ':em'  => $a['email'],
                ':pw'  => $a['password_hash'],
                ':rl'  => $a['role'],
                ':st'  => $a['status'],
                ':dp'  => $a['department'] ?? '',
                ':sp'  => $a['specialty'] ?? '',
                ':lc'  => $a['license_number'] ?? '',
                ':bd'  => $a['birthdate'] ?? '',
                ':ph'  => $a['phone'] ?? '',
                ':pv'  => (int) ($a['phone_verified'] ?? 0),
                ':co'  => $a['country'] ?? 'Philippines',
                ':pr'  => $a['province'] ?? '',
                ':ci'  => $a['city'] ?? '',
                ':bg'  => $a['barangay'] ?? '',
                ':str' => $a['street'] ?? '',
                ':pc'  => $a['postal_code'] ?? '',
                ':sx'  => $a['sex'] ?? 'Not specified',
                ':fpc' => (int) ($a['force_password_change'] ?? 0),
                ':spt' => $a['set_password_token'] ?? '',
                ':spe' => (int) ($a['set_password_expires_at'] ?? 0),
                ':id'  => $existingId,
            ]);
        } else {
            $ins = $pdo->prepare("INSERT INTO accounts (user_id, first_name, middle_name, last_name, email, password_hash, role, status, department, specialty, license_number, birthdate, phone, phone_verified, country, province, city, barangay, street, postal_code, sex, force_password_change, set_password_token, set_password_expires_at, last_login, created_at) VALUES (:uid, :fn, :mn, :ln, :em, :pw, :rl, :st, :dp, :sp, :lc, :bd, :ph, :pv, :co, :pr, :ci, :bg, :str, :pc, :sx, :fpc, :spt, :spe, :ll, :ca)");
            $ins->execute([
                ':uid' => $a['user_id'],
                ':fn'  => $a['first_name'],
                ':mn'  => $a['middle_name'],
                ':ln'  => $a['last_name'],
                ':em'  => $a['email'],
                ':pw'  => $a['password_hash'],
                ':rl'  => $a['role'],
                ':st'  => $a['status'],
                ':dp'  => $a['department'] ?? '',
                ':sp'  => $a['specialty'] ?? '',
                ':lc'  => $a['license_number'] ?? '',
                ':bd'  => $a['birthdate'] ?? '',
                ':ph'  => $a['phone'] ?? '',
                ':pv'  => (int) ($a['phone_verified'] ?? 0),
                ':co'  => $a['country'] ?? 'Philippines',
                ':pr'  => $a['province'] ?? '',
                ':ci'  => $a['city'] ?? '',
                ':bg'  => $a['barangay'] ?? '',
                ':str' => $a['street'] ?? '',
                ':pc'  => $a['postal_code'] ?? '',
                ':sx'  => $a['sex'] ?? 'Not specified',
                ':fpc' => (int) ($a['force_password_change'] ?? 0),
                ':spt' => $a['set_password_token'] ?? '',
                ':spe' => (int) ($a['set_password_expires_at'] ?? 0),
                ':ll'  => $a['last_login'] ?? 'Never',
                ':ca'  => $a['created_at'] ?? date('M d, Y · H:i'),
            ]);
        }
        db_add_user_role((string) $a['user_id'], (string) $a['role']);
    }

    $mCols = array_column($pdo->query("SHOW COLUMNS FROM accounts")->fetchAll(PDO::FETCH_ASSOC), 'Field');
    echo "MySQL accounts columns now: " . implode(', ', $mCols) . "\n";
    foreach ($pdo->query("SELECT user_id, first_name, middle_name, last_name, email, role, status FROM accounts")->fetchAll(PDO::FETCH_ASSOC) as $r) {
        echo "  {$r['user_id']} | {$r['role']} | {$r['first_name']} {$r['middle_name']} {$r['last_name']} | {$r['email']} | {$r['status']}\n";
    }
}
