<?php
require_once 'config.php';
function h($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function valid_id($v) { return filter_var($v, FILTER_VALIDATE_INT, ['options'=>['min_range'=>1]]) !== false; }

$id = $_GET['id'] ?? '';
$record = false;
if (valid_id($id)) { $s=$pdo->prepare("SELECT * FROM registrations WHERE id=:id"); $s->execute(['id'=>$id]); $record=$s->fetch(); }
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><title>View Record</title></head><body>
<h1>Record Details</h1><?php if (!$record): ?><p>Record not found.</p><?php else: ?>
<p><strong>ID:</strong> <?= h($record['id']) ?></p><p><strong>Registration Number:</strong> <?= h($record['registration_number']) ?></p><p><strong>Participant Name:</strong> <?= h($record['participant_name']) ?></p><p><strong>Activity Name:</strong> <?= h($record['activity_name']) ?></p><p><strong>Event Period:</strong> <?= h($record['event_period']) ?></p><p><strong>Status:</strong> <?= h($record['status']) ?></p><?php endif; ?>
<p><a href="index.php">Back to List</a></p></body></html>
