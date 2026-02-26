
<?php
require_once "../includes/auth_check.php";
require_once "../config/database.php";


if( !isset($_GET["id"])){
    header("Location: list.php");
    exit;
}

$projectId= (int)$_GET["id"];

$stmt= $pdo->prepare("
DELETE FROM tasks
WHERE project_id = :id
");       //delete all tasks inside project first
$stmt->bindParam(":id", $projectId);
$stmt->execute();

$stmt= $pdo->prepare("
DELETE FROM projects
WHERE id = :id AND user_id = :userid
");
$stmt->bindParam(":id", $projectId);
$stmt->bindParam(":userid", $_SESSION["userId"]);   //user can only delete own project
$stmt->execute();

header("Location: list.php");
exit;

