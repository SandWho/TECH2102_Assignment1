<?php require '../app/views/partials/header.php'; ?>

<div class="container">
    <div class="top-bar">
        <div>
            <h2>Student Dashboard</h2>
            <p class="muted">Welcome, <?= htmlspecialchars($_SESSION['username']) ?>.</p>
        </div>

        <a class="logout-link" href="<?= BASE_URL ?>?action=logout">Logout</a>
    </div>

    <div class="card">
        <h3>Add New Student</h3>

        <form method="POST" action="<?= BASE_URL ?>?action=createStudent" class="form-grid">
            <div class="field">
                <label for="student_name">Student Name</label>
                <input type="text" id="student_name" name="student_name" placeholder="e.g. John Smith" required>
            </div>

            <div class="field">
                <label for="student_id">Student ID</label>
                <input type="text" id="student_id" name="student_id" placeholder="e.g. 10024567" required>
            </div>

            <div class="field">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" placeholder="e.g. student@email.com" required>
            </div>

            <button type="submit">Add Student</button>
        </form>
    </div>

    <div class="card">
        <h3>Student List</h3>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Student Name</th>
                    <th>Student ID</th>
                    <th>Email</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
                <?php if (!empty($students)): ?>
                    <?php foreach ($students as $student): ?>
                        <tr>
                            <td><?= htmlspecialchars($student['id']) ?></td>
                            <td><?= htmlspecialchars($student['student_name']) ?></td>
                            <td><?= htmlspecialchars($student['student_id']) ?></td>
                            <td><?= htmlspecialchars($student['email']) ?></td>
                            <td>
                                <a
                                    class="delete-link"
                                    href="<?= BASE_URL ?>?action=deleteStudent&id=<?= $student['id'] ?>"
                                    onclick="return confirm('Delete this student?');"
                                >
                                    Delete
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5">No students found yet.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require '../app/views/partials/footer.php'; ?>