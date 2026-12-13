<?php
require_once 'config/database.php';

$allowedStatuses = ['Open', 'In Progress', 'Closed'];
$statusFilter = $_GET['status'] ?? '';

if (in_array($statusFilter, $allowedStatuses, true)) {
    $stmt = $pdo->prepare('SELECT * FROM tickets WHERE status = ? ORDER BY created_at DESC');
    $stmt->execute([$statusFilter]);
} else {
    $stmt = $pdo->query('SELECT * FROM tickets ORDER BY created_at DESC');
}
$tickets = $stmt->fetchAll();

require_once 'includes/header.php';
?>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title">Support Tickets</h3>
        <div class="btn-group">
            <a href="index.php" class="btn btn-sm <?= $statusFilter === '' ? 'btn-dark' : 'btn-outline-secondary' ?>">All</a>
            <a href="index.php?status=Open" class="btn btn-sm <?= $statusFilter === 'Open' ? 'btn-dark' : 'btn-outline-secondary' ?>">Open</a>
            <a href="index.php?status=In%20Progress" class="btn btn-sm <?= $statusFilter === 'In Progress' ? 'btn-dark' : 'btn-outline-secondary' ?>">In Progress</a>
            <a href="index.php?status=Closed" class="btn btn-sm <?= $statusFilter === 'Closed' ? 'btn-dark' : 'btn-outline-secondary' ?>">Closed</a>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table card-table table-vcenter text-nowrap">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Title</th>
                    <th>Priority</th>
                    <th>Status</th>
                    <th>Created</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($tickets)): ?>
                    <tr><td colspan="6" class="text-center text-muted py-4">No tickets found.</td></tr>
                <?php else: ?>
                    <?php foreach ($tickets as $ticket): ?>
                        <?php
                        $priorityColor = match ($ticket['priority']) {
                            'High' => 'bg-red-lt',
                            'Medium' => 'bg-yellow-lt',
                            default => 'bg-blue-lt',
                        };
                        $statusColor = match ($ticket['status']) {
                            'Open' => 'bg-green-lt',
                            'In Progress' => 'bg-orange-lt',
                            default => 'bg-secondary-lt',
                        };
                        ?>
                        <tr>
                            <td>#<?= (int)$ticket['id'] ?></td>
                            <td>
                                <strong><?= htmlspecialchars($ticket['title']) ?></strong>
                                <div class="text-muted small"><?= htmlspecialchars($ticket['description']) ?></div>
                            </td>
                            <td><span class="badge <?= $priorityColor ?>"><?= htmlspecialchars($ticket['priority']) ?></span></td>
                            <td><span class="badge <?= $statusColor ?>"><?= htmlspecialchars($ticket['status']) ?></span></td>
                            <td class="text-muted"><?= htmlspecialchars($ticket['created_at']) ?></td>
                            <td class="text-end">
                                <a href="edit.php?id=<?= (int)$ticket['id'] ?>" class="btn btn-sm btn-outline-primary">Edit</a>
                                <a href="delete.php?id=<?= (int)$ticket['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this ticket?')">Delete</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
