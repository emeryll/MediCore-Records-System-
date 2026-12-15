<?php
declare(strict_types=1);

$staffName  = current_user_name('Staff');
$sParts     = preg_split('/\s+/', trim($staffName)) ?: [];
$staffShort = $sParts ? $sParts[0] : 'Front Desk';

$allAppts   = $state['appointments'] ?? [];
$visits     = array_slice($allAppts, 0, 8);
$totalAppts = count($allAppts);

$classifyStaffAppt = static function (string $raw): string {
    $s = strtolower(trim($raw));
    if (in_array($s, ['completed', 'done'], true)) {
        return 'done';
    }
    if (in_array($s, ['checked-in', 'checked in', 'in consultation', 'in progress'], true)) {
        return 'active';
    }
    return 'scheduled';
};

$doneCount   = 0;
$activeCount = 0;
$waitCount   = 0;
foreach ($allAppts as $a) {
    $cat = $classifyStaffAppt((string) ($a[3] ?? 'Scheduled'));
    if ($cat === 'done') {
        $doneCount++;
    } elseif ($cat === 'active') {
        $activeCount++;
    } else {
        $waitCount++;
    }
}

$beds       = $state['beds'] ?? [];
$activeBeds = array_values(array_filter($beds, static fn ($b) => !empty($b['active'])));
$vacantBeds = count(array_filter($activeBeds, static fn ($b) => ($b['status'] ?? '') === 'Vacant'));
$occBeds    = count(array_filter($activeBeds, static fn ($b) => ($b['status'] ?? '') === 'Occupied'));
$totalBeds  = count($activeBeds);
$provCount  = count(array_filter($state['patients'] ?? [], static fn ($p) => is_provisional_patient($p)));

$visitRows = [];
$defaultIdx = 0;
foreach ($visits as $i => $a) {
    $ptRec  = find_patient_record($state, (string) ($a[1] ?? '')) ?: find_patient_record($state, (string) ($a[8] ?? ''));
    $isProv = $ptRec ? is_provisional_patient($ptRec) : str_starts_with((string) ($a[8] ?? ''), 'PROV-');
    $ptDisp = ($ptRec && !empty($ptRec[0])) ? (string) $ptRec[0] : (string) ($a[1] ?? 'Patient');
    $mrnLbl = $ptRec ? patient_mrn_display($ptRec) : format_mrn($a[8] ?? '');
    $cat    = $classifyStaffAppt((string) ($a[3] ?? 'Scheduled'));
    if ($cat === 'scheduled' && $defaultIdx === 0) {
        $defaultIdx = $i;
    }

    $visitRows[] = [
        'idx'          => $i,
        'time'         => (string) ($a[0] ?? '09:00'),
        'name'         => $ptDisp,
        'initials'     => initials($ptDisp, 3),
        'mrn'          => $mrnLbl,
        'doctor'       => (string) ($a[5] ?? 'Attending Physician'),
        'dept'         => (string) ($a[6] ?? 'General Medicine'),
        'visit_type'   => (string) ($a[2] ?? 'Consultation'),
        'status_raw'   => (string) ($a[3] ?? 'Scheduled'),
        'status_cat'   => $cat,
        'reason'       => trim((string) ($a[4] ?? '')) ?: 'General consultation',
        'date'         => (string) ($a[7] ?? date('M d, Y')),
        'is_prov'      => $isProv,
        'details_url'  => url(['page' => 'appointments', 'view' => 'List', 'modal' => 'Appointment details', 'appt' => $i]),
        'profile_url'  => url(['page' => 'patients', 'detail' => 'profile', 'patient' => $ptDisp]),
        'complete_url' => url(['page' => 'appointments', 'view' => 'List', 'modal' => 'Complete registration', 'patient' => $ptDisp, 'checkin_appt' => $i]),
    ];
}
$focusRow = $visitRows[$defaultIdx] ?? ($visitRows[0] ?? null);
?>

<div class="doc-dash">
    <!-- Greeting Header -->
    <div class="doc-greet-row">
        <div class="doc-greet-copy">
            <div class="doc-eyebrow"><?= e(strtoupper(date('l · j F Y'))) ?></div>
            <h1 class="doc-greet-title"><span>Good day,</span> <?= e($staffShort) ?>.</h1>
            <p class="doc-greet-sub">Front desk overview of patient flow, appointment check-ins, and hospital bed availability.</p>
        </div>
        <div class="doc-greet-actions">
            <a class="doc-ghost-pill" href="<?= e(url(['page' => 'patients', 'modal' => 'Register patient'])) ?>">
                <?= icon('patient', 17) ?>
                <span>Register patient</span>
            </a>
            <a class="doc-ghost-pill" style="background:var(--navy-900); color:#fff; border-color:var(--navy-900);" href="<?= e(url(['page' => 'book', 'step' => 1])) ?>">
                <?= icon('calendar', 17) ?>
                <span>Book appointment</span>
            </a>
        </div>
    </div>

    <!-- At a Glance Row -->
    <section class="doc-glance" aria-label="Front desk summary">
        <div class="doc-hero-card">
            <div class="doc-hero-eyebrow">
                <?= icon('calendar', 17) ?>
                <span>Today's appointments</span>
            </div>
            <div class="doc-hero-metric">
                <strong><?= $totalAppts ?></strong>
                <span>patients on today's queue</span>
            </div>
            <div class="doc-hero-bar" aria-hidden="true">
                <?php if ($totalAppts > 0): ?>
                    <?php if ($doneCount > 0): ?><div class="seg-done" style="flex:<?= $doneCount ?> 1 0;"></div><?php endif; ?>
                    <?php if ($activeCount > 0): ?><div class="seg-active" style="flex:<?= $activeCount ?> 1 0;"></div><?php endif; ?>
                    <?php if ($waitCount > 0): ?><div class="seg-wait" style="flex:<?= $waitCount ?> 1 0;"></div><?php endif; ?>
                <?php else: ?>
                    <div class="seg-wait" style="flex:1 1 0;"></div>
                <?php endif; ?>
            </div>
            <div class="doc-hero-legend">
                <span><i class="dot-done"></i><?= $doneCount ?> completed</span>
                <span><i class="dot-active"></i><?= $activeCount ?> checked in / active</span>
                <span><i class="dot-wait"></i><?= $waitCount ?> scheduled</span>
            </div>
        </div>

        <div class="doc-summary-card">
            <div class="doc-sum-col">
                <div class="doc-sum-label"><?= icon('clipboard', 16) ?><span>Current admissions</span></div>
                <div class="doc-sum-val"><?= count($state['admissions'] ?? []) ?></div>
                <div class="doc-sum-sub">Active inpatients in wards</div>
            </div>
            <div class="doc-sum-col">
                <div class="doc-sum-label"><?= icon('bed', 16) ?><span>Available beds</span></div>
                <div class="doc-sum-val is-highlight"><?= $vacantBeds ?></div>
                <div class="doc-sum-sub"><?= $totalBeds ?> total active beds</div>
            </div>
            <div class="doc-sum-col">
                <div class="doc-sum-label"><?= icon('patient', 16) ?><span>Total patients</span></div>
                <div class="doc-sum-val"><?= count($state['patients'] ?? []) ?></div>
                <div class="doc-sum-sub"><?= $provCount ?> provisional awaiting check-in</div>
            </div>
        </div>
    </section>

    <!-- Main 2-Column Workspace -->
    <div class="doc-workspace">
        <section class="doc-daysheet" aria-label="Check-in queue">
            <div class="doc-card-head">
                <div>
                    <h2>Check-in queue</h2>
                    <p>Arriving appointments &amp; provisional registrations · <?= e(date('l, F j, Y')) ?></p>
                </div>
                <a class="doc-textlink" href="<?= e(url(['page' => 'appointments', 'view' => 'List'])) ?>">All appointments &rarr;</a>
            </div>

            <div class="doc-filter-tabs" role="group" aria-label="Filter appointments">
                <button type="button" class="doc-tab is-on" data-staff-filter="all" aria-pressed="true">All <span><?= count($visitRows) ?></span></button>
                <button type="button" class="doc-tab" data-staff-filter="scheduled" aria-pressed="false">Scheduled <span><?= count(array_filter($visitRows, static fn ($r) => $r['status_cat'] === 'scheduled')) ?></span></button>
                <button type="button" class="doc-tab" data-staff-filter="active" aria-pressed="false">Active <span><?= count(array_filter($visitRows, static fn ($r) => $r['status_cat'] === 'active')) ?></span></button>
                <button type="button" class="doc-tab" data-staff-filter="done" aria-pressed="false">Completed <span><?= count(array_filter($visitRows, static fn ($r) => $r['status_cat'] === 'done')) ?></span></button>
            </div>

            <div class="doc-tl-list" id="staff-tl-list">
                <?php foreach ($visitRows as $rIdx => $vr):
                    $isSel   = ($focusRow && $focusRow['idx'] === $vr['idx']);
                    $tintIdx = $rIdx % 4;
                ?>
                    <div class="doc-tl-row status-<?= e($vr['status_cat']) ?><?= $isSel ? ' is-selected' : '' ?>"
                         data-status="<?= e($vr['status_cat']) ?>"
                         data-name="<?= e($vr['name']) ?>"
                         data-mrn="<?= e($vr['mrn']) ?>"
                         data-time="<?= e($vr['time']) ?>"
                         data-date="<?= e($vr['date']) ?>"
                         data-doctor="<?= e($vr['doctor']) ?>"
                         data-dept="<?= e($vr['dept']) ?>"
                         data-type="<?= e($vr['visit_type']) ?>"
                         data-status-label="<?= e($vr['status_raw']) ?>"
                         data-details-url="<?= e($vr['details_url']) ?>"
                         data-profile-url="<?= e($vr['profile_url']) ?>">
                        <div class="doc-tl-time"><?= e($vr['time']) ?></div>
                        <div class="doc-tl-rail" aria-hidden="true">
                            <span class="doc-tl-line"></span>
                            <span class="doc-tl-dot"></span>
                        </div>
                        <div class="doc-tl-card-wrap">
                            <div class="doc-tl-card">
                                <button type="button" class="doc-tl-select" data-staff-select>
                                    <span class="doc-av tint-<?= $tintIdx ?>"><?= e($vr['initials']) ?></span>
                                    <span class="doc-tl-person">
                                        <strong><?= e($vr['name']) ?></strong>
                                        <small><?= e($vr['mrn'] !== '' ? $vr['mrn'] . ' · ' : '') ?><?= e($vr['doctor']) ?></small>
                                    </span>
                                </button>
                                <span class="doc-chip chip-<?= e($vr['status_cat']) ?>">
                                    <i></i><?= e($vr['status_raw']) ?>
                                </span>
                                <div class="doc-tl-act" style="display:inline-flex; gap:6px; align-items:center;">
                                    <?php if (in_array($vr['status_raw'], ['Scheduled', 'Confirmed', 'Upcoming', 'Waiting'], true)): ?>
                                        <?php if ($vr['is_prov']): ?>
                                            <a class="doc-act-btn act-navy" style="min-width:130px;" href="<?= e($vr['complete_url']) ?>">Complete &amp; Check In</a>
                                        <?php else: ?>
                                            <?= post_button('Check In', 'checkin_appointment', ['idx' => (string) $vr['idx']], ['class' => 'doc-act-btn act-navy', 'confirm_msg' => 'Check in ' . $vr['name'] . ' for their appointment?']) ?>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <a class="doc-act-btn act-outline" style="min-width:110px;" href="<?= e($vr['details_url']) ?>">Details</a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
                <div class="doc-tl-empty" id="staff-tl-empty" style="<?= $visitRows ? 'display:none;' : '' ?>">
                    No appointments in this view.
                </div>
            </div>
        </section>

        <!-- Right Side Column: Selected Visit Focus + Bed Availability -->
        <div class="doc-side-col">
            <?php if ($focusRow): ?>
                <section class="doc-focus-card" aria-label="Selected appointment">
                    <div class="doc-focus-top">
                        <span class="doc-focus-eyebrow">Front desk focus</span>
                        <span class="doc-focus-chip chip-<?= e($focusRow['status_cat']) ?>" id="sf-chip">
                            <i></i><span id="sf-status"><?= e($focusRow['status_raw']) ?></span>
                        </span>
                    </div>
                    <h2 class="doc-focus-name" id="sf-name"><?= e($focusRow['name']) ?></h2>
                    <div class="doc-focus-when" id="sf-when"><?= e($focusRow['time']) ?> · <?= e($focusRow['date']) ?><?= $focusRow['mrn'] !== '' ? ' · ' . e($focusRow['mrn']) : '' ?></div>

                    <div class="doc-focus-box">
                        <div><span>Doctor</span><strong id="sf-doctor"><?= e($focusRow['doctor']) ?></strong></div>
                        <div><span>Department</span><strong id="sf-dept"><?= e($focusRow['dept']) ?></strong></div>
                        <div><span>Visit type</span><strong id="sf-type"><?= e($focusRow['visit_type']) ?></strong></div>
                    </div>

                    <div class="doc-focus-actions">
                        <a class="doc-focus-primary" id="sf-details" href="<?= e($focusRow['details_url']) ?>">Appointment details</a>
                        <a class="doc-focus-secondary" id="sf-profile" href="<?= e($focusRow['profile_url']) ?>">Patient profile</a>
                    </div>
                </section>
            <?php endif; ?>

            <section class="doc-ward-card" aria-label="Hospital bed availability">
                <div class="doc-card-head">
                    <h2>Ward &amp; beds</h2>
                    <a class="doc-textlink" href="<?= e(url(['page' => 'staff-rooms'])) ?>">Manage rooms &rarr;</a>
                </div>
                <p class="doc-ward-sub">Live hospital bed occupancy across all wards</p>

                <div class="doc-ward-patient">
                    <div class="doc-ward-stats">
                        <div class="doc-ward-days">
                            <strong><?= $vacantBeds ?></strong>
                            <span>vacant beds<br>out of <?= $totalBeds ?> active</span>
                        </div>
                        <span class="doc-ward-chip">
                            <i></i><?= $occBeds ?> occupied
                        </span>
                    </div>
                    <div class="doc-ward-note"><?= count($state['admissions'] ?? []) ?> active inpatient admission(s) · <?= $provCount ?> provisional patient(s)</div>
                </div>

                <div class="doc-ward-actions">
                    <a class="doc-ward-primary" href="<?= e(url(['page' => 'admissions'])) ?>">Manage admissions</a>
                    <a class="doc-ward-secondary" href="<?= e(url(['page' => 'patients'])) ?>">Patients</a>
                </div>
            </section>
        </div>
    </div>

    <footer class="doc-dash-footer">
        <?= icon('shield', 15) ?>
        <span>West Metro Medical Center · Veterans Ave. Ext., Zamboanga City · Data Privacy Act compliant</span>
        <span aria-hidden="true">·</span>
        <span>WMMC Front Desk</span>
    </footer>
</div>

<script>
(function () {
    var tabs = document.querySelectorAll('[data-staff-filter]');
    var rows = document.querySelectorAll('#staff-tl-list .doc-tl-row');
    var emptyEl = document.getElementById('staff-tl-empty');
    tabs.forEach(function (btn) {
        btn.addEventListener('click', function () {
            tabs.forEach(function (b) { b.classList.remove('is-on'); b.setAttribute('aria-pressed', 'false'); });
            btn.classList.add('is-on');
            btn.setAttribute('aria-pressed', 'true');
            var key = btn.getAttribute('data-staff-filter') || 'all';
            var vis = 0;
            rows.forEach(function (r) {
                var ok = (key === 'all' || r.getAttribute('data-status') === key);
                r.style.display = ok ? '' : 'none';
                if (ok) vis++;
            });
            if (emptyEl) emptyEl.style.display = vis === 0 ? '' : 'none';
        });
    });

    var fChip = document.getElementById('sf-chip');
    var fStat = document.getElementById('sf-status');
    var fName = document.getElementById('sf-name');
    var fWhen = document.getElementById('sf-when');
    var fDoc  = document.getElementById('sf-doctor');
    var fDept = document.getElementById('sf-dept');
    var fType = document.getElementById('sf-type');
    var fDet  = document.getElementById('sf-details');
    var fProf = document.getElementById('sf-profile');

    rows.forEach(function (row) {
        var btn = row.querySelector('[data-staff-select]');
        if (!btn) return;
        btn.addEventListener('click', function () {
            rows.forEach(function (r) { r.classList.remove('is-selected'); });
            row.classList.add('is-selected');
            var cat = row.getAttribute('data-status') || 'scheduled';
            var mrn = row.getAttribute('data-mrn') || '';
            if (fChip) fChip.className = 'doc-focus-chip chip-' + cat;
            if (fStat) fStat.textContent = row.getAttribute('data-status-label') || 'Scheduled';
            if (fName) fName.textContent = row.getAttribute('data-name') || '';
            if (fWhen) fWhen.textContent = (row.getAttribute('data-time') || '') + ' · ' + (row.getAttribute('data-date') || '') + (mrn ? ' · ' + mrn : '');
            if (fDoc) fDoc.textContent = row.getAttribute('data-doctor') || '';
            if (fDept) fDept.textContent = row.getAttribute('data-dept') || '';
            if (fType) fType.textContent = row.getAttribute('data-type') || '';
            if (fDet) fDet.href = row.getAttribute('data-details-url') || '#';
            if (fProf) fProf.href = row.getAttribute('data-profile-url') || '#';
        });
    });
})();
</script>
