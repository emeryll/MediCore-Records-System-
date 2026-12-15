<?php
declare(strict_types=1);

$idInfo    = resolve_patient_identity($state);
$ptName    = $idInfo['name'];
$firstName = explode(' ', trim($ptName))[0] ?: 'Patient';
$mob       = $_GET['mobile'] ?? null;
$myPtId    = $idInfo['id'];
$ptRecord  = $idInfo['record'] ?? find_patient_record($state, $ptName);
$myMrn     = $ptRecord ? patient_mrn_display($ptRecord) : format_mrn($myPtId);

// Collect all appointments for this patient & find the primary active/upcoming one
$myAppts     = [];
$nextAppt    = null;
$nextApptIdx = null;
foreach ($state['appointments'] as $idx => $a) {
    if (!matches_patient_identity($idInfo, $a[1] ?? '', $a[8] ?? null)) {
        continue;
    }
    $myAppts[] = ['idx' => $idx, 'row' => $a];
    if ($nextAppt === null && in_array($a[3] ?? '', ['In consultation', 'In progress', 'Checked-in', 'Checked in', 'Scheduled', 'Confirmed', 'Waiting', 'Upcoming'], true)) {
        $nextAppt    = $a;
        $nextApptIdx = $idx;
    }
}

// Collect active prescriptions
$prescriptions = patient_prescriptions($state, $ptName, $myPtId);

// Find unpaid/pending bills for this patient
$unpaidBills        = [];
$totalUnpaidBalance = 0.0;
foreach ($state['bills'] as $bIdx => $b) {
    if (matches_patient_identity($idInfo, $b[0] ?? '', null) && ($b[2] ?? '') !== 'Paid') {
        $norm = normalize_bill_row($b, $bIdx);
        $unpaidBills[] = ['idx' => $bIdx, 'row' => $b, 'norm' => $norm];
        $totalUnpaidBalance += (float) ($norm['balance'] ?? 0);
    }
}

// Find unlinked patients registered with the current user's phone number
$unlinkedPatients = [];
if (!empty($_SESSION['user_id'])) {
    $stmt = db()->prepare('SELECT phone FROM accounts WHERE user_id = :uid LIMIT 1');
    $stmt->execute([':uid' => $_SESSION['user_id']]);
    $currAccPhone = (string) $stmt->fetchColumn();
    if ($currAccPhone !== '') {
        $unlinkedPatients = db_get_unlinked_patients_by_phone($currAccPhone, (string) $_SESSION['user_id']);
    }
}

// Calendar month setup (focus on next appointment's month, or current month)
$apptTs = ($nextAppt && !empty($nextAppt[7]) && strtotime((string) $nextAppt[7]) !== false)
    ? strtotime((string) $nextAppt[7])
    : time();

$calYear       = (int) date('Y', $apptTs);
$calMonth      = (int) date('n', $apptTs);
$calMonthLabel = date('F Y', mktime(0, 0, 0, $calMonth, 1, $calYear));
$firstDow      = (int) date('w', mktime(0, 0, 0, $calMonth, 1, $calYear)); // 0 = Sun
$daysInMonth   = (int) date('t', mktime(0, 0, 0, $calMonth, 1, $calYear));
$todayYmd      = date('Y-m-d');

$apptDaysInMonth = [];
foreach ($myAppts as $entry) {
    $aDate = (string) ($entry['row'][7] ?? '');
    $ts    = $aDate !== '' ? strtotime($aDate) : false;
    if ($ts !== false && (int) date('Y', $ts) === $calYear && (int) date('n', $ts) === $calMonth) {
        $apptDaysInMonth[(int) date('j', $ts)] = true;
    }
}

// Progress step calculation for the appointment ticket
$stepLabels = ['Booked', 'Checked in', 'In consultation', 'Done'];
$activeStep = 0;
if ($nextAppt) {
    $stRaw = strtolower(trim((string) ($nextAppt[3] ?? 'Scheduled')));
    $activeStep = match (true) {
        in_array($stRaw, ['completed', 'done'], true)               => 3,
        in_array($stRaw, ['in consultation', 'in progress'], true)  => 2,
        in_array($stRaw, ['checked-in', 'checked in'], true)        => 1,
        default                                                     => 0,
    };
}

$apptTimeFormatted = '';
if ($nextAppt) {
    $rawTime = trim((string) ($nextAppt[0] ?? ''));
    $tParsed = $rawTime !== '' ? strtotime($rawTime) : false;
    $apptTimeFormatted = $tParsed !== false ? date('g:i A', $tParsed) : $rawTime;
}
?>

<div class="pt-home-wrap">
    <div class="doc-eyebrow" style="margin-bottom:6px;"><?= e(strtoupper(date('l · j F Y'))) ?></div>
    <h1 class="pt-welcome-title"><span>Good day,</span> <?= e($firstName) ?>.</h1>

    <?php if (!empty($unlinkedPatients)): ?>
        <?php foreach ($unlinkedPatients as $unlinked): ?>
            <?php
                $attemptKey  = 'link_attempts_' . $unlinked['patient_id'];
                $attempts    = (int) ($_SESSION[$attemptKey] ?? 0);
                $maskedName  = mask_patient_name($unlinked['full_name']);
                $uDisplayMrn = format_mrn($unlinked['mrn'] ?: $unlinked['patient_id']);
            ?>
            <div class="pt-link-alert" style="background:#eff6ff; border:1px solid #bfdbfe; border-radius:12px; padding:14px 18px; display:flex; align-items:center; justify-content:space-between; gap:14px; margin-bottom:20px; flex-wrap:wrap;" role="alert">
                <div style="display:flex; align-items:center; gap:12px; flex:1; min-width:240px;">
                    <div style="width:38px; height:38px; border-radius:9px; background:#dbeafe; color:#1d4ed8; display:grid; place-items:center; flex:none;">
                        <?= icon('patient', 20) ?>
                    </div>
                    <div>
                        <strong style="color:#1e3a8a; font-size:13.5px; display:block;">Profile Linking Available</strong>
                        <p style="color:#1e40af; font-size:12.5px; margin:2px 0 0;">
                            Another patient record shares your mobile number: <strong><?= e($maskedName) ?></strong> (<?= e($uDisplayMrn) ?>).
                            <?= $attempts >= 3 ? 'Maximum verification attempts reached.' : 'Enter birthdate to link.' ?>
                        </p>
                    </div>
                </div>
                <?php if ($attempts < 3): ?>
                    <form method="post" action="index.php" style="display:flex; align-items:center; gap:8px; flex-wrap:wrap; margin:0;">
                        <input type="hidden" name="action" value="link_patient_profile">
                        <input type="hidden" name="patient_id" value="<?= e($unlinked['patient_id']) ?>">
                        <?= csrf_field() ?>
                        <label for="link_bdate_<?= e($unlinked['patient_id']) ?>" class="sr-only">Birthdate</label>
                        <input type="date" id="link_bdate_<?= e($unlinked['patient_id']) ?>" name="birthdate" class="form-control" style="padding:6px 10px; font-size:12.5px; border-radius:8px; border:1px solid #93c5fd; background:#fff;" required>
                        <button type="submit" class="btn btn-primary btn-sm">Add profile</button>
                    </form>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>

    <!-- Appointment Ticket Hero -->
    <?php if ($nextAppt): ?>
        <section class="pt-ticket" aria-label="Upcoming appointment">
            <div class="pt-ticket-stub">
                <span class="pt-ticket-day-month"><?= e(strtoupper(date('D · M', $apptTs))) ?></span>
                <strong class="pt-ticket-date-num"><?= e(date('j', $apptTs)) ?></strong>
                <span class="pt-ticket-time"><?= e($apptTimeFormatted) ?></span>
            </div>
            <div class="pt-ticket-divider" aria-hidden="true"></div>
            <div class="pt-ticket-body">
                <p class="pt-ticket-meta"><?= e(($nextAppt[6] ?? 'General Medicine') . ' · ' . ($nextAppt[2] ?? 'Consultation')) ?></p>
                <h2 class="pt-ticket-doctor"><?= e($nextAppt[5] ?? 'Attending Physician') ?></h2>
                <p class="pt-ticket-hospital">West Metro Medical Center</p>

                <div class="pt-ticket-steps" role="list" aria-label="Appointment status">
                    <?php foreach ($stepLabels as $sIdx => $sLabel):
                        $sClass = $sIdx < $activeStep ? 'is-done' : ($sIdx === $activeStep ? 'is-active' : '');
                    ?>
                        <div class="pt-step <?= $sClass ?>" role="listitem">
                            <span class="pt-step-bar"></span>
                            <span class="pt-step-label"><?= e($sLabel) ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="pt-ticket-actions">
                    <a class="pt-ticket-btn" href="<?= e(url(['page' => 'appointments', 'mobile' => $mob])) ?>">View appointments</a>
                </div>
            </div>
        </section>
    <?php else: ?>
        <section class="pt-ticket pt-ticket-empty" aria-label="No upcoming appointment">
            <div class="pt-ticket-stub">
                <span class="pt-ticket-day-month"><?= e(strtoupper(date('D · M'))) ?></span>
                <strong class="pt-ticket-date-num"><?= e(date('j')) ?></strong>
                <span class="pt-ticket-time">No visit</span>
            </div>
            <div class="pt-ticket-divider" aria-hidden="true"></div>
            <div class="pt-ticket-body">
                <p class="pt-ticket-meta">West Metro Medical Center · Outpatient Portal</p>
                <h2 class="pt-ticket-doctor">No upcoming appointments</h2>
                <p class="pt-ticket-hospital">Schedule your next consultation with our doctors online.</p>
                <div class="pt-ticket-actions" style="margin-top:18px;">
                    <a class="pt-ticket-btn" href="<?= e(url(['page' => 'book', 'step' => 1, 'mobile' => $mob])) ?>">Book visit</a>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <!-- Lower 2-Column Section: Your health file + Monthly Calendar -->
    <div class="pt-lower-grid">
        <section class="pt-health-file">
            <h2 class="pt-section-heading">Your health file</h2>
            <div class="pt-file-list">
                <a class="pt-file-row" href="<?= e(url(['page' => 'history', 'mobile' => $mob])) ?>">
                    <span class="pt-file-icon"><?= icon('history', 20) ?></span>
                    <span class="pt-file-copy">
                        <strong>Medical history</strong>
                        <small>Past visits and records</small>
                    </span>
                    <span class="pt-file-arrow" aria-hidden="true">&rarr;</span>
                </a>

                <a class="pt-file-row" href="<?= e(url(['page' => 'prescriptions', 'mobile' => $mob])) ?>">
                    <span class="pt-file-icon"><?= icon('pill', 20) ?></span>
                    <span class="pt-file-copy">
                        <strong>Prescriptions</strong>
                        <small><?= $prescriptions ? e(count($prescriptions) . ' active right now') : 'None active right now' ?></small>
                    </span>
                    <span class="pt-file-arrow" aria-hidden="true">&rarr;</span>
                </a>

                <a class="pt-file-row" href="<?= e(url(['page' => 'bills', 'mobile' => $mob])) ?>">
                    <span class="pt-file-icon"><?= icon('card', 20) ?></span>
                    <span class="pt-file-copy">
                        <strong>Bills</strong>
                        <small><?= $unpaidBills ? e(count($unpaidBills) . ' unpaid · ' . format_money($totalUnpaidBalance) . ' due') : 'Your billing statements' ?></small>
                    </span>
                    <span class="pt-file-arrow" aria-hidden="true">&rarr;</span>
                </a>
            </div>
        </section>

        <section class="pt-mini-cal" aria-label="<?= e($calMonthLabel) ?> calendar">
            <h2 class="pt-section-heading pt-cal-heading"><?= e($calMonthLabel) ?></h2>
            <div class="pt-cal-grid">
                <?php foreach (['S', 'M', 'T', 'W', 'T', 'F', 'S'] as $dow): ?>
                    <span class="pt-cal-dow"><?= $dow ?></span>
                <?php endforeach; ?>

                <?php for ($blank = 0; $blank < $firstDow; $blank++): ?>
                    <span class="pt-cal-day is-empty"></span>
                <?php endfor; ?>

                <?php for ($d = 1; $d <= $daysInMonth; $d++):
                    $cellYmd = sprintf('%04d-%02d-%02d', $calYear, $calMonth, $d);
                    $classes = ['pt-cal-day'];
                    if (!empty($apptDaysInMonth[$d])) {
                        $classes[] = 'is-appt';
                    }
                    if ($cellYmd === $todayYmd) {
                        $classes[] = 'is-today';
                    }
                ?>
                    <span class="<?= implode(' ', $classes) ?>"><?= $d ?></span>
                <?php endfor; ?>
            </div>
        </section>
    </div>
</div>
