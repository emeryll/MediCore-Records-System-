<?php
declare(strict_types=1);

require_once __DIR__ . '/../../includes/bootstrap.php';
require_once __DIR__ . '/../../includes/data.php';
require_once __DIR__ . '/../../includes/db.php';

function fixMrnsOnPdo(PDO $pdo, string $label): void
{
    echo "=== Cleaning & Re-sequencing MRNs on {$label} ===\n";

    // 1. Delete dummy "Test OtherContact" (MRN-9999 / MRN-009999)
    $pdo->exec("DELETE FROM patients WHERE UPPER(patient_id) IN ('MRN-9999', 'MRN-009999') OR UPPER(mrn) IN ('MRN-9999', 'MRN-009999') OR (first_name = 'Test' AND last_name = 'OtherContact')");

    // 2. Fetch all Registered patients ordered by id ASC
    $rows = $pdo->query("SELECT id, patient_id, mrn, first_name, middle_name, last_name, registration_status FROM patients ORDER BY id ASC")->fetchAll(PDO::FETCH_ASSOC);

    $seq = 1001;
    $remap = []; // oldCode => newCode
    foreach ($rows as $r) {
        $pid = (string) ($r['patient_id'] ?? '');
        $mrn = (string) ($r['mrn'] ?? '');
        $reg = (string) ($r['registration_status'] ?? 'Registered');
        if ($reg === 'Provisional' || str_starts_with(strtoupper($pid), 'PROV-')) {
            continue;
        }
        $newMrn = 'MRN-' . str_pad((string) $seq, 4, '0', STR_PAD_LEFT);
        $seq++;

        if (strcasecmp($pid, $newMrn) !== 0 || strcasecmp($mrn, $newMrn) !== 0) {
            $remap[$pid] = $newMrn;
            if ($mrn !== '') {
                $remap[$mrn] = $newMrn;
                $remap[format_mrn($mrn)] = $newMrn;
            }
            $remap[format_mrn($pid)] = $newMrn;

            $upd = $pdo->prepare("UPDATE patients SET patient_id = :new_id, mrn = :new_mrn WHERE id = :id");
            $upd->execute([':new_id' => $newMrn, ':new_mrn' => $newMrn, ':id' => $r['id']]);
        }
    }

    // 3. Update any foreign-key references in child tables
    $fkTables = [
        ['appointments', 'patient_id'],
        ['admissions', 'mrn'],
        ['discharges', 'mrn'],
        ['bills', 'patient_id'],
        ['medical_records', 'patient_id'],
        ['prescriptions', 'patient_id'],
        ['lab_results', 'patient_id'],
        ['patient_account_links', 'patient_id'],
        ['phone_otps', 'patient_id'],
    ];
    foreach ($remap as $oldVal => $newVal) {
        if ($oldVal === '' || strcasecmp($oldVal, $newVal) === 0) {
            continue;
        }
        foreach ($fkTables as [$tbl, $col]) {
            try {
                $stmt = $pdo->prepare("UPDATE {$tbl} SET {$col} = :nv WHERE UPPER({$col}) = UPPER(:ov)");
                $stmt->execute([':nv' => $newVal, ':ov' => $oldVal]);
            } catch (Throwable) {}
        }
        try {
            $stmt = $pdo->prepare("UPDATE address_history SET entity_id = :nv WHERE entity_type = 'patient' AND UPPER(entity_id) = UPPER(:ov)");
            $stmt->execute([':nv' => $newVal, ':ov' => $oldVal]);
        } catch (Throwable) {}
    }

    // 4. Print final patient list
    $finalRows = $pdo->query("SELECT id, patient_id, mrn, first_name, middle_name, last_name, registration_status FROM patients ORDER BY id ASC")->fetchAll(PDO::FETCH_ASSOC);
    foreach ($finalRows as $fr) {
        $disp = format_mrn($fr['mrn']);
        echo "  id={$fr['id']} | mrn={$fr['mrn']} (displays as {$disp}) | {$fr['first_name']} {$fr['middle_name']} {$fr['last_name']}\n";
    }
}

$mainPdo = db();
fixMrnsOnPdo($mainPdo, 'Active DB (' . $mainPdo->getAttribute(PDO::ATTR_DRIVER_NAME) . ')');

$sqlitePath = __DIR__ . '/../medicore.sqlite';
if ($mainPdo->getAttribute(PDO::ATTR_DRIVER_NAME) !== 'sqlite' && is_file($sqlitePath)) {
    $sqPdo = new PDO('sqlite:' . $sqlitePath, null, null, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    fixMrnsOnPdo($sqPdo, 'SQLite Fallback (medicore.sqlite)');
}
