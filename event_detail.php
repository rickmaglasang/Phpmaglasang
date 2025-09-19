<?php
session_start();
$registrations = $_SESSION['registrations'] ?? [];
$id = $_GET['id'] ?? '';

$selected = null;
foreach ($registrations as $reg) {
    if ($reg['id'] === $id) {
        $selected = $reg;
        break;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Participant Details</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5" style="max-width:500px;">
  <div class="card p-4 shadow">
    <h2 class="mb-4 text-center">Participant Details</h2>
    <?php if ($selected): ?>
      <p><strong>Name:</strong> <?= htmlspecialchars($selected['name']) ?></p>
      <p><strong>Email:</strong> <?= htmlspecialchars($selected['email']) ?></p>
      <p><strong>Event:</strong> <?= htmlspecialchars($selected['event']) ?></p>
    <?php else: ?>
      <div class="alert alert-danger">Participant not found.</div>
    <?php endif; ?>
    <a href="event_list.php" class="btn btn-secondary w-100 mt-3">Back to List</a>
  </div>
</div>
</body>
</html>
