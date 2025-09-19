<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $registration = [
        'id' => uniqid(),
        'name' => $_POST['name'],
        'email' => $_POST['email'],
        'event' => $_POST['event']
    ];

    if (!isset($_SESSION['registrations'])) {
        $_SESSION['registrations'] = [];
    }
    $_SESSION['registrations'][] = $registration;

    header("Location: event_list.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Event Registration</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5" style="max-width:500px;">
  <div class="card p-4 shadow">
    <h2 class="mb-4 text-center">Event Registration</h2>
    <form method="post">
      <div class="mb-3">
        <label class="form-label">Full Name</label>
        <input type="text" name="name" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Event</label>
        <select name="event" class="form-select" required>
          <option value="">-- Select Event --</option>
          <option value="Tech Seminar">Tech Seminar</option>
          <option value="Coding Bootcamp">Coding Bootcamp</option>
          <option value="Web Dev Workshop">Web Dev Workshop</option>
        </select>
      </div>
      <button type="submit" class="btn btn-primary w-100">Register</button>
    </form>
  </div>
</div>
</body>
</html>
