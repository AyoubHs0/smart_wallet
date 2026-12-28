<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('location: login.php');
    exit;
}
require_once 'config/connexion.php';
$user_id = $_SESSION['user_id'];
$message = '';

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$sql = 'SELECT * from categories where user_id = :user_id';
$stmt = $pdo->prepare($sql);
$stmt->execute([
    ':user_id' => $user_id
]);
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['action'] === 'add') {
    $token = $_POST['csrf_token'] ?? '';
    $amount =  trim($_POST['amount'] ?? '');
    $description =  trim($_POST['description'] ?? '');
    $type =  trim($_POST['type'] ?? '');
    $date =  trim($_POST['transaction_date'] ?? '');
    $category_id = trim($_POST['category_id'] ?? '');

    if (!is_string($token) || !hash_equals($_SESSION['csrf_token'], $token)) {
        die('Attaque CSRF détectée !');
    }

    $sql = 'INSERT into transactions(amount,description,type,transaction_date,category_id,user_id)
    values(:amount,:description,:type,:transaction_date,:category_id,:user_id)';
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':amount' => $amount,
        ':description' => $description,
        ':type' => $type,
        ':transaction_date' => $date,
        ':category_id' => $category_id,
        ':user_id' => $user_id
    ]);
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['action'] === 'edit') {
    $token = $_POST['csrf_token'] ?? '';
    $amount =  trim($_POST['amount'] ?? '');
    $description =  trim($_POST['description'] ?? '');
    $type =  trim($_POST['type'] ?? '');
    $date =  trim($_POST['transaction_date'] ?? '');
    $category_id = trim($_POST['category_id'] ?? '');
    $id = $_POST['id'];
    if (!is_string($token) || !hash_equals($_SESSION['csrf_token'], $token)) {
        die('Attaque CSRF détectée !');
    }

    $sql = 'UPDATE transactions
    SET amount = :amount,
    description = :description,
    type = :type,
    transaction_date = :transaction_date,
    category_id = :category_id
    WHERE id = :id
    AND user_id = :user_id';


    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ':amount' => $amount,
        ':description' => $description,
        ':type' => $type,
        ':transaction_date' => $date,
        ':category_id' => $category_id,
        ':user_id' => $user_id,
        ':id' => $id
    ]);
}

if($_SERVER['REQUEST_METHOD']==='POST' && $_POST['action']==='delete'){
    $token = $_POST['csrf_token'] ?? '';
    $id = $_POST['id'];
    if(!is_string($token) || !hash_equals($_SESSION['csrf_token'],$token)){
        die('Attaque CSRF détectée !');

    }
    $sql = 'DELETE FROM transactions
    where id = :id';
    $stmt = $pdo ->prepare($sql);
    $stmt->execute([
        ':id'=>$id
    ]);
}

$sql = 'SELECT transactions.* , categories.name as category_name from transactions 
join categories 
on transactions.category_id = categories.id 
where transactions.user_id = :user_id
order by transactions.transaction_date desc';
$stmt = $pdo->prepare($sql);
$stmt->execute([
    ':user_id' => $user_id
]);
$transactions = $stmt->fetchAll(PDO::FETCH_ASSOC);



$transaction_edit = null;


if (
    $_SERVER['REQUEST_METHOD'] === 'POST'
    && ($_POST['action'] ?? '') === 'show_edit'
) {

    $token = $_POST['csrf_token'] ?? '';

    if (
        !is_string($token)
        || !hash_equals($_SESSION['csrf_token'], $token)
    ) {
        die('Attaque CSRF détectée !');
    }
    $edit_id = $_POST['edit_id'];

    if (!$edit_id || $edit_id <= 0) {
        $message = 'Identifiant invalide.';
    } else {

        $sql = 'SELECT * FROM transactions
        WHERE id = :id
        AND user_id = :user_id';

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            ':id' => $edit_id,
            ':user_id' => $user_id
        ]);

        $transaction_edit = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$transaction_edit) {
            $message = 'Transaction introuvable.';
        }
    }
}

?>


<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Transactions - Smart Wallet</title>

    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="bg-gray-100 min-h-screen">

    <main class="max-w-6xl mx-auto p-6">

        <h1 class="text-3xl font-bold mb-6">
            Gestion des transactions
        </h1>

        <!-- FORMULAIRE AJOUT -->

        <form method="POST"
            class="bg-white p-6 rounded-xl shadow flex flex-col gap-4">

            <h2 class="text-2xl font-bold">
                Ajouter une transaction
            </h2>

            <input type="hidden" name="action" value="add">

            <input type="hidden"
                name="csrf_token"
                value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">

            <label for="add_amount">Montant</label>

            <input type="number"
                id="add_amount"
                name="amount"
                min="0.01"
                step="0.01"
                required
                class="border p-2 rounded">

            <label for="add_description">Description</label>

            <textarea name="description"
                id="add_description"
                required
                class="border p-2 rounded"></textarea>

            <label for="add_type">Type</label>

            <select name="type"
                id="add_type"
                required
                class="border p-2 rounded">

                <option value="">Choisir un type</option>
                <option value="revenu">Revenu</option>
                <option value="depense">Dépense</option>

            </select>

            <label for="add_date">Date</label>

            <input type="date"
                id="add_date"
                name="transaction_date"
                required
                class="border p-2 rounded">

            <label for="add_category">Catégorie</label>

            <select name="category_id"
                id="add_category"
                required
                class="border p-2 rounded">

                <option value="">Choisir une catégorie</option>

                <?php foreach ($categories as $category): ?>

                    <option value="<?= (int) $category['id'] ?>">
                        <?= htmlspecialchars($category['name'], ENT_QUOTES, 'UTF-8') ?>
                    </option>

                <?php endforeach; ?>

            </select>

            <?php if (!empty($message)): ?>

                <p class="text-red-600">
                    <?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?>
                </p>

            <?php endif; ?>

            <button type="submit"
                class="bg-green-600 hover:bg-green-700 text-white p-3 rounded-lg">

                Enregistrer

            </button>

        </form>


        <!-- TABLEAU DES TRANSACTIONS -->

        <h2 class="text-2xl font-bold mt-10 mb-4">
            Liste des transactions
        </h2>

        <div class="overflow-x-auto bg-white rounded-xl shadow">

            <table class="w-full border-collapse">

                <thead class="bg-gray-200">

                    <tr>
                        <th class="p-3">Description</th>
                        <th class="p-3">Montant</th>
                        <th class="p-3">Type</th>
                        <th class="p-3">Catégorie</th>
                        <th class="p-3">Date</th>
                        <th class="p-3">Actions</th>
                    </tr>

                </thead>

                <tbody>

                    <?php foreach ($transactions as $transaction): ?>

                        <tr class="border-b text-center">

                            <td class="p-3">
                                <?= htmlspecialchars($transaction['description'], ENT_QUOTES, 'UTF-8') ?>
                            </td>

                            <td class="p-3">
                                <?= number_format((float) $transaction['amount'], 2) ?> DH
                            </td>

                            <td class="p-3">
                                <?= htmlspecialchars($transaction['type'], ENT_QUOTES, 'UTF-8') ?>
                            </td>

                            <td class="p-3">
                                <?= htmlspecialchars($transaction['category_name'], ENT_QUOTES, 'UTF-8') ?>
                            </td>

                            <td class="p-3">
                                <?= htmlspecialchars($transaction['transaction_date'], ENT_QUOTES, 'UTF-8') ?>
                            </td>

                            <td class="p-3">

                                <div class="flex justify-center items-center gap-2">

                                    <!-- MODIFIER -->

                                    <form method="POST" action="transactions.php#modifier">

                                        <input type="hidden" name="action" value="show_edit">

                                        <input type="hidden"
                                            name="edit_id"
                                            value="<?= (int) $transaction['id'] ?>">

                                        <input type="hidden"
                                            name="csrf_token"
                                            value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">

                                        <button type="submit"
                                            class="bg-yellow-500 text-white px-3 py-2 rounded">
                                            Modifier
                                        </button>

                                    </form>

                                    <!-- SUPPRIMER -->

                                    <form method="POST"
                                        onsubmit="return confirm('Supprimer cette transaction ?')">

                                        <input type="hidden"
                                            name="action"
                                            value="delete">

                                        <input type="hidden"
                                            name="id"
                                            value="<?= (int) $transaction['id'] ?>">

                                        <input type="hidden"
                                            name="csrf_token"
                                            value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">

                                        <button type="submit"
                                            class="bg-red-600 hover:bg-red-700 text-white px-3 py-2 rounded">

                                            Supprimer

                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                    <?php if (empty($transactions)): ?>

                        <tr>
                            <td colspan="6"
                                class="p-6 text-center text-gray-500">

                                Aucune transaction trouvée.

                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>


        <!-- FORMULAIRE MODIFICATION -->

        <?php if (!empty($transaction_edit)): ?>

            <form method="POST"
                id="modifier"
                class="bg-white p-6 rounded-xl shadow flex flex-col gap-4 mt-10">

                <h2 class="text-2xl font-bold">
                    Modifier une transaction
                </h2>

                <input type="hidden"
                    name="action"
                    value="edit">

                <input type="hidden"
                    name="id"
                    value="<?= (int) $transaction_edit['id'] ?>">

                <input type="hidden"
                    name="csrf_token"
                    value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">

                <!-- MONTANT -->

                <label for="edit_amount">Montant</label>

                <input type="number"
                    id="edit_amount"
                    name="amount"
                    min="0.01"
                    step="0.01"
                    required
                    value="<?= htmlspecialchars($transaction_edit['amount'], ENT_QUOTES, 'UTF-8') ?>"
                    class="border p-2 rounded">

                <!-- DESCRIPTION -->

                <label for="edit_description">Description</label>

                <textarea name="description"
                    id="edit_description"
                    required
                    class="border p-2 rounded"><?= htmlspecialchars($transaction_edit['description'], ENT_QUOTES, 'UTF-8') ?></textarea>

                <!-- TYPE -->

                <label for="edit_type">Type</label>

                <select name="type"
                    id="edit_type"
                    required
                    class="border p-2 rounded">

                    <option value="revenu"
                        <?= $transaction_edit['type'] === 'revenu' ? 'selected' : '' ?>>

                        Revenu

                    </option>

                    <option value="depense"
                        <?= $transaction_edit['type'] === 'depense' ? 'selected' : '' ?>>

                        Dépense

                    </option>

                </select>

                <!-- DATE -->

                <label for="edit_date">Date</label>

                <input type="date"
                    id="edit_date"
                    name="transaction_date"
                    required
                    value="<?= htmlspecialchars($transaction_edit['transaction_date'], ENT_QUOTES, 'UTF-8') ?>"
                    class="border p-2 rounded">

                <!-- CATEGORIE -->

                <label for="edit_category">Catégorie</label>

                <select name="category_id"
                    id="edit_category"
                    required
                    class="border p-2 rounded">

                    <?php foreach ($categories as $category): ?>

                        <option value="<?= (int) $category['id'] ?>"
                            <?= $transaction_edit['category_id'] == $category['id'] ? 'selected' : '' ?>>

                            <?= htmlspecialchars($category['name'], ENT_QUOTES, 'UTF-8') ?>

                        </option>

                    <?php endforeach; ?>

                </select>

                <!-- BOUTONS -->

                <button type="submit"
                    class="bg-yellow-500 hover:bg-yellow-600 text-white p-3 rounded-lg">

                    Enregistrer les modifications

                </button>

                <a href="transactions.php"
                    class="bg-gray-500 hover:bg-gray-600 text-white p-3 rounded-lg text-center">

                    Annuler

                </a>

            </form>

        <?php endif; ?>


        <!-- RETOUR DASHBOARD -->

        <a href="dashboard.php"
            class="inline-block mt-8 text-blue-600 hover:underline">

            ← Retour au dashboard

        </a>

    </main>

</body>

</html>