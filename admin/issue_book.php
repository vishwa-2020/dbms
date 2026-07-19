<?php
include '../includes/header.php';
include '../includes/db.php';

$message = '';
$message_type = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $book_id = intval($_POST['book_id']);
    $student_id = intval($_POST['student_id']);
    $issue_date = date('Y-m-d');
    $return_date = $_POST['return_date'];

    // Validate inputs
    if (empty($book_id) || empty($student_id) || empty($return_date)) {
        $message = 'Please select a book, student, and return date.';
        $message_type = 'danger';
    } else {
        // Check if book is available
        $check_stmt = $conn->prepare("SELECT available_quantity FROM books WHERE id = ?");
        $check_stmt->bind_param("i", $book_id);
        $check_stmt->execute();
        $check_result = $check_stmt->get_result();
        $book = $check_result->fetch_assoc();
        $check_stmt->close();

        if ($book['available_quantity'] < 1) {
            $message = 'This book is not available for issue.';
            $message_type = 'danger';
        } else {
            // Check if student already has this book issued
            $check_issue = $conn->prepare("SELECT id FROM issued_books WHERE book_id = ? AND student_id = ? AND status = 'issued'");
            $check_issue->bind_param("ii", $book_id, $student_id);
            $check_issue->execute();
            $check_issue_result = $check_issue->get_result();
            
            if ($check_issue_result->num_rows > 0) {
                $message = 'This student already has this book issued.';
                $message_type = 'danger';
            } else {
                // Issue the book
                $stmt = $conn->prepare("INSERT INTO issued_books (book_id, student_id, issue_date, return_date, status) VALUES (?, ?, ?, ?, 'issued')");
                $stmt->bind_param("iiss", $book_id, $student_id, $issue_date, $return_date);

                if ($stmt->execute()) {
                    // Decrease available quantity
                    $update_stmt = $conn->prepare("UPDATE books SET available_quantity = available_quantity - 1 WHERE id = ?");
                    $update_stmt->bind_param("i", $book_id);
                    $update_stmt->execute();
                    $update_stmt->close();

                    $message = 'Book issued successfully!';
                    $message_type = 'success';
                } else {
                    $message = 'Error issuing book: ' . $conn->error;
                    $message_type = 'danger';
                }
                $stmt->close();
            }
            $check_issue->close();
        }
    }
}

// Get available books
$books = $conn->query("SELECT id, title, author, available_quantity FROM books WHERE available_quantity > 0 ORDER BY title ASC");

// Get students
$students = $conn->query("SELECT id, name, email FROM students ORDER BY name ASC");
?>

<h2 class="mb-4">
    <i class="bi bi-box-arrow-in-right"></i> Issue Book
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
            <div class="mb-3">
                <label for="student_id" class="form-label">Select Student *</label>
                <select class="form-select" id="student_id" name="student_id" required>
                    <option value="">-- Select Student --</option>
                    <?php if ($students->num_rows > 0): ?>
                        <?php while ($student = $students->fetch_assoc()): ?>
                            <option value="<?php echo $student['id']; ?>">
                                <?php echo htmlspecialchars($student['name'] . ' - ' . $student['email']); ?>
                            </option>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <option value="">No students available</option>
                    <?php endif; ?>
                </select>
            </div>
            <div class="mb-3">
                <label for="book_id" class="form-label">Select Book *</label>
                <select class="form-select" id="book_id" name="book_id" required>
                    <option value="">-- Select Book --</option>
                    <?php if ($books->num_rows > 0): ?>
                        <?php while ($book = $books->fetch_assoc()): ?>
                            <option value="<?php echo $book['id']; ?>">
                                <?php echo htmlspecialchars($book['title'] . ' by ' . $book['author'] . ' (Available: ' . $book['available_quantity'] . ')'); ?>
                            </option>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <option value="">No books available</option>
                    <?php endif; ?>
                </select>
            </div>
            <div class="mb-3">
                <label for="return_date" class="form-label">Return Date *</label>
                <input type="date" class="form-control" id="return_date" name="return_date" required min="<?php echo date('Y-m-d'); ?>">
            </div>
            <div class="mb-3">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-box-arrow-in-right"></i> Issue Book
                </button>
                <a href="dashboard.php" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Back to Dashboard
                </a>
            </div>
        </form>
    </div>
</div>

<?php
include '../includes/footer.php';
?>
