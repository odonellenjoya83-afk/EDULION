<?php
require_once 'OnAllPage.php';

/* PageSetUp configuration */
$pageTitleKey = 'home_title';
$activePage   = 'home';
$pageCss      = 'CssFiles/HomePage.css';

/* Hide the shared arrow banner ONLY on Home */
$hideBanner = true;

/* Page content */
ob_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>EDULION - Home</title>
  <link rel="stylesheet" href="PageSetUp.css">
  <link rel="stylesheet" href="homepage-styles.css">
  <link href="https://fonts.googleapis.com/css2?family=Crimson+Pro:wght@400;600;700;900&family=DM+Sans:wght@400;500;700&display=swap" rel="stylesheet">
</head>
<body>


    <!-- PAGE CONTENT -->
    <div class="page-content">
      
      <!-- 3x2 GRID HERO -->
      <section class="home-hero-grid">
        <div class="hero-grid">
          <div class="tile tile-img">
            <img src="Pictures/Two high school students.png" alt="Students learning">
          </div>

          <div class="tile tile-blue">
            <h2>What is EDULION?</h2>
            <p>EDULION is a comprehensive educational platform designed to connect students, parents, and schools in Cameroon.</p>
            <p>We provide modern tools and resources to enhance the learning experience and streamline school management.</p>
            <div class="mini-actions">
              <a class="mini-link" href="about.html">Learn more →</a>
            </div>
          </div>

          <div class="tile tile-img">
            <img src="Pictures/Kindergarden student.png" alt="School staff">
          </div>

          <div class="tile tile-pink">
            <h2>Who is it for?</h2>
            <p class="tile-text">EDULION serves students, parents, teachers, and educational institutions across Cameroon.</p>
            <p class="tile-text">Whether you're looking for quality education or want to digitize your school, we're here for you.</p>
            <div class="pill-row">
              <span class="pill">Students</span>
              <span class="pill">Parents</span>
              <span class="pill">Schools</span>
            </div>
          </div>

          <div class="tile tile-img">
            <img src="Pictures/homepageimage.jpeg" alt="Parent paying by phone">
          </div>

          <div class="tile tile-gold">
            <h2>Our goal for education in Cameroon</h2>
            <p class="tile-text">We aim to make quality education accessible to every child in Cameroon through technology and innovation.</p>
            <p class="tile-text">Join us in transforming education and building a brighter future for our children.</p>
            <div class="mini-actions">
              <a class="mini-link" href="join.html">Register your school →</a>
            </div>
          </div>
        </div>
      </section>

      <!-- HERO SECTION -->
      <section class="hero">
        <div class="hero-content">
          <div class="hero-badge">Excellence in Education</div>
          <h2 class="hero-title">
            Empowering <span class="highlight">Future Leaders</span><br>
            Through Quality Education
          </h2>
          <p class="hero-subtitle">
            Join EDULION and discover a world of opportunities where innovation meets tradition, 
            and every student's potential is nurtured to excellence.
          </p>
          <div class="hero-cta">
            <a href="programs.html" class="cta-button cta-primary">
              <span>Explore Programs</span>
              <span>→</span>
            </a>
            <a href="contact.html" class="cta-button cta-secondary">
              <span>Book a Tour</span>
              <span>🎯</span>
            </a>
          </div>
        </div>
      </section>

      <!-- FEATURES -->
      <section class="features">
        <div class="section-header">
          <div class="section-tag">What We Offer</div>
          <h2 class="section-title">Why Choose EDULION?</h2>
          <p class="section-description">
            We provide a comprehensive educational experience designed to prepare students for success in an ever-changing world.
          </p>
        </div>
        <div class="features-grid">
          <div class="feature-card">
            <div class="feature-icon">🎯</div>
            <h3 class="feature-title">Expert Faculty</h3>
            <p class="feature-description">
              Learn from industry professionals and experienced educators dedicated to your success.
            </p>
          </div>
          <div class="feature-card">
            <div class="feature-icon">💡</div>
            <h3 class="feature-title">Modern Curriculum</h3>
            <p class="feature-description">
              Stay ahead with cutting-edge programs designed for today's competitive landscape.
            </p>
          </div>
          <div class="feature-card">
            <div class="feature-icon">🌍</div>
            <h3 class="feature-title">Global Network</h3>
            <p class="feature-description">
              Connect with students and professionals from around the world to expand your horizons.
            </p>
          </div>
          <div class="feature-card">
            <div class="feature-icon">🏆</div>
            <h3 class="feature-title">Career Support</h3>
            <p class="feature-description">
              Comprehensive career services to help you launch your professional journey with confidence.
            </p>
          </div>
          <div class="feature-card">
            <div class="feature-icon">🔬</div>
            <h3 class="feature-title">Research Opportunities</h3>
            <p class="feature-description">
              Engage in groundbreaking research projects with state-of-the-art facilities.
            </p>
          </div>
          <div class="feature-card">
            <div class="feature-icon">🤝</div>
            <h3 class="feature-title">Student Community</h3>
            <p class="feature-description">
              Join a vibrant community of learners who support and inspire each other.
            </p>
          </div>
        </div>
      </section>

      <!-- HOW IT WORKS -->
      <section class="how-it-works">
        <div class="section-header">
          <div class="section-tag">Process</div>
          <h2 class="section-title">How Edulion Works</h2>
          <p class="section-description">
            A simple and secure way for schools and families to manage tuition payments and records.
          </p>
        </div>
        <div class="steps-container">
          <div class="step-card">
            <div class="step-number">1</div>
            <h3 class="step-title">Register</h3>
            <p class="step-description">
              Schools register on Edulion, and parents access the platform using their whatsapp number and PIN.
            </p>
          </div>
          <div class="step-card">
            <div class="step-number">2</div>
            <h3 class="step-title">Add Students Information</h3>
            <p class="step-description">
              parents or school admins enter students details ,select the school, and confirm enrollment information.
            </p>
          </div>
          <div class="step-card">
            <div class="step-number">3</div>
            <h3 class="step-title">Pay Tuition</h3>
            <p class="step-description">
              Parents pay schools fees using Mobile Money, submit payment confirmation, and upload proof securely.
            </p>
          </div>
          <div class="step-card">
            <div class="step-number">4</div>
            <h3 class="step-title">Payment Verification</h3>
            <p class="step-description">
              School admins verify payments,update students records, and ensure accurate financial tracking.
            </p>
          </div>
        </div>
      </section>

      <!-- FUTURE STEPS -->
      <section class="future-steps">
        <div class="section-header">
          <div class="section-tag">Your Edulion Journey</div>
          <h2 class="section-title">How Edulion Supports Your School Journey</h2>
          <p class="section-description">
            Discover what awaits you on your educational journey with EDULION.
          </p>
        </div>
        <div class="timeline">
          <div class="timeline-item">
            <div class="timeline-icon">📝</div>
            <div class="timeline-content">
              <h3 class="timeline-title">Enrollment & SetUp</h3>
              <p class="timeline-description">
                Parents register students,schools set up acadmic years,classes, and tuition plans, all in one place.
              </p>
            </div>
          </div>
          <div class="timeline-item">
            <div class="timeline-icon">📚</div>
            <div class="timeline-content">
              <h3 class="timeline-title">Tuition Payments</h3>
              <p class="timeline-description">
                Families pay school fees securly using Mobile Money, upload proof, and track payment status with confidence.
              </p>
            </div>
          </div>
          <div class="timeline-item">
            <div class="timeline-icon">🎯</div>
            <div class="timeline-content">
              <h3 class="timeline-title">School Management</h3>
              <p class="timeline-description">
               Schools Admins manage students,classes,academic years, and verify payments through a simple dashboard.
              </p>
            </div>
          </div>
          <div class="timeline-item">
            <div class="timeline-icon">🎓</div>
            <div class="timeline-content">
              <h3 class="timeline-title">Academic Progress</h3>
              <p class="timeline-description">
                Students remainproperly enrolled, records stay organized, and schools maintain accurate academic data.
              </p>
            </div>
          </div>
        </div>
      </section>

      <!-- PAYMENT SECTION -->
      <section class="payment-section">
        <div class="payment-content">
          <div class="payment-header">
            <div class="payment-badge">Secure Payment Options</div>
            <h2 class="payment-title">Easy & Convenient Payment Methods</h2>
            <p class="section-description">
              We offer flexible payment options to make your education accessible and hassle-free.
            </p>
          </div>
          <div class="payment-grid">
            <div class="payment-card">
              <div class="payment-logo">
              <img class="payment-logo-img"src="Pictures/MtnMomoLogo.jpeg" alt="MTN Mobile Money"></div>
              <h3 class="payment-method-title">MTN Mobile Money</h3>
              <p class="payment-description">
                Pay securely using MTN Mobile Money for instant confirmation and convenience.
              </p>
              <div class="payment-features">
                <div class="payment-feature">Instant payment confirmation</div>
                <div class="payment-feature">No transaction fees</div>
                <div class="payment-feature">24/7 availability</div>
                <div class="payment-feature">Secure & encrypted</div>
              </div>
              <a href="#" class="payment-cta">Pay with MTN MoMo</a>
            </div>
            <div class="payment-card">
              <div class="payment-logo">
              <img class="payment-logo-img"src="Pictures/OrangeMoneylogo.jpeg" alt="Orange Money"></div>
              <h3 class="payment-method-title">Orange Money</h3>
              <p class="payment-description">
                Quick and easy payments through Orange Money mobile wallet service.
              </p>
              <div class="payment-features">
                <div class="payment-feature">Fast processing</div>
                <div class="payment-feature">Low transaction costs</div>
                <div class="payment-feature">Wide accessibility</div>
                <div class="payment-feature">Reliable service</div>
              </div>
              <a href="#" class="payment-cta">Pay with Orange Money</a>
            </div>
          
            </div>
          </div>
        </div>
      </section>

      <!-- CTA SECTION -->
      <section class="cta-section">
        <div class="cta-content">
          <h2 class="cta-title">Ready to Start Your Journey?</h2>
          <p class="cta-text">
            Join thousands of schools who have transformed their Education system with  EDULION. 
           
          </p>
          <div class="hero-cta">
            <a href="admissions.html" class="cta-button cta-primary">
              <span>Pay Tuition</span>
              <span>✨</span>
            </a>
            <a href="#" class="cta-button cta-secondary">
              <span>Register your school now</span>
              <span>📥</span>
            </a>
          </div>
        </div>
      </section>

    </div>



  <!-- JAVASCRIPT -->
  <script>
    // Scroll animations
    const observerOptions = {
      threshold: 0.1,
      rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.style.opacity = '1';
          entry.target.style.transform = 'translateY(0)';
        }
      });
    }, observerOptions);

    document.querySelectorAll('.feature-card, .step-card, .timeline-item, .payment-card').forEach(el => {
      el.style.opacity = '0';
      el.style.transform = 'translateY(30px)';
      el.style.transition = 'all 0.6s ease-out';
      observer.observe(el);
    });

    // Language switcher
    document.querySelectorAll('.lang-btn').forEach(btn => {
      btn.addEventListener('click', function(e) {
        document.querySelectorAll('.lang-btn').forEach(b => b.classList.remove('active'));
        this.classList.add('active');
      });
    });

    // Smooth scroll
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

    // Tile animations
    document.querySelectorAll('.tile').forEach((tile, index) => {
      tile.style.opacity = '0';
      tile.style.transform = 'scale(0.95)';
      tile.style.transition = `all 0.5s ease-out ${index * 0.1}s`;
      
      const tileObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
          if (entry.isIntersecting) {
            entry.target.style.opacity = '1';
            entry.target.style.transform = 'scale(1)';
          }
        });
      }, { threshold: 0.2 });
      
      tileObserver.observe(tile);
    });

    // Mobile menu
    function initMobileMenu() {
      const nav = document.querySelector('.main-nav');
      let menuToggle = document.querySelector('.menu-toggle');
      
      if (window.innerWidth <= 768 && !menuToggle) {
        menuToggle = document.createElement('button');
        menuToggle.className = 'menu-toggle';
        menuToggle.innerHTML = '☰';
        menuToggle.setAttribute('aria-label', 'Toggle menu');
        
        nav.parentElement.insertBefore(menuToggle, nav);
        
        menuToggle.addEventListener('click', () => {
          nav.classList.toggle('show');
          menuToggle.innerHTML = nav.classList.contains('show') ? '✕' : '☰';
        });
      }
    }

    window.addEventListener('load', () => {
      const inViewportElements = document.querySelectorAll('.hero-badge, .hero-title, .hero-subtitle');
      inViewportElements.forEach(el => {
        if (el.getBoundingClientRect().top < window.innerHeight) {
          el.style.animationPlayState = 'running';
        }
      });
      
      initMobileMenu();
    });

    let resizeTimer;
    window.addEventListener('resize', () => {
      clearTimeout(resizeTimer);
      resizeTimer = setTimeout(() => {
        const menuToggle = document.querySelector('.menu-toggle');
        if (window.innerWidth > 768 && menuToggle) {
          menuToggle.remove();
          document.querySelector('.main-nav').classList.remove('show');
        } else if (window.innerWidth <= 768 && !menuToggle) {
          initMobileMenu();
        }
      }, 250);
    });
  </script>
</body>
</html>

<?php
$pageContent = ob_get_clean();
include 'PageSetUp.php';
