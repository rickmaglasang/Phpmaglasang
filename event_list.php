<?php
session_start();
$registrations = $_SESSION['registrations'] ?? [];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Registered Participants</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
  <div class="card p-4 shadow">
    <h2 class="mb-4 text-center">Registered Participants</h2>
    <?php if (empty($registrations)): ?>
      <div class="alert alert-info">No one has registered yet.</div>
    <?php else: ?>
      <table class="table table-striped">
        <thead>
          <tr>
            <th>Name</th><th>Email</th><th>Event</th><th>Action</th>
          </tr>
        </thead>
        <tbody>
        <?php foreach ($registrations as $reg): ?>
          <tr>
            <td><?= htmlspecialchars($reg['name']) ?></td>
            <td><?= htmlspecialchars($reg['email']) ?></td>
            <td><?= htmlspecialchars($reg['event']) ?></td>
            <td>
              <a href="event_detail.php?id=<?= urlencode($reg['id']) ?>" class="btn btn-sm btn-info">View</a>
            </td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    <?php endif; ?>
    <a href="event_register.php" class="btn btn-success w-100 mt-3">Register New Participant</a>
  </div>
</div>
</body>
</html>
