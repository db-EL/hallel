<?php
$pageTitle = 'Payment status';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/payments.php';

$reference = trim((string) ($_GET['reference'] ?? ''));
$payment = $reference !== '' ? find_payment_by_reference($reference) : null;
$status = 'pending';
$error = '';

if (!$payment) {
    $error = 'Payment record not found.';
} else {
    try {
        $response = verify_paystack_transaction($reference);
        $gatewayData = $response['data'] ?? [];
        $payment = update_payment_after_verify($reference, $gatewayData);
        $status = $payment['status'];
    } catch (Throwable $e) {
        $error = $e->getMessage();
    }
}
?>
<section class="page-banner">
  <div class="container narrow">
    <span class="section-tag">Payment</span>
    <h1><?= $status === 'success' ? 'Payment confirmed' : 'Payment status' ?></h1>
    <p><?= $status === 'success' ? 'Your payment was verified successfully.' : 'Review the status of your checkout below.' ?></p>
  </div>
</section>
<section class="section">
  <div class="container narrow">
    <div class="panel payment-status-card">
      <?php if ($error): ?>
        <div class="alert error"><?= e($error) ?></div>
      <?php elseif ($payment): ?>
        <div class="status-badge status-<?= e($payment['status']) ?>"><?= e(strtoupper($payment['status'])) ?></div>
        <h2><?= e($payment['work_title']) ?></h2>
        <div class="payment-summary">
          <div class="meta-item"><span>Reference</span><strong><?= e($payment['reference']) ?></strong></div>
          <div class="meta-item"><span>Customer email</span><strong><?= e($payment['customer_email']) ?></strong></div>
          <div class="meta-item"><span>Amount</span><strong><?= money($payment['amount']) ?></strong></div>
          <div class="meta-item"><span>Gateway</span><strong>Paystack</strong></div>
          <div class="meta-item"><span>Gateway status</span><strong><?= e($payment['gateway_status']) ?></strong></div>
        </div>
        <?php if ($payment['status'] === 'success'): ?>
          <p class="help-text">The designer dashboard has also been updated with this payment record.</p>
          <div class="dashboard-cta-row">
            <a class="btn" href="work-detail.php?id=<?= (int) $payment['work_id'] ?>">Back to work</a>
            <a class="btn btn-outline" href="gallery.php">Browse more works</a>
          </div>
        <?php else: ?>
          <p class="help-text">If your payment was interrupted, you can return to the work page and start checkout again.</p>
          <a class="btn" href="work-detail.php?id=<?= (int) $payment['work_id'] ?>">Return to work</a>
        <?php endif; ?>
      <?php else: ?>
        <div class="alert error">No payment information was supplied.</div>
      <?php endif; ?>
    </div>
  </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
