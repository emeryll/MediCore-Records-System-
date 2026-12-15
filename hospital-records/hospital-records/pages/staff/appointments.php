<?php
declare(strict_types=1);

$view = ($_GET['view'] ?? 'List') === 'Calendar' ? 'Calendar' : 'List';
$cat  = in_array($_GET['cat'] ?? '', ['Scheduled', 'Checked-in', 'In consultation', 'Completed', 'Cancelled'], true)
      ? $_GET['cat'] : 'All';
$q    = trim((string) ($_GET['q'] ?? ''));

$allAppts = $state['appointments'];

$catMap = [
    'All'             => static fn ($s) => true,
    'Scheduled'       => static fn ($s) => in_array($s, ['Scheduled', 'Upcoming', 'Confirmed', 'Waiting'], true),
    'Checked-in'      => static fn ($s) => $s === 'Checked-in',
    'In consultation' => static fn ($s) => in_array($s, ['In consultation', 'In progress'], true),
    'Completed'       => static fn ($s) => $s === 'Completed',
    'Cancelled'       => static fn ($s) => in_array($s, ['Cancelled', 'No-show'], true),
];

$counts = [];
foreach (array_keys($catMap) as $c) {
    $counts[$c] = count(array_filter($allAppts, static fn ($r) => $catMap[$c]($r[3] ?? '')));
}

$deptFilter = (string) ($_GET['dept'] ?? 'All departments');

// Resolve each appointment's department (stored value, else the doctor's department).
$doctorDeptMap = [];
foreach (doctors_data() as $d) {
    $doctorDeptMap[strtolower((string) $d[0])] = (string) $d[1];
}
$apptDept = static function (array $r) use ($doctorDeptMap): string {
    $d = trim((string) ($r[6] ?? ''));
    if ($d === '' || in_array(strtolower($d), ['outpatient', 'inpatient', '—'], true)) {
        $d = $doctorDeptMap[strtolower(trim((string) ($r[5] ?? '')))] ?? 'Unassigned';
    }
    return $d;
};
$deptOptions = ['All departments'];
foreach ($allAppts as $r) {
    $deptOptions[] = $apptDept($r);
}
$deptOptions = array_values(array_unique($deptOptions));
sort($deptOptions);
array_unshift($deptOptions, 'All departments');
$deptOptions = array_values(array_unique($deptOptions));
if (!in_array($deptFilter, $deptOptions, true)) {
    $deptFilter = 'All departments';
}

$filteredEntries = [];
foreach ($allAppts as $idx => $r) {
    if ($catMap[$cat]($r[3] ?? '')
        && ($deptFilter === 'All departments' || $apptDept($r) === $deptFilter)
        && row_matches([$r[0], $r[1], $r[2], $r[4] ?? '', $r[5] ?? '', $r[7] ?? '', $r[8] ?? '', $apptDept($r)], $q)) {
        $filteredEntries[] = ['idx' => $idx, 'row' => $r, 'dept' => $apptDept($r)];
    }
}
// Group by department (alphabetical), keeping original order within each department.
usort($filteredEntries, static fn ($a, $b) => strcmp($a['dept'], $b['dept']) ?: ($a['idx'] <=> $b['idx']));
$deptCounts = [];
foreach ($filteredEntries as $fe) {
    $deptCounts[$fe['dept']] = ($deptCounts[$fe['dept']] ?? 0) + 1;
}
$paged = paginate_rows($filteredEntries, 10, 'p');

// Calendar setup
$week  = (int) ($_GET['week'] ?? 0);
$monTs = strtotime('monday this week ' . ($week >= 0 ? '+' . $week : (string) $week) . ' weeks');
$friTs = strtotime('+4 days', $monTs);
$days  = [];
foreach (['MON', 'TUE', 'WED', 'THU', 'FRI'] as $i => $d) {
    $days[] = [$d, (int) date('j', strtotime('+' . $i . ' days', $monTs))];
}
$rangeLabel = date('F j', $monTs) . ' – ' . date('j, Y', $friTs);

$actions = '<div class="button-pair">'
    . button('Book appointment', ['icon' => 'calendar', 'href' => url(['page' => 'book', 'step' => 1])])
    . '</div>';
?>
<?= page_title(
    'Appointments & Check-In',
    'Manage walk-in and phone-in appointments, check in arriving patients, or reschedule/cancel on their behalf.',
    $actions
) ?>

<div class="view-toggle">
    <a class="view-toggle-btn <?= $view === 'List' ? 'active' : '' ?>"
       href="<?= e(url(['page' => 'appointments', 'view' => 'List', 'cat' => $cat === 'All' ? null : $cat])) ?>">
        <?= icon('clipboard', 15) ?> List View
    </a>
    <a class="view-toggle-btn <?= $view === 'Calendar' ? 'active' : '' ?>"
       href="<?= e(url(['page' => 'appointments', 'view' => 'Calendar'])) ?>">
        <?= icon('calendar', 15) ?> Calendar View
    </a>
</div>

<?php if ($view === 'Calendar'): ?>

<div class="calendar-panel">
    <div class="calendar-head">
        <div>
            <?= button('‹', ['variant' => 'secondary', 'href' => url(['page' => 'appointments', 'view' => 'Calendar', 'week' => $week - 1])]) ?>
            <?= button('›', ['variant' => 'secondary', 'href' => url(['page' => 'appointments', 'view' => 'Calendar', 'week' => $week + 1])]) ?>
            <strong><?= e($rangeLabel) ?></strong>
        </div>
        <div class="calendar-key">
            <span><i class="key-confirmed"></i>Scheduled / Checked-in</span>
            <span><i class="key-waiting"></i>Provisional (Needs Full Reg)</span>
            <span><i class="key-cancelled"></i>Cancelled / No-show</span>
        </div>
    </div>

    <div class="week-grid">
        <div class="time-column">
            <span></span>
            <?php foreach (['09:00', '10:00', '11:00', '12:00', '13:00', '14:00'] as $t): ?><span><?= $t ?></span><?php endforeach; ?>
        </div>

        <?php foreach ($days as $i => [$label, $num]): ?>
            <div class="day-column <?= $i === 3 ? 'today' : '' ?>">
                <strong><?= $label ?> <b><?= $num ?></b></strong>
                <?php
                foreach ($allAppts as $aIdx => $ap) {
                    $dayBucket = $aIdx % 5;
                    if ($dayBucket === $i) {
                        $ptRec  = find_patient_record($state, (string) ($ap[1] ?? ''));
                        $isProv = $ptRec ? is_provisional_patient($ptRec) : str_starts_with((string) ($ap[8] ?? ''), 'PROV-');
                        $cls    = in_array($ap[3], ['Cancelled', 'No-show'], true) ? 'cancelled' : ($isProv ? 'waiting' : 'confirmed');
                        $pos    = 'e' . (($aIdx % 4) + 1);
                        $tag    = $isProv ? ' [PROV]' : '';
                        echo '<a class="event ' . $cls . ' ' . $pos . '" style="text-decoration:none;" href="' . e(url(['page' => 'appointments', 'view' => 'Calendar', 'modal' => 'Appointment details', 'appt' => $aIdx])) . '"><b>' . e($ap[0]) . '</b><span>' . e($ap[1] . $tag) . '</span></a>';
                    }
                }
                ?>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<?php else: ?>

<div class="appt-cats">
    <?php foreach (array_keys($catMap) as $c): ?>
        <a class="appt-cat <?= $cat === $c ? 'active' : '' ?>"
           href="<?= e(url(['page' => 'appointments', 'view' => 'List', 'cat' => $c === 'All' ? null : $c])) ?>">
            <?= e($c) ?>
            <span class="appt-cat-count"><?= $counts[$c] ?></span>
        </a>
    <?php endforeach; ?>
</div>

<?php
$toolbar = toolbar_open('appointments', ['view' => 'List', 'cat' => $cat])
    . search_box('Search patient name, MRN, complaint, doctor, or department...', 'q', $q)
    . '<div class="toolbar-right">'
    . select_field('', 'dept', $deptOptions, $deptFilter)
    . filter_button()
    . '</div>'
    . toolbar_close();
?>

<?= table_open(['Patient', 'Appt Status', 'Check-in & Actions'], $toolbar) ?>
<?php $lastDept = null; foreach ($paged['rows'] as $entry):
    $idx    = $entry['idx'];
    $r      = $entry['row'];
    $ptRec  = find_patient_record($state, (string) ($r[1] ?? '')) ?: find_patient_record($state, (string) ($r[8] ?? ''));
    $isProv = $ptRec ? is_provisional_patient($ptRec) : str_starts_with((string) ($r[8] ?? ''), 'PROV-');
    $ptDisplayName = $ptRec && !empty($ptRec[0]) ? (string) $ptRec[0] : (string) ($r[1] ?? '—');
    $mrnStr = $ptRec ? patient_mrn_display($ptRec) : format_mrn($r[8] ?? '');
?>
    <?php if ($entry['dept'] !== $lastDept): $lastDept = $entry['dept']; ?>
    <tr class="dept-group-row">
        <td colspan="3" style="background:var(--teal-50); border-top:2px solid var(--teal-200); padding:10px 18px;">
            <strong style="color:var(--teal-800); font-size:13px;"><?= e($entry['dept']) ?></strong>
            <span class="muted" style="font-size:11.5px; margin-left:8px;"><?= (int) $deptCounts[$entry['dept']] ?> appointment(s)</span>
        </td>
    </tr>
    <?php endif; ?>
    <tr>
        <td>
            <div class="person-cell">
                <?= mini_avatar($ptDisplayName) ?>
                <div>
                    <strong><?= e($ptDisplayName) ?></strong>
                    <?php if ($mrnStr !== ''): ?>
                        <div><code style="font-weight:700; color:var(--teal-700); background:var(--teal-50); padding:2px 6px; border-radius:5px; font-size:11px;"><?= e($mrnStr) ?></code></div>
                    <?php endif; ?>
                </div>
            </div>
        </td>
        <td><?= badge($r[3], status_tone($r[3])) ?></td>
        <td style="white-space:nowrap;">
            <?php
                $canCheckIn    = in_array($r[3], ['Scheduled', 'Confirmed', 'Upcoming', 'Waiting'], true);
                $completeUrl   = url(['page' => 'appointments', 'view' => 'List', 'modal' => 'Complete registration', 'patient' => $r[1], 'checkin_appt' => $idx]);
                $rescheduleUrl = url(['page' => 'book', 'step' => 2, 'reschedule' => $idx]);
                $detailsUrl    = url(['page' => 'appointments', 'view' => 'List', 'cat' => $cat === 'All' ? null : $cat, 'modal' => 'Appointment details', 'appt' => $idx]);
            ?>
            <div class="appt-action-cell">
                <button type="button"
                        class="btn btn-secondary btn-sm btn-appt-action staff-opt-trigger"
                        data-idx="<?= e((string) $idx) ?>"
                        data-patient="<?= e($ptDisplayName) ?>"
                        data-can-checkin="<?= $canCheckIn ? '1' : '0' ?>"
                        data-is-prov="<?= $isProv ? '1' : '0' ?>"
                        data-complete-href="<?= e($completeUrl) ?>"
                        data-reschedule-href="<?= e($rescheduleUrl) ?>"
                        data-details-href="<?= e($detailsUrl) ?>"
                        aria-haspopup="menu"
                        aria-expanded="false">
                    <span>Options</span>
                    <?= icon('down', 14) ?>
                </button>
            </div>
        </td>
    </tr>
<?php endforeach; ?>
<?= table_close('appointment', true, $paged['total'], $paged['page'], $paged['pages']) ?>

<?php if (!$paged['rows']): ?>
    <?= filtered_empty('No appointments match this filter.') ?>
<?php endif; ?>

<!-- Floating Options Menu for Staff Appointments (avoids .table-scroll clipping) -->
<div id="staff-appt-opt-menu" class="staff-opt-menu" role="menu" style="display:none; position:fixed; z-index:220; min-width:210px; background:#ffffff; border:1px solid var(--gray-200); border-radius:12px; box-shadow:0 16px 32px -8px rgba(15,23,42,0.18), 0 4px 10px -2px rgba(15,23,42,0.08); padding:6px;">
    <a id="staff-opt-complete" class="staff-opt-item staff-opt-primary" role="menuitem" href="#" style="display:none;">
        <span>Complete Reg &amp; Check In</span>
    </a>
    <form id="staff-opt-checkin-form" method="post" action="index.php" style="margin:0; display:none;" data-confirm="Check in this patient for their appointment?" data-confirm-title="Check In Patient" data-confirm-btn="Check In">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="checkin_appointment">
        <input type="hidden" name="return" value="<?= e(url($_GET)) ?>">
        <input type="hidden" name="idx" id="staff-opt-checkin-idx" value="">
        <button type="submit" class="staff-opt-item staff-opt-primary" role="menuitem">Check In</button>
    </form>
    <a id="staff-opt-reschedule" class="staff-opt-item" role="menuitem" href="#" style="display:none;">
        <span>Reschedule</span>
    </a>
    <a id="staff-opt-details" class="staff-opt-item" role="menuitem" href="#">
        <span>Details</span>
    </a>
</div>

<style>
.staff-opt-item {
    display: flex;
    align-items: center;
    width: 100%;
    padding: 9px 12px;
    border: 0;
    background: transparent;
    border-radius: 8px;
    font-family: inherit;
    font-size: 13px;
    font-weight: 600;
    color: var(--navy-900);
    text-align: left;
    text-decoration: none;
    cursor: pointer;
    transition: background 0.12s ease;
}
.staff-opt-item:hover { background: var(--gray-100); }
.staff-opt-item.staff-opt-primary { color: var(--teal-800); }
.staff-opt-item.staff-opt-primary:hover { background: var(--teal-50); }
</style>

<script>
(function () {
    var menu           = document.getElementById('staff-appt-opt-menu');
    var completeLink   = document.getElementById('staff-opt-complete');
    var checkinForm    = document.getElementById('staff-opt-checkin-form');
    var checkinIdx     = document.getElementById('staff-opt-checkin-idx');
    var rescheduleLink = document.getElementById('staff-opt-reschedule');
    var detailsLink    = document.getElementById('staff-opt-details');
    if (!menu) return;

    var activeTrigger = null;

    function closeMenu() {
        menu.style.display = 'none';
        if (activeTrigger) {
            activeTrigger.setAttribute('aria-expanded', 'false');
            activeTrigger = null;
        }
    }

    document.querySelectorAll('.staff-opt-trigger').forEach(function (btn) {
        btn.addEventListener('click', function (e) {
            e.stopPropagation();
            if (activeTrigger === btn && menu.style.display !== 'none') {
                closeMenu();
                return;
            }
            closeMenu();
            activeTrigger = btn;
            btn.setAttribute('aria-expanded', 'true');

            var idx        = btn.getAttribute('data-idx') || '';
            var patient    = btn.getAttribute('data-patient') || 'this patient';
            var canCheckIn = btn.getAttribute('data-can-checkin') === '1';
            var isProv     = btn.getAttribute('data-is-prov') === '1';

            completeLink.style.display   = (canCheckIn && isProv) ? 'flex' : 'none';
            completeLink.href            = btn.getAttribute('data-complete-href') || '#';

            checkinForm.style.display    = (canCheckIn && !isProv) ? 'block' : 'none';
            checkinIdx.value             = idx;
            checkinForm.setAttribute('data-confirm', 'Check in ' + patient + ' for this appointment?');

            rescheduleLink.style.display = canCheckIn ? 'flex' : 'none';
            rescheduleLink.href          = btn.getAttribute('data-reschedule-href') || '#';

            detailsLink.href             = btn.getAttribute('data-details-href') || '#';

            menu.style.display = 'block';
            var rect  = btn.getBoundingClientRect();
            var menuW = menu.offsetWidth || 210;
            var menuH = menu.offsetHeight || 130;
            var left  = Math.max(12, Math.min(window.innerWidth - menuW - 12, rect.right - menuW));
            var top   = (rect.bottom + 6 + menuH > window.innerHeight) ? (rect.top - menuH - 6) : (rect.bottom + 6);
            menu.style.left = left + 'px';
            menu.style.top  = top + 'px';
        });
    });

    menu.addEventListener('click', function (e) {
        if (e.target.closest('button[type="submit"]') || e.target.closest('a')) {
            closeMenu();
        }
    });

    document.addEventListener('click', function (e) {
        if (!menu.contains(e.target) && !e.target.closest('.staff-opt-trigger')) {
            closeMenu();
        }
    });
    window.addEventListener('scroll', closeMenu, true);
    window.addEventListener('resize', closeMenu);
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') closeMenu();
    });
})();
</script>

<?php endif; ?>
