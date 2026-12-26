<?php
require_once __DIR__ . '/config/connexion.php';

session_start();
if(!isset($_SESSION['user_id'])){
    header('location: login.php');
    exit;
}
$user_id = $_SESSION['user_id'];


$sum = 'SELECT sum(CASE when type="revenu" then amount else 0 end ) as total_revenus,
sum(case when type="depense" then amount else 0 end) as total_depenses from transactions
where user_id = :user_id';

$stmt = $pdo -> prepare($sum);

$stmt -> execute([
    ':user_id'=> $user_id
]);

$status = $stmt->fetch(PDO::FETCH_ASSOC);
$total_revenu = $status['total_revenus'] ?? 0;
$total_despense = $status['total_depenses'] ?? 0;

$solde = $total_revenu - $total_despense;

$sql = 'SELECT sum(case WHEN type="revenu" then amount else 0 end) as mois_revenus ,
sum(case WHEN type="depense" then amount else 0 end) as mois_depense from transactions 
where user_id =:user_id
 and month(transaction_date) = month(curdate())
and year(transaction_date) = year(curdate())';

$stmt = $pdo->prepare($sql);
$stmt ->execute([
    ':user_id' => $user_id
]);
$moins = $stmt->fetch(PDO::FETCH_ASSOC);

$mois_revenu = $moins['mois_revenus'] ?? 0;
$mois_depense = $moins['mois_depense'] ?? 0;

$sql = 'SELECT transactions.* ,categories.name as category_name from transactions
left join categories on transactions.category_id = categories.id where transactions.user_id = :user_id 
ORDER BY transactions.transaction_date DESC,
transactions.id DESC
limit 10';

$stmt = $pdo -> prepare($sql);
$stmt -> execute([
    ':user_id'=> $user_id
]);
$transactions = $stmt ->fetchAll(PDO::FETCH_ASSOC);




?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Smart Wallet</title>

    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="bg-gray-100 min-h-screen">

    <!-- Navbar -->
    <nav class="bg-blue-600 text-white p-4 flex justify-between items-center">
        <h1 class="text-2xl font-bold">Smart Wallet</h1>

        <a href="logout.php"
           class="bg-red-500 px-4 py-2 rounded-lg">
            Déconnexion
        </a>
    </nav>

    <!-- Dashboard -->
    <main class="max-w-6xl mx-auto p-6">

        <h2 class="text-3xl font-bold mb-6">
            Dashboard
        </h2>

        <!-- Statistiques -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

            <!-- Solde -->
            <div class="bg-white p-6 rounded-xl shadow">
                <h3 class="text-gray-500 text-lg">Solde actuel</h3>
                <p class="text-3xl font-bold text-blue-600"><?= number_format($solde,2) ?>DH</p>
            </div>

            <!-- Revenus -->
            <div class="bg-white p-6 rounded-xl shadow">
                <h3 class="text-gray-500 text-lg">Total revenus</h3>
                <p class="text-3xl font-bold text-green-600"><?= htmlspecialchars($total_revenu) ?> DH</p>
            </div>

            <!-- Dépenses -->
            <div class="bg-white p-6 rounded-xl shadow">
                <h3 class="text-gray-500 text-lg">Total dépenses</h3>
                <p class="text-3xl font-bold text-red-600"><?= htmlspecialchars($total_despense) ?> DH</p>
            </div>

        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">

    <div class="bg-white p-6 rounded-xl shadow">
        <h3 class="text-gray-500">
            Revenus du mois
        </h3>

        <p class="text-3xl font-bold text-green-600">
            <?= number_format($mois_revenu, 2) ?> DH
        </p>
    </div>

    <div class="bg-white p-6 rounded-xl shadow">
        <h3 class="text-gray-500">
            Dépenses du mois
        </h3>

        <p class="text-3xl font-bold text-red-600">
            <?= number_format($mois_depense, 2) ?> DH
        </p>
    </div>

</div>

        <!-- Actions -->
        <div class="flex flex-wrap gap-4 mt-8">

            <a href="categories.php"
               class="bg-blue-600 text-white px-5 py-3 rounded-lg">
                Gérer les catégories
            </a>

            <a href="transactions.php"
               class="bg-green-600 text-white px-5 py-3 rounded-lg">
                Ajouter une transaction
            </a>

        </div>

        <!-- Transactions -->
        <section class="bg-white rounded-xl shadow p-6 mt-8">

            <h2 class="text-xl font-bold mb-4">
                Dernières transactions
            </h2>

            <div class="overflow-x-auto">
                <table class="w-full text-left">

                    <thead class="bg-gray-200">
                        <tr>
                            <th class="p-3">Description</th>
                            <th class="p-3">Montant</th>
                            <th class="p-3">Type</th>
                            <th class="p-3">Catégorie</th>
                            <th class="p-3">Date</th>
                        </tr>
                    </thead>

                    <tbody>

    <?php if (empty($transactions)): ?>

        <tr>
            <td colspan="5"
                class="p-4 text-center text-gray-500">
                Aucune transaction
            </td>
        </tr>

    <?php else: ?>

        <?php foreach ($transactions as $transaction): ?>

            <tr class="border-b">

                <td class="p-3">
                    <?= htmlspecialchars($transaction['description'] ?? '') ?>
                </td>

                <td class="p-3">
                    <?= number_format($transaction['amount'], 2) ?> DH
                </td>

                <td class="p-3">
                    <?= htmlspecialchars($transaction['type']) ?>
                </td>

                <td class="p-3">
                    <?= htmlspecialchars($transaction['category_name'] ?? 'Sans catégorie') ?>
                </td>

                <td class="p-3">
                    <?= htmlspecialchars($transaction['transaction_date']) ?>
                </td>

            </tr>

        <?php endforeach; ?>

    <?php endif; ?>

</tbody>

                </table>
            </div>

        </section>

    </main>

</body>
</html>