<?php
require_once "../includes/auth_check.php";
require_once "../config/database.php";
require_once "../config/constants.php";


if (!isset($_GET["projectId"])) {    //from projects/lists.php
    header("Location: ../projects/list.php");
    exit;
}
$projectId = (int)$_GET["projectId"];

$stmt = $pdo->prepare("
SELECT title from projects
WHERE id = :projectId AND user_id = :userId
");                                 //userId to prevent unauthorized access via GET
$stmt->bindParam(":projectId", $projectId);
$stmt->bindParam(":userId", $_SESSION["userId"]);
$stmt->execute();
$project = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$project) {
    header("Location: ../projects/list.php");
    exit;
}


$where = "WHERE project_id = :projectId";
if (isset($_GET["status"])) {
    if ($_GET["status"] === "completed")
        $where .= " AND is_done = 1";
    elseif ($_GET["status"] === "pending")
        $where .= " AND is_done = 0";
}

$orderBy = "created_at ASC";
if (isset($_GET["sort"])) {
    $orderBy = "
    CASE priority
        WHEN 'high' THEN 1
        WHEN 'medium' THEN 2
        WHEN 'low' THEN 3
    END
    ";
}

$sql = "
SELECT id, title, description, priority, is_done, created_at FROM tasks
$where
ORDER BY $orderBy
";

$stmt = $pdo->prepare($sql);
$stmt->bindParam(":projectId", $projectId);
$stmt->execute();

$tasks = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>


<?php require_once "../includes/header.php" ?>


<div class="tasks-page">
    <h1><?= htmlspecialchars($project["title"]) ?></h1>

    <div class="tasks-header">
        <a href="create.php?projectId=<?= $projectId ?>" class="btn-primary">+ Add new task</a>
        <h4><a href="../projects/list.php">Dashboard ↩</a></h4>
    </div>

    <?php if (!$tasks): ?>
        <p class="empty-state">
            <?php if (isset($_GET["status"]) and $_GET["status"] === "completed"): ?>
                No tasks completed<br><br>
                <a href="list.php?projectId=<?= $projectId ?>"><strong>All tasks ↩</strong></a>
            <?php elseif (isset($_GET["status"]) and $_GET["status"] === "pending"): ?>
                No tasks pending<br><br>
                <a href="list.php?projectId=<?= $projectId ?>"><strong>All tasks ↩</strong></a>
            <?php else: ?>
                No tasks added
            <?php endif ?>
        </p>
    <?php else: ?>

        <div class="task-filters">
            <a href="list.php?projectId=<?= $projectId ?>">All</a>
            <a href="list.php?projectId=<?= $projectId ?>&status=completed">Completed</a>
            <a href="list.php?projectId=<?= $projectId ?>&status=pending">Pending</a>
            <a href="list.php?projectId=<?= $projectId ?>&sort=priority">Priority</a>
        </div>

        <ul class="task-list">
            <?php foreach ($tasks as $task): ?>
                <li class="task-card <?= $task["is_done"] ? 'done' : '' ?>">

                    <!-- ROW 1 -->
                    <div class="task-main">
                        <div class="task-left">
                            <span class="task-title"><?= htmlspecialchars($task["title"]) ?></span>

                            <span class="status <?= $task["is_done"] ? 'completed' : 'pending' ?>">
                                <?= $task["is_done"] ? "Completed" : "Pending" ?>
                            </span>

                            <button><a href="toggle.php?id=<?= $task["id"] ?>&projectId=<?= $projectId ?>">Toggle</a></button>
                        </div>

                        <span class="task-time">
                            <?= date("d-m-Y H:i", strtotime($task["created_at"])) ?>
                        </span>
                    </div>

                    <!-- ROW 2 -->
                    <?php if (!empty($task["description"])): ?>
                        <div class="task-description">
                            <?= nl2br(htmlspecialchars($task["description"])) ?>
                        </div>
                    <?php endif ?>

                    <!-- ROW 3 -->
                    <div class="task-meta">
                        <span class="priority <?= $task["priority"] ?>">
                            Priority: <?= strtoupper($task["priority"]) ?>
                        </span>

                        <div class="task-actions">
                            <a href="edit.php?id=<?= $task["id"] ?>&projectId=<?= $projectId ?>">Edit</a>
                            <a href="delete.php?id=<?= $task["id"] ?>&projectId=<?= $projectId ?>" onclick="return confirm('This action cannot be undone.\n\nDelete this task ?')" class="danger">
                                Delete
                            </a>
                        </div>
                    </div>

                </li>
            <?php endforeach ?>
        </ul>

    <?php endif ?>

</div>



<?php require_once "../includes/footer.php" ?>



<!-- project_id ( ~ $project["id"] / $projectId) is the foreign key in tasks table. it links the projects table with tasks table -->