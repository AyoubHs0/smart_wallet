<?php
require_once __DIR__ . '/config/connexion.php';
// session_start();
$message ='';
if($_SERVER['REQUEST_METHOD']==='POST'){
    $fullname = $_POST['full_name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
     $hach_password = password_hash($password,PASSWORD_DEFAULT);
    $sql = "INSERT INTO users(full_name, email, password)
            VALUES(:fullname,:email,:password)
    ";
    $stm = $pdo->prepare($sql);
    $stm ->execute([
        ':fullname'=>$fullname,
        ':email'=>$email,
        ':password'=> $hach_password,

    ]);
    $message = 'insecriptions est succes';

    
}else{
    $message = 'inscription est failed';
}

?>



<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Register - Smart Wallet</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="container">

    <h1>Créer un compte</h1>

    
   

    <form method="POST">

        <label>Nom complet</label>
        <input type="text" name="full_name" required><br>

        <label>Email</label>
        <input type="email" name="email" required><br>

        <label>Password</label>
        <input type="password" name="password" required><br>

        <button type="submit">S'inscrire</button>

    </form>

    <p>Déjà un compte ?
        <a href="login.php">Se connecter</a>
    </p>

</div>
<?php if ($message): ?>
    <p><?= htmlspecialchars($message) ?></p>
<?php endif; ?>

</body>
</html>