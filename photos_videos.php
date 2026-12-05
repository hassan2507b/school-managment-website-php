<?php
// photos_videos.php
$galleryItems = [
  ["type" => "photo", "category" => "Campus Life", "title" => "Modern Smart Classroom Session", "src" => "https://images.unsplash.com/photo-1588072432836-e10032774350?w=900", "desc" => "Interactive digital boards and collaborative group learning."],
  ["type" => "photo", "category" => "Science & Labs", "title" => "Annual Science & Robotics Fair", "src" => "https://images.unsplash.com/photo-1532094349884-543bc11b234d?w=900", "desc" => "Students presenting innovative STEM prototypes and chemistry experiments."],
  ["type" => "photo", "category" => "Sports", "title" => "Inter-Campus Sports Gala", "src" => "https://images.unsplash.com/photo-1526232761682-d26e03ac148e?w=900", "desc" => "Track, cricket, and football championships promoting teamwork."],
  ["type" => "photo", "category" => "Convocation", "title" => "Annual Graduation & Prize Distribution", "src" => "https://images.unsplash.com/photo-1523050854058-8df90110c9f1?w=900", "desc" => "Honoring board position holders and distinguished graduates."],
  ["type" => "photo", "category" => "Campus Life", "title" => "Central Digital & Reading Library", "src" => "https://images.unsplash.com/photo-1521587760476-6c12a4b040da?w=900", "desc" => "Over 25,000 academic and literary volumes across campuses."],
  ["type" => "photo", "category" => "Science & Labs", "title" => "Computer & Coding Workshop", "src" => "https://images.unsplash.com/photo-1509062522246-3755977927d7?w=900", "desc" => "Hands-on programming and digital literacy for middle and high school."],
];

$videos = [
  ["title" => "Campus Tour & Smart Classrooms", "duration" => "03:45", "thumb" => "https://images.unsplash.com/photo-1580582932707-520aed937b7b?w=800", "highlight" => "Explore our Karachi, Lahore, and Islamabad flagship campuses."],
  ["title" => "Principal's Welcome & Academic Vision", "duration" => "02:30", "thumb" => "https://images.unsplash.com/photo-1577896851231-70ef18881754?w=800", "highlight" => "Dr. Sarah Ahmed shares how Elite Scholars blends knowledge with character."],
  ["title" => "National Science Olympiad Highlights", "duration" => "04:15", "thumb" => "https://images.unsplash.com/photo-1562774053-701939374585?w=800", "highlight" => "Highlights from our STEM Campus winning robotics showcase."],
];

$pageTitle = "Photos & Videos Gallery — Elite Scholar";
$extraHead = <<<'HTML'
  <style>
    .gallery-card {
      border-radius: 14px;
      overflow: hidden;
      background: #fff;
      box-shadow: 0 6px 18px rgba(16,46,80,0.09);
      cursor: pointer;
      transition: transform 0.3s ease;
    }
    .gallery-card:hover { transform: translateY(-6px); }
    .gallery-card img { width: 100%; height: 220px; object-fit: cover; }
    .filter-btn.active { background: #102E50 !important; color: #fff !important; border-color: #102E50 !important; }
  </style>
HTML;

include __DIR__ . '/nav.php';
?>

<section class="page-hero">
  <div class="container">
    <h1>Photos &amp; Videos Gallery</h1>
    <p>Moments of discovery, leadership, sportsmanship, and academic pride across Elite Scholars campuses.</p>
  </div>
</section>

<div class="container my-5">
  <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <h2 class="mb-0" style="font-family:'Pacifico',cursive; color:#102E50;">Campus Photo Gallery</h2>
    <div class="d-flex flex-wrap gap-2">
      <button class="btn btn-outline-primary btn-sm rounded-pill px-3 filter-btn active" data-cat="all">All</button>
      <button class="btn btn-outline-primary btn-sm rounded-pill px-3 filter-btn" data-cat="Campus Life">Campus Life</button>
      <button class="btn btn-outline-primary btn-sm rounded-pill px-3 filter-btn" data-cat="Science & Labs">Science &amp; Labs</button>
      <button class="btn btn-outline-primary btn-sm rounded-pill px-3 filter-btn" data-cat="Sports">Sports</button>
      <button class="btn btn-outline-primary btn-sm rounded-pill px-3 filter-btn" data-cat="Convocation">Convocation</button>
    </div>
  </div>

  <div class="row g-4">
    <?php foreach ($galleryItems as $item): ?>
      <div class="col-sm-6 col-lg-4 gallery-item" data-cat="<?= htmlspecialchars($item['category']) ?>" data-aos="fade-up">
        <div class="gallery-card h-100"
             data-title="<?= htmlspecialchars($item['title']) ?>"
             data-src="<?= htmlspecialchars($item['src']) ?>"
             data-desc="<?= htmlspecialchars($item['desc']) ?>">
          <img src="<?= htmlspecialchars($item['src']) ?>" alt="<?= htmlspecialchars($item['title']) ?>">
          <div class="p-3">
            <span class="badge bg-light text-primary border mb-2"><?= htmlspecialchars($item['category']) ?></span>
            <h5 class="fw-bold mb-1" style="color:#102E50;"><?= htmlspecialchars($item['title']) ?></h5>
            <p class="small text-secondary mb-0"><?= htmlspecialchars($item['desc']) ?></p>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>

  <hr class="my-5">

  <h2 class="text-center mb-4" style="font-family:'Pacifico',cursive; color:#102E50;">Featured Campus Highlights</h2>
  <div class="row g-4">
    <?php foreach ($videos as $v): ?>
      <div class="col-md-4" data-aos="zoom-in">
        <div class="card border-0 shadow rounded-4 overflow-hidden h-100">
          <div class="position-relative">
            <img src="<?= htmlspecialchars($v['thumb']) ?>" class="card-img-top" style="height:210px; object-fit:cover;" alt="<?= htmlspecialchars($v['title']) ?>">
            <span class="badge bg-dark position-absolute bottom-0 end-0 m-2"><i class="bi bi-camera-video-fill me-1"></i> <?= htmlspecialchars($v['duration']) ?></span>
          </div>
          <div class="card-body">
            <h5 class="fw-bold" style="color:#102E50;"><?= htmlspecialchars($v['title']) ?></h5>
            <p class="small text-secondary mb-0"><?= htmlspecialchars($v['highlight']) ?></p>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</div>

<!-- Lightbox Modal -->
<div class="modal fade" id="photoModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-header" style="background:#102E50; color:#fff;">
        <h5 class="modal-title" id="photoModalTitle"></h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body text-center">
        <img id="photoModalImg" src="" class="img-fluid rounded mb-3" alt="">
        <p id="photoModalDesc" class="text-secondary mb-0"></p>
      </div>
    </div>
  </div>
</div>

<script>
  document.querySelectorAll('.filter-btn').forEach(btn => {
    btn.addEventListener('click', () => {
      document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
      btn.classList.add('active');
      const cat = btn.dataset.cat;
      document.querySelectorAll('.gallery-item').forEach(el => {
        el.style.display = (cat === 'all' || el.dataset.cat === cat) ? '' : 'none';
      });
    });
  });

  const modal = new bootstrap.Modal(document.getElementById('photoModal'));
  document.querySelectorAll('.gallery-card').forEach(card => {
    card.addEventListener('click', () => {
      document.getElementById('photoModalTitle').textContent = card.dataset.title;
      document.getElementById('photoModalImg').src = card.dataset.src;
      document.getElementById('photoModalDesc').textContent = card.dataset.desc;
      modal.show();
    });
  });
</script>
<?php include __DIR__ . '/footer.php'; ?>
