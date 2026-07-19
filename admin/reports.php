<?php
include '../includes/header.php';
include '../includes/db.php';

// Get issued books
$issued_books = $conn->query("SELECT ib.id, b.title, s.name as student_name, ib.issue_date, ib.return_date as due_date 
                              FROM issued_books ib 
                              JOIN books b ON ib.book_id = b.id 
                              JOIN students s ON ib.student_id = s.id 
                              WHERE ib.status = 'issued' 
                              ORDER BY ib.issue_date DESC");

// Get returned books
$returned_books = $conn->query("SELECT ib.id, b.title, s.name as student_name, ib.issue_date, ib.return_date 
                                FROM issued_books ib 
                                JOIN books b ON ib.book_id = b.id 
                                JOIN students s ON ib.student_id = s.id 
                                WHERE ib.status = 'returned' 
                                ORDER BY ib.return_date DESC LIMIT 20");

// Get overdue books
$today = date('Y-m-d');
$overdue_books = $conn->query("SELECT ib.id, b.title, s.name as student_name, ib.issue_date, ib.return_date as due_date 
                               FROM issued_books ib 
                               JOIN books b ON ib.book_id = b.id 
                               JOIN students s ON ib.student_id = s.id 
                               WHERE ib.status = 'issued' AND ib.return_date < '$today' 
                               ORDER BY ib.return_date ASC");
?>

<h2 class="mb-4">
    <i class="bi bi-file-earmark-bar-graph"></i> Reports
</h2>

<!-- Tabs -->
<ul class="nav nav-tabs mb-4" id="reportsTab" role="tablist">
    <li class="nav-item" role="presentation">
        <button class="nav-link active" id="issued-tab" data-bs-toggle="tab" data-bs-target="#issued" type="button" role="tab">
            <i class="bi bi-box-arrow-in-right"></i> Issued Books
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="returned-tab" data-bs-toggle="tab" data-bs-target="#returned" type="button" role="tab">
            <i class="bi bi-box-arrow-left"></i> Returned Books
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="overdue-tab" data-bs-toggle="tab" data-bs-target="#overdue" type="button" role="tab">
            <i class="bi bi-exclamation-triangle"></i> Overdue Books
        </button>
    </li>
</ul>

<!-- Tab Content -->
<div class="tab-content" id="reportsTabContent">
    <!-- Issued Books -->
    <div class="tab-pane fade show active" id="issued" role="tabpanel">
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
                                </tr>
                            </thead>
                            <tbody>
                                <?php $i = 1; while ($row = $issued_books->fetch_assoc()): ?>
                                    <?php 
                                    $due_date = strtotime($row['due_date']);
                                    $today_ts = strtotime($today);
                                    $is_overdue = $today_ts > $due_date;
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
    </div>

    <!-- Returned Books -->
    <div class="tab-pane fade" id="returned" role="tabpanel">
        <div class="card">
            <div class="card-body">
                <?php if ($returned_books->num_rows > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Book Title</th>
                                    <th>Student Name</th>
                                    <th>Issue Date</th>
                                    <th>Return Date</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $i = 1; while ($row = $returned_books->fetch_assoc()): ?>
                                    <tr>
                                        <td><?php echo $i++; ?></td>
                                        <td><?php echo htmlspecialchars($row['title']); ?></td>
                                        <td><?php echo htmlspecialchars($row['student_name']); ?></td>
                                        <td><?php echo date('d M Y', strtotime($row['issue_date'])); ?></td>
                                        <td><?php echo date('d M Y', strtotime($row['return_date'])); ?></td>
                                        <td>
                                            <span class="badge bg-success">Returned</span>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle"></i> No returned books yet.
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Overdue Books -->
    <div class="tab-pane fade" id="overdue" role="tabpanel">
        <div class="card">
            <div class="card-body">
                <?php if ($overdue_books->num_rows > 0): ?>
                    <div class="alert alert-warning">
                        <i class="bi bi-exclamation-triangle"></i> 
                        <?php echo $overdue_books->num_rows; ?> book(s) are overdue!
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover table-danger">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Book Title</th>
                                    <th>Student Name</th>
                                    <th>Issue Date</th>
                                    <th>Due Date</th>
                                    <th>Days Overdue</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $i = 1; while ($row = $overdue_books->fetch_assoc()): ?>
                                    <?php 
                                    $due_date = strtotime($row['due_date']);
                                    $today_ts = strtotime($today);
                                    $days_overdue = floor(($today_ts - $due_date) / (60 * 60 * 24));
                                    ?>
                                    <tr>
                                        <td><?php echo $i++; ?></td>
                                        <td><?php echo htmlspecialchars($row['title']); ?></td>
                                        <td><?php echo htmlspecialchars($row['student_name']); ?></td>
                                        <td><?php echo date('d M Y', strtotime($row['issue_date'])); ?></td>
                                        <td><?php echo date('d M Y', strtotime($row['due_date'])); ?></td>
                                        <td>
                                            <span class="badge bg-danger"><?php echo $days_overdue; ?> days</span>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="alert alert-success">
                        <i class="bi bi-check-circle"></i> No overdue books!
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php
include '../includes/footer.php';
?>
