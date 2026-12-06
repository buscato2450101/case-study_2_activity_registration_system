<?php
require_once 'config.php';
function h($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function valid_id($v) { return filter_var($v, FILTER_VALIDATE_INT, ['options'=>['min_range'=>1]]) !== false; }

$id = $_GET['id'] ?? $_POST['id'] ?? '';
if (!valid_id($id)) exit('Record not found. <a href="index.php">Back</a>');
$s=$pdo->prepare("SELECT * FROM registrations WHERE id=:id"); $s->execute(['id'=>$id]); $existing=$s->fetch();
if (!$existing) exit('Record not found. <a href="index.php">Back</a>');
$data=[]; foreach (["registration_number", "participant_name", "activity_name", "event_period", "status"] as $field) $data[$field]=$existing[$field];
$errors=[];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!valid_id($_POST['id'] ?? '') || (int)$_POST['id'] !== (int)$id) $errors[] = 'Invalid record ID.';
    $data['registration_number'] = trim((string)($_POST['registration_number'] ?? ''));
    if ($data['registration_number'] === '') $errors[] = 'Registration Number is required.';
    if (mb_strlen($data['registration_number']) > 30) $errors[] = 'Registration Number must not exceed 30 characters.';
    $data['participant_name'] = trim((string)($_POST['participant_name'] ?? ''));
    if ($data['participant_name'] === '') $errors[] = 'Participant Name is required.';
    if (mb_strlen($data['participant_name']) > 100) $errors[] = 'Participant Name must not exceed 100 characters.';
    $data['activity_name'] = trim((string)($_POST['activity_name'] ?? ''));
    if ($data['activity_name'] === '') $errors[] = 'Activity Name is required.';
    if (mb_strlen($data['activity_name']) > 100) $errors[] = 'Activity Name must not exceed 100 characters.';
    $data['event_period'] = trim((string)($_POST['event_period'] ?? ''));
    if ($data['event_period'] === '') $errors[] = 'Event Period is required.';
    if (mb_strlen($data['event_period']) > 50) $errors[] = 'Event Period must not exceed 50 characters.';
    $data['status'] = trim((string)($_POST['status'] ?? ''));
    if ($data['status'] === '') $errors[] = 'Status is required.';
    if ($data['status'] !== '' && !in_array($data['status'], ['Registered','Withdrawn'], true)) $errors[] = 'Choose Registered or Withdrawn.';
    if (!$errors) {
        $s=$pdo->prepare("UPDATE registrations SET registration_number = :registration_number, participant_name = :participant_name, activity_name = :activity_name, event_period = :event_period, status = :status WHERE id=:id");
        $data['id']=$id; $s->execute($data);
        header('Location: index.php'); exit;
    }
}
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><title>Edit Record</title></head><body>
<h1>Edit Record</h1>
<?php if ($errors): ?><ul><?php foreach ($errors as $error): ?><li><?= h($error) ?></li><?php endforeach; ?></ul><?php endif; ?>
<form method="post"><input type="hidden" name="id" value="<?= h($id) ?>"><p><label>Registration Number: <input type="text" name="registration_number" value="<?= h($data['registration_number'] ?? '') ?>" maxlength="30" required></label></p>
<p><label>Participant Name: <input type="text" name="participant_name" value="<?= h($data['participant_name'] ?? '') ?>" maxlength="100" required></label></p>
<p><label>Activity Name: <input type="text" name="activity_name" value="<?= h($data['activity_name'] ?? '') ?>" maxlength="100" required></label></p>
<p><label>Event Period: <input type="text" name="event_period" value="<?= h($data['event_period'] ?? '') ?>" maxlength="50" required></label></p>
<p><label>Status: <select name="status" required>
<option value="">Select status</option>
<option value="Registered" <?= (($data['status'] ?? '') === 'Registered') ? 'selected' : '' ?>>Registered</option>
<option value="Withdrawn" <?= (($data['status'] ?? '') === 'Withdrawn') ? 'selected' : '' ?>>Withdrawn</option>
</select></label></p><button type="submit">Save</button></form>
<p><a href="index.php">Cancel / Back to List</a></p></body></html>
