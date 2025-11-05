<?php
require_once __DIR__ . '/includes/auth.php';
if (is_logged_in()) {
  header('Location: /karongi-library/dashboard.php');
  exit;
}
include __DIR__ . '/includes/header.php';
?>
<div class="row g-4">
  <div class="col-md-8">
    <div class="card p-4">
      <h1 class="h3">Welcome to RP KARONGI Library</h1>
      <p>Find and borrow books online. Register or log in to get started.</p>
      <a href="/karongi-library/books.php" class="btn btn-primary">Browse Books</a>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card p-4">
      <h2 class="h5">Quick Links</h2>
      <ul class="list-unstyled mb-0">
        <li><a href="/karongi-library/register.php">Create an account</a></li>
        <li><a href="/karongi-library/login.php">Login</a></li>
        <li><a href="/karongi-library/contact.php">Contact</a></li>
      </ul>
    </div>
  </div>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
