<?php
require_once __DIR__ . '/../../includes/auth.php';
require_admin();
$id=(int)($_GET['id']??0);
if($id>0){
  $stmt=$conn->prepare('DELETE FROM books WHERE book_id=?');
  $stmt->bind_param('i',$id);
  $stmt->execute();
}
header('Location: /karongi-library/admin/books/index.php');
exit;
