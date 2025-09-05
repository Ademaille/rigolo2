<?php include '../config.php'; ?>
<?php include '../header.php'; ?>

<?php

// Instruction try catch pour retourner la totalité des utilisateurs nécessaire pour mélanger ensuite 4 d'entre-eux sur les 6
try {
    $sql = 'SELECT * FROM `users`';
    // pour preparer la requête préparé
    $stmt = $dbconnexion->prepare($sql);
    // et ensuite l'exécuter
    $stmt->execute();
    // fetchAll pour réunir les utlisateurs depuis la bdd
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);


} catch (PDOException $e) {
    error_log(date('[Y-m-d H:i:s] ') . 'Erreur PDO : ' . $e->getMessage() . "\n", 3, __DIR__ . '/logs/errors.log');
    $_SESSION['error'] = 'Erreur Détail : Une erreur s\'est produite  - Le client ne peut pas être affiché !';
    header('Location: ./');
}
// Pour melanger nom et prénom des utilisateurs
shuffle($users);

// Création d'un tableau pour réunir 4 valeurs sur les 6 utilisateurs
$val_alea = [];
// fonction count($users) - 1 pour signifier le rand(min: 0, max: 5) => count($users)= 6 et -1 pour faire 5
$index_max_users = count($users) - 1;
// boucle for $i = 0 on débute par 0 ensuite le $i < 4 pour avoir 4 valeurs max et le $i++ pour l'itération de la boucle
for ($i = 0; $i < 4; $i++) {
    // Le do while même si la valeur est false, la fonction va être exécuté au moins une fois contrairement au while si c'est faux la boucle s'arrête tout de suite.
    do {
        $nb = rand(0, $index_max_users);
    } while(in_array($nb, $val_alea) === true);

    $val_alea[] = $nb;
}

?>

!
<div class="general-content">
    <h1>Les helpers</h1>
    <h2>Explications sur l'exercice</h2>
    <p>Faites une requête dans la base de données liées à ces exercices pour retourner la totalité des utilisateurs.
        Faites du PHP pour mélanger ce résultat et obtenir 4 utilisateurs au hasard.</p>
    <h2>Résultat</h2>

    <!-- boucle foreach pour choisir 4 utilisateurs au hasard via la boucle for plus haut -->

    <?php foreach($val_alea as $index): ?>
        <div class="choix-aleatoire"><?= $users[$index]['nom'] . ' ' . strtoupper($users[$index]['prenom']) ?></div>
    <?php endforeach; ?>

    <script>
        $(document).ready(function () {
            $('.menu-link').menuFullpage();
        });
    </script>
</div>

<?php include '../footer.php'; ?>

<?php 



?>