<?php
// student_portal.php
session_start();
require_once __DIR__ . '/db.php';

if (isset($_GET['logout'])) {
    unset($_SESSION['student_roll']);
    header("Location: student_portal.php");
    exit;
}

$loginError = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['student_login'])) {
    $rollNo = strtoupper(trim($_POST['roll_no'] ?? ''));
    $password = $_POST['password'] ?? '';

    $conn = getDbConnection();
    if ($conn && $rollNo !== '' && $password !== '') {
        $stmt = $conn->prepare("SELECT * FROM students WHERE roll_no = ? LIMIT 1");
        if ($stmt) {
            $stmt->bind_param("s", $rollNo);
            $stmt->execute();
            $res = $stmt->get_result();
            $studentRow = $res ? $res->fetch_assoc() : null;
            $stmt->close();

            if ($studentRow && password_verify($password, $studentRow['password_hash'])) {
                $_SESSION['student_roll'] = $studentRow['roll_no'];
                header("Location: student_portal.php");
                exit;
            } else {
                $loginError = "Invalid Roll Number or Password. Try demo credentials below.";
            }
        }
    } else {
        $loginError = "Please enter both Roll Number and Password.";
    }
}

$student = null;
$results = [];
if (!empty($_SESSION['student_roll'])) {
    $conn = getDbConnection();
    if ($conn) {
        $stmt = $conn->prepare("SELECT * FROM students WHERE roll_no = ? LIMIT 1");
        $stmt->bind_param("s", $_SESSION['student_roll']);
        $stmt->execute();
        $res = $stmt->get_result();
        $student = $res ? $res->fetch_assoc() : null;
        $stmt->close();

        if ($student) {
            $rStmt = $conn->prepare("SELECT * FROM student_results WHERE roll_no = ? ORDER BY id ASC");
            $rStmt->bind_param("s", $student['roll_no']);
            $rStmt->execute();
            $rRes = $rStmt->get_result();
            while ($rRes && ($row = $rRes->fetch_assoc())) {
                $results[] = $row;
            }
            $rStmt->close();
        } else {
            unset($_SESSION['student_roll']);
        }
    }
}

$pageTitle = "Student Portal — Elite Scholar";
$extraHead = <<<'HTML'
  <style>
    .portal-login-card {
      max-width: 480px;
      margin: 0 auto;
      border-radius: 16px;
      box-shadow: 0 10px 30px rgba(16,46,80,0.12);
      border-top: 5px solid #102E50;
      padding: 32px;
      background: #fff;
    }
    .kpi-card {
      border-radius: 14px;
      padding: 20px;
      color: #fff;
      box-shadow: 0 6px 16px rgba(0,0,0,0.1);
    }
    .portal-section-card {
      background: #fff;
      border-radius: 14px;
      padding: 24px;
      box-shadow: 0 5px 18px rgba(16,46,80,0.08);
      border: 1px solid rgba(16,46,80,0.08);
    }
  </style>
HTML;

include __DIR__ . '/nav.php';
?>

<section class="page-hero no-print">
  <div class="container">
    <h1>Student Portal</h1>
    <p>Access academic results, attendance records, fee challan status, class timetable, and campus notices.</p>
  </div>
</section>

<div class="container my-5">
  <?php if (!$student): ?>
    <div class="portal-login-card" data-aos="fade-up">
      <div class="text-center mb-4">
        <i class="bi bi-person-badge-fill" style="font-size:3rem; color:#102E50;"></i>
        <h3 class="fw-bold mt-2" style="color:#102E50;">Student Sign In</h3>
        <p class="small text-muted mb-0">Enter your Roll Number and Portal Password</p>
      </div>

      <?php if ($loginError !== ''): ?>
        <div class="alert alert-danger small"><?= htmlspecialchars($loginError) ?></div>
      <?php endif; ?>

      <form method="POST" action="student_portal.php">
        <div class="mb-3">
          <label for="rollNoInput" class="form-label fw-semibold">Roll Number</label>
          <input type="text" name="roll_no" id="rollNoInput" class="form-control" placeholder="e.g. ES-2026-101" required>
        </div>
        <div class="mb-3">
          <label for="passwordInput" class="form-label fw-semibold">Password</label>
          <input type="password" name="password" id="passwordInput" class="form-control" placeholder="Enter password" required>
        </div>
        <button type="submit" name="student_login" class="btn w-100 text-white py-2 fw-semibold rounded-pill" style="background:#102E50;">
          <i class="bi bi-box-arrow-in-right me-1"></i> Login to Dashboard
        </button>
      </form>

      <div class="mt-4 p-3 bg-light rounded-3 border">
        <div class="small fw-bold text-dark mb-2"><i class="bi bi-key-fill text-warning me-1"></i> Demo Student Accounts (Password: <code>elite123</code>)</div>
        <div class="d-flex flex-wrap gap-2">
          <button type="button" class="btn btn-outline-primary btn-sm demo-fill" data-roll="ES-2026-101">ES-2026-101 (Hamza)</button>
          <button type="button" class="btn btn-outline-primary btn-sm demo-fill" data-roll="ES-2026-102">ES-2026-102 (Ayesha)</button>
          <button type="button" class="btn btn-outline-primary btn-sm demo-fill" data-roll="ES-2026-103">ES-2026-103 (Bilal)</button>
        </div>
      </div>
    </div>

    <script>
      document.querySelectorAll('.demo-fill').forEach(btn => {
        btn.addEventListener('click', () => {
          document.getElementById('rollNoInput').value = btn.dataset.roll;
          document.getElementById('passwordInput').value = 'elite123';
        });
      });
    </script>
  <?php else: ?>
    <?php
      $totalMax = 0;
      $totalObtained = 0;
      foreach ($results as $r) {
          $totalMax += (int)$r['total_marks'];
          $totalObtained += (int)$r['obtained_marks'];
      }
      $percentage = $totalMax > 0 ? round(($totalObtained / $totalMax) * 100, 1) : 0;
    ?>
    <!-- Top Student Welcome Bar -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 p-4 rounded-4 bg-light border">
      <div>
        <span class="badge bg-primary mb-1"><?= htmlspecialchars($student['roll_no']) ?></span>
        <h3 class="fw-bold mb-1" style="color:#102E50;">Welcome, <?= htmlspecialchars($student['full_name']) ?></h3>
        <p class="text-muted mb-0 small">
          S/D of <?= htmlspecialchars($student['father_name']) ?> • <?= htmlspecialchars($student['grade']) ?> (Section <?= htmlspecialchars($student['section']) ?>) • <?= htmlspecialchars($student['campus']) ?>
        </p>
      </div>
      <div class="d-flex gap-2 mt-3 mt-md-0 no-print">
        <button onclick="window.print()" class="btn btn-outline-primary btn-sm rounded-pill px-3"><i class="bi bi-printer me-1"></i> Print Report Card</button>
        <a href="student_portal.php?logout=1" class="btn btn-danger btn-sm rounded-pill px-3"><i class="bi bi-box-arrow-right me-1"></i> Logout</a>
      </div>
    </div>

    <!-- KPI Cards -->
    <div class="row g-3 mb-4">
      <div class="col-6 col-lg-3">
        <div class="kpi-card" style="background:linear-gradient(135deg,#102E50,#1c4e86);">
          <div class="small text-white-50">Attendance</div>
          <div class="fs-2 fw-bold"><?= (int)$student['attendance_pct'] ?>%</div>
          <div class="progress mt-2" style="height:6px;">
            <div class="progress-bar bg-warning" style="width:<?= (int)$student['attendance_pct'] ?>%"></div>
          </div>
        </div>
      </div>
      <div class="col-6 col-lg-3">
        <div class="kpi-card" style="background:linear-gradient(135deg,#0f766e,#14b8a6);">
          <div class="small text-white-50">Exam Aggregate</div>
          <div class="fs-2 fw-bold"><?= $percentage ?>%</div>
          <div class="small">GPA: <?= htmlspecialchars($student['gpa']) ?> / 4.00</div>
        </div>
      </div>
      <div class="col-6 col-lg-3">
        <div class="kpi-card" style="background:linear-gradient(135deg,<?= $student['fee_status'] === 'Paid' ? '#15803d,#22c55e' : '#b45309,#f59e0b' ?>);">
          <div class="small text-white-50">Monthly Fee Status</div>
          <div class="fs-2 fw-bold"><?= htmlspecialchars($student['fee_status']) ?></div>
          <div class="small">Challan: <?= htmlspecialchars($student['challan_no'] ?? 'N/A') ?> (Rs <?= number_format((int)$student['fee_amount']) ?>)</div>
        </div>
      </div>
      <div class="col-6 col-lg-3">
        <div class="kpi-card" style="background:linear-gradient(135deg,#4338ca,#6366f1);">
          <div class="small text-white-50">Academic Term</div>
          <div class="fs-2 fw-bold">Term II</div>
          <div class="small">Session <?= date("Y") ?>–<?= date("Y") + 1 ?></div>
        </div>
      </div>
    </div>

    <div class="row g-4">
      <!-- Exam Result Sheet -->
      <div class="col-lg-8">
        <div class="portal-section-card h-100">
          <h4 class="fw-bold mb-3" style="color:#102E50;"><i class="bi bi-journal-check me-2"></i>Official Examination Result</h4>
          <div class="table-responsive">
            <table class="table table-bordered align-middle">
              <thead style="background:#102E50; color:#fff;">
                <tr>
                  <th>Subject</th>
                  <th class="text-center">Total Marks</th>
                  <th class="text-center">Obtained</th>
                  <th class="text-center">Grade</th>
                  <th>Remarks</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($results as $r): ?>
                  <tr>
                    <td class="fw-semibold"><?= htmlspecialchars($r['subject']) ?></td>
                    <td class="text-center"><?= (int)$r['total_marks'] ?></td>
                    <td class="text-center fw-bold"><?= (int)$r['obtained_marks'] ?></td>
                    <td class="text-center"><span class="badge bg-success"><?= htmlspecialchars($r['grade_letter']) ?></span></td>
                    <td class="small text-secondary"><?= htmlspecialchars($r['remarks']) ?></td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
              <tfoot class="table-light fw-bold">
                <tr>
                  <td>Grand Total</td>
                  <td class="text-center"><?= $totalMax ?></td>
                  <td class="text-center text-primary"><?= $totalObtained ?></td>
                  <td class="text-center"><?= $percentage ?>%</td>
                  <td>Promoted / Excellent Standing</td>
                </tr>
              </tfoot>
            </table>
          </div>
        </div>
      </div>

      <!-- Profile & Notices -->
      <div class="col-lg-4">
        <div class="portal-section-card mb-4">
          <h5 class="fw-bold mb-3" style="color:#102E50;"><i class="bi bi-person-lines-fill me-2"></i>Student Profile</h5>
          <ul class="list-unstyled small mb-0">
            <li class="mb-2"><strong>Roll No:</strong> <?= htmlspecialchars($student['roll_no']) ?></li>
            <li class="mb-2"><strong>Class:</strong> <?= htmlspecialchars($student['grade']) ?> — <?= htmlspecialchars($student['section']) ?></li>
            <li class="mb-2"><strong>Campus:</strong> <?= htmlspecialchars($student['campus']) ?></li>
            <li class="mb-2"><strong>Email:</strong> <?= htmlspecialchars($student['email'] ?? 'N/A') ?></li>
            <li><strong>Parent Contact:</strong> <?= htmlspecialchars($student['phone'] ?? 'N/A') ?></li>
          </ul>
        </div>

        <div class="portal-section-card no-print">
          <h5 class="fw-bold mb-3" style="color:#102E50;"><i class="bi bi-bell-fill text-warning me-2"></i>Campus Notices</h5>
          <div class="border-start border-4 border-primary ps-3 mb-3">
            <div class="fw-semibold small">Parent-Teacher Meeting (PTM)</div>
            <div class="text-muted" style="font-size:0.82rem;">Scheduled this Saturday from 9:00 AM to 1:00 PM at your campus.</div>
          </div>
          <div class="border-start border-4 border-success ps-3 mb-3">
            <div class="fw-semibold small">Annual Science &amp; Robotics Exhibition</div>
            <div class="text-muted" style="font-size:0.82rem;">Project registrations open till the 20th of this month.</div>
          </div>
          <a href="downloads.php" class="btn btn-outline-primary btn-sm w-100 rounded-pill">Download Date Sheet &amp; Syllabus</a>
        </div>
      </div>
    </div>

    <!-- Weekly Timetable -->
    <div class="portal-section-card mt-4 no-print">
      <h4 class="fw-bold mb-3" style="color:#102E50;"><i class="bi bi-calendar3 me-2"></i>Weekly Class Timetable</h4>
      <div class="table-responsive">
        <table class="table table-striped table-sm align-middle text-center">
          <thead class="table-dark">
            <tr>
              <th>Day</th>
              <th>08:00 – 09:00</th>
              <th>09:00 – 10:00</th>
              <th>10:30 – 11:30</th>
              <th>11:30 – 12:30</th>
              <th>12:30 – 01:30</th>
            </tr>
          </thead>
          <tbody>
            <tr><td class="fw-bold">Monday</td><td>English</td><td>Mathematics</td><td>Physics / Science</td><td>Urdu</td><td>Computer Lab</td></tr>
            <tr><td class="fw-bold">Tuesday</td><td>Mathematics</td><td>Chemistry / GK</td><td>English</td><td>Islamiat</td><td>Library / Sports</td></tr>
            <tr><td class="fw-bold">Wednesday</td><td>Physics / Science</td><td>English</td><td>Mathematics</td><td>Pakistan Studies</td><td>Computer Science</td></tr>
            <tr><td class="fw-bold">Thursday</td><td>Urdu</td><td>Mathematics</td><td>Science Lab</td><td>English</td><td>Debate / Art Club</td></tr>
            <tr><td class="fw-bold">Friday</td><td>Islamiat</td><td>Mathematics</td><td>English</td><td>Quiz / Assessment</td><td>Early Dismissal</td></tr>
          </tbody>
        </table>
      </div>
    </div>
  <?php endif; ?>
</div>

<?php include __DIR__ . '/footer.php'; ?>
