<?php
// One-time utility to create an admin directly in DB and map to admins table.
// Visit: http://localhost/karongi-library/scripts/create_admin.php
// After using it, DELETE this file for security.
require_once __DIR__ . '/../config/db.php';

$info = '';$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $user_id = trim($_POST['user_id'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username===''||$email===''||$user_id===''||$password==='') {
        $error = 'All fields are required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Invalid email.';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters.';
    } else {
        try {
            $conn->begin_transaction();
            // Ensure admins table exists
            $conn->query("CREATE TABLE IF NOT EXISTS admins (
              id INT AUTO_INCREMENT PRIMARY KEY,
              user_id INT NOT NULL UNIQUE,
              created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
              CONSTRAINT fk_admin_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
            ) ENGINE=InnoDB");

            $stmt = $conn->prepare('SELECT id FROM users WHERE email = ? OR user_id = ?');
            $stmt->bind_param('ss', $email, $user_id);
            $stmt->execute();
            $stmt->store_result();
            if ($stmt->num_rows > 0) { throw new Exception('Email or Student ID already exists.'); }
            $stmt->close();

            $hash = password_hash($password, PASSWORD_DEFAULT);
            // Insert user (role can remain 'student' if using admins table as source of truth)
            $stmt = $conn->prepare('INSERT INTO users (username, email, password_hash, user_id, role) VALUES (?,?,?,?,\'admin\')');
            $stmt->bind_param('ssss', $username, $email, $hash, $user_id);
            $stmt->execute();
            $user_id = $stmt->insert_id;

            // Map into admins table
            $stmt = $conn->prepare('INSERT INTO admins (user_id) VALUES (?)');
            $stmt->bind_param('i', $user_id);
            $stmt->execute();

            $conn->commit();
            $info = 'Admin created: ' . htmlspecialchars($email);
        } catch (Throwable $e) {
            $conn->rollback();
            $error = 'Failed to create admin.';
        }
    }
}
?>
<!doctype html>
<html lang="en"><head><meta charset="utf-8"><title>Create Admin</title>
<link rel="stylesheet" href="/karongi-library/Bootstrap/bootstrap-5.3.8-dist/css/bootstrap.min.css">
</head><body class="p-4">
<div class="container" style="max-width:560px;">
  <div class="card p-4">
    <h1 class="h5 mb-3">Create Admin (One-time)</h1>
    <?php if ($info): ?><div class="alert alert-success"><?php echo $info; ?></div><?php endif; ?>
    <?php if ($error): ?><div class="alert alert-danger"><?php echo $error; ?></div><?php endif; ?>
    <form method="post">
      <div class="mb-3"><label class="form-label">Username</label><input name="username" class="form-control" required></div>
      <div class="mb-3"><label class="form-label">Email</label><input type="email" name="email" class="form-control" required></div>
      <div class="mb-3"><label class="form-label">User ID</label><input name="user_id" class="form-control" required></div>
      <div class="mb-3"><label class="form-label">Password</label><input type="password" name="password" class="form-control" minlength="6" required></div>
      <button class="btn btn-primary">Create Admin</button>
    </form>
    <div class="small text-muted mt-3">After creating an admin, delete this file at <code>scripts/create_admin.php</code>.</div>
  </div>
</div>
</body></html>
