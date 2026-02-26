<?php
require_once "../includes/auth_check.php";
require_once "../config/constants.php";
require_once "../config/database.php";


if (!isset($_GET["projectId"])) {
    header("Location: ../projects/list.php");
    exit;
}
$projectId = (int)$_GET["projectId"];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!$_POST["title"]) {
        header("Location: create.php?projectId=$projectId");
        exit;
    }

    $title = trim(htmlspecialchars($_POST["title"]));
    $description = trim(htmlspecialchars($_POST["description"]));
    $stmt = $pdo->prepare("
    INSERT INTO tasks (project_id, title, description, priority)
    VALUES (:projectId, :title, :description, :priority)
    ");
    $stmt->bindParam(":projectId", $projectId);
    $stmt->bindParam(":title", $title);
    $stmt->bindParam(":description", $description);
    $stmt->bindParam(":priority", $_POST["priority"]);
    $stmt->execute();

    header("Location: list.php?projectId=$projectId");
    exit;
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="<?= BASE_URL ?>css/style.css">
    <title>TrackTorr 📁</title>
</head>

<body class="tsk-crt">
    <div class="task-create">

        <h1>Add new task</h1>

        <form method="POST" class="task-form">
            <label>
                Task title*
                <input type="text" name="title" placeholder="Task title" required>
            </label>
            <label>
                Description
                <textarea name="description" rows="3" placeholder="Optional task details..."></textarea>
            </label>
            <label>
                Priority*
                <select name="priority">
                    <option value="medium">Medium</option>
                    <option value="low">Low</option>
                    <option value="high">High</option>
                </select>
            </label>
            <button type="submit">Add task</button>
        </form>

        <a href="list.php?projectId=<?= $projectId ?>">All tasks ↩</a>
    </div>
</body>

</html>