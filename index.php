<?php
require_once 'config.php';
function h($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function valid_id($v) { return filter_var($v, FILTER_VALIDATE_INT, ['options'=>['min_range'=>1]]) !== false; }

$records = $pdo->query("SELECT * FROM registrations ORDER BY id DESC")->fetchAll();
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><title>Activity Registration Information System</title></head><body>
<h1>Activity Registration Information System</h1><p><a href="create.php">Add New Record</a></p>
<?php if (!$records): ?><p>No records found.</p><?php else: ?>
<table border="1" cellpadding="8" cellspacing="0"><thead><tr><th>ID</th><th>Registration Number</th><th>Participant Name</th><th>Activity Name</th><th>Event Period</th><th>Status</th><th>Actions</th></tr></thead><tbody>
<?php foreach ($records as $record): ?><tr><td><?= h($record['id']) ?></td><td><?= h($record['registration_number']) ?></td><td><?= h($record['participant_name']) ?></td><td><?= h($record['activity_name']) ?></td><td><?= h($record['event_period']) ?></td><td><?= h($record['status']) ?></td>
<td><a href="view.php?id=<?= h($record['id']) ?>">View</a> |
<a href="edit.php?id=<?= h($record['id']) ?>">Edit</a> |
<a href="delete.php?id=<?= h($record['id']) ?>">Delete</a></td></tr><?php endforeach; ?>
</tbody></table><?php endif; ?></body></html>
