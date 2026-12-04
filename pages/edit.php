<?php
session_start();
require '../includes/db.php';
require '../includes/auth.php';
require '../includes/functions.php';

requireLogin();
if (!isset($_GET['task_id'])) {
    $_SESSION['error'] = 'Task tidak ditemukan!';
    header('Location: dashboard.php');
    exit;
}

$task_id = $_GET['task_id'];
$stmt = $pdo->prepare('SELECT * FROM task WHERE id = ? AND user_id = ?');
$stmt->execute([$task_id, $_SESSION['user_id']]);
$task = $stmt->fetch();

if (!$task) {
    $_SESSION['error'] = 'Task tidak ditemukan atau Anda tidak memiliki akses!';
    header('Location: dashboard.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $task_name = validateInput($_POST['task']);
    $priority = validateInput($_POST['priority']);
    $deadline = empty($_POST['deadline']) ? $_POST['deadline'] : null;

    $stmt = $pdo->prepare('UPDATE task SET task = ?, priority = ?, deadline = ? WHERE id = ? AND user_id = ?');
    $stmt->execute([$task_name, $priority, $deadline, $task_id, $_SESSION['user_id']]);

    $_SESSION['message'] = 'Task berhasil diperbarui!';
    header('Location: dashboard.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Task</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="container">
        <h2>Edit Task</h2>
        <?php displayAlert(); ?>
        <form method="POST">
        <input type="text" name="task" value="<?= htmlspecialchars($task['task']) ?>" required>
        
        <select name="priority" required>
            <option value="rendah" <?= $task['priority'] == 'rendah' ? 'selected' : '' ?>>Rendah</option>
            <option value="sedang" <?= $task['priority'] == 'sedang' ? 'selected' : '' ?>>Sedang</option>
            <option value="tinggi" <?= $task['priority'] == 'tinggi' ? 'selected' : '' ?>>Tinggi</option>
        </select>

        <input type="date" name="deadline" value="<?= $task['deadline']; ?>">

        <button type="submit">Update Task</button>
        </form>

        <a href="dashboard.php">Kembali</a>
    </div>
</body>
</html>