<?php
include '../includes/header.php';
include '../includes/db.php';

$message = '';
$message_type = '';

// Handle return request
if (isset($_GET['return'])) {
    $id = intval($_GET['return']);
    
    // Get issued book details
    $stmt = $conn->prepare("SELECT book_id, student_id FROM issued_books WHERE id = ? AND status = 'issued'");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows == 1) {
        $issued = $result->fetch_assoc();
        $book_id = $issued['book_id'];
        
        // Update issued_books status
        $update_stmt = $conn->prepare("UPDATE issued_books SET status = 'returned', return_date = CURDATE() WHERE id = ?");
        $update_stmt->bind_param("i", $id);
        
        if ($update_stmt->execute()) {
            // Increase available quantity
            $book_stmt = $conn->prepare("UPDATE books SET available_quantity = available_quantity + 1 WHERE id = ?");
            $book_stmt->bind_param("i", $book_id);
            $book_stmt->execute();
            $book_stmt->close();

            $message = 'Book returned successfully!';
            $message_type = 'success';
        } else {
            $message = 'Error returning book: ' . $conn->error;
            $message_type = 'danger';
        }
        $update_stmt->close();
    } else {
        $message = 'Invalid issued book ID.';
        $message_type = 'danger';
    }
    $stmt->close();
}

// Get all issued books
$issued_books = $conn->query("SELECT ib.id, b.title, s.name as student_name, ib.issue_date, ib.return_date as due_date 
                              FROM issued_books ib 
                              JOIN books b ON ib.book_id = b.id 
                              JOIN students s ON ib.student_id = s.id 
                              WHERE ib.status = 'issued' 
                              ORDER BY ib.issue_date DESC");
?>

<h2 class="mb-4">
    <i class="bi bi-box-arrow-left"></i> Return Book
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
        <?php if ($issued_books->num_rows > 0): ?>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Book Title</th>
                            <th>Student Name</th>
                            <th>Issue Date</th>
                            <th>Due Date</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $i = 1; while ($row = $issued_books->fetch_assoc()): ?>
                            <?php 
                            $due_date = strtotime($row['due_date']);
                            $today = strtotime(date('Y-m-d'));
                            $is_overdue = $today > $due_date;
                            ?>
                            <tr class="<?php echo $is_overdue ? 'table-danger' : ''; ?>">
                                <td><?php echo $i++; ?></td>
                                <td><?php echo htmlspecialchars($row['title']); ?></td>
                                <td><?php echo htmlspecialchars($row['student_name']); ?></td>
                                <td><?php echo date('d M Y', strtotime($row['issue_date'])); ?></td>
                                <td><?php echo date('d M Y', strtotime($row['due_date'])); ?></td>
                                <td>
                                    <?php if ($is_overdue): ?>
                                        <span class="badge bg-danger">Overdue</span>
                                    <?php else: ?>
                                        <span class="badge bg-warning">Issued</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <a href="return_book.php?return=<?php echo $row['id']; ?>" class="btn btn-sm btn-success" onclick="return confirm('Are you sure you want to mark this book as returned?');">
                                        <i class="bi bi-check-circle"></i> Return
                                    </a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="alert alert-info">
                <i class="bi bi-info-circle"></i> No books currently issued.
            </div>
        <?php endif; ?>
    </div>
</div>

<?php
include '../includes/footer.php';
?>
