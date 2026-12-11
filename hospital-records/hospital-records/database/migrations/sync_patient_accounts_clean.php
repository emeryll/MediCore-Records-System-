<?php
declare(strict_types=1);

require_once __DIR__ . '/../../includes/bootstrap.php';
require_once __DIR__ . '/../../includes/data.php';
require_once __DIR__ . '/../../includes/db.php';

$pdo = db();
echo "Active driver: " . $pdo->getAttribute(PDO::ATTR_DRIVER_NAME) . "\n";

// 1. Delete any orphan Patient accounts in MySQL that have no active link in patient_account_links (like P-1003 Tommy Test)
$ptAccs = $pdo->query("SELECT id, user_id, email, phone, birthdate FROM accounts WHERE role = 'Patient'")->fetchAll(PDO::FETCH_ASSOC);
foreach ($ptAccs as $pa) {
    $chk = $pdo->prepare("SELECT COUNT(*) FROM patient_account_links WHERE UPPER(account_uid) = UPPER(:uid) AND (unlinked_at IS NULL OR unlinked_at = '')");
    $chk->execute([':uid' => $pa['user_id']]);
    if ((int) $chk->fetchColumn() === 0) {
        echo "Removing unlinked orphan patient account {$pa['user_id']} (birthdate={$pa['birthdate']}, phone={$pa['phone']})\n";
        $pdo->prepare("DELETE FROM user_roles WHERE UPPER(user_id) = UPPER(:uid)")->execute([':uid' => $pa['user_id']]);
        $pdo->prepare("DELETE FROM accounts WHERE id = :id")->execute([':id' => $pa['id']]);
    }
}

// 2. Sync linked Patient accounts with their primary patient record in `patients`
$links = $pdo->query("SELECT l.account_uid, p.*
    FROM patient_account_links l
    INNER JOIN patients p ON (UPPER(p.patient_id) = UPPER(l.patient_id) OR UPPER(p.mrn) = UPPER(l.patient_id))
    WHERE l.is_primary = 1 AND (l.unlinked_at IS NULL OR l.unlinked_at = '')")->fetchAll(PDO::FETCH_ASSOC);

foreach ($links as $lp) {
    $auid = (string) $lp['account_uid'];
    $accStmt = $pdo->prepare("SELECT * FROM accounts WHERE UPPER(user_id) = UPPER(:uid) LIMIT 1");
    $accStmt->execute([':uid' => $auid]);
    $acc = $accStmt->fetch(PDO::FETCH_ASSOC);
    if (!$acc) {
        continue;
    }
    // If account has email and patient doesn't, copy email to patient
    if (!empty($acc['email']) && empty($lp['email'])) {
        $pdo->prepare("UPDATE patients SET email = :em WHERE id = :id")->execute([':em' => $acc['email'], ':id' => $lp['id']]);
    }
    // If account is a Patient account, sync phone, birthdate, sex from patient record to account
    if ($acc['role'] === 'Patient') {
        $pdo->prepare("UPDATE accounts SET phone = :ph, birthdate = :bd, sex = :sx, country = :co, province = :pr, city = :ci, barangay = :bg, street = :st, postal_code = :pc WHERE id = :id")
            ->execute([
                ':ph' => (string) ($lp['phone'] ?? $acc['phone'] ?? ''),
                ':bd' => (string) ($lp['birthdate'] ?? $acc['birthdate'] ?? ''),
                ':sx' => (string) ($lp['sex'] ?? $acc['sex'] ?? 'Not specified'),
                ':co' => (string) ($lp['country'] ?? 'Philippines'),
                ':pr' => (string) ($lp['province'] ?? ''),
                ':ci' => (string) ($lp['city'] ?? ''),
                ':bg' => (string) ($lp['barangay'] ?? ''),
                ':st' => (string) ($lp['street'] ?? ''),
                ':pc' => (string) ($lp['postal_code'] ?? ''),
                ':id' => $acc['id'],
            ]);
    }
}

// 3. Verify db_load_state() and how pages/admin/users.php builds Patient rows
$state = db_load_state();
$_SESSION['state'] = $state;

echo "\n=== Loaded state['users'] (Patient accounts) ===\n";
foreach ($state['users'] as $u) {
    if ($u[2] === 'Patient') {
        echo "  MRN={$u['mrn']} (uid={$u[7]}) | Name={$u[0]} | Email={$u[1]} | Phone={$u[11]} | DOB={$u[10]} | Addr={$u[8]} | Status={$u[3]}\n";
    }
}
echo "\n=== Loaded state['patients'] ===\n";
foreach ($state['patients'] as $p) {
    echo "  MRN=" . format_mrn($p['mrn']) . " | Name={$p[0]} | Email={$p['email']} | Phone={$p[2]} | DOB={$p[1]} | Addr={$p[7]}\n";
}
