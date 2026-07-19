<?php
include '../includes/header.php';
include '../includes/db.php';

// Get statistics
// Total books
$total_books = $conn->query("SELECT COUNT(*) as count FROM books")->fetch_assoc()['count'];

// Total students
$total_students = $conn->query("SELECT COUNT(*) as count FROM students")->fetch_assoc()['count'];

// Issued books count
$issued_books = $conn->query("SELECT COUNT(*) as count FROM issued_books WHERE status = 'issued'")->fetch_assoc()['count'];

// Returned books count
$returned_books = $conn->query("SELECT COUNT(*) as count FROM issued_books WHERE status = 'returned'")->fetch_assoc()['count'];

// Available books
$available_books = $conn->query("SELECT SUM(available_quantity) as count FROM books")->fetch_assoc()['count'];

// Recent issued books
$recent_issued = $conn->query("SELECT ib.id, b.title, s.name as student_name, ib.issue_date 
                              FROM issued_books ib 
                              JOIN books b ON ib.book_id = b.id 
                              JOIN students s ON ib.student_id = s.id 
                              WHERE ib.status = 'issued' 
                              ORDER BY ib.issue_date DESC LIMIT 5");
?>

<h2 class="mb-4">
    <i class="bi bi-speedometer2"></i> Dashboard
</h2>

<!-- Statistics Cards -->
<div class="row g-4 mb-4">
    <div class="col-md-6 col-xl-3">
        <div class="card text-white bg-primary h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="card-title">Total Books</h5>
                        <h2 class="mb-0"><?php echo $total_books; ?></h2>
                    </div>
                    <i class="bi bi-book" style="font-size: 3rem; opacity: 0.5;"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="card text-white bg-success h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="card-title">Total Students</h5>
                        <h2 class="mb-0"><?php echo $total_students; ?></h2>
                    </div>
                    <i class="bi bi-people" style="font-size: 3rem; opacity: 0.5;"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="card text-white bg-warning h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="card-title">Issued Books</h5>
                        <h2 class="mb-0"><?php echo $issued_books; ?></h2>
                    </div>
                    <i class="bi bi-box-arrow-in-right" style="font-size: 3rem; opacity: 0.5;"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="card text-white bg-info h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="card-title">Available Books</h5>
                        <h2 class="mb-0"><?php echo $available_books ? $available_books : 0; ?></h2>
                    </div>
                    <i class="bi bi-check-circle" style="font-size: 3rem; opacity: 0.5;"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Returned Books Card -->
<div class="row g-4 mb-4">
    <div class="col-12">
        <div class="card text-white bg-secondary h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="card-title">Returned Books</h5>
                        <h2 class="mb-0"><?php echo $returned_books; ?></h2>
                    </div>
                    <i class="bi bi-box-arrow-left" style="font-size: 3rem; opacity: 0.5;"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Issued Books -->
<div class="card mb-4">
    <div class="card-header bg-white">
        <h5 class="mb-0">
            <i class="bi bi-clock-history"></i> Recently Issued Books
        </h5>
    </div>
    <div class="card-body">
        <?php if ($recent_issued->num_rows > 0): ?>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Book Title</th>
                            <th>Student Name</th>
                            <th>Issue Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $i = 1; while ($row = $recent_issued->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo $i++; ?></td>
                                <td><?php echo htmlspecialchars($row['title']); ?></td>
                                <td><?php echo htmlspecialchars($row['student_name']); ?></td>
                                <td><?php echo date('d M Y', strtotime($row['issue_date'])); ?></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="alert alert-info">
                <i class="bi bi-info-circle"></i> No books issued recently.
            </div>
        <?php endif; ?>
    </div>
</div>

<?php
include '../includes/footer.php';
?>
