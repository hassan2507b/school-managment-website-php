<!-- foooter -->
<footer id="eliteFooter" style="background-color: #102E50; color: white; padding: 40px 20px 20px; font-family: 'Poppins', 'Segoe UI', sans-serif; margin-top: 30px;">
  <div style="display: flex; flex-wrap: wrap; justify-content: space-between; gap: 24px; max-width: 1200px; margin: auto;">
    
    <!-- Left: About -->
    <div style="flex: 1 1 260px;">
      <h3 style="margin-top: 0; font-family: 'Pacifico', cursive;">Elite Scholars</h3>
      <p style="line-height: 1.7; color: rgba(255,255,255,0.85); font-size: 0.94rem;">
        Elite Scholars is a modern educational institute committed to academic excellence,
        Islamic values, and student character development across Pakistan.
      </p>
      <div class="d-flex gap-3 mt-3">
        <a href="photos_videos.php" class="text-white-50 text-decoration-none" title="Gallery"><i class="bi bi-images fs-5"></i></a>
        <a href="downloads.php" class="text-white-50 text-decoration-none" title="Downloads"><i class="bi bi-file-earmark-arrow-down fs-5"></i></a>
        <a href="our_books.php" class="text-white-50 text-decoration-none" title="Our Books"><i class="bi bi-book fs-5"></i></a>
        <a href="donation.php" class="text-white-50 text-decoration-none" title="Scholarships & Donations"><i class="bi bi-heart-fill fs-5"></i></a>
      </div>
    </div>

    <!-- Middle: Quick Links -->
    <div style="flex: 1 1 180px;">
      <h5 style="font-weight: 600; margin-bottom: 12px;">Quick Links</h5>
      <ul style="list-style: none; padding: 0; line-height: 2; font-size: 0.94rem;">
        <li><a href="index.php" style="color: #ffffffd9; text-decoration: none;">Home</a></li>
        <li><a href="about.php" style="color: #ffffffd9; text-decoration: none;">About Us</a></li>
        <li><a href="courses.php" style="color: #ffffffd9; text-decoration: none;">Courses</a></li>
        <li><a href="campuses.php" style="color: #ffffffd9; text-decoration: none;">Campuses</a></li>
        <li><a href="achievements.php" style="color: #ffffffd9; text-decoration: none;">Achievements</a></li>
      </ul>
    </div>

    <!-- Resources & Portals -->
    <div style="flex: 1 1 180px;">
      <h5 style="font-weight: 600; margin-bottom: 12px;">Resources</h5>
      <ul style="list-style: none; padding: 0; line-height: 2; font-size: 0.94rem;">
        <li><a href="admission_detailes.php" style="color: #ffffffd9; text-decoration: none;">Admission Details</a></li>
        <li><a href="student_portal.php" style="color: #ffffffd9; text-decoration: none;">Student Portal</a></li>
        <li><a href="our_books.php" style="color: #ffffffd9; text-decoration: none;">Our Books</a></li>
        <li><a href="downloads.php" style="color: #ffffffd9; text-decoration: none;">Downloads</a></li>
        <li><a href="admin.php" style="color: #ffcc00; text-decoration: none;">Admin Panel</a></li>
      </ul>
    </div>

    <!-- Right: Contact Info -->
    <div style="flex: 1 1 250px;">
      <h5 style="font-weight: 600; margin-bottom: 12px;">Contact Us</h5>
      <p style="font-size: 0.94rem; color: rgba(255,255,255,0.88);"><i class="bi bi-geo-alt-fill text-warning me-2"></i> 123 Elite Road, Lahore, Pakistan</p>
      <p style="font-size: 0.94rem; color: rgba(255,255,255,0.88);"><i class="bi bi-telephone-fill text-warning me-2"></i> +92 300 1234567</p>
      <p style="font-size: 0.94rem; color: rgba(255,255,255,0.88);"><i class="bi bi-envelope-fill text-warning me-2"></i> info@elitescholars.pk</p>
      <a href="contact_us.php" class="btn btn-sm btn-outline-light rounded-pill px-3 mt-1">Send Inquiry</a>
    </div>
  </div>

  <!-- Bottom -->
  <div style="text-align: center; border-top: 1px solid #ffffff33; margin-top: 25px; padding-top: 15px; font-size: 0.9rem; color: rgba(255,255,255,0.75);">
    <p class="mb-2">&copy; <?= date("Y") ?> Elite Scholars. All rights reserved.</p>
    <div style="background: rgba(0, 0, 0, 0.22); border-radius: 8px; padding: 10px 14px; display: inline-flex; flex-wrap: wrap; justify-content: center; align-items: center; gap: 14px; font-size: 0.88rem; color: #ffffff;">
      <span><i class="bi bi-palette-fill text-warning me-1"></i> Designed by <strong style="color: #ffcc00;">Hassan</strong></span>
      <span>|</span>
      <a href="mailto:hassanwork.pk@gmail.com" style="color: #ffffff; text-decoration: none;">
        <i class="bi bi-envelope-fill text-warning me-1"></i> hassanwork.pk@gmail.com
      </a>
      <span>|</span>
      <a href="https://wa.me/923710391108" target="_blank" style="color: #ffffff; text-decoration: none;">
        <i class="bi bi-whatsapp text-success me-1"></i> +923710391108 (WhatsApp)
      </a>
    </div>
  </div>
</footer>

<button id="backToTopBtn" title="Back to Top" aria-label="Back to Top">
  <i class="bi bi-arrow-up"></i>
</button>

<!-- ✅ Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
  if (typeof AOS !== 'undefined') {
    AOS.init({ duration: 850, once: true });
  }
  const backToTopBtn = document.getElementById('backToTopBtn');
  if (backToTopBtn) {
    window.addEventListener('scroll', () => {
      backToTopBtn.style.display = window.scrollY > 300 ? 'inline-flex' : 'none';
      backToTopBtn.style.alignItems = 'center';
      backToTopBtn.style.justifyContent = 'center';
    });
    backToTopBtn.addEventListener('click', () => {
      window.scrollTo({ top: 0, behavior: 'smooth' });
    });
  }
</script>
</body>
</html>
