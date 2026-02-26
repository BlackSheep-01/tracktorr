<?php
require_once "../includes/auth_check.php";
require_once "../config/database.php";
require_once "../config/constants.php";


if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!$_POST["title"]) {
        header("Location: create.php");
        exit;
    }

    $title = trim(htmlspecialchars($_POST["title"]));
    $stmt = $pdo->prepare("
    INSERT INTO projects (user_id, title, due_date)
    VALUES (:userid, :title, :due_date)
    ");
    $stmt->bindParam(":userid", $_SESSION["userId"]);   //from login
    $stmt->bindParam(":title", $title);
    $dueDate = $_POST["due_date"] ?: null;
    $stmt->bindParam(":due_date", $dueDate);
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

<body class="proj-crt">
    <div class="project-create">
        <h2>Projects of : <?= htmlspecialchars($_SESSION["userName"]) ?></h2>

        <form method="POST" class="project-form">
            <label>
                Project title
                <input type="text" name="title" placeholder="Enter project title" required>
            </label>
            <label>
                Due date
                <input type="date" name="due_date" id="due_date">
            </label>
            <button type="submit">Create project</button>
        </form>

        <a href="list.php" class="back-link">Dashboard ↩</a>
    </div>
</body>

</html>