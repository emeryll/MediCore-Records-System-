<?php
declare(strict_types=1);

$orNo      = trim((string) ($_GET['or'] ?? ''));
$billNo    = trim((string) ($_GET['bill'] ?? ''));
$autoPrint = isset($_GET['print']);

$payment = null;
foreach ($state['payments'] ?? [] as $py) {
    if ($orNo !== '' && strcasecmp((string) ($py['receipt_no'] ?? ''), $orNo) === 0) {
        $payment = $py;
        break;
    }
    if ($billNo !== '' && strcasecmp((string) ($py['bill_no'] ?? ''), $billNo) === 0) {
        $payment = $py;
        break;
    }
}

// Fallback if looking up by bill_no and no payment record was saved yet
if ($payment === null && $billNo !== '') {
    foreach ($state['bills'] ?? [] as $idx => $b) {
        $norm = normalize_bill_row($b, $idx);
        if (strcasecmp($norm['bill_no'], $billNo) === 0) {
            $payment = [
                'receipt_no'      => 'OR-B' . substr($norm['bill_no'], 5),
                'bill_no'         => $norm['bill_no'],
                'patient_name'    => $norm['patient'],
                'amount_paid'     => $norm['paid'],
                'amount_received' => $norm['paid'],
                'change_due'      => 0.0,
                'payment_method'  => 'Official Statement',
                'reference_no'    => 'SETTLED',
                'cashier_name'    => 'Billing Cashier',
                'paid_date'       => $norm['issued'],
                'paid_at'         => $norm['issued'],
                'items'           => $norm['items'],
            ];
            break;
        }
    }
}

$retPage   = (string) ($_GET['from_page'] ?? ($_GET['page'] ?? 'payment-history'));
if ($retPage === 'receipt' || $retPage === '') {
    $retPage = ($role === 'Admin') ? 'sales-records' : (($role === 'Patient') ? 'bills' : 'payment-history');
}
$backUrl   = url(['page' => $retPage]);
$backLabel = $retPage === 'sales-records' ? '← Back to reports' : ($retPage === 'bills' ? '← Back to bills' : '← Back to payment history');

if ($payment === null): ?>
    <a class="back-link" href="<?= e($backUrl) ?>"><?= e($backLabel) ?></a>
    <?= filtered_empty('Official receipt not found.') ?>
<?php return; endif;

$ptRec   = find_patient_record($state, (string) ($payment['patient_name'] ?? ''));
$mrnStr  = $ptRec ? patient_mrn_display($ptRec) : format_mrn($ptRec[8] ?? 'MRN-001001');
$ptHin   = $ptRec[3] ?? '—';
$matchedBill = null;
foreach ($state['bills'] ?? [] as $bIdx => $b) {
    $nb = normalize_bill_row($b, $bIdx);
    if (strcasecmp($nb['bill_no'], (string) ($payment['bill_no'] ?? '')) === 0) {
        $matchedBill = $nb;
        break;
    }
}
$receiptPtAddr = !empty($matchedBill['patient_address']) ? $matchedBill['patient_address'] : ($ptRec[7] ?? ($ptRec['address'] ?? '—'));
$items   = (!empty($payment['items']) && is_array($payment['items']))
    ? $payment['items']
    : default_bill_items(parse_money($payment['amount_paid'] ?? 0));

$actions = '<div class="button-pair">'
    . button('Back', ['variant' => 'secondary', 'href' => $backUrl])
    . '<button type="button" class="btn btn-primary" onclick="window.print()">' . icon('printer', 17) . '<span>Print Receipt</span></button>'
    . '</div>';
?>
<a class="back-link" href="<?= e($backUrl) ?>"><?= e($backLabel) ?></a>

<?= page_title(
    'Official Receipt ' . ($payment['receipt_no'] ?? 'OR-1001'),
    'Bill ' . ($payment['bill_no'] ?? '—') . ' · Issued ' . ($payment['paid_at'] ?? ''),
    $actions
) ?>

<div class="invoice" id="printable-receipt">
    <div class="invoice-head">
        <div>
            <?= logo() ?>
            <p style="font-size:11px; color:var(--gray-500); margin-top:6px;">
                <?= e(APP_ADDRESS) ?> · Tel: <?= e(APP_PHONE) ?> · Official Hospital Payment Receipt
            </p>
        </div>
        <div style="text-align:right;">
            <?= badge('OFFICIAL RECEIPT', 'success') ?>
            <div style="margin-top:8px; font-size:16px; font-weight:800; color:var(--navy-900);">
                <?= e($payment['receipt_no'] ?? 'OR-1001') ?>
            </div>
            <div style="font-size:11px; color:var(--gray-500);">
                Date: <?= e($payment['paid_at'] ?? date('M d, Y · H:i')) ?>
            </div>
        </div>
    </div>

    <div class="invoice-parties receipt-parties">
        <div>
            <span>Received From (Patient)</span>
            <strong><?= e($payment['patient_name'] ?? '—') ?></strong>
            <p>
                MRN: <code><?= e($mrnStr ?: '—') ?></code><br>
                PhilHealth / HMO: <?= e($ptHin) ?><br>
                Address: <?= e($receiptPtAddr) ?>
            </p>
        </div>
        <div>
            <span>Invoice &amp; Payment Details</span>
            <strong>Bill No. <?= e($payment['bill_no'] ?? '—') ?></strong>
            <p>
                Payment Method: <b><?= e($payment['payment_method'] ?? 'Cash') ?></b><br>
                Reference No.: <?= e(($payment['reference_no'] ?? '—') !== '' ? $payment['reference_no'] : '—') ?>
                <?php if (!empty($payment['proof_path'])): ?>
                    <br><span style="color:var(--teal-700); font-weight:600;">📎 Attached Proof: <a href="<?= e($payment['proof_path']) ?>" target="_blank" style="text-decoration:underline; font-weight:700;">View Claim Document</a></span>
                <?php endif; ?>
            </p>
        </div>
        <div>
            <span>Hospital &amp; Cashier</span>
            <strong><?= e(APP_FACILITY) ?></strong>
            <p>
                Cashier: <b><?= e($payment['cashier_name'] ?? current_user_name($role)) ?></b><br>
                Status: Paid / Verified
            </p>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Itemized Charge Description</th>
                <th style="width:75px; text-align:center;">Qty</th>
                <th style="width:120px; text-align:right;">Rate</th>
                <th style="width:120px; text-align:right;">Amount</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($items as $line): ?>
                <tr>
                    <td><?= e((string) ($line[0] ?? 'Hospital service')) ?></td>
                    <td style="text-align:center;"><?= e((string) ($line[1] ?? '1')) ?></td>
                    <td style="text-align:right;"><?= e(format_money(parse_money((string) ($line[2] ?? '0')))) ?></td>
                    <td style="text-align:right;"><strong><?= e(format_money(parse_money((string) ($line[3] ?? '0')))) ?></strong></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div style="width: 320px; margin-left: auto; padding-top: 18px; display: grid; gap: 8px; font-size: 12px;">
        <div style="display:flex; justify-content:space-between; color:var(--gray-600);">
            <span>Amount Received</span>
            <strong><?= e(format_money($payment['amount_received'] ?? ($payment['amount_paid'] ?? 0))) ?></strong>
        </div>
        <div style="display:flex; justify-content:space-between; color:var(--gray-600);">
            <span>Change Due</span>
            <strong><?= e(format_money($payment['change_due'] ?? 0)) ?></strong>
        </div>
        <div class="invoice-total" style="width:100%; padding:14px 0 6px; border-top:2px solid var(--gray-200);">
            <span style="font-weight:700; color:var(--navy-900);">Amount Paid</span>
            <strong><?= e(format_money($payment['amount_paid'] ?? 0)) ?></strong>
        </div>
    </div>

    <div style="margin-top:28px; padding-top:18px; border-top:1px dashed var(--gray-200); display:flex; justify-content:space-between; align-items:end; font-size:11px; color:var(--gray-500);">
        <div>
            Thank you for choosing <strong><?= e(APP_FACILITY) ?></strong>.<br>
            Keep this official receipt for your medical, PhilHealth, and HMO records.
        </div>
        <div style="text-align:right;">
            <div style="border-top:1px solid var(--gray-400); padding-top:5px; min-width:180px; color:var(--navy-900); font-weight:600;">
                <?= e($payment['cashier_name'] ?? current_user_name($role)) ?>
            </div>
            <span>Authorized Cashier Signature</span>
        </div>
    </div>
</div>
