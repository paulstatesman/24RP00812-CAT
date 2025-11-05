<?php
require_once __DIR__ . '/auth.php';
$user = current_user();
// For any logged-in user, Home leads to Dashboard; guests go to Index
$homeHref = is_logged_in()
  ? '/karongi-library/dashboard.php'
  : '/karongi-library/index.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>RP KARONGI Library</title>
  <link rel="stylesheet" href="/karongi-library/Bootstrap/bootstrap-5.3.8-dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="/karongi-library/assets/css/custom.css">
</head>
<body>
<div class="d-flex flex-column min-vh-100">
<nav class="navbar navbar-expand-lg navbar-dark bg-primary sticky-top shadow-sm">
  <div class="container">
    <a class="navbar-brand" href="<?php echo $homeHref; ?>">RP KARONGI Library</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link" href="<?php echo $homeHref; ?>">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="/karongi-library/books.php">Books</a></li>
        <li class="nav-item"><a class="nav-link" href="/karongi-library/contact.php">Contact</a></li>
      </ul>
      <form class="d-flex me-3" role="search" action="/karongi-library/books.php" method="get">
        <input class="form-control form-control-sm me-2" type="search" name="q" placeholder="Search books" aria-label="Search">
        <button class="btn btn-sm btn-light" type="submit">Search</button>
      </form>
      <ul class="navbar-nav">
        <?php if ($user): ?>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" id="userMenu" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              <?php echo htmlspecialchars($user['username']); ?>
            </a>
            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userMenu">
              <li><a class="dropdown-item" href="/karongi-library/dashboard.php">Dashboard</a></li>
              <?php if (function_exists('is_admin_user') && is_admin_user()): ?>
                <li><a class="dropdown-item" href="/karongi-library/admin/books/index.php">Manage Books</a></li>
                <li><hr class="dropdown-divider"></li>
              <?php endif; ?>
              <li><a class="dropdown-item text-danger" href="/karongi-library/logout.php">Logout</a></li>
            </ul>
          </li>
        <?php else: ?>
          <li class="nav-item"><a class="btn btn-sm btn-outline-light me-2" href="/karongi-library/register.php">Register</a></li>
          <li class="nav-item"><a class="btn btn-sm btn-light" href="/karongi-library/login.php">Login</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
 </nav>
<main class="flex-grow-1 py-4">
  <div class="container">
