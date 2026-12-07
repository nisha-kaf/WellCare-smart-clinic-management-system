<?php
/**
 * TEMPORARY test page to verify contact_messages are saved.
 * This will be replaced by proper Admin module in Phase 7.
 */
require_once __DIR__ . '/../config/database.php';

$messages = db_fetch_all($pdo, "SELECT * FROM contact_messages ORDER BY created_at DESC LIMIT 50");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Contact Messages (Test)</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light p-4">
    <div class="container">
        <h2 class="mb-4">📬 Contact Messages (Test View)</h2>
        <a href="/wellcare/contact.php" class="btn btn-primary mb-3">← Back to Contact</a>

        <?php if (empty($messages)): ?>
            <div class="alert alert-info">No messages yet. Submit the contact form first.</div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-bordered bg-white">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th><th>Name</th><th>Email</th><th>Subject</th><th>Message</th><th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($messages as $m): ?>
                            <tr>
                                <td><?= $m['id'] ?></td>
                                <td><?= htmlspecialchars($m['name']) ?></td>
                                <td><?= htmlspecialchars($m['email']) ?></td>
                                <td><?= htmlspecialchars($m['subject']) ?></td>
                                <td><?= htmlspecialchars($m['message']) ?></td>
                                <td><small><?= $m['created_at'] ?></small></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>