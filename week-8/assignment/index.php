<?php
session_start();

$pdo = new PDO('mysql:host=localhost', 'root', '', [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
]);
$pdo->exec('CREATE DATABASE IF NOT EXISTS tasks_app');
$pdo->exec('USE tasks_app');
$pdo->exec('CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
)');
$pdo->exec('CREATE TABLE IF NOT EXISTS tasks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    title VARCHAR(255) NOT NULL,
    done TINYINT(1) NOT NULL DEFAULT 0
)');

function e($value)
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

$page = $_GET['page'] ?? 'tasks';
$userId = $_SESSION['user_id'] ?? null;
$error = '';

if ($page === 'logout') {
    session_destroy();
    header('Location: index.php?page=login');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'register') {
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($username === '' || $password === '') {
            $error = 'Username and password are required.';
        } else {
            $stmt = $pdo->prepare('SELECT id FROM users WHERE username = ?');
            $stmt->execute([$username]);

            if ($stmt->fetch()) {
                $error = 'Username is already taken.';
            } else {
                $stmt = $pdo->prepare('INSERT INTO users (username, password) VALUES (?, ?)');
                $stmt->execute([$username, password_hash($password, PASSWORD_DEFAULT)]);
                session_regenerate_id(true);
                $_SESSION['user_id'] = $pdo->lastInsertId();
                header('Location: index.php');
                exit;
            }
        }
    }

    if ($action === 'login') {
        $stmt = $pdo->prepare('SELECT * FROM users WHERE username = ?');
        $stmt->execute([trim($_POST['username'] ?? '')]);
        $user = $stmt->fetch();

        if ($user && password_verify($_POST['password'] ?? '', $user['password'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = $user['id'];
            header('Location: index.php');
            exit;
        }

        $error = 'Wrong username or password.';
    }

    if ($action === 'add' && $userId) {
        $title = trim($_POST['title'] ?? '');

        if ($title !== '') {
            $stmt = $pdo->prepare('INSERT INTO tasks (user_id, title) VALUES (?, ?)');
            $stmt->execute([$userId, $title]);
        }

        header('Location: index.php');
        exit;
    }

    if ($action === 'update' && $userId) {
        $title = trim($_POST['title'] ?? '');

        if ($title !== '') {
            $stmt = $pdo->prepare('UPDATE tasks SET title = ? WHERE id = ? AND user_id = ?');
            $stmt->execute([$title, $_POST['id'] ?? 0, $userId]);
        }

        header('Location: index.php');
        exit;
    }
}

if (isset($_GET['toggle']) && $userId) {
    $stmt = $pdo->prepare('UPDATE tasks SET done = 1 - done WHERE id = ? AND user_id = ?');
    $stmt->execute([$_GET['toggle'], $userId]);
    header('Location: index.php');
    exit;
}

if (isset($_GET['delete']) && $userId) {
    $stmt = $pdo->prepare('DELETE FROM tasks WHERE id = ? AND user_id = ?');
    $stmt->execute([$_GET['delete'], $userId]);
    header('Location: index.php');
    exit;
}

if ($page === 'tasks' && !$userId) {
    header('Location: index.php?page=login');
    exit;
}

$edit = null;

if (isset($_GET['edit']) && $userId) {
    $stmt = $pdo->prepare('SELECT * FROM tasks WHERE id = ? AND user_id = ?');
    $stmt->execute([$_GET['edit'], $userId]);
    $edit = $stmt->fetch();
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Tasks</title>
</head>
<body>
<?php if ($page === 'register'): ?>
    <h1>Register</h1>
    <?php if ($error !== ''): ?>
        <p><?php echo e($error); ?></p>
    <?php endif; ?>
    <form method="post">
        <input type="hidden" name="action" value="register">
        <label>Username <input name="username"></label>
        <label>Password <input type="password" name="password"></label>
        <button>Register</button>
    </form>
    <p><a href="index.php?page=login">Login</a></p>
<?php elseif ($page === 'login'): ?>
    <h1>Login</h1>
    <?php if ($error !== ''): ?>
        <p><?php echo e($error); ?></p>
    <?php endif; ?>
    <form method="post">
        <input type="hidden" name="action" value="login">
        <label>Username <input name="username"></label>
        <label>Password <input type="password" name="password"></label>
        <button>Login</button>
    </form>
    <p><a href="index.php?page=register">Register</a></p>
<?php else: ?>
    <h1>Tasks</h1>
    <p><a href="index.php?page=logout">Logout</a></p>

    <?php if ($edit): ?>
        <h2>Edit task</h2>
        <form method="post">
            <input type="hidden" name="action" value="update">
            <input type="hidden" name="id" value="<?php echo $edit['id']; ?>">
            <input name="title" value="<?php echo e($edit['title']); ?>">
            <button>Save</button>
        </form>
    <?php endif; ?>

    <form method="post">
        <input type="hidden" name="action" value="add">
        <input name="title" placeholder="New task">
        <button>Add</button>
    </form>

    <ul>
    <?php
    $stmt = $pdo->prepare('SELECT * FROM tasks WHERE user_id = ? ORDER BY id DESC');
    $stmt->execute([$userId]);
    foreach ($stmt as $task):
    ?>
        <li>
            <?php echo $task['done'] ? 'Done:' : 'Open:'; ?>
            <?php echo e($task['title']); ?>
            <a href="index.php?toggle=<?php echo $task['id']; ?>"><?php echo $task['done'] ? 'Undo' : 'Complete'; ?></a>
            <a href="index.php?edit=<?php echo $task['id']; ?>">Edit</a>
            <a href="index.php?delete=<?php echo $task['id']; ?>">Delete</a>
        </li>
    <?php endforeach; ?>
    </ul>
<?php endif; ?>
</body>
</html>
