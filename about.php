<?php
// about.php
$faculty = [
  [
    "name" => "Dr. Sarah Ahmed",
    "designation" => "Principal",
    "expertise" => "Educational Leadership, Curriculum Development",
    "image" => "https://images.unsplash.com/photo-1524504388940-b1c1722653e1?w=500&h=500&fit=crop&crop=faces"
  ],
  [
    "name" => "Ms. Alia Khan",
    "designation" => "Vice Principal",
    "expertise" => "Student Affairs, Discipline & Management",
    "image" => "https://images.unsplash.com/photo-1607746882042-944635dfe10e?w=500&h=500&fit=crop&crop=faces"
  ],
  [
    "name" => "Ms. Ayesha Malik",
    "designation" => "Senior Teacher",
    "expertise" => "Mathematics & Computer Science",
    "image" => "https://images.unsplash.com/photo-1529626455594-4ff0802cfb7e?w=500&h=500&fit=crop&crop=faces"
  ],
  [
    "name" => "Mr. Imran Sheikh",
    "designation" => "Senior Teacher",
    "expertise" => "English Literature & Debate Coaching",
    "image" => "https://images.unsplash.com/photo-1595152772835-219674b2a8a6?w=500&h=500&fit=crop&crop=faces"
  ]
];
$campuses = [
  [
    "name" => "Main Campus",
    "address" => "123 Elite Scholars Road, Karachi, Pakistan",
    "phone" => "+92 300 1234567",
    "email" => "main@elitescholars.edu.pk",
    "image" => "https://images.pexels.com/photos/256490/pexels-photo-256490.jpeg?w=800&h=600&fit=crop",
    "map" => "https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3621.9739916843126!2d67.034835!3d24.860734!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3eb33fdc7db12345%3A0x123456789abcdef!2sKarachi!5e0!3m2!1sen!2s!4v1700000000000"
  ],
  [
    "name" => "North Campus",
    "address" => "45 College Street, Lahore, Pakistan",
    "phone" => "+92 322 7654321",
    "email" => "north@elitescholars.edu.pk",
    "image" => "https://images.pexels.com/photos/207691/pexels-photo-207691.jpeg?w=800&h=600&fit=crop",
    "map" => "https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3622.9739916843126!2d74.334567!3d31.520370!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x391904abc1234567%3A0xabcdef123456789!2sLahore!5e0!3m2!1sen!2s!4v1700000000000"
  ],
  [
    "name" => "City Campus",
    "address" => "78 Knowledge Avenue, Islamabad, Pakistan",
    "phone" => "+92 311 9876543",
    "email" => "city@elitescholars.edu.pk",
    "image" => "https://images.pexels.com/photos/267885/pexels-photo-267885.jpeg?w=800&h=600&fit=crop",
    "map" => "https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3622.9739916843126!2d73.055100!3d33.684420!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x38dfbf2c1234567%3A0xabcdef987654321!2sIslamabad!5e0!3m2!1sen!2s!4v1700000000000"
  ]
];
$coreValues = [
  [
    "icon" => "fa-solid fa-book-open",
    "title" => "Discipline",
    "desc" => "We instill discipline to nurture responsible and successful individuals."
  ],
  [
    "icon" => "fa-solid fa-handshake",
    "title" => "Integrity",
    "desc" => "Honesty and strong moral principles are at the heart of our institution."
  ],
  [
    "icon" => "fa-solid fa-lightbulb",
    "title" => "Innovation",
    "desc" => "Encouraging creativity, problem-solving, and modern learning approaches."
  ],
  [
    "icon" => "fa-solid fa-users",
    "title" => "Respect",
    "desc" => "We promote respect for teachers, peers, and the community."
  ]
];

$pageTitle = "About Us — Elite Scholar";
$extraHead = <<<'HTML'
  <style>
    .wide-section {
      width: 100%;
      padding: 35px;
      margin: 15px 0;
      background: #fff;
      box-shadow: 0 2px 12px rgba(0,0,0,0.06);
    }
    .wide-section h2 { color: #102E50; font-family: 'Pacifico', cursive; margin-bottom: 15px; }
    .wide-section p { font-size: 1.05rem; line-height: 1.85; color: #333; }
    .principal-img { max-width: 250px; }
    .principal-title { color: #102E50; font-family: 'Pacifico', cursive; }
    .principal-text { line-height: 1.8; font-size: 1.08rem; }
    .principal-name { color: #102E50; }
    @media (max-width: 768px) {
      .principal-img { max-width: 180px; }
      .principal-text { font-size: 1rem; }
      .principal-title { font-size: 1.6rem; }
    }
    .faculty-card {
      position: relative;
      overflow: hidden;
      border-radius: 15px;
      box-shadow: 0 6px 12px rgba(0,0,0,0.15);
      transition: transform 0.3s ease;
    }
    .faculty-card:hover { transform: translateY(-8px); }
    .faculty-card img { width: 100%; height: 320px; object-fit: cover; border-radius: 15px; }
    .faculty-info {
      position: absolute;
      bottom: -100%;
      left: 0;
      width: 100%;
      height: 100%;
      background: rgba(16, 46, 80, 0.85);
      color: #fff;
      padding: 20px;
      text-align: center;
      transition: bottom 0.4s ease;
      display: flex;
      flex-direction: column;
      justify-content: center;
    }
    .faculty-card:hover .faculty-info { bottom: 0; }
    .faculty-name { font-size: 1.3rem; font-weight: bold; margin-top: 10px; }
    .faculty-designation { font-size: 1rem; font-weight: 500; margin: 5px 0; color: #ffcc00; }
    .faculty-expertise { font-size: 0.9rem; opacity: 0.95; }
    .elite-dashboard-wrapper {
      background: linear-gradient(120deg, #102E50, #3b2f4f);
      color: #fff;
      text-align: center;
      padding: 60px 15px;
      border-radius: 12px;
      margin: 40px 15px 0;
    }
    .elite-counter-box { margin: 20px 0; }
    .elite-counter-value { font-size: 45px; font-weight: bold; margin-bottom: 8px; }
    .campus-card {
      border-radius: 15px;
      overflow: hidden;
      box-shadow: 0 6px 12px rgba(0,0,0,0.12);
      transition: transform 0.3s ease;
      background: #fff;
    }
    .campus-card:hover { transform: translateY(-8px); }
    .campus-card img { width: 100%; height: 200px; object-fit: cover; }
    .map-container { height: 200px; border-radius: 10px; overflow: hidden; }
    iframe { width: 100%; height: 100%; border: 0; }
    .value-card {
      transition: transform 0.4s ease, background-color 0.4s ease;
      cursor: pointer;
      border-radius: 15px;
      padding: 25px;
      text-align: center;
      background: #f8f9fa;
      box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    }
    .value-card i {
      font-size: 40px;
      color: #102E50;
      margin-bottom: 15px;
      transition: transform 0.3s ease, color 0.3s ease;
    }
    .value-card:hover { transform: translateY(-10px); background-color: #102E50; color: white; }
    .value-card:hover i { transform: scale(1.2); color: #fff; }
  </style>
HTML;

include __DIR__ . '/nav.php';
?>
<section class="page-hero">
  <div class="container">
    <h1>About Elite Scholars</h1>
    <p>31 years of nurturing academic excellence, Islamic values, leadership, and lifelong curiosity across Pakistan.</p>
  </div>
</section>




<!-- ✅ About Section - Full Width -->
<div class="wide-section" data-aos="fade-down">
    <h2>About Elite Scholars</h2>
    <p>
        Elite Scholars is a distinguished educational institution dedicated to academic excellence and character development. 
        With a focus on nurturing intellectual growth and instilling moral values, Elite Scholars provides students with a 
        balanced and modern curriculum that prepares them to thrive both in this world and in the Hereafter. We offer a wide 
        range of high-quality teaching methods and enriching extracurricular activities to ensure a holistic education for 
        every child.
    </p>
</div>

<!-- ✅ History Section - Full Width -->
<div class="wide-section" data-aos="fade-down">
    <h2>History of Elite Scholars</h2>
    <p>
        The journey of Elite Scholars began with a simple yet powerful vision — to revolutionize education through commitment, 
        innovation, and Islamic values. Starting from humble beginnings, the school has grown into a network of excellence with 
        numerous campuses across the country. With thousands of students and a team of passionate educators, Elite Scholars is 
        shaping future leaders who are intellectually competent, morally upright, and socially responsible.
    </p>
</div>
<!-- Vision Statement -->
<div class="wide-section" data-aos="fade-down">
    <h2>Vision Statement</h2>
    <p>
       At Elite Scholars, our vision is to become a beacon of educational excellence where knowledge, faith, and character blend seamlessly. We aspire to nurture future leaders who are academically competent, morally upright, and socially responsible. By integrating modern teaching methodologies with timeless values, our goal is to empower students to excel in a rapidly changing world while staying rooted in faith, integrity, and compassion.
    </p>
</div>
<!-- ✅ Principal's Message Section -->
<section id="principalMessage" class="principal-section py-5" data-aos="fade-down">
  <div class="container">
    <div class="row align-items-center">
      
      <!-- Left: Principal Image -->
      <div class="col-12 col-md-4 text-center mb-4 mb-md-0">
        <img src="https://images.unsplash.com/photo-1524504388940-b1c1722653e1?w=500&h=500&fit=crop&crop=faces" 
             alt="Principal of Elite Scholars" 
             class="img-fluid rounded-circle shadow-lg principal-img">
      </div>

      <!-- Right: Principal Message -->
      <div class="col-12 col-md-8 text-center text-md-start">
        <h2 class="section-title mb-3 principal-title">Principal’s Message</h2>
        <p class="lead principal-text">
          <em>
            “At Elite Scholars, we believe that true education goes beyond textbooks. 
            Our mission is to inspire every child to unlock their full potential, 
            not only in academics but also in character, faith, and leadership. 
            Together, we are building a generation that will shine with knowledge, 
            values, and compassion.”
          </em>
        </p>
        <h5 class="mt-3 fw-bold principal-name">— Dr. Sarah Ahmed</h5>
        <p class="text-muted">Principal, Elite Scholars</p>
      </div>

    </div>
  </div>
</section>

       <section class="py-5 bg-light" data-aos="fade-down">
  <div class="container">
    <h2 class="text-center mb-5 fw-bold" style="color: #102E50; font-family: Monospace; ">👩‍🏫 School Leadership & Faculty</h2>
    <div class="row g-4">
      <?php foreach ($faculty as $member): ?>
        <div class="col-sm-6 col-lg-3">
          <div class="faculty-card">
            <img src="<?php echo $member['image']; ?>" alt="<?php echo $member['name']; ?>">
            <div class="faculty-info">
              <div class="faculty-name"><?php echo $member['name']; ?></div>
              <div class="faculty-designation"><?php echo $member['designation']; ?></div>
              <div class="faculty-expertise"><?php echo $member['expertise']; ?></div>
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
   
  <section class="py-5 bg-light" data-aos="fade-down">
  <div class="container">
    <h2 class="text-center mb-5 fw-bold" style="color: #102E50; font-family: Monospace;">Our Core Values</h2>
    <div class="row g-4">
      <?php foreach ($coreValues as $value): ?>
        <div class="col-md-4 col-lg-3">
          <div class="value-card h-100">
            <i class="<?php echo $value['icon']; ?>"></i>
            <h5 class="mt-3 fw-bold"><?php echo $value['title']; ?></h5>
            <p><?php echo $value['desc']; ?></p>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>



<section class="py-5 bg-light">
  <div class="container">
    <h2 class="text-center mb-5 fw-bold" style="color: #102E50; font-family: Monospace;" >🏫 Our Campuses</h2>
    <div class="row g-4">
      <?php foreach ($campuses as $campus): ?>
        <div class="col-md-6 col-lg-4">
          <div class="campus-card h-100">
            <img src="<?php echo $campus['image']; ?>" alt="<?php echo $campus['name']; ?>">
            <div class="p-3">
              <h5 class="fw-bold"><?php echo $campus['name']; ?></h5>
              <p><strong>📍 Address:</strong> <?php echo $campus['address']; ?></p>
              <p><strong>📞 Phone:</strong> <?php echo $campus['phone']; ?></p>
              <p><strong>✉️ Email:</strong> <?php echo $campus['email']; ?></p>
              <div class="map-container mt-3">
                <iframe src="<?php echo $campus['map']; ?>" allowfullscreen="" loading="lazy"></iframe>
              </div>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<script>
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
