<?php
require_once 'config/database.php';

$errors = [];
$title = '';
$description = '';
$priority = 'Medium';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $priority = $_POST['priority'] ?? 'Medium';

    if ($title === '') {
        $errors[] = 'Title is required.';
    }
    if ($description === '') {
        $errors[] = 'Description is required.';
    }
    if (!in_array($priority, ['Low', 'Medium', 'High'], true)) {
        $priority = 'Medium';
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare('INSERT INTO tickets (title, description, priority, status) VALUES (?, ?, ?, ?)');
        $stmt->execute([$title, $description, $priority, 'Open']);

        header('Location: index.php');
        exit;
    }
}

require_once 'includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Create New Support Ticket</h3>
            </div>
            <div class="card-body">
                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            <?php foreach ($errors as $error): ?>
                                <li><?= htmlspecialchars($error) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form method="POST" action="create.php">
                    <div class="mb-3">
                        <label class="form-label">Ticket Title</label>
                        <input type="text" name="title" class="form-control" placeholder="e.g., Fix mobile menu alignment" value="<?= htmlspecialchars($title) ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Priority</label>
                        <select name="priority" class="form-select">
                            <option value="Low" <?= $priority === 'Low' ? 'selected' : '' ?>>Low</option>
                            <option value="Medium" <?= $priority === 'Medium' ? 'selected' : '' ?>>Medium</option>
                            <option value="High" <?= $priority === 'High' ? 'selected' : '' ?>>High</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" rows="4" class="form-control" placeholder="Describe the issue or task details..." required><?= htmlspecialchars($description) ?></textarea>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="index.php" class="btn btn-outline-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary">Save Ticket</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
