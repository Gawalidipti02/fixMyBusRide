<!DOCTYPE html>
<html>
<head>
    <title>Complaint Status</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="container">
    <h2>Check Complaint Status</h2>

    <form method="post" action="?page=status">
        <input type="text" name="complaint_id" placeholder="Complaint ID (optional)">
        <input type="text" name="mobile" placeholder="Mobile Number (optional)">
        <button type="submit">Check Status</button>
    </form>

    <?php if ($result): ?>
        <hr>
        <h4>Complaint Details</h4>

        <p><b>ID:</b> <?= $result['id'] ?></p>
        <p><b>Type:</b> <?= ucfirst($result['complaint_type']) ?></p>
        <p><b>Status:</b> <?= $result['status'] ?></p>
        <p><b>Description:</b> <?= $result['description'] ?></p>

        <?php if ($result['media']): ?>
            <p><b>Uploaded Media:</b></p>
            <img src="../uploads/<?= $result['media'] ?>" width="300">
        <?php endif; ?>

    <?php elseif ($_SERVER['REQUEST_METHOD'] === 'POST'): ?>
        <p style="color:red;">No complaint found.</p>
    <?php endif; ?>
</div>

</body>
</html>
