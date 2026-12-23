





<?php
$host = 'mysql';
$dbname = 'smart_wallet';
$username = 'student';
$password = 'student';

try{
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4",$username,$password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
    

}catch(PDOException $e){
    error_log($e->getMessage());
    die('Erreur de connexion à la base de données.');
}
?>


















