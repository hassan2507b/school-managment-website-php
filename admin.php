<?php
// admin.php — Staff / Admin Dashboard for Admissions, Feedbacks, Signups & Donations
session_start();
require_once __DIR__ . '/db.php';

if (isset($_GET['logout'])) {
    unset($_SESSION['elite_admin']);
    header("Location: admin.php");
    exit;
}

$adminUser = "admin";
$adminPass = "elite123";
$loginError = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['admin_login'])) {
    $u = trim($_POST['username'] ?? '');
    $p = $_POST['password'] ?? '';
    if ($u === $adminUser && $p === $adminPass) {
        $_SESSION['elite_admin'] = true;
        header("Location: admin.php");
        exit;
    } else {
        $loginError = "Invalid admin username or password.";
    }
}

$isLoggedIn = !empty($_SESSION['elite_admin']);
$conn = getDbConnection();

// Handle status updates when logged in
if ($isLoggedIn && $conn && $_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update_feedback_status'])) {
        $fid = (int)($_POST['feedback_id'] ?? 0);
        $newStatus = $_POST['new_status'] ?? 'Pending';
        if ($fid > 0 && in_array($newStatus, ['Pending', 'In Progress', 'Resolved'], true)) {
            $st = $conn->prepare("UPDATE feedbacks SET status = ? WHERE id = ?");
            $st->bind_param("si", $newStatus, $fid);
            $st->execute();
            $st->close();
        }
    }
    if (isset($_POST['update_admission_status'])) {
        $aid = (int)($_POST['admission_id'] ?? 0);
        $newStatus = $_POST['new_status'] ?? 'Under Review';
        if ($aid > 0 && in_array($newStatus, ['Under Review', 'Test Scheduled', 'Approved', 'Waitlisted'], true)) {
            $st = $conn->prepare("UPDATE admissions SET status = ? WHERE id = ?");
            $st->bind_param("si", $newStatus, $aid);
            $st->execute();
            $st->close();
        }
    }
}

$admissions = [];
$feedbacks = [];
$signups = [];
$donations = [];

if ($isLoggedIn && $conn) {
    if ($res = $conn->query("SELECT * FROM admissions ORDER BY id DESC LIMIT 50")) {
        while ($row = $res->fetch_assoc()) $admissions[] = $row;
    }
    if ($res = $conn->query("SELECT * FROM feedbacks WHERE full_name <> '' ORDER BY id DESC LIMIT 50")) {
        while ($row = $res->fetch_assoc()) $feedbacks[] = $row;
    }
    if ($res = $conn->query("SELECT * FROM signups ORDER BY id DESC LIMIT 50")) {
        while ($row = $res->fetch_assoc()) $signups[] = $row;
    }
    if ($res = $conn->query("SELECT * FROM donations ORDER BY id DESC LIMIT 50")) {
        while ($row = $res->fetch_assoc()) $donations[] = $row;
    }
}

$pageTitle = "Staff & Admin Portal — Elite Scholar";
include __DIR__ . '/nav.php';
?>

<section class="page-hero">
  <div class="container">
    <h1>Staff &amp; Admin Dashboard</h1>
    <p>Manage online admission applications, parent feedback tickets, newsletter signups, and scholarship donations.</p>
  </div>
</section>

<div class="container my-5">
  <?php if (!$isLoggedIn): ?>
    <div class="mx-auto bg-white p-4 rounded-4 shadow border-top border-4 border-primary" style="max-width:440px;">
      <div class="text-center mb-3">
        <i class="bi bi-shield-lock-fill" style="font-size:2.8rem; color:#102E50;"></i>
        <h4 class="fw-bold mt-2" style="color:#102E50;">Admin Sign In</h4>
      </div>
      <?php if ($loginError !== ''): ?>
        <div class="alert alert-danger small"><?= htmlspecialchars($loginError) ?></div>
      <?php endif; ?>
      <form method="POST" action="admin.php">
        <div class="mb-3">
          <label class="form-label fw-semibold">Username</label>
          <input type="text" name="username" id="adminUser" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label fw-semibold">Password</label>
          <input type="password" name="password" id="adminPass" class="form-control" required>
        </div>
        <button type="submit" name="admin_login" class="btn w-100 text-white rounded-pill" style="background:#102E50;">Login</button>
      </form>
      <div class="mt-3 p-2 bg-light rounded small text-center border">
        Demo Staff Login: <code>admin</code> / <code>elite123</code>
        <button type="button" class="btn btn-link btn-sm p-0 ms-2" onclick="document.getElementById('adminUser').value='admin';document.getElementById('adminPass').value='elite123';">Fill</button>
      </div>
    </div>
  <?php else: ?>
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h4 class="fw-bold mb-0" style="color:#102E50;">Administration Overview</h4>
      <a href="admin.php?logout=1" class="btn btn-danger btn-sm rounded-pill px-3"><i class="bi bi-box-arrow-right me-1"></i>Logout</a>
    </div>

    <div class="row g-3 mb-4 text-center">
      <div class="col-6 col-md-3"><div class="p-3 rounded-3 bg-primary text-white"><div class="fs-3 fw-bold"><?= count($admissions) ?></div><div class="small">Admissions</div></div></div>
      <div class="col-6 col-md-3"><div class="p-3 rounded-3 bg-success text-white"><div class="fs-3 fw-bold"><?= count($feedbacks) ?></div><div class="small">Feedbacks</div></div></div>
      <div class="col-6 col-md-3"><div class="p-3 rounded-3 bg-info text-white"><div class="fs-3 fw-bold"><?= count($signups) ?></div><div class="small">Signups</div></div></div>
      <div class="col-6 col-md-3"><div class="p-3 rounded-3 bg-warning text-dark"><div class="fs-3 fw-bold"><?= count($donations) ?></div><div class="small">Donations</div></div></div>
    </div>

    <ul class="nav nav-tabs mb-3" id="adminTabs" role="tablist">
      <li class="nav-item"><button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tabAdmissions" type="button">Admissions</button></li>
      <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#tabFeedbacks" type="button">Contact / Feedbacks</button></li>
      <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#tabSignups" type="button">Signups</button></li>
      <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#tabDonations" type="button">Donations</button></li>
    </ul>

    <div class="tab-content bg-white p-3 rounded-3 shadow-sm border">
      <!-- Admissions Tab -->
      <div class="tab-pane fade show active" id="tabAdmissions">
        <?php if (empty($admissions)): ?>
          <p class="text-muted mb-0">No online admission applications submitted yet.</p>
        <?php else: ?>
          <div class="table-responsive">
            <table class="table table-sm table-hover align-middle small">
              <thead class="table-light"><tr><th>App No</th><th>Student</th><th>Grade</th><th>Campus</th><th>Phone</th><th>Status</th><th>Update</th></tr></thead>
              <tbody>
                <?php foreach ($admissions as $a): ?>
                  <tr>
                    <td class="fw-bold"><?= htmlspecialchars($a['application_no']) ?></td>
                    <td><?= htmlspecialchars($a['student_name']) ?><br><span class="text-muted">S/D <?= htmlspecialchars($a['father_name']) ?></span></td>
                    <td><?= htmlspecialchars($a['grade_applying']) ?></td>
                    <td><?= htmlspecialchars($a['campus']) ?></td>
                    <td><?= htmlspecialchars($a['phone']) ?></td>
                    <td><span class="badge bg-info text-dark"><?= htmlspecialchars($a['status']) ?></span></td>
                    <td>
                      <form method="POST" class="d-flex gap-1">
                        <input type="hidden" name="admission_id" value="<?= (int)$a['id'] ?>">
                        <select name="new_status" class="form-select form-select-sm">
                          <?php foreach (['Under Review', 'Test Scheduled', 'Approved', 'Waitlisted'] as $stOpt): ?>
                            <option <?= $a['status'] === $stOpt ? 'selected' : '' ?>><?= $stOpt ?></option>
                          <?php endforeach; ?>
                        </select>
                        <button type="submit" name="update_admission_status" class="btn btn-sm btn-primary">Save</button>
                      </form>
                    </td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        <?php endif; ?>
      </div>

      <!-- Feedbacks Tab -->
      <div class="tab-pane fade" id="tabFeedbacks">
        <?php if (empty($feedbacks)): ?>
          <p class="text-muted mb-0">No feedback messages submitted yet.</p>
        <?php else: ?>
          <div class="table-responsive">
            <table class="table table-sm table-hover align-middle small">
              <thead class="table-light"><tr><th>ID</th><th>Sender</th><th>Subject</th><th>Message</th><th>Status</th><th>Update</th></tr></thead>
              <tbody>
                <?php foreach ($feedbacks as $f): ?>
                  <tr>
                    <td>#<?= (int)$f['id'] ?></td>
                    <td><strong><?= htmlspecialchars($f['full_name']) ?></strong><br><span class="text-muted"><?= htmlspecialchars($f['email']) ?></span></td>
                    <td><?= htmlspecialchars($f['subject']) ?><br><span class="text-muted"><?= htmlspecialchars($f['department'] ?? '') ?></span></td>
                    <td style="max-width:260px;"><?= htmlspecialchars($f['message']) ?></td>
                    <td><span class="badge bg-secondary"><?= htmlspecialchars($f['status']) ?></span></td>
                    <td>
                      <form method="POST" class="d-flex gap-1">
                        <input type="hidden" name="feedback_id" value="<?= (int)$f['id'] ?>">
                        <select name="new_status" class="form-select form-select-sm">
                          <?php foreach (['Pending', 'In Progress', 'Resolved'] as $stOpt): ?>
                            <option <?= $f['status'] === $stOpt ? 'selected' : '' ?>><?= $stOpt ?></option>
                          <?php endforeach; ?>
                        </select>
                        <button type="submit" name="update_feedback_status" class="btn btn-sm btn-primary">Save</button>
                      </form>
                    </td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        <?php endif; ?>
      </div>

      <!-- Signups Tab -->
      <div class="tab-pane fade" id="tabSignups">
        <?php if (empty($signups)): ?>
          <p class="text-muted mb-0">No newsletter signups yet.</p>
        <?php else: ?>
          <div class="table-responsive">
            <table class="table table-sm table-hover small">
              <thead class="table-light"><tr><th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Date</th></tr></thead>
              <tbody>
                <?php foreach ($signups as $s): ?>
                  <tr>
                    <td><?= (int)$s['id'] ?></td>
                    <td><?= htmlspecialchars($s['name']) ?></td>
                    <td><?= htmlspecialchars($s['email']) ?></td>
                    <td><?= htmlspecialchars($s['phone']) ?></td>
                    <td><?= htmlspecialchars($s['created_at']) ?></td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        <?php endif; ?>
      </div>

      <!-- Donations Tab -->
      <div class="tab-pane fade" id="tabDonations">
        <?php if (empty($donations)): ?>
          <p class="text-muted mb-0">No scholarship donations recorded yet.</p>
        <?php else: ?>
          <div class="table-responsive">
            <table class="table table-sm table-hover small">
              <thead class="table-light"><tr><th>Receipt</th><th>Donor</th><th>Fund</th><th>Amount</th><th>Method</th><th>Date</th></tr></thead>
              <tbody>
                <?php foreach ($donations as $d): ?>
                  <tr>
                    <td class="fw-bold"><?= htmlspecialchars($d['receipt_no']) ?></td>
                    <td><?= htmlspecialchars($d['donor_name']) ?><br><span class="text-muted"><?= htmlspecialchars($d['email']) ?></span></td>
                    <td><?= htmlspecialchars($d['fund_type']) ?></td>
                    <td class="text-success fw-bold">Rs <?= number_format((float)$d['amount'], 2) ?></td>
                    <td><?= htmlspecialchars($d['payment_method']) ?></td>
                    <td><?= htmlspecialchars($d['created_at']) ?></td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        <?php endif; ?>
      </div>
    </div>
  <?php endif; ?>
</div>

<?php include __DIR__ . '/footer.php'; ?>
