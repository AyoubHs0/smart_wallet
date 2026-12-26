<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}


require_once 'config/connexion.php';
$user_id = $_SESSION['user_id'];
$message='';

if(empty($_SESSION['csrf_token'])){
    $_SESSION['csrf_token']=bin2hex(random_bytes(32));
    };
    
if($_SERVER['REQUEST_METHOD']==='POST' && $_POST['action'] === 'add'){
    $token = $_POST['csrf_token'];
    $name_category = trim($_POST['name'] ?? '');
    $description_catego = trim($_POST['description'] ?? '') ;

    if(!is_string($token) || !hash_equals($_SESSION['csrf_token'],$token)){
        die('Attaque CSRF détectée !');
    }
    
    if($name_category === '' || strlen($name_category) > 100){
        $message = 'Nom invalide.'; 
    }else{
        try{

            $sql = 'INSERT into categories(name,description,user_id) 
            values (:name , :description , :user_id)';
        
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':name' => $name_category,
                ':description'=>$description_catego,
                ':user_id' => $user_id
            ]);
            
        }catch(PDOException){
            $message = 'le nom de categories déja utilisé';
        }
    }
}
if($_SERVER['REQUEST_METHOD']==='POST' && $_POST['action'] === 'edit'){
    $token = $_POST['csrf_token'];
    $name_category = trim($_POST['name'] ?? '');
    $description_catego = trim($_POST['description'] ?? '') ;
    $id_cat = $_POST['id'];

    if(!is_string($token) || !hash_equals($_SESSION['csrf_token'],$token)){
        die('Attaque CSRF détectée !');
    }
    
    if($name_category === '' || strlen($name_category) > 100){
        $message = 'Nom invalide.'; 
    }else{
        try{

            $sql = 'UPDATE categories 
            set name = :name ,
            description = :description 
            where id = :id and user_id = :user_id';
            $stmt = $pdo->prepare($sql);
            $stmt ->execute([
                ':name' => $name_category,
                ':description'=> $description_catego,
                ':id'=> $id_cat,
                ':user_id'=> $user_id
            ]);
        }catch(PDOException){
             $message = 'le nom de categories déja utilisé';
        }

    }
    }
    if($_SERVER['REQUEST_METHOD']==='POST' && $_POST['action'] === 'delete'){
    $token = $_POST['csrf_token'];
   
    $id_cat = $_POST['id'];

    if(!is_string($token) || !hash_equals($_SESSION['csrf_token'],$token)){
        die('Attaque CSRF détectée !');
    }else{
        $sql = 'DELETE from categories
        where id = :id
        and user_id = :user_id';
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':id'=>$id_cat,
            ':user_id'=>$user_id
        ]);
    }}


$sql= "SELECT * from categories where user_id = $user_id";

$stmt = $pdo->prepare($sql);
$stmt -> execute();
$categories = $stmt -> fetchAll(PDO::FETCH_ASSOC);



?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Catégories - Smart Wallet</title>

    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="bg-gray-100 min-h-screen">

<main class="max-w-4xl mx-auto p-6">

    <h1 class="text-3xl font-bold mb-6">
        Gestion des catégories
    </h1>

    <form method="POST"
          class="bg-white p-6 rounded-xl shadow flex flex-col gap-4">

        <input type="hidden" name="action" value="add">

        <input type="hidden"
               name="csrf_token"
               value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

        <label>Nom de la catégorie</label>

        <input type="text"
               name="name"
               maxlength="100"
               required
               class="border rounded-lg p-2">

        <label>Description</label>

        <textarea name="description"
                  class="border rounded-lg p-2"></textarea>

        <p class="text-red-600">
            <?= htmlspecialchars($message) ?>
        </p>

        <button type="submit"
                class="bg-blue-600 text-white p-3 rounded-lg">
            Ajouter une catégorie
        </button>

    </form>

    <section class="bg-white p-6 rounded-xl shadow mt-6">

        <h2 class="text-xl font-bold mb-4">
            Liste des catégories
        </h2>

        <?php foreach ($categories as $category): ?>
<div class="border-b p-4">

    <form method="POST" class="flex flex-col gap-2">

        <input type="hidden"
               name="csrf_token"
               value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

        <input type="hidden"
               name="id"
               value="<?= (int) $category['id'] ?>">

        <input type="text"
               name="name"
               maxlength="100"
               required
               value="<?= htmlspecialchars($category['name']) ?>"
               class="border p-2 rounded">

        <textarea name="description"
                  class="border p-2 rounded"><?= htmlspecialchars($category['description'] ?? '') ?></textarea>

        <button type="submit"
                name="action"
                value="edit"
                class="bg-yellow-500 text-white p-2 rounded">
            Modifier
        </button>

        <button type="submit"
                name="action"
                value="delete"
                formnovalidate
                onclick="return confirm('Supprimer cette catégorie ?')"
                class="bg-red-600 text-white p-2 rounded">
            Supprimer
        </button>

    </form>

</div>

            </div>

        <?php endforeach; ?>

    </section>

    <a href="dashboard.php"
       class="inline-block mt-6 text-blue-600">
        Retour au dashboard
    </a>

</main>

</body>
</html>