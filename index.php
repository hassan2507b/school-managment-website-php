<?php
// index.php
require_once __DIR__ . '/db.php';

// ✅ Cards Array (Dynamic)
$infoCards = [
  ["title"=>"PHOTO / VIDEOS","img"=>"https://cdn-icons-png.flaticon.com/512/847/847969.png","link"=>"photos_videos.php","color"=>"#0077b6"],
  ["title"=>"DOWNLOADS","img"=>"https://cdn-icons-png.flaticon.com/512/724/724933.png","link"=>"downloads.php","color"=>"#0096c7"],
  ["title"=>"OUR BOOKS","img"=>"https://cdn-icons-png.flaticon.com/512/29/29302.png","link"=>"our_books.php","color"=>"#6a0572"],
  ["title"=>"CALL / MAIL / CHAT","img"=>"https://cdn-icons-png.flaticon.com/512/726/726623.png","link"=>"contact_us.php","color"=>"#e85d04"],
];

// ✅ Signup Form Handler
$signupMsg = "";
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['signup'])) {
    $rawName  = trim($_POST['name'] ?? '');
    $rawEmail = trim($_POST['email'] ?? '');
    $rawPhone = trim($_POST['phone'] ?? '');

    if ($rawName !== '' && filter_var($rawEmail, FILTER_VALIDATE_EMAIL) && $rawPhone !== '') {
        $conn = getDbConnection();
        if ($conn) {
            $stmt = $conn->prepare("INSERT INTO signups (name, email, phone) VALUES (?, ?, ?)");
            if ($stmt) {
                $stmt->bind_param("sss", $rawName, $rawEmail, $rawPhone);
                $stmt->execute();
                $stmt->close();
            }
        }
        $safeName = htmlspecialchars($rawName);
        $signupMsg = "<div class='alert alert-success mt-3 col-md-8 mx-auto'>✅ Thank you {$safeName}! You are signed up successfully. Our admissions team will reach out soon.</div>";
    } else {
        $signupMsg = "<div class='alert alert-danger mt-3 col-md-8 mx-auto'>⚠️ Please enter a valid name, email address, and phone number.</div>";
    }
}

$pageTitle = "Elite Scholar — Home";
$extraHead = <<<'HTML'
  <style>
    .carousel-item {
      height: 88vh;
      min-height: 420px;
      background: no-repeat center center scroll;
      background-size: cover;
      position: relative;
    }
    .carousel-item::before {
      content: "";
      position: absolute;
      top: 0; left: 0;
      width: 100%; height: 100%;
      background: rgba(0,0,0,0.52);
    }
    .carousel-caption {
      bottom: 32%;
      z-index: 2;
    }
    .carousel-caption h1 {
      font-size: 3rem;
      font-weight: bold;
    }
    .hero-btn {
      background: #102E50;
      border: 2px solid #fff;
      padding: 12px 25px;
      font-size: 18px;
      border-radius: 30px;
      transition: 0.3s;
      color: #fff;
    }
    .hero-btn:hover {
      background: #fff;
      transform: scale(1.05);
      color: #102E50;
    }
    /* 🔹 General Card Style */
    .flip-card {
      background: transparent;
      width: 100%;
      max-width: 260px;
      height: 300px;
      perspective: 1000px;
    }
    .card-inner {
      position: relative;
      width: 100%;
      height: 100%;
      transition: transform 0.7s ease-in-out;
      transform-style: preserve-3d;
      border-radius: 15px;
    }
    .flip-card:hover .card-inner {
      transform: rotateY(180deg);
    }
    .card-front,
    .card-back {
      position: absolute;
      width: 100%;
      height: 100%;
      border-radius: 15px;
      backface-visibility: hidden;
      padding: 20px;
      text-align: center;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      box-shadow: 0 8px 18px rgba(0, 0, 0, 0.15);
    }
    .card-front {
      background: #ffffff;
      color: #102E50;
      transition: 0.3s;
    }
    .card-front i {
      font-size: 45px;
      margin-bottom: 15px;
    }
    .card-front h5 {
      font-weight: 600;
      margin-bottom: 12px;
    }
    .card-front p {
      font-size: 0.9rem;
      color: #555;
    }
    .card-back {
      transform: rotateY(180deg);
      color: #fff;
      font-size: 0.9rem;
      padding: 25px;
    }
    .btn-read {
      background: #ff3333;
      color: #fff;
      border-radius: 20px;
      padding: 6px 14px;
      text-decoration: none;
      font-size: 0.85rem;
      transition: 0.3s;
    }
    .btn-read:hover {
      background: #cc0000;
      color: #fff;
    }
    /* 🔹 Section Titles */
    .section-heading {
      font-family: 'Pacifico', cursive;
      font-size: 2rem;
      color: #102E50;
      margin-bottom: 2.5rem;
      position: relative;
      display: inline-block;
    }
    .section-heading::after {
      content: "";
      display: block;
      width: 80px;
      height: 4px;
      background: #102E50;
      margin: 8px auto 0;
      border-radius: 2px;
    }
    /* 🔹 Dashboard Counters */
    .elite-dashboard-wrapper {
      background: linear-gradient(120deg, #102E50, #3b2f4f);
      color: #fff;
      text-align: center;
      padding: 60px 15px;
      border-radius: 12px;
      margin: 40px 15px 0;
    }
    .elite-counter-box {
      margin: 20px 0;
    }
    .elite-counter-value {
      font-size: 45px;
      font-weight: bold;
      margin-bottom: 8px;
    }
    .feature-card {
      text-align:center; padding:25px; border-radius:10px;
      transition:0.3s; color:#fff;
    }
    .feature-card:hover { transform:translateY(-8px); box-shadow:0 8px 20px rgba(0,0,0,0.2);}
    .feature-card img { width:60px; height:60px; margin-bottom:15px; }
    .signup-section {background:#102E50; color:white; padding:50px 20px; text-align:center;}
    .signup-section h3 {font-weight:bold;}
    #eliteCarouselWrapper {
      padding: 50px 20px;
      background-color: #ffffff;
    }
    .elite-carousel-container {
      display: flex;
      overflow-x: auto;
      scroll-behavior: smooth;
      gap: 30px;
      justify-content: center;
      align-items: center;
    }
    .elite-carousel-container::-webkit-scrollbar { height: 8px; }
    .elite-carousel-container::-webkit-scrollbar-thumb { background: #888; border-radius: 4px; }
    .elite-carousel-logo {
      flex: 0 0 auto;
      width: 150px;
      height: auto;
      transition: transform 0.3s ease-in-out;
    }
    .elite-carousel-logo:hover { transform: scale(1.1); }
    #eliteHeader {
      background: #102E50;
      color: #fff;
      padding: 20px;
      text-align: center;
    }
  </style>
HTML;

include __DIR__ . '/nav.php';
?>


<!-- ✅ Hero Slider -->
<div id="heroCarousel" class="carousel slide" data-bs-ride="carousel" data-aos="fade-down">
  <div class="carousel-inner">

    <!-- Slide 1 - Welcome -->
    <div class="carousel-item active" style="background-image: url('https://images.unsplash.com/photo-1600880292203-757bb62b4baf?w=1600');">
      <div class="carousel-caption text-center text-white">
        <h1>Welcome to Elite Scholars</h1>
        <p>Inspiring Excellence, Shaping the Future</p>
        <a href="admission.php" class="btn hero-btn">🎓 Admission Open - Apply Now</a>
      </div>
    </div>

   
    <!-- Slide 2 - Extracurricular Activities -->
    <div class="carousel-item" style="background-image: url('https://images.unsplash.com/photo-1505678261036-a3fcc5e884ee?w=1600');">
      <div class="carousel-caption text-center text-white">
        <h1>Extracurricular Activities</h1>
        <p>Sports, Arts & Leadership Development</p>
        <a href="achievements.php" class="btn hero-btn">🏆 Our Achievements</a>
      </div>
    </div>

    <!-- Slide 3 - Qualified Teachers -->
    <div class="carousel-item" style="background-image: url('https://images.unsplash.com/photo-1588072432836-e10032774350?w=1600');">
      <div class="carousel-caption text-center text-white">
        <h1>Qualified Teachers</h1>
        <p>Guiding students towards academic excellence</p>
        <a href="about.php" class="btn hero-btn">👩‍🏫 Meet Our Faculty</a>
      </div>
    </div>

  </div>

  <!-- Controls -->
  <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
    <span class="carousel-control-prev-icon"></span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
    <span class="carousel-control-next-icon"></span>
  </button>
</div>

<!-- ✅ Info Section Cards -->
<section class="info-section py-5 text-center">
  <div class="container">
    <h2 class="section-heading" data-aos="fade-up">Elite Scholars Information</h2>
    <div class="row g-4 justify-content-center">
      <?php 
      $cards = [
        ["icon"=>"bi-check-square-fill text-danger","title"=>"Admission Procedure","front"=>"The admission procedure typically begins with the submission of an application form...","back"=>"Applicants may also be required to pay a non-refundable application fee.","color"=>"bg-danger text-danger","link"=>"admission_detailes.php"],
        ["icon"=>"bi-laptop text-primary","title"=>"Salient Features","front"=>"The salient features include qualified faculty, academic excellence, student development.","back"=>"Smart classrooms, libraries, labs, and holistic development.","color"=>"bg-primary text-primary","link"=>"about.php"],
        ["icon"=>"bi-map-fill text-success","title"=>"Branch Network","front"=>"Elite Scholars Branch provides supportive learning environment, modern facilities.","back"=>"Focus on studies, character building, creativity, leadership.","color"=>"bg-success text-success","link"=>"campuses.php"],
        ["icon"=>"bi-book-half text-info","title"=>"Curriculum","front"=>"The curriculum nurtures academic excellence, creativity and critical thinking.","back"=>"Strong emphasis on values, technology, extracurriculars.","color"=>"bg-info text-info","link"=>"courses.php"],
      ];

      foreach ($cards as $i => $card): 
        $parts = explode(" ", $card['color']);
        $bgColor = $parts[0]; 
        $textColor = isset($parts[1]) ? $parts[1] : "text-dark"; 
      ?>
        <div class="col-12 col-sm-6 col-md-4 col-lg-3 d-flex justify-content-center" data-aos="fade-up" data-aos-delay="<?= $i*200 ?>">
          <div class="flip-card">
            <div class="card-inner">
              <div class="card-front">
                <i class="bi <?= $card['icon'] ?>" style="font-size:40px;"></i>
                <h5 class="mt-3 fw-bold <?= $textColor ?>"><?= $card['title'] ?></h5>
                <p><?= $card['front'] ?></p>
              </div>
              <div class="card-back <?= $bgColor ?> text-white">
                <p><?= $card['back'] ?></p>
                <a href="<?= $card['link'] ?>" class="btn-read mt-2">Read More</a>
              </div>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ✅ WHY CHOOSE Section -->
<section class="py-5 bg-light text-center">
  <div class="container">
    <h2 class="section-heading" data-aos="fade-up">Why Choose Elite Scholars Schools?</h2>
    <div class="row g-4 justify-content-center">
      <?php
      $whyChoose = [
        ["icon"=>"bi-mortarboard-fill text-success","title"=>"Quality Education","front"=>"Highly qualified teachers ensuring strong academic foundation.","back"=>"Personalized learning, modern teaching methods & focus on excellence.","color"=>"bg-success text-success"],
        ["icon"=>"bi-building text-danger","title"=>"Modern Facilities","front"=>"State-of-the-art classrooms, libraries, and computer labs.","back"=>"Smart boards, science labs, and fully digital learning environment.","color"=>"bg-danger text-danger"],
        ["icon"=>"bi-people-fill text-primary","title"=>"Student Development","front"=>"Creativity, leadership & character building activities.","back"=>"Extracurricular clubs, debates, sports, and personality grooming.","color"=>"bg-primary text-primary"],
        ["icon"=>"bi-trophy-fill text-warning","title"=>"Proven Results","front"=>"Consistent record of top achievers in board exams.","back"=>"High success rates with alumni excelling in various fields.","color"=>"bg-warning text-warning"]
      ];

      foreach ($whyChoose as $i => $c): 
        $parts = explode(" ", $c['color']);
        $bgColor = $parts[0];
        $textColor = isset($parts[1]) ? $parts[1] : "text-dark";
      ?>
        <div class="col-12 col-sm-6 col-md-3 d-flex justify-content-center" data-aos="zoom-in" data-aos-delay="<?= $i*200 ?>">
          <div class="flip-card">
            <div class="card-inner">
              <div class="card-front">
                <i class="bi <?= $c['icon'] ?>" style="font-size:40px;"></i>
                <h5 class="mt-3 fw-bold <?= $textColor ?>"><?= $c['title'] ?></h5>
                <p><?= $c['front'] ?></p>
              </div>
              <div class="card-back <?= $bgColor ?> text-white">
                <p><?= $c['back'] ?></p>
              </div>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ✅ Special Features -->
<section class="py-5 bg-light">
  <div class="container text-center">
    <h2 class="section-heading" data-aos="fade-up">Our Special Feature</h2>
    <div class="row g-4 justify-content-center">
      <?php
      $features = [
        ["img"=>"https://cdn-icons-png.flaticon.com/512/201/201564.png","title"=>"PERSONALITY DEVELOPMENT","front"=>"Teachers emphasize personality development along with meaningful education.","back"=>"Confidence building, discipline & soft skills training.","color"=>"bg-primary text-primary"],
        ["img"=>"https://cdn-icons-png.flaticon.com/512/3135/3135715.png","title"=>"TEACHERS TRAINING","front"=>"Monthly training workshops for all teachers.","back"=>"Enhancing teaching quality & modern teaching strategies.","color"=>"bg-success text-success"],
        ["img"=>"https://cdn-icons-png.flaticon.com/512/2983/2983782.png","title"=>"SMART CLASSROOMS","front"=>"Digital classrooms with multimedia and modern tools.","back"=>"Interactive boards, online learning & e-content.","color"=>"bg-danger text-danger"],
        ["img"=>"https://cdn-icons-png.flaticon.com/512/1198/1198296.png","title"=>"CO-CURRICULAR ACTIVITIES","front"=>"Sports, quiz programs, debates and educational trips.","back"=>"Grooming creativity, teamwork & leadership skills.","color"=>"bg-warning text-warning"]
      ];

      foreach ($features as $i => $f): 
        $parts = explode(" ", $f['color']);
        $bgColor = $parts[0]; 
        $textColor = isset($parts[1]) ? $parts[1] : "text-dark";
      ?>
        <div class="col-12 col-sm-6 col-md-3 d-flex justify-content-center" data-aos="fade-up" data-aos-delay="<?= $i*200 ?>">
          <div class="flip-card">
            <div class="card-inner">
              <div class="card-front">
                <img src="<?= $f['img'] ?>" alt="<?= $f['title'] ?>" style="width:70px; height:70px;">
                <h5 class="mt-3 fw-bold <?= $textColor ?>"><?= $f['title'] ?></h5>
                <p><?= $f['front'] ?></p>
              </div>
              <div class="card-back <?= $bgColor ?> text-white">
                <p><?= $f['back'] ?></p>
              </div>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ✅ Progress Dashboard -->
<div class="elite-dashboard-wrapper" data-aos="fade-up">
  <h1>Elite Scholars – Progress Dashboard</h1>
  <h3>31 Years of Excellence & Experience</h3>
  <div class="elite-dashboard-section row justify-content-center" id="eliteCounters">
    <div class="col-6 col-md-3 elite-counter-box">
      <div class="elite-counter-value" data-target="300000">0</div>
      <div>Students Studying</div>
    </div>
    <div class="col-6 col-md-3 elite-counter-box">
      <div class="elite-counter-value" data-target="50">0</div>
      <div>Books Published</div>
    </div>
    <div class="col-6 col-md-3 elite-counter-box">
      <div class="elite-counter-value" data-target="14500">0</div>
      <div>Teachers</div>
    </div>
    <div class="col-6 col-md-3 elite-counter-box">
      <div class="elite-counter-value" data-target="700">0</div>
      <div>Campuses</div>
    </div>
  </div>
</div>
<!-- ✅ Elite Scholars Books Section -->
<section class="py-5" style="background: linear-gradient(120deg,#102E50,#102E50); margin: 5px;">
  <div class="container text-center text-white">
    <h2 class="section-heading text-white" data-aos="fade-up">Elite Scholars Books</h2>
    <p class="text-light" data-aos="fade-up" data-aos-delay="200">
      Books developed with efficient and effective learning techniques
    </p>

    <div class="row g-4 mt-4 justify-content-center">
      <?php
      $books = [
        ["img"=>"https://m.media-amazon.com/images/I/81iqZ2HHD-L.jpg","title"=>"Mathematics","class"=>"Grade 1"],
        ["img"=>"https://m.media-amazon.com/images/I/71UwSHSZRnS.jpg","title"=>"Urdu","class"=>"Grade 1"],
        ["img"=>"https://m.media-amazon.com/images/I/81drfTT9ZfL.jpg","title"=>"English","class"=>"Grade 1"],
        ["img"=>"https://m.media-amazon.com/images/I/91OINeHnJGL.jpg","title"=>"Science","class"=>"Grade 2"],
        ["img"=>"https://i.ibb.co/sbN7mDC/computer-book.jpg","title"=>"Computer","class"=>"Grade 2"],
        ["img"=>"https://m.media-amazon.com/images/I/71g2ednj0JL.jpg","title"=>"Social Studies","class"=>"Grade 3"],
        ["img"=>"https://m.media-amazon.com/images/I/91bYsX41DVL.jpg","title"=>"Islamic Studies","class"=>"Grade 3"],
        ["img"=>"https://m.media-amazon.com/images/I/81af+MCATTL.jpg","title"=>"Arts & Crafts","class"=>"Grade 4"],
      ];

      foreach($books as $i => $book): ?>
        <div class="col-6 col-md-3 d-flex justify-content-center" data-aos="zoom-in" data-aos-delay="<?= $i*150 ?>">
          <div class="card shadow-lg border-0 rounded-3" style="width:200px;">
            <img src="<?= $book['img'] ?>" class="card-img-top" alt="<?= $book['title'] ?>" style="height:250px; object-fit:cover; border-radius:8px 8px 0 0;">
            <div class="card-body">
              <h6 class="fw-bold text-dark"><?= $book['title'] ?></h6>
              <p class="text-muted small mb-0"><?= $book['class'] ?></p>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ✅ New Info Cards + Signup Section -->
<div class="container py-5">
  <div class="row g-4 justify-content-center">
    <?php foreach ($infoCards as $c): ?>
      <div class="col-12 col-sm-6 col-md-3">
        <a href="<?= $c['link'] ?>" style="text-decoration:none;">
          <div class="feature-card" style="background:<?= $c['color'] ?>;">
            <img src="<?= $c['img'] ?>" alt="<?= $c['title'] ?>">
            <h5><?= $c['title'] ?></h5>
          </div>
        </a>
      </div>
    <?php endforeach; ?>
  </div>
</div>

<!-- ✅ Signup Section -->
<div class="signup-section">
  <h3>Join Over <span style="color:#ffcc00;">300,000 Students</span> Enjoying Elite Scholars Now</h3>
  <p>Become Part of Elite Scholars to Further Your Career.</p>

  <form method="POST" class="row g-3 justify-content-center mt-4">
    <div class="col-md-3">
      <input type="text" name="name" class="form-control" placeholder="Name">
    </div>
    <div class="col-md-3">
      <input type="email" name="email" class="form-control" placeholder="Email">
    </div>
    <div class="col-md-3">
      <input type="text" name="phone" class="form-control" placeholder="Phone">
    </div>
    <div class="col-md-2">
      <button type="submit" name="signup" class="btn btn-danger w-100">Signup</button>
    </div>
  </form>

  <!-- ✅ Signup Message -->
  <?= $signupMsg ?>
</div>
  <header id="eliteHeader">
    <h1>Elite Scholars Programs</h1>
  </header>


<section id="eliteCarouselWrapper">
  <div class="elite-carousel-container" id="eliteCarousel">
    <img src="https://cdn-icons-png.flaticon.com/512/3135/3135755.png" 
         alt="Student Logo" class="elite-carousel-logo" id="logo-student">

    <img src="https://cdn-icons-png.flaticon.com/512/3135/3135810.png" 
         alt="Teacher Logo" class="elite-carousel-logo" id="logo-teacher">

    <img src="https://cdn-icons-png.flaticon.com/512/1048/1048953.png" 
         alt="Graduation Logo" class="elite-carousel-logo" id="logo-graduation">

    <img src="https://cdn-icons-png.flaticon.com/512/3062/3062634.png" 
         alt="Books Logo" class="elite-carousel-logo" id="logo-books">

    <img src="https://cdn-icons-png.flaticon.com/512/3135/3135765.png" 
         alt="Classroom Logo" class="elite-carousel-logo" id="logo-classroom">
  </div>
</section>


<script>
  // Counter Animation Script
  const counters = document.querySelectorAll('.elite-counter-value');
  let started = false;

  function startCounters() {
    counters.forEach(counter => {
      counter.innerText = '0';
      const updateCounter = () => {
        const target = +counter.getAttribute('data-target');
        const current = +counter.innerText.replace(/,/g, "");
        const increment = Math.ceil(target / 200);

        if (current < target) {
          counter.innerText = (current + increment).toLocaleString();
          setTimeout(updateCounter, 20);
        } else {
          counter.innerText = target.toLocaleString();
        }
      };
      updateCounter();
    });
  }

  window.addEventListener('scroll', () => {
    const section = document.getElementById('eliteCounters');
    if (section && section.getBoundingClientRect().top < window.innerHeight && !started) {
      startCounters();
      started = true;
    }
  });
</script>
<?php include __DIR__ . '/footer.php'; ?>
