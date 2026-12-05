<?php
// our_books.php
$books = [
  ["img"=>"https://m.media-amazon.com/images/I/81iqZ2HHD-L.jpg","title"=>"Mathematics Foundation","class"=>"Grade 1","subject"=>"Mathematics","price"=>"Rs 450","isbn"=>"ES-101","desc"=>"Engaging visual arithmetic, number sense, and problem-solving activities."],
  ["img"=>"https://m.media-amazon.com/images/I/71UwSHSZRnS.jpg","title"=>"Urdu Qaida & Adab","class"=>"Grade 1","subject"=>"Urdu","price"=>"Rs 380","isbn"=>"ES-102","desc"=>"Phonics, vocabulary building, and moral stories in clear Nastaleeq script."],
  ["img"=>"https://m.media-amazon.com/images/I/81drfTT9ZfL.jpg","title"=>"English Readers & Grammar","class"=>"Grade 1","subject"=>"English","price"=>"Rs 480","isbn"=>"ES-103","desc"=>"Reading comprehension, guided writing, and everyday conversational English."],
  ["img"=>"https://m.media-amazon.com/images/I/91OINeHnJGL.jpg","title"=>"Exploring Science","class"=>"Grade 2","subject"=>"Science","price"=>"Rs 520","isbn"=>"ES-201","desc"=>"Hands-on nature observation, living systems, and simple classroom experiments."],
  ["img"=>"https://cdn-icons-png.flaticon.com/512/29/29302.png","title"=>"Young Coders & Computing","class"=>"Grade 2","subject"=>"Computer","price"=>"Rs 550","isbn"=>"ES-204","desc"=>"Introduction to computers, safe internet habits, and logical puzzles."],
  ["img"=>"https://m.media-amazon.com/images/I/71g2ednj0JL.jpg","title"=>"Social Studies & Pakistan","class"=>"Grade 3","subject"=>"Social Studies","price"=>"Rs 490","isbn"=>"ES-301","desc"=>"Geography, civic responsibility, and heritage of Pakistan."],
  ["img"=>"https://m.media-amazon.com/images/I/91bYsX41DVL.jpg","title"=>"Islamic Studies & Character","class"=>"Grade 3","subject"=>"Islamiat","price"=>"Rs 420","isbn"=>"ES-302","desc"=>"Quranic lessons, Seerah stories, and daily etiquettes for young learners."],
  ["img"=>"https://m.media-amazon.com/images/I/81af+MCATTL.jpg","title"=>"Creative Arts & Crafts","class"=>"Grade 4","subject"=>"Arts","price"=>"Rs 400","isbn"=>"ES-401","desc"=>"Sketching, geometry art, calligraphy basics, and craft projects."],
  ["img"=>"https://m.media-amazon.com/images/I/51LGX-587cL._UF1000%2C1000_QL80_.jpg","title"=>"S.S.C Physics Mastery","class"=>"S.S.C Part II","subject"=>"Physics","price"=>"Rs 690","isbn"=>"ES-901","desc"=>"Board-aligned mechanics, optics, electricity, and solved numericals."],
  ["img"=>"https://yellowbirdpublications.com/wp-content/uploads/2022/09/CHEMISTRY-10-Front-01-min.png","title"=>"S.S.C Chemistry Guide","class"=>"S.S.C Part II","subject"=>"Chemistry","price"=>"Rs 680","isbn"=>"ES-902","desc"=>"Chemical equations, organic chemistry basics, and lab practical manual."],
];

$pageTitle = "Our Books — Elite Scholar Publications";
$extraHead = <<<'HTML'
  <style>
    .pub-card {
      border: 1px solid rgba(16,46,80,0.08);
      border-radius: 14px;
      overflow: hidden;
      background: #fff;
      box-shadow: 0 6px 16px rgba(16,46,80,0.08);
      transition: transform 0.25s ease;
      height: 100%;
    }
    .pub-card:hover { transform: translateY(-6px); }
    .pub-card img { width: 100%; height: 240px; object-fit: cover; background: #f8f9fa; }
  </style>
HTML;

include __DIR__ . '/nav.php';
?>

<section class="page-hero">
  <div class="container">
    <h1>Elite Scholars Publications</h1>
    <p>Research-backed textbooks and workbooks crafted by our curriculum specialists for conceptual mastery.</p>
  </div>
</section>

<div class="container my-5">
  <div class="row g-3 mb-4 p-3 bg-light rounded-3 shadow-sm">
    <div class="col-md-5">
      <input type="text" id="bookSearch" class="form-control" placeholder="Search by book title or subject...">
    </div>
    <div class="col-md-5">
      <select id="bookGradeFilter" class="form-select">
        <option value="all">All Grades</option>
        <option value="Grade 1">Grade 1</option>
        <option value="Grade 2">Grade 2</option>
        <option value="Grade 3">Grade 3</option>
        <option value="Grade 4">Grade 4</option>
        <option value="S.S.C Part II">S.S.C Part II</option>
      </select>
    </div>
    <div class="col-md-2">
      <button type="button" id="resetBookBtn" class="btn btn-outline-secondary w-100">Reset</button>
    </div>
  </div>

  <div class="row g-4">
    <?php foreach ($books as $b): ?>
      <div class="col-sm-6 col-md-4 col-lg-3 book-item"
           data-grade="<?= htmlspecialchars($b['class']) ?>"
           data-search="<?= htmlspecialchars(strtolower($b['title'] . ' ' . $b['subject'])) ?>">
        <div class="pub-card d-flex flex-column justify-content-between">
          <div>
            <img src="<?= htmlspecialchars($b['img']) ?>" alt="<?= htmlspecialchars($b['title']) ?>" onerror="this.src='https://placehold.co/400x500/102E50/FFFFFF?text=Elite+Book'">
            <div class="p-3">
              <div class="d-flex justify-content-between align-items-center mb-1">
                <span class="badge bg-primary"><?= htmlspecialchars($b['class']) ?></span>
                <small class="text-muted">ISBN: <?= htmlspecialchars($b['isbn']) ?></small>
              </div>
              <h6 class="fw-bold mt-2 mb-1" style="color:#102E50;"><?= htmlspecialchars($b['title']) ?></h6>
              <p class="small text-secondary mb-2"><?= htmlspecialchars($b['desc']) ?></p>
            </div>
          </div>
          <div class="px-3 pb-3 d-flex justify-content-between align-items-center">
            <span class="fw-bold text-success"><?= htmlspecialchars($b['price']) ?></span>
            <a href="contact_us.php" class="btn btn-sm btn-outline-primary rounded-pill">Inquire / Order</a>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</div>

<script>
  const bs = document.getElementById('bookSearch');
  const bg = document.getElementById('bookGradeFilter');
  const rb = document.getElementById('resetBookBtn');

  function filterBooks() {
    const q = bs.value.trim().toLowerCase();
    const g = bg.value;
    document.querySelectorAll('.book-item').forEach(el => {
      const matchG = g === 'all' || el.dataset.grade === g;
      const matchQ = !q || el.dataset.search.includes(q);
      el.style.display = (matchG && matchQ) ? '' : 'none';
    });
  }
  bs.addEventListener('input', filterBooks);
  bg.addEventListener('change', filterBooks);
  rb.addEventListener('click', () => { bs.value = ''; bg.value = 'all'; filterBooks(); });
</script>
<?php include __DIR__ . '/footer.php'; ?>
