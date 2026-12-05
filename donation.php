<?php
// donation.php
require_once __DIR__ . '/db.php';

$donationReceipt = null;
$donationError = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_donation'])) {
    $donorName     = trim($_POST['donor_name'] ?? '');
    $email         = trim($_POST['email'] ?? '');
    $phone         = trim($_POST['phone'] ?? '');
    $fundType      = trim($_POST['fund_type'] ?? '');
    $amount        = (float)($_POST['amount'] ?? 0);
    $paymentMethod = trim($_POST['payment_method'] ?? '');
    $message       = trim($_POST['message'] ?? '');

    if ($donorName === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $fundType === '' || $amount <= 0 || $paymentMethod === '') {
        $donationError = "Please enter your name, a valid email, fund category, and a positive contribution amount.";
    } else {
        $receiptNo = "ES-DON-" . date("Y") . "-" . strtoupper(substr(md5(uniqid((string)mt_rand(), true)), 0, 5));
        $conn = getDbConnection();
        if ($conn) {
            $stmt = $conn->prepare("INSERT INTO donations (receipt_no, donor_name, email, phone, fund_type, amount, payment_method, message) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            if ($stmt) {
                $stmt->bind_param("sssssdss", $receiptNo, $donorName, $email, $phone, $fundType, $amount, $paymentMethod, $message);
                if ($stmt->execute()) {
                    $donationReceipt = [
                        'receipt_no' => $receiptNo,
                        'donor_name' => $donorName,
                        'fund_type' => $fundType,
                        'amount' => $amount,
                        'payment_method' => $paymentMethod,
                        'date' => date("d M Y, h:i A")
                    ];
                }
                $stmt->close();
            }
        }
    }
}

$pageTitle = "Scholarships & Donation — Elite Scholar";
include __DIR__ . '/nav.php';
?>

<section class="page-hero">
  <div class="container">
    <h1>Scholarships &amp; Education Fund</h1>
    <p>Support deserving scholars, orphan sponsorships, science lab upgrades, and community literacy across Pakistan.</p>
  </div>
</section>

<div class="container my-5">
  <div class="row g-4 align-items-stretch">
    <div class="col-lg-5">
      <div class="p-4 rounded-4 text-white h-100 shadow" style="background:linear-gradient(145deg,#102E50,#1a4b82);">
        <h3 class="mb-3" style="font-family:'Pacifico',cursive;">Why Your Contribution Matters</h3>
        <p class="small text-white-75 mb-4">100% of Zakat and Scholarship donations directly fund student tuition, uniforms, and textbooks for underprivileged bright minds.</p>
        <div class="p-3 rounded-3 mb-3" style="background:rgba(255,255,255,0.1);">
          <h6 class="fw-bold text-warning mb-1"><i class="bi bi-mortarboard-fill me-2"></i>Rs 7,500 / Month</h6>
          <p class="small mb-0">Sponsors full monthly tuition &amp; books for one deserving primary student.</p>
        </div>
        <div class="p-3 rounded-3 mb-3" style="background:rgba(255,255,255,0.1);">
          <h6 class="fw-bold text-warning mb-1"><i class="bi bi-pc-display me-2"></i>Rs 25,000</h6>
          <p class="small mb-0">Equips a school computer &amp; STEM robotics workstation.</p>
        </div>
        <div class="p-3 rounded-3" style="background:rgba(255,255,255,0.1);">
          <h6 class="fw-bold text-warning mb-1"><i class="bi bi-book-fill me-2"></i>Rs 90,000 / Year</h6>
          <p class="small mb-0">Covers a full-year merit scholarship for an S.S.C candidate.</p>
        </div>
      </div>
    </div>

    <div class="col-lg-7">
      <div class="p-4 rounded-4 bg-white shadow border-top border-4 border-primary h-100">
        <?php if ($donationReceipt): ?>
          <div class="text-center py-4">
            <i class="bi bi-heart-fill text-danger" style="font-size:3rem;"></i>
            <h3 class="fw-bold mt-2" style="color:#102E50;">JazakAllah Khair! Thank You for Your Support</h3>
            <p class="text-muted">Your donation pledge has been recorded with our Finance &amp; Scholarship Office.</p>
            <div class="bg-light rounded-3 p-3 text-start my-3 border">
              <div><strong>Receipt Reference:</strong> <span class="badge bg-primary"><?= htmlspecialchars($donationReceipt['receipt_no']) ?></span></div>
              <div><strong>Donor Name:</strong> <?= htmlspecialchars($donationReceipt['donor_name']) ?></div>
              <div><strong>Fund Category:</strong> <?= htmlspecialchars($donationReceipt['fund_type']) ?></div>
              <div><strong>Amount:</strong> Rs <?= number_format($donationReceipt['amount'], 2) ?></div>
              <div><strong>Method:</strong> <?= htmlspecialchars($donationReceipt['payment_method']) ?></div>
              <div><strong>Date:</strong> <?= htmlspecialchars($donationReceipt['date']) ?></div>
            </div>
            <button onclick="window.print()" class="btn btn-outline-primary btn-sm me-2 no-print"><i class="bi bi-printer me-1"></i>Print Receipt</button>
            <a href="donation.php" class="btn btn-primary btn-sm no-print" style="background:#102E50;">Make Another Pledge</a>
          </div>
        <?php else: ?>
          <h3 class="fw-bold mb-3" style="color:#102E50;">Make a Scholarship Contribution</h3>
          <?php if ($donationError !== ''): ?>
            <div class="alert alert-danger small"><?= htmlspecialchars($donationError) ?></div>
          <?php endif; ?>
          <form method="POST" action="donation.php">
            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label fw-semibold">Full Name *</label>
                <input type="text" name="donor_name" class="form-control" required placeholder="Your Name">
              </div>
              <div class="col-md-6">
                <label class="form-label fw-semibold">Email Address *</label>
                <input type="email" name="email" class="form-control" required placeholder="name@example.com">
              </div>
              <div class="col-md-6">
                <label class="form-label fw-semibold">Phone (optional)</label>
                <input type="text" name="phone" class="form-control" placeholder="+92 3XX XXXXXXX">
              </div>
              <div class="col-md-6">
                <label class="form-label fw-semibold">Fund Category *</label>
                <select name="fund_type" class="form-select" required>
                  <option value="">-- Select Fund --</option>
                  <option value="Zakat / Student Scholarship">Zakat / Student Scholarship</option>
                  <option value="Orphan Education Sponsorship">Orphan Education Sponsorship</option>
                  <option value="Science & STEM Lab Upgrade">Science &amp; STEM Lab Upgrade</option>
                  <option value="Library & Textbooks Fund">Library &amp; Textbooks Fund</option>
                </select>
              </div>
              <div class="col-md-6">
                <label class="form-label fw-semibold">Amount (PKR) *</label>
                <input type="number" name="amount" min="500" step="100" class="form-control" required placeholder="e.g. 7500">
              </div>
              <div class="col-md-6">
                <label class="form-label fw-semibold">Payment Method *</label>
                <select name="payment_method" class="form-select" required>
                  <option value="">-- Select --</option>
                  <option value="Bank Transfer (IBFT)">Bank Transfer (IBFT)</option>
                  <option value="JazzCash / Easypaisa">JazzCash / Easypaisa</option>
                  <option value="Campus Accounts Office">Campus Accounts Office</option>
                </select>
              </div>
              <div class="col-12">
                <label class="form-label fw-semibold">Dedication / Message (optional)</label>
                <textarea name="message" class="form-control" rows="2" placeholder="Optional note..."></textarea>
              </div>
              <div class="col-12">
                <button type="submit" name="submit_donation" class="btn w-100 text-white py-2 fw-semibold rounded-pill" style="background:#102E50;">
                  <i class="bi bi-heart-fill me-2"></i>Submit Contribution Pledge
                </button>
              </div>
            </div>
          </form>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<?php include __DIR__ . '/footer.php'; ?>
