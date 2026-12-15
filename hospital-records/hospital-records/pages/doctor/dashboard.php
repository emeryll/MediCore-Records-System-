<?php
declare(strict_types=1);

$docName     = current_user_name('Doctor');
$docParts    = preg_split('/\s+/', trim(preg_replace('/^Dr\.?\s*/i', '', $docName))) ?: [];
$docShort    = 'Dr. ' . ($docParts ? end($docParts) : $docName);

$allAppts    = $state['appointments'] ?? [];
$visits      = array_slice($allAppts, 0, 8);
$total       = count($allAppts);

$classifyStatus = static function (string $raw): string {
    $s = strtolower(trim($raw));
    if (in_array($s, ['completed', 'done'], true)) {
        return 'done';
    }
    if (in_array($s, ['in consultation', 'in progress'], true)) {
        return 'active';
    }
    return 'scheduled';
};

$doneCount   = 0;
$activeCount = 0;
$waitCount   = 0;
foreach ($allAppts as $a) {
    $cat = $classifyStatus((string) ($a[3] ?? 'Scheduled'));
    if ($cat === 'done') {
        $doneCount++;
    } elseif ($cat === 'active') {
        $activeCount++;
    } else {
        $waitCount++;
    }
}

$myAdmissions = $state['admissions'] ?? [];
$forDischarge = array_values(array_filter($myAdmissions, static fn ($a) => ($a[6] ?? 'Admitted') === 'For discharge'));
$pendingLabs  = count(array_filter($state['lab_results'] ?? [], static fn ($r) => ($r[3] ?? '') === 'Pending'));

// Build normalized visit rows for the timeline + interactive focus card
$visitRows = [];
$defaultSelectedIdx = 0;
foreach ($visits as $i => $v) {
    $ptRec  = find_patient_record($state, (string) ($v[1] ?? '')) ?: find_patient_record($state, (string) ($v[8] ?? ''));
    $isProv = $ptRec ? is_provisional_patient($ptRec) : str_starts_with((string) ($v[8] ?? ''), 'PROV-');
    $ptDisp = ($ptRec && !empty($ptRec[0])) ? (string) $ptRec[0] : (string) ($v[1] ?? 'Patient');
    $cat    = $classifyStatus((string) ($v[3] ?? 'Scheduled'));
    if ($cat === 'active' && $defaultSelectedIdx === 0) {
        $defaultSelectedIdx = $i;
    }

    $visitRows[] = [
        'idx'          => $i,
        'time'         => (string) ($v[0] ?? '09:00'),
        'name'         => $ptDisp,
        'initials'     => initials($ptDisp, 3),
        'visit_type'   => (string) ($v[2] ?? 'Consultation'),
        'status_raw'   => (string) ($v[3] ?? 'Scheduled'),
        'status_cat'   => $cat,
        'reason'       => trim((string) ($v[4] ?? '')) ?: 'General consultation',
        'date'         => (string) ($v[7] ?? date('M d, Y')),
        'is_prov'      => $isProv,
        'consult_url'  => url(['page' => 'my-appointments', 'detail' => 'new-record', 'patient' => $ptDisp]),
        'history_url'  => url(['page' => 'my-appointments', 'detail' => 'history', 'patient' => $ptDisp]),
    ];
}

$focusRow = $visitRows[$defaultSelectedIdx] ?? ($visitRows[0] ?? null);

// Primary inpatient for the "On the ward" card
$primaryAdm = $myAdmissions[0] ?? null;
$admDays    = 1;
if ($primaryAdm && !empty($primaryAdm[3])) {
    $aTs = strtotime((string) $primaryAdm[3]);
    if ($aTs !== false && $aTs > 0) {
        $admDays = max(1, (int) floor((time() - $aTs) / 86400));
    }
}
?>

<div class="doc-dash">
    <!-- Greeting Header -->
    <div class="doc-greet-row">
        <div class="doc-greet-copy">
            <div class="doc-eyebrow"><?= e(strtoupper(date('l · j F Y'))) ?></div>
            <h1 class="doc-greet-title"><span>Good day,</span> <?= e($docShort) ?>.</h1>
            <p class="doc-greet-sub">A clinical overview of today's appointments and your admitted inpatients.</p>
        </div>
        <div class="doc-greet-actions">
            <a class="doc-ghost-pill" href="<?= e(url(['page' => 'schedule'])) ?>">
                <?= icon('calendar', 17) ?>
                <span>My Schedule</span>
            </a>
            <a class="doc-ghost-pill" href="<?= e(url(['page' => 'doctor-admissions'])) ?>">
                <?= icon('bed', 17) ?>
                <span>Inpatient Admissions</span>
            </a>
        </div>
    </div>

    <!-- At a Glance Row -->
    <section class="doc-glance" aria-label="Today at a glance">
        <div class="doc-hero-card">
            <div class="doc-hero-eyebrow">
                <?= icon('calendar', 17) ?>
                <span>Today's appointments</span>
            </div>
            <div class="doc-hero-metric">
                <strong><?= (int) $total ?></strong>
                <span>patients on today's sheet</span>
            </div>
            <div class="doc-hero-bar" aria-hidden="true">
                <?php if ($total > 0): ?>
                    <?php if ($doneCount > 0): ?><div class="seg-done" style="flex:<?= $doneCount ?> 1 0;"></div><?php endif; ?>
                    <?php if ($activeCount > 0): ?><div class="seg-active" style="flex:<?= $activeCount ?> 1 0;"></div><?php endif; ?>
                    <?php if ($waitCount > 0): ?><div class="seg-wait" style="flex:<?= $waitCount ?> 1 0;"></div><?php endif; ?>
                <?php else: ?>
                    <div class="seg-wait" style="flex:1 1 0;"></div>
                <?php endif; ?>
            </div>
            <div class="doc-hero-legend">
                <span><i class="dot-done"></i><?= $doneCount ?> completed</span>
                <span><i class="dot-active"></i><?= $activeCount ?> in consultation</span>
                <span><i class="dot-wait"></i><?= $waitCount ?> waiting</span>
            </div>
        </div>

        <div class="doc-summary-card">
            <div class="doc-sum-col">
                <div class="doc-sum-label"><?= icon('bed', 16) ?><span>Admitted patients</span></div>
                <div class="doc-sum-val"><?= count($myAdmissions) ?></div>
                <div class="doc-sum-sub">Currently under inpatient care</div>
            </div>
            <div class="doc-sum-col">
                <div class="doc-sum-label"><?= icon('check', 16) ?><span>Ready for discharge</span></div>
                <div class="doc-sum-val<?= count($forDischarge) > 0 ? ' is-highlight' : '' ?>"><?= count($forDischarge) ?></div>
                <div class="doc-sum-sub">Marked for discharge</div>
            </div>
            <div class="doc-sum-col">
                <div class="doc-sum-label"><?= icon('flask', 16) ?><span>Pending lab orders</span></div>
                <div class="doc-sum-val<?= $pendingLabs > 0 ? ' is-highlight' : '' ?>"><?= $pendingLabs ?></div>
                <div class="doc-sum-sub">Awaiting results</div>
            </div>
        </div>
    </section>

    <!-- Day Sheet + Right Side Column -->
    <div class="doc-workspace">
        <section class="doc-daysheet" aria-label="Today's appointment timeline">
            <div class="doc-card-head">
                <div>
                    <h2>Day sheet</h2>
                    <p>Appointment timeline · <?= e(date('l, F j, Y')) ?></p>
                </div>
                <a class="doc-textlink" href="<?= e(url(['page' => 'my-appointments'])) ?>">All appointments &rarr;</a>
            </div>

            <div class="doc-filter-tabs" role="group" aria-label="Filter appointments">
                <button type="button" class="doc-tab is-on" data-doc-filter="all" aria-pressed="true">All <span><?= count($visitRows) ?></span></button>
                <button type="button" class="doc-tab" data-doc-filter="scheduled" aria-pressed="false">Waiting <span><?= count(array_filter($visitRows, static fn ($r) => $r['status_cat'] === 'scheduled')) ?></span></button>
                <button type="button" class="doc-tab" data-doc-filter="active" aria-pressed="false">In consultation <span><?= count(array_filter($visitRows, static fn ($r) => $r['status_cat'] === 'active')) ?></span></button>
                <button type="button" class="doc-tab" data-doc-filter="done" aria-pressed="false">Completed <span><?= count(array_filter($visitRows, static fn ($r) => $r['status_cat'] === 'done')) ?></span></button>
            </div>

            <div class="doc-tl-list" id="doc-tl-list">
                <?php foreach ($visitRows as $rIdx => $vr):
                    $isSel   = ($focusRow && $focusRow['idx'] === $vr['idx']);
                    $tintIdx = $rIdx % 4;
                    $stLabel = $vr['status_cat'] === 'active' ? 'In consultation' : ($vr['status_cat'] === 'done' ? 'Completed' : $vr['status_raw']);
                ?>
                    <div class="doc-tl-row status-<?= e($vr['status_cat']) ?><?= $isSel ? ' is-selected' : '' ?>"
                         data-status="<?= e($vr['status_cat']) ?>"
                         data-name="<?= e($vr['name']) ?>"
                         data-time="<?= e($vr['time']) ?>"
                         data-date="<?= e($vr['date']) ?>"
                         data-type="<?= e($vr['visit_type']) ?>"
                         data-reason="<?= e($vr['reason']) ?>"
                         data-status-label="<?= e($stLabel) ?>"
                         data-consult-url="<?= e($vr['consult_url']) ?>"
                         data-history-url="<?= e($vr['history_url']) ?>"
                         data-is-prov="<?= $vr['is_prov'] ? '1' : '0' ?>">
                        <div class="doc-tl-time"><?= e($vr['time']) ?></div>
                        <div class="doc-tl-rail" aria-hidden="true">
                            <span class="doc-tl-line"></span>
                            <span class="doc-tl-dot"></span>
                        </div>
                        <div class="doc-tl-card-wrap">
                            <div class="doc-tl-card">
                                <button type="button" class="doc-tl-select" data-select-visit>
                                    <span class="doc-av tint-<?= $tintIdx ?>"><?= e($vr['initials']) ?></span>
                                    <span class="doc-tl-person">
                                        <strong><?= e($vr['name']) ?></strong>
                                        <small><?= e($vr['visit_type']) ?> · <?= e($vr['reason']) ?></small>
                                    </span>
                                </button>
                                <span class="doc-chip chip-<?= e($vr['status_cat']) ?>">
                                    <i></i><?= e($stLabel) ?>
                                </span>
                                <div class="doc-tl-act">
                                    <?php if ($vr['status_cat'] === 'done'): ?>
                                        <a class="doc-act-btn act-outline" href="<?= e($vr['history_url']) ?>">View summary</a>
                                    <?php elseif ($vr['status_cat'] === 'active'): ?>
                                        <a class="doc-act-btn act-accent" href="<?= e($vr['consult_url']) ?>">Resume</a>
                                    <?php elseif ($vr['is_prov']): ?>
                                        <span class="muted" style="font-size:11.5px;">Awaiting Check-in</span>
                                    <?php else: ?>
                                        <?= post_button('Start consultation', 'start_consultation', ['patient' => $vr['name']], ['class' => 'doc-act-btn act-navy']) ?>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
                <div class="doc-tl-empty" id="doc-tl-empty" style="<?= $visitRows ? 'display:none;' : '' ?>">
                    Nothing in this view right now.
                </div>
            </div>
        </section>

        <!-- Right Side Column: Selected Visit Focus + On the Ward -->
        <div class="doc-side-col">
            <?php if ($focusRow):
                $fCat     = $focusRow['status_cat'];
                $fEyebrow = $fCat === 'active' ? 'Now seeing' : ($fCat === 'done' ? 'Completed visit' : 'Scheduled visit');
                $fStLabel = $fCat === 'active' ? 'In consultation' : ($fCat === 'done' ? 'Completed' : $focusRow['status_raw']);
            ?>
                <section class="doc-focus-card" id="doc-focus-card" aria-label="Selected visit">
                    <div class="doc-focus-top">
                        <span class="doc-focus-eyebrow" id="doc-focus-eyebrow"><?= e($fEyebrow) ?></span>
                        <span class="doc-focus-chip chip-<?= e($fCat) ?>" id="doc-focus-chip">
                            <i></i><span id="doc-focus-status"><?= e($fStLabel) ?></span>
                        </span>
                    </div>
                    <h2 class="doc-focus-name" id="doc-focus-name"><?= e($focusRow['name']) ?></h2>
                    <div class="doc-focus-when" id="doc-focus-when"><?= e($focusRow['time']) ?> · <?= e($focusRow['date']) ?></div>

                    <div class="doc-focus-box">
                        <div><span>Visit type</span><strong id="doc-focus-type"><?= e($focusRow['visit_type']) ?></strong></div>
                        <div><span>Reason</span><strong id="doc-focus-reason"><?= e($focusRow['reason']) ?></strong></div>
                        <div><span>Slot</span><strong id="doc-focus-slot"><?= e($focusRow['time']) ?></strong></div>
                    </div>

                    <div class="doc-focus-actions">
                        <a class="doc-focus-primary" id="doc-focus-primary" href="<?= e($fCat === 'done' ? $focusRow['history_url'] : $focusRow['consult_url']) ?>">
                            <?= $fCat === 'active' ? 'Resume consultation' : ($fCat === 'done' ? 'View summary' : 'Start consultation') ?>
                        </a>
                        <a class="doc-focus-secondary" id="doc-focus-record" href="<?= e($focusRow['history_url']) ?>">Patient record</a>
                    </div>
                </section>
            <?php else: ?>
                <section class="doc-focus-card" aria-label="No visit selected">
                    <div class="doc-focus-top">
                        <span class="doc-focus-eyebrow">Today's queue</span>
                    </div>
                    <h2 class="doc-focus-name">No visits scheduled</h2>
                    <div class="doc-focus-when"><?= e(date('l, F j, Y')) ?></div>
                    <div class="doc-focus-actions" style="margin-top:20px;">
                        <a class="doc-focus-primary" href="<?= e(url(['page' => 'my-appointments'])) ?>">View all appointments</a>
                    </div>
                </section>
            <?php endif; ?>

            <!-- On the Ward Card -->
            <section class="doc-ward-card" aria-label="Admitted inpatients">
                <div class="doc-card-head">
                    <h2>On the ward</h2>
                    <a class="doc-textlink" href="<?= e(url(['page' => 'doctor-admissions'])) ?>">Manage admissions &rarr;</a>
                </div>
                <p class="doc-ward-sub">Patients currently admitted under your care</p>

                <?php if ($primaryAdm):
                    $aName = (string) ($primaryAdm[0] ?? 'Patient');
                    $aRoom = (string) ($primaryAdm[1] ?? 'Room —');
                    $aWard = (string) ($primaryAdm[2] ?? 'General Ward');
                    $aDate = (string) ($primaryAdm[3] ?? date('M d, Y'));
                    $aNote = (string) ($primaryAdm[5] ?? 'Under observation');
                    $aStat = (string) ($primaryAdm[6] ?? 'Admitted');
                    $isReady = ($aStat === 'For discharge');
                ?>
                    <div class="doc-ward-patient">
                        <div class="doc-ward-person">
                            <span class="doc-ward-av"><?= e(initials($aName, 3)) ?></span>
                            <div>
                                <strong><?= e($aName) ?></strong>
                                <span><?= e($aRoom) ?> · <?= e($aWard) ?></span>
                            </div>
                        </div>
                        <div class="doc-ward-stats">
                            <div class="doc-ward-days">
                                <strong><?= $admDays ?></strong>
                                <span>days in ward<br>since <?= e($aDate) ?></span>
                            </div>
                            <span class="doc-ward-chip<?= $isReady ? ' is-ready' : '' ?>">
                                <i></i><?= e($aStat) ?>
                            </span>
                        </div>
                        <div class="doc-ward-note"><?= e($aNote) ?></div>
                    </div>

                    <div class="doc-ward-actions">
                        <a class="doc-ward-primary" href="<?= e(url(['page' => 'doctor-admissions', 'patient' => $aName])) ?>">
                            <?= $isReady ? 'Review discharge order' : 'Manage inpatient care' ?>
                        </a>
                        <a class="doc-ward-secondary" href="<?= e(url(['page' => 'patients', 'detail' => 'history', 'patient' => $aName])) ?>">Open</a>
                    </div>
                    <?php if (count($myAdmissions) > 1): ?>
                        <div class="doc-ward-more">+ <?= count($myAdmissions) - 1 ?> more admitted patient<?= count($myAdmissions) > 2 ? 's' : '' ?></div>
                    <?php endif; ?>
                <?php else: ?>
                    <div class="doc-ward-patient" style="text-align:center; padding:26px 18px; color:var(--gray-500);">
                        <strong>No active inpatient admissions</strong>
                        <p style="margin:4px 0 0; font-size:12.5px;">Patients admitted under your care will appear here.</p>
                    </div>
                <?php endif; ?>
            </section>
        </div>
    </div>

    <footer class="doc-dash-footer">
        <?= icon('shield', 15) ?>
        <span>West Metro Medical Center · Veterans Ave. Ext., Zamboanga City · Data Privacy Act compliant</span>
        <span aria-hidden="true">·</span>
        <span>WMMC Records System</span>
    </footer>
</div>

<script>
(function () {
    var tabs = document.querySelectorAll('.doc-filter-tabs .doc-tab');
    var rows = document.querySelectorAll('#doc-tl-list .doc-tl-row');
    var emptyEl = document.getElementById('doc-tl-empty');

    function applyFilter(key) {
        var visible = 0;
        rows.forEach(function (row) {
            var match = (key === 'all' || row.getAttribute('data-status') === key);
            row.style.display = match ? '' : 'none';
            if (match) visible++;
        });
        if (emptyEl) emptyEl.style.display = visible === 0 ? '' : 'none';
    }

    tabs.forEach(function (btn) {
        btn.addEventListener('click', function () {
            tabs.forEach(function (b) {
                b.classList.remove('is-on');
                b.setAttribute('aria-pressed', 'false');
            });
            btn.classList.add('is-on');
            btn.setAttribute('aria-pressed', 'true');
            applyFilter(btn.getAttribute('data-doc-filter') || 'all');
        });
    });

    // Interactive Focus Card selection
    var fEyebrow = document.getElementById('doc-focus-eyebrow');
    var fChip    = document.getElementById('doc-focus-chip');
    var fStatus  = document.getElementById('doc-focus-status');
    var fName    = document.getElementById('doc-focus-name');
    var fWhen    = document.getElementById('doc-focus-when');
    var fType    = document.getElementById('doc-focus-type');
    var fReason  = document.getElementById('doc-focus-reason');
    var fSlot    = document.getElementById('doc-focus-slot');
    var fPrimary = document.getElementById('doc-focus-primary');
    var fRecord  = document.getElementById('doc-focus-record');

    rows.forEach(function (row) {
        var selBtn = row.querySelector('[data-select-visit]');
        if (!selBtn) return;
        selBtn.addEventListener('click', function () {
            rows.forEach(function (r) { r.classList.remove('is-selected'); });
            row.classList.add('is-selected');

            var cat = row.getAttribute('data-status') || 'scheduled';
            var eyebrow = cat === 'active' ? 'Now seeing' : (cat === 'done' ? 'Completed visit' : 'Scheduled visit');
            var primaryLabel = cat === 'active' ? 'Resume consultation' : (cat === 'done' ? 'View summary' : 'Start consultation');

            if (fEyebrow) fEyebrow.textContent = eyebrow;
            if (fChip) fChip.className = 'doc-focus-chip chip-' + cat;
            if (fStatus) fStatus.textContent = row.getAttribute('data-status-label') || 'Scheduled';
            if (fName) fName.textContent = row.getAttribute('data-name') || '';
            if (fWhen) fWhen.textContent = (row.getAttribute('data-time') || '') + ' · ' + (row.getAttribute('data-date') || '');
            if (fType) fType.textContent = row.getAttribute('data-type') || 'Consultation';
            if (fReason) fReason.textContent = row.getAttribute('data-reason') || 'General consultation';
            if (fSlot) fSlot.textContent = row.getAttribute('data-time') || '';
            if (fPrimary) {
                fPrimary.textContent = primaryLabel;
                fPrimary.href = cat === 'done' ? (row.getAttribute('data-history-url') || '#') : (row.getAttribute('data-consult-url') || '#');
            }
            if (fRecord) fRecord.href = row.getAttribute('data-history-url') || '#';
        });
    });
})();
</script>
