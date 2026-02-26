<?php
require_once "config/database.php";
require_once "config/constants.php";
session_start();
?>


<?php require_once "includes/header.php" ?>


<?php if (isset($_SESSION["userId"])): ?>
    <?php
    $today = date("Y-m-d");
    $stmt = $pdo->prepare("
                    SELECT COUNT(*) 
                    FROM projects
                    WHERE user_id = :userId
                    AND due_date IS NOT NULL
                    AND due_date < :today
                    ");
    $stmt->execute([
        "userId" => $_SESSION["userId"],
        "today"  => $today
    ]);
    $overdueCount = $stmt->fetchColumn();    ///show number of overdue projects
    ?>

    <?php
    $stmt = $pdo->prepare("
            SELECT due_date
            FROM projects
            WHERE user_id = :userId AND due_date IS NOT NULL
        ");
    $stmt->execute([
        "userId" => $_SESSION["userId"]
    ]);
    $dueDates = $stmt->fetchAll(PDO::FETCH_COLUMN);  ///for calendar
    ?>

    <?php    ///calendar math
    $year  = date("Y");
    $month = date("m");
    $firstDayOfMonth = date("Y-m-01");
    $daysInMonth = date("t");
    $startDay = date("w", strtotime($firstDayOfMonth)); 
    $today = date("Y-m-d");
    ?>

    <section class="home-loggedin">
        <section class="home-loggedin-left">
            <h1>Welcome back, <?= htmlspecialchars($_SESSION["userName"]) ?></h1>
            <h3>To manage you projects, access the <a href="projects/list.php">Dashboard</a></h3>
            <?php if ($overdueCount > 0): ?>
                <p class="alert">
                    ⚠️ You have <strong><?= $overdueCount ?></strong> overdue project<?= $overdueCount > 1 ? 's' : '' ?>.
                    <a href="projects/list.php?sort=due">View</a>
                </p>
            <?php else: ?>
                <p>🎉 No overdue projects. You're on track!</p>
            <?php endif; ?>
        </section>
        <section class="home-loggedin-right">
            <section class="mini-calendar">
                <h3><?= date("F Y") ?></h3>

                <div class="calendar-grid">
                    <?php
                        // Empty cells before first day
                        for ($i = 0; $i < $startDay; $i++) {
                            echo "<div class='empty'></div>";
                        }
                        // Days of month
                        for ($day = 1; $day <= $daysInMonth; $day++) {
                            $date = sprintf("%s-%02d", date("Y-m"), $day);
                            $hasDue = in_array($date, $dueDates);
                            $isOverdue = $hasDue && ($date < $today);
                            $isToday = ($date === $today);
                            $classes = ["day"];

                            if ($isToday) {
                                $classes[] = "today";
                            } elseif ($isOverdue) {
                                $classes[] = "overdue";
                            } elseif ($hasDue) {
                                $classes[] = "due";
                            }

                            echo "<div class='" . implode(" ", $classes) . "'>$day</div>";
                        }
                    ?>
                </div>
            </section>
        </section>
    </section>


<?php else: ?>
    <section class="home-loggedout">
        <section class="home-loggedout-left">
            <h1>Welcome to TrackTorr<sup>&copy;</sup></h1>
            <p>Your very own Project Manager app. Organize projects, track tasks and meet deadlines.</p>

            <p>Features :</p>
            <ul class="features">
                <li>Each project is compartmentalised into multiple small tasks.</li>
                <li>Project attributes: due date, searching, sorting, CRUD.</li>
                <li>Task attributes: timestamp, priority filter, status filter, CRUD.</li>
                <li>Current month calendar to track due dates.</li>
                <li>Multiple user authentication and secure user accounts.</li>
            </ul>

            <p>To access the Project Manager, register a new account or login to an existing account.</p>
            <div class="cta">
                Do not have an account ?
                <a href="auth/register.php">Register</a><br><br>
                Already have an account ?
                <a href="auth/login.php">Login</a>
            </div>
        </section>

        <section class="home-loggedout-right">
            <img src="<?= BASE_URL ?>assets/inventory.png" alt="image">
        </section>
    </section>

<?php endif ?>


<?php require_once "includes/footer.php" ?>