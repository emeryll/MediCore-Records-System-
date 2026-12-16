<?php
declare(strict_types=1);

$q         = trim((string) ($_GET['q'] ?? ''));
$dobFilter = trim((string) ($_GET['dob'] ?? ''));
$phFilter  = trim((string) ($_GET['phone'] ?? ''));
$stFilter  = (string) ($_GET['reg_status'] ?? 'All statuses');

$allPatients = $state['patients'] ?? [];

// If Doctor, show patients they have seen or are assigned to (or all if searching)
if ($role === 'Doctor' && $q === '' && $dobFilter === '' && $phFilter === '') {
    $docName = current_user_name('Doctor');
    $docPts  = [];
    foreach ($state['appointments'] ?? [] as $a) {
        if (strcasecmp((string) ($a[5] ?? ''), $docName) === 0) {
            $docPts[mb_strtolower((string) ($a[1] ?? ''))] = true;
        }
    }
    foreach ($state['admissions'] ?? [] as $ad) {
        if (strcasecmp((string) ($ad['doctor_name'] ?? ($ad[4] ?? '')), $docName) === 0) {
            $docPts[mb_strtolower((string) ($ad['patient_name'] ?? ($ad[0] ?? '')))] = true;
        }
    }
    foreach ($state['records'] ?? [] as $ptKey => $rList) {
        foreach ($rList as $r) {
            if (strcasecmp((string) ($r['doctor'] ?? ''), $docName) === 0) {
                $docPts[mb_strtolower((string) $ptKey)] = true;
            }
        }
    }
    if (!empty($docPts)) {
        $filteredByDoc = array_values(array_filter($allPatients, static fn ($p) => isset($docPts[mb_strtolower((string) ($p[0] ?? ''))])));
        if (!empty($filteredByDoc)) {
            $allPatients = $filteredByDoc;
        }
    }
}

$filtered = array_values(array_filter($allPatients, static function (array $p) use ($q, $dobFilter, $phFilter, $stFilter): bool {
    $isProv    = is_provisional_patient($p);
    $regStatus = $isProv ? 'Provisional' : 'Registered';
    $mrn       = patient_mrn_display($p, '');

    if ($stFilter !== 'All statuses' && strcasecmp($regStatus, $stFilter) !== 0) {
        return false;
    }
    if ($dobFilter !== '') {
        $pDobIso = strtotime((string) ($p[1] ?? '')) !== false ? date('Y-m-d', strtotime((string) $p[1])) : '';
        if ($pDobIso !== $dobFilter && mb_stripos((string) ($p[1] ?? ''), $dobFilter) === false) {
            return false;
        }
    }
    if ($phFilter !== '') {
        $ptPhone = preg_replace('/\D+/', '', (string) ($p[2] ?? ''));
        $cleanFilter = preg_replace('/\D+/', '', $phFilter);
        if ($cleanFilter !== '' && !str_contains($ptPhone, $cleanFilter)) {
            return false;
        }
    }
    if ($q !== '') {
        return row_matches([
            $p[0] ?? '',
            $mrn,
            $p[1] ?? '',
            $p[2] ?? '',
            $p[7] ?? '',
            $p['contact_name'] ?? '',
            $p['contact_phone'] ?? '',
            $regStatus
        ], $q);
    }
    return true;
}));

$paged = paginate_rows($filtered, 10);

$actionsHtml = '';
if ($role === 'Staff') {
    $actionsHtml = '<div style="display:flex; gap:10px; flex-wrap:wrap;">'
        . button('Register patient', [
            'icon' => 'plus',
            'href' => url(['page' => 'patients', 'modal' => 'Register patient', 'q' => $q, 'dob' => $dobFilter]),
        ])
        . '</div>';
}
?>
<?= page_title(
    'Patients',
    $role === 'Staff'
        ? 'Search by name or birthdate before creating a record. Issue MRNs only at full registration.'
        : 'Search patients you have seen or are assigned to, and open their clinical chart.',
    $actionsHtml
) ?>

<?php if ($role === 'Staff' && ($q !== '' || $dobFilter !== '') && count($filtered) > 0): ?>
    <div style="background:#fffbeb; border:1px solid #fcd34d; border-radius:10px; padding:12px 16px; margin-bottom:16px; display:flex; align-items:center; justify-content:space-between; gap:12px; font-size:13px; color:#92400e;">
        <div>
            <strong>⚠️ Likely Patient Match Found (<?= count($filtered) ?> record<?= count($filtered) === 1 ? '' : 's' ?>):</strong>
            Always verify if the patient is already in the list below before creating a new record to prevent duplicates.
        </div>
    </div>
<?php endif; ?>

<?php
$toolbar = toolbar_open('patients')
    . search_box('Search by name or MRN...', 'q', $q)
    . '<div class="input-wrap" style="min-width:145px;"><input type="date" name="dob" value="' . e($dobFilter) . '" title="Filter by Birthdate" style="height:42px; padding:0 10px; border:1px solid var(--gray-200); border-radius:8px; font-size:13px;"></div>'
    . '<div class="input-wrap" style="min-width:130px;"><input type="text" name="phone" value="' . e($phFilter) . '" placeholder="Phone..." title="Filter by Phone" style="height:42px; padding:0 10px; border:1px solid var(--gray-200); border-radius:8px; font-size:13px;"></div>'
    . select_field('', 'reg_status', ['All statuses', 'Registered', 'Provisional'], $stFilter)
    . filter_button('Search')
    . (($q !== '' || $dobFilter !== '' || $phFilter !== '' || $stFilter !== 'All statuses')
        ? '<a class="btn btn-ghost" href="' . e(url(['page' => 'patients'])) . '"><span>Reset</span></a>'
        : '')
    . toolbar_close();

echo table_open([
    'Patient Name',
    'MRN',
    'Actions',
], $toolbar);

foreach ($paged['rows'] as $p):
    $isProv     = is_provisional_patient($p);
    $mrn        = patient_mrn_display($p, '');
    $profileUrl = url(['page' => 'patients', 'detail' => 'profile', 'patient' => $p[0]]);
?>
    <tr<?= $role === 'Staff' ? ' class="pt-row-clickable" data-href="' . e($profileUrl) . '" tabindex="0" title="Click to view patient details &amp; book"' : '' ?>>
        <td>
            <div class="cell-user">
                <?= mini_avatar((string) $p[0]) ?>
                <strong><?= e((string) $p[0]) ?></strong>
            </div>
        </td>
        <td>
            <?php if ($mrn !== ''): ?>
                <code style="font-weight:700; color:var(--teal-800); background:var(--teal-50); padding:3px 8px; border-radius:6px; font-size:12.5px;"><?= e($mrn) ?></code>
            <?php else: ?>
                <span style="color:var(--gray-400); font-size:12px;">— <em>(None)</em></span>
            <?php endif; ?>
        </td>
        <td>
            <div style="display:flex; gap:6px; flex-wrap:wrap; align-items:center; justify-content:flex-end;">
                <?php if ($role === 'Staff'): ?>
                    <?php if ($isProv): ?>
                        <a class="btn btn-primary btn-sm" href="<?= e(url(['page' => 'patients', 'modal' => 'Complete registration', 'patient' => $p[0]])) ?>" onclick="event.stopPropagation();">
                            <span>Register</span>
                        </a>
                    <?php else: ?>
                        <span style="color:var(--gray-400); display:inline-flex; align-items:center;" aria-hidden="true"><?= icon('chevron', 16) ?></span>
                    <?php endif; ?>
                <?php else: ?>
                    <a class="btn btn-secondary btn-sm" href="<?= e(url(['page' => 'patients', 'detail' => 'history', 'patient' => $p[0]])) ?>">
                        <span>Open Chart</span>
                    </a>
                    <?php if (!$isProv): ?>
                        <a class="btn btn-primary btn-sm" href="<?= e(url(['page' => 'consultation', 'patient' => $p[0]])) ?>">
                            <span>Consult</span>
                        </a>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </td>
    </tr>
<?php endforeach; ?>

<?php if (!$paged['rows']): ?>
    <tr>
        <td colspan="3"><?= filtered_empty('No matching patient records found.') ?></td>
    </tr>
<?php endif; ?>

<?= table_close($paged['label'], true, $paged['pages']) ?>

<?php if ($role === 'Staff'): ?>
<style>
.pt-row-clickable { cursor: pointer; transition: background 0.14s ease; }
.pt-row-clickable:hover td { background: var(--teal-50) !important; }
.pt-row-clickable:focus-visible { outline: 2px solid var(--teal-700); outline-offset: -2px; }
</style>
<script>
(function () {
    document.querySelectorAll('tr.pt-row-clickable').forEach(function (row) {
        row.addEventListener('click', function (e) {
            if (e.target.closest('a, button, input, select, textarea')) return;
            var href = row.getAttribute('data-href');
            if (href) window.location.href = href;
        });
        row.addEventListener('keydown', function (e) {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                var href = row.getAttribute('data-href');
                if (href) window.location.href = href;
            }
        });
    });
})();
</script>
<?php endif; ?>
