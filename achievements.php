<?php
// achievements.php
$achievements = [
  [
    "category" => "Academic",
    "year" => "2026",
    "title" => "1st Position in S.S.C Board Examinations",
    "winner" => "Zainab Fatima (Main Campus, Karachi)",
    "desc" => "Secured 98.4% overall marks in Matriculation Science Group across the Provincial Board.",
    "badge" => "Board Topper",
    "icon" => "bi-award-fill text-warning"
  ],
  [
    "category" => "Science & Tech",
    "year" => "2025",
    "title" => "National Robotics & STEM Olympiad Champions",
    "winner" => "Team Alpha Bots (STEM Campus, Islamabad)",
    "desc" => "Won Gold Medal among 140 schools nationwide for autonomous solar irrigation prototype.",
    "badge" => "Gold Medal",
    "icon" => "bi-cpu-fill text-primary"
  ],
  [
    "category" => "Sports",
    "year" => "2025",
    "title" => "All-Pakistan Inter-School Cricket & Athletics Trophy",
    "winner" => "Elite Scholars Under-16 Squad",
    "desc" => "Undefeated championship run in Lahore Region Inter-School Sports Festival.",
    "badge" => "Champions",
    "icon" => "bi-trophy-fill text-success"
  ],
  [
    "category" => "Arts & Debate",
    "year" => "2025",
    "title" => "National Bilingual Declamation Contest Winner",
    "winner" => "Hamza Tariq (North Campus, Lahore)",
    "desc" => "Awarded Best Speaker Trophy in English & Urdu parliamentary debate finals.",
    "badge" => "Best Speaker",
    "icon" => "bi-mic-fill text-danger"
  ],
  [
    "category" => "Academic",
    "year" => "2024",
    "title" => "99.2% A+ & A Grade Ratio in O-Levels & Matric",
    "winner" => "Elite Scholars Academic Network",
    "desc" => "Over 1,850 distinctions achieved across Science, Mathematics, and Computer Studies.",
    "badge" => "99.2% Pass",
    "icon" => "bi-mortarboard-fill text-info"
  ],
  [
    "category" => "Science & Tech",
    "year" => "2024",
    "title" => "Young Innovators Coding Marathon Winner",
    "winner" => "Tech Campus Students (Gujranwala)",
    "desc" => "Built an accessible Urdu-English literacy learning app for primary school children.",
    "badge" => "1st Place",
    "icon" => "bi-code-slash text-primary"
  ]
];

$toppers = [
  ["name" => "Zainab Fatima", "score" => "1082 / 1100", "exam" => "S.S.C Part II", "campus" => "Main Campus, Karachi", "img" => "https://images.unsplash.com/photo-1544005313-94ddf0286df2?w=400&h=400&fit=crop&crop=faces"],
  ["name" => "Muhammad Usman", "score" => "1075 / 1100", "exam" => "S.S.C Part II", "campus" => "North Campus, Lahore", "img" => "https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?w=400&h=400&fit=crop&crop=faces"],
  ["name" => "Hira Mansoor", "score" => "9 A*s", "exam" => "Cambridge O-Levels", "campus" => "Central Campus, Islamabad", "img" => "https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=400&h=400&fit=crop&crop=faces"],
  ["name" => "Saad Abdullah", "score" => "1068 / 1100", "exam" => "S.S.C Part II", "campus" => "Science Campus, Sukkur", "img" => "https://images.unsplash.com/photo-1500648767791-00dcc994a43e?w=400&h=400&fit=crop&crop=faces"],
];

$pageTitle = "Achievements & Honors — Elite Scholar";
$extraHead = <<<'HTML'
  <style>
    .ach-card {
      border: 1px solid rgba(16,46,80,0.08);
      border-radius: 16px;
      padding: 24px;
      background: #fff;
      box-shadow: 0 6px 18px rgba(16,46,80,0.07);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
      height: 100%;
    }
    .ach-card:hover {
      transform: translateY(-6px);
      box-shadow: 0 12px 26px rgba(16,46,80,0.14);
    }
    .ach-icon {
      width: 56px;
      height: 56px;
      border-radius: 14px;
      background: #f0f4f9;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      font-size: 1.7rem;
      margin-bottom: 14px;
    }
    .topper-card {
      border-radius: 16px;
      overflow: hidden;
      background: #fff;
      box-shadow: 0 6px 18px rgba(0,0,0,0.09);
      text-align: center;
      padding: 24px 16px;
      transition: transform 0.3s ease;
    }
    .topper-card:hover { transform: translateY(-6px); }
    .topper-card img {
      width: 110px;
      height: 110px;
      border-radius: 50%;
      object-fit: cover;
      border: 4px solid #102E50;
      margin-bottom: 12px;
    }
    .filter-pill.active {
      background: #102E50 !important;
      color: #fff !important;
      border-color: #102E50 !important;
    }
  </style>
HTML;

include __DIR__ . '/nav.php';
?>

<section class="page-hero">
  <div class="container">
    <h1>Our Achievements &amp; Honors</h1>
    <p>Celebrating decades of board positions, national STEM triumphs, sports championships, and character excellence.</p>
  </div>
</section>

<!-- Highlight Stats -->
<section class="container my-5">
  <div class="row g-3 text-center">
    <div class="col-6 col-md-3" data-aos="fade-up">
      <div class="p-4 rounded-4 text-white" style="background:#102E50;">
        <h2 class="fw-bold mb-1">1,850+</h2>
        <div class="small text-white-50">Board Distinctions</div>
      </div>
    </div>
    <div class="col-6 col-md-3" data-aos="fade-up" data-aos-delay="100">
      <div class="p-4 rounded-4 text-white" style="background:#1a4b82;">
        <h2 class="fw-bold mb-1">120+</h2>
        <div class="small text-white-50">National Trophies</div>
      </div>
    </div>
    <div class="col-6 col-md-3" data-aos="fade-up" data-aos-delay="200">
      <div class="p-4 rounded-4 text-white" style="background:#102E50;">
        <h2 class="fw-bold mb-1">99.2%</h2>
        <div class="small text-white-50">Annual Pass Rate</div>
      </div>
    </div>
    <div class="col-6 col-md-3" data-aos="fade-up" data-aos-delay="300">
      <div class="p-4 rounded-4 text-white" style="background:#1a4b82;">
        <h2 class="fw-bold mb-1">31 Yrs</h2>
        <div class="small text-white-50">Academic Legacy</div>
      </div>
    </div>
  </div>
</section>

<!-- Filterable Awards -->
<section class="container my-5">
  <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
    <h2 class="mb-0" style="font-family:'Pacifico',cursive; color:#102E50;">Hall of Excellence</h2>
    <div class="d-flex flex-wrap gap-2" id="achFilters">
      <button class="btn btn-outline-primary btn-sm rounded-pill px-3 filter-pill active" data-cat="all">All</button>
      <button class="btn btn-outline-primary btn-sm rounded-pill px-3 filter-pill" data-cat="Academic">Academic</button>
      <button class="btn btn-outline-primary btn-sm rounded-pill px-3 filter-pill" data-cat="Science & Tech">Science &amp; Tech</button>
      <button class="btn btn-outline-primary btn-sm rounded-pill px-3 filter-pill" data-cat="Sports">Sports</button>
      <button class="btn btn-outline-primary btn-sm rounded-pill px-3 filter-pill" data-cat="Arts & Debate">Arts &amp; Debate</button>
    </div>
  </div>

  <div class="row g-4" id="achGrid">
    <?php foreach ($achievements as $i => $a): ?>
      <div class="col-md-6 col-lg-4 ach-item" data-cat="<?= htmlspecialchars($a['category']) ?>" data-aos="fade-up" data-aos-delay="<?= ($i % 3) * 100 ?>">
        <div class="ach-card">
          <div class="d-flex justify-content-between align-items-start">
            <div class="ach-icon"><i class="bi <?= htmlspecialchars($a['icon']) ?>"></i></div>
            <span class="badge bg-warning text-dark rounded-pill px-3 py-2"><?= htmlspecialchars($a['badge']) ?> • <?= htmlspecialchars($a['year']) ?></span>
          </div>
          <span class="badge bg-light text-primary border mb-2"><?= htmlspecialchars($a['category']) ?></span>
          <h5 class="fw-bold" style="color:#102E50;"><?= htmlspecialchars($a['title']) ?></h5>
          <p class="small fw-semibold text-success mb-2"><i class="bi bi-person-check-fill me-1"></i> <?= htmlspecialchars($a['winner']) ?></p>
          <p class="small text-secondary mb-0"><?= htmlspecialchars($a['desc']) ?></p>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</section>

<!-- Board Position Holders -->
<section class="py-5 bg-light">
  <div class="container">
    <h2 class="text-center mb-4" style="font-family:'Pacifico',cursive; color:#102E50;">Our Shining Board Toppers</h2>
    <div class="row g-4">
      <?php foreach ($toppers as $t): ?>
        <div class="col-sm-6 col-lg-3" data-aos="zoom-in">
          <div class="topper-card h-100">
            <img src="<?= htmlspecialchars($t['img']) ?>" alt="<?= htmlspecialchars($t['name']) ?>">
            <h5 class="fw-bold mb-1" style="color:#102E50;"><?= htmlspecialchars($t['name']) ?></h5>
            <div class="badge bg-primary mb-2"><?= htmlspecialchars($t['score']) ?></div>
            <p class="small text-muted mb-1"><?= htmlspecialchars($t['exam']) ?></p>
            <p class="small text-secondary mb-0"><i class="bi bi-geo-alt-fill text-danger me-1"></i><?= htmlspecialchars($t['campus']) ?></p>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<script>
  document.querySelectorAll('#achFilters .filter-pill').forEach(btn => {
    btn.addEventListener('click', () => {
      document.querySelectorAll('#achFilters .filter-pill').forEach(b => b.classList.remove('active'));
      btn.classList.add('active');
      const cat = btn.dataset.cat;
      document.querySelectorAll('.ach-item').forEach(item => {
        item.style.display = (cat === 'all' || item.dataset.cat === cat) ? '' : 'none';
      });
    });
  });
</script>
<?php include __DIR__ . '/footer.php'; ?>
