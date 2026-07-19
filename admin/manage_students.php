<?php
include '../includes/header.php';
include '../includes/db.php';

$message = '';
$message_type = '';

// Handle delete request
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    
    // Check if student has issued books
    $check_stmt = $conn->prepare("SELECT COUNT(*) as count FROM issued_books WHERE student_id = ? AND status = 'issued'");
    $check_stmt->bind_param("i", $id);
    $check_stmt->execute();
    $check_result = $check_stmt->get_result();
    $issued_count = $check_result->fetch_assoc()['count'];
    $check_stmt->close();

    if ($issued_count > 0) {
        $message = 'Cannot delete student. They have ' . $issued_count . ' book(s) currently issued.';
        $message_type = 'danger';
    } else {
        $stmt = $conn->prepare("DELETE FROM students WHERE id = ?");
        $stmt->bind_param("i", $id);
        
        if ($stmt->execute()) {
            $message = 'Student deleted successfully!';
            $message_type = 'success';
        } else {
            $message = 'Error deleting student: ' . $conn->error;
            $message_type = 'danger';
        }
        $stmt->close();
    }
}

// Handle search
$search = isset($_GET['search']) ? trim($_GET['search']) : '';

// Get students
if ($search) {
    $stmt = $conn->prepare("SELECT * FROM students WHERE name LIKE ? OR email LIKE ? OR phone LIKE ? ORDER BY id DESC");
    $search_param = "%$search%";
    $stmt->bind_param("sss", $search_param, $search_param, $search_param);
} else {
    $stmt = $conn->prepare("SELECT * FROM students ORDER BY id DESC");
}

$stmt->execute();
$result = $stmt->get_result();
?>

<h2 class="mb-4">
    <i class="bi bi-people"></i> Manage Students
</h2>

<?php if ($message): ?>
    <div class="alert alert-<?php echo $message_type; ?> alert-dismissible fade show" role="alert">
        <i class="bi bi-<?php echo $message_type == 'success' ? 'check-circle' : 'exclamation-triangle'; ?>"></i> 
        <?php echo $message; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="card mb-4">
    <div class="card-body">
        <div class="row align-items-center">
            <div class="col-md-6">
                <a href="add_student.php" class="btn btn-primary">
                    <i class="bi bi-person-plus"></i> Add New Student
                </a>
            </div>
            <div class="col-md-6">
                <form method="GET" action="" class="d-flex">
                    <input type="text" class="form-control me-2" name="search" placeholder="Search students..." value="<?php echo htmlspecialchars($search); ?>">
                    <button type="submit" class="btn btn-outline-primary">
                        <i class="bi bi-search"></i> Search
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <?php if ($result->num_rows > 0): ?>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Registered Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $i = 1; while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo $i++; ?></td>
                                <td><?php echo htmlspecialchars($row['name']); ?></td>
                                <td><?php echo htmlspecialchars($row['email']); ?></td>
                                <td><?php echo htmlspecialchars($row['phone']); ?></td>
                                <td><?php echo date('d M Y', strtotime($row['created_at'])); ?></td>
                                <td>
                                    <a href="manage_students.php?delete=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this student?');">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="alert alert-info">
                <i class="bi bi-info-circle"></i> No students found. <?php echo $search ? 'Try a different search term.' : 'Add your first student.'; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php
$stmt->close();
include '../includes/footer.php';
?>
