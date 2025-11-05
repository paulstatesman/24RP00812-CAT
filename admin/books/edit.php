<?php
require_once __DIR__ . '/../../includes/auth.php';
require_admin();
$id=(int)($_GET['id']??0);
$stmt=$conn->prepare('SELECT * FROM books WHERE book_id=?');$stmt->bind_param('i',$id);$stmt->execute();$book=$stmt->get_result()->fetch_assoc();
if(!$book){ header('Location:/karongi-library/admin/books/index.php'); exit; }
$errors=[];
if($_SERVER['REQUEST_METHOD']==='POST'){
  $title=trim($_POST['title']??'');
  $author=trim($_POST['author']??'');
  $category=trim($_POST['category']??'');
  $status=$_POST['status']==='borrowed'?'borrowed':'available';
  if($title===''||$author===''||$category===''){$errors[]='All fields are required.';}
  if(!$errors){
    $stmt=$conn->prepare('UPDATE books SET title=?, author=?, category=?, status=? WHERE book_id=?');
    $stmt->bind_param('ssssi',$title,$author,$category,$status,$id);
    $stmt->execute();
    header('Location: /karongi-library/admin/books/index.php'); exit;
  }
}
include __DIR__ . '/../../includes/header.php';
?>
<div class="card p-4">
  <h1 class="h4 mb-3">Edit Book</h1>
  <?php if($errors): ?><div class="alert alert-danger"><?php echo implode('<br>',$errors); ?></div><?php endif; ?>
  <form method="post" novalidate>
    <div class="mb-3"><label class="form-label">Title</label><input name="title" value="<?php echo htmlspecialchars($book['title']); ?>" class="form-control" required></div>
    <div class="mb-3"><label class="form-label">Author</label><input name="author" value="<?php echo htmlspecialchars($book['author']); ?>" class="form-control" required></div>
    <div class="mb-3"><label class="form-label">Category</label><input name="category" value="<?php echo htmlspecialchars($book['category']); ?>" class="form-control" required></div>
    <div class="mb-3"><label class="form-label">Status</label>
      <select name="status" class="form-select">
        <option value="available" <?php echo $book['status']==='available'?'selected':''; ?>>available</option>
        <option value="borrowed" <?php echo $book['status']==='borrowed'?'selected':''; ?>>borrowed</option>
      </select>
    </div>
    <button class="btn btn-primary">Update</button>
    <a class="btn btn-secondary" href="/karongi-library/admin/books/index.php">Cancel</a>
  </form>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
