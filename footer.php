<?php
// Footer for Researches Website
?>
<footer class="footer bg-light shadow-sm py-5 mt-5">
  <div class="container">
    <div class="row g-4">
      <!-- Company Info -->
      <div class="col-lg-4 col-md-6">
        <div class="footer-brand mb-3">
          <img src="images/logo.png" alt="Logo" width="40" height="40" class="me-2">
          <span class="fw-bold text-primary">Researches Website</span>
        </div>
        <p class="text-muted mb-3">
          Connect with top researchers and access a vast library of academic resources. 
          Share your knowledge and discover groundbreaking research.
        </p>
        <div class="social-links">
          <a href="#" class="text-muted me-3"><i class="fab fa-facebook-f"></i></a>
          <a href="#" class="text-muted me-3"><i class="fab fa-twitter"></i></a>
          <a href="#" class="text-muted me-3"><i class="fab fa-linkedin-in"></i></a>
          <a href="#" class="text-muted"><i class="fab fa-instagram"></i></a>
        </div>
      </div>
      
      <!-- Quick Links -->
      <div class="col-lg-2 col-md-6">
        <h6 class="fw-bold text-dark mb-3">Quick Links</h6>
        <ul class="list-unstyled">
          <li class="mb-2"><a href="index.php" class="text-muted text-decoration-none">Home</a></li>
          <li class="mb-2"><a href="about.php" class="text-muted text-decoration-none">About Us</a></li>
          <li class="mb-2"><a href="research.php" class="text-muted text-decoration-none">Researches</a></li>
          <li class="mb-2"><a href="blog.php" class="text-muted text-decoration-none">Blog</a></li>
          <li class="mb-2"><a href="contact.php" class="text-muted text-decoration-none">Contact</a></li>
        </ul>
      </div>
      
      <!-- Research Categories -->
      <div class="col-lg-2 col-md-6">
        <h6 class="fw-bold text-dark mb-3">Categories</h6>
        <ul class="list-unstyled">
          <li class="mb-2"><a href="#" class="text-muted text-decoration-none">Technology</a></li>
          <li class="mb-2"><a href="#" class="text-muted text-decoration-none">Healthcare</a></li>
          <li class="mb-2"><a href="#" class="text-muted text-decoration-none">Science</a></li>
          <li class="mb-2"><a href="#" class="text-muted text-decoration-none">Education</a></li>
          <li class="mb-2"><a href="#" class="text-muted text-decoration-none">Business</a></li>
        </ul>
      </div>
      
      <!-- Contact Info -->
      <div class="col-lg-4 col-md-6">
        <h6 class="fw-bold text-dark mb-3">Contact Us</h6>
        <div class="contact-info">
          <div class="d-flex align-items-center mb-2">
            <i class="fas fa-envelope text-primary me-2"></i>
            <span class="text-muted">info@researches.com</span>
          </div>
          <div class="d-flex align-items-center mb-2">
            <i class="fas fa-phone text-primary me-2"></i>
            <span class="text-muted">+1 (555) 123-4567</span>
          </div>
          <div class="d-flex align-items-center mb-3">
            <i class="fas fa-map-marker-alt text-primary me-2"></i>
            <span class="text-muted">123 Research Street, Academic City, AC 12345</span>
          </div>
        </div>
        <div class="newsletter">
          <h6 class="fw-bold text-dark mb-2">Newsletter</h6>
          <form class="d-flex">
            <input type="email" class="form-control me-2" placeholder="Enter your email">
            <button type="submit" class="btn btn-primary">Subscribe</button>
          </form>
        </div>
      </div>
    </div>
    
    <!-- Bottom Footer -->
    <hr class="my-4">
    <div class="row align-items-center">
      <div class="col-md-6">
        <p class="text-muted mb-0">&copy; 2024 Researches Website. All rights reserved.</p>
      </div>
      <div class="col-md-6 text-md-end">
        <a href="#" class="text-muted text-decoration-none me-3">Privacy Policy</a>
        <a href="#" class="text-muted text-decoration-none me-3">Terms of Service</a>
        <a href="#" class="text-muted text-decoration-none">Cookie Policy</a>
      </div>
    </div>
  </div>
</footer>

<style>
.footer {
  background: #f8f9fa !important;
  border-top: 1px solid #e9ecef;
}

.footer-brand {
  display: flex;
  align-items: center;
}

.social-links a {
  display: inline-block;
  width: 35px;
  height: 35px;
  line-height: 35px;
  text-align: center;
  border-radius: 50%;
  background: #fff;
  border: 1px solid #e9ecef;
  transition: all 0.3s ease;
}

.social-links a:hover {
  background: #007bff;
  color: #fff !important;
  border-color: #007bff;
  transform: translateY(-2px);
}

.footer h6 {
  color: #2c3e50;
  font-weight: 600;
}

.footer ul li a {
  transition: color 0.3s ease;
}

.footer ul li a:hover {
  color: #007bff !important;
}

.contact-info i {
  width: 16px;
}

.newsletter .form-control {
  border-radius: 8px;
  border: 1px solid #e9ecef;
}

.newsletter .btn {
  border-radius: 8px;
  padding: 0.5rem 1rem;
}

@media (max-width: 768px) {
  .footer {
    text-align: center;
  }
  
  .social-links {
    justify-content: center;
  }
  
  .contact-info {
    text-align: left;
  }
}
</style> 