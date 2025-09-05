<?php include '../config.php'; ?>
<?php include '../header.php'; ?>
            <!-- // print_r($users);

            // function convertion($Naissance)  {
            //     $Date_Naissance = new DateTime($Naissance);
                
            //     $maintenant = new DateTime();
            //     $diff = $maintenant->diff($Date_Naissance);
            //     $diff->format("Y-m-d");  
            // }

            // function Age($Date_naissance) {
            //     $nés = explode('/', $Date_naissance);
            //     $maintenant = explode('/', date('Y-m-d'));
            //     if (($nés[1] < $maintenant[1]) || (($nés[1] == $maintenant[1]) && ($nés[0] <= $maintenant[0])))
            //         return $nés[2] - $maintenant[2] - 1;
            // print_r($Date_naissance);
            // } -->

            <!-- // $timestamp = strtotime($dateNaissance);
            // $datechanger = date('d/m/Y', $timestamp);
            // echo $datechanger, "\n"; -->
            <!-- // $dateNaissance = "1991-06-04";

            // $age = calculateAge($users[0]['date_naissance']);
            // var_dump($age); -->


        <?php
            try {
                $sql = 'SELECT `nom`, `prenom`, `date_naissance` FROM `users`';
                $stmt = $dbconnexion->prepare($sql);
                $stmt->execute();
                $users = $stmt->fetchAll(PDO::FETCH_ASSOC);

            } catch (PDOException $e) {
                error_log(date('[Y-m-d H:i:s] ') . 'Erreur PDO : ' . $e->getMessage() . "\n", 3, __DIR__ . '/logs/errors.log');
                $_SESSION['error'] = 'Erreur Détail : Une erreur s\'est produite  - Le client ne peut pas être affiché !';
                header('Location: ./');
            }


            // Calcule l'âge à partir d'une date de naissance jj/mm/aaaa
            function calculateAge($date_naissance)
            {

                $timestamp = strtotime($date_naissance);
                $date_naissance = date('d/m/Y', $timestamp);

                $am = explode('/', $date_naissance);
                $an = explode('/', date('d/m/Y'));
                if(($am[1] < $an[1]) || (($am[1] == $an[1]) && ($am[0] <= $an[0]))) {
                    return $an[2] - $am[2];
                } else {
                    return $an[2] - $am[2] - 1;
                }  
            }


        ?>
            
            

<div class="general-content">
    <h1>La classe</h1>
    <h2>Explications sur l'exercice</h2>
    <p>Faites une requête dans la base de données users, vous devez remonter les informations, nom, prenom et
        date_naissance. La date de naissance doit être transformée pour donner l'âge de la personne. Vous devez faire
        une fonction pour la convertion date de naissance / âge.
    </p>

    <h2>Résultat</h2>
    <table id="example" class="table table-striped table-bordered" cellspacing="0" width="100%">
        <thead>
            <tr>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Age</th>
            </tr>
        </thead>
        <tfoot>
            <tr>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Age</th>

            </tr>
        </tfoot>
        <tbody>
            <!-- Début du langage php -->

            <?php
            // Code avec les accolades { }

            foreach($users as $user) {
                $age = calculateAge($user['date_naissance']);
                echo 
                '<tr>
                    <td>'.htmlspecialchars($user['nom']).'</td>
                    <td>'.htmlspecialchars($user['prenom']).'</td>
                    <td>'.htmlspecialchars($age).'</td>
                </tr>';
            
            }
            ?>
         Code avec la syntaxe alternative avec les :

            <?php foreach($users as $user): ?>
                <?php $age = calculateAge($user['date_naissance']) ?>
                <tr>
                    <td><?= htmlspecialchars($user['nom']) ?></td>
                    <td><?= htmlspecialchars($user['prenom']) ?></td>
                    <td><?= htmlspecialchars($age) ?></td>
                </tr>
            <?php endforeach; ?>

    <!--    <tr>
                <td>John</td>
                <td>Duff</td>
                <td></td>
            </tr>
            <tr>
                <td>Jeanne</td>
                <td>Nultou</td>
                <td></td>
            </tr>
            <tr>
                <td>Debby</td>
                <td>Scott</td>
                <td></td>
            </tr>
            <tr>
                <td>Eli</td>
                <td>Coptaire</td>
                <td></td>
            </tr>
            <tr>
                <td>Gérard</td>
                <td>Mensoif</td>
                <td></td>
            </tr>
            <tr>
                <td>Sacha</td>
                <td>Touille</td>
                <td></td>
            </tr>
     -->  
        </tbody>
    </table>
</div>
<script>
    $(document).ready(function () {
        $('.menu-link').menuFullpage();
        $('#example').DataTable({
            "language": {
                "url": "//cdn.datatables.net/plug-ins/1.10.12/i18n/French.json"
            }
        });
    });
</script>
<?php include '../footer.php'; ?>