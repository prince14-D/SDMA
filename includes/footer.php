<!-- WhatsApp Floating Button -->
<a href="https://wa.me/231886123456?text=Hello%20Sarah%20Doe%20Memorial%20Academy,%20I%20would%20like%20to%20inquire%20about..." 
   class="whatsapp-float" 
   target="_blank" 
   aria-label="Contact us on WhatsApp">
    <i class="fab fa-whatsapp"></i>
</a>

<footer>
    <div class="container">
        <p>&copy; <?php echo date("Y"); ?> Sarah Doe Memorial Academy. All Rights Reserved.</p>
        <p>Building the minds through academic and vocational education</p>
        <p class="developer-credit mt-2">Developed by <a href="https://teclibreria.com" target="_blank" class="text-gold">Tec Liberia Group</a></p>
    </div>
</footer>

<!-- AOS Animation Library -->
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
  // Set admission deadline
  const deadline = new Date("2026-04-30 23:59:59").getTime();

  const timer = setInterval(function () {

    const now = new Date().getTime();
    const distance = deadline - now;

    if (distance < 0) {
      clearInterval(timer);
      document.getElementById("countdown").innerHTML =
        "<h4>Admissions Closed</h4>";
      return;
    }

    const days = Math.floor(distance / (1000 * 60 * 60 * 24));
    const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
    const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
    const seconds = Math.floor((distance % (1000 * 60)) / 1000);

    document.getElementById("days").innerHTML = days;
    document.getElementById("hours").innerHTML = hours;
    document.getElementById("minutes").innerHTML = minutes;
    document.getElementById("seconds").innerHTML = seconds;

  }, 1000);
</script>

<script>
  // Initialize AOS (Animate On Scroll)
  AOS.init({
    duration: 1000,
    easing: 'ease-in-out',
    once: true,
    offset: 100
  });

  // Smooth scroll for anchor links
  document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
      e.preventDefault();
      const target = document.querySelector(this.getAttribute('href'));
      if (target) {
        target.scrollIntoView({
          behavior: 'smooth',
          block: 'start'
        });
      }
    });
  });

  // Add navbar scroll effect
  window.addEventListener('scroll', function() {
    const navbar = document.querySelector('.navbar');
    if (window.scrollY > 50) {
      navbar.classList.add('navbar-scrolled');
    } else {
      navbar.classList.remove('navbar-scrolled');
    }
  });
</script>

</body>
</html>