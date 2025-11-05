<?php
require_once __DIR__ . '/../../includes/auth.php';
require_admin();
$errors=[];
if ($_SERVER['REQUEST_METHOD']==='POST'){
  $title=trim($_POST['title']??'');
  $author=trim($_POST['author']??'');
  $category=trim($_POST['category']??'');
  if($title===''||$author===''||$category===''){$errors[]='All fields are required.';}
  if(!$errors){
    $stmt=$conn->prepare('INSERT INTO books (title,author,category,status) VALUES (?,?,?,"available")');
    $stmt->bind_param('sss',$title,$author,$category);
    $stmt->execute();
    header('Location: /karongi-library/admin/books/index.php'); exit;
  }
}
include __DIR__ . '/../../includes/header.php';
?>
<div class="card p-4">
  <h1 class="h4 mb-3">Add Book</h1>
  <?php if($errors): ?><div class="alert alert-danger"><?php echo implode('<br>',$errors); ?></div><?php endif; ?>
  <form method="post" novalidate>
    <div class="mb-3"><label class="form-label">Title</label><input name="title" class="form-control" required></div>
    <div class="mb-3"><label class="form-label">Author</label><input name="author" class="form-control" required></div>
    <div class="mb-3"><label class="form-label">Category</label><input name="category" class="form-control" required></div>
    <button class="btn btn-primary">Save</button>
    <a class="btn btn-secondary" href="/karongi-library/admin/books/index.php">Cancel</a>
  </form>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
