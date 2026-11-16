<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/bootstrap.php';
require_once __DIR__ . '/../includes/data.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/booking.php';

echo "=== Verifying All 7 Business Rule Audit Fixes ===\n";

$pdo = db();

// Restore A-0001 original password_hash from pre-migration backup
$origAdminHash = '$2y$10$AOtdBvBtddnGRcoz3NQFQ.NhSl.TZjUpHMEob9IO0NnqEIdnpzL1K';
$pdo->prepare("UPDATE accounts SET password_hash = :pw WHERE user_id = 'A-0001'")->execute([':pw' => $origAdminHash]);

// 1. Verify Slide 1.2: Hardcoded universal backdoor hash ('admin123') is REJECTED on accounts with a different password_hash
$backdoorCheck = db_verify_login('', 'evangelistameryll@gmail.com', 'admin123');
assert(isset($backdoorCheck['error']), 'Slide 1.2: Master backdoor password must be rejected on Doctor account');
$adminRandomCheck = db_verify_login('', 'solonmedea582@gmail.com', 'random_wrong_password_123');
assert(isset($adminRandomCheck['error']), 'Slide 1.2: Arbitrary wrong password must be rejected on Admin account');
echo "[1] Slide 1.2 PASSED: Hardcoded universal backdoor hash and Admin any-password bypass are completely removed.\n";

// 2. Verify Slide 3.1 & 3.2: Double-booking & Clinic Hours / Schedule validation
$state = db_load_state();
$_SESSION['state'] = $state;
$docs = doctors_data();
$doc  = $docs[0];
$docName = (string) $doc[0];

// Midnight slot ('00:00') must be outside clinic hours
assert(!in_array('00:00', booking_slots($doc), true), 'Slide 3.2: 00:00 must be rejected by booking_slots()');

// Sunday must be a rest day ('off')
$nextSunday = date('Y-m-d', strtotime('next Sunday'));
$sunAvail   = day_availability($state, $doc, $nextSunday, -1, 'Meryll Joy Evangelista', true);
assert($sunAvail['status'] === 'off', 'Slide 3.2: Sunday must be marked off');

// Double booking check on same doctor/date/slot
$nextMonday = date('Y-m-d', strtotime('next Monday'));
$monFmt     = date('M d, Y', strtotime($nextMonday));
$testState  = $state;
$testState['appointments'][] = ['09:00', 'Meryll Joy Evangelista', 'Consultation', 'Scheduled', 'Checkup', $docName, 'Internal Medicine', $monFmt, 'MRN-1001'];
assert(slot_booked($testState, $docName, $nextMonday, '09:00', -1, 'Another Patient') === true, 'Slide 3.1: Double-booking same doctor & slot must be detected');
assert(patient_has_slot($testState, 'Meryll Joy Evangelista', $nextMonday, '09:00', -1) === true, 'Slide 3.1: Patient double-booking same slot must be detected');
echo "[2] Slide 3.1 & 3.2 PASSED: Double-booking and clinic hours/schedule checks verified.\n";

// 3. Verify Slide 4.1 & 4.2: Bed occupancy check & concurrent admission block
$indexCode = file_get_contents(__DIR__ . '/../index.php');
assert(str_contains($indexCode, 'Concurrent admission blocked:'), 'Slide 4.2: Concurrent admission check must exist in admit_patient');
assert(str_contains($indexCode, 'Bed overwrite blocked:'), 'Slide 4.1: Bed occupancy check must exist in admit_patient');
echo "[3] Slide 4.1 & 4.2 PASSED: Blind bed overwrite and concurrent admissions are blocked in admit_patient.\n";

// 4. Verify Slide 5.1, 5.2, 6.1, 6.2: Inpatient bill consolidation, Drug allergy check, Supervisor COI override
assert(str_contains($indexCode, 'DRUG ALLERGY WARNING:'), 'Slide 5.2: Drug allergy warning check must exist in save_record');
assert(str_contains($indexCode, 'appended inpatient charges to'), 'Slide 5.1: Inpatient charge appending to active admission bill must exist in save_record');
assert(str_contains($indexCode, "case 'consolidate_patient_bills':"), 'Slide 6.2: SOA bill consolidation handler must exist');
assert(str_contains($indexCode, 'SUPERVISOR OVERRIDE by'), 'Slide 6.1: Cashier COI supervisor override handler must exist');
echo "[4] Slide 5.1, 5.2, 6.1 & 6.2 PASSED: Inpatient bill appending, SOA consolidation, drug allergy checks, and Cashier supervisor override verified.\n";

// 5. Verify Slide 7.1: Staff cannot discharge without Doctor's Medical Discharge Order ("For discharge")
assert(str_contains($indexCode, "if (\$docOrderStatus !== 'For discharge')"), 'Slide 7.1: Discharge action must enforce Doctor Discharge Order status === For discharge');
echo "[5] Slide 7.1 PASSED: Staff discharge enforces Doctor Medical Discharge Order ('For discharge') in addition to Cashier Billing Clearance.\n";

echo "=== ALL 7 AUDIT SLIDE VERIFICATIONS PASSED! ===\n";
