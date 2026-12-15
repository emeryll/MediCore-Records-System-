<?php
declare(strict_types=1);

$adminName  = current_user_name('Admin');
$aParts     = preg_split('/\s+/', trim($adminName)) ?: [];
$adminShort = $aParts ? $aParts[0] : 'Admin';

$auditSlice = array_slice($state['audit'] ?? audit_rows(), 0, 8);
$totalUsers = count($state['users'] ?? []);
$beds       = $state['beds'] ?? [];
$activeBeds = array_values(array_filter($beds, static fn ($b) => !empty($b['active'])));
$occBeds    = count(array_filter($activeBeds, static fn ($b) => ($b['status'] ?? '') === 'Occupied'));
$vacBeds    = count(array_filter($activeBeds, static fn ($b) => ($b['status'] ?? '') === 'Vacant'));
$totalPts   = count($state['patients'] ?? []);
$provPts    = count(array_filter($state['patients'] ?? [], static fn ($p) => is_provisional_patient($p)));
$regPts     = $totalPts - $provPts;

$allPayments = $state['payments'] ?? [];
$totalRevenueAll = 0.0;
foreach ($allPayments as $py) {
    $totalRevenueAll += parse_money($py['amount_paid'] ?? 0);
}

$classifyAudit = static function (string $action): string {
    $al = strtolower(trim($action));
    if (str_contains($al, 'collect') || str_contains($al, 'pay')) {
        return 'payment';
    }
    if (str_contains($al, 'creat') || str_contains($al, 'add') || str_contains($al, 'link')) {
        return 'created';
    }
    return 'other';
};
?>

<div class="doc-dash">
    <!-- Greeting Header -->
    <div class="doc-greet-row">
        <div class="doc-greet-copy">
            <div class="doc-eyebrow"><?= e(strtoupper(date('l · j F Y'))) ?></div>
            <h1 class="doc-greet-title"><span>Good day,</span> <?= e($adminShort) ?>.</h1>
            <p class="doc-greet-sub">System-wide overview of patients, appointments, admissions, revenue, and user accounts.</p>
        </div>
        <div class="doc-greet-actions">
            <a class="doc-ghost-pill" href="<?= e(url(['page' => 'price-list'])) ?>">
                <?= icon('clipboard', 17) ?>
                <span>Price List</span>
            </a>
            <a class="doc-ghost-pill" style="background:var(--navy-900); color:#fff; border-color:var(--navy-900);" href="<?= e(url(['page' => 'sales-records'])) ?>">
                <?= icon('card', 17) ?>
                <span>Reports</span>
            </a>
        </div>
    </div>

    <!-- At a Glance Row -->
    <section class="doc-glance" aria-label="System overview">
        <div class="doc-hero-card">
            <div class="doc-hero-eyebrow">
                <?= icon('card', 17) ?>
                <span>Total hospital revenue</span>
            </div>
            <div class="doc-hero-metric">
                <strong style="font-size:clamp(42px, 4.5vw, 68px);"><?= e(format_money($totalRevenueAll)) ?></strong>
                <span><?= count($allPayments) ?> payment(s) collected</span>
            </div>
            <div class="doc-hero-bar" aria-hidden="true">
                <?php if ($totalPts > 0): ?>
                    <?php if ($regPts > 0): ?><div class="seg-done" style="flex:<?= $regPts ?> 1 0;"></div><?php endif; ?>
                    <?php if ($provPts > 0): ?><div class="seg-active" style="flex:<?= $provPts ?> 1 0;"></div><?php endif; ?>
                <?php else: ?>
                    <div class="seg-wait" style="flex:1 1 0;"></div>
                <?php endif; ?>
            </div>
            <div class="doc-hero-legend">
                <span><i class="dot-done"></i><?= $regPts ?> registered patients</span>
                <span><i class="dot-active"></i><?= $provPts ?> provisional</span>
                <span><i class="dot-wait"></i><?= $occBeds ?> of <?= count($activeBeds) ?> beds occupied</span>
            </div>
        </div>

        <div class="doc-summary-card">
            <div class="doc-sum-col">
                <div class="doc-sum-label"><?= icon('patient', 16) ?><span>Total patients</span></div>
                <div class="doc-sum-val"><?= $totalPts ?></div>
                <div class="doc-sum-sub"><?= $regPts ?> MRN · <?= $provPts ?> Provisional</div>
            </div>
            <div class="doc-sum-col">
                <div class="doc-sum-label"><?= icon('calendar', 16) ?><span>Visits &amp; Admissions</span></div>
                <div class="doc-sum-val is-highlight"><?= count($state['appointments'] ?? []) ?></div>
                <div class="doc-sum-sub"><?= count($state['admissions'] ?? []) ?> currently admitted</div>
            </div>
            <div class="doc-sum-col">
                <div class="doc-sum-label"><?= icon('users', 16) ?><span>User accounts</span></div>
                <div class="doc-sum-val"><?= $totalUsers ?></div>
                <div class="doc-sum-sub">Active hospital staff &amp; portals</div>
            </div>
        </div>
    </section>

    <!-- Main 2-Column Workspace -->
    <div class="doc-workspace">
        <section class="doc-daysheet" aria-label="Recent audit log activity">
            <div class="doc-card-head">
                <div>
                    <h2>Audit activity</h2>
                    <p>Latest logins, record edits, discharges, payments, and account updates</p>
                </div>
                <a class="doc-textlink" href="<?= e(url(['page' => 'audit-logs'])) ?>">Full audit log &rarr;</a>
            </div>

            <div class="doc-filter-tabs" role="group" aria-label="Filter audit logs">
                <button type="button" class="doc-tab is-on" data-adm-filter="all" aria-pressed="true">All <span><?= count($auditSlice) ?></span></button>
                <button type="button" class="doc-tab" data-adm-filter="created" aria-pressed="false">Created <span><?= count(array_filter($auditSlice, static fn ($a) => $classifyAudit((string) ($a[1] ?? '')) === 'created')) ?></span></button>
                <button type="button" class="doc-tab" data-adm-filter="payment" aria-pressed="false">Payments <span><?= count(array_filter($auditSlice, static fn ($a) => $classifyAudit((string) ($a[1] ?? '')) === 'payment')) ?></span></button>
                <button type="button" class="doc-tab" data-adm-filter="other" aria-pressed="false">Other <span><?= count(array_filter($auditSlice, static fn ($a) => $classifyAudit((string) ($a[1] ?? '')) === 'other')) ?></span></button>
            </div>

            <div class="doc-tl-list" id="adm-tl-list">
                <?php foreach ($auditSlice as $aIdx => $a):
                    $aCat    = $classifyAudit((string) ($a[1] ?? ''));
                    $tintIdx = $aIdx % 4;
                    $timeRaw = (string) ($a[4] ?? '');
                    $timeShort = preg_match('/(\d{2}:\d{2})/', $timeRaw, $tm) ? $tm[1] : '—';
                ?>
                    <div class="doc-tl-row status-done" data-audit="<?= e($aCat) ?>">
                        <div class="doc-tl-time"><?= e($timeShort) ?></div>
                        <div class="doc-tl-rail" aria-hidden="true">
                            <span class="doc-tl-line"></span>
                            <span class="doc-tl-dot"></span>
                        </div>
                        <div class="doc-tl-card-wrap">
                            <div class="doc-tl-card">
                                <div class="doc-tl-select" style="cursor:default;">
                                    <span class="doc-av tint-<?= $tintIdx ?>"><?= e(initials((string) ($a[0] ?? 'SYS'), 3)) ?></span>
                                    <span class="doc-tl-person">
                                        <strong><?= e((string) ($a[0] ?? 'System')) ?></strong>
                                        <small><?= e((string) ($a[1] ?? '')) ?> <?= e((string) ($a[2] ?? '')) ?> · <?= e((string) ($a[3] ?? '')) ?></small>
                                    </span>
                                </div>
                                <span class="doc-chip chip-scheduled">
                                    <i></i><?= e((string) ($a[1] ?? 'Logged')) ?>
                                </span>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
                <div class="doc-tl-empty" id="adm-tl-empty" style="<?= $auditSlice ? 'display:none;' : '' ?>">
                    No recent activity in this view.
                </div>
            </div>
        </section>

        <!-- Right Side Column: Hospital Setup + Capacity Overview -->
        <div class="doc-side-col">
            <section class="doc-focus-card" aria-label="Hospital setup and administration">
                <div class="doc-focus-top">
                    <span class="doc-focus-eyebrow">Administration</span>
                    <span class="doc-focus-chip chip-scheduled"><i></i>WMMC Zamboanga</span>
                </div>
                <h2 class="doc-focus-name">Hospital Setup</h2>
                <div class="doc-focus-when">Quick access to core system modules</div>

                <div class="doc-focus-box" style="padding:6px 14px;">
                    <a href="<?= e(url(['page' => 'users'])) ?>" style="display:flex; justify-content:space-between; align-items:center; padding:11px 4px; font-size:13.5px; font-weight:600; color:var(--navy-900); text-decoration:none;">
                        <span>User Management</span>
                        <span style="color:var(--teal-700);">&rarr;</span>
                    </a>
                    <a href="<?= e(url(['page' => 'rooms'])) ?>" style="display:flex; justify-content:space-between; align-items:center; padding:11px 4px; font-size:13.5px; font-weight:600; color:var(--navy-900); text-decoration:none; border-top:1px solid rgba(16,42,67,.12);">
                        <span>Room &amp; Bed Setup</span>
                        <span style="color:var(--teal-700);">&rarr;</span>
                    </a>
                    <a href="<?= e(url(['page' => 'price-list'])) ?>" style="display:flex; justify-content:space-between; align-items:center; padding:11px 4px; font-size:13.5px; font-weight:600; color:var(--navy-900); text-decoration:none; border-top:1px solid rgba(16,42,67,.12);">
                        <span>Hospital Price List</span>
                        <span style="color:var(--teal-700);">&rarr;</span>
                    </a>
                    <a href="<?= e(url(['page' => 'archive'])) ?>" style="display:flex; justify-content:space-between; align-items:center; padding:11px 4px; font-size:13.5px; font-weight:600; color:var(--navy-900); text-decoration:none; border-top:1px solid rgba(16,42,67,.12);">
                        <span>Archive &amp; Turnover</span>
                        <span style="color:var(--teal-700);">&rarr;</span>
                    </a>
                </div>
            </section>

            <section class="doc-ward-card" aria-label="Bed capacity overview">
                <div class="doc-card-head">
                    <h2>Bed capacity</h2>
                    <a class="doc-textlink" href="<?= e(url(['page' => 'rooms'])) ?>">Manage beds &rarr;</a>
                </div>
                <p class="doc-ward-sub">Real-time hospital bed occupancy &amp; ward capacity</p>

                <div class="doc-ward-patient">
                    <div class="doc-ward-stats">
                        <div class="doc-ward-days">
                            <strong><?= $occBeds ?></strong>
                            <span>occupied beds<br>of <?= count($activeBeds) ?> active</span>
                        </div>
                        <span class="doc-ward-chip">
                            <i></i><?= $vacBeds ?> vacant
                        </span>
                    </div>
                    <div class="doc-ward-note"><?= count($state['departments'] ?? []) ?> active clinical departments configured</div>
                </div>

                <div class="doc-ward-actions">
                    <a class="doc-ward-primary" href="<?= e(url(['page' => 'users'])) ?>">Manage users</a>
                    <a class="doc-ward-secondary" href="<?= e(url(['page' => 'departments'])) ?>">Departments</a>
                </div>
            </section>
        </div>
    </div>

    <footer class="doc-dash-footer">
        <?= icon('shield', 15) ?>
        <span>West Metro Medical Center · Veterans Ave. Ext., Zamboanga City · Data Privacy Act compliant</span>
        <span aria-hidden="true">·</span>
        <span>WMMC Admin Console</span>
    </footer>
</div>

<script>
(function () {
    var tabs = document.querySelectorAll('[data-adm-filter]');
    var rows = document.querySelectorAll('#adm-tl-list .doc-tl-row');
    var emptyEl = document.getElementById('adm-tl-empty');
    tabs.forEach(function (btn) {
        btn.addEventListener('click', function () {
            tabs.forEach(function (b) { b.classList.remove('is-on'); b.setAttribute('aria-pressed', 'false'); });
            btn.classList.add('is-on');
            btn.setAttribute('aria-pressed', 'true');
            var key = btn.getAttribute('data-adm-filter') || 'all';
            var vis = 0;
            rows.forEach(function (r) {
                var ok = (key === 'all' || r.getAttribute('data-audit') === key);
                r.style.display = ok ? '' : 'none';
                if (ok) vis++;
            });
            if (emptyEl) emptyEl.style.display = vis === 0 ? '' : 'none';
        });
    });
})();
</script>
