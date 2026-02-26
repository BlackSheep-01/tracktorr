<?php
require_once "../includes/auth_check.php";
require_once "../config/constants.php";
require_once "../config/database.php";


if (!isset($_GET["id"], $_GET["projectId"])) {
    header("Location: ../projects/list.php");
    exit;
}

$taskId = (int)$_GET["id"];
$projectId = (int)$_GET["projectId"];

$stmt = $pdo->prepare("  
SELECT t.id, t.title, t.priority, t.description FROM tasks t
JOIN projects p 
ON t.project_id = p.id 
WHERE t.id = :taskId AND p.id = :projectId AND p.user_id = :userId
");   //task exist -> belongs to this project -> belongs to this user
$stmt->bindParam(":taskId", $taskId);
$stmt->bindParam(":projectId", $projectId);
$stmt->bindParam(":userId", $_SESSION["userId"]);
$stmt->execute();

$task = $stmt->fetch(PDO::FETCH_ASSOC);   //the task to be edited

if (!$task) {
    header("Location: ../projects/list.php");
    exit;
}


if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!$_POST["title"] or !$_POST["priority"]) {
        header("Location: edit.php?id=$taskId&projectId=$projectId");
        exit;
    }

    $stmt = $pdo->prepare("
    UPDATE tasks
    SET title = :title, description = :description, priority = :priority
    WHERE id = :taskId
    ");
    $stmt->bindParam(":title", $_POST["title"]);
    $stmt->bindParam(":description", $_POST["description"]);
    $stmt->bindParam(":priority", $_POST["priority"]);
    $stmt->bindParam(":taskId", $taskId);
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

<body class="tsk-edt">
    <div class="task-edit">
        <h1>Edit task</h1>

        <form method="POST" class="task-form">
            <label>
                Task title
                <input type="text" name="title" value="<?= htmlspecialchars($task["title"]) ?>">
            </label>
            <label>
                Description
                <textarea name="description" rows="3"><?= htmlspecialchars($task["description"] ?? '') ?></textarea>
            </label>
            <label>
                Priority
                <select name="priority">
                    <option value="medium" <?= $task["priority"] === "medium" ? "selected" : "" ?>>Medium</option>
                    <option value="low" <?= $task["priority"] === "low" ? "selected" : "" ?>>Low</option>
                    <option value="high" <?= $task["priority"] === "high" ? "selected" : "" ?>>High</option>
                </select>
            </label>
            <button type="submit">Save changes</button>
            <a href="list.php?projectId=<?= $projectId ?>" class="back-link">All tasks ↩</a>
        </form>
    </div>
</body>

</html>