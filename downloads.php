<?php
// downloads.php
$resources = [
  [
    "id" => "admission-form",
    "category" => "Admissions",
    "title" => "Printable Admission Application Form (" . date("Y") . ")",
    "size" => "HTML / Print PDF",
    "desc" => "Official student registration form with guardian declaration and required documents checklist.",
    "icon" => "bi-file-earmark-person-fill text-primary"
  ],
  [
    "id" => "academic-calendar",
    "category" => "Academic",
    "title" => "Annual Academic Calendar " . date("Y") . "–" . (date("Y") + 1),
    "size" => "HTML / Print PDF",
    "desc" => "Term schedules, mid-year & final examination dates, PTM days, and national holidays.",
    "icon" => "bi-calendar-event-fill text-success"
  ],
  [
    "id" => "syllabus-guide",
    "category" => "Syllabus",
    "title" => "Primary & Secondary Syllabus Overview",
    "size" => "HTML / Print PDF",
    "desc" => "Subject breakdown, textbook list, and weekly assessment structure from Playgroup to S.S.C Part II.",
    "icon" => "bi-book-half text-info"
  ],
  [
    "id" => "exam-datesheet",
    "category" => "Examinations",
    "title" => "Term II Examination Date Sheet",
    "size" => "HTML / Print PDF",
    "desc" => "Exam timings, reporting instructions, and grade-wise schedule for all campuses.",
    "icon" => "bi-clock-history text-warning"
  ],
  [
    "id" => "code-of-conduct",
    "category" => "Policies",
    "title" => "Student Uniform & Code of Conduct",
    "size" => "HTML / Print PDF",
    "desc" => "Summer & winter uniform guidelines, attendance policy, and campus discipline charter.",
    "icon" => "bi-shield-check text-danger"
  ],
  [
    "id" => "scholarship-form",
    "category" => "Scholarships",
    "title" => "Merit & Need-Based Scholarship Application",
    "size" => "HTML / Print PDF",
    "desc" => "Eligibility criteria and fee concession request form for deserving students.",
    "icon" => "bi-award-fill text-primary"
  ]
];

if (isset($_GET['download'])) {
    $id = $_GET['download'];
    $selected = null;
    foreach ($resources as $r) {
        if ($r['id'] === $id) {
            $selected = $r;
            break;
        }
    }
    if ($selected) {
        header('Content-Type: text/html; charset=utf-8');
        header('Content-Disposition: attachment; filename="Elite_Scholars_' . $selected['id'] . '.html"');
        echo "<!DOCTYPE html><html><head><meta charset='UTF-8'><title>" . htmlspecialchars($selected['title']) . "</title>";
        echo "<style>body{font-family:Arial,sans-serif;max-width:800px;margin:40px auto;line-height:1.6;color:#222;}h1{color:#102E50;border-bottom:3px solid #102E50;padding-bottom:10px;}.box{background:#f8f9fa;padding:20px;border-radius:8px;margin-top:20px;}</style></head><body>";
        echo "<h1>Elite Scholars — " . htmlspecialchars($selected['title']) . "</h1>";
        echo "<p><strong>Category:</strong> " . htmlspecialchars($selected['category']) . " | <strong>Generated:</strong> " . date("d M Y") . "</p>";
        echo "<div class='box'><p>" . htmlspecialchars($selected['desc']) . "</p>";
        echo "<p><strong>Instructions:</strong> Please print this document or submit it at your nearest Elite Scholars Campus Admission Office (Head Office: 123 Elite Road, Lahore | Helpline: +92 300 1234567).</p></div>";
        echo "<p style='margin-top:30px;font-size:12px;color:#666;'>&copy; " . date("Y") . " Elite Scholars Educational Network. All rights reserved.</p></body></html>";
        exit;
    }
}

$pageTitle = "Downloads Center — Elite Scholar";
$extraHead = <<<'HTML'
  <style>
    .dl-card {
      border-radius: 14px;
      padding: 24px;
      background: #fff;
      box-shadow: 0 5px 18px rgba(16,46,80,0.08);
      border: 1px solid rgba(16,46,80,0.08);
      transition: transform 0.25s ease;
      height: 100%;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
    }
    .dl-card:hover { transform: translateY(-5px); }
  </style>
HTML;

include __DIR__ . '/nav.php';
?>

<section class="page-hero">
  <div class="container">
    <h1>Downloads Center</h1>
    <p>Access official admission forms, academic calendars, examination date sheets, syllabus outlines, and student policies.</p>
  </div>
</section>

<div class="container my-5">
  <div class="row g-4">
    <?php foreach ($resources as $r): ?>
      <div class="col-md-6 col-lg-4" data-aos="fade-up">
        <div class="dl-card">
          <div>
            <div class="d-flex justify-content-between align-items-center mb-3">
              <i class="bi <?= htmlspecialchars($r['icon']) ?>" style="font-size:2.2rem;"></i>
              <span class="badge bg-light text-dark border"><?= htmlspecialchars($r['category']) ?></span>
            </div>
            <h5 class="fw-bold" style="color:#102E50;"><?= htmlspecialchars($r['title']) ?></h5>
            <p class="small text-secondary"><?= htmlspecialchars($r['desc']) ?></p>
          </div>
          <div class="d-flex justify-content-between align-items-center pt-3 border-top">
            <small class="text-muted"><?= htmlspecialchars($r['size']) ?></small>
            <a href="downloads.php?download=<?= urlencode($r['id']) ?>" class="btn btn-sm text-white rounded-pill px-3" style="background:#102E50;">
              <i class="bi bi-download me-1"></i> Download
            </a>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</div>

<?php include __DIR__ . '/footer.php'; ?>
