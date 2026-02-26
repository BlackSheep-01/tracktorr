<?php
require "../config/database.php";
session_start();


if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!$_POST["name"] or !$_POST["email"] or !$_POST["password"]) {
        $_SESSION["error"] = "All fields mandatory";
        $_SESSION["entries"] = $_POST;   //keep already entered values
        header("Location: register.php");  //redirect duo is essential always
        exit;                              //
    } else {
        $name = trim(htmlspecialchars($_POST["name"]));
        $email = trim(htmlspecialchars($_POST["email"]));
        $pass = trim(htmlspecialchars($_POST["password"]));

        $stmt = $pdo->prepare("
        INSERT INTO users (name, email, password)
        VALUES (:name, :email, :password)
        ");

        try {
            $stmt->bindParam(":name", $name);
            $stmt->bindParam(":email", $email);
            $pass = password_hash($pass, PASSWORD_DEFAULT);
            $stmt->bindParam(":password", $pass);
            $stmt->execute();
            header("Location: login.php");
            exit;
        } catch (PDOException $e) {
            if ($e->getCode() === "23000") {
                $_SESSION["error"] = "Email already in use";
                $_SESSION["entries"] = $_POST;
                header("Location: register.php");
                exit;
            } else {
                $_SESSION["error"] = "Registration unsuccessful, try again";
                $_SESSION["entries"] = $_POST;
                header("Location: register.php");
                exit;
            }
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

<body class="registration">
    <div class="auth-container">
        <?php
            if (isset($_SESSION["error"])) {
                echo "<p class='error'>" . $_SESSION["error"] . "</p>";
                unset($_SESSION["error"]);
            }
        ?>

        <h1>Registration</h1>

        <form method="POST">
            <label>
                *Name
                <input type="text" name="name" value="<?= $_SESSION['entries']['name'] ?? '' ?>">
            </label>
            <label>
                *Email
                <input type="email" name="email" value="<?= $_SESSION['entries']['email'] ?? '' ?>">
            </label>
            <label>
                *Password
                <input type="password" name="password">
            </label>
            <button type="submit">Register</button>
        </form>

        <?php unset($_SESSION["entries"]) ?>

        <p class="auth-links">
            Already have an account?
            <a href="login.php">Login</a>
        </p>

        <a href="../index.php" class="back-home">← Back Home</a>
    </div>
</body>

</html>