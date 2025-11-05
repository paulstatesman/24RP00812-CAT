<?php
require_once __DIR__ . '/includes/auth.php';
require_login();
$user = current_user();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: /karongi-library/books.php'); exit; }
$book_id = (int)($_POST['book_id'] ?? 0);
if ($book_id <= 0) { header('Location: /karongi-library/books.php'); exit; }

$conn->begin_transaction();
try {
  $stmt = $conn->prepare('SELECT status FROM books WHERE book_id = ? FOR UPDATE');
  $stmt->bind_param('i', $book_id);
  $stmt->execute();
  $row = $stmt->get_result()->fetch_assoc();
  if (!$row || $row['status'] !== 'available') { throw new Exception('Book unavailable'); }

  $stmt = $conn->prepare('INSERT INTO borrowed_books (user_id, book_id) VALUES (?, ?)');
  $stmt->bind_param('ii', $user['id'], $book_id);
  $stmt->execute();

  $stmt = $conn->prepare('UPDATE books SET status = "borrowed" WHERE book_id = ?');
  $stmt->bind_param('i', $book_id);
  $stmt->execute();

  $conn->commit();
  header('Location: /karongi-library/dashboard.php');
  exit;
} catch (Throwable $e) {
  $conn->rollback();
  header('Location: /karongi-library/books.php?error=unavailable');
  exit;
}
