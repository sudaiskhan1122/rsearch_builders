<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Researches Website Navbar</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="css/navbar.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light bg-light shadow-sm py-3">
  <div class="container-fluid">
    <!-- Logo only -->
    <a class="navbar-brand d-flex align-items-center" href="index.php">
      <img src="images/logo.png" alt="Logo" width="40" height="40" id="logo">
    </a>
    <!-- Hamburger for mobile -->
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <!-- Menu and Search -->
    <div class="collapse navbar-collapse justify-content-center" id="navbarNav">
      <ul class="navbar-nav mx-auto mb-2 mb-lg-0" id="nav-menu">
        <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="about.php">About</a></li>
        <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
        <li class="nav-item"><a class="nav-link" href="blog.php">Blog</a></li>
        <li class="nav-item"><a class="nav-link" href="research.php">Researches</a></li>
        <li class="nav-item">
          <form class="d-flex ms-3" role="search" action="search.php" method="GET">
            <input class="form-control me-2" type="search" name="q" placeholder="Search researches..." aria-label="Search">
            <button class="btn btn-outline-success" type="submit"><i class="fas fa-search"></i></button>
          </form>
        </li>
      </ul>
    </div>
    <!-- User Icon -->
    <div class="user-dropdown ms-auto position-relative" id="user-dropdown">
      <i class="fas fa-user-circle fa-2x user-icon" id="userIcon"></i>
      <div class="dropdown-menu dropdown-menu-end p-3" id="userMenu">
        <?php if(isset($_SESSION['user_id']) || isset($_SESSION['admin_id'])): ?>
          <?php if(isset($_SESSION['admin_id'])): ?>
            <div class="dropdown-header">
              <i class="fas fa-user-shield text-warning"></i> Administrator
            </div>
            <a class="dropdown-item" href="admin/index.php">
              <i class="fas fa-tachometer-alt"></i> Admin Panel
            </a>
            <div class="dropdown-divider"></div>
            <a class="dropdown-item" href="admin/logout.php">
              <i class="fas fa-sign-out-alt"></i> Logout
            </a>
          <?php elseif(isset($_SESSION['user_id'])): ?>
            <div class="dropdown-header">
              <i class="fas fa-user"></i> User
            </div>
            <a class="dropdown-item" href="profile.php">
              <i class="fas fa-user-edit"></i> Profile
            </a>
            <a class="dropdown-item" href="dashboard.php">
              <i class="fas fa-tachometer-alt"></i> Dashboard
            </a>
            <div class="dropdown-divider"></div>
            <a class="dropdown-item" href="logout.php">
              <i class="fas fa-sign-out-alt"></i> Logout
            </a>
          <?php endif; ?>
        <?php else: ?>
          <a class="dropdown-item" href="login.php">
            <i class="fas fa-sign-in-alt"></i> Login
          </a>
          <a class="dropdown-item" href="register.php">
            <i class="fas fa-user-plus"></i> Register
          </a>
          <div class="dropdown-divider"></div>
          <a class="dropdown-item" href="admin/login.php">
            <i class="fas fa-user-shield"></i> Admin Login
          </a>
        <?php endif; ?>
      </div>
    </div>
  </div>
</nav>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<!-- GSAP -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
<!-- Custom JS -->
<script src="js/navbar.js"></script>
<script>
// GSAP animation for navbar items
window.addEventListener('DOMContentLoaded', () => {
  gsap.from('#logo', {duration: 1, x: -50, opacity: 0, ease: 'power2.out'});
  gsap.from('#nav-menu .nav-item', {duration: 1, y: -30, opacity: 0, stagger: 0.1, delay: 0.3, ease: 'power2.out'});
  gsap.from('#userIcon', {duration: 1, x: 50, opacity: 0, delay: 0.7, ease: 'power2.out'});
});
// User icon dropdown
const userIcon = document.getElementById('userIcon');
const userMenu = document.getElementById('userMenu');
userIcon.addEventListener('mouseenter', () => {
  userMenu.classList.add('show');
});
userIcon.addEventListener('mouseleave', () => {
  setTimeout(() => { if (!userMenu.matches(':hover')) userMenu.classList.remove('show'); }, 200);
});
userMenu.addEventListener('mouseleave', () => {
  userMenu.classList.remove('show');
});
userMenu.addEventListener('mouseenter', () => {
  userMenu.classList.add('show');
});
</script>
</body>
</html> 