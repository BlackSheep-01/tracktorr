<?php
require_once "../includes/auth_check.php";
require_once "../config/database.php";
require_once "../config/constants.php";


if (!isset($_GET["id"])) {
    header("Location: list.php");
    exit;
}

$projectId = (int)$_GET["id"];

$stmt = $pdo->prepare("
SELECT id, title, due_date FROM projects
WHERE id = :id AND user_id = :userId
");
$stmt->bindParam(":id", $projectId);
$stmt->bindParam(":userId", $_SESSION["userId"]);   //user edit only his own
$stmt->execute();

$project = $stmt->fetch(PDO::FETCH_ASSOC);  //project to be edited

if (!$project) {
    header("Location: list.php");
    exit;
}


if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!$_POST["title"]) {
        header("Location: edit.php?id=$projectId");
        exit;
    }

    $stmt = $pdo->prepare("
    UPDATE projects SET title = :title, due_date = :duedate
    WHERE id = :id AND user_id = :userId
    ");
    $stmt->bindParam(":title", $_POST["title"]);
    $dueDate = $_POST["due_date"] ?: null;
    $stmt->bindParam(":duedate", $dueDate);
    $stmt->bindParam(":id", $projectId);
    $stmt->bindParam(":userId", $_SESSION["userId"]);
    $stmt->execute();

    header("Location: list.php");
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

<body class="proj-edt">
    <div class="project-edit">
        <h1>Edit project</h1>

        <form method="POST" class="project-form">
            <label>
                Project title
                <input type="text" name="title" value="<?= htmlspecialchars($project["title"]) ?>">
            </label>
            <label>
                Due date
                <input type="date" name="due_date" value="<?= $project["due_date"] ?? '' ?>">
            </label>
            <button type="submit">Save changes</button>
        </form>

        <a href="list.php" class="back-link">Dashboard ↩</a>
    </div>
</body>

</html>