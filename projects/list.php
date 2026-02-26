<?php
require_once "../includes/auth_check.php";
require_once "../config/database.php";
require_once "../config/constants.php";


// general sort
$where = "WHERE user_id = :userId";
$params = ["userId" => $_SESSION["userId"]];
$orderBy = "created_at ASC";

// search
if (!empty($_GET["q"])) {
    $where .= " AND title LIKE :search";
    $params["search"] = '%' . $_GET["q"] . '%';
}

// duedate sort
if (isset($_GET["sort"]) and $_GET["sort"] === "due") {
    $orderBy = "
    CASE WHEN due_date IS NULL THEN 1 ELSE 0 END,
    due_date ASC
    ";
}

$sql = "
SELECT id, title, due_date
FROM projects
$where
ORDER BY $orderBy
";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);   //bindParam not needed

$projects = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>


<?php require_once "../includes/header.php" ?>


<div class="dashboard">
    <h1>Dashboard</h1>

    <div class="dashboard-top">
        <a href="create.php" class="btn-primary">+ Add new project</a>
        <form method="GET">
            <input type="text" name="q" placeholder="Search projects" value="<?= htmlspecialchars($_GET['q'] ?? '') ?>">
            <button type="submit">Search</button>
        </form><br><br>
    </div>

    <?php if (!$projects): ?>
        <?php if (!empty($_GET["q"])): ?>
            <p>No matching projects found</p>
        <?php else: ?>
            <p>No projects added</p>
        <?php endif ?>
    <?php else: ?>
        <!-- sort + search combined -->
        <?php
            $activeSort = $_GET['sort'] ?? 'created';  // if $_GET["sort"] set then 'due' else 'created'
        ?>
        <a href="list.php<?= isset($_GET['q']) ? '?q=' . urlencode($_GET['q']) : '' ?>"
            class="filter <?= $activeSort === 'created' ? 'active' : '' ?>">
            Sort by created
        </a>
        <a href="list.php?sort=due<?= isset($_GET['q']) ? '&q=' . urlencode($_GET['q']) : '' ?>"
            class="filter <?= $activeSort === 'due' ? 'active' : '' ?>">
            Sort by due date
        </a>
        <!-- while search filter active, go back to view all -->
        <?php if (!empty($_GET['q'])): ?>
            <a href="list.php" class="filter">View all projects ↩</a>
        <?php endif; ?>

        <ul>
            <?php foreach ($projects as $project): ?>
                <?php
                $today = date("Y-m-d");
                $overDue = $project["due_date"]  &&  ($today > $project["due_date"]);     //boolean, due_date in past
                $dueSoon = $project["due_date"]  &&  !$overDue  &&  ($project["due_date"] <= date("Y-m-d", strtotime("+3 days")));    //boolean, due_date in future
                ?>
                <li>
                    <?= $project["title"] ?>

                    <?php if ($project["due_date"]): ?>
                        <?php if ($overDue): ?>
                            <span class="badge overdue">
                                Overdue (<?= date("d-m-Y", strtotime($project["due_date"])) ?>)
                            </span>
                        <?php elseif ($dueSoon): ?>
                            <span class="badge due-soon">
                                Due soon (<?= date("d-m-Y", strtotime($project["due_date"])) ?>)
                            </span>
                        <?php else: ?>
                            <span class="badge on-time">
                                On time (<?= date("d-m-Y", strtotime($project["due_date"])) ?>)
                            </span>
                        <?php endif; ?>
                    <?php else: ?>
                        <span class="badge no-date">No due date</span>
                    <?php endif; ?>

                    <a href="../tasks/list.php?projectId=<?= $project["id"] ?>">View project</a>
                    <a href="edit.php?id=<?= $project["id"] ?>">Edit project</a>
                    <a href="delete.php?id=<?= $project["id"] ?>"
                        onclick="return confirm('This action cannot be undone.\n\nDelete this project ?')" id="delProj">
                        Delete project
                    </a>
                </li><br>
            <?php endforeach ?>
        </ul>
    <?php endif ?>

</div>


<?php require_once "../includes/footer.php" ?>



<!-- user_id is the foreign key in projects table. it links the projects table with users table -->

<!-- 

General sort: 
SELECT id, title, due_date
FROM projects
WHERE user_id = 5
ORDER BY created_at ASC

Search filter: keyword
SELECT id, title, due_date
FROM projects
WHERE user_id = 5 AND title LIKE '%keyword%'
ORDER BY created_at ASC

Due date sort:
SELECT id, title, due_date
FROM projects
WHERE user_id = 5
ORDER BY
    CASE WHEN due_date IS NULL THEN 1 ELSE 0 END,     //due_date null -> projects go to bottom (1) else remain top (0)
    due_date ASC


Due date sort + Search:
SELECT id, title, due_date
FROM projects
WHERE user_id = 5 AND title LIKE '%keyword%'
ORDER BY
    CASE WHEN due_date IS NULL THEN 1 ELSE 0 END,
    due_date ASC;

-->