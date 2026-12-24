<?php
session_start();
require_once __DIR__ . '/config/connexion.php';
$errour = [];
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($fullname === '') {


        $errour[] = 'LE nom est obligatoire.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errour[] = 'Email est invalide';
    }
    if (strlen($password) < 8) {
        $errour[] = '8 caractéres minimun sur le mot de pass';
    }

    if (!$errour) {
        $verif = $pdo->prepare('SELECT id from users where email = :email');
        $verif->execute([':email' => $email]);
        if ($verif->fetch()) {
            $errour []= 'cet email est déja utilisé';
        } else {

            $hach_password = password_hash($password, PASSWORD_DEFAULT);

            $sql = "INSERT INTO users(full_name, email, password)
                    VALUES(:fullname,:email,:password)
            ";
            $stm = $pdo->prepare($sql);
            $stm->execute([
                ':fullname' => $fullname,
                ':email' => $email,
                ':password' => $hach_password,

            ]);
            header('location: login.php');

            exit();
        }
    }
}
?>



<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Register - Smart Wallet</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body>

    <div class="container flex flex-col justfiy-center items-center">

        <h1>Créer un compte</h1>




        <form method="POST" class="grid grid-colms-2 gap-4">

            <label>Nom complet</label>
            <input class="border-1 border-black w-60" class="border-1 border-black w-60" type="text" name="full_name"><br>

            <label>Email</label>
            <input class="border-1 border-black w-60" type="email" name="email"><br>

            <label>mot de passe</label>
            <input class="border-1 border-black w-60" type="password" name="password"><br>
            <?php foreach ($errour as $e): ?>
                <p class="text-red-400"><?= htmlspecialchars($e) ?></p>
            <?php endforeach; ?>

            <button class="bg-gray-400 p-2 rounded-lg w-30" type="submit">S'inscrire</button>

        </form>

        <p>Déjà un compte ?
            <a href="login.php" class="bg-gray-400 p-2 rounded-lg">Se connecter</a>
        </p>

    </div>


</body>

</html>