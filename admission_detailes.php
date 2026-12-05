<?php
// admission_detailes.php
require_once __DIR__ . '/db.php';

$preselectedCampus = trim($_GET['campus'] ?? '');
$admissionSuccess = null;
$admissionError = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_admission'])) {
    $studentName    = trim($_POST['student_name'] ?? '');
    $fatherName     = trim($_POST['father_name'] ?? '');
    $dob            = trim($_POST['dob'] ?? '');
    $gender         = trim($_POST['gender'] ?? '');
    $gradeApplying  = trim($_POST['grade_applying'] ?? '');
    $campus         = trim($_POST['campus'] ?? '');
    $phone          = trim($_POST['phone'] ?? '');
    $email          = trim($_POST['email'] ?? '');
    $previousSchool = trim($_POST['previous_school'] ?? '');
    $address        = trim($_POST['address'] ?? '');

    if ($studentName === '' || $fatherName === '' || $dob === '' || $gender === '' || $gradeApplying === '' || $campus === '' || $phone === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $address === '') {
        $admissionError = "Please complete all required fields with a valid email address.";
    } else {
        $appNo = "ES-ADM-" . date("Y") . "-" . strtoupper(substr(md5(uniqid((string)mt_rand(), true)), 0, 5));
        $conn = getDbConnection();
        if ($conn) {
            $stmt = $conn->prepare("INSERT INTO admissions (application_no, student_name, father_name, dob, gender, grade_applying, campus, phone, email, previous_school, address) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            if ($stmt) {
                $stmt->bind_param("sssssssssss", $appNo, $studentName, $fatherName, $dob, $gender, $gradeApplying, $campus, $phone, $email, $previousSchool, $address);
                if ($stmt->execute()) {
                    $admissionSuccess = [
                        'application_no' => $appNo,
                        'student_name' => $studentName,
                        'father_name' => $fatherName,
                        'grade_applying' => $gradeApplying,
                        'campus' => $campus,
                        'phone' => $phone,
                        'email' => $email,
                        'submitted_at' => date("d M Y, h:i A")
                    ];
                } else {
                    $admissionError = "Could not save your application right now. Please try again.";
                }
                $stmt->close();
            }
        } else {
            $admissionError = "Database connection unavailable. Please make sure MySQL is running.";
        }
    }
}

$feeStructure = [
  ["level" => "Pre-Primary (Playgroup – Prep)", "age" => "3 – 5 Years", "admission_fee" => "Rs 15,000", "monthly_fee" => "Rs 6,500", "annual_charges" => "Rs 5,000"],
  ["level" => "Primary (Grade 1 – Grade 5)", "age" => "6 – 10 Years", "admission_fee" => "Rs 18,000", "monthly_fee" => "Rs 7,500", "annual_charges" => "Rs 6,000"],
  ["level" => "Middle (Grade 6 – Grade 8)", "age" => "11 – 13 Years", "admission_fee" => "Rs 20,000", "monthly_fee" => "Rs 8,500", "annual_charges" => "Rs 7,000"],
  ["level" => "Secondary (S.S.C Part I & II)", "age" => "14 – 16 Years", "admission_fee" => "Rs 22,000", "monthly_fee" => "Rs 9,800", "annual_charges" => "Rs 8,000"],
];

$campusList = [
  "Elite Scholar Main Campus (Karachi)",
  "Elite Scholar North Campus (Karachi)",
  "Elite Scholar South Campus (Karachi)",
  "Elite Scholar East Campus (Lahore)",
  "Elite Scholar West Campus (Lahore)",
  "Elite Scholar Central Campus (Islamabad)",
  "Elite Scholar STEM Campus (Islamabad)",
  "Elite Scholar City Campus (Peshawar)",
  "Elite Scholar River Campus (Multan)",
  "Elite Scholar Garden Campus (Faisalabad)"
];

$pageTitle = "Admission Details & Online Form — Elite Scholar";
$extraHead = <<<'HTML'
  <style>
    .step-badge {
      width: 48px; height: 48px;
      border-radius: 50%;
      background: #102E50;
      color: #fff;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      font-weight: 700;
      font-size: 1.2rem;
      margin-bottom: 12px;
    }
    .step-card {
      border: 1px solid rgba(16,46,80,0.1);
      border-radius: 14px;
      padding: 24px;
      height: 100%;
      background: #fff;
      box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    }
    .admission-form-wrap {
      background: #fff;
      border-radius: 16px;
      padding: 32px;
      box-shadow: 0 8px 28px rgba(16,46,80,0.1);
      border-top: 5px solid #102E50;
    }
  </style>
HTML;

include __DIR__ . '/nav.php';
?>

<section class="page-hero">
  <div class="container">
    <h1>Admissions <?= date("Y") ?>–<?= date("Y") + 1 ?></h1>
    <p>Transparent admission procedure, merit-based scholarships, fee structure, and instant online application.</p>
    <a href="#applyOnline" class="btn btn-warning rounded-pill px-4 fw-semibold mt-3 text-dark">
      <i class="bi bi-pencil-square me-1"></i> Fill Online Admission Form
    </a>
  </div>
</section>

<!-- Admission Process Steps -->
<section class="container my-5">
  <h2 class="text-center mb-4" style="font-family:'Pacifico',cursive; color:#102E50;">4-Step Admission Procedure</h2>
  <div class="row g-4 text-center">
    <div class="col-md-6 col-lg-3" data-aos="fade-up">
      <div class="step-card">
        <div class="step-badge">1</div>
        <h5 class="fw-bold" style="color:#102E50;">Online Registration</h5>
        <p class="small text-secondary mb-0">Submit the online admission inquiry or visit your nearest campus admission office.</p>
      </div>
    </div>
    <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="100">
      <div class="step-card">
        <div class="step-badge">2</div>
        <h5 class="fw-bold" style="color:#102E50;">Entry Assessment</h5>
        <p class="small text-secondary mb-0">Written test in English, Mathematics, and Urdu/Science tailored to the grade applied for.</p>
      </div>
    </div>
    <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="200">
      <div class="step-card">
        <div class="step-badge">3</div>
        <h5 class="fw-bold" style="color:#102E50;">Parent Interview</h5>
        <p class="small text-secondary mb-0">Interactive meeting with the Campus Principal to align on student goals and values.</p>
      </div>
    </div>
    <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="300">
      <div class="step-card">
        <div class="step-badge">4</div>
        <h5 class="fw-bold" style="color:#102E50;">Fee Challan &amp; Enrollment</h5>
        <p class="small text-secondary mb-0">Submit required documents, clear the admission challan, and receive your Roll Number.</p>
      </div>
    </div>
  </div>
</section>

<!-- Fee Structure & Documents -->
<section class="py-5 bg-light">
  <div class="container">
    <div class="row g-4 align-items-stretch">
      <div class="col-lg-8">
        <div class="bg-white p-4 rounded-4 shadow-sm h-100">
          <h4 class="fw-bold mb-3" style="color:#102E50;"><i class="bi bi-cash-coin me-2"></i>Fee Structure Overview</h4>
          <div class="table-responsive">
            <table class="table table-hover align-middle">
              <thead style="background:#102E50; color:#fff;">
                <tr>
                  <th>Academic Level</th>
                  <th>Age Criteria</th>
                  <th>Admission Fee (One-Time)</th>
                  <th>Monthly Tuition</th>
                  <th>Annual Charges</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($feeStructure as $f): ?>
                  <tr>
                    <td class="fw-semibold"><?= htmlspecialchars($f['level']) ?></td>
                    <td><?= htmlspecialchars($f['age']) ?></td>
                    <td><?= htmlspecialchars($f['admission_fee']) ?></td>
                    <td class="text-success fw-bold"><?= htmlspecialchars($f['monthly_fee']) ?></td>
                    <td><?= htmlspecialchars($f['annual_charges']) ?></td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
          <div class="alert alert-info small mb-0 mt-2">
            <i class="bi bi-info-circle-fill me-1"></i>
            <strong>Scholarships Available:</strong> Up to 50% tuition fee concession for merit position holders and deserving students via the <a href="donation.php" class="alert-link">Elite Scholars Scholarship Fund</a>.
          </div>
        </div>
      </div>

      <div class="col-lg-4">
        <div class="bg-white p-4 rounded-4 shadow-sm h-100">
          <h4 class="fw-bold mb-3" style="color:#102E50;"><i class="bi bi-file-earmark-check me-2"></i>Required Documents</h4>
          <ul class="list-group list-group-flush small">
            <li class="list-group-item"><i class="bi bi-check-circle-fill text-success me-2"></i>Copy of Student Birth Certificate / B-Form</li>
            <li class="list-group-item"><i class="bi bi-check-circle-fill text-success me-2"></i>Copy of Parent / Guardian CNIC</li>
            <li class="list-group-item"><i class="bi bi-check-circle-fill text-success me-2"></i>4 Passport-size Recent Photographs</li>
            <li class="list-group-item"><i class="bi bi-check-circle-fill text-success me-2"></i>School Leaving Certificate (for Grade 2+)</li>
            <li class="list-group-item"><i class="bi bi-check-circle-fill text-success me-2"></i>Last Academic Report Card</li>
          </ul>
          <a href="downloads.php" class="btn btn-outline-primary btn-sm w-100 mt-3">
            <i class="bi bi-download me-1"></i> Download Printable Admission Form
          </a>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Online Admission Application Form -->
<section class="container my-5" id="applyOnline">
  <div class="row justify-content-center">
    <div class="col-lg-10">
      <?php if ($admissionSuccess): ?>
        <div class="admission-form-wrap border-success">
          <div class="text-center mb-4">
            <i class="bi bi-patch-check-fill text-success" style="font-size:3.2rem;"></i>
            <h2 class="fw-bold mt-2" style="color:#102E50;">Application Submitted Successfully!</h2>
            <p class="text-muted">Please save or print your Application Slip below for entry test verification.</p>
          </div>
          <div class="border rounded-3 p-4 bg-light">
            <div class="row g-3">
              <div class="col-md-6"><strong>Application No:</strong> <span class="badge bg-primary fs-6"><?= htmlspecialchars($admissionSuccess['application_no']) ?></span></div>
              <div class="col-md-6"><strong>Submitted On:</strong> <?= htmlspecialchars($admissionSuccess['submitted_at']) ?></div>
              <div class="col-md-6"><strong>Student Name:</strong> <?= htmlspecialchars($admissionSuccess['student_name']) ?></div>
              <div class="col-md-6"><strong>Father / Guardian:</strong> <?= htmlspecialchars($admissionSuccess['father_name']) ?></div>
              <div class="col-md-6"><strong>Class Applied For:</strong> <?= htmlspecialchars($admissionSuccess['grade_applying']) ?></div>
              <div class="col-md-6"><strong>Preferred Campus:</strong> <?= htmlspecialchars($admissionSuccess['campus']) ?></div>
              <div class="col-md-6"><strong>Phone:</strong> <?= htmlspecialchars($admissionSuccess['phone']) ?></div>
              <div class="col-md-6"><strong>Email:</strong> <?= htmlspecialchars($admissionSuccess['email']) ?></div>
            </div>
          </div>
          <div class="mt-4 d-flex gap-2 justify-content-center no-print">
            <button onclick="window.print()" class="btn btn-primary" style="background:#102E50;"><i class="bi bi-printer me-1"></i> Print Application Slip</button>
            <a href="admission_detailes.php" class="btn btn-outline-secondary">Submit Another Application</a>
          </div>
        </div>
      <?php else: ?>
        <div class="admission-form-wrap">
          <h2 class="text-center mb-1" style="font-family:'Pacifico',cursive; color:#102E50;">Online Admission Form</h2>
          <p class="text-center text-muted mb-4">Fill in accurate student details to book an admission assessment test.</p>

          <?php if ($admissionError !== ''): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($admissionError) ?></div>
          <?php endif; ?>

          <form method="POST" action="admission_detailes.php#applyOnline">
            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label fw-semibold">Student Full Name *</label>
                <input type="text" name="student_name" class="form-control" required placeholder="e.g. Ayesha Khan">
              </div>
              <div class="col-md-6">
                <label class="form-label fw-semibold">Father / Guardian Name *</label>
                <input type="text" name="father_name" class="form-control" required placeholder="e.g. Tariq Khan">
              </div>
              <div class="col-md-4">
                <label class="form-label fw-semibold">Date of Birth *</label>
                <input type="date" name="dob" class="form-control" required>
              </div>
              <div class="col-md-4">
                <label class="form-label fw-semibold">Gender *</label>
                <select name="gender" class="form-select" required>
                  <option value="">-- Select --</option>
                  <option value="Male">Male</option>
                  <option value="Female">Female</option>
                </select>
              </div>
              <div class="col-md-4">
                <label class="form-label fw-semibold">Grade Applying For *</label>
                <select name="grade_applying" class="form-select" required>
                  <option value="">-- Select Class --</option>
                  <option>Playgroup</option>
                  <option>Nursery</option>
                  <option>Prep / KG</option>
                  <option>Grade 1</option>
                  <option>Grade 2</option>
                  <option>Grade 3</option>
                  <option>Grade 4</option>
                  <option>Grade 5</option>
                  <option>Grade 6</option>
                  <option>Grade 7</option>
                  <option>Grade 8</option>
                  <option>S.S.C Part I</option>
                  <option>S.S.C Part II</option>
                </select>
              </div>
              <div class="col-md-6">
                <label class="form-label fw-semibold">Preferred Campus *</label>
                <select name="campus" class="form-select" required>
                  <option value="">-- Select Campus --</option>
                  <?php foreach ($campusList as $cp): ?>
                    <option value="<?= htmlspecialchars($cp) ?>" <?= ($preselectedCampus !== '' && stripos($cp, $preselectedCampus) !== false) ? 'selected' : '' ?>>
                      <?= htmlspecialchars($cp) ?>
                    </option>
                  <?php endforeach; ?>
                  <?php if ($preselectedCampus !== ''): ?>
                    <option value="<?= htmlspecialchars($preselectedCampus) ?>" selected><?= htmlspecialchars($preselectedCampus) ?></option>
                  <?php endif; ?>
                </select>
              </div>
              <div class="col-md-6">
                <label class="form-label fw-semibold">Previous School (if any)</label>
                <input type="text" name="previous_school" class="form-control" placeholder="Previous school name">
              </div>
              <div class="col-md-6">
                <label class="form-label fw-semibold">Parent Phone / WhatsApp *</label>
                <input type="text" name="phone" class="form-control" required placeholder="+92 3XX XXXXXXX">
              </div>
              <div class="col-md-6">
                <label class="form-label fw-semibold">Parent Email Address *</label>
                <input type="email" name="email" class="form-control" required placeholder="parent@example.com">
              </div>
              <div class="col-12">
                <label class="form-label fw-semibold">Residential Address *</label>
                <textarea name="address" class="form-control" rows="2" required placeholder="Complete home address"></textarea>
              </div>
              <div class="col-12 text-center mt-4">
                <button type="submit" name="submit_admission" class="btn btn-lg px-5 text-white rounded-pill" style="background:#102E50;">
                  <i class="bi bi-check2-circle me-2"></i>Submit Online Application
                </button>
              </div>
            </div>
          </form>
        </div>
      <?php endif; ?>
    </div>
  </div>
</section>

<?php include __DIR__ . '/footer.php'; ?>
