
<?php
require_once "../includes/auth_check.php";
require_once "../config/database.php";


if( !isset($_GET["id"], $_GET["projectId"])){
    header("Location: ../projects/list.php");
    exit;
}

$taskId= (int)$_GET["id"];
$projectId= (int)$_GET["projectId"];

$stmt= $pdo->prepare("
UPDATE tasks SET is_done = 
CASE 
    WHEN is_done = 1 THEN 0 ELSE 1 
END
WHERE id = :taskId AND project_id IN 
    (SELECT id FROM projects WHERE id = :projectId AND user_id = :userId)
");   //task belongs to this project -> belongs to this user.  p.s: tasks table cant access user_id column.
$stmt->bindParam(":taskId", $taskId);
$stmt->bindParam(":projectId", $projectId);
$stmt->bindParam(":userId", $_SESSION["userId"]);
$stmt->execute();

header("Location: list.php?projectId=$projectId");
exit;
