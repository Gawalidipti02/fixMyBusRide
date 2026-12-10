<?php
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    // Check if admin is logged in
    if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
        // Redirect to login page if not logged in
        header("Location: ?page=loginView");
        exit;
    }
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="container">
    <h2>Admin Dashboard</h2>

    <table border="1" width="100%" cellpadding="8">
        <tr>
            <th>ID</th>
            <th>Type</th>
            <th>Name</th>
            <th>Description</th>
            <th>Media</th>
            <th>Status</th>
            <th>Update</th>
        </tr>

        <?php foreach ($complaints as $c): ?>
        <tr>
            <td><?= $c['id'] ?></td>
            <td><?= ucfirst($c['complaint_type']) ?></td>
            <td><?= $c['name'] ?></td>
            <td><?= $c['description'] ?></td>
            <td>
                <?php if ($c['media']): ?>
                    <img src="../uploads/<?= $c['media'] ?>" width="80">
                <?php else: ?>
                    —
                <?php endif; ?>
            </td>
            <td><?= $c['status'] ?></td>
            <td>
                <form method="post" action="?page=update_status">
                    <input type="hidden" name="id" value="<?= $c['id'] ?>">
                    <select name="status">
                        <option>Registered</option>
                        <option>In Progress</option>
                        <option>Resolved</option>
                    </select>
                    <button type="submit">Save</button>
                </form>
            </td>
        </tr>
        <?php endforeach; ?>

    </table>
</div>

</body>
</html>
