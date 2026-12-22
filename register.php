<?php
require("config.php");
if ($_SERVER["REQUEST_METHOD"] === 'POST') {
    $username = filter_var($_POST['username'], FILTER_SANITIZE_SPECIAL_CHARS);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];

    try {
        $sql = "INSERT INTO users(Username,password,role)
    VALUES (:name,:password,:role)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ":name" => $username,
            ":password" => $password,
            ":role" => $role

        ]);
        echo "student Added Successesfly! ";
    } catch (\PDOException $e) {
        throw new PDOException($e->getMessage());
    }
}
?>



<form method='POST' id="form">
    <input type="text" name="username" placeholder="Enter your name"><br>
    <input type="password" name="password" placeholder="Enter your password"><br>
    <input type="text" name="role"><br>
    <button type="submit">LOGIN</button>
</form>