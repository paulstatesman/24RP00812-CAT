<?php
require_once __DIR__ . '/config/db.php';
include __DIR__ . '/includes/header.php';
$q = trim($_GET['q'] ?? '');
$category = trim($_GET['category'] ?? '');
$sql = "SELECT book_id, title, author, category, status FROM books WHERE 1";
$params = [];
$types = '';
if ($q !== '') {
  $sql .= " AND (title LIKE ? OR author LIKE ?)";
  $like = "%$q%";
  $params[] = $like; $params[] = $like; $types .= 'ss';
}
if ($category !== '') {
  $sql .= " AND category = ?";
  $params[] = $category; $types .= 's';
}
$sql .= " ORDER BY title ASC";
$stmt = $conn->prepare($sql);
if ($params) { $stmt->bind_param($types, ...$params); }
$stmt->execute();
$books = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$cats = $conn->query("SELECT DISTINCT category FROM books ORDER BY category")->fetch_all(MYSQLI_ASSOC);
$user = $_SESSION['user'] ?? null;
?>
<div class="card p-3 mb-3">
  <form class="row g-2">
    <div class="col-md-6"><input type="text" name="q" value="<?php echo htmlspecialchars($q); ?>" class="form-control" placeholder="Search by title or author"></div>
    <div class="col-md-4">
      <select name="category" class="form-select">
        <option value="">All categories</option>
        <?php foreach ($cats as $c): $v=$c['category']; ?>
          <option value="<?php echo htmlspecialchars($v); ?>" <?php echo $category===$v?'selected':''; ?>><?php echo htmlspecialchars($v); ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-md-2"><button class="btn btn-primary w-100">Filter</button></div>
  </form>
</div>
<div class="card p-0">
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead>
        <tr>
          <th>Title</th>
          <th>Author</th>
          <th>Category</th>
          <th>Availability</th>
          <th></th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($books as $b): ?>
          <tr>
            <td><?php echo htmlspecialchars($b['title']); ?></td>
            <td><?php echo htmlspecialchars($b['author']); ?></td>
            <td><?php echo htmlspecialchars($b['category']); ?></td>
            <td>
              <span class="badge bg-<?php echo $b['status']==='available'?'success':'secondary'; ?>"><?php echo htmlspecialchars($b['status']); ?></span>
            </td>
            <td class="text-end">
              <?php if ($user && $b['status']==='available'): ?>
                <form action="/karongi-library/borrow.php" method="post" class="d-inline">
                  <input type="hidden" name="book_id" value="<?php echo (int)$b['book_id']; ?>">
                  <button class="btn btn-sm btn-primary">Borrow</button>
                </form>
              <?php else: ?>
                <button class="btn btn-sm btn-outline-secondary" disabled>Borrow</button>
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
        <?php if (!$books): ?>
          <tr><td colspan="5" class="text-center">No books found.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
