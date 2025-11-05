<?php
require_once __DIR__ . '/config/db.php';
include __DIR__ . '/includes/header.php';
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $user_id = trim($_POST['user_id'] ?? '');

    if ($username === '' || $email === '' || $password === '' || $user_id === '') {
        $errors[] = 'All fields are required.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Invalid email address.';
    }
    if (strlen($password) < 6) {
        $errors[] = 'Password must be at least 6 characters.';
    }

    if (!$errors) {
        try {
            $stmt = $conn->prepare('SELECT id FROM users WHERE email = ? OR user_id = ?');
            $stmt->bind_param('ss', $email, $user_id);
            $stmt->execute();
            $stmt->store_result();
            if ($stmt->num_rows > 0) {
                $errors[] = 'Email or User ID already in use.';
            }
            $stmt->close();
        } catch (Throwable $e) {
            $errors[] = 'Server error.';
        }
    }

    if (!$errors) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare('INSERT INTO users (username, email, password_hash, user_id) VALUES (?,?,?,?)');
        $stmt->bind_param('ssss', $username, $email, $hash, $user_id);
        $stmt->execute();
        $_SESSION['user'] = [
            'id' => $stmt->insert_id,
            'username' => $username,
            'email' => $email,
            'user_id' => $user_id,
            'role' => 'student'
        ];
        header('Location: /karongi-library/dashboard.php');
        exit;
    }
}
?>
<div class="row justify-content-center">
  <div class="col-md-6">
    <div class="card p-4">
      <h1 class="h4 mb-3">Register</h1>
      <?php if ($errors): ?>
        <div class="alert alert-danger"><?php echo implode('<br>', $errors); ?></div>
      <?php endif; ?>
      <form method="post" novalidate>
        <div class="mb-3">
          <label class="form-label">Username</label>
          <input type="text" name="username" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Email</label>
          <input type="email" name="email" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Password</label>
          <input type="password" name="password" class="form-control" minlength="6" required>
        </div>
        <div class="mb-3">
          <label class="form-label">User ID</label>
          <input type="text" name="user_id" class="form-control" required>
        </div>
        <button class="btn btn-primary w-100">Create Account</button>
      </form>
    </div>
  </div>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
