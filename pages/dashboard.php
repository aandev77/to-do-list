<?php
session_start();
require '../includes/db.php';
require '../includes/auth.php';
require '../includes/functions.php';

requireLogin();
$user_id = $_SESSION['user_id'];

if (isPostRequest()){
if (isset($_POST['add_task'])) {
    $task = validateinput($_POST['task']);
    $priority = validateinput($_POST['priority']);
    $deadline = !empty($_POST['deadline']) ? $_POST['deadline'] : null;
    $stmt = $pdo->prepare('INSERT INTO task (user_id, task, priority, deadline) VALUES (?, ?, ?, ?)');
    $stmt->execute([$user_id, $task, $priority, $deadline]);
    $_SESSION['message'] = 'Task berhasil ditambahkan!';

} elseif (isset($_POST['complete_task'])) {
    $task_id = validateinput($_POST['task_id']);
    if (isTaskOwner($task_id, $pdo)) {
        $stmt = $pdo->prepare('UPDATE task SET completed = TRUE WHERE id = ?');
        $stmt->execute([$task_id]);
        $_SESSION['message'] = 'Task berhasil diselesaikan!';

    } else {
        $_SESSION['error'] = 'Anda tidak memiliki akses ke task ini!';
        }

    } elseif (isset($_POST['delete_task'])) {
        $task_id = validateinput($_POST['task_id']);
        if (isTaskOwner($task_id, $pdo)) {
            $stmt = $pdo->prepare('DELETE FROM task WHERE id = ?');
            $stmt->execute([$task_id]);
            $_SESSION['message'] = 'Task berhasil dihapus!';
        } else {
            $_SESSION['error'] = 'Anda tidak memiliki akses ke task ini!';
        }
    }
}
$stmt = $pdo->prepare('SELECT * FROM task WHERE user_id = ? ORDER BY created_at DESC');
$stmt->execute([$user_id]);
$tasks = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="container">
        <h2>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h2>
        <a href="profile.php">Profile</a>
        <a href="logout.php">Logout</a>
        <h3>Add New Task</h3>
        <?php displayAlert(); ?>
        <form method="POST">
            <input type="text" name="task" placeholder="Task" required>
            <select name="priority" required>
                <option value="rendah">Rendah</option>
                <option value="sedang">Sedang</option>
                <option value="tinggi">Tinggi</option>
            </select>
            <input type="date" name="deadline" placeholder="Deadline">
            <button type="submit" name="add_task">Add Task</button>
        </form>
        <h3>Your Task</h3>
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Task</th>
                    <th>Priority</th>
                    <th>Created At</th>
                    <th>Deadline</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php $no = 1; foreach ($tasks as $task): ?>
            <?php $class = isTaskCompleted($task['completed']) ? 'completed' : ''; ?>
            <tr>
                <td><?php echo $no++; ?></td>
                <td><?php echo htmlspecialchars($task['task']); ?></td>
                <td class="priority <?php echo $task['priority']; ?>">
                    <?php echo getPriorityLabel($task['priority']); ?>
                </td>
                <td><?php echo date('d M Y H:i', strtotime($task['created_at'])); ?></td>
                <td><?php echo $task['deadline'] ? date('d M Y', strtotime($task['deadline'])) : '-'; ?></td>
                <td>
                    <?php if (!$task['completed']): ?>
                        <form method="POST" style="display: inline;">
                            <input type="hidden" name="task_id" value="<?php echo $task['id']; ?>">
                            <button type="submit" name="complete_task">Completed</button>
                        </form>
                        <a href="edit.php?task_id=<?php echo $task['id']; ?>" class="edit-button"><b>Edit</b></a>
                    <?php endif; ?>

                    <form method="POST" style="display: inline;">
                        <input type="hidden" name="task_id" value="<?php echo $task['id']; ?>">
                        <button type="submit" name="delete_task">Delete</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>

            </tbody>
        </table>
    </div>
</body>
</html>