<?php
session_start();
require_once __DIR__ . '/config/connexion.php';

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? "");
    $pswd = trim($_POST['password'] ?? "");

    


    $sql = "SELECT * FROM users WHERE email = :email";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ':email' => $email
    ]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($user && password_verify($pswd, $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_nom'] = $user['full_name'];
        header('location: dashboard.php');
        exit;
    } else {
        $message = 'Email ou mot de passe incorrect.';
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

</head>
<body class="flex flex-col justify-center items-center p-40">
    <h1 class="text-2xl text-blue-500">Se connecter</h1>
    
    <form class="flex flex-col gap-4 bg-blue-200 rounded-lg p-10 " method="POST">
        <div class="flex gap-1">
        <label>Email</label>
        <input class="border-1 border-black rounded-lg" type="email" name="email" required>
    </div>
    <div class="flex gap-1 ">
    <label>Password</label>
        <input class="border-1 border-black rounded-lg" type="password" name="password" required></div>
        <p class="text-red-400"><?= htmlspecialchars($message) ?></p>
        <button class="p-4 bg-gray-400 rounded-lg w-40" type="submit">Se connecter</button>
        <a href="register.php"
   class="mt-4 p-4 bg-green-500 hover:bg-green-600 text-white rounded-lg text-center w-40">
    S'inscrire
</a>
    </form>
</body>
</html>

