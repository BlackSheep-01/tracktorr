<?php
require "../config/database.php";
session_start();


if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!$_POST["email"] or !$_POST["password"]) {
        $_SESSION["error"] = "All fields mandatory";
        $_SESSION["entries"] = $_POST;
        header("Location: login.php");
        exit;
    } else {
        $email = trim(htmlspecialchars($_POST["email"]));
        $pass = trim(htmlspecialchars($_POST["password"]));

        $stmt = $pdo->prepare("
        SELECT id, name, password FROM users
        WHERE email = :email
        ");
        $stmt->bindParam(":email", $email);
        $stmt->execute();
        $user = $stmt->fetch(PDO::FETCH_ASSOC);  //return one table row in associative array form

        if ($user and password_verify($pass, $user["password"])) {
            $_SESSION["userId"] = $user["id"];
            $_SESSION["userName"] = $user["name"];
            header("Location: ../index.php");
            exit;
        } else {
            $_SESSION["error"] = "Invalid email or password";
            $_SESSION["entries"] = $_POST;
            header("Location: login.php");
            exit;
        }
    }
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/style.css">
    <title>TrackTorr 📁</title>
</head>

<body class="login">
    <div class="auth-container">
        <?php
        if (isset($_SESSION["error"])) {
            echo "<p class='error'>" . $_SESSION["error"] . "</p>";
            unset($_SESSION["error"]);
        }
        ?>

        <h1>Login</h1>

        <form method="POST">
            <label>
                *Email
                <input type="email" name="email" value="<?= $_SESSION['entries']['email'] ?? '' ?>">
            </label>
            <label>
                *Password
                <input type="password" name="password" id="password">
            </label>
            <label class="show-password">
                <input type="checkbox" id="togglePassword">
                Show password
            </label>
            <button type="submit">Login</button>
        </form>

        <?php unset($_SESSION["entries"]) ?>

        <p class="auth-links">
            Don’t have an account?
            <a href="register.php">Register</a>
        </p>

        <a href="../index.php" class="back-home">← Back Home</a>

    </div>

    <script>
        const toggle = document.getElementById("togglePassword");
        const password = document.getElementById("password");

        toggle.addEventListener("change", () => {
            password.type = toggle.checked ? "text" : "password";
        });
    </script>
</body>

</html>