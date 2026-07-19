<?php
include '../includes/header.php';
include '../includes/db.php';

$message = '';
$message_type = '';

// Check if book ID is provided
if (!isset($_GET['id'])) {
    header("Location: manage_books.php");
    exit();
}

$id = intval($_GET['id']);

// Get book details
$stmt = $conn->prepare("SELECT * FROM books WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    header("Location: manage_books.php");
    exit();
}

$book = $result->fetch_assoc();
$stmt->close();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = trim($_POST['title']);
    $author = trim($_POST['author']);
    $category = trim($_POST['category']);
    $isbn = trim($_POST['isbn']);
    $quantity = intval($_POST['quantity']);
    
    // Calculate new available quantity
    $issued_count = $conn->query("SELECT COUNT(*) as count FROM issued_books WHERE book_id = $id AND status = 'issued'")->fetch_assoc()['count'];
    $new_available = $quantity - $issued_count;
    
    if ($new_available < 0) {
        $message = 'Cannot reduce quantity below currently issued books (' . $issued_count . ').';
        $message_type = 'danger';
    } else {
        // Update book using prepared statement
        $stmt = $conn->prepare("UPDATE books SET title = ?, author = ?, category = ?, isbn = ?, quantity = ?, available_quantity = ? WHERE id = ?");
        $stmt->bind_param("ssssiii", $title, $author, $category, $isbn, $quantity, $new_available, $id);

        if ($stmt->execute()) {
            $message = 'Book updated successfully!';
            $message_type = 'success';
        } else {
            $message = 'Error updating book: ' . $conn->error;
            $message_type = 'danger';
        }
        $stmt->close();
    }
}
?>

<h2 class="mb-4">
    <i class="bi bi-pencil"></i> Edit Book
</h2>

<?php if ($message): ?>
    <div class="alert alert-<?php echo $message_type; ?> alert-dismissible fade show" role="alert">
        <i class="bi bi-<?php echo $message_type == 'success' ? 'check-circle' : 'exclamation-triangle'; ?>"></i> 
        <?php echo $message; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="card">
    <div class="card-body">
        <form method="POST" action="">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="title" class="form-label">Book Title *</label>
                    <input type="text" class="form-control" id="title" name="title" value="<?php echo htmlspecialchars($book['title']); ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="author" class="form-label">Author *</label>
                    <input type="text" class="form-control" id="author" name="author" value="<?php echo htmlspecialchars($book['author']); ?>" required>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="category" class="form-label">Category *</label>
                    <input type="text" class="form-control" id="category" name="category" value="<?php echo htmlspecialchars($book['category']); ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="isbn" class="form-label">ISBN *</label>
                    <input type="text" class="form-control" id="isbn" name="isbn" value="<?php echo htmlspecialchars($book['isbn']); ?>" required>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="quantity" class="form-label">Quantity *</label>
                    <input type="number" class="form-control" id="quantity" name="quantity" min="<?php echo $book['quantity'] - $book['available_quantity']; ?>" value="<?php echo $book['quantity']; ?>" required>
                    <small class="text-muted">Currently issued: <?php echo $book['quantity'] - $book['available_quantity']; ?></small>
                </div>
            </div>
            <div class="mb-3">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-circle"></i> Update Book
                </button>
                <a href="manage_books.php" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Back to Books
                </a>
            </div>
        </form>
    </div>
</div>

<?php
include '../includes/footer.php';
?>
