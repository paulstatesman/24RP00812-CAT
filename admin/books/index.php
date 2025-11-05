<?php
require_once __DIR__ . '/../../includes/auth.php';
require_admin();
include __DIR__ . '/../../includes/header.php';
$q = trim($_GET['q'] ?? '');
$sql = 'SELECT book_id, title, author, category, status FROM books WHERE 1';
$params = [];$types='';
if ($q!==''){ $sql.=' AND (title LIKE ? OR author LIKE ?)'; $like="%$q%"; $params[]=$like;$params[]=$like;$types.='ss'; }
$sql .= ' ORDER BY created_at DESC';
$stmt=$conn->prepare($sql);
if($params){$stmt->bind_param($types, ...$params);} $stmt->execute();
$books=$stmt->get_result()->fetch_all(MYSQLI_ASSOC);
?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h1 class="h4">Manage Books</h1>
  <a href="/karongi-library/admin/books/create.php" class="btn btn-primary">Add Book</a>
</div>
<form class="row g-2 mb-3">
  <div class="col-md-10"><input name="q" value="<?php echo htmlspecialchars($q); ?>" class="form-control" placeholder="Search"></div>
  <div class="col-md-2"><button class="btn btn-secondary w-100">Search</button></div>
</form>
<div class="card p-0">
  <div class="table-responsive">
    <table class="table table-striped mb-0">
      <thead><tr><th>Title</th><th>Author</th><th>Category</th><th>Status</th><th class="text-end">Actions</th></tr></thead>
      <tbody>
        <?php foreach($books as $b): ?>
        <tr>
          <td><?php echo htmlspecialchars($b['title']); ?></td>
          <td><?php echo htmlspecialchars($b['author']); ?></td>
          <td><?php echo htmlspecialchars($b['category']); ?></td>
          <td><?php echo htmlspecialchars($b['status']); ?></td>
          <td class="text-end">
            <a class="btn btn-sm btn-outline-primary" href="/karongi-library/admin/books/edit.php?id=<?php echo (int)$b['book_id']; ?>">Edit</a>
            <a class="btn btn-sm btn-outline-danger" href="/karongi-library/admin/books/delete.php?id=<?php echo (int)$b['book_id']; ?>" onclick="return confirm('Delete this book?')">Delete</a>
          </td>
        </tr>
        <?php endforeach; ?>
        <?php if(!$books): ?><tr><td colspan="5" class="text-center">No books</td></tr><?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
