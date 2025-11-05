<?php
require_once __DIR__ . '/includes/auth.php';
require_login();
$user = current_user();
include __DIR__ . '/includes/header.php';

if (function_exists('is_admin_user') && is_admin_user()) {
  // Admin: global borrowed overview
  $sql = 'SELECT u.username, u.email, u.user_id AS user_code, b.title, b.author, bb.borrow_date, bb.return_date, bb.status
          FROM borrowed_books bb
          JOIN users u ON bb.user_id = u.id
          JOIN books b ON bb.book_id = b.book_id
          ORDER BY bb.borrow_date DESC';
  $result = $conn->query($sql);
  $borrowed = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];

  // Overview counts
  $totalBooks = (int)($conn->query("SELECT COUNT(*) AS c FROM books")->fetch_assoc()['c'] ?? 0);
  $availableBooks = (int)($conn->query("SELECT COUNT(*) AS c FROM books WHERE status='available'")->fetch_assoc()['c'] ?? 0);
  $borrowedBooks = (int)($conn->query("SELECT COUNT(*) AS c FROM books WHERE status='borrowed'")->fetch_assoc()['c'] ?? 0);
} else {
  // Student: personal borrowed list
  $stmt = $conn->prepare('SELECT b.title, b.author, bb.borrow_date, bb.return_date, bb.status FROM borrowed_books bb JOIN books b ON bb.book_id = b.book_id WHERE bb.user_id = ? ORDER BY bb.borrow_date DESC');
  $stmt->bind_param('i', $user['id']);
  $stmt->execute();
  $borrowed = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}
?>
<div class="row g-4">
  <div class="col-md-4">
    <div class="card p-3">
      <h2 class="h5">Profile</h2>
      <div><strong>Name:</strong> <?php echo htmlspecialchars($user['username']); ?></div>
      <div><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></div>
      <div><strong>User ID:</strong> <?php echo htmlspecialchars($user['user_id']); ?></div>
      <div><strong>Role:</strong> <?php echo htmlspecialchars($user['role']); ?></div>
    </div>
  </div>
  <div class="col-md-8">
    <div class="card p-3">
      <h2 class="h5 mb-3"><?php echo (function_exists('is_admin_user') && is_admin_user()) ? 'Borrowed Books Overview' : 'My Borrowed Books'; ?></h2>
      <?php if (function_exists('is_admin_user') && is_admin_user()): ?>
        <div class="row g-3 mb-3">
          <div class="col-md-4">
            <div class="card border-0 bg-light">
              <div class="card-body">
                <div class="text-muted small">Total Books</div>
                <div class="fs-4 fw-bold"><?php echo $totalBooks; ?></div>
              </div>
            </div>
          </div>
          <div class="col-md-4">
            <div class="card border-0 bg-light">
              <div class="card-body">
                <div class="text-muted small">Available</div>
                <div class="fs-4 fw-bold text-success"><?php echo $availableBooks; ?></div>
              </div>
            </div>
          </div>
          <div class="col-md-4">
            <div class="card border-0 bg-light">
              <div class="card-body">
                <div class="text-muted small">Borrowed</div>
                <div class="fs-4 fw-bold text-warning"><?php echo $borrowedBooks; ?></div>
              </div>
            </div>
          </div>
        </div>
      <?php endif; ?>
      <div class="table-responsive">
        <table class="table table-striped">
          <thead>
            <tr>
              <?php if (function_exists('is_admin_user') && is_admin_user()): ?>
                <th>Student</th>
                <th>User ID</th>
                <th>Title</th>
                <th>Borrowed</th>
                <th>Returned</th>
                <th>Status</th>
              <?php else: ?>
                <th>Title</th>
                <th>Author</th>
                <th>Borrowed</th>
                <th>Returned</th>
                <th>Status</th>
              <?php endif; ?>
            </tr>
          </thead>
          <tbody>
            <?php if (function_exists('is_admin_user') && is_admin_user()): ?>
              <?php foreach ($borrowed as $row): ?>
                <tr>
                  <td><?php echo htmlspecialchars($row['username']); ?></td>
                  <td><?php echo htmlspecialchars($row['user_code']); ?></td>
                  <td><?php echo htmlspecialchars($row['title']); ?></td>
                  <td><?php echo htmlspecialchars($row['borrow_date']); ?></td>
                  <td><?php echo htmlspecialchars($row['return_date'] ?? '-'); ?></td>
                  <td><span class="badge bg-<?php echo $row['status']==='borrowed' ? 'warning' : 'success'; ?>"><?php echo htmlspecialchars($row['status']); ?></span></td>
                </tr>
              <?php endforeach; ?>
              <?php if (!$borrowed): ?>
                <tr><td colspan="6" class="text-center">No borrowed records.</td></tr>
              <?php endif; ?>
            <?php else: ?>
              <?php foreach ($borrowed as $row): ?>
                <tr>
                  <td><?php echo htmlspecialchars($row['title']); ?></td>
                  <td><?php echo htmlspecialchars($row['author']); ?></td>
                  <td><?php echo htmlspecialchars($row['borrow_date']); ?></td>
                  <td><?php echo htmlspecialchars($row['return_date'] ?? '-'); ?></td>
                  <td><span class="badge bg-<?php echo $row['status']==='borrowed' ? 'warning' : 'success'; ?>"><?php echo htmlspecialchars($row['status']); ?></span></td>
                </tr>
              <?php endforeach; ?>
              <?php if (!$borrowed): ?>
                <tr><td colspan="5" class="text-center">No borrowed books yet.</td></tr>
              <?php endif; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
