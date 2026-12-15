<?php
declare(strict_types=1);

$view = ($_GET['view'] ?? 'List') === 'Calendar' ? 'Calendar' : 'List';
$cat  = in_array($_GET['cat'] ?? '', ['Scheduled', 'Checked-in', 'In consultation', 'Completed', 'No-show / Cancelled'], true)
      ? $_GET['cat'] : 'All';
$q    = trim((string) ($_GET['q'] ?? ''));

$catMap = [
    'All'                 => static fn ($s) => true,
    'Scheduled'           => static fn ($s) => in_array($s, ['Scheduled', 'Confirmed', 'Upcoming', 'Waiting'], true),
    'Checked-in'          => static fn ($s) => $s === 'Checked-in',
    'In consultation'     => static fn ($s) => in_array($s, ['In consultation', 'In progress'], true),
    'Completed'           => static fn ($s) => $s === 'Completed',
    'No-show / Cancelled' => static fn ($s) => in_array($s, ['No-show', 'Cancelled'], true),
];

$allAppts = $state['appointments'];
$counts   = [];
foreach (array_keys($catMap) as $c) {
    $counts[$c] = count(array_filter($allAppts, static fn ($r) => $catMap[$c]($r[3] ?? '')));
}

$filteredEntries = [];
foreach ($allAppts as $idx => $r) {
    if ($catMap[$cat]($r[3] ?? '') && row_matches([$r[0], $r[1], $r[2], $r[4] ?? '', $r[7] ?? ''], $q)) {
        $filteredEntries[] = ['idx' => $idx, 'row' => $r];
    }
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
?>
<?= page_title(
    'My Appointments',
    'View appointments in Calendar or List view, update status, and launch patient consultations.',
    button('My Schedule', ['variant' => 'secondary', 'icon' => 'calendar', 'href' => url(['page' => 'my-schedule'])])
) ?>

<div class="view-toggle">
    <a class="view-toggle-btn <?= $view === 'List' ? 'active' : '' ?>"
       href="<?= e(url(['page' => 'my-appointments', 'view' => 'List', 'cat' => $cat === 'All' ? null : $cat])) ?>">
        <?= icon('clipboard', 15) ?> List View
    </a>
    <a class="view-toggle-btn <?= $view === 'Calendar' ? 'active' : '' ?>"
       href="<?= e(url(['page' => 'my-appointments', 'view' => 'Calendar'])) ?>">
        <?= icon('calendar', 15) ?> Calendar View
    </a>
</div>

<?php if ($view === 'Calendar'): ?>
    <div class="calendar-panel">
        <div class="calendar-head">
            <div>
                <?= button('‹', ['variant' => 'secondary', 'href' => url(['page' => 'my-appointments', 'view' => 'Calendar', 'week' => $week - 1])]) ?>
                <?= button('›', ['variant' => 'secondary', 'href' => url(['page' => 'my-appointments', 'view' => 'Calendar', 'week' => $week + 1])]) ?>
                <strong><?= e($rangeLabel) ?></strong>
            </div>
            <div class="calendar-key">
                <span><i class="key-confirmed"></i>Checked-in / Scheduled</span>
                <span><i class="key-waiting"></i>Provisional (Awaiting Front Desk)</span>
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
                            echo '<a class="event ' . $cls . ' ' . $pos . '" style="text-decoration:none;" href="' . e(url(['page' => 'my-appointments', 'detail' => 'history', 'patient' => $ap[1]])) . '"><b>' . e($ap[0]) . '</b><span>' . e($ap[1] . $tag) . '</span></a>';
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
           href="<?= e(url(['page' => 'my-appointments', 'view' => 'List', 'cat' => $c === 'All' ? null : $c])) ?>">
            <?= e($c) ?>
            <span class="appt-cat-count"><?= $counts[$c] ?></span>
        </a>
    <?php endforeach; ?>
</div>

<?php
$toolbar = toolbar_open('my-appointments', ['view' => 'List', 'cat' => $cat])
    . search_box('Search patient name, MRN, or complaint...', 'q', $q)
    . toolbar_close();
?>

<?= table_open(['Time & Date', 'Patient & Reg Status', 'MRN', 'Visit Type', 'Chief Complaint', 'Status', 'Consultation & Status Actions'], $toolbar) ?>
<?php foreach ($paged['rows'] as $entry):
    $idx    = $entry['idx'];
    $r      = $entry['row'];
    $ptRec  = find_patient_record($state, (string) ($r[1] ?? ''));
    $isProv = $ptRec ? is_provisional_patient($ptRec) : str_starts_with((string) ($r[8] ?? ''), 'PROV-');
    $mrnStr = $ptRec ? patient_mrn_display($ptRec) : (str_starts_with((string) ($r[8] ?? ''), 'MRN-') ? $r[8] : '');
?>
    <tr>
        <td>
            <strong><?= e($r[0]) ?></strong>
            <div class="muted" style="font-size:11px;"><?= e($r[7] ?? 'Today') ?></div>
        </td>
        <td>
            <div class="person-cell">
                <?= mini_avatar($r[1]) ?>
                <div>
                    <div style="display:flex; align-items:center; gap:6px; flex-wrap:wrap;">
                        <strong><?= e($r[1]) ?></strong>
                        <?php if ($isProv): ?>
                            <?= badge('Provisional', 'warning') ?>
                        <?php else: ?>
                            <?= badge('Registered', 'success') ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </td>
        <td>
            <?php if ($mrnStr !== ''): ?>
                <code style="font-weight:700; color:var(--teal-700);"><?= e($mrnStr) ?></code>
            <?php else: ?>
                <span class="muted">—</span>
            <?php endif; ?>
        </td>
        <td><?= e($r[2]) ?></td>
        <td><span class="complaint-text"><?= e($r[4]) ?></span></td>
        <td><?= badge($r[3], status_tone($r[3])) ?></td>
        <td>
            <div class="row-actions" style="justify-content:flex-end;">
                <?php if ($r[3] === 'Completed'): ?>
                    <a class="text-link" href="<?= e(url(['page' => 'my-appointments', 'detail' => 'history', 'patient' => $r[1]])) ?>">View record <?= icon('arrow', 14) ?></a>
                <?php elseif (in_array($r[3], ['Cancelled', 'No-show'], true)): ?>
                    <span class="muted" style="font-size:12px;">—</span>
                <?php else:
                    $isInConsult = in_array($r[3], ['In consultation', 'In progress'], true);
                    $consultHref = url(['page' => 'my-appointments', 'detail' => 'new-record', 'patient' => $r[1]]);
                ?>
                    <button type="button"
                            class="btn btn-secondary btn-sm doc-opt-trigger"
                            aria-haspopup="menu"
                            aria-expanded="false"
                            data-idx="<?= e((string) $idx) ?>"
                            data-patient="<?= e((string) $r[1]) ?>"
                            data-in-consult="<?= $isInConsult ? '1' : '0' ?>"
                            data-is-prov="<?= $isProv ? '1' : '0' ?>"
                            data-consult-href="<?= e($consultHref) ?>">
                        <span>Options</span>
                        <?= icon('down', 14) ?>
                    </button>
                <?php endif; ?>
            </div>
        </td>
    </tr>
<?php endforeach; ?>
<?= table_close('appointment', true, $paged['total'], $paged['page'], $paged['pages']) ?>

<?php if (!$paged['rows']): ?>
    <?= filtered_empty('No appointments match this filter.') ?>
<?php endif; ?>

<!-- Floating Options Menu for Doctor Appointments (avoids .table-scroll clipping) -->
<div id="doc-appt-opt-menu" class="doc-opt-menu" role="menu" style="display:none; position:fixed; z-index:220; min-width:210px; background:#ffffff; border:1px solid var(--gray-200); border-radius:12px; box-shadow:0 16px 32px -8px rgba(15,23,42,0.18), 0 4px 10px -2px rgba(15,23,42,0.08); padding:6px;">
    <a id="doc-opt-continue" class="doc-opt-item" role="menuitem" href="#" style="display:none;">
        <span>Continue Consultation</span>
    </a>
    <div id="doc-opt-prov-note" style="display:none; padding:8px 12px; font-size:11.5px; color:var(--gray-500); border-bottom:1px solid var(--gray-100); margin-bottom:4px;">
        Needs Front Desk Registration at Check-In
    </div>
    <form id="doc-opt-start-form" method="post" action="index.php" style="margin:0; display:none;" data-confirm="Start consultation with this patient?" data-confirm-title="Start Consultation" data-confirm-btn="Start Consultation">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="start_consultation">
        <input type="hidden" name="return" value="<?= e(url($_GET)) ?>">
        <input type="hidden" name="patient" id="doc-opt-start-patient" value="">
        <input type="hidden" name="idx" id="doc-opt-start-idx" value="">
        <button type="submit" class="doc-opt-item doc-opt-primary" role="menuitem">Start Consultation</button>
    </form>
    <form id="doc-opt-noshow-form" method="post" action="index.php" style="margin:0;" data-confirm="Mark this appointment as No-show?" data-confirm-title="Mark as No-show" data-confirm-btn="Mark No-show" data-confirm-danger="1">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="update_appt_status">
        <input type="hidden" name="return" value="<?= e(url($_GET)) ?>">
        <input type="hidden" name="idx" id="doc-opt-noshow-idx" value="">
        <input type="hidden" name="status" value="No-show">
        <button type="submit" class="doc-opt-item" role="menuitem">No-show</button>
    </form>
    <form id="doc-opt-cancel-form" method="post" action="index.php" style="margin:0;" data-confirm="Are you sure you want to cancel this appointment?" data-confirm-title="Cancel Appointment" data-confirm-btn="Cancel Appointment" data-confirm-danger="1">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="update_appt_status">
        <input type="hidden" name="return" value="<?= e(url($_GET)) ?>">
        <input type="hidden" name="idx" id="doc-opt-cancel-idx" value="">
        <input type="hidden" name="status" value="Cancelled">
        <button type="submit" class="doc-opt-item doc-opt-danger" role="menuitem">Cancel</button>
    </form>
</div>

<style>
.doc-opt-item {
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
.doc-opt-item:hover { background: var(--gray-100); }
.doc-opt-item.doc-opt-primary { color: var(--teal-800); }
.doc-opt-item.doc-opt-primary:hover { background: var(--teal-50); }
.doc-opt-item.doc-opt-danger { color: var(--red, #dc2626); }
.doc-opt-item.doc-opt-danger:hover { background: #fef2f2; }
</style>

<script>
(function () {
    var menu         = document.getElementById('doc-appt-opt-menu');
    var continueLink = document.getElementById('doc-opt-continue');
    var provNote     = document.getElementById('doc-opt-prov-note');
    var startForm    = document.getElementById('doc-opt-start-form');
    var startPatient = document.getElementById('doc-opt-start-patient');
    var startIdx     = document.getElementById('doc-opt-start-idx');
    var noshowForm   = document.getElementById('doc-opt-noshow-form');
    var noshowIdx    = document.getElementById('doc-opt-noshow-idx');
    var cancelForm   = document.getElementById('doc-opt-cancel-form');
    var cancelIdx    = document.getElementById('doc-opt-cancel-idx');
    if (!menu) return;

    var activeTrigger = null;

    function closeMenu() {
        menu.style.display = 'none';
        if (activeTrigger) {
            activeTrigger.setAttribute('aria-expanded', 'false');
            activeTrigger = null;
        }
    }

    document.querySelectorAll('.doc-opt-trigger').forEach(function (btn) {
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
            var inConsult  = btn.getAttribute('data-in-consult') === '1';
            var isProv     = btn.getAttribute('data-is-prov') === '1';
            var consultUrl = btn.getAttribute('data-consult-href') || '#';

            continueLink.style.display = inConsult ? 'flex' : 'none';
            continueLink.href = consultUrl;

            provNote.style.display = (!inConsult && isProv) ? 'block' : 'none';

            startForm.style.display = (!inConsult && !isProv) ? 'block' : 'none';
            startPatient.value = patient;
            startIdx.value = idx;
            startForm.setAttribute('data-confirm', 'Start consultation with ' + patient + '?');

            noshowIdx.value = idx;
            noshowForm.setAttribute('data-confirm', 'Mark ' + patient + ' as No-show for this appointment?');

            cancelIdx.value = idx;
            cancelForm.setAttribute('data-confirm', 'Are you sure you want to cancel the appointment for ' + patient + '?');

            menu.style.display = 'block';
            var rect = btn.getBoundingClientRect();
            var menuW = menu.offsetWidth || 210;
            var menuH = menu.offsetHeight || 130;
            var left = Math.max(12, Math.min(window.innerWidth - menuW - 12, rect.right - menuW));
            var top  = (rect.bottom + 6 + menuH > window.innerHeight) ? (rect.top - menuH - 6) : (rect.bottom + 6);
            menu.style.left = left + 'px';
            menu.style.top  = Math.max(12, top) + 'px';
        });
    });

    menu.addEventListener('submit', function () {
        closeMenu();
    });

    document.addEventListener('click', function (e) {
        if (menu.style.display !== 'none' && !menu.contains(e.target)) {
            closeMenu();
        }
    });
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') closeMenu();
    });
    window.addEventListener('scroll', closeMenu, true);
    window.addEventListener('resize', closeMenu);
})();
</script>

<?php endif; ?>
