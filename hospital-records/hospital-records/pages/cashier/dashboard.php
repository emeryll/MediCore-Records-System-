<?php
declare(strict_types=1);

$cashierName  = current_user_name('Cashier');
$cParts       = preg_split('/\s+/', trim($cashierName)) ?: [];
$cashierShort = $cParts ? $cParts[0] : 'Cashier';

$todayYmd = date('Y-m-d');
$allBills = [];
foreach ($state['bills'] ?? [] as $idx => $b) {
    $allBills[] = normalize_bill_row($b, $idx);
}

$paidBillsCount    = count(array_filter($allBills, static fn ($b) => $b['status'] === 'Paid'));
$partialBillsCount = count(array_filter($allBills, static fn ($b) => $b['status'] === 'Partial'));
$unpaidBills       = array_values(array_filter(
    $allBills,
    static fn ($b) => $b['status'] !== 'Paid' && $b['balance'] > 0
));
$unpaidOnlyCount   = count(array_filter($unpaidBills, static fn ($b) => $b['status'] !== 'Partial'));

$totalUnpaidBalance = 0.0;
foreach ($unpaidBills as $ub) {
    $totalUnpaidBalance += $ub['balance'];
}

$allPayments   = $state['payments'] ?? [];
$todayPayments = array_values(array_filter(
    $allPayments,
    static fn ($p) => ($p['paid_date'] ?? '') === $todayYmd
        || str_starts_with((string) ($p['paid_at'] ?? ''), date('M d, Y'))
));

$todayCollected = 0.0;
foreach ($todayPayments as $tp) {
    $todayCollected += parse_money($tp['amount_paid'] ?? 0);
}

$waitingClearance = array_values(array_filter(
    $state['admissions'] ?? [],
    static fn ($a) => !in_array($a[7] ?? 'Pending', ['Cleared', 'Exception'], true)
));

$recentPayments = array_slice($allPayments, 0, 8);
$focusBill      = $unpaidBills[0] ?? null;

$classifyMethod = static function (string $m): string {
    $ml = strtolower(trim($m));
    if ($ml === 'cash') {
        return 'cash';
    }
    if (str_contains($ml, 'hmo') || str_contains($ml, 'philhealth') || str_contains($ml, 'insurance')) {
        return 'hmo';
    }
    return 'card';
};
?>

<div class="doc-dash">
    <!-- Greeting Header -->
    <div class="doc-greet-row">
        <div class="doc-greet-copy">
            <div class="doc-eyebrow"><?= e(strtoupper(date('l · j F Y'))) ?></div>
            <h1 class="doc-greet-title"><span>Good day,</span> <?= e($cashierShort) ?>.</h1>
            <p class="doc-greet-sub">Daily collections, unpaid invoices, and inpatient discharge clearance at West Metro Medical Center.</p>
        </div>
        <div class="doc-greet-actions">
            <a class="doc-ghost-pill" href="<?= e(url(['page' => 'discharge-clearance'])) ?>">
                <?= icon('shield', 17) ?>
                <span>Discharge Clearance</span>
            </a>
            <a class="doc-ghost-pill" href="<?= e(url(['page' => 'unpaid-bills'])) ?>">
                <?= icon('card', 17) ?>
                <span>Billing &amp; Invoices</span>
            </a>
            <a class="doc-ghost-pill" style="background:var(--navy-900); color:#fff; border-color:var(--navy-900);" href="<?= e(url(['page' => 'process-payment'])) ?>">
                <?= icon('clipboard', 17) ?>
                <span>Process Payment</span>
            </a>
        </div>
    </div>

    <!-- At a Glance Row -->
    <section class="doc-glance" aria-label="Cashier summary">
        <div class="doc-hero-card">
            <div class="doc-hero-eyebrow">
                <?= icon('card', 17) ?>
                <span>Today's collections</span>
            </div>
            <div class="doc-hero-metric">
                <strong style="font-size:clamp(42px, 4.5vw, 68px);"><?= e(format_money($todayCollected)) ?></strong>
                <span><?= count($todayPayments) ?> transaction(s) today</span>
            </div>
            <div class="doc-hero-bar" aria-hidden="true">
                <?php if (count($allBills) > 0): ?>
                    <?php if ($paidBillsCount > 0): ?><div class="seg-done" style="flex:<?= $paidBillsCount ?> 1 0;"></div><?php endif; ?>
                    <?php if ($partialBillsCount > 0): ?><div class="seg-active" style="flex:<?= $partialBillsCount ?> 1 0;"></div><?php endif; ?>
                    <?php if ($unpaidOnlyCount > 0): ?><div class="seg-wait" style="flex:<?= $unpaidOnlyCount ?> 1 0;"></div><?php endif; ?>
                <?php else: ?>
                    <div class="seg-wait" style="flex:1 1 0;"></div>
                <?php endif; ?>
            </div>
            <div class="doc-hero-legend">
                <span><i class="dot-done"></i><?= $paidBillsCount ?> paid</span>
                <span><i class="dot-active"></i><?= $partialBillsCount ?> partial</span>
                <span><i class="dot-wait"></i><?= $unpaidOnlyCount ?> unpaid</span>
            </div>
        </div>

        <div class="doc-summary-card">
            <div class="doc-sum-col">
                <div class="doc-sum-label"><?= icon('clipboard', 16) ?><span>Unpaid bills</span></div>
                <div class="doc-sum-val<?= count($unpaidBills) > 0 ? ' is-highlight' : '' ?>"><?= count($unpaidBills) ?></div>
                <div class="doc-sum-sub"><?= e(format_money($totalUnpaidBalance)) ?> outstanding</div>
            </div>
            <div class="doc-sum-col">
                <div class="doc-sum-label"><?= icon('bed', 16) ?><span>Discharge clearance</span></div>
                <div class="doc-sum-val"><?= count($waitingClearance) ?></div>
                <div class="doc-sum-sub">Inpatients awaiting clearance</div>
            </div>
            <div class="doc-sum-col">
                <div class="doc-sum-label"><?= icon('history', 16) ?><span>Receipts issued</span></div>
                <div class="doc-sum-val"><?= count($allPayments) ?></div>
                <div class="doc-sum-sub">Official hospital receipts</div>
            </div>
        </div>
    </section>

    <!-- Main 2-Column Workspace -->
    <div class="doc-workspace">
        <section class="doc-daysheet" aria-label="Recent payments">
            <div class="doc-card-head">
                <div>
                    <h2>Recent payments</h2>
                    <p>Latest official receipts processed at the cashier desk</p>
                </div>
                <a class="doc-textlink" href="<?= e(url(['page' => 'payment-history'])) ?>">View all history &rarr;</a>
            </div>

            <div class="doc-filter-tabs" role="group" aria-label="Filter payments">
                <button type="button" class="doc-tab is-on" data-cash-filter="all" aria-pressed="true">All <span><?= count($recentPayments) ?></span></button>
                <button type="button" class="doc-tab" data-cash-filter="cash" aria-pressed="false">Cash <span><?= count(array_filter($recentPayments, static fn ($p) => $classifyMethod((string) ($p['payment_method'] ?? 'Cash')) === 'cash')) ?></span></button>
                <button type="button" class="doc-tab" data-cash-filter="card" aria-pressed="false">Card / Online <span><?= count(array_filter($recentPayments, static fn ($p) => $classifyMethod((string) ($p['payment_method'] ?? '')) === 'card')) ?></span></button>
                <button type="button" class="doc-tab" data-cash-filter="hmo" aria-pressed="false">HMO / PhilHealth <span><?= count(array_filter($recentPayments, static fn ($p) => $classifyMethod((string) ($p['payment_method'] ?? '')) === 'hmo')) ?></span></button>
            </div>

            <div class="doc-tl-list" id="cash-tl-list">
                <?php foreach ($recentPayments as $pIdx => $py):
                    $mCat    = $classifyMethod((string) ($py['payment_method'] ?? 'Cash'));
                    $tintIdx = $pIdx % 4;
                    $ptLabel = (string) ($py['patient_name'] ?? 'Patient');
                    $orNo    = (string) ($py['receipt_no'] ?? 'OR-1001');
                ?>
                    <div class="doc-tl-row status-done" data-method="<?= e($mCat) ?>">
                        <div class="doc-tl-time" style="font-size:13px; color:var(--teal-800); font-weight:700;"><?= e($orNo) ?></div>
                        <div class="doc-tl-rail" aria-hidden="true">
                            <span class="doc-tl-line"></span>
                            <span class="doc-tl-dot"></span>
                        </div>
                        <div class="doc-tl-card-wrap">
                            <div class="doc-tl-card">
                                <div class="doc-tl-select" style="cursor:default;">
                                    <span class="doc-av tint-<?= $tintIdx ?>"><?= e(initials($ptLabel, 3)) ?></span>
                                    <span class="doc-tl-person">
                                        <strong><?= e($ptLabel) ?></strong>
                                        <small>Bill <?= e($py['bill_no'] ?? '—') ?> · <?= e($py['paid_at'] ?? '') ?></small>
                                    </span>
                                </div>
                                <span class="doc-chip chip-scheduled">
                                    <i></i><?= e(format_money($py['amount_paid'] ?? 0)) ?> · <?= e($py['payment_method'] ?? 'Cash') ?>
                                </span>
                                <div class="doc-tl-act">
                                    <a class="doc-act-btn act-outline" style="min-width:118px;" href="<?= e(url(['page' => 'payment-history', 'detail' => 'receipt', 'or' => $orNo])) ?>">
                                        <?= icon('printer', 14) ?>&nbsp;Receipt
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
                <div class="doc-tl-empty" id="cash-tl-empty" style="<?= $recentPayments ? 'display:none;' : '' ?>">
                    No payments match this filter.
                </div>
            </div>
        </section>

        <!-- Right Side Column: Next Bill Focus + Discharge Clearance -->
        <div class="doc-side-col">
            <?php if ($focusBill): ?>
                <section class="doc-focus-card" aria-label="Next bill to collect">
                    <div class="doc-focus-top">
                        <span class="doc-focus-eyebrow">Pending collection</span>
                        <span class="doc-focus-chip chip-active"><i></i><?= e($focusBill['status']) ?></span>
                    </div>
                    <h2 class="doc-focus-name"><?= e($focusBill['patient']) ?></h2>
                    <div class="doc-focus-when"><?= e($focusBill['bill_no']) ?> · Issued <?= e($focusBill['issued']) ?></div>

                    <div class="doc-focus-box">
                        <div><span>Total charges</span><strong><?= e(format_money($focusBill['total'])) ?></strong></div>
                        <div><span>Amount paid</span><strong><?= e(format_money($focusBill['paid'])) ?></strong></div>
                        <div><span>Balance due</span><strong style="color:#b45309;"><?= e(format_money($focusBill['balance'])) ?></strong></div>
                    </div>

                    <div class="doc-focus-actions">
                        <a class="doc-focus-primary" href="<?= e(url(['page' => 'process-payment', 'bill' => $focusBill['bill_no']])) ?>">Collect payment</a>
                        <a class="doc-focus-secondary" href="<?= e(url(['page' => 'unpaid-bills'])) ?>">All bills</a>
                    </div>
                </section>
            <?php else: ?>
                <section class="doc-focus-card" aria-label="All bills settled">
                    <div class="doc-focus-top">
                        <span class="doc-focus-eyebrow">Billing queue</span>
                        <span class="doc-focus-chip chip-scheduled"><i></i>Settled</span>
                    </div>
                    <h2 class="doc-focus-name">All bills settled</h2>
                    <div class="doc-focus-when">No outstanding balances right now.</div>
                    <div class="doc-focus-actions">
                        <a class="doc-focus-primary" href="<?= e(url(['page' => 'payment-history'])) ?>">View payment history</a>
                    </div>
                </section>
            <?php endif; ?>

            <section class="doc-ward-card" aria-label="Pending bills and clearance">
                <div class="doc-card-head">
                    <h2>Bills &amp; clearance</h2>
                    <a class="doc-textlink" href="<?= e(url(['page' => 'discharge-clearance'])) ?>">Clearance &rarr;</a>
                </div>
                <p class="doc-ward-sub">Invoices awaiting payment &amp; inpatient billing clearance</p>

                <?php if ($unpaidBills): ?>
                    <div style="margin-top:16px; display:flex; flex-direction:column; gap:10px;">
                        <?php foreach (array_slice($unpaidBills, 0, 4) as $ub): ?>
                            <div class="doc-ward-patient" style="margin-top:0; padding:14px 16px; flex-direction:row; align-items:center; justify-content:space-between; gap:10px;">
                                <div class="doc-ward-person" style="min-width:0;">
                                    <span class="doc-ward-av"><?= e(initials($ub['patient'], 3)) ?></span>
                                    <div style="min-width:0;">
                                        <strong><?= e($ub['patient']) ?></strong>
                                        <span><?= e($ub['bill_no']) ?> · Due <?= e(format_money($ub['balance'])) ?></span>
                                    </div>
                                </div>
                                <a class="doc-act-btn act-navy" style="height:36px; min-width:86px; padding:0 14px; font-size:12.5px;" href="<?= e(url(['page' => 'process-payment', 'bill' => $ub['bill_no']])) ?>">Collect</a>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="doc-ward-patient" style="text-align:center; padding:24px 16px; color:var(--gray-500);">
                        <strong>No pending bills</strong>
                        <p style="margin:4px 0 0; font-size:12.5px;"><?= count($waitingClearance) ?> inpatient(s) awaiting discharge clearance.</p>
                    </div>
                <?php endif; ?>

                <div class="doc-ward-actions">
                    <a class="doc-ward-primary" href="<?= e(url(['page' => 'daily-report'])) ?>">End-of-Day Report</a>
                    <a class="doc-ward-secondary" href="<?= e(url(['page' => 'unpaid-bills'])) ?>">Open</a>
                </div>
            </section>
        </div>
    </div>

    <footer class="doc-dash-footer">
        <?= icon('shield', 15) ?>
        <span>West Metro Medical Center · Veterans Ave. Ext., Zamboanga City · Data Privacy Act compliant</span>
        <span aria-hidden="true">·</span>
        <span>WMMC Cashier Desk</span>
    </footer>
</div>

<script>
(function () {
    var tabs = document.querySelectorAll('[data-cash-filter]');
    var rows = document.querySelectorAll('#cash-tl-list .doc-tl-row');
    var emptyEl = document.getElementById('cash-tl-empty');
    tabs.forEach(function (btn) {
        btn.addEventListener('click', function () {
            tabs.forEach(function (b) { b.classList.remove('is-on'); b.setAttribute('aria-pressed', 'false'); });
            btn.classList.add('is-on');
            btn.setAttribute('aria-pressed', 'true');
            var key = btn.getAttribute('data-cash-filter') || 'all';
            var vis = 0;
            rows.forEach(function (r) {
                var ok = (key === 'all' || r.getAttribute('data-method') === key);
                r.style.display = ok ? '' : 'none';
                if (ok) vis++;
            });
            if (emptyEl) emptyEl.style.display = vis === 0 ? '' : 'none';
        });
    });
})();
</script>
