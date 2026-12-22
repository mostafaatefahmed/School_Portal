
Post by Ahmed Mamdouh
Ahmed Mamdouh
Created 9:12 AM9:12 AM
<?php
session_start();
include("config.php");
$errors = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = htmlspecialchars(trim($_POST["username"] ?? ""));
    $password = $_POST["password"] ?? "";
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? ");
    $stmt->execute([$username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
}

if ($user && password_verify($password, $user["password"])) {
    session_regenerate_id(true);
    $_SESSION["user_id"] = $user["id"];
    $_SESSION["username"] = $user["username"];
    $_SESSION["role"] = $user["role"];
    if ($user["role"] === "admin") {
        header("Location: index.php");
    } else {
        header("Location: student.php");
    }
    exit();
} else {
    $errors = "Un valide username or password";
}








?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <form method='POST'>
        <input type="text" name="username" placeholder="Enter your name"><br>
        <input type="password" name="password" placeholder="Enter your password"><br>
        <button type="submit">LOGIN</button>
    </form>

</body>

</html>